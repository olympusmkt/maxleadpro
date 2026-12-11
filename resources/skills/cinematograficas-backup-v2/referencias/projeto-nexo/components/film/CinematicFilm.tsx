"use client";

import { useEffect, useRef, useState } from "react";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { useGSAP } from "@gsap/react";
import { CHAPTERS, SCROLL_HEIGHT_VH, TOTAL_FRAMES, focusAt } from "@/lib/film";
import { FrameSequence, drawCover } from "@/lib/frame-sequence";
import { loadManifest, type FilmManifest } from "@/lib/manifest";
import { detectFilmMode, sequenceBudget, type FilmMode } from "@/lib/device";
import ChapterOverlay from "./ChapterOverlay";
import TelemetryHud from "./TelemetryHud";
import StaticFilm from "./StaticFilm";

gsap.registerPlugin(ScrollTrigger, useGSAP);

type FilmStatus = "loading" | "ready" | "missing";

export default function CinematicFilm() {
  const root = useRef<HTMLElement>(null);
  const stage = useRef<HTMLDivElement>(null);
  const canvasRef = useRef<HTMLCanvasElement>(null);
  const loaderRef = useRef<HTMLDivElement>(null);
  const loaderBar = useRef<HTMLDivElement>(null);
  const counterRef = useRef<HTMLSpanElement>(null);
  const hudRef = useRef<{ update: (local: number) => void } | null>(null);

  const seqRef = useRef<FrameSequence | null>(null);
  const targetRef = useRef(0);
  const drawRef = useRef<() => void>(() => {});

  const [mode, setMode] = useState<FilmMode | null>(null);
  const [manifest, setManifest] = useState<FilmManifest | null>(null);
  const [status, setStatus] = useState<FilmStatus>("loading");
  const [hasFirstFrame, setHasFirstFrame] = useState(false);

  // 1. Detecta a experiência adequada e acompanha mudanças de orientação/tamanho.
  useEffect(() => {
    setMode(detectFilmMode());
    let t: ReturnType<typeof setTimeout>;
    const onResize = () => {
      clearTimeout(t);
      t = setTimeout(() => setMode((prev) => (prev === "static" ? prev : detectFilmMode())), 250);
    };
    const mq = window.matchMedia("(prefers-reduced-motion: reduce)");
    const onMotion = () => setMode(detectFilmMode());
    window.addEventListener("resize", onResize);
    mq.addEventListener("change", onMotion);
    return () => {
      clearTimeout(t);
      window.removeEventListener("resize", onResize);
      mq.removeEventListener("change", onMotion);
    };
  }, []);

  // 2. Carrega o manifest do filme (?seq=test usa a sequência técnica de teste).
  useEffect(() => {
    const ctrl = new AbortController();
    const test = new URLSearchParams(window.location.search).get("seq") === "test";
    loadManifest(test ? "/frames-test" : "/frames", ctrl.signal).then((m) => {
      if (ctrl.signal.aborted) return;
      setManifest(m);
      setStatus(m ? "ready" : "missing");
    });
    return () => ctrl.abort();
  }, []);

  // 3. Motor de frames + renderização no canvas.
  useEffect(() => {
    if (!manifest || !mode || mode === "static") return;
    const canvas = canvasRef.current;
    const stageEl = stage.current;
    if (!canvas || !stageEl) return;
    const ctx = canvas.getContext("2d", { alpha: false });
    if (!ctx) return;

    const budget = sequenceBudget(mode);
    const variant = mode === "mobile" && manifest.mobile ? manifest.mobile : manifest.desktop;
    const preCropped = variant === manifest.mobile;
    const scale = variant.count / TOTAL_FRAMES;
    const firstBatch = Math.min(60, variant.count);

    let raf = 0;
    let lastDrawn = -1;
    let cw = 0;
    let ch = 0;

    const render = () => {
      raf = 0;
      const seq = seqRef.current;
      if (!seq || !cw) return;
      const want = Math.min(variant.count - 1, Math.round(targetRef.current * scale));
      const f = seq.getFrame(want);
      if (!f || f.index === lastDrawn) return;
      const focus = preCropped ? { x: 0.5, y: 0.5 } : focusAt(targetRef.current);
      drawCover(ctx, f.bitmap, cw, ch, focus.x, focus.y);
      if (lastDrawn < 0) setHasFirstFrame(true);
      lastDrawn = f.index;
    };
    const schedule = () => {
      if (!raf) raf = requestAnimationFrame(render);
    };
    drawRef.current = () => {
      seqRef.current?.setTarget(Math.round(targetRef.current * scale));
      schedule();
    };

    const resize = () => {
      const dpr = Math.min(window.devicePixelRatio || 1, budget.dprCap);
      const w = Math.round(stageEl.clientWidth * dpr);
      const h = Math.round(stageEl.clientHeight * dpr);
      // Não renderiza acima da resolução nativa do frame.
      const cap = Math.min(1, Math.max(variant.width / w, variant.height / h) * 1.15);
      cw = canvas.width = Math.round(w * Math.min(1, cap));
      ch = canvas.height = Math.round(h * Math.min(1, cap));
      ctx.imageSmoothingEnabled = true;
      ctx.imageSmoothingQuality = "high";
      lastDrawn = -1;
      schedule();
    };

    const seq = new FrameSequence(variant, {
      version: manifest.version,
      ...budget,
      onFrameReady: () => schedule(),
      onProgress: (loaded) => {
        const pct = Math.min(1, loaded / firstBatch);
        if (loaderBar.current) loaderBar.current.style.transform = `scaleX(${pct})`;
        if (counterRef.current) counterRef.current.textContent = String(Math.round(pct * 100)).padStart(2, "0");
        if (pct >= 1 && loaderRef.current) loaderRef.current.dataset.done = "true";
      },
      onFatal: () => setStatus("missing"),
    });
    seqRef.current = seq;
    seq.setTarget(Math.round(targetRef.current * scale));
    seq.start();

    const ro = new ResizeObserver(resize);
    ro.observe(stageEl);
    resize();

    return () => {
      cancelAnimationFrame(raf);
      ro.disconnect();
      seq.destroy();
      seqRef.current = null;
      drawRef.current = () => {};
      setHasFirstFrame(false);
    };
  }, [manifest, mode]);

  // 4. Linha do tempo: scroll → progresso → frame, textos e HUD na mesma régua.
  useGSAP(
    () => {
      if (!mode || mode === "static") return;
      const q = gsap.utils.selector(root);
      const proxy = { p: 0 };
      const n = CHAPTERS.length;
      const span = 1 / n;
      const railItems = q("[data-rail-item]") as HTMLElement[];
      let activeChapter = -1;

      const tl = gsap.timeline({
        defaults: { ease: "none" },
        scrollTrigger: {
          trigger: root.current,
          start: "top top",
          end: "bottom bottom",
          scrub: 0.65,
          pin: stage.current,
          pinSpacing: false,
          anticipatePin: 1,
          invalidateOnRefresh: true,
        },
      });

      // Fórmula do filme: frameAtual = Math.round(progresso × 359)
      tl.to(
        proxy,
        {
          p: 1,
          duration: 1,
          onUpdate: () => {
            const frame = Math.round(proxy.p * (TOTAL_FRAMES - 1));
            targetRef.current = frame;
            drawRef.current();

            const chapter = Math.min(n - 1, Math.floor(proxy.p / span));
            if (chapter !== activeChapter) {
              activeChapter = chapter;
              railItems.forEach((el, i) => (el.dataset.active = String(i === chapter)));
            }
            const local = (proxy.p - 3 * span) / span;
            if (local > -0.2 && local < 1.2) hudRef.current?.update(Math.min(1, Math.max(0, local)));
          },
        },
        0,
      );

      tl.fromTo(q("[data-rail-fill]"), { scaleY: 0 }, { scaleY: 1, duration: 1 }, 0);
      tl.to(q("[data-scroll-hint]"), { autoAlpha: 0, y: 12, duration: 0.03 }, 0.01);

      CHAPTERS.forEach((c, i) => {
        const items = q(`[data-chapter="${i}"] [data-reveal]`);
        const start = i * span;
        const end = start + span;
        if (i === 0) {
          // O título de abertura já está na tela; o subtítulo nasce com o recuo da câmera.
          tl.fromTo(q(`[data-chapter="0"] [data-reveal="sub"]`), { autoAlpha: 0, y: 24 }, { autoAlpha: 1, y: 0, duration: 0.04 }, 0.012);
        } else {
          tl.fromTo(
            items,
            { autoAlpha: 0, y: 48, filter: "blur(6px)" },
            { autoAlpha: 1, y: 0, filter: "blur(0px)", duration: 0.04, stagger: 0.008, ease: "power2.out" },
            start + 0.012,
          );
        }
        if (i < n - 1) {
          tl.to(items, { autoAlpha: 0, y: -36, filter: "blur(6px)", duration: 0.032, stagger: 0.004, ease: "power1.in" }, end - 0.04);
        }
      });

      // HUD da cena de tecnologia.
      const hud = q("[data-hud]");
      tl.fromTo(hud, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.03 }, 3 * span + 0.01);
      tl.fromTo(q("[data-hud-route]"), { strokeDashoffset: 1 }, { strokeDashoffset: 0, duration: span * 0.85 }, 3 * span + 0.01);
      tl.to(hud, { autoAlpha: 0, duration: 0.03 }, 4 * span - 0.035);

      // Introdução ao carregar (fora da régua de scroll).
      gsap.from(q("[data-intro]"), { autoAlpha: 0, y: 30, duration: 1.4, ease: "power3.out", stagger: 0.12, delay: 0.2 });
    },
    { scope: root, dependencies: [mode], revertOnUpdate: true },
  );

  if (mode === "static") return <StaticFilm manifest={manifest} />;

  const poster = manifest?.poster;
  return (
    <section
      ref={root}
      id="filme"
      aria-label="Filme interativo NEXO LOGISTICS"
      className="relative bg-ink"
      style={{ height: `${SCROLL_HEIGHT_VH}vh` }}
    >
      <div ref={stage} className="relative h-[100svh] w-full overflow-hidden">
        {/* Pôster enquanto o 1º frame decodifica — evita tela preta no carregamento. */}
        {poster && (
          // eslint-disable-next-line @next/next/no-img-element
          <img
            src={poster}
            alt=""
            aria-hidden
            fetchPriority="high"
            className={`absolute inset-0 h-full w-full object-cover transition-opacity duration-700 ${hasFirstFrame ? "opacity-0" : "opacity-100"}`}
          />
        )}
        <canvas
          ref={canvasRef}
          aria-hidden
          className={`absolute inset-0 h-full w-full transition-opacity duration-700 ${hasFirstFrame ? "opacity-100" : "opacity-0"}`}
        />
        {status === "missing" && <MissingFilmBackdrop />}

        {/* Tratamento de imagem: vinheta, gradientes de leitura e grão de filme. */}
        <div aria-hidden className="pointer-events-none absolute inset-0 bg-[radial-gradient(120%_90%_at_50%_45%,transparent_40%,rgba(8,12,18,0.75)_100%)]" />
        <div aria-hidden className="pointer-events-none absolute inset-x-0 top-0 h-48 bg-gradient-to-b from-ink/80 to-transparent" />
        <div aria-hidden className="pointer-events-none absolute inset-x-0 bottom-0 h-72 bg-gradient-to-t from-ink/90 via-ink/40 to-transparent" />
        <div aria-hidden className="film-grain pointer-events-none absolute inset-0" />

        <TelemetryHud ref={hudRef} />

        {CHAPTERS.map((c) => (
          <ChapterOverlay key={c.id} chapter={c} />
        ))}

        <ProgressRail />

        <div data-scroll-hint className="pointer-events-none absolute bottom-8 left-1/2 flex -translate-x-1/2 flex-col items-center gap-3 text-[10px] uppercase tracking-[0.35em] text-snow/60">
          Role para dirigir
          <span className="relative h-10 w-px overflow-hidden bg-snow/15">
            <span className="scroll-cue absolute inset-x-0 top-0 h-4 bg-snow/80" />
          </span>
        </div>

        {status !== "missing" && (
          <div
            ref={loaderRef}
            role="status"
            aria-live="polite"
            className="film-loader pointer-events-none absolute bottom-8 left-6 flex items-center gap-3 font-mono text-[10px] uppercase tracking-[0.25em] text-snow/50 md:left-10"
          >
            <span>
              Carregando sequência <span ref={counterRef}>00</span>%
            </span>
            <span className="h-px w-20 overflow-hidden bg-snow/15">
              <span ref={loaderBar} className="block h-full origin-left scale-x-0 bg-volt transition-transform duration-300" />
            </span>
          </div>
        )}

        {(status === "missing" || manifest?.placeholder) && (
          <div className="absolute bottom-4 left-4 right-4 z-20 md:bottom-auto md:left-auto md:right-10 md:top-24 md:max-w-[16rem] rounded-md border border-amber-300/30 bg-ink/80 px-3 py-2 text-[11px] leading-snug text-amber-100/90 backdrop-blur">
            {manifest?.placeholder
              ? "Sequência de teste técnica — não é o filme final."
              : "Filme cinematográfico não instalado. Gere os frames com npm run frames:extract (veja o README)."}
          </div>
        )}
      </div>
    </section>
  );
}

