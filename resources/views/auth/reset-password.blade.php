<x-guest-layout>
    <div style="text-align: center; margin-bottom: 1.75rem;">
        <span class="auth-eyebrow" style="justify-content: center; margin-bottom: 0.75rem;">Novo acesso</span>
        <h2 style="font-family: var(--font-display); font-size: 2.05rem; font-weight: 400; color: var(--text-primary); line-height: 1.05; margin-bottom: 0.55rem;">Criar nova senha</h2>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">Escolha uma senha forte para proteger sua operação.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="form-group">
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" placeholder="seu@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="form-group">
            <x-input-label for="password" :value="__('Nova senha')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <x-input-label for="password_confirmation" :value="__('Confirmar nova senha')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.85rem; font-size: 1rem;">
            Salvar nova senha
        </button>
    </form>
</x-guest-layout>
