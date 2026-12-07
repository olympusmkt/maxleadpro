# MaxLead AI Studio

Módulo de edição por prompt integrado ao painel (`/admin/ai-studio`).
Ele permite corrigir a aplicação e as landing pages em um único pedido,
com revisão e backup antes de qualquer alteração de código.

## 1. Ativação

1. Acesse **AI Studio** no menu lateral.
2. Clique em **Configurar IA** (somente administradores).
3. Escolha o provedor e informe a chave. O padrão é **DeepSeek**:

| Provedor | URL base | Modelo sugerido |
| --- | --- | --- |
| **DeepSeek (padrão)** | `https://api.deepseek.com/v1` | `deepseek-chat` |
| OpenAI / compatível | `https://api.openai.com/v1` | `gpt-4o-mini` |
| OpenRouter | `https://openrouter.ai/api/v1` | o modelo desejado |
| Groq | `https://api.groq.com/openai/v1` | `llama-3.3-70b-versatile` |
| Ollama local | `http://localhost:11434/v1` | `qwen2.5-coder` |
| Google Gemini | `https://generativelanguage.googleapis.com/v1beta` | `gemini-2.5-flash` |
| Anthropic | `https://api.anthropic.com/v1` | `claude-sonnet-4-5` |

4. Clique em **Testar conexão** e depois em **Salvar**.

A chave fica criptografada em `storage/app/ai/settings.json` (fora do Git).
Também é possível configurar por variáveis de ambiente:

```env
AI_PROVIDER=deepseek
AI_API_KEY=sk-...
AI_BASE_URL=https://api.deepseek.com/v1
AI_MODEL=deepseek-chat
```

> Sem chave configurada o módulo abre normalmente, mas avisa que a IA não está conectada.

### Deploy na Vercel

- Configure a chave **somente por variáveis de ambiente** (o arquivo em `storage/app/ai`
  não persiste no serverless).
- O modo **Conteúdo** funciona normalmente (grava no banco).
- O modo **Código** é destinado a ambientes self-hosted/local: em deploy imutável
  as edições de arquivo não persistem. Use-o no seu ambiente de desenvolvimento e
  faça o commit normalmente.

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
  sintaxe PHP (`php -l`) e limpeza do cache de views. Se o lint falhar, tudo é
  revertido automaticamente.
- O botão **Desfazer** restaura o backup.

Arquivos editáveis (allowlist):

```
app/**, resources/views/**, resources/css/**, resources/js/**,
routes/**, config/**, database/migrations/**, public/css/**, public/js/**,
storage/app/templates/**
```

Bloqueados sempre: `.env`, `vendor/`, `storage/`, `node_modules/`,
`public/geradas/`, `public/build/`, `composer.json`, `package.json`, `.git/`.

A IA **não executa comandos de shell** e não acessa o banco diretamente.

## 3. Templates: editar e salvar o resultado aprovado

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

## 4. Imagens por setor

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

## 5. Limites e cuidados

- Cada conversa envia no máximo 12 arquivos de contexto.
- Cada proposta de código aplica no máximo 12 arquivos.
- Arquivos acima de 500 KB não são editados.
- O histórico guarda as últimas 8 mensagens para dar continuidade.
- Rate limit do chat: 30 requisições por minuto por usuário.
- Operadores comuns podem editar conteúdo de páginas; apenas administradores
  editam código e configuração de IA.

## 6. Estrutura técnica

```
app/Services/SectorLibraryService.php
app/Services/TemplateLibraryService.php   → salva/gerencia templates aprovados
app/Models/CustomTemplate.php
app/Http/Controllers/AiStudioController.php
app/Services/Ai/AiClient.php          → chamadas OpenAI/Gemini/Anthropic
app/Services/Ai/AiSettings.php        → configuração + criptografia da chave
app/Services/Ai/AiStudioService.php   → contexto, prompt, propostas
app/Services/Ai/FileEditApplier.php   → allowlist, diff, backup, lint, rollback
app/Models/AiConversation.php
app/Models/AiMessage.php
app/Models/AiEditProposal.php
app/Models/AiEditLog.php
resources/views/admin/ai-studio.blade.php
resources/views/partials/save-template-modal.blade.php
database/migrations/2026_12_07_000100_create_ai_studio_tables.php
database/migrations/2026_12_07_000200_create_custom_templates_table.php
```

Após atualizar o código, rode:

```bash
php artisan migrate
php artisan view:clear
```
