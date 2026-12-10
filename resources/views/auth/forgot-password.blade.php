<x-guest-layout>
    <div style="text-align: center; margin-bottom: 1.75rem;">
        <span class="auth-eyebrow" style="justify-content: center; margin-bottom: 0.75rem;">Recuperar acesso</span>
        <h2 style="font-family: var(--font-display); font-size: 2.05rem; font-weight: 400; color: var(--text-primary); line-height: 1.05; margin-bottom: 0.55rem;">Esqueceu a senha?</h2>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">
            Informe seu e-mail e enviaremos um link seguro para você criar uma nova senha.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" style="color: var(--success); text-align: center; margin-bottom: 1rem; font-size: 0.86rem;" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="seu@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.85rem; font-size: 1rem;">
            Enviar link de redefinição
        </button>

        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.88rem; color: var(--text-secondary);">
            <a href="{{ route('login') }}" style="color: var(--accent); font-weight: 600;">Voltar para o login</a>
        </div>
    </form>
</x-guest-layout>
