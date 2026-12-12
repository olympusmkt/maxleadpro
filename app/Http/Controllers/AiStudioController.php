<?php

namespace App\Http\Controllers;

use App\Jobs\RunAiStudioChat;
use App\Jobs\RunAiStudioCorrection;
use App\Models\AiConversation;
use App\Models\AiEditProposal;
use App\Models\AiMediaJob;
use App\Models\AiRun;
use App\Models\CustomTemplate;
use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Services\Ai\AiClient;
use App\Services\Ai\AiDiagnosticsService;
use App\Services\Ai\AiRunLogger;
use App\Services\Ai\AiSettings;
use App\Services\Ai\AiStudioService;
use App\Services\Ai\FileEditApplier;
use App\Services\Ai\FrameSequenceService;
use App\Services\Ai\LocalVideoService;
use App\Services\Ai\MediaGenerationService;
use App\Services\Ai\MediaProfileService;
use App\Services\Ai\SkillLibraryService;
use App\Services\Ai\SkillModelLibraryService;
use App\Services\Ai\SnifferGapService;
use App\Services\SectorLibraryService;
use App\Services\TemplateGeneratorService;
use App\Services\TemplateLibraryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class AiStudioController extends Controller
{
    public function __construct(
        protected AiStudioService $studio,
        protected AiSettings $settings,
        protected AiClient $client,
        protected FileEditApplier $files,
        protected SkillLibraryService $skills,
        protected SnifferGapService $gaps,
        protected MediaGenerationService $media,
        protected AiRunLogger $runs,
        protected AiDiagnosticsService $diagnostics,
        protected TemplateLibraryService $library,
    ) {}

    public function index(Request $request)
    {
        $conversations = AiConversation::with('page.lead')
            ->orderByDesc('updated_at')
            ->limit(60)
            ->get();

        $pages = GeneratedPage::with('lead')->orderByDesc('updated_at')->limit(300)->get();
        $sectorCatalog = SectorLibraryService::catalog();

        $selected = null;
        if ($request->filled('conversation')) {
            $selected = AiConversation::with('page.lead')->find((int) $request->query('conversation'));
        }

        $presetPageId = $request->filled('page') ? (int) $request->query('page') : null;
        $presetMode = in_array($request->query('mode'), ['page', 'app'], true) ? $request->query('mode') : 'page';
        $presetFile = $request->filled('file') && $this->files->isAllowed((string) $request->query('file'))
            ? (string) $request->query('file')
            : null;

        $templates = TemplateGeneratorService::getAvailableTemplates();
        $defaultFiles = $this->studio->defaultContextFiles();
        $initialFiles = array_values(array_unique(array_merge(
            $defaultFiles,
            $presetFile ? [$presetFile] : []
        )));

        $pageOptions = $pages->map(function ($p) use ($templates) {
            $meta = $templates[$p->template_name] ?? null;
            $isCustom = (bool) ($meta['custom'] ?? false);
            $gapReport = $this->gaps->report($p);

            $website = trim((string) ($p->lead->website ?? ''));
            if ($website !== '' && ! preg_match('~^https?://~i', $website)) {
                $website = 'https://'.ltrim($website, '/');
            }

            $templateFile = $isCustom
                ? (is_file(storage_path('app/templates/'.$p->template_name.'.blade.php'))
                    ? 'storage/app/templates/'.$p->template_name.'.blade.php'
                    : null)
                : ($meta['file'] ?? 'resources/views/gerador-template/'.$p->template_name.'.blade.php');

            $ts = $p->updated_at ?? $p->created_at;

            return [
                'id' => $p->id,
                'lead_id' => $p->lead_id,
                'name' => $p->lead->name ?? ('Lead #'.$p->lead_id),
                'niche' => $p->lead->niche ?? '',
                'website' => $website !== '' ? $website : null,
                'phone' => $p->lead->phone ?? null,
                'email' => $p->lead->email ?? null,
                'hero_title' => is_array($p->copy_data) ? ($p->copy_data['HERO_TITULO'] ?? null) : null,
                'status' => $p->status ?? 'published',
                'updated_human' => $ts ? $ts->diffForHumans() : '',
                'template' => $p->template_name,
                'template_name' => $meta['name'] ?? $p->template_name,
                'accent' => $meta['accent'] ?? '#C8794A',
                'is_custom' => $isCustom,
                'base_template' => $meta['base_template'] ?? $p->template_name,
                'template_file' => $templateFile,
                'skill' => $meta['skill'] ?? null,
                'sector' => SectorLibraryService::slug($p->lead->niche ?? ''),
                'url' => route('admin.page-generator.preview', $p->id),
                'gap_count' => count($gapReport['missing']),
                'gap_critical' => count($gapReport['critical']),
                'gap_completion' => $gapReport['completion'],
            ];
        })->values();

        $leadsWithoutPage = Lead::whereDoesntHave('generatedPages')
            ->orderByDesc('profile_score')
            ->orderBy('name')
            ->limit(150)
            ->get()
            ->map(function (Lead $lead) {
                $website = trim((string) ($lead->website ?? ''));
                if ($website !== '' && ! preg_match('~^https?://~i', $website)) {
                    $website = 'https://'.ltrim($website, '/');
                }

                return [
                    'id' => $lead->id,
                    'name' => $lead->name ?: ('Lead #'.$lead->id),
                    'niche' => $lead->niche ?? '',
                    'website' => $website !== '' ? $website : null,
                    'phone' => $lead->phone ?? null,
                    'sector' => SectorLibraryService::slug($lead->niche ?? ''),
                    'score' => (int) ($lead->profile_score ?? 0),
                    'tier' => $lead->priority_tier ?? null,
                    'generate_url' => route('admin.page-generator.sniff', $lead->id),
                ];
            })->values();

        $playbookSectors = app(\App\Services\Ai\PlaybookSectionBuilder::class)->sectors();

        $modelHistory = collect();

        foreach (CustomTemplate::orderByDesc('updated_at')->limit(20)->get() as $ct) {
            $ts = $ct->updated_at ?? $ct->created_at;
            $modelHistory->push([
                'slug' => $ct->slug,
                'name' => $ct->name,
                'kind' => 'saved',
                'kind_label' => 'Salvo',
                'context' => $ct->base_template ? 'base '.$ct->base_template : 'Personalizado',
                'page_id' => null,
                'preview_url' => route('admin.page-generator.mockup', $ct->slug),
                'when' => $ts ? $ts->diffForHumans() : '',
                'ts' => $ts ? $ts->getTimestamp() : 0,
            ]);
        }

        foreach ($pages->take(25) as $p) {
            $slug = (string) ($p->template_name ?? '');
            if ($slug === '' || ! isset($templates[$slug])) {
                continue;
            }
            $ts = $p->updated_at ?? $p->created_at;
            $modelHistory->push([
                'slug' => $slug,
                'name' => $templates[$slug]['name'] ?? $slug,
                'kind' => 'applied',
                'kind_label' => 'Aplicado',
                'context' => $p->lead->name ?? ('Página #'.$p->id),
                'page_id' => $p->id,
                'page_url' => route('admin.page-generator.preview', $p->id),
                'preview_url' => route('admin.page-generator.mockup', $slug),
                'when' => $ts ? $ts->diffForHumans() : '',
                'ts' => $ts ? $ts->getTimestamp() : 0,
            ]);
        }

        $modelHistory = $modelHistory
            ->sortByDesc('ts')
            ->unique(fn ($item) => $item['kind'].':'.$item['slug'].':'.($item['page_id'] ?? ''))
            ->take(25)
            ->values()
            ->all();

        return view('admin.ai-studio', [
            'conversations' => $conversations,
            'modelHistory' => $modelHistory,
            'pages' => $pages,
            'pageOptions' => $pageOptions,
            'leadsWithoutPage' => $leadsWithoutPage,
            'playbookSectors' => $playbookSectors,
            'templates' => $templates,
            'sectorCatalog' => $sectorCatalog,
            'skills' => $this->skills->catalog(),
            'skillModels' => app(SkillModelLibraryService::class)->allBySkill(),
            'skillModelCatalog' => app(SkillModelLibraryService::class)->catalog(),
            'mediaStatus' => $this->media->status(),
            'projectMap' => $this->studio->projectMap(),
            'defaultFiles' => $defaultFiles,
            'initialFiles' => $initialFiles,
            'settings' => $this->settings->masked(),
            'selected' => $selected,
            'presetPageId' => $presetPageId,
            'presetMode' => $presetMode,
            'presetFile' => $presetFile,
            'isAdmin' => $request->user()?->isAdmin() ?? false,
            'videoOptions' => app(MediaProfileService::class)->videoOptions(),
            'defaultVideoKey' => app(MediaProfileService::class)->videoOption()['key'],
        ]);
    }

    public function chat(Request $request)
    {
        $validated = $request->validate([
            'conversation_id' => 'nullable|integer',
            'mode' => 'required|in:page,app',
            'page_id' => 'nullable|integer',
            'prompt' => 'required|string|min:3|max:6000',
            'files' => 'nullable|array|max:12',
            'files.*' => 'string|max:300',
            'skills' => 'nullable|array|max:4',
            'skills.*' => 'string|max:80',
            'model_key' => 'nullable|string|max:80',
            'video_key' => 'nullable|string|max:60',
        ]);

        if ($validated['mode'] === 'app') {
            $this->ensureAdmin($request);
        }

        $conversation = null;
        if (! empty($validated['conversation_id'])) {
            $conversation = AiConversation::find($validated['conversation_id']);
        }

        $page = null;
        if (! empty($validated['page_id'])) {
            $page = GeneratedPage::with('lead')->find($validated['page_id']);
        }

        if ($validated['mode'] === 'page' && ! $page) {
            if ($conversation?->page) {
                $page = $conversation->page;
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Selecione a página que você quer editar.',
                ], 422);
            }
        }

        if (! $conversation) {
            $conversation = AiConversation::create([
                'user_id' => $request->user()?->id,
                'generated_page_id' => $page?->id,
                'mode' => $validated['mode'],
                'title' => Str::limit($validated['prompt'], 60),
                'context' => [
                    'files' => $validated['files'] ?? [],
                ],
            ]);
        } else {
            $conversation->update([
                'mode' => $validated['mode'],
                'generated_page_id' => $page?->id ?: $conversation->generated_page_id,
                'context' => array_merge($conversation->context ?? [], [
                    'files' => $validated['files'] ?? ($conversation->context['files'] ?? []),
                ]),
            ]);
        }

        $files = $validated['files'] ?? ($conversation->context['files'] ?? $this->studio->defaultContextFiles());
        $skills = $validated['skills'] ?? [];

        try {
            $run = $this->runs->start([
                'conversation_id' => $conversation->id,
                'generated_page_id' => $conversation->generated_page_id,
                'kind' => 'chat',
                'mode' => $conversation->mode,
                'status' => 'queued',
                'prompt' => $validated['prompt'],
                'meta' => [
                    'files' => $files,
                    'skills' => $skills,
                    'model_key' => $validated['model_key'] ?? null,
                    'video_key' => $validated['video_key'] ?? null,
                ],
            ]);

            $runSync = config('queue.default') === 'sync' || app()->environment('local');

            $this->runs->step($run, 'queue', 'Pedido enfileirado', $runSync ? 'Executando o agente diretamente nesta requisição.' : 'Aguardando um worker da fila iniciar o agente.', 'pending');

            if ($runSync) {
                RunAiStudioChat::dispatchSync(
                    $run->id,
                    $validated['prompt'],
                    $files,
                    $skills,
                    $validated['model_key'] ?? null,
                    $validated['video_key'] ?? null
                );

                $finished = $run->fresh(['steps']);
                if ($finished && $finished->status === 'failed') {
                    return response()->json([
                        'status' => 'error',
                        'message' => $finished->error ?: 'Falha na execução do agente.',
                        'conversation_id' => $conversation->id,
                        'run_id' => $finished->id,
                        'run' => $this->runs->serializeRun($finished, false),
                    ], 422);
                }

                $result = is_array($finished?->result) ? $finished->result : [];

                return response()->json(array_merge($result, [
                    'status' => 'success',
                    'queued' => false,
                    'conversation_id' => $conversation->id,
                    'mode' => $conversation->mode,
                    'run_id' => $finished->id,
                    'run' => $this->runs->serializeRun($finished, false),
                ]));
            }

            RunAiStudioChat::dispatch(
                $run->id,
                $validated['prompt'],
                $files,
                $skills,
                $validated['model_key'] ?? null,
                $validated['video_key'] ?? null
            );

            return response()->json([
                'status' => 'success',
                'queued' => true,
                'conversation_id' => $conversation->id,
                'mode' => $conversation->mode,
                'run_id' => $run->id,
                'run' => $this->runs->serializeRun($run->fresh(['steps']), false),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'conversation_id' => $conversation->id,
            ], 422);
        }
    }

    public function runStatus(Request $request, AiRun $run)
    {
        $run->load(['steps', 'conversation', 'page.lead']);

        return response()->json([
            'status' => 'success',
            'run' => $this->runs->serializeRun($run),
        ]);
    }

    public function runs(Request $request)
    {
        $limit = (int) $request->query('limit', 40);

        return response()->json([
            'status' => 'success',
            'stats' => $this->runs->stats(),
            'media_stats' => $this->runs->mediaStats(),
            'runs' => $this->runs->recentRuns($limit)->map(fn (AiRun $run) => $this->runs->serializeRun($run, false)),
            'media_jobs' => $this->runs->recentMediaJobs(30)->map(fn (AiMediaJob $job) => $this->runs->serializeMediaJob($job)),
        ]);
    }

    public function diagnostics(Request $request)
    {
        $this->ensureSuperAdmin($request);

        return response()->json([
            'status' => 'success',
            'health' => $this->diagnostics->health(),
            'errors' => $this->diagnostics->recentErrors(30),
            'stats' => $this->runs->stats(),
            'media_stats' => $this->runs->mediaStats(),
        ]);
    }

    public function startDiagnostic(Request $request)
    {
        $this->ensureSuperAdmin($request);

        $validated = $request->validate([
            'error_hashes' => 'nullable|array|max:30',
            'error_hashes.*' => 'string|max:40',
        ]);

        $errors = $this->diagnostics->recentErrors(40);
        if (! empty($validated['error_hashes'])) {
            $selected = array_map('strval', $validated['error_hashes']);
            $errors = array_values(array_filter($errors, fn ($error) => in_array($error['hash'], $selected, true)));
        }

        if (empty($errors)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nenhum erro selecionado/encontrado para diagnosticar.',
            ], 422);
        }

        $health = $this->diagnostics->health();
        $prompt = $this->diagnostics->buildPrompt($errors, $health);
        $files = $this->diagnostics->filesForErrors($errors, $this->studio->defaultContextFiles());

        $conversation = AiConversation::create([
            'user_id' => $request->user()?->id,
            'mode' => 'app',
            'title' => 'Diagnóstico IA · '.now()->format('d/m H:i'),
            'context' => [
                'files' => $files,
                'diagnostic' => true,
            ],
        ]);

        $run = $this->runs->start([
            'conversation_id' => $conversation->id,
            'kind' => 'diagnostic',
            'mode' => 'app',
            'status' => 'queued',
            'prompt' => $prompt,
            'meta' => [
                'files' => $files,
                'errors' => array_map(fn ($error) => [
                    'hash' => $error['hash'],
                    'timestamp' => $error['timestamp'],
                    'message' => $error['message'],
                    'file' => $error['file'],
                    'line' => $error['line'],
                ], $errors),
                'health' => array_values(array_filter($health, fn ($check) => ($check['status'] ?? 'ok') !== 'ok')),
            ],
        ]);

        $this->runs->step($run, 'queue', 'Diagnóstico enfileirado', count($errors).' erro(s) selecionado(s) · '.count($files).' arquivo(s) de contexto.', 'pending');

        RunAiStudioChat::dispatch($run->id, $prompt, $files, [], null, null);

        return response()->json([
            'status' => 'success',
            'queued' => true,
            'run_id' => $run->id,
            'conversation_id' => $conversation->id,
            'run' => $this->runs->serializeRun($run->fresh(['steps']), false),
        ]);
    }

    public function createTemplateVariation(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'source' => 'required|string|max:80',
            'name' => 'required|string|min:3|max:120',
        ]);

        try {
            $template = $this->library->variationFromTemplate($validated['source'], $validated['name'], $request->user());

            return response()->json([
                'status' => 'success',
                'message' => "Variação '{$template->name}' criada. O modelo original foi preservado.",
                'template' => [
                    'slug' => $template->slug,
                    'name' => $template->name,
                    'studio_url' => route('admin.page-generator', ['template' => $template->slug]),
                    'preview_url' => route('admin.page-generator.mockup', $template->slug),
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    public function compareSkillModels(Request $request)
    {
        $skills = $this->skills->catalog();
        $skillLibrary = app(SkillModelLibraryService::class);
        $nativeModels = $skillLibrary->catalog();
        $customModels = $this->library->catalog();

        $allModels = [];
        foreach ($nativeModels as $slug => $meta) {
            $allModels[$slug] = $meta + [
                'preview_url' => route('admin.page-generator.mockup', $slug),
                'studio_url' => route('admin.page-generator', ['template' => $slug]),
            ];
        }
        foreach ($customModels as $slug => $meta) {
            if (! empty($meta['skill_id'])) {
                $allModels[$slug] = $meta + [
                    'skill' => $meta['skill_id'],
                    'skill_model' => false,
                    'preview_url' => route('admin.page-generator.mockup', $slug),
                    'studio_url' => route('admin.page-generator', ['template' => $slug]),
                ];
            }
        }

        $activeSkill = trim((string) $request->query('skill', ''));
        $playbookSectors = app(\App\Services\Ai\PlaybookSectionBuilder::class)->sectors();
        $activeSector = trim((string) $request->query('sector', 'advocacia'));

        foreach ($allModels as $slug => $meta) {
            $allModels[$slug]['base_preview_url'] = $meta['preview_url'];
            $allModels[$slug]['preview_url'] = route('admin.page-generator.mockup', [
                'template_name' => $slug,
                'sector' => $activeSector,
            ]);
        }

        return view('admin.ai-studio-compare', [
            'skills' => $skills,
            'models' => array_values($allModels),
            'activeSkill' => $activeSkill,
            'playbookSectors' => $playbookSectors,
            'activeSector' => $activeSector,
            'isAdmin' => $request->user()?->isAdmin() ?? false,
        ]);
    }

    public function createSkillModel(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'source' => 'required|string|max:120',
            'name' => 'required|string|min:3|max:120',
            'skill' => 'nullable|string|max:80',
        ]);

        try {
            $template = $this->library->variationFromTemplate(
                $validated['source'],
                $validated['name'],
                $request->user()
            );

            $skillId = $validated['skill'] ?: null;
            if ($skillId && $template->skill_id !== $skillId) {
                $template->skill_id = $skillId;
                $template->saveQuietly();
            }

            $meta = app(SkillModelLibraryService::class)->find($validated['source']);

            return response()->json([
                'status' => 'success',
                'message' => "Modelo '{$template->name}' criado a partir de ".($meta['name'] ?? $validated['source']).'.',
                'template' => [
                    'slug' => $template->slug,
                    'name' => $template->name,
                    'skill_id' => $template->skill_id,
                    'file' => 'storage/app/templates/'.$template->slug.'.blade.php',
                    'studio_url' => route('admin.page-generator', ['template' => $template->slug]),
                    'preview_url' => route('admin.page-generator.mockup', $template->slug),
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    public function manualCorrect(Request $request, AiEditProposal $proposal)
    {
        $this->ensureSuperAdmin($request);

        $validated = $request->validate([
            'ops' => 'required|array|min:1|max:12',
            'ops.*.path' => 'required|string|max:300',
            'ops.*.action' => 'nullable|in:replace,write,insert_before,insert_after',
            'ops.*.search' => 'nullable|string',
            'ops.*.replace' => 'nullable|string',
            'ops.*.content' => 'nullable|string',
        ]);

        try {
            $run = $this->runs->start([
                'conversation_id' => $proposal->conversation_id,
                'kind' => 'manual',
                'mode' => 'app',
                'status' => 'running',
                'prompt' => 'Ajuste manual da proposta #'.$proposal->id,
                'meta' => ['proposal_id' => $proposal->id],
            ]);

            $updated = $this->studio->updateFileProposalOps($proposal, $validated['ops'], $run);

            return response()->json([
                'status' => 'success',
                'message' => $updated->status === 'pending' ? 'Ajuste manual validado. Revise e aplique.' : 'Ajuste manual salvo, mas ainda há erros.',
                'proposal' => $this->studio->serializeProposal($updated),
                'run_id' => $run->id,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'proposal' => $this->studio->serializeProposal($proposal->fresh()),
            ], 422);
        }
    }

    public function conversation(Request $request, AiConversation $conversation)
    {
        $conversation->load('page.lead');

        return response()->json([
            'status' => 'success',
            'conversation' => [
                'id' => $conversation->id,
                'title' => $conversation->title,
                'mode' => $conversation->mode,
                'page_id' => $conversation->generated_page_id,
                'context' => $conversation->context ?? [],
                'messages' => $conversation->messages->map(fn ($message) => $this->studio->serializeMessage($message)),
                'proposals' => $conversation->proposals->map(fn ($proposal) => $this->studio->serializeProposal($proposal)),
                'skills' => $conversation->context['skills'] ?? [],
                'model_key' => $conversation->context['model_key'] ?? null,
                'video_key' => $conversation->context['video_key'] ?? null,
                'gaps' => $conversation->page ? $this->gaps->report($conversation->page) : null,
                'page_url' => $conversation->page
                    ? route('admin.page-generator.preview', $conversation->page->id)
                    : null,
            ],
        ]);
    }

    public function destroyConversation(AiConversation $conversation)
    {
        $conversation->delete();

        return response()->json(['status' => 'success', 'message' => 'Conversa removida.']);
    }

    public function applyProposal(Request $request, AiEditProposal $proposal)
    {
        if ($proposal->kind === 'files') {
            $this->ensureSuperAdmin($request);
        }

        if ($proposal->kind === 'media') {
            $this->ensureAdmin($request);
            $request->validate([
                'profile' => 'nullable|in:economy,ai_economy,premium',
                'video_key' => 'nullable|string|max:60',
                'override_budget' => 'nullable|boolean',
            ]);
        }

        try {
            if ($proposal->kind === 'media') {
                $profile = $request->input('profile');
                $override = $request->boolean('override_budget');
                $videoKey = $request->input('video_key');
                $result = $this->studio->applyMediaProposal($proposal, is_string($profile) ? $profile : null, $override, is_string($videoKey) ? $videoKey : null);

                return response()->json([
                    'status' => 'success',
                    'message' => count($result['jobs']).' mídia(s) enviada(s). Vídeo: '.($result['video_key'] ?? '-').'.',
                    'proposal' => $this->studio->serializeProposal($proposal->fresh()),
                    'media_jobs' => $result['jobs'],
                ]);
            }

            $result = $this->studio->applyFileProposal($proposal);

            return response()->json([
                'status' => 'success',
                'message' => count($result['files']).' arquivo(s) atualizado(s) com backup automático.',
                'proposal' => $this->studio->serializeProposal($proposal->fresh()),
            ]);
        } catch (Throwable $e) {
            if ($proposal->kind !== 'media') {
                $proposal->update(['status' => 'failed', 'error' => $e->getMessage()]);
            }

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'proposal' => $this->studio->serializeProposal($proposal->fresh()),
            ], 422);
        }
    }

    /**
     * Relatório de dados que o sniffer não extraiu para uma página.
     */
    public function gaps(GeneratedPage $page)
    {
        $report = $this->gaps->report($page);

        return response()->json([
            'status' => 'success',
            'gaps' => $report,
            'prompt' => $this->gaps->promptFor($page),
        ]);
    }

    /**
     * Operador preenche diretamente os dados ausentes (sem IA).
     */
    public function fillGaps(Request $request, GeneratedPage $page)
    {
        $validated = $request->validate([
            'answers' => 'required|array|min:1|max:40',
            'answers.*' => 'nullable',
        ]);

        try {
            $result = $this->gaps->apply($page, $validated['answers']);
            $rejected = $result['rejected'] ?? [];

            return response()->json([
                'status' => 'success',
                'message' => count($result['changes']).' dado(s) atualizado(s).'
                    .(! empty($rejected) ? ' Ignorado(s) por formato inválido: '.implode(', ', $rejected).'.' : ''),
                'changes' => $result['changes'],
                'rejected' => $rejected,
                'gaps' => $this->gaps->report($page->fresh()),
                'page_url' => route('admin.page-generator.preview', $page->id),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Falha ao salvar os dados: '.$e->getMessage(),
            ], 422);
        }
    }

    /**
     * Consulta o status de um vídeo/imagem gerado.
     */
    public function refreshMedia(Request $request, AiMediaJob $job)
    {
        $this->ensureAdmin($request);

        try {
            $job = $this->studio->refreshMediaJob($job);

            return response()->json([
                'status' => 'success',
                'job' => $this->studio->serializeMediaJob($job),
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Reexecuta uma mídia que falhou (ex.: 402 de teto de créditos).
     */
    public function retryMedia(Request $request, AiMediaJob $job)
    {
        $this->ensureAdmin($request);

        try {
            $job = $this->studio->retryMediaJob($job);

            return response()->json([
                'status' => 'success',
                'message' => 'Mídia reenviada.',
                'job' => $this->studio->serializeMediaJob($job),
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Usa a mídia gerada na página selecionada.
     */
    public function attachMedia(Request $request, AiMediaJob $job)
    {
        $validated = $request->validate([
            'target_key' => 'nullable|string|max:60',
        ]);

        try {
            $result = $this->studio->attachMediaJob($job, $validated['target_key'] ?? null);

            return response()->json([
                'status' => 'success',
                'message' => "Mídia aplicada em {$result['key']}.",
                ...$result,
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    public function rejectProposal(AiEditProposal $proposal)
    {
        $this->studio->rejectProposal($proposal);

        return response()->json([
            'status' => 'success',
            'message' => 'Proposta descartada.',
            'proposal' => $this->studio->serializeProposal($proposal->fresh()),
        ]);
    }

    public function correctProposal(Request $request, AiEditProposal $proposal)
    {
        $this->ensureAdmin($request);

        if ($proposal->kind !== 'files') {
            return response()->json(['status' => 'error', 'message' => 'Somente propostas de arquivo podem ser corrigidas.'], 422);
        }

        try {
            $run = $this->runs->start([
                'conversation_id' => $proposal->conversation_id,
                'kind' => 'correction',
                'mode' => 'app',
                'status' => 'queued',
                'prompt' => 'Correção da proposta #'.$proposal->id,
                'meta' => ['proposal_id' => $proposal->id],
            ]);

            $this->runs->step($run, 'queue', 'Correção enfileirada', 'Aguardando worker para reparar a proposta #'.$proposal->id.'.', 'pending');

            RunAiStudioCorrection::dispatch($run->id, $proposal->id);

            return response()->json([
                'status' => 'success',
                'queued' => true,
                'run_id' => $run->id,
                'message' => 'Correção iniciada. Acompanhe as etapas abaixo.',
                'proposal' => $this->studio->serializeProposal($proposal->fresh()),
                'run' => $this->runs->serializeRun($run->fresh(['steps']), false),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'proposal' => $this->studio->serializeProposal($proposal->fresh()),
            ], 422);
        }
    }

    public function undoProposal(Request $request, AiEditProposal $proposal)
    {
        if ($proposal->kind === 'files') {
            $this->ensureSuperAdmin($request);
        }

        try {
            $this->studio->undoProposal($proposal);

            return response()->json([
                'status' => 'success',
                'message' => 'Alteração desfeita.',
                'proposal' => $this->studio->serializeProposal($proposal->fresh()),
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    public function saveSettings(Request $request)
    {
        $this->ensureSuperAdmin($request);

        $validated = $request->validate([
            'deepseek_api_key' => 'nullable|string|max:500',
            'openrouter_api_key' => 'nullable|string|max:500',
            'clear_deepseek_key' => 'nullable|boolean',
            'clear_openrouter_key' => 'nullable|boolean',
        ]);

        $this->settings->saveKeys($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Configuração salva.',
                'settings' => $this->settings->masked(),
            ]);
        }

        return redirect()->back()->with('success', 'Configuração de IA salva.');
    }

    public function testConnection(Request $request)
    {
        $this->ensureAdmin($request);

        try {
            $result = $this->client->test();

            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    public function testMedia(Request $request)
    {
        $this->ensureAdmin($request);

        try {
            $result = $this->media->test();

            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'models' => $result['models'] ?? [],
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Fontes de imagens por setor, para consulta rápida na interface.
     */
    public function assets(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'sectors' => SectorLibraryService::catalog(),
            'variants' => SectorLibraryService::availableVariants(),
            'skills' => $this->skills->catalog(),
            'media' => $this->media->status(),
        ]);
    }

    /**
     * Kit de mídia aprovado para a página (setor/estilo).
     */
    public function kit(GeneratedPage $page)
    {
        return response()->json([
            'status' => 'success',
            'kit' => $this->studio->kitForPage($page),
        ]);
    }

    /**
     * Aplica o kit do setor na página (sem custo de API).
     */
    public function applyKit(Request $request, GeneratedPage $page)
    {
        try {
            $preserve = $request->boolean('preserve_client_images', true);
            $result = $this->studio->applyKitToPage($page, $preserve);

            return response()->json([
                'status' => 'success',
                'message' => 'Kit aplicado na página.',
                ...$result,
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Salva a mídia atual como kit reutilizável do setor.
     */
    public function saveKit(Request $request, GeneratedPage $page)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:120',
        ]);

        try {
            $result = $this->studio->savePageAsKit($page, $validated['name']);

            return response()->json([
                'status' => 'success',
                'message' => 'Kit salvo para reutilização no setor.',
                ...$result,
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Troca o modelo/layout de uma página já gerada.
     */
    public function applyTemplate(Request $request, GeneratedPage $page)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'template' => 'required|string|max:80',
        ]);

        $templates = TemplateGeneratorService::getAvailableTemplates();
        if (! isset($templates[$validated['template']])) {
            return response()->json(['status' => 'error', 'message' => 'Modelo não encontrado.'], 422);
        }

        $key = $validated['template'];
        $page->template_name = $key;

        $copy = $page->copy_data ?? [];
        $copy['TEMPLATE_NAME'] = $key;
        $mediaNote = null;
        if ($key === 'template-cinematic') {
            $copy['MEDIA_LAYOUT'] = 'premium-cinematic';
            [$copy, $mediaNote] = $this->prepareCinematicMedia($page, $copy);
        }
        $page->copy_data = $copy;
        $page->save();

        $isCustom = is_file(storage_path('app/templates/'.$key.'.blade.php'));
        $templateFile = $isCustom
            ? 'storage/app/templates/'.$key.'.blade.php'
            : ($templates[$key]['file'] ?? 'resources/views/gerador-template/'.$key.'.blade.php');

        return response()->json([
            'status' => 'success',
            'message' => 'Modelo aplicado: '.($templates[$key]['name'] ?? $key).'.',
            'media_note' => $mediaNote,
            'template' => $key,
            'template_name' => $templates[$key]['name'] ?? $key,
            'template_file' => $templateFile,
            'page_url' => route('admin.page-generator.preview', $page->id),
        ]);
    }

    /**
     * Garante a sequência de frames do hero cinematográfico sem custo:
     * reutiliza o vídeo já gerado ou cria um vídeo local (Ken Burns) a partir
     * da imagem de hero que a página já tem.
     *
     * @return array{0:array,1:?string} [copy atualizado, aviso para a interface]
     */
    protected function prepareCinematicMedia(GeneratedPage $page, array $copy): array
    {
        $frames = $copy['MEDIA_HERO_FRAMES'] ?? null;
        if (is_string($frames)) {
            $frames = json_decode($frames, true);
        }
        if (is_array($frames) && ! empty($frames['total'])) {
            return [$copy, null];
        }

        $framesService = app(FrameSequenceService::class);
        $localVideo = app(LocalVideoService::class);

        if (! $framesService->available()) {
            return [$copy, 'ffmpeg indisponível: o hero fica com o poster e os 3 momentos.'];
        }

        $slug = Str::slug(($page->lead?->name ?: 'hero').'-'.$page->id);
        $target = (int) config('services.ai_media.frame_count', 160);

        @set_time_limit(0);

        try {
            $videoAbs = $this->resolvePublicPath($copy['MEDIA_HERO_VIDEO_URL'] ?? null);

            if (! $videoAbs) {
                $videoAbs = $this->resolvePublicPath($copy['MEDIA_HERO_VIDEO'] ?? null);
            }

            if (! $videoAbs) {
                $videoAbs = $this->resolvePublicPath($copy['VIDEO_HERO_URL'] ?? null);
            }

            if (! $videoAbs) {
                $hero = $copy['MEDIA_HERO_IMAGE'] ?? $copy['HERO_IMAGE'] ?? null;
                if (! is_string($hero) || trim($hero) === '') {
                    return [$copy, 'Sem vídeo ou imagem de hero: gere o kit para ativar os frames.'];
                }

                $local = $localVideo->create($hero, $slug.'-local', 5, 1920, 1080);
                $copy['MEDIA_HERO_VIDEO_URL'] = '/storage/'.$local['path'];
                $copy['MEDIA_HERO_VIDEO'] = $copy['MEDIA_HERO_VIDEO_URL'];
                $copy['VIDEO_HERO_URL'] = $copy['MEDIA_HERO_VIDEO_URL'];
                $copy['MEDIA_VIDEO_SOURCE'] = 'local';
                $videoAbs = $local['absolute'];
            }

            $manifest = $framesService->slice($videoAbs, $slug, $target);
            $copy['MEDIA_HERO_FRAMES'] = $manifest;
            $copy['MEDIA_HERO_POSTER'] = $manifest['poster'] ?? ($copy['MEDIA_HERO_POSTER'] ?? null);
            $copy['MEDIA_VIDEO_SOURCE'] = $copy['MEDIA_VIDEO_SOURCE'] ?? 'existing';

            return [$copy, $manifest['total'].' frames prontos (custo R$ 0): role a página para tocar o vídeo.'];
        } catch (Throwable $e) {
            report($e);

            return [$copy, 'Não foi possível preparar os frames agora: '.Str::limit($e->getMessage(), 120)];
        }
    }

    /**
     * Converte um caminho/URL do disco público em caminho absoluto local.
     */
    protected function resolvePublicPath(?string $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $value = trim($value);
        $publicDiskRoot = \Illuminate\Support\Facades\Storage::disk('public')->path('');

        if (str_starts_with($value, '/storage/')) {
            $candidate = \Illuminate\Support\Facades\Storage::disk('public')->path(ltrim(Str::after($value, '/storage/'), '/'));

            return \App\Support\SafeUrlValidator::resolveWithinRoot($candidate, $publicDiskRoot);
        }

        if (str_starts_with($value, '/')) {
            $candidate = public_path(ltrim($value, '/'));

            return \App\Support\SafeUrlValidator::resolveWithinRoot($candidate, public_path());
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return null;
        }

        $candidate = \Illuminate\Support\Facades\Storage::disk('public')->path(ltrim($value, '/'));

        return \App\Support\SafeUrlValidator::resolveWithinRoot($candidate, $publicDiskRoot);
    }

    protected function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Somente administradores podem executar esta ação.');
    }

    protected function ensureSuperAdmin(Request $request): void
    {
        abort_unless($request->user()?->isSuperAdmin(), 403, 'Somente super-administradores da plataforma podem executar esta ação.');
    }
}
