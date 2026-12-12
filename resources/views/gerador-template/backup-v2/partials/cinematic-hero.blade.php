@php
    $frames = $c['MEDIA_HERO_FRAMES'] ?? null;
    if (is_string($frames)) {
        $frames = json_decode($frames, true) ?: null;
    }
    $forceCinematic = $forceCinematic ?? false;
    $poster = $c['MEDIA_HERO_POSTER'] ?? (is_array($frames) ? ($frames['poster'] ?? null) : null) ?? $heroImg;
    $titulo = $c['HERO_TITULO'] ?? $brandName;
    $apoio = $c['HERO_PARAGRAFO'] ?? '';
    $momento2 = $c['HERO_SUBTITULO'] ?? ($c['HERO_BADGE_TITULO'] ?? $niche);
    $momento3 = $c['CTA_FINAL_TITULO'] ?? 'Vamos conversar sobre o seu projeto.';
    $cta = $c['HERO_BTN_1'] ?? 'Solicitar Atendimento';
    $cineBtnBg = $c['PRIMARY_COLOR'] ?? '#C8A46A';
    $cineBtnColor = \App\Services\TemplateGeneratorService::contrastColor($cineBtnBg, '#FFFFFF', '#0B0A09');
@endphp

<section class="cine-hero" id="inicio" style="--altura: 420vh">
    <div class="cine-sticky">
        <canvas class="cine-canvas" aria-hidden="true" style="background-image:url('{{ $poster }}'); background-size:cover; background-position:center;"></canvas>
        <div class="cine-vignette"></div>

        <div class="cine-moment cine-moment--left" data-de="0" data-ate="0.28">
            <div class="cine-panel">
                <span class="cine-eyebrow">{{ $c['HERO_TAG'] ?? $niche }}</span>
                <h1>{{ $titulo }}</h1>
                <p>{{ $apoio }}</p>
            </div>
        </div>

        <div class="cine-moment cine-moment--right" data-de="0.36" data-ate="0.64">
            <div class="cine-panel">
                <p class="cine-destaque">{{ $momento2 }}</p>
            </div>
        </div>

        <div class="cine-moment cine-moment--center" data-de="0.72" data-ate="1">
            <div class="cine-panel">
                <p class="cine-destaque">{{ $momento3 }}</p>
                <a href="{{ $whatsapp }}" target="_blank" class="cine-btn">
                    <i class="fab fa-whatsapp"></i> {{ $cta }}
                </a>
            </div>
        </div>

        <div class="cine-hint" aria-hidden="true"><span></span>role</div>
    </div>
</section>

