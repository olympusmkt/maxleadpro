<?php

namespace App\Providers;

use App\Models\GeneratedPage;
use App\Models\Lead;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        try {
            if (Schema::hasTable('leads')) {
                view()->composer('layouts.admin', function ($view) {
                    $sidebarNicheCounts = Lead::select('niche')
                        ->selectRaw('count(*) as total')
                        ->whereNotNull('niche')
                        ->where('niche', '!=', '')
                        ->groupBy('niche')
                        ->orderByDesc('total')
                        ->limit(6)
                        ->get();

                    $sidebarDDDs = Lead::select('ddd')
                        ->whereNotNull('ddd')
                        ->where('ddd', '!=', '')
                        ->groupBy('ddd')
                        ->orderBy('ddd', 'asc')
                        ->pluck('ddd');

                    $navCounters = [
                        'leads' => Lead::count(),
                        'pages' => Schema::hasTable('generated_pages') ? GeneratedPage::count() : 0,
                        'pending_queue' => Lead::whereDoesntHave('generatedPages')->count(),
                        'active_contracts' => Lead::where('contract_status', 'ativo')->count(),
                    ];

                    $view->with([
                        'sidebarNicheCounts' => $sidebarNicheCounts,
                        'sidebarNiches' => $sidebarNicheCounts->pluck('niche'),
                        'sidebarDDDs' => $sidebarDDDs,
                        'navCounters' => $navCounters,
                    ]);
                });
            }
        } catch (\Throwable $e) {
            // Silently skip during early migrations/cli bootstrap
        }
    }
}
