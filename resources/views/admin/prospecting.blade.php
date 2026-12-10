@extends('layouts.admin')

@section('title', 'Funil & Prospecção (WhatsApp)')
@section('header_title', 'Funil de Prospecção')
@section('header_subtitle', 'Arraste os cards entre fases, dispare abordagens inteligentes com Spintax e acompanhe a evolução do lead.')

@section('header_actions')
    <a href="{{ route('admin.messages') }}" class="btn btn-secondary btn-sm">
        <i class="fab fa-whatsapp"></i> Templates WhatsApp
    </a>
    <a href="{{ route('admin.prospecting.history') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-clock-rotate-left"></i> Histórico & Follow-up
    </a>
@endsection

@section('styles')
<style>
    .kanban-board {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding-bottom: 1.25rem;
        min-height: 68vh;
        align-items: flex-start;
    }
    .kanban-column {
        flex: 0 0 300px;
        background: linear-gradient(170deg, rgba(28,22,17,0.82), rgba(16,12,9,0.92));
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 0 0.75rem 0.75rem;
        max-height: calc(100vh - 250px);
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        transition: border-color 0.2s, background-color 0.2s;
    }
    .kanban-column.drag-over {
        border-color: var(--primary);
        background: rgba(200,121,74, 0.08);
    }
    .column-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        background: rgba(23,17,13,0.98);
        padding: 0.85rem 0.25rem 0.7rem;
        border-bottom: 1px solid var(--border-color);
        z-index: 10;
    }
    .column-title {
        font-family: var(--font-display);
        font-weight: 400;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-primary);
    }
    .column-count {
        background: rgba(255, 255, 255, 0.08);
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .k-card {
        background: linear-gradient(165deg, rgba(33,25,18,0.92), rgba(20,15,11,0.96));
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0.85rem;
        cursor: grab;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }
    .k-card:hover {
        border-color: rgba(200,121,74, 0.45);
        background: var(--bg-card-hover);
    }
    .k-card.dragging { opacity: 0.45; border-style: dashed; border-color: var(--accent); }
    .btn-wa {
        background: #86B08A;
        color: #0C150D;
        padding: 0.36rem 0.7rem;
        font-size: 0.74rem;
        border-radius: 8px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: var(--transition);
    }
    .btn-wa:hover { filter: brightness(1.08); transform: translateY(-1px); }
    .k-select {
        background: var(--bg-input);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        font-size: 0.72rem;
        padding: 0.28rem 0.4rem;
        border-radius: 6px;
        max-width: 118px;
    }
</style>
@endsection

@section('content')
<div class="page-stack">
    <div class="metric-strip" style="margin-bottom: 1.25rem;">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-value">{{ $stats['total'] }}</div>
                <div class="stat-label">Leads no Funil</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--warning-soft); color: var(--warning);"><i class="fas fa-comments"></i></div>
            <div>
                <div class="stat-value">{{ $stats['active'] }}</div>
                <div class="stat-label">Em Negociação Ativa</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--accent-soft); color: var(--accent);"><i class="fas fa-globe"></i></div>
            <div>
                <div class="stat-value">{{ $stats['with_pages'] }}</div>
                <div class="stat-label">Com Página Pronta</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--success-soft); color: var(--success);"><i class="fas fa-circle-check"></i></div>
            <div>
                <div class="stat-value" style="color: var(--success);">{{ $stats['closed'] }}</div>
                <div class="stat-label">Fechados</div>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="card surface" style="padding: 0.9rem 1.15rem; margin-bottom: 1.25rem;">
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
            <input type="text" id="searchFilter" class="form-control" placeholder="Filtrar empresa..." style="flex:1.5; min-width:180px;" oninput="filterKanbanCards()">
            <select id="nicheFilter" class="form-select" style="flex:1; min-width:150px;" onchange="filterKanbanCards()">
                <option value="">Todos os Nichos</option>
                @foreach($allNiches as $niche)<option value="{{ $niche }}">{{ $niche }}</option>@endforeach
            </select>
            <select id="awarenessFilter" class="form-select" style="flex:1; min-width:170px;" onchange="filterKanbanCards()">
                <option value="">Todos Níveis Consciência</option>
                @foreach($awarenessMeta as $k => $m)<option value="{{ $k }}">{{ $m['label'] }}</option>@endforeach
            </select>
            <select id="dddFilter" class="form-select" style="width:125px;" onchange="filterKanbanCards()">
                <option value="">Todos DDDs</option>
                @foreach($allDDDs as $ddd)<option value="{{ $ddd }}">({{ $ddd }})</option>@endforeach
            </select>
            <select id="minScoreFilter" class="form-select" style="width:135px;" onchange="filterKanbanCards()">
                <option value="0">Score: Todos</option>
                <option value="45">Score ≥ 45</option>
                <option value="65">Score ≥ 65 (A+)</option>
                <option value="80">Score ≥ 80 (S)</option>
            </select>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="kanban-board" id="kanbanBoard">
        @foreach([
            'sem_contato' => ['title' => 'Sem Contato', 'color' => '#9D8D7D'],
            'contato_inicial' => ['title' => 'Contato Inicial', 'color' => '#B99C7E'],
            'respondeu' => ['title' => 'Respondeu', 'color' => '#D0A56B'],
            'processando' => ['title' => 'Processando', 'color' => '#DEA45C'],
            'interesse' => ['title' => 'Interesse', 'color' => '#D98E5F'],
            'proposta_enviada' => ['title' => 'Proposta Enviada', 'color' => '#C8794A'],
            'fechado' => ['title' => 'Fechado', 'color' => '#86B08A']
        ] as $statusKey => $statusData)
            <div class="kanban-column" id="column-{{ $statusKey }}"
                 ondragover="event.preventDefault()"
                 ondragenter="this.classList.add('drag-over')"
                 ondragleave="if(!this.contains(event.relatedTarget)) this.classList.remove('drag-over')"
                 ondrop="handleDrop(event, '{{ $statusKey }}')">
                <div class="column-header">
                    <span class="column-title" style="color: {{ $statusData['color'] }};">
                        <span style="width: 9px; height: 9px; border-radius: 50%; background: {{ $statusData['color'] }};"></span>
                        {{ $statusData['title'] }}
                    </span>
                    <span class="column-count" id="count-{{ $statusKey }}">{{ $board[$statusKey]->count() }}</span>
                </div>

                @foreach($board[$statusKey] as $lead)
                    @php
                        $tMeta = $lead->tier_meta;
                        $aMeta = $lead->awareness_meta;
                        $firstPage = $lead->generatedPages->first();
                    @endphp
                    <div class="k-card" id="card-{{ $lead->id }}"
                         draggable="true"
                         ondragstart="dragStart(event, {{ $lead->id }}, '{{ $statusKey }}')"
                         data-name="{{ strtolower($lead->name) }}"
                         data-niche="{{ $lead->niche }}"
                         data-ddd="{{ $lead->ddd }}"
                         data-score="{{ $lead->profile_score }}"
                         data-awareness="{{ $lead->awareness_level }}"
                         data-status="{{ $statusKey }}"
                         onclick="if(event.target.closest('button') || event.target.closest('select') || event.target.closest('a') || event.target.closest('form')) return; openUnifiedPanel({{ $lead->id }});">

                        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
                            <div style="font-weight:700; font-size:0.9rem; color:var(--text-primary); line-height:1.3;">{{ $lead->name }}</div>
                            <span class="tier-badge" style="width:24px; height:24px; font-size:0.72rem; background:{{ $tMeta['bg'] }}; color:{{ $tMeta['color'] }};" title="Score {{ $lead->profile_score }}/100">{{ $lead->priority_tier ?: 'C' }}</span>
                        </div>

                        <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                            <span class="badge badge-info" style="font-size:0.68rem;">{{ $lead->niche ?: 'Geral' }}</span>
                            <span class="badge" style="font-size:0.68rem; background:{{ $aMeta['bg'] }}; color:{{ $aMeta['color'] }};">{{ $aMeta['short'] }}</span>
                            @if($firstPage)
                                <a href="{{ route('admin.page-generator.preview', $firstPage->id) }}" target="_blank" class="badge badge-primary" style="font-size:0.68rem;" title="Abrir LP Gerada">
                                    <i class="fas fa-globe"></i> LP Pronta
                                </a>
                            @endif
                        </div>

                        @if($lead->whatsapp_last_contact_at)
                            <div style="font-size:0.72rem; color:var(--text-muted);">
                                <i class="fas fa-clock"></i> Contato: {{ $lead->whatsapp_last_contact_at->format('d/m H:i') }}
                            </div>
                        @endif

                        <div style="display:flex; justify-content:space-between; align-items:center; gap:0.4rem; padding-top:0.55rem; border-top:1px solid var(--border-color);">
                            @if($lead->phone)
                                <button type="button" class="btn-wa" onclick="openDynamicWhatsApp({{ $lead->id }})">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </button>
                            @else
                                <span style="font-size:0.72rem; color:var(--text-muted);">Sem telefone</span>
                            @endif

                            <select class="k-select" onchange="ajaxUpdateStatus({{ $lead->id }}, this.value)">
                                @foreach(['sem_contato'=>'Sem Contato','contato_inicial'=>'Inicial','respondeu'=>'Respondeu','processando'=>'Processando','interesse'=>'Interesse','proposta_enviada'=>'Proposta','fechado'=>'Fechado'] as $sk => $sl)
                                    <option value="{{ $sk }}" {{ $lead->prospecting_status === $sk ? 'selected' : '' }}>{{ $sl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
    let draggedId = null;

    function dragStart(ev, id) {
        draggedId = id;
        ev.dataTransfer.setData('text/plain', id);
        document.getElementById('card-' + id)?.classList.add('dragging');
    }

    document.addEventListener('dragend', () => {
        if (draggedId) document.getElementById('card-' + draggedId)?.classList.remove('dragging');
    });

    function handleDrop(ev, newStatus) {
        ev.preventDefault();
        ev.currentTarget.classList.remove('drag-over');
        if (!draggedId) return;
        const card = document.getElementById('card-' + draggedId);
        if (card && card.dataset.status !== newStatus) {
            ajaxUpdateStatus(draggedId, newStatus);
        }
        draggedId = null;
    }

    async function ajaxUpdateStatus(leadId, newStatus) {
        const card = document.getElementById('card-' + leadId);
        const oldStatus = card?.dataset.status;
        if (!card || oldStatus === newStatus) return;

        try {
            const res = await fetch("{{ route('admin.prospecting.update-status') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ lead_id: leadId, status: newStatus })
            });
            const data = await res.json();
            if (res.ok && data.status === 'success') {
                const newCol = document.getElementById('column-' + newStatus);
                newCol.appendChild(card);
                card.dataset.status = newStatus;
                card.querySelector('.k-select').value = newStatus;
                recountColumns();
                showToast(data.message || 'Status atualizado!', 'success');

                if (newStatus === 'proposta_enviada') {
                    setTimeout(() => openUnifiedPanel(leadId, 'financeiro'), 350);
                } else if (newStatus === 'fechado') {
                    setTimeout(() => openUnifiedPanel(leadId, 'gerador'), 350);
                }
            } else {
                showToast(data.message || 'Erro ao mover lead.', 'error');
            }
        } catch (err) {
            showToast('Erro de conexão.', 'error');
        }
    }

    async function openDynamicWhatsApp(leadId) {
        try {
            const res = await fetch(`/admin/prospecting/get-whatsapp-link/${leadId}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            const data = await res.json();
            if (res.ok && data.status === 'success') {
                window.open(data.url, '_blank');
                const card = document.getElementById('card-' + leadId);
                if (card && data.prospecting_status && card.dataset.status !== data.prospecting_status) {
                    const col = document.getElementById('column-' + data.prospecting_status);
                    if (col) {
                        col.appendChild(card);
                        card.dataset.status = data.prospecting_status;
                        card.querySelector('.k-select').value = data.prospecting_status;
                        recountColumns();
                    }
                }
                showToast('Mensagem personalizada gerada e contato registrado!', 'success');
            } else {
                showToast(data.message || 'Erro ao gerar link WhatsApp.', 'error');
            }
        } catch (e) {
            showToast('Erro de conexão ao gerar link WhatsApp.', 'error');
        }
    }

    function filterKanbanCards() {
        const q = (document.getElementById('searchFilter').value || '').toLowerCase().trim();
        const niche = document.getElementById('nicheFilter').value;
        const aw = document.getElementById('awarenessFilter').value;
        const ddd = document.getElementById('dddFilter').value;
        const minScore = parseInt(document.getElementById('minScoreFilter').value) || 0;

        document.querySelectorAll('.k-card').forEach(card => {
            let show = true;
            if (q && !card.dataset.name.includes(q)) show = false;
            if (niche && card.dataset.niche !== niche) show = false;
            if (aw && card.dataset.awareness !== aw) show = false;
            if (ddd && card.dataset.ddd !== ddd) show = false;
            if ((parseInt(card.dataset.score) || 0) < minScore) show = false;
            card.style.display = show ? 'flex' : 'none';
        });
        recountColumns();
    }

    function recountColumns() {
        document.querySelectorAll('.kanban-column').forEach(col => {
            const key = col.id.replace('column-', '');
            const visible = col.querySelectorAll('.k-card:not([style*="display: none"])').length;
            const el = document.getElementById('count-' + key);
            if (el) el.innerText = visible;
        });
    }
</script>
@endsection
