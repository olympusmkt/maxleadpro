<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MaxLeadPro - Escale suas Vendas B2B com Inteligência Artificial</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 font-sans">
    
    <!-- 1. MENU -->
    <header class="fixed w-full z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-gray-100 dark:border-gray-800 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-2">
                    <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
                    <span class="font-extrabold text-2xl tracking-tight">MaxLead<span class="text-indigo-600 dark:text-indigo-500">Pro</span></span>
                </div>
                <!-- Auth / CTA -->
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Acessar Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-indigo-600 transition">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-lg text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-sm">Começar Grátis</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 bg-gray-50 dark:bg-gray-900 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-12 items-center">
                <!-- Coluna de Texto -->
                <div class="text-center lg:text-left mb-12 lg:mb-0">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-6 leading-tight">
                        Transforme Visitantes em <span class="text-indigo-600 dark:text-indigo-500">Vendas Recorrentes</span> com Inteligência Artificial
                    </h1>
                    <p class="text-xl text-gray-600 dark:text-gray-400 mb-8 max-w-2xl mx-auto lg:mx-0">
                        O MaxLeadPro captura, enriquece dados e classifica seus leads automaticamente para que sua equipe comercial foque apenas no que importa: fechar negócios.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 rounded-lg text-lg font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/30 transition-transform transform hover:-translate-y-1">
                            Quero Multiplicar Minhas Vendas
                        </a>
                    </div>
                </div>
                <!-- Coluna de Imagem / Container Paralelo -->
                <div class="relative mx-auto w-full max-w-lg lg:max-w-none">
                    <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden aspect-[4/3] flex items-center justify-center">
                        <svg class="w-24 h-24 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <div class="absolute inset-0 flex items-center justify-center bg-gray-900/5 backdrop-blur-[2px]">
                            <span class="text-gray-500 dark:text-gray-400 font-semibold uppercase tracking-wider text-sm">[ IMAGEM DO DASHBOARD DO SISTEMA ]</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. DOR -->
    <section class="py-20 bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Sua equipe comercial passa mais tempo pesquisando do que vendendo?</h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 mb-8">
                Lidar com planilhas intermináveis, listas de contatos desatualizadas e emails que nunca chegam é o pesadelo de qualquer operação B2B. Você investe em vendedores caros, mas eles passam 60% do tempo fazendo trabalho manual de garimpo.
            </p>
        </div>
    </section>

    <!-- 4. INFLUENCIAR A DOR -->
    <section class="py-20 bg-gray-50 dark:bg-gray-800/50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6 text-red-600 dark:text-red-500">O custo oculto da ineficiência comercial está destruindo sua margem.</h2>
            <p class="text-xl text-gray-700 dark:text-gray-300 mb-10 leading-relaxed">
                Enquanto seus vendedores tentam descobrir quem é o tomador de decisão ou procuram o CNPJ correto no Google, seu concorrente direto já está enviando a proposta. <strong>Leads frios esfriam ainda mais, e o seu CRM vira um cemitério de oportunidades perdidas.</strong> Cada minuto gasto copiando e colando dados é dinheiro jogado fora.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-left">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="text-red-500 font-bold text-2xl mb-2">❌</div>
                    <h3 class="font-bold text-lg mb-2">Dados Errados</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Telefones que não existem e emails que dão bounce destroem a sua entregabilidade e frustram a equipe.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="text-red-500 font-bold text-2xl mb-2">❌</div>
                    <h3 class="font-bold text-lg mb-2">Processo Manual</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Preencher dados manualmente de um lead que chegou pelo site toma horas preciosas da semana.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="text-red-500 font-bold text-2xl mb-2">❌</div>
                    <h3 class="font-bold text-lg mb-2">Falta de Prioridade</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Tratar todos os leads da mesma forma significa perder tempo com curiosos enquanto perde o cliente ideal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SOLUÇÃO -->
    <section class="py-24 bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <span class="text-indigo-600 dark:text-indigo-500 font-bold tracking-wider uppercase text-sm">A Solução Definitiva</span>
                <h2 class="text-3xl md:text-5xl font-extrabold mt-2 mb-6">Apresentamos o MaxLeadPro 3.0</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">Um exército de ferramentas de IA trabalhando nos bastidores para mapear, qualificar e entregar o lead pronto para o fechamento.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="p-6 rounded-2xl bg-indigo-50 dark:bg-gray-800 border border-indigo-100 dark:border-gray-700">
                    <div class="w-12 h-12 bg-indigo-600 text-white rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3">Website Sniffer</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">Nossa tecnologia varre o domínio do cliente extraindo CNPJ, e-mails, telefones, tecnologias utilizadas e métricas sociais instantaneamente.</p>
                </div>
                <!-- Feature 2 -->
                <div class="p-6 rounded-2xl bg-indigo-50 dark:bg-gray-800 border border-indigo-100 dark:border-gray-700">
                    <div class="w-12 h-12 bg-indigo-600 text-white rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3">Score Preditivo via IA</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">Através de múltiplos provedores (OpenAI, Claude, Gemini), a plataforma analisa os dados e dá uma nota de quentura (Score) para focar no lead certo.</p>
                </div>
                <!-- Feature 3 -->
                <div class="p-6 rounded-2xl bg-indigo-50 dark:bg-gray-800 border border-indigo-100 dark:border-gray-700">
                    <div class="w-12 h-12 bg-indigo-600 text-white rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3">Deduplicação Inteligente</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">Bloqueia leads repetidos analisando e-mail, telefone, domínio e CNPJ. Sua base de dados limpa e sem ruídos, sempre.</p>
                </div>
                <!-- Feature 4 -->
                <div class="p-6 rounded-2xl bg-indigo-50 dark:bg-gray-800 border border-indigo-100 dark:border-gray-700">
                    <div class="w-12 h-12 bg-indigo-600 text-white rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3">CRM Completo & Pipeline</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">Gestão em formato Kanban (Funil) integrado com Sales Copilot, que sugere e-mails, copies e quebras de objeção na hora do fechamento.</p>
                </div>
            </div>
            
            <div class="mt-16 text-center">
                <a href="{{ route('register') }}" class="inline-block px-8 py-4 rounded-lg text-lg font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/30 transition-transform transform hover:-translate-y-1">
                    Automatizar Minha Prospecção Agora
                </a>
            </div>
        </div>
    </section>

    <!-- 6. AUTORIDADE -->
    <section class="py-20 bg-indigo-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-8">Construído para Operações de Alta Performance</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 divide-x divide-indigo-800 border-t border-b border-indigo-800 py-12">
                <div>
                    <div class="text-4xl font-black text-indigo-400 mb-2">+150.000</div>
                    <div class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Leads Processados</div>
                </div>
                <div>
                    <div class="text-4xl font-black text-indigo-400 mb-2">99,9%</div>
                    <div class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Uptime Garantido</div>
                </div>
                <div>
                    <div class="text-4xl font-black text-indigo-400 mb-2">3x Mais</div>
                    <div class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Produtividade</div>
                </div>
                <div>
                    <div class="text-4xl font-black text-indigo-400 mb-2">API First</div>
                    <div class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Integração Total</div>
                </div>
            </div>
            <p class="mt-10 text-indigo-200 max-w-2xl mx-auto">
                Não somos apenas um CRM básico. A arquitetura do MaxLeadPro roda sob robustas instâncias Serverless e bancos escaláveis PostgreSQL preparados para demandas Enterprise.
            </p>
        </div>
    </section>

    <!-- 7. PROVA SOCIAL -->
    <section class="py-24 bg-gray-50 dark:bg-gray-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Quem usa, escala os resultados.</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">Descubra por que equipes comerciais estão abandonando planilhas.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Depoimento 1 -->
                <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center text-yellow-400 mb-4">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 italic">"Antes do MaxLeadPro, minha equipe demorava 40 minutos para mapear um único prospect. Hoje, colocamos o domínio na ferramenta e a IA extrai CNPJ e contatos na hora. Nossas vendas dobraram no primeiro mês."</p>
                    <div class="flex items-center gap-4 border-t border-gray-100 dark:border-gray-700 pt-4">
                        <div class="w-10 h-10 bg-gray-200 dark:bg-gray-700 rounded-full"></div>
                        <div>
                            <div class="font-bold text-sm">João M.</div>
                            <div class="text-xs text-gray-500">Diretor Comercial, TechSales</div>
                        </div>
                    </div>
                </div>
                <!-- Depoimento 2 -->
                <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center text-yellow-400 mb-4">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 italic">"O bloqueio de duplicatas e o Score baseado em IA salvaram meu pipeline. Agora eu sei exatamente para qual cliente ligar primeiro e qual argumento o Copilot recomenda usar."</p>
                    <div class="flex items-center gap-4 border-t border-gray-100 dark:border-gray-700 pt-4">
                        <div class="w-10 h-10 bg-gray-200 dark:bg-gray-700 rounded-full"></div>
                        <div>
                            <div class="font-bold text-sm">Amanda R.</div>
                            <div class="text-xs text-gray-500">SDR, Marketing 360</div>
                        </div>
                    </div>
                </div>
                <!-- Depoimento 3 -->
                <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center text-yellow-400 mb-4">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 italic">"Substituí 4 ferramentas (CRM, Enriquecimento, Tracker e AI Writer) apenas pelo MaxLeadPro. A economia e a produtividade atingiram outro nível na nossa agência."</p>
                    <div class="flex items-center gap-4 border-t border-gray-100 dark:border-gray-700 pt-4">
                        <div class="w-10 h-10 bg-gray-200 dark:bg-gray-700 rounded-full"></div>
                        <div>
                            <div class="font-bold text-sm">Carlos T.</div>
                            <div class="text-xs text-gray-500">CEO, T-Agência</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. FAQ -->
    <section class="py-24 bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4">Perguntas Frequentes</h2>
            </div>
            <div class="space-y-6">
                <!-- Pergunta 1 -->
                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-2">A plataforma substitui meu CRM atual?</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Sim. O MaxLeadPro possui Pipeline e Kanban completos nativos. Se preferir, fornecemos API e integrações para trabalhar em conjunto com seu stack atual.</p>
                </div>
                <!-- Pergunta 2 -->
                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-2">Qual IA vocês utilizam?</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Trabalhamos no formato Provider Pattern. Orquestramos a OpenAI (ChatGPT), Claude e Gemini simultaneamente garantindo sempre a melhor inteligência, sem depender de apenas um provedor.</p>
                </div>
                <!-- Pergunta 3 -->
                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-2">Os dados extraídos pelo Sniffer são legais?</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Sim, 100% de acordo com LGPD. Nosso bot apenas compila dados publicamente visíveis nas páginas corporativas das empresas-alvo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. BOTTOM CTA (CALL TO ACTION) & RODAPÉ -->
    <section class="bg-indigo-600 py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-white mb-6">Pare de perder vendas para a concorrência.</h2>
            <a href="{{ route('register') }}" class="inline-block px-10 py-5 rounded-lg text-lg font-extrabold text-indigo-900 bg-white hover:bg-gray-100 shadow-xl transition-transform transform hover:scale-105">
                Criar Conta Grátis Agora
            </a>
            <p class="mt-4 text-indigo-200 text-sm">Cancele quando quiser. Sem letras miúdas.</p>
        </div>
    </section>

    <footer class="bg-gray-950 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
                <span class="font-bold text-xl tracking-tight text-white">MaxLead<span class="text-indigo-500">Pro</span></span>
            </div>
            <p class="text-sm">© {{ date('Y') }} MaxLeadPro - Soluções B2B Inteligentes. Todos os direitos reservados.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition">Termos</a>
                <a href="#" class="hover:text-white transition">Privacidade</a>
            </div>
        </div>
    </footer>

</body>
</html>