<style>
    .cine-hero { position: relative; height: var(--altura, 420vh); background: #0B0A09; color: #F8F5EF; }
    .cine-sticky { position: sticky; top: 0; height: 100dvh; min-height: 540px; overflow: hidden; }
    .cine-canvas { width: 100%; height: 100%; display: block; object-fit: cover; }
    .cine-vignette {
        position: absolute; inset: 0; pointer-events: none;
        background:
            radial-gradient(120% 80% at 50% 50%, transparent 35%, rgba(0,0,0,0.55) 100%),
            linear-gradient(180deg, rgba(0,0,0,0.55) 0%, transparent 30%, transparent 70%, rgba(0,0,0,0.7) 100%);
    }
    .cine-moment {
        position: absolute; inset: 0; display: flex; align-items: center;
        padding: 8vh 6vw; opacity: 0; transform: translateY(14px);
        transition: opacity .5s ease, transform .5s ease; pointer-events: none;
    }
    .cine-moment:first-of-type { opacity: 1; transform: translateY(0); pointer-events: auto; }
    .cine-moment.ativo { opacity: 1; transform: translateY(0); pointer-events: auto; }
    @media (prefers-reduced-motion: reduce) {
        .cine-hero { height: auto !important; }
        .cine-sticky { position: relative !important; height: auto !important; min-height: 540px; }
        .cine-moment { position: relative !important; opacity: 1 !important; transform: none !important; pointer-events: auto !important; padding: 32px 6vw !important; }
        .cine-hint { display: none !important; }
    }
    .cine-moment--right { justify-content: flex-end; }
    .cine-moment--center { justify-content: center; text-align: center; }
    .cine-panel {
        max-width: 520px; padding: 26px 30px; border-radius: 18px;
        background: rgba(10, 9, 8, 0.55); border: 1px solid rgba(255,255,255,0.12);
        backdrop-filter: blur(12px); box-shadow: 0 24px 70px -30px rgba(0,0,0,0.8);
    }
    .cine-moment--center .cine-panel { max-width: 620px; }
    .cine-eyebrow {
        display: inline-block; font-size: 0.72rem; letter-spacing: 0.16em; text-transform: uppercase;
        color: #D8C6A1; margin-bottom: 14px;
    }
    .cine-panel h1 {
        font-family: 'Fraunces', Georgia, serif; font-size: clamp(2rem, 4.6vw, 3.6rem);
        line-height: 1.05; font-weight: 500; margin: 0 0 16px; color: #FFF9F0;
    }
    .cine-panel p { font-size: clamp(0.95rem, 1.3vw, 1.1rem); line-height: 1.6; color: #E7E1D7; margin: 0; }
    .cine-destaque {
        font-family: 'Fraunces', Georgia, serif; font-size: clamp(1.5rem, 3vw, 2.4rem);
        line-height: 1.2; font-weight: 500; color: #FFF9F0; margin: 0;
    }
    .cine-btn {
        display: inline-flex; align-items: center; gap: 10px; margin-top: 22px;
        padding: 14px 24px; border-radius: 999px; background: {{ $cineBtnBg }};
        color: {{ $cineBtnColor }}; font-weight: 800; text-decoration: none;
    }
    .cine-hint {
        position: absolute; left: 50%; bottom: 22px; transform: translateX(-50%);
        display: flex; align-items: center; gap: 8px; font-size: 0.68rem; letter-spacing: 0.18em;
        text-transform: uppercase; color: rgba(255,255,255,0.7);
    }
    .cine-hint span { width: 1px; height: 28px; background: rgba(255,255,255,0.6); display: block; }
    @media (max-width: 760px) {
        .cine-hero { height: 240vh !important; }
        .cine-moment { padding: 5rem 5vw 4.5rem; }
        .cine-moment--right { justify-content: flex-start; }
        .cine-panel { max-width: 100%; padding: 20px 22px; }
        .cine-hint { bottom: 12px; }
    }
</style>

<script>
(() => {
    const section = document.querySelector('.cine-hero');
    if (!section) return;
    const canvas = section.querySelector('.cine-canvas');
    const frames = @json($frames);
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const mobile = window.matchMedia('(max-width: 760px)').matches;
    const force = @json($forceCinematic);
    const moments = [...section.querySelectorAll('.cine-moment')];

    const progress = () => {
        const rect = section.getBoundingClientRect();
        const distance = section.offsetHeight - window.innerHeight;
        return Math.min(1, Math.max(0, -rect.top / (distance || 1)));
    };

    const setMoments = (p) => {
        moments.forEach(m => {
            const from = parseFloat(m.dataset.de || 0);
            const to = parseFloat(m.dataset.ate || 1);
            m.classList.toggle('ativo', p >= from && (p < to || to >= 1));
        });
    };

    if (!frames || !frames.total || !canvas) {
        if (!force) {
            setMoments(0);
            return;
        }

        const tickStatic = () => {
            setMoments(progress());
            if (!reduced) requestAnimationFrame(tickStatic);
        };

        if (reduced) {
            setMoments(0);
        } else {
            requestAnimationFrame(tickStatic);
        }
        return;
    }

    const ctx = canvas.getContext('2d');
    const total = Number(frames.total);
    const pattern = (mobile && frames.mobile) ? frames.mobile : frames.desktop;
    if (!pattern) return;
    const src = (i) => pattern.replace('{n}', String(i + 1).padStart(4, '0'));
    const images = new Array(total);
    let target = 0;
    let current = 0;
    let drawn = -1;

    const load = (i) => {
        if (images[i]) return images[i];
        const img = new Image();
        img.decoding = 'async';
        img.src = src(i);
        img.onload = () => { if (drawn === -1 || Math.round(current) === i) draw(i, true); };
        return (images[i] = img);
    };

    const ready = (i) => images[i] && images[i].complete && images[i].naturalWidth;
    const nearest = (i) => {
        for (let d = 0; d < total; d++) {
            if (ready(i - d)) return i - d;
            if (ready(i + d)) return i + d;
        }
        return -1;
    };

    const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.round(canvas.clientWidth * dpr);
        canvas.height = Math.round(canvas.clientHeight * dpr);
        drawn = -1;
        draw(Math.round(current), true);
    };

    function draw(i, force) {
        const j = nearest(i);
        if (j < 0 || (j === drawn && !force)) return;
        const img = images[j];
        const cw = canvas.width, ch = canvas.height;
        const scale = Math.max(cw / img.naturalWidth, ch / img.naturalHeight);
        const w = img.naturalWidth * scale, h = img.naturalHeight * scale;
        ctx.drawImage(img, (cw - w) / 2, (ch - h) / 2, w, h);
        drawn = j;
    }

    load(0);
    if (!reduced) {
        const queue = [];
        for (const step of [8, 4, 2, 1]) {
            for (let i = 0; i < total; i += step) if (!queue.includes(i)) queue.push(i);
        }
        let k = 0;
        const batch = () => {
            for (let n = 0; n < 6 && k < queue.length; n++) load(queue[k++]);
            if (k < queue.length) setTimeout(batch, 40);
        };
        batch();
    }

    const tick = () => {
        target = progress() * (total - 1);
        current += (target - current) * 0.18;
        if (Math.abs(target - current) < 0.05) current = target;
        draw(Math.round(current));
        setMoments(current / Math.max(1, total - 1));
        if (!reduced) requestAnimationFrame(tick);
    };

    window.addEventListener('resize', resize);
    resize();
    if (reduced) {
        moments.forEach((m) => m.classList.add('ativo'));
    } else {
        requestAnimationFrame(tick);
    }
})();
</script>
