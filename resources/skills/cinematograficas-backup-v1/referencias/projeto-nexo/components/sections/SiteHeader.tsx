"use client";

import { useEffect, useState } from "react";

const NAV = [
  { href: "#solucoes", label: "Soluções" },
  { href: "#estrutura", label: "Estrutura" },
  { href: "#tecnologia", label: "Tecnologia" },
  { href: "#cotacao", label: "Contato" },
];

export function Logo({ className = "" }: { className?: string }) {
  return (
    <span className={`inline-flex items-center gap-2.5 ${className}`}>
      <svg viewBox="0 0 32 32" className="h-7 w-7" aria-hidden>
        <rect width="32" height="32" rx="8" fill="#3B82F6" />
        <path d="M9 23V9l14 14V9" fill="none" stroke="#F5F7FA" strokeWidth="2.6" strokeLinecap="round" strokeLinejoin="round" />
      </svg>
      <span className="text-[15px] font-extrabold tracking-[0.18em]">
        NEXO<span className="ml-1.5 font-medium text-snow/55">LOGISTICS</span>
      </span>
    </span>
  );
}

export default function SiteHeader() {
  const [solid, setSolid] = useState(false);
  const [open, setOpen] = useState(false);

  useEffect(() => {
    const film = document.getElementById("filme");
    const onScroll = () => {
      const end = film ? film.offsetTop + film.offsetHeight - window.innerHeight : 0;
      setSolid(window.scrollY > end - 40);
    };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  return (
    <header
      className={`fixed inset-x-0 top-0 z-50 transition-colors duration-500 ${solid || open ? "border-b border-snow/5 bg-ink/85 backdrop-blur-xl" : "bg-transparent"}`}
    >
      <div className="mx-auto flex h-16 max-w-7xl items-center justify-between px-6 md:h-20 md:px-10">
        <a href="#filme" aria-label="NEXO LOGISTICS — início">
          <Logo />
        </a>
        <nav aria-label="Principal" className="hidden items-center gap-9 text-sm text-snow/70 md:flex">
          {NAV.map((n) => (
            <a key={n.href} href={n.href} className="transition hover:text-snow">
              {n.label}
            </a>
          ))}
          <a href="#cotacao" className="rounded-full bg-snow px-5 py-2.5 font-semibold text-ink transition hover:bg-white">
            Cotação
          </a>
        </nav>
        <button
          type="button"
          className="relative h-10 w-10 md:hidden"
          aria-label={open ? "Fechar menu" : "Abrir menu"}
          aria-expanded={open}
          onClick={() => setOpen((v) => !v)}
        >
          <span className={`absolute left-2 right-2 h-px bg-snow transition ${open ? "top-1/2 rotate-45" : "top-[15px]"}`} />
          <span className={`absolute left-2 right-2 h-px bg-snow transition ${open ? "top-1/2 -rotate-45" : "top-[24px]"}`} />
        </button>
      </div>
      {open && (
        <nav aria-label="Principal (mobile)" className="flex flex-col gap-1 px-6 pb-6 md:hidden">
          {NAV.map((n) => (
            <a key={n.href} href={n.href} onClick={() => setOpen(false)} className="border-b border-snow/5 py-4 text-lg text-snow/85">
              {n.label}
            </a>
          ))}
        </nav>
      )}
    </header>
  );
}
