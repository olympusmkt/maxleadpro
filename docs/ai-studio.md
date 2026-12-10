# MaxLead AI Studio

Módulo de edição por prompt integrado ao painel (`/admin/ai-studio`).
Ele permite corrigir a aplicação e as landing pages em um único pedido,
com revisão e backup antes de qualquer alteração de código.

> **HUB 2.0 (atual):** o AI Studio agora tem execução assíncrona com timeline
> de etapas, diagnóstico de erros, correção automática com até 3 tentativas,
> catálogo de modelos/variações e logs com custos. O contrato completo está
> em [`docs/ai-studio-hub.md`](ai-studio-hub.md). Este documento continua
> válido para configuração, mídia, skills e regras de produto.

## 1. Ativação

1. Acesse **AI Studio** no menu lateral.
2. Clique em **Configurar IA** (somente administradores).
3. Preencha apenas as duas chaves:

| Integração | Chave | Onde obter |
| --- | --- | --- |
| Chat (sempre DeepSeek) | DeepSeek API key | <https://platform.deepseek.com/api_keys> |
| Imagens e vídeos (sempre OpenRouter) | OpenRouter API key | <https://openrouter.ai/keys> |

4. Clique em **Testar chat**, **Testar mídia** e depois em **Salvar**.

As URLs e modelos **não são configurados no painel**; o sistema usa os padrões
das documentações:

- DeepSeek (chat): `https://api.deepseek.com/v1` · `deepseek-chat`
- OpenRouter (mídia): `https://openrouter.ai/api/v1` · imagem `google/gemini-3-pro-image` · vídeo `google/veo-3.1`

O OpenRouter **não é usado para conversar**: o DeepSeek recebe o pedido no chat
e o próprio sistema dispara a geração de imagem/vídeo no OpenRouter.

As chaves ficam criptografadas em `storage/app/ai/settings.json` (fora do Git).
Alternativa por variáveis de ambiente:

```env
AI_PROVIDER=deepseek
AI_API_KEY=sk-...
AI_BASE_URL=https://api.deepseek.com/v1
AI_MODEL=deepseek-chat
AI_MEDIA_API_KEY=sk-or-v1-...
```

> Sem a chave DeepSeek o chat avisa que a IA não está conectada. Sem a chave
> OpenRouter o chat continua funcionando, mas a geração de mídia fica bloqueada.

### Deploy na Vercel

- Configure a chave **somente por variáveis de ambiente** (o arquivo em `storage/app/ai`
  não persiste no serverless).
- O modo **Conteúdo** funciona normalmente (grava no banco).
- **Mídia por IA** grava arquivos em `storage/app/public/images/ai`; em deploy
  imutável use S3/serviço externo ou rode em ambiente self-hosted.
- O modo **Código** é destinado a ambientes self-hosted/local: em deploy imutável
  as edições de arquivo não persistem. Use-o no seu ambiente de desenvolvimento e
  faça o commit normalmente.

> Os JSONs trocados com a interface e o banco estão documentados em
> [`docs/ai-studio-formats.md`](ai-studio-formats.md).

## 2. Dois modos

### Conteúdo (padrão)
Edita a página selecionada: textos, cores, imagens, serviços, FAQ, CTA etc.

- A IA recebe o `copy_data` completo + o schema de variáveis + o setor do lead.
- A resposta vem como `copy_patch` e é **aplicada na hora**.
- Cada campo alterado aparece com valor antigo/novo e botão **Desfazer**.
- O preview da página é atualizado imediatamente.

Exemplos de prompt:

- "Deixe o hero mais específico para advocacia previdenciária e troque as imagens pelas do setor."
- "Reescreva os 6 serviços para uma clínica de estética, com tom premium e sem promessas exageradas."
- "Revise ortografia, acentuação e clareza de toda a página mantendo o tamanho dos textos."

### Código (somente administradores)
Edita arquivos do projeto (templates Blade, serviços, rotas, estilos).

- A IA recebe um mapa do projeto e o conteúdo dos arquivos marcados no painel.
- A resposta vem como operações `replace`/`write`, exibidas em um diff.
- **Nada é alterado até você clicar em "Aplicar alterações"**.
- Ao aplicar: backup automático em `storage/app/ai/backups/...`, validação de
  sintaxe PHP (`php -l`), validação do Blade e limpeza do cache de views. Se o
  lint falhar de verdade, tudo é revertido automaticamente.
