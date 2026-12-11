---
name: Animações GSAP
description: Coreografia avançada de scroll e movimento com GSAP 3 e ScrollTrigger (pin, scrub, trilhas horizontais, reveals escalonados e SVG draw) com respeito a prefers-reduced-motion.
---

# Animações GSAP (ScrollTrigger)

Use esta skill quando o projeto exigir coreografia de movimento precisa com **GSAP 3 + ScrollTrigger**:

## Padrões principais
1. **Entrada de Hero coreografada:** timeline GSAP encadeada (badge -> linhas do título -> subtítulo -> CTAs -> palco visual).
2. **Trilha horizontal pinada (`ScrollTrigger` pin + scrub):** seções de especialidades ou serviços que deslizam horizontalmente enquanto o usuário rola verticalmente no desktop (com fallback empilhado no mobile).
3. **Linha de processo desenhada no scroll:** progresso visual conectando etapas (`01 -> 02 -> 03`) sincronizado com `scrub`.
4. **Reveals escalonados (`stagger`):** cards e blocos entram com `y` suave e `opacity`, sem exagero nem layout shift.
5. **Acessibilidade obrigatória:** detectar `window.matchMedia('(prefers-reduced-motion: reduce)')` e desativar animações invasivas mantendo 100% do conteúdo legível.
