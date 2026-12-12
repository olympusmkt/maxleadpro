<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InsaneTrackerIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create default tenant
        Tenant::create([
            'id' => 1,
            'name' => 'Default Tenant',
            'slug' => 'default',
        ]);
        config([
            'services.webhook.secret' => 'test_webhook_secret_token',
            'services.webhook.tenant_id' => 1,
            'services.insane_tracker.url' => 'http://127.0.0.1:8000',
            'services.insane_tracker.public_key' => 'test_pub_key',
        ]);
    }

    public function test_webhook_ingests_lead_with_attribution(): void
    {
        $payload = [
            'name' => 'Carlos Eduardo Silva',
            'phone' => '34998785325',
            'email' => 'carlos@silvaempresa.com.br',
            'niche' => 'Marketing & Software',
            'fbp' => 'fb.1.1788775000.999888777',
            'fbc' => 'fb.1.1788775000.IwARtest',
            'gclid' => 'gclid_test_123',
            'fbclid' => 'fbclid_test_456',
            'utm_source' => 'meta_ads',
            'utm_medium' => 'cpc',
            'utm_campaign' => 'black_friday_2026',
            'webhook_token' => 'test_webhook_secret_token',
        ];

        $response = $this->postJson('/api/leads/webhook', $payload);

        $response->assertStatus(201);
        $response->assertJsonPath('success', true);

        $this->assertDatabaseHas('leads', [
            'name' => 'Carlos Eduardo Silva',
            'email' => 'carlos@silvaempresa.com.br',
            'fbp' => 'fb.1.1788775000.999888777',
            'gclid' => 'gclid_test_123',
            'utm_source' => 'meta_ads',
            'utm_campaign' => 'black_friday_2026',
            'prospecting_status' => 'sem_contato',
        ]);
    }

    public function test_kanban_status_update_dispatches_to_insane_tracker(): void
    {
        Http::fake([
            'http://127.0.0.1:8000/sst/collect*' => Http::response(['success' => true, 'event_id' => 'evt_123'], 200),
        ]);

        $user = User::factory()->create(['current_tenant_id' => 1]);

        $lead = Lead::create([
            'tenant_id' => 1,
            'search_query' => 'Inbound',
            'place_id' => 'lead_test_123',
            'name' => 'Mariana Costa',
            'email' => 'mariana@costa.com.br',
            'phone' => '34991112233',
            'prospecting_status' => 'proposta_enviada',
            'ticket_value' => 4500.00,
            'fbp' => 'fb.1.test',
            'gclid' => 'gclid.test',
        ]);

        $response = $this->actingAs($user)->postJson(route('admin.prospecting.update-status'), [
            'lead_id' => $lead->id,
            'status' => 'fechado',
        ]);

        $response->assertStatus(200);

        Http::assertSent(function ($request) {
            $data = $request->data();
            return $data['event_name'] === 'purchase'
                && $data['user_data']['email'] === 'mariana@costa.com.br'
                && $data['custom_data']['value'] == 4500.00
                && $data['session_metadata']['gclid'] === 'gclid.test';
        });
    }
}
