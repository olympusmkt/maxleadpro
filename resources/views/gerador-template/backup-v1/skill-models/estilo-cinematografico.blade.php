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
    $heroFrames = $ctx['hero_frames'];
    $reelScenes = array_values(array_unique(array_filter(array_merge(
        [$heroImg, $aboutImg, $servicesImg],
        is_array($ctx['gallery_images'] ?? null) ? array_slice($ctx['gallery_images'], 0, 2) : []
    ))));
    if (count($reelScenes) < 2 && $heroImg) {
        $reelScenes = [$heroImg, $heroImg];
    }
    $totalScenes = max(count($pbSections), 1);
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — {{ $pbSector['label'] }} · Cinematográfico</title>
    <meta name="description" content="{{ $ctx['hero_subtitle'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --cn-bg: #050608;
            --cn-surface: #0C0E14;
            --cn-surface-2: #12151E;
            --cn-gold: #C8A46A;
            --cn-accent: {{ $pbSector['accent'] ?: '#C8A46A' }};
            --cn-ink: #F5F2EB;
            --cn-muted: #9398A6;
            --cn-line: rgba(200, 164, 106, 0.22);
            --cn-line-soft: rgba(255, 255, 255, 0.08);
            --pb-accent: var(--cn-gold);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--cn-bg);
            color: var(--cn-ink);
            font-family: 'Inter', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
            padding-bottom: 18px;
        }
        img { max-width: 100%; display: block; }
        .cn-wrap { max-width: 1220px; margin: 0 auto; padding: 0 clamp(1.25rem, 3.2vw, 2.5rem); }

        /* Widescreen Letterbox Bars (animadas no scroll) */
        .cn-bar-top, .cn-bar-bot {
            position: fixed; left: 0; right: 0; height: var(--cn-letterbox, 32px);
            background: #000; z-index: 65; pointer-events: none;
            transition: height 0.2s ease-out;
        }
        .cn-bar-top { top: 0; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .cn-bar-bot { bottom: 0; border-top: 1px solid rgba(255,255,255,0.06); }
        .cn-grain {
            position: fixed; inset: 0; z-index: 60; pointer-events: none;
            opacity: 0.045;
            background-image: radial-gradient(rgba(255,255,255,0.45) 0.5px, transparent 0.5px);
            background-size: 3px 3px;
        }

        /* Floating Cinema Header */
        .cn-nav {
            position: fixed; top: var(--cn-letterbox, 32px); left: 0; right: 0; z-index: 55;
            padding: 0.85rem clamp(1.25rem, 3.2vw, 2.5rem);
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            background: linear-gradient(to bottom, rgba(5,6,8,0.94) 50%, transparent);
        }
        .cn-brand {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.35rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--cn-ink); text-decoration: none;
        }
        .cn-nav-center { display: flex; align-items: center; gap: 1.5rem; }
        .cn-hud {
            font-size: 0.65rem; letter-spacing: 0.24em; text-transform: uppercase;
            color: var(--cn-gold); border: 1px solid var(--cn-line);
            padding: 0.38rem 0.9rem; border-radius: 999px;
            background: rgba(5, 6, 8, 0.72); backdrop-filter: blur(10px);
            white-space: nowrap;
        }
        .cn-links { display: flex; gap: 1.35rem; }
        .cn-links a {
            font-size: 0.7rem; letter-spacing: 0.16em; text-transform: uppercase;
            color: rgba(245,242,235,0.7); text-decoration: none; transition: color .2s ease;
        }
        .cn-links a:hover { color: var(--cn-gold); }

        /* Cinema Buttons */
        .cn-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            padding: 0.82rem 1.6rem;
            border: 1px solid var(--cn-gold); background: transparent; color: var(--cn-gold);
            font-size: 0.72rem; font-weight: 600; letter-spacing: 0.18em; text-transform: uppercase;
            text-decoration: none; cursor: pointer; transition: all .25s ease;
        }
        .cn-btn:hover { background: var(--cn-gold); color: #050608; }
        .cn-btn-solid { background: var(--cn-gold); color: #050608; }
        .cn-btn-solid:hover { background: #DEC08B; border-color: #DEC08B; color: #050608; }

        /* 1. PUV Hero — Scroll-Linked Multi-Scene Film-Reel Opening */
        .cn-reel-wrap { height: 195vh; position: relative; }
        .cn-reel-sticky {
            position: sticky; top: 0; height: 100vh; overflow: hidden;
            display: flex; align-items: center; justify-content: center;
        }
        .cn-reel-media, .cn-reel-video, .cn-reel-scene {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: cover; background-size: cover; background-position: center;
            filter: brightness(0.36) contrast(1.14) saturate(0.92);
            transform: scale(1.16);
            will-change: transform, opacity, filter;
        }
        .cn-reel-scene {
            opacity: 0;
            transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .cn-reel-scene.is-active {
            opacity: 1;
        }
        .cn-reel-timecode {
            display: inline-flex; align-items: center; gap: 8px;
            margin-top: 0.75rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.66rem; letter-spacing: 0.2em; color: rgba(200, 164, 106, 0.8);
        }
        .cn-act-reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .cn-act-reveal.is-in {
            opacity: 1;
            transform: translateY(0);
        }
        .cn-reel-vignette {
            position: absolute; inset: 0;
            background:
                radial-gradient(circle at 50% 42%, transparent 18%, rgba(5,6,8,0.92) 86%),
                linear-gradient(to top, rgba(5,6,8,0.95) 0%, transparent 30%);
        }
        .cn-reel-content {
            position: relative; z-index: 2; text-align: center;
            max-width: 940px; padding: 3.5rem 1.5rem 0;
        }
        .cn-kicker {
            display: inline-block; font-size: 0.68rem; letter-spacing: 0.28em;
            text-transform: uppercase; color: var(--cn-gold); margin-bottom: 1rem;
        }
        .cn-reel-content h1 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(2.6rem, 6.4vw, 5.6rem);
            line-height: 0.98; font-weight: 400; margin: 0 0 1.25rem;
            letter-spacing: -0.01em; color: var(--cn-ink);
        }
        .cn-reel-content p {
            font-size: 1.03rem; color: rgba(245,242,235,0.78);
            max-width: 620px; margin: 0 auto 2rem; line-height: 1.72; font-weight: 300;
        }
        .cn-hero-actions { display: flex; justify-content: center; gap: 0.9rem; flex-wrap: wrap; }
        .cn-hero-metrics {
            display: flex; justify-content: center; gap: 2.2rem; flex-wrap: wrap;
            margin-top: 2rem; padding-top: 1.25rem; border-top: 1px solid rgba(255,255,255,0.12);
        }
        .cn-hero-metrics strong {
            display: block; font-family: 'Cormorant Garamond', serif;
            font-size: 1.45rem; font-weight: 600; color: var(--cn-gold);
        }
        .cn-hero-metrics span { font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--cn-muted); }
        .cn-reel-progress { width: 220px; height: 2px; background: rgba(255,255,255,0.16); margin: 1.8rem auto 0; overflow: hidden; }
        .cn-reel-progress span { display: block; height: 100%; width: 16%; background: var(--cn-gold); }

        /* Acts */
        .cn-act {
            padding: clamp(4.2rem, 7.5vw, 6.8rem) 0;
            border-top: 1px solid var(--cn-line-soft);
            position: relative;
        }
        .cn-act-spotlight {
            background: radial-gradient(65% 55% at 50% 0%, rgba(200,164,106,0.08), transparent 72%);
        }
        .cn-act h2 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(2.1rem, 4.3vw, 3.6rem);
            font-weight: 400; line-height: 1.06; margin: 0 0 0.85rem; max-width: 820px;
        }
        .cn-act-lead { color: var(--cn-muted); font-size: 0.98rem; line-height: 1.75; max-width: 660px; margin: 0 0 2.6rem; font-weight: 300; }

        /* 2. DOR — Noir Spotlight Triptych */
        .cn-triptych {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 1px; background: var(--cn-line); border: 1px solid var(--cn-line);
        }
        .cn-tile {
            background: var(--cn-bg); padding: 2.5rem 2.1rem;
            transition: background .3s ease;
        }
        .cn-tile:hover { background: var(--cn-surface); }
        .cn-tile small { font-size: 0.66rem; letter-spacing: 0.24em; text-transform: uppercase; color: var(--cn-gold); display: block; }
        .cn-tile h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.65rem; font-weight: 500; margin: 0.7rem 0 0.75rem; line-height: 1.18; }
        .cn-tile p { margin: 0; color: var(--cn-muted); font-size: 0.91rem; line-height: 1.72; font-weight: 300; }

        /* 3. INFLUENCIAR A DOR — Split Contrast Reel */
        .cn-contrast {
            display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;
        }
        .cn-contrast-box {
            padding: 2.4rem 2.1rem; border: 1px solid var(--cn-line-soft);
            background: var(--cn-surface);
        }
        .cn-contrast-good {
            border-color: var(--cn-line);
            background: linear-gradient(160deg, rgba(200,164,106,0.09), var(--cn-surface) 60%);
        }
        .cn-contrast-box h3 {
            font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 500;
            margin: 0 0 1.25rem; padding-bottom: 0.85rem; border-bottom: 1px solid var(--cn-line-soft);
        }
        .cn-contrast-box ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.9rem; }
        .cn-contrast-box li { display: grid; grid-template-columns: 22px 1fr; gap: 0.7rem; font-size: 0.92rem; line-height: 1.65; color: rgba(245,242,235,0.86); font-weight: 300; }
        .cn-contrast-bad li span:first-child { color: #E06B6B; }
        .cn-contrast-good li span:first-child { color: var(--cn-gold); }
        .cn-bridge {
            margin-top: 1.6rem; padding: 1.3rem 1.8rem;
            border: 1px solid var(--cn-line); background: rgba(200,164,106,0.06);
            display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;
            font-size: 0.94rem; color: var(--cn-ink);
        }
        .cn-bridge a { color: var(--cn-gold); text-decoration: none; font-size: 0.72rem; letter-spacing: 0.2em; text-transform: uppercase; font-weight: 600; }

        /* 4. SOLUÇÃO — 2x2 Cinema Grid + Filmstrip Process */
        .cn-cinema-grid {
            display: grid; grid-template-columns: repeat(2, 1fr);
            gap: 1px; background: var(--cn-line); border: 1px solid var(--cn-line);
        }
        .cn-tile-action {
            display: inline-block; margin-top: 1.25rem;
            font-size: 0.68rem; letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--cn-gold); text-decoration: none; font-weight: 600;
        }
        .cn-filmstrip {
            margin-top: 2.5rem;
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;
        }
        .cn-take {
            padding: 1.65rem 0 0; border-top: 1px solid var(--cn-line);
        }
        .cn-take strong { font-family: 'Cormorant Garamond', serif; font-size: 1.65rem; color: var(--cn-gold); font-weight: 500; display: block; margin-bottom: 0.4rem; }
        .cn-take h4 { margin: 0 0 0.45rem; font-size: 1rem; font-weight: 500; color: var(--cn-ink); }
        .cn-take p { margin: 0; font-size: 0.88rem; line-height: 1.68; color: var(--cn-muted); font-weight: 300; }

        /* Sector Extras (Imóveis / Portfólio / Convênios) */
        .cn-stills { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .cn-still {
            margin: 0; border: 1px solid var(--cn-line-soft); background: var(--cn-surface);
            overflow: hidden;
        }
        .cn-still img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; filter: contrast(1.06); }
        .cn-still figcaption { padding: 1.35rem 1.4rem; }
        .cn-still small { font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--cn-gold); display: block; margin-bottom: 0.4rem; }
        .cn-still strong { font-family: 'Cormorant Garamond', serif; font-size: 1.38rem; font-weight: 500; display: block; margin-bottom: 0.35rem; }
        .cn-still p { margin: 0; font-size: 0.85rem; color: var(--cn-muted); }
        .cn-capture {
            margin-top: 2rem; padding: 2.2rem; border: 1px solid var(--cn-line);
            background: linear-gradient(90deg, rgba(200,164,106,0.11), rgba(12,14,20,0.9));
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .cn-capture h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.85rem; font-weight: 500; margin: 0.35rem 0; }
        .cn-capture p { margin: 0; color: var(--cn-muted); max-width: 580px; font-size: 0.92rem; }

        /* 5. AUTORIDADE — Widescreen Split Frame */
        .cn-split { display: grid; grid-template-columns: 0.95fr 1.05fr; gap: clamp(2rem, 5vw, 4.2rem); align-items: center; }
        .cn-frame {
            aspect-ratio: 16 / 11; overflow: hidden; border: 1px solid var(--cn-line);
            position: relative; background: var(--cn-surface);
        }
        .cn-frame img { width: 100%; height: 100%; object-fit: cover; filter: grayscale(22%) contrast(1.08); }
        .cn-frame-tag {
            position: absolute; left: 14px; bottom: 14px;
            padding: 0.35rem 0.75rem; background: rgba(5,6,8,0.82); border: 1px solid var(--cn-line);
            font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--cn-gold);
        }
        .cn-credits {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;
            margin: 1.6rem 0; padding-top: 1.4rem; border-top: 1px solid var(--cn-line-soft);
        }
        .cn-credit strong { display: block; font-size: 0.88rem; color: var(--cn-ink); margin-bottom: 0.2rem; }
        .cn-credit span { font-size: 0.83rem; color: var(--cn-muted); line-height: 1.55; font-weight: 300; }
        .cn-compliance {
            padding: 1rem 1.25rem; border-left: 2px solid var(--cn-gold);
            background: rgba(200,164,106,0.07); font-size: 0.82rem; color: var(--cn-muted); line-height: 1.65;
        }

        /* 6. PROVA SOCIAL / ÉTICA CFP */
        .cn-quotes { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .cn-quote {
            margin: 0; padding: 2.2rem 1.85rem;
            border: 1px solid var(--cn-line-soft); background: var(--cn-surface);
            display: flex; flex-direction: column; justify-content: space-between; gap: 1.25rem;
        }
        .cn-quote-stars { color: var(--cn-gold); letter-spacing: 0.2em; font-size: 0.82rem; }
        .cn-quote p { margin: 0; font-family: 'Cormorant Garamond', serif; font-style: italic; font-size: 1.28rem; line-height: 1.5; color: var(--cn-ink); }
        .cn-quote footer { font-size: 0.7rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--cn-muted); border-top: 1px solid var(--cn-line-soft); padding-top: 0.85rem; }

        /* 7. FAQ */
        .cn-faq { border-top: 1px solid var(--cn-line-soft); }
        .cn-faq details { border-bottom: 1px solid var(--cn-line-soft); padding: 1.35rem 0; }
        .cn-faq summary {
            font-family: 'Cormorant Garamond', serif; font-size: 1.48rem; font-weight: 500;
            cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .cn-faq summary::-webkit-details-marker { display: none; }
        .cn-faq summary::after { content: '+'; color: var(--cn-gold); font-family: 'Inter', sans-serif; font-size: 1.15rem; }
        .cn-faq details[open] summary::after { content: '—'; }
        .cn-faq p { margin: 0.85rem 0 0; color: var(--cn-muted); font-size: 0.93rem; line-height: 1.75; max-width: 780px; font-weight: 300; }

        /* 8. CTA / Briefing / Map */
        .cn-closing {
            text-align: center; padding: clamp(5rem, 9vw, 8rem) 0;
            background: radial-gradient(60% 60% at 50% 50%, rgba(200,164,106,0.14), transparent 72%);
            border-top: 1px solid var(--cn-line-soft);
        }
        .cn-closing h2 {
            font-family: 'Cormorant Garamond', serif; font-size: clamp(2.3rem, 5vw, 4.3rem);
            font-weight: 400; margin: 0 auto 1.2rem; max-width: 760px; line-height: 1.04;
        }
        .cn-closing p { color: var(--cn-muted); margin: 0 auto 2rem; max-width: 580px; line-height: 1.72; font-weight: 300; }
        .cn-form {
            display: grid; gap: 0.95rem; padding: 2rem;
            border: 1px solid var(--cn-line); background: rgba(12,14,20,0.9); text-align: left;
        }
        .cn-form input {
            width: 100%; padding: 0.88rem 1rem;
            background: #07090D; border: 1px solid var(--cn-line-soft);
            color: var(--cn-ink); font-family: inherit; font-size: 0.92rem;
        }

        /* 9. Footer */
        .cn-footer {
            background: #030406; border-top: 1px solid var(--cn-line-soft);
            padding: 3.2rem 0 2.6rem; font-size: 0.82rem; color: var(--cn-muted);
        }
        .cn-footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 2rem; }
        .cn-footer strong {
            font-family: 'Cormorant Garamond', serif; font-size: 1.2rem;
            letter-spacing: 0.1em; text-transform: uppercase; color: var(--cn-ink);
            display: block; margin-bottom: 0.45rem;
        }
        .cn-footer-legal {
            margin-top: 2rem; padding-top: 1.2rem; border-top: 1px solid var(--cn-line-soft);
            font-size: 0.74rem; color: #9CA3AF; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        }

        @media (prefers-reduced-motion: reduce) {
            .cn-reel-wrap { height: auto; }
            .cn-reel-sticky { position: relative; height: auto; min-height: 82vh; padding: 6rem 0 4rem; }
            .cn-reel-media, .cn-reel-video { transform: none !important; }
        }
        @media (max-width: 960px) {
            .cn-links, .cn-hud { display: none; }
            .cn-triptych, .cn-contrast, .cn-cinema-grid, .cn-filmstrip, .cn-stills, .cn-split, .cn-quotes, .cn-credits, .cn-footer-grid { grid-template-columns: 1fr; }
            .cn-reel-wrap { height: auto; }
            .cn-reel-sticky { position: relative; height: auto; min-height: 88dvh; padding: 6.5rem 0 4rem; overflow: visible; }
        }
        @media (max-width: 640px) {
            .cn-bar-top, .cn-bar-bot { height: 10px !important; }
            .cn-nav { top: 10px; padding: 0.7rem 1rem; gap: 0.6rem; }
            .cn-brand { font-size: 1rem; letter-spacing: 0.08em; }
            .cn-nav .cn-btn { padding: 0.55rem 0.95rem; font-size: 0.66rem; letter-spacing: 0.08em; }
        }
    </style>
</head>
<body class="skill-model estilo-cinematografico" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-cinematografico">
    <a href="#conteudo-principal" class="pb-skip-link">Pular para o conteúdo</a>
    <div class="cn-bar-top" aria-hidden="true"></div>
    <div class="cn-bar-bot" aria-hidden="true"></div>

    <!-- AI-SECTION:navbar:start -->
    <header class="cn-nav">
        <a href="#inicio" class="cn-brand">{{ $brand }}</a>
        <div class="cn-nav-center">
            <span class="cn-hud" id="cnSceneHud">CENA 01 / {{ str_pad((string) $totalScenes, 2, '0', STR_PAD_LEFT) }} · ABERTURA</span>
            <nav class="cn-links" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
        </div>
        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn">{{ $pbSector['cta_principal'] }}</a>
    </header>
    <!-- AI-SECTION:navbar:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="cn-reel-wrap" data-section-type="hero" data-section-order="1" data-scene="CENA 01 / {{ str_pad((string) $totalScenes, 2, '0', STR_PAD_LEFT) }} · ABERTURA">
            <div class="cn-reel-sticky">
                @if($heroVideo)
                    <video class="cn-reel-video" id="cnReelMedia" src="{{ $heroVideo }}" autoplay muted loop playsinline poster="{{ $heroImg ?: '' }}"></video>
                @elseif(!empty($heroFrames))
                    <img class="cn-reel-media" id="cnReelFrame" src="{{ $heroFrames[0] }}" alt="{{ $brand }}">
                @else
                    @foreach($reelScenes as $sIdx => $sceneUrl)
                        <div class="cn-reel-scene {{ $sIdx === 0 ? 'is-active' : '' }}" data-reel-scene="{{ $sIdx }}" style="background-image:url('{{ $sceneUrl }}'); background-color:#0B0D12;"></div>
                    @endforeach
                @endif
                <div class="cn-grain" aria-hidden="true"></div>
                <div class="cn-reel-vignette" aria-hidden="true"></div>
                <div class="cn-reel-content" id="cnReelContent">
                    <span class="cn-kicker">ESTILO CINEMATOGRÁFICO · {{ mb_strtoupper($pbSector['label'], 'UTF-8') }} @if($councilBadge)· {{ $councilBadge }}@endif</span>
                    <h1>{{ $ctx['hero_title'] }}</h1>
                    <p>{{ $ctx['hero_subtitle'] }}</p>
                    <div class="cn-hero-actions">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">{{ $pbSector['cta_principal'] }}</a>
                        <a href="#servicos" class="cn-btn">{{ $pbSector['cta_secundario'] }}</a>
                    </div>
                    <div class="cn-hero-metrics">
                        @foreach($ctx['proof_highlights'] as $hl)
                            <div>
                                <strong>{{ $hl['value'] }}</strong>
                                <span>{{ $hl['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="cn-reel-progress" aria-hidden="true"><span id="cnReelBar"></span></div>
                    <div class="cn-reel-timecode" aria-hidden="true">
                        <span id="cnReelSceneLabel">CENA 01/{{ str_pad((string) max(count($reelScenes), 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span>·</span>
                        <span id="cnReelTc">00:00:00</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            @php
                $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT);
                $sceneTag = 'CENA '.$numStr.' / '.str_pad((string) $totalScenes, 2, '0', STR_PAD_LEFT).' · '.mb_strtoupper($sec['etapa'], 'UTF-8');
            @endphp

            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'dor')
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="dor" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · O CENÁRIO ATUAL</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-triptych">
                            @foreach($sec['items'] as $idx => $pain)
                                <article class="cn-tile">
                                    <small>Sinal 0{{ $idx + 1 }}</small>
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
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="influenciar_dor" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · PONTO DE VIRADA</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-contrast">
                            <div class="cn-contrast-box cn-contrast-bad">
                                <h3>Sem acompanhamento especializado</h3>
                                <ul>
                                    @foreach($sem as $row)
                                        <li><span>✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="cn-contrast-box cn-contrast-good">
                                <h3>Com direção técnica · {{ $brand }}</h3>
                                <ul>
                                    @foreach($com as $row)
                                        <li><span>✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="cn-bridge">
                                <span>{{ $inf['ponte_solucao'] }}</span>
                                <a href="#servicos">Avançar para a solução ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · SOLUÇÃO EM CENA</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-cinema-grid">
                            @foreach($sec['items'] as $idx => $item)
                                <article class="cn-tile">
                                    <small>Frente 0{{ $idx + 1 }}</small>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['text'] }}</p>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-tile-action">{{ $pbSector['cta_principal'] }} →</a>
                                </article>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['processo']))
                            <div class="cn-filmstrip">
                                @foreach(array_slice($sec['extra']['processo'], 0, 3) as $idx => $step)
                                    <div class="cn-take">
                                        <strong>TAKE 0{{ $idx + 1 }}</strong>
                                        <h4>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h4>
                                        <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'property_showcase')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · VITRINE DE IMÓVEIS</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-stills">
                            @foreach($sec['items'] as $item)
                                <figure class="cn-still">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <figcaption>
                                        <small>{{ $item['tag'] ?? 'Exclusivo' }}</small>
                                        <strong>{{ $item['title'] }}</strong>
                                        <p>{{ $item['meta'] }}</p>
                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-tile-action">Solicitar ficha →</a>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="cn-capture">
                                <div>
                                    <span class="cn-kicker" style="margin-bottom:0.25rem;">Captação de Proprietários</span>
                                    <h3>Quer vender ou alugar seu imóvel em destaque?</h3>
                                    <p>Avaliação técnica, produção fotográfica cinematográfica e assessoria jurídica completa até a escritura.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · PORTFÓLIO SELECIONADO</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-stills">
                            @foreach($sec['items'] as $item)
                                <figure class="cn-still">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <figcaption>
                                        <small>{{ $item['meta'] }}</small>
                                        <strong>{{ $item['title'] }}</strong>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'insurances_convenios')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · CONVÊNIOS & ESTRUTURA</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-triptych">
                            @foreach($sec['items'] as $idx => $item)
                                <article class="cn-tile">
                                    <small>Estrutura 0{{ $idx + 1 }}</small>
                                    <h3>{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p>{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap cn-split">
                        <div class="cn-frame">
                            @if($aboutImg)
                                <img src="{{ $aboutImg }}" alt="{{ $brand }}" loading="lazy">
                            @endif
                            @if($councilBadge)
                                <span class="cn-frame-tag">{{ $councilBadge }}</span>
                            @endif
                        </div>
                        <div>
                            <span class="cn-kicker">ATO {{ $numStr }} · AUTORIDADE & DIREÇÃO</span>
                            <h2>{{ $ctx['sobre_titulo'] }}</h2>
                            <p class="cn-act-lead" style="margin-bottom:1rem;">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])
                                <p style="color:var(--cn-muted); font-size:0.92rem; line-height:1.75; margin:0; font-weight:300;">{{ $ctx['sobre_texto_2'] }}</p>
                            @endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="cn-credits">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div class="cn-credit">
                                            <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="cn-compliance">
                                    <strong style="color:var(--cn-gold);">Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }}
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · ÉTICA, SIGILO E ACOLHIMENTO (CFP)</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-triptych">
                            @foreach($sec['items'] as $idx => $eth)
                                <article class="cn-tile">
                                    <small>Compromisso 0{{ $idx + 1 }}</small>
                                    <h3>{{ $eth['title'] }}</h3>
                                    <p>{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · PROVA SOCIAL</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-quotes">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="cn-quote">
                                    <div class="cn-quote-stars">★★★★★</div>
                                    <p>“{{ $quote['text'] }}”</p>
                                    <footer>{{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO {{ $numStr }} · PERGUNTAS FREQUENTES</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        <div class="cn-faq">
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
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap cn-split">
                        <div>
                            <span class="cn-kicker">ATO FINAL · FORMULÁRIO DE BRIEFING</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                            <p style="color:var(--cn-ink); font-size:0.9rem;">{{ $address }}<br><span style="color:var(--cn-muted);">{{ $phone }} · {{ $email }}</span></p>
                        </div>
                        <form class="cn-form" onsubmit="event.preventDefault(); window.open('{{ $waLink }}', '_blank', 'noopener');">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e cidade/bairro" aria-label="Metragem e localização">
                            <button type="submit" class="cn-btn cn-btn-solid" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="cn-closing" data-section-type="map_location" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO FINAL · LOCALIZAÇÃO & AGENDAMENTO</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p>{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                        <div class="cn-hero-actions">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">{{ $pbSector['cta_final'] }}</a>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn">Abrir no Google Maps</a>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="cn-closing" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <span class="cn-kicker">ATO FINAL · {{ $councilBadge ?: mb_strtoupper($pbSector['label'], 'UTF-8') }}</span>
                        <h2>{{ $pbSector['cta_final'] }}</h2>
                        <p>{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                        <div class="cn-hero-actions">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">{{ $pbSector['cta_principal'] }}</a>
                            <a href="tel:{{ preg_replace('/\D+/', '', $phone) }}" class="cn-btn">{{ $phone }}</a>
                        </div>
                    </div>
                </section>
            @endif
            <!-- AI-SECTION:{{ $sec['id'] }}:end -->
        @endforeach
    </main>

    <!-- AI-SECTION:footer:start -->
    <footer class="cn-footer" data-section-type="footer">
        <div class="cn-wrap">
            <div class="cn-footer-grid">
                <div>
                    <strong>{{ $brand }}</strong>
                    <span>{{ $address }}</span>
                </div>
                <div>
                    <strong>Contato Direto</strong>
                    <span>{{ $phone }}<br>{{ $email }}</span>
                </div>
                <div>
                    <strong>Registro Profissional</strong>
                    <span>{{ $councilBadge ?: $pbSector['council']['label'] }}</span>
                </div>
            </div>
            <div class="cn-footer-legal">
                <span>{{ $pbSector['compliance'] ?: ($brand.' · Todos os direitos reservados.') }}</span>
                <span>© {{ date('Y') }} {{ $brand }}</span>
            </div>
        </div>
    </footer>
    <!-- AI-SECTION:footer:end -->

    @include('gerador-template.partials.playbook-intrinsic', ['waLink' => $waLink, 'brand' => $brand])

    <script>
        (function () {
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const media = document.getElementById('cnReelMedia');
            const frameImg = document.getElementById('cnReelFrame');
            const scenes = Array.from(document.querySelectorAll('[data-reel-scene]'));
            const content = document.getElementById('cnReelContent');
            const frames = @json($heroFrames);
            const bar = document.getElementById('cnReelBar');
            const tc = document.getElementById('cnReelTc');
            const sceneLbl = document.getElementById('cnReelSceneLabel');
            const hud = document.getElementById('cnSceneHud');
            const acts = document.querySelectorAll('[data-scene]');

            // Revelação cinematográfica dos atos abaixo da dobra (com fallback seguro para nunca ficar invisível)
            const revealTargets = Array.from(document.querySelectorAll('.cn-act .cn-wrap'));
            const revealVisible = () => {
                const limit = window.innerHeight + 140;
                revealTargets.forEach((el) => {
                    if (el.getBoundingClientRect().top < limit) {
                        el.classList.add('is-in');
                    }
                });
            };
            if (!reduced && 'IntersectionObserver' in window) {
                revealTargets.forEach((el) => el.classList.add('cn-act-reveal'));
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.01, rootMargin: '100px 0px' });
                revealTargets.forEach((el) => io.observe(el));
                revealVisible();
                window.addEventListener('scroll', revealVisible, { passive: true });
                setTimeout(() => revealTargets.forEach((el) => el.classList.add('is-in')), 1600);
            }

            const onScroll = () => {
                const max = Math.max(window.innerHeight * 0.95, 1);
                const p = Math.min(1, Math.max(0, window.scrollY / max));

                // Abertura anamórfica das barras letterbox no scroll
                if (!reduced) {
                    const lb = Math.round(32 - p * 18);
                    document.documentElement.style.setProperty('--cn-letterbox', lb + 'px');
                }

                if (!reduced && media) {
                    media.style.transform = `scale(${(1.16 - p * 0.12).toFixed(3)}) translateY(${(-p * 28).toFixed(1)}px)`;
                    media.style.filter = `brightness(${(0.36 + p * 0.16).toFixed(2)}) contrast(1.14)`;
                }

                if (!reduced && scenes.length > 0) {
                    const activeIdx = Math.min(scenes.length - 1, Math.floor(p * scenes.length));
                    scenes.forEach((el, idx) => {
                        el.classList.toggle('is-active', idx === activeIdx);
                        const dir = idx % 2 === 0 ? 1 : -1;
                        el.style.transform = `scale(${(1.18 - p * 0.14).toFixed(3)}) translate3d(${(dir * (p - 0.5) * 32).toFixed(1)}px, ${(-p * 24).toFixed(1)}px, 0)`;
                    });
                    if (sceneLbl) {
                        const pad = (n) => String(n).padStart(2, '0');
                        sceneLbl.textContent = `CENA ${pad(activeIdx + 1)}/${pad(scenes.length)}`;
                    }
                }

                if (!reduced && content) {
                    content.style.transform = `translateY(${(-p * 22).toFixed(1)}px)`;
                }

                if (!reduced && frameImg && Array.isArray(frames) && frames.length > 1) {
                    const idx = Math.min(frames.length - 1, Math.floor(p * frames.length));
                    if (frameImg.getAttribute('src') !== frames[idx]) {
                        frameImg.setAttribute('src', frames[idx]);
                    }
                }

                if (bar) bar.style.width = Math.round(12 + p * 88) + '%';
                if (tc) {
                    const totalFrames = Math.round(p * 24 * 8);
                    const secs = String(Math.floor(totalFrames / 24)).padStart(2, '0');
                    const fr = String(totalFrames % 24).padStart(2, '0');
                    tc.textContent = `00:${secs}:${fr}`;
                }

                if (hud && acts.length) {
                    let current = acts[0].dataset.scene;
                    acts.forEach((el) => {
                        if (el.getBoundingClientRect().top < window.innerHeight * 0.5) {
                            current = el.dataset.scene;
                        }
                    });
                    hud.textContent = current;
                }
            };

            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>
</body>
</html>
