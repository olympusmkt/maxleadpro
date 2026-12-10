# MaxLeadPro — Arquitetura Geral, Auditoria do IA Studio e Plano de Continuidade

> **Data da auditoria:** 10/12/2026  
> **Branch / HEAD analisado:** `f19bc84` (`feat: IA Studio com seletor de skill, modelos por skill e duplicacao automatica de templates`)  
> **Objetivo deste documento:** servir como referência única e executável para dar continuidade assertiva à evolução do **IA Studio**, dos **modelos por skill** e da **flexibilidade total de templates Blade** no chat, sem retrabalho e sem regredir o que já funciona.

---

## 1. Visão Geral da Arquitetura do Projeto

O **MaxLeadPro** é uma plataforma Laravel (PHP 8.4 / SQLite local / Docker `php-fpm-nginx` com queue worker no mesmo container) voltada para prospecção, geração de landing pages personalizadas por nicho e operação comercial multi-tenant.

### Módulos principais ativos

| Módulo | Controller / Service chave | Responsabilidade |
| --- | --- | --- |
| **Captação & Base de Leads** | `AdminController`, `LeadIntelligenceService`, `WebSnifferService` | Busca via Google Places (server-side via `config('services.google.maps_key')`), score de perfil, deduplicação e scraping de cores/imagens/copy. |
| **Estúdio de Páginas & Geradas** | `PageGeneratorController`, `TemplateGeneratorService`, `TemplateLibraryService` | Geração de LPs a partir de leads ou URL manual, edição de variáveis, preview responsivo e biblioteca de templates customizados (`custom_templates` + `storage/app/templates/`). |
| **Biblioteca de Imagens** | `ImageLibraryController`, `SectorLibraryService` | Acervo por setor (`public/images/setores/`), uploads por nicho e associação por cliente. |
| **AI Studio HUB 2.0** | `AiStudioController`, `AiStudioService`, `AiClient`, `FileEditApplier`, `AiRunLogger`, `AiDiagnosticsService` | Chat assíncrono (`ai_runs` / `ai_run_steps`), edição de conteúdo (`copy_patch`), dados do lead (`lead_patch`), mídia (`OpenRouter` + `ffmpeg` local), código com diff/backup/lint (`file_ops`), diagnóstico de logs e controle de custos. |
| **Skills & Modelos por Skill** | `SkillLibraryService`, `SkillModelLibraryService` | Catálogo de 14 skills em `resources/skills/cinematograficas/` + `models.json` + 16 Blades em `resources/views/gerador-template/skill-models/`. |
| **Prospecção, Financeiro & LMS** | `ProspectingController`, `FinancialController`, `TrainingController`, `MessageTemplateController` | Kanban comercial, templates WhatsApp (Spintax), contratos/MRR e treinamento gamificado. |

---

## 2. Skills do Projeto (Já Importadas para o Agente)

As **14 skills** do projeto foram vinculadas diretamente às configurações do workspace em [`.agents/skills.json`](../.agents/skills.json), apontando sem duplicação para `resources/skills/cinematograficas/` e `resources/skills/cinematograficas/externa/`.

| # | Skill ID | Grupo | Modelos atuais em `models.json` |
| --- | --- | --- | --- |
| 1 | `lp-por-setor` | Playbook & setores (14 setores) | `skill-lp-editorial`, `skill-lp-clinic`, `skill-lp-pricing` |
| 2 | `site-briefing` | Sites genéricos iniciais | `skill-briefing-atelier` |
| 3 | `site-copy` | Sites genéricos iniciais | `skill-copy-express` |
| 4 | `site-imagens` | Sites genéricos iniciais | `skill-images-cinematic` |
| 5 | `site-direcao-de-arte` | Sites genéricos iniciais | `skill-artdirection-executive` |
| 6 | `site-animacoes` | Sites genéricos iniciais | `skill-motion-cinematic`, `skill-motion-builder` |
| 7 | `site-responsivo` | Sites genéricos iniciais | `skill-responsive-clinic` |
| 8 | `site-auditoria` | Sites genéricos iniciais | `skill-audit-clean` |
| 9 | `site-publicacao` | Sites genéricos iniciais | `skill-publish-express` |
| 10 | `site-cinematografico` | Sites cinematográficos | `skill-cinematic-noir` |
| 11 | `site-videos-cinematograficos` | Sites cinematográficos | `skill-video-gold` |
| 12 | `scroll-craft` | Externa (referência) | `skill-scroll-atelier` |
| 13 | `motionsites-web-builder` | Externa (referência) | *(usa `skill-motion-builder`)* |
| 14 | `cinematic-scrub-landing` | Externa (referência) | `skill-scrub-noir` |

