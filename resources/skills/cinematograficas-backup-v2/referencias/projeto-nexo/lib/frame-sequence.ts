// Motor de sequência de frames.
//
// Duas camadas de cache:
//  1. Blobs comprimidos (WebP/AVIF, dezenas de KB cada) — baixados uma vez,
//     em ordem de prioridade, fora do evento de scroll.
//  2. ImageBitmaps decodificados (vários MB cada) — só uma janela ao redor do
//     frame atual, com limite rígido (LRU por distância). Frames distantes são
//     liberados com bitmap.close().
//
// Se o frame pedido ainda não chegou, getFrame() devolve o decodificado mais
// próximo, então o canvas nunca pisca nem fica vazio.

import { frameUrl, type VariantManifest } from "./manifest";

export type SequenceOptions = {
  version: string;
  maxDecoded: number;
  concurrency: number;
  decodeAhead: number;
  decodeBehind: number;
  fetchAhead: number;
  onFrameReady?: (index: number) => void;
  onProgress?: (loaded: number, total: number) => void;
  onFatal?: () => void;
};

const IDLE = 0;
const FETCHING = 1;
const READY = 2;
const FAILED = 3;
const MAX_RETRIES = 2;
const MAX_PARALLEL_DECODES = 3;

export class FrameSequence {
  readonly count: number;
  private blobs: (Blob | null)[];
  private state: Uint8Array;
  private retries: Uint8Array;
  private bitmaps = new Map<number, ImageBitmap>();
  private decoding = new Set<number>();
  private target = 0;
  private direction = 1;
  private inflight = 0;
  private loaded = 0;
  private coarseOrder: number[];
  private coarseCursor = 0;
  private abort = new AbortController();
  private timers = new Set<ReturnType<typeof setTimeout>>();
  private destroyed = false;

  constructor(private variant: VariantManifest, private opts: SequenceOptions) {
    this.count = variant.count;
    this.blobs = new Array(this.count).fill(null);
    this.state = new Uint8Array(this.count);
    this.retries = new Uint8Array(this.count);
    this.coarseOrder = buildProgressiveOrder(this.count);
  }

  start() {
    this.pump();
  }

  /** Chamado a cada atualização de scroll. Não baixa nada aqui: só reprioriza. */
  setTarget(index: number) {
    const i = clamp(index, 0, this.count - 1);
    if (i === this.target) return;
    this.direction = i > this.target ? 1 : -1;
    this.target = i;
    this.pump();
    this.decodeWindow();
  }

  /** Frame exato, ou o decodificado mais próximo enquanto o exato não chega. */
  getFrame(index: number): { bitmap: ImageBitmap; index: number } | null {
    const exact = this.bitmaps.get(index);
    if (exact) return { bitmap: exact, index };
    for (let d = 1; d < this.count; d++) {
      const back = this.bitmaps.get(index - d * this.direction);
      if (back) return { bitmap: back, index: index - d * this.direction };
      const fwd = this.bitmaps.get(index + d * this.direction);
      if (fwd) return { bitmap: fwd, index: index + d * this.direction };
    }
    return null;
  }

  get loadedCount() {
    return this.loaded;
  }

  destroy() {
    this.destroyed = true;
    this.abort.abort();
    this.timers.forEach(clearTimeout);
    this.timers.clear();
    this.bitmaps.forEach((b) => b.close());
    this.bitmaps.clear();
    this.blobs = [];
  }

  // ---------------------------------------------------------------- download

  private pump() {
    if (this.destroyed) return;
    while (this.inflight < this.opts.concurrency) {
      const next = this.nextToFetch();
      if (next < 0) return;
      this.fetchFrame(next);
    }
  }

  private nextToFetch(): number {
    // 1) Janela ao redor do frame atual, enviesada na direção do scroll.
    const { fetchAhead } = this.opts;
    const behind = Math.ceil(fetchAhead / 3);
    for (let d = 0; d <= fetchAhead; d++) {
      const f = this.target + d * this.direction;
      if (f >= 0 && f < this.count && this.state[f] === IDLE) return f;
      if (d <= behind) {
        const b = this.target - d * this.direction;
        if (b >= 0 && b < this.count && this.state[b] === IDLE) return b;
      }
    }
    // 2) Varredura progressiva global (início do filme, depois passes cada vez mais densos).
    while (this.coarseCursor < this.coarseOrder.length) {
      const i = this.coarseOrder[this.coarseCursor];
      if (this.state[i] === IDLE) return i;
      this.coarseCursor++;
    }
    return -1;
  }

