"use client";

import { useRef, type ReactNode } from "react";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { useGSAP } from "@gsap/react";

gsap.registerPlugin(ScrollTrigger, useGSAP);

/**
 * Imagem com parallax e "abertura" por clip-path controlados pelo scroll.
 * O conteúdo é maior que a moldura (inset negativo) para o deslocamento não mostrar borda.
 */
export default function Parallax({
  children,
  className = "",
  amount = 12,
  reveal = false,
  zoom = false,
}: {
  children: ReactNode;
  className?: string;
  amount?: number;
  reveal?: boolean;
  zoom?: boolean;
}) {
  const frame = useRef<HTMLDivElement>(null);
  const inner = useRef<HTMLDivElement>(null);

  useGSAP(
    () => {
      const mm = gsap.matchMedia();
      mm.add("(prefers-reduced-motion: no-preference)", () => {
        gsap.fromTo(
          inner.current,
          { yPercent: -amount, scale: zoom ? 1.18 : 1 },
          {
            yPercent: amount,
            scale: 1,
            ease: "none",
            scrollTrigger: { trigger: frame.current, start: "top bottom", end: "bottom top", scrub: true },
          },
        );
        if (reveal) {
          gsap.fromTo(
            frame.current,
            { clipPath: "inset(12% 8% 12% 8% round 32px)" },
            {
              clipPath: "inset(0% 0% 0% 0% round 24px)",
              ease: "none",
              scrollTrigger: { trigger: frame.current, start: "top 95%", end: "top 25%", scrub: true },
            },
          );
        }
      });
      return () => mm.revert();
    },
    { scope: frame },
  );

  return (
    <div ref={frame} className={`relative overflow-hidden ${className}`}>
      <div ref={inner} className="absolute inset-x-0 -inset-y-[14%] will-change-transform">
        {children}
      </div>
    </div>
  );
}
