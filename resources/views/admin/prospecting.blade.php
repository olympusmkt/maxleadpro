@extends('layouts.admin')

@section('title', 'Prospecção (WhatsApp)')
@section('header_title', 'Prospecção (WhatsApp)')

@section('styles')
<style>
    /* Styling scrollbars for premium look */
    .kanban-board::-webkit-scrollbar {
        height: 8px;
    }
    .kanban-board::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 4px;
    }
    .kanban-board::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
    }
    .kanban-board::-webkit-scrollbar-thumb:hover {
        background: var(--primary);
    }
    
    .kanban-column::-webkit-scrollbar {
        width: 6px;
    }
    .kanban-column::-webkit-scrollbar-track {
        background: transparent;
    }
    .kanban-column::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 3px;
    }
    .kanban-column::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .kanban-board {
        display: flex;
        gap: 1.25rem;
        overflow-x: auto;
        padding-bottom: 1.5rem;
        min-height: 72vh;
        align-items: flex-start;
        cursor: grab;
        width: 100%;
    }
    .kanban-board:active {
        cursor: grabbing;
    }
    .kanban-column {
        flex: 0 0 320px;
        background: rgba(22, 28, 45, 0.85); /* Mais opaco para suportar o header sólido */
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 0 1.25rem 1.25rem 1.25rem;
        max-height: calc(100vh - 210px);
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    @keyframes led-pulse {
        0% { box-shadow: 0 0 5px var(--primary), inset 0 0 5px var(--primary); border-color: var(--primary); }
        50% { box-shadow: 0 0 20px var(--primary), inset 0 0 15px var(--primary); border-color: #A78BFA; }
        100% { box-shadow: 0 0 5px var(--primary), inset 0 0 5px var(--primary); border-color: var(--primary); }
    }

    .kanban-column.drag-over {
        background: rgba(139, 92, 246, 0.1);
        border-color: var(--primary);
        animation: led-pulse 1.2s infinite;
    }
    .column-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
        position: sticky;
        top: 0;
        background: #101421; /* Cor sólida combinando com a coluna para tampar o card no scroll */
        padding: 1.25rem 0 1rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        z-index: 10;
    }
    .column-title {
        font-weight: 700;
        font-size: 1.05rem;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .column-count {
        background: rgba(255, 255, 255, 0.08);
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .lead-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1rem;
        cursor: grab;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .lead-card:active {
        cursor: grabbing;
    }
    .lead-card.dragging {
        opacity: 0.4;
        border-style: dashed;
        border-color: var(--accent);
    }
    .lead-card-title {
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-primary);
        word-break: break-word;
    }
    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid rgba(255, 255, 255, 0.03);
        padding-top: 0.75rem;
        margin-top: 0.25rem;
    }
    .btn-wa {
        background: #25D366;
        color: white;
        padding: 0.4rem 0.75rem;
        font-size: 0.75rem;
        border-radius: 6px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        text-decoration: none;
        box-shadow: 0 4px 10px rgba(37, 211, 102, 0.3);
        transition: var(--transition);
    }
    .btn-wa:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(37, 211, 102, 0.5);
    }
    .status-select {
        background: rgba(30, 41, 59, 0.7);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        font-size: 0.75rem;
        padding: 0.25rem;
        border-radius: 4px;
        outline: none;
        cursor: pointer;
        width: 110px;
    }
    .status-select:focus {
        border-color: var(--accent);
    }
</style>
@endsection

