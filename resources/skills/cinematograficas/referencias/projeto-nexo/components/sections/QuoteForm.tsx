"use client";

import { useState, type FormEvent } from "react";
import Image from "next/image";
import Reveal from "./Reveal";
import Parallax from "./Parallax";

// Sem backend: a cotação é montada como mensagem e aberta no WhatsApp
// configurado em NEXT_PUBLIC_WHATSAPP_NUMBER. Nada é "registrado" no site.

const WHATSAPP = (process.env.NEXT_PUBLIC_WHATSAPP_NUMBER || "").replace(/\D/g, "");
const CARGO_TYPES = ["Carga fracionada", "Carga dedicada (lotação)", "Refrigerada", "Carga de alto valor", "Outra"];

type Fields = { nome: string; empresa: string; telefone: string; origem: string; destino: string; tipo: string; mensagem: string };
const EMPTY: Fields = { nome: "", empresa: "", telefone: "", origem: "", destino: "", tipo: "", mensagem: "" };

function maskPhone(v: string) {
  const d = v.replace(/\D/g, "").slice(0, 11);
  if (d.length <= 2) return d;
  if (d.length <= 6) return `(${d.slice(0, 2)}) ${d.slice(2)}`;
  if (d.length <= 10) return `(${d.slice(0, 2)}) ${d.slice(2, 6)}-${d.slice(6)}`;
  return `(${d.slice(0, 2)}) ${d.slice(2, 7)}-${d.slice(7)}`;
}

