<x-guest-layout>
    <div style="text-align: center; margin-bottom: 1.75rem;">
        <span class="auth-eyebrow" style="justify-content: center; margin-bottom: 0.75rem;">Acesso ao painel</span>
        <h2 style="font-family: var(--font-display); font-size: 2.05rem; font-weight: 400; color: var(--text-primary); line-height: 1.05; margin-bottom: 0.55rem;">Bem-vindo de volta</h2>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">Entre para retomar sua operação comercial.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" style="color: var(--success); text-align: center; margin-bottom: 1rem;" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label class="form-label" for="email">E-mail</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="seu@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: var(--danger); font-size: 0.85rem; margin-top: 0.5rem;" />
        </div>

        <!-- Password -->
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label class="form-label" for="password">Senha</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" style="color: var(--danger); font-size: 0.85rem; margin-top: 0.5rem;" />
        </div>

        <!-- Remember Me -->
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;">
            <label for="remember_me" style="display: flex; align-items: center; cursor: pointer; color: var(--text-secondary); font-size: 0.9rem;">
                <input id="remember_me" type="checkbox" name="remember" checked style="margin-right: 0.5rem; cursor: pointer; accent-color: var(--primary);">
                Lembrar-me
            </label>

            @if (Route::has('password.request'))
                <a style="color: var(--primary); font-size: 0.9rem; text-decoration: none;" href="{{ route('password.request') }}">
                    Esqueceu a senha?
                </a>
            @endif
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.85rem; font-size: 1rem;">
                Entrar no Sistema
            </button>
        </div>
        
        @if (Route::has('register'))
            <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-secondary);">
                Ainda não tem conta? 
                <a href="{{ route('register') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Registre-se</a>
            </div>
        @endif
    </form>
</x-guest-layout>
