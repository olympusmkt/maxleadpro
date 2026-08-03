<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\SearchSession;
use App\Services\GoogleMapsService;
use App\Services\EmailScraperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AdminController extends Controller
{
    protected GoogleMapsService $mapsService;
    protected EmailScraperService $scraperService;

    public function __construct(GoogleMapsService $mapsService, EmailScraperService $scraperService)
    {
        $this->mapsService = $mapsService;
        $this->scraperService = $scraperService;
    }

    /**
     * Display the admin dashboard.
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

        // Centralized Financial Stats
        $mrr = Lead::where('contract_status', 'ativo')->sum('ticket_value');
        $avgTicket = Lead::where('ticket_value', '>', 0)->avg('ticket_value') ?: 0;
        $activeContracts = Lead::where('contract_status', 'ativo')->count();

        // Prospecting Status counts
        $prospectingStats = Lead::select('prospecting_status')
            ->selectRaw('count(*) as count')
            ->groupBy('prospecting_status')
            ->pluck('count', 'prospecting_status')
            ->toArray();

        $stats = [
            'total_leads' => Lead::count(),
            'total_searches' => $queries->count(),
            'with_email' => Lead::whereNotNull('email')->count(),
            'with_phone' => Lead::whereNotNull('phone')->count(),
            'mrr' => $mrr,
            'avg_ticket' => $avgTicket,
            'active_contracts' => $activeContracts,
            'prospecting' => $prospectingStats,
            'leads_today' => Lead::whereDate('created_at', \Carbon\Carbon::today())->count(),
        ];

        $recentLeads = Lead::orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'queries', 'recentLeads'));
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

        return view('admin.capture', compact('queries'));
    }

    /**
     * Display lead management lists with filters.
     */
    public function leads(Request $request)
    {
        $searchQuery = $request->input('search');
        $queryFilter = $request->input('query_filter');
        $batchIdFilter = $request->input('batch_id');
        $nicheFilter = $request->input('niche');
        $dddFilter = $request->input('ddd');
        $websiteTypeFilter = $request->input('website_type');
        $aqcMinFilter = $request->input('aqc_min');
        $aqcMaxFilter = $request->input('aqc_max');
        $sortFilter = $request->input('sort', 'name_asc');

        $leadsQuery = Lead::query();

        if (!empty($batchIdFilter)) {
            $leadsQuery->where('batch_id', $batchIdFilter);
        }

        if (!empty($queryFilter)) {
            $leadsQuery->where('search_query', $queryFilter);
        }

        if (!empty($nicheFilter)) {
            $leadsQuery->where('niche', $nicheFilter);
        }

        if (!empty($dddFilter)) {
            $leadsQuery->where('ddd', $dddFilter);
        }

        if (!empty($websiteTypeFilter)) {
            if ($websiteTypeFilter === 'no_or_generic') {
                $leadsQuery->whereIn('website_type', ['none', 'generic']);
            } else {
                $leadsQuery->where('website_type', $websiteTypeFilter);
            }
        }

        if (!is_null($aqcMinFilter) && $aqcMinFilter !== '') {
            $leadsQuery->where('aqc', '>=', (int)$aqcMinFilter);
        }

        if (!is_null($aqcMaxFilter) && $aqcMaxFilter !== '') {
            $leadsQuery->where('aqc', '<=', (int)$aqcMaxFilter);
        }

        if (!empty($searchQuery)) {
            $leadsQuery->where(function ($q) use ($searchQuery) {
                $q->where('name', 'like', "%{$searchQuery}%")
                  ->orWhere('email', 'like', "%{$searchQuery}%")
                  ->orWhere('phone', 'like', "%{$searchQuery}%")
                  ->orWhere('address', 'like', "%{$searchQuery}%")
                  ->orWhere('website', 'like', "%{$searchQuery}%");
            });
        }

        // Sorting options
        switch ($sortFilter) {
            case 'aqc_asc':
                $leadsQuery->orderBy('aqc', 'asc');
                break;
            case 'aqc_desc':
                $leadsQuery->orderBy('aqc', 'desc');
                break;
            case 'date_desc':
                $leadsQuery->orderBy('created_at', 'desc');
                break;
            case 'name_asc':
            default:
                $leadsQuery->orderBy('name', 'asc');
                break;
        }

        $leads = $leadsQuery->paginate(20)->withQueryString();
        
        // Grab unique values for sidebar/dropdown filters
        $queries = Lead::select('search_query')->distinct()->pluck('search_query');
        $niches = Lead::whereNotNull('niche')->select('niche')->distinct()->pluck('niche');
        $ddds = Lead::whereNotNull('ddd')->select('ddd')->distinct()->pluck('ddd');

        return view('admin.leads', compact(
            'leads', 'searchQuery', 'queryFilter', 'batchIdFilter',
            'nicheFilter', 'dddFilter', 'websiteTypeFilter', 
            'aqcMinFilter', 'aqcMaxFilter', 'sortFilter',
            'queries', 'niches', 'ddds'
        ));
    }

    /**
     * Start a new search session.
     */
    public function startSession(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|string',
            'query' => 'required|string'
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
            'activities_count' => $lead->activities->count()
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
        $request->validate([
            'query' => 'required|string|min:3',
        ]);

        $query = trim($request->input('query'));

        try {
            // Retrieve places from Google Maps API
            $places = $this->mapsService->searchPlaces($query);

            $savedCount = 0;
            $duplicateCount = 0;

            foreach ($places as $place) {
                // Keep it clean: Ensure place has a name and place_id
                if (empty($place['name']) || empty($place['place_id'])) {
                    continue;
                }

                // Check if place_id already exists in our database
                $exists = Lead::where('place_id', $place['place_id'])->exists();
                if ($exists) {
                    $duplicateCount++;
                    continue;
                }

                // Extract email address in the backend
                $email = null;
                if (!empty($place['website'])) {
                    $email = $this->scraperService->scrapeEmail($place['website'], $place['name']);
                }

                // Save treated lead record
                $leadData = $this->prepareLeadData($place, $query, $email);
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
     * Export leads to CSV file.
     */
    public function export(Request $request)
    {
        $searchQuery = $request->input('search');
        $queryFilter = $request->input('query_filter');
        $nicheFilter = $request->input('niche');
        $dddFilter = $request->input('ddd');
        $websiteTypeFilter = $request->input('website_type');
        $aqcMinFilter = $request->input('aqc_min');
        $aqcMaxFilter = $request->input('aqc_max');

        $leadsQuery = Lead::query();

        if (!empty($queryFilter)) {
            $leadsQuery->where('search_query', $queryFilter);
        }

        if (!empty($nicheFilter)) {
            $leadsQuery->where('niche', $nicheFilter);
        }

        if (!empty($dddFilter)) {
            $leadsQuery->where('ddd', $dddFilter);
        }

        if (!empty($websiteTypeFilter)) {
            if ($websiteTypeFilter === 'no_or_generic') {
                $leadsQuery->whereIn('website_type', ['none', 'generic']);
            } else {
                $leadsQuery->where('website_type', $websiteTypeFilter);
            }
        }

        if (!is_null($aqcMinFilter) && $aqcMinFilter !== '') {
            $leadsQuery->where('aqc', '>=', (int)$aqcMinFilter);
        }

        if (!is_null($aqcMaxFilter) && $aqcMaxFilter !== '') {
            $leadsQuery->where('aqc', '<=', (int)$aqcMaxFilter);
        }

        if (!empty($searchQuery)) {
            $leadsQuery->where(function ($q) use ($searchQuery) {
                $q->where('name', 'like', "%{$searchQuery}%")
                  ->orWhere('email', 'like', "%{$searchQuery}%")
                  ->orWhere('phone', 'like', "%{$searchQuery}%")
                  ->orWhere('address', 'like', "%{$searchQuery}%")
                  ->orWhere('website', 'like', "%{$searchQuery}%");
            });
        }

        $leads = $leadsQuery->orderBy('name', 'asc')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="leads_' . date('Ymd_His') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($leads) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for proper Excel encoding
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // CSV Headers
            fputcsv($file, ['ID', 'Termo de Pesquisa', 'Nome', 'E-mail', 'Telefone', 'Endereço', 'Website', 'Criado em']);

            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id,
                    $lead->search_query,
                    $lead->name,
                    $lead->email ?: 'N/A',
                    $lead->phone ?: 'N/A',
                    $lead->address ?: 'N/A',
                    $lead->website ?: 'N/A',
                    $lead->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Delete a single lead.
     */
    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->back()->with('success', 'Lead removido com sucesso.');
    }

    /**
     * Delete multiple leads.
     */
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids) && is_array($ids)) {
            Lead::whereIn('id', $ids)->delete();
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error'], 400);
    }

    /**
     * Delete all leads matching a search query.
     */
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
     * AJAX Search for basic places.
     */
    public function ajaxSearch(Request $request)
    {
        $query = trim($request->input('query'));
        $pageToken = $request->input('pagetoken');
        $location = $request->input('location');
        $radius = $request->input('radius');
        
        if (empty($query)) {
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
     * AJAX Process specific place detail.
     */
    public function ajaxProcessPlace(Request $request)
    {
        $placeId = $request->input('place_id');
        $name = trim($request->input('name'));
        $address = trim($request->input('address'));
        $searchQuery = trim($request->input('search_query'));
        $batchId = $request->input('batch_id') ?? 'unknown';

        if (empty($placeId) || empty($name)) {
            return response()->json(['error' => 'Dados incompletos do local.'], 400);
        }

        // Check if duplicate
        $exists = Lead::where('place_id', $placeId)->exists();
        if ($exists) {
            // Log as duplicate in lead_audits
            \App\Models\LeadAudit::create([
                'operator_id' => auth()->id(),
                'batch_id' => $batchId,
                'place_id' => $placeId,
                'name' => $name,
                'search_query' => $searchQuery,
                'status' => 'ignored_duplicate',
            ]);

            // Increment ignored count in session
            SearchSession::where('batch_id', $batchId)->increment('leads_ignored');

            return response()->json([
                'status' => 'duplicate',
                'message' => "Empresa '{$name}' já existe no banco de dados (duplicata ignorada).",
            ]);
        }

        try {
            // Fetch place details
            $details = $this->mapsService->getPlaceDetails($placeId);
            
            $phone = $details['phone'] ?? null;
            $website = $details['website'] ?? null;
            $finalAddress = $details['address'] ?? $address;

            // If no details obtained but search did provide values
            if (empty($details)) {
                $finalAddress = $address;
            }

            // Extract email dynamically
            $email = null;
            if (!empty($website)) {
                $email = $this->scraperService->scrapeEmail($website, $name);
            }

            // Save the lead
            $leadData = $this->prepareLeadData([
                'place_id' => $placeId,
                'name' => $name,
                'address' => $finalAddress,
                'phone' => $phone,
                'website' => $website,
                'rating' => $details['rating'] ?? 0.0,
                'user_ratings_total' => $details['user_ratings_total'] ?? 0,
            ], $searchQuery, $email);
            
            $leadData['batch_id'] = $batchId;
            $leadData['operator_id'] = auth()->id();

            $lead = Lead::create($leadData);

            // Log successful creation in lead_audits
            \App\Models\LeadAudit::create([
                'operator_id' => auth()->id(),
                'batch_id' => $batchId,
                'place_id' => $placeId,
                'name' => $name,
                'search_query' => $searchQuery,
                'status' => 'new',
            ]);

            // Increment found count in session
            SearchSession::where('batch_id', $batchId)->increment('leads_found');

            return response()->json([
                'status' => 'success',
                'lead' => $lead,
                'message' => "Empresa '{$name}' processada com sucesso.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => "Erro ao processar '{$name}': " . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Prepare treated Lead dataset, calculating niche, DDD, website types, and AQC completeness score.
     */
    private function prepareLeadData(array $place, string $searchQuery, ?string $email): array
    {
        $name = trim($place['name'] ?? '');
        $phone = trim($place['phone'] ?? '');
        $address = trim($place['address'] ?? '');
        $website = trim($place['website'] ?? '');
        $rating = (float) ($place['rating'] ?? 0.0);
        $reviewsCount = (int) ($place['user_ratings_total'] ?? 0);

        // 1. Calculate AQC (completeness percentage)
        $score = 0;
        if (!empty($name)) $score += 15;
        if (!empty($address)) $score += 15;
        if (!empty($phone)) $score += 15;
        if (!empty($website)) $score += 15;
        if (!empty($email)) $score += 20;
        
        // Add score based on rating and reviews
        if ($reviewsCount < 5 || $rating < 4.0) {
            $score += 20; // High potential for optimization services
        } else {
            $score += 10; // Already doing well, but could use other services
        }

        // 2. Classify website type
        $websiteType = 'none';
        if (!empty($website)) {
            $genericDomains = [
                'wixsite.com', 'wordpress.com', 'sites.google.com', 'linktr.ee', 
                'fb.com', 'facebook.com', 'instagram.com', 'blogspot.com', 'github.io'
            ];
            $websiteLower = strtolower($website);
            $isGeneric = false;
            foreach ($genericDomains as $domain) {
                if (str_contains($websiteLower, $domain)) {
                    $isGeneric = true;
                    break;
                }
            }
            $websiteType = $isGeneric ? 'generic' : 'custom';
        }

        // 3. Extract DDD
        $ddd = null;
        if (!empty($phone)) {
            if (preg_match('/(?:\+55\s?)?\(?([1-9]{2})\)?/', $phone, $matches)) {
                $ddd = $matches[1];
            }
        }

        // 4. Extract Niche dynamically from search query
        $niche = 'Outros';
        if (!empty($searchQuery)) {
            $nicheCandidate = trim(explode(' em ', $searchQuery)[0]);
            $nicheCandidate = trim(explode(' no ', $nicheCandidate)[0]);
            $nicheCandidate = trim(explode(' na ', $nicheCandidate)[0]);
            $niche = ucfirst($nicheCandidate);
        }

        return [
            'search_query' => $searchQuery,
            'place_id' => $place['place_id'],
            'name' => $name,
            'email' => $email ?: null,
            'phone' => $phone ?: null,
            'address' => $address ?: null,
            'website' => $website ?: null,
            'aqc' => $score,
            'rating' => $rating,
            'reviews_count' => $reviewsCount,
            'niche' => $niche,
            'ddd' => $ddd,
            'website_type' => $websiteType,
        ];
    }
}
