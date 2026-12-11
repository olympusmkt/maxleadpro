"use client";

import { useEffect, useMemo, useState } from "react";
import Image from "next/image";
import Reveal from "./Reveal";
import { STATES, project } from "@/lib/brazil-map";

// Painel ilustrativo: mapa real dos estados, hubs e rotas com caminhões em
// movimento. Todos os números são fictícios.

type Hub = { id: string; city: string; uf: string; lon: number; lat: number; yard: number; out: number };
const HUBS: Hub[] = [
  { id: "CPS", city: "Campinas", uf: "SP", lon: -47.06, lat: -22.9, yard: 86, out: 41 },
  { id: "RIO", city: "Rio de Janeiro", uf: "RJ", lon: -43.2, lat: -22.9, yard: 34, out: 18 },
  { id: "BHZ", city: "Belo Horizonte", uf: "MG", lon: -43.94, lat: -19.92, yard: 29, out: 15 },
  { id: "CWB", city: "Curitiba", uf: "PR", lon: -49.27, lat: -25.43, yard: 31, out: 17 },
  { id: "POA", city: "Porto Alegre", uf: "RS", lon: -51.23, lat: -30.03, yard: 22, out: 11 },
  { id: "GYN", city: "Goiânia", uf: "GO", lon: -49.25, lat: -16.68, yard: 25, out: 12 },
  { id: "SSA", city: "Salvador", uf: "BA", lon: -38.5, lat: -12.97, yard: 19, out: 9 },
  { id: "REC", city: "Recife", uf: "PE", lon: -34.88, lat: -8.05, yard: 21, out: 10 },
  { id: "FOR", city: "Fortaleza", uf: "CE", lon: -38.52, lat: -3.73, yard: 14, out: 7 },
  { id: "BEL", city: "Belém", uf: "PA", lon: -48.5, lat: -1.45, yard: 11, out: 5 },
  { id: "MAO", city: "Manaus", uf: "AM", lon: -60.02, lat: -3.1, yard: 9, out: 4 },
  { id: "CGB", city: "Cuiabá", uf: "MT", lon: -56.1, lat: -15.6, yard: 16, out: 8 },
];
const ROUTES: [string, string][] = [
  ["CPS", "REC"], ["CPS", "POA"], ["CPS", "GYN"], ["CPS", "RIO"], ["CPS", "BHZ"], ["CPS", "CGB"], ["CWB", "GYN"],
  ["BHZ", "SSA"], ["RIO", "FOR"], ["GYN", "BEL"], ["CGB", "MAO"], ["SSA", "REC"], ["CWB", "POA"], ["REC", "FOR"],
];
// Intensidade de operação por UF (0–1), demonstrativa.
const VOLUME: Record<string, number> = { SP: 1, RJ: 0.7, MG: 0.75, PR: 0.65, RS: 0.55, SC: 0.5, GO: 0.55, BA: 0.5, PE: 0.45, CE: 0.35, PA: 0.3, AM: 0.25, MT: 0.4, MS: 0.35, DF: 0.5, ES: 0.4 };

const DELIVERIES = [
  { id: "NX-0427", route: "Campinas → Belo Horizonte", status: "Em rota", eta: "5h12", tone: "volt" },
  { id: "NX-0391", route: "Campinas → Recife", status: "Em rota", eta: "1d 04h", tone: "volt" },
  { id: "NX-0388", route: "Curitiba → Goiânia", status: "Coleta", eta: "—", tone: "amber" },
  { id: "NX-0372", route: "Porto Alegre → Campinas", status: "Entregue", eta: "09:41", tone: "emerald" },
  { id: "NX-0365", route: "Salvador → Recife", status: "Entregue", eta: "08:15", tone: "emerald" },
  { id: "NX-0359", route: "Cuiabá → Manaus", status: "Em rota", eta: "2d 06h", tone: "volt" },
];
const TONES: Record<string, string> = {
  volt: "bg-volt/15 text-volt",
  amber: "bg-amber-400/15 text-amber-300",
  emerald: "bg-emerald-400/15 text-emerald-300",
};
const FEATURES = [
  ["Rastreamento 24/7", "Posição GPS a cada 30 segundos, do pátio à entrega."],
  ["Alertas inteligentes", "Desvio de rota, parada não prevista e janela em risco."],
  ["Telemetria do baú", "Temperatura, abertura de portas e sensores de carga."],
  ["Comprovante digital", "Canhoto com foto, geolocalização e assinatura."],
];

