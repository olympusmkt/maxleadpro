<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FinancialController extends Controller
{
    /**
     * Display the financial dashboard.
     */
    public function index(Request $request)
    {
        $statusFilter = $request->input('contract_status');
        
        // We only care about prospects that progressed to Proposal or Closed for financial tracking, OR have an active contract.
        $leadsQuery = Lead::where(function($q) {
            $q->whereIn('prospecting_status', ['proposta_enviada', 'fechado'])
              ->orWhereIn('contract_status', ['ativo', 'cancelado', 'expirado']);
        });

        if (!empty($statusFilter)) {
            $leadsQuery->where('contract_status', $statusFilter);
        }

        $leads = $leadsQuery->orderBy('name', 'asc')->get();

        // Calculate metrics
        $mrr = Lead::where('contract_status', 'ativo')->sum('ticket_value');
        $averageTicket = Lead::where('ticket_value', '>', 0)->avg('ticket_value') ?: 0;
        
        $stats = [
            'mrr' => $mrr,
            'avg_ticket' => $averageTicket,
            'active_contracts' => Lead::where('contract_status', 'ativo')->count(),
            'pending_proposals' => Lead::where('prospecting_status', 'proposta_enviada')->count(),
        ];

        return view('admin.financial', compact('leads', 'stats', 'statusFilter'));
    }

    /**
     * Update lead financial data and contract files.
     */
    public function updateFinancial(Request $request)
    {
        // Tratamento para garantir que ticket_value seja numérico (ex: 1.500,00 -> 1500.00)
        $ticket = $request->input('ticket_value', '0');
        if (is_string($ticket)) {
            // Se tiver virgula, tratamos
            if (strpos($ticket, ',') !== false) {
                $ticket = str_replace('.', '', $ticket);
                $ticket = str_replace(',', '.', $ticket);
            }
        }
        $request->merge(['ticket_value' => $ticket]);

        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'ticket_value' => 'required|numeric|min:0',
            'contract_status' => 'required|in:sem_contrato,ativo,cancelado,expirado',
            'contract_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240', // Max 10MB
        ]);

        $lead = Lead::findOrFail($request->input('lead_id'));
        $oldStatus = $lead->contract_status;
        $oldTicket = $lead->ticket_value;

        $lead->ticket_value = $request->input('ticket_value');
        $lead->contract_status = $request->input('contract_status');

        // Handle file upload
        if ($request->hasFile('contract_file')) {
            // Delete old file if exists
            if ($lead->contract_file) {
                Storage::disk('public')->delete($lead->contract_file);
            }
            
            $path = $request->file('contract_file')->store('contracts', 'public');
            $lead->contract_file = $path;
        }

        $lead->save();

        // Log activity history
        $desc = "Atualização Financeira: Ticket alterado de R$ " . number_format($oldTicket, 2, ',', '.') . 
                " para R$ " . number_format($lead->ticket_value, 2, ',', '.') . 
                " | Status do contrato alterado de '" . $this->getContractLabel($oldStatus) . "' para '" . $this->getContractLabel($lead->contract_status) . "'";
        
        LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => $desc,
        ]);

        return redirect()->back()->with('success', "Dados financeiros do lead '{$lead->name}' atualizados com sucesso.");
    }

    private function getContractLabel(string $status): string
    {
        $labels = [
            'sem_contrato' => 'Sem Contrato',
            'ativo' => 'Ativo',
            'cancelado' => 'Cancelado',
            'expirado' => 'Expirado',
        ];

        return $labels[$status] ?? $status;
    }

    /**
     * Clear financial details for a lead.
     */
    public function clearFinancial(Lead $lead)
    {
        // Delete old file if exists
        if ($lead->contract_file) {
            Storage::disk('public')->delete($lead->contract_file);
        }

        $lead->ticket_value = 0;
        $lead->contract_status = 'sem_contrato';
        $lead->contract_file = null;
        $lead->save();

        LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => "Contrato e dados financeiros foram removidos.",
        ]);

        return redirect()->back()->with('success', "O contrato e os dados financeiros de '{$lead->name}' foram removidos.");
    }
}
