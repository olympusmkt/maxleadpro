<?php

namespace Tests\Feature;

use App\Models\AiConversation;
use App\Models\AiEditProposal;
use App\Models\AiMessage;
use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\TemplateGeneratorService;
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
            'website' => 'https://antigo.exemplo.com.br',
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
        $response->assertSee('OpenRouter');
        $response->assertSee('Kit de mídia do setor');
        $response->assertSee('Chave da API DeepSeek');
        $response->assertSee('Chave da API OpenRouter');
        $response->assertSee('ffmpeg');
        $response->assertSee('Modelo do site');
        $response->assertSee('Premium Cinematográfico');
        $response->assertSee('Gere o kit cinematográfico desta página');
        $response->assertSee('Ver site antigo');
        $response->assertSee('antigo.exemplo.com.br');
        $response->assertSee('Vídeo da abertura');
        $response->assertSee('videoModelSelect');
        $response->assertSee('Veo 3.1 Lite');
        $response->assertSee('Ver modelos e custos');
        $response->assertSee('videoModal');
    }

    public function test_admin_can_apply_cinematic_template_to_page(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Piscina Teste',
            'niche' => 'Piscina',
            'search_query' => 'piscina',
            'place_id' => 'cinematic-'.uniqid(),
        ]);
        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Piscina aquecida'],
            'status' => 'published',
        ]);

        $response = $this->postJson('/admin/ai-studio/pages/'.$page->id.'/template', [
            'template' => 'template-cinematic',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $this->assertSame('template-cinematic', $page->fresh()->template_name);

        $this->get('/admin/page-generator/preview/'.$page->id)
            ->assertOk()
            ->assertSee('cine-canvas')
            ->assertSee('arte--direita')
            ->assertSee('passos')
            ->assertSee('Piscina aquecida')
            ->assertDontSee('hero-grid')
            ->assertDontSee('marquee-track');
    }

    public function test_cinematic_template_source_is_utf8_without_mojibake(): void
    {
        $blade = file_get_contents(resource_path('views/gerador-template/template-cinematic.blade.php'));

        $this->assertStringContainsString('Serviços', $blade);
        $this->assertStringContainsString('Diagnóstico', $blade);
        $this->assertStringNotContainsString('Ã§', $blade);
        $this->assertStringNotContainsString('Ã£', $blade);
        $this->assertStringNotContainsString('Ã³', $blade);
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

    public function test_admin_can_save_page_as_reusable_template(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Cliente Antigo Advocacia',
            'niche' => 'Advocacia',
            'phone' => '(11) 98888-7777',
            'email' => 'contato@antigo.com.br',
            'search_query' => 'advocacia',
            'place_id' => 'teste-5',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => [
                'TEMPLATE_NAME' => 'template-base',
                'NOME_EMPRESA' => 'Cliente Antigo Advocacia',
                'NICHO_EMPRESA' => 'Advocacia',
                'TELEFONE' => '(11) 98888-7777',
                'EMAIL' => 'contato@antigo.com.br',
                'HERO_TITULO' => 'Defesa jurídica de alto nível',
                'HERO_PARAGRAFO' => 'Atendimento próximo da Cliente Antigo Advocacia.',
                'SERVICO_CARD_1_TITULO' => 'Serviço aprovado',
                'SERVICO_CARD_1_TEXTO' => 'Texto aprovado no template.',
                'PRIMARY_COLOR' => '#1E3A5F',
                'PRIMARY_CONTRAST' => '#FFFFFF',
                'HERO_IMAGE' => '/images/setores/advogado-hero.jpg',
            ],
            'status' => 'published',
        ]);

        $response = $this->postJson('/admin/page-generator/'.$page->id.'/save-template', [
            'name' => 'Advocacia Editorial Aprovado',
            'category' => 'Autoridade & Serviços',
            'badge' => 'Aprovado',
            'description' => 'Layout aprovado para escritórios de advocacia.',
            'include_copy' => 1,
            'use_on_page' => 1,
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $slug = $response->json('template.slug');
        $blade = storage_path('app/templates/'.$slug.'.blade.php');

        try {
            $this->assertDatabaseHas('custom_templates', ['slug' => $slug]);
            $this->assertFileExists($blade);

            $catalog = TemplateGeneratorService::getAvailableTemplates();
            $this->assertArrayHasKey($slug, $catalog);
            $this->assertTrue($catalog[$slug]['custom']);

            $page->refresh();
            $this->assertSame($slug, $page->template_name);

            $newLead = Lead::create([
                'name' => 'Novo Cliente Advocacia',
                'niche' => 'Advocacia',
                'search_query' => 'advocacia',
                'place_id' => 'teste-6',
            ]);

            $copy = app(TemplateGeneratorService::class)->generateCopyData(
                $newLead,
                ['url' => '', 'h1' => [], 'h2' => [], 'h3' => [], 'paragraphs' => [], 'images' => [], 'colors' => []],
                $slug
            );

            $this->assertSame('Novo Cliente Advocacia', $copy['NOME_EMPRESA']);
            $this->assertSame('Serviço aprovado', $copy['SERVICO_CARD_1_TITULO']);
            $this->assertStringContainsString('Novo Cliente Advocacia', $copy['HERO_PARAGRAFO']);

            $this->get('/admin/page-generator/preview/'.$page->id)
                ->assertOk()
                ->assertSee('Serviço aprovado');
        } finally {
            if (is_file($blade)) {
                unlink($blade);
            }
        }
    }

    public function test_non_admin_cannot_save_template(): void
    {
        $tenant = Tenant::create(['name' => 'Agência Operador']);
        $user = User::factory()->create(['current_tenant_id' => $tenant->id]);
        $user->tenants()->attach($tenant->id, ['role' => 'operator']);
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Lead Teste',
            'niche' => 'Advocacia',
            'search_query' => 'advocacia',
            'place_id' => 'teste-7',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Teste'],
            'status' => 'published',
        ]);

        $response = $this->postJson('/admin/page-generator/'.$page->id.'/save-template', [
            'name' => 'Template do Operador',
        ]);

        $response->assertForbidden();
    }

    public function test_page_mode_can_propose_template_edit_together_with_copy(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Cliente Misto',
            'niche' => 'Consultoria',
            'search_query' => 'consultoria',
            'place_id' => 'teste-8',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => [
                'HERO_TITULO' => 'Antigo',
                'HERO_PARAGRAFO' => 'Antigo',
            ],
            'status' => 'published',
        ]);

        $fake = new class extends AiClient
        {
            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode([
                    'reply' => 'Alterei o texto e propus um ajuste de layout.',
                    'copy_patch' => ['HERO_TITULO' => 'Novo título'],
                    'file_ops' => [[
                        'path' => 'public/css/__ai_pending_test.css',
                        'action' => 'write',
                        'content' => "/* proposta de layout */\n",
                    ]],
                ], JSON_UNESCAPED_UNICODE);
            }
        };

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'page',
            'page_id' => $page->id,
            'prompt' => 'Mude o título e adicione um respiro no layout',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonCount(2, 'proposals');
        $this->assertSame('copy', $response->json('proposals.0.kind'));
        $this->assertSame('files', $response->json('proposals.1.kind'));
        $this->assertSame('applied', $response->json('proposals.0.status'));
        $this->assertSame('pending', $response->json('proposals.1.status'));
        $this->assertFalse(file_exists(base_path('public/css/__ai_pending_test.css')));

        $this->assertSame('Novo título', $page->fresh()->copy_data['HERO_TITULO']);
    }

    public function test_invalid_file_op_is_auto_corrected_with_section_anchor(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Restaurante Teste',
            'niche' => 'Restaurante',
            'search_query' => 'restaurante',
            'place_id' => 'teste-9',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Bom apetite'],
            'status' => 'published',
        ]);

        $fake = new class extends AiClient
        {
            public array $responses = [];

            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode(array_shift($this->responses), JSON_UNESCAPED_UNICODE);
            }
        };

        $template = 'resources/views/gerador-template/template-base.blade.php';

        $fake->responses = [
            [
                'reply' => 'Proposta inicial',
                'file_ops' => [[
                    'path' => $template,
                    'action' => 'replace',
                    'search' => 'TRECHO QUE NÃO EXISTE NO ARQUIVO',
                    'replace' => '<section>Nova seção</section>',
                ]],
            ],
            [
                'reply' => 'Corrigido',
                'file_ops' => [[
                    'path' => $template,
                    'action' => 'insert_before',
                    'search' => '<!-- AI-SECTION:diferenciais:start -->',
                    'replace' => "<section id=\"acompanhamento\">Acompanhe seu pedido</section>\n",
                ]],
            ],
        ];

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'app',
            'page_id' => $page->id,
            'prompt' => 'Adicione a seção de acompanhamento entre serviços e diferenciais',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('proposals.0.status', 'pending');
        $this->assertStringContainsString('Correção automática', $response->json('proposals.0.summary'));
        $this->assertStringContainsString('acompanhamento', $response->json('proposals.0.diff'));
    }

    public function test_failed_proposal_can_be_corrected_in_place(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Restaurante Correção',
            'niche' => 'Restaurante',
            'search_query' => 'restaurante',
            'place_id' => 'teste-10',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Teste'],
            'status' => 'published',
        ]);

        $conversation = AiConversation::create([
            'user_id' => $user->id,
            'generated_page_id' => $page->id,
            'mode' => 'app',
            'title' => 'Correção',
        ]);

        $message = AiMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => 'Adicione a seção de acompanhamento do pedido antes dos diferenciais.',
        ]);

        $template = 'resources/views/gerador-template/template-base.blade.php';
        $invalidOps = [[
            'path' => $template,
            'action' => 'replace',
            'search' => 'TRECHO INEXISTENTE',
            'replace' => '<section>Nova seção</section>',
        ]];

        $proposal = AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'message_id' => $message->id,
            'kind' => 'files',
            'status' => 'failed',
            'summary' => 'Edição falhou',
            'payload' => ['ops' => $invalidOps, 'preview' => []],
            'diff' => 'ERRO',
        ]);

        $fake = new class extends AiClient
        {
            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode([
                    'reply' => 'Corrigido',
                    'file_ops' => [[
                        'path' => 'resources/views/gerador-template/template-base.blade.php',
                        'action' => 'insert_before',
                        'search' => '<!-- AI-SECTION:diferenciais:start -->',
                        'replace' => "<section id=\"acompanhamento\">Acompanhe seu pedido</section>\n",
                    ]],
                ], JSON_UNESCAPED_UNICODE);
            }
        };

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/proposals/'.$proposal->id.'/correct');

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('proposal.status', 'pending');

        $proposal->refresh();
        $this->assertSame('pending', $proposal->status);
        $this->assertSame('insert_before', $proposal->payload['ops'][0]['action']);
        $this->assertTrue($proposal->payload['auto_corrected']);
        $this->assertStringContainsString('acompanhamento', $proposal->diff);
    }
}
