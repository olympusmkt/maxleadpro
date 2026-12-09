# Diretrizes globais de landing pages (todos os setores)

Estas regras valem para **qualquer modelo** (nativo ou Premium Cinematográfico),
para copy, layout, imagens e ajustes pedidos no chat do AI Studio.

## Layout & grid

- Container máximo de **1200px a 1280px** (`max-w-7xl`), com padding lateral
  consistente.
- Padding vertical generoso entre seções: **64px a 96px** (`py-16`/`py-24`).
- Respiro visual consistente; não comprimir seções para "caber tudo".

## Hierarquia tipográfica

- **Setores tradicionais/de autoridade** (advocacia, saúde/medicina,
  arquitetura, contabilidade): títulos em serifada elegante (Playfair Display,
  Cormorant, Lora) + corpo em sans-serif limpa (Inter, Plus Jakarta Sans).
- **Setores modernos/dinâmicos** (odontologia, estética, psicologia, beleza,
  imóveis, fisioterapia, nutrição, veterinária, construção e educação):
  títulos e corpo em sans-serif geométrica/humanista (Plus Jakarta Sans,
  DM Sans, Outfit).

## CTAs

- Alto contraste em relação ao fundo da seção.
- Bordas arredondadas consistentes (`rounded-lg` ou `rounded-full`).
- Microcopy orientada à ação e específica do setor.
- Link direto para WhatsApp ou rolagem suave até o formulário.
- Botão flutuante discreto de WhatsApp no canto inferior direito
  (`fixed bottom-6 right-6`).

## Responsividade

- Mobile-first: grids empilhados, menu colapsável (drawer/hamburger) e CTAs
  acessíveis sem necessidade de zoom.

## Regra de ouro de mídia

- **Nunca force fotos genéricas em seções analíticas/processuais.**
- Use as fotos reais do acervo **exclusivamente nos slots marcados como `[FOTO]`**
  no playbook do setor (hero, sobre, serviços/portfólio).
- Seções de processo, FAQ, diferenciais e credenciais usam ícones, números e
  painéis — não fotos de banco.
- Nunca invente depoimentos, prêmios, números, registros ou resultados.

## Ordem recomendada das seções

1. Hero com promessa específica + CTA principal.
2. Serviços/áreas de atuação/protocolos em cards.
3. Processo, metodologia ou etapas (3 a 4 passos).
4. Diferenciais ou tecnologia.
5. Sobre/profissional com credenciais e registro real.
6. Prova social ou portfólio real.
7. FAQ para quebra de objeções.
8. CTA final + rodapé com contato, endereço e registro profissional.

## Compliance por setor

- **Advocacia:** OAB — Provimento 205/2021; sem promessa de resultado,
  mercantilização ou sensacionalismo.
- **Odontologia:** CFO — sem antes/depois sem CRO e termos; sem preços ou
  parcelamentos de procedimentos clínicos.
- **Estética:** conselho de classe — biossegurança, credenciais e sem promessa
  de resultado.
- **Psicologia:** CFP — sem promessa de cura, escassez agressiva ou depoimentos
  de pacientes; sigilo.
- **Saúde/medicina:** CFM 2.336/2023 — CRM e RQE visíveis ao divulgar
  especialidade.
- **Beleza:** fotos reais dos trabalhos; não usar banco de imagens como se fosse
  do salão.
- **Arquitetura:** CAU real; portfólio e prêmios reais.
- **Imóveis:** CRECI obrigatório em todas as peças e no rodapé; dados reais.
- **Fisioterapia/Pilates:** CREFITO; sem promessa de cura, prazo de alta ou
  antes/depois sensacionalista.
- **Nutrição:** CRN; sem antes/depois, promessa de quilos/dias ou dieta genérica.
- **Veterinária/Pet:** CRMV; sem preços de procedimentos clínicos como promoção.
- **Contabilidade:** CRC; sem sonegação, isenção fiscal inexistente ou
  aliciamento ilegal.
- **Construção/Reformas:** CREA/CAU; segurança, cronograma e custos reais.
- **Educação/Cursos:** sem provas sociais ou taxas de aprovação inventadas.

Consulte `estrutura-por-setor.json` para a estrutura detalhada, os slots de
foto, o processo e o FAQ de cada setor.
