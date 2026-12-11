// Manifest gerado por scripts/extract-frames.sh. Descreve onde estão os frames
// de cada variante (desktop/mobile) e os quadros-chave da versão estática.

export type VariantManifest = {
  path: string; // ex.: "/frames/desktop/"
  pattern: string; // ex.: "frame_{i}.webp"
  pad: number;
  count: number;
  width: number;
  height: number;
};

export type FilmManifest = {
  version: string;
  fps: number;
  placeholder?: boolean; // true = sequência de teste técnica, não é o filme
  desktop: VariantManifest;
  mobile?: VariantManifest;
  poster?: string;
  keyframes?: string[]; // 6 imagens, uma por cena
};

export function frameUrl(v: VariantManifest, i: number, version: string) {
  return `${v.path}${v.pattern.replace("{i}", String(i).padStart(v.pad, "0"))}?v=${version}`;
}

/** Retorna null se o filme não estiver instalado (manifest ausente ou inválido). */
export async function loadManifest(base: string, signal?: AbortSignal): Promise<FilmManifest | null> {
  try {
    const res = await fetch(`${base}/manifest.json`, { signal, cache: "no-cache" });
    if (!res.ok) return null;
    const m = (await res.json()) as FilmManifest;
    if (!m?.desktop?.count || !m.desktop.path) return null;
    return m;
  } catch {
    return null;
  }
}
