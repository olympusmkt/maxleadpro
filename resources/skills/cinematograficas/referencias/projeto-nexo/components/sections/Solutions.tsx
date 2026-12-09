import Image from "next/image";
import Reveal from "./Reveal";

const SOLUTIONS = [
  {
    n: "01",
    img: "/images/sol-rodoviario.jpg",
    title: "Transporte rodoviário",
    text: "Frota moderna e rotas planejadas para levar sua carga com prazo, segurança e previsibilidade em todo o território nacional.",
    tags: ["Nacional", "Rastreado", "Seguro de carga"],
  },
  {
    n: "02",
    img: "/images/sol-fracionada.jpg",
    title: "Cargas fracionadas",
    text: "Consolidação inteligente para volumes menores: você paga pelo espaço que usa e mantém a mesma visibilidade da carga completa.",
    tags: ["LTL", "Cross-docking", "Custo otimizado"],
  },
  {
    n: "03",
    img: "/images/sol-dedicada.jpg",
    title: "Cargas dedicadas",
    text: "Veículo exclusivo, rota direta e janela de entrega garantida para operações críticas, de alto valor ou com requisitos especiais.",
    tags: ["FTL", "Porta a porta", "SLA dedicado"],
  },
  {
    n: "04",
    img: "/images/sol-gestao.jpg",
    title: "Gestão logística integrada",
    text: "Planejamento, armazenagem, distribuição e indicadores em um único parceiro, integrado aos seus sistemas e à sua rotina.",
    tags: ["Torre de controle", "WMS/TMS", "BI"],
  },
];

export default function Solutions() {
  return (
    <section id="solucoes" className="relative overflow-hidden bg-ink py-28 md:py-40">
      <div aria-hidden className="absolute -top-40 left-1/2 h-[480px] w-[900px] -translate-x-1/2 rounded-full bg-volt/10 blur-[120px]" />
      <div className="relative mx-auto max-w-[1440px] px-6 md:px-10">
        <Reveal className="flex flex-col justify-between gap-8 md:flex-row md:items-end">
          <div>
            <p className="mb-5 font-mono text-[11px] uppercase tracking-[0.35em] text-volt">Nossas soluções</p>
            <h2 className="max-w-3xl text-5xl font-extrabold leading-[0.92] tracking-tightest md:text-8xl">
              Cada carga tem <span className="text-snow/35">uma rota certa.</span>
            </h2>
          </div>
          <p className="max-w-sm text-lg text-snow/60">
            Do fracionado ao dedicado, desenhamos a operação em torno do seu negócio — não o contrário.
          </p>
        </Reveal>
      </div>

      {/* Mobile: carrossel com snap. Desktop: quatro colunas altas com expansão no hover. */}
      <div className="relative mt-16 md:mt-24">
        <div className="flex snap-x snap-mandatory gap-4 overflow-x-auto px-6 pb-4 [scrollbar-width:none] md:mx-auto md:max-w-[1440px] md:overflow-visible md:px-10 lg:h-[640px]">
          {SOLUTIONS.map((s, i) => (
            <Reveal
              key={s.n}
              delay={i * 100}
              as="article"
              className="group relative h-[520px] w-[82vw] shrink-0 snap-center overflow-hidden rounded-[28px] border border-snow/[0.08] bg-petrol md:w-auto md:flex-1 lg:h-full lg:transition-[flex-grow] lg:duration-700 lg:ease-[cubic-bezier(.2,.7,.2,1)] lg:hover:flex-[1.8]"
            >
              <Image
                src={s.img}
                alt={s.title}
                fill
                sizes="(max-width: 768px) 82vw, 40vw"
                className="object-cover transition-transform duration-[1.4s] ease-out group-hover:scale-105"
              />
              <div aria-hidden className="absolute inset-0 bg-gradient-to-t from-ink via-ink/50 to-ink/0" />
              <div aria-hidden className="absolute inset-0 bg-volt/0 mix-blend-overlay transition-colors duration-700 group-hover:bg-volt/20" />

              <div className="absolute inset-x-0 top-0 flex items-center justify-between p-7">
                <span className="rounded-full border border-snow/20 bg-ink/40 px-3 py-1 font-mono text-xs text-snow/80 backdrop-blur">{s.n}</span>
                <span aria-hidden className="flex h-10 w-10 items-center justify-center rounded-full border border-snow/20 bg-ink/40 text-snow backdrop-blur transition group-hover:rotate-[-45deg] group-hover:border-volt group-hover:bg-volt">
                  →
                </span>
              </div>

              <div className="absolute inset-x-0 bottom-0 p-7 md:p-8">
                <h3 className="text-3xl font-bold leading-tight tracking-tight md:text-[2.1rem]">{s.title}</h3>
                <div className="grid transition-all duration-700 lg:grid-rows-[0fr] lg:opacity-0 lg:group-hover:grid-rows-[1fr] lg:group-hover:opacity-100">
                  <div className="overflow-hidden">
                    <p className="mt-4 max-w-md leading-relaxed text-snow/75">{s.text}</p>
                    <ul className="mt-6 flex flex-wrap gap-2">
                      {s.tags.map((t) => (
                        <li key={t} className="rounded-full border border-snow/15 bg-ink/40 px-3 py-1 text-xs text-snow/75 backdrop-blur">
                          {t}
                        </li>
                      ))}
                    </ul>
                    <a href="#cotacao" className="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-volt">
                      Solicitar cotação <span aria-hidden>→</span>
                    </a>
                  </div>
                </div>
              </div>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  );
}
