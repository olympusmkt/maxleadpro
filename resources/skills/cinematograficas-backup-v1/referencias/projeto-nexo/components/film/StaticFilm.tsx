"use client";

import { useEffect, useRef } from "react";
import { CHAPTERS } from "@/lib/film";
import type { FilmManifest } from "@/lib/manifest";

// Versão estática para movimento reduzido, economia de dados ou aparelhos
// limitados: um quadro-chave por cena, sem scrub e sem decodificar sequência.

export default function StaticFilm({ manifest }: { manifest: FilmManifest | null }) {
  const root = useRef<HTMLElement>(null);

  useEffect(() => {
    const els = root.current?.querySelectorAll<HTMLElement>("[data-static-reveal]");
    if (!els) return;
    const io = new IntersectionObserver(
      (entries) => entries.forEach((e) => e.isIntersecting && e.target.setAttribute("data-shown", "true")),
      { threshold: 0.35 },
    );
    els.forEach((el) => io.observe(el));
    return () => io.disconnect();
  }, []);

  return (
    <section ref={root} id="filme" aria-label="NEXO LOGISTICS" className="bg-ink">
      {CHAPTERS.map((c, i) => {
        const src = manifest?.keyframes?.[i];
        const isFinal = i === CHAPTERS.length - 1;
        const Heading = i === 0 ? "h1" : "h2";
        return (
          <div key={c.id} className="relative flex min-h-[100svh] items-end overflow-hidden px-6 pb-20 pt-28 md:px-16">
            {src ? (
              // eslint-disable-next-line @next/next/no-img-element
              <img src={src} alt="" aria-hidden loading={i === 0 ? "eager" : "lazy"} className="absolute inset-0 h-full w-full object-cover" />
            ) : (
              <div aria-hidden className="absolute inset-0 bg-[linear-gradient(160deg,#10283F_0%,#080C12_70%)]" />
            )}
            <div aria-hidden className="absolute inset-0 bg-gradient-to-t from-ink via-ink/40 to-ink/10" />
            <div data-static-reveal className="static-reveal relative max-w-3xl">
              <p className="mb-4 font-mono text-[11px] uppercase tracking-[0.35em] text-snow/60">
                <span className="text-volt">{String(i + 1).padStart(2, "0")}</span> · {c.label}
              </p>
              <Heading className="text-5xl font-extrabold uppercase leading-[0.92] tracking-tightest text-snow md:text-7xl">{c.title}</Heading>
              <p className="mt-5 max-w-md text-lg text-snow/75">{c.subtitle}</p>
              {isFinal && (
                <div className="mt-8 flex flex-col gap-3 sm:flex-row">
                  <a href="#solucoes" className="rounded-full bg-snow px-7 py-4 text-center text-sm font-semibold text-ink">Conheça nossas soluções</a>
                  <a href="#cotacao" className="rounded-full border border-snow/30 px-7 py-4 text-center text-sm font-semibold text-snow">Solicite uma cotação</a>
                </div>
              )}
            </div>
          </div>
        );
      })}
    </section>
  );
}
