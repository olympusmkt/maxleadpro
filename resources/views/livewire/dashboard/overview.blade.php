<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-lg text-white leading-tight">
                {{ __('Overview') }}
            </h2>
            <div class="text-xs text-gray-400">
                Workspace: <span class="text-white font-medium">{{ Auth::user()->agency->name }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-end mb-4">
                <div>
                    <h3 class="text-xl font-bold text-white">Metrics</h3>
                </div>
                <a href="{{ route('prospecting.index') }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-transparent rounded text-xs font-medium text-black hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-900 transition-colors">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    New Search
                </a>
            </div>

            <!-- Compact Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                
                <!-- Stat 1: Total Leads -->
                <div class="bg-card rounded-lg p-4 shadow-sm hover:border-gray-600 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-medium text-gray-400">Total Leads</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="text-2xl font-semibold text-white mb-1">{{ number_format($totalLeads) }}</div>
                    <div class="text-[10px] text-gray-500">In database</div>
                </div>

                <!-- Stat 2: Hot Leads -->
                <div class="bg-card rounded-lg p-4 shadow-sm hover:border-gray-600 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-medium text-gray-400">Sniffer Qualified</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="text-2xl font-semibold text-white mb-1">{{ number_format($hotLeads) }}</div>
                    <div class="text-[10px] text-gray-500">Score > 80</div>
                </div>

                <!-- Stat 3: Won Deals -->
                <div class="bg-card rounded-lg p-4 shadow-sm hover:border-gray-600 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-medium text-gray-400">Won Deals</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                    <div class="text-2xl font-semibold text-white mb-1">{{ number_format($wonDeals) }}</div>
                    <div class="text-[10px] text-gray-500">From Kanban</div>
                </div>

                <!-- Stat 4: Revenue -->
                <div class="bg-card rounded-lg p-4 shadow-sm hover:border-gray-600 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-medium text-gray-400">Est. Revenue</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="text-2xl font-semibold text-white mb-1">R$ {{ number_format($estimatedRevenue, 2, ',', '.') }}</div>
                    <div class="text-[10px] text-gray-500">Generated</div>
                </div>

            </div>
            
            <div class="bg-card rounded-lg p-6 flex flex-col items-center justify-center text-center border-dashed">
                <svg class="w-8 h-8 text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <h4 class="text-sm font-semibold text-white mb-1">No pending actions</h4>
                <p class="text-xs text-gray-400 max-w-sm mx-auto">Extract new leads using the Maps Search tool to start populating your pipeline.</p>
                <a href="{{ route('prospecting.index') }}" class="mt-4 inline-flex items-center px-3 py-1.5 border border-[#27272a] rounded text-xs font-medium text-white hover:bg-[#27272a] transition-colors">Go to Search</a>
            </div>

        </div>
    </div>
</div>