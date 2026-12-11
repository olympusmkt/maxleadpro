# Handoff — Estado Atual do MaxLeadPro & Próxima Fase: Reset de Modelos e Skills (Padrão R$ 5.000+)

> **Último commit de referência:** `9c20dc8` (branch `main` · `origin/main`)
> **Objetivo da próxima conversa:** Resetar e reconstruir os modelos flagship e skills cinematográficas para entregar **sites imersivos nível agência/Awwwards que justifiquem ticket de R$ 5.000+ cada**, preservando os modelos anteriores como **backup / linha básica de giro de caixa**.

---

## 1. Estado Atual Estabilizado (Pronto em Local, Git e Docker Online)

### 1.1 MaxLead AI Studio 3.0 (`/admin/ai-studio`)
- **Arquivos principais:**
  - `app/Http/Controllers/AiStudioController.php`
  - `resources/views/admin/ai-studio.blade.php`
  - `resources/views/admin/partials/ai-studio/styles.blade.php`
  - `resources/views/admin/partials/ai-studio/modals.blade.php`
  - `resources/views/admin/partials/ai-studio/scripts.blade.php`
- **O que está funcionando:**
  - Layout split **40% Construtor em 4 Etapas / 60% Palco de Prévia Fiel**:
    1. **Etapa 1 · Cliente & Página:** busca, filtro por nicho, alternância entre páginas existentes e leads sem página, link para site antigo e completude de dados (`gaps`).
    2. **Etapa 2 · Modelo Base:** cards visuais com faixa de paleta real (`surface` + `accent`), filtros (`Todos`, `Nativos`, `Personalizados`, `Skills`) e seletor de setor sincronizado com o cliente.
    3. **Etapa 3 · Estilo (Baseado na Skill):** os 6 Estilos Oficiais vinculados às suas skills + chips de skills complementares (normalizado para o limite `max: 4` do backend) + vídeo de abertura (`videoModelSelect` / `videoModal`) + Kit de mídia do setor.
    4. **Etapa 4 · Gerar & Refinar:** dividida em 2 sub-abas limpas (`Gerar / Aplicar` com receita visual + progresso em 3 passos ao vivo, e `Chat & Refino IA` com thread, run panel e propostas/diffs).
  - **Palco de Prévia Fiel:** renderiza em larguras virtuais reais (`PC 1440px`, `Tablet 768px`, `Mobile 390px`) com zoom-out proporcional via `ResizeObserver` + `transform: scale()`, tanto no palco lateral quanto no modal fullscreen.
  - **Execução confiável:** em ambiente `local` roda via `dispatchSync` (não trava sem `queue:work`); em produção usa fila com progresso ao vivo e timeout de proteção (35s fila / 180s execução).

### 1.2 Navegação, Sessão, Auth e Infraestrutura
- **Menu lateral (`resources/views/layouts/admin.blade.php`):** jornada `1 → 5` organizada com submenus expansíveis no **Passo 3 · Presença digital** (`Estúdio de páginas`, `AI Studio`, `Páginas geradas`, `Biblioteca de modelos`, `Biblioteca de imagens`) e **Passo 4 · Funil & prospecção** (`Kanban & cadência`, `Templates WhatsApp`).
- **Sessão & Auth (`bootstrap/app.php`, `config/session.php`, `routes/web.php`, `resources/views/welcome.blade.php`, `resources/views/auth/login.blade.php`):**
  - Sessão padrão de `1440` min (24h), `Lembrar-me` marcado por padrão, keep-alive automático a cada 10 min via `GET /admin/session/ping` com renovação de CSRF token.
  - `trustProxies(at: '*')`, `redirectUsersTo(route('admin.dashboard'))`, tratamento amigável de 419/TokenMismatch, redirects de `/admin` e `/dashboard` para `/admin/dashboard`.
  - Botões da Home (`/`) respeitam `@auth` (exibindo `Ir para o Painel` e `Abrir AI Studio` quando logado).

### 1.3 Templates e Camada Universal
- `app/Services/TemplateGeneratorService.php`: helpers `contrastColor()` e `readableAccent()`.
- `resources/views/gerador-template/partials/universal-polish.blade.php`: menu mobile dropdown automático (hambúrguer + drawer claro/escuro), proteção contra overflow horizontal e empilhamento responsivo.
- Correção de `overflow-x: clip` nos 6 estilos oficiais para não quebrar `position: sticky`, e fallbacks de `IntersectionObserver` para nenhuma seção ficar invisível.