- Em container `php-fpm`, o sistema procura o PHP CLI em `PHP_BINDIR/php` e
  `/usr/local/bin/php` (ou `AI_PHP_BINARY`). Se não houver CLI, valida o Blade e
  segue sem reverter por falso positivo.
- O botão **Desfazer** restaura o backup.

Arquivos editáveis (allowlist):

```
app/**, resources/views/**, resources/css/**, resources/js/**,
resources/skills/**, routes/**, config/**, database/migrations/**,
public/css/**, public/js/**, storage/app/templates/**
```

Bloqueados sempre: `.env`, `vendor/`, `storage/`, `node_modules/`,
`public/geradas/`, `public/build/`, `composer.json`, `package.json`, `.git/`.

A IA **não executa comandos de shell** e não acessa o banco diretamente.

## 3. Modelo do site e prompt cinematográfico

Na barra lateral do AI Studio existe o seletor **Modelo do site**:

- lista os templates nativos e os templates salvos;
- inclui o **Premium Cinematográfico** (`template-cinematic`);
- mostra nome, selo e descrição;
- permite **Aplicar modelo nesta página** (admin), preservando a copy e os dados.
- **Premium** seleciona direto o layout cinematográfico; **Modelos** abre a
  grade visual com todos os modelos, com o cinematográfico destacado.
- No Estúdio de Páginas, um banner “Novo: Premium Cinematográfico” também
  seleciona o modelo com um clique.

Abaixo do seletor de cliente/página, o botão **Ver site antigo** abre o site
anterior do lead em nova aba (quando o lead tem `website` cadastrado).

Ao selecionar **Premium Cinematográfico**, aparece o prompt pronto:

> Gere o kit cinematográfico desta página: hero, sobre, serviços, CTA e vídeo de abertura.

Com botões **Copiar** e **Usar no chat**. Não é preciso acrescentar nada ao prompt:
o modelo escolhido, o perfil econômico, o teto de custo e a obrigatoriedade do kit
completo (4 imagens + vídeo + frames) são injetados no contexto do chat. Se a IA
responder um plano parcial, o backend completa os slots faltantes.

O `template-cinematic` é uma implementação **própria da skill**, não uma variação
do Editorial Premium: abertura `.cine` com 120-180 frames na rolagem, 3 momentos
de texto, seções com painéis, imagens `.arte` com máscara, processo, formulário e
WhatsApp flutuante. Sem frames ele já abre com o poster e os 3 momentos; com o
kit, passa a "tocar" a sequência de frames.

O template também renderiza a **FAQ do setor** (quando as chaves `FAQ_*`
existem) e o registro profissional (`REGISTRO_PROFISSIONAL`, ex.: OAB/CRO/CRP/
CRECI) na seção Sobre. A paleta, os rótulos de seção e a FAQ vêm do playbook do
setor, então o mesmo layout muda de acordo com a especialidade.

Ao aplicar o Premium em uma página que já tem mídia, o backend prepara os frames
sozinho e **sem custo**:

- se a página já tem vídeo de hero, ele fatia esse vídeo em 160 frames WebP;
- se só tem a imagem de hero, ele cria um vídeo local (Ken Burns) e fatia;
- se não há vídeo nem imagem, a página abre no modo poster + 3 momentos.

O processo roda na hora (30-60s) e a interface avisa em `media_note` quando os
frames estão prontos. Nada é enviado para a OpenRouter nessa etapa.

## 4. Templates: editar e salvar o resultado aprovado

### Editar o template de uma página
No **AI Studio**, selecione a página e clique em **Editar template com IA**
(ou use o atalho de código no card da página). O modo Código já abre com o
Blade do template no contexto e a IA devolve o diff para aprovação.

- Ex.: “reduza o espaço entre as seções, deixe o WhatsApp fixo no mobile e
  melhore a hierarquia do hero”.
- O arquivo editado é o Blade real do template (ex.:
  `resources/views/gerador-template/template-base.blade.php`).
- Nada é gravado até você clicar em **Aplicar alterações**.

> No Docker, a edição do Blade vale para o container atual. Para tornar o
> resultado permanente e reutilizável, use **Salvar como novo template**.

### Salvar a página como novo template
Depois de aprovar o resultado (conteúdo e/ou layout), clique em
**Salvar como novo template**:

