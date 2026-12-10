# Plano de Execução — Arquitetura Playbook Intrínseco × 6 Estilos Visuais

## Princípio da Arquitetura
1. **Camada Intrínseca (Automática, 0 tokens de IA):**
   - `lp-por-setor` (Playbook dos 14 setores em `resources/skills/cinematograficas/lp-por-setor/references/estrutura-por-setor.json`) + `site-copy`, `site-responsivo`, `site-auditoria`, `site-publicacao`, `site-briefing`, `site-imagens`, `site-direcao-de-arte`, `site-animacoes`.
   - O sistema identifica automaticamente o setor do lead (ou `?sector=` no preview) e injeta:
     - **Espinha dorsal obrigatória de 9 blocos:**
       `PUV (Hero) → DOR → INFLUENCIAR A DOR → SOLUÇÃO (serviços do Sniffer ou fallback do setor) → [extra só quando o setor exige] → AUTORIDADE → PROVA SOCIAL (ou Ética/Sigilo CFP em Psicologia) → FAQ → CTA → FOOTER`
     - **Adaptações extras por setor (apenas onde necessário):**
       - Arquitetura: `Portfólio Selecionado` + `Formulário de Briefing`
       - Imóveis: `Vitrine de Imóveis` + `Captação de Proprietários`
       - Saúde / Odontologia: `Convênios / Estrutura` + `Mapa e Localização`
       - Beleza / Estética: `Vitrine de Trabalhos / Ambiente`
       - Construção: `Obras Realizadas`
       - Psicologia: `Prova Social` substituída por `Ética, Sigilo e Acolhimento (CFP)` (sem depoimentos)
     - **Qualidade intrínseca:** responsivo (desktop/tablet/mobile sem overflow), `prefers-reduced-motion`, skip-link/SEO, compliance de conselho (`OAB`, `CRO`, `CRP`, `CRM/RQE`, `CAU`, `CRECI`, `CREFITO`, `CRN`, `CRMV`, `CRC`, `CREA`), WhatsApp flutuante pós-dobra.

2. **Escolha do Operador (Somente os 6 Estilos Visuais):**
   - Todos os modelos anteriores (`skill-*`, `skill-playbook-*`, `showcase-adv-*`) permanecem **intactos** no repositório como histórico/comparação.
   - Os **6 Estilos Oficiais** têm design, layout, tipografia, paleta base, composição de seções e interações **totalmente diferentes entre si** — cada um escrito do zero (sem compartilhar layout genérico igual entre estilos) e consumindo o mesmo payload rico do `PlaybookSectionBuilder`:
     1. `estilo-editorial` — **Editorial / Institucional** (`lp-por-setor`)
     2. `estilo-cinematografico` — **Cinematográfico Widescreen** (`site-cinematografico`)
     3. `estilo-scroll-craft` — **Scroll Craft Dimensional** (`scroll-craft`)
     4. `estilo-mouse-scrub` — **Mouse-Scrub Interativo** (`cinematic-scrub-landing`)
     5. `estilo-motionsites` — **MotionSites 3D Bento** (`motionsites-web-builder`)
     6. `estilo-gsap` — **GSAP ScrollTrigger Coreografado** (`gsap-animacoes`)

---

## Etapas (envie "próxima" ao concluir cada uma)

### [x] Etapa 1 — Refino do Motor Intrínseco + Estilos 1 e 2 (Editorial & Cinematográfico)
- **Escopo:**
  - Garantir que `PlaybookSectionBuilder` entrega 100% dos 9 blocos com copy rica do Sniffer (serviços reais do lead) + fallback forte do setor (0 tokens) + rating/provas + compliance.
  - Criar `resources/views/gerador-template/skill-models/estilo-editorial.blade.php` (nível boutique vendável, papel marfim/claro, tabela pautada editorial, capitular, contraste refinado, 9 blocos completos + extras por setor).
  - Criar `resources/views/gerador-template/skill-models/estilo-cinematografico.blade.php` (noir widescreen, letterbox, abertura film-reel/vídeo ou frames no scroll com HUD de cena, spotlights dramáticos, 9 blocos completos + extras por setor).
  - Registrar ambos em `resources/skills/cinematograficas/models.json` e `TemplateGeneratorService::getMockupData()`.
