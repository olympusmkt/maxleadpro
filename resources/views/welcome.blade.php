<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MaxLeadPro - Extrator de Leads Inteligente</title>
    <link rel="stylesheet" href="{{ asset('css/custom-admin.css') }}">
    <style>
        .stats-row {
            display: flex;
            gap: 2rem;
            justify-content: center;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }
        .stat-item {
            text-align: center;
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            backdrop-filter: blur(8px);
            min-width: 140px;
        }
        .stat-num {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--accent);
        }
        .stat-desc {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="radial-bg"></div>
    
    <main class="landing-hero">
        <div class="logo-icon" style="margin-bottom: 2rem; width: 60px; height: 60px; border-radius: 18px;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 32px; height: 32px; color: white;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
        </div>
        
        <div class="landing-tagline">Extração Automatizada de Clientes</div>
        <h1 class="landing-title">Capture leads qualificados do Google Maps com um clique.</h1>
        <p class="landing-desc">
            MaxLeadPro é uma solução inteligente baseada no padrão MVC que busca estabelecimentos locais usando a API oficial do Google Maps, enriquecendo os resultados em segundo plano com e-mails reais diretamente dos websites das empresas.
        </p>

        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-num">{{ $stats['total_leads'] }}</div>
                <div class="stat-desc">Leads Salvos</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">{{ $stats['total_searches'] }}</div>
                <div class="stat-desc">Pesquisas Realizadas</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">{{ $stats['with_email'] }}</div>
                <div class="stat-desc">E-mails Extraídos</div>
            </div>
        </div>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2.5rem; border-radius: 12px;">
                Acessar Painel Admin
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </main>
</body>
</html>