export default function QuoteForm() {
  const [f, setF] = useState<Fields>(EMPTY);
  const [error, setError] = useState("");
  const [opened, setOpened] = useState(false);
  const set = (k: keyof Fields) => (e: { target: { value: string } }) =>
    setF((s) => ({ ...s, [k]: k === "telefone" ? maskPhone(e.target.value) : e.target.value }));

  function submit(e: FormEvent) {
    e.preventDefault();
    if (!WHATSAPP) {
      setError("Este é um site de demonstração. Nenhuma solicitação foi enviada.");
      return;
    }
    if (f.telefone.replace(/\D/g, "").length < 10) {
      setError("Informe um telefone com DDD.");
      return;
    }
    setError("");
    const text = [
      "*Solicitação de cotação — NEXO LOGISTICS*",
      "",
      `*Nome:* ${f.nome}`,
      `*Empresa:* ${f.empresa}`,
      `*Telefone:* ${f.telefone}`,
      `*Origem:* ${f.origem}`,
      `*Destino:* ${f.destino}`,
      `*Tipo de carga:* ${f.tipo}`,
      f.mensagem && `*Mensagem:* ${f.mensagem}`,
    ]
      .filter(Boolean)
      .join("\n");
    window.open(`https://wa.me/${WHATSAPP}?text=${encodeURIComponent(text)}`, "_blank", "noopener");
    setOpened(true);
  }

  return (
    <section id="cotacao" className="relative overflow-hidden bg-ink px-6 py-28 md:px-10 md:py-40">
      <Parallax className="!absolute inset-0" amount={8}>
        <Image src="/images/quote-bg.jpg" alt="" fill sizes="100vw" className="object-cover opacity-90" />
      </Parallax>
      <div aria-hidden className="absolute inset-0 bg-gradient-to-r from-ink via-ink/80 to-ink/20" />
      <div aria-hidden className="absolute inset-x-0 top-0 h-48 bg-gradient-to-b from-ink to-transparent" />
      <div aria-hidden className="absolute inset-x-0 bottom-0 h-48 bg-gradient-to-t from-ink to-transparent" />
      <div className="relative mx-auto grid max-w-7xl gap-16 lg:grid-cols-[1fr_1.15fr]">
        <Reveal>
          <p className="mb-5 font-mono text-[11px] uppercase tracking-[0.35em] text-volt">Solicite uma cotação</p>
          <h2 className="text-5xl font-extrabold leading-[0.92] tracking-tightest md:text-8xl">Conte para onde <span className="text-snow/40">sua carga precisa ir.</span></h2>
          <p className="mt-6 max-w-md text-snow/60">
            Preencha os dados e continue a conversa direto com nosso time comercial pelo WhatsApp. Você recebe a proposta no
            mesmo canal.
          </p>
          <ul className="mt-10 space-y-4 text-sm text-snow/70">
            {["Resposta em horário comercial", "Proposta com prazo e condições", "Sem compromisso"].map((t) => (
              <li key={t} className="flex items-center gap-3">
                <span className="flex h-5 w-5 items-center justify-center rounded-full bg-volt/15 text-[11px] text-volt">✓</span>
                {t}
              </li>
            ))}
          </ul>
        </Reveal>

        <Reveal delay={120}>
          <form onSubmit={submit} className="rounded-[28px] border border-snow/[0.1] bg-ink/55 p-6 shadow-[0_40px_120px_-40px_rgba(0,0,0,0.8)] backdrop-blur-2xl md:p-10" noValidate={false}>
            <div className="grid gap-4 sm:grid-cols-2">
              <Field label="Nome" id="nome">
                <input id="nome" required autoComplete="name" className="field" value={f.nome} onChange={set("nome")} placeholder="Seu nome" />
              </Field>
              <Field label="Empresa" id="empresa">
                <input id="empresa" required autoComplete="organization" className="field" value={f.empresa} onChange={set("empresa")} placeholder="Razão social ou nome fantasia" />
              </Field>
              <Field label="Telefone" id="telefone">
                <input id="telefone" required type="tel" inputMode="tel" autoComplete="tel" className="field" value={f.telefone} onChange={set("telefone")} placeholder="(11) 99999-9999" />
              </Field>
              <Field label="Tipo de carga" id="tipo">
                <div className="relative">
                  <select id="tipo" required className="field appearance-none pr-10" value={f.tipo} onChange={set("tipo")}>
                    <option value="" disabled>Selecione</option>
                    {CARGO_TYPES.map((t) => (
                      <option key={t} value={t} className="bg-ink">{t}</option>
                    ))}
                  </select>
                  <span aria-hidden className="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-snow/40">▾</span>
                </div>
              </Field>
              <Field label="Origem" id="origem">
                <input id="origem" required className="field" value={f.origem} onChange={set("origem")} placeholder="Cidade / UF" />
              </Field>
              <Field label="Destino" id="destino">
                <input id="destino" required className="field" value={f.destino} onChange={set("destino")} placeholder="Cidade / UF" />
              </Field>
              <Field label="Mensagem" id="mensagem" className="sm:col-span-2">
                <textarea id="mensagem" rows={4} className="field resize-none" value={f.mensagem} onChange={set("mensagem")} placeholder="Peso, volume, frequência, prazos…" />
              </Field>
            </div>
            {error && <p role="alert" className="mt-4 text-sm text-amber-300">{error}</p>}
            {opened && !error && (
              <p role="status" className="mt-4 text-sm text-snow/60">
                Abrimos o WhatsApp com sua mensagem pronta. Envie por lá para concluir o contato.
              </p>
            )}
            <button type="submit" className="mt-6 inline-flex w-full items-center justify-center gap-3 rounded-full bg-volt px-7 py-4 text-sm font-semibold text-white transition hover:bg-blue-500 sm:w-auto">
              Continuar no WhatsApp <span aria-hidden>→</span>
            </button>
            <p className="mt-4 text-xs text-snow/40">Os dados não são armazenados neste site; eles seguem apenas na mensagem que você enviar.</p>
          </form>
        </Reveal>
      </div>
    </section>
  );
}

function Field({ label, id, className = "", children }: { label: string; id: string; className?: string; children: React.ReactNode }) {
  return (
    <div className={className}>
      <label htmlFor={id} className="mb-2 block text-xs font-medium uppercase tracking-[0.15em] text-snow/55">{label}</label>
      {children}
    </div>
  );
}
