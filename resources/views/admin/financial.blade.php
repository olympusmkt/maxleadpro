@extends('layouts.admin')

@section('title', 'Contratos & Análise de Ganhos')
@section('header_title', 'Contratos & Análise de Ganhos')
@section('header_subtitle', 'Adicione contratos, gere minutas prontas para assinatura e acompanhe MRR, ARR e pipeline de vendas.')

@section('header_actions')
    <button type="button" class="btn btn-primary btn-sm" onclick="openNewContractModal()">
        <i class="fas fa-file-signature"></i> Novo Contrato / Proposta
    </button>
@endsection

@section('content')
<div class="page-stack">
    @php
        $nicheMax = (float) ($revenueByNiche->max('total') ?: 1);
    @endphp

    <section class="ledger-hero">
        <div class="ledger-primary">
            <span class="ledger-label">Receita recorrente mensal · MRR ativo</span>
            <div class="ledger-value"><small>R$</small> {{ number_format((float) $stats['mrr'], 2, ',', '.') }}</div>
            <div class="ledger-meta">
                <div><span>Projeção anual</span><strong>R$ {{ number_format((float) $stats['arr'], 2, ',', '.') }}</strong></div>
                <div><span>Ticket médio</span><strong>R$ {{ number_format((float) $stats['avg_ticket'], 2, ',', '.') }}</strong></div>
                <div><span>Em proposta</span><strong style="color: var(--warning);">R$ {{ number_format((float) $stats['pipeline_value'], 2, ',', '.') }}</strong></div>
                <div><span>Contratos ativos</span><strong>{{ $stats['active_contracts'] }}</strong></div>
            </div>
        </div>

        <div class="surface raised">
            <span class="surface-kicker">Saúde da carteira</span>
            <h3 style="font-family: var(--font-display); font-size: 1.65rem; font-weight: 400; margin: 0.4rem 0 0.6rem; line-height: 1.08;">
                {{ $stats['pending_proposals'] }} propostas na mesa
            </h3>
            <p style="font-size: 0.76rem; color: var(--text-secondary); line-height: 1.6;">
                Cada proposta enviada é receita em potencial. Gere a minuta, acompanhe a assinatura e converta em contrato ativo.
            </p>
            <div class="ledger-meta" style="margin-top: 1.1rem;">
                <div><span>Ativos</span><strong style="color: var(--success);">{{ $stats['active_contracts'] }}</strong></div>
                <div><span>Em proposta</span><strong style="color: var(--warning);">{{ $stats['pending_proposals'] }}</strong></div>
            </div>
        </div>
    </section>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <!-- Revenue Chart + Contract List -->
    <div style="display: grid; grid-template-columns: 1fr 2.1fr; gap: 1.5rem; align-items: start;" class="fin-grid">
        <section class="surface">
            <div class="surface-head">
                <div>
                    <span class="surface-kicker">Distribuição</span>
                    <h3>Ganhos por nicho</h3>
                    <p class="surface-sub">Soma dos tickets contratados e em proposta.</p>
                </div>
            </div>
            @if($revenueByNiche->isEmpty())
                <div class="empty-panel">
                    <i class="fas fa-chart-bar"></i>
                    Adicione tickets para visualizar a distribuição por nicho.
                </div>
            @else
                <div class="ledger-bars">
                    @foreach($revenueByNiche as $n)
                        <div class="ledger-bar-row">
                            <span title="{{ $n->niche ?: 'Geral' }}">{{ $n->niche ?: 'Geral' }}</span>
                            <div class="ledger-bar-track"><i style="width: {{ max(4, (int) round(((float) $n->total / max(1, $nicheMax)) * 100)) }}%;"></i></div>
                            <b>R$ {{ number_format((float) $n->total, 0, ',', '.') }}</b>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="surface">
            <div class="surface-head">
                <div>
                    <span class="surface-kicker">Carteira</span>
                    <h3>Contratos & propostas</h3>
                    <p class="surface-sub">Gerencie valores, anexe PDFs assinados ou gere minutas prontas para impressão.</p>
                </div>
                <form method="GET" action="{{ route('admin.financial') }}" style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                    <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Buscar cliente..." style="width: 170px;">
                    <select name="contract_status" class="form-select" style="width: 165px;" onchange="this.form.submit()">
                        <option value="">Todos Status</option>
                        <option value="sem_contrato" {{ $statusFilter === 'sem_contrato' ? 'selected' : '' }}>Sem Contrato</option>
                        <option value="ativo" {{ $statusFilter === 'ativo' ? 'selected' : '' }}>Ativo</option>
                        <option value="cancelado" {{ $statusFilter === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        <option value="expirado" {{ $statusFilter === 'expirado' ? 'selected' : '' }}>Expirado</option>
                    </select>
                </form>
            </div>

            @if($leads->isEmpty())
                <div style="text-align: center; padding: 3rem 1rem; color: var(--text-secondary);">
                    Nenhum contrato ou proposta registrada. Clique em <strong>Novo Contrato / Proposta</strong> para começar.
                </div>
            @else
                <div class="table-wrapper table-shell">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Status</th>
                                <th>Mensalidade</th>
                                <th>Vigência</th>
                                <th>Documento</th>
                                <th style="text-align: right;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                                <tr>
                                    <td>
                                        <div style="font-weight: 700;">{{ $lead->name }}</div>
                                        <div style="font-size: 0.76rem; color: var(--text-secondary);">{{ $lead->niche ?: 'Geral' }}</div>
                                    </td>
                                    <td>
                                        @if($lead->contract_status === 'ativo')
                                            <span class="badge badge-success">Ativo</span>
                                        @elseif($lead->contract_status === 'cancelado')
                                            <span class="badge badge-danger">Cancelado</span>
                                        @elseif($lead->contract_status === 'expirado')
                                            <span class="badge badge-warning">Expirado</span>
                                        @else
                                            <span class="badge badge-neutral">Proposta</span>
                                        @endif
                                    </td>
                                    <td style="font-weight: 800; color: var(--success); white-space: nowrap;">
                                        R$ {{ number_format((float) $lead->ticket_value, 2, ',', '.') }}
                                    </td>
                                    <td style="font-size: 0.8rem; color: var(--text-secondary);">
                                        {{ $lead->contract_duration_months ?: 12 }}m
                                        @if($lead->contract_started_at)
                                            <div style="font-size:0.72rem; color:var(--text-muted);">Início {{ $lead->contract_started_at->format('d/m/Y') }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                                            <a href="{{ route('admin.financial.contract-preview', $lead) }}" target="_blank" class="btn btn-secondary btn-sm" title="Gerar Minuta de Contrato">
                                                <i class="fas fa-file-pdf"></i> Minuta
                                            </a>
                                            @if($lead->contract_file)
                                                <a href="{{ asset('storage/' . $lead->contract_file) }}" target="_blank" class="btn btn-secondary btn-sm" download>
                                                    <i class="fas fa-download"></i> Anexo
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="display:inline-flex; gap:0.35rem;">
                                            <button type="button" class="btn btn-primary btn-sm" onclick='openEditContractModal(@json($lead))'>
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <form action="{{ route('admin.financial.clear', $lead) }}" method="POST" class="secure-delete-form" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm" title="Limpar Contrato">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    <!-- Modal: Create / Edit Contract -->
    <div id="financialModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title" id="finModalTitle"><i class="fas fa-file-signature" style="color:var(--primary);"></i> Contrato & Faturamento</h3>
                <button type="button" class="modal-close" onclick="document.getElementById('financialModal').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('admin.financial.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Cliente / Lead *</label>
                    <select name="lead_id" id="editLeadId" class="form-select" required>
                        @foreach($allSelectableLeads as $sl)
                            <option value="{{ $sl->id }}">{{ $sl->name }} ({{ $sl->niche ?: 'Geral' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid-2" style="gap: 0.85rem;">
                    <div class="form-group">
                        <label class="form-label">Ticket Mensal (R$) *</label>
                        <input type="text" name="ticket_value" id="editTicketValue" class="form-control" placeholder="Ex: 1500,00" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status do Contrato *</label>
                        <select name="contract_status" id="editContractStatus" class="form-select">
                            <option value="sem_contrato">Proposta / Sem Contrato</option>
                            <option value="ativo">Ativo (Entra no MRR)</option>
                            <option value="cancelado">Cancelado</option>
                            <option value="expirado">Expirado</option>
                        </select>
                    </div>
                </div>
                <div class="grid-2" style="gap: 0.85rem;">
                    <div class="form-group">
                        <label class="form-label">Data de Início</label>
                        <input type="date" name="contract_started_at" id="editContractStart" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Vigência (Meses)</label>
                        <input type="number" name="contract_duration_months" id="editContractDuration" class="form-control" min="1" max="60" value="12">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Escopo / Cláusulas Adicionais (aparece na Minuta)</label>
                    <textarea name="contract_notes" id="editContractNotes" class="form-control" rows="3" placeholder="Ex: Desenvolvimento de Landing Page responsiva, hospedagem e gestão de tráfego pago mensal."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Anexar Contrato Assinado (PDF/DOC - Opcional)</label>
                    <input type="file" name="contract_file" class="form-control" accept=".pdf,.doc,.docx">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('financialModal').classList.remove('open')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Contrato</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        @media (max-width: 1080px) { .fin-grid { grid-template-columns: 1fr !important; } }
    </style>
</div>
@endsection

@section('scripts')
<script>
    function openNewContractModal() {
        document.getElementById('finModalTitle').innerHTML = '<i class="fas fa-file-signature" style="color:var(--primary);"></i> Novo Contrato / Proposta';
        document.getElementById('editTicketValue').value = '';
        document.getElementById('editContractStatus').value = 'ativo';
        document.getElementById('editContractStart').value = new Date().toISOString().slice(0, 10);
        document.getElementById('editContractDuration').value = 12;
        document.getElementById('editContractNotes').value = '';
        document.getElementById('financialModal').classList.add('open');
    }

    function openEditContractModal(lead) {
        document.getElementById('finModalTitle').innerHTML = `<i class="fas fa-pen" style="color:var(--accent);"></i> Editar · ${lead.name}`;
        document.getElementById('editLeadId').value = lead.id;
        document.getElementById('editTicketValue').value = lead.ticket_value || 0;
        document.getElementById('editContractStatus').value = lead.contract_status || 'sem_contrato';
        document.getElementById('editContractStart').value = lead.contract_started_at ? String(lead.contract_started_at).slice(0, 10) : '';
        document.getElementById('editContractDuration').value = lead.contract_duration_months || 12;
        document.getElementById('editContractNotes').value = lead.contract_notes || '';
        document.getElementById('financialModal').classList.add('open');
    }
</script>
@endsection
