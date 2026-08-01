<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MaxLeadPro') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #000000; color: #ededed; }
        .card-container { background: #0a0a0a; border: 1px solid #27272a; }
    </style>
</head>
<body class="font-sans antialiased text-sm">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div class="mb-6">
            <a href="/" class="flex items-center gap-2">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <span class="font-bold text-xl tracking-tight text-white">MaxLeadPro</span>
            </a>
        </div>

        <div class="w-full sm:max-w-sm mt-2 px-6 py-6 card-container sm:rounded-lg shadow-sm">
            {{ $slot }}
        </div>
        
        <div class="mt-6 text-xs text-gray-500">
            &copy; {{ date('Y') }} MaxLeadPro Inc.
        </div>
    </div>
</body>
</html>