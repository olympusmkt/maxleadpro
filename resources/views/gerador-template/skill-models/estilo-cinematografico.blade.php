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

    $reelScenes = array_values(array_unique(array_filter(array_merge(
        [$heroImg, $aboutImg, $servicesImg],
        is_array($ctx['gallery_images'] ?? null) ? array_slice($ctx['gallery_images'], 0, 2) : []
    ))));
    if (count($reelScenes) < 2 && $heroImg) {
        $reelScenes = [$heroImg, $heroImg];
    }

    $totalScenes = max(count($pbSections), 1);
    $accentDark = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#D4B074', true);
    $accentDarkContrast = \App\Services\TemplateGeneratorService::contrastColor($accentDark);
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --cn-bg: #040507;
            --cn-surface: #0A0C12;
            --cn-surface-2: #111520;
            --cn-gold: #D4B074;
            --cn-accent: {{ $accentDark }};
            --cn-accent-contrast: {{ $accentDarkContrast }};
            --cn-ink: #F5F1E8;
            --cn-muted: #989EAC;
            --cn-line: rgba(212, 176, 116, 0.24);
            --cn-line-soft: rgba(255, 255, 255, 0.09);
            --pb-accent: var(--cn-gold);
            --font-display: 'Cormorant Garamond', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, monospace;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--cn-bg);
            color: var(--cn-ink);
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        img { max-width: 100%; display: block; }
        .cn-wrap { max-width: 1240px; margin: 0 auto; padding: 0 clamp(1.25rem, 3.5vw, 2.75rem); }

        /* Dynamic Cinema Letterbox Bars (controlled by GSAP ScrollTrigger) */
        .cn-bar-top, .cn-bar-bot {
            position: fixed; left: 0; right: 0; height: 42px;
            background: #000000; z-index: 65; pointer-events: none;
            will-change: transform;
        }
        .cn-bar-top { top: 0; transform-origin: top center; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .cn-bar-bot { bottom: 0; transform-origin: bottom center; border-top: 1px solid rgba(255,255,255,0.06); }

        /* Subtle 35mm Film Grain */
        .cn-grain {
            position: fixed; inset: 0; z-index: 60; pointer-events: none;
            opacity: 0.04;
            background-image: radial-gradient(rgba(255,255,255,0.5) 0.5px, transparent 0.5px);
            background-size: 3px 3px;
        }

        /* Floating Director Header */
        .cn-nav {
            position: fixed; top: 14px; left: 0; right: 0; z-index: 55;
            padding: 0.9rem clamp(1.25rem, 3.5vw, 2.75rem);
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            background: linear-gradient(to bottom, rgba(4,5,7,0.92) 45%, transparent);
            transition: top .25s ease, background .25s ease;
        }
        .cn-brand {
            font-family: var(--font-display);
            font-size: 1.4rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--cn-ink); text-decoration: none; white-space: nowrap;
        }
        .cn-nav-center { display: flex; align-items: center; gap: 1.6rem; }
        .cn-hud {
            display: inline-flex; align-items: center; gap: 0.55rem;
            font-family: var(--font-mono); font-size: 0.63rem; letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--cn-gold); border: 1px solid var(--cn-line);
            padding: 0.42rem 0.95rem; border-radius: 999px;
            background: rgba(4, 5, 7, 0.78); backdrop-filter: blur(12px);
            white-space: nowrap;
        }
        .cn-hud-dot {
            width: 6px; height: 6px; border-radius: 50%; background: #E11D48;
            box-shadow: 0 0 10px #E11D48;
        }
        .cn-links { display: flex; gap: 1.45rem; }
        .cn-links a {
            font-family: var(--font-mono); font-size: 0.67rem; letter-spacing: 0.16em; text-transform: uppercase;
            color: rgba(245, 241, 232, 0.68); text-decoration: none; transition: color .2s ease;
        }
        .cn-links a:hover { color: var(--cn-gold); }

        /* Buttons */
        .cn-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.6rem;
            padding: 0.9rem 1.75rem;
            border: 1px solid var(--cn-gold); background: transparent; color: var(--cn-gold);
            font-family: var(--font-mono); font-size: 0.7rem; font-weight: 600;
            letter-spacing: 0.18em; text-transform: uppercase;
            text-decoration: none; cursor: pointer;
            transition: background .25s ease, color .25s ease, border-color .25s ease, transform .25s ease;
            will-change: transform;
        }
        .cn-btn:hover { background: var(--cn-gold); color: #040507; }
        .cn-btn-solid { background: var(--cn-gold); color: #040507; border-color: var(--cn-gold); }
        .cn-btn-solid:hover { background: #E6C78E; border-color: #E6C78E; color: #040507; }

        /* 1. HERO — Widescreen Pinned Film-Stage */
        .cn-stage {
            position: relative; min-height: 100vh; width: 100%;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; background: #020305;
        }
        .cn-stage-media-wrap {
            position: absolute; inset: 0; overflow: hidden;
        }
        .cn-reel-media, .cn-reel-video, .cn-reel-scene {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: cover; background-size: cover; background-position: center;
            filter: brightness(0.42) contrast(1.12) saturate(0.92);
            transform: scale(1.16);
            will-change: transform, opacity;
        }
        .cn-reel-scene { opacity: 0; transition: opacity .65s cubic-bezier(0.22, 1, 0.36, 1); }
        .cn-reel-scene.is-active { opacity: 1; }
        .cn-stage-vignette {
            position: absolute; inset: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 70% 60% at 50% 44%, transparent 12%, rgba(4,5,7,0.88) 84%),
                linear-gradient(to top, var(--cn-bg) 0%, rgba(4,5,7,0.28) 38%, rgba(4,5,7,0.72) 100%);
        }
        .cn-stage-content {
            position: relative; z-index: 3; width: 100%;
            padding: 7.5rem 0 4.5rem;
            text-align: center;
        }
        .cn-kicker {
            display: inline-flex; align-items: center; gap: 0.65rem;
            font-family: var(--font-mono); font-size: 0.67rem; letter-spacing: 0.24em; text-transform: uppercase;
            color: var(--cn-gold); margin-bottom: 1.4rem;
        }
        .cn-kicker::before, .cn-kicker::after { content: ''; width: 22px; height: 1px; background: var(--cn-line); }
        .cn-hero-title {
            font-family: var(--font-display);
            font-size: clamp(2.8rem, 6.4vw, 5.6rem);
            line-height: 0.98; font-weight: 500; letter-spacing: -0.02em;
            max-width: 980px; margin: 0 auto 1.4rem;
            color: #FFFFFF;
        }
        .cn-mask { display: block; overflow: hidden; padding-bottom: 0.06em; }
        .cn-mask-in { display: block; will-change: transform, opacity; }
        .cn-hero-sub {
            max-width: 640px; margin: 0 auto 2.1rem;
            font-size: clamp(0.98rem, 1.25vw, 1.12rem); line-height: 1.78;
            color: rgba(245, 241, 232, 0.78);
        }
        .cn-hero-actions { display: flex; justify-content: center; gap: 0.95rem; flex-wrap: wrap; margin-bottom: 2.8rem; }
        .cn-hero-metrics {
            display: grid; grid-template-columns: repeat(3, minmax(0, 220px));
            justify-content: center; gap: 1.5rem;
            border-top: 1px solid var(--cn-line-soft); padding-top: 1.5rem;
            max-width: 740px; margin: 0 auto;
        }
        .cn-hero-metrics strong {
            display: block; font-family: var(--font-display); font-size: 1.8rem; font-weight: 600;
            color: var(--cn-gold); line-height: 1.1;
        }
        .cn-hero-metrics span { display: block; font-size: 0.76rem; color: var(--cn-muted); margin-top: 0.25rem; }
        .cn-timecode-bar {
            position: absolute; left: clamp(1.25rem, 3.5vw, 2.75rem); right: clamp(1.25rem, 3.5vw, 2.75rem);
            bottom: 54px; z-index: 4;
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.2em; text-transform: uppercase;
            color: rgba(212, 176, 116, 0.72); pointer-events: none;
        }
        .cn-tc-rail { flex: 1; max-width: 240px; height: 1px; background: rgba(255,255,255,0.14); overflow: hidden; }
        .cn-tc-fill { height: 100%; width: 100%; background: var(--cn-gold); transform-origin: left center; transform: scaleX(0); }

        /* Acts / Sections */
        .cn-act {
            position: relative;
            padding: clamp(4.5rem, 8vw, 7.2rem) 0;
            border-top: 1px solid var(--cn-line-soft);
        }
        .cn-act-spotlight {
            background: radial-gradient(ellipse 65% 45% at 50% 0%, color-mix(in srgb, var(--cn-accent) 14%, transparent), transparent 72%), var(--cn-bg);
        }
        .cn-act-head {
            display: grid; grid-template-columns: 0.36fr 0.64fr; gap: clamp(1.5rem, 4vw, 3.5rem);
            align-items: end; margin-bottom: clamp(2.6rem, 5vw, 4.2rem);
        }
        .cn-act-tag {
            font-family: var(--font-mono); font-size: 0.66rem; letter-spacing: 0.22em; text-transform: uppercase;
            color: var(--cn-gold); margin-bottom: 0.7rem; display: block;
        }
        .cn-act h2 {
            font-family: var(--font-display); font-size: clamp(2.25rem, 4.3vw, 3.7rem);
            line-height: 1.04; font-weight: 500; margin: 0; color: #FFFFFF; letter-spacing: -0.02em;
        }
        .cn-act-lead { margin: 0; font-size: 0.99rem; line-height: 1.78; color: var(--cn-muted); max-width: 600px; }

        /* 2. DOR — Storyboard Takes (Asymmetric Cinema Rows) */
        .cn-storyboard { display: flex; flex-direction: column; border-top: 1px solid var(--cn-line-soft); }
        .cn-take {
            display: grid; grid-template-columns: 150px 0.95fr 1.25fr;
            gap: clamp(1.25rem, 3vw, 2.5rem); align-items: baseline;
            padding: clamp(2rem, 3.6vw, 3rem) 0;
            border-bottom: 1px solid var(--cn-line-soft);
        }
        .cn-take-code {
            font-family: var(--font-mono); font-size: 0.7rem; letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--cn-gold);
        }
        .cn-take h3 {
            font-family: var(--font-display); font-size: clamp(1.5rem, 2.3vw, 2rem);
            margin: 0; font-weight: 500; line-height: 1.16; color: #FFFFFF;
        }
        .cn-take p { margin: 0; font-size: 0.95rem; line-height: 1.75; color: var(--cn-muted); }

        /* 3. INFLUENCIAR A DOR — Split Montage Screen */
        .cn-montage {
            position: relative;
            display: grid; grid-template-columns: 1fr 1fr;
            background: var(--cn-surface);
            border: 1px solid var(--cn-line-soft);
        }
        .cn-montage-spine {
            position: absolute; left: 50%; top: 0; bottom: 0; width: 1px;
            background: linear-gradient(to bottom, transparent, var(--cn-gold), transparent);
            transform-origin: top center;
        }
        .cn-montage-col { padding: clamp(2rem, 4vw, 3.2rem); }
        .cn-montage-col.is-good { background: linear-gradient(155deg, rgba(212,176,116,0.08), transparent 65%); }
        .cn-montage-label {
            font-family: var(--font-mono); font-size: 0.66rem; letter-spacing: 0.2em; text-transform: uppercase;
            padding-bottom: 0.85rem; margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--cn-line-soft); display: flex; justify-content: space-between;
        }
        .cn-montage-col.is-bad .cn-montage-label { color: #F09B9B; }
        .cn-montage-col.is-good .cn-montage-label { color: var(--cn-gold); }
        .cn-montage ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 1.1rem; }
        .cn-montage li {
            display: grid; grid-template-columns: 22px 1fr; gap: 0.8rem;
            font-size: 0.94rem; line-height: 1.66; color: rgba(245, 241, 232, 0.86);
        }
        .cn-montage-bridge {
            margin-top: 2rem; padding: 1.5rem 2rem;
            border-left: 2px solid var(--cn-gold);
            background: rgba(212, 176, 116, 0.06);
            display: flex; justify-content: space-between; align-items: center; gap: 1.25rem; flex-wrap: wrap;
            font-family: var(--font-display); font-style: italic; font-size: 1.38rem; color: #FFFFFF;
        }
        .cn-montage-bridge a {
            font-family: var(--font-mono); font-style: normal; font-size: 0.68rem; letter-spacing: 0.18em;
            text-transform: uppercase; color: var(--cn-gold); text-decoration: none;
        }

        /* 4. SOLUÇÃO — Interactive Widescreen Scene Switcher + Process SVG */
        .cn-reel-solutions {
            display: grid; grid-template-columns: 0.48fr 0.52fr;
            gap: clamp(1.8rem, 4vw, 3.2rem); align-items: start;
        }
        .cn-scene-list { display: flex; flex-direction: column; border-top: 1px solid var(--cn-line-soft); }
        .cn-scene-item {
            width: 100%; text-align: left; background: transparent; border: 0;
            border-bottom: 1px solid var(--cn-line-soft);
            padding: 1.45rem 1rem; color: var(--cn-ink); cursor: pointer;
            display: grid; grid-template-columns: 52px 1fr auto; gap: 1rem; align-items: center;
            transition: background .25s ease, border-color .25s ease;
        }
        .cn-scene-item:hover, .cn-scene-item.is-active {
            background: rgba(212, 176, 116, 0.08);
            border-bottom-color: var(--cn-line);
        }
        .cn-scene-idx { font-family: var(--font-mono); font-size: 0.68rem; letter-spacing: 0.14em; color: var(--cn-gold); }
        .cn-scene-item strong { font-family: var(--font-display); font-size: 1.45rem; font-weight: 500; display: block; line-height: 1.2; }
        .cn-scene-item p { margin: 0.35rem 0 0; font-size: 0.86rem; line-height: 1.6; color: var(--cn-muted); }
        .cn-scene-arrow { font-family: var(--font-mono); color: var(--cn-gold); font-size: 0.9rem; }

        .cn-scene-monitor {
            position: sticky; top: 100px;
            background: var(--cn-surface); border: 1px solid var(--cn-line);
            overflow: hidden;
        }
        .cn-monitor-frame {
            position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: #020305;
        }
        .cn-monitor-frame img {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(0.65) contrast(1.08);
            transition: transform .7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .cn-monitor-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, var(--cn-surface) 4%, transparent 65%);
        }
        .cn-monitor-hud {
            position: absolute; top: 14px; left: 16px; right: 16px;
            display: flex; justify-content: space-between;
            font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.18em; text-transform: uppercase;
            color: var(--cn-gold);
        }
        .cn-monitor-body { padding: 1.75rem 2rem 2rem; }
        .cn-monitor-body h3 { font-family: var(--font-display); font-size: 1.95rem; margin: 0 0 0.7rem; font-weight: 500; color: #FFFFFF; }
        .cn-monitor-body p { margin: 0 0 1.45rem; font-size: 0.94rem; line-height: 1.74; color: var(--cn-muted); }

        /* Process Film Strip */
        .cn-process-wrap { margin-top: clamp(3.2rem, 5.5vw, 4.8rem); }
        .cn-process-svg { width: 100%; height: 20px; display: block; margin-bottom: 1.4rem; }
        .cn-process-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .cn-process-step small { font-family: var(--font-mono); font-size: 0.66rem; letter-spacing: 0.2em; color: var(--cn-gold); }
        .cn-process-step h4 { font-family: var(--font-display); font-size: 1.45rem; margin: 0.5rem 0 0.5rem; font-weight: 500; color: #FFFFFF; }
        .cn-process-step p { margin: 0; font-size: 0.9rem; line-height: 1.7; color: var(--cn-muted); }

        /* 5. AUTORIDADE — Anamorphic Frame + Director Credits */
        .cn-about-grid {
            display: grid; grid-template-columns: 1.02fr 0.98fr;
            gap: clamp(2rem, 5vw, 4.5rem); align-items: center;
        }
        .cn-anamorphic {
            position: relative; aspect-ratio: 16 / 11; overflow: hidden;
            background: var(--cn-surface); border: 1px solid var(--cn-line);
        }
        .cn-anamorphic img {
            width: 100%; height: 114%; object-fit: cover;
            transform: translateY(-7%) scale(1.06);
            filter: contrast(1.08) saturate(0.88);
            will-change: transform;
        }
        .cn-anamorphic::after {
            content: ''; position: absolute; inset: 0; pointer-events: none;
            background: radial-gradient(circle at 50% 45%, transparent 35%, rgba(4,5,7,0.82) 100%);
        }
        .cn-frame-tag {
            position: absolute; left: 16px; bottom: 14px; z-index: 2;
            font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.18em; text-transform: uppercase;
            color: var(--cn-gold); background: rgba(4,5,7,0.78); padding: 0.38rem 0.72rem;
            border: 1px solid var(--cn-line);
        }
        .cn-diff-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.2rem;
            margin: 1.8rem 0; padding-top: 1.5rem; border-top: 1px solid var(--cn-line-soft);
        }
        .cn-diff-item strong { display: block; font-size: 0.9rem; color: #FFFFFF; margin-bottom: 0.25rem; }
        .cn-diff-item span { font-size: 0.84rem; color: var(--cn-muted); line-height: 1.58; }
        .cn-compliance {
            margin-top: 1.4rem; padding: 1.05rem 1.3rem;
            border-left: 2px solid var(--cn-gold); background: rgba(212,176,116,0.06);
            font-size: 0.82rem; color: var(--cn-muted); line-height: 1.65;
        }

        /* Curadoria / Portfólio / Imóveis / Prova Social / Ética */
        .cn-cards-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.6rem; }
        .cn-card {
            margin: 0; background: var(--cn-surface); border: 1px solid var(--cn-line-soft);
            padding: 1.85rem; display: flex; flex-direction: column; justify-content: space-between; gap: 1.2rem;
            transition: border-color .3s ease, transform .3s ease;
        }
        .cn-card:hover { border-color: var(--cn-line); transform: translateY(-4px); }
        .cn-media-card { padding: 0; overflow: hidden; }
        .cn-media-card .cn-media-box { aspect-ratio: 16 / 10; overflow: hidden; background: #020305; }
        .cn-media-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .65s cubic-bezier(0.22, 1, 0.36, 1); }
        .cn-media-card:hover img { transform: scale(1.06); }
        .cn-media-card figcaption { padding: 1.35rem 1.5rem 1.6rem; }
        .cn-media-card small { font-family: var(--font-mono); font-size: 0.64rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--cn-gold); }
        .cn-media-card strong { display: block; font-family: var(--font-display); font-size: 1.38rem; font-weight: 500; margin: 0.4rem 0 0.45rem; color: #FFFFFF; }
        .cn-quote p { margin: 0; font-family: var(--font-display); font-style: italic; font-size: 1.25rem; line-height: 1.58; color: var(--cn-ink); }
        .cn-quote footer { font-family: var(--font-mono); font-size: 0.66rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--cn-gold); border-top: 1px solid var(--cn-line-soft); padding-top: 0.9rem; }
        .cn-capture {
            margin-top: 2rem; padding: 2rem 2.3rem;
            border: 1px solid var(--cn-line); background: rgba(212,176,116,0.05);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .cn-capture h3 { font-family: var(--font-display); font-size: 1.7rem; margin: 0.35rem 0 0.4rem; color: #FFFFFF; }
        .cn-capture p { margin: 0; color: var(--cn-muted); font-size: 0.92rem; max-width: 600px; }

        /* 7. FAQ */
        .cn-faq { border-top: 1px solid var(--cn-line-soft); }
        .cn-faq details { border-bottom: 1px solid var(--cn-line-soft); padding: 1.35rem 0; }
        .cn-faq summary {
            font-family: var(--font-display); font-size: clamp(1.3rem, 2vw, 1.6rem); font-weight: 500;
            color: #FFFFFF; cursor: pointer; list-style: none;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .cn-faq summary::-webkit-details-marker { display: none; }
        .cn-faq summary::after { content: '+'; font-family: var(--font-mono); color: var(--cn-gold); font-size: 1.1rem; }
        .cn-faq details[open] summary::after { content: '—'; }
        .cn-faq p { margin: 0.9rem 0 0; color: var(--cn-muted); font-size: 0.94rem; line-height: 1.75; max-width: 780px; }

        /* 8. CTA / Briefing / Map */
        .cn-finale {
            background: radial-gradient(ellipse 70% 60% at 50% 100%, rgba(212,176,116,0.14), transparent 72%), #07090D;
            border-top: 1px solid var(--cn-line);
            padding: clamp(4.5rem, 8vw, 6.8rem) 0;
        }
        .cn-finale-flex { display: flex; justify-content: space-between; align-items: flex-end; gap: 2rem; flex-wrap: wrap; }
        .cn-finale h2 { font-family: var(--font-display); font-size: clamp(2.4rem, 4.8vw, 4rem); line-height: 1.03; margin: 0.6rem 0 1rem; font-weight: 500; color: #FFFFFF; max-width: 720px; }
        .cn-finale p { margin: 0; color: var(--cn-muted); max-width: 580px; line-height: 1.74; }
        .cn-briefing-grid { display: grid; grid-template-columns: 0.92fr 1.08fr; gap: 3rem; align-items: start; }
        .cn-form { display: grid; gap: 1rem; background: var(--cn-surface); border: 1px solid var(--cn-line); padding: 2rem; }
        .cn-form input {
            width: 100%; padding: 0.92rem 1rem;
            border: 1px solid var(--cn-line-soft); background: #050608;
            color: var(--cn-ink); font-family: var(--font-body); font-size: 0.92rem; outline: none;
        }
        .cn-form input:focus { border-color: var(--cn-gold); }

        /* 9. FOOTER */
        .cn-footer {
            background: #020305; padding: 3.4rem 0 4rem;
            border-top: 1px solid var(--cn-line-soft); color: var(--cn-muted);
        }
        .cn-footer-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 2rem; padding-bottom: 2.1rem; border-bottom: 1px solid var(--cn-line-soft); }
        .cn-footer strong { display: block; font-family: var(--font-display); font-size: 1.3rem; color: #FFFFFF; margin-bottom: 0.5rem; font-weight: 500; }
        .cn-footer span { font-size: 0.86rem; line-height: 1.66; display: block; }
        .cn-footer-legal {
            padding-top: 1.35rem; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
            font-family: var(--font-mono); font-size: 0.66rem; color: rgba(245, 241, 232, 0.45);
        }

        @media (max-width: 960px) {
            .cn-bar-top, .cn-bar-bot { height: 10px; }
            .cn-links, .cn-hud { display: none; }
            .cn-nav { top: 8px; }
            .cn-act-head, .cn-take, .cn-montage, .cn-reel-solutions,
            .cn-process-grid, .cn-about-grid, .cn-cards-3, .cn-briefing-grid, .cn-footer-grid {
                grid-template-columns: 1fr;
            }
            .cn-montage-spine { display: none; }
            .cn-scene-monitor { position: static; }
            .cn-hero-metrics { grid-template-columns: 1fr; gap: 0.9rem; }
            .cn-diff-grid { grid-template-columns: 1fr; }
            .cn-timecode-bar { bottom: 18px; }
        }
    </style>
</head>
<body class="skill-model" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-cinematografico" data-flagship="5k">
    <a class="pb-skip-link" href="#conteudo-principal">Ir para o conteúdo principal</a>

    <div class="cn-bar-top" id="cnBarTop" aria-hidden="true"></div>
    <div class="cn-bar-bot" id="cnBarBot" aria-hidden="true"></div>
    <div class="cn-grain" aria-hidden="true"></div>

    <!-- AI-SECTION:header:start -->
    <header class="cn-nav" id="cnNav">
        <a href="#inicio" class="cn-brand">{{ $brand }}</a>
        <div class="cn-nav-center">
            <span class="cn-hud" id="cnSceneHud">
                <span class="cn-hud-dot" aria-hidden="true"></span>
                <span id="cnSceneLabel">CENA 01 / {{ str_pad((string) $totalScenes, 2, '0', STR_PAD_LEFT) }} · ABERTURA</span>
            </span>
            <nav class="cn-links" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
        </div>
        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">{{ $pbSector['cta_principal'] }}</a>
    </header>
    <!-- AI-SECTION:header:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="cn-stage" data-section-type="hero" data-section-order="1" data-scene="CENA 01 / {{ str_pad((string) $totalScenes, 2, '0', STR_PAD_LEFT) }} · ABERTURA">
            <div class="cn-stage-media-wrap" aria-hidden="true">
                @if($heroVideo)
                    <video class="cn-reel-video" id="cnReelMedia" src="{{ $heroVideo }}" autoplay muted loop playsinline poster="{{ $heroImg ?: '' }}"></video>
                @elseif(!empty($heroFrames))
                    <img class="cn-reel-media" id="cnReelFrame" src="{{ $heroFrames[0] }}" alt="{{ $brand }}">
                @elseif(count($reelScenes) > 0)
                    @foreach($reelScenes as $idx => $sceneUrl)
                        <div class="cn-reel-scene {{ $idx === 0 ? 'is-active' : '' }}" data-reel-idx="{{ $idx }}" style="background-image:url('{{ $sceneUrl }}');"></div>
                    @endforeach
                @endif
                <div class="cn-stage-vignette"></div>
            </div>

            <div class="cn-wrap cn-stage-content">
                <span class="cn-kicker">ESTILO CINEMATOGRÁFICO · {{ mb_strtoupper($pbSector['label'], 'UTF-8') }}@if($councilBadge) · {{ $councilBadge }}@endif</span>
                <h1 class="cn-hero-title">
                    <span class="cn-mask"><span class="cn-mask-in">{{ $ctx['hero_title'] }}</span></span>
                </h1>
                <p class="cn-hero-sub cn-hero-fade">{{ $ctx['hero_subtitle'] }}</p>
                <div class="cn-hero-actions cn-hero-fade">
                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">{{ $pbSector['cta_principal'] }} →</a>
                    <a href="#servicos" class="cn-btn">{{ $pbSector['cta_secundario'] ?? 'Ver cenas & atuação' }}</a>
                </div>
                <div class="cn-hero-metrics cn-hero-fade">
                    @foreach(array_slice($ctx['proof_highlights'] ?? [], 0, 3) as $hl)
                        <div>
                            <strong>{{ $hl['value'] }}</strong>
                            <span>{{ $hl['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="cn-timecode-bar" aria-hidden="true">
                <span>35MM · 2.39:1 ANAMORPHIC</span>
                <div class="cn-tc-rail"><div class="cn-tc-fill" id="cnTcFill"></div></div>
                <span id="cnTimecode">TC 00:00:00:00</span>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            @php
                $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT);
                $sceneTag = 'CENA '.$numStr.' / '.str_pad((string) $totalScenes, 2, '0', STR_PAD_LEFT).' · '.mb_strtoupper($sec['label'] ?? $sec['type'], 'UTF-8');
            @endphp

            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'dor')
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="dor" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="cn-storyboard" id="cnStoryboard">
                            @foreach($sec['items'] as $idx => $pain)
                                <article class="cn-take">
                                    <span class="cn-take-code">TAKE {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }} · DOR</span>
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
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="cn-montage" id="cnMontage">
                            <span class="cn-montage-spine" id="cnMontageSpine" aria-hidden="true"></span>
                            <div class="cn-montage-col is-bad">
                                <div class="cn-montage-label"><span>Corte 01 · Sem direção técnica</span><span>✕</span></div>
                                <ul>
                                    @foreach($sem as $row)
                                        <li><span style="color:#E87A7A;">✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="cn-montage-col is-good">
                                <div class="cn-montage-label"><span>Corte 02 · Com {{ $brand }}</span><span>✓</span></div>
                                <ul>
                                    @foreach($com as $row)
                                        <li><span style="color:var(--cn-gold);">✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="cn-montage-bridge">
                                <span>“{{ $inf['ponte_solucao'] }}”</span>
                                <a href="#servicos">Próximo ato · Solução ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                @php $firstService = $sec['items'][0] ?? ['title' => $sec['title'], 'text' => $sec['description']]; @endphp
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>

                        <div class="cn-reel-solutions">
                            <div class="cn-scene-list" id="cnSceneList">
                                @foreach($sec['items'] as $idx => $item)
                                    <button type="button"
                                            class="cn-scene-item {{ $idx === 0 ? 'is-active' : '' }}"
                                            data-scene-idx="{{ $idx }}"
                                            data-scene-title="{{ $item['title'] }}"
                                            data-scene-text="{{ $item['text'] }}">
                                        <span class="cn-scene-idx">SC.{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <div>
                                            <strong>{{ $item['title'] }}</strong>
                                            <p>{{ $item['text'] }}</p>
                                        </div>
                                        <span class="cn-scene-arrow" aria-hidden="true">→</span>
                                    </button>
                                @endforeach
                            </div>

                            <aside class="cn-scene-monitor" aria-live="polite">
                                <div class="cn-monitor-frame">
                                    @if($servicesImg)
                                        <img src="{{ $servicesImg }}" alt="{{ $brand }}" id="cnMonitorImg" loading="lazy">
                                    @endif
                                    <div class="cn-monitor-overlay"></div>
                                    <div class="cn-monitor-hud">
                                        <span id="cnMonitorCode">SCENE 01 · ACTIVE</span>
                                        <span>{{ mb_strtoupper($pbSector['label'], 'UTF-8') }}</span>
                                    </div>
                                </div>
                                <div class="cn-monitor-body">
                                    <h3 id="cnMonitorTitle">{{ $firstService['title'] }}</h3>
                                    <p id="cnMonitorText">{{ $firstService['text'] }}</p>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">{{ $pbSector['cta_principal'] }} →</a>
                                </div>
                            </aside>
                        </div>

                        @if(!empty($sec['extra']['processo']))
                            <div class="cn-process-wrap" id="cnProcessWrap">
                                <svg class="cn-process-svg" viewBox="0 0 1200 20" preserveAspectRatio="none" aria-hidden="true">
                                    <line x1="0" y1="10" x2="1200" y2="10" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" />
                                    <line id="cnProcessLine" x1="0" y1="10" x2="1200" y2="10" stroke="#D4B074" stroke-width="2" />
                                </svg>
                                <div class="cn-process-grid">
                                    @foreach(array_slice($sec['extra']['processo'], 0, 3) as $idx => $step)
                                        <div class="cn-process-step">
                                            <small>ATO 0{{ $idx + 1 }}</small>
                                            <h4>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h4>
                                            <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'property_showcase')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="cn-cards-3">
                            @foreach($sec['items'] as $item)
                                <figure class="cn-card cn-media-card cn-reveal">
                                    <div class="cn-media-box">
                                        @if(!empty($item['image']))
                                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                        @endif
                                    </div>
                                    <figcaption>
                                        <small>{{ $item['tag'] ?? 'Curadoria' }}</small>
                                        <strong>{{ $item['title'] }}</strong>
                                        <div style="font-size:0.86rem; color:var(--cn-muted); margin-bottom:0.9rem;">{{ $item['meta'] }}</div>
                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="font-family:var(--font-mono); font-size:0.68rem; letter-spacing:0.16em; text-transform:uppercase; color:var(--cn-gold); text-decoration:none;">Solicitar ficha →</a>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="cn-capture">
                                <div>
                                    <span class="cn-act-tag" style="margin-bottom:0.25rem;">Captação de Proprietários</span>
                                    <h3>Quer vender ou alugar seu imóvel com produção de estúdio?</h3>
                                    <p>Avaliação técnica de mercado, direção fotográfica cinematográfica e assessoria documental completa.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="cn-cards-3">
                            @foreach($sec['items'] as $item)
                                <figure class="cn-card cn-media-card cn-reveal">
                                    <div class="cn-media-box">
                                        @if(!empty($item['image']))
                                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                        @endif
                                    </div>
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
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="cn-cards-3">
                            @foreach($sec['items'] as $item)
                                <article class="cn-card cn-reveal">
                                    <h3 style="font-family:var(--font-display); font-size:1.5rem; margin:0; font-weight:500; color:#FFFFFF;">{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p style="margin:0; font-size:0.92rem; line-height:1.7; color:var(--cn-muted);">{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap cn-about-grid">
                        <div class="cn-anamorphic" id="cnAboutFrame">
                            @if($aboutImg)
                                <img src="{{ $aboutImg }}" alt="{{ $brand }}" id="cnAboutImg" loading="lazy">
                            @endif
                            <span class="cn-frame-tag">{{ $councilBadge ?: $pbSector['label'] }}</span>
                        </div>
                        <div>
                            <span class="cn-act-tag">{{ $sceneTag }}</span>
                            <h2 style="margin-bottom:1.15rem;">{{ $ctx['sobre_titulo'] }}</h2>
                            <p style="font-size:0.98rem; line-height:1.82; color:rgba(245,241,232,0.82); margin:0 0 1rem;">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])
                                <p style="font-size:0.94rem; line-height:1.78; color:var(--cn-muted); margin:0;">{{ $ctx['sobre_texto_2'] }}</p>
                            @endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="cn-diff-grid">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div class="cn-diff-item">
                                            <strong>✦ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="cn-compliance">
                                    <strong style="color:var(--cn-gold);">Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }}
                                    @if($councilBadge) · {{ $councilBadge }}.@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="cn-cards-3">
                            @foreach($sec['items'] as $idx => $eth)
                                <article class="cn-card cn-reveal">
                                    <span class="cn-act-tag" style="margin:0;">0{{ $idx + 1 }} · SIGILO CFP</span>
                                    <h3 style="font-family:var(--font-display); font-size:1.5rem; margin:0; font-weight:500; color:#FFFFFF;">{{ $eth['title'] }}</h3>
                                    <p style="margin:0; font-size:0.92rem; line-height:1.72; color:var(--cn-muted);">{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="cn-act cn-act-spotlight" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>
                        <div class="cn-cards-3">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="cn-card cn-quote cn-reveal">
                                    <p>“{{ $quote['text'] }}”</p>
                                    <footer>★★★★★ · {{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="cn-act" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap">
                        <div class="cn-act-head">
                            <div>
                                <span class="cn-act-tag">{{ $sceneTag }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                            </div>
                            <p class="cn-act-lead">{{ $sec['description'] }}</p>
                        </div>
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
                    <div class="cn-wrap cn-briefing-grid">
                        <div>
                            <span class="cn-act-tag">{{ $numStr }} · Formulário de Briefing</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="cn-act-lead" style="margin-top:0.9rem;">{{ $sec['description'] }}</p>
                            <p style="margin-top:1.5rem; font-size:0.92rem; color:var(--cn-ink);">
                                <strong>{{ $address }}</strong><br>
                                <span style="color:var(--cn-muted);">{{ $phone }} · {{ $email }}</span>
                            </p>
                        </div>
                        <form class="cn-form" onsubmit="event.preventDefault(); window.open('{{ $waLink }}', '_blank', 'noopener');">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e bairro/cidade" aria-label="Metragem e localização">
                            <button type="submit" class="cn-btn cn-btn-solid" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="cn-finale" data-section-type="map_location" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap cn-finale-flex">
                        <div>
                            <span class="cn-act-tag">{{ $numStr }} · Localização &amp; Agendamento</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.9rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">{{ $pbSector['cta_final'] }} →</a>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn">Abrir no Mapa</a>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="cn-finale" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}" data-scene="{{ $sceneTag }}">
                    <div class="cn-wrap cn-finale-flex">
                        <div>
                            <span class="cn-act-tag">{{ $numStr }} · Cena Final</span>
                            <h2>{{ $pbSector['cta_final'] }}</h2>
                            <p>{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.9rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="cn-btn cn-btn-solid">{{ $pbSector['cta_principal'] }} →</a>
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
                    <strong>Atendimento</strong>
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

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            // Interactive Scene Switcher in Solução
            const sceneBtns = document.querySelectorAll('#cnSceneList .cn-scene-item');
            const monTitle = document.getElementById('cnMonitorTitle');
            const monText = document.getElementById('cnMonitorText');
            const monCode = document.getElementById('cnMonitorCode');
            const monImg = document.getElementById('cnMonitorImg');
            sceneBtns.forEach((btn, idx) => {
                btn.addEventListener('click', () => {
                    sceneBtns.forEach(b => b.classList.remove('is-active'));
                    btn.classList.add('is-active');
                    if (monTitle) monTitle.textContent = btn.dataset.sceneTitle || '';
                    if (monText) monText.textContent = btn.dataset.sceneText || '';
                    if (monCode) monCode.textContent = `SCENE ${String(idx + 1).padStart(2, '0')} · ACTIVE`;
                    if (monImg) {
                        monImg.style.transform = 'scale(1.06)';
                        setTimeout(() => { monImg.style.transform = 'scale(1)'; }, 220);
                    }
                });
            });

            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) return;

            const heroFrames = @json($heroFrames);
            const initGsap = () => {
                if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
                gsap.registerPlugin(ScrollTrigger);

                gsap.context(() => {
                    // 1. Hero Entrance Mask
                    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
                    tl.from('.cn-mask-in', { yPercent: 108, duration: 1.0 })
                      .from('.cn-hero-fade', { y: 24, opacity: 0, duration: 0.75, stagger: 0.12 }, '-=0.55');

                    // 2. Dynamic Letterbox Open + Film-Stage Scrub (Desktop pinned / Mobile smooth)
                    const barTop = document.getElementById('cnBarTop');
                    const barBot = document.getElementById('cnBarBot');
                    const tcFill = document.getElementById('cnTcFill');
                    const tcLabel = document.getElementById('cnTimecode');
                    const frameImg = document.getElementById('cnReelFrame');
                    const videoEl = document.getElementById('cnReelMedia');
                    const sceneEls = document.querySelectorAll('.cn-reel-scene');

                    const updateMediaProgress = (p) => {
                        if (tcFill) gsap.set(tcFill, { scaleX: Math.max(0.04, p) });
                        if (tcLabel) {
                            const totalSec = Math.floor(p * 24);
                            const ff = Math.floor((p * 24 - totalSec) * 24);
                            tcLabel.textContent = `TC 00:00:${String(totalSec).padStart(2, '0')}:${String(ff).padStart(2, '0')}`;
                        }
                        if (frameImg && heroFrames.length > 1) {
                            const fIdx = Math.min(heroFrames.length - 1, Math.floor(p * heroFrames.length));
                            if (frameImg.dataset.lastIdx !== String(fIdx)) {
                                frameImg.dataset.lastIdx = String(fIdx);
                                frameImg.src = heroFrames[fIdx];
                            }
                        } else if (sceneEls.length > 1) {
                            const sIdx = Math.min(sceneEls.length - 1, Math.floor(p * sceneEls.length));
                            sceneEls.forEach((el, i) => el.classList.toggle('is-active', i === sIdx));
                        }
                    };

                    const mm = gsap.matchMedia();
                    mm.add('(min-width: 960px)', () => {
                        const stageTl = gsap.timeline({
                            scrollTrigger: {
                                trigger: '#inicio',
                                start: 'top top',
                                end: '+=115%',
                                pin: true,
                                scrub: 0.5,
                                onUpdate: (self) => updateMediaProgress(self.progress),
                            },
                        });
                        if (barTop) stageTl.to(barTop, { scaleY: 0.28, ease: 'none' }, 0);
                        if (barBot) stageTl.to(barBot, { scaleY: 0.28, ease: 'none' }, 0);
                        stageTl.to('.cn-reel-media, .cn-reel-video, .cn-reel-scene', { scale: 1.0, ease: 'none' }, 0);
                    });

                    mm.add('(max-width: 959px)', () => {
                        ScrollTrigger.create({
                            trigger: '#inicio',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: true,
                            onUpdate: (self) => updateMediaProgress(self.progress),
                        });
                    });

                    // 3. Live Director Scene HUD
                    const hudLabel = document.getElementById('cnSceneLabel');
                    document.querySelectorAll('[data-scene]').forEach((sec) => {
                        ScrollTrigger.create({
                            trigger: sec,
                            start: 'top 52%',
                            end: 'bottom 48%',
                            onEnter: () => { if (hudLabel) hudLabel.textContent = sec.dataset.scene; },
                            onEnterBack: () => { if (hudLabel) hudLabel.textContent = sec.dataset.scene; },
                        });
                    });

                    // 4. Storyboard Takes Curtain Reveal
                    gsap.utils.toArray('#cnStoryboard .cn-take').forEach((take) => {
                        gsap.from(take, {
                            clipPath: 'inset(0 12% 0 0)',
                            y: 26,
                            opacity: 0,
                            duration: 0.8,
                            ease: 'power2.out',
                            scrollTrigger: { trigger: take, start: 'top 84%', once: true },
                        });
                    });

                    // 5. Montage Split Spine Draw
                    const spine = document.getElementById('cnMontageSpine');
                    if (spine) {
                        gsap.from(spine, {
                            scaleY: 0,
                            ease: 'none',
                            scrollTrigger: { trigger: '#cnMontage', start: 'top 80%', end: 'bottom 65%', scrub: 0.5 },
                        });
                    }

                    // 6. Process SVG Line Draw
                    const procLine = document.getElementById('cnProcessLine');
                    if (procLine && typeof procLine.getTotalLength === 'function') {
                        const len = procLine.getTotalLength();
                        gsap.set(procLine, { strokeDasharray: len, strokeDashoffset: len });
                        gsap.to(procLine, {
                            strokeDashoffset: 0,
                            ease: 'none',
                            scrollTrigger: { trigger: '#cnProcessWrap', start: 'top 82%', end: 'bottom 68%', scrub: 0.6 },
                        });
                    }

                    // 7. Anamorphic Authority Parallax + Clip Unmask
                    const aboutFrame = document.getElementById('cnAboutFrame');
                    const aboutImg = document.getElementById('cnAboutImg');
                    if (aboutFrame) {
                        gsap.from(aboutFrame, {
                            clipPath: 'inset(10% 0% 10% 0%)',
                            opacity: 0,
                            duration: 0.95,
                            ease: 'power3.out',
                            scrollTrigger: { trigger: aboutFrame, start: 'top 82%', once: true },
                        });
                    }
                    if (aboutImg) {
                        gsap.to(aboutImg, {
                            yPercent: 10,
                            scale: 1.0,
                            ease: 'none',
                            scrollTrigger: { trigger: '#cnAboutFrame', start: 'top bottom', end: 'bottom top', scrub: true },
                        });
                    }

                    // 8. Reveal Cards
                    gsap.utils.toArray('.cn-reveal').forEach((card, i) => {
                        gsap.from(card, {
                            y: 24,
                            opacity: 0,
                            duration: 0.72,
                            delay: (i % 3) * 0.08,
                            ease: 'power2.out',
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
