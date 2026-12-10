# Formatos de dados do MaxLead AI Studio

Contrato único dos JSONs trocados entre a interface, o agente, as skills e os
jobs de mídia. Serve para evoluir o prompt ou integrar outro cliente sem
quebrar o banco.

## 1. Resposta do agente

Sempre um único objeto JSON. Campos são opcionais; use só o que o pedido exige.

### Modo página (conteúdo / dados / mídia)

```json
{
  "reply": "texto curto em pt-BR",
  "copy_patch": { "HERO_TITULO": "novo valor" },
  "lead_patch": { "phone": "(11) 99999-9999" },
  "media_plan": [
    {
      "kind": "image",
      "target_key": "HERO_IMAGE",
      "prompt": "english prompt…",
      "aspect": "16:9",
      "resolution": "2K",
      "duration": 8,
      "model": "google/gemini-3-pro-image",
      "label": "Hero"
    }
  ],
  "file_ops": []
}
```

- `copy_patch` → aplicado na hora (`ai_edit_proposals.kind = copy`).
- `lead_patch` → aplicado na hora (`kind = lead`), com espelhamento em
  `NOME_EMPRESA`, `NICHO_EMPRESA`, `TELEFONE`, `EMAIL`, `ENDERECO` e
  `WHATSAPP_LINK`.
- `media_plan` → fica **pendente** (`kind = media`) até aprovação.
- `file_ops` → diff pendente (`kind = files`).

### Modo aplicação (código)

```json
{
  "reply": "texto curto",
  "file_ops": [
    {
      "path": "resources/views/gerador-template/template-base.blade.php",
      "action": "replace | insert_before | insert_after | write",
      "search": "trecho exato",
      "replace": "novo trecho",
      "reason": "motivo"
    }
  ]
}
```

### Rodada de contexto

```json
{ "reply": "vou verificar", "needs_files": ["app/Models/Lead.php"] }
{ "reply": "vou consultar", "load_skills": ["site-cinematografico"] }
```

## 2. Proposta (`ai_edit_proposals`)

| Campo | Valores |
| --- | --- |
| `kind` | `copy`, `lead`, `media`, `files` |
| `status` | `pending`, `applied`, `rejected`, `reverted`, `failed`, `invalid` |
| `payload` | JSON específico do kind (abaixo) |
| `diff` | texto legível para revisão/aplicação |

Payload por kind:

```json
// copy
{ "page_id": 12, "patch": {"HERO_TITULO": "…"}, "before": {}, "changes": [] }

// lead
{ "page_id": 12, "changes": [], "before": {} }

// media (antes de aplicar)
{ "page_id": 12, "items": [], "jobs": [] }

// media (depois de aplicar)
{ "page_id": 12, "items": [], "jobs": [{ "id": 99, "status": "processing" }] }

// files
{ "ops": [], "preview": [], "backup_dir": "storage/app/ai/backups/…" }
```

Resposta de `serializeProposal()` para a interface:

```json
{
  "id": 7,
  "kind": "media",
  "status": "applied",
  "summary": "2 mídia(s)…",
  "diff": "…",
  "error": null,
  "applied_at": "2026-12-08T12:00:00-03:00",
  "page_id": 12,
  "changes": [],
  "preview": [],
  "applied_files": [],
  "media_items": [],
  "media_jobs": [],
  "media_targets": []
}
```

## 3. Job de mídia (`ai_media_jobs`)

| Campo | Conteúdo |
| --- | --- |
| `kind` | `image` / `video` |
| `status` | `queued`, `processing`, `completed`, `failed`, `cancelled` |
| `provider` / `model` | `openrouter` / id do modelo |
| `prompt` | prompt em inglês |
| `params` | `aspect`, `resolution`, `duration`, `generate_audio`, `first_frame_url` |
| `target_key` | `HERO_IMAGE`, `ABOUT_IMAGE`, `SERVICES_IMAGE`, `CTA_IMAGE`, `VIDEO_HERO`, `GALLERY_IMAGES` |
| `remote_id` / `polling_url` | vídeo no provedor |
| `result_media_id` | FK para `media_assets` |
| `usage` / `cost` | retorno do OpenRouter |

