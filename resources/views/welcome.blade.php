<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MaxLeadPro - Máquina de Geração e Venda de Sites Automática</title>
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
        
        /* Noise Overlay */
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
                            <a href="{{ route('register') }}" class="relative inline-flex items-center justify-center px-6 py-2.5 text-sm font-bold text-white transition-all duration-200 bg-indigo-600 border border-transparent rounded-lg hover:bg-indigo-500 shadow-[0_0_20px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)]">
                                Iniciar Teste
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
                        Venda sites em minutos.<br/>
                        <span class="gradient-text">Não em semanas.</span>
                    </h1>
                    
                    <p class="text-xl text-gray-400 mb-10 leading-relaxed font-light max-w-2xl mx-auto lg:mx-0">
                        O ecossistema definitivo para Agências. Extraia clientes do Google Maps, analise a qualidade dos seus sites e gere um site novo preenchido automaticamente com IA em <strong class="text-white">1 clique</strong>. Cobre instantaneamente via link de checkout.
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
                        <div class="flex items-center px-4 py-3 bg-gray-950 border-b border-gray-800">
                            <div class="flex space-x-2">
                                <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500/80"></div>
                            </div>
                            <div class="mx-auto text-xs font-semibold text-gray-500">app.maxleadpro.com/generator</div>
                        </div>
                        <div class="p-6 bg-[#0B1120] relative">
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-indigo-500/20 rounded-full blur-[80px]"></div>
                            
                            <div class="flex justify-between items-center mb-6 border-b border-gray-800 pb-4">
                                <div>
                                    <h4 class="text-white font-bold text-lg">Dr. Carlos - Clínica Odonto</h4>
                                    <div class="flex gap-2 mt-2">
                                        <span class="px-2 py-1 rounded bg-red-500/10 text-red-400 text-[10px] font-bold uppercase tracking-wider border border-red-500/20">Site Desatualizado (Sniffer)</span>
                                        <span class="px-2 py-1 rounded bg-indigo-500/10 text-indigo-400 text-[10px] font-bold uppercase tracking-wider border border-indigo-500/20">Score: 98</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg></div>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700/50 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded bg-gray-700 flex items-center justify-center text-xs">Info</div>
                                        <span class="text-sm text-gray-300">100% dos dados mapeados via Maps</span>
                                    </div>
                                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div class="bg-indigo-900/30 rounded-lg p-4 border border-indigo-500/30 mt-4 backdrop-blur-md">
                                    <div class="flex items-center gap-2 mb-2">
                                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                        <span class="text-xs font-bold text-indigo-300 uppercase tracking-wider">Site Automático</span>
                                    </div>
                                    <p class="text-sm text-indigo-100 mb-3">Template Médico selecionado. Preenchendo depoimentos e endereço...</p>
                                    <div class="flex gap-2">
                                        <button class="flex-1 bg-indigo-500 text-white text-xs font-bold py-2 rounded shadow-lg shadow-indigo-500/20 hover:bg-indigo-400 transition-colors">Gerar Site (1-Click)</button>
                                        <button class="flex-1 bg-green-500/20 text-green-400 border border-green-500/30 text-xs font-bold py-2 rounded hover:bg-green-500/30 transition-colors">Enviar Link Cobrança</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. DOR & INFLUENCIAR A DOR -->
    <section class="py-32 relative border-t border-gray-800/50 bg-[#060A14]">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-red-500 font-bold tracking-widest uppercase text-sm mb-4">O Fim da Prospecção Fria</h2>
            <h3 class="text-4xl md:text-5xl font-black mb-8 text-white leading-tight">
                Você vende sites, mas passa 80% do tempo procurando clientes.
            </h3>
            <p class="text-xl text-gray-400 leading-relaxed mb-16">
                Criar sites é a parte fácil. A dor real das Agências é encontrar negócios locais com dinheiro, descobrir que o site deles é terrível, e convencê-los a comprar. Nós automatizamos essa dor de ponta a ponta.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bento-card p-6 rounded-2xl text-left border-t-2 border-t-red-500/50">
                    <div class="text-3xl mb-4">🌍</div>
                    <h4 class="text-lg font-bold text-white mb-2">Onde Estão os Clientes?</h4>
                    <p class="text-sm text-gray-400">Vasculhar o Google Maps manualmente empresa por empresa drena horas produtivas da semana.</p>
                </div>
                <div class="bento-card p-6 rounded-2xl text-left border-t-2 border-t-red-500/50">
                    <div class="text-3xl mb-4">🔍</div>
                    <h4 class="text-lg font-bold text-white mb-2">Análise Demorada</h4>
                    <p class="text-sm text-gray-400">Verificar se o cliente tem site, se é lento ou mal indexado toma muito tempo para cada lead.</p>
                </div>
                <div class="bento-card p-6 rounded-2xl text-left border-t-2 border-t-red-500/50">
                    <div class="text-3xl mb-4">⏳</div>
                    <h4 class="text-lg font-bold text-white mb-2">Produção Lenta</h4>
                    <p class="text-sm text-gray-400">Fechar o negócio e ainda demorar semanas montando o esqueleto do site trava o fluxo de caixa.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SOLUÇÃO: BENTO GRID DE ALTA PERFORMANCE -->
    <section class="py-32 bg-[#030712] relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-indigo-400 font-bold tracking-widest uppercase text-sm mb-4">A Máquina de Vendas Completa</h2>
                <h3 class="text-4xl md:text-5xl font-black text-white">Do Google Maps à Fatura Paga.</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-6xl mx-auto">
                
                <!-- Bento 1: Garimpo Geo -->
                <div class="md:col-span-2 bento-card p-8 rounded-3xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl group-hover:bg-emerald-500/20 transition-all"></div>
                    <svg class="w-10 h-10 text-emerald-400 mb-6 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <h4 class="text-2xl font-bold text-white mb-3">Garimpo Google Maps</h4>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">Busque "Clínica Odontológica" em "São Paulo". Nossa API puxa empresas inteiras, captura o site, telefones e avaliações e joga direto pro seu CRM.</p>
                </div>

                <!-- Bento 2: Sniffer -->
                <div class="md:col-span-2 bento-card p-8 rounded-3xl relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl group-hover:bg-cyan-500/20 transition-all"></div>
                    <svg class="w-10 h-10 text-cyan-400 mb-6 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <h4 class="text-2xl font-bold text-white mb-3">Sniffer: Caçador de Sites Ruins</h4>
                    <p class="text-gray-400 text-sm leading-relaxed">A ferramenta varre o site do lead. Descobre se é lento, genérico, e gera um Score Preditivo de fechamento para sua equipe abordar só quem precisa de ajuda urgente.</p>
                </div>

                <!-- Bento 3: 1-Click Site (Ocupa 2 colunas) -->
                <div class="md:col-span-2 bento-card p-8 rounded-3xl relative overflow-hidden group border border-indigo-500/30">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/40 to-purple-900/40 opacity-50 z-0"></div>
                    <div class="relative z-10">
                        <span class="inline-block px-3 py-1 bg-indigo-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full mb-4">Magia de IA</span>
                        <h4 class="text-2xl font-bold text-white mb-2">1-Click Site Generator</h4>
                        <p class="text-gray-300 text-sm leading-relaxed mb-4">Escolha um template. A plataforma usa os dados que ela mesma extraiu e preenche 100% do layout. O site está pronto e você ainda pode editar os textos da página inteira conversando via chat com a sua própria API da OpenAI.</p>
                    </div>
                </div>

                <!-- Bento 4: Módulo Financeiro -->
                <div class="md:col-span-2 bento-card p-8 rounded-3xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-green-500/10 rounded-full blur-3xl group-hover:bg-green-500/20 transition-all"></div>
                    <svg class="w-10 h-10 text-green-400 mb-6 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h4 class="text-2xl font-bold text-white mb-2">Links de Checkout Rápidos</h4>
                    <p class="text-gray-400 text-sm">Mostrou a prévia do site e o cliente gostou? Gere um link de checkout com um valor customizado na mesma tela, dispare via CRM Kanban, e fature.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. AUTORIDADE & PROVA SOCIAL -->
    <section class="py-32 bg-[#060A14] border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-16">Deixamos a concorrência presa nos anos 90.</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="bento-card p-8 rounded-2xl text-left">
                    <div class="text-yellow-400 text-xl mb-4 tracking-widest">★★★★★</div>
                    <p class="text-gray-300 text-lg italic mb-6 leading-relaxed">"O modelo de gerar o site já preenchido em 1 clique mudou o nosso jogo. A gente já aborda o cliente enviando o link do site pronto e pedindo o checkout. A taxa de conversão explodiu."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 p-1">
                            <div class="w-full h-full bg-gray-900 rounded-full flex items-center justify-center text-xs font-bold text-white">MR</div>
                        </div>
                        <div>
                            <div class="font-bold text-white">Marcos Resende</div>
                            <div class="text-sm text-gray-500">Dono de Agência</div>
                        </div>
                    </div>
                </div>
                <div class="bento-card p-8 rounded-2xl text-left">
                    <div class="text-yellow-400 text-xl mb-4 tracking-widest">★★★★★</div>
                    <p class="text-gray-300 text-lg italic mb-6 leading-relaxed">"A extração do Google Maps somada ao Sniffer me mostra exatamente quais clínicas estão com o SEO péssimo. Eu não vendo mais promessa, eu vendo a solução mastigada."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-cyan-500 to-emerald-500 p-1">
                            <div class="w-full h-full bg-gray-900 rounded-full flex items-center justify-center text-xs font-bold text-white">CF</div>
                        </div>
                        <div>
                            <div class="font-bold text-white">Camila Fontes</div>
                            <div class="text-sm text-gray-500">Desenvolvedora Web</div>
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
                Comece a construir, extrair e faturar. O sistema inteligente já está provisionado e pronto para você começar a caçada no Google Maps.
            </p>
            <a href="{{ route('register') }}" class="inline-block px-12 py-5 rounded-xl text-xl font-black text-indigo-950 bg-white hover:bg-gray-100 shadow-[0_0_40px_rgba(255,255,255,0.3)] hover:shadow-[0_0_60px_rgba(255,255,255,0.5)] transition-all transform hover:scale-105">
                Criar Minha Máquina Hoje
            </a>
            <p class="mt-6 text-sm text-indigo-300 font-medium">Acesso rápido. Infraestrutura sólida.</p>
        </div>
    </section>

    <!-- 8. FOOTER -->
    <footer class="border-t border-gray-800 bg-[#030712] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
                <span class="font-extrabold text-xl tracking-tight text-white">MaxLead<span class="text-gray-500">Pro</span></span>
            </div>
            <p class="text-sm text-gray-600 font-medium">© {{ date('Y') }} MaxLeadPro Inc. Enterprise AI Sites.</p>
            <div class="flex gap-6">
                <a href="#" class="text-sm text-gray-500 hover:text-white transition">Privacidade e LGPD</a>
                <a href="#" class="text-sm text-gray-500 hover:text-white transition">Termos de Uso</a>
            </div>
        </div>
    </footer>

</body>
</html>
