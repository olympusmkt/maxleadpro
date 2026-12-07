<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InsaneTrackerClient
{
    protected string $trackerUrl;
    protected ?string $publicKey;

    public function __construct()
    {
        $this->trackerUrl = rtrim(config('services.insane_tracker.url', env('INSANE_TRACKER_URL', 'http://127.0.0.1:8000')), '/');
        $this->publicKey = config('services.insane_tracker.public_key', env('INSANE_TRACKER_PUBLIC_KEY', 'it_pub_insanemarketing_live'));
    }

    /**
     * Dispatch event from Kanban or Lead state change to Insane Tracker SST.
     *
     * @param Lead $lead
     * @param string $eventName ('contact', 'generate_lead', 'begin_checkout', 'purchase')
     * @param array $extraCustomData
     * @return array
     */
    public function dispatchLeadEvent(Lead $lead, string $eventName, array $extraCustomData = []): array
    {
        if (empty($this->publicKey)) {
            Log::warning('InsaneTrackerClient: INSANE_TRACKER_PUBLIC_KEY not set.');
            return [
                'success' => false,
                'status' => 'skipped',
                'message' => 'Public key not configured',
            ];
        }

        // 1. Format Phone Number (E.164 without plus or 55 prefix)
        $cleanPhone = preg_replace('/\D/', '', (string) $lead->phone);
        if (strlen($cleanPhone) === 10 || strlen($cleanPhone) === 11) {
            $cleanPhone = '55' . $cleanPhone;
        }

        // 2. Format Names
        $nameParts = explode(' ', trim((string) $lead->name), 2);
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? '';

        // 3. Deterministic Event ID & Transaction ID
        $timestamp = time();
        $txId = "lead_{$lead->id}";
        if ($eventName === 'purchase') {
            $eventId = "purchase_{$txId}_{$timestamp}";
        } else {
            $eventId = "maxlead_{$lead->id}_{$eventName}_{$timestamp}";
        }

        // 4. Custom Data (including conversion value for proposals/purchases)
        $customData = array_merge([
            'lead_id' => $lead->id,
            'niche' => $lead->niche,
            'prospecting_status' => $lead->prospecting_status,
            'operator_id' => $lead->operator_id,
        ], $extraCustomData);

        if ($eventName === 'purchase' || $lead->prospecting_status === 'fechado') {
            $customData['value'] = (float) ($lead->ticket_value > 0 ? $lead->ticket_value : 1.00);
            $customData['currency'] = 'BRL';
            $customData['transaction_id'] = $txId;
        } elseif ($lead->ticket_value > 0) {
            $customData['estimated_budget'] = (float) $lead->ticket_value;
            $customData['currency'] = 'BRL';
        }

        // 5. Build Standard SST Payload
        $payload = [
            'public_key' => $this->publicKey,
            'event_name' => $eventName,
            'event_id' => $eventId,
            'transaction_id' => $txId,
            'source' => 'maxleadpro_crm',
            'user_data' => array_filter([
                'email' => $lead->email,
                'phone_number' => $cleanPhone ?: null,
                'first_name' => $firstName ?: null,
                'last_name' => $lastName ?: null,
                'country' => 'BR',
            ]),
            'custom_data' => $customData,
            'session_metadata' => array_filter([
                'fbp' => $lead->fbp,
                'fbc' => $lead->fbc,
                'gclid' => $lead->gclid,
                'fbclid' => $lead->fbclid,
                'event_source_url' => $lead->source_url ?: 'https://insanemarketing.online',
            ]),
            'utm_data' => array_filter([
                'utm_source' => $lead->utm_source,
                'utm_medium' => $lead->utm_medium,
                'utm_campaign' => $lead->utm_campaign,
                'utm_content' => $lead->utm_content,
                'utm_term' => $lead->utm_term,
            ]),
            'consent_state' => [
                'ad_storage' => 'granted',
                'ad_user_data' => 'granted',
                'ad_personalization' => 'granted',
            ],
        ];

        try {
            $response = Http::timeout(6)
                ->asJson()
                ->post("{$this->trackerUrl}/sst/collect", $payload);

            $status = $response->status();
            $body = $response->json() ?? ['status_code' => $status];

            if ($response->successful()) {
                $lead->sst_last_dispatched_at = now();
                $lead->saveQuietly();

                LeadActivity::create([
                    'lead_id' => $lead->id,
                    'description' => "SST: Evento '{$eventName}' despachado com sucesso para o Insane Tracker (Event ID: {$eventId}).",
                    'old_status' => $lead->prospecting_status,
                    'new_status' => $lead->prospecting_status,
                ]);

                return [
                    'success' => true,
                    'status' => 'success',
                    'event_id' => $eventId,
                    'response' => $body,
                ];
            }

            Log::error("InsaneTrackerClient HTTP {$status}: " . json_encode($body));
            return [
                'success' => false,
                'status' => 'failed',
                'error' => "HTTP {$status}",
                'response' => $body,
            ];
        } catch (\Throwable $e) {
            Log::error('InsaneTrackerClient Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'status' => 'error',
                'error' => $e->getMessage(),
            ];
        }
    }
}
