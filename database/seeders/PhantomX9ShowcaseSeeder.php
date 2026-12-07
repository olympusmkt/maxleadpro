<?php

namespace Database\Seeders;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\LeadIntelligenceService;
use App\Services\TemplateGeneratorService;
use Illuminate\Database\Seeder;

class PhantomX9ShowcaseSeeder extends Seeder
{
    /**
     * Importa a Landing Page KRONOS PHANTOM X9 PRO como uma Página Gerada oficial do MaxLeadPro.
     */
    public function run(): void
    {
        $tenant = Tenant::first() ?? Tenant::create([
            'name' => 'Agência Padrão',
            'slug' => 'agencia-padrao',
        ]);

        $operator = User::first();
        $copyData = TemplateGeneratorService::getPhantomX9CopyData();

        $lead = Lead::withoutGlobalScopes()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'place_id' => 'showcase_kronos_phantom_x9_pro',
            ],
            [
                'search_query' => 'import_showcase_headset',
                'name' => 'KRONOS PHANTOM X9 PRO (Headset Gamer)',
                'niche' => 'Periféricos Gamer & Áudio Esports',
                'website' => '/phantom-x9',
                'phone' => '(11) 99999-9999',
                'ddd' => '11',
                'email' => 'contato@kronosaudio.com.br',
                'address' => 'Modelo Showcase 3D · Importado de insanemarketing.com.br',
                'rating' => 5.0,
                'reviews_count' => 342,
                'operator_id' => $operator?->id,
                'prospecting_status' => 'sem_contato',
                'contract_status' => 'sem_contrato',
                'scraped_markdown' => "# KRONOS PHANTOM X9 PRO\n\nLanding Page flagship criada do zero (paleta Branco, Preto e Roxo) com palco 3D interativo multi-ângulo, vista explodida dos drivers planares de grafeno 50mm, simulador de EQ Pro e checkout modal.\n\n- **Origem:** `d:\\Aplicacoes\\insanemarketing.com.br`\n- **Assets:** `public/images/phantom-x9/*`, `public/css/phantom-x9.css`, `public/js/phantom-x9.js`\n- **Export Estático:** `/geradas/kronos-phantom-x9-pro/index.html`",
            ]
        );

        $page = GeneratedPage::withoutGlobalScopes()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'lead_id' => $lead->id,
                'template_name' => 'phantom-x9',
            ],
            [
                'operator_id' => $operator?->id,
                'copy_data' => $copyData,
                'status' => 'published',
            ]
        );

        // Recalculate intelligence score & awareness level
        $lead->refresh();
        $intelligence = app(LeadIntelligenceService::class);
        $pagesCount = GeneratedPage::withoutGlobalScopes()->where('lead_id', $lead->id)->count();
        $eval = $intelligence->evaluate($lead->toArray(), $pagesCount);
        $lead->fill($eval)->save();

        // Sync copy.json in static export directory
        $staticDir = public_path('geradas/kronos-phantom-x9-pro');
        if (is_dir($staticDir)) {
            file_put_contents(
                $staticDir . DIRECTORY_SEPARATOR . 'copy.json',
                json_encode($copyData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL
            );
        }

        $this->command?->info("Página gerada importada com sucesso! Lead #{$lead->id} | GeneratedPage #{$page->id}");
    }
}
