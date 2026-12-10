<x-guest-layout>
    <div style="text-align: center; margin-bottom: 1.75rem;">
        <span class="auth-eyebrow" style="justify-content: center; margin-bottom: 0.75rem;">Área segura</span>
        <h2 style="font-family: var(--font-display); font-size: 2.05rem; font-weight: 400; color: var(--text-primary); line-height: 1.05; margin-bottom: 0.55rem;">Confirme sua senha</h2>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">
            Esta é uma área protegida. Confirme sua senha para continuar.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <x-input-label for="password" :value="__('Senha')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.85rem; font-size: 1rem;">
            Confirmar e continuar
        </button>
    </form>
</x-guest-layout>
