<?php

namespace App\Services\Ai;

use App\Models\AiConversation;
use App\Models\AiEditLog;
use App\Models\AiEditProposal;
use App\Models\AiMediaJob;
use App\Models\AiMessage;
use App\Models\AiRun;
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
        protected AiRunLogger $runs,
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
  "file_ops": [ ... opcional, quando o pedido também mudar o layout ... ],
  "template_action": { "action": "duplicate", "name": "Nome comercial do novo modelo", "skill": "id-da-skill", "use_on_page": true }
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
  ],
  "template_action": { "action": "duplicate", "name": "Novo modelo", "skill": "id-da-skill" }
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
- Para ADICIONAR uma seção grande, prefira criar um partial novo em resources/views/gerador-template/partials/ai-{slug}.blade.php usando action=write e inserir @include('gerador-template.partials.ai-{slug}') no template com insert_before/insert_after. Isso evita quebrar o template existente e preserva os modelos atuais.
- Para alterações amplas em arquivo pequeno (<120 KB), action=write com o conteúdo completo é permitido. Para arquivos grandes, prefira replace/insert com âncoras AI-SECTION.
- Ao editar um template nativo, preserve as variáveis Blade, o contrato $copyData/$lead e o maior número possível de variações/modelos existentes. Se a mudança for estrutural, recomende salvar a página como novo modelo em vez de sobrescrever o catálogo.
- MODELOS POR SKILL: cada skill pode ter os seus próprios modelos Blade (campo "skill" no catálogo). Quando o operador fixar uma skill, prefira os modelos dela e mantenha a linguagem visual da skill.
- NOVOS MODELOS: use "template_action" quando o operador pedir para "salvar como modelo", "criar uma variação", "não mexer no original", "reaproveitar em outro cliente" ou quando a mudança for estrutural. O sistema DUPLICA o Blade atual para storage/app/templates, cria um CustomTemplate e, se `use_on_page` for true, aponta a página para o novo modelo.
- Se você também enviar file_ops junto de template_action, o sistema redireciona automaticamente as edições do template de origem para o NOVO modelo. Assim o original nunca é sobrescrito.
- Nomeie o novo modelo de forma comercial e específica (ex.: "Clínica Premium · Odontologia"). Use o campo `skill` quando houver uma skill ativa.
- NUNCA sobrescreva um modelo nativo ou de skill sem duplicar. O botão manual "Salvar modelo" continua disponível, mas você pode criar o modelo automaticamente via template_action.
- Em diagnósticos de erro, devolva também "diagnosis" (causa raiz objetiva) e "plan" (array de passos verificáveis), além de file_ops. Não invente causa raiz: cite o arquivo, a linha e a evidência do log.
- Se não houver arquivo suficiente para diagnosticar, peça needs_files com os caminhos exatos antes de propor a correção.
- Preserve acentuação, indentação, classes CSS e o estilo de código existente.
- Para imagens por setor use SEMPRE /images/setores/{slug}-hero.jpg, -sobre.jpg, -servicos.jpg ou -cta.jpg.
- Não use placeholders genéricos do Unsplash quando houver imagem do setor disponível.
- Se o pedido for ambíguo, faça a interpretação mais útil e explique em "reply".
- Mantenha textos públicos naturais, específicos do setor e sem promessas falsas.
- Pedidos de LAYOUT/ESTRUTURA (novas seções, ordem, espaçamento, CSS, responsividade) podem ser devolvidos como file_ops no próprio modo Página, usando o Blade do template informado. Se o operador estiver no modo Código, use file_ops.
- Quando gerar file_ops no template, preserve as variáveis Blade existentes e o contrato $copyData/$lead.
- Você PODE criar e salvar templates automaticamente via template_action (duplicando o original). Para salvar sem editar, envie só template_action. Para editar e salvar, envie file_ops + template_action: as edições vão para a cópia.
- Se a página já tiver imagem do site do cliente (scraped_images / IMAGE_SOURCE=client), não proponha gerar imagem para substituir sem o operador pedir.

