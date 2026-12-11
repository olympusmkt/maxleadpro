import { Logo } from "./SiteHeader";

export default function SiteFooter() {
  return (
    <footer className="border-t border-snow/[0.06] bg-ink px-6 pb-10 pt-20 md:px-10">
      <div className="mx-auto grid max-w-7xl gap-12 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
        <div>
          <Logo />
          <p className="mt-5 max-w-xs text-sm leading-relaxed text-snow/50">Movemos o que impulsiona o mundo. Transporte rodoviário de cargas e soluções logísticas integradas.</p>
        </div>
        <FooterCol title="Navegação" links={[["Soluções", "#solucoes"], ["Estrutura", "#estrutura"], ["Tecnologia", "#tecnologia"], ["Cotação", "#cotacao"]]} />
        <FooterCol title="Soluções" links={[["Transporte rodoviário", "#solucoes"], ["Cargas fracionadas", "#solucoes"], ["Cargas dedicadas", "#solucoes"], ["Gestão integrada", "#solucoes"]]} />
        <div>
          <h3 className="mb-4 text-xs font-semibold uppercase tracking-[0.2em] text-snow/40">Contato</h3>
          <address className="space-y-2 text-sm not-italic text-snow/70">
            <p>(11) 4000-0000</p>
            <p>contato@nexologistics.example</p>
            <p>Rod. Anhanguera, km 000<br />Campinas · SP</p>
          </address>
        </div>
      </div>
      <div aria-hidden className="mx-auto mt-20 max-w-7xl select-none overflow-hidden">
        <div className="bg-gradient-to-b from-snow/[0.14] to-snow/0 bg-clip-text text-center text-[24vw] font-extrabold leading-[0.8] tracking-tightest text-transparent md:text-[19vw] xl:text-[17rem]">
          NEXO
        </div>
      </div>
      <div className="mx-auto mt-6 flex max-w-7xl flex-col justify-between gap-3 border-t border-snow/[0.06] pt-8 text-xs text-snow/35 md:flex-row">
        <p>© {new Date().getFullYear()} NEXO LOGISTICS — empresa fictícia para demonstração.</p>
        <p>Contatos e indicadores ilustrativos.</p>
      </div>
    </footer>
  );
}

function FooterCol({ title, links }: { title: string; links: [string, string][] }) {
  return (
    <div>
      <h3 className="mb-4 text-xs font-semibold uppercase tracking-[0.2em] text-snow/40">{title}</h3>
      <ul className="space-y-2 text-sm text-snow/70">
        {links.map(([l, h]) => (
          <li key={l}><a href={h} className="transition hover:text-snow">{l}</a></li>
        ))}
      </ul>
    </div>
  );
}