- No card da página em **Páginas Geradas**; ou
- No painel lateral do **AI Studio** (com a página selecionada).

Preencha nome, categoria, selo, descrição, cor e ícone. O template passa a
aparecer no catálogo de modelos (Estúdio, filtros e “Gerar Novo Modelo”).

O que é salvo:

- o **Blade do template** em `storage/app/templates/{slug}.blade.php`
  (volume persistente no Docker);
- a **copy aprovada** (opcional, marcada por padrão), com o nome do cliente,
  nicho, telefone, e-mail e endereço trocados por placeholders;
- os metadados no banco (`custom_templates`).

Ao gerar uma página para outro lead com esse template:

- o layout aprovado é mantido;
- a copy aprovada é reutilizada com o novo nome/nicho/contatos;
- imagens, cores de imagem, setor, logo e links do novo lead são preenchidos
  automaticamente.

Se desmarcar **“Incluir os textos aprovados”**, o template mantém somente o
layout; o conteúdo é gerado pelo setor de cada lead.

Templates salvos podem ser excluídos em **Páginas Geradas → Templates Salvos**
(somente se nenhuma página estiver usando).

## 5. Imagens por setor

O acervo fica em `public/images/setores/` e segue o padrão:

```
{setor}-hero.jpg       → imagem principal (retrato 4:5)
{setor}-sobre.jpg      → seção "Sobre" (paisagem 4:3)
{setor}-servicos.jpg   → seção de serviços (paisagem 4:3)
{setor}-cta.jpg        → opcional, CTA final
```

Extensões aceitas: `.jpg`, `.jpeg`, `.png`, `.webp`, `.avif`.

Setores já incluídos: `advogado`, `dentista`, `medico`, `psicologo`, `estetica`,
`beleza`, `arquiteto`, `imobiliaria`, `contador`, `consultoria`, `tecnologia`,
`marketing`, `educacao`, `veterinario`, `academia`, `restaurante`, `automotivo`,
`moda`, `obras`, `energia-solar`, `turismo`, `industria`, `generico`.

### Como o setor é escolhido
1. O nicho do lead é normalizado (sem acentos).
2. As palavras-chave de cada setor são comparadas com o nicho.
3. Se não houver correspondência, tenta o nome do arquivo publicado.
4. Último recurso: `generico`.

### Atualizar páginas antigas
Em **Páginas Geradas**, clique em **Imagens por Setor**. O sistema substitui
apenas imagens ausentes, genéricas (Unsplash/placeholder) ou inválidas —
fotos reais extraídas do site do cliente são preservadas.

### Adicionar um setor novo sem código
Basta publicar os arquivos com o prefixo do setor. Ex.:

```
public/images/setores/fisioterapeuta-hero.jpg
public/images/setores/fisioterapeuta-sobre.jpg
public/images/setores/fisioterapeuta-servicos.jpg
```

Um lead com nicho "Fisioterapia" passa a usar esse acervo automaticamente.
Para melhorar o reconhecimento (ex.: "fisio", "reabilitação"), adicione as
palavras-chave em `app/Services/SectorLibraryService.php`.

## 6. Limites e cuidados

- Cada conversa envia no máximo 12 arquivos de contexto.
- Cada proposta de código aplica no máximo 12 arquivos.
- Arquivos acima de 500 KB não são editados.
- O histórico guarda as últimas 8 mensagens para dar continuidade.
- Rate limit do chat: 30 requisições por minuto por usuário.
- Operadores comuns podem editar conteúdo de páginas; apenas administradores
  editam código e configuração de IA.

## 7. Skills cinematográficas

As skills ficam versionadas em `resources/skills/cinematograficas/` e são lidas
por `SkillLibraryService`. O `manifest.json` normaliza o catálogo (id, nome,
capacidades, quando usar, referências e modelos de mídia).

