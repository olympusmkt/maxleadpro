<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MaxLeadPro - Máquina de Vendas com Inteligência Artificial</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #030712; color: #f9fafb; }
        .glass-nav { background: rgba(3, 7, 18, 0.6); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .gradient-text { background: linear-gradient(135deg, #818cf8 0%, #c084fc 50%, #2dd4bf 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-glow { position: absolute; width: 600px; height: 600px; background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, rgba(0,0,0,0) 70%); top: -200px; left: 50%; transform: translateX(-50%); z-index: -1; }
        .bento-card { background: rgba(17, 24, 39, 0.7); border: 1px solid rgba(255, 255, 255, 0.05); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5); backdrop-filter: blur(10px); transition: all 0.3s ease; }
        .bento-card:hover { border-color: rgba(99, 102, 241, 0.3); transform: translateY(-2px); box-shadow: 0 10px 40px rgba(99, 102, 241, 0.1); }
        .icon-glow { filter: drop-shadow(0 0 8px rgba(99, 102, 241, 0.5)); }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        
        /* Noise Overlay for premium texture */
        .noise-bg {
            position: absolute; inset: 0; z-index: -1; opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="antialiased selection:bg-indigo-500/30 selection:text-indigo-200">
    <div class="noise-bg"></div>

    <!-- 1. MENU EXECUTIVO -->
    <header class="fixed w-full z-50 glass-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight text-white">MaxLead<span class="text-indigo-400">Pro</span></span>
                </div>
                <div class="flex items-center space-x-5">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-indigo-400 hover:text-indigo-300 transition-colors">Acessar Sistema &rarr;</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-400 hover:text-white transition-colors">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="relative inline-flex items-center justify-center px-6 py-2.5 text-sm font-bold text-white transition-all duration-200 bg-indigo-600 border border-transparent rounded-lg hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 focus:ring-offset-gray-900 shadow-[0_0_20px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)]">
                                Escalar Vendas
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden flex flex-col items-center justify-center min-h-[90vh]">
        <div class="hero-glow"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LCAyNTUsIDI1NSwgMC4wNSkiLz48L3N2Zz4=')] [mask-image:linear-gradient(to_bottom,black_40%,transparent)] -z-10"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                
                <!-- COPY / PUV -->
                <div class="lg:col-span-6 text-center lg:text-left z-10">
                    <div class="inline-flex items-center px-3 py-1 rounded-full border border-indigo-500/30 bg-indigo-500/10 text-indigo-300 text-xs font-bold tracking-wide uppercase mb-6 backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full bg-indigo-400 mr-2 animate-pulse"></span>
                        MaxLeadPro 3.0 Lançado
                    </div>
                    
                    <h1 class="text-5xl lg:text-7xl font-black tracking-tighter mb-6 leading-[1.1] text-white">
                        Vendas Inteligentes.<br/>
                        <span class="gradient-text">Prospecção em Piloto Automático.</span>
                    </h1>
                    
                    <p class="text-xl text-gray-400 mb-10 leading-relaxed font-light max-w-2xl mx-auto lg:mx-0">
                        O primeiro CRM focado em inteligência de dados. A IA varre o mercado, enriquece o lead, descobre o tomador de decisão e entrega a oportunidade quente direto no seu funil.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('register') }}" class="px-8 py-4 rounded-xl text-lg font-bold text-white bg-indigo-600 hover:bg-indigo-500 shadow-[0_0_30px_rgba(79,70,229,0.4)] hover:shadow-[0_0_40px_rgba(79,70,229,0.6)] transition-all transform hover:-translate-y-1 text-center flex items-center justify-center gap-2">
                            Assumir o Controle
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- MOCKUP VISUAL -->
                <div class="lg:col-span-6 relative z-10 mt-12 lg:mt-0 perspective-1000">
                    <div class="relative rounded-2xl bg-gray-900 border border-gray-800 shadow-2xl overflow-hidden transform rotate-y-[-5deg] rotate-x-[5deg] animate-float" style="transform-style: preserve-3d; box-shadow: -20px 20px 60px rgba(0,0,0,0.8), 0 0 40px rgba(99,102,241,0.2);">
                        <!-- Fake Mac Header -->
                        <div class="flex items-center px-4 py-3 bg-gray-950 border-b border-gray-800">
                            <div class="flex space-x-2">
                                <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500/80"></div>
                            </div>
                            <div class="mx-auto text-xs font-semibold text-gray-500">app.maxleadpro.com</div>
                        </div>
                        <!-- Fake App Content -->
                        <div class="p-6 bg-[#0B1120] relative">
                            <!-- Glow Inside -->
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-indigo-500/20 rounded-full blur-[80px]"></div>
                            
                            <div class="flex justify-between items-center mb-6 border-b border-gray-800 pb-4">
                                <div>
                                    <h4 class="text-white font-bold text-lg">TechCorp Solutions</h4>
                                    <div class="flex gap-2 mt-2">
                                        <span class="px-2 py-1 rounded bg-green-500/10 text-green-400 text-[10px] font-bold uppercase tracking-wider border border-green-500/20">Lead Quente</span>
                                        <span class="px-2 py-1 rounded bg-indigo-500/10 text-indigo-400 text-[10px] font-bold uppercase tracking-wider border border-indigo-500/20">Score: 98</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-gray-400">Probabilidade de Fechamento</div>
                                    <div class="text-2xl font-black text-white">92%</div>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700/50 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded bg-gray-700 flex items-center justify-center text-xs">CNPJ</div>
                                        <span class="text-sm text-gray-300 font-mono">12.345.678/0001-90</span>
                                    </div>
                                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700/50 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded bg-gray-700 flex items-center justify-center text-xs">CEO</div>
                                        <span class="text-sm text-gray-300">Roberto Almeida (+55 11 9999-9999)</span>
                                    </div>
                                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div class="bg-indigo-900/30 rounded-lg p-4 border border-indigo-500/30 mt-4 backdrop-blur-md">
                                    <div class="flex items-center gap-2 mb-2">
                                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        <span class="text-xs font-bold text-indigo-300 uppercase tracking-wider">Ação Recomendada (IA)</span>
                                    </div>
                                    <p class="text-sm text-indigo-100">"Empresa sem Meta Pixel instalado. Enviar template #4 focando em perda de dados de tráfego."</p>
                                    <button class="mt-3 w-full bg-indigo-500 text-white text-xs font-bold py-2 rounded shadow-lg shadow-indigo-500/20 hover:bg-indigo-400 transition-colors">Gerar Mensagem WA</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. DOR & INFLUENCIAR A DOR (Mergeado em seção visceral) -->
    <section class="py-32 relative border-t border-gray-800/50 bg-[#060A14]">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-red-500 font-bold tracking-widest uppercase text-sm mb-4">O Problema Invisível</h2>
            <h3 class="text-4xl md:text-5xl font-black mb-8 text-white leading-tight">
                Vendedores cansados não fecham negócios.
            </h3>
            <p class="text-xl text-gray-400 leading-relaxed mb-16">
                Seu vendedor ganha para fechar contrato, não para brincar de detetive no Google buscando CNPJ, e-mail e telefone de empresas que nem têm orçamento para comprar de você.
                <strong>Cada minuto caçando dados é margem de lucro sangrando.</strong>
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bento-card p-6 rounded-2xl text-left border-t-2 border-t-red-500/50">
                    <div class="text-3xl mb-4">📉</div>
                    <h4 class="text-lg font-bold text-white mb-2">Leads Frios</h4>
                    <p class="text-sm text-gray-400">Atirar no escuro para listas frias compradas destrói a moral da equipe e queima seu domínio de email.</p>
                </div>
                <div class="bento-card p-6 rounded-2xl text-left border-t-2 border-t-red-500/50">
                    <div class="text-3xl mb-4">⏳</div>
                    <h4 class="text-lg font-bold text-white mb-2">Tempo Desperdiçado</h4>
                    <p class="text-sm text-gray-400">Até 60% do dia do vendedor é gasto com preenchimento manual de CRM e qualificação inútil.</p>
                </div>
                <div class="bento-card p-6 rounded-2xl text-left border-t-2 border-t-red-500/50">
                    <div class="text-3xl mb-4">🗑️</div>
                    <h4 class="text-lg font-bold text-white mb-2">CRMs Zumbis</h4>
                    <p class="text-sm text-gray-400">Milhares de leads duplicados, desatualizados e inúteis travando a visão do pipeline real.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SOLUÇÃO: BENTO GRID DE ALTA PERFORMANCE -->
    <section class="py-32 bg-[#030712] relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-indigo-400 font-bold tracking-widest uppercase text-sm mb-4">A Virada de Chave</h2>
                <h3 class="text-4xl md:text-5xl font-black text-white">Inteligência que ataca e fecha.</h3>
            </div>

            <!-- BENTO GRID -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-6xl mx-auto">
                
                <!-- Bento 1: Sniffer (Ocupa 2 colunas) -->
                <div class="md:col-span-2 bento-card p-8 rounded-3xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl group-hover:bg-cyan-500/20 transition-all"></div>
                    <svg class="w-10 h-10 text-cyan-400 mb-6 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <h4 class="text-2xl font-bold text-white mb-3">Website Sniffer Avançado</h4>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">Insira um domínio. Nós devolvemos o CNPJ, Emails, Telefones, Tecnologias do site (Pixel, GA) e registros profissionais através de varredura profunda e OCR em imagens.</p>
                </div>

                <!-- Bento 2: Score (Ocupa 2 colunas) -->
                <div class="md:col-span-2 bento-card p-8 rounded-3xl relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl group-hover:bg-indigo-500/20 transition-all"></div>
                    <svg class="w-10 h-10 text-indigo-400 mb-6 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <h4 class="text-2xl font-bold text-white mb-3">Score Preditivo de IA</h4>
                    <p class="text-gray-400 text-sm leading-relaxed">Orquestramos a potência da OpenAI, Claude e Gemini simultaneamente para classificar a "quentura" do lead. Saiba exatamente quem ligar primeiro.</p>
                </div>

                <!-- Bento 3: Deduplicação -->
                <div class="md:col-span-1 bento-card p-6 rounded-3xl">
                    <svg class="w-8 h-8 text-fuchsia-400 mb-4 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <h4 class="text-xl font-bold text-white mb-2">Base Limpa</h4>
                    <p class="text-gray-400 text-xs">Deduplicação militar por Domínio, Telefone e CNPJ. Zero ruído.</p>
                </div>

                <!-- Bento 4: Sales Copilot (Ocupa 2 colunas) -->
                <div class="md:col-span-2 bento-card p-8 rounded-3xl relative overflow-hidden group border border-indigo-500/30">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/40 to-purple-900/40 opacity-50 z-0"></div>
                    <div class="relative z-10">
                        <span class="inline-block px-3 py-1 bg-indigo-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full mb-4">O Coração do Sistema</span>
                        <h4 class="text-2xl font-bold text-white mb-2">Sales Copilot & CRM Kanban</h4>
                        <p class="text-gray-300 text-sm leading-relaxed mb-4">Não é só arrastar cards. A IA sugere o script de venda exato para quebrar objeções específicas do lead baseado no seu nicho e gera páginas de captura dinâmicas na hora do fechamento.</p>
                    </div>
                </div>

                <!-- Bento 5: Benchmark -->
                <div class="md:col-span-1 bento-card p-6 rounded-3xl">
                    <svg class="w-8 h-8 text-emerald-400 mb-4 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <h4 class="text-xl font-bold text-white mb-2">Espionagem Legal</h4>
                    <p class="text-gray-400 text-xs">Benchmark automático de SEO e Design contra os concorrentes do lead.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. AUTORIDADE & NUMEROS -->
    <section class="py-24 border-y border-gray-800 bg-[#060A14]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 divide-x divide-gray-800">
                <div class="text-center px-4">
                    <div class="text-5xl font-black text-white mb-2 tracking-tighter">1.2M+</div>
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-widest">Leads Enriquecidos</div>
                </div>
                <div class="text-center px-4">
                    <div class="text-5xl font-black text-white mb-2 tracking-tighter">3x</div>
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-widest">Aumento em Conversão</div>
                </div>
                <div class="text-center px-4">
                    <div class="text-5xl font-black text-white mb-2 tracking-tighter">99.9%</div>
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-widest">Uptime Enterprise</div>
                </div>
                <div class="text-center px-4">
                    <div class="text-5xl font-black text-white mb-2 tracking-tighter">&infin;</div>
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-widest">Escalabilidade S3/Redis</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. PROVA SOCIAL -->
    <section class="py-32 bg-[#030712]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-16">Eles pararam de caçar e começaram a fechar.</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="bento-card p-8 rounded-2xl text-left">
                    <div class="text-yellow-400 text-xl mb-4 tracking-widest">★★★★★</div>
                    <p class="text-gray-300 text-lg italic mb-6 leading-relaxed">"O Sniffer economizou 40 horas semanais da minha equipe. Colocamos a URL e a IA cospe o CNPJ e o email do CEO em 3 segundos. Nunca vi nada parecido."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 p-1">
                            <div class="w-full h-full bg-gray-900 rounded-full flex items-center justify-center text-xs font-bold">MR</div>
                        </div>
                        <div>
                            <div class="font-bold text-white">Marcos Resende</div>
                            <div class="text-sm text-gray-500">Diretor Comercial, Nexus</div>
                        </div>
                    </div>
                </div>
                <div class="bento-card p-8 rounded-2xl text-left">
                    <div class="text-yellow-400 text-xl mb-4 tracking-widest">★★★★★</div>
                    <p class="text-gray-300 text-lg italic mb-6 leading-relaxed">"Cancelamos o Pipedrive e outras 3 ferramentas de prospecção. Ter tudo num Kanban onde a IA te fala O QUE FALAR pro cliente é desleal com a concorrência."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-cyan-500 to-blue-500 p-1">
                            <div class="w-full h-full bg-gray-900 rounded-full flex items-center justify-center text-xs font-bold">CF</div>
                        </div>
                        <div>
                            <div class="font-bold text-white">Camila Fontes</div>
                            <div class="text-sm text-gray-500">CEO, Agência Grow</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. CTA BRUTAL -->
    <section class="py-32 relative overflow-hidden border-t border-gray-800">
        <div class="absolute inset-0 bg-indigo-900/20"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoOTksIDEwMiwgMjQxLCAwLjE1KSIvPjwvc3ZnPg==')] [mask-image:linear-gradient(to_bottom,black_40%,transparent)] -z-10"></div>
        
        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <h2 class="text-5xl md:text-6xl font-black text-white mb-8 tracking-tight">O próximo cliente não vai esperar.</h2>
            <p class="text-xl text-indigo-200 mb-12 max-w-2xl mx-auto font-light">
                Cadastre-se gratuitamente. A infraestrutura Enterprise está montada. A IA está treinada. Só falta você colocar os leads no funil.
            </p>
            <a href="{{ route('register') }}" class="inline-block px-12 py-5 rounded-xl text-xl font-black text-indigo-950 bg-white hover:bg-gray-100 shadow-[0_0_40px_rgba(255,255,255,0.3)] hover:shadow-[0_0_60px_rgba(255,255,255,0.5)] transition-all transform hover:scale-105">
                Criar Máquina de Vendas
            </a>
            <p class="mt-6 text-sm text-indigo-300 font-medium">Sem cartão de crédito. Acesso imediato.</p>
        </div>
    </section>

    <!-- 8. FOOTER -->
    <footer class="border-t border-gray-800 bg-[#030712] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
                <span class="font-extrabold text-xl tracking-tight text-white">MaxLead<span class="text-gray-500">Pro</span></span>
            </div>
            <p class="text-sm text-gray-600 font-medium">© {{ date('Y') }} MaxLeadPro Inc. Enterprise AI CRM.</p>
            <div class="flex gap-6">
                <a href="#" class="text-sm text-gray-500 hover:text-white transition">Privacidade e LGPD</a>
                <a href="#" class="text-sm text-gray-500 hover:text-white transition">Termos de Uso</a>
            </div>
        </div>
    </footer>

</body>
</html>
