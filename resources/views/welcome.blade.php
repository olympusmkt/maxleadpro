<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MaxLeadPro - O Futuro da Inteligência Comercial B2B</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .glass-nav { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .dark .glass-nav { background: rgba(15, 23, 42, 0.75); }
        .gradient-text { background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-bg { background-image: radial-gradient(circle at 15% 50%, rgba(99, 102, 241, 0.08), transparent 25%), radial-gradient(circle at 85% 30%, rgba(6, 182, 212, 0.08), transparent 25%); }
        .dark .hero-bg { background-image: radial-gradient(circle at 15% 50%, rgba(99, 102, 241, 0.15), transparent 25%), radial-gradient(circle at 85% 30%, rgba(6, 182, 212, 0.15), transparent 25%); }
    </style>
</head>
<body class="antialiased bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 selection:bg-indigo-500 selection:text-white font-sans">
    
    <!-- 1. NAVIGATION -->
    <header class="fixed w-full z-50 glass-nav border-b border-slate-200/50 dark:border-slate-800/50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight text-slate-900 dark:text-white">MaxLead<span class="text-indigo-600 dark:text-indigo-400">Pro</span></span>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="#solucao" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Como Funciona</a>
                    <a href="#funcionalidades" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Funcionalidades</a>
                    <a href="#depoimentos" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Depoimentos</a>
                    <a href="#planos" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Planos</a>
                </nav>
                <div class="flex items-center space-x-5">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 transition">Acessar Dashboard →</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-indigo-600 transition">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-500/30 transition-all transform hover:-translate-y-0.5">Criar Conta Grátis</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden hero-bg">
        <!-- Background Grid -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMTU2LCAxNjMs 175LCAwLjE1KSIvPjwvc3ZnPg==')] [mask-image:linear-gradient(to_bottom,white,transparent)]"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800/50 text-indigo-700 dark:text-indigo-300 text-sm font-semibold mb-8 animate-fade-in-up">
                <span class="flex h-2 w-2 rounded-full bg-indigo-600 mr-2 animate-pulse"></span>
                Novo MaxLeadPro 3.0: A Inteligência Artificial chegou às Vendas B2B
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-8 text-slate-900 dark:text-white leading-tight">
                A Plataforma Definitiva de <br class="hidden lg:block" />
                <span class="bg-gradient-to-r from-indigo-600 via-purple-500 to-cyan-500 gradient-text">Prospecção e Inteligência</span>
            </h1>
            
            <p class="max-w-3xl mx-auto text-xl md:text-2xl text-slate-600 dark:text-slate-400 mb-10 leading-relaxed">
                Automatize todo o seu processo comercial: da extração e enriquecimento de dados ao Score preditivo, Benchmark de concorrentes e Fechamento. O SaaS Enterprise feito para quem escala.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="px-8 py-4 rounded-xl text-lg font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/25 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    Comece a Prospectar Agora
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <a href="#funcionalidades" class="px-8 py-4 rounded-xl text-lg font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-500 shadow-sm transition-all flex items-center justify-center gap-2">
                    Conhecer a Plataforma
                </a>
            </div>
            
            <p class="mt-6 text-sm text-slate-500 dark:text-slate-500">
                Não requer cartão de crédito. Setup em 2 minutos.
            </p>
        </div>
    </section>

    <!-- 3. SOCIAL PROOF LOGOS -->
    <section class="py-10 border-y border-slate-200/50 dark:border-slate-800/50 bg-white/50 dark:bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-sm font-semibold text-slate-500 tracking-wide uppercase mb-8">Agências e Equipes Comerciais que escalam conosco</p>
            <div class="flex flex-wrap justify-center gap-10 md:gap-20 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                <!-- Dummy Logos -->
                <div class="text-2xl font-black text-slate-800 dark:text-white flex items-center gap-2"><svg class="w-8 h-8 text-indigo-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg> ACME Corp</div>
                <div class="text-2xl font-black text-slate-800 dark:text-white flex items-center gap-2"><svg class="w-8 h-8 text-cyan-500" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg> GlobalTech</div>
                <div class="text-2xl font-black text-slate-800 dark:text-white flex items-center gap-2"><svg class="w-8 h-8 text-fuchsia-500" fill="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/></svg> NextLead</div>
                <div class="text-2xl font-black text-slate-800 dark:text-white flex items-center gap-2"><svg class="w-8 h-8 text-rose-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg> SecureSales</div>
            </div>
        </div>
    </section>

    <!-- 4. PROBLEM & SOLUTION (COMO FUNCIONA) -->
    <section id="solucao" class="py-24 bg-white dark:bg-slate-900 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-indigo-600 dark:text-indigo-400 font-bold tracking-wide uppercase text-sm mb-3">A Solução</h2>
                <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white mb-4">Pare de caçar. Comece a fechar.</h3>
                <p class="text-lg text-slate-600 dark:text-slate-400">Processos manuais destroem sua taxa de conversão. O MaxLeadPro automatiza o trabalho sujo para sua equipe focar no que importa: relacionamento e receita.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10">
                <!-- Step 1 -->
                <div class="bg-slate-50 dark:bg-slate-800/50 p-8 rounded-3xl border border-slate-200 dark:border-slate-700/50 hover:shadow-xl hover:shadow-indigo-500/5 transition-all">
                    <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/50 rounded-2xl flex items-center justify-center mb-6 text-indigo-600 dark:text-indigo-400">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">1. Website Sniffer & Captação</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Nossa IA analisa domínios, extrai WhatsApp, Emails, CNPJ, Tecnologias (Pixel, Analytics) e Registros (OAB, CREA) automaticamente através de OCR avançado.
                    </p>
                </div>
                
                <!-- Step 2 -->
                <div class="bg-slate-50 dark:bg-slate-800/50 p-8 rounded-3xl border border-slate-200 dark:border-slate-700/50 hover:shadow-xl hover:shadow-cyan-500/5 transition-all relative">
                    <!-- Connector arrow -->
                    <div class="hidden md:block absolute -right-6 top-1/2 transform -translate-y-1/2 text-slate-300 dark:text-slate-600">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
                    </div>
                    <div class="w-14 h-14 bg-cyan-100 dark:bg-cyan-900/50 rounded-2xl flex items-center justify-center mb-6 text-cyan-600 dark:text-cyan-400">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">2. Inteligência e Score</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Leads duplicados são bloqueados. Os dados são enriquecidos e a IA (OpenAI/Claude/Gemini) gera um Score preditivo e probabilidade de conversão instantânea.
                    </p>
                </div>
                
                <!-- Step 3 -->
                <div class="bg-slate-50 dark:bg-slate-800/50 p-8 rounded-3xl border border-slate-200 dark:border-slate-700/50 hover:shadow-xl hover:shadow-purple-500/5 transition-all">
                    <!-- Connector arrow -->
                    <div class="hidden md:block absolute -left-10 top-1/2 transform -translate-y-1/2 text-slate-300 dark:text-slate-600">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
                    </div>
                    <div class="w-14 h-14 bg-purple-100 dark:bg-purple-900/50 rounded-2xl flex items-center justify-center mb-6 text-purple-600 dark:text-purple-400">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">3. CRM e Fechamento</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Lead roteado ao Funil (Kanban) certo. O <span class="font-semibold text-purple-600 dark:text-purple-400">Sales Copilot</span> sugere o melhor argumento de venda, Copy de email e cria Landing Pages dinâmicas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. FEATURES DEEP DIVE -->
    <section id="funcionalidades" class="py-24 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white mb-6">Sales Copilot: Sua Equipe Armada com IA</h2>
                    <p class="text-lg text-slate-600 dark:text-slate-400 mb-8">
                        Não dependemos de apenas uma IA. Nossa arquitetura Provider Pattern orquestra OpenAI, Claude e Gemini para entregar as melhores respostas sem quedas no serviço.
                    </p>
                    <ul class="space-y-5">
                        <li class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 mt-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-bold text-slate-900 dark:text-white">Benchmarking Automático</h4>
                                <p class="text-slate-600 dark:text-slate-400 mt-1">Gera análises comparativas de SEO, Design e Copyword entre o seu Lead e os concorrentes dele.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 dark:text-cyan-400 mt-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-bold text-slate-900 dark:text-white">Landing Page Engine</h4>
                                <p class="text-slate-600 dark:text-slate-400 mt-1">Gera páginas focadas e CTAs personalizados para cada nicho, utilizando componentes modulares.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-900/50 text-purple-600 dark:text-purple-400 mt-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-bold text-slate-900 dark:text-white">Quebra de Objeções</h4>
                                <p class="text-slate-600 dark:text-slate-400 mt-1">Receba scripts dinâmicos no WhatsApp e Email baseados na maturidade e no score do Lead.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="mt-12 lg:mt-0 relative">
                    <!-- UI Mockup -->
                    <div class="relative rounded-2xl bg-white dark:bg-slate-900 shadow-2xl shadow-indigo-500/20 border border-slate-200 dark:border-slate-800 overflow-hidden">
                        <div class="flex items-center px-4 py-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950">
                            <div class="flex space-x-2">
                                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                <div class="w-3 h-3 rounded-full bg-green-400"></div>
                            </div>
                            <div class="mx-auto text-xs font-medium text-slate-400">MaxLeadPro Copilot</div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h5 class="font-bold text-lg">TechCorp SA</h5>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">Score: 92 (Quente)</span>
                                </div>
                                <div class="w-12 h-12 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                                    <span class="text-xl">🤖</span>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-lg p-4 border border-indigo-100 dark:border-indigo-800/30">
                                    <p class="text-sm font-semibold text-indigo-800 dark:text-indigo-300 mb-1">Ação Sugerida:</p>
                                    <p class="text-sm text-slate-700 dark:text-slate-300">O cliente não possui Pixel instalado. Use o argumento de "Perda de dados em Campanhas Ads". Probabilidade de fechamento: 85%.</p>
                                </div>
                                <div class="flex gap-2">
                                    <button class="flex-1 bg-indigo-600 text-white rounded-lg py-2 text-sm font-semibold hover:bg-indigo-700">Gerar Proposta</button>
                                    <button class="flex-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg py-2 text-sm font-semibold">Mensagem WA</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Decorative Elements -->
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-cyan-400 rounded-full mix-blend-multiply filter blur-2xl opacity-50 dark:opacity-20 animate-blob"></div>
                    <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-indigo-400 rounded-full mix-blend-multiply filter blur-2xl opacity-50 dark:opacity-20 animate-blob animation-delay-2000"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. PRICING -->
    <section id="planos" class="py-24 bg-white dark:bg-slate-900 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">Investimento que se paga no primeiro fechamento</h2>
                <p class="text-lg text-slate-600 dark:text-slate-400">Estrutura Enterprise (PostgreSQL, Redis, S3, OpenAI) por uma fração do custo.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch max-w-6xl mx-auto">
                <!-- Starter -->
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 border border-slate-200 dark:border-slate-700 flex flex-col hover:shadow-xl transition-shadow">
                    <h3 class="text-2xl font-bold mb-2">Starter</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 h-10">Agências iniciando estruturação de Vendas.</p>
                    <div class="mb-6 border-b border-slate-200 dark:border-slate-700 pb-6">
                        <span class="text-4xl font-extrabold text-slate-900 dark:text-white">R$ --</span><span class="text-slate-500">/mês</span>
                    </div>
                    <ul class="space-y-4 mb-8 flex-1">
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> 1 Usuário (Agência)</li>
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Funil de Vendas Base</li>
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Limite de 1.000 Leads</li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 px-4 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white text-center font-bold rounded-xl transition">Começar Grátis</a>
                </div>
                
                <!-- Pro (Destacado) -->
                <div class="bg-indigo-900 dark:bg-indigo-950 rounded-3xl p-8 border border-indigo-500 flex flex-col shadow-2xl transform md:-translate-y-4 relative">
                    <div class="absolute top-0 inset-x-0 flex justify-center -translate-y-1/2">
                        <span class="bg-gradient-to-r from-cyan-400 to-indigo-500 text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">O Mais Escolhido</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Pro</h3>
                    <p class="text-indigo-200 text-sm mb-6 h-10">Para times comerciais escalando receita.</p>
                    <div class="mb-6 border-b border-indigo-700 pb-6">
                        <span class="text-4xl font-extrabold text-white">R$ --</span><span class="text-indigo-300">/mês</span>
                    </div>
                    <ul class="space-y-4 mb-8 flex-1 text-indigo-100">
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Até 5 Usuários</li>
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Deduplicação Automática</li>
                        <li class="flex items-center gap-3 text-sm font-semibold"><svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> IA Score & Sales Copilot</li>
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Benchmark Integrado</li>
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> 10.000 Leads</li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 px-4 bg-white text-indigo-900 hover:bg-slate-100 text-center font-bold rounded-xl transition shadow-lg">Assinar Pro</a>
                </div>
                
                <!-- Enterprise -->
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 border border-slate-200 dark:border-slate-700 flex flex-col hover:shadow-xl transition-shadow">
                    <h3 class="text-2xl font-bold mb-2">Enterprise</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 h-10">Operações ilimitadas de alto volume.</p>
                    <div class="mb-6 border-b border-slate-200 dark:border-slate-700 pb-6">
                        <span class="text-4xl font-extrabold text-slate-900 dark:text-white">R$ --</span><span class="text-slate-500">/mês</span>
                    </div>
                    <ul class="space-y-4 mb-8 flex-1">
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Usuários e Leads Ilimitados</li>
                        <li class="flex items-center gap-3 text-sm font-semibold"><svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Landing Page Engine (IA)</li>
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Automação WA & E-mail</li>
                        <li class="flex items-center gap-3 text-sm"><svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Suporte Dedicado</li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full py-3 px-4 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white text-center font-bold rounded-xl transition">Falar com Especialista</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. CTA & FOOTER -->
    <section class="py-20 bg-indigo-600 dark:bg-indigo-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LCAyNTUsIDI1NSwgMC4xKSIvPjwvc3ZnPg==')]"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6">Pronto para dominar o mercado?</h2>
            <p class="text-xl text-indigo-100 mb-10">Crie sua conta agora e experimente o poder da Inteligência Comercial MaxLeadPro.</p>
            <a href="{{ route('register') }}" class="inline-block px-10 py-5 rounded-xl text-lg font-extrabold text-indigo-900 bg-white hover:bg-slate-50 shadow-xl shadow-indigo-900/50 transition-transform transform hover:scale-105">
                Criar Minha Conta Grátis
            </a>
        </div>
    </section>

    <footer class="bg-white dark:bg-slate-950 py-12 border-t border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <span class="font-bold text-xl tracking-tight">MaxLeadPro</span>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-sm">© {{ date('Y') }} MaxLeadPro. O Software de CRM e IA definitivo.</p>
            <div class="flex gap-4">
                <a href="#" class="text-slate-400 hover:text-indigo-600 transition">Termos</a>
                <a href="#" class="text-slate-400 hover:text-indigo-600 transition">Privacidade</a>
            </div>
        </div>
    </footer>

</body>
</html>
