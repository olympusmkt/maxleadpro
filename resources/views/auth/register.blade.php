<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-black text-white mb-2">Crie seu Workspace</h2>
        <p class="text-gray-400 text-sm">Registre sua Agência e comece a gerar leads e sites no automático hoje mesmo.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-300">Seu Nome Completo</label>
            <input id="name" class="block mt-1 w-full rounded-lg border-gray-700 bg-gray-900/50 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="João da Silva" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
        </div>
        
        <!-- Agency Name -->
        <div>
            <label for="agency_name" class="block text-sm font-medium text-gray-300">Nome da sua Agência</label>
            <input id="agency_name" class="block mt-1 w-full rounded-lg border-gray-700 bg-gray-900/50 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" type="text" name="agency_name" :value="old('agency_name')" required placeholder="Ex: Silva Digital" />
            <p class="mt-1 text-xs text-gray-500">Este será o nome do seu Tenant (Workspace) no sistema.</p>
            <x-input-error :messages="$errors->get('agency_name')" class="mt-2 text-red-400" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300">E-mail Profissional</label>
            <input id="email" class="block mt-1 w-full rounded-lg border-gray-700 bg-gray-900/50 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="contato@silvadigital.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-300">Senha Segura</label>
            <input id="password" class="block mt-1 w-full rounded-lg border-gray-700 bg-gray-900/50 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-300">Confirmar Senha</label>
            <input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-700 bg-gray-900/50 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-[0_0_15px_rgba(79,70,229,0.3)] text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-500 hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-gray-900 transition-all">
                {{ __('Criar Minha Agência Agora') }}
            </button>
        </div>
        
        <div class="text-center mt-4">
            <a class="text-sm font-semibold text-gray-400 hover:text-white transition-colors" href="{{ route('login') }}">
                {{ __('Já possui um Workspace? Fazer Login') }}
            </a>
        </div>
    </form>
</x-guest-layout>