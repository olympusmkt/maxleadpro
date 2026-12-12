<?php

namespace Tests\Feature;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Ai\FileEditApplier;
use App\Services\Ai\PlaybookSectionBuilder;
use App\Services\CommercialDeliveryService;
use App\Services\TemplateGeneratorService;
use App\Support\SafeUrlValidator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndAuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_safe_url_validator_blocks_ssrf_targets_and_checks_same_origin(): void
    {
        $this->assertFalse(SafeUrlValidator::isSafeExternalUrl('http://127.0.0.1/admin'));
        $this->assertFalse(SafeUrlValidator::isSafeExternalUrl('http://169.254.169.254/latest/meta-data/'));
        $this->assertFalse(SafeUrlValidator::isSafeExternalUrl('http://192.168.1.99:8080/'));
        $this->assertFalse(SafeUrlValidator::isSafeExternalUrl('http://localhost/secret'));
        $this->assertFalse(SafeUrlValidator::isSafeExternalUrl('file:///etc/passwd'));

        $this->assertTrue(SafeUrlValidator::isSameOriginHost('https://openrouter.ai/api/v1/media/1', 'https://openrouter.ai/api/v1'));
        $this->assertFalse(SafeUrlValidator::isSameOriginHost('https://evil.example.com/img.png', 'https://openrouter.ai/api/v1'));
    }

    public function test_tenant_scope_is_fail_closed_for_authenticated_user_without_tenant(): void
    {
        $tenant = Tenant::create(['name' => 'Agência A', 'slug' => 'agencia-a']);
        Lead::create([
            'tenant_id' => $tenant->id,
            'search_query' => 'test',
            'place_id' => 'p1',
            'name' => 'Lead Isolado',
            'prospecting_status' => 'sem_contato',
        ]);

        // Sem autenticação (CLI/público), o registro continua acessível
        $this->assertSame(1, Lead::count());

        // Usuário autenticado sem current_tenant_id deve receber 0 registros (fail-closed)
        $orphanUser = User::factory()->create(['current_tenant_id' => null]);
        $this->actingAs($orphanUser);
        $this->assertSame(0, Lead::count());
    }

    public function test_file_edit_applier_respects_allow_code_edit_flag(): void
    {
        $applier = app(FileEditApplier::class);

        config(['services.ai_studio.allow_code_edit' => false]);
        $this->assertFalse($applier->isAllowed('app/Models/User.php'));
        $this->assertFalse($applier->isAllowed('routes/web.php'));
        $this->assertFalse($applier->isAllowed('.env'));
        $this->assertTrue($applier->isAllowed('storage/app/templates/meu-template.blade.php'));
        $this->assertFalse($applier->isAllowed('storage/app/templates/../../.env'));
    }

    public function test_sector_detection_eliminates_false_positives_and_honors_primary_color(): void
    {
        $builder = app(PlaybookSectionBuilder::class);

        $this->assertSame('fisioterapia', $builder->resolveSectorSlug(['NICHO_EMPRESA' => 'Clínica de Fisioterapia']));
        $this->assertSame('construcao', $builder->resolveSectorSlug(['NICHO_EMPRESA' => 'Reformas e Construção Civil']));
        $this->assertNotSame('estetica', $builder->resolveSectorSlug(['NICHO_EMPRESA' => 'Estética Automotiva']));
        $this->assertNotSame('imoveis', $builder->resolveSectorSlug(['NICHO_EMPRESA' => 'Casa de Carnes Premium']));
        $this->assertNotSame('saude', $builder->resolveSectorSlug(['NICHO_EMPRESA' => 'Agência de CRM e Vendas']));

        $plan = $builder->build([
            'NOME_EMPRESA' => 'Clínica Real Teste',
            'NICHO_EMPRESA' => 'Fisioterapia',
            'PRIMARY_COLOR' => '#0D9488',
        ]);

        $this->assertSame('#0D9488', $plan['sector']['accent']);
        $this->assertSame('', $plan['context']['rating_value']);
    }

    public function test_commercial_delivery_flagship_metadata_and_json_frame_urls(): void
    {
        config(['app.url' => 'https://leads.insanemarketing.com.br']);

        $tenant = Tenant::create(['name' => 'Agência Flagship', 'slug' => 'agencia-flagship']);
        $lead = Lead::create([
            'tenant_id' => $tenant->id,
            'search_query' => 'advocacia',
            'place_id' => 'p_flagship',
            'name' => 'Escritório Real',
            'niche' => 'Advocacia',
            'prospecting_status' => 'sem_contato',
        ]);

        $page = GeneratedPage::create([
            'tenant_id' => $tenant->id,
            'lead_id' => $lead->id,
            'slug' => 'escritorio-real',
            'template_name' => 'estilo-cinematografico',
            'copy_data' => [
                'NOME_EMPRESA' => 'Escritório Real',
                'NICHO_EMPRESA' => 'Advocacia',
                'MEDIA_HERO_FRAMES' => [
                    'total' => 2,
                    'desktop' => '/storage/images/ai/frames/demo/desktop/f_{n}.webp',
                    'mobile' => '/storage/images/ai/frames/demo/mobile/f_{n}.webp',
                    'poster' => '/storage/images/ai/frames/demo/poster.jpg',
                ],
            ],
        ]);

        $delivery = app(CommercialDeliveryService::class);
        $pack = $delivery->buildPack($page);

        $this->assertSame('flagship', $pack['tier']['key']);
        $this->assertSame('Flagship 5k+', $pack['tier']['badge']);
        $this->assertSame('R$ 5.000 a R$ 12.000', $pack['tier']['ticket']);

        $html = $delivery->renderStandaloneHtml($page);
        $this->assertStringContainsString('https:\/\/leads.insanemarketing.com.br\/storage\/images\/ai\/frames\/demo\/desktop\/f_0001.webp', $html);
    }

    public function test_static_showcase_templates_are_excluded_from_lead_generator(): void
    {
        $builtIn = TemplateGeneratorService::builtInTemplates();

        $this->assertArrayNotHasKey('phantom-x9', $builtIn);
        $this->assertArrayNotHasKey('lf-resolve', $builtIn);
    }
}
