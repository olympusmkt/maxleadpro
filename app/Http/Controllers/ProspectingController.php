<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProspectingController extends Controller
{
    /**
     * Display the prospecting board (Kanban style).
     */
    public function index(Request $request)
    {
        $leads = Lead::all();

        // Group leads by status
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
            'active' => $leads->where('prospecting_status', '!=', 'sem_contato')
                             ->where('prospecting_status', '!=', 'fechado')
                             ->count(),
        ];

        $allNiches = Lead::select('niche')->whereNotNull('niche')->groupBy('niche')->pluck('niche');
        $allDDDs = Lead::select('ddd')->whereNotNull('ddd')->groupBy('ddd')->orderBy('ddd', 'asc')->pluck('ddd');

        return view('admin.prospecting', compact('board', 'stats', 'allNiches', 'allDDDs'));
    }

    /**
     * AJAX endpoint to update lead status.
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

        // If shifting from "sem_contato" to something else, register last contact
        if ($oldStatus === 'sem_contato' && $newStatus !== 'sem_contato') {
            $lead->whatsapp_last_contact_at = Carbon::now();
        }

        $lead->save();

        // Create log entry
        \App\Models\LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => "Status alterado de '" . $this->getStatusLabel($oldStatus) . "' para '" . $this->getStatusLabel($newStatus) . "'",
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Status do lead '{$lead->name}' atualizado para " . $this->getStatusLabel($newStatus),
            'lead' => $lead,
        ]);
    }

    /**
     * Log a WhatsApp contact click event.
     */
    public function logContact(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
        ]);

        $lead = Lead::findOrFail($request->input('lead_id'));
        $oldStatus = $lead->prospecting_status;
        
        // Auto transition to initial contact on click
        if ($lead->prospecting_status === 'sem_contato') {
            $lead->prospecting_status = 'contato_inicial';
        }
        
        $lead->whatsapp_last_contact_at = Carbon::now();
        $lead->save();

        // Create log entry
        \App\Models\LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => "Contato via WhatsApp iniciado. Status: '" . $this->getStatusLabel($lead->prospecting_status) . "'",
            'old_status' => $oldStatus,
            'new_status' => $lead->prospecting_status,
        ]);

        return response()->json([
            'status' => 'success',
            'prospecting_status' => $lead->prospecting_status,
            'whatsapp_last_contact_at' => $lead->whatsapp_last_contact_at->format('d/m/Y H:i'),
        ]);
    }

    /**
     * Map database status name to user-friendly Label.
     */

    private function logContactInternal(Lead $lead)
    {
        $oldStatus = $lead->prospecting_status;
        
        if ($lead->prospecting_status === 'sem_contato') {
            $lead->prospecting_status = 'contato_inicial';
        }
        
        $lead->whatsapp_last_contact_at = Carbon::now();
        $lead->save();

        \App\Models\LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => "Contato via WhatsApp iniciado. Status: '" . $this->getStatusLabel($lead->prospecting_status) . "'",
            'old_status' => $oldStatus,
            'new_status' => $lead->prospecting_status,
        ]);
    }

    /**
     * Generate dynamic WhatsApp Link and log contact.
     */
    public function getWhatsAppLink(Lead $lead)
    {
        // 1. Determine scenario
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

        // 2. Fetch the least used active template for this scenario
        $template = \App\Models\MessageTemplate::where('scenario', $scenario)
                        ->where('is_active', true)
                        ->orderBy('usage_count', 'asc')
                        ->first();

        // Fallback to default if no template found for the specific scenario
        if (!$template) {
            $template = \App\Models\MessageTemplate::where('scenario', 'default')
                            ->where('is_active', true)
                            ->orderBy('usage_count', 'asc')
                            ->first();
        }

        if ($template) {
            $message = $template->content;
            $template->increment('usage_count');
        } else {
            // Hardcoded fallback
            $message = "Olá [nome], tudo bem? Notei que o perfil da sua empresa está muito bem posicionado no Google, mas percebi algumas oportunidades de otimização digital. Podemos conversar?";
        }

        // 3. Replace variables and process Spintax
        $message = str_replace('[nome]', $lead->name, $message);
        $message = str_replace('[nicho]', $lead->niche, $message);
        $message = \App\Helpers\SpintaxHelper::process($message);

        // 4. Log contact
        $this->logContactInternal($lead);

        // 5. Generate URL
        $cleanPhone = preg_replace('/\D/', '', $lead->phone);
        if (strlen($cleanPhone) === 10 || strlen($cleanPhone) === 11) {
            $cleanPhone = '55' . $cleanPhone;
        }

        $waUrl = "https://api.whatsapp.com/send?phone=" . $cleanPhone . "&text=" . urlencode($message);

        return response()->json([
            'status' => 'success',
            'url' => $waUrl,
            'prospecting_status' => $lead->prospecting_status,
            'whatsapp_last_contact_at' => $lead->whatsapp_last_contact_at->format('d/m/Y H:i'),
        ]);
    }

    /**
     * Map database status name to user-friendly Label.
     */
    private function getStatusLabel(string $status): string
    {
        $labels = [
            'sem_contato' => 'Sem Contato',
            'contato_inicial' => 'Contato Inicial',
            'respondeu' => 'Respondeu',
            'processando' => 'Processando',
            'interesse' => 'Interesse',
            'proposta_enviada' => 'Proposta Enviada',
            'fechado' => 'Fechado',
        ];

        return $labels[$status] ?? $status;
    }

    /**
     * Display global history log.
     */
    public function history()
    {
        $activities = \App\Models\LeadActivity::with('lead')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('admin.prospecting-history', compact('activities'));
    }
}