CONTEXTO DO PRODUTO:
- Templates Blade em resources/views/gerador-template (template-base, template-corporate, template-conversion, phantom-x9, lf-resolve).
- Modelos nativos por skill em resources/views/gerador-template/skill-models; o vínculo skill → modelos está em resources/skills/cinematograficas/models.json.
- Templates criados pela IA/operador ficam em storage/app/templates (CustomTemplate) e são reutilizáveis em outros clientes.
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
    public function chat(AiConversation $conversation, string $prompt, array $filePaths = [], array $skillIds = [], ?string $modelKey = null, ?string $videoKey = null, ?AiRun $run = null): array
    {
        $prompt = trim($prompt);
        if ($prompt === '') {
            throw new RuntimeException('Escreva o que você quer alterar.');
        }

        if (! $run) {
            $run = $this->runs->start([
                'conversation_id' => $conversation->id,
                'generated_page_id' => $conversation->generated_page_id,
                'kind' => 'chat',
                'mode' => $conversation->mode,
                'status' => 'running',
                'prompt' => $prompt,
                'meta' => [
                    'files' => $filePaths,
                    'skills' => $skillIds,
                    'model_key' => $modelKey,
                    'video_key' => $videoKey,
                ],
            ]);
        } else {
            $run = $this->runs->markRunning($run);
        }

        $run->update([
            'conversation_id' => $conversation->id,
            'generated_page_id' => $conversation->generated_page_id,
            'mode' => $conversation->mode,
            'prompt' => $prompt,
        ]);

        $this->runs->step(
            $run,
            'request',
            'Pedido recebido',
            'Modo '.$conversation->mode.' · '.count($filePaths).' arquivo(s) de contexto · '.count($skillIds).' skill(s) fixada(s).',
            'done'
        );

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

        $this->runs->step(
            $run,
            'context',
            'Contexto montado',
            'Página: '.($conversation->page?->lead?->name ?? 'nenhuma').' · arquivos: '.implode(', ', array_slice($filePaths, 0, 8)).' · skills: '.(implode(', ', $conversation->context['skills'] ?? []) ?: 'nenhuma'),
            'done',
            [
                'page_id' => $conversation->generated_page_id,
                'files' => array_values($filePaths),
                'skills' => $conversation->context['skills'] ?? [],
                'context_bytes' => strlen($contextBlock),
            ]
        );

        $raw = $this->callAi($messages, $run, 'Consulta principal ao modelo');
        $data = $this->client->decodeJson($raw);

        if (! is_array($data)) {
            $data = ['reply' => trim($raw)];
        }

        $this->runs->step(
            $run,
            'parse',
            'Resposta interpretada',
            'Chaves retornadas: '.(implode(', ', array_keys($data)) ?: 'nenhuma').'.',
            'done'
        );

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

                $this->runs->step(
                    $run,
                    'context',
                    'Contexto adicional carregado',
                    'Arquivos solicitados: '.(implode(', ', array_slice($needed, 0, 8)) ?: 'nenhum').' · skills: '.(implode(', ', array_column($requestedSkills, 'id')) ?: 'nenhuma'),
                    'done'
                );

                $raw = $this->callAi($messages, $run, 'Segunda rodada com contexto adicional');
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

        $diagnosis = is_string($data['diagnosis'] ?? null) ? trim($data['diagnosis']) : null;
        $agentPlan = is_array($data['plan'] ?? null) ? array_values(array_filter(array_map(
            fn ($step) => is_scalar($step) ? (string) $step : (is_array($step) ? json_encode($step, JSON_UNESCAPED_UNICODE) : ''),
            $data['plan']
        ))) : [];

        if ($diagnosis !== null || ! empty($agentPlan)) {
            $this->runs->step(
                $run,
                'plan',
                'Plano do agente',
                $diagnosis ?: 'Plano retornado pelo modelo.',
                'done',
                ['plan' => $agentPlan, 'diagnosis' => $diagnosis]
            );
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
        $templateAction = is_array($data['template_action'] ?? null) ? $data['template_action'] : null;

        // Duplica o modelo atual (ou o informado) para um novo CustomTemplate
        // antes de aplicar file_ops, para nunca sobrescrever o original.
        $savedTemplate = null;
        if ($templateAction) {
            $savedTemplate = $this->handleTemplateAction($conversation, $templateAction, $run);

            if ($savedTemplate && ! empty($savedTemplate['use_on_page']) && $conversation->page) {
                $pageUrl = route('admin.page-generator.preview', $conversation->page->id);
            }

            if ($savedTemplate && ! empty($savedTemplate['path_map']) && is_array($fileOps)) {
                $map = $savedTemplate['path_map'];
                foreach ($fileOps as $index => $op) {
                    if (is_array($op) && isset($op['path']) && isset($map[$op['path']])) {
                        $fileOps[$index]['path'] = $map[$op['path']];
                    }
                }
            }
        }

        // Modelo cinematográfico ou qualquer dos 6 Estilos Flagship (estilo-*):
        // garante o kit completo quando houver plano de mídia (ou no template-cinematic).
        $effectiveModel = $conversation->context['model_key'] ?? null;
        $activeTemplate = (string) ($effectiveModel ?: ($conversation->page->template_name ?? ''));
        $isFlagshipStyle = str_starts_with($activeTemplate, 'estilo-');
        if (
            $conversation->mode === 'page'
            && $conversation->page
            && ($activeTemplate === 'template-cinematic' || ($isFlagshipStyle && is_array($mediaPlan) && ! empty($mediaPlan)))
        ) {
            $mediaPlan = $this->ensureCinematicPlan(
                $conversation->page,
                is_array($mediaPlan) ? $mediaPlan : []
            );
        }

        if ($conversation->mode === 'page' && is_array($copyPatch) && ! empty($copyPatch)) {
            $result = $this->createCopyProposal($conversation, $userMessage, $copyPatch, $run);
            $copyProposal = $result['proposal'];
            $applied = $result['applied'] || $applied;
            $changes = array_merge($changes, $result['changes']);
            $pageUrl = $result['page_url'] ?: $pageUrl;
        }

        // Dados que o sniffer não conseguiu extrair: o operador responde no
        // chat e a IA devolve lead_patch, aplicado na hora e reversível.
        if ($conversation->mode === 'page' && is_array($leadPatch) && ! empty($leadPatch)) {
            $result = $this->createLeadProposal($conversation, $userMessage, $leadPatch, $run);
            $leadProposal = $result['proposal'];
            $applied = $result['applied'] || $applied;
            $changes = array_merge($changes, $result['changes']);
            $pageUrl = $result['page_url'] ?: $pageUrl;
        }

        // Plano de mídia: fica pendente até o operador clicar em "Gerar mídia".
        if ($conversation->mode === 'page' && is_array($mediaPlan) && ! empty($mediaPlan)) {
            $mediaProposal = $this->createMediaProposal($conversation, $userMessage, $mediaPlan, $run);
        }

        // file_ops podem vir no modo código ou junto de um copy_patch no modo
        // página (ex.: “mude o texto e adicione uma seção no template”).
        if (is_array($fileOps) && ! empty($fileOps)) {
            $fileProposal = $this->createFileProposal($conversation, $userMessage, $fileOps, $reply, $run);
        }

        $proposals = array_values(array_filter([$copyProposal, $leadProposal, $mediaProposal, $fileProposal]));
        $primaryProposal = $fileProposal ?: ($mediaProposal ?: ($leadProposal ?: $copyProposal));

        $assistant = AiMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $reply,
            'meta' => [
                'run_id' => $run->id,
                'proposal_id' => $primaryProposal?->id,
                'proposal_ids' => array_map(fn ($proposal) => $proposal->id, $proposals),
                'applied' => $applied,
                'skills' => $conversation->context['skills'] ?? [],
                'diagnosis' => $diagnosis,
                'plan' => $agentPlan,
                'tokens_total' => (int) $run->tokens_total,
                'cost_brl' => (float) $run->cost_brl,
                'saved_template' => $savedTemplate['slug'] ?? null,
            ],
        ]);

        if ($conversation->title === null || $conversation->title === '') {
            $conversation->title = Str::limit($prompt, 60);
        }
        $conversation->save();

        $result = [
            'reply' => $reply,
            'proposal' => $primaryProposal ? $this->serializeProposal($primaryProposal) : null,
            'proposals' => array_map(fn ($proposal) => $this->serializeProposal($proposal), $proposals),
            'applied' => $applied,
            'changes' => $changes,
            'page_url' => $pageUrl,
            'skills' => $conversation->context['skills'] ?? [],
            'gaps' => $conversation->page ? $this->gaps->report($conversation->page->fresh()) : null,
            'message' => $this->serializeMessage($assistant),
            'diagnosis' => $diagnosis,
            'plan' => $agentPlan,
            'saved_template' => $savedTemplate,
        ];

        $this->runs->complete($run, $result, $reply);

        $result['run'] = $this->runs->serializeRun($run->fresh(['steps']));

        return $result;
    }

    /**
     * Executa uma chamada ao provedor registrando tokens, tempo e custo.
     *
     * @param  array<int, array{role:string, content:string}>  $messages
     */
    protected function callAi(array $messages, ?AiRun $run, string $label): string
    {
        $start = microtime(true);
        $raw = $this->client->complete($messages);
        $duration = (int) round((microtime(true) - $start) * 1000);

        if ($run) {
            $this->runs->addAiUsage(
                $run,
                $this->client->lastUsage(),
                $this->client->lastProvider(),
                $this->client->lastModel(),
                $label,
                $duration
            );
        }

        return $raw;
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
            $activeTemplate = is_string($modelKey) && $modelKey !== '' ? $modelKey : (string) $page->template_name;
            $isFlagshipStyle = str_starts_with($activeTemplate, 'estilo-') || $activeTemplate === 'template-cinematic';
            if (is_string($modelKey) && $modelKey !== '') {
                $catalog = TemplateGeneratorService::getAvailableTemplates();
                $model = $catalog[$modelKey] ?? null;
                $blocks[] = 'MODELO ALVO ESCOLHIDO PELO OPERADOR: '.($model['name'] ?? $modelKey)
                    .($isFlagshipStyle
                        ? "\nEste é um modelo Flagship R$ 5.000+ ({$activeTemplate}): o media_plan deve compor o kit visual completo (HERO_IMAGE, ABOUT_IMAGE, SERVICES_IMAGE, CTA_IMAGE e VIDEO_HERO para scrub/rolagem) com imagens integradas ao fundo da página (sem bordas duras, sem moldura branca, sem aspecto de recorte quadrado), vídeo contínuo sem cortes para fatiamento em frames e preservação total de logo e fotos reais do cliente."
                        : "\nAdapte o pedido ao layout escolhido.");
            } elseif ($isFlagshipStyle) {
                $blocks[] = "DIREÇÃO DE MÍDIA FLAGSHIP R$ 5.000+ ({$activeTemplate}): gere imagens integradas organicamente ao fundo da superfície (sem bordas duras nem caixas brancas) e vídeo contínuo sem cortes para fatiamento em frames de scroll/scrub nos slots HERO_IMAGE, ABOUT_IMAGE, SERVICES_IMAGE, CTA_IMAGE e VIDEO_HERO.";
            }
            $blocks[] = "TEMPLATE DA PÁGINA: {$this->templateRelativePath($page->template_name)} (editável no MODO CÓDIGO; se precisar alterá-lo, peça o arquivo via needs_files e devolva file_ops). Use file_ops também no modo Página quando o pedido for estrutural (layout, seções, CSS). Depois o operador pode salvar a página como um novo template.";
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
            if (app(TemplateLibraryService::class)->isCustom($templateName)) {
                $relative = 'storage/app/templates/'.$templateName.'.blade.php';
            } else {
                $relative = app(\App\Services\Ai\SkillModelLibraryService::class)->bladeRelative($templateName)
                    ?: 'resources/views/gerador-template/'.$templateName.'.blade.php';
            }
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
    protected function createCopyProposal(AiConversation $conversation, AiMessage $userMessage, array $patch, ?AiRun $run = null): array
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
            'MEDIA_SOURCE', 'MEDIA_PROFILE', 'MEDIA_COST_TOTAL',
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
            if ($run) {
                $this->runs->step($run, 'proposal', 'Conteúdo sem alterações', 'A IA não encontrou diferença real no copy da página.', 'done');
            }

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
            'run_id' => $run?->id,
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

        if ($run) {
            $this->runs->step(
                $run,
                'proposal',
                'Conteúdo aplicado na página',
                count($changes).' variável(is) alterada(s): '.implode(', ', array_slice(array_column($changes, 'key'), 0, 12)),
                'done'
            );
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
    protected function createLeadProposal(AiConversation $conversation, AiMessage $userMessage, array $patch, ?AiRun $run = null): array
    {
        $page = $conversation->page;
        if (! $page) {
            throw new RuntimeException('Página não encontrada para aplicar os dados do lead.');
        }

        $result = $this->gaps->apply($page, $patch);
        $changes = $result['changes'];

        if (empty($changes)) {
            if ($run) {
                $this->runs->step($run, 'proposal', 'Dados do lead sem alterações', 'Nenhum dado novo válido foi identificado.', 'done');
            }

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
                'run_id' => $run?->id,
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

        if ($run) {
            $this->runs->step(
                $run,
                'proposal',
                'Dados do lead aplicados',
                count($changes).' dado(s) atualizado(s): '.implode(', ', array_slice(array_column($changes, 'key'), 0, 12)),
                'done'
            );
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
    protected function createMediaProposal(AiConversation $conversation, AiMessage $userMessage, array $plan, ?AiRun $run = null): ?AiEditProposal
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

        $proposal = AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'message_id' => $userMessage->id,
            'run_id' => $run?->id,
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

        if ($run) {
            $this->runs->step(
                $run,
                'proposal',
                'Plano de mídia criado',
                count($items).' item(ns) · estimativa R$ '.number_format((float) $estimate['total_brl'], 2, ',', '.').' · aguardando aprovação.',
                'done',
                ['items' => count($items), 'estimate_brl' => $estimate['total_brl'] ?? 0]
            );
        }

        return $proposal;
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
            'template_name' => $page?->template_name,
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
            $copy['CINEMATIC_VIDEO_URL'] = $job->url;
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

    /**
     * Duplica um modelo (nativo, de skill ou salvo) em um novo CustomTemplate.
     * Nunca sobrescreve o original.
     *
     * @return array<string, mixed>|null
     */
    protected function handleTemplateAction(AiConversation $conversation, array $action, ?AiRun $run = null): ?array
    {
        $name = trim((string) ($action['name'] ?? ''));
        if ($name === '') {
            $this->runs->step($run, 'template', 'Modelo não criado', 'template_action recebido sem nome.', 'warning');

            return null;
        }

        $page = $conversation->page;
        $sourceSlug = (string) (
            $action['from']
            ?? ($conversation->context['model_key'] ?? null)
            ?? $page?->template_name
            ?? 'template-base'
        );

        $pinnedSkills = array_values(array_filter((array) ($conversation->context['skills'] ?? []), 'is_string'));
        $skillId = isset($action['skill']) && is_string($action['skill']) && $action['skill'] !== ''
            ? $action['skill']
            : ($pinnedSkills[0] ?? null);

        $library = app(TemplateLibraryService::class);
        $user = $conversation->user ?? auth()->user();

        try {
            $content = is_string($action['content'] ?? null) ? (string) $action['content'] : '';

            if ($content !== '') {
                $sourceMeta = app(\App\Services\Ai\SkillModelLibraryService::class)->find($sourceSlug)
                    ?? (TemplateGeneratorService::getAvailableTemplates()[$sourceSlug] ?? []);

                $template = $library->createFromBlade($name, $content, [
                    'category' => $sourceMeta['category'] ?? 'Modelo criado pela IA',
                    'badge' => 'IA · '.($sourceMeta['badge'] ?? 'Novo'),
                    'description' => 'Modelo criado no AI Studio a partir de '.($sourceMeta['name'] ?? $sourceSlug).'.',
                    'accent' => $sourceMeta['accent'] ?? null,
                    'surface' => $sourceMeta['surface'] ?? null,
                    'icon' => $sourceMeta['icon'] ?? null,
                    'base_template' => $sourceSlug,
                ], $skillId, $user);
            } else {
                $template = $library->variationFromTemplate($sourceSlug, $name, $user);
                if ($skillId && $template->skill_id !== $skillId) {
                    $template->skill_id = $skillId;
                    $template->saveQuietly();
                }
            }
        } catch (\Throwable $e) {
            $this->runs->step($run, 'template', 'Falha ao criar modelo', $e->getMessage(), 'failed');

            return ['status' => 'error', 'message' => $e->getMessage()];
        }

        $newRelative = 'storage/app/templates/'.$template->slug.'.blade.php';
        $sourceRelative = $this->templateRelativePath($sourceSlug);
        $useOnPage = (bool) ($action['use_on_page'] ?? false);

        if ($useOnPage && $page) {
            $copy = $page->copy_data ?? [];
            $copy['TEMPLATE_NAME'] = $template->slug;
            $page->template_name = $template->slug;
            $page->copy_data = $copy;
            $page->save();

            $context = $conversation->context ?? [];
            $context['model_key'] = $template->slug;
            $conversation->context = $context;
            $conversation->save();
        }

        $this->runs->step(
            $run,
            'template',
            'Novo modelo criado',
            "{$template->name} · {$newRelative}".($useOnPage ? ' · página apontada para o novo modelo' : ''),
            'done',
            ['template_slug' => $template->slug, 'source' => $sourceSlug, 'use_on_page' => $useOnPage]
        );

        return [
            'slug' => $template->slug,
            'name' => $template->name,
            'skill_id' => $template->skill_id,
            'file' => $newRelative,
            'source' => $sourceSlug,
            'use_on_page' => $useOnPage,
            'studio_url' => route('admin.page-generator', ['template' => $template->slug]),
            'preview_url' => route('admin.page-generator.mockup', $template->slug),
            'path_map' => ($sourceRelative && $sourceRelative !== $newRelative)
                ? [$sourceRelative => $newRelative]
                : [],
        ];
    }

    protected function createFileProposal(AiConversation $conversation, AiMessage $userMessage, array $ops, string $reply, ?AiRun $run = null): AiEditProposal
    {
        $normalized = $this->normalizeFileOps($ops);

        if (empty($normalized)) {
            throw new RuntimeException('A IA não retornou nenhuma edição de arquivo válida.');
        }

        $this->runs->step(
            $run,
            'validation',
            'Validando operações de arquivo',
            count($normalized).' operação(ões) em '.implode(', ', array_slice(array_column($normalized, 'path'), 0, 12)).'.',
            'running'
        );

        $preview = $this->files->preview($normalized);
        $autoCorrected = false;
        $correctionAttempts = [];

        if ($this->previewHasErrors($preview)) {
            $corrected = $this->attemptCorrection((string) $userMessage->content, $normalized, $preview, $run, 1);
            if (! empty($corrected)) {
                $normalized = $corrected;
                $preview = $this->files->preview($normalized);
                $autoCorrected = true;
                $correctionAttempts[] = [
                    'attempt' => 1,
                    'result' => $this->previewHasErrors($preview) ? 'partial' : 'fixed',
                ];
            } else {
                $correctionAttempts[] = ['attempt' => 1, 'result' => 'no_ops'];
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

        $failed = array_values(array_filter($preview, fn ($item) => ! $item['ok']));

        $proposal = AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'message_id' => $userMessage->id,
            'run_id' => $run?->id,
            'kind' => 'files',
            'status' => $hasErrors ? 'invalid' : 'pending',
            'summary' => $summary,
            'payload' => [
                'ops' => $normalized,
                'preview' => $preview,
                'auto_corrected' => $autoCorrected,
                'correction' => [
                    'attempts' => $correctionAttempts,
                    'failed_paths' => array_values(array_unique(array_column($failed, 'path'))),
                    'errors' => array_values(array_filter(array_column($failed, 'error'))),
                ],
                'manual' => $this->manualHints($normalized, $preview),
            ],
            'diff' => trim($diff),
        ]);

        $this->runs->step(
            $run,
            'proposal',
            $hasErrors ? 'Proposta precisa de correção' : 'Proposta de arquivos pronta',
            $hasErrors
                ? count($failed).' operação(ões) com erro. Use "Corrigir com IA" ou ajuste manualmente.'
                : count($preview).' arquivo(s) validado(s) e prontos para revisão.',
            $hasErrors ? 'warning' : 'done',
            ['proposal_id' => $proposal->id, 'auto_corrected' => $autoCorrected]
        );

        return $proposal;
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
                'replace' => (string) ($op['replace'] ?? $op['content'] ?? ''),
                'content' => (string) ($op['content'] ?? $op['replace'] ?? ''),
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
     * Pede à IA uma nova versão das operações, com conteúdo real, âncoras e
     * erros. Faz até 3 tentativas e registra cada etapa no run.
     *
     * @param  array<int, array<string, mixed>>  $ops
     * @param  array<int, array{path:string,action:string,ok:bool,error:?string,diff:string}>  $preview
     * @return array<int, array<string, mixed>>|null
     */
    protected function attemptCorrection(string $prompt, array $ops, array $preview, ?AiRun $run = null, int $attempt = 1): ?array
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
        $anchors = [];
        $used = 0;
        foreach ($failedPaths as $path) {
            $content = $this->files->read($path, 70_000);
            if ($content === null) {
                continue;
            }
            $size = strlen($content);
            if ($used + $size > 170_000) {
                break;
            }
            $used += $size;
            $fileBlocks[] = "### {$path} (".substr_count($content, "\n")." linhas)\n```\n{$content}\n```";
            if (preg_match_all('/<!--\s*AI-SECTION:([A-Za-z0-9_-]+):start\s*-->/i', $content, $matches)) {
                $anchors[$path] = array_values(array_unique($matches[1]));
            }
        }

        if (empty($fileBlocks)) {
            $this->runs->step($run, 'correction', "Correção automática #{$attempt}", 'Não foi possível ler os arquivos com erro.', 'failed');
            return null;
        }

        $anchorBlock = '';
        foreach ($anchors as $path => $names) {
            $anchorBlock .= "- {$path}: ".implode(', ', $names)."\n";
        }

        $message = "O operador pediu:\n{$prompt}\n\n"
            ."Sua proposta anterior falhou ao aplicar. Erros:\n".implode("\n", $errors)."\n\n"
            ."OPS QUE FALHARAM:\n".json_encode(array_values(array_filter(
                $ops,
                fn ($op) => in_array($op['path'] ?? '', $failedPaths, true)
            )), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)."\n\n"
            ."CONTEÚDO ATUAL DOS ARQUIVOS:\n\n".implode("\n\n", $fileBlocks)."\n\n"
            ."ÂNCORAS AI-SECTION DISPONÍVEIS:\n".($anchorBlock ?: '(nenhuma)'."\n")."\n"
            ."ESTRATÉGIAS OBRIGATÓRIAS:\n"
            ."1. Para mudanças pequenas, use action=replace com search copiado LITERALMENTE do conteúdo acima.\n"
            ."2. Se o trecho não casar, use action=insert_before/insert_after com uma âncora AI-SECTION existente.\n"
            ."3. Para seções novas grandes, crie um partial novo em resources/views/gerador-template/partials/ai-{slug}.blade.php com action=write e insira @include('gerador-template.partials.ai-{slug}') no template com insert_before/insert_after.\n"
            ."4. Se o arquivo for pequeno (<120 KB) e a mudança for ampla, use action=write com o conteúdo completo.\n"
            ."5. Nunca invente caminhos, nunca altere .env/vendor/storage/public/geradas.\n"
            ."Retorne SOMENTE JSON com reply, diagnosis (causa raiz do erro), plan (array de passos) e file_ops completos.\n";

        $this->runs->step(
            $run,
            'correction',
            "Correção automática #{$attempt}",
            count($failedPaths).' arquivo(s) com erro · '.count($anchorBlock ? explode("\n", trim($anchorBlock)) : []).' grupo(s) de âncoras · tentando reparar.',
            'running'
        );

        try {
            $raw = $this->callAi([
                ['role' => 'system', 'content' => $this->systemPrompt()],
                ['role' => 'user', 'content' => $message],
            ], $run, "Correção automática #{$attempt}");
            $data = $this->client->decodeJson($raw);
        } catch (\Throwable $e) {
            $this->runs->step($run, 'correction', "Correção automática #{$attempt} falhou", mb_substr($e->getMessage(), 0, 800), 'failed');
            return null;
        }

        $corrected = $data['file_ops'] ?? null;
        if (! is_array($corrected) || empty($corrected)) {
            $this->runs->step($run, 'correction', "Correção automática #{$attempt} sem operações", 'O modelo não retornou file_ops utilizáveis.', 'failed');
            return null;
        }

        $normalized = $this->normalizeFileOps($corrected);
        $newPreview = $this->files->preview($normalized);
        $remaining = count(array_filter($newPreview, fn ($item) => ! $item['ok']));

        $this->runs->step(
            $run,
            'correction',
            "Correção automática #{$attempt} concluída",
            $remaining === 0 ? 'Todos os trechos passaram na validação.' : "Ainda restam {$remaining} operação(ões) com erro.",
            $remaining === 0 ? 'done' : 'warning',
            [
                'remaining_errors' => $remaining,
                'diagnosis' => is_string($data['diagnosis'] ?? null) ? $data['diagnosis'] : null,
                'plan' => is_array($data['plan'] ?? null) ? $data['plan'] : [],
            ]
        );

        if ($remaining === 0) {
            return $normalized;
        }

        if ($attempt < 3) {
            return $this->attemptCorrection($prompt, $normalized, $newPreview, $run, $attempt + 1);
        }

        return $normalized;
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

            // Se editou um CustomTemplate em storage/app/templates/{slug}.blade.php,
            // sincroniza automaticamente novas variáveis Blade para edição na UI.
            if (preg_match('#^storage/app/templates/([a-z0-9\-_]+)\.blade\.php$#i', (string) $file['path'], $m)) {
                $library = app(TemplateLibraryService::class);
                $customTpl = $library->find($m[1]);
                $absPath = base_path($file['path']);
                if ($customTpl && is_file($absPath)) {
                    $vars = $library->extractCustomVariables(File::get($absPath), (array) ($customTpl->default_copy ?? []));
                    $customTpl->custom_variables = $vars ?: null;
                    $customTpl->saveQuietly();
                }
            }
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

        $this->logProposalRun(
            $proposal,
            'apply',
            'Alteração aplicada no projeto',
            count($result['files']).' arquivo(s) atualizado(s) · backup em '.$result['backup_dir'],
            'done'
        );

        return $result;
    }

    public function rejectProposal(AiEditProposal $proposal): void
    {
        $proposal->update(['status' => 'rejected']);
        $this->logProposalRun($proposal, 'reject', 'Proposta descartada', 'O operador descartou esta proposta.', 'warning');
    }

    protected function logProposalRun(AiEditProposal $proposal, string $phase, string $title, string $detail, string $status = 'done'): void
    {
        if (! $proposal->run_id) {
            return;
        }

        $run = AiRun::find($proposal->run_id);
        if ($run) {
            $this->runs->step($run, $phase, $title, $detail, $status);
        }
    }

    /**
     * Corrige uma proposta de arquivo inválida usando o conteúdo real do
     * arquivo e o erro da tentativa anterior.
     */
    public function correctFileProposal(AiEditProposal $proposal, ?AiRun $run = null): AiEditProposal
    {
        if ($proposal->kind !== 'files') {
            throw new RuntimeException('Somente propostas de arquivo podem ser corrigidas.');
        }
        if ($proposal->status === 'applied') {
            throw new RuntimeException('Esta proposta já foi aplicada.');
        }

        if (! $run) {
            $run = $this->runs->start([
                'conversation_id' => $proposal->conversation_id,
                'kind' => 'correction',
                'mode' => 'app',
                'status' => 'running',
                'prompt' => 'Correção de proposta #'.$proposal->id,
                'meta' => ['proposal_id' => $proposal->id],
            ]);
        } else {
            $run = $this->runs->markRunning($run);
            $run->update(['kind' => 'correction', 'mode' => 'app']);
        }

        $this->runs->step($run, 'request', 'Correção solicitada', 'Proposta #'.$proposal->id.' · status '.$proposal->status.'.', 'done');

        $ops = $proposal->payload['ops'] ?? [];
        $preview = $this->files->preview($ops);

        if (! $this->previewHasErrors($preview)) {
            $proposal->update(['status' => 'pending', 'error' => null]);
            $this->runs->step($run, 'validation', 'Proposta já estava válida', 'Nenhuma correção necessária; status alterado para pendente.', 'done');
            $this->runs->complete($run, ['reply' => 'Proposta já estava válida.', 'proposal' => $this->serializeProposal($proposal->fresh())], 'Proposta já estava válida.');

            return $proposal->fresh();
        }

        $message = $proposal->message_id ? AiMessage::find($proposal->message_id) : null;
        $prompt = (string) ($message?->content ?: 'Corrija a edição de template pendente.');

        $corrected = $this->attemptCorrection($prompt, $ops, $preview, $run, 1);
        if (empty($corrected)) {
            $this->runs->fail($run, 'A IA não conseguiu corrigir automaticamente. Reenvie o pedido com mais detalhes ou ajuste manualmente.');
            throw new RuntimeException('A IA não conseguiu corrigir automaticamente. Reenvie o pedido com mais detalhes ou ajuste manualmente.');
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
        $payload['correction'] = array_merge($payload['correction'] ?? [], [
            'last_run_id' => $run->id,
            'last_status' => $hasErrors ? 'invalid' : 'pending',
        ]);

        $summary = preg_replace('/^\[(Correção automática|Precisa de correção)\]\s*/u', '', (string) $proposal->summary) ?: 'Edição de código corrigida pela IA.';

        $proposal->update([
            'run_id' => $run->id,
            'status' => $hasErrors ? 'invalid' : 'pending',
            'payload' => $payload,
            'diff' => trim($diff),
            'summary' => ($hasErrors ? '[Precisa de correção] ' : '[Correção automática] ').Str::limit($summary, 200),
            'error' => null,
        ]);

        $result = [
            'reply' => $hasErrors ? 'A correção foi aplicada, mas ainda há trechos sem correspondência.' : 'Proposta corrigida e pronta para revisão.',
            'proposal' => $this->serializeProposal($proposal->fresh()),
        ];
        $this->runs->complete($run, $result, $result['reply']);

        return $proposal->fresh();
    }

    /**
     * @param  array<int, array<string, mixed>>  $ops
     * @param  array<int, array{path:string,action:string,ok:bool,error:?string,diff:string}>  $preview
     * @return array<int, array<string, mixed>>
     */
    protected function manualHints(array $ops, array $preview): array
    {
        $errorsByPath = [];
        foreach ($preview as $item) {
            if (! $item['ok']) {
                $errorsByPath[$item['path']] = $item['error'];
            }
        }

        $hints = [];
        foreach ($ops as $op) {
            $path = (string) ($op['path'] ?? '');
            if (! isset($errorsByPath[$path])) {
                continue;
            }
            $content = $this->files->read($path, 8_000);
            $hints[] = [
                'path' => $path,
                'action' => $op['action'] ?? 'replace',
                'error' => $errorsByPath[$path],
                'search' => Str::limit((string) ($op['search'] ?? ''), 1200, '…'),
                'replace' => Str::limit((string) ($op['replace'] ?? $op['content'] ?? ''), 1200, '…'),
                'snippet' => $content ? Str::limit($content, 4000, '…') : null,
            ];
        }

        return $hints;
    }

    /**
     * Atualiza as operações de uma proposta de arquivo manualmente e valida
     * novamente. Serve como fallback quando a correção automática não fecha.
     */
    public function updateFileProposalOps(AiEditProposal $proposal, array $ops, ?AiRun $run = null): AiEditProposal
    {
        if ($proposal->kind !== 'files') {
            throw new RuntimeException('Somente propostas de arquivo podem ser ajustadas manualmente.');
        }
        if ($proposal->status === 'applied') {
            throw new RuntimeException('Esta proposta já foi aplicada.');
        }

        $normalized = $this->normalizeFileOps($ops);
        if (empty($normalized)) {
            throw new RuntimeException('Nenhuma operação válida foi enviada.');
        }

        $preview = $this->files->preview($normalized);
        $hasErrors = $this->previewHasErrors($preview);

        $diff = '';
        foreach ($preview as $item) {
            $diff .= "### {$item['path']} ({$item['action']})\n";
            $diff .= $item['error'] ? "ERRO: {$item['error']}\n\n" : $item['diff']."\n\n";
        }

        $payload = $proposal->payload ?? [];
        $payload['ops'] = $normalized;
        $payload['preview'] = $preview;
        $payload['manual'] = $this->manualHints($normalized, $preview);
        $payload['correction'] = array_merge($payload['correction'] ?? [], [
            'manual' => true,
            'last_run_id' => $run?->id,
            'last_status' => $hasErrors ? 'invalid' : 'pending',
        ]);

        $summary = preg_replace('/^\[(Correção automática|Precisa de correção)\]\s*/u', '', (string) $proposal->summary) ?: 'Edição de código ajustada manualmente.';

        $proposal->update([
            'status' => $hasErrors ? 'invalid' : 'pending',
            'payload' => $payload,
            'diff' => trim($diff),
            'summary' => ($hasErrors ? '[Precisa de correção] ' : '[Ajuste manual] ').Str::limit($summary, 200),
            'error' => $hasErrors ? 'O ajuste manual ainda contém trechos sem correspondência.' : null,
        ]);

        if ($run) {
            $this->runs->step(
                $run,
                'manual',
                $hasErrors ? 'Ajuste manual ainda inválido' : 'Ajuste manual validado',
                $hasErrors ? 'Algumas operações ainda não casam com o arquivo.' : 'Todas as operações passaram na validação.',
                $hasErrors ? 'warning' : 'done',
                ['proposal_id' => $proposal->id]
            );
            $this->runs->complete($run, [
                'reply' => $hasErrors ? 'Ajuste manual salvo, mas ainda há erros de correspondência.' : 'Ajuste manual validado e pronto para aplicar.',
                'proposal' => $this->serializeProposal($proposal->fresh()),
            ], $hasErrors ? 'Ajuste manual com pendências.' : 'Ajuste manual validado.');
        }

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
            $this->logProposalRun($proposal, 'undo', 'Vínculo de mídia desfeito', 'A mídia permanece na biblioteca e pode ser reutilizada.', 'warning');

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
        $this->logProposalRun($proposal, 'undo', 'Alteração desfeita', 'O estado anterior foi restaurado a partir do backup.', 'warning');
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
            'run_id' => $proposal->run_id,
            'kind' => $proposal->kind,
            'status' => $proposal->status,
            'summary' => $proposal->summary,
            'diff' => $proposal->diff,
            'error' => $proposal->error,
            'auto_corrected' => (bool) ($payload['auto_corrected'] ?? false),
            'correction' => $payload['correction'] ?? [],
            'manual' => $payload['manual'] ?? [],
            'diagnosis' => $payload['diagnosis'] ?? null,
            'plan' => $payload['plan'] ?? [],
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
