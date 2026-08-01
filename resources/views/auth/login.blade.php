<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h2 class="text-lg font-semibold text-white">Log in to MaxLeadPro</h2>
        <p class="text-gray-400 text-xs mt-1">Enter your details to access your workspace.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-medium text-gray-300">Email Address</label>
            <input id="email" class="block mt-1 w-full rounded border-gray-700 bg-gray-900 text-white placeholder-gray-500 focus:border-white focus:ring-white text-sm px-3 py-1.5" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-400 text-xs" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center">
                <label for="password" class="block text-xs font-medium text-gray-300">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-gray-400 hover:text-white transition-colors" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>
            <input id="password" class="block mt-1 w-full rounded border-gray-700 bg-gray-900 text-white placeholder-gray-500 focus:border-white focus:ring-white text-sm px-3 py-1.5"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-400 text-xs" />
        </div>

        <div>
            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded shadow-sm text-sm font-medium text-black bg-white hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white focus:ring-offset-gray-900 transition-colors">
                {{ __('Log in') }}
            </button>
        </div>
        
        <div class="text-center mt-4 pt-4 border-t border-gray-800">
            <p class="text-xs text-gray-400">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-medium text-white hover:underline transition-colors">Sign up</a>
            </p>
        </div>
    </form>
</x-guest-layout>