| Skill | Grupo | Para quê |
| --- | --- | --- |
| `lp-por-setor` | Playbook & setores | Estrutura, paleta e compliance por especialidade (14 setores) |
| `site-briefing` | Sites genéricos iniciais | Escopo e briefing executável |
| `site-copy` | Sites genéricos iniciais | Textos e CTAs sem inventar provas |
| `site-imagens` | Sites genéricos iniciais | Planejamento/prompts de imagens por seção |
| `site-direcao-de-arte` | Sites genéricos iniciais | Paleta, tipografia, composição |
| `site-animacoes` | Sites genéricos iniciais | Integração de vídeo/frames na rolagem e microinterações |
| `site-responsivo` | Sites genéricos iniciais | Correções de layout em celular/tablet |
| `site-auditoria` | Sites genéricos iniciais | Achados de acessibilidade, desempenho e SEO |
| `site-publicacao` | Sites genéricos iniciais | Checklist e deploy autorizado |
| `site-cinematografico` | Sites cinematográficos completos | Site completo com vídeo na rolagem, frames WebP, imagens integradas ao fundo |
| `site-videos-cinematograficos` | Sites cinematográficos completos | Storyboard e prompts de vídeo de hero |
| `scroll-craft` | Skills externas | Rolagem imersiva, hero em camadas, gramática de página e verificação visual |
| `motionsites-web-builder` | Skills externas | Hero/landing cinematográfica, mídia de fundo, receitas visuais e screenshot |
| `cinematic-scrub-landing` | Skills externas | Vídeo de hero com mouse-scrub, keyframes e narrativa em 5 beats |

> As três skills externas ficam em `resources/skills/cinematograficas/externa/`.
> Elas são referência: o playbook do setor e o compliance do MaxLeadPro sempre
> prevalecem. O `cinematic-scrub-landing` é experimental e não deve ser o padrão
> em setores sóbrios/regulados.

### Playbook de landing page por setor

A skill `lp-por-setor` guarda a arquitetura de página de alta conversão para:

- advocacia;
- odontologia;
- estética e harmonização;
- psicologia;
- saúde e medicina;
- beleza e salão;
- arquitetura e interiores;
- imóveis e locação;
- fisioterapia, Pilates e reabilitação;
- nutrição e emagrecimento;
- veterinária e pet;
- contabilidade consultiva;
- construção, reformas e engenharia;
- educação, cursos e escolas.

Arquivos:

```text
resources/skills/cinematograficas/lp-por-setor/SKILL.md
resources/skills/cinematograficas/lp-por-setor/references/diretrizes-globais.md
resources/skills/cinematograficas/lp-por-setor/references/diretrizes-globais.json
resources/skills/cinematograficas/lp-por-setor/references/estrutura-por-setor.md
resources/skills/cinematograficas/lp-por-setor/references/estrutura-por-setor.json
```

`SkillLibraryService::sectorGuide($niche)` detecta o setor pelo nicho do lead
(com apelidos, sem acento e sem diferenciar maiúsculas) e o AI Studio injeta
automaticamente no contexto:

```text
PLAYBOOK DO SETOR: Odontologia
Objetivo da página: ...
Objetivo de conversão: ...
Paleta sugerida: ...
Tipografia: ...
CTA principal: ...
Estrutura recomendada (siga esta ordem...):
1. Hero...
...
Processo/etapas: ...
Slots de foto real: ...
Compliance obrigatório: ...
```

Além do playbook, todas as conversas recebem as **diretrizes globais**:
container de 1200–1280px, seções com 64–96px de respiro, tipografia serifada
para advocacia/saúde/arquitetura e sans-serif para os demais setores, CTA de
alto contraste com WhatsApp flutuante, mobile-first e a regra de ouro de mídia
(fotos reais só nos slots `[FOTO]`; processo/FAQ/credenciais usam ícones e
painéis).

Assim o agente propõe as seções e a paleta certas para o setor **antes** de
escrever copy ou gerar mídia. Se o nicho não casar com nenhum setor, o playbook
não é injetado e a página segue o modelo escolhido.

O playbook também alimenta a **geração automática** de páginas, em todos os
modelos nativos e no Premium Cinematográfico:

- `PRIMARY_COLOR`/`SECONDARY_COLOR` usam a paleta do setor quando o cliente não
  tem cor de marca;
- `MENU_1..4`, `SERVICOS_TAG`/`SERVICOS_TITULO`, `SOBRE_TAG`,
  `DIFERENCIAIS_TITULO`, `PROCESSO_TAG` e `FAQ_TITULO` usam os rótulos do setor
  (ex.: “Áreas de Atuação”, “Tratamentos”, “Procedimentos”, “Etapas do Projeto”);
