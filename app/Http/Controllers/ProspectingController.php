<?php

namespace App\Http\Controllers;

use App\Helpers\SpintaxHelper;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\MessageTemplate;
use App\Services\InsaneTrackerClient;
use App\Services\LeadIntelligenceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProspectingController extends Controller
{
    /**
     * Display the prospecting Kanban board with intelligence ranking and generated page badges.
     */
    public function index(Request $request)
    {
        $leads = Lead::with('generatedPages')
            ->orderByDesc('profile_score')
            ->orderByDesc('aqc')
            ->get();

        $board = [
            'sem_contato' => $leads->where('prospecting_status', 'sem_contato'),
            'contato_inicial' => $leads->where('prospecting_status', 'contato_inicial'),
            'respondeu' => $leads->where('prospecting_status', 'respondeu'),
            'processando' => $leads->where('prospecting_status', 'processando'),
            'interesse' => $leads->where('prospecting_status', 'interesse'),
            'proposta_enviada' => $leads->where('prospecting_status', 'proposta_enviada'),
            'fechado' => $leads->where('prospecting_status', 'fechado'),
        ];

        $stats = [
            'total' => $leads->count(),
            'closed' => $leads->where('prospecting_status', 'fechado')->count(),
            'active' => $leads->whereNotIn('prospecting_status', ['sem_contato', 'fechado'])->count(),
            'with_pages' => $leads->filter(fn ($l) => $l->generatedPages->isNotEmpty())->count(),
        ];

        $allNiches = Lead::select('niche')->whereNotNull('niche')->where('niche', '!=', '')->groupBy('niche')->pluck('niche');
        $allDDDs = Lead::select('ddd')->whereNotNull('ddd')->where('ddd', '!=', '')->groupBy('ddd')->orderBy('ddd', 'asc')->pluck('ddd');
        $awarenessMeta = LeadIntelligenceService::AWARENESS_META;

        return view('admin.prospecting', compact('board', 'stats', 'allNiches', 'allDDDs', 'awarenessMeta'));
    }

    /**
     * AJAX endpoint to update lead status and recalculate intelligence.
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'status' => 'required|in:sem_contato,contato_inicial,respondeu,processando,interesse,proposta_enviada,fechado',
        ]);

        $lead = Lead::findOrFail($request->input('lead_id'));
        $oldStatus = $lead->prospecting_status;
        $newStatus = $request->input('status');

        $lead->prospecting_status = $newStatus;
        if ($oldStatus === 'sem_contato' && $newStatus !== 'sem_contato') {
            $lead->whatsapp_last_contact_at = Carbon::now();
        }
        $lead->save();

        // Refresh awareness & score dynamically
        $eval = app(LeadIntelligenceService::class)->evaluate($lead->toArray(), $lead->generatedPages()->count());
        $lead->fill($eval)->save();

        LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => "Status alterado de '" . $this->getStatusLabel($oldStatus) . "' para '" . $this->getStatusLabel($newStatus) . "'",
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);

        $sstEvent = match ($newStatus) {
            'contato_inicial' => 'contact',
            'interesse' => 'generate_lead',
            'proposta_enviada' => 'begin_checkout',
            'fechado' => 'purchase',
            default => null,
        };

        if ($sstEvent) {
            try {
                app(InsaneTrackerClient::class)->dispatchLeadEvent($lead, $sstEvent);
            } catch (\Throwable $e) {
                Log::warning('SST Kanban Dispatch Error: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => "'{$lead->name}' movido para " . $this->getStatusLabel($newStatus),
            'lead' => $lead,
        ]);
    }

    public function logContact(Request $request)
    {
        $request->validate(['lead_id' => 'required|exists:leads,id']);
        $lead = Lead::findOrFail($request->input('lead_id'));
        $this->logContactInternal($lead);

        return response()->json([
            'status' => 'success',
            'prospecting_status' => $lead->prospecting_status,
            'whatsapp_last_contact_at' => $lead->whatsapp_last_contact_at->format('d/m/Y H:i'),
        ]);
    }

    private function logContactInternal(Lead $lead): void
    {
        $oldStatus = $lead->prospecting_status;
        if ($lead->prospecting_status === 'sem_contato') {
            $lead->prospecting_status = 'contato_inicial';
        }
        $lead->whatsapp_last_contact_at = Carbon::now();
        $lead->save();

        $eval = app(LeadIntelligenceService::class)->evaluate($lead->toArray(), $lead->generatedPages()->count());
        $lead->fill($eval)->save();

        LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => "Contato via WhatsApp iniciado. Status: '" . $this->getStatusLabel($lead->prospecting_status) . "'",
            'old_status' => $oldStatus,
            'new_status' => $lead->prospecting_status,
        ]);

        try {
            app(InsaneTrackerClient::class)->dispatchLeadEvent($lead, 'contact');
        } catch (\Throwable $e) {
            Log::warning('SST WhatsApp Dispatch Error: ' . $e->getMessage());
        }
    }

    /**
     * Generate dynamic WhatsApp link with [nome], [nicho], [link_pagina], and Spintax.
     */
    public function getWhatsAppLink(Lead $lead)
    {
        $scenario = 'default';
        if (empty($lead->website) && empty($lead->email)) {
            $scenario = 'no_website_no_email';
        } elseif (empty($lead->website)) {
            $scenario = 'no_website';
        } elseif ($lead->website_type === 'generic') {
            $scenario = 'generic_website';
        } elseif (empty($lead->email)) {
            $scenario = 'no_email';
        } elseif ($lead->aqc >= 80) {
            $scenario = 'complete_profile';
        }

        $template = MessageTemplate::where('scenario', $scenario)
            ->where('is_active', true)
            ->orderBy('usage_count', 'asc')
            ->first();

        if (!$template) {
            $template = MessageTemplate::where('scenario', 'default')
                ->where('is_active', true)
                ->orderBy('usage_count', 'asc')
                ->first();
        }

        if ($template) {
            $message = $template->content;
            $template->increment('usage_count');
        } else {
            $message = 'Olá [nome], tudo bem? Analisei o perfil da sua empresa em [nicho] e preparei uma proposta visual exclusiva para vocês. Posso te enviar?';
        }

        $latestPage = $lead->generatedPages()->latest()->first();
        $pageLink = $latestPage ? route('admin.page-generator.preview', $latestPage->id) : '';

        $message = str_replace('[nome]', $lead->name, $message);
        $message = str_replace('[nicho]', $lead->niche ?: 'seu segmento', $message);
        $message = str_replace('[link_pagina]', $pageLink, $message);
        $message = SpintaxHelper::process($message);

        if ($pageLink !== '' && !str_contains($message, $pageLink)) {
            $message .= "\n\nVeja a prévia que preparamos: {$pageLink}";
        }

        $this->logContactInternal($lead);

        $cleanPhone = preg_replace('/\D/', '', (string) $lead->phone);
        if (strlen($cleanPhone) === 10 || strlen($cleanPhone) === 11) {
            $cleanPhone = '55' . $cleanPhone;
        }

        $waUrl = 'https://api.whatsapp.com/send?phone=' . $cleanPhone . '&text=' . urlencode($message);

        return response()->json([
            'status' => 'success',
            'url' => $waUrl,
            'prospecting_status' => $lead->prospecting_status,
            'whatsapp_last_contact_at' => $lead->whatsapp_last_contact_at->format('d/m/Y H:i'),
        ]);
    }

    private function getStatusLabel(string $status): string
    {
        return [
            'sem_contato' => 'Sem Contato',
            'contato_inicial' => 'Contato Inicial',
            'respondeu' => 'Respondeu',
            'processando' => 'Processando',
            'interesse' => 'Interesse',
            'proposta_enviada' => 'Proposta Enviada',
            'fechado' => 'Fechado',
        ][$status] ?? $status;
    }

    public function history()
    {
        $activities = LeadActivity::with('lead')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('admin.prospecting-history', compact('activities'));
    }
}
