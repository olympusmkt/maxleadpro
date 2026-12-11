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
    $scrubScenes = array_values(array_unique(array_filter(array_merge(
        [$heroImg, $aboutImg, $servicesImg],
        is_array($ctx['gallery_images'] ?? null) ? array_slice($ctx['gallery_images'], 0, 2) : []
    ))));
    if (count($scrubScenes) < 2 && $heroImg) {
        $scrubScenes = [$heroImg, $heroImg];
    }
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — {{ $pbSector['label'] }} · Mouse-Scrub</title>
    <meta name="description" content="{{ $ctx['hero_subtitle'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --ms-crimson: #E05A5A;
            --ms-rose: #F8B4B4;
            --ms-accent: {{ $pbSector['accent'] ?: '#E05A5A' }};
            --pb-accent: var(--ms-crimson);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            font-family: 'Inter', system-ui, sans-serif;
            background: #0A080C;
            color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        img { max-width: 100%; display: block; }
        .ms-wrap { max-width: 1140px; margin: 0 auto; padding: 0 clamp(1.25rem, 3.2vw, 2.5rem); }

        /* Fixed Mouse-Scrub Multi-Scene Backdrop */
        .ms-backdrop { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
        .ms-bg-media, .ms-bg-scene {
            position: absolute; inset: -7%; width: 114%; height: 114%;
            object-fit: cover; background-size: cover; background-position: center;
            filter: brightness(0.42) contrast(1.12);
            transition: transform .14s ease-out, opacity .35s ease-out;
            will-change: transform, opacity;
        }
        .ms-bg-scene { opacity: 0; }
        .ms-bg-scene.is-active { opacity: 1; }
        .ms-beam {
            position: absolute; inset: 0;
            background:
                radial-gradient(560px 560px at var(--mx, 50%) var(--my, 45%), color-mix(in srgb, var(--ms-accent) 34%, transparent), transparent 65%),
                linear-gradient(to bottom, rgba(10,8,12,0.52), rgba(10,8,12,0.74));
        }
        .ms-hero-mid { will-change: transform; transition: transform .18s ease-out; }
        .ms-scrub-bar { cursor: ew-resize; user-select: none; }
        .ms-scrub-dots { display: inline-flex; gap: 6px; align-items: center; }
        .ms-scrub-dot {
            width: 24px; height: 6px; border-radius: 999px; border: 0; padding: 0;
            background: rgba(255,255,255,0.22); cursor: pointer; transition: background .2s ease, width .2s ease;
        }
        .ms-scrub-dot.active { background: var(--ms-rose); width: 34px; }

        .ms-layer { position: relative; z-index: 2; }

        /* 1. Hero Window over Mouse-Scrub Backdrop */
        .ms-hero {
            min-height: 100vh; display: flex; flex-direction: column; justify-content: space-between;
            padding: 1.5rem 0 2.2rem;
        }
        .ms-top { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .ms-brand { font-family: 'Fraunces', Georgia, serif; font-size: 1.32rem; font-weight: 600; color: #fff; text-decoration: none; }
        .ms-nav { display: flex; gap: 1.5rem; }
        .ms-nav a { font-size: 0.78rem; font-weight: 600; color: rgba(255,255,255,0.76); text-decoration: none; transition: color .2s ease; }
        .ms-nav a:hover { color: var(--ms-rose); }
        .ms-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.82rem 1.6rem; border-radius: 999px;
            background: var(--ms-crimson); color: #fff; text-decoration: none;
            font-weight: 700; font-size: 0.82rem; border: 1px solid var(--ms-crimson);
            cursor: pointer; transition: transform .2s ease, background .2s ease;
        }
        .ms-btn:hover { background: #C94848; border-color: #C94848; transform: translateY(-1px); }
        .ms-btn-outline { background: transparent; color: #fff; border-color: rgba(255,255,255,0.35); }
        .ms-btn-outline:hover { background: rgba(255,255,255,0.12); border-color: #fff; }

        .ms-hero-mid { max-width: 820px; padding: clamp(2.5rem, 6vh, 4.5rem) 0; }
        .ms-tag {
            display: inline-block; font-size: 0.68rem; font-weight: 800;
            letter-spacing: 0.2em; text-transform: uppercase; margin-bottom: 0.9rem;
        }
        .ms-hero-mid h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(2.55rem, 5.8vw, 5rem); line-height: 1.0;
            font-weight: 600; margin: 0 0 1.25rem; letter-spacing: -0.02em;
        }
        .ms-hero-mid p { font-size: 1.05rem; color: rgba(255,255,255,0.82); max-width: 580px; line-height: 1.7; margin: 0 0 1.8rem; }
        .ms-hero-actions { display: flex; gap: 0.85rem; flex-wrap: wrap; margin-bottom: 1.8rem; }
        .ms-proof-pills { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .ms-proof-pill {
            padding: 0.45rem 0.95rem; border-radius: 999px;
            background: rgba(10, 8, 12, 0.56); backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.18); font-size: 0.78rem; color: rgba(255,255,255,0.9);
        }
        .ms-proof-pill strong { color: var(--ms-rose); margin-right: 0.35rem; }

        .ms-scrub-bar {
            display: flex; align-items: center; gap: 0.85rem; flex-wrap: wrap;
            background: rgba(10, 8, 12, 0.72); backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.16); border-radius: 22px;
            padding: 0.72rem 1.15rem;
        }
        .ms-scrub-bar span { font-size: 0.68rem; letter-spacing: 0.14em; text-transform: uppercase; font-weight: 700; color: rgba(255,255,255,0.88); }
        .ms-track { flex: 1; min-width: 110px; height: 5px; background: rgba(255,255,255,0.16); border-radius: 999px; overflow: hidden; }
        .ms-fill { height: 100%; width: 42%; background: linear-gradient(90deg, var(--ms-crimson), var(--ms-rose)); }

        /* Opaque Narrative Beats — Starkly Contrasting Color Identities */
        .ms-beat { position: relative; z-index: 4; padding: clamp(4.2rem, 7vw, 6.2rem) 0; }
        .ms-beat h2 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(2rem, 3.8vw, 3.2rem); line-height: 1.08;
            font-weight: 600; margin: 0 0 0.85rem; max-width: 780px;
        }
        .ms-lead { font-size: 0.98rem; line-height: 1.72; max-width: 660px; margin: 0 0 2.4rem; opacity: 0.82; }

        /* Beat: DOR — Deep Navy Tension */
        .ms-beat-dor { background: #0E1B2E; color: #F8FAFC; }
        .ms-beat-dor .ms-tag { color: #7DD3FC; }
        .ms-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.35rem; }
        .ms-card-navy {
            padding: 1.85rem; border-radius: 20px;
            background: rgba(255,255,255,0.04); border: 1px solid rgba(125,211,252,0.18);
        }
        .ms-card-navy small { color: #7DD3FC; font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 0.5rem; }
        .ms-card-navy h3 { font-family: 'Fraunces', serif; font-size: 1.3rem; margin: 0 0 0.55rem; font-weight: 600; }
        .ms-card-navy p { margin: 0; font-size: 0.9rem; line-height: 1.68; color: #CBD5E1; }

        /* Beat: INFLUENCIAR A DOR — Espresso Burgundy Urgency */
        .ms-beat-inf { background: #261116; color: #FFF1F2; }
        .ms-beat-inf .ms-tag { color: #FDA4AF; }
        .ms-contrast { display: grid; grid-template-columns: 1fr 1fr; gap: 1.4rem; }
        .ms-contrast-col { padding: 2rem; border-radius: 22px; border: 1px solid rgba(255,255,255,0.12); background: rgba(0,0,0,0.22); }
        .ms-contrast-good { background: rgba(255,255,255,0.08); border-color: rgba(253,164,175,0.38); }
        .ms-contrast-col h3 { font-family: 'Fraunces', serif; font-size: 1.32rem; margin: 0 0 1.15rem; }
        .ms-contrast-col ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.8rem; font-size: 0.9rem; line-height: 1.62; }
        .ms-contrast-col li { display: grid; grid-template-columns: 20px 1fr; gap: 0.65rem; }
        .ms-bridge {
            margin-top: 1.5rem; padding: 1.2rem 1.5rem; border-radius: 16px;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(253,164,175,0.28);
            display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;
        }
        .ms-bridge a { color: #FDA4AF; font-weight: 700; text-decoration: none; font-size: 0.84rem; }

        /* Beat: SOLUÇÃO — Warm Cream Daylight Clarity */
        .ms-beat-sol { background: #F5EFE6; color: #1A1614; }
        .ms-beat-sol .ms-tag { color: #9F2B2B; }
        .ms-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.35rem; }
        .ms-card-cream {
            background: #FFFFFF; padding: 2rem; border-radius: 20px;
            border: 1px solid rgba(26,22,20,0.10);
            display: flex; flex-direction: column; justify-content: space-between; gap: 0.9rem;
        }
        .ms-card-cream small { font-size: 0.68rem; font-weight: 800; letter-spacing: 0.16em; text-transform: uppercase; color: #9F2B2B; }
        .ms-card-cream h3 { font-family: 'Fraunces', serif; font-size: 1.38rem; margin: 0.35rem 0 0.5rem; color: #1A1614; }
        .ms-card-cream p { margin: 0; color: #57534E; font-size: 0.91rem; line-height: 1.68; }
        .ms-card-cream a { font-size: 0.82rem; font-weight: 700; color: #9F2B2B; text-decoration: none; }
        .ms-steps-cream {
            margin-top: 2.2rem; padding-top: 2rem; border-top: 1px solid rgba(26,22,20,0.12);
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;
        }
        .ms-steps-cream strong { font-family: 'Fraunces', serif; font-size: 1.7rem; color: #9F2B2B; display: block; margin-bottom: 0.3rem; }
        .ms-steps-cream h4 { margin: 0 0 0.35rem; font-size: 1rem; color: #1A1614; }
        .ms-steps-cream p { margin: 0; font-size: 0.88rem; color: #57534E; line-height: 1.62; }

        /* Beat: SECTOR EXTRA — Charcoal Gallery */
        .ms-beat-extra { background: #151419; color: #F5F5F4; }
        .ms-beat-extra .ms-tag { color: #FBBF24; }
        .ms-media-card {
            background: #1E1D24; border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px; overflow: hidden;
        }
        .ms-media-card img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; }
        .ms-media-body { padding: 1.45rem; }
        .ms-media-body small { color: #FBBF24; font-size: 0.68rem; font-weight: 800; letter-spacing: 0.16em; text-transform: uppercase; display: block; margin-bottom: 0.35rem; }
        .ms-media-body h3 { font-family: 'Fraunces', serif; font-size: 1.25rem; margin: 0 0 0.4rem; }
        .ms-media-body p { margin: 0; font-size: 0.87rem; color: #A8A29E; line-height: 1.6; }
        .ms-capture {
            margin-top: 1.8rem; padding: 2rem 2.2rem; border-radius: 22px;
            background: linear-gradient(120deg, rgba(251,191,36,0.14), rgba(255,255,255,0.04));
            border: 1px solid rgba(251,191,36,0.3);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .ms-capture h3 { font-family: 'Fraunces', serif; font-size: 1.65rem; margin: 0.25rem 0; }
        .ms-capture p { margin: 0; color: #D6D3D1; max-width: 560px; font-size: 0.9rem; }

        /* Beat: AUTORIDADE — Deep Forest Emerald */
        .ms-beat-auth { background: #102620; color: #ECFDF5; }
        .ms-beat-auth .ms-tag { color: #6EE7B7; }
        .ms-split { display: grid; grid-template-columns: 0.92fr 1.08fr; gap: clamp(2rem, 5vw, 4rem); align-items: center; }
        .ms-auth-photo { border-radius: 22px; overflow: hidden; border: 1px solid rgba(110,231,183,0.25); position: relative; }
        .ms-auth-photo img { width: 100%; aspect-ratio: 4 / 3.8; object-fit: cover; }
        .ms-auth-tag {
            position: absolute; left: 14px; bottom: 14px; padding: 0.4rem 0.85rem; border-radius: 999px;
            background: rgba(16,38,32,0.88); border: 1px solid rgba(110,231,183,0.35);
            font-size: 0.7rem; font-weight: 700; color: #6EE7B7;
        }
        .ms-diff-forest { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.9rem; margin: 1.5rem 0; }
        .ms-diff-forest div { padding: 1rem; border-radius: 14px; background: rgba(255,255,255,0.05); border: 1px solid rgba(110,231,183,0.16); }
        .ms-diff-forest strong { display: block; font-size: 0.86rem; color: #ECFDF5; margin-bottom: 0.2rem; }
        .ms-diff-forest span { font-size: 0.82rem; color: #A7F3D0; opacity: 0.85; line-height: 1.5; }
        .ms-compliance-forest {
            padding: 1rem 1.25rem; border-radius: 14px; border-left: 3px solid #6EE7B7;
            background: rgba(110,231,183,0.08); font-size: 0.82rem; color: #D1FAE5; line-height: 1.6;
        }

        /* Beat: PROVA SOCIAL / ÉTICA CFP — Soft Ivory Sand */
        .ms-beat-proof { background: #FAF6F0; color: #1C1917; }
        .ms-beat-proof .ms-tag { color: #B45309; }
        .ms-quote-sand {
            margin: 0; padding: 1.9rem; border-radius: 20px;
            background: #FFFFFF; border: 1px solid rgba(28,25,23,0.09);
            display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;
        }
        .ms-quote-sand p { margin: 0; font-family: 'Fraunces', serif; font-style: italic; font-size: 1.06rem; line-height: 1.62; color: #1C1917; }
        .ms-quote-sand footer { font-size: 0.76rem; font-weight: 700; color: #78716C; }

        /* Beat: FAQ — Deep Indigo Slate */
        .ms-beat-faq { background: #121629; color: #EEF2FF; }
        .ms-beat-faq .ms-tag { color: #A5B4FC; }
        .ms-faq-list { border-top: 1px solid rgba(255,255,255,0.12); }
        .ms-faq-list details { border-bottom: 1px solid rgba(255,255,255,0.12); padding: 1.25rem 0; }
        .ms-faq-list summary {
            font-family: 'Fraunces', serif; font-size: 1.22rem; cursor: pointer; list-style: none;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .ms-faq-list summary::-webkit-details-marker { display: none; }
        .ms-faq-list summary::after { content: '+'; color: #A5B4FC; font-family: 'Inter', sans-serif; }
        .ms-faq-list details[open] summary::after { content: '−'; }
        .ms-faq-list p { margin: 0.8rem 0 0; color: #C7D2FE; font-size: 0.92rem; line-height: 1.7; max-width: 780px; opacity: 0.88; }

        /* Beat: CTA — Crimson Noir Finale */
        .ms-beat-cta { background: #1E0B12; color: #FFF1F2; text-align: center; }
        .ms-beat-cta .ms-tag { color: #FDA4AF; }
        .ms-beat-cta h2 { margin-inline: auto; }
        .ms-beat-cta .ms-lead { margin-inline: auto; }
        .ms-form-dark {
            display: grid; gap: 0.9rem; padding: 2rem; border-radius: 22px;
            background: rgba(255,255,255,0.05); border: 1px solid rgba(253,164,175,0.22); text-align: left;
        }
        .ms-form-dark input {
            width: 100%; padding: 0.88rem 1rem; border-radius: 12px;
            background: rgba(0,0,0,0.35); border: 1px solid rgba(255,255,255,0.16);
            color: #fff; font-family: inherit; font-size: 0.9rem;
        }

        /* Footer */
        .ms-footer {
            position: relative; z-index: 4; background: #08070A; color: #A1A1AA;
            padding: 3rem 0 2.4rem; font-size: 0.83rem; border-top: 1px solid rgba(255,255,255,0.08);
        }
        .ms-footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 2rem; }
        .ms-footer strong { color: #fff; font-family: 'Fraunces', serif; font-size: 1.08rem; display: block; margin-bottom: 0.4rem; }
        .ms-footer-legal {
            margin-top: 1.8rem; padding-top: 1.2rem; border-top: 1px solid rgba(255,255,255,0.08);
            font-size: 0.74rem; color: #71717A; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        }

        @media (prefers-reduced-motion: reduce) {
            .ms-bg-media { transform: none !important; transition: none !important; }
        }
        @media (max-width: 960px) {
            .ms-nav { display: none; }
            .ms-grid-3, .ms-grid-2, .ms-contrast, .ms-steps-cream, .ms-split, .ms-diff-forest, .ms-footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model estilo-mouse-scrub" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-mouse-scrub">
    <a href="#conteudo-principal" class="pb-skip-link">Pular para o conteúdo</a>

    <!-- Fixed Mouse-Scrub Multi-Scene Backdrop -->
    <div class="ms-backdrop" aria-hidden="true">
        @if($heroVideo)
            <video class="ms-bg-media" id="msBgVideo" src="{{ $heroVideo }}" muted playsinline preload="auto" poster="{{ $heroImg ?: '' }}"></video>
        @else
            @foreach($scrubScenes as $sIdx => $sceneUrl)
                <div class="ms-bg-scene {{ $sIdx === 0 ? 'is-active' : '' }}" data-scrub-scene="{{ $sIdx }}" style="background-image:url('{{ $sceneUrl }}'); background-color:#120E18;"></div>
            @endforeach
        @endif
        <div class="ms-beam" id="msBeam"></div>
    </div>

    <div class="ms-layer">
        <main id="conteudo-principal">
            <!-- AI-SECTION:hero:start -->
            <section id="inicio" class="ms-hero" data-section-type="hero" data-section-order="1">
                <div class="ms-wrap" style="width:100%;">
                    <!-- AI-SECTION:navbar:start -->
                    <header class="ms-top">
                        <a href="#inicio" class="ms-brand">{{ $brand }}</a>
                        <nav class="ms-nav" aria-label="Navegação principal">
                            @foreach($navLinks as $link)
                                <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                            @endforeach
                        </nav>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">{{ $pbSector['cta_principal'] }}</a>
                    </header>
                    <!-- AI-SECTION:navbar:end -->
                </div>

                <div class="ms-wrap" style="width:100%;">
                    <div class="ms-hero-mid">
                        <span class="ms-tag" style="color:var(--ms-rose);">ESTILO MOUSE-SCRUB · {{ mb_strtoupper($pbSector['label'], 'UTF-8') }} @if($councilBadge)· {{ $councilBadge }}@endif</span>
                        <h1>{{ $ctx['hero_title'] }}</h1>
                        <p>{{ $ctx['hero_subtitle'] }}</p>
                        <div class="ms-hero-actions">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">{{ $pbSector['cta_principal'] }}</a>
                            <a href="#servicos" class="ms-btn ms-btn-outline">{{ $pbSector['cta_secundario'] }}</a>
                        </div>
                        <div class="ms-proof-pills">
                            @foreach($ctx['proof_highlights'] as $hl)
                                <span class="ms-proof-pill"><strong>{{ $hl['value'] }}</strong>{{ $hl['label'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="ms-wrap" style="width:100%;">
                    <div class="ms-scrub-bar" id="msScrubBar" role="slider" aria-label="Linha do tempo interativa" aria-valuemin="0" aria-valuemax="100" aria-valuenow="25">
                        <span id="msSceneTag">SCRUB · CENA 01/{{ str_pad((string) max(count($scrubScenes), 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="ms-track" id="msTrack"><div class="ms-fill" id="msFill"></div></div>
                        <div class="ms-scrub-dots" aria-label="Selecionar cena">
                            @foreach($scrubScenes as $sIdx => $sceneUrl)
                                <button type="button" class="ms-scrub-dot {{ $sIdx === 0 ? 'active' : '' }}" data-scrub-dot="{{ $sIdx }}" aria-label="Cena {{ $sIdx + 1 }}"></button>
                            @endforeach
                        </div>
                        <span id="msTime">00:02.0 / 00:08.0</span>
                    </div>
                </div>
            </section>
            <!-- AI-SECTION:hero:end -->

            @foreach($pbSections as $sec)
                @continue($sec['type'] === 'hero')
                @php $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT); @endphp

                <!-- AI-SECTION:{{ $sec['id'] }}:start -->
                @if($sec['type'] === 'dor')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-dor" data-section-type="dor" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · O CENÁRIO ATUAL (DOR)</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-grid-3">
                                @foreach($sec['items'] as $idx => $pain)
                                    <article class="ms-card-navy">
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
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-inf" data-section-type="influenciar_dor" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · O CUSTO DE ADIAR</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-contrast">
                                <div class="ms-contrast-col">
                                    <h3>Sem acompanhamento especializado</h3>
                                    <ul>
                                        @foreach($sem as $row)
                                            <li><span style="color:#FDA4AF;">✕</span><span>{{ $row }}</span></li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="ms-contrast-col ms-contrast-good">
                                    <h3>Com método profissional · {{ $brand }}</h3>
                                    <ul>
                                        @foreach($com as $row)
                                            <li><span style="color:#6EE7B7;">✓</span><span>{{ $row }}</span></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @if(!empty($inf['ponte_solucao']))
                                <div class="ms-bridge">
                                    <span>{{ $inf['ponte_solucao'] }}</span>
                                    <a href="#servicos">Ver a solução ↓</a>
                                </div>
                            @endif
                        </div>
                    </section>

                @elseif($sec['type'] === 'services_grid')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-sol" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · A SOLUÇÃO ({{ mb_strtoupper($pbSector['label'], 'UTF-8') }})</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-grid-2">
                                @foreach($sec['items'] as $idx => $item)
                                    <article class="ms-card-cream">
                                        <div>
                                            <small>Frente 0{{ $idx + 1 }}</small>
                                            <h3>{{ $item['title'] }}</h3>
                                            <p>{{ $item['text'] }}</p>
                                        </div>
                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer">{{ $pbSector['cta_principal'] }} →</a>
                                    </article>
                                @endforeach
                            </div>
                            @if(!empty($sec['extra']['processo']))
                                <div class="ms-steps-cream">
                                    @foreach(array_slice($sec['extra']['processo'], 0, 3) as $idx => $step)
                                        <div>
                                            <strong>0{{ $idx + 1 }}</strong>
                                            <h4>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h4>
                                            <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>

                @elseif($sec['type'] === 'property_showcase')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-extra" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · VITRINE DE IMÓVEIS</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-grid-3">
                                @foreach($sec['items'] as $item)
                                    <article class="ms-media-card">
                                        @if(!empty($item['image']))
                                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                        @endif
                                        <div class="ms-media-body">
                                            <small>{{ $item['tag'] ?? 'Selecionado' }}</small>
                                            <h3>{{ $item['title'] }}</h3>
                                            <p>{{ $item['meta'] }}</p>
                                            <div style="margin-top:0.85rem;">
                                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="color:#FBBF24; font-size:0.8rem; font-weight:700; text-decoration:none;">Solicitar ficha →</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                            @if(!empty($sec['extra']['owner_capture']))
                                <div class="ms-capture">
                                    <div>
                                        <span class="ms-tag" style="margin-bottom:0.2rem;">Captação de Proprietários</span>
                                        <h3>Quer vender ou alugar seu imóvel com destaque?</h3>
                                        <p>Avaliação técnica de mercado, produção fotográfica e assessoria jurídica completa.</p>
                                    </div>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">Avaliar meu imóvel</a>
                                </div>
                            @endif
                        </div>
                    </section>

                @elseif($sec['type'] === 'portfolio_gallery')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-extra" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · PORTFÓLIO SELECIONADO</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-grid-3">
                                @foreach($sec['items'] as $item)
                                    <article class="ms-media-card">
                                        @if(!empty($item['image']))
                                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                        @endif
                                        <div class="ms-media-body">
                                            <small>{{ $item['meta'] }}</small>
                                            <h3>{{ $item['title'] }}</h3>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </section>

                @elseif($sec['type'] === 'insurances_convenios')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-extra" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · CONVÊNIOS & ESTRUTURA</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-grid-3">
                                @foreach($sec['items'] as $idx => $item)
                                    <article class="ms-media-card">
                                        <div class="ms-media-body">
                                            <small>Estrutura 0{{ $idx + 1 }}</small>
                                            <h3>{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                            <p>{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </section>

                @elseif($sec['type'] === 'about_credentials')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-auth" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap ms-split">
                            <div class="ms-auth-photo">
                                @if($aboutImg)
                                    <img src="{{ $aboutImg }}" alt="{{ $brand }}" loading="lazy">
                                @endif
                                @if($councilBadge)
                                    <span class="ms-auth-tag">{{ $councilBadge }}</span>
                                @endif
                            </div>
                            <div>
                                <span class="ms-tag">BEAT {{ $numStr }} · AUTORIDADE & CREDENCIAIS</span>
                                <h2>{{ $ctx['sobre_titulo'] }}</h2>
                                <p style="color:#D1FAE5; line-height:1.75; margin:0 0 0.85rem;">{{ $ctx['sobre_texto'] }}</p>
                                @if($ctx['sobre_texto_2'])
                                    <p style="color:#A7F3D0; opacity:0.85; line-height:1.72; margin:0;">{{ $ctx['sobre_texto_2'] }}</p>
                                @endif
                                @if(!empty($sec['extra']['diferenciais']))
                                    <div class="ms-diff-forest">
                                        @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                            <div>
                                                <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                                <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                @if(!empty($pbSector['compliance']))
                                    <div class="ms-compliance-forest">
                                        <strong>Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                        {{ $pbSector['compliance'] }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </section>

                @elseif($sec['type'] === 'ethics_trust')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-proof" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · ÉTICA, SIGILO E ACOLHIMENTO (CFP)</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-grid-3">
                                @foreach($sec['items'] as $idx => $eth)
                                    <article class="ms-quote-sand">
                                        <div>
                                            <small style="font-size:0.68rem; font-weight:800; letter-spacing:0.16em; text-transform:uppercase; color:#B45309; display:block; margin-bottom:0.4rem;">Compromisso 0{{ $idx + 1 }}</small>
                                            <h3 style="font-family:'Fraunces',serif; font-size:1.25rem; margin:0 0 0.5rem;">{{ $eth['title'] }}</h3>
                                            <p style="font-family:'Inter',sans-serif; font-style:normal; font-size:0.9rem; color:#57534E;">{{ $eth['text'] }}</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </section>

                @elseif($sec['type'] === 'testimonials')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-proof" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · PROVA SOCIAL</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-grid-3">
                                @foreach($sec['items'] as $quote)
                                    <blockquote class="ms-quote-sand">
                                        <div>
                                            <div style="color:#B45309; margin-bottom:0.6rem;">★★★★★</div>
                                            <p>“{{ $quote['text'] }}”</p>
                                        </div>
                                        <footer>{{ $quote['author'] }}</footer>
                                    </blockquote>
                                @endforeach
                            </div>
                        </div>
                    </section>

                @elseif($sec['type'] === 'faq_accordion')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-faq" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT {{ $numStr }} · PERGUNTAS FREQUENTES</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $sec['description'] }}</p>
                            <div class="ms-faq-list">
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
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-cta" style="text-align:left;" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap ms-split">
                            <div>
                                <span class="ms-tag">BEAT FINAL · FORMULÁRIO DE BRIEFING</span>
                                <h2 style="margin-inline:0;">{{ $sec['title'] }}</h2>
                                <p class="ms-lead" style="margin-inline:0;">{{ $sec['description'] }}</p>
                                <p style="font-size:0.9rem; color:#FECDD3;">{{ $address }}<br>{{ $phone }} · {{ $email }}</p>
                            </div>
                            <form class="ms-form-dark" onsubmit="event.preventDefault(); window.open('{{ $waLink }}', '_blank', 'noopener');">
                                <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                                <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                                <input type="text" placeholder="Metragem aproximada e cidade/bairro" aria-label="Metragem e localização">
                                <button type="submit" class="ms-btn" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                            </form>
                        </div>
                    </section>

                @elseif($sec['type'] === 'map_location')
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-cta" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT FINAL · LOCALIZAÇÃO & AGENDAMENTO</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ms-lead">{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                            <div style="display:flex; justify-content:center; gap:0.85rem; flex-wrap:wrap;">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">{{ $pbSector['cta_final'] }}</a>
                                <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn ms-btn-outline">Abrir no Google Maps</a>
                            </div>
                        </div>
                    </section>

                @else
                    <section id="{{ $sec['id'] }}" class="ms-beat ms-beat-cta" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                        <div class="ms-wrap">
                            <span class="ms-tag">BEAT FINAL · PRÓXIMO PASSO</span>
                            <h2>{{ $pbSector['cta_final'] }}</h2>
                            <p class="ms-lead">{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                            <div style="display:flex; justify-content:center; gap:0.85rem; flex-wrap:wrap;">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ms-btn">{{ $pbSector['cta_principal'] }}</a>
                                <a href="tel:{{ preg_replace('/\D+/', '', $phone) }}" class="ms-btn ms-btn-outline">{{ $phone }}</a>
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
                    <div>
                        <strong>{{ $brand }}</strong>
                        <span>{{ $address }}</span>
                    </div>
                    <div>
                        <strong>Atendimento</strong>
                        <span>{{ $phone }}<br>{{ $email }}</span>
                    </div>
                    <div>
                        <strong>Registro Profissional</strong>
                        <span>{{ $councilBadge ?: $pbSector['council']['label'] }}</span>
                    </div>
                </div>
                <div class="ms-footer-legal">
                    <span>{{ $pbSector['compliance'] ?: ($brand.' · Todos os direitos reservados.') }}</span>
                    <span>© {{ date('Y') }} {{ $brand }}</span>
                </div>
            </div>
        </footer>
        <!-- AI-SECTION:footer:end -->
    </div>

    @include('gerador-template.partials.playbook-intrinsic', ['waLink' => $waLink, 'brand' => $brand])

    <script>
        (function () {
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const scenes = Array.from(document.querySelectorAll('[data-scrub-scene]'));
            const dots = Array.from(document.querySelectorAll('[data-scrub-dot]'));
            const bgVideo = document.getElementById('msBgVideo');
            const beam = document.getElementById('msBeam');
            const fill = document.getElementById('msFill');
            const time = document.getElementById('msTime');
            const sceneTag = document.getElementById('msSceneTag');
            const heroMid = document.querySelector('.ms-hero-mid');
            const scrubBar = document.getElementById('msScrubBar');
            const track = document.getElementById('msTrack');

            if (reduced) return;

            const applyScrub = (rx, ry = 0.45) => {
                rx = Math.min(1, Math.max(0, rx));
                ry = Math.min(1, Math.max(0, ry));

                if (scenes.length > 0) {
                    const activeIdx = Math.min(scenes.length - 1, Math.floor(rx * scenes.length));
                    scenes.forEach((el, idx) => {
                        el.classList.toggle('is-active', idx === activeIdx);
                        const depth = 1 + idx * 0.12;
                        const tx = ((rx - 0.5) * -58 * depth).toFixed(1);
                        const ty = ((ry - 0.5) * -28 * depth).toFixed(1);
                        const sc = (1.07 + Math.abs(rx - 0.5) * 0.08).toFixed(3);
                        el.style.transform = `translate3d(${tx}px, ${ty}px, 0) scale(${sc})`;
                    });
                    dots.forEach((d, idx) => d.classList.toggle('active', idx === activeIdx));
                    if (sceneTag) {
                        const pad = (n) => String(n).padStart(2, '0');
                        sceneTag.textContent = `SCRUB · CENA ${pad(activeIdx + 1)}/${pad(scenes.length)}`;
                    }
                }

                if (bgVideo && bgVideo.duration && isFinite(bgVideo.duration)) {
                    bgVideo.currentTime = rx * bgVideo.duration;
                }
                if (heroMid) {
                    heroMid.style.transform = `translate3d(${((rx - 0.5) * 16).toFixed(1)}px, ${((ry - 0.5) * 8).toFixed(1)}px, 0)`;
                }
                if (beam) {
                    beam.style.setProperty('--mx', (rx * 100).toFixed(1) + '%');
                    beam.style.setProperty('--my', (ry * 100).toFixed(1) + '%');
                }
                if (fill) fill.style.width = Math.round(rx * 100) + '%';
                if (time) time.textContent = `00:0${(rx * 8).toFixed(1)} / 00:08.0`;
                if (scrubBar) scrubBar.setAttribute('aria-valuenow', String(Math.round(rx * 100)));
            };

            window.addEventListener('pointermove', (e) => {
                const rx = e.clientX / Math.max(window.innerWidth, 1);
                const ry = e.clientY / Math.max(window.innerHeight, 1);
                applyScrub(rx, ry);
            }, { passive: true });

            if (track) {
                const scrubFromEvent = (e) => {
                    const rect = track.getBoundingClientRect();
                    const rx = (e.clientX - rect.left) / Math.max(rect.width, 1);
                    applyScrub(rx, 0.5);
                };
                track.addEventListener('click', scrubFromEvent);
            }

            dots.forEach((dot) => {
                dot.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const idx = Number(dot.dataset.scrubDot || 0);
                    const rx = (idx + 0.5) / Math.max(scenes.length, 1);
                    applyScrub(rx, 0.5);
                });
            });

            applyScrub(0.18, 0.45);
        })();
    </script>
</body>
</html>
