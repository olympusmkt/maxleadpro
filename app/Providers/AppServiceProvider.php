<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('leads')) {
                view()->composer('layouts.admin', function ($view) {
                    $sidebarNiches = \App\Models\Lead::select('niche')
                        ->whereNotNull('niche')
                        ->groupBy('niche')
                        ->pluck('niche');
                    $sidebarDDDs = \App\Models\Lead::select('ddd')
                        ->whereNotNull('ddd')
                        ->groupBy('ddd')
                        ->orderBy('ddd', 'asc')
                        ->pluck('ddd');
                    
                    $view->with(compact('sidebarNiches', 'sidebarDDDs'));
                });
            }
        } catch (\Exception $e) {
            //
        }
    }
}
