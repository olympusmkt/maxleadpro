@extends('layouts.admin')

@section('title', 'Módulo Financeiro')
@section('header_title', 'Módulo Financeiro')

@section('content')
    <!-- Financial Metrics Grid -->
    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-bottom: 2.5rem;">
        <div class="stat-card" style="border-color: rgba(16, 185, 129, 0.2);">
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: var(--success);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.751-.257a6.002 6.002 0 0 0 3.39-3.39l.257-.751M18 10.5h-1.5m-3-3H12" />
                </svg>
            </div>
            <div>
                <div class="stat-value" style="color: var(--success);">
                    R$ {{ number_format($stats['mrr'], 2, ',', '.') }}
                </div>
                <div class="stat-label">MRR (Faturamento Ativo)</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">
                    R$ {{ number_format($stats['avg_ticket'], 2, ',', '.') }}
                </div>
                <div class="stat-label">Ticket Médio de Venda</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(6, 182, 212, 0.15); color: var(--accent);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['active_contracts'] }}</div>
                <div class="stat-label">Contratos Ativos</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #F59E0B;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 12.408 9-9" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['pending_proposals'] }}</div>
                <div class="stat-label">Propostas em Negociação</div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 2rem; border-radius: 8px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Leads List and Financial Actions -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.2rem; font-weight: 600;">Monitoramento de Contratos e Tickets</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.25rem;">
                    Monitore o faturamento, anexe arquivos de contrato e edite valores acordados com os clientes.
                </p>
            </div>

            <!-- Filter Status -->
            <form method="GET" action="{{ route('admin.financial') }}">
                <select name="contract_status" class="form-control" style="width: 200px;" onchange="this.form.submit()">
                    <option value="">Todos contratos</option>
                    <option value="sem_contrato" {{ $statusFilter == 'sem_contrato' ? 'selected' : '' }}>Sem Contrato</option>
                    <option value="ativo" {{ $statusFilter == 'ativo' ? 'selected' : '' }}>Ativo</option>
                    <option value="cancelado" {{ $statusFilter == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    <option value="expirado" {{ $statusFilter == 'expirado' ? 'selected' : '' }}>Expirado</option>
                </select>
            </form>
        </div>

        @if($leads->isEmpty())
            <div style="text-align: center; padding: 4rem 1rem; color: var(--text-secondary);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 48px; height: 48px; margin: 0 auto 1.25rem; opacity: 0.4;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.751-.257a6.002 6.002 0 0 0 3.39-3.39l.257-.751M18 10.5h-1.5m-3-3H12" />
                </svg>
                Não há leads correspondentes aos filtros em negociação ativa ou fechados.
            </div>
        @else
            <div class="table-wrapper">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Lead</th>
                            <th>Nicho</th>
                            <th>Fase Atual</th>
                            <th>Status Contrato</th>
                            <th>Valor Ticket</th>
                            <th>Arquivo do Contrato</th>
                            <th style="text-align: right;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                            <tr>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    {{ $lead->name }}
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $lead->niche }}</span>
                                </td>
                                <td>
                                    <span class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-primary);">
                                        {{ $lead->prospecting_status === 'fechado' ? 'Fechado' : 'Proposta Enviada' }}
                                    </span>
                                </td>
                                <td>
                                    @if($lead->contract_status === 'ativo')
                                        <span class="badge badge-success">Ativo</span>
                                    @elseif($lead->contract_status === 'sem_contrato')
                                        <span class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-secondary);">Sem Contrato</span>
                                    @elseif($lead->contract_status === 'cancelado')
                                        <span class="badge badge-danger">Cancelado</span>
                                    @else
                                        <span class="badge badge-generic">Expirado</span>
                                    @endif
                                </td>
                                <td style="font-weight: 700; color: var(--accent);">
                                    <span class="pulse">R$ {{ number_format($lead->ticket_value, 2, ',', '.') }}</span>
                                </td>
                                <td>
                                    @if($lead->contract_file)
                                        <a href="{{ asset('storage/' . $lead->contract_file) }}" target="_blank" style="color: var(--accent); text-decoration: underline; font-weight: 500; font-size: 0.9rem;" download>
                                            Baixar Contrato
                                        </a>
                                    @else
                                        <span style="color: var(--text-secondary); font-style: italic;">Pendente</span>
                                    @endif
                                </td>
                                <td style="text-align: right; display: flex; gap: 0.5rem; justify-content: flex-end;">
                                    <button class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;" onclick="openFinancialModal({{ $lead }})">
                                        Editar Financeiro
                                    </button>
                                    <form action="{{ route('admin.financial.clear', $lead) }}" method="POST" class="secure-delete-form">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-delete-secure" style="padding: 0.4rem 0.8rem; border-radius: 6px; font-size: 0.8rem;">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px; margin-right: 4px; display: inline-block;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            Limpar Contrato
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Financial Edit Modal -->
    <div id="financialModal" style="display: none; position: fixed; inset: 0; background: rgba(11, 15, 25, 0.85); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(8px);">
        <div class="card" style="max-width: 500px; width: 100%; margin: 1rem; border-color: var(--primary);">
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--accent);">
                Ajustar Informações Financeiras
            </h3>

            <form action="{{ route('admin.financial.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="lead_id" id="editLeadId">

                <div class="form-group">
                    <label class="form-label" for="editLeadName">Nome da Empresa</label>
                    <input type="text" id="editLeadName" class="form-control" readonly style="opacity: 0.6;">
                </div>

                <div class="form-group">
                    <label class="form-label" for="editTicketValue">Valor do Ticket Mensal (R$)</label>
                    <input type="number" step="0.01" min="0" name="ticket_value" id="editTicketValue" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="editContractStatus">Status do Contrato</label>
                    <select name="contract_status" id="editContractStatus" class="form-control">
                        <option value="sem_contrato">Sem Contrato</option>
                        <option value="ativo">Ativo</option>
                        <option value="cancelado">Cancelado</option>
                        <option value="expirado">Expirado</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="editContractFile">Anexar Arquivo do Contrato (PDF, DOC)</label>
                    <input type="file" name="contract_file" id="editContractFile" class="form-control">
                </div>

                <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
                    <button type="button" class="btn btn-secondary" style="padding: 0.6rem 1.5rem;" onclick="closeFinancialModal()">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary" style="padding: 0.6rem 2rem;">
                        Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function openFinancialModal(lead) {
        document.getElementById('editLeadId').value = lead.id;
        document.getElementById('editLeadName').value = lead.name;
        document.getElementById('editTicketValue').value = lead.ticket_value;
        document.getElementById('editContractStatus').value = lead.contract_status;
        
        document.getElementById('financialModal').style.display = 'flex';
    }

    function closeFinancialModal() {
        document.getElementById('financialModal').style.display = 'none';
    }
</script>
@endsection