Fluxo:

1. Chat cria proposta `media` com `items`.
2. Operador clica **Gerar mídia** → `ai_media_jobs` (`queued`).
3. Imagem roda síncrona; vídeo fica `processing` e `GET /admin/ai-studio/media/{job}`
   atualiza.
4. **Usar** grava a URL no `copy_data` da página.

## 4. Relatório de lacunas (`SnifferGapService::report`)

```json
{
  "page_id": 12,
  "lead_id": 34,
  "lead_name": "Clínica Sorriso",
  "total": 19,
  "filled": 12,
  "completion": 63,
  "missing": [
    {
      "key": "lead.phone",
      "target": "lead",
      "field": "phone",
      "label": "WhatsApp / telefone",
      "priority": "critical",
      "question": "Qual é o WhatsApp com DDD?",
      "type": "phone",
      "value": "",
      "source": "missing"
    }
  ],
  "critical": [],
  "questions": ["…"]
}
```

- `target`: `lead` (coluna do lead) ou `copy` (chave de `copy_data`).
- `priority`: `critical`, `recommended`, `optional`.
- Formulário do operador envia
  `{ "answers": { "lead.phone": "…", "copy.SOBRE_PARAGRAFO": "…" } }`.
- `apply()` devolve `{ changes, rejected, page, lead }`; `rejected` lista chaves
  com formato inválido (telefone/e-mail/URL).

## 5. Skills (`resources/skills/cinematograficas/manifest.json`)

```json
{
  "version": "2026.12.08",
  "defaults": {
    "image_model": "google/gemini-3-pro-image",
    "video_model": "google/veo-3.1",
    "aspect": "16:9",
    "resolution": "2K",
    "video_duration": 8
  },
  "media_targets": {
    "HERO_IMAGE": { "kind": "image", "aspect": "16:9", "resolution": "2K", "hint": "…" }
  },
  "skills": [
    {
      "id": "site-cinematografico",
      "name": "Site Cinematográfico",
      "category": "direcao",
      "capabilities": ["imagem", "video", "copy"],
      "when_to_use": "…",
      "entry": "site-cinematografico/SKILL.md",
      "references": ["site-cinematografico/references/prompts.md"],
      "can_generate_media": true
    }
  ]
}
```

## 6. Contexto da conversa (`ai_conversations.context`)

```json
{ "files": ["app/…"], "skills": ["site-cinematografico"] }
```

O conteúdo completo da skill não é gravado no banco: só os ids. O
`SkillLibraryService` remonta o texto a cada chamada com limite de caracteres.

## 7. Configuração (`storage/app/ai/settings.json`)

A interface salva **somente as chaves**. URLs e modelos são os padrões oficiais
(DeepSeek para chat, OpenRouter para mídia).

```json
{
  "api_key": "enc:...",
  "keys": {
    "deepseek": "enc:...",
    "openrouter": "enc:..."
  },
  "media": {
    "provider": "openrouter",
    "api_key": "enc:..."
  }
}
```

- `keys.deepseek` / `api_key`: chave do chat (DeepSeek).
- `keys.openrouter` / `media.api_key`: chave de imagem/vídeo (OpenRouter).
- `provider`, `model`, `base_url`, `temperature` e `max_tokens` não são mais
  gravados pela interface; vêm de `config/services.php`.
- A interface recebe apenas `has_key`/`preview` (nunca a chave em claro).
- Fallback por ambiente: `AI_KEY_DEEPSEEK`/`DEEPSEEK_API_KEY` e
  `AI_MEDIA_API_KEY`/`OPENROUTER_API_KEY`.

## 8. Perfis de mídia, kits e frames

Perfis: `economy` (padrão), `ai_economy`, `premium`.

```json
{
  "profile": "economy",
  "estimated_cost": 0.041,
  "budget_cap": 0.30,
  "video_mode": "local"
}
```

- `economy`: FLUX 3 Klein (hero 2K, seções 1K) + vídeo local Ken Burns.
- `ai_economy`: mesmo + `seedance-2.0-mini` 480p 4s sem áudio.
- `premium`: mesmo + `veo-3.1-lite` 720p 4s sem áudio.