---

## 3. Auditoria do Estado Atual do IA Studio (Commit `f19bc84`)

### 3.1 O que JÁ está implementado e testado
- **Seletor de Skill na interface** (`resources/views/admin/ai-studio.blade.php`) integrado a `SkillLibraryService` e `SkillModelLibraryService`.
- **Vínculo `skill_id` em `custom_templates`** (migration `2026_12_10_000100_add_skill_to_custom_templates.php` + coluna no model `CustomTemplate`).
- **Endpoint de criação de variação a partir de modelo de skill:** `POST /admin/ai-studio/skills/model` (`AiStudioController::createSkillModel`).
- **Ação automática de template no chat (`template_action`):** `AiStudioService::handleTemplateAction()` suporta `duplicate` e `create` (via `content` Blade completo ou duplicação da base), salva em `storage/app/templates/{slug}.blade.php` sem nunca sobrescrever a base original, opcionalmente aponta a página atual (`use_on_page: true`) e retorna `path_map` para redirecionar `file_ops`.
- **Cobertura de testes do módulo:** todos os testes do AI Studio e `SkillModelStudioTest` passam (95/104 testes totais verdes).

### 3.2 Gaps reais identificados (onde precisamos ser mais assertivos)

1. **Modelos por skill ainda são *skins CSS*, não arquiteturas estruturalmente distintas**
   - Evidência no código atual:
     - `skill-lp-editorial`, `skill-briefing-atelier` e `skill-audit-clean` possuem exatamente **601 linhas** cada (clones diretos de `template-base.blade.php` diferenciados apenas por um bloco `<style class="skill-model-skin">`).
     - `skill-cinematic-noir`, `skill-images-cinematic`, `skill-motion-cinematic`, `skill-scrub-noir` e `skill-video-gold` possuem exatamente **350 linhas** cada (clones de `template-cinematic.blade.php`).
     - `skill-artdirection-executive` e `skill-scroll-atelier` possuem **371 linhas** cada (clones de `template-corporate.blade.php`).
     - `skill-lp-clinic` e `skill-responsive-clinic` possuem **341 linhas** cada (clones de `template-clinic-trust.blade.php`).
   - **Impacto:** ao comparar modelos de skills diferentes localmente antes de subir para produção, a estrutura de seções, o hero e as interações parecem iguais. Cada skill prioritária precisa de **layout, composição de hero, ritmo de seções e interações próprias** que reflitam de fato o `SKILL.md` dela.

2. **Bug de `auth()->user()` no worker assíncrono (`RunAiStudioChat`)**
   - Em `app/Services/Ai/AiStudioService.php` (`handleTemplateAction()`), o código usa `$user = auth()->user();`.
   - Quando `QUEUE_CONNECTION=database` executa no worker em produção, `auth()->user()` é `null`, deixando `custom_templates.created_by` vazio.
   - **Correção planejada:** resolver o autor via `$conversation->user ?? auth()->user()`.

3. **Flexibilidade total de edição Blade dentro do chat sem fricção de modo**
   - Hoje o chat separa rigidamente `mode=page` (só `copy_patch` + `lead_patch` + `template_action`) e `mode=code` (`file_ops`).
   - Quando o operador pede no chat *"pegue essa base, transforme o hero em split assimétrico com prova social em bento e salve como novo template para usar em outros clientes"*, o fluxo precisa:
     1. Duplicar automaticamente a base (nativa, de skill ou customizada) para `storage/app/templates/{novo-slug}.blade.php`;
     2. Aplicar as edições estruturais de Blade (`file_ops` ou `content` validado com lint Blade/PHP + âncoras `<!-- AI-SECTION:... -->`) **diretamente no clone**;
     3. Apontar a página atual para o novo template (quando solicitado) e disponibilizar o template imediatamente no catálogo da skill correspondente para reuso em novos leads.

4. **Falta de um Comparador Visual Local ("gerar aqui primeiro para vermos as diferenças")**
   - Ainda não existe uma tela/modal de **comparação lado a lado** (ou matriz de mockups filtrada por skill com viewport Desktop/Mobile) para validar visualmente as diferenças reais entre os modelos de cada skill antes de subir para o servidor.

