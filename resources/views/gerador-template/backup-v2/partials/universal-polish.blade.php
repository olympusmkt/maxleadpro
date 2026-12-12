{{-- Camada Universal de Qualidade Visual: Menu Mobile Dropdown + Proteção de Contraste & Responsividade --}}
<style class="mlp-universal-polish">
    html, body {
        max-width: 100%;
        overflow-x: clip;
    }
    img, svg, video, canvas, iframe {
        max-width: 100%;
    }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
    }
    .mlp-mob-toggle {
        display: none;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        border: 1px solid currentColor;
        background: transparent;
        color: inherit;
        cursor: pointer;
        flex-shrink: 0;
        padding: 0;
        opacity: 0.92;
        transition: opacity 0.16s ease, background 0.16s ease;
    }
    .mlp-mob-toggle:hover { opacity: 1; background: rgba(128, 128, 128, 0.14); }
    .mlp-mob-toggle svg { width: 20px; height: 20px; display: block; }

    .mlp-mob-drawer {
        position: fixed;
        inset: 0;
        z-index: 9998;
        background: rgba(6, 8, 14, 0.62);
        backdrop-filter: blur(6px);
        display: none;
        align-items: flex-start;
        justify-content: flex-end;
        padding: 14px;
    }
    .mlp-mob-drawer.is-open { display: flex; }
    .mlp-mob-sheet {
        width: min(330px, 92vw);
        max-height: calc(100dvh - 28px);
        overflow-y: auto;
        border-radius: 16px;
        padding: 1.15rem;
        background: #111318;
        color: #F8FAFC;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .mlp-mob-sheet.is-light {
        background: #FFFFFF;
        color: #0F172A;
        border-color: rgba(15, 23, 42, 0.12);
    }
    .mlp-mob-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding-bottom: 0.7rem;
        margin-bottom: 0.35rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.22);
        font-weight: 800;
        font-size: 0.92rem;
    }
    .mlp-mob-close {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid rgba(148, 163, 184, 0.28);
        background: transparent;
        color: inherit;
        font-size: 1.1rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .mlp-mob-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.72rem 0.85rem;
        border-radius: 10px;
        color: inherit;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.92rem;
        background: rgba(148, 163, 184, 0.08);
        transition: background 0.15s ease;
    }
    .mlp-mob-link:hover { background: rgba(148, 163, 184, 0.18); }
    .mlp-mob-cta {
        margin-top: 0.55rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.82rem 1rem;
        border-radius: 10px;
        background: #15803D;
        color: #FFFFFF !important;
        text-decoration: none;
        font-weight: 800;
        font-size: 0.9rem;
        text-align: center;
    }

    @media (max-width: 960px) {
        .mlp-mob-toggle.mlp-has-links { display: inline-flex; }
        .processo-grid, .step-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
    }
    @media (max-width: 640px) {
        .processo-grid, .step-grid { grid-template-columns: 1fr !important; }
        header .btn, nav .btn, .ed-btn, .cn-btn, .sc-btn, .ms-btn, .mt-btn, .gs-btn, .cta-btn {
            white-space: normal !important;
            text-align: center;
            max-width: 100%;
        }
        /* No mobile, o CTA principal fica logo abaixo no hero e dentro do drawer: evita botão espremido em 2 linhas no header */
        header:has(.mlp-mob-toggle.mlp-has-links) .ed-btn,
        header:has(.mlp-mob-toggle.mlp-has-links) .cn-btn,
        header:has(.mlp-mob-toggle.mlp-has-links) .sc-btn,
        header:has(.mlp-mob-toggle.mlp-has-links) .ms-btn,
        header:has(.mlp-mob-toggle.mlp-has-links) .mt-btn,
        header:has(.mlp-mob-toggle.mlp-has-links) .gs-btn {
            display: none !important;
        }
        header, nav { max-width: 100%; }
        footer, .rodape, .ed-footer, .cn-footer, .sc-footer, .ms-footer, .mt-footer, .gs-footer {
            padding-bottom: max(3.8rem, env(safe-area-inset-bottom)) !important;
        }
    }
