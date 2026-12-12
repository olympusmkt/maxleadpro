<?php

namespace Tests\Feature;

use App\Models\AiConversation;
use App\Models\AiEditProposal;
use App\Models\AiMediaJob;
use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\MediaAsset;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\Ai\MediaGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AiStudioMediaTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        $tenant = Tenant::create(['name' => 'AgÃªncia MÃ­dia']);
        $user = User::factory()->create(['current_tenant_id' => $tenant->id]);
        $user->tenants()->attach($tenant->id, ['role' => 'admin']);

        return $user;
    }

    protected function pageWithLead(array $lead = [], array $copy = []): GeneratedPage
    {
        $leadModel = Lead::create(array_merge([
            'name' => 'ClÃ­nica Sorriso',
            'niche' => 'Odontologia',
            'search_query' => 'odontologia',
            'place_id' => 'midia-'.uniqid(),
        ], $lead));

        return GeneratedPage::create([
            'lead_id' => $leadModel->id,
            'template_name' => 'template-base',
            'copy_data' => array_merge([
                'HERO_TITULO' => 'TÃ­tulo antigo',
                'HERO_PARAGRAFO' => 'ParÃ¡grafo antigo',
                'SERVICO_CARD_1_TITULO' => 'AvaliaÃ§Ã£o',
                'SERVICO_CARD_1_TEXTO' => 'Consulta inicial.',
                'PRIMARY_COLOR' => '#0F766E',
            ], $copy),
            'status' => 'published',
        ]);
    }

    public function test_gap_report_lists_missing_sniffer_data(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead();

        $response = $this->getJson('/admin/ai-studio/gaps/'.$page->id);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $this->assertGreaterThan(0, count($response->json('gaps.missing')));
        $keys = collect($response->json('gaps.missing'))->pluck('key');
        $this->assertTrue($keys->contains('lead.phone'));
        $this->assertTrue($keys->contains('lead.email'));
        $this->assertNotEmpty($response->json('prompt'));
    }

    public function test_operator_can_fill_gaps_and_copy_is_kept_in_sync(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead();

        $response = $this->postJson('/admin/ai-studio/gaps/'.$page->id, [
            'answers' => [
                'lead.phone' => '(11) 98888-7777',
                'lead.email' => 'contato@clinica.com.br',
                'lead.address' => 'Av. Paulista, 1500 - Bela Vista, SÃ£o Paulo/SP',
                'copy.SOBRE_PARAGRAFO' => 'Atendimento com tecnologia e acolhimento.',
            ],
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');

        $lead = $page->lead->fresh();
        $this->assertSame('(11) 98888-7777', $lead->phone);
        $this->assertSame('contato@clinica.com.br', $lead->email);

        $copy = $page->fresh()->copy_data;
        $this->assertSame('(11) 98888-7777', $copy['TELEFONE']);
        $this->assertSame('contato@clinica.com.br', $copy['EMAIL']);
        $this->assertSame('https://wa.me/11988887777', $copy['WHATSAPP_LINK']);
        $this->assertSame('Atendimento com tecnologia e acolhimento.', $copy['SOBRE_PARAGRAFO']);
    }

    public function test_chat_applies_lead_patch_and_creates_media_proposal(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead(['phone' => null, 'email' => null]);

        $fake = new class extends AiClient
        {
            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode([
                    'reply' => 'Anotei os dados e planejei uma imagem para o hero.',
                    'lead_patch' => ['phone' => '(11) 97777-6666', 'email' => 'oi@clinica.com.br'],
                    'media_plan' => [[
                        'kind' => 'image',
                        'target_key' => 'HERO_IMAGE',
                        'prompt' => 'Wide shot of a bright dental clinic, cinematic still, no text.',
                        'aspect' => '16:9',
                        'resolution' => '2K',
                        'label' => 'Hero da clÃ­nica',
                    ]],
                ], JSON_UNESCAPED_UNICODE);
            }
        };

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'page',
            'page_id' => $page->id,
            'prompt' => 'O telefone Ã© (11) 97777-6666, o e-mail Ã© oi@clinica.com.br e gere uma imagem para o hero.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonCount(2, 'proposals');

        $this->assertSame('lead', $response->json('proposals.0.kind'));
        $this->assertSame('applied', $response->json('proposals.0.status'));
        $this->assertSame('media', $response->json('proposals.1.kind'));
        $this->assertSame('pending', $response->json('proposals.1.status'));
        $this->assertCount(2, $response->json('proposals.1.media_items'));
        $this->assertSame('VIDEO_HERO', $response->json('proposals.1.media_items.1.target_key'));

        $this->assertSame('(11) 97777-6666', $page->lead->fresh()->phone);
        $this->assertSame('oi@clinica.com.br', $page->lead->fresh()->email);
    }

    public function test_admin_can_apply_a_media_proposal(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead();

        config([
            'services.ai_media.provider' => 'openrouter',
            'services.ai_media.api_key' => 'or-test',
            'services.ai_media.base_url' => 'https://openrouter.ai/api/v1',
        ]);
        Storage::fake('public');

        $png = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=';
        Http::fake([
            'openrouter.ai/api/v1/images' => Http::response([
                'data' => [['b64_json' => $png, 'media_type' => 'image/png']],
                'usage' => ['cost' => 0.02],
            ], 200),
        ]);

        $conversation = AiConversation::create([
            'user_id' => $user->id,
            'generated_page_id' => $page->id,
            'mode' => 'page',
            'title' => 'Mídia',
        ]);

        $proposal = AiEditProposal::create([
            'conversation_id' => $conversation->id,
            'kind' => 'media',
            'status' => 'pending',
            'summary' => '1 mídia',
            'payload' => [
                'page_id' => $page->id,
                'items' => [[
                    'kind' => 'image',
                    'target_key' => 'HERO_IMAGE',
                    'prompt' => 'Wide shot of a clinic, no text.',
                    'aspect' => '16:9',
                    'resolution' => '2K',
                    'label' => 'Hero',
                ]],
                'jobs' => [],
            ],
            'diff' => 'Hero',
        ]);

        $response = $this->postJson('/admin/ai-studio/proposals/'.$proposal->id.'/apply');

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('proposal.status', 'applied');
        $response->assertJsonPath('media_jobs.0.status', 'completed');
        $this->assertSame(1, MediaAsset::count());

        $job = AiMediaJob::first();
        $this->assertNotNull($job);
        $this->assertSame('completed', $job->status);

        $attach = $this->postJson('/admin/ai-studio/media/'.$job->id.'/attach');
        $attach->assertOk();
        $attach->assertJsonPath('key', 'HERO_IMAGE');
        $this->assertSame($job->url, $page->fresh()->copy_data['HERO_IMAGE']);
    }

    public function test_image_generation_stores_media_asset(): void
    {
        config([
            'services.ai_media.provider' => 'openrouter',
            'services.ai_media.api_key' => 'or-test',
            'services.ai_media.base_url' => 'https://openrouter.ai/api/v1',
        ]);

        Storage::fake('public');

        $png = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=';
        Http::fake([
            'openrouter.ai/api/v1/images' => Http::response([
                'data' => [['b64_json' => $png, 'media_type' => 'image/png']],
                'usage' => ['cost' => 0.04],
            ], 200),
        ]);

        $job = AiMediaJob::create([
            'kind' => 'image',
            'status' => 'queued',
            'provider' => 'openrouter',
            'model' => 'google/gemini-3-pro-image',
            'prompt' => 'Wide shot of a clinic, no text.',
            'params' => ['aspect' => '16:9', 'resolution' => '2K'],
            'target_key' => 'HERO_IMAGE',
            'label' => 'Hero',
        ]);

        $service = app(MediaGenerationService::class);
        $this->assertTrue($service->isConfigured());

        $job = $service->run($job);

        $this->assertSame('completed', $job->status, (string) $job->error);
        $this->assertNotNull($job->result_media_id);
        $this->assertSame(0.04, $job->cost);

        $asset = MediaAsset::find($job->result_media_id);
        $this->assertNotNull($asset);
        $this->assertSame('ai-image', $asset->source);
        $this->assertStringStartsWith('/storage/images/ai/imagens/', $asset->url);
        Storage::disk('public')->assertExists($asset->path);
    }

    public function test_image_falls_back_to_flash_when_pro_exceeds_budget(): void
    {
        config([
            'services.ai_media.provider' => 'openrouter',
            'services.ai_media.api_key' => 'or-test',
            'services.ai_media.base_url' => 'https://openrouter.ai/api/v1',
        ]);
        Storage::fake('public');

        $png = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=';
        Http::fake([
            'openrouter.ai/api/v1/images' => Http::sequence()
                ->push([
                    'error' => [
                        'message' => "This request's maximum cost exceeds your available credits.",
                        'code' => 402,
                        'metadata' => ['reason' => 'weight_exceeds_budget'],
                    ],
                ], 402)
                ->push([
                    'data' => [['b64_json' => $png, 'media_type' => 'image/png']],
                    'usage' => ['cost' => 0.02],
                ], 200),
        ]);

        $job = AiMediaJob::create([
            'kind' => 'image',
            'status' => 'queued',
            'provider' => 'openrouter',
            'model' => 'google/gemini-3-pro-image',
            'prompt' => 'Wide shot, no text.',
            'params' => ['aspect' => '16:9', 'resolution' => '2K'],
            'target_key' => 'HERO_IMAGE',
            'label' => 'Hero',
        ]);

        $job = app(MediaGenerationService::class)->run($job);

        $this->assertSame('completed', $job->status, (string) $job->error);
        $this->assertSame(\App\Services\Ai\MediaProfileService::PROFILES['economy']['image_fallback'], $job->model);
        $this->assertSame('google/gemini-3-pro-image', $job->params['fallback_from'] ?? null);
    }

    public function test_failed_image_job_can_be_retried(): void
    {
        config([
            'services.ai_media.provider' => 'openrouter',
            'services.ai_media.api_key' => 'or-test',
            'services.ai_media.base_url' => 'https://openrouter.ai/api/v1',
        ]);
        Storage::fake('public');

        $png = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=';
        Http::fake([
            'openrouter.ai/api/v1/images' => Http::response([
                'data' => [['b64_json' => $png, 'media_type' => 'image/png']],
            ], 200),
        ]);

        $job = AiMediaJob::create([
            'kind' => 'image',
            'status' => 'failed',
            'provider' => 'openrouter',
            'model' => MediaGenerationService::FALLBACK_IMAGE_MODEL,
            'prompt' => 'Wide shot, no text.',
            'params' => ['aspect' => '16:9', 'resolution' => '2K'],
            'target_key' => 'HERO_IMAGE',
            'label' => 'Hero',
            'error' => 'OpenRouter 402: créditos',
        ]);

        $job = app(MediaGenerationService::class)->retry($job);

        $this->assertSame('completed', $job->status, (string) $job->error);
        $this->assertNotNull($job->result_media_id);
        $this->assertSame(1, MediaAsset::count());
    }

    public function test_media_kit_can_be_saved_and_reused_without_cost(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead([], [
            'HERO_IMAGE' => '/storage/test/hero.jpg',
            'ABOUT_IMAGE' => '/storage/test/about.jpg',
            'SERVICES_IMAGE' => '/storage/test/services.jpg',
            'MEDIA_HERO_FRAMES' => ['total' => 160, 'desktop' => '/storage/f_{n}.webp', 'mobile' => '/storage/m_{n}.webp', 'poster' => '/storage/poster.webp'],
            'MEDIA_SOURCE' => 'local',
        ]);

        $kit = app(\App\Services\Ai\MediaKitService::class)->saveFromPage($page, 'Kit Piscina Luxo', $user->id);
        $this->assertDatabaseHas('media_kits', ['sector_slug' => $kit->sector_slug, 'name' => 'Kit Piscina Luxo']);

        $newLead = Lead::create([
            'name' => 'Outra Clínica',
            'niche' => 'Odontologia',
            'search_query' => 'odontologia',
            'place_id' => 'kit-'.uniqid(),
        ]);
        $newPage = GeneratedPage::create([
            'lead_id' => $newLead->id,
            'template_name' => 'template-base',
            'copy_data' => [],
            'status' => 'published',
        ]);

        $changes = app(\App\Services\Ai\MediaKitService::class)->apply($kit, $newPage);

        $this->assertNotEmpty($changes);
        $copy = $newPage->fresh()->copy_data;
        $this->assertSame('/storage/test/hero.jpg', $copy['HERO_IMAGE']);
        $this->assertSame('/storage/test/hero.jpg', $copy['MEDIA_HERO_IMAGE']);
        $this->assertSame('kit', $copy['MEDIA_SOURCE']);
        $this->assertSame(0, $copy['MEDIA_COST_TOTAL']);
        $this->assertSame(160, $copy['MEDIA_HERO_FRAMES']['total']);
    }

    public function test_media_kit_preserves_real_client_team_photos(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead([], [
            'IMAGE_SOURCE' => 'client',
            'scraped_images' => ['/client/hero.jpg', '/client/team.jpg'],
            'HERO_IMAGE' => '/client/hero.jpg',
            'ABOUT_IMAGE' => '/client/team.jpg',
            'GALLERY_IMAGES' => ['/client/team.jpg'],
        ]);

        $kit = \App\Models\MediaKit::create([
            'slug' => 'kit-preserve-'.uniqid(),
            'sector_slug' => 'dentista',
            'style_key' => 'default',
            'name' => 'Kit Setor',
            'status' => 'approved',
            'slots' => [
                'HERO_IMAGE' => '/storage/kit/hero.jpg',
                'ABOUT_IMAGE' => '/storage/kit/about.jpg',
                'GALLERY_IMAGES' => ['/storage/kit/g1.jpg'],
            ],
            'approved_at' => now(),
        ]);

        app(\App\Services\Ai\MediaKitService::class)->apply($kit, $page);

        $copy = $page->fresh()->copy_data;
        $this->assertSame('/storage/kit/hero.jpg', $copy['HERO_IMAGE']);
        $this->assertSame('/client/team.jpg', $copy['ABOUT_IMAGE'], 'Foto real do time foi sobrescrita');
        $this->assertContains('/client/team.jpg', $copy['GALLERY_IMAGES']);
        $this->assertContains('/storage/kit/g1.jpg', $copy['GALLERY_IMAGES']);
    }

    public function test_cinematic_model_forces_complete_kit_plan_even_without_ai_media_plan(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead();

        $fake = new class extends AiClient
        {
            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode(['reply' => 'Plano preparado.'], JSON_UNESCAPED_UNICODE);
            }
        };

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'page',
            'page_id' => $page->id,
            'model_key' => 'template-cinematic',
            'prompt' => 'Gere o kit cinematográfico desta página: hero, sobre, serviços, CTA e vídeo de abertura.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('proposals.0.kind', 'media');
        $response->assertJsonCount(5, 'proposals.0.media_items');

        $targets = collect($response->json('proposals.0.media_items'))->pluck('target_key')->all();
        $this->assertEqualsCanonicalizing(
            ['HERO_IMAGE', 'ABOUT_IMAGE', 'SERVICES_IMAGE', 'CTA_IMAGE', 'VIDEO_HERO'],
            $targets
        );
    }

    public function test_cinematic_frame_hero_renders_when_frames_exist(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead([], [
            'HERO_TITULO' => 'Piscina aquecida o ano inteiro',
            'MEDIA_HERO_FRAMES' => [
                'total' => 160,
                'desktop' => '/storage/frames/desktop/f_{n}.webp',
                'mobile' => '/storage/frames/mobile/f_{n}.webp',
                'poster' => '/storage/frames/desktop/f_0001.webp',
            ],
            'MEDIA_HERO_POSTER' => '/storage/frames/desktop/f_0001.webp',
        ]);

        $this->get('/admin/page-generator/preview/'.$page->id)
            ->assertOk()
            ->assertSee('cine-hero')
            ->assertSee('Piscina aquecida o ano inteiro');
    }

    public function test_video_model_choice_changes_the_estimate_and_job_model(): void
    {
        $profiles = app(\App\Services\Ai\MediaProfileService::class);

        $items = [
            ['kind' => 'image', 'target_key' => 'HERO_IMAGE', 'prompt' => 'x', 'aspect' => '16:9', 'resolution' => '2K'],
            ['kind' => 'video', 'target_key' => 'VIDEO_HERO', 'prompt' => 'y', 'aspect' => '16:9'],
        ];

        $local = $profiles->estimate($items, 'economy', 'local');
        $lite = $profiles->estimate($items, 'economy', 'veo-3.1-lite');
        $fast = $profiles->estimate($items, 'economy', 'veo-3.1-fast');

        $this->assertSame(0.0, (float) $local['lines'][1]['estimated_cost_usd']);
        $this->assertSame('local-kenburns', $local['lines'][1]['model']);
        $this->assertSame('google/veo-3.1-lite', $lite['lines'][1]['model']);
        $this->assertSame('google/veo-3.1-fast', $fast['lines'][1]['model']);
        $this->assertGreaterThan($local['total_brl'], $lite['total_brl']);
        $this->assertGreaterThan($lite['total_brl'], $fast['total_brl']);
        $this->assertSame('720p', $lite['lines'][1]['resolution']);

        $options = collect($profiles->videoOptions())->keyBy('key');
        $this->assertSame(0.0, (float) $options['local']['estimated_cost_brl']);
        $this->assertGreaterThan(0, $options['veo-3.1-lite']['estimated_cost_brl']);
        $this->assertGreaterThan($options['veo-3.1-lite']['estimated_cost_brl'], $options['veo-3.1']['estimated_cost_brl']);
    }

    public function test_chat_keeps_the_selected_video_model_in_the_media_proposal(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $page = $this->pageWithLead();

        $fake = new class extends AiClient
        {
            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode(['reply' => 'Kit preparado.'], JSON_UNESCAPED_UNICODE);
            }
        };

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'page',
            'page_id' => $page->id,
            'model_key' => 'template-cinematic',
            'video_key' => 'veo-3.1-lite',
            'prompt' => 'Gere o kit cinematográfico desta página: hero, sobre, serviços, CTA e vídeo de abertura.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('proposals.0.media_video_key', 'veo-3.1-lite');
        $response->assertJsonPath('conversation_id', AiConversation::first()->id);

        $conversation = AiConversation::first();
        $this->assertSame('veo-3.1-lite', $conversation->context['video_key']);

        $videoLine = collect($response->json('proposals.0.media_estimate.lines'))
            ->firstWhere('kind', 'video');
        $this->assertSame('google/veo-3.1-lite', $videoLine['model']);
    }

    public function test_video_job_starts_and_polling_downloads_the_mp4(): void
    {
        config([
            'services.ai_media.provider' => 'openrouter',
            'services.ai_media.api_key' => 'or-test',
            'services.ai_media.base_url' => 'https://openrouter.ai/api/v1',
        ]);

        Storage::fake('public');

        Http::fake([
            'openrouter.ai/api/v1/videos' => Http::response([
                'id' => 'vid_123',
                'status' => 'processing',
                'polling_url' => 'https://openrouter.ai/api/v1/videos/vid_123',
            ], 200),
            'openrouter.ai/api/v1/videos/vid_123' => Http::response([
                'status' => 'completed',
                'unsigned_urls' => ['https://cdn.example.com/video.mp4'],
                'usage' => ['cost' => 0.5],
            ], 200),
            'cdn.example.com/video.mp4' => Http::response('fake-mp4-bytes', 200, ['Content-Type' => 'video/mp4']),
        ]);

        $job = AiMediaJob::create([
            'kind' => 'video',
            'status' => 'queued',
            'provider' => 'openrouter',
            'model' => 'google/veo-3.1',
            'prompt' => 'Single continuous shot.',
            'params' => ['aspect' => '16:9', 'resolution' => '1080p', 'duration' => 8],
            'target_key' => 'VIDEO_HERO',
            'label' => 'Abertura',
        ]);

        $service = app(MediaGenerationService::class);
        $job = $service->run($job);

        $this->assertSame('processing', $job->status, (string) $job->error);
        $this->assertSame('vid_123', $job->remote_id);

        $job = $service->refresh($job);

        $this->assertSame('completed', $job->status);
        $asset = MediaAsset::find($job->result_media_id);
        $this->assertNotNull($asset);
        $this->assertSame('ai-video', $asset->source);
        Storage::disk('public')->assertExists($asset->path);
    }
}
