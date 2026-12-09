"use client";

import { useEffect, useRef } from "react";
import Image from "next/image";
import Reveal from "./Reveal";
import Parallax from "./Parallax";

const STATS = [
  { value: 500, prefix: "+", label: "veículos", detail: "Cavalos mecânicos, baús e refrigerados" },
  { value: 1200, prefix: "+", label: "empresas atendidas", detail: "Indústria, varejo, agro e e-commerce" },
  { value: 15, prefix: "+", label: "anos de experiência", detail: "Operação rodoviária desde 2011" },
  { value: 27, prefix: "", label: "Cobertura nacional", detail: "Todos os estados e o DF" },
];

const GALLERY = [
  { img: "/images/fleet-dock.jpg", title: "Docas 24/7", text: "Carregamento e cross-docking sem janela morta.", span: "md:col-span-2 md:row-span-2" },
  { img: "/images/fleet-driver.jpg", title: "Motoristas próprios", text: "Treinamento contínuo e direção defensiva.", span: "" },
  { img: "/images/fleet-workshop.jpg", title: "Manutenção preditiva", text: "Oficina própria e telemetria de motor.", span: "" },
  { img: "/images/fleet-road.jpg", title: "Malha nacional", text: "Rotas otimizadas de norte a sul.", span: "md:col-span-2" },
];

function CountUp({ to, prefix }: { to: number; prefix: string }) {
  const ref = useRef<HTMLSpanElement>(null);
  useEffect(() => {
    const el = ref.current;
    if (!el) return;
    const fmt = (n: number) => prefix + Math.round(n).toLocaleString("pt-BR");
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      el.textContent = fmt(to);
      return;
    }
    let raf = 0;
    const io = new IntersectionObserver(
      ([e]) => {
        if (!e.isIntersecting) return;
        io.disconnect();
        const t0 = performance.now();
        const tick = (now: number) => {
          const t = Math.min(1, (now - t0) / 2000);
          el.textContent = fmt(to * (1 - Math.pow(1 - t, 4)));
          if (t < 1) raf = requestAnimationFrame(tick);
        };
        raf = requestAnimationFrame(tick);
      },
      { threshold: 0.6 },
    );
    io.observe(el);
    return () => {
      io.disconnect();
      cancelAnimationFrame(raf);
    };
  }, [to, prefix]);
  return <span ref={ref}>{prefix}0</span>;
}

export default function Structure() {
  return (
    <section id="estrutura" className="relative overflow-hidden bg-ink py-28 md:py-40">
      <div className="mx-auto max-w-[1440px] px-6 md:px-10">
        <Reveal className="flex flex-col justify-between gap-8 md:flex-row md:items-end">
          <div>
            <p className="mb-5 font-mono text-[11px] uppercase tracking-[0.35em] text-volt">Nossa estrutura</p>
            <h2 className="max-w-4xl text-5xl font-extrabold leading-[0.92] tracking-tightest md:text-8xl">
              Escala para não <span className="text-snow/35">depender da sorte.</span>
            </h2>
          </div>
          <p className="max-w-sm text-lg text-snow/60">Frota própria, pátios estratégicos e gente treinada para que a operação aconteça todo dia — não só nos dias bons.</p>
        </Reveal>

        {/* Imagem principal com números sobrepostos */}
        <div className="relative mt-16 md:mt-24">
          <Parallax reveal amount={8} className="h-[78svh] min-h-[560px] rounded-[24px]">
            <Image src="/images/hero-fleet.jpg" alt="Pátio com a frota NEXO alinhada ao amanhecer" fill sizes="100vw" className="object-cover" />
          </Parallax>
          <div aria-hidden className="pointer-events-none absolute inset-0 rounded-[24px] bg-gradient-to-t from-ink via-ink/20 to-transparent" />
          <dl className="absolute inset-x-3 bottom-3 grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-snow/10 bg-snow/10 backdrop-blur-xl md:inset-x-6 md:bottom-6 lg:grid-cols-4">
            {STATS.map((s, i) => (
              <Reveal key={s.label} delay={i * 110} className="bg-ink/60 p-5 md:p-8">
                <dt className="sr-only">{s.label}</dt>
                <dd>
                  <span className="block text-4xl font-extrabold tracking-tightest md:text-7xl">
                    <CountUp to={s.value} prefix={s.prefix} />
                  </span>
                  <span className="mt-2 block font-semibold text-snow/90 md:text-lg">{s.label}</span>
                  <span className="mt-1 hidden text-sm text-snow/50 md:block">{s.detail}</span>
                </dd>
              </Reveal>
            ))}
          </dl>
        </div>
        <p className="mt-4 text-xs text-snow/40">* Indicadores demonstrativos de uma empresa fictícia.</p>

        {/* Galeria bento */}
        <div className="mt-20 grid auto-rows-[280px] gap-4 md:mt-28 md:grid-cols-4 md:auto-rows-[300px]">
          {GALLERY.map((g, i) => (
            <Reveal key={g.title} delay={i * 90} className={`group relative overflow-hidden rounded-[24px] border border-snow/[0.08] ${g.span}`}>
              <Image src={g.img} alt={g.title} fill sizes="(max-width: 768px) 100vw, 50vw" className="object-cover transition-transform duration-[1.4s] ease-out group-hover:scale-105" />
              <div aria-hidden className="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/10 to-transparent" />
              <div className="absolute inset-x-0 bottom-0 p-6">
                <h3 className="text-xl font-bold md:text-2xl">{g.title}</h3>
                <p className="mt-1 text-sm text-snow/65">{g.text}</p>
              </div>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  );
}
