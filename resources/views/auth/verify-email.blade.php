<x-guest-layout>
    <div style="text-align: center; margin-bottom: 1.75rem;">
        <span class="auth-eyebrow" style="justify-content: center; margin-bottom: 0.75rem;">Último passo</span>
        <h2 style="font-family: var(--font-display); font-size: 2.05rem; font-weight: 400; color: var(--text-primary); line-height: 1.05; margin-bottom: 0.55rem;">Confirme seu e-mail</h2>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">
            Enviamos um link de verificação para o seu e-mail. Abra a mensagem e clique no link para ativar o acesso.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success" style="font-size: 0.84rem;">
            Um novo link de verificação foi enviado para o e-mail cadastrado.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.85rem; font-size: 0.95rem;">
            Reenviar link de verificação
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" style="margin-top: 0.85rem;">
        @csrf
        <button type="submit" class="btn btn-ghost" style="width: 100%; justify-content: center;">
            Sair da conta
        </button>
    </form>
</x-guest-layout>
