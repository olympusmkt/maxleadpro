# Handoff — Fase Flagship R$ 5.000+ Concluída (Modelos, Skills, Backup v1 & Prateleiras)

> **Branch:** `main` (`origin/main`)
> **Servidor Docker online:** `deployer@192.168.1.99` · `/home/deployer/projects/maxleadpro` · container `tenant-maxleadpro` (PostgreSQL `maxleadpro-db`)
> **Status:** 100% entregue, testado (`25/25` testes, `1.454` asserções), publicado no GitHub e online no Docker com OPcache renovado.

---

## 1. O que foi construído e estabilizado nesta fase

### 1.1 Backup v1 Integral (Zero quebra de páginas existentes)
- **Templates e partials v1:** `resources/views/gerador-template/backup-v1/` (11 arquivos: `skill-models/estilo-*.blade.php` + `partials/*.blade.php` + `README.md`).
- **Skills cinematográficas v1:** `resources/skills/cinematograficas-backup-v1/` (139 arquivos, mantido fora da pasta ativa para não duplicar discovery em runtime).
- Todos os modelos legados (`skill-*` e `showcase-adv-*`) continuam ativos e renderizando na prateleira `Backup v1 · Legado`.

### 1.2 Separação Oficial de Prateleiras no Catálogo
Implementada em `TemplateGeneratorService::tiers()`, `TemplateGeneratorService::builtInTemplates()`, `SkillModelLibraryService::catalog()`, `TemplateLibraryService::catalog()`, `resources/skills/cinematograficas/models.json` e nas 3 telas do admin (`ai-studio.blade.php`, `templates-library.blade.php`, `page-generator.blade.php`):
1. **`flagship` — Flagship R$ 5.000+:** os 6 Estilos Oficiais reconstruídos com GSAP 3 + ScrollTrigger e direção de arte Awwwards/Apple.
2. **`basic` — Linha Básica · Giro de Caixa:** os 11 templates nativos rápidos, responsivos e de alta conversão (`template-base`, `template-corporate`, `template-conversion`, `template-clinic-trust`, `template-pricing-local`, `template-pricing-pro`, `template-lead-express`, `template-restaurant-menu`, `template-cinematic`, `phantom-x9`, `lf-resolve`).
3. **`custom` — Personalizados:** templates salvos pelo operador no banco.
4. **`backup_v1` — Backup v1 · Legado:** modelos anteriores preservados para compatibilidade.

### 1.3 Contrato Visual & Coreografia Flagship R$ 5.000+ (Anti-2014)
- **Contrato canônico:** `resources/skills/cinematograficas/CONTRATO-FLAGSHIP-5K.md`
- **Regras obrigatórias:**
  - Proibido empilhar blocos estáticos com 3 cards retangulares iguais e fade-in genérico.
  - Coreografia real com `GSAP 3 + ScrollTrigger` (`pin`, `scrub`, `clip-path`, parallax multi-camada, SVG `stroke-dashoffset`, `gsap.matchMedia()`).
  - **Zero jargão de bastidor no frontend:** não exibir `"Cena"`, `"Capítulo"`, `"Ato"`, `"Passo"`, `"Diagnóstico de Dor"` ou nome técnico de estilo para o visitante; a marcação estrutural fica exclusivamente em `data-section-type`, `data-section-order`, `data-sector`, `data-style-label` e `<!-- AI-SECTION -->`.
  - `overflow-x: clip` (nunca `hidden` em ancestrais de sticky/pin), 60fps GPU-only, mobile-first real, `prefers-reduced-motion: reduce` e 100% compatível com os 14 setores do `PlaybookSectionBuilder` + compliance de conselhos + `pbWaFloat`.
- **Integração runtime:** `manifest.json` (`2026.12.11`) vincula `CONTRATO-FLAGSHIP-5K.md` às 6 skills e `SkillLibraryService::globalGuidelinesForPrompt()` injeta o contrato automaticamente nos prompts do AI Studio.

