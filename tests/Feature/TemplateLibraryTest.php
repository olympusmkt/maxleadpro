<?php

namespace Tests\Feature;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\TemplateGeneratorService;
use App\Services\TemplateLibraryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateLibraryTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        $tenant = Tenant::create(['name' => 'Agência Modelos']);
        $user = User::factory()->create(['current_tenant_id' => $tenant->id]);
        $user->tenants()->attach($tenant->id, ['role' => 'admin']);

        return $user;
    }

    public function test_new_conversion_templates_are_registered_and_render(): void
    {
        $service = app(TemplateGeneratorService::class);
        $lead = new Lead(['name' => 'Cliente Teste', 'niche' => 'Odontologia']);

        $copy = $service->generateCopyData($lead, [
            'url' => '', 'h1' => [], 'h2' => [], 'h3' => [], 'paragraphs' => [], 'images' => [], 'colors' => [],
        ], 'template-pricing-pro');

        $this->assertSame('Essencial', $copy['PLANO_1_NOME'] ?? null);
        $this->assertArrayHasKey('PLANO_2_NOME', $copy);
        $this->assertNotEmpty($copy['PLANO_1_ITEM_1']);

        $slugs = ['template-pricing-pro', 'template-pricing-local', 'template-clinic-trust', 'template-restaurant-menu', 'template-lead-express'];

        foreach ($slugs as $slug) {
            $this->assertArrayHasKey($slug, TemplateGeneratorService::builtInTemplates());
            $data = $service->generateCopyData($lead, [
                'url' => '', 'h1' => [], 'h2' => [], 'h3' => [], 'paragraphs' => [], 'images' => [], 'colors' => [],
            ], $slug);

            $html = view('gerador-template.'.$slug, [
                'copyData' => $data,
                'copy' => $data,
                'lead' => $lead,
            ])->render();

            $this->assertGreaterThan(1500, strlen($html), "Template {$slug} renderizou vazio.");
            $this->assertStringContainsString('Cliente Teste', $html, "Template {$slug} sem marca.");
        }

        $schema = TemplateGeneratorService::getEditableSchema();
        $this->assertArrayHasKey('Planos & Preços', $schema);
        $this->assertArrayHasKey('PLANO_1_NOME', $schema['Planos & Preços']);
    }

    public function test_custom_variables_from_prompt_blade_are_mapped(): void
    {
        $library = app(TemplateLibraryService::class);

        $blade = <<<'BLADE'
<section>
    <h2>{{ $c['EXPERIENCIA_TITULO'] ?? 'Título padrão' }}</h2>
    <p>{{ $c['EXPERIENCIA_TEXTO'] ?? 'Texto padrão da experiência' }}</p>
    <img src="{{ $c['EXPERIENCIA_IMAGE'] ?? '/images/setores/generico-sobre.jpg' }}">
</section>
BLADE;

        $vars = $library->extractCustomVariables($blade);

        $this->assertArrayHasKey('EXPERIENCIA_TITULO', $vars);
        $this->assertSame('Título padrão', $vars['EXPERIENCIA_TITULO']['default']);
        $this->assertSame('text', $vars['EXPERIENCIA_TITULO']['type']);
        $this->assertSame('textarea', $vars['EXPERIENCIA_TEXTO']['type']);
        $this->assertSame('url', $vars['EXPERIENCIA_IMAGE']['type']);
    }

    public function test_library_page_lists_custom_templates_and_allows_duplicate(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Cliente Biblioteca',
            'niche' => 'Restaurante',
            'search_query' => 'restaurante',
            'place_id' => 'library-1',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-restaurant-menu',
            'copy_data' => [
                'TEMPLATE_NAME' => 'template-restaurant-menu',
                'NOME_EMPRESA' => 'Cliente Biblioteca',
                'NICHO_EMPRESA' => 'Restaurante',
                'HERO_TITULO' => 'Comida boa',
                'PLANO_1_NOME' => 'Essencial',
            ],
            'status' => 'published',
        ]);

        $library = app(TemplateLibraryService::class);
        $template = $library->saveFromPage($page, [
            'name' => 'Modelo Biblioteca Teste',
            'category' => 'Gastronomia',
            'include_copy' => 1,
            'use_on_page' => 1,
        ], $user);

        $blade = storage_path('app/'.$template->blade_path);

        try {
            $this->assertDatabaseHas('custom_templates', ['slug' => $template->slug]);

            $response = $this->get('/admin/templates');
            $response->assertOk();
            $response->assertSee('Biblioteca de Modelos');
            $response->assertSee('Personalizados');
            $response->assertSee('Modelo Biblioteca Teste');

            $duplicate = $library->duplicate($template, 'Modelo Biblioteca Duplicado', $user);
            $duplicateBlade = storage_path('app/'.$duplicate->blade_path);

            $this->assertDatabaseHas('custom_templates', ['slug' => $duplicate->slug]);
            $this->assertFileExists($duplicateBlade);

            if (is_file($duplicateBlade)) {
                unlink($duplicateBlade);
            }
        } finally {
            if (is_file($blade)) {
                unlink($blade);
            }
        }
    }
}