- `FAQ_1..4` recebem perguntas e respostas seguras do setor;
- `PROCESSO_PASSO_1..4` recebem o processo/metodologia do setor;
- `DIFERENCIAL_1..4` recebem os diferenciais do setor;
- `SECTOR_*` guarda objetivo de conversão, compliance, tipografia, CTA, slots de
  foto, processo, diferenciais, seções e a direção de arte no `copy_data`;
- `REGISTRO_PROFISSIONAL` só é preenchido com registro real do site do cliente
  (OAB/CRO/CRP/CRM-RQE/CAU/CRECI); caso contrário, fica vazio e o template não
  exibe a linha;
- depoimentos e nota de avaliação só aparecem quando existem dados reais do
  lead (`rating`/`reviews_count`); o gerador não cria depoimentos fictícios;
- `SkillLibraryService::sectorImageStyle()` monta o bloco de arte para imagens
  (clima, sujeitos, paleta hex e o que evitar), anexado aos prompts de
  imagem/vídeo do OpenRouter quando ainda não estiver presente.

Os templates nativos (`template-base`, `template-corporate`,
`template-clinic-trust`, `template-conversion`, `template-pricing-pro`,
`template-pricing-local`, `template-lead-express`) e o `template-cinematic`
passaram a renderizar o processo do setor, a FAQ e o registro real, além de
respeitar a tipografia e os rótulos do playbook.

No AI Studio, a barra lateral mostra **Skills de criação**. Fixar uma skill
grava o id no contexto da conversa e envia as instruções completas (SKILL.md +
referências) ao modelo. O agente também pode pedir uma skill sozinho:

```json
{ "reply": "vou consultar a skill", "load_skills": ["site-cinematografico"] }
```

O template HTML/CSS/JS e o projeto de referência (scroll por frames) estão em
`resources/skills/cinematograficas/site-cinematografico/template/` e
`referencias/projeto-nexo/`.

## 8. Mídia por IA (OpenRouter + vídeo local)

> Regras de identidade, imagens reais do cliente e limites do sniffer estão em
> [`docs/premium-site.md`](premium-site.md). O sniffer atual não tem OCR nem
> visão computacional: ele trabalha com URL, `alt`, dimensões e ordem.

O AI Studio planeja imagens e vídeos e só gera depois da aprovação do operador.
O backend escolhe os modelos; a IA não escolhe modelo caro.

### Seletor de modelo de vídeo

Na barra lateral, em **Vídeo da abertura**, o admin escolhe o modelo de vídeo e vê
a estimativa ao lado. O valor vale para o próximo kit gerado e pode ser trocado
antes do clique em **Gerar mídia** (o seletor também aparece em cada proposta de
mídia, com o total do plano).

| Opção | Modelo | Formato | Custo por vídeo (medido/estimado) |
| --- | --- | --- | --- |
| **Local (Ken Burns)** | ffmpeg | 1080p, 5s, sem áudio | **R$ 0,00** |
| **Veo 3.1 Lite** | `google/veo-3.1-lite` | 720p, 4s, sem áudio | ~R$ 0,65 (US$ 0,12) |
| **Seedance 2.0 Mini** | `bytedance/seedance-2.0-mini` | 480p, 4s, sem áudio | ~R$ 0,77 (US$ 0,142) |
| **Veo 3.1 Fast** | `google/veo-3.1-fast` | 720p, 4s, sem áudio | ~R$ 1,73 (US$ 0,32) |
| **Veo 3.1** | `google/veo-3.1` | 720p, 4s, sem áudio | ~R$ 4,32 (US$ 0,80) — opt-in |

- O botão **Ver modelos e custos** abre uma modal com descrição e preço de cada
  modelo.
- O total mostrado = imagens (≈ R$ 0,05) + vídeo escolhido.
- Acima do teto de R$ 0,30 a geração pede confirmação (`override_budget`).
- A escolha é enviada no chat (`video_key`), fica no `context` da conversa e é
  usada na criação e na execução dos jobs (`params.video_option`).

### Perfis de custo (legado)

| Perfil | Imagens | Vídeo | Estimativa (4 imagens + vídeo) |
| --- | --- | --- | --- |
| **Econômico (padrão)** | FLUX 3 Klein (hero 2K, seções 1K) | Local (Ken Burns, ffmpeg) | ~R$ 0,25–0,30 |
| **Vídeo IA econômico** | FLUX 3 Klein | Veo 3.1 Lite 720p 4s sem áudio | ~R$ 0,85–0,95 |
| **Vídeo IA premium** | FLUX 3 Klein | Veo 3.1 Fast 720p 4s sem áudio | ~R$ 1,90–2,00 |

