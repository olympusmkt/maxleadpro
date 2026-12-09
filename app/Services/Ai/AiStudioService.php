<?php

namespace App\Services\Ai;

use App\Models\AiConversation;
use App\Models\AiEditLog;
use App\Models\AiEditProposal;
use App\Models\AiMediaJob;
use App\Models\AiMessage;
use App\Models\GeneratedPage;
use App\Services\SectorLibraryService;
use App\Services\TemplateGeneratorService;
use App\Services\TemplateLibraryService;
use App\Services\WebSnifferService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Orquestra o MaxLead AI Studio: monta contexto do projeto/página, conversa
 * com o provedor de IA e transforma a resposta em propostas aplicáveis.
 */
class AiStudioService
{
    public function __construct(
        protected AiClient $client,
        protected FileEditApplier $files,
        protected TemplateGeneratorService $templates,
        protected WebSnifferService $sniffer,
        protected SkillLibraryService $skills,
        protected SnifferGapService $gaps,
        protected MediaGenerationService $media,
        protected MediaProfileService $profiles,
        protected MediaKitService $kits,
    ) {}

    public function systemPrompt(): string
    {
        $catalog = $this->skills->catalogForPrompt();
        $targets = collect($this->skills->mediaTargetOptions())
            ->map(fn ($target) => "- {$target['key']} ({$target['kind']}, {$target['aspect']}, {$target['resolution']}): ".($target['hint'] ?? ''))
            ->implode("\n");

        $base = <<<'PROMPT'
Você é o engenheiro sênior, designer, diretor de arte e copywriter do MaxLeadPro — um SaaS Laravel que capta leads locais e gera landing pages de alta conversão por nicho.

Sua tarefa é executar pedidos do operador com precisão, em português do Brasil, preservando o padrão visual e a arquitetura existente do sistema. Você também ajuda o operador a completar dados que o sniffer não conseguiu extrair do site do cliente e pode planejar imagens/vídeos gerados por IA (OpenRouter).
FORMATO DE RESPOSTA (obrigatório):
Responda SOMENTE com um único objeto JSON válido, sem markdown, sem comentários.

No MODO PÁGINA (conteúdo de uma landing page gerada):
{
  "reply": "explicação curta do que foi feito",
  "copy_patch": { "CHAVE_DO_COPY": "novo valor" },
  "lead_patch": { "phone": "...", "email": "...", "address": "...", "name": "...", "niche": "...", "website": "..." },
  "media_plan": [
    { "kind": "image|video", "target_key": "HERO_IMAGE", "prompt": "prompt em inglês", "label": "Hero" }
  ],
  "file_ops": [ ... opcional, quando o pedido também mudar o layout ... ]
}

No MODO APLICAÇÃO (código-fonte):
{
  "reply": "explicação curta",
  "file_ops": [
    {
      "path": "resources/views/gerador-template/template-base.blade.php",
      "action": "replace | insert_before | insert_after | write",
      "search": "trecho EXATO e ÚNICO (ou âncora <!-- AI-SECTION:nome:start -->)",
      "replace": "novo trecho / conteúdo a inserir",
      "reason": "por que esta alteração é necessária"
    }
  ]
}

Se precisar ler mais arquivos antes de decidir:
{ "reply": "vou verificar os arquivos", "needs_files": ["caminho/relativo.php"] }

Se precisar das instruções completas de uma skill antes de decidir:
{ "reply": "vou consultar a skill", "load_skills": ["site-cinematografico"] }

REGRAS GERAIS:
- Pedidos de dados ausentes ("o telefone é...", "o e-mail é...", "atendo em...") devem voltar em lead_patch. Só preencha o que o operador informou; nunca invente telefone, e-mail, endereço, prêmio, número ou depoimento.
- copy_patch usa apenas chaves existentes no SCHEMA DE VARIÁVEIS da página (ex.: HERO_TITULO, SOBRE_PARAGRAFO, SERVICO_CARD_1_TITULO, PRIMARY_COLOR...). Use MEDIA/VIDEO apenas quando o schema listar.
- media_plan só deve ser usado quando o pedido envolver criar/trocar imagens ou vídeo de verdade. Use prompts em INGLÊS, com sujeito, composição, luz e "no text, no letters, no logo, no watermark, no frame, no border". Nada é gerado sem o operador clicar em "Gerar mídia".
- Para imagens, inclua no prompt o bloco de estilo da skill (cinematic still, lente, luz, paleta, film grain, editorial photography).
- Para vídeo, descreva um único plano contínuo (sem cortes), com movimento lento de câmera e o que aparece em cada terço. Sem áudio. Mantenha o assunto no terço central (o celular recorta).
- Toda página — QUALQUER modelo nativo (Editorial Premium, Corporativo Executive, Landing Express, Pricing Pro etc.) e também o Premium Cinematográfico — deve seguir o PLAYBOOK DO SETOR informado no contexto: seções na ordem recomendada, paleta sugerida, tipografia e cuidados obrigatórios. Adapte os nomes das seções ao negócio real.
- Respeite também as DIRETRIZES GLOBAIS DE LANDING PAGE abaixo: container de 1200–1280px, espaçamento de 64–96px, tipografia serifada para advocacia/saúde/arquitetura e sans-serif para odontologia/estética/psicologia/beleza/imóveis, CTA de alto contraste e WhatsApp flutuante.
- Não coloque fotos genéricas em seções analíticas/processuais. Use fotos reais do cliente apenas nos slots [FOTO] do setor (hero, sobre, serviços/portfólio). Processo, FAQ, diferenciais e credenciais usam ícones, números e painéis.
- Se o nicho não tiver playbook, mantenha a estrutura do template escolhido e não invente seções, provas ou registros.
- Nos prompts de imagem e vídeo, siga a direção de arte do setor (clima, sujeitos da cena, paleta hex e o que evitar) além do bloco cinematográfico padrão. O backend anexa essa direção automaticamente quando ela não estiver no prompt.
- O backend escolhe os modelos baratos; NÃO envie "model" nem "resolution" no media_plan. Sugira o conjunto completo do kit cinematográfico: HERO_IMAGE, ABOUT_IMAGE, SERVICES_IMAGE, CTA_IMAGE e VIDEO_HERO.
- O vídeo padrão é gerado localmente (movimento Ken Burns) a partir do hero e fatiado em 120–180 frames para a rolagem. Só proponha vídeo de IA se o operador pedir explicitamente.
- Se a página já tiver um kit do setor aprovado, proponha reutilizar o kit em vez de gerar mídia nova (custo R$ 0).
- Nunca inclua a chave da API em prompts, textos ou arquivos.
- Em "replace", o campo "search" deve ser copiado literalmente do arquivo fornecido e aparecer UMA única vez. Inclua contexto suficiente.
- Para ADICIONAR uma nova seção, use action=insert_before ou insert_after com "search" igual a uma âncora existente, por exemplo <!-- AI-SECTION:diferenciais:start -->. NÃO tente adivinhar o trecho final da seção anterior.
- Para substituir um bloco grande, prefira "replace" com início e fim exatos do bloco atual, copiados do arquivo fornecido.
- Nunca invente caminhos. Só edite arquivos listados no mapa do projeto ou fornecidos no contexto.
- Nunca altere .env, vendor, storage (exceto storage/app/templates), composer.lock, node_modules, public/geradas ou arquivos de build.
- Preserve acentuação, indentação, classes CSS e o estilo de código existente.
- Para imagens por setor use SEMPRE /images/setores/{slug}-hero.jpg, -sobre.jpg, -servicos.jpg ou -cta.jpg.
- Não use placeholders genéricos do Unsplash quando houver imagem do setor disponível.
- Se o pedido for ambíguo, faça a interpretação mais útil e explique em "reply".
- Mantenha textos públicos naturais, específicos do setor e sem promessas falsas.
- Pedidos de LAYOUT/ESTRUTURA (novas seções, ordem, espaçamento, CSS, responsividade) podem ser devolvidos como file_ops no próprio modo Página, usando o Blade do template informado. Se o operador estiver no modo Código, use file_ops.
- Quando gerar file_ops no template, preserve as variáveis Blade existentes e o contrato $copyData/$lead.
- Não tente criar ou salvar templates por conta própria: o operador aprova o resultado e usa o botão "Salvar como novo template".
- Se a página já tiver imagem do site do cliente (scraped_images / IMAGE_SOURCE=client), não proponha gerar imagem para substituir sem o operador pedir.

CONTEXTO DO PRODUTO:
- Templates Blade em resources/views/gerador-template (template-base, template-corporate, template-conversion, phantom-x9, lf-resolve).
- Geração de copy/imagens em app/Services/TemplateGeneratorService.php.
- Setores e acervo de imagens em app/Services/SectorLibraryService.php + public/images/setores.
- Biblioteca de mídia (uploads + IA) em app/Models/MediaAsset.php e /admin/images.
- Editor de variáveis em resources/views/admin/generated-pages.blade.php.
- O template-base renderiza VIDEO_HERO_URL como vídeo no hero, usando VIDEO_HERO_POSTER (ou HERO_IMAGE) como poster.
PROMPT;

        return $base."\n\n".$this->skills->globalGuidelinesForPrompt()
            ."\n\nSKILLS DISPONÍVEIS (peça o conteúdo com load_skills quando a tarefa exigir):\n"
            .($catalog ?: '(nenhuma skill instalada)')
            ."\n\nALVOS DE MÍDIA PADRONIZADOS (use exatamente estas chaves em target_key):\n"
            .($targets ?: '(nenhum)')
            ."\n\nSe o operador já fixou skills na conversa, o conteúdo delas vem no CONTEXTO ATUAL. Não repita a skill inteira em copy_patch; use-a para decidir prompts, layout e copy. Skills marcadas como externas (scroll-craft, motionsites-web-builder, cinematic-scrub-landing) são referências: o playbook do setor e o compliance do MaxLeadPro prevalecem sobre estrutura, ordem ou efeito sugerido por elas. Não instale dependências, não rode scripts de terceiros e não use mídia de terceiros sem autorização."
            ."\n\nIDIOMA: explicações e copy em pt-BR; prompts de imagem/vídeo em inglês.";
    }

