@extends('layouts.admin')

@section('title', 'Ranking & Base de Leads')
@section('header_title', 'Ranking & Base de Leads')
@section('header_subtitle', 'Consulte todo o banco com filtros dinâmicos, pontuação de perfil, nível de consciência e controle de duplicatas.')

@section('header_actions')
    <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('manualLeadModal').classList.add('open')">
        <i class="fas fa-user-plus"></i> Novo Lead Manual
    </button>
    <form action="{{ route('admin.leads.recalculate') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-secondary btn-sm" title="Recalcular scores, níveis de consciência, DDDs e higienizar e-mails">
            <i class="fas fa-arrows-rotate"></i> Recalcular Ranking
        </button>
    </form>
    <a href="{{ route('admin.leads.export', request()->query()) }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-file-csv"></i> Exportar CSV
    </a>
@endsection

@section('styles')
<style>
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 0.85rem;
    }
</style>
@endsection

@section('content')
    <!-- Top Summary Strip -->
    <div class="grid-4" style="margin-bottom: 1.5rem;">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-database"></i></div>
            <div>
                <div class="stat-value">{{ $summary['total'] }}</div>
                <div class="stat-label">Total na Base</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--success-soft); color: var(--success);"><i class="fas fa-trophy"></i></div>
            <div>
                <div class="stat-value" style="color: var(--success);">{{ $summary['tier_s_a'] }}</div>
                <div class="stat-label">Ranking Tier S & A</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--accent-soft); color: var(--accent);"><i class="fas fa-gauge-high"></i></div>
            <div>
                <div class="stat-value" style="color: var(--accent);">{{ $summary['avg_score'] }}<span style="font-size:0.9rem; color:var(--text-muted);">/100</span></div>
                <div class="stat-label">Score Médio do Perfil</div>
            </div>
        </div>
        <div class="stat-card" style="cursor:pointer;" onclick="document.getElementById('duplicatesPanel')?.scrollIntoView({behavior:'smooth'})">
            <div class="stat-icon" style="background: {{ $summary['duplicates'] > 0 ? 'var(--warning-soft)' : 'var(--success-soft)' }}; color: {{ $summary['duplicates'] > 0 ? 'var(--warning)' : 'var(--success)' }};">
                <i class="fas {{ $summary['duplicates'] > 0 ? 'fa-clone' : 'fa-shield-check' }}"></i>
            </div>
            <div>
                <div class="stat-value">{{ $summary['duplicates'] }}</div>
                <div class="stat-label">Grupos de Duplicatas</div>
            </div>
        </div>
    </div>

    <!-- Duplicate Inspector Alert / Panel -->
    @if(!empty($duplicateGroups))
        <div class="card" id="duplicatesPanel" style="border-color: rgba(245, 158, 11, 0.45); background: rgba(245, 158, 11, 0.05);">
            <div class="card-head" style="margin-bottom: 1rem;">
                <div>
                    <h3 class="card-title" style="color: var(--warning);"><i class="fas fa-clone"></i> Duplicatas Detectadas ({{ count($duplicateGroups) }} grupos)</h3>
                    <p class="card-subtitle">Mescle duplicatas mantendo o perfil principal, páginas geradas e histórico de atividades.</p>
                </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach($duplicateGroups as $group)
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; padding: 0.85rem 1rem; border-radius: 12px; background: var(--bg-card); border: 1px solid var(--border-color);">
                        <div>
                            <span class="badge badge-warning" style="margin-bottom: 4px;">{{ $group['criterion'] }}</span>
                            <div style="font-weight: 700; font-size: 0.9rem;">
                                Principal: {{ $group['primary']->name }} <span style="color: var(--text-muted);">(ID #{{ $group['primary']->id }} · Score {{ $group['primary']->profile_score }})</span>
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                Duplicatas:
                                @foreach($group['duplicates'] as $dup)
                                    <strong>{{ $dup->name }}</strong> (#{{ $dup->id }})@if(!$loop->last), @endif
                                @endforeach
                            </div>
                        </div>
                        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                            @foreach($group['duplicates'] as $dup)
                                <form action="{{ route('admin.leads.merge-duplicates') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="primary_id" value="{{ $group['primary']->id }}">
                                    <input type="hidden" name="duplicate_id" value="{{ $dup->id }}">
                                    <button type="submit" class="btn btn-warning btn-sm">
                                        <i class="fas fa-code-merge"></i> Mesclar #{{ $dup->id }} → #{{ $group['primary']->id }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Main Filter & Table Card -->
    <div class="card">
        <div class="card-head">
            <div>
                <h3 class="card-title"><i class="fas fa-sliders" style="color: var(--primary);"></i> Consulta & Filtros Avançados</h3>
                <p class="card-subtitle">Clique em qualquer linha para abrir o Painel Unificado com breakdown do score, páginas e contratos.</p>
            </div>

            <div id="bulkActionsContainer" style="display: none; align-items: center; gap: 0.6rem; background: var(--danger-soft); border: 1px solid rgba(239,68,68,0.35); padding: 0.4rem 0.75rem; border-radius: 10px;">
                <span id="bulkCount" style="font-weight: 700; color: #FCA5A5; font-size: 0.82rem;">0 selecionados</span>
                <button type="button" class="btn btn-danger btn-sm" onclick="executeBulkDelete()">
                    <i class="fas fa-trash"></i> Excluir Lote
                </button>
            </div>
        </div>

        @if($batchIdFilter)
            <div class="alert alert-info">
                <i class="fas fa-filter"></i>
                <span>Filtrado pela Sessão de Busca: <strong>{{ $batchIdFilter }}</strong></span>
                <a href="{{ route('admin.leads') }}" class="btn btn-secondary btn-sm" style="margin-left: auto;">Remover</a>
            </div>
        @endif

        <form method="GET" action="{{ route('admin.leads') }}" style="margin-bottom: 1.75rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color);">
            @if($batchIdFilter)
                <input type="hidden" name="batch_id" value="{{ $batchIdFilter }}">
            @endif

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 0.85rem; margin-bottom: 0.85rem;">
                <div>
                    <label class="form-label">Busca Global</label>
                    <input type="text" name="search" class="form-control" placeholder="Nome, e-mail, telefone, endereço, site ou nicho..." value="{{ $searchQuery }}">
                </div>
                <div>
                    <label class="form-label">Ordenar Por</label>
                    <select name="sort" class="form-select">
                        <option value="score_desc" {{ $sortFilter === 'score_desc' ? 'selected' : '' }}>Ranking · Maior Score Primeiro</option>
                        <option value="score_asc" {{ $sortFilter === 'score_asc' ? 'selected' : '' }}>Ranking · Menor Score Primeiro</option>
                        <option value="aqc_desc" {{ $sortFilter === 'aqc_desc' ? 'selected' : '' }}>Maior AQC (Completude)</option>
                        <option value="rating_desc" {{ $sortFilter === 'rating_desc' ? 'selected' : '' }}>Melhor Avaliação Google</option>
                        <option value="date_desc" {{ $sortFilter === 'date_desc' ? 'selected' : '' }}>Mais Recentes</option>
                        <option value="name_asc" {{ $sortFilter === 'name_asc' ? 'selected' : '' }}>Nome (A–Z)</option>
                    </select>
                </div>
            </div>

            <div class="filter-grid">
                <div>
                    <label class="form-label">Ranking (Tier)</label>
                    <select name="priority_tier" class="form-select">
                        <option value="">Todos os Tiers</option>
                        @foreach($tierMeta as $tKey => $tInfo)
                            <option value="{{ $tKey }}" {{ $tierFilter === $tKey ? 'selected' : '' }}>{{ $tInfo['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Nível de Consciência</label>
                    <select name="awareness_level" class="form-select">
                        <option value="">Todos os Níveis</option>
                        @foreach($awarenessMeta as $aKey => $aInfo)
                            <option value="{{ $aKey }}" {{ $awarenessFilter === $aKey ? 'selected' : '' }}>{{ $aInfo['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Nicho</label>
                    <select name="niche" class="form-select">
                        <option value="">Todos os Nichos</option>
                        @foreach($niches as $n)
                            <option value="{{ $n }}" {{ $nicheFilter == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">DDD</label>
                    <select name="ddd" class="form-select">
                        <option value="">Todos DDDs</option>
                        @foreach($ddds as $d)
                            <option value="{{ $d }}" {{ $dddFilter == $d ? 'selected' : '' }}>({{ $d }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Presença Digital</label>
                    <select name="website_type" class="form-select">
                        <option value="">Qualquer Website</option>
                        <option value="no_or_generic" {{ $websiteTypeFilter === 'no_or_generic' ? 'selected' : '' }}>Sem Site ou Genérico</option>
                        <option value="none" {{ $websiteTypeFilter === 'none' ? 'selected' : '' }}>Sem Website</option>
                        <option value="generic" {{ $websiteTypeFilter === 'generic' ? 'selected' : '' }}>Genérico (IG / Linktree / Wix)</option>
                        <option value="custom" {{ $websiteTypeFilter === 'custom' ? 'selected' : '' }}>Site Próprio (Extraível)</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Status no Funil</label>
                    <select name="prospecting_status" class="form-select">
                        <option value="">Todas as Fases</option>
                        @foreach(['sem_contato'=>'Sem Contato','contato_inicial'=>'Contato Inicial','respondeu'=>'Respondeu','processando'=>'Processando','interesse'=>'Interesse','proposta_enviada'=>'Proposta Enviada','fechado'=>'Fechado'] as $sk => $sl)
                            <option value="{{ $sk }}" {{ $statusFilter === $sk ? 'selected' : '' }}>{{ $sl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Página Gerada</label>
                    <select name="has_page" class="form-select">
                        <option value="">Indiferente</option>
                        <option value="yes" {{ $hasPageFilter === 'yes' ? 'selected' : '' }}>Já possui LP gerada</option>
                        <option value="no" {{ $hasPageFilter === 'no' ? 'selected' : '' }}>Sem LP gerada</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Contatos</label>
                    <select name="contact_filter" class="form-select">
                        <option value="">Qualquer contato</option>
                        <option value="has_phone" {{ $contactFilter === 'has_phone' ? 'selected' : '' }}>Com Telefone</option>
                        <option value="has_email" {{ $contactFilter === 'has_email' ? 'selected' : '' }}>Com E-mail</option>
                        <option value="both" {{ $contactFilter === 'both' ? 'selected' : '' }}>Telefone + E-mail</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Score Mínimo</label>
                    <input type="number" name="aqc_min" class="form-control" min="0" max="100" placeholder="0" value="{{ $aqcMinFilter }}">
                </div>

                <div>
                    <label class="form-label">Score Máximo</label>
                    <input type="number" name="aqc_max" class="form-control" min="0" max="100" placeholder="100" value="{{ $aqcMaxFilter }}">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.15rem; flex-wrap: wrap;">
                <a href="{{ route('admin.leads') }}" class="btn btn-secondary btn-sm"><i class="fas fa-rotate-left"></i> Limpar Filtros</a>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Aplicar Filtros</button>
            </div>
        </form>

        <!-- Table -->
        @if($leads->isEmpty())
            <div style="text-align: center; padding: 3.5rem 1rem; color: var(--text-secondary);">
                <i class="fas fa-magnifying-glass" style="font-size: 2.5rem; opacity: 0.3; margin-bottom: 1rem; display: block;"></i>
                <div style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary);">Nenhum lead encontrado para os filtros aplicados</div>
                <p style="font-size: 0.86rem; margin-top: 0.35rem;">Ajuste os parâmetros acima ou limpe os filtros para visualizar toda a base.</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 36px; text-align: center;">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleAllCheckboxes(this)" style="cursor: pointer;">
                            </th>
                            <th>Rank</th>
                            <th>Empresa & Nicho</th>
                            <th style="min-width: 130px;">Score / AQC</th>
                            <th>Nível de Consciência</th>
                            <th>Presença Digital</th>
                            <th>Contatos</th>
                            <th style="text-align: center;">LPs</th>
                            <th style="text-align: right;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                            @php
                                $tMeta = $lead->tier_meta;
                                $aMeta = $lead->awareness_meta;
                            @endphp
                            <tr style="cursor: pointer;" onclick="if(!event.target.closest('button') && !event.target.closest('a') && !event.target.closest('input') && !event.target.closest('form')) openUnifiedPanel({{ $lead->id }})">
                                <td style="text-align: center;" onclick="event.stopPropagation()">
                                    <input type="checkbox" class="lead-checkbox" value="{{ $lead->id }}" onchange="updateBulkUI()" style="cursor: pointer;">
                                </td>
                                <td>
                                    <span class="tier-badge" style="background: {{ $tMeta['bg'] }}; color: {{ $tMeta['color'] }};" title="{{ $tMeta['label'] }}">
                                        {{ $lead->priority_tier ?: 'C' }}
                                    </span>
                                </td>
                                <td style="max-width: 240px;">
                                    <div style="font-weight: 700; color: var(--text-primary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $lead->name }}</div>
                                    <div style="display: flex; align-items: center; gap: 0.45rem; margin-top: 3px; flex-wrap: wrap;">
                                        <span class="badge badge-info" style="font-size: 0.68rem;">{{ $lead->niche ?: 'Geral' }}</span>
                                        @if($lead->ddd)
                                            <span style="font-size: 0.74rem; color: var(--accent); font-weight: 700;">({{ $lead->ddd }})</span>
                                        @endif
                                        @if($lead->rating > 0)
                                            <span style="font-size: 0.72rem; color: var(--warning);"><i class="fas fa-star"></i> {{ number_format($lead->rating, 1) }} ({{ $lead->reviews_count }})</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex; justify-content:space-between; font-size:0.78rem; font-weight:700; color:{{ $tMeta['color'] }};">
                                        <span>Score {{ $lead->profile_score }}</span>
                                        <span style="color: var(--text-muted); font-weight: 500;">AQC {{ $lead->aqc }}%</span>
                                    </div>
                                    <div class="aqc-meter">
                                        <div class="aqc-fill" style="width: {{ $lead->profile_score }}%; background: {{ $tMeta['color'] }};"></div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background: {{ $aMeta['bg'] }}; color: {{ $aMeta['color'] }};" title="{{ $aMeta['desc'] }}">
                                        {{ $aMeta['label'] }}
                                    </span>
                                </td>
                                <td>
                                    @if($lead->website_type === 'none')
                                        <span class="badge badge-none">Sem Site</span>
                                    @elseif($lead->website_type === 'generic')
                                        <span class="badge badge-generic">Genérico</span>
                                        @if($lead->website)
                                            <a href="{{ $lead->website }}" target="_blank" style="display:block; font-size:0.74rem; color:var(--text-secondary); margin-top:3px; text-decoration:underline;">Abrir Link</a>
                                        @endif
                                    @else
                                        <span class="badge badge-custom">Site Próprio</span>
                                        @if($lead->website)
                                            <a href="{{ $lead->website }}" target="_blank" style="display:block; font-size:0.74rem; color:var(--accent); margin-top:3px; text-decoration:underline; max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ preg_replace('#^https?://(www\.)?#', '', $lead->website) }}</a>
                                        @endif
                                    @endif
                                </td>
                                <td style="font-size: 0.82rem;">
                                    <div style="color: var(--text-primary); white-space: nowrap;">
                                        <i class="fas fa-phone" style="color: var(--text-muted); width: 14px;"></i> {{ $lead->phone ?: 'N/A' }}
                                    </div>
                                    <div style="color: {{ $lead->email ? 'var(--success)' : 'var(--text-muted)' }}; font-size: 0.78rem; margin-top: 2px; max-width: 210px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <i class="fas fa-envelope" style="color: var(--text-muted); width: 14px;"></i> {{ $lead->email ?: 'Sem e-mail' }}
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    @if($lead->generated_pages_count > 0)
                                        <span class="badge badge-primary">{{ $lead->generated_pages_count }}</span>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 0.8rem;">0</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <div style="display:inline-flex; gap:0.35rem;">
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="openUnifiedPanel({{ $lead->id }})" title="Detalhes & Ações">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" class="secure-delete-form" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Remover Lead">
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

            <div class="pagination-container">
                <div style="font-size: 0.84rem; color: var(--text-secondary);">
                    Exibindo <strong>{{ $leads->firstItem() }}</strong> a <strong>{{ $leads->lastItem() }}</strong> de <strong>{{ $leads->total() }}</strong> leads
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    @if($leads->onFirstPage())
                        <span class="btn btn-secondary btn-sm" style="opacity:0.45; cursor:not-allowed;">Anterior</span>
                    @else
                        <a href="{{ $leads->previousPageUrl() }}" class="btn btn-secondary btn-sm">Anterior</a>
                    @endif
                    @if($leads->hasMorePages())
                        <a href="{{ $leads->nextPageUrl() }}" class="btn btn-secondary btn-sm">Próxima</a>
                    @else
                        <span class="btn btn-secondary btn-sm" style="opacity:0.45; cursor:not-allowed;">Próxima</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Modal: New Manual Lead -->
    <div id="manualLeadModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-user-plus" style="color: var(--primary);"></i> Cadastrar Lead Manual</h3>
                <button type="button" class="modal-close" onclick="document.getElementById('manualLeadModal').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('admin.leads.store-manual') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nome da Empresa *</label>
                    <input type="text" name="name" class="form-control" required placeholder="Ex: Clínica Sorriso Prime">
                </div>
                <div class="grid-2" style="gap: 0.85rem;">
                    <div class="form-group">
                        <label class="form-label">Nicho / Segmento</label>
                        <input type="text" name="niche" class="form-control" placeholder="Ex: Odontologia">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Telefone / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" placeholder="(11) 99999-0000">
                    </div>
                </div>
                <div class="grid-2" style="gap: 0.85rem;">
                    <div class="form-group">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" placeholder="contato@empresa.com.br">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Website</label>
                        <input type="text" name="website" class="form-control" placeholder="https://empresa.com.br">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Endereço</label>
                    <input type="text" name="address" class="form-control" placeholder="Rua, número, cidade/UF">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('manualLeadModal').classList.remove('open')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Cadastrar & Pontuar</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function toggleAllCheckboxes(source) {
        document.querySelectorAll('.lead-checkbox').forEach(cb => cb.checked = source.checked);
        updateBulkUI();
    }

    function updateBulkUI() {
        const checked = document.querySelectorAll('.lead-checkbox:checked').length;
        const container = document.getElementById('bulkActionsContainer');
        const countSpan = document.getElementById('bulkCount');
        if (checked > 0) {
            container.style.display = 'flex';
            countSpan.textContent = `${checked} selecionados`;
        } else {
            container.style.display = 'none';
            const selAll = document.getElementById('selectAllCheckbox');
            if (selAll) selAll.checked = false;
        }
    }

    async function executeBulkDelete() {
        const checked = Array.from(document.querySelectorAll('.lead-checkbox:checked')).map(cb => cb.value);
        if (checked.length === 0) return;
        if (!confirm(`Excluir permanentemente ${checked.length} leads selecionados?`)) return;

        try {
            const response = await fetch("{{ route('admin.leads.bulk-destroy') }}", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify({ ids: checked })
            });
            if (response.ok) window.location.reload();
            else showToast("Erro ao excluir em lote.", "error");
        } catch (err) {
            showToast("Erro de conexão ao excluir.", "error");
        }
    }
</script>
@endsection
