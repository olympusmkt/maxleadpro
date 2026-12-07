<?php

namespace Database\Seeders;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\LeadIntelligenceService;
use App\Services\TemplateGeneratorService;
use Illuminate\Database\Seeder;

class LfResolveShowcaseSeeder extends Seeder
{
    /**
     * Cadastra a Landing Page LF Resolve (modelo Phantom X9) como Página Gerada oficial do MaxLeadPro
     * e exporta o pacote estático completo em public/geradas/lfresolve.com.br/.
     */
    public function run(): void
    {
        $tenant = Tenant::first() ?? Tenant::create([
            'name' => 'Agência Padrão',
            'slug' => 'agencia-padrao',
        ]);

        $operator = User::first();
        $copyData = TemplateGeneratorService::getLfResolveCopyData();

        $lead = Lead::withoutGlobalScopes()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'place_id' => 'lfresolve_lopes_ferreira_consultoria',
            ],
            [
                'search_query' => 'lfresolve.com.br',
                'name' => 'LF Resolve — Lopes Ferreira Consultoria Financeira',
                'niche' => 'Consultoria Financeira & Recuperação de Crédito',
                'website' => 'https://lfresolve.com.br/',
                'phone' => '(62) 98203-7925',
                'ddd' => '62',
                'email' => null,
                'address' => 'Atendimento Nacional 100% Confidencial (LGPD)',
                'rating' => 5.0,
                'reviews_count' => 185,
                'operator_id' => $operator?->id,
                'prospecting_status' => 'sem_contato',
                'contract_status' => 'sem_contrato',
                'scraped_markdown' => "# LF Resolve — Lopes Ferreira Consultoria Financeira\n\nLanding Page criada sobre o modelo flagship **Phantom X9**, aplicando 100% da copy de `public/geradas/lfresolve.com.br/copy-lp.md` e imagens originais extraídas de `https://lfresolve.com.br/`.\n\n- **WhatsApp:** (62) 98203-7925 (`https://wa.me/5562982037925`)\n- **Instagram:** `@lopeseferreiraconsultoria`\n- **Assets:** `public/images/lf-resolve/*`, `public/css/phantom-x9.css`, `public/css/lf-resolve.css`, `public/js/lf-resolve.js`\n- **Export Estático:** `/geradas/lfresolve.com.br/index.html`",
            ]
        );

        $page = GeneratedPage::withoutGlobalScopes()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'lead_id' => $lead->id,
                'template_name' => 'lf-resolve',
            ],
            [
                'operator_id' => $operator?->id,
                'copy_data' => $copyData,
                'status' => 'published',
            ]
        );

        $lead->refresh();
        $intelligence = app(LeadIntelligenceService::class);
        $pagesCount = GeneratedPage::withoutGlobalScopes()->where('lead_id', $lead->id)->count();
        $eval = $intelligence->evaluate($lead->toArray(), $pagesCount);
        $lead->fill($eval)->save();

        // Export standalone static package into public/geradas/lfresolve.com.br/
        $staticDir = public_path('geradas/lfresolve.com.br');
        if (!is_dir($staticDir)) {
            mkdir($staticDir, 0755, true);
        }

        copy(public_path('css/phantom-x9.css'), $staticDir . DIRECTORY_SEPARATOR . 'phantom-x9.css');
        copy(public_path('css/lf-resolve.css'), $staticDir . DIRECTORY_SEPARATOR . 'lf-resolve.css');
        copy(public_path('js/lf-resolve.js'), $staticDir . DIRECTORY_SEPARATOR . 'lf-resolve.js');

        // Render Blade view and rewrite asset URLs to relative paths for standalone static HTML
        $rendered = view('gerador-template.lf-resolve', [
            'copyData' => $copyData,
            'copy' => $copyData,
            'lead' => $lead,
        ])->render();

        $appUrl = rtrim((string) config('app.url'), '/');
        $staticHtml = str_replace(
            [
                $appUrl . '/css/phantom-x9.css',
                $appUrl . '/css/lf-resolve.css',
                $appUrl . '/js/lf-resolve.js',
                $appUrl . '/images/lf-resolve/',
                '/css/phantom-x9.css',
                '/css/lf-resolve.css',
                '/js/lf-resolve.js',
                '/images/lf-resolve/',
            ],
            [
                './phantom-x9.css',
                './lf-resolve.css',
                './lf-resolve.js',
                './images/',
                './phantom-x9.css',
                './lf-resolve.css',
                './lf-resolve.js',
                './images/',
            ],
            $rendered
        );

        file_put_contents($staticDir . DIRECTORY_SEPARATOR . 'index.html', $staticHtml);
        file_put_contents(
            $staticDir . DIRECTORY_SEPARATOR . 'copy.json',
            json_encode($copyData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL
        );

        $this->command?->info("LP LF Resolve cadastrada com sucesso! Lead #{$lead->id} | GeneratedPage #{$page->id}");
    }
}
