@php
    $c = is_array($copyData ?? null) ? $copyData : (is_array($copy ?? null) ? $copy : []);
    $playbook = app(\App\Services\Ai\PlaybookSectionBuilder::class)->build($c, $forcedSector ?? null);
    $pbSector = $playbook['sector'];
    $ctx = $playbook['context'];
    $pbSections = $playbook['sections'];
    $navLinks = $playbook['nav_links'];

    $brand = $ctx['brand'];
    $phone = $ctx['phone'];
    $email = $ctx['email'];
    $address = $ctx['address'];
    $waLink = $ctx['whatsapp_link'];
    $mapsLink = $ctx['maps_link'];
    $councilBadge = $ctx['council_badge'];
    $heroImg = $ctx['hero_image'];
    $aboutImg = $ctx['about_image'] ?: $heroImg;
    $servicesImg = $ctx['services_image'] ?: $aboutImg;

    $accentDark = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#3B82F6', true);
    $accentContrast = \App\Services\TemplateGeneratorService::contrastColor($accentDark);
    $highlights = array_slice($ctx['proof_highlights'] ?? [], 0, 3);
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — {{ $pbSector['label'] }}</title>
    <meta name="description" content="{{ $ctx['hero_subtitle'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --mt-bg: #05070E;
            --mt-surface: #0B0F1C;
            --mt-surface-2: #11172A;
            --mt-ink: #F5F7FC;
            --mt-muted: #93A0BC;
            --mt-border: rgba(255, 255, 255, 0.09);
            --mt-border-hi: rgba(255, 255, 255, 0.22);
            --mt-accent: {{ $accentDark }};
            --mt-accent-contrast: {{ $accentContrast }};
            --pb-accent: var(--mt-accent);
            --font-display: 'Space Grotesk', system-ui, sans-serif;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--mt-bg);
            color: var(--mt-ink);
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        img { max-width: 100%; display: block; }
        .mt-wrap { max-width: 1240px; margin: 0 auto; padding: 0 clamp(1.25rem, 3.5vw, 2.75rem); }

        /* Ambient architectural mesh */
        .mt-mesh {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image:
                radial-gradient(ellipse 60% 42% at 50% -10%, color-mix(in srgb, var(--mt-accent) 22%, transparent), transparent 70%),
                radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: auto, 32px 32px;
        }

        /* Header */
        .mt-nav {
            position: sticky; top: 0; z-index: 50;
            background: rgba(5, 7, 14, 0.78);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--mt-border);
        }
        .mt-nav-in {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1.5rem; padding: 0.95rem 0;
        }
        .mt-brand {
            font-family: var(--font-display); font-size: 1.28rem; font-weight: 700;
            letter-spacing: -0.02em; color: #FFFFFF; text-decoration: none;
        }
        .mt-brand small {
            display: block; font-family: var(--font-body); font-size: 0.68rem; font-weight: 500;
            color: var(--mt-muted); margin-top: 1px;
        }
        .mt-links { display: flex; gap: 1.6rem; align-items: center; }
        .mt-links a { font-size: 0.82rem; font-weight: 500; color: var(--mt-muted); text-decoration: none; transition: color .2s ease; }
        .mt-links a:hover { color: #FFFFFF; }

        /* Buttons */
        .mt-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            padding: 0.88rem 1.65rem; border-radius: 12px;
            background: var(--mt-accent); color: var(--mt-accent-contrast);
            border: 1px solid var(--mt-accent);
            font-size: 0.82rem; font-weight: 700; text-decoration: none; cursor: pointer;
            transition: transform .25s ease, filter .25s ease, box-shadow .25s ease;
        }
        .mt-btn:hover { transform: translateY(-2px); filter: brightness(1.08); box-shadow: 0 14px 32px -14px var(--mt-accent); }
        .mt-btn-ghost {
            background: rgba(255,255,255,0.04); color: #FFFFFF; border-color: var(--mt-border-hi);
        }
        .mt-btn-ghost:hover { background: rgba(255,255,255,0.1); box-shadow: none; }

        /* Bento 3D Card Primitive */
        .mt-bento-card {
            position: relative; overflow: hidden;
            background: linear-gradient(160deg, rgba(17, 23, 42, 0.92), rgba(11, 15, 28, 0.96));
            border: 1px solid var(--mt-border);
            border-radius: 22px;
            transform-style: preserve-3d;
            transition: border-color .28s ease, transform .28s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .mt-bento-card::before {
            content: ''; position: absolute; inset: 0; pointer-events: none; opacity: 0;
            background: radial-gradient(420px circle at var(--gx, 50%) var(--gy, 50%), color-mix(in srgb, var(--mt-accent) 20%, transparent), transparent 65%);
            transition: opacity .3s ease;
        }
        .mt-bento-card:hover { border-color: color-mix(in srgb, var(--mt-accent) 48%, var(--mt-border)); }
        .mt-bento-card:hover::before { opacity: 1; }

        /* 1. HERO — Dimensional Bento Stage */
        .mt-hero {
            position: relative; z-index: 2;
            padding: clamp(3rem, 6vw, 5.2rem) 0 clamp(4rem, 7vw, 6.2rem);
        }
        .mt-hero-grid {
            display: grid; grid-template-columns: 1.05fr 0.95fr;
            gap: clamp(2rem, 5vw, 4rem); align-items: center;
        }
        .mt-pill {
            display: inline-flex; align-items: center; gap: 0.55rem;
            padding: 0.4rem 0.92rem; border-radius: 999px;
            background: rgba(255,255,255,0.05); border: 1px solid var(--mt-border);
            font-size: 0.74rem; font-weight: 600; color: var(--mt-accent); margin-bottom: 1.35rem;
        }
        .mt-hero h1 {
            font-family: var(--font-display); font-weight: 700;
            font-size: clamp(2.65rem, 5.4vw, 4.75rem);
            line-height: 1.02; letter-spacing: -0.035em;
            margin: 0 0 1.3rem; color: #FFFFFF;
        }
        .mt-mask { display: block; overflow: hidden; padding-bottom: 0.06em; }
        .mt-mask-in { display: block; will-change: transform, opacity; }
        .mt-hero-sub { font-size: 1.03rem; line-height: 1.76; color: var(--mt-muted); max-width: 540px; margin: 0 0 2rem; }
        .mt-hero-actions { display: flex; gap: 0.85rem; flex-wrap: wrap; }

        .mt-hero-bento {
            display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
        }
        .mt-hero-visual {
            grid-column: 1 / -1; aspect-ratio: 16 / 10; position: relative;
        }
        .mt-hero-visual img {
            width: 100%; height: 114%; object-fit: cover;
            transform: translateY(-7%) scale(1.06);
            will-change: transform;
        }
        .mt-hero-visual-scrim {
            position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(180deg, transparent 40%, rgba(5,7,14,0.86) 100%);
        }
        .mt-hero-visual-cap {
            position: absolute; left: 18px; right: 18px; bottom: 16px; z-index: 2;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
            font-size: 0.78rem; font-weight: 600; color: rgba(245,247,252,0.88);
        }
        .mt-hero-kpi { padding: 1.3rem 1.45rem; }
        .mt-hero-kpi strong {
            display: block; font-family: var(--font-display); font-size: 1.85rem; font-weight: 700;
            color: var(--mt-accent); line-height: 1.05;
        }
        .mt-hero-kpi span { display: block; font-size: 0.78rem; color: var(--mt-muted); margin-top: 0.3rem; line-height: 1.45; }

        /* Sections */
        .mt-sec {
            position: relative; z-index: 2;
            padding: clamp(4.2rem, 7.5vw, 6.6rem) 0;
            border-top: 1px solid var(--mt-border);
        }
        .mt-sec-head {
            display: grid; grid-template-columns: 0.45fr 0.55fr;
            gap: clamp(1.5rem, 4vw, 3.5rem); align-items: end;
            margin-bottom: clamp(2.4rem, 4.5vw, 3.6rem);
        }
        .mt-sec h2 {
            font-family: var(--font-display); font-weight: 700;
            font-size: clamp(2rem, 3.8vw, 3.25rem); line-height: 1.06; letter-spacing: -0.03em;
            margin: 0; color: #FFFFFF;
        }
        .mt-lead { margin: 0; font-size: 0.98rem; line-height: 1.75; color: var(--mt-muted); max-width: 580px; }

        /* 2. DOR — Asymmetric 3D Bento Grid */
        .mt-bento-pain {
            display: grid; grid-template-columns: repeat(12, 1fr); gap: 1.2rem;
        }
        .mt-pain-cell { padding: clamp(1.7rem, 3vw, 2.3rem); grid-column: span 6; }
        .mt-pain-cell:first-child { grid-column: span 12; display: grid; grid-template-columns: 0.45fr 0.55fr; gap: 1.5rem; align-items: center; }
        .mt-pain-cell h3 { font-family: var(--font-display); font-size: clamp(1.35rem, 2.1vw, 1.75rem); font-weight: 600; margin: 0 0 0.55rem; color: #FFFFFF; line-height: 1.2; }
        .mt-pain-cell p { margin: 0; font-size: 0.94rem; line-height: 1.72; color: var(--mt-muted); }

        /* 3. INFLUENCIAR A DOR — Split Glass Board */
        .mt-split-board {
            position: relative;
            display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;
        }
        .mt-split-col { padding: clamp(1.9rem, 3.5vw, 2.6rem); }
        .mt-split-col.is-good { border-color: color-mix(in srgb, var(--mt-accent) 45%, var(--mt-border)); }
        .mt-split-tag {
            font-size: 0.78rem; font-weight: 700; display: block;
            padding-bottom: 0.85rem; margin-bottom: 1.35rem;
            border-bottom: 1px solid var(--mt-border);
        }
        .mt-split-col.is-bad .mt-split-tag { color: #F2A2A2; }
        .mt-split-col.is-good .mt-split-tag { color: var(--mt-accent); }
        .mt-split-col ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.95rem; }
        .mt-split-col li { display: grid; grid-template-columns: 20px 1fr; gap: 0.75rem; font-size: 0.94rem; line-height: 1.66; color: rgba(245,247,252,0.88); }
        .mt-bridge {
            margin-top: 1.6rem; padding: 1.5rem 2rem; border-radius: 18px;
            background: rgba(255,255,255,0.03); border: 1px solid var(--mt-border);
            border-left: 3px solid var(--mt-accent);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
            font-size: 1.05rem; font-weight: 500; color: #FFFFFF;
        }

        /* 4. SOLUÇÃO — Interactive Morph Tabs + Bento Stage + SVG Process */
        .mt-sol-grid {
            display: grid; grid-template-columns: 0.44fr 0.56fr; gap: 1.5rem; align-items: start;
        }
        .mt-tab-list { display: grid; gap: 0.75rem; }
        .mt-tab-btn {
            width: 100%; text-align: left; padding: 1.35rem 1.45rem; border-radius: 16px;
            background: rgba(255,255,255,0.025); border: 1px solid var(--mt-border);
            color: var(--mt-ink); cursor: pointer;
            transition: background .25s ease, border-color .25s ease, transform .25s ease;
        }
        .mt-tab-btn:hover { background: rgba(255,255,255,0.05); transform: translateX(4px); }
        .mt-tab-btn.is-active {
            background: color-mix(in srgb, var(--mt-accent) 14%, var(--mt-surface));
            border-color: var(--mt-accent);
        }
        .mt-tab-btn strong { display: block; font-family: var(--font-display); font-size: 1.18rem; font-weight: 600; color: #FFFFFF; margin-bottom: 0.3rem; }
        .mt-tab-btn p { margin: 0; font-size: 0.85rem; line-height: 1.58; color: var(--mt-muted); }

        .mt-sol-stage { position: sticky; top: 96px; }
        .mt-sol-media { aspect-ratio: 16 / 9; overflow: hidden; background: #020307; position: relative; }
        .mt-sol-media img { width: 100%; height: 100%; object-fit: cover; opacity: 0.72; transition: transform .6s cubic-bezier(0.22, 1, 0.36, 1); }
        .mt-sol-body { padding: 1.85rem 2rem 2.1rem; }
        .mt-sol-body h3 { font-family: var(--font-display); font-size: 1.75rem; font-weight: 700; margin: 0 0 0.7rem; color: #FFFFFF; }
        .mt-sol-body p { margin: 0 0 1.45rem; font-size: 0.96rem; line-height: 1.74; color: var(--mt-muted); }

        .mt-process { margin-top: clamp(3rem, 5vw, 4.4rem); }
        .mt-process-svg { width: 100%; height: 18px; display: block; margin-bottom: 1.35rem; }
        .mt-process-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        .mt-process-card { padding: 1.6rem; }
        .mt-process-card h4 { font-family: var(--font-display); font-size: 1.22rem; font-weight: 600; margin: 0 0 0.45rem; color: #FFFFFF; }
        .mt-process-card p { margin: 0; font-size: 0.9rem; line-height: 1.68; color: var(--mt-muted); }

        /* 5. AUTORIDADE */
        .mt-about-grid { display: grid; grid-template-columns: 0.88fr 1.12fr; gap: clamp(2rem, 5vw, 4.5rem); align-items: center; }
        .mt-about-media { border-radius: 22px; overflow: hidden; aspect-ratio: 4 / 4.4; border: 1px solid var(--mt-border); }
        .mt-about-media img { width: 100%; height: 114%; object-fit: cover; transform: translateY(-7%) scale(1.06); will-change: transform; }
        .mt-diff-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin: 1.65rem 0; }
        .mt-diff-card { padding: 1.15rem 1.25rem; border-radius: 14px; background: rgba(255,255,255,0.03); border: 1px solid var(--mt-border); }
        .mt-diff-card strong { display: block; font-size: 0.9rem; color: #FFFFFF; margin-bottom: 0.25rem; }
        .mt-diff-card span { font-size: 0.84rem; color: var(--mt-muted); line-height: 1.56; }
        .mt-compliance { padding: 1.05rem 1.3rem; border-radius: 12px; border-left: 3px solid var(--mt-accent); background: rgba(255,255,255,0.035); font-size: 0.84rem; color: var(--mt-muted); line-height: 1.66; }

        /* Grids 3 */
        .mt-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.35rem; }
        .mt-card-pad { padding: 1.8rem; display: flex; flex-direction: column; justify-content: space-between; gap: 1.15rem; }
        .mt-media-box { aspect-ratio: 16 / 10; overflow: hidden; background: #020307; }
        .mt-media-box img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(0.22, 1, 0.36, 1); }
        .mt-bento-card:hover .mt-media-box img { transform: scale(1.06); }
        .mt-media-cap { padding: 1.35rem 1.5rem 1.6rem; }
        .mt-media-cap small { font-size: 0.72rem; font-weight: 700; color: var(--mt-accent); }
        .mt-media-cap strong { display: block; font-family: var(--font-display); font-size: 1.26rem; font-weight: 600; margin: 0.3rem 0 0.4rem; color: #FFFFFF; }
        .mt-quote p { margin: 0; font-size: 1.02rem; line-height: 1.68; color: rgba(245,247,252,0.9); }
        .mt-quote footer { font-size: 0.76rem; font-weight: 600; color: var(--mt-accent); border-top: 1px solid var(--mt-border); padding-top: 0.85rem; }
        .mt-capture {
            margin-top: 1.8rem; padding: 2rem 2.3rem;
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .mt-capture h3 { font-family: var(--font-display); font-size: 1.65rem; font-weight: 700; margin: 0 0 0.35rem; color: #FFFFFF; }
        .mt-capture p { margin: 0; color: var(--mt-muted); font-size: 0.92rem; max-width: 580px; }

        /* FAQ */
        .mt-faq { display: grid; gap: 0.85rem; }
        .mt-faq details { background: var(--mt-surface); border: 1px solid var(--mt-border); border-radius: 14px; padding: 1.25rem 1.5rem; }
        .mt-faq summary { font-family: var(--font-display); font-size: 1.15rem; font-weight: 600; color: #FFFFFF; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .mt-faq summary::-webkit-details-marker { display: none; }
        .mt-faq summary::after { content: '+'; color: var(--mt-accent); font-size: 1.25rem; }
        .mt-faq details[open] summary::after { content: '—'; }
        .mt-faq p { margin: 0.85rem 0 0; color: var(--mt-muted); font-size: 0.93rem; line-height: 1.72; max-width: 780px; }

        /* Briefing / CTA / Footer */
        .mt-briefing-grid { display: grid; grid-template-columns: 0.92fr 1.08fr; gap: 3rem; align-items: start; }
        .mt-form { display: grid; gap: 1rem; padding: 2rem; }
        .mt-form input { width: 100%; padding: 0.9rem 1rem; border: 1px solid var(--mt-border); border-radius: 10px; background: rgba(5,7,14,0.8); color: #FFFFFF; font-family: var(--font-body); font-size: 0.92rem; }
        .mt-cta-box {
            padding: clamp(2.6rem, 5vw, 4.2rem);
            display: flex; justify-content: space-between; align-items: flex-end; gap: 2rem; flex-wrap: wrap;
        }
        .mt-cta-box h2 { max-width: 680px; margin-bottom: 0.85rem; }

        .mt-footer { position: relative; z-index: 2; background: #03040A; color: var(--mt-muted); padding: 3.4rem 0 2.5rem; border-top: 1px solid var(--mt-border); }
        .mt-footer-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--mt-border); }
        .mt-footer strong { display: block; font-family: var(--font-display); font-size: 1.22rem; font-weight: 700; color: #FFFFFF; margin-bottom: 0.45rem; }
        .mt-footer span { font-size: 0.86rem; line-height: 1.66; display: block; }
        .mt-footer-legal { padding-top: 1.35rem; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; font-size: 0.76rem; color: rgba(147,160,188,0.62); }

        @media (max-width: 960px) {
            .mt-links { display: none; }
            .mt-hero-grid, .mt-sec-head, .mt-split-board, .mt-sol-grid,
            .mt-process-grid, .mt-about-grid, .mt-grid-3, .mt-briefing-grid, .mt-footer-grid { grid-template-columns: 1fr; }
            .mt-pain-cell, .mt-pain-cell:first-child { grid-column: span 12; display: block; }
            .mt-sol-stage { position: relative; top: auto; }
            .mt-diff-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-motionsites" data-style-label="ESTILO MOTIONSITES 3D BENTO" data-flagship="5k">
    <a class="pb-skip-link" href="#conteudo-principal">Ir para o conteúdo principal</a>
    <div class="mt-mesh" aria-hidden="true"></div>

    <!-- AI-SECTION:header:start -->
    <header class="mt-nav">
        <div class="mt-wrap mt-nav-in">
            <a href="#inicio" class="mt-brand">
                {{ $brand }}
                <small>{{ $councilBadge ?: $pbSector['label'] }}</small>
            </a>
            <nav class="mt-links" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>
    <!-- AI-SECTION:header:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="mt-hero" data-section-type="hero" data-section-order="1">
            <div class="mt-wrap mt-hero-grid">
                <div>
                    <span class="mt-pill">{{ $pbSector['label'] }}@if($councilBadge) · {{ $councilBadge }}@endif</span>
                    <h1>
                        <span class="mt-mask"><span class="mt-mask-in">{{ $ctx['hero_title'] }}</span></span>
                    </h1>
                    <p class="mt-hero-sub mt-hero-fade">{{ $ctx['hero_subtitle'] }}</p>
                    <div class="mt-hero-actions mt-hero-fade">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_principal'] }} →</a>
                        <a href="#servicos" class="mt-btn mt-btn-ghost">{{ $pbSector['cta_secundario'] ?? 'Ver especialidades' }}</a>
                    </div>
                </div>

                <div class="mt-hero-bento">
                    <div class="mt-bento-card mt-hero-visual mt-tilt" id="mtHeroVisual">
                        @if($heroImg)
                            <img src="{{ $heroImg }}" alt="{{ $brand }}" id="mtHeroImg">
                        @endif
                        <div class="mt-hero-visual-scrim"></div>
                        <div class="mt-hero-visual-cap">
                            <span>{{ $brand }}</span>
                            <span>{{ $councilBadge ?: $pbSector['label'] }}</span>
                        </div>
                    </div>
                    @foreach(array_slice($highlights, 0, 2) as $hl)
                        <div class="mt-bento-card mt-hero-kpi mt-tilt mt-hero-fade">
                            <strong>{{ $hl['value'] }}</strong>
                            <span>{{ $hl['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'dor')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="dor" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-bento-pain">
                            @foreach($sec['items'] as $pain)
                                <article class="mt-bento-card mt-pain-cell mt-tilt mt-reveal">
                                    <h3>{{ $pain['titulo'] ?? ($pain['title'] ?? '') }}</h3>
                                    <p>{{ $pain['texto'] ?? ($pain['text'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'influenciar_dor')
                @php
                    $inf = is_array($sec['items'] ?? null) ? $sec['items'] : [];
                    $sem = is_array($inf['sem_especialista'] ?? null) ? $inf['sem_especialista'] : [];
                    $com = is_array($inf['com_especialista'] ?? null) ? $inf['com_especialista'] : [];
                @endphp
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="influenciar_dor" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-split-board">
                            <div class="mt-bento-card mt-split-col is-bad mt-reveal">
                                <span class="mt-split-tag">Sem acompanhamento especializado</span>
                                <ul>
                                    @foreach($sem as $row)
                                        <li><span style="color:#F2A2A2;">✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mt-bento-card mt-split-col is-good mt-reveal">
                                <span class="mt-split-tag">Com {{ $brand }}</span>
                                <ul>
                                    @foreach($com as $row)
                                        <li><span style="color:var(--mt-accent);">✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="mt-bridge">
                                <span>{{ $inf['ponte_solucao'] }}</span>
                                <a href="#servicos" class="mt-btn">Conhecer a solução ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                @php $firstService = $sec['items'][0] ?? ['title' => $sec['title'], 'text' => $sec['description']]; @endphp
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-sol-grid">
                            <div class="mt-tab-list" id="mtTabList">
                                @foreach($sec['items'] as $idx => $item)
                                    <button type="button"
                                            class="mt-tab-btn {{ $idx === 0 ? 'is-active' : '' }}"
                                            data-title="{{ $item['title'] }}"
                                            data-text="{{ $item['text'] }}">
                                        <strong>{{ $item['title'] }}</strong>
                                        <p>{{ $item['text'] }}</p>
                                    </button>
                                @endforeach
                            </div>

                            <aside class="mt-bento-card mt-sol-stage mt-tilt" aria-live="polite">
                                <div class="mt-sol-media">
                                    @if($servicesImg)
                                        <img src="{{ $servicesImg }}" alt="{{ $brand }}" id="mtSolImg" loading="lazy">
                                    @endif
                                </div>
                                <div class="mt-sol-body">
                                    <h3 id="mtSolTitle">{{ $firstService['title'] }}</h3>
                                    <p id="mtSolText">{{ $firstService['text'] }}</p>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_principal'] }} →</a>
                                </div>
                            </aside>
                        </div>

                        @if(!empty($sec['extra']['processo']))
                            <div class="mt-process" id="mtProcessWrap">
                                <svg class="mt-process-svg" viewBox="0 0 1200 18" preserveAspectRatio="none" aria-hidden="true">
                                    <line x1="0" y1="9" x2="1200" y2="9" stroke="rgba(255,255,255,0.1)" stroke-width="1.5" />
                                    <line id="mtProcessLine" x1="0" y1="9" x2="1200" y2="9" stroke="{{ $accentDark }}" stroke-width="2.5" />
                                </svg>
                                <div class="mt-process-grid">
                                    @foreach(array_slice($sec['extra']['processo'], 0, 3) as $step)
                                        <div class="mt-bento-card mt-process-card mt-tilt mt-reveal">
                                            <h4>{{ $step['titulo'] ?? ($step['title'] ?? '') }}</h4>
                                            <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'property_showcase')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $item)
                                <figure class="mt-bento-card mt-tilt mt-reveal" style="margin:0;">
                                    <div class="mt-media-box">@if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">@endif</div>
                                    <figcaption class="mt-media-cap">
                                        <small>{{ $item['tag'] ?? 'Destaque' }}</small>
                                        <strong>{{ $item['title'] }}</strong>
                                        <div style="font-size:0.86rem; color:var(--mt-muted); margin-bottom:0.85rem;">{{ $item['meta'] }}</div>
                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="font-size:0.8rem; font-weight:700; color:var(--mt-accent); text-decoration:none;">Solicitar ficha →</a>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="mt-bento-card mt-capture">
                                <div>
                                    <span style="font-size:0.74rem; font-weight:700; color:var(--mt-accent); display:block; margin-bottom:0.35rem;">Captação de Proprietários</span>
                                    <h3>Quer vender ou alugar seu imóvel com segurança?</h3>
                                    <p>Avaliação técnica de mercado, produção fotográfica profissional e assessoria documental completa.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $item)
                                <figure class="mt-bento-card mt-tilt mt-reveal" style="margin:0;">
                                    <div class="mt-media-box">@if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">@endif</div>
                                    <figcaption class="mt-media-cap"><small>{{ $item['meta'] }}</small><strong>{{ $item['title'] }}</strong></figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'insurances_convenios')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $item)
                                <article class="mt-bento-card mt-card-pad mt-tilt mt-reveal">
                                    <h3 style="font-family:var(--font-display); font-size:1.3rem; font-weight:600; margin:0; color:#FFFFFF;">{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p style="margin:0; font-size:0.92rem; line-height:1.7; color:var(--mt-muted);">{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap mt-about-grid">
                        <div class="mt-about-media" id="mtAboutMedia">
                            @if($aboutImg)<img src="{{ $aboutImg }}" alt="{{ $brand }}" id="mtAboutImg" loading="lazy">@endif
                        </div>
                        <div>
                            <h2 style="margin-bottom:1rem;">{{ $ctx['sobre_titulo'] }}</h2>
                            <p class="mt-lead" style="margin-bottom:0.95rem;">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])<p style="font-size:0.94rem; line-height:1.74; color:var(--mt-muted); margin:0;">{{ $ctx['sobre_texto_2'] }}</p>@endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="mt-diff-grid">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div class="mt-diff-card">
                                            <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="mt-compliance">
                                    <strong style="color:#FFFFFF;">Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }}@if($councilBadge) · {{ $councilBadge }}.@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $eth)
                                <article class="mt-bento-card mt-card-pad mt-tilt mt-reveal">
                                    <h3 style="font-family:var(--font-display); font-size:1.3rem; font-weight:600; margin:0; color:#FFFFFF;">{{ $eth['title'] }}</h3>
                                    <p style="margin:0; font-size:0.92rem; line-height:1.7; color:var(--mt-muted);">{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="mt-bento-card mt-card-pad mt-quote mt-tilt mt-reveal" style="margin:0;">
                                    <p>“{{ $quote['text'] }}”</p>
                                    <footer>★★★★★ · {{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-faq">
                            @foreach($sec['items'] as $idx => $qa)
                                <details {{ $idx === 0 ? 'open' : '' }}>
                                    <summary>{{ is_array($qa) ? ($qa[0] ?? '') : '' }}</summary>
                                    <p>{{ is_array($qa) ? ($qa[1] ?? '') : '' }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'briefing_form')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap mt-briefing-grid">
                        <div>
                            <span style="font-size:0.78rem; font-weight:700; color:var(--mt-accent); display:block; margin-bottom:0.5rem;">Formulário de Briefing</span>
                            <h2 style="margin-bottom:0.85rem;">{{ $sec['title'] }}</h2>
                            <p class="mt-lead">{{ $sec['description'] }}</p>
                            <p style="margin-top:1.4rem; font-size:0.92rem; color:#FFFFFF;"><strong>{{ $address }}</strong><br><span style="color:var(--mt-muted);">{{ $phone }} · {{ $email }}</span></p>
                        </div>
                        <form class="mt-bento-card mt-form" onsubmit="return window.__pbSubmitBriefing ? window.__pbSubmitBriefing(event, this, '{{ $waLink }}') : (event.preventDefault(), window.open('{{ $waLink }}', '_blank', 'noopener'));">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e bairro/cidade" aria-label="Metragem e localização">
                            <button type="submit" class="mt-btn" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-bento-card mt-cta-box">
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="mt-lead">{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                            </div>
                            <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_final'] }} →</a>
                                <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn mt-btn-ghost">Abrir no Mapa</a>
                            </div>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-bento-card mt-cta-box">
                            <div>
                                <h2>{{ $pbSector['cta_final'] }}</h2>
                                <p class="mt-lead">{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                            </div>
                            <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_principal'] }} →</a>
                                @if(preg_replace('/\D+/', '', (string) $phone) !== '')
                                    <a href="tel:{{ preg_replace('/\D+/', '', (string) $phone) }}" class="mt-btn mt-btn-ghost">{{ $phone }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- AI-SECTION:{{ $sec['id'] }}:end -->
        @endforeach
    </main>

    <!-- AI-SECTION:footer:start -->
    <footer class="mt-footer" data-section-type="footer">
        <div class="mt-wrap">
            <div class="mt-footer-grid">
                <div><strong>{{ $brand }}</strong><span>{{ $address }}</span></div>
                <div><strong>Atendimento</strong><span>{{ $phone }}<br>{{ $email }}</span></div>
                <div><strong>Registro Profissional</strong><span>{{ $councilBadge ?: $pbSector['council']['label'] }}</span></div>
            </div>
            <div class="mt-footer-legal">
                <span>{{ $pbSector['compliance'] ?: ($brand.' · Todos os direitos reservados.') }}</span>
                <span>© {{ date('Y') }} {{ $brand }}</span>
            </div>
        </div>
    </footer>
    <!-- AI-SECTION:footer:end -->

    @include('gerador-template.partials.playbook-intrinsic', ['waLink' => $waLink, 'brand' => $brand])

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            // Interactive Services Morph Tabs
            const tabBtns = document.querySelectorAll('#mtTabList .mt-tab-btn');
            const solTitle = document.getElementById('mtSolTitle');
            const solText = document.getElementById('mtSolText');
            const solImg = document.getElementById('mtSolImg');
            tabBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    tabBtns.forEach(b => b.classList.remove('is-active'));
                    btn.classList.add('is-active');
                    if (solTitle) solTitle.textContent = btn.dataset.title || '';
                    if (solText) solText.textContent = btn.dataset.text || '';
                    if (solImg) {
                        solImg.style.transform = 'scale(1.06)';
                        setTimeout(() => { solImg.style.transform = 'scale(1)'; }, 220);
                    }
                });
            });

            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) return;

            // Real 3D Tilt + Cursor Spotlight on Bento Cards (Desktop fine pointer only)
            if (window.matchMedia('(min-width: 960px) and (pointer: fine)').matches) {
                document.querySelectorAll('.mt-tilt').forEach((card) => {
                    card.addEventListener('pointermove', (e) => {
                        const r = card.getBoundingClientRect();
                        const x = (e.clientX - r.left) / r.width;
                        const y = (e.clientY - r.top) / r.height;
                        card.style.setProperty('--gx', (x * 100).toFixed(1) + '%');
                        card.style.setProperty('--gy', (y * 100).toFixed(1) + '%');
                        const rx = (0.5 - y) * 6;
                        const ry = (x - 0.5) * 6;
                        card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
                    });
                    card.addEventListener('pointerleave', () => {
                        card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg)';
                    });
                });
            }

            const initGsap = () => {
                if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
                gsap.registerPlugin(ScrollTrigger);

                gsap.context(() => {
                    gsap.timeline({ defaults: { ease: 'power3.out' } })
                        .from('.mt-mask-in', { yPercent: 106, duration: 0.9 })
                        .from('.mt-hero-fade', { y: 20, opacity: 0, duration: 0.7, stagger: 0.1 }, '-=0.5')
                        .from('#mtHeroVisual', { clipPath: 'inset(10% 0% 0% 0%)', opacity: 0, duration: 0.9 }, '-=0.65');

                    const mm = gsap.matchMedia();
                    mm.add('(min-width: 960px)', () => {
                        const heroImg = document.getElementById('mtHeroImg');
                        if (heroImg) {
                            gsap.to(heroImg, {
                                yPercent: 10, scale: 1.0, ease: 'none',
                                scrollTrigger: { trigger: '#inicio', start: 'top top', end: 'bottom top', scrub: true },
                            });
                        }

                        const aboutImg = document.getElementById('mtAboutImg');
                        if (aboutImg) {
                            gsap.to(aboutImg, {
                                yPercent: 10, scale: 1.0, ease: 'none',
                                scrollTrigger: { trigger: '#mtAboutMedia', start: 'top bottom', end: 'bottom top', scrub: true },
                            });
                        }
                    });

                    const procLine = document.getElementById('mtProcessLine');
                    if (procLine && typeof procLine.getTotalLength === 'function') {
                        const len = procLine.getTotalLength();
                        gsap.set(procLine, { strokeDasharray: len, strokeDashoffset: len });
                        gsap.to(procLine, {
                            strokeDashoffset: 0, ease: 'none',
                            scrollTrigger: { trigger: '#mtProcessWrap', start: 'top 82%', end: 'bottom 68%', scrub: 0.6 },
                        });
                    }

                    const aboutMedia = document.getElementById('mtAboutMedia');
                    if (aboutMedia) {
                        gsap.from(aboutMedia, {
                            clipPath: 'inset(12% 0% 0% 0%)', opacity: 0, duration: 0.9, ease: 'power3.out',
                            scrollTrigger: { trigger: aboutMedia, start: 'top 82%', once: true },
                        });
                    }

                    gsap.utils.toArray('.mt-reveal').forEach((card, i) => {
                        gsap.from(card, {
                            y: 22, opacity: 0, duration: 0.68, delay: (i % 3) * 0.06, ease: 'power2.out',
                            scrollTrigger: { trigger: card, start: 'top 86%', once: true },
                        });
                    });
                });
            };

            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                initGsap();
            } else {
                window.addEventListener('load', initGsap, { once: true });
            }
        });
    </script>
</body>
</html>
