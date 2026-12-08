<?php

namespace Tests\Feature;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\WebSnifferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageGeneratorStudioTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        $tenant = Tenant::create(['name' => 'Agência Studio']);
        $user = User::factory()->create(['current_tenant_id' => $tenant->id]);
        $user->tenants()->attach($tenant->id, ['role' => 'admin']);

        return $user;
    }

    public function test_studio_page_renders_with_dashboard_and_builder(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Restaurante Teste',
            'niche' => 'Restaurante',
            'website' => 'https://restaurante-teste.com.br',
            'website_type' => 'custom',
            'search_query' => 'restaurante',
            'place_id' => 'studio-1',
            'profile_score' => 82,
            'rating' => 4.8,
        ]);

        GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_IMAGE' => '/images/setores/restaurante-hero.jpg'],
            'status' => 'published',
        ]);

        $response = $this->get('/admin/page-generator');

        $response->assertOk();
        $response->assertSee('Estúdio de Páginas');
        $response->assertSee('Criar nova página');
        $response->assertSee('Leads na base');
        $response->assertSee('Restaurante Teste');
        $response->assertSee('Editorial Premium');
        $response->assertSee('Últimas páginas');
        $response->assertSee('Acervo por setor');
    }

    public function test_refresh_client_images_updates_page_from_current_site(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Clínica Site Atual',
            'niche' => 'Odontologia',
            'website' => 'https://clinica-site.com.br',
            'website_type' => 'custom',
            'search_query' => 'odontologia',
            'place_id' => 'studio-2',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => [
                'HERO_IMAGE' => '/images/setores/dentista-hero.jpg',
                'ABOUT_IMAGE' => '/images/setores/dentista-sobre.jpg',
                'SERVICES_IMAGE' => '/images/setores/dentista-servicos.jpg',
                'GALLERY_IMAGES' => [],
            ],
            'status' => 'published',
        ]);

        $fake = new class extends WebSnifferService
        {
            public function __construct() {}

            public function sniff(string $url): array
            {
                return [
                    'images' => [
                        'https://clinica-site.com.br/logo.png',
                        'https://clinica-site.com.br/hero-1200.jpg',
                        'https://clinica-site.com.br/equipe-900x600.jpg',
                        'https://clinica-site.com.br/servico-800x600.jpg',
                    ],
                    'hero_image' => 'https://clinica-site.com.br/hero-1200.jpg',
                    'logo_url' => 'https://clinica-site.com.br/logo.png',
                    'colors' => ['#0D9488'],
                ];
            }
        };

        $this->app->instance(WebSnifferService::class, $fake);

        $response = $this->postJson('/admin/page-generator/'.$page->id.'/refresh-client-images');

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('source', 'client');

        $page->refresh();
        $this->assertSame('https://clinica-site.com.br/hero-1200.jpg', $page->copy_data['HERO_IMAGE']);
        $this->assertSame('client', $page->copy_data['IMAGE_SOURCE']);
    }
}
