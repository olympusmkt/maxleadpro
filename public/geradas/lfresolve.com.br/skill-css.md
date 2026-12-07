# Skill Fragmentada: CSS (Estilos e Layout LF Resolve)

**Quando usar:** Para qualquer alteração visual, layout, 3D ou responsividade (arquivos `lf-resolve.css` e `phantom-x9.css`).

**Padrões do Projeto:**
- **Variáveis (`:root`):**
  - Paleta restrita: `--bg-dark`, `--bg-darker`, `--gold`, `--gold-bright`, `--white`, `--gray`, `--gray-muted`, `--purple-light`, `--navy`.
  - Fontes: `--font-main` (Outfit/Montserrat), `--font-mono` (Space Mono).
- **Responsividade (Mobile-First approach no grid, Media Queries para ajustes):**
  - Usar sempre `display: grid; gap: 20px; grid-template-columns: 1fr;` e escalar com `@media (min-width: 768px)` e `@media (min-width: 1024px)`.
- **Efeitos 3D e Neomorfismo:**
  - O projeto utiliza cards complexos com `transform-style: preserve-3d;`, `transform: rotateX(...) rotateY(...)`. Mantenha a estrutura dos containers `.stage-3d-wrap` e `.stage-3d-card`.
- **Animações (Keyframes):**
  - As animações são controladas via CSS nativo (ex: `@keyframes marquee`, `@keyframes float`). Use transitions para hovers (ex: `transition: all 0.3s ease`).

**Regras Críticas:**
- Modificações de padding/margin devem ser em `px` ou `rem`, respeitando o overflow do container (use `overflow: hidden;` nas seções quando necessário para prevenir quebra no mobile horizontal).
- Z-index: modais usam `z-index: 99999;`, headers fixos `z-index: 1000;`. Não sobreponha sem necessidade.
- Nunca adicione Tailwind ou Bootstrap. Vanilla CSS puro.