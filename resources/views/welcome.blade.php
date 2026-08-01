<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MaxLeadPro - O primeiro CRM focado em inteligência de dados</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body class="bg-[#0b1120] text-slate-300 antialiased selection:bg-blue-500/30">

    <!-- Background glow -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-blue-600/20 blur-[120px]"></div>
        <div class="absolute top-[40%] -right-[10%] w-[40%] h-[40%] rounded-full bg-purple-600/20 blur-[120px]"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass-card border-b-0 border-white/5 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <svg class="h-8 w-8 text-blue-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    <span class="text-xl font-bold tracking-tight text-white">MaxLeadPro</span>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-blue-600 rounded-full hover:bg-blue-500 shadow-[0_0_15px_rgba(37,99,235,0.4)] hover:shadow-[0_0_25px_rgba(37,99,235,0.6)] transition-all">
                        Acessar Sistema &rarr;
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 z-10 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-800/50 border border-slate-700/50 text-blue-400 text-sm font-medium mb-8">
                <span class="flex h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
                MaxLeadPro 3.0 Lançado
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight mb-8 leading-tight">
                Vendas Inteligentes.<br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-500">Prospecção em Piloto Automático.</span>
            </h1>
            
            <p class="mt-4 text-xl md:text-2xl text-slate-400 max-w-3xl mx-auto font-light leading-relaxed mb-10">
                O primeiro CRM focado em inteligência de dados. A IA varre o mercado, enriquece o lead, descobre o tomador de decisão e entrega a oportunidade quente direto no seu funil.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white bg-white/10 border border-white/20 rounded-full hover:bg-white/20 hover:scale-105 transition-all backdrop-blur-sm">
                    Assumir o Controle
                </a>
            </div>

            <!-- Dashboard UI Mockup -->
            <div class="mt-20 relative max-w-5xl mx-auto">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0b1120] via-transparent to-transparent z-10 h-full w-full pointer-events-none"></div>
                
                <div class="glass-card rounded-2xl border border-slate-700/50 p-1 md:p-2 shadow-2xl transform lg:-rotate-x-12 lg:scale-95 lg:hover:scale-100 lg:hover:rotate-x-0 transition-all duration-700 ease-out" style="perspective: 1000px; transform-style: preserve-3d;">
                    <div class="bg-slate-900 rounded-xl overflow-hidden shadow-inner transform-gpu">
                        <!-- Browser Header -->
                        <div class="flex items-center px-4 py-3 bg-slate-800/50 border-b border-slate-700/50">
                            <div class="flex space-x-2">
                                <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500/80"></div>
                            </div>
                            <div class="mx-auto flex items-center bg-slate-900/50 rounded-md px-3 py-1 text-xs text-slate-400">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                app.maxleadpro.com
                            </div>
                        </div>
                        <!-- Mockup Content -->
                        <div class="p-6 md:p-8 bg-slate-900/80 text-left">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-2xl font-bold text-white">TechCorp Solutions</h3>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="px-2 py-1 text-xs font-semibold text-red-400 bg-red-400/10 rounded border border-red-400/20">Lead Quente</span>
                                        <span class="text-sm text-slate-400">Score: <span class="text-white font-bold">98</span></span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-slate-400 uppercase tracking-wider">Probabilidade de Fechamento</p>
                                    <p class="text-3xl font-black text-green-400">92%</p>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <div class="glass-card p-4 rounded-xl border border-slate-700/50">
                                    <p class="text-xs text-slate-500 uppercase">CNPJ</p>
                                    <p class="text-slate-200 font-mono">12.345.678/0001-90</p>
                                </div>
                                <div class="glass-card p-4 rounded-xl border border-slate-700/50">
                                    <p class="text-xs text-slate-500 uppercase">CEO</p>
                                    <p class="text-slate-200">Roberto Almeida <span class="text-slate-400">(+55 11 9999-9999)</span></p>
                                </div>
                            </div>

                            <div class="bg-blue-900/20 border border-blue-500/20 p-5 rounded-xl relative overflow-hidden">
                                <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
                                <div class="flex items-start gap-4">
                                    <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-white mb-1">Ação Recomendada (IA)</h4>
                                        <p class="text-slate-300 text-sm">"Empresa sem Meta Pixel instalado. Enviar template #4 focando em perda de dados de tráfego."</p>
                                        <button class="mt-3 px-4 py-2 bg-green-600 hover:bg-green-500 text-white text-xs font-bold rounded shadow-lg transition-colors inline-flex items-center gap-2 cursor-pointer">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                                            Gerar Mensagem WA
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pain Points -->
    <section class="py-24 relative z-10 border-t border-white/5 bg-slate-900/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">O Problema Invisível</h2>
                <p class="text-xl text-slate-400 max-w-2xl mx-auto">Vendedores cansados não fecham negócios. Cada minuto caçando dados é margem de lucro sangrando.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300">
                    <div class="text-4xl mb-4">📉</div>
                    <h3 class="text-xl font-bold text-white mb-3">Leads Frios</h3>
                    <p class="text-slate-400 leading-relaxed">Atirar no escuro para listas frias compradas destrói a moral da equipe e queima seu domínio de email.</p>
                </div>
                <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300 delay-100">
                    <div class="text-4xl mb-4">⏳</div>
                    <h3 class="text-xl font-bold text-white mb-3">Tempo Desperdiçado</h3>
                    <p class="text-slate-400 leading-relaxed">Até 60% do dia do vendedor é gasto com preenchimento manual de CRM e qualificação inútil.</p>
                </div>
                <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300 delay-200">
                    <div class="text-4xl mb-4">🗑️</div>
                    <h3 class="text-xl font-bold text-white mb-3">CRMs Zumbis</h3>
                    <p class="text-slate-400 leading-relaxed">Milhares de leads duplicados, desatualizados e inúteis travando a visão do pipeline real.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-16">
                <h2 class="text-sm font-bold text-blue-500 uppercase tracking-widest mb-2">A Virada de Chave</h2>
                <h3 class="text-3xl md:text-5xl font-bold text-white">Inteligência que ataca e fecha.</h3>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div class="space-y-12">
                    <div class="flex gap-6">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white mb-2">Website Sniffer Avançado</h4>
                            <p class="text-slate-400">Insira um domínio. Nós devolvemos o CNPJ, Emails, Telefones, Tecnologias do site (Pixel, GA) e registros profissionais através de varredura profunda e OCR em imagens.</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-6">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-purple-500/20 flex items-center justify-center text-purple-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white mb-2">Score Preditivo de IA</h4>
                            <p class="text-slate-400">Orquestramos a potência da OpenAI, Claude e Gemini simultaneamente para classificar a "quentura" do lead. Saiba exatamente quem ligar primeiro.</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-6">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center text-green-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white mb-2">Base Limpa</h4>
                            <p class="text-slate-400">Deduplicação militar por Domínio, Telefone e CNPJ. Zero ruído no seu processo comercial.</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card rounded-3xl p-8 lg:p-12 border border-blue-500/20 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600/10 to-purple-600/10 group-hover:scale-105 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <h4 class="text-sm font-bold text-blue-400 uppercase tracking-wider mb-2">O Coração do Sistema</h4>
                        <h5 class="text-3xl font-bold text-white mb-6">Sales Copilot & CRM Kanban</h5>
                        <p class="text-slate-300 leading-relaxed mb-6">
                            Não é só arrastar cards. A IA sugere o script de venda exato para quebrar objeções específicas do lead baseado no seu nicho e gera páginas de captura dinâmicas na hora do fechamento.
                        </p>
                        <div class="p-4 bg-slate-900/60 rounded-xl border border-slate-700">
                            <div class="flex items-center gap-3 mb-2">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <span class="font-bold text-white">Espionagem Legal</span>
                            </div>
                            <p class="text-sm text-slate-400">Benchmark automático de SEO e Design contra os concorrentes do lead diretamente no seu painel.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Proof & Stats -->
    <section class="py-24 relative z-10 border-t border-white/5 bg-gradient-to-b from-slate-900/30 to-[#0b1120]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-20">
                <div class="text-center">
                    <p class="text-4xl md:text-5xl font-black text-white mb-2">1.2M+</p>
                    <p class="text-slate-400 text-sm font-semibold uppercase tracking-wider">Leads Enriquecidos</p>
                </div>
                <div class="text-center">
                    <p class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-500 mb-2">3x</p>
                    <p class="text-slate-400 text-sm font-semibold uppercase tracking-wider">Aumento em Conversão</p>
                </div>
                <div class="text-center">
                    <p class="text-4xl md:text-5xl font-black text-white mb-2">99.9%</p>
                    <p class="text-slate-400 text-sm font-semibold uppercase tracking-wider">Uptime Enterprise</p>
                </div>
                <div class="text-center">
                    <p class="text-4xl md:text-5xl font-black text-white mb-2">&infin;</p>
                    <p class="text-slate-400 text-sm font-semibold uppercase tracking-wider">Escalabilidade S3/Redis</p>
                </div>
            </div>
            
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white">Eles pararam de caçar e começaram a fechar.</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="glass-card p-8 rounded-2xl relative">
                    <div class="text-yellow-400 flex gap-1 mb-4 text-xl">★★★★★</div>
                    <p class="text-slate-300 text-lg italic mb-6">"O Sniffer economizou 40 horas semanais da minha equipe. Colocamos a URL e a IA cospe o CNPJ e o email do CEO em 3 segundos. Nunca vi nada parecido."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-blue-900 flex items-center justify-center font-bold text-blue-200">MR</div>
                        <div>
                            <p class="font-bold text-white">Marcos Resende</p>
                            <p class="text-sm text-slate-400">Diretor Comercial, Nexus</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card p-8 rounded-2xl relative">
                    <div class="text-yellow-400 flex gap-1 mb-4 text-xl">★★★★★</div>
                    <p class="text-slate-300 text-lg italic mb-6">"Cancelamos o Pipedrive e outras 3 ferramentas de prospecção. Ter tudo num Kanban onde a IA te fala O QUE FALAR pro cliente é desleal com a concorrência."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-purple-900 flex items-center justify-center font-bold text-purple-200">CF</div>
                        <div>
                            <p class="font-bold text-white">Camila Fontes</p>
                            <p class="text-sm text-slate-400">CEO, Agência Grow</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-24 relative z-10">
        <div class="absolute inset-0 bg-blue-900/10"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-4xl md:text-6xl font-bold text-white mb-6">O próximo cliente não vai esperar.</h2>
            <p class="text-xl text-slate-300 mb-10 leading-relaxed">
                Cadastre-se gratuitamente. A infraestrutura Enterprise está montada. A IA está treinada. Só falta você colocar os leads no funil.
            </p>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-10 py-5 text-xl font-bold text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-full hover:scale-105 shadow-[0_0_30px_rgba(37,99,235,0.5)] transition-all">
                Criar Máquina de Vendas
            </a>
            <p class="mt-4 text-sm text-slate-500">Sem cartão de crédito. Acesso imediato.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/5 py-12 relative z-10 bg-[#0b1120]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <svg class="h-6 w-6 text-slate-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                <span class="text-xl font-bold tracking-tight text-slate-500">MaxLeadPro</span>
            </div>
            <p class="text-slate-500 text-sm">
                &copy; {{ date('Y') }} MaxLeadPro Inc. Enterprise AI CRM.
            </p>
            <div class="flex gap-6 text-sm text-slate-500">
                <a href="#" class="hover:text-slate-300 transition-colors">Privacidade e LGPD</a>
                <a href="#" class="hover:text-slate-300 transition-colors">Termos de Uso</a>
            </div>
        </div>
    </footer>

</body>
</html>