5. **Testes legados do Laravel Breeze quebrando a suíte geral (9 de 104)**
   - `ExampleTest`, `ProfileTest` e `Auth\*Test` falham porque `/profile` e `route('dashboard')` não existem mais (o painel usa `/admin/dashboard`) e `ExampleTest` não usa `RefreshDatabase`. Todos os 95 testes de domínio/AI Studio passam.

---

## 4. Plano de Continuidade Executável (Próximas Fases)

### Fase 1 — Diferenciação Real dos Modelos por Skill (Local Primeiro)
Reconstruir os modelos Blade prioritários em `resources/views/gerador-template/skill-models/` para que cada skill tenha **identidade estrutural própria** (mantendo 100% de compatibilidade com as variáveis `$copyData` / `$c` e âncoras `<!-- AI-SECTION:nome:start -->` para edição posterior via IA):
- **`lp-por-setor`**: 3 arquiteturas realmente distintas (Editorial Autoridade com coluna assimétrica, Clinical Calm com prova/processo acolhedor, Pricing Local com comparativo de planos e ancoragem).
- **`site-cinematografico` / `site-videos-cinematograficos`**: experiência de abertura cinematográfica com frames/vídeo no scroll + narrativa em atos.
- **`cinematic-scrub-landing`**: hero com scrub interativo por cursor/rolagem + 5 beats narrativos opacos.
- **`scroll-craft`**: seções sticky em camadas, progresso de leitura e transições editoriais.
- **`motionsites-web-builder` / `site-animacoes`**: microinterações, cards bento animados e hero com profundidade.
- **`site-copy`**: página de conversão direta com oferta acima da dobra, quebra de objeções e CTAs recorrentes.
- **`site-direcao-de-arte`**: grid editorial de alto contraste (tipografia display + composição assimétrica).
- **`site-briefing` / `site-auditoria` / `site-responsivo` / `site-publicacao`**: modelos especializados com blocos próprios do propósito de cada skill.

### Fase 2 — Galeria Comparativa por Skill (Preview Local das Diferenças)
- Adicionar no AI Studio / Estúdio de Páginas uma visão de **Comparar Modelos da Skill** (cards com mini-preview iframe real de `/admin/page-generator/mockup/{slug}`, alternância Desktop/Mobile e botão *Usar como base no chat* / *Duplicar*).
- Validar visualmente os modelos no ambiente local antes de qualquer deploy.

### Fase 3 — Motor Flexível de Duplicação + Edição Blade no Chat
- Corrigir `$conversation->user` em `AiStudioService::handleTemplateAction()` para funcionar 100% no queue worker assíncrono.
- Permitir que pedidos de alteração estrutural de template no chat (mesmo iniciados na aba da página) disparem automaticamente:
  1. Clone seguro da base (`storage/app/templates/{slug}.blade.php` + registro em `custom_templates` com `skill_id`);
  2. Reescrita/patch do Blade do clone com validação (`php -l` + compilação Blade + extração automática de novas variáveis via `TemplateLibraryService::extractCustomVariables()`);
  3. Reuso imediato no catálogo de modelos para qualquer outro cliente/lead.
- Garantir atualização automática das variáveis customizadas no painel de edição da página.

### Fase 4 — Qualidade, Higiene e Preparação para Deploy
- Corrigir os 9 testes legados do Breeze (ou alinhar com `/admin/dashboard`) para deixar `php artisan test` **100% verde (104/104)**.
- Revisar/limpar scripts legados soltos na raiz (`fix.py`, `fix_cards.py`, `fix_syntax.py`, `rewrite_blade.py`, `transform_blade.py`, `maxleadpro.zip`) conforme `AGENTS.md`.
- Somente após aprovação visual local de todos os modelos por skill, realizar o deploy autorizado no servidor.

---

## 5. Regras Inegociáveis (Resumo de `AGENTS.md`)

- **Secrets:** nunca exibir, logar, documentar ou commitar chaves de `.env`, `.env-vercel` ou `storage/app/ai/settings.json`.
- **Google Maps:** leitura exclusiva server-side via `config('services.google.maps_key')`.
- **Scripts temporários:** nunca criar na raiz; usar `storage/app/tmp/` e remover na mesma tarefa.
- **Git:** nunca rodar `git add -A`/`git add .` sem revisão arquivo por arquivo; nunca fazer `git push` sem autorização explícita.
- **Documentação correlata:** [`docs/ai-studio.md`](ai-studio.md), [`docs/ai-studio-hub.md`](ai-studio-hub.md), [`docs/ai-studio-formats.md`](ai-studio-formats.md), [`docs/premium-site.md`](premium-site.md), [`docs/identidade-visual.md`](identidade-visual.md).
