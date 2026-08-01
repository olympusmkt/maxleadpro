<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MaxLeadPro - Inteligência Comercial e Automação de Vendas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white selection:bg-indigo-500 selection:text-white">
    
    <!-- Navbar -->
    <header class="fixed w-full z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <span class="font-bold text-xl tracking-tight">MaxLeadPro</span>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="#funcionalidades" class="text-sm font-medium hover:text-indigo-600 dark:hover:text-indigo-400 transition">Funcionalidades</a>
                    <a href="#como-funciona" class="text-sm font-medium hover:text-indigo-600 dark:hover:text-indigo-400 transition">Como Funciona</a>
                    <a href="#planos" class="text-sm font-medium hover:text-indigo-600 dark:hover:text-indigo-400 transition">Planos</a>
                </nav>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-semibold hover:text-indigo-600 dark:hover:text-indigo-400">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium hover:text-indigo-600 dark:hover:text-indigo-400">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition">Criar Conta grátis</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMTU2LCAxNjMs 175LCAwLjEpIi8+PC9zdmc+')] [mask-image:linear-gradient(to_bottom,white,transparent)]"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-8">
                Prospecção que <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-cyan-400">Gera Vendas</span>
            </h1>
            <p class="max-w-2xl mx-auto text-xl text-gray-600 dark:text-gray-300 mb-10">
                O MaxLeadPro é a plataforma definitiva de Inteligência Comercial e Automação de Vendas B2B. Multiplique seus resultados com deduplicação avançada e score preditivo.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('register') }}" class="px-8 py-4 rounded-xl text-lg font-bold text-white bg-indigo-600 hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition transform hover:-translate-y-1">Começar Agora</a>
                <a href="#como-funciona" class="px-8 py-4 rounded-xl text-lg font-bold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-indigo-500 transition">Ver como funciona</a>
            </div>
        </div>
    </section>

    <!-- Step by step -->
    <section id="como-funciona" class="py-24 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Como funciona o fluxo de sucesso</h2>
                <p class="text-gray-600 dark:text-gray-400">Um passo a passo simples para acelerar seu pipeline de vendas.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                <!-- Linha conectando os passos -->
                <div class="hidden md:block absolute top-12 left-1/6 right-1/6 h-0.5 bg-gray-200 dark:bg-gray-700 z-0"></div>
                
                <!-- Step 1 -->
                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 mx-auto bg-indigo-50 dark:bg-indigo-900/30 rounded-full flex items-center justify-center mb-6 shadow-sm border border-indigo-100 dark:border-indigo-800">
                        <span class="text-3xl font-black text-indigo-600 dark:text-indigo-400">1</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Captação Inteligente</h3>
                    <p class="text-gray-600 dark:text-gray-400">Os leads entram automaticamente no sistema, passando por nosso filtro de Deduplicação em tempo real para evitar redundâncias na sua base.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 mx-auto bg-cyan-50 dark:bg-cyan-900/30 rounded-full flex items-center justify-center mb-6 shadow-sm border border-cyan-100 dark:border-cyan-800">
                        <span class="text-3xl font-black text-cyan-600 dark:text-cyan-400">2</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Enriquecimento e Score</h3>
                    <p class="text-gray-600 dark:text-gray-400">A Inteligência Artificial calcula o Score do lead e enriquece os dados faltantes, classificando a temperatura da oportunidade instantaneamente.</p>
                </div>
                
                <!-- Step 3 -->
                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 mx-auto bg-fuchsia-50 dark:bg-fuchsia-900/30 rounded-full flex items-center justify-center mb-6 shadow-sm border border-fuchsia-100 dark:border-fuchsia-800">
                        <span class="text-3xl font-black text-fuchsia-600 dark:text-fuchsia-400">3</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Fechamento Rápido</h3>
                    <p class="text-gray-600 dark:text-gray-400">O lead quente é direcionado ao Funil de Vendas (Kanban) correto, pronto para que a sua equipe de vendas feche o negócio com assertividade.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="planos" class="py-24 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Planos que acompanham o seu tamanho</h2>
                <p class="text-gray-600 dark:text-gray-400">Escolha o pacote ideal para a sua Agência ou Equipe Comercial.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Basic -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition">
                    <h3 class="text-2xl font-semibold mb-2">Starter</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">Para times enxutos começando a prospectar.</p>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold">R$ --</span><span class="text-gray-500 dark:text-gray-400">/mês</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>1 Usuário (Agência)</span></li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Funil de Vendas Básico</span></li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Até 1.000 Leads</span></li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 px-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-center font-bold rounded-xl transition">Assinar Starter</a>
                </div>
                
                <!-- Pro -->
                <div class="bg-indigo-600 rounded-3xl p-8 shadow-xl shadow-indigo-900/20 transform scale-105 border border-indigo-500 text-white relative">
                    <div class="absolute top-0 right-8 transform -translate-y-1/2">
                        <span class="bg-gradient-to-r from-amber-400 to-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide shadow-sm">Mais Popular</span>
                    </div>
                    <h3 class="text-2xl font-semibold mb-2">Pro</h3>
                    <p class="text-indigo-200 mb-6">A solução completa para escalar vendas.</p>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold">R$ --</span><span class="text-indigo-200">/mês</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>5 Usuários</span></li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Deduplicação Automática</span></li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Score de Leads via IA</span></li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Até 10.000 Leads</span></li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 px-4 bg-white text-indigo-600 hover:bg-gray-50 text-center font-bold rounded-xl transition shadow-sm">Assinar Pro</a>
                </div>
                
                <!-- Enterprise -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition">
                    <h3 class="text-2xl font-semibold mb-2">Enterprise</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">Para operações massivas e ilimitadas.</p>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold">R$ --</span><span class="text-gray-500 dark:text-gray-400">/mês</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Usuários Ilimitados</span></li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Leads Ilimitados</span></li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Integração de Enriquecimento</span></li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Suporte Dedicado 24/7</span></li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 px-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-center font-bold rounded-xl transition">Falar com Consultor</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-950 py-12 border-t border-gray-200 dark:border-gray-800 text-center">
        <p class="text-gray-500 dark:text-gray-400 font-medium">© {{ date('Y') }} MaxLeadPro. Todos os direitos reservados.</p>
    </footer>

</body>
</html>
