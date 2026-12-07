<?php

namespace Tests\Feature;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Ai\AiClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiStudioPageTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        $tenant = Tenant::create(['name' => 'Agência Teste']);
        $user = User::factory()->create(['current_tenant_id' => $tenant->id]);
        $user->tenants()->attach($tenant->id, ['role' => 'admin']);

        return $user;
    }

    public function test_ai_studio_page_renders(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Emmanuele Santiago Advocacia',
            'niche' => 'Advocacia',
            'search_query' => 'advocacia',
            'place_id' => 'teste-1',
        ]);

        GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Teste'],
            'status' => 'published',
        ]);

        $response = $this->get('/admin/ai-studio');

        $response->assertOk();
        $response->assertSee('MaxLead AI Studio');
        $response->assertSee('Emmanuele Santiago Advocacia');
    }

    public function test_refresh_sector_images_updates_only_generic_images(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Cliente Advocacia',
            'niche' => 'Advocacia',
            'search_query' => 'advocacia',
            'place_id' => 'teste-2',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => [
                'HERO_IMAGE' => 'https://images.unsplash.com/photo-1497366216548-37526070297c',
                'ABOUT_IMAGE' => '/geradas/cliente-real/fotos/equipe.jpg',
                'SERVICES_IMAGE' => null,
                'GALLERY_IMAGES' => [],
            ],
            'status' => 'published',
        ]);

        $response = $this->post('/admin/page-generator/refresh-sector-images');

        $response->assertRedirect();
        $page->refresh();

        $this->assertStringStartsWith('/images/setores/advogado-', $page->copy_data['HERO_IMAGE']);
        $this->assertSame('/geradas/cliente-real/fotos/equipe.jpg', $page->copy_data['ABOUT_IMAGE']);
        $this->assertStringStartsWith('/images/setores/', $page->copy_data['SERVICES_IMAGE']);
        $this->assertSame('advogado', $page->copy_data['SECTOR_SLUG']);
    }

    public function test_ai_chat_without_key_returns_friendly_error(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Teste',
            'niche' => 'Advocacia',
            'search_query' => 'advocacia',
            'place_id' => 'teste-3',
        ]);
        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Antigo'],
            'status' => 'published',
        ]);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'page',
            'page_id' => $page->id,
            'prompt' => 'Deixe o hero mais persuasivo',
        ]);

        $response->assertStatus(422);
        $response->assertJsonPath('status', 'error');
    }

    public function test_chat_applies_copy_patch_with_mocked_provider(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Clínica Sorriso',
            'niche' => 'Odontologia',
            'search_query' => 'odontologia',
            'place_id' => 'teste-4',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => [
                'HERO_TITULO' => 'Título antigo',
                'HERO_PARAGRAFO' => 'Parágrafo antigo',
                'PRIMARY_COLOR' => '#0F766E',
                'PRIMARY_CONTRAST' => '#FFFFFF',
            ],
            'status' => 'published',
        ]);

        $fake = new class extends AiClient
        {
            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode([
                    'reply' => 'Hero atualizado para odontologia.',
                    'copy_patch' => [
                        'HERO_TITULO' => 'Seu sorriso cuidado por especialistas',
                        'HERO_PARAGRAFO' => 'Atendimento acolhedor com tecnologia atual.',
                    ],
                ], JSON_UNESCAPED_UNICODE);
            }
        };

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'page',
            'page_id' => $page->id,
            'prompt' => 'Ajuste o hero para odontologia',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('applied', true);
        $response->assertJsonPath('proposal.kind', 'copy');

        $page->refresh();
        $this->assertSame('Seu sorriso cuidado por especialistas', $page->copy_data['HERO_TITULO']);

        $conversationId = $response->json('conversation_id');
        $conversation = $this->getJson('/admin/ai-studio/conversation/'.$conversationId);
        $conversation->assertOk();
        $conversation->assertJsonPath('status', 'success');
        $this->assertCount(2, $conversation->json('conversation.messages'));
        $this->assertCount(1, $conversation->json('conversation.proposals'));
    }
}