- `black-forest-labs/flux-3-image-klein`: US$ 0,009 (1K) / US$ 0,014 (2K) — medido.
- `google/veo-3.1-lite`: 720p, 4s, sem áudio — US$ 0,12 (tabela oficial).
- `google/veo-3.1-fast`: 720p, 4s, sem áudio — US$ 0,32.
- `bytedance/seedance-2.0-mini`: 480p 4s medido em US$ 0,142 (mais caro que o Veo Lite; não é o padrão).
- `google/veo-3.1` e `gemini-3-pro-image`: apenas opt-in explícito.

O teto padrão é **R$ 0,30 por página** (`AI_MEDIA_BUDGET_BRL`). Acima disso a
geração só acontece com confirmação.

### Vídeo local e frames (skill cinematográfica)

No perfil econômico o vídeo é gerado localmente com ffmpeg (zoom/pan lento sobre
o hero 2K) e depois:

1. vira MP4 H.264 1080p, 5s, sem áudio;
2. é fatiado em 120–180 frames WebP (fallback JPG):
   - desktop 1920 px;
   - mobile 960 px de altura;
3. gera `frames.json` e um poster;
4. o `template-base` usa `MEDIA_HERO_FRAMES` para tocar a sequência na rolagem
   (canvas, 3 momentos de texto, rolagem reversível, `prefers-reduced-motion`).

Para isso o container precisa de **ffmpeg/ffprobe** (já incluído no Dockerfile).
Custo de API do vídeo local: **R$ 0,00**.

### Kits por setor (reuso)

- A barra lateral do AI Studio mostra o **Kit de mídia do setor**.
- **Reutilizar (R$ 0)** aplica imagens/vídeo/frames aprovados na página.
- **Salvar kit** guarda a mídia atual para todas as páginas do mesmo setor/estilo.
- Tabela `media_kits` (slots JSON) + `MediaKitService`.
- Ao salvar um template, URLs de mídia são dinâmicas; o `MEDIA_KIT_SLUG` pode ser
  reutilizado.

Variáveis canônicas (aliases mantidos para compatibilidade):

```text
MEDIA_HERO_IMAGE / HERO_IMAGE
MEDIA_ABOUT_IMAGE / ABOUT_IMAGE
MEDIA_SERVICES_IMAGE / SERVICES_IMAGE
MEDIA_CTA_IMAGE / CTA_IMAGE
MEDIA_GALLERY_IMAGES / GALLERY_IMAGES
MEDIA_HERO_VIDEO_URL / VIDEO_HERO_URL
MEDIA_HERO_POSTER / VIDEO_HERO_POSTER
MEDIA_HERO_FRAMES
MEDIA_KIT_ID / MEDIA_KIT_SLUG
MEDIA_SOURCE / MEDIA_COST_TOTAL
```

Formatos aceitos no plano:

```json
{
  "kind": "image",
  "target_key": "HERO_IMAGE",
  "prompt": "prompt em inglês, cinematic still, no text, no logo",
  "aspect": "16:9",
  "label": "Hero"
}
```

Para vídeo: `"kind": "video"`, `"target_key": "VIDEO_HERO"`.
O backend aplica resolução/duração/modelo conforme o perfil.

Antes de enviar ao OpenRouter, o backend acrescenta a **direção de arte do
setor** ao prompt (quando ainda não estiver presente): clima, sujeitos, paleta
em hex e o que evitar — sempre com “no text, no letters, no logo, no watermark,
no frame, no border”. O playbook do setor é a fonte dessa direção; sem setor
identificado, o prompt segue como o agente escreveu.

Endpoints usados:

```
POST {base}/images   → { data:[{ b64_json | url, media_type }], usage }
POST {base}/videos   → { id, status, polling_url }
GET  {polling_url}   → { status, unsigned_urls[], usage, error }
```

Custos reais ficam em `ai_media_jobs.cost`; estimativas em
`ai_media_jobs.estimated_cost`.

### Créditos e 402 do OpenRouter