const hub = (id: string) => HUBS.find((h) => h.id === id)!;
function arc(a: Hub, b: Hub) {
  const [x1, y1] = project(a.lon, a.lat);
  const [x2, y2] = project(b.lon, b.lat);
  const mx = (x1 + x2) / 2;
  const my = (y1 + y2) / 2 - Math.hypot(x2 - x1, y2 - y1) * 0.25;
  return `M${x1.toFixed(1)} ${y1.toFixed(1)} Q${mx.toFixed(1)} ${my.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`;
}

export default function TrackingDashboard() {
  const [active, setActive] = useState<string | null>(null);
  const [motion, setMotion] = useState(false);
  const [today, setToday] = useState(1284);
  const [transit, setTransit] = useState(142);
  const [rotation, setRotation] = useState(0);

  useEffect(() => {
    const ok = !window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    setMotion(ok);
    if (!ok) return;
    const t = setInterval(() => {
      setToday((v) => v + 1 + Math.floor(Math.random() * 2));
      setTransit((v) => Math.max(130, Math.min(155, v + (Math.random() > 0.5 ? 1 : -1))));
      setRotation((r) => (r + 1) % DELIVERIES.length);
    }, 2600);
    return () => clearInterval(t);
  }, []);

  const routes = useMemo(() => ROUTES.map(([a, b], i) => ({ id: `r${i}`, a, b, d: arc(hub(a), hub(b)) })), []);
  const deliveries = useMemo(() => [...DELIVERIES.slice(rotation), ...DELIVERIES.slice(0, rotation)].slice(0, 5), [rotation]);
  const activeHub = active ? hub(active) : null;
  const isLit = (r: { a: string; b: string }) => !active || r.a === active || r.b === active;
  const [sx, sy] = project(-47.06, -22.9);

  return (
    <section id="tecnologia" className="relative overflow-hidden bg-ink py-28 md:py-40">
      <div aria-hidden className="absolute left-1/2 top-1/3 h-[700px] w-[1100px] -translate-x-1/2 rounded-full bg-volt/[0.08] blur-[140px]" />
      <div className="relative mx-auto max-w-[1440px] px-6 md:px-10">
        <Reveal className="flex flex-col justify-between gap-8 md:flex-row md:items-end">
          <div>
            <p className="mb-5 font-mono text-[11px] uppercase tracking-[0.35em] text-volt">Tecnologia e rastreabilidade</p>
            <h2 className="max-w-4xl text-5xl font-extrabold leading-[0.92] tracking-tightest md:text-8xl">
              Sua carga, <span className="text-snow/35">visível em tempo real.</span>
            </h2>
          </div>
          <p className="max-w-sm text-lg text-snow/60">Torre de controle própria acompanhando cada caminhão, cada parada e cada janela de entrega.</p>
        </Reveal>

        <Reveal delay={120} className="mt-16 overflow-hidden rounded-[28px] border border-snow/[0.08] bg-gradient-to-b from-petrol/70 via-ink to-ink shadow-[0_60px_160px_-60px_rgba(59,130,246,0.45)] md:mt-24">
          <div className="flex items-center justify-between border-b border-snow/[0.06] px-5 py-3.5 font-mono text-[11px] text-snow/55">
            <span className="flex items-center gap-2.5">
              <span className="relative flex h-2 w-2">
                <span className="absolute inset-0 animate-ping rounded-full bg-emerald-400/70" />
                <span className="relative h-2 w-2 rounded-full bg-emerald-400" />
              </span>
              NEXO Control Tower · ao vivo
            </span>
            <span className="rounded border border-snow/10 px-2 py-0.5 uppercase tracking-widest">Ilustrativo</span>
          </div>

          <div className="grid lg:grid-cols-[1.35fr_1fr]">
            {/* Mapa */}
            <div className="relative border-b border-snow/[0.06] p-4 md:p-8 lg:border-b-0 lg:border-r">
              <svg viewBox="-20 -20 500 510" className="mx-auto w-full max-w-[640px]" role="img" aria-label="Mapa do Brasil com hubs e rotas ativas (ilustrativo)">
                <defs>
                  <filter id="glow" x="-50%" y="-50%" width="200%" height="200%">
                    <feGaussianBlur stdDeviation="3" result="b" />
                    <feMerge><feMergeNode in="b" /><feMergeNode in="SourceGraphic" /></feMerge>
                  </filter>
                  <radialGradient id="sweep" cx="0.5" cy="0.5" r="0.5">
                    <stop offset="0" stopColor="#3B82F6" stopOpacity="0.35" />
                    <stop offset="1" stopColor="#3B82F6" stopOpacity="0" />
                  </radialGradient>
                  <pattern id="mapdots" width="6" height="6" patternUnits="userSpaceOnUse">
                    <circle cx="1" cy="1" r="0.8" fill="#F5F7FA" fillOpacity="0.12" />
                  </pattern>
                </defs>

                {STATES.map((s) => {
                  const v = VOLUME[s.uf] ?? 0.15;
                  const lit = activeHub ? activeHub.uf === s.uf : false;
                  return (
                    <path
                      key={s.uf}
                      d={s.d}
                      fill={lit ? "#3B82F6" : "#10283F"}
                      fillOpacity={lit ? 0.55 : 0.35 + v * 0.5}
                      stroke="#3B82F6"
                      strokeOpacity={0.28}
                      strokeWidth={0.7}
                      className="transition-[fill,fill-opacity] duration-500"
                    >
                      <title>{s.name}</title>
                    </path>
                  );
                })}
                {STATES.map((s) => (
                  <path key={`dot-${s.uf}`} d={s.d} fill="url(#mapdots)" pointerEvents="none" />
                ))}
                {STATES.map((s) => (
                  <text key={`uf-${s.uf}`} x={s.cx} y={s.cy} textAnchor="middle" fontSize="7" fontFamily="var(--font-mono)" fill="#F5F7FA" fillOpacity="0.28" pointerEvents="none">
                    {s.uf}
                  </text>
                ))}

                {/* Varredura de radar no hub principal */}
                <g transform={`translate(${sx} ${sy})`} pointerEvents="none">
                  <circle r="70" fill="url(#sweep)" opacity="0.5" />
                  {motion && (
                    <g>
                      <path d="M0 0 L70 0 A70 70 0 0 0 49.5 -49.5 Z" fill="#3B82F6" fillOpacity="0.18">
                        <animateTransform attributeName="transform" type="rotate" from="0" to="360" dur="6s" repeatCount="indefinite" />
                      </path>
                    </g>
                  )}
                  <circle r="70" fill="none" stroke="#3B82F6" strokeOpacity="0.25" strokeDasharray="2 4" />
                </g>

                {routes.map((r) => (
                  <g key={r.id} opacity={isLit(r) ? 1 : 0.12} className="transition-opacity duration-500">
                    <path id={r.id} d={r.d} fill="none" stroke="#3B82F6" strokeOpacity="0.22" strokeWidth="1.4" />
                    <path d={r.d} className="route-dash" fill="none" stroke="#60A5FA" strokeWidth="1.4" strokeDasharray="3 9" />
                    {motion && (
                      <g filter="url(#glow)">
                        <circle r="3.2" fill="#F5F7FA">
                          <animateMotion dur={`${7 + (r.id.length + Number(r.id.slice(1))) % 6}s`} repeatCount="indefinite" rotate="auto" begin={`-${Number(r.id.slice(1)) * 0.7}s`}>
                            <mpath href={`#${r.id}`} />
                          </animateMotion>
                        </circle>
                      </g>
                    )}
                  </g>
                ))}

                {HUBS.map((h) => {
                  const [x, y] = project(h.lon, h.lat);
                  const on = active === h.id;
                  return (
                    <g
                      key={h.id}
                      transform={`translate(${x} ${y})`}
                      tabIndex={0}
                      role="button"
                      aria-label={`Hub ${h.city}`}
                      onMouseEnter={() => setActive(h.id)}
                      onMouseLeave={() => setActive(null)}
                      onFocus={() => setActive(h.id)}
                      onBlur={() => setActive(null)}
                      onClick={() => setActive((v) => (v === h.id ? null : h.id))}
                      className="cursor-pointer outline-none"
                    >
                      <circle r="14" fill="transparent" />
                      {motion && (
                        <circle r="5" fill="none" stroke="#3B82F6" strokeWidth="1.2">
                          <animate attributeName="r" from="4" to="16" dur="2.4s" repeatCount="indefinite" begin={`${(h.lon % 3).toFixed(1)}s`} />
                          <animate attributeName="opacity" from="0.9" to="0" dur="2.4s" repeatCount="indefinite" begin={`${(h.lon % 3).toFixed(1)}s`} />
                        </circle>
                      )}
                      <circle r={on ? 7 : 5} fill="#3B82F6" fillOpacity="0.3" className="transition-all" />
                      <circle r={on ? 3.6 : 2.8} fill="#F5F7FA" filter="url(#glow)" className="transition-all" />
                      <text x="8" y="-7" fontSize="8.5" fontFamily="var(--font-mono)" fill="#F5F7FA" fillOpacity={on ? 1 : 0.65}>
                        {h.id}
                      </text>
                    </g>
                  );
                })}
              </svg>

              {/* Legenda / detalhe do hub */}
              <div className="pointer-events-none mt-3 rounded-xl border border-snow/10 bg-ink/75 p-4 backdrop-blur md:absolute md:left-8 md:top-8 md:mt-0 md:w-56">
                {activeHub ? (
                  <>
                    <div className="font-mono text-[10px] uppercase tracking-[0.2em] text-volt">Hub {activeHub.id}</div>
                    <div className="mt-1 text-lg font-bold">{activeHub.city} · {activeHub.uf}</div>
                    <div className="mt-3 grid grid-cols-2 gap-2 text-xs text-snow/60">
                      <div><div className="text-xl font-bold text-snow">{activeHub.yard}</div>no pátio</div>
                      <div><div className="text-xl font-bold text-snow">{activeHub.out}</div>saídas hoje</div>
                    </div>
                  </>
                ) : (
                  <>
                    <div className="font-mono text-[10px] uppercase tracking-[0.2em] text-snow/45">Malha ativa</div>
                    <div className="mt-1 text-lg font-bold">{HUBS.length} hubs · {ROUTES.length} rotas</div>
                    <p className="mt-2 text-xs text-snow/50">Passe o cursor ou toque em um hub para ver a operação.</p>
                  </>
                )}
              </div>
            </div>

            {/* Indicadores */}
            <div className="flex flex-col">
              <div className="grid grid-cols-3 border-b border-snow/[0.06]">
                {[
                  [today.toLocaleString("pt-BR"), "Entregas hoje"],
                  [String(transit), "Em trânsito"],
                  ["98,7%", "No prazo"],
                ].map(([v, l]) => (
                  <div key={l} className="border-r border-snow/[0.06] p-5 last:border-r-0 md:p-6">
                    <div className="text-2xl font-bold tabular-nums tracking-tight md:text-4xl">{v}</div>
                    <div className="mt-1 text-[11px] uppercase tracking-wider text-snow/45">{l}</div>
                  </div>
                ))}
              </div>
              <div className="p-5 md:p-6">
                <div className="mb-3 flex items-center justify-between text-[11px] uppercase tracking-[0.2em] text-snow/45">
                  <span>Entregas recentes</span>
                  <span className="font-mono normal-case tracking-normal text-snow/35">atualiza a cada 3s</span>
                </div>
                <ul className="divide-y divide-snow/[0.06]">
                  {deliveries.map((d, i) => (
                    <li key={d.id} className={`flex items-center justify-between gap-3 py-3.5 text-sm transition-colors duration-700 ${i === 0 && motion ? "bg-volt/[0.04]" : ""}`}>
                      <div className="min-w-0">
                        <div className="font-mono text-xs text-snow/45">{d.id}</div>
                        <div className="truncate text-snow/90">{d.route}</div>
                      </div>
                      <div className="flex shrink-0 items-center gap-3">
                        <span className="hidden font-mono text-xs text-snow/45 sm:inline">{d.eta}</span>
                        <span className={`rounded-full px-2.5 py-1 text-[11px] font-semibold ${TONES[d.tone]}`}>{d.status}</span>
                      </div>
                    </li>
                  ))}
                </ul>
              </div>
              <div className="mt-auto border-t border-snow/[0.06] p-5 md:p-6">
                <div className="mb-3 flex justify-between text-[11px] uppercase tracking-[0.2em] text-snow/45">
                  <span>Volume semanal (t)</span>
                  <span className="text-emerald-300">+12%</span>
                </div>
                <div className="flex h-24 items-end gap-2">
                  {[42, 58, 51, 66, 72, 61, 84].map((h, i) => (
                    <span key={i} className="flex-1 rounded-t-md bg-gradient-to-t from-volt/20 to-volt" style={{ height: `${h}%` }} />
                  ))}
                </div>
                <div className="mt-2 flex justify-between font-mono text-[10px] text-snow/35">
                  {["S", "T", "Q", "Q", "S", "S", "D"].map((d, i) => <span key={i} className="flex-1 text-center">{d}</span>)}
                </div>
              </div>
            </div>
          </div>
        </Reveal>
        <p className="mt-4 text-xs text-snow/40">* Painel e dados meramente ilustrativos.</p>

        {/* Faixa com imagem da cabine + recursos */}
        <div className="mt-20 grid items-stretch gap-4 md:mt-28 lg:grid-cols-[1.2fr_1fr]">
          <Reveal className="relative min-h-[420px] overflow-hidden rounded-[24px] border border-snow/[0.08]">
            <Image src="/images/tech-cab.jpg" alt="Painel da cabine com navegação conectada" fill sizes="(max-width: 1024px) 100vw, 55vw" className="object-cover" />
            <div aria-hidden className="absolute inset-0 bg-gradient-to-tr from-ink/80 via-transparent to-transparent" />
            <div className="absolute bottom-6 left-6 rounded-full border border-snow/15 bg-ink/50 px-4 py-2 font-mono text-[11px] uppercase tracking-[0.2em] text-snow/80 backdrop-blur">
              Telemetria embarcada
            </div>
          </Reveal>
          <div className="grid gap-4 sm:grid-cols-2">
            {FEATURES.map(([t, d], i) => (
              <Reveal key={t} delay={i * 90} className="rounded-[24px] border border-snow/[0.08] bg-gradient-to-br from-petrol/50 to-ink p-7">
                <span className="font-mono text-xs text-volt">0{i + 1}</span>
                <h3 className="mt-8 text-xl font-bold">{t}</h3>
                <p className="mt-2 text-sm leading-relaxed text-snow/55">{d}</p>
              </Reveal>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}
