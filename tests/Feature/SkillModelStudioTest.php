<?php

namespace Tests\Feature;

use App\Models\CustomTemplate;
use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\Ai\SkillModelLibraryService;
use App\Services\TemplateGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillModelStudioTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        $tenant = Tenant::create(['name' => 'Agência Skill']);
        $user = User::factory()->create(['current_tenant_id' => $tenant->id]);
        $user->tenants()->attach($tenant->id, ['role' => 'admin']);

        return $user;
    }

    public function test_skill_models_are_registered_in_the_template_catalog(): void
    {
        $catalog = app(SkillModelLibraryService::class)->catalog();

        $this->assertArrayHasKey('skill-lp-editorial', $catalog);
        $this->assertTrue($catalog['skill-lp-editorial']['skill_model']);
        $this->assertSame('lp-por-setor', $catalog['skill-lp-editorial']['skill']);

        $templates = TemplateGeneratorService::getAvailableTemplates();
        $this->assertArrayHasKey('skill-lp-editorial', $templates);
        $this->assertSame('lp-por-setor', $templates['skill-lp-editorial']['skill']);
        $this->assertNotEmpty(app(SkillModelLibraryService::class)->allBySkill());
    }

    public function test_skill_model_mockup_renders_with_its_skin(): void
    {
        $this->actingAs($this->adminUser());

        $this->get('/admin/page-generator/mockup/skill-lp-clinic')
            ->assertOk()
            ->assertSee('skill-model')
            ->assertSee('skill-model-skin');
    }

    public function test_generated_page_renders_a_skill_model(): void
    {
        $this->actingAs($this->adminUser());

        $lead = Lead::create([
            'name' => 'Cliente Skill LP',
            'niche' => 'Odontologia',
            'search_query' => 'odontologia',
            'place_id' => 'skill-page-'.uniqid(),
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'skill-lp-clinic',
            'copy_data' => ['HERO_TITULO' => 'Sorriso saudável'],
            'status' => 'published',
        ]);

        $this->get('/admin/page-generator/preview/'.$page->id)
            ->assertOk()
            ->assertSee('skill-model')
            ->assertSee('skill-model-skin');
    }

    public function test_admin_can_generate_a_reusable_model_from_a_skill(): void
    {
        $this->actingAs($this->adminUser());

        $response = $this->postJson('/admin/ai-studio/skills/model', [
            'source' => 'skill-lp-editorial',
            'name' => 'Modelo Teste da Skill',
            'skill' => 'lp-por-setor',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');

        $slug = $response->json('template.slug');
        $this->assertNotEmpty($slug);
        $this->assertDatabaseHas('custom_templates', [
            'slug' => $slug,
            'skill_id' => 'lp-por-setor',
        ]);
        $this->assertFileExists(storage_path('app/templates/'.$slug.'.blade.php'));

        $template = CustomTemplate::where('slug', $slug)->first();
        $path = storage_path('app/templates/'.$slug.'.blade.php');
        if (is_file($path)) {
            unlink($path);
        }
        $template?->delete();
    }

    public function test_chat_can_duplicate_the_current_model_automatically(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Cliente Chat Modelo',
            'niche' => 'Consultoria',
            'search_query' => 'consultoria',
            'place_id' => 'chat-modelo-'.uniqid(),
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Teste'],
            'status' => 'published',
        ]);

        $fake = new class extends AiClient
        {
            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode([
                    'reply' => 'Dupliquei o modelo atual e criei um novo template.',
                    'template_action' => [
                        'action' => 'duplicate',
                        'name' => 'Modelo Chat Automático',
                        'skill' => 'lp-por-setor',
                        'use_on_page' => true,
                    ],
                ], JSON_UNESCAPED_UNICODE);
            }
        };

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'page',
            'page_id' => $page->id,
            'prompt' => 'Salve isto como um novo modelo reutilizável.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('saved_template.name', 'Modelo Chat Automático');

        $slug = $response->json('saved_template.slug');
        $this->assertNotEmpty($slug);
        $this->assertDatabaseHas('custom_templates', [
            'slug' => $slug,
            'skill_id' => 'lp-por-setor',
        ]);
        $this->assertSame($slug, $page->fresh()->template_name);

        $template = CustomTemplate::where('slug', $slug)->first();
        $path = storage_path('app/templates/'.$slug.'.blade.php');
        if (is_file($path)) {
            unlink($path);
        }
        $template?->delete();
    }
}