@section('content')
    <!-- Prospecção Overview -->
    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); margin-bottom: 2rem;">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(6, 182, 212, 0.15); color: var(--accent);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0 1 10.089 20.5a11.378 11.378 0 0 1-4.94-1.27v-.22c0-1.568.893-2.93 2.2-3.534A10.07 10.07 0 0 1 10 15c1.486 0 2.89.32 4.159.896 1.307.604 2.2 1.966 2.2 3.534v.22z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['total'] }}</div>
                <div class="stat-label">Leads Totais</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #F59E0B;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['active'] }}</div>
                <div class="stat-label">Contatos em Prospecção</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: var(--success);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                </svg>
            </div>
            <div>
                <div class="stat-value" style="color: var(--success);">{{ $stats['closed'] }}</div>
                <div class="stat-label">Contratos Fechados</div>
            </div>
        </div>
    </div>

    <!-- Dynamic Kanban Filters -->
    <div class="card" style="margin-bottom: 2rem; padding: 1.25rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; flex: 1;">
                <input type="text" id="searchFilter" class="form-control" placeholder="Buscar por empresa..." style="max-width: 260px;" onkeyup="filterKanbanCards()">
                
                <select id="nicheFilter" class="form-control" style="max-width: 180px;" onchange="filterKanbanCards()">
                    <option value="">Todos os Nichos</option>
                    @foreach($allNiches as $niche)
                        <option value="{{ $niche }}">{{ $niche }}</option>
                    @endforeach
                </select>

                <select id="dddFilter" class="form-control" style="max-width: 120px;" onchange="filterKanbanCards()">
                    <option value="">Todos DDDs</option>
                    @foreach($allDDDs as $ddd)
                        <option value="{{ $ddd }}">{{ $ddd }}</option>
                    @endforeach
                </select>

                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 0.8rem; color: var(--text-secondary); white-space: nowrap;">Min AQC:</span>
                    <select id="minAqcFilter" class="form-control" style="width: 80px;" onchange="filterKanbanCards()">
                        <option value="0">0%</option>
                        <option value="40">40%</option>
                        <option value="60">60%</option>
                        <option value="80">80%</option>
                        <option value="100">100%</option>
                    </select>
                </div>
            </div>

            <a href="{{ route('admin.prospecting.history') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Histórico & Follow-up
            </a>
        </div>
    </div>

    <!-- Kanban Board Scroll Wrapper -->
    <div class="kanban-board" id="kanbanBoard">
        
        <!-- Status Columns -->
        @foreach([
            'sem_contato' => ['title' => 'Sem Contato', 'color' => '#94A3B8'],
            'contato_inicial' => ['title' => 'Contato Inicial', 'color' => '#38BDF8'],
            'respondeu' => ['title' => 'Respondeu', 'color' => '#F59E0B'],
            'processando' => ['title' => 'Processando', 'color' => '#A855F7'],
            'interesse' => ['title' => 'Interesse', 'color' => '#EC4899'],
            'proposta_enviada' => ['title' => 'Proposta Enviada', 'color' => '#06B6D4'],
            'fechado' => ['title' => 'Fechado', 'color' => '#10B981']
        ] as $statusKey => $statusData)
            
            <div class="kanban-column" id="column-{{ $statusKey }}" ondragover="allowDrop(event)" ondragenter="dragEnter(event)" ondragleave="dragLeave(event)" ondrop="handleDrop(event, '{{ $statusKey }}', '{{ $statusData['title'] }}')">
                <div class="column-header">
                    <span class="column-title" style="color: {{ $statusData['color'] }};">
                        <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: {{ $statusData['color'] }};"></span>
                        {{ $statusData['title'] }}
                    </span>
                    <span class="column-count" id="count-{{ $statusKey }}">
                        {{ $board[$statusKey]->count() }}
                    </span>
                </div>

                @if($board[$statusKey]->isEmpty())
                    <div class="no-leads-placeholder" style="text-align: center; padding: 2rem 0; font-size: 0.8rem; color: rgba(255,255,255,0.05); font-style: italic;">
                        Nenhum lead aqui
                    </div>
                @else
                    @foreach($board[$statusKey] as $lead)
                        <div class="lead-card" id="card-{{ $lead->id }}" draggable="true" ondragstart="dragStart(event, '{{ $lead->id }}', '{{ addslashes($lead->name) }}', '{{ $statusKey }}', '{{ $statusData['title'] }}')" data-niche="{{ $lead->niche }}" data-ddd="{{ $lead->ddd }}" data-aqc="{{ $lead->aqc }}" data-status="{{ $statusKey }}" onclick="if(event.target.closest('button') || event.target.closest('select') || event.target.closest('form')) return; openUnifiedPanel({{ $lead->id }});">
                            <div class="lead-card-title">{{ $lead->name }}</div>
                            
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                <span class="badge badge-info" style="font-size: 0.7rem; padding: 2px 6px;">
                                    {{ $lead->niche }}
                                </span>
                                
                                @php
                                    $pulseClass = $lead->aqc >= 80 ? 'pulse' : '';
                                    $aqcBg = $lead->aqc >= 80 ? 'rgba(34, 197, 94, 0.15)' : ($lead->aqc >= 50 ? 'rgba(59, 130, 246, 0.15)' : 'rgba(239, 68, 68, 0.15)');
                                    $aqcColor = $lead->aqc >= 80 ? 'var(--success)' : ($lead->aqc >= 50 ? 'var(--info)' : 'var(--danger)');
                                @endphp
                                <span class="badge {{ $pulseClass }}" style="font-size: 0.7rem; padding: 2px 6px; background: {{ $aqcBg }}; color: {{ $aqcColor }};">
                                    AQC {{ $lead->aqc }}%
                                </span>
                            </div>

                            @if($lead->whatsapp_last_contact_at)
                                <div style="font-size: 0.75rem; color: var(--text-secondary);">
                                    Último contato: <span style="font-weight: 500;">{{ $lead->whatsapp_last_contact_at->format('d/m H:i') }}</span>
                                </div>
                            @endif

                            <div class="card-footer" style="display: flex; gap: 0.5rem; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                                <!-- WhatsApp Prospect Action -->
                                @if($lead->phone)
                                    <button onclick="openDynamicWhatsApp({{ $lead->id }})" class="btn-wa" style="border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 0.25rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16" style="width: 12px; height: 12px;">
                                            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.907h.003c4.368 0 7.926-3.559 7.93-7.932a7.896 7.896 0 0 0-2.333-5.632zM7.994 14.56a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.69-4.98c-.203-.101-1.201-.593-1.388-.66-.186-.07-.322-.102-.457.102-.136.204-.527.66-.646.797-.119.137-.238.154-.44.053-.203-.101-.856-.315-1.628-.992-.6-.537-1.006-1.2-1.124-1.402-.119-.203-.012-.313.09-.414.09-.09.202-.238.303-.357.1-.12.133-.2.201-.338.067-.139.034-.258-.017-.36-.051-.101-.456-1.1-.625-1.507-.164-.399-.333-.344-.457-.35-.121-.006-.26-.007-.398-.007-.139 0-.365.052-.556.26-.191.208-.73.712-.73 1.737 0 1.025.746 2.015.85 2.152.104.137 1.467 2.24 3.553 3.14.496.214.883.342 1.185.438.502.158.96.135 1.32.083.402-.058 1.202-.491 1.372-.967.17-.478.17-.887.12-.967-.051-.08-.19-.136-.393-.236z"/>
                                        </svg>
                                        WhatsApp
                                    </button>
                                @else
                                    <span style="font-size: 0.75rem; color: var(--text-secondary);">Sem Fone</span>
                                @endif

                                <div style="display: flex; gap: 0.5rem; align-items: center;">
                                    <select onchange="updateLeadStatus({{ $lead->id }}, this.value)" class="status-select">
                                        <option value="sem_contato" {{ $lead->prospecting_status === 'sem_contato' ? 'selected' : '' }}>Sem Contato</option>
                                        <option value="contato_inicial" {{ $lead->prospecting_status === 'contato_inicial' ? 'selected' : '' }}>Contato Inicial</option>
                                        <option value="respondeu" {{ $lead->prospecting_status === 'respondeu' ? 'selected' : '' }}>Respondeu</option>
                                        <option value="processando" {{ $lead->prospecting_status === 'processando' ? 'selected' : '' }}>Processando</option>
                                        <option value="interesse" {{ $lead->prospecting_status === 'interesse' ? 'selected' : '' }}>Interesse</option>
                                        <option value="proposta_enviada" {{ $lead->prospecting_status === 'proposta_enviada' ? 'selected' : '' }}>Proposta Enviada</option>
                                        <option value="fechado" {{ $lead->prospecting_status === 'fechado' ? 'selected' : '' }}>Fechado</option>
                                    </select>
                                    
                                    <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" class="secure-delete-form" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-secure" style="background: none; border: none; color: var(--danger); cursor: pointer; padding: 0.25rem;">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            
        @endforeach

    </div>

    <!-- Confirmation Modal -->
    <div id="confirmationModal" style="display: none; position: fixed; inset: 0; background: rgba(11, 15, 25, 0.85); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(8px);">
        <div class="card" style="max-width: 480px; width: 100%; margin: 1rem; border-color: var(--primary); box-shadow: 0 0 40px var(--primary-glow);">
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; color: var(--accent);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 24px; height: 24px; color: var(--accent);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5A5.25 5.25 0 0 0 22 11.25V10.5" />
                </svg>
                Mover Lead de Status
            </h3>
            
            <p id="modalMessage" style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;">
                Deseja realmente mover o lead...
            </p>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button class="btn btn-secondary" style="padding: 0.6rem 1.5rem;" onclick="closeModal()">
                    Cancelar
                </button>
                <button id="confirmMoveBtn" class="btn btn-primary" style="padding: 0.6rem 2rem;">
                    Confirmar e Mover
                </button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Drag and Drop variables
    let draggedId = null;
    let draggedName = '';
    let draggedOldStatusKey = '';
    let draggedOldStatusTitle = '';
    let pendingStatusKey = '';
    let pendingStatusTitle = '';

    // Scroll board horizontally with mouse wheel (when Shift key is pressed)
    const board = document.getElementById('kanbanBoard');
    board.addEventListener('wheel', function(e) {
        if (e.shiftKey && e.deltaY !== 0) {
            // Scroll board horizontally based on wheel scroll
            board.scrollLeft += e.deltaY;
            e.preventDefault();
        }
    });

    // Native HTML5 Drag and Drop handlers
    function dragStart(ev, id, name, oldStatusKey, oldStatusTitle) {
        draggedId = id;
        draggedName = name;
        draggedOldStatusKey = oldStatusKey;
        draggedOldStatusTitle = oldStatusTitle;
        ev.dataTransfer.setData("text/plain", id);
        
        // Add visual dragging class
        document.getElementById(`card-${id}`).classList.add('dragging');
    }

    // Remove dragging style when drop is finished
    document.addEventListener('dragend', function(e) {
        if (draggedId) {
            const el = document.getElementById(`card-${draggedId}`);
            if (el) el.classList.remove('dragging');
        }
    });

    function allowDrop(ev) {
        ev.preventDefault();
    }

    function dragEnter(ev) {
        ev.preventDefault();
        const col = ev.currentTarget;
        if (col && col.classList.contains('kanban-column')) {
            col.classList.add('drag-over');
        }
    }

    function dragLeave(ev) {
        const col = ev.currentTarget;
        if (col && col.classList.contains('kanban-column')) {
            col.classList.remove('drag-over');
        }
    }

    function handleDrop(ev, newStatusKey, newStatusTitle) {
        ev.preventDefault();
        
        // Remove highlight
        const col = ev.currentTarget;
        if (col) col.classList.remove('drag-over');

        if (!draggedId) return;

        // If same column, do nothing
        if (draggedOldStatusKey === newStatusKey) return;

        pendingStatusKey = newStatusKey;
        pendingStatusTitle = newStatusTitle;

        // Open modal
        openConfirmationModal();
    }

    function openConfirmationModal() {
        document.getElementById('modalMessage').innerHTML = `Deseja realmente mover a empresa <strong style="color: var(--text-primary); font-weight: 600;">${draggedName}</strong> de <span style="color: var(--accent); font-weight: 500;">"${draggedOldStatusTitle}"</span> para <span style="color: var(--success); font-weight: 500;">"${pendingStatusTitle}"</span>?`;
        
        const modal = document.getElementById('confirmationModal');
        modal.style.display = 'flex';

        // Bind confirm action
        document.getElementById('confirmMoveBtn').onclick = executeMove;
    }

    function closeModal() {
        document.getElementById('confirmationModal').style.display = 'none';
        
        // Clear variables
        draggedId = null;
        draggedName = '';
        draggedOldStatusKey = '';
        draggedOldStatusTitle = '';
        pendingStatusKey = '';
        pendingStatusTitle = '';
    }

    async function executeMove() {
        if (!draggedId || !pendingStatusKey) return;
        
        const leadId = draggedId;
        const targetStatus = pendingStatusKey;
        
        closeModal();
        await ajaxUpdateStatus(leadId, targetStatus);
    }

    async function ajaxUpdateStatus(leadId, newStatus) {
        try {
            const response = await fetch("{{ route('admin.prospecting.update-status') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    lead_id: leadId,
                    status: newStatus
                })
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                const card = document.getElementById('card-' + leadId);
                const newCol = document.getElementById('column-' + newStatus);
                const oldStatusKey = draggedOldStatusKey || card.getAttribute('data-status');
                
                if (card && newCol && oldStatusKey !== newStatus) {
                    newCol.appendChild(card);
                    card.setAttribute('data-status', newStatus);
                    card.querySelector('.status-select').value = newStatus;
                    
                    // Update counts
                    const oldCountEl = document.getElementById('count-' + oldStatusKey);
                    const newCountEl = document.getElementById('count-' + newStatus);
                    if(oldCountEl) oldCountEl.textContent = Math.max(0, parseInt(oldCountEl.textContent) - 1);
                    if(newCountEl) newCountEl.textContent = parseInt(newCountEl.textContent) + 1;

                    const placeholder = newCol.querySelector('.no-leads-placeholder');
                    if(placeholder) placeholder.style.display = 'none';
                    
                    // Smart Automations (Trigger Side Panel)
                    if (newStatus === 'proposta_enviada') {
                        setTimeout(() => openUnifiedPanel(leadId, 'financeiro'), 400);
                    } else if (newStatus === 'fechado') {
                        setTimeout(() => openUnifiedPanel(leadId, 'gerador'), 400);
                    }
                }
            } else {
                alert('Erro ao atualizar status: ' + (data.message || 'Erro desconhecido.'));
            }
        } catch (err) {
            alert('Erro de conexão ao atualizar status.');
        }
    }

    // Handles dropdown status selectors
    function updateLeadStatus(leadId, newStatus) {
        // Dropdown shifts will also prompt confirmation modal
        draggedId = leadId;
        
        // Find lead name from card title element on page
        const cardEl = document.getElementById(`card-${leadId}`);
        draggedName = cardEl.querySelector('.lead-card-title').textContent.trim();
        
        // We find old column key and title
        const colEl = cardEl.parentElement;
        draggedOldStatusKey = colEl.id.replace('column-', '');
        
        // Extract status title from old column header
        draggedOldStatusTitle = colEl.querySelector('.column-title').textContent.trim();

        // Target new column title based on newStatus value
        const statusMap = {
            'sem_contato': 'Sem Contato',
            'contato_inicial': 'Contato Inicial',
            'respondeu': 'Respondeu',
            'processando': 'Processando',
            'interesse': 'Interesse',
            'proposta_enviada': 'Proposta Enviada',
            'fechado': 'Fechado'
        };

        pendingStatusKey = newStatus;
        pendingStatusTitle = statusMap[newStatus] || newStatus;

        // Open modal
        openConfirmationModal();
    }

    async function openDynamicWhatsApp(leadId) {
        try {
            // 1. Hit the backend to get the dynamic link, update usage count and log contact
            const response = await fetch(`/admin/prospecting/get-whatsapp-link/${leadId}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            });
            const data = await response.json();
            
            if (response.ok && data.status === 'success') {
                // 2. Open WhatsApp in new tab
                window.open(data.url, '_blank');
                
                // 3. Update Status dynamically without reload if it changed
                const card = document.getElementById('card-' + leadId);
                if (card) {
                    const currentStatus = card.getAttribute('data-status');
                    if (data.prospecting_status && currentStatus !== data.prospecting_status) {
                        draggedOldStatusKey = currentStatus;
                        // Fake a move
                        const newCol = document.getElementById('column-' + data.prospecting_status);
                        if (newCol) {
                            newCol.appendChild(card);
                            card.setAttribute('data-status', data.prospecting_status);
                            card.querySelector('.status-select').value = data.prospecting_status;
                            
                            const oldCountEl = document.getElementById('count-' + currentStatus);
                            const newCountEl = document.getElementById('count-' + data.prospecting_status);
                            if(oldCountEl) oldCountEl.textContent = Math.max(0, parseInt(oldCountEl.textContent) - 1);
                            if(newCountEl) newCountEl.textContent = parseInt(newCountEl.textContent) + 1;
                        }
                    }
                }
            } else {
                alert('Erro ao gerar link dinâmico: ' + (data.message || 'Erro desconhecido.'));
            }
        } catch (err) {
            console.error('Erro ao gerar mensagem WhatsApp.', err);
            alert('Erro de conexão ao gerar link dinâmico.');
        }
    }

    // Dynamic Kanban Filter script
    function filterKanbanCards() {
        const query = document.getElementById('searchFilter').value.toLowerCase().trim();
        const niche = document.getElementById('nicheFilter').value;
        const ddd = document.getElementById('dddFilter').value;
        const minAqc = parseInt(document.getElementById('minAqcFilter').value) || 0;

        const cards = document.querySelectorAll('.lead-card');
        
        // Track counts
        const counts = {
            sem_contato: 0,
            contato_inicial: 0,
            respondeu: 0,
            processando: 0,
            interesse: 0,
            proposta_enviada: 0,
            fechado: 0
        };

        cards.forEach(card => {
            const name = card.querySelector('.lead-card-title').textContent.toLowerCase();
            const cardNiche = card.getAttribute('data-niche');
            const cardDdd = card.getAttribute('data-ddd');
            const cardAqc = parseInt(card.getAttribute('data-aqc')) || 0;
            const cardStatus = card.getAttribute('data-status');

            let matches = true;

            if (query && !name.includes(query)) matches = false;
            if (niche && cardNiche !== niche) matches = false;
            if (ddd && cardDdd !== ddd) matches = false;
            if (cardAqc < minAqc) matches = false;

            if (matches) {
                card.style.display = 'flex';
                counts[cardStatus]++;
            } else {
                card.style.display = 'none';
            }
        });

        // Update counts
        for (const [status, count] of Object.entries(counts)) {
            const countEl = document.getElementById(`count-${status}`);
            if (countEl) countEl.textContent = count;
        }
    }
</script>
@endsection
