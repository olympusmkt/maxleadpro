@extends('layouts.admin')

@section('title', 'Histórico de Buscas')
@section('header_title', 'Histórico de Sessões de Busca')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h3 style="font-size: 1.2rem; font-weight: 600;">Histórico de Extrações</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.25rem;">
                    Consulte e acesse rapidamente as sessões de extrações anteriores.
                </p>
            </div>
        </div>

        @if($sessions->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: var(--text-secondary);">
                <p>Nenhuma sessão de busca registrada ainda.</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Data/Hora</th>
                            <th>Termo Buscado</th>
                            <th>ID da Sessão</th>
                            <th>Operador</th>
                            <th style="text-align: center;">Leads Extraídos</th>
                            <th style="text-align: center;">Duplicatas Ignoradas</th>
                            <th style="text-align: right;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sessions as $session)
                            <tr>
                                <td>
                                    <div style="font-weight: 500;">{{ $session->created_at->format('d/m/Y') }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-secondary);">{{ $session->created_at->format('H:i') }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-primary);">{{ current(explode(' ', $session->query)) }}...</div>
                                    <div style="font-size: 0.8rem; color: var(--text-secondary);" title="{{ $session->query }}">
                                        {{ \Illuminate\Support\Str::limit($session->query, 30) }}
                                    </div>
                                </td>
                                <td>
                                    <span style="font-family: monospace; color: var(--accent); background: rgba(255,255,255,0.05); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                        {{ explode('_', $session->batch_id)[2] ?? $session->batch_id }}
                                    </span>
                                </td>
                                <td>
                                    @if($session->operator)
                                        <span class="badge {{ $session->operator->role === 'admin' ? 'badge-danger' : 'badge-info' }}">
                                            {{ $session->operator->name }}
                                        </span>
                                    @else
                                        <span class="badge badge-info">Sistema</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-weight: 700; color: var(--success); font-size: 1.1rem;">{{ $session->leads_count }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-weight: 600; color: var(--text-secondary);">{{ $session->leads_ignored }}</span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.leads', ['batch_id' => $session->batch_id]) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem;">
                                        Ver Leads
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="pagination-container">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>
@endsection