    /**
     * Mapa enxuto de arquivos editáveis.
     *
     * @return array<string, array<int, string>>
     */
    public function projectMap(): array
    {
        $map = [];
        $extensions = ['php', 'css', 'js', 'json', 'md'];

        foreach (FileEditApplier::ALLOWED_PREFIXES as $prefix) {
            $prefix = rtrim($prefix, '/');
            $absolute = base_path($prefix);
            if (! is_dir($absolute)) {
                continue;
            }

            $files = [];
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($absolute, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }
                $relative = str_replace('\\', '/', substr($file->getPathname(), strlen(base_path()) + 1));
                if (! $this->files->isAllowed($relative)) {
                    continue;
                }
                $extension = strtolower($file->getExtension());
                if (! in_array($extension, $extensions, true)) {
                    continue;
                }
                $files[] = $relative;
            }

            sort($files);
            $map[$prefix] = array_slice($files, 0, 300);
        }

        return $map;
    }

    public function defaultContextFiles(): array
    {
        return array_values(array_filter([
            'app/Services/TemplateGeneratorService.php',
            'app/Services/SectorLibraryService.php',
            'resources/views/gerador-template/template-base.blade.php',
            'resources/views/admin/generated-pages.blade.php',
        ], fn ($path) => File::exists(base_path($path))));
    }

    /**
     * @param  array<int, string>  $filePaths
     * @param  array<int, string>  $skillIds  skills fixadas pelo operador na conversa
     */
    public function chat(AiConversation $conversation, string $prompt, array $filePaths = [], array $skillIds = [], ?string $modelKey = null, ?string $videoKey = null): array
    {
        $prompt = trim($prompt);
        if ($prompt === '') {
            throw new RuntimeException('Escreva o que você quer alterar.');
        }

        $context = $conversation->context ?? [];

        if (! empty($skillIds)) {
            $resolvedSkills = array_column($this->skills->resolve($skillIds), 'id');
            $context['skills'] = array_slice(array_values(array_unique(array_merge($context['skills'] ?? [], $resolvedSkills))), 0, 4);
        }

        if (is_string($modelKey) && $modelKey !== '') {
            $context['model_key'] = $modelKey;
        }

        if (is_string($videoKey) && $videoKey !== '') {
            $context['video_key'] = $this->profiles->videoOption($videoKey)['key'];
        }

        $conversation->context = $context;
        $conversation->save();

        $userMessage = AiMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $prompt,
        ]);

        $messages = [['role' => 'system', 'content' => $this->systemPrompt()]];

        // Histórico curto para dar continuidade ao raciocínio.
        $history = $conversation->messages()
            ->whereIn('role', ['user', 'assistant'])
            ->orderByDesc('id')
            ->limit(8)
            ->get()
            ->reverse();

        foreach ($history as $message) {
            if ($message->id === $userMessage->id) {
                continue;
            }
            $messages[] = [
                'role' => $message->role,
                'content' => Str::limit($message->content, 4000, '…'),
            ];
        }

        $contextBlock = $this->buildContext($conversation, $filePaths);
        $messages[] = [
            'role' => 'user',
            'content' => "PEDIDO DO OPERADOR:\n{$prompt}\n\nCONTEXTO ATUAL:\n{$contextBlock}",
        ];

        $raw = $this->client->complete($messages);
        $data = $this->client->decodeJson($raw);

        if (! is_array($data)) {
            $data = ['reply' => trim($raw)];
        }

        // Segunda rodada quando o modelo pede arquivos e/ou skills adicionais.
        $needed = is_array($data['needs_files'] ?? null) ? $data['needs_files'] : [];
        $requestedSkills = is_array($data['load_skills'] ?? null) ? $this->skills->resolve($data['load_skills']) : [];

        if (! empty($needed) || ! empty($requestedSkills)) {
            $extraFiles = ! empty($needed) ? $this->readContextFiles(array_slice($needed, 0, 8), 120_000) : '';
            $extraSkills = ! empty($requestedSkills) ? $this->skills->load(array_column($requestedSkills, 'id')) : '';

            if ($extraFiles !== '' || $extraSkills !== '') {
                $messages[] = [
                    'role' => 'assistant',
                    'content' => json_encode($data, JSON_UNESCAPED_UNICODE),
                ];

                $extra = '';
                if ($extraFiles !== '') {
                    $extra .= "CONTEÚDO DOS ARQUIVOS SOLICITADOS:\n\n{$extraFiles}\n\n";
                }
                if ($extraSkills !== '') {
                    $extra .= "CONTEÚDO DAS SKILLS SOLICITADAS:\n\n{$extraSkills}\n\n";
                }

                $messages[] = [
                    'role' => 'user',
                    'content' => $extra.'Agora responda com o JSON final (reply + copy_patch/lead_patch/media_plan/file_ops conforme o pedido).',
                ];

                $raw = $this->client->complete($messages);
                $decoded = $this->client->decodeJson($raw);
                $data = is_array($decoded) ? $decoded : ['reply' => trim($raw)];

                if (! empty($requestedSkills)) {
                    $context = $conversation->context ?? [];
                    $context['skills'] = array_slice(array_values(array_unique(array_merge(
                        $context['skills'] ?? [],
                        array_column($requestedSkills, 'id')
                    ))), 0, 4);
                    $conversation->context = $context;
                }
            }
        }

        $reply = trim((string) ($data['reply'] ?? ''));
        if ($reply === '') {
            $reply = 'Pedido processado.';
        }

        $copyProposal = null;
        $leadProposal = null;
        $mediaProposal = null;
        $fileProposal = null;
        $applied = false;
        $changes = [];
        $pageUrl = null;

        $copyPatch = $data['copy_patch'] ?? null;
        $leadPatch = $data['lead_patch'] ?? null;
        $mediaPlan = $data['media_plan'] ?? null;
        $fileOps = $data['file_ops'] ?? null;

        // Modelo premium cinematográfico: garante sempre o kit completo, mesmo
        // que a IA responda plano parcial ou vazio.
        $effectiveModel = $conversation->context['model_key'] ?? null;
        if ($conversation->mode === 'page' && $conversation->page && $effectiveModel === 'template-cinematic') {
            $mediaPlan = $this->ensureCinematicPlan(
                $conversation->page,
                is_array($mediaPlan) ? $mediaPlan : []
            );
        }

        if ($conversation->mode === 'page' && is_array($copyPatch) && ! empty($copyPatch)) {
            $result = $this->createCopyProposal($conversation, $userMessage, $copyPatch);
            $copyProposal = $result['proposal'];
            $applied = $result['applied'] || $applied;
            $changes = array_merge($changes, $result['changes']);
            $pageUrl = $result['page_url'] ?: $pageUrl;
        }

        // Dados que o sniffer não conseguiu extrair: o operador responde no
        // chat e a IA devolve lead_patch, aplicado na hora e reversível.
        if ($conversation->mode === 'page' && is_array($leadPatch) && ! empty($leadPatch)) {
            $result = $this->createLeadProposal($conversation, $userMessage, $leadPatch);
            $leadProposal = $result['proposal'];
            $applied = $result['applied'] || $applied;
            $changes = array_merge($changes, $result['changes']);
            $pageUrl = $result['page_url'] ?: $pageUrl;
        }

        // Plano de mídia: fica pendente até o operador clicar em "Gerar mídia".
        if ($conversation->mode === 'page' && is_array($mediaPlan) && ! empty($mediaPlan)) {
            $mediaProposal = $this->createMediaProposal($conversation, $userMessage, $mediaPlan);
        }

        // file_ops podem vir no modo código ou junto de um copy_patch no modo
        // página (ex.: “mude o texto e adicione uma seção no template”).
        if (is_array($fileOps) && ! empty($fileOps)) {
            $fileProposal = $this->createFileProposal($conversation, $userMessage, $fileOps, $reply);
        }

        $proposals = array_values(array_filter([$copyProposal, $leadProposal, $mediaProposal, $fileProposal]));
        $primaryProposal = $fileProposal ?: ($mediaProposal ?: ($leadProposal ?: $copyProposal));

        $assistant = AiMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $reply,
            'meta' => [
                'proposal_id' => $primaryProposal?->id,
                'proposal_ids' => array_map(fn ($proposal) => $proposal->id, $proposals),
                'applied' => $applied,
                'skills' => $conversation->context['skills'] ?? [],
            ],
        ]);

        if ($conversation->title === null || $conversation->title === '') {
            $conversation->title = Str::limit($prompt, 60);
        }
        $conversation->save();

        return [
            'reply' => $reply,
            'proposal' => $primaryProposal ? $this->serializeProposal($primaryProposal) : null,
            'proposals' => array_map(fn ($proposal) => $this->serializeProposal($proposal), $proposals),
            'applied' => $applied,
            'changes' => $changes,
            'page_url' => $pageUrl,
            'skills' => $conversation->context['skills'] ?? [],
            'gaps' => $conversation->page ? $this->gaps->report($conversation->page->fresh()) : null,
            'message' => $this->serializeMessage($assistant),
        ];
    }

    protected function buildContext(AiConversation $conversation, array $filePaths): string
    {
        $blocks = [];

        if ($conversation->mode === 'page') {
            $page = $conversation->page;
            if (! $page) {
                throw new RuntimeException('Selecione a página que deseja editar.');
            }

            $copy = $page->copy_data ?? [];
            $sector = SectorLibraryService::resolve($page->lead?->niche);
            $images = SectorLibraryService::imagesFor($page->lead?->niche);
            $schema = TemplateGeneratorService::getEditableSchema();

            $blocks[] = "MODO: PÁGINA\nPágina ID: {$page->id}\nTemplate: {$page->template_name}\nLead: ".($page->lead->name ?? '-')."\nNicho: ".($page->lead->niche ?? '-')."\nSetor detectado: {$sector['slug']} ({$sector['label']})\nImagens do setor: ".json_encode($images, JSON_UNESCAPED_UNICODE);

            $sectorGuide = $this->skills->sectorGuideForPrompt(
                $page->lead?->niche ?: (string) ($copy['NICHO_EMPRESA'] ?? '')
            );
            if ($sectorGuide !== '') {
                $blocks[] = $sectorGuide;
            }

            $globalGuidelines = $this->skills->globalGuidelinesForPrompt();
            if ($globalGuidelines !== '') {
                $blocks[] = $globalGuidelines;
            }

            $modelKey = $conversation->context['model_key'] ?? null;
            if (is_string($modelKey) && $modelKey !== '') {
                $catalog = TemplateGeneratorService::getAvailableTemplates();
                $model = $catalog[$modelKey] ?? null;
                $blocks[] = 'MODELO ALVO ESCOLHIDO PELO OPERADOR: '.($model['name'] ?? $modelKey)
                    .($modelKey === 'template-cinematic'
                        ? "\nEste é o layout Premium Cinematográfico: o pedido deve gerar o kit completo (HERO_IMAGE, ABOUT_IMAGE, SERVICES_IMAGE, CTA_IMAGE e VIDEO_HERO), com prompts da skill, vídeo contínuo sem cortes e frames para a rolagem. Preserve logo e fotos reais do cliente."
                        : "\nAdapte o pedido ao layout escolhido.");
            }
            $blocks[] = "TEMPLATE DA PÁGINA: resources/views/gerador-template/{$page->template_name}.blade.php (editável no MODO CÓDIGO; se precisar alterá-lo, peça o arquivo via needs_files e devolva file_ops). Use file_ops também no modo Página quando o pedido for estrutural (layout, seções, CSS). Depois o operador pode salvar a página como um novo template.";
            $blocks[] = "SCHEMA DE VARIÁVEIS EDITÁVEIS:\n".json_encode($schema, JSON_UNESCAPED_UNICODE);
            $blocks[] = "COPY_DATA ATUAL (JSON):\n".json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

            // Inclui o Blade do template para a IA conseguir montar um
            // "search" exato ou usar as âncoras de seção com segurança.
            $templateRelative = $this->templateRelativePath($page->template_name);
            $templateContent = $templateRelative ? $this->files->read($templateRelative, 90_000) : null;
            if ($templateContent) {
                $markers = [];
                if (preg_match_all('/<!--\s*AI-SECTION:([a-zA-Z0-9\-_]+):start\s*-->/', $templateContent, $matches)) {
                    $markers = array_values(array_unique($matches[1]));
                }
                $blocks[] = "ÂNCORAS DE SEÇÃO DISPONÍVEIS NO TEMPLATE (use com insert_before/insert_after):\n"
                    .($markers ? implode(', ', array_map(fn ($marker) => "<!-- AI-SECTION:{$marker}:start -->", $markers)) : '(nenhuma)')
                    ."\nPara adicionar uma seção entre Serviços e Diferenciais, por exemplo, use insert_before com search = <!-- AI-SECTION:diferenciais:start -->.";
                $blocks[] = "TEMPLATE BLADE ATUAL ({$templateRelative}):\n```blade\n{$templateContent}\n```";
            }

            $templateModel = app(TemplateLibraryService::class)->find($page->template_name);
            if ($templateModel) {
                $customVariables = app(TemplateLibraryService::class)->customVariablesFor($templateModel);
                if (! empty($customVariables)) {
                    $variableLines = [];
                    foreach ($customVariables as $variable) {
                        $variableLines[] = "- {$variable['key']} ({$variable['type']}): ".($variable['default'] ?: 'sem default');
                    }
                    $blocks[] = "VARIÁVEIS PERSONALIZADAS DESTE TEMPLATE (já mapeadas; use estes nomes em copy_patch):\n".implode("\n", $variableLines);
                }
            }

            // Dados que o sniffer não conseguiu extrair (para o operador responder).
            $gapReport = $this->gaps->report($page);
            $gapLines = [];
            foreach (array_slice($gapReport['missing'], 0, 18) as $gap) {
                $gapLines[] = "- {$gap['key']} ({$gap['priority']}): {$gap['label']} — pergunta sugerida: {$gap['question']}";
            }
            $blocks[] = "LACUNAS DO SNIFFER (dados ausentes; preencha via lead_patch/copy_patch SOMENTE com o que o operador informar, nunca invente):\n"
                .($gapLines ? implode("\n", $gapLines) : '(nenhuma)')
                ."\nChaves de lead aceitas em lead_patch: name, phone, email, address, niche, website.";

            // Mídia já disponível e alvos padronizados.
            $assets = \App\Models\MediaAsset::query()
                ->orderByDesc('id')
                ->limit(12)
                ->get(['id', 'name', 'category', 'url', 'mime', 'source']);
            if ($assets->isNotEmpty()) {
                $assetLines = $assets->map(fn ($asset) => "- #{$asset->id} [{$asset->category}] {$asset->name}: {$asset->url}")->implode("\n");
                $blocks[] = "BIBLIOTECA DE MÍDIA (reaproveite URLs existentes quando fizer sentido; não invente URL):\n{$assetLines}";
            }

            $mediaTargets = collect($this->skills->mediaTargetOptions())
                ->map(fn ($target) => "- {$target['key']} ({$target['kind']}, {$target['aspect']}, {$target['resolution']}): ".($target['hint'] ?? ''))
                ->implode("\n");
            $mediaConfig = $this->media->config();
            $profiles = $this->profiles->options([]);
            $profileLines = collect($profiles)->map(fn ($profile) => "- {$profile['key']}: {$profile['label']} — {$profile['description']} (teto R$ ".number_format($profile['total_brl'] ?? 0, 2, ',', '.').' para plano vazio)')->implode("\n");
            $videoKey = $this->profiles->videoOption($conversation->context['video_key'] ?? null)['key'];
            $video = $this->profiles->videoOption($videoKey);
            $videoUsd = $this->profiles->videoCost($video['mode'], $video['model'], $video['resolution'], (int) $video['duration']);
            $videoLines = collect($this->profiles->videoOptions())
                ->map(fn ($option) => "- {$option['key']}: {$option['label']} ({$option['resolution']}, {$option['duration']}s) — R$ ".number_format((float) $option['estimated_cost_brl'], 2, ',', '.'))
                ->implode("\n");
            $blocks[] = "GERAÇÃO DE MÍDIA (o backend decide modelo/resolução):\n"
                ."Modelo de vídeo escolhido pelo admin: {$video['label']} ({$video['resolution']}, {$video['duration']}s) — US$ ".number_format($videoUsd, 2, ',', '.')." (~R$ ".number_format($this->profiles->brl($videoUsd), 2, ',', '.').").\n"
                ."NÃO escolha modelo nem resolução no media_plan; apenas proponha o plano. O admin pode trocar o vídeo no seletor.\n"
                ."Opções de vídeo disponíveis:\n{$videoLines}\n"
                ."Perfil padrão: {$this->profiles->defaultProfile()} · teto R$ ".number_format($this->profiles->budgetBrl(), 2, ',', '.')."\n"
                ."Imagem: flux-3-image-klein (hero 2K, seções 1K). Vídeo local (Ken Burns) não usa API e gera MP4 + frames WebP para a rolagem.\n"
                ."Perfis:\n{$profileLines}\nAlvos:\n{$mediaTargets}\n"
                ."Chaves canônicas: MEDIA_HERO_IMAGE, MEDIA_ABOUT_IMAGE, MEDIA_SERVICES_IMAGE, MEDIA_CTA_IMAGE, MEDIA_GALLERY_IMAGES, MEDIA_HERO_VIDEO_URL, MEDIA_HERO_POSTER, MEDIA_HERO_FRAMES, MEDIA_SOURCE, MEDIA_KIT_SLUG, MEDIA_COST_TOTAL.";
        } else {
            $blocks[] = "MODO: APLICAÇÃO (código-fonte)\nRevise os arquivos fornecidos e proponha file_ops precisos.";
            $map = $this->projectMap();
            $compact = [];
            foreach ($map as $group => $paths) {
                $compact[$group] = array_slice($paths, 0, 200);
            }
            $blocks[] = "MAPA DO PROJETO (arquivos editáveis):\n".json_encode($compact, JSON_UNESCAPED_UNICODE);

            $page = $conversation->page;
            if ($page) {
                $templatePath = $this->templateRelativePath($page->template_name);
                $blocks[] = "PÁGINA EM CONTEXTO: #{$page->id} ({$page->template_name}) do lead ".($page->lead->name ?? '-').' | nicho '.($page->lead->niche ?? '-');
                $guideBlock = $this->skills->sectorGuideForPrompt($page->lead?->niche);
                if ($guideBlock !== '') {
                    $blocks[] = $guideBlock;
                }
                $globalGuidelines = $this->skills->globalGuidelinesForPrompt();
                if ($globalGuidelines !== '') {
                    $blocks[] = $globalGuidelines;
                }
                $blocks[] = 'TEMPLATE DA PÁGINA (editável): '.($templatePath ?: '(não localizado)').'. Prefira editar este arquivo quando o pedido for de layout/estrutura.';

                if ($templatePath) {
                    if (! in_array($templatePath, $filePaths, true)) {
                        $filePaths[] = $templatePath;
                    }

                    $templateContent = $this->files->read($templatePath, 90_000);
                    if ($templateContent && preg_match_all('/<!--\s*AI-SECTION:([a-zA-Z0-9\-_]+):start\s*-->/', $templateContent, $matches)) {
                        $markers = array_values(array_unique($matches[1]));
                        $blocks[] = "ÂNCORAS DE SEÇÃO (use insert_before/insert_after):\n"
                            .implode(', ', array_map(fn ($marker) => "<!-- AI-SECTION:{$marker}:start -->", $markers));
                    }
                }
            }

            $contents = $this->readContextFiles($filePaths, 220_000);
            if ($contents !== '') {
                $blocks[] = "ARQUIVOS SELECIONADOS:\n\n{$contents}";
            }
        }

        $pinnedSkills = array_values(array_filter((array) ($conversation->context['skills'] ?? [])));
        if (! empty($pinnedSkills)) {
            $skillContent = $this->skills->load($pinnedSkills, 30000);
            if ($skillContent !== '') {
                $blocks[] = "SKILLS FIXADAS NESTA CONVERSA (siga estas instruções ao propor copy, layout ou mídia):\n\n{$skillContent}";
            }
        }

        return implode("\n\n---\n\n", $blocks);
    }

    /**
     * Caminho relativo do Blade que renderiza a página (nativo ou salvo).
     */
    protected function templateRelativePath(string $templateName): ?string
    {
        try {
            $relative = app(TemplateLibraryService::class)->isCustom($templateName)
                ? 'storage/app/templates/'.$templateName.'.blade.php'
                : 'resources/views/gerador-template/'.$templateName.'.blade.php';
        } catch (\Throwable $e) {
            return null;
        }

        if (! $this->files->isAllowed($relative) || ! file_exists(base_path($relative))) {
            return null;
        }

        return $relative;
    }

    /**
     * @param  array<int, string>  $paths
     */
    protected function readContextFiles(array $paths, int $maxTotalBytes = 200_000): string
    {
        $blocks = [];
        $used = 0;

        foreach (array_unique($paths) as $path) {
            if (! is_string($path)) {
                continue;
            }
            $content = $this->files->read($path, 80_000);
            if ($content === null) {
                continue;
            }
            $size = strlen($content);
            if ($used + $size > $maxTotalBytes) {
                break;
            }
            $used += $size;
            $relative = $this->files->normalizePath($path);
            $blocks[] = "### {$relative}\n```\n{$content}\n```";
        }

        return implode("\n\n", $blocks);
    }

    /**
     * Cria (e já aplica) uma proposta de conteúdo para a página.
     */
    protected function createCopyProposal(AiConversation $conversation, AiMessage $userMessage, array $patch): array
    {
        $page = $conversation->page;
        if (! $page) {
            throw new RuntimeException('Página não encontrada para aplicar as alterações.');
        }

        $current = $page->copy_data ?? [];
        $clean = [];
        $changes = [];

        // Chaves permitidas: as já existentes na página + o schema editável +
        // chaves de imagem/setor que podem não existir em páginas antigas.
        $allowedKeys = array_fill_keys(array_keys($current), true);
        foreach (TemplateGeneratorService::getEditableSchema() as $group) {
            foreach (array_keys($group) as $schemaKey) {
                $allowedKeys[$schemaKey] = true;
            }
        }
        foreach ([
            'GALLERY_IMAGES', 'SERVICES_IMAGE', 'sector_images',
            'SECTOR_SLUG', 'SECTOR_PLAYBOOK_SLUG', 'SECTOR_LABEL', 'SECTOR_ACCENT',
            'SECTOR_OBJECTIVE', 'SECTOR_SECTIONS', 'SECTOR_PALETTE', 'SECTOR_IMAGE_STYLE',
            'SECTOR_SECTIONS_DETAILED', 'SECTOR_CONVERSION_GOAL', 'SECTOR_COMPLIANCE',
            'SECTOR_TYPOGRAPHY', 'SECTOR_FONT_HEADING', 'SECTOR_FONT_BODY',
            'SECTOR_CTA_PRIMARY', 'SECTOR_CTA_SECONDARY', 'SECTOR_CTA_FINAL',
            'SECTOR_PHOTO_SLOTS', 'SECTOR_PROCESS', 'SECTOR_DIFFERENTIATORS',
            'REGISTRO_PROFISSIONAL', 'REGISTRO_LABEL', 'REGISTRO_REQUERIDO',
            'META_DESCRIPTION', 'META_KEYWORDS',
            'VIDEO_HERO_URL', 'VIDEO_HERO_POSTER', 'MEDIA_NOTES',
            'MEDIA_HERO_IMAGE', 'MEDIA_ABOUT_IMAGE', 'MEDIA_SERVICES_IMAGE', 'MEDIA_CTA_IMAGE',
            'MEDIA_GALLERY_IMAGES', 'MEDIA_HERO_VIDEO_URL', 'MEDIA_HERO_POSTER',
            'MEDIA_HERO_FRAMES', 'MEDIA_SOURCE', 'MEDIA_PROFILE', 'MEDIA_COST_TOTAL',
            'MEDIA_MODEL_IMAGE', 'MEDIA_MODEL_VIDEO', 'MEDIA_STYLE', 'IMAGE_SOURCE',
            'MEDIA_KIT_ID', 'MEDIA_KIT_SLUG', 'MEDIA_KIT_NAME',
        ] as $extraKey) {
            $allowedKeys[$extraKey] = true;
        }

        foreach ($patch as $key => $value) {
            $cleanKey = preg_replace('/[^A-Z0-9_]/', '', strtoupper((string) $key));
            if ($cleanKey === '' || ! isset($allowedKeys[$cleanKey])) {
                continue;
            }

            if (is_array($value)) {
                $value = array_values(array_map(
                    fn ($item) => is_scalar($item) ? trim((string) $item) : '',
                    $value
                ));
                $value = array_values(array_filter($value, fn ($item) => $item !== ''));
            } elseif (is_string($value)) {
                $value = trim($value);
            } elseif (! is_scalar($value) && $value !== null) {
                continue;
            }

            if (($current[$cleanKey] ?? null) === $value) {
                continue;
            }

            $changes[] = [
                'key' => $cleanKey,
                'before' => $current[$cleanKey] ?? null,
                'after' => $value,
            ];
            $clean[$cleanKey] = $value;
        }

        if (empty($clean)) {
            return [
                'proposal' => null,
                'applied' => false,
                'changes' => [],
                'page_url' => route('admin.page-generator.preview', $page->id),
            ];
        }

        $before = [];
        foreach (array_keys($clean) as $key) {
            $before[$key] = $current[$key] ?? null;
        }

        if (! empty($clean['PRIMARY_COLOR'])) {
            $contrast = $this->sniffer->getContrastColor($clean['PRIMARY_COLOR']);
            if (($current['PRIMARY_CONTRAST'] ?? null) !== $contrast) {
                $changes[] = [
                    'key' => 'PRIMARY_CONTRAST',
                    'before' => $current['PRIMARY_CONTRAST'] ?? null,
                    'after' => $contrast,
                ];
                $before['PRIMARY_CONTRAST'] = $current['PRIMARY_CONTRAST'] ?? null;
            }
            $clean['PRIMARY_CONTRAST'] = $contrast;
        }

        $diffLines = [];
        foreach ($changes as $change) {
            $old = $this->stringifyValue($change['before']);
            $new = $this->stringifyValue($change['after']);
            $diffLines[] = "• {$change['key']}\n- {$old}\n+ {$new}";
        }

        $proposal = AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'message_id' => $userMessage->id,
            'kind' => 'copy',
            'status' => 'pending',
            'summary' => count($clean).' variável(is) da página atualizada(s) pela IA.',
            'payload' => [
                'page_id' => $page->id,
                'patch' => $clean,
                'before' => $before,
                'changes' => $changes,
            ],
            'diff' => implode("\n\n", $diffLines),
        ]);

        try {
            $page->copy_data = array_merge($current, $clean);
            $page->save();

            $proposal->update([
                'status' => 'applied',
                'applied_by' => auth()->id(),
                'applied_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $proposal->update(['status' => 'failed', 'error' => $e->getMessage()]);
            throw new RuntimeException('Não foi possível salvar as alterações na página: '.$e->getMessage());
        }

        return [
            'proposal' => $proposal->fresh(),
            'applied' => true,
            'changes' => $changes,
            'page_url' => route('admin.page-generator.preview', $page->id),
        ];
    }

    /**
     * Aplica dados do lead informados pelo operador (respostas ao sniffer).
     * Mesma semântica do copy_patch: aplica na hora e pode ser desfeito.
     */
    protected function createLeadProposal(AiConversation $conversation, AiMessage $userMessage, array $patch): array
    {
        $page = $conversation->page;
        if (! $page) {
            throw new RuntimeException('Página não encontrada para aplicar os dados do lead.');
        }

        $result = $this->gaps->apply($page, $patch);
        $changes = $result['changes'];

        if (empty($changes)) {
            return [
                'proposal' => null,
                'applied' => false,
                'changes' => [],
                'page_url' => route('admin.page-generator.preview', $page->id),
            ];
        }

        $before = [];
        foreach ($changes as $change) {
            $before[$change['key']] = $change['before'];
        }

        $diffLines = [];
        foreach ($changes as $change) {
            $diffLines[] = "• {$change['key']}\n- ".$this->stringifyValue($change['before'])."\n+ ".$this->stringifyValue($change['after']);
        }

        try {
            $proposal = AiEditProposal::create([
                'conversation_id' => $conversation->id,
                'message_id' => $userMessage->id,
                'kind' => 'lead',
                'status' => 'applied',
                'summary' => count($changes).' dado(s) do lead/página completado(s).',
                'payload' => [
                    'page_id' => $page->id,
                    'changes' => $changes,
                    'before' => $before,
                ],
                'diff' => implode("\n\n", $diffLines),
                'applied_by' => auth()->id(),
                'applied_at' => now(),
            ]);
        } catch (\Throwable $e) {
            throw new RuntimeException('Não foi possível salvar os dados do lead: '.$e->getMessage());
        }

        return [
            'proposal' => $proposal,
            'applied' => true,
            'changes' => $changes,
            'page_url' => route('admin.page-generator.preview', $page->id),
        ];
    }

    /**
     * Cria a proposta de mídia (imagens/vídeos) pendente de aprovação.
     * Nada é gerado/cobrado até o operador clicar em "Gerar mídia".
     */
    protected function createMediaProposal(AiConversation $conversation, AiMessage $userMessage, array $plan): ?AiEditProposal
    {
        $page = $conversation->page;
        if (! $page) {
            return null;
        }

        $targets = $this->skills->mediaTargets();
        $config = $this->media->config();
        $profileKey = $this->profiles->defaultProfile();
        $sectorNiche = $page->lead?->niche;
        $items = [];

        foreach (array_slice($plan, 0, 8) as $item) {
            if (! is_array($item) || empty($item['prompt'])) {
                continue;
            }

            $kind = ($item['kind'] ?? 'image') === 'video' ? 'video' : 'image';
            $targetKey = isset($item['target_key']) ? strtoupper(preg_replace('/[^A-Z0-9_]/', '', (string) $item['target_key'])) : '';
            $target = $targets[$targetKey] ?? [];
            $prompt = Str::limit(trim((string) $item['prompt']), 4000, '');
            $sectorStyle = $this->skills->sectorImageStyle($sectorNiche, $kind === 'image');

            if ($sectorStyle !== '' && ! str_contains(mb_strtolower($prompt), 'sector mood:')) {
                $prompt = rtrim($prompt, ". \t\n\r\0\x0B").'. '.$sectorStyle;
            }

            $items[] = [
                'kind' => $kind,
                'target_key' => $targetKey ?: ($kind === 'video' ? 'VIDEO_HERO' : 'HERO_IMAGE'),
                'label' => Str::limit((string) ($item['label'] ?? $target['label'] ?? ($kind === 'video' ? 'Vídeo' : 'Imagem')), 120),
                'prompt' => $prompt,
                'aspect' => (string) ($item['aspect'] ?? $target['aspect'] ?? $config['aspect']),
                'duration' => (int) ($item['duration'] ?? $target['duration'] ?? AiSettings::VIDEO_DURATION),
                'first_frame_url' => $item['first_frame_url'] ?? null,
            ];
        }

        if (empty($items)) {
            return null;
        }

        // Garante a abertura cinematográfica da skill: se houver hero e nenhum
        // vídeo no plano, cria um job de vídeo (local por padrão, custo R$ 0).
        $hasVideo = false;
        $hasHero = false;
        foreach ($items as $item) {
            if ($item['kind'] === 'video') {
                $hasVideo = true;
            }
            if ($item['target_key'] === 'HERO_IMAGE') {
                $hasHero = true;
            }
        }
        if (! $hasVideo && $hasHero) {
            $fallbackPrompt = trim((string) (data_get($page->copy_data, 'HERO_PARAGRAFO', '').' Single continuous shot, slow cinematic camera move, no cuts, no text, no logos.'));
            $fallbackStyle = $this->skills->sectorImageStyle($sectorNiche, false);
            if ($fallbackStyle !== '' && ! str_contains(mb_strtolower($fallbackPrompt), 'sector mood:')) {
                $fallbackPrompt = rtrim($fallbackPrompt, ". \t\n\r\0\x0B").'. '.$fallbackStyle;
            }
            $items[] = [
                'kind' => 'video',
                'target_key' => 'VIDEO_HERO',
                'label' => 'Abertura cinematográfica',
                'prompt' => $fallbackPrompt,
                'aspect' => '16:9',
                'duration' => 5,
                'first_frame_url' => null,
            ];
        }

        $videoKey = $this->profiles->videoOption($conversation->context['video_key'] ?? null)['key'];
        $estimate = $this->profiles->estimate($items, $profileKey, $videoKey);
        $options = $this->profiles->options($items);
        $videoOptions = $this->profiles->videoOptions($items, $profileKey);
        $videoEstimate = null;
        foreach ($videoOptions as $option) {
            if ($option['key'] === $videoKey) {
                $videoEstimate = $option;
                break;
            }
        }
        $kit = $this->kits->serialize($this->kits->forPage($page));

        $lines = [];
        if ($kit) {
            $lines[] = "Kit do setor disponível: {$kit['name']} (reutilizar = R$ 0,00).";
        }
        $lines[] = "Perfil padrão: {$estimate['profile_label']} — estimativa R$ ".number_format($estimate['total_brl'], 2, ',', '.');
        if ($videoEstimate) {
            $lines[] = "Vídeo: {$videoEstimate['label']} ({$videoEstimate['resolution']}, {$videoEstimate['duration']}s) — R$ ".number_format((float) $videoEstimate['estimated_cost_brl'], 2, ',', '.');
        }
        foreach ($estimate['lines'] as $index => $line) {
            $lines[] = ($index + 1).". [{$line['kind']}] {$line['target_key']} → {$line['model']} · {$line['resolution']} · R$ ".number_format($line['estimated_cost_brl'], 2, ',', '.');
        }
        foreach ($items as $item) {
            $lines[] = "   prompt: {$item['prompt']}";
        }

        return AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'message_id' => $userMessage->id,
            'kind' => 'media',
            'status' => 'pending',
            'summary' => count($items).' mídia(s) · perfil '.$estimate['profile_label'].' · R$ '.number_format($estimate['total_brl'], 2, ',', '.'),
            'payload' => [
                'page_id' => $page->id,
                'items' => $items,
                'jobs' => [],
                'profile' => $profileKey,
                'estimate' => $estimate,
                'profile_options' => $options,
                'video_key' => $videoKey,
                'video_options' => $videoOptions,
                'video_estimate' => $videoEstimate,
                'kit' => $kit,
            ],
            'diff' => implode("\n", $lines),
        ]);
    }

    /**
     * Garante o kit cinematográfico completo (4 imagens + vídeo) mesmo que a
     * IA responda media_plan parcial ou vazio.
     *
     * @param  array<int, array<string, mixed>>  $plan
     * @return array<int, array<string, mixed>>
     */
    protected function ensureCinematicPlan(GeneratedPage $page, array $plan): array
    {
        $copy = $page->copy_data ?? [];
        $brand = (string) ($copy['NOME_EMPRESA'] ?? $page->lead?->name ?? 'a empresa');
        $niche = (string) ($copy['NICHO_EMPRESA'] ?? $page->lead?->niche ?? 'serviços');
        $style = (string) ($this->skills->defaults()['style_block'] ?? 'cinematic still, 35mm, soft light, film grain, editorial photography, no text, no letters, no logo, no watermark, no frame, no border.');

        $defaults = [
            'HERO_IMAGE' => [
                'kind' => 'image',
                'label' => 'Hero cinematográfico',
                'prompt' => "Wide cinematic establishing shot of the {$niche} environment of {$brand}, subject placed in the center third, generous negative space, background falling into a deep cinematic tone with rim light. {$style}",
            ],
            'ABOUT_IMAGE' => [
                'kind' => 'image',
                'label' => 'Sobre · ambiente',
                'prompt' => "Authentic atmosphere of {$brand} in {$niche}, isolated subject emerging from a seamless background, edges dissolving into the background, subject placed on the right, empty space on the left for a text panel, soft rim light, no horizon line. {$style}",
            ],
            'SERVICES_IMAGE' => [
                'kind' => 'image',
                'label' => 'Serviços · detalhe',
                'prompt' => "Cinematic detail of a {$niche} service delivered by {$brand}, tactile materials, shallow depth of field, isolated from the background, atmospheric light. {$style}",
            ],
            'CTA_IMAGE' => [
                'kind' => 'image',
                'label' => 'CTA · fundo',
                'prompt' => "Atmospheric out-of-focus background for a {$niche} contact section, soft light and texture, subject dissolved into the background, no text, no logos. {$style}",
            ],
            'VIDEO_HERO' => [
                'kind' => 'video',
                'label' => 'Abertura cinematográfica',
                'prompt' => "Single continuous shot, no cuts. The camera performs a slow dolly-in through the {$niche} environment of {$brand}. First third: the space and light reveal. Middle: a concrete detail of the service comes into focus. Final third: the camera settles on a calm closing image that fits the call to action. Smooth, steady, cinematic motion, constant speed, no camera shake, no text, no logos, no people looking at the camera. {$style}",
                'duration' => 5,
            ],
        ];

        $byTarget = [];
        foreach ($plan as $item) {
            if (! is_array($item)) {
                continue;
            }
            $target = strtoupper(preg_replace('/[^A-Z0-9_]/', '', (string) ($item['target_key'] ?? '')));
            if ($target === '') {
                continue;
            }
            $byTarget[$target] = $item;
        }

        foreach ($defaults as $target => $default) {
            $default['target_key'] = $target;
            if (! isset($byTarget[$target])) {
                $byTarget[$target] = $default;
            }
        }

        // Ordem fixa do kit.
        $ordered = [];
        foreach (array_keys($defaults) as $target) {
            $ordered[] = $byTarget[$target];
            unset($byTarget[$target]);
        }
        foreach ($byTarget as $item) {
            $ordered[] = $item;
        }

        return $ordered;
    }
    public function applyMediaProposal(AiEditProposal $proposal, ?string $profileKey = null, bool $overrideBudget = false, ?string $videoKey = null): array
    {
        if ($proposal->kind !== 'media') {
            throw new RuntimeException('Esta proposta não é um plano de mídia.');
        }
        if ($proposal->status === 'rejected') {
            throw new RuntimeException('Este plano de mídia foi descartado.');
        }
        if ($proposal->status === 'applied') {
            return ['jobs' => $proposal->payload['jobs'] ?? []];
        }

        $payload = $proposal->payload;
        $items = $payload['items'] ?? [];
        $page = ! empty($payload['page_id']) ? GeneratedPage::with('lead')->find($payload['page_id']) : null;
        $profileKey = $this->profiles->profile($profileKey ?? $payload['profile'] ?? null)['key'];
        $videoKey = $this->profiles->videoOption($videoKey ?? $payload['video_key'] ?? null)['key'];
        $estimate = $this->profiles->estimate($items, $profileKey, $videoKey);
        $videoOptions = $this->profiles->videoOptions($items, $profileKey);
        $videoEstimate = null;
        foreach ($videoOptions as $option) {
            if ($option['key'] === $videoKey) {
                $videoEstimate = $option;
                break;
            }
        }
        $payload['profile'] = $profileKey;
        $payload['estimate'] = $estimate;
        $payload['profile_options'] = $this->profiles->options($items);
        $payload['video_key'] = $videoKey;
        $payload['video_options'] = $videoOptions;
        $payload['video_estimate'] = $videoEstimate;

        if (! $estimate['within_budget'] && ! $overrideBudget) {
            throw new RuntimeException(
                'Estimativa R$ '.number_format($estimate['total_brl'], 2, ',', '.')
                .' acima do teto de R$ '.number_format($estimate['budget_brl'], 2, ',', '.')
                .'. Escolha um vídeo mais barato ou confirme a geração fora do teto.'
            );
        }

        $video = $this->profiles->videoOption($videoKey);
        $needsApi = false;
        foreach ($items as $item) {
            $kind = ($item['kind'] ?? 'image') === 'video' ? 'video' : 'image';
            if ($kind === 'image' || ($video['mode'] ?? 'local') !== 'local') {
                $needsApi = true;
                break;
            }
        }

        if ($needsApi && ! $this->media->isConfigured()) {
            throw new RuntimeException('Configure a chave OpenRouter em "Configurar IA" para gerar imagens e vídeos.');
        }

        $jobs = $this->media->queue($items, [
            'conversation_id' => $proposal->conversation_id,
            'proposal_id' => $proposal->id,
            'page_id' => $payload['page_id'] ?? null,
            'tenant_id' => $proposal->tenant_id,
            'profile' => $profileKey,
            'video_key' => $videoKey,
            'niche' => $page?->lead?->niche,
        ]);

        // Imagens primeiro: o vídeo local usa o hero recém-gerado como first frame.
        usort($jobs, fn (AiMediaJob $a, AiMediaJob $b) => ($a->kind === 'image' ? 0 : 1) <=> ($b->kind === 'image' ? 0 : 1));

        foreach ($jobs as $job) {
            $this->media->run($job);
        }

        $serialized = array_map(fn (AiMediaJob $job) => $this->serializeMediaJob($job->fresh()), $jobs);

        $payload['jobs'] = $serialized;
        $proposal->update([
            'status' => 'applied',
            'payload' => $payload,
            'applied_by' => auth()->id(),
            'applied_at' => now(),
            'error' => null,
        ]);

        return ['jobs' => $serialized, 'estimate' => $estimate, 'profile' => $profileKey, 'video_key' => $videoKey];
    }

    /**
     * Kit de mídia do setor para a página (ou null).
     */
    public function kitForPage(GeneratedPage $page): ?array
    {
        return $this->kits->serialize($this->kits->forPage($page));
    }

    /**
     * Aplica um kit existente na página (custo zero).
     *
     * @return array{kit:array,changes:array,page_url:string}
     */
    public function applyKitToPage(GeneratedPage $page, bool $preserveClientImages = true): array
    {
        $kit = $this->kits->forPage($page);
        if (! $kit) {
            throw new RuntimeException('Não existe kit de mídia aprovado para este setor.');
        }

        $changes = $this->kits->apply($kit, $page, $preserveClientImages);

        return [
            'kit' => $this->kits->serialize($kit->fresh()),
            'changes' => $changes,
            'page_url' => route('admin.page-generator.preview', $page->id),
        ];
    }

    /**
     * Salva a mídia atual da página como kit reutilizável do setor.
     */
    public function savePageAsKit(GeneratedPage $page, string $name): array
    {
        $kit = $this->kits->saveFromPage($page, $name, auth()->id());

        return [
            'kit' => $this->kits->serialize($kit),
            'page_url' => route('admin.page-generator.preview', $page->id),
        ];
    }

    public function refreshMediaJob(AiMediaJob $job): AiMediaJob
    {
        return $this->media->refresh($job);
    }

    public function retryMediaJob(AiMediaJob $job): AiMediaJob
    {
        return $this->media->retry($job);
    }

    /**
     * Usa a mídia gerada na página (copy) e devolve o alvo aplicado.
     */
    public function attachMediaJob(AiMediaJob $job, ?string $targetKey = null): array
    {
        if ($job->status !== 'completed' || ! $job->url) {
            throw new RuntimeException('A mídia ainda não foi concluída.');
        }

        $page = $job->page ?: GeneratedPage::find($job->generated_page_id);
        if (! $page) {
            throw new RuntimeException('Selecione uma página para usar esta mídia.');
        }

        $key = strtoupper(preg_replace('/[^A-Z0-9_]/', '', (string) ($targetKey ?: $job->target_key)) ?: '');
        $copy = $page->copy_data ?? [];
        $params = $job->params ?? [];
        $cost = (float) ($copy['MEDIA_COST_TOTAL'] ?? 0) + (float) ($job->cost ?? 0);

        if ($job->kind === 'video') {
            $key = 'VIDEO_HERO_URL';
            $before = $copy[$key] ?? null;
            $copy[$key] = $job->url;
            $copy['MEDIA_HERO_VIDEO_URL'] = $job->url;
            $copy['MEDIA_HERO_POSTER'] = $params['frames']['poster'] ?? $copy['VIDEO_HERO_POSTER'] ?? $copy['HERO_IMAGE'] ?? null;
            $copy['VIDEO_HERO_POSTER'] = $copy['MEDIA_HERO_POSTER'];
            if (is_array($params['frames'] ?? null)) {
                $copy['MEDIA_HERO_FRAMES'] = $params['frames'];
            }
            $copy['MEDIA_MODEL_VIDEO'] = $job->model;
            $copy['MEDIA_SOURCE'] = ($params['video_mode'] ?? 'ai') === 'local' ? 'local' : 'ai';
            $copy['MEDIA_PROFILE'] = $job->profile;
            $copy['MEDIA_FRAMES_TOTAL'] = $params['frames']['total'] ?? null;
        } elseif ($key === 'GALLERY_IMAGES') {
            $before = $copy['GALLERY_IMAGES'] ?? [];
            $gallery = is_array($before) ? $before : [];
            $gallery[] = $job->url;
            $gallery = array_values(array_unique($gallery));
            $copy['GALLERY_IMAGES'] = $gallery;
            $copy['MEDIA_GALLERY_IMAGES'] = $gallery;
            $copy['MEDIA_SOURCE'] = 'ai';
        } else {
            $key = $key ?: 'HERO_IMAGE';
            $before = $copy[$key] ?? null;
            $copy[$key] = $job->url;
            $aliases = [
                'HERO_IMAGE' => 'MEDIA_HERO_IMAGE',
                'ABOUT_IMAGE' => 'MEDIA_ABOUT_IMAGE',
                'SERVICES_IMAGE' => 'MEDIA_SERVICES_IMAGE',
                'CTA_IMAGE' => 'MEDIA_CTA_IMAGE',
            ];
            if (isset($aliases[$key])) {
                $copy[$aliases[$key]] = $job->url;
            }
            $copy['IMAGE_SOURCE'] = 'ai';
            $copy['MEDIA_SOURCE'] = 'ai';
            $copy['MEDIA_MODEL_IMAGE'] = $job->model;
            $copy['MEDIA_PROFILE'] = $job->profile;
        }

        $copy['MEDIA_COST_TOTAL'] = round($cost, 4);

        $page->copy_data = $copy;
        $page->save();

        $job->update(['target_key' => $key]);

        return [
            'page_id' => $page->id,
            'key' => $key,
            'before' => $before,
            'after' => $job->kind === 'video' ? $copy['VIDEO_HERO_URL'] : ($copy[$key] ?? null),
            'frames' => $copy['MEDIA_HERO_FRAMES'] ?? null,
            'page_url' => route('admin.page-generator.preview', $page->id),
        ];
    }

    public function serializeMediaJob(AiMediaJob $job): array
    {
        return [
            'id' => $job->id,
            'kind' => $job->kind,
            'status' => $job->status,
            'profile' => $job->profile,
            'label' => $job->label,
            'model' => $job->model,
            'resolution' => $job->params['resolution'] ?? null,
            'prompt' => $job->prompt,
            'target_key' => $job->target_key,
            'url' => $job->url,
            'mime' => $job->asset?->mime,
            'cost' => $job->cost,
            'estimated_cost' => $job->estimated_cost,
            'frames' => $job->params['frames'] ?? null,
            'frames_error' => $job->params['frames_error'] ?? null,
            'error' => $job->error,
            'page_id' => $job->generated_page_id,
            'created_at' => $job->created_at?->toIso8601String(),
            'completed_at' => $job->completed_at?->toIso8601String(),
        ];
    }

    protected function createFileProposal(AiConversation $conversation, AiMessage $userMessage, array $ops, string $reply): AiEditProposal
    {
        $normalized = $this->normalizeFileOps($ops);

        if (empty($normalized)) {
            throw new RuntimeException('A IA não retornou nenhuma edição de arquivo válida.');
        }

        $preview = $this->files->preview($normalized);
        $autoCorrected = false;

        // Se a primeira tentativa não casou os trechos, tenta uma correção
        // automática com o conteúdo real dos arquivos e os erros retornados.
        if ($this->previewHasErrors($preview)) {
            $corrected = $this->attemptCorrection((string) $userMessage->content, $normalized, $preview);
            if (! empty($corrected)) {
                $normalized = $corrected;
                $preview = $this->files->preview($normalized);
                $autoCorrected = true;
            }
        }

        $hasErrors = $this->previewHasErrors($preview);
        $diff = '';
        foreach ($preview as $item) {
            $diff .= "### {$item['path']} ({$item['action']})\n";
            if ($item['error']) {
                $diff .= "ERRO: {$item['error']}\n\n";

                continue;
            }
            $diff .= $item['diff']."\n\n";
        }

        $summary = Str::limit($reply ?: 'Edição de código proposta pela IA', 240);
        if ($autoCorrected) {
            $summary = '[Correção automática] '.$summary;
        } elseif ($hasErrors) {
            $summary = '[Precisa de correção] '.$summary;
        }

        return AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'message_id' => $userMessage->id,
            'kind' => 'files',
            'status' => $hasErrors ? 'invalid' : 'pending',
            'summary' => $summary,
            'payload' => [
                'ops' => $normalized,
                'preview' => $preview,
                'auto_corrected' => $autoCorrected,
            ],
            'diff' => trim($diff),
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $ops
     * @return array<int, array<string, mixed>>
     */
    protected function normalizeFileOps(array $ops): array
    {
        $normalized = [];

        foreach (array_slice($ops, 0, 12) as $op) {
            if (! is_array($op) || empty($op['path'])) {
                continue;
            }

            $action = in_array($op['action'] ?? 'replace', ['replace', 'write', 'insert_before', 'insert_after'], true)
                ? $op['action']
                : 'replace';

            $normalized[] = [
                'path' => (string) $op['path'],
                'action' => $action,
                'search' => (string) ($op['search'] ?? ''),
                'replace' => (string) ($op['replace'] ?? ''),
                'content' => (string) ($op['content'] ?? ''),
                'reason' => (string) ($op['reason'] ?? ''),
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<int, array{path:string,action:string,ok:bool,error:?string,diff:string}>  $preview
     */
    protected function previewHasErrors(array $preview): bool
    {
        foreach ($preview as $item) {
            if (! $item['ok']) {
                return true;
            }
        }

        return false;
    }

    /**
     * Pede à IA uma segunda versão das operações, agora com o conteúdo real
     * dos arquivos e os erros da primeira tentativa.
     *
     * @param  array<int, array<string, mixed>>  $ops
     * @param  array<int, array{path:string,action:string,ok:bool,error:?string,diff:string}>  $preview
     * @return array<int, array<string, mixed>>|null
     */
    protected function attemptCorrection(string $prompt, array $ops, array $preview): ?array
    {
        $failedPaths = [];
        $errors = [];
        foreach ($preview as $item) {
            if (! $item['ok']) {
                $failedPaths[] = $item['path'];
                $errors[] = "- {$item['path']}: {$item['error']}";
            }
        }

        $failedPaths = array_values(array_unique($failedPaths));
        $fileBlocks = [];
        $used = 0;
        foreach ($failedPaths as $path) {
            $content = $this->files->read($path, 60_000);
            if ($content === null) {
                continue;
            }
            $size = strlen($content);
            if ($used + $size > 140_000) {
                break;
            }
            $used += $size;
            $fileBlocks[] = "### {$path}\n```\n{$content}\n```";
        }

        if (empty($fileBlocks)) {
            return null;
        }

        $message = "O operador pediu:\n{$prompt}\n\n"
            ."Sua proposta anterior falhou ao aplicar. Erros:\n".implode("\n", $errors)."\n\n"
            ."OPS QUE FALHARAM:\n".json_encode(array_values(array_filter(
                $ops,
                fn ($op) => in_array($op['path'] ?? '', $failedPaths, true)
            )), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)."\n\n"
            ."CONTEÚDO ATUAL DOS ARQUIVOS:\n\n".implode("\n\n", $fileBlocks)."\n\n"
            ."Corrija e devolva SOMENTE JSON com file_ops completos.\n"
            .'Use action=replace com search copiado LITERALMENTE do conteúdo acima, ou action=insert_before/insert_after usando uma âncora <!-- AI-SECTION:nome:start --> existente.';

        try {
            $raw = $this->client->complete([
                ['role' => 'system', 'content' => $this->systemPrompt()],
                ['role' => 'user', 'content' => $message],
            ]);
            $data = $this->client->decodeJson($raw);
        } catch (\Throwable $e) {
            return null;
        }

        $corrected = $data['file_ops'] ?? null;

        return is_array($corrected) ? $this->normalizeFileOps($corrected) : null;
    }

    public function applyFileProposal(AiEditProposal $proposal): array
    {
        if ($proposal->kind !== 'files') {
            throw new RuntimeException('Esta proposta não é uma edição de arquivos.');
        }
        if ($proposal->status === 'applied') {
            return ['files' => $proposal->payload['applied_files'] ?? []];
        }
        if ($proposal->status === 'rejected') {
            throw new RuntimeException('Esta proposta foi descartada.');
        }
        if ($proposal->status === 'invalid') {
            throw new RuntimeException('Esta proposta precisa de correção antes de ser aplicada.');
        }

        $result = $this->files->apply($proposal->payload['ops'] ?? [], $proposal->id);

        foreach ($result['files'] as $file) {
            AiEditLog::create([
                'proposal_id' => $proposal->id,
                'file_path' => $file['path'],
                'backup_path' => $file['backup'] ? $result['backup_dir'] : null,
                'action' => $file['action'],
                'created_at' => now(),
            ]);
        }

        $payload = $proposal->payload;
        $payload['applied_files'] = $result['files'];
        $payload['backup_dir'] = $result['backup_dir'];

        $proposal->update([
            'status' => 'applied',
            'payload' => $payload,
            'applied_by' => auth()->id(),
            'applied_at' => now(),
            'error' => null,
        ]);

        return $result;
    }

    public function rejectProposal(AiEditProposal $proposal): void
    {
        $proposal->update(['status' => 'rejected']);
    }

    /**
     * Corrige uma proposta de arquivo inválida usando o conteúdo real do
     * arquivo e o erro da tentativa anterior.
     */
    public function correctFileProposal(AiEditProposal $proposal): AiEditProposal
    {
        if ($proposal->kind !== 'files') {
            throw new RuntimeException('Somente propostas de arquivo podem ser corrigidas.');
        }
        if ($proposal->status === 'applied') {
            throw new RuntimeException('Esta proposta já foi aplicada.');
        }

        $ops = $proposal->payload['ops'] ?? [];
        $preview = $this->files->preview($ops);

        if (! $this->previewHasErrors($preview)) {
            $proposal->update(['status' => 'pending', 'error' => null]);

            return $proposal->fresh();
        }

        $message = $proposal->message_id ? AiMessage::find($proposal->message_id) : null;
        $prompt = (string) ($message?->content ?: 'Corrija a edição de template pendente.');

        $corrected = $this->attemptCorrection($prompt, $ops, $preview);
        if (empty($corrected)) {
            throw new RuntimeException('A IA não conseguiu corrigir automaticamente. Reenvie o pedido com mais detalhes ou selecione o trecho manualmente.');
        }

        $newPreview = $this->files->preview($corrected);
        $hasErrors = $this->previewHasErrors($newPreview);

        $diff = '';
        foreach ($newPreview as $item) {
            $diff .= "### {$item['path']} ({$item['action']})\n";
            $diff .= $item['error'] ? "ERRO: {$item['error']}\n\n" : $item['diff']."\n\n";
        }

        $payload = $proposal->payload;
        $payload['ops'] = $corrected;
        $payload['preview'] = $newPreview;
        $payload['auto_corrected'] = true;

        $summary = preg_replace('/^\[(Correção automática|Precisa de correção)\]\s*/u', '', (string) $proposal->summary) ?: 'Edição de código corrigida pela IA.';

        $proposal->update([
            'status' => $hasErrors ? 'invalid' : 'pending',
            'payload' => $payload,
            'diff' => trim($diff),
            'summary' => ($hasErrors ? '[Precisa de correção] ' : '[Correção automática] ').Str::limit($summary, 200),
            'error' => null,
        ]);

        return $proposal->fresh();
    }

    /**
     * Desfaz uma proposta aplicada (copy ou files).
     */
    public function undoProposal(AiEditProposal $proposal): void
    {
        if ($proposal->status !== 'applied') {
            throw new RuntimeException('Somente propostas aplicadas podem ser desfeitas.');
        }

        if ($proposal->kind === 'copy' || $proposal->kind === 'lead') {
            $page = GeneratedPage::find($proposal->payload['page_id'] ?? 0);
            if (! $page) {
                throw new RuntimeException('A página original não existe mais.');
            }

            $copy = $page->copy_data ?? [];
            $lead = $page->lead;
            $leadDirty = false;

            foreach (($proposal->payload['before'] ?? []) as $key => $value) {
                if (str_starts_with((string) $key, 'lead.')) {
                    $field = substr((string) $key, 5);
                    if ($lead && in_array($field, array_keys(\App\Services\Ai\SnifferGapService::LEAD_FIELDS), true)) {
                        $lead->{$field} = $value;
                        $leadDirty = true;
                    }
                    continue;
                }

                $copyKey = str_starts_with((string) $key, 'copy.') ? substr((string) $key, 5) : (string) $key;
                $copy[$copyKey] = $value;
            }

            if ($leadDirty && $lead) {
                $lead->save();
            }

            $page->copy_data = $copy;
            $page->save();
        } elseif ($proposal->kind === 'media') {
            // A mídia gerada permanece na biblioteca; o vínculo com a página
            // é manual e pode ser refeito escolhendo outra imagem/vídeo.
            $proposal->update(['status' => 'reverted', 'applied_at' => null]);

            return;
        } else {
            $payload = $proposal->payload ?? [];
            $backupDir = $payload['backup_dir'] ?? null;
            if (! $backupDir) {
                throw new RuntimeException('Backup da edição não encontrado.');
            }
            $this->files->rollback($payload['applied_files'] ?? [], $backupDir);
        }

        $proposal->update(['status' => 'reverted', 'applied_at' => null]);
    }

    public function serializeProposal(AiEditProposal $proposal): array
    {
        $payload = $proposal->payload ?? [];
        $mediaJobs = $payload['jobs'] ?? [];

        // Status de vídeo muda depois de aplicar; devolve sempre o estado atual.
        if ($proposal->kind === 'media' && ! empty($mediaJobs)) {
            $ids = array_values(array_filter(array_map(fn ($job) => $job['id'] ?? null, $mediaJobs)));
            if (! empty($ids)) {
                $fresh = AiMediaJob::whereIn('id', $ids)->get()->keyBy('id');
                $mediaJobs = array_values(array_filter(array_map(
                    fn ($job) => isset($fresh[$job['id']]) ? $this->serializeMediaJob($fresh[$job['id']]) : $job,
                    $mediaJobs
                )));
            }
        }

        return [
            'id' => $proposal->id,
            'kind' => $proposal->kind,
            'status' => $proposal->status,
            'summary' => $proposal->summary,
            'diff' => $proposal->diff,
            'error' => $proposal->error,
            'applied_at' => $proposal->applied_at?->toIso8601String(),
            'page_id' => $payload['page_id'] ?? null,
            'changes' => $payload['changes'] ?? [],
            'preview' => $payload['preview'] ?? [],
            'applied_files' => $payload['applied_files'] ?? [],
            'media_items' => $payload['items'] ?? [],
            'media_jobs' => $mediaJobs,
            'media_targets' => $this->skills->mediaTargetOptions(),
            'media_profile' => $payload['profile'] ?? null,
            'media_estimate' => $payload['estimate'] ?? null,
            'media_profile_options' => $payload['profile_options'] ?? [],
            'media_video_key' => $payload['video_key'] ?? null,
            'media_video_options' => $payload['video_options'] ?? [],
            'media_video_estimate' => $payload['video_estimate'] ?? null,
            'media_kit' => $payload['kit'] ?? null,
        ];
    }

    public function serializeMessage(AiMessage $message): array
    {
        return [
            'id' => $message->id,
            'role' => $message->role,
            'content' => $message->content,
            'meta' => $message->meta ?? [],
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }

    protected function stringifyValue(mixed $value): string
    {
        if (is_array($value)) {
            return '['.implode(', ', array_map(fn ($v) => is_scalar($v) ? (string) $v : '', $value)).']';
        }
        if ($value === null) {
            return '(vazio)';
        }

        return Str::limit((string) $value, 140, '…');
    }
}
