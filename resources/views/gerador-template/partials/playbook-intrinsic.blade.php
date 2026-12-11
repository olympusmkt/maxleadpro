{{-- Camada Intrínseca de Qualidade (Responsivo, Acessibilidade, Reduced Motion e WhatsApp pós-dobra) --}}
@php
    $waLink = $waLink ?? '#contato';
    $brand = $brand ?? ($c['NOME_EMPRESA'] ?? 'Atendimento');
@endphp
<style class="playbook-intrinsic-styles">
    .pb-skip-link {
        position: fixed; left: -999px; top: 8px; z-index: 999;
        background: #0F172A; color: #FFFFFF; padding: 0.6rem 1rem;
        border-radius: 8px; font-weight: 700; font-size: 0.85rem; text-decoration: none;
    }
    .pb-skip-link:focus { left: 12px; }
    .pb-btn:focus-visible, .pb-faq-item summary:focus-visible, a:focus-visible {
        outline: 2px solid var(--pb-accent-text, var(--pb-accent, #1E3A5F)); outline-offset: 2px;
    }
    .pb-wa-float {
        position: fixed; right: 18px; bottom: 22px; z-index: 75;
        display: inline-flex; align-items: center; gap: 0.55rem;
        padding: 0.78rem 1.15rem; border-radius: 999px;
        background: #15803D; color: #FFFFFF; font-weight: 700; font-size: 0.84rem;
        text-decoration: none; box-shadow: 0 14px 32px -10px rgba(21, 128, 61, 0.65);
        opacity: 0; transform: translateY(16px); pointer-events: none;
        transition: opacity .28s ease, transform .28s ease;
    }
    .pb-wa-float.is-visible { opacity: 1; transform: translateY(0); pointer-events: auto; }
    .pb-wa-float:hover { background: #166534; }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; scroll-behavior: auto !important; }
    }
    @media (max-width: 640px) {
        .pb-btn { min-height: 44px; }
        .pb-wa-float { right: 12px; bottom: 12px; padding: 0.72rem 1rem; font-size: 0.8rem; }
    }
</style>

<a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="pb-wa-float" id="pbWaFloat" aria-label="Falar no WhatsApp com {{ $brand }}">
    <span aria-hidden="true">💬</span>
    <span>WhatsApp</span>
</a>

<script>
    (function () {
        const wa = document.getElementById('pbWaFloat');
        if (!wa) return;
        const toggle = () => {
            const threshold = Math.min(420, window.innerHeight * 0.55);
            wa.classList.toggle('is-visible', window.scrollY > threshold);
        };
        window.addEventListener('scroll', toggle, { passive: true });
        toggle();
    })();
</script>
@include('gerador-template.partials.universal-polish')
