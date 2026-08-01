<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8 text-center">
        <h2 class="text-2xl font-black text-white mb-2">Bem-vindo de volta</h2>
        <p class="text-gray-400 text-sm">Acesse sua Máquina de Vendas e continue prospectando.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300">E-mail de Acesso</label>
            <input id="email" class="block mt-1 w-full rounded-lg border-gray-700 bg-gray-900/50 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="seu@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center">
                <label for="password" class="block text-sm font-medium text-gray-300">Senha</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition-colors" href="{{ route('password.request') }}">
                        {{ __('Esqueceu a senha?') }}
                    </a>
                @endif
            </div>
            <input id="password" class="block mt-1 w-full rounded-lg border-gray-700 bg-gray-900/50 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" class="rounded border-gray-700 bg-gray-900 text-indigo-600 shadow-sm focus:ring-indigo-500 focus:ring-offset-gray-900" name="remember">
            <span class="ms-2 text-sm text-gray-400">{{ __('Lembrar meu acesso') }}</span>
        </div>

        <div>
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-gray-900 transition-colors">
                {{ __('Entrar no Sistema') }}
            </button>
        </div>
        
        <div class="text-center mt-6">
            <p class="text-sm text-gray-400">
                Ainda não é um Tenant? 
                <a href="{{ route('register') }}" class="font-bold text-indigo-400 hover:text-indigo-300 transition-colors">Criar minha Agência</a>
            </p>
        </div>
    </form>
</x-guest-layout>