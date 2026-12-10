<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B0907">

    <title>{{ config('app.name', 'MaxLeadPro') }} - Acesso</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/custom-admin.css') }}?v={{ filemtime(public_path('css/custom-admin.css')) }}">
</head>
<body class="auth-body">
    <div class="radial-bg"></div>

    <div class="auth-shell">
        <aside class="auth-brand">
            <a href="{{ route('home') }}" class="logo-container" style="margin-bottom: 0; padding: 0;">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20V6l8 7 8-7v14" />
                    </svg>
                </div>
                <div>
                    <span class="logo-text">MaxLead<span>Pro</span></span>
                    <div class="brand-tag">Growth OS 2.0</div>
                </div>
            </a>

            <div class="auth-brand-copy">
                <span class="auth-eyebrow">Inteligência de mercado aplicada</span>
                <h1>Prospecção com <em>intenção</em>.<br>Fechamento com método.</h1>
                <p>
                    Um único sistema para captar, qualificar, gerar presença digital e conduzir
                    cada oportunidade até o contrato. Menos achismo. Mais receita previsível.
                </p>

                <ul class="auth-points">
                    <li><i class="fas fa-circle"></i> Score, tier e nível de consciência em tempo real</li>
                    <li><i class="fas fa-circle"></i> Páginas de alta conversão geradas a partir do lead</li>
                    <li><i class="fas fa-circle"></i> Funil, cadência e minuta de contrato no mesmo lugar</li>
                </ul>
            </div>

            <div class="auth-foot">
                &copy; {{ date('Y') }} MaxLeadPro · Growth OS · Dados tratados com sigilo e LGPD.
            </div>
        </aside>

        <main class="auth-panel">
            <div class="auth-panel-inner">
                <a href="{{ route('home') }}" class="auth-mobile-brand logo-container" style="padding: 0; margin-bottom: 1.5rem;">
                    <div class="logo-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 20V6l8 7 8-7v14" />
                        </svg>
                    </div>
                    <span class="logo-text">MaxLead<span>Pro</span></span>
                </a>

                <div class="auth-card">
                    {{ $slot }}
                </div>

                <p class="auth-legal">
                    Ambiente seguro · Acesso monitorado<br>
                    Ao entrar, você concorda com os termos de uso e a política de privacidade.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
