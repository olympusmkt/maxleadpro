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

    $accentDark = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#D4B475', true);
    $accentContrast = \App\Services\TemplateGeneratorService::contrastColor($accentDark);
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --gs-bg: #0A0C0B;
            --gs-surface: #111513;
            --gs-surface-2: #171D1A;
            --gs-ink: #F4F2EC;
            --gs-muted: #98A09B;
            --gs-line: rgba(244, 242, 236, 0.11);
            --gs-gold: {{ $accentDark }};
            --gs-gold-contrast: {{ $accentContrast }};
            --pb-accent: var(--gs-gold);
            --font-display: 'Syne', system-ui, sans-serif;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--gs-bg);
            color: var(--gs-ink);
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        img { max-width: 100%; display: block; }
        .gs-wrap { max-width: 1260px; margin: 0 auto; padding: 0 clamp(1.25rem, 3.5vw, 2.75rem); }

        /* Top Scroll Progress Line */
        .gs-progress {
            position: fixed; top: 0; left: 0; right: 0; height: 2px; z-index: 60;
            background: var(--gs-gold); transform-origin: left center; transform: scaleX(0);
            pointer-events: none; will-change: transform;
        }

        /* Header */
        .gs-nav {
            position: sticky; top: 0; z-index: 50;
            background: rgba(10, 12, 11, 0.84);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--gs-line);
        }
        .gs-nav-in {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1.5rem; padding: 0.95rem 0;
        }
        .gs-brand {
            font-family: var(--font-display); font-size: 1.24rem; font-weight: 700;
            letter-spacing: -0.02em; color: #FFFFFF; text-decoration: none;
        }
        .gs-brand small {
            display: block; font-family: var(--font-body); font-size: 0.68rem; font-weight: 500;
            color: var(--gs-muted); margin-top: 1px;
        }
        .gs-links { display: flex; gap: 1.65rem; align-items: center; }
        .gs-links a { font-size: 0.8rem; font-weight: 500; color: var(--gs-muted); text-decoration: none; transition: color .2s ease; }
        .gs-links a:hover { color: var(--gs-gold); }

        /* Tactile Buttons */
        .gs-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            padding: 0.9rem 1.7rem; border-radius: 999px;
            background: var(--gs-gold); color: var(--gs-gold-contrast);
            border: 1px solid var(--gs-gold);
            font-size: 0.82rem; font-weight: 700; text-decoration: none; cursor: pointer;
            transition: filter .25s ease, background .25s ease, color .25s ease;
            will-change: transform;
        }
        .gs-btn:hover { filter: brightness(1.08); }
        .gs-btn-ghost { background: transparent; color: #FFFFFF; border-color: rgba(244, 242, 236, 0.28); }
        .gs-btn-ghost:hover { background: rgba(244, 242, 236, 0.1); border-color: #FFFFFF; }

        /* 1. HERO — Kinetic Display + Expanding Media Frame */
        .gs-hero { padding: clamp(3rem, 6vw, 5.2rem) 0 clamp(3.5rem, 6.5vw, 5.5rem); border-bottom: 1px solid var(--gs-line); }
        .gs-hero-top {
            display: grid; grid-template-columns: 1.25fr 0.75fr; gap: clamp(2rem, 4.5vw, 4rem);
            align-items: end; margin-bottom: clamp(2.4rem, 4.5vw, 3.6rem);
        }
        .gs-pill {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.38rem 0.9rem; border-radius: 999px;
            border: 1px solid var(--gs-line); background: rgba(255,255,255,0.03);
            font-size: 0.74rem; font-weight: 600; color: var(--gs-gold); margin-bottom: 1.25rem;
        }
        .gs-hero h1 {
            font-family: var(--font-display); font-weight: 700;
            font-size: clamp(2.6rem, 5.8vw, 5.2rem);
            line-height: 0.98; letter-spacing: -0.035em;
            margin: 0; color: #FFFFFF;
        }
        .gs-mask { display: block; overflow: hidden; padding-bottom: 0.06em; }
        .gs-mask-in { display: block; will-change: transform, opacity; }
        .gs-hero-sub { font-size: 1.02rem; line-height: 1.76; color: var(--gs-muted); margin: 0 0 1.75rem; }
        .gs-hero-actions { display: flex; gap: 0.85rem; flex-wrap: wrap; }

        .gs-hero-stage {
            position: relative; border-radius: 24px; overflow: hidden;
            aspect-ratio: 21 / 9; background: var(--gs-surface);
            border: 1px solid var(--gs-line);
            will-change: clip-path, transform;
        }
        .gs-hero-stage::after {
            content: ''; position: absolute; inset: 0; z-index: 1; pointer-events: none;
            background:
                radial-gradient(ellipse 85% 75% at 50% 45%, transparent 45%, rgba(10,12,11,0.72) 100%),
                linear-gradient(to top, rgba(10,12,11,0.92) 0%, rgba(10,12,11,0.18) 42%, rgba(10,12,11,0.35) 100%);
        }
        .gs-hero-stage img {
            width: 100%; height: 118%; object-fit: cover;
            transform: translateY(-9%) scale(1.08);
            filter: brightness(0.76) contrast(1.06);
            will-change: transform;
        }
        .gs-hero-stage-bar {
            position: absolute; left: 0; right: 0; bottom: 0; z-index: 2;
            padding: 1.5rem 2rem;
            background: linear-gradient(to top, rgba(10,12,11,0.92), transparent);
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;
        }
        .gs-hero-stage-bar strong {
            display: block; font-family: var(--font-display); font-size: 1.65rem; font-weight: 700;
            color: var(--gs-gold); line-height: 1.05;
        }
        .gs-hero-stage-bar span { display: block; font-size: 0.78rem; color: rgba(244,242,236,0.78); margin-top: 0.2rem; }

        /* Sections */
        .gs-sec { padding: clamp(4.5rem, 8vw, 7rem) 0; border-bottom: 1px solid var(--gs-line); }
        .gs-sec-head {
            display: grid; grid-template-columns: 0.45fr 0.55fr;
            gap: clamp(1.5rem, 4vw, 3.5rem); align-items: end;
            margin-bottom: clamp(2.4rem, 4.5vw, 3.8rem);
        }
        .gs-sec h2 {
            font-family: var(--font-display); font-weight: 700;
            font-size: clamp(2rem, 3.9vw, 3.35rem); line-height: 1.04; letter-spacing: -0.03em;
            margin: 0; color: #FFFFFF;
        }
        .gs-lead { margin: 0; font-size: 0.99rem; line-height: 1.76; color: var(--gs-muted); max-width: 580px; }

        /* 2. DOR — Sticky Left + Asymmetric Right Stack */
        .gs-pain-split { display: grid; grid-template-columns: 0.42fr 0.58fr; gap: clamp(2rem, 5vw, 4.5rem); align-items: start; }
        .gs-pain-sticky { position: sticky; top: 104px; }
        .gs-pain-list { border-top: 1px solid var(--gs-line); }
        .gs-pain-row { padding: clamp(1.8rem, 3.2vw, 2.5rem) 0; border-bottom: 1px solid var(--gs-line); }
        .gs-pain-row h3 { font-family: var(--font-display); font-size: clamp(1.38rem, 2.1vw, 1.8rem); font-weight: 600; margin: 0 0 0.55rem; color: #FFFFFF; line-height: 1.18; }
        .gs-pain-row p { margin: 0; font-size: 0.95rem; line-height: 1.74; color: var(--gs-muted); }

        /* 3. INFLUENCIAR A DOR — Split with Scroll-Drawn Spine */
        .gs-compare {
            position: relative;
            display: grid; grid-template-columns: 1fr 1fr;
            border-top: 1px solid var(--gs-line); border-bottom: 1px solid var(--gs-line);
            background: var(--gs-surface);
        }
        .gs-compare-spine {
            position: absolute; left: 50%; top: 0; bottom: 0; width: 1.5px;
            background: var(--gs-gold); transform-origin: top center;
        }
        .gs-compare-col { padding: clamp(2rem, 4vw, 3.2rem); }
        .gs-compare-col.is-good { background: rgba(255,255,255,0.025); }
        .gs-compare-tag {
            font-size: 0.78rem; font-weight: 700; display: block;
            padding-bottom: 0.85rem; margin-bottom: 1.4rem; border-bottom: 1px solid var(--gs-line);
        }
        .gs-compare-col.is-bad .gs-compare-tag { color: #F2A2A2; }
        .gs-compare-col.is-good .gs-compare-tag { color: var(--gs-gold); }
        .gs-compare-col ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 1rem; }
        .gs-compare-col li { display: grid; grid-template-columns: 20px 1fr; gap: 0.75rem; font-size: 0.95rem; line-height: 1.66; color: rgba(244,242,236,0.88); }
        .gs-bridge {
            margin-top: 2rem; padding: 1.5rem 2rem; border-radius: 16px;
            background: var(--gs-surface); border-left: 3px solid var(--gs-gold);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
            font-size: 1.05rem; color: #FFFFFF;
        }

        /* 4. SOLUÇÃO — PINNED HORIZONTAL SCROLL TRACK (Desktop) / Clean Stack (Mobile) */
        .gs-h-section {
            padding: clamp(4.2rem, 7vw, 6.2rem) 0;
            border-bottom: 1px solid var(--gs-line);
            overflow: hidden;
        }
        .gs-h-viewport { overflow: hidden; }
        .gs-h-track {
            display: flex; gap: 1.5rem;
            padding: 0 clamp(1.25rem, 3.5vw, 2.75rem);
            will-change: transform;
        }
        .gs-h-card {
            flex: 0 0 min(440px, 78vw);
            background: linear-gradient(160deg, var(--gs-surface-2), var(--gs-surface));
            border: 1px solid var(--gs-line); border-radius: 22px;
            padding: clamp(1.9rem, 3vw, 2.5rem);
            display: flex; flex-direction: column; justify-content: space-between; gap: 1.6rem;
            min-height: 310px;
            transition: border-color .28s ease;
        }
        .gs-h-card:hover { border-color: var(--gs-gold); }
        .gs-h-card h3 { font-family: var(--font-display); font-size: 1.55rem; font-weight: 700; margin: 0 0 0.65rem; color: #FFFFFF; line-height: 1.15; }
        .gs-h-card p { margin: 0; font-size: 0.94rem; line-height: 1.72; color: var(--gs-muted); }
        .gs-h-bar-wrap { margin-top: 2rem; }
        .gs-h-bar-rail { height: 2px; background: var(--gs-line); overflow: hidden; }
        .gs-h-bar-fill { height: 100%; width: 100%; background: var(--gs-gold); transform-origin: left center; transform: scaleX(0.15); }

        /* Process SVG Draw */
        .gs-process { margin-top: clamp(3.2rem, 5.5vw, 4.8rem); }
        .gs-process-svg { width: 100%; height: 28px; display: block; margin-bottom: 1.4rem; overflow: visible; }
        .gs-process-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .gs-process-step h4 { font-family: var(--font-display); font-size: 1.28rem; font-weight: 700; margin: 0 0 0.5rem; color: #FFFFFF; }
        .gs-process-step p { margin: 0; font-size: 0.92rem; line-height: 1.7; color: var(--gs-muted); }

        /* 5. AUTORIDADE — SVG Vertical Accent + Parallax Photo */
        .gs-about-grid { display: grid; grid-template-columns: 0.88fr 1.12fr; gap: clamp(2rem, 5vw, 4.5rem); align-items: center; }
        .gs-about-media { border-radius: 22px; overflow: hidden; aspect-ratio: 4 / 4.5; border: 1px solid var(--gs-line); }
        .gs-about-media img { width: 100%; height: 114%; object-fit: cover; transform: translateY(-7%) scale(1.06); will-change: transform; }
        .gs-diff-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.1rem; margin: 1.7rem 0; padding-top: 1.5rem; border-top: 1px solid var(--gs-line); }
        .gs-diff-item strong { display: block; font-size: 0.92rem; color: #FFFFFF; margin-bottom: 0.25rem; }
        .gs-diff-item span { font-size: 0.84rem; color: var(--gs-muted); line-height: 1.58; }
        .gs-compliance { padding: 1.05rem 1.3rem; border-radius: 12px; border-left: 3px solid var(--gs-gold); background: var(--gs-surface); font-size: 0.84rem; color: var(--gs-muted); line-height: 1.66; }

        /* Grids 3 */
        .gs-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .gs-card {
            margin: 0; background: var(--gs-surface); border: 1px solid var(--gs-line);
            border-radius: 18px; padding: 1.85rem;
            display: flex; flex-direction: column; justify-content: space-between; gap: 1.2rem;
        }
        .gs-media-card { padding: 0; overflow: hidden; }
        .gs-media-box { aspect-ratio: 16 / 10; overflow: hidden; background: #050706; }
        .gs-media-box img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(0.22, 1, 0.36, 1); }
        .gs-media-card:hover .gs-media-box img { transform: scale(1.06); }
        .gs-media-cap { padding: 1.35rem 1.5rem 1.6rem; }
        .gs-media-cap small { font-size: 0.72rem; font-weight: 700; color: var(--gs-gold); }
        .gs-media-cap strong { display: block; font-family: var(--font-display); font-size: 1.26rem; font-weight: 700; margin: 0.3rem 0 0.4rem; color: #FFFFFF; }
        .gs-quote p { margin: 0; font-size: 1.02rem; line-height: 1.68; color: rgba(244,242,236,0.9); }
        .gs-quote footer { font-size: 0.76rem; font-weight: 600; color: var(--gs-gold); border-top: 1px solid var(--gs-line); padding-top: 0.85rem; }
        .gs-capture {
            margin-top: 2rem; padding: 2rem 2.3rem; border-radius: 18px;
            background: var(--gs-surface-2); border: 1px solid var(--gs-line);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .gs-capture h3 { font-family: var(--font-display); font-size: 1.65rem; font-weight: 700; margin: 0 0 0.35rem; color: #FFFFFF; }
        .gs-capture p { margin: 0; color: var(--gs-muted); font-size: 0.92rem; max-width: 580px; }

        /* FAQ */
        .gs-faq { border-top: 1px solid var(--gs-line); }
        .gs-faq details { border-bottom: 1px solid var(--gs-line); padding: 1.3rem 0; }
        .gs-faq summary { font-family: var(--font-display); font-size: clamp(1.15rem, 1.8vw, 1.42rem); font-weight: 600; color: #FFFFFF; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .gs-faq summary::-webkit-details-marker { display: none; }
        .gs-faq summary::after { content: '+'; color: var(--gs-gold); font-size: 1.25rem; }
        .gs-faq details[open] summary::after { content: '—'; }
        .gs-faq p { margin: 0.85rem 0 0; color: var(--gs-muted); font-size: 0.94rem; line-height: 1.74; max-width: 780px; }

        /* Briefing / CTA / Footer */
        .gs-briefing-grid { display: grid; grid-template-columns: 0.92fr 1.08fr; gap: 3rem; align-items: start; }
        .gs-form { display: grid; gap: 1rem; background: var(--gs-surface); border: 1px solid var(--gs-line); border-radius: 18px; padding: 2rem; }
        .gs-form input { width: 100%; padding: 0.9rem 1rem; border: 1px solid var(--gs-line); border-radius: 10px; background: var(--gs-bg); color: #FFFFFF; font-family: var(--font-body); font-size: 0.92rem; }
        .gs-cta-flex { display: flex; justify-content: space-between; align-items: flex-end; gap: 2rem; flex-wrap: wrap; }
        .gs-footer { background: #060706; color: var(--gs-muted); padding: 3.4rem 0 2.5rem; }
        .gs-footer-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--gs-line); }
        .gs-footer strong { display: block; font-family: var(--font-display); font-size: 1.2rem; font-weight: 700; color: #FFFFFF; margin-bottom: 0.45rem; }
        .gs-footer span { font-size: 0.86rem; line-height: 1.66; display: block; }
        .gs-footer-legal { padding-top: 1.35rem; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; font-size: 0.76rem; color: rgba(152,160,155,0.62); }

        @media (max-width: 960px) {
            .gs-links { display: none; }
            .gs-hero-top, .gs-sec-head, .gs-pain-split, .gs-compare,
            .gs-process-grid, .gs-about-grid, .gs-grid-3, .gs-briefing-grid, .gs-footer-grid { grid-template-columns: 1fr; }
            .gs-pain-sticky { position: static; }
            .gs-compare-spine { display: none; }
            .gs-hero-stage { aspect-ratio: 4 / 3; }
            .gs-hero-stage-bar { position: static; background: var(--gs-surface); grid-template-columns: 1fr; gap: 0.85rem; }
            .gs-h-track { flex-direction: column; }
            .gs-h-card { flex: 1 1 auto; min-height: auto; }
            .gs-diff-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-gsap" data-style-label="ESTILO GSAP 3 + SCROLLTRIGGER" data-flagship="5k">
    <a class="pb-skip-link" href="#conteudo-principal">Ir para o conteúdo principal</a>
    <div class="gs-progress" id="gsProgress" aria-hidden="true"></div>

    <!-- AI-SECTION:header:start -->
    <header class="gs-nav">
        <div class="gs-wrap gs-nav-in">
            <a href="#inicio" class="gs-brand">
                {{ $brand }}
                <small>{{ $councilBadge ?: $pbSector['label'] }}</small>
            </a>
            <nav class="gs-links" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn gs-magnetic">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>
    <!-- AI-SECTION:header:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="gs-hero" data-section-type="hero" data-section-order="1">
            <div class="gs-wrap">
                <div class="gs-hero-top">
                    <div>
                        <span class="gs-pill">{{ $pbSector['label'] }}@if($councilBadge) · {{ $councilBadge }}@endif</span>
                        <h1>
                            <span class="gs-mask"><span class="gs-mask-in">{{ $ctx['hero_title'] }}</span></span>
                        </h1>
                    </div>
                    <div class="gs-hero-fade">
                        <p class="gs-hero-sub">{{ $ctx['hero_subtitle'] }}</p>
                        <div class="gs-hero-actions">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn gs-magnetic">{{ $pbSector['cta_principal'] }} →</a>
                            <a href="#servicos" class="gs-btn gs-btn-ghost">{{ $pbSector['cta_secundario'] ?? 'Ver especialidades' }}</a>
                        </div>
                    </div>
                </div>

                <div class="gs-hero-stage" id="gsHeroStage">
                    @if(!empty($ctx['hero_video_url']))
                        <video src="{{ $ctx['hero_video_url'] }}" autoplay muted loop playsinline poster="{{ $ctx['hero_poster_url'] ?? ($heroImg ?: '') }}" id="gsHeroImg" style="width:100%;height:118%;object-fit:cover;transform:translateY(-9%) scale(1.08);filter:brightness(0.76) contrast(1.06);"></video>
                    @elseif($heroImg)
                        <img src="{{ $heroImg }}" alt="{{ $brand }}" id="gsHeroImg">
                    @endif
                    <div class="gs-hero-stage-bar">
                        @foreach(array_slice($ctx['proof_highlights'] ?? [], 0, 3) as $hl)
                            <div>
                                <strong>{{ $hl['value'] }}</strong>
                                <span>{{ $hl['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'dor')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="dor" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap gs-pain-split">
                        <div class="gs-pain-sticky">
                            <h2 style="margin-bottom:0.9rem;">{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="gs-pain-list">
                            @foreach($sec['items'] as $pain)
                                <article class="gs-pain-row gs-reveal">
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
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="influenciar_dor" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="gs-compare" id="gsCompare">
                            <span class="gs-compare-spine" id="gsCompareSpine" aria-hidden="true"></span>
                            <div class="gs-compare-col is-bad">
                                <span class="gs-compare-tag">Sem acompanhamento especializado</span>
                                <ul>
                                    @foreach($sem as $row)
                                        <li><span style="color:#F2A2A2;">✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="gs-compare-col is-good">
                                <span class="gs-compare-tag">Com {{ $brand }}</span>
                                <ul>
                                    @foreach($com as $row)
                                        <li><span style="color:var(--gs-gold);">✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="gs-bridge">
                                <span>{{ $inf['ponte_solucao'] }}</span>
                                <a href="#servicos" class="gs-btn gs-magnetic">Conhecer a solução ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                <section id="{{ $sec['id'] }}" class="gs-h-section" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                    </div>

                    <div class="gs-h-viewport" id="gsHViewport">
                        <div class="gs-h-track" id="gsHTrack">
                            @foreach($sec['items'] as $item)
                                <article class="gs-h-card">
                                    <div>
                                        <h3>{{ $item['title'] }}</h3>
                                        <p>{{ $item['text'] }}</p>
                                    </div>
                                    <div>
                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="font-size:0.82rem; font-weight:700; color:var(--gs-gold); text-decoration:none;">{{ $pbSector['cta_principal'] }} →</a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div class="gs-wrap">
                        <div class="gs-h-bar-wrap" aria-hidden="true">
                            <div class="gs-h-bar-rail"><div class="gs-h-bar-fill" id="gsHBarFill"></div></div>
                        </div>

                        @if(!empty($sec['extra']['processo']))
                            <div class="gs-process" id="gsProcessWrap">
                                <svg class="gs-process-svg" viewBox="0 0 1200 28" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M 0 14 Q 300 2, 600 14 T 1200 14" fill="none" stroke="rgba(244,242,236,0.12)" stroke-width="1.5" />
                                    <path id="gsProcessPath" d="M 0 14 Q 300 2, 600 14 T 1200 14" fill="none" stroke="{{ $accentDark }}" stroke-width="2.5" />
                                </svg>
                                <div class="gs-process-grid">
                                    @foreach(array_slice($sec['extra']['processo'], 0, 3) as $step)
                                        <div class="gs-process-step">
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
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="gs-grid-3">
                            @foreach($sec['items'] as $item)
                                <figure class="gs-card gs-media-card gs-reveal">
                                    <div class="gs-media-box">@if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">@endif</div>
                                    <figcaption class="gs-media-cap">
                                        <small>{{ $item['tag'] ?? 'Destaque' }}</small>
                                        <strong>{{ $item['title'] }}</strong>
                                        <div style="font-size:0.86rem; color:var(--gs-muted); margin-bottom:0.85rem;">{{ $item['meta'] }}</div>
                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="font-size:0.8rem; font-weight:700; color:var(--gs-gold); text-decoration:none;">Solicitar ficha →</a>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="gs-capture">
                                <div>
                                    <span style="font-size:0.74rem; font-weight:700; color:var(--gs-gold); display:block; margin-bottom:0.35rem;">Captação de Proprietários</span>
                                    <h3>Quer vender ou alugar seu imóvel com segurança?</h3>
                                    <p>Avaliação técnica de mercado, produção fotográfica profissional e assessoria documental completa.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn gs-magnetic">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="gs-grid-3">
                            @foreach($sec['items'] as $item)
                                <figure class="gs-card gs-media-card gs-reveal">
                                    <div class="gs-media-box">@if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">@endif</div>
                                    <figcaption class="gs-media-cap"><small>{{ $item['meta'] }}</small><strong>{{ $item['title'] }}</strong></figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'insurances_convenios')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="gs-grid-3">
                            @foreach($sec['items'] as $item)
                                <article class="gs-card gs-reveal">
                                    <h3 style="font-family:var(--font-display); font-size:1.3rem; font-weight:700; margin:0; color:#FFFFFF;">{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p style="margin:0; font-size:0.92rem; line-height:1.7; color:var(--gs-muted);">{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap gs-about-grid">
                        <div class="gs-about-media" id="gsAboutMedia">
                            @if($aboutImg)<img src="{{ $aboutImg }}" alt="{{ $brand }}" id="gsAboutImg" loading="lazy">@endif
                        </div>
                        <div>
                            <h2 style="margin-bottom:1rem;">{{ $ctx['sobre_titulo'] }}</h2>
                            <p class="gs-lead" style="margin-bottom:0.95rem;">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])<p style="font-size:0.94rem; line-height:1.76; color:var(--gs-muted); margin:0;">{{ $ctx['sobre_texto_2'] }}</p>@endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="gs-diff-grid">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div class="gs-diff-item">
                                            <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="gs-compliance">
                                    <strong style="color:#FFFFFF;">Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }}@if($councilBadge) · {{ $councilBadge }}.@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="gs-grid-3">
                            @foreach($sec['items'] as $eth)
                                <article class="gs-card gs-reveal">
                                    <h3 style="font-family:var(--font-display); font-size:1.3rem; font-weight:700; margin:0; color:#FFFFFF;">{{ $eth['title'] }}</h3>
                                    <p style="margin:0; font-size:0.92rem; line-height:1.7; color:var(--gs-muted);">{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="gs-grid-3">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="gs-card gs-quote gs-reveal">
                                    <p>“{{ $quote['text'] }}”</p>
                                    <footer>★★★★★ · {{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-sec-head">
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="gs-faq">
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
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap gs-briefing-grid">
                        <div>
                            <span style="font-size:0.78rem; font-weight:700; color:var(--gs-gold); display:block; margin-bottom:0.5rem;">Formulário de Briefing</span>
                            <h2 style="margin-bottom:0.85rem;">{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                            <p style="margin-top:1.4rem; font-size:0.92rem; color:#FFFFFF;"><strong>{{ $address }}</strong><br><span style="color:var(--gs-muted);">{{ $phone }} · {{ $email }}</span></p>
                        </div>
                        <form class="gs-form" onsubmit="return window.__pbSubmitBriefing ? window.__pbSubmitBriefing(event, this, '{{ $waLink }}') : (event.preventDefault(), window.open('{{ $waLink }}', '_blank', 'noopener'));">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e bairro/cidade" aria-label="Metragem e localização">
                            <button type="submit" class="gs-btn gs-magnetic" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap gs-cta-flex">
                        <div>
                            <h2 style="margin-bottom:0.85rem;">{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn gs-magnetic">{{ $pbSector['cta_final'] }} →</a>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn gs-btn-ghost">Abrir no Mapa</a>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap gs-cta-flex">
                        <div>
                            <h2 style="margin-bottom:0.85rem;">{{ $pbSector['cta_final'] }}</h2>
                            <p class="gs-lead">{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn gs-magnetic">{{ $pbSector['cta_principal'] }} →</a>
                            @if(preg_replace('/\D+/', '', (string) $phone) !== '')
                                <a href="tel:{{ preg_replace('/\D+/', '', (string) $phone) }}" class="gs-btn gs-btn-ghost">{{ $phone }}</a>
                            @endif
                        </div>
                    </div>
                </section>
            @endif
            <!-- AI-SECTION:{{ $sec['id'] }}:end -->
        @endforeach
    </main>

    <!-- AI-SECTION:footer:start -->
    <footer class="gs-footer" data-section-type="footer">
        <div class="gs-wrap">
            <div class="gs-footer-grid">
                <div><strong>{{ $brand }}</strong><span>{{ $address }}</span></div>
                <div><strong>Atendimento</strong><span>{{ $phone }}<br>{{ $email }}</span></div>
                <div><strong>Registro Profissional</strong><span>{{ $councilBadge ?: $pbSector['council']['label'] }}</span></div>
            </div>
            <div class="gs-footer-legal">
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
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) return;

            const initGsap = () => {
                if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
                gsap.registerPlugin(ScrollTrigger);

                gsap.context(() => {
                    // 1. Global Scroll Progress
                    gsap.to('#gsProgress', {
                        scaleX: 1, ease: 'none',
                        scrollTrigger: { trigger: document.body, start: 'top top', end: 'bottom bottom', scrub: 0.2 },
                    });

                    // 2. Hero Kinetic Mask + Expanding Stage Scrub
                    gsap.timeline({ defaults: { ease: 'power3.out' } })
                        .from('.gs-mask-in', { yPercent: 108, duration: 0.95 })
                        .from('.gs-hero-fade', { y: 22, opacity: 0, duration: 0.72 }, '-=0.55')
                        .from('#gsHeroStage', { clipPath: 'inset(10% 4% 0% 4% round 24px)', opacity: 0, duration: 1.0 }, '-=0.65');

                    const heroImg = document.getElementById('gsHeroImg');
                    if (heroImg) {
                        gsap.to(heroImg, {
                            yPercent: 12, scale: 1.0, ease: 'none',
                            scrollTrigger: { trigger: '#gsHeroStage', start: 'top bottom', end: 'bottom top', scrub: true },
                        });
                    }

                    // 3. Compare Spine Draw
                    const spine = document.getElementById('gsCompareSpine');
                    if (spine) {
                        gsap.from(spine, {
                            scaleY: 0, ease: 'none',
                            scrollTrigger: { trigger: '#gsCompare', start: 'top 80%', end: 'bottom 65%', scrub: 0.5 },
                        });
                    }

                    // 4. Desktop-Only Pinned Horizontal Track for Solução
                    const mm = gsap.matchMedia();
                    mm.add('(min-width: 960px)', () => {
                        const track = document.getElementById('gsHTrack');
                        const viewport = document.getElementById('gsHViewport');
                        const barFill = document.getElementById('gsHBarFill');
                        if (track && viewport) {
                            const getDistance = () => Math.max(0, track.scrollWidth - viewport.clientWidth + 48);
                            if (getDistance() > 40) {
                                gsap.to(track, {
                                    x: () => -getDistance(),
                                    ease: 'none',
                                    scrollTrigger: {
                                        trigger: '#servicos',
                                        start: 'top 10%',
                                        end: () => '+=' + Math.round(getDistance() * 1.15),
                                        pin: true,
                                        scrub: 0.8,
                                        invalidateOnRefresh: true,
                                        onUpdate: (self) => {
                                            if (barFill) gsap.set(barFill, { scaleX: Math.max(0.12, self.progress) });
                                        },
                                    },
                                });
                            }
                        }
                    });

                    // 5. Organic SVG Process Wave Draw
                    const procPath = document.getElementById('gsProcessPath');
                    if (procPath && typeof procPath.getTotalLength === 'function') {
                        const len = procPath.getTotalLength();
                        gsap.set(procPath, { strokeDasharray: len, strokeDashoffset: len });
                        gsap.to(procPath, {
                            strokeDashoffset: 0, ease: 'none',
                            scrollTrigger: { trigger: '#gsProcessWrap', start: 'top 82%', end: 'bottom 65%', scrub: 0.6 },
                        });
                    }

                    // 6. Authority Photo Parallax + Unmask
                    const aboutMedia = document.getElementById('gsAboutMedia');
                    const aboutImg = document.getElementById('gsAboutImg');
                    if (aboutMedia) {
                        gsap.from(aboutMedia, {
                            clipPath: 'inset(12% 0% 0% 0%)', opacity: 0, duration: 0.9, ease: 'power3.out',
                            scrollTrigger: { trigger: aboutMedia, start: 'top 82%', once: true },
                        });
                    }
                    if (aboutImg) {
                        gsap.to(aboutImg, {
                            yPercent: 10, scale: 1.0, ease: 'none',
                            scrollTrigger: { trigger: '#gsAboutMedia', start: 'top bottom', end: 'bottom top', scrub: true },
                        });
                    }

                    // 7. Reveals
                    gsap.utils.toArray('.gs-reveal').forEach((el, i) => {
                        gsap.from(el, {
                            y: 22, opacity: 0, duration: 0.68, delay: (i % 3) * 0.06, ease: 'power2.out',
                            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
                        });
                    });

                    // 8. Desktop-Only Magnetic Buttons
                    mm.add('(min-width: 960px) and (pointer: fine)', () => {
                        document.querySelectorAll('.gs-magnetic').forEach((btn) => {
                            btn.addEventListener('mousemove', (e) => {
                                const r = btn.getBoundingClientRect();
                                gsap.to(btn, { x: (e.clientX - r.left - r.width / 2) * 0.16, y: (e.clientY - r.top - r.height / 2) * 0.16, duration: 0.3, ease: 'power2.out' });
                            });
                            btn.addEventListener('mouseleave', () => gsap.to(btn, { x: 0, y: 0, duration: 0.45, ease: 'elastic.out(1, 0.5)' }));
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
