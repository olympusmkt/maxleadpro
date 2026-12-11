# Skills cinematográficas (integrated)

Esta pasta guarda as skills que o **MaxLead AI Studio** usa para criar sites
cinematográficos, imagens e vídeos. Elas são instruções em Markdown lidas por
`App\Services\Ai\SkillLibraryService` — não são executadas como plugins.

## Origem

Copiadas de `storage/skills-cinematograficas`:

- `site-cinematografico` (pacote Labrego IA: SKILL.md, references, scripts, template)
- `site-briefing`, `site-direcao-de-arte`, `site-copy`, `site-imagens`,
  `site-videos-cinematograficos`, `site-animacoes`, `site-responsivo`,
  `site-auditoria`, `site-publicacao`
- `referencias/projeto-nexo/`: somente o **código** do projeto de exemplo
  (scroll por frames). Os frames WebP e o `video-master.mp4` (≈36 MB) foram
  omitidos de propósito para não inflar o repositório.
- `externa/scroll-craft/`: skill externa MIT de https://github.com/nateherkai/scroll-craft
- `externa/motionsites-web-builder/`: skill externa de https://github.com/Motionsites-AI/claude-skill
- `externa/cinematic-scrub-landing/`: skill externa MIT de https://github.com/hoodini/ai-agents-skills

Consulte `LICENSE.md` da skill `site-cinematografico` antes de redistribuir.
Os sites gerados não devem carregar assinatura ou crédito da Labrego IA.

## Formatos normalizados

- `manifest.json` → catálogo usado pela IA e pela interface.
  Cada skill tem `id`, `name`, `category`, `description`, `capabilities`,
  `tags`, `when_to_use`, `entry`, `references`, `can_generate_media`, `group`
  e `origin`.
- `defaults` → modelos padrão de imagem/vídeo, aspecto, resolução e bloco de estilo.
- `media_targets` → chaves de destino aceitas (`HERO_IMAGE`, `ABOUT_IMAGE`,
  `SERVICES_IMAGE`, `CTA_IMAGE`, `VIDEO_HERO`, `GALLERY_IMAGES`).

Ao criar uma skill nova:

1. Crie a pasta com `SKILL.md` (frontmatter `name` e `description`).
2. Adicione a entrada em `manifest.json`.
3. Rode `php artisan test tests/Unit/SkillLibraryServiceTest.php`.

## Como o agente usa

O prompt do sistema recebe apenas o catálogo compacto. O conteúdo completo é
carregado quando:

- o operador fixa a skill na barra lateral (vai no contexto da conversa); ou
- o modelo responde `{"load_skills":["site-cinematografico"]}`.

O conteúdo é limitado (≈28 mil caracteres por skill) para não estourar a janela
de contexto. Referências são incluídas na ordem declarada no manifest.

## Contrato de mídia

`MediaGenerationService` segue exatamente os scripts Python:

```
POST {base}/images  { model, prompt, aspect_ratio, resolution }
POST {base}/videos  { model, prompt, duration, resolution, aspect_ratio,
                      generate_audio:false, frame_images?[] }
GET  {polling_url}  → status / unsigned_urls / usage / error
```

Chaves nunca aparecem em prompts ou no front-end. Tudo é gravado em
`storage/app/public/images/ai/...`, registrado em `media_assets` e exibido em
`/admin/images`.