O OpenRouter exige saldo para cobrir o **custo máximo** da requisição. Se o
modelo de imagem exigir uma reserva maior que o saldo, a API responde
`402 weight_exceeds_budget` sem cobrar a imagem. O sistema faz **fallback
automático** para `google/gemini-3.1-flash-lite-image` (1K) e registra o modelo
original em `params.fallback_from`.

Jobs que falharem mostram **Tentar novamente** no cartão de mídia. Imagens
recusadas por orçamento não são cobradas; vídeos aceitos são cobrados no
OpenRouter (ex.: `google/veo-3.1` 8s ≈ US$ 1,60).

`template-base` já exibe `VIDEO_HERO_URL` no hero (poster em `VIDEO_HERO_POSTER`).
Ao salvar a página como novo template, vídeo e imagens são tratados como dados
dinâmicos: não vão para a copy aprovada e podem ser gerados para cada novo lead.

## 9. Lacunas do sniffer (dados que faltaram)

O `SnifferGapService` compara o lead + `copy_data` com o que é essencial e
mostra, na barra lateral do AI Studio, os campos ausentes com prioridade
`critical`, `recommended` ou `optional`.

Dois caminhos para completar:

- **Preencher** (operador): abre um formulário e salva direto no lead/página.
  Telefone, e-mail e endereço são espelhados em `TELEFONE`, `EMAIL`, `ENDERECO`
  e `WHATSAPP_LINK` da página.
- **Perguntar** (agente): insere as perguntas no chat. O operador responde em
  linguagem natural e a IA devolve `lead_patch`; a alteração é aplicada na hora
  e pode ser desfeita, como o `copy_patch`:

```json
{ "lead_patch": { "phone": "(11) 99999-9999", "email": "contato@empresa.com.br" } }
```

Chaves de lead aceitas: `name`, `phone`, `email`, `address`, `niche`, `website`.
A IA nunca deve inventar esses dados; documentos e conversas são a única fonte.

Em **Páginas Geradas**, cada card mostra quantos dados faltam e o link do AI
Studio já abre a página com o painel de lacunas carregado.

## 10. Estrutura técnica

```
app/Services/SectorLibraryService.php
app/Services/TemplateLibraryService.php   → salva/gerencia templates aprovados
app/Models/CustomTemplate.php
app/Http/Controllers/AiStudioController.php
app/Services/Ai/AiClient.php          → chamadas OpenAI/Gemini/Anthropic
app/Services/Ai/AiSettings.php        → chaves + padrões DeepSeek/OpenRouter
app/Services/Ai/AiStudioService.php   → contexto, prompt, propostas
app/Services/Ai/FileEditApplier.php   → allowlist, diff, backup, lint, rollback
app/Services/Ai/SkillLibraryService.php → catálogo/leitura das skills
app/Services/Ai/SnifferGapService.php → lacunas do sniffer + patches
app/Services/Ai/MediaGenerationService.php → imagens/vídeos no OpenRouter
app/Services/Ai/MediaProfileService.php → perfis, custos e teto R$
app/Services/Ai/FrameSequenceService.php → ffmpeg: MP4 → frames + manifesto
app/Services/Ai/LocalVideoService.php → Ken Burns local (custo zero)
app/Services/Ai/MediaKitService.php → kits por setor/reuso
app/Models/AiMediaJob.php             → jobs de mídia (status, custo, asset)
app/Models/MediaKit.php               → kit de mídia aprovado
resources/skills/cinematograficas/    → skills + manifest.json + referências
app/Models/AiConversation.php
app/Models/AiMessage.php
app/Models/AiEditProposal.php
app/Models/AiEditLog.php
app/Models/MediaAsset.php
resources/views/admin/ai-studio.blade.php
resources/views/gerador-template/template-cinematic.blade.php
resources/views/gerador-template/partials/cinematic-hero.blade.php
public/css/cinematic-skill.css
public/js/cinematic-skill.js
resources/views/partials/save-template-modal.blade.php
database/migrations/2026_12_07_000100_create_ai_studio_tables.php
database/migrations/2026_12_07_000200_create_custom_templates_table.php
database/migrations/2026_12_08_000300_create_ai_media_jobs_table.php
database/migrations/2026_12_08_000400_add_ai_fields_to_media_assets_table.php
database/migrations/2026_12_08_000500_create_media_kits_and_profile_fields.php
```

Após atualizar o código, rode:

```bash
php artisan migrate
php artisan view:clear
```
