# Handoff — Auditoria Completa 360°, Blindagem de Segurança & Alinhamento Flagship/Básica

> **Branch:** `main` (`origin/main`) · **Commit base da auditoria:** `28695cd`
> **Servidor Docker online:** `deployer@192.168.1.99` · `/home/deployer/projects/maxleadpro` · container `tenant-maxleadpro` · PostgreSQL `maxleadpro-db` (`maxleadpro`)
> **Status:** 100% entregue, testado (`115/115` testes, `2.540` asserções), publicado no GitHub e validado ao vivo em produção (`https://leads.insanemarketing.com.br`).

---

## 1. O que foi auditado, corrigido e validado

### 1.1 Blindagem Crítica de Segurança (Código + Infra Docker/SSH)
- **SSRF & Vazamento de Credenciais (`app/Support/SafeUrlValidator.php`):**
  - Validação centralizada de URLs externas (`http`/`https`, bloqueio de loopback, faixas privadas RFC1918, link-local e metadata de nuvem) e `resolveWithinRoot()` com `realpath()` contra Path Traversal e symlinks.
  - `MediaGenerationService::download()` envia `Authorization: Bearer` exclusivamente quando o host corresponde exatamente ao host da API configurada (`isSameOriginHost()`).
  - Aplicado em `LocalVideoService`, `WebSnifferService`, `EmailScraperService` e `AiStudioController::resolvePublicPath()`.
  - Removido `Http::withoutVerifying()` de `GoogleMapsService`, `WebSnifferService` e `EmailScraperService`.
- **Autenticação, Multi-Tenant & Privilégios:**
  - Auto-registro público (`GET/POST /register`) desabilitado por padrão (`PLATFORM_ALLOW_PUBLIC_REGISTER=false` via `config('services.platform.allow_public_register')`).
  - Separação explícita de `User::isSuperAdmin()` (via `SUPER_ADMIN_EMAILS` ou tenant primário `#1`), protegendo `FileEditApplier`, `saveSettings`, `diagnostics` e upload/exclusão global de `images/setores/`.
  - `FileEditApplier` bloqueado em produção por padrão (`AI_STUDIO_ALLOW_CODE_EDIT=false`), com checagem de `DENIED_PATTERNS` antes de exceções e validação `realpath()` contra symlinks.
  - `TenantScope` atualizado para **fail-closed apenas quando `auth()->check()` é verdadeiro** e `current_tenant_id` é `null` (preservando CLI, webhooks e previews públicos). `UserController::destroy()` limpa/reatribui `current_tenant_id` ao remover usuário da agência.
  - `TrainingController::answerQuestion()` exige `isAdmin()` e `$difficulties` filtra por operador quando não-admin.
- **Vulnerabilidades Web & Compliance `AGENTS.md`:**
  - Stored XSS corrigido com `@json($siteConfig)` em `template-cinematic.blade.php`, `skill-cinematic-noir.blade.php` e `skill-motion-cinematic.blade.php`.
  - `LeadWebhookController` e `InsaneTrackerClient` migrados para `config('services.*')` sem segredos hardcoded, com `hash_equals()`, fail-closed (`503` se token ausente), deduplicação restrita ao `tenant_id` alvo e `throttle:60,1`.
  - Contratos financeiros (`FinancialController`) gravados no disco privado `local` com download autenticado e isolado por tenant (`GET /admin/financial/{lead}/contract-download`).
  - Sanitização contra CSV/Formula Injection em `AdminController::export()`.
  - `trustProxies` restrito a CIDRs privados/Docker em `bootstrap/app.php` e `throttle` aplicado nas rotas pagas/sensíveis em `routes/web.php` e `routes/auth.php`.
