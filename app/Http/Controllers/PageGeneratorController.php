<?php

namespace App\Http\Controllers;

use App\Models\CustomTemplate;
use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Services\Ai\SkillLibraryService;
use App\Services\Ai\SkillModelLibraryService;
use App\Services\CommercialDeliveryService;
use App\Services\LeadIntelligenceService;
use App\Services\SectorLibraryService;
use App\Services\TemplateGeneratorService;
use App\Services\TemplateLibraryService;
use App\Services\WebSnifferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PageGeneratorController extends Controller
{
    protected WebSnifferService $snifferService;

    protected TemplateGeneratorService $templateService;

    protected LeadIntelligenceService $intelligence;

    protected TemplateLibraryService $library;

    public function __construct(
        WebSnifferService $snifferService,
        TemplateGeneratorService $templateService,
        LeadIntelligenceService $intelligence,
        TemplateLibraryService $library
    ) {
        $this->snifferService = $snifferService;
        $this->templateService = $templateService;
        $this->intelligence = $intelligence;
        $this->library = $library;
    }

    /**
     * Display the Page Generator Studio (Builder).
     */
    public function index(Request $request)
    {
        $leads = Lead::withCount('generatedPages')
            ->orderByDesc('profile_score')
            ->orderBy('name', 'asc')
            ->get();

        $templates = TemplateGeneratorService::getAvailableTemplates();
        $customTemplates = $this->library->customTemplates();
        $sectorCatalog = SectorLibraryService::catalog();
        $recentPages = GeneratedPage::with('lead')->orderByDesc('updated_at')->limit(6)->get();

        $stats = [
            'leads' => $leads->count(),
            'ready' => $leads->where('website_type', 'custom')->count(),
            'manual' => $leads->whereIn('website_type', ['generic', 'none'])->count(),
            'queued' => $leads->where('manual_page_required', true)->count(),
            'pending_ready' => $leads->where('website_type', 'custom')->where('generated_pages_count', 0)->count(),
            'pages' => GeneratedPage::count(),
            'templates' => count($templates),
            'custom_templates' => $customTemplates->count(),
            'sectors' => count($sectorCatalog),
            'sector_images' => collect($sectorCatalog)->sum('image_count'),
        ];

        $niches = $leads->pluck('niche')->filter()->unique()->sort()->values();
        $manualLeads = $leads->where('manual_page_required', true)->take(6)->values();

        $presetTemplate = $request->query('template');
        if (! is_string($presetTemplate) || ! isset($templates[$presetTemplate])) {
            $presetTemplate = null;
        }

        return view('admin.page-generator', compact(
            'leads',
            'templates',
            'customTemplates',
            'sectorCatalog',
            'recentPages',
            'stats',
            'niches',
            'manualLeads',
            'presetTemplate'
        ));
    }

    /**
     * Biblioteca completa de modelos: prontos + skills cinematográficas + personalizados.
     */
    public function templatesLibrary(Request $request)
    {
        $builtIn = TemplateGeneratorService::builtInTemplates();
        $customTemplates = $this->library->customTemplates();
        $customVariablesByTemplate = $customTemplates->mapWithKeys(
            fn ($template) => [$template->slug => $this->library->customVariablesFor($template)]
        );
        $sectorCatalog = SectorLibraryService::catalog();
        $customVariablesTotal = $customVariablesByTemplate->sum(fn ($vars) => count($vars));

        $skillLibrary = app(SkillLibraryService::class);
        $skillModelLibrary = app(SkillModelLibraryService::class);
        $skillsCatalog = $skillLibrary->catalog();
        $skillModelsBySkill = $skillModelLibrary->groupedBySkill();
        $skillModelsCatalog = $skillModelLibrary->catalog();

        $familyOrder = [
            'Playbook & setores',
            'Sites genéricos iniciais',
            'Sites cinematográficos completos',
            'Skills externas',
        ];

        $skillFamilies = collect($familyOrder)
            ->map(function (string $group) use ($skillsCatalog, $skillModelsBySkill) {
                $skills = collect($skillsCatalog)
                    ->filter(fn (array $skill) => ($skill['group'] ?? '') === $group)
                    ->map(function (array $skill) use ($skillModelsBySkill) {
                        $models = array_values($skillModelsBySkill[$skill['id']] ?? []);
                        $skill['models'] = $models;
                        $skill['models_count'] = count($models);

                        return $skill;
                    })
                    ->values()
                    ->all();

                return [
                    'group' => $group,
                    'skills' => $skills,
                    'skills_count' => count($skills),
                    'models_count' => collect($skills)->sum('models_count'),
                ];
            })
            ->filter(fn (array $family) => $family['skills_count'] > 0)
            ->values()
            ->all();

        $stats = [
            'builtin' => count($builtIn),
            'skills' => count($skillsCatalog),
            'skill_models' => count($skillModelsCatalog),
            'custom' => $customTemplates->count(),
            'variables' => $customVariablesTotal,
            'sectors' => count($sectorCatalog),
        ];

        $playbookSectors = app(\App\Services\Ai\PlaybookSectionBuilder::class)->sectors();

        return view('admin.templates-library', compact(
            'builtIn',
            'skillFamilies',
            'skillModelsCatalog',
            'playbookSectors',
            'customTemplates',
            'customVariablesByTemplate',
            'sectorCatalog',
            'stats'
        ));
    }

    /**
     * Duplica um modelo personalizado para adaptação sem novo prompt.
     */
    public function duplicateTemplate(Request $request, CustomTemplate $template)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Somente administradores podem duplicar templates.');

        $validated = $request->validate([
            'name' => 'required|string|max:120',
        ]);

        try {
            $copy = $this->library->duplicate($template, $validated['name'], $request->user());

            $payload = [
                'status' => 'success',
                'message' => "Modelo '{$copy->name}' criado. Ajuste o que precisar e use no Estúdio.",
                'template' => [
                    'slug' => $copy->slug,
                    'name' => $copy->name,
                    'studio_url' => route('admin.page-generator', ['template' => $copy->slug]),
                    'preview_url' => route('admin.page-generator.mockup', $copy->slug),
                ],
            ];

            return $request->expectsJson()
                ? response()->json($payload)
                : redirect()->back()->with('success', $payload['message']);
        } catch (\Throwable $e) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => $e->getMessage()], 422)
                : redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the Generated Pages library with filters and responsive preview studio.
     */
    public function generatedPages(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $templateFilter = $request->input('template_name');
        $nicheFilter = $request->input('niche');

        $pagesQuery = GeneratedPage::with('lead')->orderByDesc('updated_at');

        if ($templateFilter) {
            $pagesQuery->where('template_name', $templateFilter);
        }

        if ($search !== '' || $nicheFilter) {
            $pagesQuery->whereHas('lead', function ($q) use ($search, $nicheFilter) {
                if ($search !== '') {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('website', 'like', "%{$search}%")
                            ->orWhere('niche', 'like', "%{$search}%");
                    });
                }
                if ($nicheFilter) {
                    $q->where('niche', $nicheFilter);
                }
            });
        }

        $pages = $pagesQuery->get();
        $templates = TemplateGeneratorService::getAvailableTemplates();
        $editableSchema = TemplateGeneratorService::getEditableSchema();
        $niches = Lead::whereHas('generatedPages')->whereNotNull('niche')->distinct()->pluck('niche');
        $allLeads = Lead::orderByDesc('profile_score')->orderBy('name')->get(['id', 'name', 'niche', 'website']);
        $sectorCatalog = SectorLibraryService::catalog();
        $sectorVariants = SectorLibraryService::availableVariants();
        $customTemplates = $this->library->customTemplates();
        $customVariablesByTemplate = $customTemplates->mapWithKeys(
            fn ($template) => [$template->slug => $this->library->customVariablesFor($template)]
        );

        $gapCounts = $pages->mapWithKeys(function ($page) {
            $report = app(\App\Services\Ai\SnifferGapService::class)->report($page);

            return [$page->id => [
                'missing' => count($report['missing']),
                'critical' => count($report['critical']),
                'completion' => $report['completion'],
            ]];
        });

        return view('admin.generated-pages', compact(
            'pages',
            'templates',
            'editableSchema',
            'niches',
            'allLeads',
            'search',
            'gapCounts',
            'templateFilter',
            'nicheFilter',
            'sectorCatalog',
            'sectorVariants',
            'customTemplates',
            'customVariablesByTemplate'
        ));
    }

    /**
     * Run the sniffer (when website exists) and generate a new page model for a lead.
     */
    public function sniffAndGenerate(Request $request, Lead $lead)
    {
        $templateName = $this->resolveValidTemplate($request->input('template_name', 'template-base'));

        try {
            $generatedPage = $this->generatePageForLead($lead, $templateName);
            $previewUrl = route('admin.page-generator.preview', $generatedPage->id);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => "Modelo '{$templateName}' gerado com sucesso para {$lead->name}!",
                    'preview_url' => $previewUrl,
                    'page_id' => $generatedPage->id,
                    'copy_data' => $generatedPage->copy_data,
                ]);
            }

            return redirect()->back()
                ->with('success', "Novo modelo '{$templateName}' gerado com sucesso para {$lead->name}!")
                ->with('generated_url', $previewUrl);
        } catch (\Throwable $e) {
            Log::error('Erro ao gerar página: '.$e->getMessage(), ['lead_id' => $lead->id]);
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }

            return redirect()->back()->with('error', 'Erro ao gerar página: '.$e->getMessage());
        }
    }

    /**
     * Preview dynamically generated page.
     */
    public function preview(GeneratedPage $page)
    {
        $copyData = $page->copy_data ?? [];
        $lead = $page->lead;

        $templateName = $this->resolveValidTemplate($page->template_name);

        return $this->renderTemplate($templateName, [
            'copyData' => $copyData,
            'lead' => $lead,
            'copy' => $copyData,
        ]);
    }

    /**
     * Exporta o HTML estático autônomo pronto para entrega/deploy em Vercel, Netlify ou domínio do cliente.
     */
    public function exportHtml(GeneratedPage $page, CommercialDeliveryService $delivery)
    {
        $pack = $delivery->buildPack($page);
        $html = $delivery->renderStandaloneHtml($page);

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$pack['export_filename'].'"',
        ]);
    }

    /**
     * Apresentação comercial diferenciando "Linha Básica · Giro de Caixa" vs "Flagship R$ 5.000+".
     */
    public function commercialPack(Request $request, GeneratedPage $page, CommercialDeliveryService $delivery)
    {
        $pack = $delivery->buildPack($page);

        if ($request->expectsJson() || $request->query('format') === 'json') {
            return response()->json([
                'status' => 'success',
                'pack' => $pack,
            ]);
        }

        return view('admin.commercial-pack', compact('page', 'pack'));
    }

    /**
     * Renders a rich realistic mockup of a given template for iframe preview.
     */
    public function mockup(Request $request, string $templateName)
    {
        $validTemplate = $this->resolveValidTemplate($templateName);
        $sector = $request->query('sector');
        $sector = is_string($sector) && trim($sector) !== '' ? trim($sector) : null;
        $copyData = $this->templateService->getMockupData($validTemplate, $sector);

        return $this->renderTemplate($validTemplate, [
            'copyData' => $copyData,
            'copy' => $copyData,
            'lead' => null,
            'forcedSector' => $sector,
        ]);
    }

    /**
     * Renderiza templates nativos (Blade em resources) ou salvos (storage/app/templates).
     */
    protected function renderTemplate(string $templateName, array $data)
    {
        $customPath = $this->library->bladePath($templateName);
        if ($customPath) {
            return view()->file($customPath, $data);
        }

        $skillModel = app(\App\Services\Ai\SkillModelLibraryService::class)->find($templateName);
        if ($skillModel && view()->exists($skillModel['view'])) {
            return view($skillModel['view'], $data);
        }

        return view('gerador-template.'.$templateName, $data);
    }

    /**
     * Update extracted variables (copy/colors/images) of an existing generated page.
     */
    public function updateCopy(Request $request, GeneratedPage $page)
    {
        $incoming = $request->input('copy', []);
        if (! is_array($incoming)) {
            return redirect()->back()->with('error', 'Dados de variáveis inválidos.');
        }

        $current = $page->copy_data ?? [];
        foreach ($incoming as $key => $val) {
            $cleanKey = preg_replace('/[^A-Z0-9_]/', '', (string) $key);
            if ($cleanKey !== '') {
                $current[$cleanKey] = is_string($val) ? trim($val) : $val;
            }
        }

        // Recalculate contrast color if primary changed
        if (! empty($current['PRIMARY_COLOR'])) {
            $current['PRIMARY_CONTRAST'] = $this->snifferService->getContrastColor($current['PRIMARY_COLOR']);
            $current['scraped_colors'] = array_values(array_filter([
                $current['PRIMARY_COLOR'],
                $current['SECONDARY_COLOR'] ?? null,
            ]));
        }

        $page->copy_data = $current;
        $page->save();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Variáveis do modelo atualizadas com sucesso!',
                'preview_url' => route('admin.page-generator.preview', $page->id),
            ]);
        }

        return redirect()->back()
            ->with('success', 'Variáveis da página atualizadas com sucesso!')
            ->with('generated_url', route('admin.page-generator.preview', $page->id));
    }

    /**
     * Reaplica o acervo de imagens do setor em páginas já geradas.
     * Útil para páginas antigas que ficaram com as imagens genéricas.
     */
    public function refreshSectorImages(Request $request)
    {
        $force = $request->boolean('force');
        $updated = 0;
        $skipped = 0;

        GeneratedPage::with('lead')->orderBy('id')->chunk(50, function ($pages) use (&$updated, &$skipped, $force) {
            foreach ($pages as $page) {
                $copy = $page->copy_data ?? [];
                if (empty($copy)) {
                    $skipped++;

                    continue;
                }

                $before = [
                    $copy['HERO_IMAGE'] ?? null,
                    $copy['ABOUT_IMAGE'] ?? null,
                    $copy['SERVICES_IMAGE'] ?? null,
                    $copy['GALLERY_IMAGES'] ?? null,
                ];

                $copy = $this->templateService->applySectorImagesToCopy(
                    $copy,
                    $page->lead?->niche,
                    $force
                );

                $after = [
                    $copy['HERO_IMAGE'] ?? null,
                    $copy['ABOUT_IMAGE'] ?? null,
                    $copy['SERVICES_IMAGE'] ?? null,
                    $copy['GALLERY_IMAGES'] ?? null,
                ];

                if ($before !== $after) {
                    $page->copy_data = $copy;
                    $page->save();
                    $updated++;
                } else {
                    $skipped++;
                }
            }
        });

        $message = "Imagens por setor reaplicadas em {$updated} página(s).";
        if ($skipped > 0) {
            $message .= " {$skipped} já estavam atualizadas (fotos reais do cliente são preservadas).";
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $message,
                'updated' => $updated,
                'skipped' => $skipped,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Re-sniffa o site atual do cliente e atualiza hero, sobre, serviços e
     * galeria da página, preservando o restante da copy.
     */
    public function refreshClientImages(Request $request, GeneratedPage $page)
    {
        $page->loadMissing('lead');
        $lead = $page->lead;

        if (! $lead || empty($lead->website)) {
            $message = 'Este lead não possui site cadastrado para extrair imagens.';

            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => $message], 422)
                : redirect()->back()->with('error', $message);
        }

        try {
            $scraped = $this->snifferService->sniff($lead->website);
            $copy = $this->templateService->applyClientImagesToCopy($page->copy_data ?? [], $lead, $scraped);

            $page->copy_data = $copy;
            $page->save();

            $count = (int) ($copy['CLIENT_IMAGES_COUNT'] ?? 0);
            $source = (string) ($copy['IMAGE_SOURCE'] ?? 'sector');
            $message = $source === 'client'
                ? "Imagens atualizadas com sucesso: {$count} foto(s) extraída(s) do site atual."
                : 'O site não retornou fotos utilizáveis. As imagens do acervo do setor foram mantidas.';

            return $request->expectsJson()
                ? response()->json([
                    'status' => 'success',
                    'message' => $message,
                    'source' => $source,
                    'count' => $count,
                    'preview_url' => route('admin.page-generator.preview', $page->id),
                ])
                : redirect()->back()->with('success', $message)->with('generated_url', route('admin.page-generator.preview', $page->id));
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar imagens do site: '.$e->getMessage(), ['page_id' => $page->id]);

            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'Falha ao atualizar imagens: '.$e->getMessage()], 422)
                : redirect()->back()->with('error', 'Falha ao atualizar imagens: '.$e->getMessage());
        }
    }

    /**
     * Salva a página aprovada como um novo template reutilizável.
     */
    public function saveAsTemplate(Request $request, GeneratedPage $page)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Somente administradores podem salvar templates.');

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'category' => 'nullable|string|max:120',
            'badge' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:600',
            'accent' => 'nullable|string|max:20',
            'surface' => 'nullable|string|max:20',
            'icon' => 'nullable|string|max:60',
            'base_template' => 'nullable|string|max:120',
            'include_copy' => 'nullable|boolean',
            'use_on_page' => 'nullable|boolean',
        ]);

        try {
            $template = $this->library->saveFromPage($page, $validated, $request->user());

            $payload = [
                'status' => 'success',
                'message' => "Template '{$template->name}' salvo com sucesso! Ele já aparece no catálogo de modelos.",
                'template' => [
                    'id' => $template->id,
                    'slug' => $template->slug,
                    'name' => $template->name,
                    'category' => $template->category,
                    'badge' => $template->badge,
                    'description' => $template->description,
                    'accent' => $template->accent,
                    'icon' => $template->icon,
                    'base_template' => $template->base_template,
                    'is_custom' => true,
                    'used_on_page' => $request->boolean('use_on_page'),
                ],
                'preview_url' => route('admin.page-generator.mockup', $template->slug),
                'studio_url' => route('admin.page-generator'),
            ];

            if ($request->expectsJson()) {
                return response()->json($payload);
            }

            return redirect()->back()
                ->with('success', $payload['message'])
                ->with('generated_url', $payload['preview_url']);
        } catch (\Throwable $e) {
            Log::error('Erro ao salvar template aprovado: '.$e->getMessage(), ['page_id' => $page->id]);

            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => $e->getMessage()], 422)
                : redirect()->back()->with('error', 'Não foi possível salvar o template: '.$e->getMessage());
        }
    }

    /**
     * Remove um template salvo (somente se não estiver em uso).
     */
    public function destroyTemplate(Request $request, CustomTemplate $template)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Somente administradores podem excluir templates.');

        try {
            $name = $template->name;
            $this->library->delete($template);

            return $request->expectsJson()
                ? response()->json(['status' => 'success', 'message' => "Template '{$name}' removido."])
                : redirect()->back()->with('success', "Template '{$name}' removido.");
        } catch (\Throwable $e) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => $e->getMessage()], 422)
                : redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete a generated page.
     */
    public function destroy(GeneratedPage $page)
    {
        $page->delete();

        return redirect()->back()->with('success', 'Página gerada removida com sucesso.');
    }

    /**
     * Mark a lead for manual page generation.
     */
    public function markForManual(Lead $lead)
    {
        $lead->manual_page_required = true;
        $lead->save();

        return redirect()->back()->with('success', "Lead '{$lead->name}' marcado para Geração Manual.");
    }

    /**
     * Run sniffer/generator on MULTIPLE leads cleanly.
     */
    public function batchSniff(Request $request)
    {
        $idsStr = (string) $request->input('lead_id');
        $templateName = $this->resolveValidTemplate($request->input('template_name', 'template-base'));

        if (trim($idsStr) === '') {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Nenhum lead selecionado.']);
            }

            return redirect()->back()->with('error', 'Nenhum lead selecionado.');
        }

        $ids = array_filter(array_map('trim', explode(',', $idsStr)));
        $successCount = 0;
        $lastPage = null;
        $errors = [];

        foreach ($ids as $id) {
            $lead = Lead::find($id);
            if (! $lead) {
                $errors[] = "Lead #{$id} não encontrado.";

                continue;
            }

            try {
                $lastPage = $this->generatePageForLead($lead, $templateName);
                $successCount++;
            } catch (\Throwable $e) {
                Log::error('Erro ao gerar template no Batch: '.$e->getMessage(), ['lead_id' => $id]);
                $errors[] = "Falha em '{$lead->name}': ".$e->getMessage();
            }
        }

        if ($successCount === 0) {
            $errorMsg = 'Nenhuma página pôde ser gerada. Detalhes: '.implode(' | ', $errors);
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $errorMsg], 422);
            }

            return redirect()->back()->with('error', $errorMsg);
        }

        $previewUrl = $lastPage ? route('admin.page-generator.preview', $lastPage->id) : route('admin.page-generator.generated');
        $copyData = $lastPage?->copy_data ?? [];

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => "{$successCount} página(s) gerada(s) com o modelo '{$templateName}'!",
                'successCount' => $successCount,
                'preview_url' => $previewUrl,
                'redirect_url' => count($ids) === 1 ? $previewUrl : route('admin.page-generator.generated'),
                'colors' => $copyData['scraped_colors'] ?? [],
                'images_count' => count($copyData['scraped_images'] ?? []),
                'lead_name' => $lastPage?->lead?->name,
            ]);
        }

        return redirect()->back()
            ->with('success', "{$successCount} página(s) gerada(s) com sucesso!")
            ->with('generated_url', $previewUrl);
    }

    /**
     * Mark MULTIPLE leads for manual generation.
     */
    public function batchManual(Request $request)
    {
        $idsStr = (string) $request->input('lead_id');
        if (trim($idsStr) === '') {
            return redirect()->back()->with('error', 'Nenhum lead selecionado.');
        }

        $ids = array_filter(explode(',', $idsStr));
        Lead::whereIn('id', $ids)->update(['manual_page_required' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => count($ids).' lead(s) enviados para a fila de revisão manual.',
            ]);
        }

        return redirect()->back()->with('success', count($ids).' leads marcados para Geração Manual.');
    }

    /**
     * Sniff and clone a manually provided URL directly from the Studio (deduplicated + scored).
     */
    public function sniffManualUrl(Request $request)
    {
        $validated = $request->validate([
            'manual_url' => 'required|string|max:500',
            'manual_name' => 'nullable|string|max:255',
            'manual_niche' => 'nullable|string|max:255',
            'manual_phone' => 'nullable|string|max:60',
            'template_name' => 'nullable|string|max:120',
        ]);

        $rawUrl = trim($validated['manual_url']);
        if (! preg_match('~^https?://~i', $rawUrl)) {
            $rawUrl = 'https://'.$rawUrl;
        }

        if (! filter_var($rawUrl, FILTER_VALIDATE_URL)) {
            $msg = 'Informe uma URL válida (ex: https://site-do-cliente.com.br).';

            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => $msg], 422)
                : redirect()->back()->with('error', $msg);
        }

        $templateName = $this->resolveValidTemplate($validated['template_name'] ?: 'template-base');

        try {
            $scrapedData = $this->snifferService->sniff($rawUrl);

            $host = parse_url($rawUrl, PHP_URL_HOST) ?: $rawUrl;
            $cleanHost = preg_replace('/^www\./i', '', $host);

            $detectedName = trim((string) ($validated['manual_name'] ?? ''));
            if ($detectedName === '') {
                $detectedName = trim((string) ($scrapedData['brand_name'] ?? ''));
            }
            if ($detectedName === '') {
                $detectedName = trim((string) ($scrapedData['h1'][0] ?? $cleanHost));
            }
            $detectedName = mb_substr($detectedName ?: $cleanHost, 0, 120);

            $niche = trim((string) ($validated['manual_niche'] ?? '')) ?: 'Serviços Especializados';
            $phone = trim((string) ($validated['manual_phone'] ?? '')) ?: ($scrapedData['phones'][0] ?? null);
            $email = $scrapedData['emails'][0] ?? null;
            $address = $scrapedData['address'] ?? null;

            // Reuse existing lead if duplicate domain/url already exists (prevents duplicates!)
            $dup = $this->intelligence->findDuplicate([
                'place_id' => 'manual_'.md5(strtolower(rtrim($rawUrl, '/'))),
                'website' => $rawUrl,
                'phone' => $phone,
                'email' => $email,
            ]);

            if ($dup) {
                $lead = $dup['lead'];
                $lead->fill([
                    'name' => $lead->name ?: $detectedName,
                    'niche' => $validated['manual_niche'] ? $niche : ($lead->niche ?: $niche),
                    'website' => $rawUrl,
                    'phone' => $lead->phone ?: $phone,
                    'email' => $lead->email ?: $email,
                    'address' => $lead->address ?: $address,
                ]);
            } else {
                $lead = new Lead([
                    'place_id' => 'manual_'.md5(strtolower(rtrim($rawUrl, '/'))),
                    'search_query' => 'sniffer_manual',
                    'name' => $detectedName,
                    'niche' => $niche,
                    'website' => $rawUrl,
                    'phone' => $phone,
                    'email' => $email,
                    'address' => $address,
                    'operator_id' => auth()->id(),
                    'prospecting_status' => 'sem_contato',
                    'contract_status' => 'sem_contrato',
                ]);
            }

            $lead->scraped_markdown = $this->snifferService->generateMarkdown($lead, $scrapedData);
            $lead->save();

            $copyData = $this->templateService->generateCopyData($lead, $scrapedData, $templateName);
            $copyData['NOME_EMPRESA'] = $detectedName;

            $generatedPage = $lead->generatedPages()->updateOrCreate(
                ['template_name' => $templateName],
                [
                    'operator_id' => auth()->id(),
                    'copy_data' => $copyData,
                    'status' => 'published',
                ]
            );

            // Recompute intelligence score & awareness level
            $eval = $this->intelligence->evaluate($lead->toArray(), $lead->generatedPages()->count());
            $lead->fill($eval)->save();

            $previewUrl = route('admin.page-generator.preview', $generatedPage->id);
            $colorsCount = count($copyData['scraped_colors'] ?? []);
            $imagesCount = count($copyData['scraped_images'] ?? []);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => "Site clonado para '{$detectedName}' ({$colorsCount} cores e {$imagesCount} imagens extraídas)!",
                    'preview_url' => $previewUrl,
                    'redirect_url' => $previewUrl,
                    'generated_list_url' => route('admin.page-generator.generated'),
                    'lead_name' => $detectedName,
                    'colors' => $copyData['scraped_colors'] ?? [],
                    'colors_count' => $colorsCount,
                    'images_count' => $imagesCount,
                ]);
            }

            return redirect()->back()
                ->with('success', "URL clonada com sucesso para '{$detectedName}'!")
                ->with('generated_url', $previewUrl);
        } catch (\Throwable $e) {
            Log::error('Erro ao clonar URL manual via Sniffer: '.$e->getMessage(), ['url' => $rawUrl]);
            $msg = 'Falha ao clonar URL: '.$e->getMessage();

            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => $msg], 500)
                : redirect()->back()->with('error', $msg);
        }
    }

    private function generatePageForLead(Lead $lead, string $templateName): GeneratedPage
    {
        $scrapedData = ! empty($lead->website)
            ? $this->snifferService->sniff($lead->website)
            : ['url' => '', 'title' => $lead->name, 'brand_name' => $lead->name, 'meta_description' => '', 'h1' => [], 'h2' => [], 'h3' => [], 'paragraphs' => [], 'services' => [], 'images' => [], 'colors' => [], 'emails' => [], 'phones' => [], 'cnpjs' => [], 'registrations' => []];

        // Enrich missing contact details on lead from sniffer
        if (empty($lead->email) && ! empty($scrapedData['emails'][0])) {
            $lead->email = $scrapedData['emails'][0];
        }
        if (empty($lead->phone) && ! empty($scrapedData['phones'][0])) {
            $lead->phone = $scrapedData['phones'][0];
        }

        $lead->scraped_markdown = $this->snifferService->generateMarkdown($lead, $scrapedData);
        $lead->save();

        $copyData = $this->templateService->generateCopyData($lead, $scrapedData, $templateName);

        $generatedPage = $lead->generatedPages()->updateOrCreate(
            ['template_name' => $templateName],
            [
                'operator_id' => auth()->id(),
                'copy_data' => $copyData,
                'status' => 'published',
            ]
        );

        // Refresh lead score & awareness (now has generated page -> Consciente do Produto)
        $eval = $this->intelligence->evaluate($lead->toArray(), $lead->generatedPages()->count());
        $lead->fill($eval)->save();

        return $generatedPage;
    }

    private function resolveValidTemplate(string $templateName): string
    {
        // Template salvo pelo operador (Blade em storage/app/templates).
        if ($this->library->bladePath($templateName)) {
            return $templateName;
        }

        $available = TemplateGeneratorService::getAvailableTemplates();
        if (isset($available[$templateName])) {
            if (view()->exists('gerador-template.'.$templateName)) {
                return $templateName;
            }
            $skillModel = app(\App\Services\Ai\SkillModelLibraryService::class)->find($templateName);
            if ($skillModel && view()->exists($skillModel['view'])) {
                return $templateName;
            }
        }

        return 'template-base';
    }
}
