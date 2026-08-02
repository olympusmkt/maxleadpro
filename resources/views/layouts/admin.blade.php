<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MaxLeadPro - @yield('title', 'Admin Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/custom-admin.css') }}">
    @yield('styles')
</head>
<body>
    @include('partials.unified-lead-panel')
    
    <div class="radial-bg"></div>

    <!-- Scraping Loading Overlay -->
    <div id="scrapingLoader" class="loader-overlay">
        <div class="spinner"></div>
        <div class="loading-text">Buscando Estabelecimentos no Google Maps...</div>
        <div class="loading-subtext">Isso pode levar alguns segundos. Estamos buscando telefones e varrendo websites para extrair e-mails.</div>
    </div>

    <div class="admin-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar" style="overflow-y: auto; overflow-x: hidden; display: flex; flex-direction: column;">
            <a href="{{ route('home') }}" class="logo-container" style="flex-shrink: 0;">
                <div class="logo-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 22px; height: 22px; color: white;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.3 16.2L12 18.5l-3.3-2.3m6.6-4.6L12 13.9l-3.3-2.3M12 3.75l7.5 5.25L12 14.25 4.5 9 12 3.75z" />
                    </svg>
                </div>
                <span class="logo-text">MaxLead<span style="color: var(--primary);">Pro</span></span>
            </a>

            @if(auth()->check() && auth()->user()->tenants->count() > 0)
            <div style="padding: 1rem; border-bottom: 1px solid var(--border-color); flex-shrink: 0;">
                <label style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-bottom: 0.5rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em;">Agência Atual:</label>
                <form action="{{ route('admin.tenant.switch', auth()->user()->current_tenant_id ?? 1) }}" method="POST" id="tenant-switch-form">
                    @csrf
                    <select onchange="document.getElementById('tenant-switch-form').action = '{{ route('admin.tenant.switch', 'TENANT_ID') }}'.replace('TENANT_ID', this.value); document.getElementById('tenant-switch-form').submit();" style="width: 100%; padding: 0.5rem; border-radius: 8px; border: 1px solid var(--border-color); background: rgba(255,255,255,0.03); color: var(--text-primary); font-size: 0.9rem; cursor: pointer;">
                        @foreach(auth()->user()->tenants as $tenant)
                            <option value="{{ $tenant->id }}" style="background: #12141c;" {{ auth()->user()->current_tenant_id == $tenant->id ? 'selected' : '' }}>
                                {{ $tenant->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            @endif

            <ul class="nav-menu" style="flex-grow: 1; display: flex; flex-direction: column;">
                <li style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.3); padding-left: 1rem; margin-top: 1rem; margin-bottom: 0.5rem; letter-spacing: 0.5px;">Painéis</li>
                
                <li class="nav-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25z" />
                        </svg>
                        Painel Geral
                    </a>
                </li>

                <li style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.3); padding-left: 1rem; margin-top: 1.5rem; margin-bottom: 0.5rem; letter-spacing: 0.5px;">Módulo de Leads</li>

                <li class="nav-item {{ Request::routeIs('admin.capture') ? 'active' : '' }}">
                    <a href="{{ route('admin.capture') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Captação
                    </a>
                </li>
                
                <li class="nav-item {{ Request::routeIs('admin.leads') ? 'active' : '' }}">
                    <a href="{{ route('admin.leads') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0 1 10.089 20.5a11.378 11.378 0 0 1-4.94-1.27v-.22c0-1.568.893-2.93 2.2-3.534A10.07 10.07 0 0 1 10 15c1.486 0 2.89.32 4.159.896 1.307.604 2.2 1.966 2.2 3.534v.22z" />
                        </svg>
                        Gerenciar Leads
                    </a>
                </li>
                
                <li class="nav-item {{ Request::routeIs('admin.search-history') ? 'active' : '' }}">
                    <a href="{{ route('admin.search-history') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Histórico de Buscas
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.page-generator') ? 'active' : '' }}">
                    <a href="{{ route('admin.page-generator') }}">
                        <i class="fas fa-magic" style="width: 20px; font-size: 16px; text-align: center; margin-right: 12px; color: rgba(255, 255, 255, 0.5);"></i>
                        Fila de Geração
                    </a>
                </li>
                
                <li class="nav-item {{ Request::routeIs('admin.page-generator.generated') ? 'active' : '' }}">
                    <a href="{{ route('admin.page-generator.generated') }}">
                        <i class="fas fa-file-code" style="width: 20px; font-size: 16px; text-align: center; margin-right: 12px; color: rgba(255, 255, 255, 0.5);"></i>
                        Páginas Geradas
                    </a>
                </li>

                @if(auth()->check() && auth()->user()->isAdmin())
                <li style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.3); padding-left: 1rem; margin-top: 1.5rem; margin-bottom: 0.5rem; letter-spacing: 0.5px;">Sistema</li>

                <li class="nav-item {{ Request::routeIs('admin.users') ? 'active' : '' }}">
                    <a href="{{ route('admin.users') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.089 20.5a11.378 11.378 0 01-4.94-1.27v-.22c0-1.568.893-2.93 2.2-3.534A10.07 10.07 0 0110 15c1.486 0 2.89.32 4.159.896 1.307.604 2.2 1.966 2.2 3.534v.22z" />
                        </svg>
                        Operadores
                    </a>
                </li>
                @endif

                <li style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.3); padding-left: 1rem; margin-top: 1.5rem; margin-bottom: 0.5rem; letter-spacing: 0.5px;">Negociação & Vendas</li>

                <li class="nav-item {{ Request::routeIs('admin.prospecting') || Request::routeIs('admin.prospecting.history') ? 'active' : '' }}">
                    <a href="{{ route('admin.prospecting') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z" />
                        </svg>
                        Prospecção (WhatsApp)
                    </a>
                </li>
                
                <li class="nav-item {{ Request::routeIs('admin.messages') ? 'active' : '' }}">
                    <a href="{{ route('admin.messages') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z" />
                        </svg>
                        Mensagens WhatsApp
                    </a>
                </li>
                
                <li class="nav-item {{ Request::routeIs('admin.financial') ? 'active' : '' }}">
                    <a href="{{ route('admin.financial') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.751-.257a6.002 6.002 0 0 0 3.39-3.39l.257-.751M18 10.5h-1.5m-3-3H12" />
                        </svg>
                        Módulo Financeiro
                    </a>
                </li>
                
                @if(auth()->user()->isAdmin())
                <li style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.3); padding-left: 1rem; margin-top: 1.5rem; margin-bottom: 0.5rem; letter-spacing: 0.5px;">Configurações</li>
                <li class="nav-item {{ Request::routeIs('users') ? 'active' : '' }}">
                    <a href="{{ route('users') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Usuários e Acessos
                    </a>
                </li>
                @endif
            </ul>

            <!-- Subdivided Categories (Niches) -->
            @if(isset($sidebarNiches) && $sidebarNiches->isNotEmpty())
                <div style="margin-top: 2rem; flex-shrink: 0;">
                    <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--text-secondary); letter-spacing: 1px; display: block; margin-bottom: 0.75rem; padding-left: 1rem;">Ramos / Nichos</span>
                    <ul class="nav-links" style="gap: 0.25rem;">
                        @foreach($sidebarNiches->take(5) as $n)
                            <li class="nav-item" style="font-size: 0.9rem;">
                                <a href="{{ route('admin.leads', ['niche' => $n]) }}" style="padding: 0.5rem 1rem; color: {{ request('niche') === $n ? 'var(--text-primary)' : 'var(--text-secondary)' }}; display: flex; align-items: center; justify-content: space-between;">
                                    <span>{{ $n }}</span>
                                    <span style="font-size: 0.75rem; background: rgba(255,255,255,0.05); padding: 2px 6px; border-radius: 4px;">
                                        {{ \App\Models\Lead::where('niche', $n)->count() }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Subdivided Regions (DDDs) -->
            @if(isset($sidebarDDDs) && $sidebarDDDs->isNotEmpty())
                <div style="margin-top: 1.5rem; margin-bottom: 1.5rem; flex-shrink: 0;">
                    <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--text-secondary); letter-spacing: 1px; display: block; margin-bottom: 0.75rem; padding-left: 1rem;">Códigos DDD</span>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; padding-left: 1rem; padding-right: 1rem;">
                        @foreach($sidebarDDDs as $d)
                            <a href="{{ route('admin.leads', ['ddd' => $d]) }}" style="text-decoration: none; font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.5rem; border-radius: 4px; background: {{ request('ddd') === $d ? 'var(--primary)' : 'rgba(255,255,255,0.03)' }}; color: var(--text-primary); border: 1px solid {{ request('ddd') === $d ? 'var(--primary)' : 'var(--border-color)' }}; transition: var(--transition);">
                                {{ $d }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div style="margin-top: auto; padding-top: 1rem; padding-bottom: 1rem; border-top: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 0.5rem; flex-shrink: 0;">
                <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="width: 100%; font-size: 0.9rem; color: var(--danger); border-color: rgba(239, 68, 68, 0.2); background: rgba(239, 68, 68, 0.05);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 6px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        Sair da Conta
                    </button>
                </form>

                <a href="{{ route('home') }}" class="btn btn-secondary" style="width: 100%; font-size: 0.9rem;">
                    Voltar ao Início
                </a>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="main-content">
            <header class="top-header">
                <h2 class="page-title">@yield('header_title', 'Painel Administrativo')</h2>
                <div style="font-size: 0.9rem; color: var(--text-secondary);">
                    Administrador conectado
                </div>
            </header>

            @if(session('success'))
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px; color: #10B981;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert badge-danger" style="padding: 1rem 1.25rem; border-radius: 10px; margin-bottom: 2rem;">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Secure Deletion Modal -->
    <div id="secureDeleteModal" class="modal-overlay">
        <div class="modal-content">
            <h3 class="modal-title text-red">Atenção!</h3>
            <p class="modal-desc">Você está prestes a excluir este registro permanentemente. Para confirmar, digite o código de segurança abaixo:</p>
            
            <div id="deleteCodeDisplay" class="modal-code-display">0000</div>
            
            <input type="text" id="deleteCodeInput" class="form-control modal-input" placeholder="0000" maxlength="4" autocomplete="off">
            <p id="deleteCodeError" class="text-red" style="display: none; margin-bottom: 1rem; font-size: 0.85rem;">Código incorreto. Tente novamente.</p>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeSecureDeleteModal()">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Excluir Registro</button>
            </div>
        </div>
    </div>

    <script>
        function showLoader() {
            document.getElementById('scrapingLoader').style.display = 'flex';
        }

        // Secure Deletion Logic
        let formToSubmit = null;
        let expectedCode = '';

        function openSecureDeleteModal(formElement) {
            formToSubmit = formElement;
            // Generate a random 4-digit code (0000 - 9999)
            expectedCode = Math.floor(1000 + Math.random() * 9000).toString();
            
            document.getElementById('deleteCodeDisplay').innerText = expectedCode;
            document.getElementById('deleteCodeInput').value = '';
            document.getElementById('deleteCodeError').style.display = 'none';
            document.getElementById('secureDeleteModal').style.display = 'flex';
            document.getElementById('deleteCodeInput').focus();
        }

        function closeSecureDeleteModal() {
            document.getElementById('secureDeleteModal').style.display = 'none';
            formToSubmit = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            const enteredCode = document.getElementById('deleteCodeInput').value;
            if (enteredCode === expectedCode) {
                if (formToSubmit) {
                    formToSubmit.submit();
                }
            } else {
                document.getElementById('deleteCodeError').style.display = 'block';
            }
        });

        // Add event listeners to all delete forms with the specific class
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('.secure-delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    openSecureDeleteModal(this);
                });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
