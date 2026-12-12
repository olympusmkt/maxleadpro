<?php

namespace App\Http\Controllers;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\LeadAudit;
use App\Models\MessageTemplate;
use App\Models\SearchSession;
use App\Services\EmailScraperService;
use App\Services\GoogleMapsService;
use App\Services\LeadIntelligenceService;
use App\Services\TemplateGeneratorService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AdminController extends Controller
{
    protected GoogleMapsService $mapsService;
    protected EmailScraperService $scraperService;
    protected LeadIntelligenceService $intelligence;

    public function __construct(
        GoogleMapsService $mapsService,
        EmailScraperService $scraperService,
        LeadIntelligenceService $intelligence
    ) {
        $this->mapsService = $mapsService;
        $this->scraperService = $scraperService;
        $this->intelligence = $intelligence;
    }

    /**
     * Executive Dashboard covering the 5 pillars:
     * Clientes | Páginas | Modelos | Contatos | Templates
     */
    public function dashboard(Request $request)
    {
        $queries = Lead::select('search_query')
            ->selectRaw('count(*) as count')
            ->selectRaw('count(case when email is not null then 1 end) as email_count')
            ->selectRaw('count(case when phone is not null then 1 end) as phone_count')
            ->groupBy('search_query')
            ->orderBy('count', 'desc')
            ->get();

        // Financial Stats
        $mrr = (float) Lead::where('contract_status', 'ativo')->sum('ticket_value');
        $pipelineValue = (float) Lead::where('prospecting_status', 'proposta_enviada')->sum('ticket_value');
        $avgTicket = (float) (Lead::where('ticket_value', '>', 0)->avg('ticket_value') ?: 0);
        $activeContracts = Lead::where('contract_status', 'ativo')->count();
        $closedClients = Lead::where('prospecting_status', 'fechado')->orWhere('contract_status', 'ativo')->count();

        // Prospecting Funnel counts
        $prospectingStats = Lead::select('prospecting_status')
            ->selectRaw('count(*) as count')
            ->groupBy('prospecting_status')
            ->pluck('count', 'prospecting_status')
            ->toArray();

        // Awareness Level counts
        $awarenessStats = Lead::select('awareness_level')
            ->selectRaw('count(*) as count')
            ->groupBy('awareness_level')
            ->pluck('count', 'awareness_level')
            ->toArray();

        // Tier counts
        $tierStats = Lead::select('priority_tier')
            ->selectRaw('count(*) as count')
            ->groupBy('priority_tier')
            ->pluck('count', 'priority_tier')
            ->toArray();

        // 5 Pillars data
        $availableModels = TemplateGeneratorService::getAvailableTemplates();
        $totalPages = GeneratedPage::count();
        $leadsWithPages = Lead::whereHas('generatedPages')->count();
        $activeMessageTemplates = MessageTemplate::where('is_active', true)->count();
        $totalMessageTemplates = MessageTemplate::count();
        $totalTemplateUses = (int) MessageTemplate::sum('usage_count');
        $duplicateGroupsCount = count($this->intelligence->findAllDuplicateGroups());

        $stats = [
            'total_leads' => Lead::count(),
            'leads_today' => Lead::whereDate('created_at', Carbon::today())->count(),
            'closed_clients' => $closedClients,
            'active_contracts' => $activeContracts,
            'mrr' => $mrr,
            'pipeline_value' => $pipelineValue,
            'avg_ticket' => $avgTicket,
            'total_searches' => $queries->count(),
            'with_email' => Lead::whereNotNull('email')->where('email', '!=', '')->count(),
            'with_phone' => Lead::whereNotNull('phone')->where('phone', '!=', '')->count(),
            'contacted' => Lead::where('prospecting_status', '!=', 'sem_contato')->count(),
            'total_pages' => $totalPages,
            'leads_with_pages' => $leadsWithPages,
            'models_count' => count($availableModels),
            'active_templates' => $activeMessageTemplates,
            'total_templates' => $totalMessageTemplates,
            'template_uses' => $totalTemplateUses,
            'avg_score' => (int) round(Lead::avg('profile_score') ?: 0),
            'duplicates_groups' => $duplicateGroupsCount,
            'prospecting' => $prospectingStats,
            'awareness' => $awarenessStats,
            'tiers' => $tierStats,
        ];

        $topRankedLeads = Lead::withCount('generatedPages')
            ->orderByDesc('profile_score')
            ->orderByDesc('aqc')
            ->limit(8)
            ->get();

        $recentPages = GeneratedPage::with('lead')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        $awarenessMeta = LeadIntelligenceService::AWARENESS_META;

        $recentActivities = LeadActivity::with('lead')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'queries',
            'topRankedLeads',
            'recentPages',
            'availableModels',
            'awarenessMeta',
            'recentActivities'
        ));
    }

    /**
     * Display the dedicated Lead Capture workspace.
     */
    public function capture(Request $request)
    {
        $queries = Lead::select('search_query')
            ->selectRaw('count(*) as count')
            ->selectRaw('max(created_at) as last_search_at')
            ->selectRaw('count(case when email is not null then 1 end) as email_count')
            ->selectRaw('count(case when phone is not null then 1 end) as phone_count')
            ->groupBy('search_query')
            ->orderBy('last_search_at', 'desc')
            ->get();

        $mapsKey = config('services.google.maps_key');
        $mapsConfigured = ! empty($mapsKey) && $mapsKey !== 'your_key_here';

        return view('admin.capture', compact('queries', 'mapsConfigured'));
    }

    /**
     * Shared dynamic filter query builder for leads() and export().
     */
    private function buildFilteredLeadsQuery(Request $request): Builder
    {
        $leadsQuery = Lead::query()->withCount('generatedPages');

        if ($v = $request->input('batch_id')) {
            $leadsQuery->where('batch_id', $v);
        }
        if ($v = $request->input('query_filter')) {
            $leadsQuery->where('search_query', $v);
        }
        if ($v = $request->input('niche')) {
            $leadsQuery->where('niche', $v);
        }
        if ($v = $request->input('ddd')) {
            $leadsQuery->where('ddd', $v);
        }
        if ($v = $request->input('website_type')) {
            if ($v === 'no_or_generic') {
                $leadsQuery->whereIn('website_type', ['none', 'generic']);
            } else {
                $leadsQuery->where('website_type', $v);
            }
        }
        if ($v = $request->input('awareness_level')) {
            $leadsQuery->where('awareness_level', $v);
        }
        if ($v = $request->input('priority_tier')) {
            $leadsQuery->where('priority_tier', $v);
        }
        if ($v = $request->input('prospecting_status')) {
            $leadsQuery->where('prospecting_status', $v);
        }
        if ($v = $request->input('has_page')) {
            if ($v === 'yes') {
                $leadsQuery->whereHas('generatedPages');
            } elseif ($v === 'no') {
                $leadsQuery->whereDoesntHave('generatedPages');
            }
        }
        if ($v = $request->input('contact_filter')) {
            if ($v === 'has_phone') {
                $leadsQuery->whereNotNull('phone')->where('phone', '!=', '');
            } elseif ($v === 'has_email') {
                $leadsQuery->whereNotNull('email')->where('email', '!=', '');
            } elseif ($v === 'both') {
                $leadsQuery->whereNotNull('phone')->where('phone', '!=', '')
                    ->whereNotNull('email')->where('email', '!=', '');
            }
        }
        if ($request->filled('aqc_min')) {
            $leadsQuery->where('profile_score', '>=', (int) $request->input('aqc_min'));
        }
        if ($request->filled('aqc_max')) {
            $leadsQuery->where('profile_score', '<=', (int) $request->input('aqc_max'));
        }
        if ($search = trim((string) $request->input('search'))) {
            $leadsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('website', 'like', "%{$search}%")
                    ->orWhere('niche', 'like', "%{$search}%");
            });
        }

        switch ($request->input('sort', 'score_desc')) {
            case 'score_asc':
                $leadsQuery->orderBy('profile_score', 'asc');
                break;
            case 'aqc_desc':
                $leadsQuery->orderBy('aqc', 'desc');
                break;
            case 'aqc_asc':
                $leadsQuery->orderBy('aqc', 'asc');
                break;
            case 'rating_desc':
                $leadsQuery->orderByDesc('rating')->orderByDesc('reviews_count');
                break;
            case 'date_desc':
                $leadsQuery->orderBy('created_at', 'desc');
                break;
            case 'name_asc':
                $leadsQuery->orderBy('name', 'asc');
                break;
            case 'score_desc':
            default:
                $leadsQuery->orderByDesc('profile_score')->orderByDesc('aqc')->orderBy('name', 'asc');
                break;
        }

        return $leadsQuery;
    }

    /**
     * Display lead management, ranking, awareness filters & duplicate inspector.
     */
    public function leads(Request $request)
    {
        $leads = $this->buildFilteredLeadsQuery($request)->paginate(20)->withQueryString();

        $queries = Lead::select('search_query')->whereNotNull('search_query')->distinct()->pluck('search_query');
        $niches = Lead::whereNotNull('niche')->where('niche', '!=', '')->select('niche')->distinct()->orderBy('niche')->pluck('niche');
        $ddds = Lead::whereNotNull('ddd')->where('ddd', '!=', '')->select('ddd')->distinct()->orderBy('ddd')->pluck('ddd');
        $duplicateGroups = $this->intelligence->findAllDuplicateGroups();
        $awarenessMeta = LeadIntelligenceService::AWARENESS_META;
        $tierMeta = LeadIntelligenceService::TIER_META;

        $summary = [
            'total' => Lead::count(),
            'tier_s_a' => Lead::whereIn('priority_tier', ['S', 'A'])->count(),
            'avg_score' => (int) round(Lead::avg('profile_score') ?: 0),
            'duplicates' => count($duplicateGroups),
        ];

        return view('admin.leads', [
            'leads' => $leads,
            'searchQuery' => $request->input('search'),
            'queryFilter' => $request->input('query_filter'),
            'batchIdFilter' => $request->input('batch_id'),
            'nicheFilter' => $request->input('niche'),
            'dddFilter' => $request->input('ddd'),
            'websiteTypeFilter' => $request->input('website_type'),
            'awarenessFilter' => $request->input('awareness_level'),
            'tierFilter' => $request->input('priority_tier'),
            'statusFilter' => $request->input('prospecting_status'),
            'hasPageFilter' => $request->input('has_page'),
            'contactFilter' => $request->input('contact_filter'),
            'aqcMinFilter' => $request->input('aqc_min'),
            'aqcMaxFilter' => $request->input('aqc_max'),
            'sortFilter' => $request->input('sort', 'score_desc'),
            'queries' => $queries,
            'niches' => $niches,
            'ddds' => $ddds,
            'duplicateGroups' => $duplicateGroups,
            'awarenessMeta' => $awarenessMeta,
            'tierMeta' => $tierMeta,
            'summary' => $summary,
        ]);
    }

    /**
     * Manually create a lead with automatic deduplication & intelligence scoring.
     */
    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'niche' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:60',
            'email' => 'nullable|string|max:190',
            'website' => 'nullable|string|max:500',
            'address' => 'nullable|string|max:350',
        ]);

        if (!empty($validated['website']) && !preg_match('~^https?://~i', $validated['website'])) {
            $validated['website'] = 'https://' . trim($validated['website']);
        }

        $dup = $this->intelligence->findDuplicate($validated);
        if ($dup) {
            return redirect()->back()->with('error', "Duplicata detectada ({$dup['reason']}): o lead '{$dup['lead']->name}' já existe na base.");
        }

        $eval = $this->intelligence->evaluate($validated);
        $lead = Lead::create(array_merge($validated, $eval, [
            'search_query' => 'cadastro_manual',
            'place_id' => 'manual_' . uniqid('', true),
            'niche' => $this->intelligence->extractNiche('cadastro_manual', $validated['niche'] ?? null),
            'operator_id' => auth()->id(),
            'prospecting_status' => 'sem_contato',
            'contract_status' => 'sem_contrato',
        ]));

        return redirect()->back()->with('success', "Lead '{$lead->name}' cadastrado com Score {$lead->profile_score}/100 (Tier {$lead->priority_tier}).");
    }

    /**
     * Recalculate scores, awareness levels, normalized fields and clean emails for all leads.
     */
    public function recalculateIntelligence()
    {
        $count = $this->intelligence->recalculateAll();
        return redirect()->back()->with('success', "Inteligência, ranking e níveis de consciência recalculados para {$count} leads.");
    }

    /**
     * Merge a duplicate lead into a primary lead cleanly.
     */
    public function mergeDuplicates(Request $request)
    {
        $request->validate([
            'primary_id' => 'required|exists:leads,id',
            'duplicate_id' => 'required|exists:leads,id|different:primary_id',
        ]);

        $primary = Lead::findOrFail($request->input('primary_id'));
        $duplicate = Lead::findOrFail($request->input('duplicate_id'));

        $this->intelligence->mergeLeads($primary, $duplicate);

        return redirect()->back()->with('success', "Duplicata mesclada com sucesso em '{$primary->name}'!");
    }

    /**
     * Start a new search session.
     */
    public function startSession(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|string',
            'query' => 'required|string',
        ]);

        $session = SearchSession::firstOrCreate(
            ['batch_id' => $request->batch_id],
            [
                'operator_id' => auth()->id(),
                'query' => $request->query,
                'location' => $request->input('location'),
                'leads_found' => 0,
                'leads_ignored' => 0,
            ]
        );

        return response()->json(['status' => 'success', 'session' => $session]);
    }

    /**
     * Get detailed Lead info via AJAX for the Unified Panel.
     */
    public function leadDetails(Lead $lead)
    {
        $lead->load(['activities', 'generatedPages']);

        return response()->json([
            'status' => 'success',
            'lead' => $lead,
            'generated_pages_count' => $lead->generatedPages->count(),
            'activities_count' => $lead->activities->count(),
            'available_templates' => array_values(TemplateGeneratorService::getAvailableTemplates()),
        ]);
    }

    /**
     * Display the search history.
     */
    public function searchHistory(Request $request)
    {
        $sessions = SearchSession::with('operator')
            ->withCount('leads')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.search-history', compact('sessions'));
    }

    /**
     * Run lead extraction backend flow.
     */
    public function extract(Request $request)
    {
        $request->validate(['query' => 'required|string|min:3']);
        $query = trim($request->input('query'));

        try {
            $places = $this->mapsService->searchPlaces($query);
            $savedCount = 0;
            $duplicateCount = 0;

            foreach ($places as $place) {
                if (empty($place['name']) || empty($place['place_id'])) {
                    continue;
                }

                $dup = $this->intelligence->findDuplicate($place);
                if ($dup) {
                    $duplicateCount++;
                    continue;
                }

                $email = null;
                if (!empty($place['website'])) {
                    $email = $this->scraperService->scrapeEmail($place['website'], $place['name']);
                }

                $leadData = $this->prepareLeadData($place, $query, $email);
                $leadData['operator_id'] = auth()->id();
                Lead::create($leadData);
                $savedCount++;
            }

            return redirect()->route('admin.leads', ['query_filter' => $query])
                ->with('success', "Extraído com sucesso: {$savedCount} novos leads adicionados! ({$duplicateCount} duplicatas ignoradas).");
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Export filtered leads to CSV (shares exact filter logic with leads()).
     */
    public function export(Request $request)
    {
        $leads = $this->buildFilteredLeadsQuery($request)->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="maxleadpro_leads_' . date('Ymd_His') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($leads) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'ID', 'Ranking', 'Score', 'AQC (%)', 'Nível de Consciência', 'Empresa', 'Nicho',
                'DDD', 'Telefone', 'E-mail', 'Website', 'Tipo Site', 'Avaliação', 'Reviews',
                'Status Funil', 'Contrato', 'Ticket (R$)', 'Endereço', 'Capturado em',
            ]);

            $csvSafe = static function ($value): string {
                $str = (string) ($value ?? '');
                if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                    return "'".$str;
                }

                return $str;
            };

            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id,
                    'Tier ' . ($lead->priority_tier ?: 'C'),
                    $lead->profile_score,
                    $lead->aqc,
                    $csvSafe($lead->awareness_meta['label'] ?? $lead->awareness_level),
                    $csvSafe($lead->name),
                    $csvSafe($lead->niche ?: 'N/A'),
                    $csvSafe($lead->ddd ?: '-'),
                    $csvSafe($lead->phone ?: 'N/A'),
                    $csvSafe($lead->email ?: 'N/A'),
                    $csvSafe($lead->website ?: 'N/A'),
                    $csvSafe($lead->website_type),
                    $lead->rating,
                    $lead->reviews_count,
                    $csvSafe($lead->prospecting_status),
                    $csvSafe($lead->contract_status),
                    number_format((float) $lead->ticket_value, 2, ',', '.'),
                    $csvSafe($lead->address ?: 'N/A'),
                    $lead->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->back()->with('success', 'Lead removido com sucesso.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids) && is_array($ids)) {
            Lead::whereIn('id', $ids)->delete();
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error'], 400);
    }

    public function destroyQuery(Request $request)
    {
        $query = $request->input('query');
        if (!empty($query)) {
            Lead::where('search_query', $query)->delete();
            return redirect()->back()->with('success', "Todos os leads de '{$query}' foram removidos.");
        }
        return redirect()->back()->with('error', 'Termo inválido.');
    }

    /**
     * AJAX Search for places.
     */
    public function ajaxSearch(Request $request)
    {
        $query = trim((string) $request->input('query'));
        $pageToken = $request->input('pagetoken');
        $location = $request->input('location');
        $radius = $request->input('radius') ? (int) $request->input('radius') : null;

        if ($query === '') {
            return response()->json(['error' => 'O termo de pesquisa é obrigatório.'], 400);
        }

        try {
            $result = $this->mapsService->fetchBasicPlaces($query, $pageToken, $location, $radius);
            return response()->json([
                'status' => 'success',
                'places' => $result['places'] ?? [],
                'next_page_token' => $result['next_page_token'] ?? null,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * AJAX Process specific place detail with multi-key duplicate checking & full intelligence scoring.
     */
    public function ajaxProcessPlace(Request $request)
    {
        $placeId = $request->input('place_id');
        $name = trim((string) $request->input('name'));
        $address = trim((string) $request->input('address'));
        $searchQuery = trim((string) $request->input('search_query'));
        $batchId = $request->input('batch_id') ?? 'unknown';

        if (empty($placeId) || empty($name)) {
            return response()->json(['error' => 'Dados incompletos do local.'], 400);
        }

        // Pre-fetch check (place_id / phone / website from Places API New if already provided)
        $preAttrs = [
            'place_id' => $placeId,
            'name' => $name,
            'phone' => $request->input('phone'),
            'website' => $request->input('website'),
        ];

        $dup = $this->intelligence->findDuplicate($preAttrs);
        if ($dup) {
            LeadAudit::create([
                'operator_id' => auth()->id(),
                'batch_id' => $batchId,
                'place_id' => $placeId,
                'name' => $name,
                'search_query' => $searchQuery,
                'status' => 'ignored_duplicate',
            ]);
            SearchSession::where('batch_id', $batchId)->increment('leads_ignored');

            return response()->json([
                'status' => 'duplicate',
                'reason' => $dup['reason'],
                'message' => "'{$name}' ignorado ({$dup['reason']}).",
            ]);
        }

        try {
            // If Places API New already returned phone/website/rating, skip extra Details call to save quota!
            $phone = $request->input('phone');
            $website = $request->input('website');
            $rating = $request->input('rating');
            $reviewsTotal = $request->input('user_ratings_total');
            $finalAddress = $address;

            if ($phone === null && $website === null) {
                $details = $this->mapsService->getPlaceDetails($placeId);
                if (!empty($details)) {
                    $phone = $details['phone'] ?? null;
                    $website = $details['website'] ?? null;
                    $finalAddress = $details['address'] ?? $address;
                    $rating = $details['rating'] ?? 0.0;
                    $reviewsTotal = $details['user_ratings_total'] ?? 0;
                }
            }

            // Second-pass duplicate check after obtaining full phone & website
            $dup2 = $this->intelligence->findDuplicate([
                'place_id' => $placeId,
                'name' => $name,
                'phone' => $phone,
                'website' => $website,
            ]);
            if ($dup2) {
                LeadAudit::create([
                    'operator_id' => auth()->id(),
                    'batch_id' => $batchId,
                    'place_id' => $placeId,
                    'name' => $name,
                    'search_query' => $searchQuery,
                    'status' => 'ignored_duplicate',
                ]);
                SearchSession::where('batch_id', $batchId)->increment('leads_ignored');

                return response()->json([
                    'status' => 'duplicate',
                    'reason' => $dup2['reason'],
                    'message' => "'{$name}' ignorado ({$dup2['reason']}).",
                ]);
            }

            $email = null;
            if (!empty($website)) {
                $email = $this->scraperService->scrapeEmail($website, $name);
            }

            $leadData = $this->prepareLeadData([
                'place_id' => $placeId,
                'name' => $name,
                'address' => $finalAddress,
                'phone' => $phone,
                'website' => $website,
                'rating' => $rating ?? 0.0,
                'user_ratings_total' => $reviewsTotal ?? 0,
            ], $searchQuery, $email);

            $leadData['batch_id'] = $batchId;
            $leadData['operator_id'] = auth()->id();

            $lead = Lead::create($leadData);

            LeadAudit::create([
                'operator_id' => auth()->id(),
                'batch_id' => $batchId,
                'place_id' => $placeId,
                'name' => $name,
                'search_query' => $searchQuery,
                'status' => 'new',
            ]);
            SearchSession::where('batch_id', $batchId)->increment('leads_found');

            return response()->json([
                'status' => 'success',
                'lead' => $lead,
                'message' => "'{$name}' salvo · Score {$lead->profile_score} (Tier {$lead->priority_tier}).",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => "Erro ao processar '{$name}': " . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Prepare enriched lead dataset using LeadIntelligenceService.
     */
    private function prepareLeadData(array $place, string $searchQuery, ?string $email): array
    {
        $raw = [
            'search_query' => $searchQuery,
            'place_id' => $place['place_id'],
            'name' => trim((string) ($place['name'] ?? '')),
            'email' => $email,
            'phone' => trim((string) ($place['phone'] ?? '')) ?: null,
            'address' => trim((string) ($place['address'] ?? '')) ?: null,
            'website' => trim((string) ($place['website'] ?? '')) ?: null,
            'rating' => (float) ($place['rating'] ?? 0.0),
            'reviews_count' => (int) ($place['user_ratings_total'] ?? 0),
            'niche' => $this->intelligence->extractNiche($searchQuery),
            'prospecting_status' => 'sem_contato',
            'contract_status' => 'sem_contrato',
        ];

        $eval = $this->intelligence->evaluate($raw);

        return array_merge($raw, $eval);
    }
}
