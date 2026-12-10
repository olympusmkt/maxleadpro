@extends('layouts.admin')

@section('title', 'Histórico de Buscas')
@section('header_title', 'Histórico de Sessões de Busca')
@section('header_subtitle', 'Acompanhe todas as rodadas de captação, leads novos salvos e duplicatas filtradas.')

@section('header_actions')
    <a href="{{ route('admin.capture') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nova Captação</a>
@endsection

@section('content')
<div class="page-stack">
    @if($sessions->isEmpty())
        <div class="logbook-empty">
            <div class="logbook-empty-copy">
                <span class="surface-kicker">Logbook · captação</span>
                <h2>Nenhuma sessão registrada <em>ainda</em>.</h2>
                <p>
                    Toda varredura iniciada na Captação entra aqui com o termo pesquisado, o operador responsável,
                    quantos leads foram salvos e quantas duplicatas foram descartadas. É o histórico auditável da base.
                </p>
                <a href="{{ route('admin.capture') }}" class="btn btn-primary">
                    <i class="fas fa-satellite-dish"></i> Iniciar primeira captação
                </a>
            </div>
            <div class="logbook-empty-side">
                <div class="logbook-fact">
                    <span class="method-num">01</span>
                    <div><strong>Termo e sessão</strong><span>O nicho, a cidade e o identificador da rodada.</span></div>
                </div>
                <div class="logbook-fact">
                    <span class="method-num">02</span>
                    <div><strong>Operador</strong><span>Quem disparou a captação e quando.</span></div>
                </div>
                <div class="logbook-fact">
                    <span class="method-num">03</span>
                    <div><strong>Resultado</strong><span>Leads novos salvos e duplicatas filtradas.</span></div>
                </div>
                <div class="logbook-fact">
                    <span class="method-num">04</span>
                    <div><strong>Rastreabilidade</strong><span>Abra direto os leads daquela sessão.</span></div>
                </div>
            </div>
        </div>
    @else
        <section class="surface flush">
            <div class="surface-head" style="padding: 1.1rem 1.2rem 0.9rem; margin-bottom: 0;">
                <div>
                    <span class="surface-kicker">Logbook</span>
                    <h3>Sessões de captação</h3>
                    <p class="surface-sub">Cada rodada de varredura com o seu resultado auditável.</p>
                </div>
                <span class="badge badge-neutral">{{ $sessions->total() }} registro(s)</span>
            </div>

            <div class="table-wrapper table-shell" style="border:0; border-top:1px solid var(--hairline); border-radius:0;">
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
            <div class="pagination-container" style="padding: 0.85rem 1.2rem;">{{ $sessions->links() }}</div>
        </section>
    @endif
</div>
@endsection
