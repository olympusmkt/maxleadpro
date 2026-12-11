---
name: Animações GSAP
description: Coreografia avançada de scroll e movimento com GSAP 3 e ScrollTrigger (pin, scrub, trilhas horizontais, reveals em máscara e SVG draw) no padrão Flagship R$ 5.000+ com respeito a prefers-reduced-motion.
---

# Animações GSAP · Contrato Flagship R$ 5.000+ (Estilo 06)

Esta skill governa o **Estilo 06 (`estilo-gsap`)** e toda coreografia avançada de scroll do MaxLeadPro. Consulte sempre `../CONTRATO-FLAGSHIP-5K.md`.

## Assinatura Visual & Mecânica Dominante
- **Palco:** Obsidian arquitetônico (`#0B0D0C`) com acento metálico/setorial, linhas hairlines de precisão e contraste impecável.
- **Coreografia obrigatória (GSAP 3 + ScrollTrigger + `gsap.matchMedia()`):**
  1. **Hero Cinético em Máscara:** linhas do H1 sobem através de máscara (`overflow: hidden` / `clip-path`) encadeadas com badge, subtítulo, CTAs magnéticos e zoom sutil da mídia de fundo ligado ao scroll (`scrub`).
  2. **Dor & Consequência com Contraponto Sticky:** coluna esquerda fixa com progresso numérico (`01 → 04`) enquanto os atos de dor/consequência entram com reveal em cortina e escala controlada.
  3. **Trilha Horizontal Pinada em Solução/Serviços (`pin: true, scrub: 1` no Desktop):** o visitante rola verticalmente e o palco desliza horizontalmente por painéis editoriais largos de cada serviço real do Sniffer/Playbook, com barra de progresso contínua. No mobile (`max-width: 959px`), converte-se em carrossel/pilha tátil limpa sem overflow.
  4. **Linha SVG Desenhada no Scroll em Autoridade/Processo:** `<path>` SVG com `stroke-dashoffset` sincronizado ao `ScrollTrigger` (`scrub: 0.6`), acendendo marcos reais de experiência e credenciais.
  5. **Micro-interações Táteis & 60fps:** botões com resposta magnética sutil no desktop, transições exclusivamente em GPU (`transform`, `opacity`, `clip-path`).

## Regras Anti-2014 (Obrigatório)
- Proibido usar apenas `fade-in` genérico ou empilhar 3 cards quadrados iguais.
- Proibido `overflow-x: hidden` em ancestrais de elementos pinados/sticky (usar `overflow-x: clip`).
- Sempre encerrar com `prefers-reduced-motion: reduce` desativando `pin`/`scrub` e mantendo 100% dos blocos visíveis.
- Preservar todos os 9 blocos do `PlaybookSectionBuilder` (14 setores), `data-section-type`, compliance do conselho e `pbWaFloat`.
