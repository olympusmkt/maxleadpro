<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Captação de Leads (Google Maps)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search Box -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6 border border-gray-200 dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form wire:submit.prevent="extract" class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <label for="searchQuery" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                O que você está buscando?
                            </label>
                            <input 
                                wire:model="searchQuery" 
                                type="text" 
                                id="searchQuery" 
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                placeholder="Ex: Clínica Odontológica em São Paulo, SP"
                                required
                            >
                            @error('searchQuery') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex items-end">
                            <button 
                                type="submit" 
                                class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50 flex items-center justify-center"
                                wire:loading.attr="disabled"
                            >
                                <span wire:loading.remove wire:target="extract">Extrair Leads</span>
                                <span wire:loading wire:target="extract" class="flex items-center gap-2">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Buscando no Maps...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Results Grid -->
            @if(count($extractedLeads) > 0)
                <div class="mb-4 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ count($extractedLeads) }} Leads capturados e enviados para o CRM</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($extractedLeads as $lead)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:border-indigo-500 transition-colors">
                            <div class="p-5">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white mb-2 truncate" title="{{ $lead->company_name }}">{{ $lead->company_name }}</h4>
                                
                                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                    @if($lead->phone)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                            {{ $lead->phone }}
                                        </div>
                                    @endif
                                    
                                    @if($lead->address)
                                        <div class="flex items-start gap-2">
                                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            <span class="truncate" title="{{ $lead->address }}">{{ $lead->address }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="px-5 py-3 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center">
                                @if($lead->website_url)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                        Possui Site
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                        Sem Site (Lead Quente)
                                    </span>
                                @endif
                                
                                <a href="#" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">Ver no Kanban &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            
            @if(count($extractedLeads) === 0 && $isExtracting === false && $searchQuery !== '')
                <!-- Will only show empty state if not extracting and there's a search query, but handled mostly by logic above -->
            @endif
        </div>
    </div>
</div>

