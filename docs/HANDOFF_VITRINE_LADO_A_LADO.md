# Handoff — Redesign da Vitrine de Comparação (Lado a Lado) & Biblioteca de Templates

> Documento de contexto e especificação para iniciar um **novo chat** focado exclusivamente no redesign de UX/UI de `/admin/ai-studio/models-compare` e `/admin/templates`.

---

## 1. O que já foi construído e está 100% funcional (NÃO quebrar)

Todas as 4 etapas de `docs/PLAYBOOK_SKILLS_EXECUTION_PLAN.md` foram concluídas e validadas (**19 testes / 707 assertions passando**).

### Motor Intrínseco (0 tokens de IA)
- **Arquivo:** `app/Services/Ai/PlaybookSectionBuilder.php`
- **Playbook JSON (14 setores):** `resources/skills/cinematograficas/lp-por-setor/references/estrutura-por-setor.json`
- **Mockup & Sniffer:** `app/Services/TemplateGeneratorService.php` (`getMockupData()` suporta `?sector=` e default `advocacia` para `estilo-*`, `skill-playbook-*`, `showcase-adv-*`)
- **Camada intrínseca:** `resources/views/gerador-template/partials/playbook-intrinsic.blade.php` (skip-link, `prefers-reduced-motion`, foco acessível, WhatsApp flutuante pós-dobra).
- **Funil obrigatório de 9 blocos em todos os 6 estilos:**
  `PUV (Hero) → DOR → INFLUENCIAR A DOR → SOLUÇÃO (serviços reais do Sniffer ou fallback do setor) → [extra do setor quando aplicável] → AUTORIDADE → PROVA SOCIAL (ou Ética/Sigilo CFP na Psicologia, sem depoimentos) → FAQ → CTA → FOOTER`

### Os 6 Estilos Oficiais (todos independentes e registrados em `resources/skills/cinematograficas/models.json`)
| # | Slug | Nome | Skill | Blade |
|---|---|---|---|---|
| 01 | `estilo-editorial` | Estilo 01 · Editorial / Institucional | `lp-por-setor` | `resources/views/gerador-template/skill-models/estilo-editorial.blade.php` |
| 02 | `estilo-cinematografico` | Estilo 02 · Cinematográfico Widescreen | `site-cinematografico` | `resources/views/gerador-template/skill-models/estilo-cinematografico.blade.php` |
| 03 | `estilo-scroll-craft` | Estilo 03 · Scroll Craft Dimensional | `scroll-craft` | `resources/views/gerador-template/skill-models/estilo-scroll-craft.blade.php` |
| 04 | `estilo-mouse-scrub` | Estilo 04 · Mouse-Scrub Interativo | `cinematic-scrub-landing` | `resources/views/gerador-template/skill-models/estilo-mouse-scrub.blade.php` |
| 05 | `estilo-motionsites` | Estilo 05 · MotionSites 3D Bento | `motionsites-web-builder` | `resources/views/gerador-template/skill-models/estilo-motionsites.blade.php` |
| 06 | `estilo-gsap` | Estilo 06 · GSAP ScrollTrigger | `gsap-animacoes` | `resources/views/gerador-template/skill-models/estilo-gsap.blade.php` |

- **Preview individual de qualquer estilo × setor:**
  `/admin/page-generator/mockup/{slug}?sector={setor}`
- **Modelos anteriores:** todos os `skill-*`, `skill-playbook-*` e `showcase-adv-*` permanecem **intactos** no repositório e no `models.json`.

---

## 2. Problemas atuais relatados pelo operador (o que precisa mudar agora)

1. **Navegação confusa** tanto em `/admin/ai-studio/models-compare` quanto em `/admin/templates` (muitos blocos, badges, filtros e camadas competindo por atenção).
2. **Preview de apenas 1 modelo por vez** na comparação — o operador precisa ver **os modelos lado a lado** para gerar imersão real e permitir que o cliente compare estilos simultaneamente.
3. **Responsividade sincronizada ausente** — ao alternar entre `Desktop`, `Tablet` e `Mobile`, **todos os previews exibidos lado a lado devem alternar ao mesmo tempo**, para o cliente visualizar imediatamente como cada estilo se comporta em cada dispositivo.
4. **Cabeçalho do operador muito grande** — ocupa espaço vertical precioso que deveria ser dedicado aos previews dos modelos.
5. **Seletor dos 6 estilos com visual "carnaval"** — a barra atual com bolinhas coloridas diferentes + badges + botões chamativos para `01 · Editorial`, `02 · Cinematográfico`, `03 · Scroll Craft`, `04 · Mouse-Scrub`, `05 · MotionSites 3D`, `06 · GSAP ScrollTrigger` precisa ficar **sóbria, refinada e minimalista**.

---

## 3. Especificação do Novo Layout

### A. `/admin/ai-studio/models-compare` (`resources/views/admin/ai-studio-compare.blade.php`)
- **Cabeçalho compacto (barra única slim):**
  - Reduzir drasticamente a altura do header da página do operador (ou usar uma topbar enxuta integrada ao conteúdo, ocultando/comprimindo subtítulo longo e margens excessivas) para que **~85%+ da altura da tela seja dos previews**.
  - Na barra slim, reunir de forma limpa e alinhada:
    1. **Seletor de Setor** (dropdown discreto com os 14 setores).
    2. **Segmented Control de Dispositivo (Global/Sincronizado):** `Desktop` | `Tablet` | `Mobile` — ao clicar, **todos os previews visíveis lado a lado alternam juntos** para o dispositivo escolhido (com escala/zoom proporcional inteligente no modo Desktop para não cortar o layout horizontalmente, e moldura limpa no Tablet `768px` / Mobile `390px`).
    3. **Modo de visualização / colunas:** ex. `2 lado a lado` | `3 lado a lado` | `Foco (1)` (padrão: **lado a lado**, ex. 2 ou 3 colunas).
    4. **Acesso rápido discreto** para Biblioteca e AI Studio.
