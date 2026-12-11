# Contrato Visual & Coreografia — Padrão Flagship R$ 5.000+ (Anti-2014)

> Este contrato rege **todos os 6 Estilos Oficiais Flagship** e qualquer criação ou refinamento no MaxLead AI Studio.
> Ele existe por uma única razão: **eliminar definitivamente a aparência de site estático de 2014** e garantir entregáveis nível Awwwards / Apple que justifiquem ticket de **R$ 5.000+**.

---

## 1. Proibições Absolutas (Anti-Genérico / Anti-2014)

Qualquer layout ou código que viole um destes itens é considerado **reprovado**:

1. **Zero empilhamento monótono:** Proibido repetir o mesmo padrão "título centralizado + 3 cards retangulares iguais com borda cinza" em seções consecutivas.
2. **Zero fade-in preguiçoso como única animação:** `opacity: 0 → 1` isolado não é coreografia. A cada rolagem, um elemento real do palco precisa responder (escala, máscara `clip-path`, parallax, deslocamento horizontal pinado, progresso SVG, morph de mídia ou mudança de atmosfera).
3. **Zero elementos mortos invisíveis:** Nunca deixar conteúdo preso em `opacity: 0` se o script falhar ou antes do scroll disparar; sempre garantir fallback seguro e `prefers-reduced-motion`.
4. **Zero quebra de `position: sticky`:** Proibido `overflow-x: hidden` em `html`, `body` ou ancestrais de elementos sticky/pinados. Usar sempre `overflow-x: clip`.
5. **Zero estética "template Bootstrap":** Sem caixas pesadas repetitivas, sem ícones genéricos em círculos coloridos idênticos, sem gradientes neon aleatórios fora da paleta do setor/cliente.
6. **Zero invenção de provas:** Nunca fabricar depoimentos, prêmios, números de clientes ou registros de classe (`OAB`, `CRO`, `CRP`, `CRM/RQE`, `CAU`, `CRECI`, `CRC`, `CREFITO`, `CRN`, `CRMV`, `CREA`).
7. **Zero jargão de bastidor no frontend:** Nunca exibir ao visitante final rótulos internos de framework/roteiro como `"Cena 01"`, `"Capítulo 02"`, `"Ato 03"`, `"Passo"`, `"Diagnóstico de Dor"` ou nome técnico de estilo/template. A marcação estrutural fica exclusivamente nos atributos `data-section-type`, `data-section-order`, `data-sector` e comentários `<!-- AI-SECTION -->` para o backend e auditoria.

---

## 2. Requisitos Técnicos Obrigatórios (Padrão R$ 5.000+)

1. **Coreografia GSAP 3 + ScrollTrigger real:**
   - Usar `gsap.registerPlugin(ScrollTrigger)` + `gsap.matchMedia()` para separar comportamento Desktop (`min-width: 960px`) e Mobile (`max-width: 959px`).
   - Pelo menos **3 interações reais vinculadas ao scroll (`scrub`)** por página (ex.: palco hero com scale/clip-path, cena pinada de capítulos ou trilha horizontal, desenho de linha/progresso SVG, parallax multi-camada).
2. **Direção de Arte Editorial / Awwwards:**
   - Tipografia display expressiva com `clamp()` fluido, tracking calibrado (`-0.03em` a `-0.04em` em títulos grandes), contraste tipográfico forte entre display, subtítulo, metadado mono e corpo.
   - Composição assimétrica intencional (40/60, 35/65, colunas sticky, índices numerados `01 / 02 / 03`, respiro generoso).
   - Contraste WCAG garantido (usando `contrastColor()` / `readableAccent()` e scrims graduais sobre fotos/vídeos).
3. **Performance 60fps & Mobile-First Real:**
   - Animar exclusivamente propriedades compostas por GPU (`transform`, `opacity`, `clip-path`, `stroke-dashoffset`).
   - Mobile pensado como experiência tátil própria (nada de desktop espremido ou trilha horizontal quebrando viewport).
   - Respeito integral a `@media (prefers-reduced-motion: reduce)`.
4. **Compatibilidade 100% com o Playbook (14 Setores) e Sniffer:**
   - Renderizar todos os 9 blocos do `PlaybookSectionBuilder` preservando `data-sector`, `data-section-type` (`hero`, `dor`, `influenciar_dor`, `services_grid`, `about_credentials`, prova social / `ethics_trust` / `portfolio_gallery` / `property_showcase`, `faq_accordion`, fechamento `final_cta` / `map_location` / `briefing_form` / `owner_capture`, `footer`) e o botão flutuante WhatsApp (`pbWaFloat`).
   - Consumir dados reais do Lead/Sniffer (`NOME_EMPRESA`, `SERVICO_CARD_*`, fotos reais, paleta real, registro profissional).

---

## 3. Matriz de Assinatura Única dos 6 Estilos Flagship

Cada estilo tem uma mecânica de scroll e direção de arte inconfundível:

| Estilo | Slug | Assinatura Visual & Mecânica Dominante |
|---|---|---|
| **01 · Editorial Monográfico** | `estilo-editorial` | Papel marfim/obsidiana, tipografia display em máscara (`clip-path`), índice pautado interativo com preview magnético de imagem, coluna sticky de leitura e transição de atmosfera por ato. |
| **02 · Cinematográfico Widescreen** | `estilo-cinematografico` | Abertura film-stage widescreen com letterbox dinâmico que expande para full-bleed no scroll (`scrub`), palco pinado de frames/vídeo com HUD de capítulos e cortes cinematográficos entre cenas. |
| **03 · Scroll Craft Dimensional** | `estilo-scroll-craft` | Hero multi-plano em 3 camadas parallax reais, palco split-screen pinado onde a mídia faz morph/scale contínuo de Dor → Solução, e rail lateral vertical sincronizado ao progresso. |
| **04 · Mouse-Scrub Interativo** | `estilo-mouse-scrub` | Backdrop cinematográfico guiado pelo cursor X/Y (com fallback scroll/touch no mobile) + atos opacos de alto contraste com reveal em cortina (`clip-path`) e tipografia cinética. |
| **05 · MotionSites 3D Bento** | `estilo-motionsites` | Obsidian de precisão com iluminação reativa ao cursor, bento grid assimétrico com tilt 3D real, morph interativo de abas/serviços e profundidade em camadas. |
| **06 · GSAP ScrollTrigger Puro** | `estilo-gsap` | Entrada split-text cinética no hero, trilha horizontal pinada (`scrub: 1`) para Solução/Serviços, linha SVG desenhada em tempo real no scroll em Autoridade e micro-interações táteis. |