  private fetchFrame(i: number) {
    this.state[i] = FETCHING;
    this.inflight++;
    fetch(frameUrl(this.variant, i, this.opts.version), { signal: this.abort.signal })
      .then((res) => {
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        return res.blob();
      })
      .then((blob) => {
        if (this.destroyed) return;
        this.blobs[i] = blob;
        this.state[i] = READY;
        this.loaded++;
        this.opts.onProgress?.(this.loaded, this.count);
        if (this.inDecodeWindow(i)) this.decode(i);
      })
      .catch(() => {
        if (this.destroyed) return;
        if (this.retries[i] < MAX_RETRIES) {
          this.retries[i]++;
          this.state[i] = FAILED;
          const t = setTimeout(() => {
            this.timers.delete(t);
            this.state[i] = IDLE;
            if (i < this.coarseCursor) this.coarseCursor = 0;
            this.pump();
          }, 600 * this.retries[i]);
          this.timers.add(t);
        } else {
          this.state[i] = FAILED;
          // Primeiro frame indisponível e nada carregado: filme considerado ausente.
          if (i === 0 && this.loaded === 0) this.opts.onFatal?.();
        }
      })
      .finally(() => {
        this.inflight--;
        this.pump();
      });
  }

  // -------------------------------------------------------------- decodificação

  private inDecodeWindow(i: number) {
    const ahead = this.direction > 0 ? this.opts.decodeAhead : this.opts.decodeBehind;
    const behind = this.direction > 0 ? this.opts.decodeBehind : this.opts.decodeAhead;
    return i >= this.target - behind && i <= this.target + ahead;
  }

  private decodeWindow() {
    // Frame alvo primeiro, depois vizinhos por distância.
    const span = Math.max(this.opts.decodeAhead, this.opts.decodeBehind);
    for (let d = 0; d <= span; d++) {
      for (const i of [this.target + d * this.direction, this.target - d * this.direction]) {
        if (i < 0 || i >= this.count || !this.inDecodeWindow(i)) continue;
        if (this.decoding.size >= MAX_PARALLEL_DECODES) return;
        this.decode(i);
      }
    }
  }

  private decode(i: number) {
    const blob = this.blobs[i];
    if (!blob || this.bitmaps.has(i) || this.decoding.has(i)) return;
    if (this.decoding.size >= MAX_PARALLEL_DECODES && i !== this.target) return;
    this.decoding.add(i);
    createImageBitmap(blob)
      .then((bmp) => {
        if (this.destroyed || !this.inDecodeWindow(i)) {
          bmp.close();
          return;
        }
        this.bitmaps.set(i, bmp);
        this.evict();
        this.opts.onFrameReady?.(i);
      })
      .catch(() => {
        // Blob corrompido: descarta e deixa o download tentar de novo.
        this.blobs[i] = null;
        this.state[i] = IDLE;
        this.loaded = Math.max(0, this.loaded - 1);
      })
      .finally(() => {
        this.decoding.delete(i);
        if (!this.destroyed) this.decodeWindow();
      });
  }

  private evict() {
    while (this.bitmaps.size > this.opts.maxDecoded) {
      let worst = -1;
      let worstDist = -1;
      this.bitmaps.forEach((_, k) => {
        const dist = Math.abs(k - this.target);
        if (dist > worstDist) {
          worst = k;
          worstDist = dist;
        }
      });
      if (worst < 0) return;
      this.bitmaps.get(worst)?.close();
      this.bitmaps.delete(worst);
    }
  }
}

/** Ordem de pré-carregamento: 1º segundo inteiro, depois passes com passo 32→16→8→4→2→1. */
function buildProgressiveOrder(count: number) {
  const seen = new Uint8Array(count);
  const order: number[] = [];
  const push = (i: number) => {
    if (i >= 0 && i < count && !seen[i]) {
      seen[i] = 1;
      order.push(i);
    }
  };
  for (let i = 0; i < Math.min(30, count); i++) push(i);
  for (const step of [32, 16, 8, 4, 2, 1]) {
    for (let i = 0; i < count; i += step) push(i);
  }
  push(count - 1);
  return order;
}

function clamp(n: number, a: number, b: number) {
  return Math.min(b, Math.max(a, n));
}

/** Desenha com comportamento de object-fit: cover, respeitando um ponto focal. */
export function drawCover(
  ctx: CanvasRenderingContext2D,
  img: CanvasImageSource & { width: number; height: number },
  cw: number,
  ch: number,
  fx = 0.5,
  fy = 0.5,
) {
  const scale = Math.max(cw / img.width, ch / img.height);
  const w = img.width * scale;
  const h = img.height * scale;
  const x = clamp((cw - w) * fx, cw - w, 0);
  const y = clamp((ch - h) * fy, ch - h, 0);
  ctx.drawImage(img, x, y, w, h);
}
