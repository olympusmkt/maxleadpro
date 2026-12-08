<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MaxLeadPro — @yield('title', 'Painel Administrativo')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom-admin.css') }}?v={{ filemtime(public_path('css/custom-admin.css')) }}">
    @yield('styles')
</head>
<body>
    @include('partials.unified-lead-panel')

    <div class="radial-bg"></div>
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleMobileSidebar(false)"></div>

    <!-- Global Loading Overlay -->
    <div id="scrapingLoader" class="loader-overlay">
        <div class="spinner"></div>
        <div style="font-size: 1.15rem; font-weight: 700;">Processando solicitação...</div>
        <div style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.4rem;">Aguarde alguns instantes enquanto estruturamos os dados.</div>
    </div>

    <div class="admin-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar" id="adminSidebar">
            <a href="{{ route('admin.dashboard') }}" class="logo-container">
                <div class="logo-icon">
                    <i class="fas fa-bolt" style="color: #FFFFFF; font-size: 1rem;"></i>
                </div>
                <div>
                    <span class="logo-text">MaxLead<span>Pro</span></span>
                    <div style="font-size: 0.68rem; color: var(--text-muted); font-weight: 600; letter-spacing: 0.04em;">GROWTH OS 2.0</div>
                </div>
            </a>

            @if(auth()->check() && auth()->user()->tenants->count() > 0)
            <div style="padding: 0.65rem 0.5rem 0.9rem; border-bottom: 1px solid var(--border-color); margin-bottom: 0.25rem;">
                <label style="font-size: 0.68rem; color: var(--text-muted); display: block; margin-bottom: 0.35rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.08em;">Agência Ativa</label>
                <form action="{{ route('admin.tenant.switch', auth()->user()->current_tenant_id ?? 1) }}" method="POST" id="tenant-switch-form">
                    @csrf
                    <select onchange="document.getElementById('tenant-switch-form').action = '{{ route('admin.tenant.switch', 'TENANT_ID') }}'.replace('TENANT_ID', this.value); document.getElementById('tenant-switch-form').submit();" class="form-select" style="padding: 0.48rem 0.7rem; font-size: 0.84rem;">
                        @foreach(auth()->user()->tenants as $tenant)
                            <option value="{{ $tenant->id }}" {{ auth()->user()->current_tenant_id == $tenant->id ? 'selected' : '' }}>
                                {{ $tenant->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            @endif

            <ul class="nav-menu" style="flex-grow: 1;">
                <li class="nav-section-label">Visão Executiva</li>
                <li class="nav-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-chart-pie"></i>
                        <span>Painel Geral</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('admin.training') ? 'active' : '' }}">
                    <a href="{{ route('admin.training') }}" style="background: {{ Request::routeIs('admin.training') ? '' : 'linear-gradient(90deg, rgba(34,211,238,0.12), rgba(124,92,255,0.08))' }}; border-color: {{ Request::routeIs('admin.training') ? '' : 'rgba(34,211,238,0.28)' }}; color: #F8FAFC; font-weight: 700;">
                        <i class="fas fa-graduation-cap" style="color: var(--accent);"></i>
                        <span>Treinamento &gt;</span>
                        <span class="nav-pill-count" style="background: var(--accent-soft); color: var(--accent);">1.0</span>
                    </a>
                </li>

                <li class="nav-section-label">Jornada Guiada do Operador</li>

                <li class="nav-item {{ Request::routeIs('admin.capture') ? 'active' : '' }}">
                    <a href="{{ route('admin.capture') }}">
                        <span class="nav-step-num">1</span>
                        <span>Captação de Leads</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.leads') ? 'active' : '' }}">
                    <a href="{{ route('admin.leads') }}">
                        <span class="nav-step-num">2</span>
                        <span>Ranking & Base</span>
                        @if(isset($navCounters['leads']))
                            <span class="nav-pill-count">{{ $navCounters['leads'] }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.page-generator') ? 'active' : '' }}">
                    <a href="{{ route('admin.page-generator') }}">
                        <span class="nav-step-num">3</span>
                        <span>Estúdio de Páginas</span>
                        @if(isset($navCounters['pending_queue']) && $navCounters['pending_queue'] > 0)
                            <span class="nav-pill-count">{{ $navCounters['pending_queue'] }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.page-generator.generated') ? 'active' : '' }}">
                    <a href="{{ route('admin.page-generator.generated') }}">
                        <i class="fas fa-globe"></i>
                        <span>Páginas Geradas</span>
                        @if(isset($navCounters['pages']))
                            <span class="nav-pill-count">{{ $navCounters['pages'] }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.templates') ? 'active' : '' }}">
                    <a href="{{ route('admin.templates') }}">
                        <i class="fas fa-layer-group"></i>
                        <span>Biblioteca de Modelos</span>
                        <span class="nav-pill-count" style="background: var(--primary-soft); color: var(--accent);">{{ count(\App\Services\TemplateGeneratorService::getAvailableTemplates()) }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.images') ? 'active' : '' }}">
                    <a href="{{ route('admin.images') }}">
                        <i class="fas fa-images"></i>
                        <span>Biblioteca de Imagens</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.ai-studio') ? 'active' : '' }}">
                    <a href="{{ route('admin.ai-studio') }}" style="background: {{ Request::routeIs('admin.ai-studio') ? '' : 'linear-gradient(90deg, rgba(124,92,255,0.16), rgba(34,211,238,0.06))' }}; border-color: {{ Request::routeIs('admin.ai-studio') ? '' : 'rgba(124,92,255,0.32)' }}; color: #F8FAFC; font-weight: 700;">
                        <i class="fas fa-wand-magic-sparkles" style="color: var(--accent);"></i>
                        <span>AI Studio</span>
                        <span class="nav-pill-count" style="background: var(--primary-soft); color: var(--accent);">IA</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.prospecting') || Request::routeIs('admin.prospecting.history') ? 'active' : '' }}">
                    <a href="{{ route('admin.prospecting') }}">
                        <span class="nav-step-num">4</span>
                        <span>Funil & Prospecção</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.messages') ? 'active' : '' }}">
                    <a href="{{ route('admin.messages') }}">
                        <i class="fab fa-whatsapp"></i>
                        <span>Templates WhatsApp</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::routeIs('admin.financial') ? 'active' : '' }}">
                    <a href="{{ route('admin.financial') }}">
                        <span class="nav-step-num">5</span>
                        <span>Contratos & Ganhos</span>
                        @if(isset($navCounters['active_contracts']) && $navCounters['active_contracts'] > 0)
                            <span class="nav-pill-count">{{ $navCounters['active_contracts'] }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-section-label">Auditoria & Controle</li>
                <li class="nav-item {{ Request::routeIs('admin.search-history') ? 'active' : '' }}">
                    <a href="{{ route('admin.search-history') }}">
                        <i class="fas fa-clock-rotate-left"></i>
                        <span>Histórico de Buscas</span>
                    </a>
                </li>

                @if(auth()->check() && auth()->user()->isAdmin())
                <li class="nav-item {{ Request::routeIs('admin.users') ? 'active' : '' }}">
                    <a href="{{ route('admin.users') }}">
                        <i class="fas fa-users-gear"></i>
                        <span>Operadores & Acessos</span>
                    </a>
                </li>
                @endif
            </ul>

            <!-- Dynamic Quick Filters: Nichos -->
            @if(isset($sidebarNicheCounts) && $sidebarNicheCounts->isNotEmpty())
                <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                    <div class="nav-section-label" style="margin-top: 0;">Filtro Rápido · Nichos</div>
                    <ul class="nav-links" style="gap: 0.15rem;">
                        @foreach($sidebarNicheCounts as $nc)
                            <li class="nav-item">
                                <a href="{{ route('admin.leads', ['niche' => $nc->niche]) }}" style="padding: 0.42rem 0.75rem; font-size: 0.8rem; justify-content: space-between; {{ request('niche') === $nc->niche ? 'color:#FFF; background:var(--primary-soft);' : '' }}">
                                    <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $nc->niche }}</span>
                                    <span class="nav-pill-count">{{ $nc->total }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Dynamic Quick Filters: DDDs -->
            @if(isset($sidebarDDDs) && $sidebarDDDs->isNotEmpty())
                <div style="margin-top: 0.9rem;">
                    <div class="nav-section-label" style="margin-top: 0;">Filtro Rápido · DDDs</div>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.35rem; padding: 0 0.65rem;">
                        @foreach($sidebarDDDs as $d)
                            <a href="{{ route('admin.leads', ['ddd' => $d]) }}" style="font-size: 0.74rem; font-weight: 700; padding: 0.22rem 0.55rem; border-radius: 6px; background: {{ request('ddd') == $d ? 'var(--primary)' : 'rgba(255,255,255,0.05)' }}; color: {{ request('ddd') == $d ? '#FFF' : 'var(--text-secondary)' }}; border: 1px solid var(--border-color);">
                                ({{ $d }})
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 0.45rem;">
                <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%; color: #FCA5A5; border-color: rgba(239, 68, 68, 0.25); background: rgba(239, 68, 68, 0.08);">
                        <i class="fas fa-right-from-bracket"></i> Sair da Conta
                    </button>
                </form>
                <a href="{{ route('home') }}" class="btn btn-ghost btn-sm" style="width: 100%;">
                    <i class="fas fa-house"></i> Página Inicial
                </a>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="main-content">
            <header class="top-header">
                <div class="top-header-left">
                    <button type="button" class="mobile-menu-btn" onclick="toggleMobileSidebar(true)" aria-label="Abrir Menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="page-title">@yield('header_title', 'Painel Administrativo')</h1>
                        @hasSection('header_subtitle')
                            <p class="page-subtitle">@yield('header_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                    @yield('header_actions')
                    <div class="user-chip">
                        <span class="user-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        <div style="line-height: 1.2;">
                            <div style="font-weight: 700; font-size: 0.82rem; color: var(--text-primary);">{{ auth()->user()->name ?? 'Operador' }}</div>
                            <div style="font-size: 0.7rem; color: var(--accent);">{{ auth()->user()->isAdmin() ? 'Administrador' : 'Operador' }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Guided 5-Step Journey Stepper -->
            @php
                $journeySteps = [
                    ['num' => 1, 'label' => 'Captar', 'route' => 'admin.capture', 'active' => Request::routeIs('admin.capture') || Request::routeIs('admin.search-history')],
                    ['num' => 2, 'label' => 'Ranking & Base', 'route' => 'admin.leads', 'active' => Request::routeIs('admin.leads')],
                    ['num' => 3, 'label' => 'Gerar Páginas', 'route' => 'admin.page-generator', 'active' => Request::routeIs('admin.page-generator*')],
                    ['num' => 4, 'label' => 'Prospectar', 'route' => 'admin.prospecting', 'active' => Request::routeIs('admin.prospecting*') || Request::routeIs('admin.messages')],
                    ['num' => 5, 'label' => 'Contratos & Ganhos', 'route' => 'admin.financial', 'active' => Request::routeIs('admin.financial')],
                ];
            @endphp
            <nav class="journey-stepper" aria-label="Jornada Guiada do Operador">
                <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); padding-right: 0.35rem; white-space: nowrap;">
                    <i class="fas fa-route" style="color: var(--accent); margin-right: 4px;"></i> Fluxo:
                </span>
                @foreach($journeySteps as $idx => $step)
                    <a href="{{ route($step['route']) }}" class="journey-step {{ $step['active'] ? 'active' : '' }}">
                        <span class="step-dot">{{ $step['num'] }}</span>
                        <span>{{ $step['label'] }}</span>
                    </a>
                    @if(!$loop->last)
                        <i class="fas fa-chevron-right journey-arrow"></i>
                    @endif
                @endforeach
            </nav>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-circle-check"></i>
                    <div style="flex:1;">{{ session('success') }}</div>
                    @if(session('generated_url'))
                        <a href="{{ session('generated_url') }}" target="_blank" class="btn btn-sm btn-primary">Abrir Preview</a>
                    @endif
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-circle-exclamation"></i>
                    <div style="flex:1;">{{ session('error') }}</div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Global Toast Container -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- Secure Deletion Modal -->
    <div id="secureDeleteModal" class="modal-overlay" onclick="if(event.target === this) closeSecureDeleteModal()">
        <div class="modal-box" style="max-width: 420px; border-color: rgba(239, 68, 68, 0.5); text-align: center;">
            <h3 class="modal-title text-red" style="margin-bottom: 0.65rem;"><i class="fas fa-triangle-exclamation"></i> Confirmação de Exclusão</h3>
            <p class="modal-desc">Esta ação remove o registro permanentemente. Digite o código abaixo para confirmar:</p>
            <div id="deleteCodeDisplay" class="modal-code-display">0000</div>
            <input type="text" id="deleteCodeInput" class="form-control modal-input" placeholder="0000" maxlength="4" autocomplete="off">
            <p id="deleteCodeError" class="text-red" style="display: none; margin-bottom: 1rem; font-size: 0.84rem;">Código incorreto. Tente novamente.</p>
            <div class="modal-actions" style="justify-content: center;">
                <button type="button" class="btn btn-secondary" onclick="closeSecureDeleteModal()">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn"><i class="fas fa-trash"></i> Excluir Registro</button>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileSidebar(open) {
            document.getElementById('adminSidebar').classList.toggle('open', open);
            document.getElementById('sidebarBackdrop').classList.toggle('open', open);
        }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const el = document.createElement('div');
            el.className = 'toast-item';
            const iconMap = {
                success: '<i class="fas fa-circle-check" style="color:var(--success)"></i>',
                error: '<i class="fas fa-circle-exclamation" style="color:var(--danger)"></i>',
                info: '<i class="fas fa-circle-info" style="color:var(--accent)"></i>',
                warning: '<i class="fas fa-triangle-exclamation" style="color:var(--warning)"></i>',
            };
            el.innerHTML = `${iconMap[type] || iconMap.info}<span>${message}</span>`;
            container.appendChild(el);
            setTimeout(() => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(8px)';
                el.style.transition = 'all 0.25s ease';
                setTimeout(() => el.remove(), 260);
            }, 3800);
        }

        function showLoader() {
            document.getElementById('scrapingLoader').style.display = 'flex';
        }

        // Secure Deletion Logic
        let formToSubmit = null;
        let expectedCode = '';

        function openSecureDeleteModal(formElement) {
            formToSubmit = formElement;
            expectedCode = Math.floor(1000 + Math.random() * 9000).toString();
            document.getElementById('deleteCodeDisplay').innerText = expectedCode;
            document.getElementById('deleteCodeInput').value = '';
            document.getElementById('deleteCodeError').style.display = 'none';
            document.getElementById('secureDeleteModal').classList.add('open');
            setTimeout(() => document.getElementById('deleteCodeInput').focus(), 50);
        }

        function closeSecureDeleteModal() {
            document.getElementById('secureDeleteModal').classList.remove('open');
            formToSubmit = null;
        }

        function submitSecureDelete() {
            const enteredCode = document.getElementById('deleteCodeInput').value.trim();
            if (enteredCode === expectedCode && formToSubmit) {
                formToSubmit.submit();
            } else {
                document.getElementById('deleteCodeError').style.display = 'block';
            }
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', submitSecureDelete);
        document.getElementById('deleteCodeInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitSecureDelete();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSecureDeleteModal();
                toggleMobileSidebar(false);
                if (typeof closeUnifiedPanel === 'function') closeUnifiedPanel();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.secure-delete-form').forEach(form => {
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
