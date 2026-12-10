# Identidade Visual — MaxLeadPro Editorial Executive Warm

> Versão 1.0 · Aplicada no painel admin, autenticação e landing pública.
> As landing pages geradas para clientes **não** usam esta identidade: elas
> preservam a marca e a paleta de cada cliente.

---

## 1. Conceito

O MaxLeadPro é um **Growth OS**: capta, qualifica, gera presença digital,
prospecta e fecha. A identidade precisava transmitir três coisas ao mesmo
tempo:

1. **Inteligência** — dados, score, ranking, IA.
2. **Execução** — funil, cadência, contrato, receita.
3. **Premium** — uma operação séria, humana e sofisticada.

A direção escolhida é **Editorial Executive Warm**: grafite quente, cobre e
âmbar, tipografia serifada de revista e microinterações discretas. O resultado
é um "cockpit editorial" — imersivo sem ser barulhento, premium sem ser frio.

### Metáfora visual

- **Cobre** = oportunidade, calor comercial, movimento.
- **Âmbar** = sinal, destaque, inteligência aplicada.
- **Grafite quente** = profundidade, foco, sofisticação.
- **Hairlines e grid** = precisão, método, auditoria.

---

## 2. Paleta

### Superfícies

| Token | Hex | Uso |
| --- | --- | --- |
| `--bg-main` | `#0B0907` | Fundo global |
| `--bg-surface` | `#110D0A` | Barras e superfícies secundárias |
| `--bg-card` | `#16110D` | Cards |
| `--bg-card-hover` | `#1D1711` | Hover de cards |
| `--bg-card-elevated` | `#221A14` | Toasts e elevação |
| `--bg-input` | `#100C09` | Inputs e áreas de código |

### Marca

| Token | Hex | Uso |
| --- | --- | --- |
| `--primary` | `#C8794A` | CTA, foco, links, marca |
| `--primary-hover` | `#D98E5F` | Hover do primário |
| `--primary-deep` | `#A95F36` | Gradientes e profundidade |
| `--primary-ink` | `#1A120C` | Texto sobre cobre (contraste) |
| `--accent` | `#E7B26A` | Destaques, ícones ativos, números |
| `--accent-deep` | `#C98F4C` | Gradientes de âmbar |

### Semânticos

| Token | Hex | Uso |
| --- | --- | --- |
| `--success` | `#86B08A` | Sucesso, fechado, base limpa |
| `--warning` | `#E0A23E` | Atenção, proposta, pendência |
| `--danger` | `#D86B5A` | Erro, exclusão, risco |
| `--info` | `#8FAEBF` | Informação neutra |
| `--orange` | `#D98E5F` | Acento intermediário |

### Texto e borda

| Token | Hex / valor | Uso |
| --- | --- | --- |
| `--text-primary` | `#F6EFE4` | Texto principal |
| `--text-secondary` | `#C6B8A8` | Texto de apoio |
| `--text-muted` | `#948575` | Legendas e metadados |
| `--border-color` | `rgba(235,216,192,.12)` | Divisórias |
| `--border-strong` | `rgba(235,216,192,.22)` | Controles e foco |

> **Contraste:** o primário cobre usa texto escuro (`--primary-ink`) em botões.
> Nunca usar branco puro sobre cobre para texto pequeno. Branco/creme é para
> superfícies escuras.

---

## 3. Tipografia

| Papel | Fonte | Uso |
| --- | --- | --- |
| Display | **Instrument Serif** | Títulos de página, hero, números de KPI, títulos de card |
| Interface | **Inter** | Corpo, formulários, tabelas, botões, labels |
| Dados | **JetBrains Mono** | Código, console, chaves, códigos de exclusão |

### Regras

- Display sempre em `font-weight: 400`; o itálico é reservado para ênfase
  editorial (ex.: "Prospecção em *piloto automático*").
- Títulos de página entre `1.8rem` e `2.2rem` no desktop.
- Micro-labels em caixa alta, `letter-spacing` entre `.08em` e `.18em`.
- Números de KPI em serifado, sem negrito, para manter o tom editorial.
- Botões em Inter 600/700 — nunca em serifada.

---

## 4. Componentes

### Shell 2.0 — Command Center

- Sidebar de 300px com marca, seletor de agência, busca global, CTA de
  captação, grupos de navegação e rodapé com status + usuário.
- Grupos: **Visão geral · Operação · Inteligência & receita · Sistema**.
- Os cinco passos da jornada usam números no lugar de ícones.
- Sidebar recolhível em desktop (88px), com estado persistido em
  `localStorage` (`mlp-sidebar-collapsed`).
- Em telas menores que 1024px, a sidebar vira drawer com backdrop.
- Topbar com kicker contextual, título, subtítulo, busca, status da base,
  ações da página e menu do usuário.
