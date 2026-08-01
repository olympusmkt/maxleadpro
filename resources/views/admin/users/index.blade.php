@extends('layouts.admin')

@section('title', 'Usuários e Operadores')
@section('header_title', 'Gerenciamento de Operadores')

@section('content')
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: start;">
        
        <!-- Left: Form to Add User -->
        <div class="card">
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text-primary);">Adicionar Operador</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1.5rem;">
                Crie contas para seus parceiros ou funcionários acessarem e gerenciarem os leads.
            </p>

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label" for="name">Nome do Operador</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Ex: Guilherme" value="{{ old('name') }}" required>
                    @error('name')<span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label" for="email">E-mail de Acesso</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="guilherme@monster.com" value="{{ old('email') }}" required>
                    @error('email')<span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label" for="password">Senha Inicial</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    @error('password')<span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="password_confirmation">Confirmar Senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 18px; height: 18px; margin-right: 8px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                    </svg>
                    Cadastrar Operador
                </button>
            </form>
        </div>

        <!-- Right: List of Users -->
        <div class="card">
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--text-primary);">Operadores Cadastrados</h3>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Leads (Extraídos)</th>
                            <th style="text-align: right;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td style="font-weight: 600; color: var(--text-primary);">{{ $user->name }}
                                @if(auth()->id() === $user->id)
                                    <span style="font-size: 0.7rem; background: var(--primary); padding: 2px 6px; border-radius: 4px; margin-left: 5px;">Você</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ \App\Models\LeadAudit::where('operator_id', $user->id)->where('status', 'new')->count() }}</td>
                            <td style="text-align: right;">
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="secure-delete-form" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary" style="color: var(--danger); border-color: rgba(239, 68, 68, 0.3); background: rgba(239, 68, 68, 0.05); padding: 0.4rem 0.75rem;">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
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

    <!-- Activity Logs -->
    <div style="margin-top: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--text-primary);">Últimas Atividades (Auditoria)</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Extractions -->
            <div class="card">
                <h4 style="font-size: 1rem; color: var(--text-secondary); margin-bottom: 1rem;">Extrações de Leads Recentes</h4>
                @if($recentExtractions->isEmpty())
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Nenhuma extração registrada.</p>
                @else
                    <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach($recentExtractions as $audit)
                            <li style="font-size: 0.85rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                                <strong style="color: var(--text-primary);">{{ $audit->operator ? $audit->operator->name : 'Sistema' }}</strong> 
                                buscou por <span style="color: var(--primary);">{{ $audit->search_query }}</span> 
                                - <span style="color: var(--text-muted);">{{ $audit->created_at->format('d/m/Y H:i') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Page Generations -->
            <div class="card">
                <h4 style="font-size: 1rem; color: var(--text-secondary); margin-bottom: 1rem;">Gerações de Páginas Recentes</h4>
                @if($recentGenerations->isEmpty())
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Nenhuma página gerada recentemente.</p>
                @else
                    <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach($recentGenerations as $gen)
                            <li style="font-size: 0.85rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                                <strong style="color: var(--text-primary);">{{ $gen->operator ? $gen->operator->name : 'Sistema' }}</strong> 
                                gerou a página <span style="color: var(--primary);">{{ $gen->template_name }}</span> 
                                para o cliente <strong>{{ $gen->lead->name ?? 'Desconhecido' }}</strong> 
                                - <span style="color: var(--text-muted);">{{ $gen->created_at->format('d/m/Y H:i') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
