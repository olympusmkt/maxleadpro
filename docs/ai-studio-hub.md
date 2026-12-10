# MaxLead AI Studio — HUB de Soluções, Correção e Custos

> Versão 2.0 · Substitui o fluxo síncrono antigo por execuções assíncronas,
> timeline de etapas, diagnóstico de erros, correção robusta, catálogo de
> modelos e auditoria de custos.

---

## 1. Visão geral

O AI Studio agora é um HUB com cinco áreas:

| Aba | Para quê |
| --- | --- |
| **Chat & edição** | Conteúdo de páginas, dados do lead, mídia e código (Blade/serviços/rotas). |
| **Diagnóstico** | Saúde do sistema, leitura de erros do `laravel.log` e correção assistida. |
| **Modelos** | Catálogo de templates nativos/personalizados, edição com IA e criação de variações. |
| **Logs & custos** | Histórico de execuções, etapas, tokens, duração, custo estimado e jobs de mídia. |
| **Configuração** | Chaves DeepSeek/OpenRouter e testes de conexão (admin). |

O chat não bloqueia mais a requisição: cada pedido cria um **run** e um job
na fila. A interface acompanha as etapas em tempo real por polling.

---

## 2. Execução assíncrona

### Fluxo

1. `POST /admin/ai-studio/chat` valida o pedido, cria a conversa (se preciso) e
   cria `ai_runs` com status `queued`.
2. O controller enfileira `RunAiStudioChat`.
3. O worker roda **dentro do container da aplicação** (mesmo filesystem das
   edições de código) e executa `AiStudioService::chat`.
4. Cada etapa é gravada em `ai_run_steps` com fase, título, detalhe, status e
   duração.
5. Ao terminar, o run recebe `status=completed`, `result` JSON e tokens/custo.
   Falhas recebem `status=failed` e `error`.
6. O navegador faz polling em `GET /admin/ai-studio/runs/{run}` a cada 1,5s.

### Etapas registradas

| Fase | Exemplo |
| --- | --- |
| `queue` | Pedido enfileirado / worker iniciou |
| `request` | Pedido recebido |
| `context` | Contexto montado, arquivos, skills, setor |
| `ai` | Consulta principal, tokens, modelo e custo |
| `parse` | Resposta JSON interpretada |
| `plan` | Diagnóstico e plano do agente |
| `validation` | Preview de operações, erros por arquivo |
| `correction` | Tentativa 1–3 de correção automática |
| `proposal` | Proposta criada (copy/lead/media/files) |
| `apply` | Alteração aplicada, backup e arquivos |
| `undo` / `reject` | Desfeita ou descartada |
| `done` / `error` | Conclusão ou falha |

### Status do run

`queued`, `running`, `completed`, `failed`.

### Worker em produção

O entrypoint do container inicia o worker quando `RUN_QUEUE_WORKER=true`
(padrão). Isso é obrigatório porque o AI Studio edita arquivos do projeto:
o worker precisa enxergar o **mesmo filesystem** do `php-fpm`.

```env
QUEUE_CONNECTION=database
DB_QUEUE_RETRY_AFTER=330
RUN_QUEUE_WORKER=true
```

O worker roda em loop com `--sleep=2 --tries=1 --timeout=300` e grava em
`storage/logs/queue.log`.

---

## 3. Diagnóstico

### Saúde do sistema

`GET /admin/ai-studio/diagnostics` devolve verificações de:

- banco de dados;
- cache (leitura/escrita);
- storage e permissões;
- chave de chat (DeepSeek);
- chave de mídia (OpenRouter);
- ffmpeg;
- PHP CLI/lint;
- fila (driver, jobs, falhas, runs ativos);
- migrations pendentes;
- erros recentes no log.

Status: `ok`, `warning`, `error`.

### Leitura de erros

`AiDiagnosticsService::recentErrors()` lê o fim do `laravel.log`, agrupa
entradas multilinha, extrai:

- timestamp, nível e mensagem;
- classe da exceção;
- arquivo e linha;
- trace inicial;
- hash estável para deduplicação.

O parser tolera JSON inválido por quebras de linha cruas dentro de
`"exception"` (usa fallback por regex + `stripcslashes`).

### Diagnosticar com IA

`POST /admin/ai-studio/diagnostics` recebe `error_hashes[]` e:

1. reconstrói os erros selecionados;
2. monta um prompt com causa/evidência/plano;
3. adiciona ao contexto os arquivos permitidos citados no erro/trace;
4. cria a conversa e o run `kind=diagnostic`;
5. enfileira o agente.

A resposta do agente deve conter:

```json
{
  "reply": "resumo",
  "diagnosis": "causa raiz objetiva e evidência",
  "plan": ["passo 1", "passo 2"],
  "file_ops": []
}
```

O diff aparece em **Chat & edição** para revisão e aplicação.

---

## 4. Correção com IA

### No momento da proposta

Ao receber `file_ops`, o backend:

1. normaliza até 12 operações;
2. valida todas com `FileEditApplier::preview`;
3. se houver erro, chama `attemptCorrection` até **3 vezes**;
4. cada tentativa inclui:
   - o pedido original;
   - as operações que falharam;
   - a mensagem exata do erro;
   - o conteúdo atual dos arquivos;
   - as âncoras `<!-- AI-SECTION:nome:start -->` disponíveis;
   - instruções de estratégia.
5. a proposta final guarda `correction.attempts`, `manual` (dicas para edição
   manual) e o diff validado.

### Estratégias pedidas ao modelo

- `replace` com `search` literal e único;
- `insert_before`/`insert_after` com âncora AI-SECTION;
- `write` para arquivo pequeno (<120 KB) ou arquivo novo;
- **partial novo** em `resources/views/gerador-template/partials/ai-{slug}.blade.php`
  com `action=write` + `@include(...)` no template.

