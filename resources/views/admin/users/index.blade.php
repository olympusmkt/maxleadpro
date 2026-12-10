@extends('layouts.admin')

@section('title', 'Operadores & Acessos')
@section('header_title', 'Operadores & Auditoria')
@section('header_subtitle', 'Gerencie membros da agência e acompanhe extrações e páginas geradas pela equipe.')

@section('content')
<div class="page-stack">
    <div style="display: grid; grid-template-columns: 1fr 1.8fr; gap: 1.5rem; align-items: start; margin-bottom: 1.5rem;" class="users-grid">
        <div class="card surface" style="margin-bottom: 0;">
            <h3 class="card-title" style="margin-bottom: 0.4rem;"><i class="fas fa-user-plus" style="color: var(--primary);"></i> Adicionar Operador</h3>
            <p class="card-subtitle" style="margin-bottom: 1.25rem;">Convide ou cadastre membros para atuar na agência ativa.</p>

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">Nome do Operador</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Ex: Guilherme Silva" value="{{ old('name') }}" required>
                    @error('name')<span class="text-red" style="font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">E-mail de Acesso</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="operador@agencia.com.br" value="{{ old('email') }}" required>
                    @error('email')<span class="text-red" style="font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Senha Inicial</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    @error('password')<span class="text-red" style="font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmar Senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">
                    <i class="fas fa-check"></i> Cadastrar Operador
                </button>
            </form>
        </div>

        <div class="card surface" style="margin-bottom: 0;">
            <div class="card-head">
                <h3 class="card-title"><i class="fas fa-users" style="color: var(--accent);"></i> Operadores da Agência</h3>
                <span class="badge badge-info">{{ $users->count() }} ativos</span>
            </div>
            <div class="table-wrapper table-shell">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Operador</th>
                            <th>E-mail</th>
                            <th style="text-align:center;">Extrações</th>
                            <th style="text-align:right;">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td style="font-weight:700;">
                                    {{ $user->name }}
                                    @if(auth()->id() === $user->id)
                                        <span class="badge badge-primary" style="margin-left:6px;">Você</span>
                                    @endif
                                </td>
                                <td style="color: var(--text-secondary);">{{ $user->email }}</td>
                                <td style="text-align:center; font-weight:700; color: var(--accent);">
                                    {{ \App\Models\LeadAudit::where('operator_id', $user->id)->where('status', 'new')->count() }}
                                </td>
                                <td style="text-align:right;">
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="secure-delete-form" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card surface" style="margin-bottom:0;">
            <h4 class="card-title" style="margin-bottom:1rem;"><i class="fas fa-magnifying-glass" style="color:var(--accent);"></i> Extrações Recentes</h4>
            @if($recentExtractions->isEmpty())
                <p style="color:var(--text-secondary); font-size:0.86rem;">Nenhuma extração registrada ainda.</p>
            @else
                <div style="display:flex; flex-direction:column; gap:0.65rem;">
                    @foreach($recentExtractions as $audit)
                        <div style="font-size:0.84rem; padding-bottom:0.65rem; border-bottom:1px solid var(--border-color);">
                            <strong>{{ $audit->operator->name ?? 'Sistema' }}</strong> buscou <span style="color:var(--accent);">{{ $audit->search_query }}</span>
                            <div style="font-size:0.74rem; color:var(--text-muted);">{{ $audit->created_at->format('d/m/Y H:i') }} · {{ $audit->status }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card surface" style="margin-bottom:0;">
            <h4 class="card-title" style="margin-bottom:1rem;"><i class="fas fa-globe" style="color:var(--primary);"></i> Páginas Geradas Recentemente</h4>
            @if($recentGenerations->isEmpty())
                <p style="color:var(--text-secondary); font-size:0.86rem;">Nenhuma página gerada ainda.</p>
            @else
                <div style="display:flex; flex-direction:column; gap:0.65rem;">
                    @foreach($recentGenerations as $gen)
                        <div style="font-size:0.84rem; padding-bottom:0.65rem; border-bottom:1px solid var(--border-color);">
                            <strong>{{ $gen->operator->name ?? 'Sistema' }}</strong> gerou <span style="color:var(--primary);">{{ $gen->template_name }}</span> para <strong>{{ $gen->lead->name ?? 'Lead' }}</strong>
                            <div style="font-size:0.74rem; color:var(--text-muted);">{{ $gen->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <style>
        @media (max-width: 1024px) { .users-grid { grid-template-columns: 1fr !important; } }
    </style>
</div>
@endsection
