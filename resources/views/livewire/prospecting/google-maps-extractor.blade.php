<div>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-white leading-tight">
            {{ __('Maps Extraction') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Search Box -->
            <div class="bg-card rounded-lg border border-[#27272a] mb-6 p-4">
                <form wire:submit.prevent="extract" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <label for="searchQuery" class="sr-only">Search Query</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input 
                                wire:model="searchQuery" 
                                type="text" 
                                id="searchQuery" 
                                class="block w-full pl-9 rounded border-gray-700 bg-gray-900 text-white placeholder-gray-500 focus:border-white focus:ring-white text-sm px-3 py-1.5" 
                                placeholder="e.g. Dentists in New York"
                                required
                            >
                        </div>
                        @error('searchQuery') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <button 
                            type="submit" 
                            class="w-full sm:w-auto flex justify-center items-center py-1.5 px-4 border border-transparent rounded shadow-sm text-sm font-medium text-black bg-white hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white focus:ring-offset-gray-900 transition-colors disabled:opacity-50"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove wire:target="extract">Search Maps</span>
                            <span wire:loading wire:target="extract" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Searching...
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Results List (Compact Table Style) -->
            @if(count($extractedLeads) > 0)
                <div class="mb-3 flex justify-between items-center px-1">
                    <h3 class="text-xs font-medium text-gray-400">{{ count($extractedLeads) }} leads extracted and saved to CRM</h3>
                </div>
                
                <div class="bg-card border border-[#27272a] rounded-lg overflow-hidden">
                    <ul class="divide-y divide-[#27272a]">
                        @foreach($extractedLeads as $lead)
                            <li class="px-4 py-3 flex items-center justify-between hover:bg-[#121214] transition-colors">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-white truncate">{{ $lead->name }}</p>
                                        <div class="ml-2 flex-shrink-0 flex">
                                            @if($lead->domain)
                                                <span class="px-2 inline-flex text-[10px] leading-4 font-semibold rounded bg-emerald-900/30 text-emerald-400 border border-emerald-800/50">
                                                    Website
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-[10px] leading-4 font-semibold rounded bg-red-900/30 text-red-400 border border-red-800/50">
                                                    No Site
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mt-1 flex items-center gap-4 text-xs text-gray-500">
                                        @if($lead->phone)
                                            <div class="flex items-center gap-1">
                                                <svg class="flex-shrink-0 h-3 w-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                                {{ $lead->phone }}
                                            </div>
                                        @endif
                                        <a href="#" class="text-indigo-400 hover:text-indigo-300 font-medium ml-auto">View Details &rarr;</a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>