<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MaxLeadPro - O Ecossistema Definitivo para Agências B2B</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #030712; color: #f9fafb; overflow-x: hidden; }
        .glass-nav { background: rgba(3, 7, 18, 0.7); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .gradient-text { background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #34d399 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-glow { position: absolute; width: 800px; height: 800px; background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, rgba(0,0,0,0) 70%); top: -200px; left: 50%; transform: translateX(-50%); z-index: -1; }
        
        /* Bento & Cards */
        .premium-card { background: rgba(17, 24, 39, 0.7); border: 1px solid rgba(255, 255, 255, 0.05); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5); backdrop-filter: blur(10px); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .premium-card:hover { border-color: rgba(99, 102, 241, 0.4); transform: translateY(-4px); box-shadow: 0 20px 40px rgba(99, 102, 241, 0.15); }
        .icon-glow { filter: drop-shadow(0 0 10px currentColor); opacity: 0.8; }
        
        /* Animations */
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-15px); } 100% { transform: translateY(0px); } }
        .animate-float { animation: float 7s ease-in-out infinite; }
        @keyframes pulse-slow { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
        .animate-pulse-slow { animation: pulse-slow 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        
        /* Step Line */
        .step-line::before { content: ''; position: absolute; left: 24px; top: 48px; bottom: -16px; width: 2px; background: linear-gradient(to bottom, #4f46e5 0%, rgba(79,70,229,0) 100%); z-index: 0; }
        .step-item:last-child .step-line::before { display: none; }
        
        /* Noise Overlay */
        .noise-bg {
            position: fixed; inset: 0; z-index: -1; opacity: 0.03; pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="antialiased selection:bg-indigo-500/30 selection:text-indigo-200">
    <div class="noise-bg"></div>

    <!-- HEADER -->
    <header class="fixed w-full z-50 glass-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="font-black text-2xl tracking-tight text-white">MaxLead<span class="text-indigo-400">Pro</span></span>
                </div>
                <div class="flex items-center space-x-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-indigo-400 hover:text-indigo-300 transition-colors">Acessar Workspace &rarr;</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-400 hover:text-white transition-colors">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="relative inline-flex items-center justify-center px-6 py-2.5 text-sm font-bold text-white transition-all duration-300 bg-indigo-600 rounded-lg hover:bg-indigo-500 shadow-[0_0_20px_rgba(79,70,229,0.4)] hover:shadow-[0_0_30px_rgba(79,70,229,0.6)]">
                                Obter Acesso Exclusivo
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden flex flex-col items-center justify-center min-h-[95vh]">
        <div class="hero-glow"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LCAyNTUsIDI1NSwgMC4wNCkiLz48L3N2Zz4=')] [mask-image:linear-gradient(to_bottom,black_50%,transparent)] -z-10"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center relative z-10">
            <div class="inline-flex items-center px-4 py-1.5 rounded-full border border-indigo-500/30 bg-indigo-500/10 text-indigo-300 text-xs font-black tracking-widest uppercase mb-8 backdrop-blur-sm mx-auto">
                <span class="w-2 h-2 rounded-full bg-indigo-400 mr-2 animate-pulse-slow"></span>
                A Única Máquina de Geração e Venda de Sites do Mercado
            </div>
            
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-black tracking-tighter mb-8 leading-[1.05] text-white max-w-5xl mx-auto">
                Ache o cliente no mapa. <br/>
                <span class="gradient-text">Gere o site em 1 clique.</span> <br/>
                Feche a venda na hora.
            </h1>
            
            <p class="text-xl md:text-2xl text-gray-400 mb-12 leading-relaxed font-light max-w-4xl mx-auto">
                Não somos apenas um CRM. O <strong class="text-white">MaxLeadPro</strong> varre o Google Maps, analisa a qualidade dos sites da concorrência, preenche templates automaticamente com IA e dispara o link de pagamento. Tudo num único funil.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="{{ route('register') }}" class="px-10 py-5 rounded-xl text-lg md:text-xl font-black text-indigo-950 bg-white hover:bg-gray-100 shadow-[0_0_40px_rgba(255,255,255,0.2)] hover:shadow-[0_0_60px_rgba(255,255,255,0.4)] transition-all transform hover:scale-105 flex items-center justify-center gap-3 w-full sm:w-auto">
                    Iniciar Minha Operação Agora
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
                <span class="text-sm text-gray-500 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Sem necessidade de cartão de crédito.
                </span>
            </div>
        </div>

        <!-- HERO DASHBOARD PREVIEW (Flutuante Gigante) -->
        <div class="max-w-6xl mx-auto px-4 mt-20 w-full relative z-10 perspective-1000 hidden md:block">
            <div class="relative rounded-2xl bg-[#090e1a] border border-gray-800 shadow-2xl overflow-hidden transform rotate-x-[15deg] animate-float" style="transform-style: preserve-3d; box-shadow: 0 50px 100px -20px rgba(0,0,0,1), 0 0 60px rgba(99,102,241,0.15);">
                <!-- Mac Fake Header -->
                <div class="flex items-center px-4 py-3 bg-[#050810] border-b border-gray-800/50">
                    <div class="flex space-x-2"><div class="w-3 h-3 rounded-full bg-red-500/80"></div><div class="w-3 h-3 rounded-full bg-yellow-500/80"></div><div class="w-3 h-3 rounded-full bg-green-500/80"></div></div>
                </div>
                <!-- Fake App UI -->
                <div class="p-8 grid grid-cols-12 gap-6 bg-[#090e1a] bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LCAyNTUsIDI1NSwgMC4wNSkiLz48L3N2Zz4=')]">
                    <!-- Sidebar Fake -->
                    <div class="col-span-3 border-r border-gray-800/50 pr-6 space-y-4">
                        <div class="h-8 w-3/4 bg-gray-800/50 rounded animate-pulse"></div>
                        <div class="h-4 w-1/2 bg-gray-800/30 rounded"></div>
                        <div class="h-4 w-2/3 bg-gray-800/30 rounded"></div>
                        <div class="h-4 w-full bg-indigo-500/20 border border-indigo-500/30 rounded"></div>
                    </div>
                    <!-- Main Fake -->
                    <div class="col-span-9 space-y-6">
                        <div class="flex justify-between items-center">
                            <div class="h-10 w-1/3 bg-gray-800/50 rounded animate-pulse"></div>
                            <div class="h-10 w-32 bg-indigo-600/80 rounded flex items-center justify-center text-xs font-bold text-white shadow-lg shadow-indigo-500/20">GERAR SITE</div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="h-24 bg-gray-800/30 rounded border border-gray-700/50"></div>
                            <div class="h-24 bg-gray-800/30 rounded border border-gray-700/50"></div>
                            <div class="h-24 bg-gray-800/30 rounded border border-gray-700/50"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- O FLUXO COMPLETO (O QUE REALMENTE FAZEMOS) -->
    <section class="py-32 bg-[#060A14] border-t border-gray-800/50 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-24">
                <h2 class="text-indigo-400 font-bold tracking-widest uppercase text-sm mb-4">A Anatomia da Venda</h2>
                <h3 class="text-4xl md:text-5xl font-black text-white">O Software Faz o Trabalho Duro por Você.</h3>
                <p class="text-gray-400 mt-6 text-lg">Esqueça assinar 5 ferramentas diferentes. Nós mapeamos o funil completo de uma agência de sucesso em um único fluxo de 6 etapas automáticas.</p>
            </div>

            <div class="space-y-0 relative">
                
                <!-- STEP 1: CAPTAÇÃO MAPS -->
                <div class="step-item relative flex gap-8 pb-16 group">
                    <div class="step-line flex-shrink-0 relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#0B1120] border-2 border-indigo-500 flex items-center justify-center text-indigo-400 font-black text-lg shadow-[0_0_15px_rgba(79,70,229,0.5)] group-hover:bg-indigo-500 group-hover:text-white transition-colors">1</div>
                    </div>
                    <div class="premium-card p-8 rounded-2xl w-full flex-1">
                        <div class="flex items-center gap-4 mb-4">
                            <svg class="w-8 h-8 text-blue-400 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <h4 class="text-2xl font-black text-white">Pesquisa & Captação via Google Maps</h4>
                        </div>
                        <p class="text-gray-400 leading-relaxed mb-4">O operador dita as regras na aba de Captação (ex: "Advogados em Curitiba"). Nossa API conectada nativamente ao Google Maps extrai dezenas de leads na hora, respeitando filtros de avaliação e nicho.</p>
                        <div class="bg-gray-900/50 rounded p-3 text-sm text-gray-300 font-mono border border-gray-800">
                            > O lead "Escritório Silva" entra no banco automaticamente e é <strong class="text-indigo-400">enriquecido com todos os dados públicos</strong>.
                        </div>
                    </div>
                </div>

                <!-- STEP 2: SNIFFER -->
                <div class="step-item relative flex gap-8 pb-16 group">
                    <div class="step-line flex-shrink-0 relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#0B1120] border-2 border-indigo-500 flex items-center justify-center text-indigo-400 font-black text-lg shadow-[0_0_15px_rgba(79,70,229,0.5)] group-hover:bg-indigo-500 group-hover:text-white transition-colors">2</div>
                    </div>
                    <div class="premium-card p-8 rounded-2xl w-full flex-1">
                        <div class="flex items-center gap-4 mb-4">
                            <svg class="w-8 h-8 text-cyan-400 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <h4 class="text-2xl font-black text-white">Sniffer & Ranqueamento de Probabilidade</h4>
                        </div>
                        <p class="text-gray-400 leading-relaxed mb-4">Nenhum lead é igual. O <strong>Sniffer MaxLeadPro</strong> varre o site atual do cliente (se houver), detecta se é um layout genérico, checa otimização (SEO), falta de tags (Meta Pixel, GA) e ranqueia a probabilidade dele fechar um contrato novo com você.</p>
                        <div class="flex gap-2">
                            <span class="px-2 py-1 rounded bg-red-500/10 text-red-400 text-xs font-bold uppercase border border-red-500/20">Site Genérico Encontrado</span>
                            <span class="px-2 py-1 rounded bg-green-500/10 text-green-400 text-xs font-bold uppercase border border-green-500/20">Score Fechamento: 94%</span>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: KANBAN CRM -->
                <div class="step-item relative flex gap-8 pb-16 group">
                    <div class="step-line flex-shrink-0 relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#0B1120] border-2 border-indigo-500 flex items-center justify-center text-indigo-400 font-black text-lg shadow-[0_0_15px_rgba(79,70,229,0.5)] group-hover:bg-indigo-500 group-hover:text-white transition-colors">3</div>
                    </div>
                    <div class="premium-card p-8 rounded-2xl w-full flex-1 border-indigo-500/30">
                        <div class="flex items-center gap-4 mb-4">
                            <svg class="w-8 h-8 text-fuchsia-400 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path></svg>
                            <h4 class="text-2xl font-black text-white">O Kanban & Disparo de Mensagens</h4>
                        </div>
                        <p class="text-gray-400 leading-relaxed mb-4">Gerencie as negociações como um profissional. O lead entra no CRM Kanban onde você pode arrastar as etapas do funil livremente e <strong>configurar mensagens para disparo instantâneo</strong> (WhatsApp/E-mail) com argumentos irrefutáveis gerados pelo Sniffer.</p>
                    </div>
                </div>

                <!-- STEP 4: 1-CLICK SITE -->
                <div class="step-item relative flex gap-8 pb-16 group">
                    <div class="step-line flex-shrink-0 relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#0B1120] border-2 border-indigo-500 flex items-center justify-center text-indigo-400 font-black text-lg shadow-[0_0_15px_rgba(79,70,229,0.5)] group-hover:bg-indigo-500 group-hover:text-white transition-colors">4</div>
                    </div>
                    <div class="premium-card p-8 rounded-2xl w-full flex-1 relative overflow-hidden bg-indigo-900/10 border-indigo-500/40">
                        <div class="absolute right-0 top-0 w-32 h-32 bg-indigo-500/20 rounded-full blur-3xl"></div>
                        <div class="flex items-center gap-4 mb-4">
                            <svg class="w-8 h-8 text-indigo-400 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <h4 class="text-2xl font-black text-white">Geração de Site em 1 Clique (Auto-Fill)</h4>
                        </div>
                        <p class="text-gray-400 leading-relaxed">O pulo do gato. Selecione um template na biblioteca. A aplicação, via Sniffer, <strong>preenche 100% do layout com os dados reais do lead</strong> (Telefone, Logo, Endereço, Depoimentos do Google). O site nasce pronto, gerando um ganho de tempo colossal na etapa de produção e vendas.</p>
                    </div>
                </div>

                <!-- STEP 5: AI PROMPT EDITOR -->
                <div class="step-item relative flex gap-8 pb-16 group">
                    <div class="step-line flex-shrink-0 relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#0B1120] border-2 border-indigo-500 flex items-center justify-center text-indigo-400 font-black text-lg shadow-[0_0_15px_rgba(79,70,229,0.5)] group-hover:bg-indigo-500 group-hover:text-white transition-colors">5</div>
                    </div>
                    <div class="premium-card p-8 rounded-2xl w-full flex-1">
                        <div class="flex items-center gap-4 mb-4">
                            <svg class="w-8 h-8 text-yellow-400 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                            <h4 class="text-2xl font-black text-white">Edição AI por Prompt (Bring Your Own Key)</h4>
                        </div>
                        <p class="text-gray-400 leading-relaxed">Coloque sua chave da API (OpenAI/Claude) nas configurações. O sistema detecta dinamicamente e possibilita que você edite blocos inteiros da landing page gerada via chat. Ex: <em>"Aja como copywriter e refaça essa seção de serviços"</em>. E o site é atualizado.</p>
                    </div>
                </div>

                <!-- STEP 6: CHECKOUT -->
                <div class="step-item relative flex gap-8 pb-0 group">
                    <div class="step-line flex-shrink-0 relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#0B1120] border-2 border-indigo-500 flex items-center justify-center text-indigo-400 font-black text-lg shadow-[0_0_15px_rgba(79,70,229,0.5)] group-hover:bg-indigo-500 group-hover:text-white transition-colors">6</div>
                    </div>
                    <div class="premium-card p-8 rounded-2xl w-full flex-1">
                        <div class="flex items-center gap-4 mb-4">
                            <svg class="w-8 h-8 text-emerald-400 icon-glow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h4 class="text-2xl font-black text-white">Módulo Financeiro Integrado</h4>
                        </div>
                        <p class="text-gray-400 leading-relaxed mb-4">Você prospectou, achou a falha, gerou o site e o cliente gostou. Agora você gera um **link de checkout direto pelo sistema** com valores que você mesmo configura. O cliente paga, e a operação está fechada.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- PROVA SOCIAL / FECHAMENTO -->
    <section class="py-32 bg-[#030712] border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-black text-white mb-16">Eles entenderam que tempo é dinheiro. E você?</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <div class="premium-card p-8 rounded-2xl text-left border border-gray-800">
                    <div class="text-yellow-400 text-xl mb-4 tracking-widest">★★★★★</div>
                    <p class="text-gray-300 text-lg italic mb-6 leading-relaxed">"O modelo de gerar o site já preenchido em 1 clique mudou o nosso jogo. O Sniffer puxa tudo do Google Maps. A gente já aborda o cliente pelo Kanban enviando a prévia do site novo e o link do checkout. Venda em minutos."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 p-1">
                            <div class="w-full h-full bg-gray-900 rounded-full flex items-center justify-center text-xs font-bold text-white">TG</div>
                        </div>
                        <div>
                            <div class="font-bold text-white">Thiago Gomes</div>
                            <div class="text-sm text-gray-500">Dono de Agência de Sites</div>
                        </div>
                    </div>
                </div>
                <div class="premium-card p-8 rounded-2xl text-left border border-gray-800">
                    <div class="text-yellow-400 text-xl mb-4 tracking-widest">★★★★★</div>
                    <p class="text-gray-300 text-lg italic mb-6 leading-relaxed">"Eu pluguei minha API da OpenAI nas configurações do MaxLeadPro e agora eu edito o texto da landing page do cliente como se estivesse conversando no ChatGPT. E tudo atrelado a um CRM impecável."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-cyan-500 to-emerald-500 p-1">
                            <div class="w-full h-full bg-gray-900 rounded-full flex items-center justify-center text-xs font-bold text-white">RC</div>
                        </div>
                        <div>
                            <div class="font-bold text-white">Renata Costa</div>
                            <div class="text-sm text-gray-500">Growth Hacker & Dev</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA FINAL -->
    <section class="py-32 relative overflow-hidden border-t border-gray-800 bg-[#060A14]">
        <div class="absolute inset-0 bg-indigo-900/10"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoOTksIDEwMiwgMjQxLCAwLjE1KSIvPjwvc3ZnPg==')] [mask-image:linear-gradient(to_bottom,black_40%,transparent)] -z-10"></div>
        
        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <h2 class="text-5xl md:text-6xl font-black text-white mb-8 tracking-tight">Pare de perder horas codificando e prospectando.</h2>
            <p class="text-xl text-indigo-200 mb-12 max-w-2xl mx-auto font-light">
                O MaxLeadPro é a ferramenta que sua Agência precisa para colocar a geração de receita no automático. Inscreva-se agora e torne-se um Tenant na plataforma mais letal do mercado.
            </p>
            <a href="{{ route('register') }}" class="inline-block px-12 py-5 rounded-xl text-xl font-black text-indigo-950 bg-white hover:bg-gray-100 shadow-[0_0_40px_rgba(255,255,255,0.3)] hover:shadow-[0_0_60px_rgba(255,255,255,0.5)] transition-all transform hover:scale-105">
                Quero Criar Minha Conta Agora
            </a>
            <p class="mt-6 text-sm text-gray-400 font-medium">Acesso protegido. Setup Imediato.</p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-gray-800 bg-[#030712] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-gray-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
                <span class="font-black text-xl tracking-tight text-white">MaxLead<span class="text-gray-600">Pro</span></span>
            </div>
            <p class="text-sm text-gray-600 font-medium">© {{ date('Y') }} MaxLeadPro Inc. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="text-sm text-gray-500 hover:text-white transition">Privacidade</a>
                <a href="#" class="text-sm text-gray-500 hover:text-white transition">Termos de Uso</a>
            </div>
        </div>
    </footer>

</body>
</html>