function ProgressRail() {
  return (
    <nav aria-label="Capítulos do filme" className="pointer-events-none absolute right-6 top-1/2 hidden -translate-y-1/2 items-stretch gap-4 lg:flex xl:right-10">
      <ol className="flex flex-col justify-between gap-5 py-1 text-right">
        {CHAPTERS.map((c, i) => (
          <li
            key={c.id}
            data-rail-item
            data-active={i === 0}
            className="font-mono text-[10px] uppercase tracking-[0.25em] text-snow/30 transition-colors duration-500 data-[active=true]:text-snow"
          >
            <span className="mr-2 text-volt/80">{String(i + 1).padStart(2, "0")}</span>
            {c.label}
          </li>
        ))}
      </ol>
      <span className="relative w-px bg-snow/15">
        <span data-rail-fill className="absolute inset-0 origin-top bg-volt" />
      </span>
    </nav>
  );
}

/** Fundo exibido quando os frames não existem: composição gráfica, sem fingir ser o filme. */
function MissingFilmBackdrop() {
  return (
    <div aria-hidden className="absolute inset-0 overflow-hidden bg-[linear-gradient(180deg,#0b1520_0%,#10283F_45%,#0a1119_100%)]">
      <div className="absolute inset-x-0 top-[38%] h-[30%] bg-[radial-gradient(60%_100%_at_50%_100%,rgba(255,170,90,0.28),transparent_70%)]" />
      <div className="absolute inset-x-0 bottom-0 h-[55%] [perspective:600px]">
        <div className="road-grid absolute inset-x-[-50%] bottom-0 h-[180%] origin-bottom [transform:rotateX(68deg)]" />
      </div>
      <div className="absolute inset-x-0 top-[52%] h-px bg-gradient-to-r from-transparent via-snow/30 to-transparent" />
    </div>
  );
}