- **Seletor sóbrio dos 6 Estilos (fim do "carnaval"):**
  - Remover bolinhas multicoloridas e excesso de badges.
  - Usar um **seletor neutro/monocromático refinado** (ex.: pills/checkboxes ou segmented bar sóbria com fundo sutil, tipografia limpa e estado ativo em destaque discreto) permitindo ligar/desligar ou escolher quais dos 6 estilos estão visíveis lado a lado (`Editorial`, `Cinematográfico`, `Scroll Craft`, `Mouse-Scrub`, `MotionSites 3D`, `GSAP ScrollTrigger`).
  - Se houver 2 ou 3 estilos ativos lado a lado, cada coluna tem apenas um **mini-header de 36–40px** com: nome do estilo, botão `Tela Cheia`, `Usar no Estúdio`, `AI Studio` (ícones/ações compactas, sem poluição de parágrafos longos).
- **Gaveta discreta de modelos anteriores:**
  - Manter no rodapé um link/botão sutil (`Modelos anteriores (N)`) que expande sob demanda, sem poluir a tela principal e preservando todos os modelos legados intactos.

### B. `/admin/templates` (`resources/views/admin/templates-library.blade.php`)
- **Cabeçalho compacto e navegação limpa:**
  - Reduzir peso visual dos cards de estatística e excesso de badges coloridos.
  - Destacar os **6 Estilos Oficiais** no topo em uma grade limpa e escaneável (com mini-preview real ou thumb consistente, seletor de setor único e link direto para abrir já **lado a lado** na Vitrine de Comparação).
  - Organizar o restante (Prontos, Personalizados, Skills Cinematográficas legadas) em abas limpas sem repetir os mesmos modelos em vários lugares nem poluir visualmente.
  - Sinalizar a camada intrínseca (`Playbook 14 Setores · 9 Blocos · Compliance · 0 tokens`) em uma única linha discreta e elegante.

---

## 4. Arquivos e Testes Relevantes

- **Views a redesenhar:**
  - `resources/views/admin/ai-studio-compare.blade.php`
  - `resources/views/admin/templates-library.blade.php`
  - (Opcional, se precisar ajustar compactação de header via section/classe) `resources/views/layouts/admin.blade.php`
- **Controllers (já fornecem todos os dados necessários):**
  - `app/Http/Controllers/AiStudioController.php` (`compareSkillModels()`)
  - `app/Http/Controllers/PageGeneratorController.php` (`templatesLibrary()`)
- **Testes automatizados que devem continuar 100% verdes:**
  - `tests/Feature/SkillModelStudioTest.php`
  - `tests/Feature/SectorPlaybookTest.php`
  - `tests/Feature/SectorPlaybookGenerationTest.php`
  - **Atenção:** preserve os textos/slags verificados em `SkillModelStudioTest.php` (ex.: `Showcase de Skills`, os slugs `estilo-*` e `showcase-adv-*` na gaveta, `Skills Cinematográficas`, `Playbook & setores`, `Sites genéricos iniciais`, `Sites cinematográficos completos`, `Skills externas`, `cinematic-scrub-landing`, `skill-playbook-setor`, `6 Estilos Oficiais`, `shSectorSelect`, `Modelos anteriores mantidos intactos`, `Playbook 14 Setores`, `Funil 9 Blocos`).

---

## 5. Regras Obrigatórias (Segurança e Continuidade)
- Seguir integralmente `AGENTS.md`: nunca expor secrets, nunca dar `git push` sem autorização, rodar checklist de segurança antes de finalizar.
- Nunca apagar ou alterar os 6 templates `estilo-*.blade.php` nem os modelos anteriores (`skill-*`, `skill-playbook-*`, `showcase-adv-*`).
- Rodar `php artisan test tests/Feature/SkillModelStudioTest.php tests/Feature/SectorPlaybookTest.php tests/Feature/SectorPlaybookGenerationTest.php` ao concluir.

---

## 6. Prompt pronto para colar no novo chat

```text
Leia d:\Aplicacoes\maxleadpro\docs\HANDOFF_VITRINE_LADO_A_LADO.md e redesenhe o layout de:
1) /admin/ai-studio/models-compare (resources/views/admin/ai-studio-compare.blade.php)
2) /admin/templates (resources/views/admin/templates-library.blade.php)

Prioridades:
- Previews reais LADO A LADO na comparação (2 ou 3 modelos simultâneos, com opção de foco 1x1), para gerar imersão ao apresentar ao cliente.
- Botões de responsividade (Desktop / Tablet / Mobile) sincronizados: ao clicar, TODOS os modelos exibidos lado a lado alternam de dispositivo ao mesmo tempo (com escala proporcional limpa para Desktop e moldura limpa para Tablet/Mobile).
- Reduzir bastante o cabeçalho do operador para dar protagonismo máximo aos modelos.
- Tornar o seletor dos 6 Estilos Oficiais (Editorial, Cinematográfico, Scroll Craft, Mouse-Scrub, MotionSites 3D, GSAP ScrollTrigger) sóbrio, minimalista e elegante — sem visual "carnaval" de bolinhas multicoloridas e excesso de badges.
- Simplificar a navegação da Biblioteca (/admin/templates), mantendo todos os modelos anteriores intactos e todos os testes PHPUnit passando.
```
