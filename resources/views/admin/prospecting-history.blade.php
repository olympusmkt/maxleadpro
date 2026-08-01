@extends('layouts.admin')

@section('title', 'Histórico de Prospecção')
@section('header_title', 'Histórico de Prospecção')

@section('styles')
<style>
    .timeline {
        position: relative;
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem 0;
    }
    .timeline::after {
        content: '';
        position: absolute;
        width: 2px;
        background: var(--border-color);
        top: 0;
        bottom: 0;
        left: 31px;
    }
    .timeline-item {
        padding: 1rem 0 2rem 4.5rem;
        position: relative;
    }
    .timeline-badge {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--bg-main);
        border: 4px solid var(--accent);
        position: absolute;
        left: 24px;
        top: 20px;
        z-index: 10;
        box-shadow: 0 0 10px var(--primary-glow);
    }
    .timeline-badge.status-shift {
        border-color: #A855F7; /* Purple */
    }
    .timeline-badge.wa-click {
        border-color: #25D366; /* Green */
    }
    .timeline-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 1.25rem;
        backdrop-filter: blur(10px);
    }
    .timeline-time {
        font-size: 0.8rem;
        color: var(--text-secondary);
        font-weight: 500;
        margin-bottom: 0.5rem;
        display: block;
    }
    .timeline-lead-name {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 1.05rem;
        margin-bottom: 0.25rem;
        display: inline-block;
    }
    .timeline-desc {
        font-size: 0.95rem;
        color: #A2B0C4;
        line-height: 1.5;
    }
</style>
@endsection

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h3 style="font-size: 1.2rem; font-weight: 600;">Histórico e Follow-up</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.25rem;">
                    Monitore todas as alterações de status, contatos via WhatsApp e negociações com timestamps precisos.
                </p>
            </div>
            
            <a href="{{ route('admin.prospecting') }}" class="btn btn-secondary">
                Voltar ao Kanban
            </a>
        </div>

        @if($activities->isEmpty())
            <div style="text-align: center; padding: 4rem 1rem; color: var(--text-secondary);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.4;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Nenhuma alteração ou atividade foi registrada ainda.
            </div>
        @else
            <div class="timeline">
                @foreach($activities as $act)
                    <div class="timeline-item">
                        @php
                            $badgeClass = '';
                            if (str_contains($act->description, 'WhatsApp')) {
                                $badgeClass = 'wa-click';
                            } elseif (str_contains($act->description, 'Status')) {
                                $badgeClass = 'status-shift';
                            }
                        @endphp
                        <div class="timeline-badge {{ $badgeClass }}"></div>
                        
                        <div class="timeline-card">
                            <span class="timeline-time">
                                {{ $act->created_at->format('d/m/Y H:i') }} ({{ $act->created_at->diffForHumans() }})
                            </span>
                            
                            @if($act->lead)
                                <a href="{{ route('admin.leads', ['search' => $act->lead->name]) }}" class="timeline-lead-name">
                                    {{ $act->lead->name }}
                                </a>
                            @else
                                <span class="timeline-lead-name" style="color: var(--danger);">Lead Removido</span>
                            @endif
                            
                            <p class="timeline-desc">{{ $act->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Grid -->
            <div class="pagination-container" style="max-width: 800px; margin: 0 auto;">
                <div style="font-size: 0.85rem; color: var(--text-secondary);">
                    Exibindo {{ $activities->firstItem() }} a {{ $activities->lastItem() }} de {{ $activities->total() }} registros
                </div>
                
                <div style="display: flex; gap: 0.5rem;">
                    @if($activities->onFirstPage())
                        <span class="btn btn-secondary" style="cursor: not-allowed; opacity: 0.5; padding: 0.5rem 1rem;">Anterior</span>
                    @else
                        <a href="{{ $activities->previousPageUrl() }}" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Anterior</a>
                    @endif

                    @if($activities->hasMorePages())
                        <a href="{{ $activities->nextPageUrl() }}" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Próxima</a>
                    @else
                        <span class="btn btn-secondary" style="cursor: not-allowed; opacity: 0.5; padding: 0.5rem 1rem;">Próxima</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