</style>
<script>
(function initMlpMobileMenu() {
    if (window.__mlpMobileMenuInit) return;
    window.__mlpMobileMenuInit = true;

    const run = () => {
        const navSelectors = [
            'header .site-nav', 'header .nav-links', 'header .ed-nav', 'header .cn-links',
            'header .sc-links', 'header .ms-links', 'header .ms-nav', 'header .mt-links', 'header .gs-links',
            'header .menu', 'header .nav', 'nav .nav-links', 'nav .site-nav'
        ];

        let navEl = null;
        for (const sel of navSelectors) {
            const candidate = document.querySelector(sel);
            if (candidate && candidate.querySelectorAll('a[href]').length >= 2) {
                navEl = candidate;
                break;
            }
        }
        if (!navEl) return;

        const header = navEl.closest('header, nav');
        if (!header || header.querySelector('.mlp-mob-toggle')) return;

        const container = navEl.parentElement || header;
        const links = [...navEl.querySelectorAll('a[href]')].filter(a => {
            const text = (a.textContent || '').trim();
            return text.length > 0 && !a.classList.contains('menu-cta');
        });
        if (!links.length) return;

        const ctaEl = header.querySelector('a.btn, a.ed-btn, a.cn-btn, a.sc-btn, a.ms-btn, a.mt-btn, a.gs-btn, a.menu-cta, a.header-cta');
        const brandEl = header.querySelector('.brand, .logo, .ed-logo, .cn-brand, .sc-brand, .ms-brand, .mt-brand, .gs-brand, .brand-wordmark');
        const brandTitle = brandEl ? (brandEl.textContent || 'Menu').trim().split('\n')[0].slice(0, 38) : 'Navegação';

        // Detecta se o header é claro ou escuro para escolher tema do botão e drawer
        const bg = window.getComputedStyle(header).backgroundColor || window.getComputedStyle(document.body).backgroundColor || '';
        const rgb = bg.match(/\d+/g)?.map(Number) || [15, 23, 42];
        const alpha = bg.includes('rgba') ? parseFloat((bg.split(',')[3] || '1')) : 1;
        const bodyRgb = (window.getComputedStyle(document.body).backgroundColor || '').match(/\d+/g)?.map(Number) || [15, 23, 42];
        const useRgb = alpha < 0.25 ? bodyRgb : rgb;
        const lum = (0.299 * useRgb[0] + 0.587 * useRgb[1] + 0.114 * useRgb[2]) / 255;
        const isLight = lum > 0.58;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'mlp-mob-toggle mlp-has-links';
        btn.setAttribute('aria-label', 'Abrir menu de navegação');
        btn.setAttribute('aria-expanded', 'false');
        btn.style.color = isLight ? '#0F172A' : '#F8FAFC';
        btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>';
        container.appendChild(btn);

        const drawer = document.createElement('div');
        drawer.className = 'mlp-mob-drawer';
        drawer.setAttribute('role', 'dialog');
        drawer.setAttribute('aria-modal', 'true');
        drawer.innerHTML = `
            <div class="mlp-mob-sheet ${isLight ? 'is-light' : ''}">
                <div class="mlp-mob-head">
                    <span>${brandTitle.replace(/[<>&"]/g, '')}</span>
                    <button type="button" class="mlp-mob-close" aria-label="Fechar menu">&times;</button>
                </div>
                ${links.map(a => `<a class="mlp-mob-link" href="${a.getAttribute('href')}">${(a.textContent || '').trim().replace(/[<>&"]/g, '')} <span aria-hidden="true">→</span></a>`).join('')}
                ${ctaEl && ctaEl.getAttribute('href') ? `<a class="mlp-mob-cta" href="${ctaEl.getAttribute('href')}" ${ctaEl.target ? 'target="' + ctaEl.target + '"' : ''}>${(ctaEl.textContent || 'Falar agora').trim().replace(/[<>&"]/g, '')}</a>` : ''}
            </div>
        `;
        document.body.appendChild(drawer);

        const close = () => {
            drawer.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
        };
        const open = () => {
            drawer.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
        };

        btn.addEventListener('click', () => drawer.classList.contains('is-open') ? close() : open());
        drawer.querySelector('.mlp-mob-close').addEventListener('click', close);
        drawer.addEventListener('click', (e) => { if (e.target === drawer) close(); });
        drawer.querySelectorAll('a').forEach(a => a.addEventListener('click', close));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
    };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run);
    else run();

    // Helper global para formulários de briefing: injeta os dados preenchidos na mensagem do WhatsApp
    window.__pbSubmitBriefing = function (event, form, baseWaLink) {
        event.preventDefault();
        const values = [];
        form.querySelectorAll('input, textarea, select').forEach((el) => {
            const val = (el.value || '').trim();
            if (!val) return;
            const label = (el.getAttribute('placeholder') || el.name || 'Campo').replace(/[:*]+$/, '').trim();
            values.push(label + ': ' + val);
        });
        let target = baseWaLink || '#contato';
        if (target.startsWith('http')) {
            try {
                const u = new URL(target);
                const msg = values.length
                    ? 'Olá! Segue meu briefing pelo site:\n' + values.join('\n')
                    : (u.searchParams.get('text') || 'Olá! Gostaria de solicitar atendimento.');
                u.searchParams.set('text', msg);
                target = u.toString();
            } catch (_) {}
            window.open(target, '_blank', 'noopener');
        } else {
            window.location.hash = target;
        }
        return false;
    };

    // Fallback global contra imagens quebradas (hotlink/CORS de fotos raspadas)
    document.addEventListener('error', function (e) {
        const img = e.target;
        if (!img || img.tagName !== 'IMG' || img.dataset.mlpFallbackApplied) return;
        img.dataset.mlpFallbackApplied = '1';
        img.src = '/images/setores/generico-hero.jpg';
    }, true);
})();
</script>
