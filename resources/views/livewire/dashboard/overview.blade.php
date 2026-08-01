<div>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Quartel General') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-3xl font-black text-white">Olá, {{ Auth::user()->name }}</h3>
                    <p class="text-gray-400 mt-1">Bem-vindo ao dashboard da <strong>{{ Auth::user()->agency->name }}</strong>. Sua máquina de vendas está pronta.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('prospecting.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-500 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-[0_0_15px_rgba(79,70,229,0.3)]">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Nova Captação
                    </a>
                </div>
            </div>

            <!-- Bento Grid Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Stat 1: Total Leads -->
                <div class="bg-white dark:bg-[#0B1120] border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:border-indigo-500/50 transition-colors group relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Leads Base</h4>
                        <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-4xl font-black text-gray-900 dark:text-white mb-2">{{ $totalLeads }}</div>
                    <a href="{{ route('prospecting.index') }}" class="text-sm text-indigo-500 hover:text-indigo-400 font-semibold flex items-center gap-1">
                        Ir para o motor de busca <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <!-- Stat 2: Sniffer Hot Leads -->
                <div class="bg-white dark:bg-[#0B1120] border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:border-cyan-500/50 transition-colors group relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-cyan-500/10 rounded-full blur-2xl group-hover:bg-cyan-500/20 transition-all"></div>
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Leads Quentes</h4>
                        <div class="w-10 h-10 rounded-lg bg-cyan-500/10 flex items-center justify-center text-cyan-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    </div>
                    <div class="text-4xl font-black text-gray-900 dark:text-white mb-2">{{ $hotLeads }}</div>
                    <a href="#" class="text-sm text-cyan-500 hover:text-cyan-400 font-semibold flex items-center gap-1">
                        Analisar via Sniffer <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <!-- Stat 3: Won Deals (Kanban) -->
                <div class="bg-white dark:bg-[#0B1120] border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:border-fuchsia-500/50 transition-colors group relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-fuchsia-500/10 rounded-full blur-2xl group-hover:bg-fuchsia-500/20 transition-all"></div>
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Fechamentos</h4>
                        <div class="w-10 h-10 rounded-lg bg-fuchsia-500/10 flex items-center justify-center text-fuchsia-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                        </div>
                    </div>
                    <div class="text-4xl font-black text-gray-900 dark:text-white mb-2">{{ $wonDeals }}</div>
                    <a href="#" class="text-sm text-fuchsia-500 hover:text-fuchsia-400 font-semibold flex items-center gap-1">
                        Abrir CRM Kanban <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <!-- Stat 4: Revenue Estimate -->
                <div class="bg-white dark:bg-[#0B1120] border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:border-emerald-500/50 transition-colors group relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Faturamento Est.</h4>
                        <div class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-4xl font-black text-emerald-400 mb-2">R$ {{ number_format($estimatedRevenue, 2, ',', '.') }}</div>
                    <a href="#" class="text-sm text-emerald-500 hover:text-emerald-400 font-semibold flex items-center gap-1">
                        Gerar Link de Checkout <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

            </div>
            
            <!-- Quick Action Area or Recent Activity -->
            <div class="bg-[#0B1120] border border-gray-800 rounded-2xl p-8 text-center border-dashed">
                <svg class="w-12 h-12 text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <h4 class="text-xl font-bold text-white mb-2">Área de Trabalho Limpa</h4>
                <p class="text-gray-400 max-w-lg mx-auto">Vá para a aba Captação (Maps) para extrair novos leads. O sistema mapeará os domínios automaticamente para o Sniffer auditar.</p>
            </div>

        </div>
    </div>
</div>
