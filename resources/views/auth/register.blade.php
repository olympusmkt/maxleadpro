<x-guest-layout>
    <div style="text-align: center; margin-bottom: 1.75rem;">
        <span class="auth-eyebrow" style="justify-content: center; margin-bottom: 0.75rem;">Comece agora</span>
        <h2 style="font-family: var(--font-display); font-size: 2.05rem; font-weight: 400; color: var(--text-primary); line-height: 1.05; margin-bottom: 0.55rem;">Criar nova conta</h2>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">Monte sua máquina de prospecção em poucos minutos.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label class="form-label" for="name">Nome Completo</label>
            <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="João da Silva">
            <x-input-error :messages="$errors->get('name')" class="mt-2" style="color: var(--danger); font-size: 0.85rem; margin-top: 0.5rem;" />
        </div>

        <!-- Email Address -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label class="form-label" for="email">E-mail</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="seu@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: var(--danger); font-size: 0.85rem; margin-top: 0.5rem;" />
        </div>

        <!-- Password -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label class="form-label" for="password">Senha</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" style="color: var(--danger); font-size: 0.85rem; margin-top: 0.5rem;" />
        </div>

        <!-- Confirm Password -->
        <div class="form-group" style="margin-bottom: 2rem;">
            <label class="form-label" for="password_confirmation">Confirmar Senha</label>
            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" style="color: var(--danger); font-size: 0.85rem; margin-top: 0.5rem;" />
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.85rem; font-size: 1rem;">
                Criar Conta
            </button>
        </div>

        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-secondary);">
            Já possui cadastro? 
            <a href="{{ route('login') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Faça Login</a>
        </div>
    </form>
</x-guest-layout>
