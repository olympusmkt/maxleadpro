<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadWebhookController extends Controller
{
    /**
     * Ingest lead from Inbound Landing Page (insanemarketing.online) with Full Tracking Attribution.
     */
    public function ingest(Request $request): JsonResponse
    {
        // 1. Security Authentication Token
        $token = (string) ($request->header('X-Webhook-Token') ?? $request->input('webhook_token', ''));
        $expectedToken = (string) config('services.webhook.secret', '');

        if ($expectedToken === '') {
            return response()->json([
                'success' => false,
                'error' => 'Webhook secret not configured.',
            ], 503);
        }

        if ($token === '' || ! hash_equals($expectedToken, $token)) {
            return response()->json([
                'success' => false,
                'error' => 'Unauthorized webhook token.',
            ], 401);
        }

        // 2. Validation
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:150',
            'niche' => 'nullable|string|max:100',
            'website' => 'nullable|string|max:200',
            'fbp' => 'nullable|string|max:100',
            'fbc' => 'nullable|string|max:150',
            'gclid' => 'nullable|string|max:150',
            'fbclid' => 'nullable|string|max:150',
            'utm_source' => 'nullable|string|max:100',
            'utm_medium' => 'nullable|string|max:100',
            'utm_campaign' => 'nullable|string|max:150',
            'utm_content' => 'nullable|string|max:150',
            'utm_term' => 'nullable|string|max:150',
            'source_url' => 'nullable|string|max:500',
            'event_id' => 'nullable|string|max:100',
        ]);

        // 3. Clean and normalize phone & DDD
        $cleanPhone = preg_replace('/\D/', '', $validated['phone']);
        if (str_starts_with($cleanPhone, '55') && strlen($cleanPhone) >= 12) {
            $national = substr($cleanPhone, 2);
        } else {
            $national = $cleanPhone;
        }

        $ddd = strlen($national) >= 10 ? substr($national, 0, 2) : '34';

        // 4. Deduplication or Creation (isolado estritamente ao tenant do webhook)
        $targetTenantId = max(1, (int) config('services.webhook.tenant_id', 1));
        $lead = Lead::withoutGlobalScopes()
            ->where('tenant_id', $targetTenantId)
            ->where(function ($q) use ($cleanPhone, $validated) {
                $q->where('phone', 'like', "%{$cleanPhone}%");
                if (! empty($validated['email'])) {
                    $q->orWhere('email', $validated['email']);
                }
            })->first();

        $utmSource = $validated['utm_source'] ?? 'direto';
        $utmCampaign = $validated['utm_campaign'] ?? 'organico';

        if ($lead) {
            // Update tracking attribution and refresh data
            $lead->update([
                'fbp' => $validated['fbp'] ?? $lead->fbp,
                'fbc' => $validated['fbc'] ?? $lead->fbc,
                'gclid' => $validated['gclid'] ?? $lead->gclid,
                'fbclid' => $validated['fbclid'] ?? $lead->fbclid,
                'utm_source' => $validated['utm_source'] ?? $lead->utm_source,
                'utm_medium' => $validated['utm_medium'] ?? $lead->utm_medium,
                'utm_campaign' => $validated['utm_campaign'] ?? $lead->utm_campaign,
                'utm_content' => $validated['utm_content'] ?? $lead->utm_content,
                'utm_term' => $validated['utm_term'] ?? $lead->utm_term,
                'source_url' => $validated['source_url'] ?? $lead->source_url,
                'tracking_event_id' => $validated['event_id'] ?? $lead->tracking_event_id,
            ]);

            LeadActivity::create([
                'lead_id' => $lead->id,
                'description' => "Retorno Inbound: Lead preencheu modal novamente (Origem: {$utmSource} | Campanha: {$utmCampaign}).",
                'old_status' => $lead->prospecting_status,
                'new_status' => $lead->prospecting_status,
            ]);
        } else {
            $lead = Lead::create([
                'tenant_id' => $targetTenantId,
                'search_query' => 'Inbound insanemarketing.online',
                'place_id' => 'inbound_' . time() . '_' . mt_rand(1000, 9999),
                'name' => trim($validated['name']),
                'email' => $validated['email'] ?? null,
                'phone' => $cleanPhone,
                'ddd' => $ddd,
                'website' => $validated['website'] ?? null,
                'niche' => $validated['niche'] ?? 'Marketing Digital & CRM',
                'prospecting_status' => 'sem_contato',
                'ticket_value' => 0.00,
                'contract_status' => 'sem_contrato',
                'fbp' => $validated['fbp'] ?? null,
                'fbc' => $validated['fbc'] ?? null,
                'gclid' => $validated['gclid'] ?? null,
                'fbclid' => $validated['fbclid'] ?? null,
                'utm_source' => $validated['utm_source'] ?? null,
                'utm_medium' => $validated['utm_medium'] ?? null,
                'utm_campaign' => $validated['utm_campaign'] ?? null,
                'utm_content' => $validated['utm_content'] ?? null,
                'utm_term' => $validated['utm_term'] ?? null,
                'source_url' => $validated['source_url'] ?? null,
                'tracking_event_id' => $validated['event_id'] ?? null,
            ]);

            LeadActivity::create([
                'lead_id' => $lead->id,
                'description' => "Novo Lead Inbound capturado via insanemarketing.online (Origem: {$utmSource} | Campanha: {$utmCampaign}).",
                'old_status' => 'novo',
                'new_status' => 'sem_contato',
            ]);
        }

        return response()->json([
            'success' => true,
            'lead_id' => $lead->id,
            'status' => $lead->prospecting_status,
            'message' => "Lead '{$lead->name}' cadastrado no Kanban com sucesso!",
            'attribution' => [
                'has_fbp' => ! empty($lead->fbp),
                'has_fbc' => ! empty($lead->fbc),
                'has_gclid' => ! empty($lead->gclid),
                'utm_source' => $lead->utm_source,
                'utm_campaign' => $lead->utm_campaign,
            ],
        ], 201);
    }
}
