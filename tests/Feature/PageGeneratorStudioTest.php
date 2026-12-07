<?php

namespace Tests\Feature;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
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
}
