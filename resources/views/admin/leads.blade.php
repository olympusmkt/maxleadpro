@extends('layouts.admin')

@section('title', 'Gerenciar Leads')
@section('header_title', 'Gerenciar Leads')

@section('styles')
<style>
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .badge-generic {
        background: rgba(245, 158, 11, 0.15);
        color: #F59E0B;
    }
    .badge-custom {
        background: rgba(16, 185, 129, 0.15);
        color: #10B981;
    }
    .badge-none {
        background: rgba(239, 68, 68, 0.15);
        color: #EF4444;
    }
    .aqc-meter {
        width: 100%;
        height: 6px;
        background: rgba(255,255,255,0.05);
        border-radius: 3px;
        overflow: hidden;
        margin-top: 4px;
    }
    .aqc-fill {
        height: 100%;
        border-radius: 3px;
    }
</style>
@endsection

@section('content')
    <div class="card">
        <!-- Top Bar Actions and Filters -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.2rem; font-weight: 600;">Leads Qualificados</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.25rem;">
                    Varra, filtre e priorize leads baseando-se no preenchimento de perfil (AQC) e presença digital.
                </p>
            </div>
            
            <div style="display: flex; gap: 1rem; align-items: center;">
                <div id="bulkActionsContainer" style="display: none; align-items: center; gap: 0.5rem; background: rgba(239, 68, 68, 0.1); padding: 0.25rem 0.5rem; border-radius: 8px;">
                    <span id="bulkCount" style="font-weight: 600; color: var(--danger); font-size: 0.85rem; margin-left: 0.5rem;">0 selecionados</span>
                    <button type="button" class="btn btn-danger" style="padding: 0.4rem 0.75rem; font-size: 0.75rem;" onclick="executeBulkDelete()">Excluir</button>
                </div>
                
                <!-- Export to CSV using request parameters -->
                <a href="{{ route('admin.leads.export', request()->query()) }}" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Exportar CSV Filtrado
                </a>
            </div>
        </div>

        @if($batchIdFilter)
            <div class="alert alert-info" style="background: rgba(6, 182, 212, 0.15); border: 1px solid rgba(6, 182, 212, 0.3); color: var(--accent); margin-bottom: 2rem;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                </svg>
                Mostrando resultados exclusivamente da Sessão de Busca: <strong>{{ $batchIdFilter }}</strong>
                <a href="{{ route('admin.leads') }}" style="margin-left: auto; color: var(--text-primary); text-decoration: underline; font-size: 0.85rem;">Remover Filtro</a>
            </div>
        @endif

        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.leads') }}" style="margin-bottom: 2.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 2rem;">
            @if($batchIdFilter)
                <input type="hidden" name="batch_id" value="{{ $batchIdFilter }}">
            @endif
            <!-- General search bar -->
            <div class="form-group">
                <label class="form-label">Busca Rápida (Nome, E-mail, Endereço, Fone...)</label>
                <input type="text" name="search" class="form-control" placeholder="Buscar..." value="{{ $searchQuery }}">
            </div>

            <!-- Parameters Grid -->
            <div class="filter-grid">
                <!-- Ramo/Nicho -->
                <div>
                    <label class="form-label">Nicho / Categoria</label>
                    <select name="niche" class="form-control">
                        <option value="">Todos os nichos</option>
                        @foreach($niches as $n)
                            <option value="{{ $n }}" {{ $nicheFilter == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- DDD -->
                <div>
                    <label class="form-label">DDD (Código de Área)</label>
                    <select name="ddd" class="form-control">
                        <option value="">Todos os DDDs</option>
                        @foreach($ddds as $d)
                            <option value="{{ $d }}" {{ $dddFilter == $d ? 'selected' : '' }}>({{ $d }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Website Type -->
                <div>
                    <label class="form-label" style="color: var(--accent); font-weight: 600;">Website (Prioridade)</label>
                    <select name="website_type" class="form-control" style="border-color: rgba(6, 182, 212, 0.4);">
                        <option value="">Presença digital total</option>
                        <option value="no_or_generic" {{ $websiteTypeFilter == 'no_or_generic' ? 'selected' : '' }}>(Prioridade) Sem site ou site genérico</option>
                        <option value="none" {{ $websiteTypeFilter == 'none' ? 'selected' : '' }}>Sem Website</option>
                        <option value="generic" {{ $websiteTypeFilter == 'generic' ? 'selected' : '' }}>Website Genérico (Wix, Linktree, etc)</option>
                        <option value="custom" {{ $websiteTypeFilter == 'custom' ? 'selected' : '' }}>Website Próprio / Customizado</option>
                    </select>
                </div>

                <!-- AQC range -->
                <div>
                    <label class="form-label">AQC Mínimo (%)</label>
                    <input type="number" name="aqc_min" class="form-control" placeholder="Ex: 20" min="0" max="100" value="{{ $aqcMinFilter }}">
                </div>

                <div>
                    <label class="form-label">AQC Máximo (%)</label>
                    <input type="number" name="aqc_max" class="form-control" placeholder="Ex: 80" min="0" max="100" value="{{ $aqcMaxFilter }}">
                </div>

                <!-- Sorting -->
                <div>
                    <label class="form-label">Ordenar Resultados</label>
                    <select name="sort" class="form-control">
                        <option value="name_asc" {{ $sortFilter == 'name_asc' ? 'selected' : '' }}>Nome (A-Z)</option>
                        <option value="aqc_desc" {{ $sortFilter == 'aqc_desc' ? 'selected' : '' }}>Aquecimento (Maior AQC)</option>
                        <option value="aqc_asc" {{ $sortFilter == 'aqc_asc' ? 'selected' : '' }}>Aquecimento (Menor AQC)</option>
                        <option value="date_desc" {{ $sortFilter == 'date_desc' ? 'selected' : '' }}>Data de Captura (Recentes)</option>
                    </select>
                </div>
            </div>

            <!-- Action buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                @if($searchQuery || $queryFilter || $nicheFilter || $dddFilter || $websiteTypeFilter || $aqcMinFilter || $aqcMaxFilter)
                    <a href="{{ route('admin.leads') }}" class="btn btn-secondary">
                        Limpar Todos Filtros
                    </a>
                @endif
                <button type="submit" class="btn btn-primary" style="padding: 0.85rem 2.5rem;">
                    Aplicar Parâmetros de Busca
                </button>
            </div>
        </form>

        <!-- Leads Table -->
        @if($leads->isEmpty())
            <div style="text-align: center; padding: 4rem 1rem; color: var(--text-secondary);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 48px; height: 48px; margin: 0 auto 1.5rem; opacity: 0.4; color: var(--accent);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <div style="font-size: 1.1rem; font-weight: 600; color: var(--text-primary);">Nenhum lead com estes parâmetros</div>
                <p style="font-size: 0.9rem; margin-top: 0.5rem;">Tente reajustar os limites de AQC, remover filtros de DDD ou selecionar outro nicho.</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleAllCheckboxes(this)" style="cursor: pointer;">
                            </th>
                            <th>Empresa</th>
                            <th>Nicho</th>
                            <th style="text-align: center;">DDD</th>
                            <th style="width: 140px;">AQC (Completo)</th>
                            <th>Telefone</th>
                            <th>Website</th>
                            <th>E-mail</th>
                            <th>Timestamps</th>
                            <th>Endereço</th>
                            <th style="text-align: right;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                            <tr style="cursor: pointer; transition: background 0.2s;" onclick="if(!event.target.closest('button') && !event.target.closest('a') && !event.target.closest('input')) openUnifiedPanel({{ $lead->id }})">
                                <td style="text-align: center;" onclick="event.stopPropagation()">
                                    <input type="checkbox" class="lead-checkbox" value="{{ $lead->id }}" onchange="updateBulkUI()" style="cursor: pointer;">
                                </td>
                                <!-- Empresa -->
                                <td style="font-weight: 600; color: var(--text-primary); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $lead->name }}
                                </td>
                                <!-- Nicho -->
                                <td>
                                    <span class="badge badge-info">{{ $lead->niche }}</span>
                                </td>
                                <!-- DDD -->
                                <td style="text-align: center; font-weight: 700; color: var(--accent);">
                                    {{ $lead->ddd ?: '-' }}
                                </td>
                                <!-- AQC -->
                                <td>
                                    @php
                                        if ($lead->aqc >= 80) { $aqcColor = 'var(--success)'; $pulseClass = 'pulse'; }
                                        elseif ($lead->aqc >= 50) { $aqcColor = 'var(--info)'; $pulseClass = ''; }
                                        else { $aqcColor = 'var(--danger)'; $pulseClass = ''; }
                                    @endphp
                                    <div class="{{ $pulseClass }}" style="display: flex; justify-content: space-between; font-size: 0.8rem; font-weight: 600; color: {{ $aqcColor }}; width: 100%;">
                                        <span>AQC</span>
                                        <span>{{ $lead->aqc }}%</span>
                                    </div>
                                    <div class="aqc-meter">
                                        <div class="aqc-fill" style="width: {{ $lead->aqc }}%; background-color: {{ $aqcColor }};"></div>
                                    </div>
                                </td>
                                <!-- Telefone -->
                                <td style="white-space: nowrap; font-size: 0.9rem;">
                                    {{ $lead->phone ?: 'N/A' }}
                                </td>
                                <!-- Website Type & Link -->
                                <td style="font-size: 0.9rem;">
                                    @if($lead->website_type === 'none')
                                        <span class="badge badge-none">Sem Site</span>
                                    @elseif($lead->website_type === 'generic')
                                        <span class="badge badge-generic" title="{{ $lead->website }}">Genérico</span>
                                        <a href="{{ $lead->website }}" target="_blank" style="color: var(--text-secondary); font-size: 0.75rem; display: block; text-decoration: underline; margin-top: 2px;">Link</a>
                                    @else
                                        <span class="badge badge-custom" title="{{ $lead->website }}">Customizado</span>
                                        <a href="{{ $lead->website }}" target="_blank" style="color: var(--accent); font-size: 0.75rem; display: block; text-decoration: underline; margin-top: 2px;">Link</a>
                                    @endif
                                </td>
                                <!-- E-mail -->
                                <td style="font-size: 0.9rem;">
                                    @if($lead->email)
                                        <span style="color: var(--success); font-weight: 600;">{{ $lead->email }}</span>
                                    @else
                                        <span style="color: var(--text-secondary); font-style: italic;">N/A</span>
                                    @endif
                                </td>
                                <!-- Timestamps -->
                                <td style="font-size: 0.8rem; line-height: 1.3;">
                                    <div title="Data de Captura">
                                        <i class="fas fa-search" style="color: var(--accent); margin-right: 4px; width: 12px; text-align: center;"></i> 
                                        {{ $lead->created_at->format('d/m H:i') }}
                                    </div>
                                    <div title="Última Interação" style="color: var(--text-secondary); margin-top: 2px;">
                                        <i class="fas fa-clock" style="margin-right: 4px; width: 12px; text-align: center;"></i> 
                                        {{ $lead->updated_at->format('d/m H:i') }}
                                    </div>
                                </td>
                                <!-- Endereço -->
                                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.85rem;" title="{{ $lead->address }}">
                                    {{ $lead->address ?: 'N/A' }}
                                </td>
                                <!-- Ações -->
                                <td style="text-align: right;">
                                    <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" class="secure-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-delete-secure" style="padding: 0.4rem 0.75rem; border-radius: 6px; font-size: 0.75rem;">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            Remover
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Grid -->
            <div class="pagination-container">
                <div style="font-size: 0.85rem; color: var(--text-secondary);">
                    Exibindo {{ $leads->firstItem() }} a {{ $leads->lastItem() }} de {{ $leads->total() }} leads
                </div>
                
                <!-- Simple pagination links -->
                <div style="display: flex; gap: 0.5rem;">
                    @if($leads->onFirstPage())
                        <span class="btn btn-secondary" style="cursor: not-allowed; opacity: 0.5; padding: 0.5rem 1rem;">Anterior</span>
                    @else
                        <a href="{{ $leads->previousPageUrl() }}" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Anterior</a>
                    @endif

                    @if($leads->hasMorePages())
                        <a href="{{ $leads->nextPageUrl() }}" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Próxima</a>
                    @else
                        <span class="btn btn-secondary" style="cursor: not-allowed; opacity: 0.5; padding: 0.5rem 1rem;">Próxima</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
    function toggleAllCheckboxes(source) {
        const checkboxes = document.querySelectorAll('.lead-checkbox');
        checkboxes.forEach(cb => cb.checked = source.checked);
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
            document.getElementById('selectAllCheckbox').checked = false;
        }
    }

    async function executeBulkDelete() {
        const checked = Array.from(document.querySelectorAll('.lead-checkbox:checked')).map(cb => cb.value);
        if (checked.length === 0) return;
        
        if (confirm(`Atenção: Você está prestes a excluir ${checked.length} leads permanentemente. Continuar?`)) {
            try {
                const response = await fetch("{{ route('admin.leads.bulk-destroy') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ ids: checked })
                });

                if (response.ok) {
                    window.location.reload();
                } else {
                    alert("Erro ao excluir em lote.");
                }
            } catch (err) {
                alert("Erro de conexão ao excluir.");
            }
        }
    }
</script>
@endsection