### 1.4 Fluxo de Deploy (GitHub + Servidor Docker)
- **GitHub:** branch `main` (`https://github.com/olympusmkt/maxleadpro.git`).
- **Servidor Docker:** `deployer@192.168.1.99`, projeto em `/home/deployer/projects/maxleadpro`, container `tenant-maxleadpro` (PostgreSQL em `maxleadpro-db`).
- **Atenção importante no deploy:**
  1. O servidor `192.168.1.99` não acessa `github.com` diretamente — transferir commits via `git bundle` + `scp` + `git pull --ff-only`.
  2. Aplicar arquivos modificados no container com `tar | docker cp`, rodar `chown -R www-data:www-data`, `php artisan optimize:clear`, `config:cache`, `route:cache`, `view:cache` e **sempre rodar `docker restart tenant-maxleadpro`** para limpar o OPcache do PHP-FPM.
  3. Nunca commitar ou exibir segredos (seguir `AGENTS.md`).

---

## 2. Inventário Atual para Backup vs Reset

### 2.1 O que manter intacto como **Linha Básica (Giro de Caixa)** + **Backup**
- **Modelos básicos nativos** (`resources/views/gerador-template/`):
  - `template-base.blade.php`, `template-corporate.blade.php`, `template-conversion.blade.php`, `template-clinic-trust.blade.php`, `template-pricing-local.blade.php`, `template-pricing-pro.blade.php`, `template-lead-express.blade.php`, `template-restaurant-menu.blade.php`, `template-cinematic.blade.php`, `phantom-x9.blade.php`, `lf-resolve.blade.php`.
  - Manter organizados na categoria **Linha Básica · Giro de Caixa** (rápidos, limpos, responsivos e dentro das melhores práticas).
- **Backup dos modelos/skills anteriores:**
  - Antes de substituir os 6 Estilos Oficiais (`estilo-editorial`, `estilo-cinematografico`, `estilo-scroll-craft`, `estilo-mouse-scrub`, `estilo-motionsites`, `estilo-gsap`) e os `skill-models/*`, arquivar/versionar os atuais em pasta de backup (ex.: `resources/views/gerador-template/backup-v1/` e `resources/skills/cinematograficas/backup-v1/` ou tag/seção `Backup v1` no catálogo) para que **nenhuma página já gerada de cliente quebre**.

### 2.2 Diagnóstico do porquê os modelos de scroll/skills atuais parecem "de 2014"
- As seções ainda são majoritariamente **blocos estáticos empilhados com cards retangulares repetitivos** e no máximo um fade-in genérico.
- Falta **coreografia real vinculada ao scroll** (cada rolagem transforma o palco: cenas pinadas com `scrub` contínuo, morph/scale de mídia, tipografia cinética com máscara/split, transições de fundo/atmosfera entre atos, SVG/path drawing sincronizado ao scroll, profundidade parallax em múltiplas camadas, micro-interações magnéticas/táteis).
- As **skills** em `resources/skills/cinematograficas/` precisam ser reescritas com **contratos visuais rigorosos e anti-genéricos** (proibindo explicitamente padrões datados de 2014 e exigindo direção de arte editorial, composição assimétrica, ritmo cinematográfico e interatividade real por scroll).

---

## 3. Diretriz Estratégica para a Próxima Conversa (Padrão R$ 5.000+)

1. **Separação clara de prateleiras no produto:**
   - **Prateleira 1 — Giro de Caixa (Básico / Express):** layouts limpos, rápidos, responsivos e de alta conversão (preservados e estáveis).
   - **Prateleira 2 — Flagship R$ 5.000+ (Imersivo / Awwwards / Apple-level):** nova geração de modelos e skills completamente reconstruídos do zero com scroll storytelling real e direção de arte de estúdio.
   - **Backup v1:** modelos e skills antigos preservados em backup sem quebrar páginas antigas.
2. **Padrão técnico obrigatório para os novos modelos Flagship R$ 5.000+:**
   - Coreografia de scroll contínua (GSAP 3 + ScrollTrigger `pin` + `scrub`, transições entre cenas, texto cinético, revelação de mídia em escala/clip-path, linha do tempo interativa, mouse-scrub real ou canvas/3D leve).
   - Direção de arte impecável: tipografia display expressiva, grids editoriais assimétricos, contraste WCAG garantido, zero aparência de template Bootstrap/2014.
   - Performance e responsividade real: 60fps, `prefers-reduced-motion` respeitado, experiência mobile pensada como mobile-first (não desktop espremido) e compatível com o `PlaybookSectionBuilder` (14 setores + dados reais do Sniffer).
   - Toda alteração deve ser testada (`php artisan test`), publicada no Git (`origin/main`) e aplicada no Docker online (`tenant-maxleadpro` com restart).
