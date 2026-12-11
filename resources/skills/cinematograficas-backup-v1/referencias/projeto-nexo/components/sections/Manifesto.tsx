"use client";

import { useRef } from "react";
import Image from "next/image";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { useGSAP } from "@gsap/react";
import Parallax from "./Parallax";

gsap.registerPlugin(ScrollTrigger, useGSAP);

const LINE = "Cada entrega é uma promessa cumprida a milhares de quilômetros de distância.";
const MARQUEE = ["Rodoviário", "Fracionado", "Dedicado", "Armazenagem", "Cross-docking", "Torre de controle", "Cobertura nacional"];

export default function Manifesto() {
  const root = useRef<HTMLElement>(null);

  useGSAP(
    () => {
      const words = gsap.utils.toArray<HTMLElement>("[data-word]");
      const mm = gsap.matchMedia();
      mm.add("(prefers-reduced-motion: no-preference)", () => {
        gsap.fromTo(
          words,
          { opacity: 0.12 },
          {
            opacity: 1,
            stagger: 0.08,
            ease: "none",
            scrollTrigger: { trigger: "[data-line]", start: "top 80%", end: "bottom 45%", scrub: true },
          },
        );
      });
      return () => mm.revert();
    },
    { scope: root },
  );

  return (
    <section ref={root} aria-label="Manifesto" className="relative bg-ink">
      <div className="relative">
        <Parallax className="h-[110svh] min-h-[640px]" amount={10} zoom>
          <Image src="/images/manifesto.jpg" alt="Caminhão da NEXO subindo uma serra" fill sizes="100vw" className="object-cover" />
        </Parallax>
        <div aria-hidden className="pointer-events-none absolute inset-0 bg-gradient-to-b from-ink via-ink/5 to-ink" />
        <div className="absolute inset-0 flex items-center px-6 md:px-10">
          <p data-line className="mx-auto max-w-6xl text-center text-4xl font-extrabold leading-[1.02] tracking-tightest drop-shadow-[0_4px_30px_rgba(8,12,18,0.6)] md:text-7xl lg:text-[5.6rem]">
            {LINE.split(" ").map((w, i) => (
              <span key={i} data-word className="inline-block pr-[0.25em]">
                {w}
              </span>
            ))}
          </p>
        </div>
      </div>

      <div className="relative -mt-24 overflow-hidden border-y border-snow/[0.07] bg-ink/80 py-6 backdrop-blur">
        <div className="marquee flex w-max gap-10 whitespace-nowrap text-2xl font-semibold uppercase tracking-[0.1em] text-snow/25 md:text-4xl">
          {[...MARQUEE, ...MARQUEE, ...MARQUEE].map((m, i) => (
            <span key={i} className="flex items-center gap-10">
              {m}
              <span aria-hidden className="h-2 w-2 rounded-full bg-volt" />
            </span>
          ))}
        </div>
      </div>
    </section>
  );
}
