@extends('layouts.admin')

@section('title', 'Painel Executivo')
@section('header_title', 'Painel Executivo')
@section('header_subtitle', 'Visão unificada de Clientes, Páginas, Modelos, Contatos e Templates.')

@section('header_actions')
    <a href="{{ route('admin.capture') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-satellite-dish"></i> Nova Captação
    </a>
    <a href="{{ route('admin.page-generator') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-wand-magic-sparkles"></i> Clonar / Gerar Página
    </a>
@endsection

@section('content')
    <!-- 5 Core Pillars KPI Grid: Clientes | Páginas | Modelos | Contatos | Templates -->
    <div class="grid-5" style="margin-bottom: 1.5rem;">
        <!-- 1. Clientes -->
        <a href="{{ route('admin.financial') }}" class="stat-card">
            <div class="stat-icon" style="background: var(--success-soft); color: var(--success);">
                <i class="fas fa-handshake"></i>
            </div>
            <div style="min-width:0;">
                <div class="stat-value" style="color: var(--success);">{{ $stats['closed_clients'] }}</div>
                <div class="stat-label">Clientes</div>
                <div class="stat-meta">MRR R$ {{ number_format($stats['mrr'], 2, ',', '.') }} · {{ $stats['active_contracts'] }} ativos</div>
            </div>
        </a>

        <!-- 2. Páginas -->
        <a href="{{ route('admin.page-generator.generated') }}" class="stat-card">
            <div class="stat-icon" style="background: var(--primary-soft); color: var(--primary);">
                <i class="fas fa-globe"></i>
            </div>
            <div style="min-width:0;">
                <div class="stat-value">{{ $stats['total_pages'] }}</div>
                <div class="stat-label">Páginas Geradas</div>
                <div class="stat-meta">{{ $stats['leads_with_pages'] }} de {{ $stats['total_leads'] }} leads com LP</div>
            </div>
        </a>

        <!-- 3. Modelos -->
        <a href="{{ route('admin.page-generator') }}" class="stat-card">
            <div class="stat-icon" style="background: var(--accent-soft); color: var(--accent);">
                <i class="fas fa-layer-group"></i>
            </div>
            <div style="min-width:0;">
                <div class="stat-value">{{ $stats['models_count'] }}</div>
                <div class="stat-label">Modelos de LP</div>
                <div class="stat-meta">Responsivos & dinâmicos</div>
            </div>
        </a>

        <!-- 4. Contatos -->
        <a href="{{ route('admin.leads') }}" class="stat-card">
            <div class="stat-icon" style="background: var(--info-soft); color: var(--info);">
                <i class="fas fa-address-book"></i>
            </div>
            <div style="min-width:0;">
                <div class="stat-value">{{ $stats['total_leads'] }}</div>
                <div class="stat-label">Contatos na Base</div>
                <div class="stat-meta">{{ $stats['with_phone'] }} fones · {{ $stats['with_email'] }} e-mails</div>
            </div>
        </a>

        <!-- 5. Templates -->
        <a href="{{ route('admin.messages') }}" class="stat-card">
            <div class="stat-icon" style="background: var(--warning-soft); color: var(--warning);">
                <i class="fab fa-whatsapp"></i>
            </div>
            <div style="min-width:0;">
                <div class="stat-value">{{ $stats['active_templates'] }}</div>
                <div class="stat-label">Templates WhatsApp</div>
                <div class="stat-meta">{{ $stats['template_uses'] }} disparos · {{ $stats['total_templates'] }} cadastrados</div>
            </div>
        </a>
    </div>

    <!-- Secondary Operational Strip -->
    <div class="card glass" style="padding: 1rem 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; font-size: 0.85rem;">
            <div>
                <span style="color: var(--text-muted);">Score Médio da Base:</span>
                <strong style="color: var(--accent); margin-left: 4px;">{{ $stats['avg_score'] }}/100</strong>
            </div>
            <div>
                <span style="color: var(--text-muted);">Ticket Médio:</span>
                <strong style="color: var(--text-primary); margin-left: 4px;">R$ {{ number_format($stats['avg_ticket'], 2, ',', '.') }}</strong>
            </div>
            <div>
                <span style="color: var(--text-muted);">Em Proposta:</span>
                <strong style="color: var(--warning); margin-left: 4px;">R$ {{ number_format($stats['pipeline_value'], 2, ',', '.') }}</strong>
            </div>
            <div>
                <span style="color: var(--text-muted);">Duplicatas Detectadas:</span>
                @if($stats['duplicates_groups'] > 0)
                    <a href="{{ route('admin.leads') }}#duplicatesPanel" class="badge badge-warning" style="margin-left: 4px;">{{ $stats['duplicates_groups'] }} grupos</a>
                @else
                    <span class="badge badge-success" style="margin-left: 4px;">Base Limpa</span>
                @endif
            </div>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="{{ route('admin.prospecting') }}" class="btn btn-secondary btn-sm"><i class="fas fa-columns"></i> Abrir Kanban</a>
            <a href="{{ route('admin.financial') }}" class="btn btn-secondary btn-sm"><i class="fas fa-file-contract"></i> Novo Contrato</a>
        </div>
    </div>

    <!-- Charts Row: Funnel + Awareness Level -->
    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <div class="card glass" style="margin-bottom: 0;">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><i class="fas fa-filter" style="color: var(--primary);"></i> Funil de Prospecção</h3>
                    <p class="card-subtitle">Distribuição atual dos leads pelas 7 fases comerciais.</p>
                </div>
                <a href="{{ route('admin.prospecting') }}" class="btn btn-ghost btn-sm">Ver Kanban <i class="fas fa-arrow-right"></i></a>
            </div>
            <div style="position: relative; height: 260px; width: 100%;">
                <canvas id="funnelChart"></canvas>
            </div>
        </div>

        <div class="card glass" style="margin-bottom: 0;">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><i class="fas fa-brain" style="color: var(--accent);"></i> Nível de Consciência dos Leads</h3>
                    <p class="card-subtitle">Classificação automática de maturidade digital e comercial.</p>
                </div>
                <a href="{{ route('admin.leads') }}" class="btn btn-ghost btn-sm">Filtrar Base <i class="fas fa-arrow-right"></i></a>
            </div>
            <div style="display: grid; grid-template-columns: 180px 1fr; gap: 1.25rem; align-items: center;">
                <div style="position: relative; height: 200px; width: 180px; margin: 0 auto;">
                    <canvas id="awarenessChart"></canvas>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.55rem;">
                    @foreach($awarenessMeta as $key => $meta)
                        @php $cnt = $stats['awareness'][$key] ?? 0; @endphp
                        <a href="{{ route('admin.leads', ['awareness_level' => $key]) }}" style="display: flex; align-items: center; justify-content: space-between; padding: 0.45rem 0.65rem; border-radius: 8px; background: rgba(255,255,255,0.025); border: 1px solid var(--border-color); font-size: 0.8rem;">
                            <span style="display: flex; align-items: center; gap: 8px; color: var(--text-primary); font-weight: 600;">
                                <span style="width: 9px; height: 9px; border-radius: 50%; background: {{ $meta['color'] }};"></span>
                                {{ $meta['label'] }}
                            </span>
                            <span style="font-weight: 800; color: {{ $meta['color'] }};">{{ $cnt }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Top Ranking + Models & Recent Pages -->
    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 1.5rem; align-items: start;" class="dash-bottom-grid">
        <!-- Top Ranked Leads -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><i class="fas fa-trophy" style="color: var(--warning);"></i> Ranking de Leads Prioritários</h3>
                    <p class="card-subtitle">Ordenados por Score de Perfil, oportunidade digital e prontidão.</p>
                </div>
                <a href="{{ route('admin.leads', ['sort' => 'score_desc']) }}" class="btn btn-secondary btn-sm">Ver Todos</a>
            </div>

            @if($topRankedLeads->isEmpty())
                <div style="text-align: center; padding: 2.5rem 1rem; color: var(--text-secondary);">
                    Nenhum lead na base ainda. <a href="{{ route('admin.capture') }}" style="color: var(--accent); text-decoration: underline;">Inicie uma captação</a>.
                </div>
            @else
                <div class="table-wrapper">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Tier</th>
                                <th>Empresa</th>
                                <th>Score</th>
                                <th>Consciência</th>
                                <th style="text-align: right;">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topRankedLeads as $lead)
                                @php
                                    $tMeta = $lead->tier_meta;
                                    $aMeta = $lead->awareness_meta;
                                @endphp
                                <tr style="cursor: pointer;" onclick="if(!event.target.closest('a') && !event.target.closest('button')) openUnifiedPanel({{ $lead->id }})">
                                    <td>
                                        <span class="tier-badge" style="background: {{ $tMeta['bg'] }}; color: {{ $tMeta['color'] }};" title="{{ $tMeta['label'] }}">
                                            {{ $lead->priority_tier ?: 'C' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-weight: 700; color: var(--text-primary);">{{ $lead->name }}</div>
                                        <div style="font-size: 0.76rem; color: var(--text-secondary);">{{ $lead->niche ?: 'Geral' }} @if($lead->ddd) · DDD {{ $lead->ddd }} @endif</div>
                                    </td>
                                    <td style="min-width: 100px;">
                                        <div style="display:flex; justify-content:space-between; font-size:0.76rem; font-weight:700;">
                                            <span>{{ $lead->profile_score }}</span>
                                            <span style="color: var(--text-muted);">/100</span>
                                        </div>
                                        <div class="aqc-meter">
                                            <div class="aqc-fill" style="width: {{ $lead->profile_score }}%; background: {{ $tMeta['color'] }};"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: {{ $aMeta['bg'] }}; color: {{ $aMeta['color'] }};">
                                            {{ $aMeta['short'] }}
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="openUnifiedPanel({{ $lead->id }})">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Right Column: Models + Recent Pages -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card" style="margin-bottom: 0;">
                <div class="card-head" style="margin-bottom: 1rem;">
                    <div>
                        <h3 class="card-title"><i class="fas fa-cubes" style="color: var(--accent);"></i> Modelos de Landing Page</h3>
                        <p class="card-subtitle">Prontos para preenchimento dinâmico via Sniffer.</p>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.7rem;">
                    @foreach($availableModels as $model)
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.75rem; border-radius: 12px; background: rgba(255,255,255,0.025); border: 1px solid var(--border-color);">
                            <div style="display:flex; align-items:center; gap:0.75rem; min-width:0;">
                                <div style="width:38px; height:38px; border-radius:10px; background: {{ $model['accent'] }}; color:#FFF; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <i class="fas {{ $model['icon'] }}"></i>
                                </div>
                                <div style="min-width:0;">
                                    <div style="font-weight:700; font-size:0.88rem;">{{ $model['name'] }}</div>
                                    <div style="font-size:0.74rem; color:var(--text-secondary);">{{ $model['category'] }} · {{ $model['badge'] }}</div>
                                </div>
                            </div>
                            <a href="{{ route('admin.page-generator.mockup', $model['slug']) }}" target="_blank" class="btn btn-secondary btn-sm" title="Visualizar Modelo">
                                <i class="fas fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card" style="margin-bottom: 0;">
                <div class="card-head" style="margin-bottom: 1rem;">
                    <div>
                        <h3 class="card-title"><i class="fas fa-file-code" style="color: var(--primary);"></i> Páginas Recentes</h3>
                    </div>
                    <a href="{{ route('admin.page-generator.generated') }}" class="btn btn-ghost btn-sm">Todas</a>
                </div>
                @if($recentPages->isEmpty())
                    <p style="font-size: 0.85rem; color: var(--text-secondary);">Nenhuma página gerada ainda. Use o Estúdio de Páginas para clonar o site de um cliente.</p>
                @else
                    <div style="display:flex; flex-direction:column; gap:0.6rem;">
                        @foreach($recentPages as $p)
                            <div style="display:flex; justify-content:space-between; align-items:center; padding:0.65rem 0.75rem; border-radius:10px; background:rgba(255,255,255,0.02); border:1px solid var(--border-color);">
                                <div style="min-width:0;">
                                    <div style="font-weight:600; font-size:0.86rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $p->lead->name ?? 'Lead #' . $p->lead_id }}</div>
                                    <div style="font-size:0.74rem; color:var(--text-secondary);">{{ $p->template_name }} · {{ $p->updated_at->diffForHumans() }}</div>
                                </div>
                                <a href="{{ route('admin.page-generator.preview', $p->id) }}" target="_blank" class="btn btn-primary btn-sm">Preview</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 1100px) {
            .dash-bottom-grid { grid-template-columns: 1fr !important; }
        }
    </style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Funnel Chart
    new Chart(document.getElementById('funnelChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Sem Contato', 'Inicial', 'Respondeu', 'Processando', 'Interesse', 'Proposta', 'Fechado'],
            datasets: [{
                label: 'Leads',
                data: [
                    {{ $stats['prospecting']['sem_contato'] ?? 0 }},
                    {{ $stats['prospecting']['contato_inicial'] ?? 0 }},
                    {{ $stats['prospecting']['respondeu'] ?? 0 }},
                    {{ $stats['prospecting']['processando'] ?? 0 }},
                    {{ $stats['prospecting']['interesse'] ?? 0 }},
                    {{ $stats['prospecting']['proposta_enviada'] ?? 0 }},
                    {{ $stats['prospecting']['fechado'] ?? 0 }}
                ],
                backgroundColor: ['#64748B', '#38BDF8', '#F59E0B', '#A855F7', '#EC4899', '#22D3EE', '#10B981'],
                borderRadius: 8,
                barPercentage: 0.65
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, color: '#94A3B8' }, grid: { color: 'rgba(148,163,184,0.08)' } },
                x: { ticks: { color: '#94A3B8', font: { size: 11 } }, grid: { display: false } }
            }
        }
    });

    // Awareness Doughnut Chart
    new Chart(document.getElementById('awarenessChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Inconsciente', 'Problema', 'Solução', 'Produto', 'Pronto'],
            datasets: [{
                data: [
                    {{ $stats['awareness']['inconsciente'] ?? 0 }},
                    {{ $stats['awareness']['problema'] ?? 0 }},
                    {{ $stats['awareness']['solucao'] ?? 0 }},
                    {{ $stats['awareness']['produto'] ?? 0 }},
                    {{ $stats['awareness']['pronto'] ?? 0 }}
                ],
                backgroundColor: ['#EF4444', '#F59E0B', '#38BDF8', '#A78BFA', '#10B981'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '66%',
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endsection