### Correção manual (fallback)

Quando a IA não fecha a correção:

- a proposta fica `invalid`;
- a interface mostra **Ajuste manual**;
- o operador corrige `search`/`replace` ou troca para `write`;
- `POST /admin/ai-studio/proposals/{proposal}/manual` valida novamente;
- se passar, vira `pending` e pode ser aplicada.

### Aplicação e rollback

`POST /admin/ai-studio/proposals/{proposal}/apply`:

- cria backup em `storage/app/ai/backups/{data}-p{id}`;
- grava os arquivos;
- valida Blade e PHP CLI quando disponível;
- se o lint falhar, restaura tudo;
- registra etapas `apply` e `ai_edit_logs`.

`undo` restaura o backup e registra a etapa `undo`.

> Em Docker, a edição é aplicada no filesystem do container. Para persistir,
> use **Salvar como novo modelo** / **Variação** (storage/app/templates).

---

## 5. Modelos e variações

A aba **Modelos** lista nativos e personalizados com:

- nome, categoria, badge, descrição e caminho do Blade;
- **Editar** (abre o modo Código com o arquivo no contexto);
- **Variação** (copia o modelo atual para um novo template persistente);
- preview no Estúdio.

`POST /admin/ai-studio/templates/variation` cria uma variação sem sobrescrever
o modelo original. O registro vai para `custom_templates` e o Blade para
`storage/app/templates/{slug}.blade.php`.

Fluxo recomendado para mudanças estruturais:

1. editar com IA;
2. revisar/aplicar;
3. criar uma **Variação** (persistente);
4. usar a variação no Estúdio.

---

## 6. Logs & custos

### Tabelas

`ai_runs`:

| Campo | Conteúdo |
| --- | --- |
| `kind` | `chat`, `correction`, `diagnostic`, `manual` |
| `mode` | `page` / `app` |
| `status` | `queued`, `running`, `completed`, `failed` |
| `prompt`, `reply`, `result` | pedido, resposta e resultado completo |
| `provider`, `model` | provedor/modelo usado |
| `tokens_in/out/total` | uso acumulado |
| `cost_usd`, `cost_brl` | custo estimado |
| `duration_ms` | duração |
| `error`, `meta` | falha e metadados |

`ai_run_steps`:

| Campo | Conteúdo |
| --- | --- |
| `sequence`, `phase`, `title`, `detail` | etapa auditável |
| `status` | `pending`, `running`, `done`, `warning`, `failed` |
| `duration_ms` | tempo da etapa |
| `meta` | tokens, custo, arquivos, erros |

### Estimativa de custo do chat

Configurável em `config/services.php`:

```php
'ai' => [
    'pricing' => [
        'input_usd_per_million' => env('AI_PRICE_INPUT_USD_PER_M', 0.27),
        'output_usd_per_million' => env('AI_PRICE_OUTPUT_USD_PER_M', 1.10),
        'usd_brl' => env('AI_USD_BRL', 5.40),
    ],
],
```

O `AiClient` normaliza `usage` de OpenAI-compatible/DeepSeek, Gemini e
Anthropic. O `AiRunLogger` acumula tokens e calcula USD/BRL.

### Mídia

Os jobs de mídia continuam em `ai_media_jobs` com `estimated_cost` e `cost`.
A aba **Logs & custos** soma:

- execuções de IA (chat/diagnóstico/correção/manual);
- jobs de mídia;
- custo do dia e do mês;
- tokens do dia/mês;
- falhas e duração média.

### Endpoints

| Método | Rota | Função |
| --- | --- | --- |
| `POST` | `/admin/ai-studio/chat` | cria run de chat |
| `POST` | `/admin/ai-studio/diagnostics` | cria run de diagnóstico |
| `GET` | `/admin/ai-studio/runs` | lista runs, stats e mídia |
| `GET` | `/admin/ai-studio/runs/{run}` | status/etapas/resultado |
| `POST` | `/admin/ai-studio/proposals/{proposal}/correct` | cria run de correção |
| `POST` | `/admin/ai-studio/proposals/{proposal}/manual` | ajuste manual validado |
| `POST` | `/admin/ai-studio/templates/variation` | cria variação persistente |
| `POST` | `/admin/ai-studio/proposals/{proposal}/apply` | aplica com backup |
| `POST` | `/admin/ai-studio/proposals/{proposal}/undo` | desfaz |

---

## 7. Segurança

- `code`, `files`, `diagnostics`, `variation` e `manual` são **admin-only**.
- Arquivos editáveis seguem a allowlist de `FileEditApplier`.
- Sempre bloqueados: `.env`, `vendor/`, `storage/` (exceto
  `storage/app/templates`), `node_modules/`, `public/geradas/`, build,
  `composer.json`, `package.json`, `.git/`.
- Chaves nunca vão para o navegador; o painel só mostra `has_key/preview`.
- Nenhum conteúdo de erro é enviado à IA sem seleção/contexto do operador.

---

## 8. Checklist de deploy

```bash
php artisan migrate
php artisan view:clear
php artisan config:clear
```

No container:

```env
QUEUE_CONNECTION=database
DB_QUEUE_RETRY_AFTER=330
RUN_QUEUE_WORKER=true
```

1. `docker compose build app`
2. `docker compose up -d app`
3. verificar `storage/logs/queue.log` e `docker logs tenant-maxleadpro`
4. abrir **AI Studio → Diagnóstico** e conferir fila, PHP CLI e chaves
5. abrir **Logs & custos** e confirmar um run de teste
