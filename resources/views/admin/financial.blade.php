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
    <!-- Financial KPIs -->
    <div class="metric-strip" style="margin-bottom: 1.5rem;">
        <div class="stat-card" style="border-color: rgba(134,176,138, 0.35);">
            <div class="stat-icon" style="background: var(--success-soft); color: var(--success);"><i class="fas fa-sack-dollar"></i></div>
            <div>
                <div class="stat-value" style="color: var(--success); font-size: 1.35rem;">R$ {{ number_format($stats['mrr'], 2, ',', '.') }}</div>
                <div class="stat-label">MRR Ativo</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--primary-soft); color: var(--primary);"><i class="fas fa-chart-line"></i></div>
            <div>
                <div class="stat-value" style="font-size: 1.35rem;">R$ {{ number_format($stats['arr'], 2, ',', '.') }}</div>
                <div class="stat-label">Projeção Anual (ARR)</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--accent-soft); color: var(--accent);"><i class="fas fa-receipt"></i></div>
            <div>
                <div class="stat-value" style="font-size: 1.35rem;">R$ {{ number_format($stats['avg_ticket'], 2, ',', '.') }}</div>
                <div class="stat-label">Ticket Médio</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--warning-soft); color: var(--warning);"><i class="fas fa-hourglass-half"></i></div>
            <div>
                <div class="stat-value" style="color: var(--warning); font-size: 1.35rem;">R$ {{ number_format($stats['pipeline_value'], 2, ',', '.') }}</div>
                <div class="stat-label">Em Proposta ({{ $stats['pending_proposals'] }})</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--info-soft); color: var(--info);"><i class="fas fa-file-contract"></i></div>
            <div>
                <div class="stat-value">{{ $stats['active_contracts'] }}</div>
                <div class="stat-label">Contratos Ativos</div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <!-- Revenue Chart + Contract List -->
    <div style="display: grid; grid-template-columns: 1fr 2.1fr; gap: 1.5rem; align-items: start;" class="fin-grid">
        <div class="card surface glass">
            <div class="card-head" style="margin-bottom: 1rem;">
                <div>
                    <h3 class="card-title"><i class="fas fa-chart-bar" style="color: var(--success);"></i> Ganhos por Nicho</h3>
                    <p class="card-subtitle">Soma dos tickets contratados e em proposta.</p>
                </div>
            </div>
            @if($revenueByNiche->isEmpty())
                <p style="color: var(--text-secondary); font-size: 0.85rem;">Adicione tickets para visualizar o gráfico de distribuição por nicho.</p>
            @else
                <div style="height: 240px; position: relative;">
                    <canvas id="nicheRevenueChart"></canvas>
                </div>
            @endif
        </div>

        <div class="card surface">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><i class="fas fa-file-invoice-dollar" style="color: var(--accent);"></i> Carteira de Contratos & Propostas</h3>
                    <p class="card-subtitle">Gerencie valores, anexe PDFs assinados ou gere minutas prontas para impressão.</p>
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
        </div>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    @if($revenueByNiche->isNotEmpty())
    document.addEventListener('DOMContentLoaded', function() {
        if (window.Chart) {
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.color = '#C6B8A8';
        }
        new Chart(document.getElementById('nicheRevenueChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($revenueByNiche->pluck('niche')->map(fn($n) => $n ?: 'Geral')),
                datasets: [{
                    label: 'Receita (R$)',
                    data: @json($revenueByNiche->pluck('total')->map(fn($v) => (float) $v)),
                    backgroundColor: '#86B08A',
                    borderRadius: 8
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#C6B8A8' }, grid: { color: 'rgba(198,184,168,0.08)' } },
                    y: { ticks: { color: '#F6EFE4' }, grid: { display: false } }
                }
            }
        });
    });
    @endif
</script>
@endsection
