import type { Chapter, ChapterLayout } from "@/lib/film";

// Posições escolhidas para não cobrir o caminhão em cada enquadramento.
// No mobile o caminhão fica no centro, então o texto sobe para o topo.
const LAYOUTS: Record<ChapterLayout, string> = {
  "bottom-left": "items-start justify-start pt-28 md:justify-end md:pb-28 md:pt-0 md:pl-16 lg:pl-24",
  left: "items-start justify-start pt-28 md:justify-center md:pt-0 md:pl-16 lg:pl-24",
  "top-right": "items-start justify-start pt-28 md:items-end md:pt-36 md:pr-16 md:text-right lg:pr-56",
  "left-hud": "items-start justify-start pt-28 md:justify-end md:pb-28 md:pt-0 md:pl-16 lg:pl-24",
  "top-center": "items-center justify-start pt-28 text-center md:pt-32",
  final: "items-center justify-start pt-28 text-center md:pt-24",
};

export default function ChapterOverlay({ chapter }: { chapter: Chapter }) {
  const isFinal = chapter.layout === "final";
  const isFirst = chapter.index === 0;

  return (
    <div data-chapter={chapter.index} className={`pointer-events-none absolute inset-0 z-10 flex flex-col px-6 ${LAYOUTS[chapter.layout]}`}>
      <div className={isFinal ? "flex max-w-4xl flex-col items-center" : "max-w-[44rem]"}>
        <p
          data-reveal
          className={`mb-5 flex items-center gap-3 font-mono text-[10px] uppercase tracking-[0.35em] text-snow/60 md:text-[11px] ${isFinal ? "justify-center" : chapter.layout === "top-right" ? "md:justify-end" : ""} ${isFirst ? "opacity-100" : "invisible opacity-0"}`}
        >
          <span className="text-volt">{String(chapter.index + 1).padStart(2, "0")}</span>
          <span className="h-px w-8 bg-snow/30" />
          {chapter.label}
        </p>

        {isFinal ? (
          <h2 data-reveal className="invisible text-[15vw] font-extrabold leading-[0.85] tracking-tightest text-snow opacity-0 md:text-[6.5vw]">
            NEXO
            <span className="block bg-gradient-to-r from-snow via-snow to-volt bg-clip-text text-[0.38em] font-semibold tracking-[0.42em] text-transparent">
              LOGISTICS
            </span>
          </h2>
        ) : isFirst ? (
          <h1 className="text-[13vw] font-extrabold uppercase leading-[0.88] tracking-tightest text-snow md:text-[7.2vw]">
            <span data-reveal className="block">
              <span data-intro className="block">O mundo</span>
            </span>
            <span data-reveal className="block">
              <span data-intro className="block">não para.</span>
            </span>
          </h1>
        ) : (
          <h2
            data-reveal
            className="invisible text-[11vw] font-extrabold uppercase leading-[0.9] tracking-tightest text-snow opacity-0 md:text-[5.6vw]"
          >
            {chapter.title}
          </h2>
        )}

        <p
          data-reveal={isFirst ? "sub" : ""}
          className={`invisible mt-6 max-w-md text-base leading-relaxed text-snow/75 opacity-0 md:text-lg ${isFinal ? "mx-auto mt-5 text-lg md:text-xl" : ""} ${chapter.layout === "top-right" ? "md:ml-auto" : ""}`}
        >
          {chapter.subtitle}
        </p>

        {isFinal && (
          <div data-reveal className="pointer-events-auto invisible mt-7 flex flex-col gap-3 opacity-0 sm:flex-row">
            <a
              href="#solucoes"
              className="group inline-flex items-center justify-center gap-3 rounded-full bg-snow px-7 py-4 text-sm font-semibold text-ink transition hover:bg-white"
            >
              Conheça nossas soluções
              <span aria-hidden className="transition-transform group-hover:translate-x-1">→</span>
            </a>
            <a
              href="#cotacao"
              className="inline-flex items-center justify-center rounded-full border border-snow/30 bg-ink/30 px-7 py-4 text-sm font-semibold text-snow backdrop-blur transition hover:border-volt hover:bg-volt/15"
            >
              Solicite uma cotação
            </a>
          </div>
        )}
      </div>
    </div>
  );
}