### Manifesto de frames (`MEDIA_HERO_FRAMES`)

```json
{
  "total": 160,
  "desktop": "/storage/images/ai/frames/{slug}/desktop/f_{n}.webp",
  "mobile": "/storage/images/ai/frames/{slug}/mobile/f_{n}.webp",
  "poster": "/storage/images/ai/frames/{slug}/desktop/poster.webp",
  "ext": "webp",
  "width": 1920,
  "height": 1080,
  "duration": 5,
  "fps": 32,
  "manifest_url": "/storage/images/ai/frames/{slug}/frames.json"
}
```

O template troca `{n}` por `0001…total`.

### Kit (`media_kits.slots`)

```json
{
  "HERO_IMAGE": "/storage/...",
  "MEDIA_HERO_IMAGE": "/storage/...",
  "ABOUT_IMAGE": "/storage/...",
  "SERVICES_IMAGE": "/storage/...",
  "VIDEO_HERO_URL": "/storage/...mp4",
  "VIDEO_HERO_POSTER": "/storage/...webp",
  "MEDIA_HERO_FRAMES": { "total": 160, "desktop": "…", "mobile": "…", "poster": "…" }
}
```

Reutilizar kit custa R$ 0; a página recebe `MEDIA_SOURCE=kit` e `MEDIA_COST_TOTAL=0`.

## 9. Runs, etapas e custos (HUB 2.0)

O chat agora responde `queued` com um `run_id`; o resultado final é consultado
em `GET /admin/ai-studio/runs/{run}`.

```json
{
  "status": "success",
  "queued": true,
  "conversation_id": 12,
  "run_id": 45,
  "run": {
    "id": 45,
    "kind": "chat",
    "status": "queued",
    "tokens_total": 0,
    "cost_brl": 0,
    "steps": []
  }
}
```

### Run completo

```json
{
  "id": 45,
  "kind": "chat | correction | diagnostic | manual",
  "mode": "page | app",
  "status": "queued | running | completed | failed",
  "prompt": "…",
  "reply": "…",
  "provider": "deepseek",
  "model": "deepseek-chat",
  "tokens_in": 1240,
  "tokens_out": 860,
  "tokens_total": 2100,
  "cost_usd": 0.00128,
  "cost_brl": 0.0069,
  "duration_ms": 3420,
  "error": null,
  "result": { "reply": "…", "proposal": { }, "proposals": [] },
  "steps": []
}
```

### Etapa

```json
{
  "sequence": 4,
  "phase": "correction",
  "title": "Correção automática #1",
  "detail": "1 arquivo com erro · 2 grupos de âncoras · tentando reparar.",
  "status": "warning",
  "duration_ms": 1200,
  "meta": { "remaining_errors": 1 }
}
```

### Proposta de arquivos com correção/manual

```json
{
  "kind": "files",
  "status": "invalid | pending | applied",
  "payload": {
    "ops": [],
    "preview": [],
    "auto_corrected": true,
    "correction": {
      "attempts": [{ "attempt": 1, "result": "partial" }],
      "failed_paths": ["resources/views/..."],
      "errors": ["Trecho não encontrado..."]
    },
    "manual": [
      {
        "path": "resources/views/...",
        "action": "replace",
        "error": "Trecho não encontrado...",
        "search": "…",
        "replace": "…",
        "snippet": "…"
      }
    ]
  }
}
```

### Diagnóstico

`GET /admin/ai-studio/diagnostics`:

```json
{
  "health": [
    { "key": "database", "label": "Banco de dados", "status": "ok", "detail": "…", "meta": {} }
  ],
  "errors": [
    {
      "hash": "9a9119d5870b7f5e",
      "timestamp": "2026-12-10 01:39:12",
      "level": "ERROR",
      "message": "Undefined variable $firstName",
      "exception": "Illuminate\\View\\ViewException :: …",
      "file": "D:/…/storage/framework/views/….php",
      "line": 106,
      "trace": "…"
    }
  ],
  "stats": {},
  "media_stats": {}
}
```
