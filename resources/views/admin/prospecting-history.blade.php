@extends('layouts.admin')

@section('title', 'Histórico de Prospecção')
@section('header_title', 'Histórico & Follow-up')
@section('header_subtitle', 'Linha do tempo completa de contatos WhatsApp, mudanças de funil e movimentações contratuais.')

@section('header_actions')
    <a href="{{ route('admin.prospecting') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Voltar ao Kanban</a>
@endsection

@section('content')
<div class="page-stack">
    <div class="card surface">
        @if($activities->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: var(--text-secondary);">
                Nenhuma movimentação registrada ainda.
            </div>
        @else
            <div style="max-width: 820px; margin: 0 auto; border-left: 2px solid var(--border-strong); padding-left: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                @foreach($activities as $act)
                    @php
                        $dotColor = str_contains($act->description, 'WhatsApp') ? '#86B08A' : (str_contains($act->description, 'Financeira') ? '#E0A23E' : '#C8794A');
                    @endphp
                    <div style="position: relative; background: var(--bg-input); border: 1px solid var(--border-color); border-radius: 12px; padding: 1rem 1.15rem;">
                        <span style="position: absolute; left: -1.92rem; top: 1.15rem; width: 12px; height: 12px; border-radius: 50%; background: {{ $dotColor }}; border: 2px solid var(--bg-main);"></span>
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.35rem;">
                            @if($act->lead)
                                <button type="button" onclick="openUnifiedPanel({{ $act->lead->id }})" style="background:none; border:none; padding:0; color:var(--text-primary); font-weight:700; font-size:0.95rem; cursor:pointer;">
                                    {{ $act->lead->name }}
                                </button>
                            @else
                                <span style="color:var(--danger); font-weight:700;">Lead Removido</span>
                            @endif
                            <span style="font-size:0.76rem; color:var(--text-muted);">{{ $act->created_at->format('d/m/Y H:i') }} · {{ $act->created_at->diffForHumans() }}</span>
                        </div>
                        <p style="font-size:0.88rem; color:var(--text-secondary); margin:0;">{{ $act->description }}</p>
                    </div>
                @endforeach
            </div>

            <div class="pagination-container" style="max-width: 820px; margin: 1.5rem auto 0;">
                <div style="font-size: 0.84rem; color: var(--text-secondary);">
                    Exibindo {{ $activities->firstItem() }} a {{ $activities->lastItem() }} de {{ $activities->total() }} registros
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
        @endif
    </div>
</div>
@endsection
