<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MaxLeadPro') }} - Login</title>
    <link rel="stylesheet" href="{{ asset('css/custom-admin.css') }}">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background-color: var(--bg-main);
        }
        .guest-container {
            width: 100%;
            max-width: 450px;
            padding: 2rem;
            z-index: 10;
        }
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-decoration: none;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="radial-bg"></div>

    <div class="guest-container">
        <a href="/" class="logo-container">
            <div class="logo-icon" style="width: 48px; height: 48px;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 32px; height: 32px; color: white;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.3 16.2L12 18.5l-3.3-2.3m6.6-4.6L12 13.9l-3.3-2.3M12 3.75l7.5 5.25L12 14.25 4.5 9 12 3.75z" />
                </svg>
            </div>
            <span class="logo-text" style="font-size: 2rem;">MaxLead<span>Pro</span></span>
        </a>

        <div class="card" style="padding: 2.5rem 2rem;">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