- **Critério de aceite:**
  - Ambos renderizam 200 OK com os 9 blocos em Advocacia, Psicologia (sem depoimentos), Imóveis (com vitrine/captação) e Arquitetura (com portfólio/briefing).
  - PHPUnit verde (`SkillModelStudioTest`).

### [ ] Etapa 2 — Estilos 3 e 4 (Scroll Craft Dimensional & Mouse-Scrub Interativo)
- **Escopo:**
  - Criar `resources/views/gerador-template/skill-models/estilo-scroll-craft.blade.php` (hero multi-plano parallax, palco split-screen sticky que atualiza conforme o scroll nos blocos de Dor/Solução, rail vertical lateral, 9 blocos completos + extras por setor).
  - Criar `resources/views/gerador-template/skill-models/estilo-mouse-scrub.blade.php` (backdrop fixo guiado pelo cursor X/Y com feixe de luz e timecode + bandas narrativas opacas de cores fortemente contrastantes cobrindo os 9 blocos + extras por setor).
  - Registrar ambos em `resources/skills/cinematograficas/models.json`.
- **Critério de aceite:**
  - Ambos renderizam 200 OK com os 9 blocos em múltiplos setores + PHPUnit verde.

### [ ] Etapa 3 — Estilos 5 e 6 (MotionSites 3D Bento & GSAP ScrollTrigger)
- **Escopo:**
  - Criar `resources/views/gerador-template/skill-models/estilo-motionsites.blade.php` (obsidian + malha luminosa, cards Bento com tilt 3D no mouse, abas interativas para Solução/Serviços, glassmorphism, 9 blocos completos + extras por setor).
  - Criar `resources/views/gerador-template/skill-models/estilo-gsap.blade.php` (GSAP 3 + ScrollTrigger real: entrada cinética de hero, trilha horizontal pinada para Solução, linha SVG desenhada no scroll em Autoridade/Processo, reveals escalonados, `prefers-reduced-motion`, 9 blocos completos + extras por setor).
  - Registrar ambos em `resources/skills/cinematograficas/models.json`.
- **Critério de aceite:**
  - Ambos renderizam 200 OK com os 9 blocos em múltiplos setores + PHPUnit verde.

### [ ] Etapa 4 — Vitrine Unificada Limpa + Integração Final + QA
- **Escopo:**
  - Limpar `/admin/ai-studio/models-compare` para ser a vitrine oficial única: **1 dropdown de Setor (14 setores)** + **6 abas dos Estilos Oficiais** + preview em escala real (Desktop / Tablet / Mobile) + botão **Usar no Estúdio** / **Abrir no AI Studio** / **Duplicar** + gaveta discreta com os modelos anteriores intactos.
  - Atualizar `/admin/templates` para destacar os **6 Estilos Oficiais** no topo e sinalizar as skills intrínsecas sem poluição.
  - Rodar bateria completa de testes (`SkillModelStudioTest` + verificação de todos os 6 estilos × setores-chave) + checklist de segurança `AGENTS.md`.
- **Critério de aceite:**
  - Zero poluição visual, 6 estilos inconfundíveis entre si, todos com os 9 blocos do funil em 0 tokens, testes 100% passando.

---

## Regras de Comunicação e Segurança
- Respostas curtas ao finalizar cada etapa (ex.: `"Etapa X concluída — links para testar + pode testar e me diga se era assim mesmo"`).
- Nunca commitar, nunca dar `git push` sem autorização, nunca expor secrets (`.env`, `storage/app/ai/settings.json`).
- Sempre manter modelos anteriores intactos.
