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
    $heroVideo = $ctx['hero_video_url'];
    $heroFrames = is_array($ctx['hero_frames'] ?? null) ? array_values($ctx['hero_frames']) : [];

    $scrubScenes = array_values(array_unique(array_filter(array_merge(
        [$heroImg, $aboutImg, $servicesImg],
        is_array($ctx['gallery_images'] ?? null) ? array_slice($ctx['gallery_images'], 0, 2) : []
    ))));
    if (count($scrubScenes) < 2 && $heroImg) {
        $scrubScenes = [$heroImg, $heroImg];
    }

    $accentLight = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#B83B3B', false);
    $accentDark = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#F28B82', true);
    $accentLightContrast = \App\Services\TemplateGeneratorService::contrastColor($accentLight);
    $accentDarkContrast = \App\Services\TemplateGeneratorService::contrastColor($accentDark);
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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --ms-dark: #0B080E;
            --ms-dark-2: #140F1A;
            --ms-ivory: #F8F4EC;
            --ms-sand: #EFE9DF;
            --ms-white: #FFFFFF;
            --ms-ink: #141118;
            --ms-muted: #565060;
            --ms-muted-dark: rgba(248, 244, 236, 0.72);
            --ms-rule: rgba(20, 17, 24, 0.12);
            --ms-rule-dark: rgba(248, 244, 236, 0.14);
            --ms-accent-light: {{ $accentLight }};
            --ms-accent-light-contrast: {{ $accentLightContrast }};
            --ms-accent-dark: {{ $accentDark }};
            --ms-accent-dark-contrast: {{ $accentDarkContrast }};
            --pb-accent: var(--ms-accent-light);
            --font-display: 'Fraunces', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            font-family: var(--font-body);
            background: var(--ms-dark);
            color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        img { max-width: 100%; display: block; }
        .ms-wrap { max-width: 1220px; margin: 0 auto; padding: 0 clamp(1.25rem, 3.5vw, 2.75rem); }

        /* Fixed Mouse-Scrub Interactive Backdrop */
        .ms-backdrop { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; background: var(--ms-dark); }
        .ms-bg-media, .ms-bg-scene {
            position: absolute; inset: -4%; width: 108%; height: 108%;
            object-fit: cover; background-size: cover; background-position: center;
            filter: brightness(0.46) contrast(1.08) saturate(0.95);
            will-change: transform, opacity;
        }
        .ms-bg-scene { opacity: 0; transition: opacity .5s ease; }
        .ms-bg-scene.is-active { opacity: 1; }
        .ms-light-beam {
            position: absolute; inset: 0; pointer-events: none;
            background: radial-gradient(640px circle at var(--mx, 50%) var(--my, 40%), color-mix(in srgb, var(--ms-accent-dark) 26%, transparent), transparent 65%);
        }
        .ms-backdrop-scrim {
            position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(11,8,14,0.62) 0%, rgba(11,8,14,0.34) 45%, rgba(11,8,14,0.92) 100%);
        }

        /* Header */
        .ms-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 50;
            padding: 1rem clamp(1.25rem, 3.5vw, 2.75rem);
            display: flex; align-items: center; justify-content: space-between; gap: 1.25rem;
            background: rgba(11, 8, 14, 0.56);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            transition: background .25s ease;
        }
        .ms-nav.is-solid { background: rgba(11, 8, 14, 0.92); }
        .ms-brand {
            font-family: var(--font-display); font-size: 1.38rem; font-weight: 600;
            color: #FFFFFF; text-decoration: none; letter-spacing: -0.01em;
        }
        .ms-brand small {
            display: block; font-family: var(--font-body); font-size: 0.66rem; font-weight: 500;
            color: rgba(248, 244, 236, 0.65); margin-top: 1px;
        }
        .ms-links { display: flex; gap: 1.65rem; align-items: center; }
        .ms-links a {
            font-size: 0.8rem; font-weight: 500; color: rgba(248, 244, 236, 0.76);
            text-decoration: none; transition: color .2s ease;
        }
        .ms-links a:hover { color: #FFFFFF; }

        /* Buttons */
        .ms-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            padding: 0.9rem 1.7rem; border-radius: 999px;
            background: var(--ms-accent-dark); color: var(--ms-accent-dark-contrast);
            border: 1px solid var(--ms-accent-dark);
            font-size: 0.82rem; font-weight: 600; text-decoration: none; cursor: pointer;
            transition: transform .25s ease, filter .25s ease, background .25s ease, color .25s ease;
        }
        .ms-btn:hover { transform: translateY(-2px); filter: brightness(1.07); }
        .ms-btn-outline-light {
            background: rgba(255,255,255,0.06); color: #FFFFFF;
            border-color: rgba(255,255,255,0.28); backdrop-filter: blur(8px);
        }
        .ms-btn-outline-light:hover { background: #FFFFFF; color: var(--ms-ink); border-color: #FFFFFF; }
        .ms-btn-dark {
            background: var(--ms-ink); color: #FFFFFF; border-color: var(--ms-ink);
        }
        .ms-btn-dark:hover { background: var(--ms-accent-light); border-color: var(--ms-accent-light); color: var(--ms-accent-light-contrast); }

        /* 1. HERO (Transparent over interactive backdrop) */
        .ms-hero {
            position: relative; z-index: 2;
            min-height: 100vh; display: flex; align-items: flex-end;
            padding: 8.5rem 0 clamp(3.5rem, 6vw, 5.2rem);
        }
        .ms-hero-grid {
            display: grid; grid-template-columns: 1.25fr 0.75fr;
            gap: clamp(2rem, 5vw, 4rem); align-items: end;
        }
        .ms-hero-tag {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.42rem 0.95rem; border-radius: 999px;
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
            font-size: 0.74rem; font-weight: 600; color: #FFFFFF; margin-bottom: 1.4rem;
        }
        .ms-hero h1 {
            font-family: var(--font-display); font-weight: 500;
            font-size: clamp(2.85rem, 6.2vw, 5.4rem);
            line-height: 0.98; letter-spacing: -0.025em;
            margin: 0 0 1.4rem; color: #FFFFFF;
        }
        .ms-mask { display: block; overflow: hidden; padding-bottom: 0.06em; }
        .ms-mask-in { display: block; will-change: transform, opacity; }
        .ms-hero-sub {
            font-size: clamp(1rem, 1.25vw, 1.12rem); line-height: 1.76;
            color: rgba(248, 244, 236, 0.82); max-width: 580px; margin: 0 0 2.1rem;
        }
        .ms-hero-actions { display: flex; gap: 0.85rem; flex-wrap: wrap; }
        .ms-hero-panel {
            background: rgba(11, 8, 14, 0.62); backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 20px;
            padding: 1.6rem 1.8rem;
            display: grid; gap: 1.15rem;
        }
        .ms-hero-metric { padding-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .ms-hero-metric:last-child { padding-bottom: 0; border-bottom: none; }
        .ms-hero-metric strong {
            display: block; font-family: var(--font-display); font-size: 1.75rem; font-weight: 600;
            color: var(--ms-accent-dark); line-height: 1.1;
        }
        .ms-hero-metric span { display: block; font-size: 0.82rem; color: rgba(248, 244, 236, 0.76); margin-top: 0.25rem; }

        /* Fully Opaque Narrative Arc Bands (Zero bleed-through) */
        .ms-band {
            position: relative; z-index: 3;
            padding: clamp(4.5rem, 8vw, 7rem) 0;
        }
        .ms-band-ivory { background: var(--ms-ivory); color: var(--ms-ink); }
        .ms-band-dark { background: var(--ms-dark); color: #F8F4EC; }
        .ms-band-white { background: var(--ms-white); color: var(--ms-ink); }
        .ms-band-sand { background: var(--ms-sand); color: var(--ms-ink); }

        .ms-band h2 {
            font-family: var(--font-display); font-weight: 500;
            font-size: clamp(2.15rem, 4.2vw, 3.6rem); line-height: 1.04; letter-spacing: -0.02em;
            margin: 0 0 0.9rem;
        }
        .ms-lead { margin: 0; font-size: 1rem; line-height: 1.76; max-width: 600px; }
        .ms-band-ivory .ms-lead, .ms-band-white .ms-lead, .ms-band-sand .ms-lead { color: var(--ms-muted); }
        .ms-band-dark .ms-lead { color: var(--ms-muted-dark); }
        .ms-head-split {
            display: grid; grid-template-columns: 0.45fr 0.55fr;
            gap: clamp(1.5rem, 4vw, 3.5rem); align-items: end;
            margin-bottom: clamp(2.5rem, 4.5vw, 3.8rem);
        }

        /* 2. DOR — Asymmetric Ruled Dossier (No generic cards) */
        .ms-pain-layout { display: grid; grid-template-columns: 0.42fr 0.58fr; gap: clamp(2rem, 5vw, 4.5rem); align-items: start; }
        .ms-pain-sticky { position: sticky; top: 100px; }
        .ms-pain-list { border-top: 1px solid var(--ms-rule); }
        .ms-pain-row {
            padding: clamp(1.75rem, 3vw, 2.4rem) 0;
            border-bottom: 1px solid var(--ms-rule);
        }
        .ms-pain-row h3 { font-family: var(--font-display); font-size: clamp(1.45rem, 2.2vw, 1.9rem); font-weight: 500; margin: 0 0 0.55rem; line-height: 1.18; }
        .ms-pain-row p { margin: 0; font-size: 0.95rem; line-height: 1.74; color: var(--ms-muted); }

        /* 3. INFLUENCIAR A DOR — High-Contrast Dark Split */
        .ms-contrast-grid {
            position: relative;
            display: grid; grid-template-columns: 1fr 1fr;
            border-top: 1px solid var(--ms-rule-dark);
            border-bottom: 1px solid var(--ms-rule-dark);
        }
        .ms-contrast-spine {
            position: absolute; left: 50%; top: 0; bottom: 0; width: 1px;
            background: var(--ms-accent-dark); transform-origin: top center;
        }
        .ms-contrast-col { padding: clamp(2rem, 4vw, 3rem) clamp(1.4rem, 3vw, 2.6rem); }
        .ms-contrast-col.is-good { background: rgba(255,255,255,0.035); }
        .ms-contrast-label {
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.04em;
            padding-bottom: 0.85rem; margin-bottom: 1.4rem;
            border-bottom: 1px solid var(--ms-rule-dark); display: block;
        }
        .ms-contrast-col.is-bad .ms-contrast-label { color: #F2A2A2; }
        .ms-contrast-col.is-good .ms-contrast-label { color: var(--ms-accent-dark); }
        .ms-contrast-col ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 1rem; }
        .ms-contrast-col li { display: grid; grid-template-columns: 20px 1fr; gap: 0.75rem; font-size: 0.95rem; line-height: 1.66; color: rgba(248, 244, 236, 0.88); }
        .ms-bridge-dark {
            margin-top: 2.2rem; padding: 1.5rem 2rem; border-radius: 14px;
            background: rgba(255,255,255,0.04); border-left: 3px solid var(--ms-accent-dark);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
            font-family: var(--font-display); font-style: italic; font-size: 1.35rem; color: #FFFFFF;
        }

        /* 4. SOLUÇÃO — Interactive Full-Width Index + SVG Process */
        .ms-services { border-top: 1px solid var(--ms-rule); }
        .ms-service-item {
            display: grid; grid-template-columns: 1fr 1.35fr auto;
            gap: 1.75rem; align-items: baseline;
            padding: clamp(1.6rem, 2.8vw, 2.2rem) 1rem;
            border-bottom: 1px solid var(--ms-rule);
            transition: background .28s ease;
        }
        .ms-service-item:hover { background: var(--ms-ivory); }
        .ms-service-item h3 {
            font-family: var(--font-display); font-size: clamp(1.45rem, 2.2vw, 1.85rem);
            font-weight: 500; margin: 0; line-height: 1.18;
            transition: transform .25s ease, color .25s ease;
        }
        .ms-service-item:hover h3 { transform: translateX(6px); color: var(--ms-accent-light); }
        .ms-service-item p { margin: 0; font-size: 0.94rem; line-height: 1.7; color: var(--ms-muted); }
        .ms-service-cta { font-size: 0.8rem; font-weight: 700; color: var(--ms-accent-light); text-decoration: none; white-space: nowrap; }

        .ms-process { margin-top: clamp(3rem, 5vw, 4.2rem); }
        .ms-process-svg { width: 100%; height: 18px; display: block; margin-bottom: 1.3rem; }
        .ms-process-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .ms-process-step h4 { font-family: var(--font-display); font-size: 1.4rem; font-weight: 500; margin: 0 0 0.5rem; }
        .ms-process-step p { margin: 0; font-size: 0.92rem; line-height: 1.7; color: var(--ms-muted); }

        /* 5. AUTORIDADE */
        .ms-about-grid { display: grid; grid-template-columns: 0.88fr 1.12fr; gap: clamp(2rem, 5vw, 4.5rem); align-items: center; }
        .ms-about-media {
            border-radius: 22px; overflow: hidden; aspect-ratio: 4 / 4.6;
            background: var(--ms-dark); position: relative;
        }
        .ms-about-media img { width: 100%; height: 114%; object-fit: cover; transform: translateY(-7%) scale(1.06); will-change: transform; }
        .ms-diff-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.2rem; margin: 1.75rem 0; padding-top: 1.5rem; border-top: 1px solid var(--ms-rule); }
        .ms-diff-item strong { display: block; font-size: 0.92rem; color: var(--ms-ink); margin-bottom: 0.25rem; }
        .ms-diff-item span { font-size: 0.85rem; color: var(--ms-muted); line-height: 1.6; }
        .ms-compliance { padding: 1.05rem 1.3rem; border-left: 3px solid var(--ms-accent-light); background: var(--ms-white); font-size: 0.84rem; color: var(--ms-muted); line-height: 1.66; }

        /* Galleries / Testimonials / Ethics / Convenios */
        .ms-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.6rem; }
        .ms-card {
            margin: 0; background: var(--ms-white); border: 1px solid var(--ms-rule);
            border-radius: 18px; padding: 1.85rem;
            display: flex; flex-direction: column; justify-content: space-between; gap: 1.2rem;
        }
        .ms-media-card { padding: 0; overflow: hidden; }
        .ms-media-card .ms-media-box { aspect-ratio: 4 / 3; overflow: hidden; background: var(--ms-dark); }
        .ms-media-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(0.22, 1, 0.36, 1); }
        .ms-media-card:hover img { transform: scale(1.06); }
        .ms-media-card figcaption { padding: 1.3rem 1.45rem 1.5rem; }
        .ms-media-card small { font-size: 0.72rem; font-weight: 700; color: var(--ms-accent-light); }
        .ms-media-card strong { display: block; font-family: var(--font-display); font-size: 1.38rem; font-weight: 500; margin: 0.3rem 0 0.4rem; }
        .ms-quote p { margin: 0; font-family: var(--font-display); font-style: italic; font-size: 1.25rem; line-height: 1.56; color: var(--ms-ink); }
        .ms-quote footer { font-size: 0.78rem; font-weight: 600; color: var(--ms-muted); border-top: 1px solid var(--ms-rule); padding-top: 0.85rem; }
        .ms-capture {
            margin-top: 2rem; padding: 2rem 2.3rem; border-radius: 18px;
            background: var(--ms-dark); color: #F8F4EC;
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .ms-capture h3 { font-family: var(--font-display); font-size: 1.75rem; font-weight: 500; margin: 0 0 0.35rem; color: #FFFFFF; }
        .ms-capture p { margin: 0; color: var(--ms-muted-dark); font-size: 0.92rem; max-width: 580px; }

        /* FAQ */
        .ms-faq { border-top: 1px solid var(--ms-rule); }
        .ms-faq details { border-bottom: 1px solid var(--ms-rule); padding: 1.3rem 0; }
        .ms-faq summary {
            font-family: var(--font-display); font-size: clamp(1.25rem, 2vw, 1.58rem); font-weight: 500;
            cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .ms-faq summary::-webkit-details-marker { display: none; }
        .ms-faq summary::after { content: '+'; color: var(--ms-accent-light); font-family: var(--font-body); font-size: 1.25rem; }
        .ms-faq details[open] summary::after { content: '—'; }
        .ms-faq p { margin: 0.85rem 0 0; color: var(--ms-muted); font-size: 0.95rem; line-height: 1.75; max-width: 780px; }

        /* Briefing / CTA / Footer */
        .ms-briefing-grid { display: grid; grid-template-columns: 0.92fr 1.08fr; gap: 3rem; align-items: start; }
        .ms-form { display: grid; gap: 1rem; background: var(--ms-white); border: 1px solid var(--ms-rule); border-radius: 18px; padding: 2rem; }
        .ms-form input { width: 100%; padding: 0.9rem 1rem; border: 1px solid var(--ms-rule); border-radius: 10px; background: var(--ms-ivory); color: var(--ms-ink); font-family: var(--font-body); font-size: 0.92rem; }
        .ms-cta-flex { display: flex; justify-content: space-between; align-items: flex-end; gap: 2rem; flex-wrap: wrap; }
        .ms-footer { position: relative; z-index: 3; background: #070509; color: rgba(248, 244, 236, 0.72); padding: 3.4rem 0 2.5rem; border-top: 1px solid var(--ms-rule-dark); }
        .ms-footer-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--ms-rule-dark); }
        .ms-footer strong { display: block; font-family: var(--font-display); font-size: 1.3rem; font-weight: 500; color: #FFFFFF; margin-bottom: 0.45rem; }
        .ms-footer span { font-size: 0.86rem; line-height: 1.66; display: block; }
        .ms-footer-legal { padding-top: 1.35rem; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; font-size: 0.76rem; color: rgba(248, 244, 236, 0.48); }

        @media (max-width: 960px) {
            .ms-links { display: none; }
            .ms-hero-grid, .ms-head-split, .ms-pain-layout, .ms-contrast-grid,
            .ms-service-item, .ms-process-grid, .ms-about-grid, .ms-grid-3,
            .ms-briefing-grid, .ms-footer-grid { grid-template-columns: 1fr; }
            .ms-pain-sticky { position: static; }
            .ms-contrast-spine { display: none; }
            .ms-diff-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-mouse-scrub" data-style-label="ESTILO MOUSE-SCRUB" data-flagship="5k">
    <a class="pb-skip-link" href="#conteudo-principal">Ir para o conteúdo principal</a>

    <!-- Interactive Mouse-Scrub Backdrop -->
    <div class="ms-backdrop" aria-hidden="true">
        @if(count($heroFrames) > 1)
            <img class="ms-bg-media" id="msScrubFrame" src="{{ $heroFrames[0] }}" alt="" data-frames-count="{{ count($heroFrames) }}">
        @elseif($heroVideo)
            <video class="ms-bg-media" id="msScrubVideo" src="{{ $heroVideo }}" muted playsinline preload="auto" poster="{{ $ctx['hero_poster_url'] ?? ($heroImg ?: '') }}"></video>
        @else
            @foreach($scrubScenes as $idx => $sceneUrl)
                <div class="ms-bg-scene {{ $idx === 0 ? 'is-active' : '' }}" data-scrub-idx="{{ $idx }}" style="background-image:url('{{ $sceneUrl }}');"></div>
            @endforeach
        @endif
        <div class="ms-light-beam" id="msLightBeam"></div>
        <div class="ms-backdrop-scrim"></div>
    </div>

    <!-- AI-SECTION:header:start -->
    <header class="ms-nav" id="msNav">
        <a href="#inicio" class="ms-brand">
            {{ $brand }}
            <small>{{ $councilBadge ?: $pbSector['label'] }}</small>
        </a>
        <nav class="ms-links" aria-label="Navegação principal">
            @foreach($navLinks as $link)
                <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
            @endforeach
        </nav>
        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">{{ $pbSector['cta_principal'] }}</a>
    </header>
    <!-- AI-SECTION:header:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="ms-hero" data-section-type="hero" data-section-order="1">
            <div class="ms-wrap ms-hero-grid">
                <div>
                    <span class="ms-hero-tag">{{ $pbSector['label'] }}@if($councilBadge) · {{ $councilBadge }}@endif</span>
                    <h1>
                        <span class="ms-mask"><span class="ms-mask-in">{{ $ctx['hero_title'] }}</span></span>
                    </h1>
                    <p class="ms-hero-sub ms-hero-fade">{{ $ctx['hero_subtitle'] }}</p>
                    <div class="ms-hero-actions ms-hero-fade">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">{{ $pbSector['cta_principal'] }} →</a>
                        <a href="#servicos" class="ms-btn ms-btn-outline-light">{{ $pbSector['cta_secundario'] ?? 'Conhecer serviços' }}</a>
                    </div>
                </div>

                <div class="ms-hero-panel ms-hero-fade">
                    @foreach(array_slice($ctx['proof_highlights'] ?? [], 0, 3) as $hl)
                        <div class="ms-hero-metric">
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
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-ivory ms-curtain" data-section-type="dor" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap ms-pain-layout">
                        <div class="ms-pain-sticky">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-pain-list">
                            @foreach($sec['items'] as $pain)
                                <article class="ms-pain-row ms-reveal">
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
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-dark" data-section-type="influenciar_dor" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap">
                        <div class="ms-head-split">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-contrast-grid" id="msContrastGrid">
                            <span class="ms-contrast-spine" id="msContrastSpine" aria-hidden="true"></span>
                            <div class="ms-contrast-col is-bad">
                                <span class="ms-contrast-label">Sem acompanhamento especializado</span>
                                <ul>
                                    @foreach($sem as $row)
                                        <li><span style="color:#F28B82;">✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="ms-contrast-col is-good">
                                <span class="ms-contrast-label">Com {{ $brand }}</span>
                                <ul>
                                    @foreach($com as $row)
                                        <li><span style="color:var(--ms-accent-dark);">✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="ms-bridge-dark">
                                <span>“{{ $inf['ponte_solucao'] }}”</span>
                                <a href="#servicos" class="ms-btn">Ver como atuamos ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-white" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap">
                        <div class="ms-head-split">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-services">
                            @foreach($sec['items'] as $item)
                                <article class="ms-service-item ms-reveal">
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['text'] }}</p>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-service-cta">{{ $pbSector['cta_principal'] }} →</a>
                                </article>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['processo']))
                            <div class="ms-process" id="msProcessWrap">
                                <svg class="ms-process-svg" viewBox="0 0 1200 18" preserveAspectRatio="none" aria-hidden="true">
                                    <line x1="0" y1="9" x2="1200" y2="9" stroke="rgba(20,17,24,0.12)" stroke-width="1.5" />
                                    <line id="msProcessLine" x1="0" y1="9" x2="1200" y2="9" stroke="{{ $accentLight }}" stroke-width="2.5" />
                                </svg>
                                <div class="ms-process-grid">
                                    @foreach(array_slice($sec['extra']['processo'], 0, 3) as $step)
                                        <div class="ms-process-step">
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
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-ivory" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap">
                        <div class="ms-head-split">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-grid-3">
                            @foreach($sec['items'] as $item)
                                <figure class="ms-card ms-media-card ms-reveal">
                                    <div class="ms-media-box">@if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">@endif</div>
                                    <figcaption>
                                        <small>{{ $item['tag'] ?? 'Destaque' }}</small>
                                        <strong>{{ $item['title'] }}</strong>
                                        <div style="font-size:0.86rem; color:var(--ms-muted); margin-bottom:0.85rem;">{{ $item['meta'] }}</div>
                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-service-cta">Solicitar ficha →</a>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="ms-capture">
                                <div>
                                    <span style="font-size:0.74rem; font-weight:700; color:var(--ms-accent-dark); display:block; margin-bottom:0.35rem;">Captação de Proprietários</span>
                                    <h3>Quer vender ou alugar seu imóvel com segurança?</h3>
                                    <p>Avaliação técnica de mercado, produção fotográfica profissional e assessoria documental completa.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-ivory" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap">
                        <div class="ms-head-split">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-grid-3">
                            @foreach($sec['items'] as $item)
                                <figure class="ms-card ms-media-card ms-reveal">
                                    <div class="ms-media-box">@if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">@endif</div>
                                    <figcaption><small>{{ $item['meta'] }}</small><strong>{{ $item['title'] }}</strong></figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'insurances_convenios')
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-ivory" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap">
                        <div class="ms-head-split">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-grid-3">
                            @foreach($sec['items'] as $item)
                                <article class="ms-card ms-reveal">
                                    <h3 style="font-family:var(--font-display); font-size:1.45rem; font-weight:500; margin:0;">{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p style="margin:0; font-size:0.93rem; line-height:1.7; color:var(--ms-muted);">{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-sand" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap ms-about-grid">
                        <div class="ms-about-media" id="msAboutMedia">
                            @if($aboutImg)<img src="{{ $aboutImg }}" alt="{{ $brand }}" id="msAboutImg" loading="lazy">@endif
                        </div>
                        <div>
                            <h2>{{ $ctx['sobre_titulo'] }}</h2>
                            <p class="ms-lead" style="margin-bottom:1rem;">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])<p style="font-size:0.95rem; line-height:1.76; color:var(--ms-muted); margin:0;">{{ $ctx['sobre_texto_2'] }}</p>@endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="ms-diff-grid">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div class="ms-diff-item">
                                            <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="ms-compliance">
                                    <strong>Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }}@if($councilBadge) · {{ $councilBadge }}.@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-white" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap">
                        <div class="ms-head-split">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-grid-3">
                            @foreach($sec['items'] as $eth)
                                <article class="ms-card ms-reveal">
                                    <h3 style="font-family:var(--font-display); font-size:1.45rem; font-weight:500; margin:0;">{{ $eth['title'] }}</h3>
                                    <p style="margin:0; font-size:0.93rem; line-height:1.7; color:var(--ms-muted);">{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-white" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap">
                        <div class="ms-head-split">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-grid-3">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="ms-card ms-quote ms-reveal">
                                    <p>“{{ $quote['text'] }}”</p>
                                    <footer>★★★★★ · {{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-ivory" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap">
                        <div class="ms-head-split">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="ms-faq">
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
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-sand" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap ms-briefing-grid">
                        <div>
                            <span style="font-size:0.78rem; font-weight:700; color:var(--ms-accent-light); display:block; margin-bottom:0.5rem;">Formulário de Briefing</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <p style="margin-top:1.4rem; font-size:0.93rem; color:var(--ms-ink);"><strong>{{ $address }}</strong><br><span style="color:var(--ms-muted);">{{ $phone }} · {{ $email }}</span></p>
                        </div>
                        <form class="ms-form" onsubmit="return window.__pbSubmitBriefing ? window.__pbSubmitBriefing(event, this, '{{ $waLink }}') : (event.preventDefault(), window.open('{{ $waLink }}', '_blank', 'noopener'));">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e bairro/cidade" aria-label="Metragem e localização">
                            <button type="submit" class="ms-btn ms-btn-dark" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-dark" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap ms-cta-flex">
                        <div>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">{{ $pbSector['cta_final'] }} →</a>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn ms-btn-outline-light">Abrir no Mapa</a>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="ms-band ms-band-dark" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                    <div class="ms-wrap ms-cta-flex">
                        <div>
                            <h2>{{ $pbSector['cta_final'] }}</h2>
                            <p class="ms-lead">{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">{{ $pbSector['cta_principal'] }} →</a>
                            @if(preg_replace('/\D+/', '', (string) $phone) !== '')
                                <a href="tel:{{ preg_replace('/\D+/', '', (string) $phone) }}" class="ms-btn ms-btn-outline-light">{{ $phone }}</a>
                            @endif
                        </div>
                    </div>
                </section>
            @endif
            <!-- AI-SECTION:{{ $sec['id'] }}:end -->
        @endforeach
    </main>

    <!-- AI-SECTION:footer:start -->
    <footer class="ms-footer" data-section-type="footer">
        <div class="ms-wrap">
            <div class="ms-footer-grid">
                <div><strong>{{ $brand }}</strong><span>{{ $address }}</span></div>
                <div><strong>Atendimento</strong><span>{{ $phone }}<br>{{ $email }}</span></div>
                <div><strong>Registro Profissional</strong><span>{{ $councilBadge ?: $pbSector['council']['label'] }}</span></div>
            </div>
            <div class="ms-footer-legal">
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
            const nav = document.getElementById('msNav');
            const toggleNav = () => { if (nav) nav.classList.toggle('is-solid', window.scrollY > 40); };
            window.addEventListener('scroll', toggleNav, { passive: true });
            toggleNav();

            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) return;

            const heroFrames = @json($heroFrames);
            const videoEl = document.getElementById('msScrubVideo');
            const frameEl = document.getElementById('msScrubFrame');
            const sceneEls = document.querySelectorAll('.ms-bg-scene');
            const beam = document.getElementById('msLightBeam');

            const applyScrub = (nx, ny) => {
                if (beam) {
                    beam.style.setProperty('--mx', (nx * 100).toFixed(1) + '%');
                    beam.style.setProperty('--my', (ny * 100).toFixed(1) + '%');
                }
                const tx = (nx - 0.5) * -28;
                const ty = (ny - 0.5) * -18;
                if (videoEl) {
                    if (videoEl.readyState >= 2 && videoEl.duration) {
                        videoEl.currentTime = Math.max(0, Math.min(videoEl.duration - 0.05, nx * videoEl.duration));
                    }
                    videoEl.style.transform = `translate3d(${tx}px, ${ty}px, 0) scale(1.04)`;
                } else if (frameEl && heroFrames.length > 1) {
                    const idx = Math.min(heroFrames.length - 1, Math.floor(nx * heroFrames.length));
                    if (frameEl.dataset.lastIdx !== String(idx)) {
                        frameEl.dataset.lastIdx = String(idx);
                        frameEl.src = heroFrames[idx];
                    }
                    frameEl.style.transform = `translate3d(${tx}px, ${ty}px, 0) scale(1.04)`;
                } else if (sceneEls.length > 0) {
                    const idx = Math.min(sceneEls.length - 1, Math.floor(nx * sceneEls.length));
                    sceneEls.forEach((el, i) => {
                        el.classList.toggle('is-active', i === idx);
                        el.style.transform = `translate3d(${tx}px, ${ty}px, 0) scale(1.04)`;
                    });
                }
            };

            if (window.matchMedia('(pointer: fine)').matches) {
                let rafId = null;
                window.addEventListener('pointermove', (e) => {
                    if (rafId) return;
                    rafId = requestAnimationFrame(() => {
                        applyScrub(e.clientX / Math.max(1, window.innerWidth), e.clientY / Math.max(1, window.innerHeight));
                        rafId = null;
                    });
                }, { passive: true });
            }

            const initGsap = () => {
                if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
                gsap.registerPlugin(ScrollTrigger);

                gsap.context(() => {
                    gsap.timeline({ defaults: { ease: 'power3.out' } })
                        .from('.ms-mask-in', { yPercent: 106, duration: 0.95 })
                        .from('.ms-hero-fade', { y: 22, opacity: 0, duration: 0.72, stagger: 0.1 }, '-=0.55');

                    // Mobile / Scroll fallback scrub on hero
                    const mm = gsap.matchMedia();
                    mm.add('(max-width: 959px)', () => {
                        ScrollTrigger.create({
                            trigger: '#inicio',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: true,
                            onUpdate: (self) => applyScrub(self.progress, 0.45),
                        });
                    });

                    // Curtain Reveal on first opaque band
                    gsap.utils.toArray('.ms-curtain').forEach((band) => {
                        gsap.from(band, {
                            clipPath: 'inset(6% 0% 0% 0%)',
                            duration: 0.9,
                            ease: 'power2.out',
                            scrollTrigger: { trigger: band, start: 'top 88%', once: true },
                        });
                    });

                    // Contrast Spine Scrub
                    const spine = document.getElementById('msContrastSpine');
                    if (spine) {
                        gsap.from(spine, {
                            scaleY: 0, ease: 'none',
                            scrollTrigger: { trigger: '#msContrastGrid', start: 'top 80%', end: 'bottom 65%', scrub: 0.5 },
                        });
                    }

                    // Process SVG Draw
                    const procLine = document.getElementById('msProcessLine');
                    if (procLine && typeof procLine.getTotalLength === 'function') {
                        const len = procLine.getTotalLength();
                        gsap.set(procLine, { strokeDasharray: len, strokeDashoffset: len });
                        gsap.to(procLine, {
                            strokeDashoffset: 0, ease: 'none',
                            scrollTrigger: { trigger: '#msProcessWrap', start: 'top 82%', end: 'bottom 68%', scrub: 0.6 },
                        });
                    }

                    // Authority Parallax + Curtain
                    const aboutMedia = document.getElementById('msAboutMedia');
                    const aboutImg = document.getElementById('msAboutImg');
                    if (aboutMedia) {
                        gsap.from(aboutMedia, {
                            clipPath: 'inset(12% 0% 0% 0%)', opacity: 0, duration: 0.9, ease: 'power3.out',
                            scrollTrigger: { trigger: aboutMedia, start: 'top 82%', once: true },
                        });
                    }
                    if (aboutImg) {
                        gsap.to(aboutImg, {
                            yPercent: 10, scale: 1.0, ease: 'none',
                            scrollTrigger: { trigger: '#msAboutMedia', start: 'top bottom', end: 'bottom top', scrub: true },
                        });
                    }

                    // Reveals
                    gsap.utils.toArray('.ms-reveal').forEach((el, i) => {
                        gsap.from(el, {
                            y: 22, opacity: 0, duration: 0.68, delay: (i % 3) * 0.06, ease: 'power2.out',
                            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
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
