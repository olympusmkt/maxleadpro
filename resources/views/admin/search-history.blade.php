@extends('layouts.admin')

@section('title', 'Histórico de Buscas')
@section('header_title', 'Histórico de Sessões de Busca')
@section('header_subtitle', 'Acompanhe todas as rodadas de captação, leads novos salvos e duplicatas filtradas.')

@section('header_actions')
    <a href="{{ route('admin.capture') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nova Captação</a>
@endsection

@section('content')
<div class="page-stack">
    <div class="card surface">
        @if($sessions->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: var(--text-secondary);">
                <i class="fas fa-clock-rotate-left" style="font-size: 2.2rem; opacity: 0.3; margin-bottom: 0.75rem; display: block;"></i>
                Nenhuma sessão de busca registrada ainda.
            </div>
        @else
            <div class="table-wrapper table-shell">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Data / Hora</th>
                            <th>Termo Buscado</th>
                            <th>Sessão</th>
                            <th>Operador</th>
                            <th style="text-align: center;">Novos Leads</th>
                            <th style="text-align: center;">Duplicatas</th>
                            <th style="text-align: right;">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sessions as $session)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">{{ $session->created_at->format('d/m/Y') }}</div>
                                    <div style="font-size: 0.76rem; color: var(--text-secondary);">{{ $session->created_at->format('H:i') }}</div>
                                </td>
                                <td style="font-weight: 700;">{{ $session->query }}</td>
                                <td><span class="badge badge-neutral mono">{{ explode('_', $session->batch_id)[2] ?? $session->batch_id }}</span></td>
                                <td><span class="badge badge-info">{{ $session->operator->name ?? 'Sistema' }}</span></td>
                                <td style="text-align: center; font-weight: 800; color: var(--success);">{{ $session->leads_count }}</td>
                                <td style="text-align: center; font-weight: 700; color: var(--warning);">{{ $session->leads_ignored }}</td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.leads', ['batch_id' => $session->batch_id]) }}" class="btn btn-primary btn-sm">Ver Leads</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">{{ $sessions->links() }}</div>
        @endif
    </div>
</div>
@endsection
