<?php

namespace App\Http\Controllers;

use App\Models\AiConversation;
use App\Models\AiEditProposal;
use App\Models\GeneratedPage;
use App\Services\Ai\AiClient;
use App\Services\Ai\AiSettings;
use App\Services\Ai\AiStudioService;
use App\Services\Ai\FileEditApplier;
use App\Services\SectorLibraryService;
use App\Services\TemplateGeneratorService;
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

            return [
                'id' => $p->id,
                'name' => $p->lead->name ?? ('Lead #'.$p->lead_id),
                'niche' => $p->lead->niche ?? '',
                'template' => $p->template_name,
                'template_name' => $meta['name'] ?? $p->template_name,
                'accent' => $meta['accent'] ?? '#7C5CFF',
                'is_custom' => $isCustom,
                'base_template' => $meta['base_template'] ?? $p->template_name,
                'template_file' => $isCustom
                    ? (is_file(storage_path('app/templates/'.$p->template_name.'.blade.php'))
                        ? 'storage/app/templates/'.$p->template_name.'.blade.php'
                        : null)
                    : 'resources/views/gerador-template/'.$p->template_name.'.blade.php',
                'sector' => SectorLibraryService::slug($p->lead->niche ?? ''),
                'url' => route('admin.page-generator.preview', $p->id),
            ];
        })->values();

        return view('admin.ai-studio', [
            'conversations' => $conversations,
            'pages' => $pages,
            'pageOptions' => $pageOptions,
            'templates' => $templates,
            'sectorCatalog' => $sectorCatalog,
            'projectMap' => $this->studio->projectMap(),
            'defaultFiles' => $defaultFiles,
            'initialFiles' => $initialFiles,
            'settings' => $this->settings->masked(),
            'providers' => AiSettings::PROVIDERS,
            'selected' => $selected,
            'presetPageId' => $presetPageId,
            'presetMode' => $presetMode,
            'presetFile' => $presetFile,
            'isAdmin' => $request->user()?->isAdmin() ?? false,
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

        try {
            $result = $this->studio->chat($conversation, $validated['prompt'], $files);

            return response()->json([
                'status' => 'success',
                'conversation_id' => $conversation->id,
                'mode' => $conversation->mode,
                ...$result,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'conversation_id' => $conversation->id,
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
            $this->ensureAdmin($request);
        }

        try {
            $result = $this->studio->applyFileProposal($proposal);

            return response()->json([
                'status' => 'success',
                'message' => count($result['files']).' arquivo(s) atualizado(s) com backup automático.',
                'proposal' => $this->studio->serializeProposal($proposal->fresh()),
            ]);
        } catch (Throwable $e) {
            $proposal->update(['status' => 'failed', 'error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'proposal' => $this->studio->serializeProposal($proposal->fresh()),
            ], 422);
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

        try {
            $updated = $this->studio->correctFileProposal($proposal);

            return response()->json([
                'status' => 'success',
                'message' => $updated->status === 'pending'
                    ? 'Proposta corrigida. Revise o diff e aplique.'
                    : 'A IA tentou corrigir, mas ainda há trechos sem correspondência.',
                'proposal' => $this->studio->serializeProposal($updated),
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
            $this->ensureAdmin($request);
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
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'provider' => 'required|in:deepseek,openai,gemini,anthropic',
            'model' => 'required|string|max:120',
            'base_url' => 'required|string|max:300',
            'api_key' => 'nullable|string|max:500',
            'temperature' => 'nullable|numeric|min:0|max:1.5',
            'max_tokens' => 'nullable|integer|min:512|max:32000',
        ]);

        $this->settings->save($validated);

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

    /**
     * Fontes de imagens por setor, para consulta rápida na interface.
     */
    public function assets(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'sectors' => SectorLibraryService::catalog(),
            'variants' => SectorLibraryService::availableVariants(),
        ]);
    }

    protected function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Somente administradores podem executar esta ação.');
    }
}