### 1.4 Os 6 Novos Modelos Flagship R$ 5.000+ (Todos Reconstruídos e Limpos)
Todos em `resources/views/gerador-template/skill-models/`:
1. **`estilo-editorial.blade.php` — Estilo 01 · Editorial Monográfico Vivo:** `Cormorant Garamond` + `Plus Jakarta Sans`, papel marfim `#F6F1E7`, barra de progresso editorial, prancha fotográfica com parallax `scrub`, coluna sticky em Dor, ato escuro contrastante, índice pautado interativo, linha SVG de processo e botões magnéticos.
2. **`estilo-cinematografico.blade.php` — Estilo 02 · Widescreen Film-Stage:** abertura pinada com letterbox dinâmico 2.39:1, scrub real de vídeo/frames/multi-cena, storyboard widescreen, monitor interativo de soluções, linha SVG de processo e quadro anamórfico.
3. **`estilo-scroll-craft.blade.php` — Estilo 03 · Scroll Craft Multi-Plano:** hero dimensional em 3 planos parallax reais, palco split-screen sticky que faz morph de mídia/título de Dor → Solução, rail lateral sincronizado e linha SVG vertical de processo.
4. **`estilo-mouse-scrub.blade.php` — Estilo 04 · Mouse-Scrub + Narrative Arc:** backdrop vivo guiado pelo cursor X/Y (com fallback scroll-scrub no mobile) + bandas opacas de alto contraste tonal (`Marfim ↔ Obsidiana ↔ Branco ↔ Areia`), cortina `clip-path` e linha SVG de processo.
5. **`estilo-motionsites.blade.php` — Estilo 05 · MotionSites 3D Bento:** palco obsidian com malha arquitetônica, bento grid assimétrico com Tilt 3D real + spotlight reativo ao cursor, seletor morph interativo de serviços e linha SVG de processo.
6. **`estilo-gsap.blade.php` — Estilo 06 · GSAP 3 Coreografia Pura:** hero cinético (`Syne`) com palco widescreen expansivo, trilha horizontal pinada (`pin: true, scrub: 0.8`) em Solução no desktop (pilha limpa no mobile), onda SVG de processo e botões magnéticos.

---

## 2. Fluxo de Deploy & Regras de Segurança (Sempre Seguir)
- **Segurança (`AGENTS.md`):** nunca expor/commitar secrets; rodar varredura de secrets antes de todo commit; nunca rodar `git add -A` sem revisar `git status --porcelain`.
- **Testes principais:** `php artisan test tests/Feature/SkillModelStudioTest.php tests/Feature/TemplateLibraryTest.php tests/Feature/AiStudioPageTest.php` (25/25 passando, 1.454 asserções). *(Nota: `Tests\Feature\ProfileTest` é um teste padrão antigo do Breeze com falha pré-existente por não existir rota `/profile`.)*
- **Deploy no servidor Docker (`deployer@192.168.1.99`):**
  1. Transferir commits via `git bundle create` a partir do `HEAD` remoto + `scp` + `git pull --ff-only`.
  2. Aplicar arquivos no container com `tar -cf - <arquivos> | docker cp - tenant-maxleadpro:/var/www/html/`.
  3. Rodar `chown -R www-data:www-data`, `php artisan optimize:clear`, `config:cache`, `route:cache`, `view:cache` e **`docker restart tenant-maxleadpro`** (obrigatório para limpar OPcache).

---

## 3. Próxima Fase Sugerida (Para o Novo Chat)
1. **Validação Visual & QA em Navegador Real (Desktop 1440px + Mobile 390px)** nos 6 Estilos Flagship com clientes reais do banco (verificando fotos reais do Sniffer, contraste por setor, vídeos/frames gerados e fluidez do scroll).
2. **Gerador de Mídia & Kit Visual Flagship no AI Studio 3.0:** conectar a geração de imagens/vídeos OpenRouter com os slots reais dos 6 Estilos Flagship (sem fundos duros/quadrados) e fluxo de publicação 1-clique para cliente final (domínio/Vercel/export estático).
3. **Polimento de Conversão & Comercial:** pacote comercial "Linha Básica vs Flagship R$ 5.000+" no preview/proposta enviada ao lead pelo WhatsApp.
