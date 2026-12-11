<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B0907">
    <title>MaxLeadPro — @yield('title', 'Painel Administrativo')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom-admin.css') }}?v={{ filemtime(public_path('css/custom-admin.css')) }}">
    <style>
        .nav-step-group { margin: 2px 0; }
        .nav-step-group > summary { list-style: none; cursor: pointer; }
        .nav-step-group > summary::-webkit-details-marker { display: none; }
        .nav-step-caret {
            margin-left: auto;
            font-size: 0.65rem;
            color: var(--text-muted);
            transition: transform 0.18s ease;
        }
        .nav-step-group[open] > summary .nav-step-caret { transform: rotate(180deg); color: var(--accent); }
        .nav-submenu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            margin: 4px 0 6px 18px;
            padding-left: 10px;
            border-left: 1px solid rgba(200, 121, 74, 0.28);
        }
        .nav-submenu .nav-link {
            padding: 0.44rem 0.62rem;
            font-size: 0.8rem;
        }
        .nav-submenu .nav-icon {
            width: 24px;
            height: 24px;
            font-size: 0.72rem;
        }
        .nav-submenu .nav-meta { font-size: 0.65rem; }
        .sidebar.collapsed .nav-submenu,
        .sidebar.collapsed .nav-step-caret { display: none !important; }
    </style>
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

    @php
        $routeName = request()->route()?->getName() ?? '';
        $user = auth()->user();
        $userName = $user->name ?? 'Operador';
        $firstName = explode(' ', trim($userName))[0] ?? 'Operador';
        $isAdmin = $user && method_exists($user, 'isAdmin') && $user->isAdmin();

        $moduleKicker = match (true) {
            request()->routeIs('admin.dashboard') => 'Visão executiva',
            request()->routeIs('admin.capture') => 'Etapa 1 · Captação',
            request()->routeIs('admin.leads') => 'Etapa 2 · Ranking & base',
            request()->routeIs('admin.page-generator', 'admin.page-generator.generated', 'admin.templates', 'admin.images') => 'Etapa 3 · Presença digital',
            request()->routeIs('admin.prospecting', 'admin.prospecting.history', 'admin.messages') => 'Etapa 4 · Prospecção',
            request()->routeIs('admin.financial') => 'Etapa 5 · Receita',
            request()->routeIs('admin.training') => 'Academia comercial',
            request()->routeIs('admin.ai-studio') => 'Inteligência aplicada',
            request()->routeIs('admin.search-history') => 'Auditoria de buscas',
            request()->routeIs('admin.users') => 'Governança de acessos',
            default => 'Growth OS',
        };

        $commandItems = [
            ['group' => 'Navegação', 'label' => 'Painel executivo', 'desc' => 'Visão geral e pulso da operação', 'icon' => 'fa-chart-pie', 'url' => route('admin.dashboard'), 'keywords' => 'painel dashboard inicio visao'],
            ['group' => 'Navegação', 'label' => 'Treinamento', 'desc' => 'Academia comercial gamificada', 'icon' => 'fa-graduation-cap', 'url' => route('admin.training'), 'keywords' => 'treinamento curso academia xp'],
            ['group' => 'Navegação', 'label' => 'Captação de leads', 'desc' => 'Varredura e enriquecimento por nicho', 'icon' => 'fa-satellite-dish', 'url' => route('admin.capture'), 'keywords' => 'captar captacao leads google places'],
            ['group' => 'Navegação', 'label' => 'Ranking & base', 'desc' => 'Score, tier, filtros e deduplicação', 'icon' => 'fa-ranking-star', 'url' => route('admin.leads'), 'keywords' => 'leads base ranking score tier filtros'],
            ['group' => 'Navegação', 'label' => 'Estúdio de páginas', 'desc' => 'Criar páginas para um ou vários leads', 'icon' => 'fa-wand-magic-sparkles', 'url' => route('admin.page-generator'), 'keywords' => 'gerar pagina site landing lp'],
            ['group' => 'Navegação', 'label' => 'Páginas geradas', 'desc' => 'Biblioteca de páginas e previews', 'icon' => 'fa-globe', 'url' => route('admin.page-generator.generated'), 'keywords' => 'paginas geradas preview lp'],
            ['group' => 'Navegação', 'label' => 'Biblioteca de modelos', 'desc' => 'Modelos prontos e personalizados', 'icon' => 'fa-layer-group', 'url' => route('admin.templates'), 'keywords' => 'templates modelos lp'],
            ['group' => 'Navegação', 'label' => 'Biblioteca de imagens', 'desc' => 'Acervo por setor e banco geral', 'icon' => 'fa-images', 'url' => route('admin.images'), 'keywords' => 'imagens fotos acervo setores'],
            ['group' => 'Navegação', 'label' => 'AI Studio', 'desc' => 'Edição da aplicação e páginas por prompt', 'icon' => 'fa-wand-magic-sparkles', 'url' => route('admin.ai-studio'), 'keywords' => 'ia ai studio prompt editar codigo'],
            ['group' => 'Navegação', 'label' => 'Funil & prospecção', 'desc' => 'Kanban, cadência e WhatsApp', 'icon' => 'fa-columns', 'url' => route('admin.prospecting'), 'keywords' => 'funil kanban prospeccao whatsapp'],
            ['group' => 'Navegação', 'label' => 'Templates WhatsApp', 'desc' => 'Copy, spintax e variações', 'icon' => 'fa-comment-dots', 'url' => route('admin.messages'), 'keywords' => 'mensagens whatsapp templates spintax'],
            ['group' => 'Navegação', 'label' => 'Contratos & ganhos', 'desc' => 'MRR, ARR, propostas e minutas', 'icon' => 'fa-file-contract', 'url' => route('admin.financial'), 'keywords' => 'contratos financeiro mrr arr receita'],
            ['group' => 'Navegação', 'label' => 'Histórico de buscas', 'desc' => 'Sessões e rastreabilidade da captação', 'icon' => 'fa-clock-rotate-left', 'url' => route('admin.search-history'), 'keywords' => 'historico buscas sessoes auditoria'],

            ['group' => 'Ações rápidas', 'label' => 'Nova captação', 'desc' => 'Abrir a varredura guiada', 'icon' => 'fa-satellite-dish', 'url' => route('admin.capture'), 'keywords' => 'nova captacao captar'],
            ['group' => 'Ações rápidas', 'label' => 'Gerar uma página', 'desc' => 'Entrar no estúdio de páginas', 'icon' => 'fa-bolt', 'url' => route('admin.page-generator'), 'keywords' => 'gerar pagina lp'],
            ['group' => 'Ações rápidas', 'label' => 'Abrir o kanban', 'desc' => 'Trabalhar o funil agora', 'icon' => 'fa-columns', 'url' => route('admin.prospecting'), 'keywords' => 'kanban funil prospectar'],
            ['group' => 'Ações rápidas', 'label' => 'Novo contrato', 'desc' => 'Ir para contratos e ganhos', 'icon' => 'fa-file-signature', 'url' => route('admin.financial'), 'keywords' => 'novo contrato proposta minuta'],
            ['group' => 'Ações rápidas', 'label' => 'Exportar leads em CSV', 'desc' => 'Baixar a base com os filtros atuais', 'icon' => 'fa-file-csv', 'url' => route('admin.leads.export'), 'keywords' => 'exportar csv leads baixar'],
            ['group' => 'Ações rápidas', 'label' => 'Abrir página inicial', 'desc' => 'Voltar para a landing pública', 'icon' => 'fa-house', 'url' => route('home'), 'keywords' => 'home landing site inicial'],
        ];

        if ($isAdmin) {
            $commandItems[] = ['group' => 'Navegação', 'label' => 'Operadores & acessos', 'desc' => 'Usuários, permissões e governança', 'icon' => 'fa-users-gear', 'url' => route('admin.users'), 'keywords' => 'usuarios operadores acessos admin'];
        }
    @endphp

    <div class="admin-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="logo-container">
                    <div class="logo-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 20V6l8 7 8-7v14" />
                        </svg>
                    </div>
                    <div class="logo-copy">
                        <span class="logo-text">MaxLead<span>Pro</span></span>
                        <div class="brand-tag">Growth OS 2.0</div>
                    </div>
                </a>
                <button type="button" class="sidebar-collapse-btn" onclick="toggleSidebarCollapse()" aria-label="Recolher menu lateral" title="Recolher menu">
                    <i class="fas fa-angles-left"></i>
                </button>
            </div>

            @if($user && $user->tenants->count() > 0)
                <div class="workspace-card">
                    <div class="workspace-label"><i class="fas fa-building"></i> Agência ativa</div>
                    <form action="{{ route('admin.tenant.switch', $user->current_tenant_id ?? 1) }}" method="POST" id="tenant-switch-form">
                        @csrf
                        <select onchange="document.getElementById('tenant-switch-form').action = '{{ route('admin.tenant.switch', 'TENANT_ID') }}'.replace('TENANT_ID', this.value); document.getElementById('tenant-switch-form').submit();" class="workspace-select">
                            @foreach($user->tenants as $tenant)
                                <option value="{{ $tenant->id }}" {{ $user->current_tenant_id == $tenant->id ? 'selected' : '' }}>
                                    {{ $tenant->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @endif

            <button type="button" class="command-trigger" onclick="openCommandPalette()" title="Busca global (Ctrl+K)">
                <i class="fas fa-magnifying-glass"></i>
                <span>Buscar ou ir para...</span>
                <kbd>Ctrl K</kbd>
            </button>

            <a href="{{ route('admin.capture') }}" class="sidebar-cta" title="Nova captação">
                <i class="fas fa-satellite-dish"></i>
                <span>Nova captação</span>
                <i class="fas fa-arrow-right"></i>
            </a>

            <nav class="sidebar-nav" aria-label="Navegação principal">
                <div class="nav-group">
                    <div class="nav-group-label">Visão geral</div>

                    <a href="{{ route('admin.dashboard') }}" title="Painel executivo" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-chart-pie"></i></span>
                        <span class="nav-copy">
                            <span class="nav-label">Painel executivo</span>
                            <span class="nav-meta">Pulso da operação</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.training') }}" title="Treinamento" class="nav-link {{ request()->routeIs('admin.training') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-graduation-cap"></i></span>
                        <span class="nav-copy">
                            <span class="nav-label">Treinamento</span>
                            <span class="nav-meta">Academia comercial</span>
                        </span>
                        <span class="nav-badge">1.0</span>
                    </a>
                </div>

                @php
                    $step3Active = request()->routeIs('admin.page-generator*', 'admin.templates', 'admin.images', 'admin.ai-studio*');
                    $step4Active = request()->routeIs('admin.prospecting*', 'admin.messages');
                @endphp

                <div class="nav-group">
                    <div class="nav-group-label">Jornada comercial (1 → 5)</div>

                    <a href="{{ route('admin.capture') }}" title="Captação de leads" class="nav-link {{ request()->routeIs('admin.capture') ? 'active' : '' }}">
                        <span class="nav-icon nav-icon-step">1</span>
                        <span class="nav-copy">
                            <span class="nav-label">Captação de leads</span>
                            <span class="nav-meta">Varredura &amp; enriquecimento</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.leads') }}" title="Ranking & base" class="nav-link {{ request()->routeIs('admin.leads') ? 'active' : '' }}">
                        <span class="nav-icon nav-icon-step">2</span>
                        <span class="nav-copy">
                            <span class="nav-label">Ranking &amp; base</span>
                            <span class="nav-meta">Score, tier &amp; filtros</span>
                        </span>
                        @if(isset($navCounters['leads']))
                            <span class="nav-badge">{{ $navCounters['leads'] }}</span>
                        @endif
                    </a>

                    <details class="nav-step-group" {{ $step3Active ? 'open' : '' }}>
                        <summary class="nav-link {{ $step3Active ? 'active' : '' }}" title="Presença digital (Etapa 3)">
                            <span class="nav-icon nav-icon-step">3</span>
                            <span class="nav-copy">
                                <span class="nav-label">Presença digital</span>
                                <span class="nav-meta">Páginas, modelos &amp; IA</span>
                            </span>
                            @if(isset($navCounters['pages']))
                                <span class="nav-badge">{{ $navCounters['pages'] }}</span>
                            @endif
                            <i class="fas fa-chevron-down nav-step-caret"></i>
                        </summary>
                        <div class="nav-submenu">
                            <a href="{{ route('admin.page-generator') }}" title="Estúdio de páginas" class="nav-link {{ request()->routeIs('admin.page-generator') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="fas fa-bolt"></i></span>
                                <span class="nav-copy">
                                    <span class="nav-label">Estúdio de páginas</span>
                                    <span class="nav-meta">Gerar por lead ou lote</span>
                                </span>
                                @if(isset($navCounters['pending_queue']) && $navCounters['pending_queue'] > 0)
                                    <span class="nav-badge">{{ $navCounters['pending_queue'] }}</span>
                                @endif
                            </a>

                            <a href="{{ route('admin.ai-studio') }}" title="AI Studio" class="nav-link {{ request()->routeIs('admin.ai-studio*') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="fas fa-wand-magic-sparkles"></i></span>
                                <span class="nav-copy">
                                    <span class="nav-label">AI Studio</span>
                                    <span class="nav-meta">Estúdio guiado &amp; IA</span>
                                </span>
                                <span class="nav-badge nav-badge-ai">IA</span>
                            </a>

                            <a href="{{ route('admin.page-generator.generated') }}" title="Páginas geradas" class="nav-link {{ request()->routeIs('admin.page-generator.generated') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="fas fa-globe"></i></span>
                                <span class="nav-copy">
                                    <span class="nav-label">Páginas geradas</span>
                                    <span class="nav-meta">Biblioteca de LPs</span>
                                </span>
                                @if(isset($navCounters['pages']))
                                    <span class="nav-badge">{{ $navCounters['pages'] }}</span>
                                @endif
                            </a>

                            <a href="{{ route('admin.templates') }}" title="Biblioteca de modelos" class="nav-link {{ request()->routeIs('admin.templates') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="fas fa-layer-group"></i></span>
                                <span class="nav-copy">
                                    <span class="nav-label">Biblioteca de modelos</span>
                                    <span class="nav-meta">Prontos &amp; personalizados</span>
                                </span>
                                <span class="nav-badge">{{ count(\App\Services\TemplateGeneratorService::getAvailableTemplates()) }}</span>
                            </a>

                            <a href="{{ route('admin.images') }}" title="Biblioteca de imagens" class="nav-link {{ request()->routeIs('admin.images') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="fas fa-images"></i></span>
                                <span class="nav-copy">
                                    <span class="nav-label">Biblioteca de imagens</span>
                                    <span class="nav-meta">Acervo por setor</span>
                                </span>
                            </a>
                        </div>
                    </details>

                    <details class="nav-step-group" {{ $step4Active ? 'open' : '' }}>
                        <summary class="nav-link {{ $step4Active ? 'active' : '' }}" title="Funil & prospecção (Etapa 4)">
                            <span class="nav-icon nav-icon-step">4</span>
                            <span class="nav-copy">
                                <span class="nav-label">Funil &amp; prospecção</span>
                                <span class="nav-meta">Kanban &amp; WhatsApp</span>
                            </span>
                            <i class="fas fa-chevron-down nav-step-caret"></i>
                        </summary>
                        <div class="nav-submenu">
                            <a href="{{ route('admin.prospecting') }}" title="Kanban & cadência" class="nav-link {{ request()->routeIs('admin.prospecting*') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="fas fa-columns"></i></span>
                                <span class="nav-copy">
                                    <span class="nav-label">Kanban &amp; cadência</span>
                                    <span class="nav-meta">Pipeline comercial</span>
                                </span>
                            </a>

                            <a href="{{ route('admin.messages') }}" title="Templates WhatsApp" class="nav-link {{ request()->routeIs('admin.messages') ? 'active' : '' }}">
                                <span class="nav-icon"><i class="fab fa-whatsapp"></i></span>
                                <span class="nav-copy">
                                    <span class="nav-label">Templates WhatsApp</span>
                                    <span class="nav-meta">Copy &amp; spintax</span>
                                </span>
                            </a>
                        </div>
                    </details>

                    <a href="{{ route('admin.financial') }}" title="Contratos & ganhos" class="nav-link {{ request()->routeIs('admin.financial') ? 'active' : '' }}">
                        <span class="nav-icon nav-icon-step">5</span>
                        <span class="nav-copy">
                            <span class="nav-label">Contratos &amp; ganhos</span>
                            <span class="nav-meta">MRR, ARR &amp; minutas</span>
                        </span>
                        @if(isset($navCounters['active_contracts']) && $navCounters['active_contracts'] > 0)
                            <span class="nav-badge">{{ $navCounters['active_contracts'] }}</span>
                        @endif
                    </a>
                </div>

                <div class="nav-group">
                    <div class="nav-group-label">Sistema</div>

                    <a href="{{ route('admin.search-history') }}" title="Histórico de buscas" class="nav-link {{ request()->routeIs('admin.search-history') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-clock-rotate-left"></i></span>
                        <span class="nav-copy">
                            <span class="nav-label">Histórico de buscas</span>
                            <span class="nav-meta">Auditoria da captação</span>
                        </span>
                    </a>

                    @if($isAdmin)
                        <a href="{{ route('admin.users') }}" title="Operadores & acessos" class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-users-gear"></i></span>
                            <span class="nav-copy">
                                <span class="nav-label">Operadores & acessos</span>
                                <span class="nav-meta">Governança</span>
                            </span>
                        </a>
                    @endif
                </div>
            </nav>

            @if((isset($sidebarNicheCounts) && $sidebarNicheCounts->isNotEmpty()) || (isset($sidebarDDDs) && $sidebarDDDs->isNotEmpty()))
                <details class="sidebar-details">
                    <summary><i class="fas fa-filter"></i> Atalhos da base</summary>
                    @if(isset($sidebarNicheCounts) && $sidebarNicheCounts->isNotEmpty())
                        <div class="sidebar-link-list">
                            @foreach($sidebarNicheCounts as $nc)
                                <a href="{{ route('admin.leads', ['niche' => $nc->niche]) }}" class="sidebar-chip">{{ $nc->niche }} · {{ $nc->total }}</a>
                            @endforeach
                        </div>
                    @endif
                    @if(isset($sidebarDDDs) && $sidebarDDDs->isNotEmpty())
                        <div class="sidebar-link-list">
                            @foreach($sidebarDDDs as $d)
                                <a href="{{ route('admin.leads', ['ddd' => $d]) }}" class="sidebar-chip">({{ $d }})</a>
                            @endforeach
                        </div>
                    @endif
                </details>
            @endif

            <div class="sidebar-foot">
                <div class="sidebar-status">
                    <span class="status-dot"></span>
                    <span>Operação online</span>
                    <span class="status-meta">{{ $navCounters['leads'] ?? 0 }} leads</span>
                </div>
                <div class="user-card">
                    <span class="user-avatar">{{ mb_strtoupper(mb_substr($userName, 0, 1)) }}</span>
                    <div class="user-card-copy">
                        <strong>{{ $userName }}</strong>
                        <span>{{ $isAdmin ? 'Administrador' : 'Operador' }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="user-card-menu" title="Sair da conta" aria-label="Sair da conta">
                            <i class="fas fa-arrow-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <div class="topbar-kicker">
                        <span class="kicker-dot"></span>
                        {{ $moduleKicker }}
                        <span class="kicker-sep">/</span>
                        {{ now()->locale('pt_BR')->translatedFormat('d \d\e M') }}
                    </div>
                    <div class="topbar-title-line">
                        <button type="button" class="mobile-menu-btn" onclick="toggleMobileSidebar(true)" aria-label="Abrir menu">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h1 class="page-title">@yield('header_title', 'Painel administrativo')</h1>
                    </div>
                    @hasSection('header_subtitle')
                        <p class="page-subtitle">@yield('header_subtitle')</p>
                    @endif
                </div>

                <div class="topbar-actions">
                    <button type="button" class="topbar-search" onclick="openCommandPalette()" title="Busca global (Ctrl+K)">
                        <i class="fas fa-magnifying-glass"></i>
                        <span>Buscar</span>
                        <kbd>Ctrl K</kbd>
                    </button>

                    <span class="status-chip">
                        <span class="status-dot"></span>
                        Base: {{ $navCounters['leads'] ?? 0 }}
                    </span>

                    @yield('header_actions')

                    <div class="user-menu">
                        <button type="button" class="user-menu-trigger" onclick="toggleUserMenu(event)" aria-label="Menu do usuário">
                            <span class="user-avatar">{{ mb_strtoupper(mb_substr($userName, 0, 1)) }}</span>
                            <span class="user-menu-copy">
                                <strong>{{ $firstName }}</strong>
                                <span>{{ $isAdmin ? 'Administrador' : 'Operador' }}</span>
                            </span>
                            <i class="fas fa-chevron-down"></i>
                        </button>

                        <div class="user-menu-pop" id="userMenuPop">
                            <a href="{{ route('home') }}">
                                <i class="fas fa-house"></i> Página inicial
                            </a>
                            <a href="{{ route('admin.training') }}">
                                <i class="fas fa-graduation-cap"></i> Treinamento
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="danger-item">
                                    <i class="fas fa-arrow-right-from-bracket"></i> Sair da conta
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="context-bar" aria-hidden="true"></div>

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

    <!-- Command Palette -->
    <div class="command-overlay" id="commandOverlay" onclick="if(event.target === this) closeCommandPalette()">
        <div class="command-panel" role="dialog" aria-modal="true" aria-label="Busca global">
            <div class="command-input-wrap">
                <i class="fas fa-magnifying-glass"></i>
                <input type="text" id="commandInput" class="command-input" placeholder="Ir para um módulo ou executar uma ação..." autocomplete="off" spellcheck="false">
                <kbd>ESC</kbd>
            </div>
            <div class="command-results" id="commandResults"></div>
            <div class="command-foot">
                <span><kbd>↑</kbd> <kbd>↓</kbd> navegar</span>
                <span><kbd>Enter</kbd> abrir</span>
                <span><kbd>Esc</kbd> fechar</span>
                <span style="margin-left:auto;">{{ count($commandItems) }} comandos</span>
            </div>
        </div>
    </div>

    <!-- Secure Deletion Modal -->
    <div id="secureDeleteModal" class="modal-overlay" onclick="if(event.target === this) closeSecureDeleteModal()">
        <div class="modal-box" style="max-width: 420px; border-color: rgba(216, 107, 90, 0.5); text-align: center;">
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
        const COMMANDS = @json($commandItems);

        function toggleMobileSidebar(open) {
            document.getElementById('adminSidebar').classList.toggle('open', open);
            document.getElementById('sidebarBackdrop').classList.toggle('open', open);
        }

        function toggleSidebarCollapse() {
            document.body.classList.toggle('sidebar-collapsed');
            try {
                localStorage.setItem('mlp-sidebar-collapsed', document.body.classList.contains('sidebar-collapsed') ? '1' : '0');
            } catch (e) {}
        }

        function toggleUserMenu(event) {
            if (event) event.stopPropagation();
            document.getElementById('userMenuPop').classList.toggle('open');
        }

        let commandFiltered = [];
        let commandIndex = 0;

        function openCommandPalette() {
            const overlay = document.getElementById('commandOverlay');
            const input = document.getElementById('commandInput');
            overlay.classList.add('open');
            input.value = '';
            commandIndex = 0;
            renderCommands('');
            setTimeout(() => input.focus(), 30);
        }

        function closeCommandPalette() {
            document.getElementById('commandOverlay').classList.remove('open');
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            }[char]));
        }

        function renderCommands(query) {
            const term = String(query || '').trim().toLowerCase();
            commandFiltered = COMMANDS.filter((item) => {
                const haystack = `${item.label} ${item.desc} ${item.keywords} ${item.group}`.toLowerCase();
                return !term || term.split(/\s+/).every((word) => haystack.includes(word));
            });

            const container = document.getElementById('commandResults');
            if (!commandFiltered.length) {
                container.innerHTML = '<div class="command-empty"><i class="fas fa-magnifying-glass"></i>Nenhum comando encontrado.<br>Tente "captar", "página", "funil" ou "contrato".</div>';
                return;
            }

            const groups = [];
            commandFiltered.forEach((item, index) => {
                let group = groups.find((entry) => entry.name === item.group);
                if (!group) {
                    group = { name: item.group, items: [] };
                    groups.push(group);
                }
                group.items.push({ ...item, index });
            });

            container.innerHTML = groups.map((group) => `
                <div class="command-group-label">${escapeHtml(group.name)}</div>
                ${group.items.map((item) => `
                    <button type="button" class="command-item ${item.index === commandIndex ? 'active' : ''}" data-command-index="${item.index}">
                        <span class="command-item-icon"><i class="fas ${escapeHtml(item.icon)}"></i></span>
                        <span class="command-item-copy">
                            <strong>${escapeHtml(item.label)}</strong>
                            <span>${escapeHtml(item.desc)}</span>
                        </span>
                        <i class="fas fa-arrow-right command-item-arrow"></i>
                    </button>
                `).join('')}
            `).join('');

            container.querySelectorAll('[data-command-index]').forEach((button) => {
                button.addEventListener('click', () => executeCommand(Number(button.dataset.commandIndex)));
            });
        }

        function updateCommandActive() {
            const items = document.querySelectorAll('.command-item');
            items.forEach((item) => {
                item.classList.toggle('active', Number(item.dataset.commandIndex) === commandIndex);
            });
            const active = document.querySelector('.command-item.active');
            if (active) active.scrollIntoView({ block: 'nearest' });
        }

        function executeCommand(index) {
            const item = commandFiltered[index];
            if (item && item.url) {
                window.location.href = item.url;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            try {
                if (localStorage.getItem('mlp-sidebar-collapsed') === '1' && window.innerWidth > 1024) {
                    document.body.classList.add('sidebar-collapsed');
                }
            } catch (e) {}

            const input = document.getElementById('commandInput');
            input.addEventListener('input', function (event) {
                commandIndex = 0;
                renderCommands(event.target.value);
            });

            document.addEventListener('keydown', function (event) {
                const overlay = document.getElementById('commandOverlay');
                const isOpen = overlay.classList.contains('open');

                if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                    event.preventDefault();
                    isOpen ? closeCommandPalette() : openCommandPalette();
                    return;
                }

                if (!isOpen) return;

                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeCommandPalette();
                } else if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    commandIndex = Math.min(commandIndex + 1, commandFiltered.length - 1);
                    updateCommandActive();
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    commandIndex = Math.max(commandIndex - 1, 0);
                    updateCommandActive();
                } else if (event.key === 'Enter') {
                    event.preventDefault();
                    executeCommand(commandIndex);
                }
            });

            document.addEventListener('click', function (event) {
                document.getElementById('userMenuPop').classList.remove('open');
            });

            document.getElementById('userMenuPop').addEventListener('click', function (event) {
                event.stopPropagation();
            });

            document.querySelectorAll('.secure-delete-form').forEach((form) => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    openSecureDeleteModal(this);
                });
            });
        });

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
        document.getElementById('deleteCodeInput').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitSecureDelete();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSecureDeleteModal();
                toggleMobileSidebar(false);
                closeCommandPalette();
                document.getElementById('userMenuPop').classList.remove('open');
                if (typeof closeUnifiedPanel === 'function') closeUnifiedPanel();
            }
        });

        // Keep-alive automático de sessão e renovação de CSRF para abas abertas do admin
        (function initAdminSessionKeepAlive() {
            const pingUrl = @json(route('admin.session.ping'));
            const loginUrl = @json(route('login'));
            let lastPing = Date.now();

            async function pingSession() {
                try {
                    const res = await fetch(pingUrl, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    });

                    if (res.status === 401 || res.status === 419 || res.redirected && res.url.includes('/login')) {
                        if (typeof showToast === 'function') {
                            showToast('Sua sessão expirou. Redirecionando para o login...', 'error');
                        }
                        setTimeout(() => { window.location.href = loginUrl; }, 900);
                        return;
                    }

                    if (res.ok) {
                        const data = await res.json().catch(() => null);
                        if (data && data.csrf) {
                            const meta = document.querySelector('meta[name="csrf-token"]');
                            if (meta) meta.setAttribute('content', data.csrf);
                            document.querySelectorAll('input[name="_token"]').forEach(el => {
                                el.value = data.csrf;
                            });
                            if (typeof AI !== 'undefined' && AI) {
                                AI.csrf = data.csrf;
                            }
                        }
                        lastPing = Date.now();
                    }
                } catch (e) {
                    // Ignora falhas momentâneas de rede
                }
            }

            setInterval(pingSession, 10 * 60 * 1000);
            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'visible' && (Date.now() - lastPing) > 5 * 60 * 1000) {
                    pingSession();
                }
            });
        })();
    </script>
    @yield('scripts')
</body>
</html>
