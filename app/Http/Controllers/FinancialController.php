<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadActivity;
use App\Services\InsaneTrackerClient;
use App\Services\LeadIntelligenceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FinancialController extends Controller
{
    /**
     * Display the financial & contract management dashboard with analytics.
     */
    public function index(Request $request)
    {
        $statusFilter = $request->input('contract_status');
        $search = trim((string) $request->input('search'));

        $leadsQuery = Lead::where(function ($q) {
            $q->whereIn('prospecting_status', ['proposta_enviada', 'fechado'])
                ->orWhereIn('contract_status', ['ativo', 'cancelado', 'expirado'])
                ->orWhere('ticket_value', '>', 0);
        });

        if (!empty($statusFilter)) {
            $leadsQuery->where('contract_status', $statusFilter);
        }

        if ($search !== '') {
            $leadsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('niche', 'like', "%{$search}%");
            });
        }

        $leads = $leadsQuery->orderByDesc('ticket_value')->orderBy('name', 'asc')->get();

        // Metrics & Revenue Analysis
        $mrr = (float) Lead::where('contract_status', 'ativo')->sum('ticket_value');
        $arr = $mrr * 12;
        $pipelineValue = (float) Lead::where('prospecting_status', 'proposta_enviada')
            ->where('contract_status', '!=', 'ativo')
            ->sum('ticket_value');
        $averageTicket = (float) (Lead::where('ticket_value', '>', 0)->avg('ticket_value') ?: 0);

        $revenueByNiche = Lead::select('niche')
            ->selectRaw('sum(ticket_value) as total')
            ->where('ticket_value', '>', 0)
            ->groupBy('niche')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $allSelectableLeads = Lead::orderByDesc('profile_score')->orderBy('name')->get(['id', 'name', 'niche', 'ticket_value', 'contract_status']);

        $stats = [
            'mrr' => $mrr,
            'arr' => $arr,
            'pipeline_value' => $pipelineValue,
            'avg_ticket' => $averageTicket,
            'active_contracts' => Lead::where('contract_status', 'ativo')->count(),
            'pending_proposals' => Lead::where('prospecting_status', 'proposta_enviada')->count(),
        ];

        return view('admin.financial', compact(
            'leads',
            'stats',
            'statusFilter',
            'search',
            'revenueByNiche',
            'allSelectableLeads'
        ));
    }

    /**
     * Create or update lead financial/contract details.
     */
    public function updateFinancial(Request $request)
    {
        $ticket = $request->input('ticket_value', '0');
        if (is_string($ticket) && strpos($ticket, ',') !== false) {
            $ticket = str_replace('.', '', $ticket);
            $ticket = str_replace(',', '.', $ticket);
        }
        $request->merge(['ticket_value' => $ticket]);

        $tenantId = auth()->user()?->current_tenant_id;
        $request->validate([
            'lead_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('leads', 'id')->where('tenant_id', $tenantId),
            ],
            'ticket_value' => 'required|numeric|min:0',
            'contract_status' => 'required|in:sem_contrato,ativo,cancelado,expirado',
            'contract_started_at' => 'nullable|date',
            'contract_duration_months' => 'nullable|integer|min:1|max:60',
            'contract_notes' => 'nullable|string|max:2000',
            'contract_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $lead = Lead::findOrFail($request->input('lead_id'));
        $oldStatus = $lead->contract_status;
        $oldTicket = (float) $lead->ticket_value;

        $lead->ticket_value = $request->input('ticket_value');
        $lead->contract_status = $request->input('contract_status');

        if ($request->filled('contract_started_at')) {
            $lead->contract_started_at = $request->input('contract_started_at');
        } elseif ($lead->contract_status === 'ativo' && !$lead->contract_started_at) {
            $lead->contract_started_at = now()->toDateString();
        }

        if ($request->filled('contract_duration_months')) {
            $lead->contract_duration_months = (int) $request->input('contract_duration_months');
        }
        if ($request->has('contract_notes')) {
            $lead->contract_notes = $request->input('contract_notes');
        }

        // Auto-advance prospecting status cleanly when contract becomes active
        if ($lead->contract_status === 'ativo' && $lead->prospecting_status !== 'fechado') {
            $lead->prospecting_status = 'fechado';
        } elseif ($lead->ticket_value > 0 && $lead->prospecting_status === 'sem_contato') {
            $lead->prospecting_status = 'proposta_enviada';
        }

        if ($request->hasFile('contract_file')) {
            if ($lead->contract_file) {
                Storage::disk('local')->delete($lead->contract_file);
                Storage::disk('public')->delete($lead->contract_file);
            }
            $lead->contract_file = $request->file('contract_file')->store('contracts', 'local');
        }

        $lead->save();

        // Update intelligence score & awareness
        $eval = app(LeadIntelligenceService::class)->evaluate($lead->toArray(), $lead->generatedPages()->count());
        $lead->fill($eval)->save();

        $desc = 'Atualização Financeira: Ticket de R$ ' . number_format($oldTicket, 2, ',', '.') .
            ' para R$ ' . number_format((float) $lead->ticket_value, 2, ',', '.') .
            " | Contrato: '" . $this->getContractLabel($oldStatus) . "' → '" . $this->getContractLabel($lead->contract_status) . "'";

        LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => $desc,
        ]);

        if ($lead->ticket_value > 0 && in_array($lead->contract_status, ['ativo', 'fechado'], true)) {
            try {
                app(InsaneTrackerClient::class)->dispatchLeadEvent($lead, 'purchase', [
                    'value' => (float) $lead->ticket_value,
                    'currency' => 'BRL',
                    'contract_status' => $lead->contract_status,
                ]);
            } catch (\Throwable $e) {
                Log::warning('SST Financial Dispatch Error: ' . $e->getMessage());
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'lead' => $lead]);
        }

        return redirect()->back()->with('success', "Contrato e financeiro de '{$lead->name}' atualizados com sucesso.");
    }

    /**
     * Render a printable/PDF-ready Digital Services Contract document pre-filled with Lead & Agency data.
     */
    public function contractPreview(Lead $lead)
    {
        $agencyName = auth()->user()?->currentTenant?->name ?: 'MaxLeadPro Digital';
        $duration = max(1, (int) ($lead->contract_duration_months ?: 12));
        $monthlyValue = (float) ($lead->ticket_value ?: 0);
        $totalValue = $monthlyValue * $duration;
        $startDate = $lead->contract_started_at ? $lead->contract_started_at->format('d/m/Y') : now()->format('d/m/Y');

        return view('admin.contract-preview', compact(
            'lead',
            'agencyName',
            'duration',
            'monthlyValue',
            'totalValue',
            'startDate'
        ));
    }

    private function getContractLabel(?string $status): string
    {
        return [
            'sem_contrato' => 'Sem Contrato',
            'ativo' => 'Ativo',
            'cancelado' => 'Cancelado',
            'expirado' => 'Expirado',
        ][$status ?? 'sem_contrato'] ?? (string) $status;
    }

    /**
     * Clear financial details for a lead.
     */
    public function clearFinancial(Lead $lead)
    {
        if ($lead->contract_file) {
            Storage::disk('local')->delete($lead->contract_file);
            Storage::disk('public')->delete($lead->contract_file);
        }

        $lead->ticket_value = 0;
        $lead->contract_status = 'sem_contrato';
        $lead->contract_file = null;
        $lead->contract_notes = null;
        $lead->contract_started_at = null;
        $lead->save();

        LeadActivity::create([
            'lead_id' => $lead->id,
            'description' => 'Contrato e dados financeiros foram removidos.',
        ]);

        return redirect()->back()->with('success', "Contrato e dados financeiros de '{$lead->name}' removidos.");
    }

    /**
     * Download autenticado e isolado por tenant do contrato armazenado em disco privado.
     */
    public function contractDownload(Lead $lead)
    {
        abort_unless(! empty($lead->contract_file), 404, 'Contrato não encontrado.');

        if (Storage::disk('local')->exists($lead->contract_file)) {
            return Storage::disk('local')->download($lead->contract_file);
        }

        if (Storage::disk('public')->exists($lead->contract_file)) {
            return Storage::disk('public')->download($lead->contract_file);
        }

        abort(404, 'Arquivo de contrato indisponível.');
    }
}