- **Produção Docker (`tenant-maxleadpro`) & Higiene:**
  - `.env` de produção endurecido: `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `PLATFORM_ALLOW_PUBLIC_REGISTER=false`, `AI_STUDIO_ALLOW_CODE_EDIT=false`.
  - `docker-compose.yml` lê `POSTGRES_PASSWORD` de `${DB_PASSWORD}` (sem senha hardcoded).
  - `.dockerignore` inclui `.env-*`, `fix*.py`, `*blade.py`, `storage/app/tmp`.
  - `docker/nginx.conf` inclui `server_tokens off;`, `Referrer-Policy` e `Permissions-Policy`.
  - `docker/entrypoint.sh` protege `storage/app/ai/settings.json` em `0600` (`www-data:www-data`) e remove `chmod 777`.
  - Removidos do Git e do container: `fix.py`, `fix_cards.py`, `fix_syntax.py`, `rewrite_blade.py`, `transform_blade.py`, `tests/Feature/ProfileTest.php`, `/var/www/html/.env-vercel`, `index.nginx-debian.html`, `%{redirect_url}n` e arquivos temporários em `storage/app/tmp/`.

### 1.2 Layouts, Modelos (6 Flagship + Linha Básica), Compliance & Variáveis
- **`phantom-x9` e `lf-resolve`** removidos de `TemplateGeneratorService::builtInTemplates()` (preservados apenas nas rotas públicas de vitrine `/phantom-x9` e `/lf-resolve`), eliminando risco de vazamento de marca/WhatsApp de terceiros em leads reais.
- **Copy interna "tabela MaxLead"** substituída por estrutura neutra aderente ao nicho do lead em `TemplateGeneratorService`.
- **Detecção dos 14 Setores (`PlaybookSectionBuilder` + `SkillLibraryService`):** unificada com fronteira de palavra obrigatória, pontuação por especificidade/nicho e exclusões contra falsos positivos (`Fisioterapia` ≠ Psicologia, `Reformas e Construção` ≠ Arquitetura, `Estética Automotiva` ≠ Estética, `Casa de Carnes` ≠ Imóveis, `Agência de CRM` ≠ Saúde).
- **Zero invenção de provas em leads reais (`CONTRATO-FLAGSHIP-5K.md` §1.6):** `PlaybookSectionBuilder` consome `DEPOIMENTO_1..3` reais (fallback para diferenciais reais quando vazio), nunca inventa nota `4,9 ★` ou portfólio/imóveis fictícios fora do modo mockup, e respeita em cascata `PRIMARY_COLOR`, `HERO_BTN_*`, `CTA_FINAL_*`, `FAQ_*`, `PROCESSO_PASSO_*`, `REGISTRO_PROFISSIONAL` e `SOBRE_PARAGRAFO`.
- **Polimento técnico Flagship + Básica:** letterbox/navbar (`z-index: 70`) + pré-carregamento de frames em `estilo-cinematografico`; `gsap.matchMedia()` em `estilo-motionsites`; remoção de sufixos técnicos nos `<title>` e `CTA Final ·`; formulários de briefing dinâmicos via WhatsApp (`window.__pbSubmitBriefing`), fallback global contra imagens quebradas e `@media (prefers-reduced-motion: reduce)` em `universal-polish.blade.php`; `cinematic-hero` acessível sob `prefers-reduced-motion`; `overflow-x: clip` em `phantom-x9.css`; guards de depoimentos e links WhatsApp corrigidos na Linha Básica.

### 1.3 AI Studio 3.0, Entrega Comercial & Backup v2
- `CommercialDeliveryService`: reescrita de URLs relativas `/storage/` e `/images/` também dentro de blocos `@json(...)` no `export-html`, metadados `badge`/`ticket`/`color` completos em `TemplateGeneratorService::tiers()` e preservação de tier Flagship para `CustomTemplate` derivado de `estilo-*`.
- `AiStudioService`: `ensureCinematicPlan()` estendido para os 6 `estilo-*` e `MEDIA_HERO_FRAMES` protegido contra achatamento em `createCopyProposal()`.
- `MediaProfileService`: normalização explícita de `model = 'local-kenburns'` no modo local.
- `MediaKitService`: prioridade para `SECTOR_PLAYBOOK_SLUG` e preservação de `IMAGE_SOURCE = 'client'` em kits híbridos.
- **Backup v2 100% sincronizado:** `resources/views/gerador-template/backup-v2/` e `resources/skills/cinematograficas-backup-v2/`.

---

## 2. Estado Atual do Ambiente (Pronto para Próxima Fase)
- **Testes:** `115/115` passando (`2.540` asserções), incluindo `tests/Feature/SecurityAndAuditRegressionTest.php`.
- **Produção (`tenant-maxleadpro`):** `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `GET /up => 200`, `GET /login => 200`, `GET /register => 403`, PostgreSQL saudável (`users=2`, `leads=140`, `pages=17`, migrations 100% `Ran`).
- **Pendência opcional de `.env` em produção:** se o webhook inbound (`/api/leads/webhook`) ou Insane Tracker estiverem ativos, confirmar preenchimento de `WEBHOOK_SECRET_TOKEN`, `INSANE_TRACKER_URL` e `INSANE_TRACKER_PUBLIC_KEY` em `/home/deployer/projects/maxleadpro/.env`.

---

## 3. Próxima Fase — Integração de Gateway de Pagamentos (B2B SaaS + Checkout para Clientes Finais)
1. **Billing de Operadores / Contas (SaaS Multi-Tenant):** cobrança de mensalidades de uso da plataforma e compra avulsa de modelos/pacotes Flagship vinculados à conta/agência (`Tenant`), com controle de status de assinatura, faturas e liberação automática via webhook autenticado.
2. **Checkout Direto para Clientes Finais (Leads Fechados):** geração de links de pagamento (Pix, Cartão de Crédito, Boleto, parcelamento ou recorrência) vinculados ao `Lead` / `GeneratedPage` (Linha Básica ou Flagship R$ 5.000+) e serviços contratados, com atualização automática de `contract_status`, `ticket_value`, histórico financeiro e painel `FinancialController`.
3. **Segurança & Arquitetura:** chaves exclusivamente server-side em `config/services.php` + `.env` (`AGENTS.md`), validação criptográfica de assinatura HMAC nos webhooks, idempotência por `event_id`/`transaction_id`, isolamento estrito por `TenantScope` e cobertura completa de testes Feature com `Http::fake()`.
