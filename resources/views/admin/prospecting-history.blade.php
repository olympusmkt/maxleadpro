@extends('layouts.admin')

@section('title', 'Histórico de Prospecção')
@section('header_title', 'Histórico & Follow-up')
@section('header_subtitle', 'Linha do tempo completa de contatos WhatsApp, mudanças de funil e movimentações contratuais.')

@section('header_actions')
    <a href="{{ route('admin.prospecting') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Voltar ao Kanban</a>
@endsection

@section('content')
<div class="page-stack">
    @if($activities->isEmpty())
        <div class="logbook-empty">
            <div class="logbook-empty-copy">
                <span class="surface-kicker">Logbook · prospecção</span>
                <h2>Nenhuma movimentação <em>registrada</em>.</h2>
                <p>
                    Cada contato enviado, cada card movido no funil e cada contrato gerado vira um registro aqui.
                    A linha do tempo é a memória comercial da operação.
                </p>
                <a href="{{ route('admin.prospecting') }}" class="btn btn-primary">
                    <i class="fas fa-columns"></i> Abrir o Kanban
                </a>
            </div>
            <div class="logbook-empty-side">
                <div class="logbook-fact">
                    <span class="method-num">01</span>
                    <div><strong>Contatos</strong><span>Mensagens WhatsApp disparadas por lead.</span></div>
                </div>
                <div class="logbook-fact">
                    <span class="method-num">02</span>
                    <div><strong>Mudanças de fase</strong><span>Quando um card avança ou recua no funil.</span></div>
                </div>
                <div class="logbook-fact">
                    <span class="method-num">03</span>
                    <div><strong>Contratos</strong><span>Propostas criadas e minutas geradas.</span></div>
                </div>
            </div>
        </div>
    @else
        <section class="surface">
            <div class="surface-head">
                <div>
                    <span class="surface-kicker">Logbook</span>
                    <h3>Linha do tempo da operação</h3>
                    <p class="surface-sub">Exibindo {{ $activities->firstItem() }} a {{ $activities->lastItem() }} de {{ $activities->total() }} registros.</p>
                </div>
                <span class="badge badge-neutral">{{ $activities->total() }} eventos</span>
            </div>

            <div class="activity-timeline">
                @foreach($activities as $act)
                    @php
                        $dotColor = str_contains($act->description, 'WhatsApp')
                            ? 'var(--success)'
                            : (str_contains($act->description, 'Financeira') || str_contains($act->description, 'Contrato')
                                ? 'var(--warning)'
                                : 'var(--primary)');
                    @endphp
                    <div class="activity-item" style="--dot: {{ $dotColor }};">
                        <div class="activity-head">
                            @if($act->lead)
                                <button type="button" class="activity-lead" onclick="openUnifiedPanel({{ $act->lead->id }})">
                                    {{ $act->lead->name }}
                                </button>
                            @else
                                <span style="color:var(--danger); font-weight:700;">Lead removido</span>
                            @endif
                            <span class="activity-time">{{ $act->created_at->format('d/m/Y H:i') }} · {{ $act->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="activity-desc">{{ $act->description }}</p>
                    </div>
                @endforeach
            </div>

            <div class="pagination-container" style="max-width: 900px; margin-top: 1.25rem;">
                <div style="font-size: 0.78rem; color: var(--text-secondary);">
                    Página {{ $activities->currentPage() }} de {{ $activities->lastPage() }}
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    @if($activities->onFirstPage())
                        <span class="btn btn-secondary btn-sm" style="opacity:0.45;">Anterior</span>
                    @else
                        <a href="{{ $activities->previousPageUrl() }}" class="btn btn-secondary btn-sm">Anterior</a>
                    @endif
                    @if($activities->hasMorePages())
                        <a href="{{ $activities->nextPageUrl() }}" class="btn btn-secondary btn-sm">Próxima</a>
                    @else
                        <span class="btn btn-secondary btn-sm" style="opacity:0.45;">Próxima</span>
                    @endif
                </div>
            </div>
        </section>
    @endif
</div>
@endsection
