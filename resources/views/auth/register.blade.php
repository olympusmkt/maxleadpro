<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-white">Create your Workspace</h2>
        <p class="text-gray-400 text-xs mt-1">Start automating your agency workflow.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-medium text-gray-300">Full Name</label>
            <input id="name" class="block mt-1 w-full rounded border-gray-700 bg-gray-900 text-white placeholder-gray-500 focus:border-white focus:ring-white text-sm px-3 py-1.5" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-400 text-xs" />
        </div>
        
        <!-- Agency Name -->
        <div>
            <label for="agency_name" class="block text-xs font-medium text-gray-300">Agency Name</label>
            <input id="agency_name" class="block mt-1 w-full rounded border-gray-700 bg-gray-900 text-white placeholder-gray-500 focus:border-white focus:ring-white text-sm px-3 py-1.5" type="text" name="agency_name" :value="old('agency_name')" required placeholder="Acme Corp" />
            <x-input-error :messages="$errors->get('agency_name')" class="mt-1 text-red-400 text-xs" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-medium text-gray-300">Work Email</label>
            <input id="email" class="block mt-1 w-full rounded border-gray-700 bg-gray-900 text-white placeholder-gray-500 focus:border-white focus:ring-white text-sm px-3 py-1.5" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="john@acme.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-400 text-xs" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-medium text-gray-300">Password</label>
            <input id="password" class="block mt-1 w-full rounded border-gray-700 bg-gray-900 text-white placeholder-gray-500 focus:border-white focus:ring-white text-sm px-3 py-1.5"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-400 text-xs" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-medium text-gray-300">Confirm Password</label>
            <input id="password_confirmation" class="block mt-1 w-full rounded border-gray-700 bg-gray-900 text-white placeholder-gray-500 focus:border-white focus:ring-white text-sm px-3 py-1.5"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-400 text-xs" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded shadow-sm text-sm font-medium text-black bg-white hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white focus:ring-offset-gray-900 transition-colors">
                {{ __('Create account') }}
            </button>
        </div>
        
        <div class="text-center mt-4 pt-4 border-t border-gray-800">
            <a class="text-xs text-gray-400 hover:text-white transition-colors" href="{{ route('login') }}">
                {{ __('Already have an account? Log in') }}
            </a>
        </div>
    </form>
</x-guest-layout>