- Barra de contexto com a jornada de 5 etapas (concluído/atual/próximo) ou
  atalhos rápidos em telas fora da jornada.

### Command palette

- Atalho `Ctrl+K` / `Cmd+K` abre a busca global.
- Navegação por setas, `Enter` para abrir e `Esc` para fechar.
- Resultados agrupados em **Navegação** e **Ações rápidas**.
- Itens incluem rotas, captação, geração de página, kanban, contrato,
  exportação CSV e landing pública.
- Implementação em JavaScript puro no shell, sem dependência externa.

### User menu

- Avatar + nome + papel no topbar.
- Dropdown com página inicial, treinamento e sair.
- Botão de saída também no rodapé da sidebar.

### Dashboard 2.0

- Hero editorial com saudação, resumo do dia e próximo movimento sugerido.
- Anel de pulso com score médio, conversão, cobertura de páginas e
  duplicatas.
- Cinco cards de pilar com ícone, valor, metadados e barra de progresso.
- Funil comercial em barras por etapa (sem depender de Chart.js).
- Donut de consciência construído com `conic-gradient`.
- Fila prioritária de leads com tier e score.
- Receita e contratos com MRR, ARR, pipeline, ticket e status da base.
- Páginas recentes, atividade recente e atalhos de próximos movimentos.

### Cards

- Gradiente sutil de superfície + hairline superior em âmbar.
- Hover eleva a borda para cobre, sem sombras exageradas.
- KPI cards (`stat-card`) são verticais: ícone, label, valor e meta.
- Painéis do dashboard usam `.panel`, com título serifado e link de ação.
- Componentes específicos: `.metric-card`, `.funnel-board`, `.donut`,
  `.priority-list`, `.timeline`, `.quick-card`, `.page-mini`.

### Botões

- **Primário:** gradiente cobre com texto escuro e brilho interno.
- **Secundário:** superfície translúcida com borda quente.
- **Fantasma:** sem borda, para ações terciárias.
- **Semânticos:** sucesso/atenção/perigo com texto escuro quando o fundo é
  claro o suficiente.

### Formulários

- Inputs em `--bg-input`, borda forte e foco em cobre com anel suave.
- Labels em Inter 600, `0.78rem`.
- Placeholder em `--text-muted`.

### Tabelas

- Cabeçalho em caixa alta com tracking.
- Linhas com divisor quase invisível.
- Hover em lavagem de cobre.

### Feedbacks

- Badges em pílula com fundo semântico suave.
- Alertas com borda e texto na cor semântica.
- Toasts elevados com sombra quente.
- Loader com spinner cobre/âmbar.

---

## 5. Movimento

- Transições padrão: `0.22s cubic-bezier(0.4, 0, 0.2, 1)`.
- Hover de KPI: `translateY(-3px)`.
- Pulso de "ao vivo" na landing: 2.2s, apenas em pontos pequenos.
- `prefers-reduced-motion` desliga animações e transições.

---

## 6. Acessibilidade

- Todo texto principal atende contraste AA sobre `--bg-main`.
- Foco visível com contorno âmbar de 2px e offset de 2px.
- Botões primários usam texto escuro para manter contraste.
- Ícones decorativos usam `aria-hidden="true"`.
- A landing mantém hierarquia `h1 → h2 → h3` e landmarks `nav/main/footer`.

---

## 7. Onde a identidade vive

| Arquivo | Papel |
| --- | --- |
| `public/css/custom-admin.css` | Design system do painel + shell de autenticação + shell 2.0 |
| `public/css/landing.css` | Landing pública |
| `resources/views/layouts/admin.blade.php` | Shell do painel, navegação, command palette e menu do usuário |
| `resources/views/admin/dashboard.blade.php` | Dashboard 2.0 |
| `resources/views/layouts/guest.blade.php` | Shell de login/registro |
| `resources/views/welcome.blade.php` | Landing pública |
| `public/images/favicon.svg` | Marca/favicon |
| `app/Services/LeadIntelligenceService.php` | Cores de awareness e tier |
| `app/Services/TrainingCurriculumService.php` | Cores de ranks e módulos |

### Regra de ouro

Antes de adicionar uma cor nova, use um token existente. Se precisar de uma
variação, crie um token semântico no `:root` — não espalhe hex pelo Blade.

---

## 8. O que não fazer

- Não usar roxo/ciano como cor de marca (identidade anterior).
- Não usar branco puro em texto sobre cobre.
- Não aplicar esta paleta nas landing pages geradas para clientes.
- Não criar gradientes arco-íris ou sombras neon.
- Não usar Instrument Serif em botões, tabelas ou textos longos.
- Não esconder foco de teclado.
