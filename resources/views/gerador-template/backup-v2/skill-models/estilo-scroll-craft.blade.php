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

    $accentLight = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#1E3A5F', false);
    $accentDark = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#60A5FA', true);
    $accentContrast = \App\Services\TemplateGeneratorService::contrastColor($accentLight);
    $accentDarkContrast = \App\Services\TemplateGeneratorService::contrastColor($accentDark);

    $storyTypes = ['dor', 'influenciar_dor', 'services_grid'];
    $storySections = array_values(array_filter($pbSections, fn ($s) => in_array($s['type'], $storyTypes, true)));
    $afterSections = array_values(array_filter($pbSections, fn ($s) => $s['type'] !== 'hero' && ! in_array($s['type'], $storyTypes, true)));
    $firstHighlight = $ctx['proof_highlights'][0] ?? ['value' => '100%', 'label' => $pbSector['label']];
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
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --sc-bg: #F3F6FA;
            --sc-surface: #FFFFFF;
            --sc-dark: #09111E;
            --sc-dark-2: #111C2F;
            --sc-ink: #0B1320;
            --sc-muted: #516075;
            --sc-line: rgba(11, 19, 32, 0.11);
            --sc-accent: {{ $accentLight }};
            --sc-accent-contrast: {{ $accentContrast }};
            --sc-accent-dark: {{ $accentDark }};
            --sc-accent-dark-contrast: {{ $accentDarkContrast }};
            --sc-gold: #D4AF6A;
            --pb-accent: var(--sc-accent);
            --font-display: 'Instrument Serif', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, monospace;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--sc-bg);
            color: var(--sc-ink);
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        img { max-width: 100%; display: block; }
        .sc-wrap { max-width: 1240px; margin: 0 auto; padding: 0 clamp(1.25rem, 3.5vw, 2.75rem); }

        /* Edge Vertical Progress Rail */
        .sc-edge-rail {
            position: fixed; right: 20px; top: 50%; transform: translateY(-50%);
            z-index: 48; display: flex; flex-direction: column; align-items: center; gap: 10px;
            padding: 12px 7px; border-radius: 999px;
            background: rgba(255, 255, 255, 0.78); backdrop-filter: blur(12px);
            border: 1px solid var(--sc-line);
            box-shadow: 0 14px 30px -18px rgba(9, 17, 30, 0.35);
        }
        .sc-edge-dot {
            width: 8px; height: 8px; border-radius: 999px;
            background: rgba(11, 19, 32, 0.22);
            transition: height .28s cubic-bezier(0.22, 1, 0.36, 1), background .25s ease;
            display: block;
        }
        .sc-edge-dot.active { height: 26px; background: var(--sc-accent); }

        /* Header */
        .sc-nav {
            position: sticky; top: 0; z-index: 45;
            background: rgba(243, 246, 250, 0.86);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--sc-line);
        }
        .sc-nav-in {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1.5rem; padding: 0.95rem 0;
        }
        .sc-brand {
            font-family: var(--font-display); font-size: 1.55rem; color: var(--sc-ink);
            text-decoration: none; line-height: 1;
            min-width: 0; max-width: clamp(180px, 55vw, 340px);
        }
        .sc-brand small {
            display: block; font-family: var(--font-mono); font-size: 0.58rem;
            letter-spacing: 0.18em; text-transform: uppercase; color: var(--sc-accent); margin-top: 3px;
        }
        .sc-links { display: flex; gap: 1.6rem; align-items: center; }
        .sc-links a {
            font-family: var(--font-mono); font-size: 0.68rem; letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--sc-muted); text-decoration: none; transition: color .2s ease;
        }
        .sc-links a:hover { color: var(--sc-accent); }

        /* Buttons */
        .sc-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            padding: 0.88rem 1.65rem; border-radius: 999px;
            background: var(--sc-ink); color: #FFFFFF; border: 1px solid var(--sc-ink);
            font-family: var(--font-mono); font-size: 0.7rem; font-weight: 600;
            letter-spacing: 0.14em; text-transform: uppercase; text-decoration: none; cursor: pointer;
            transition: background .25s ease, color .25s ease, border-color .25s ease, transform .25s ease;
        }
        .sc-btn:hover { background: var(--sc-accent); border-color: var(--sc-accent); color: var(--sc-accent-contrast); transform: translateY(-1px); }
        .sc-btn-ghost { background: transparent; color: var(--sc-ink); border-color: rgba(11, 19, 32, 0.28); }
        .sc-btn-ghost:hover { background: var(--sc-ink); color: #FFFFFF; }
        .sc-btn-light { background: var(--sc-accent-dark); border-color: var(--sc-accent-dark); color: var(--sc-accent-dark-contrast); }
        .sc-btn-light:hover { filter: brightness(1.08); }

        /* 1. HERO — 3-Plane Dimensional Parallax */
        .sc-hero {
            position: relative; overflow: hidden;
            padding: clamp(2.8rem, 5.5vw, 4.8rem) 0 clamp(4rem, 7vw, 6.2rem);
            border-bottom: 1px solid var(--sc-line);
        }
        .sc-hero-plane-bg {
            position: absolute; inset: -10% 0; z-index: 0; pointer-events: none;
            background-image:
                radial-gradient(ellipse 55% 45% at 78% 28%, color-mix(in srgb, var(--sc-accent) 14%, transparent), transparent 70%),
                linear-gradient(to right, rgba(11,19,32,0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(11,19,32,0.035) 1px, transparent 1px);
            background-size: auto, 64px 64px, 64px 64px;
            will-change: transform;
        }
        .sc-hero-grid {
            position: relative; z-index: 2;
            display: grid; grid-template-columns: 1.08fr 0.92fr;
            gap: clamp(2rem, 5vw, 4.5rem); align-items: center;
        }
        .sc-pill {
            display: inline-flex; align-items: center; gap: 0.55rem;
            padding: 0.38rem 0.85rem; border-radius: 999px;
            background: rgba(255,255,255,0.88); border: 1px solid var(--sc-line);
            font-family: var(--font-mono); font-size: 0.65rem; letter-spacing: 0.16em; text-transform: uppercase;
            color: var(--sc-accent); font-weight: 600; margin-bottom: 1.35rem;
        }
        .sc-hero h1 {
            font-family: var(--font-display); font-weight: 400;
            font-size: clamp(3rem, 6.2vw, 5.5rem); line-height: 0.98; letter-spacing: -0.02em;
            margin: 0 0 1.35rem; color: var(--sc-ink);
        }
        .sc-mask { display: block; overflow: hidden; padding-bottom: 0.06em; }
        .sc-mask-in { display: block; will-change: transform, opacity; }
        .sc-hero-sub { font-size: 1.04rem; line-height: 1.76; color: var(--sc-muted); max-width: 540px; margin: 0 0 2rem; }
        .sc-hero-actions { display: flex; gap: 0.85rem; flex-wrap: wrap; margin-bottom: 2.3rem; }
        .sc-hero-stats {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.2rem;
            border-top: 1px solid var(--sc-line); padding-top: 1.3rem;
        }
        .sc-hero-stats strong { display: block; font-family: var(--font-display); font-size: 1.9rem; color: var(--sc-ink); line-height: 1; }
        .sc-hero-stats span { display: block; font-size: 0.77rem; color: var(--sc-muted); margin-top: 0.25rem; }

        /* Hero Plane 1 (Media) + Plane 2 (Floating Depth Card) */
        .sc-hero-stage { position: relative; padding-bottom: 1.8rem; }
        .sc-hero-frame {
            position: relative; border-radius: 22px; overflow: hidden;
            aspect-ratio: 4 / 4.6; background: var(--sc-dark);
            box-shadow: 0 36px 70px -34px rgba(9, 17, 30, 0.45);
            will-change: transform;
        }
        .sc-hero-frame img {
            width: 100%; height: 114%; object-fit: cover;
            transform: translateY(-7%) scale(1.06);
            will-change: transform;
        }
        .sc-hero-frame-tag {
            position: absolute; top: 16px; left: 16px; z-index: 2;
            padding: 0.38rem 0.75rem; border-radius: 999px;
            background: rgba(9, 17, 30, 0.78); color: #F3F6FA; backdrop-filter: blur(10px);
            font-family: var(--font-mono); font-size: 0.61rem; letter-spacing: 0.16em; text-transform: uppercase;
        }
        .sc-float-card {
            position: absolute; left: -24px; bottom: 0; z-index: 3;
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 16px; padding: 1.15rem 1.4rem;
            box-shadow: 0 24px 48px -24px rgba(9, 17, 30, 0.35);
            max-width: 260px; will-change: transform;
        }
        .sc-float-card small {
            display: block; font-family: var(--font-mono); font-size: 0.6rem;
            letter-spacing: 0.16em; text-transform: uppercase; color: var(--sc-accent); font-weight: 600;
        }
        .sc-float-card strong {
            display: block; font-family: var(--font-display); font-size: 1.8rem; color: var(--sc-ink);
            line-height: 1.05; margin: 0.25rem 0 0.2rem;
        }
        .sc-float-card span { font-size: 0.78rem; color: var(--sc-muted); line-height: 1.45; display: block; }

        /* 2-3-4. STICKY SPLIT-SCREEN SCROLLYTELLING */
        .sc-story-band {
            padding: clamp(4rem, 7vw, 6.2rem) 0;
            border-bottom: 1px solid var(--sc-line);
        }
        .sc-story-grid {
            display: grid; grid-template-columns: 0.44fr 0.56fr;
            gap: clamp(2rem, 5vw, 4.5rem); align-items: start;
        }
        .sc-sticky-stage {
            position: sticky; top: 92px;
            min-height: min(76vh, 620px);
            border-radius: 24px; overflow: hidden;
            background: var(--sc-dark); color: #F3F6FA;
            padding: clamp(1.8rem, 3vw, 2.6rem);
            display: flex; flex-direction: column; justify-content: space-between;
            box-shadow: 0 34px 72px -34px rgba(9, 17, 30, 0.55);
        }
        .sc-stage-media {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: cover; opacity: 0.32;
            transform: scale(1.06);
            transition: opacity .45s ease, transform .65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .sc-stage-media.is-swapping { opacity: 0.12; transform: scale(1.12); }
        .sc-sticky-stage::after {
            content: ''; position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(180deg, rgba(9,17,30,0.45) 0%, rgba(9,17,30,0.72) 55%, rgba(9,17,30,0.96) 100%);
        }
        .sc-stage-top, .sc-stage-bot { position: relative; z-index: 2; }
        .sc-stage-kicker {
            font-family: var(--font-mono); font-size: 0.64rem; letter-spacing: 0.2em;
            text-transform: uppercase; color: var(--sc-gold); display: block;
        }
        .sc-stage-num {
            font-family: var(--font-display); font-size: clamp(4.2rem, 7vw, 6.2rem);
            line-height: 0.88; color: rgba(255,255,255,0.92); margin-top: 0.35rem;
        }
        .sc-stage-title {
            font-family: var(--font-display); font-size: clamp(1.9rem, 2.8vw, 2.6rem);
            font-weight: 400; line-height: 1.06; margin: 0 0 0.75rem; color: #FFFFFF;
        }
        .sc-stage-desc { font-size: 0.92rem; line-height: 1.68; color: rgba(243,246,250,0.76); margin: 0 0 1.4rem; }
        .sc-stage-bar { height: 3px; background: rgba(255,255,255,0.16); border-radius: 999px; overflow: hidden; }
        .sc-stage-bar span {
            display: block; height: 100%; width: 33%; background: var(--sc-gold);
            transition: width .4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Story Narrative Column */
        .sc-story-chapters { display: flex; flex-direction: column; gap: clamp(3.5rem, 6vw, 5.5rem); }
        .sc-chapter { scroll-margin-top: 104px; }
        .sc-kicker {
            font-family: var(--font-mono); font-size: 0.66rem; letter-spacing: 0.2em;
            text-transform: uppercase; color: var(--sc-accent); font-weight: 600;
            display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 0.6rem;
        }
        .sc-kicker::before { content: ''; width: 18px; height: 1px; background: currentColor; }
        .sc-chapter h2, .sc-sec h2 {
            font-family: var(--font-display); font-weight: 400;
            font-size: clamp(2.15rem, 3.8vw, 3.4rem); line-height: 1.04; letter-spacing: -0.02em;
            margin: 0 0 0.85rem; color: var(--sc-ink);
        }
        .sc-lead { margin: 0 0 1.8rem; font-size: 0.98rem; line-height: 1.75; color: var(--sc-muted); max-width: 600px; }

        /* Pain items */
        .sc-pain-list { display: grid; gap: 1rem; }
        .sc-pain-card {
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 16px; padding: 1.55rem 1.7rem;
            display: grid; grid-template-columns: 44px 1fr; gap: 1rem; align-items: start;
        }
        .sc-pain-idx { font-family: var(--font-mono); font-size: 0.72rem; color: var(--sc-accent); font-weight: 600; padding-top: 0.2rem; }
        .sc-pain-card h3 { font-family: var(--font-display); font-size: 1.5rem; font-weight: 400; margin: 0 0 0.4rem; line-height: 1.15; }
        .sc-pain-card p { margin: 0; font-size: 0.92rem; line-height: 1.7; color: var(--sc-muted); }

        /* Influenciar a Dor */
        .sc-compare { display: grid; gap: 1rem; }
        .sc-compare-box {
            border-radius: 18px; padding: 1.7rem 1.85rem;
            border: 1px solid var(--sc-line); background: var(--sc-surface);
        }
        .sc-compare-box.is-good {
            background: var(--sc-dark); color: #F3F6FA; border-color: rgba(212,175,106,0.32);
        }
        .sc-compare-tag {
            font-family: var(--font-mono); font-size: 0.65rem; letter-spacing: 0.18em; text-transform: uppercase;
            font-weight: 600; display: block; margin-bottom: 1rem;
        }
        .sc-compare-box.is-bad .sc-compare-tag { color: #B91C1C; }
        .sc-compare-box.is-good .sc-compare-tag { color: var(--sc-gold); }
        .sc-compare-box ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.8rem; }
        .sc-compare-box li { display: grid; grid-template-columns: 20px 1fr; gap: 0.65rem; font-size: 0.92rem; line-height: 1.62; }
        .sc-bridge {
            margin-top: 1.25rem; padding: 1.25rem 1.5rem; border-radius: 14px;
            background: color-mix(in srgb, var(--sc-accent) 9%, var(--sc-surface));
            border-left: 3px solid var(--sc-accent);
            font-size: 0.94rem; line-height: 1.65; color: var(--sc-ink);
        }

        /* Solução & Processo SVG Vertical */
        .sc-service-list { display: grid; gap: 1rem; }
        .sc-service-row {
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 16px; padding: 1.6rem 1.75rem;
            transition: border-color .25s ease, transform .25s ease;
        }
        .sc-service-row:hover { border-color: var(--sc-accent); transform: translateX(6px); }
        .sc-service-top { display: flex; justify-content: space-between; align-items: baseline; gap: 1rem; margin-bottom: 0.45rem; }
        .sc-service-row h3 { font-family: var(--font-display); font-size: 1.58rem; font-weight: 400; margin: 0; line-height: 1.15; }
        .sc-service-num { font-family: var(--font-mono); font-size: 0.68rem; color: var(--sc-accent); }
        .sc-service-row p { margin: 0 0 0.85rem; font-size: 0.92rem; line-height: 1.68; color: var(--sc-muted); }
        .sc-service-link { font-family: var(--font-mono); font-size: 0.67rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--sc-accent); text-decoration: none; font-weight: 600; }

        .sc-process {
            margin-top: 2rem; position: relative; padding-left: 2rem;
            display: grid; gap: 1.4rem;
        }
        .sc-process-svg {
            position: absolute; left: 6px; top: 8px; bottom: 8px; width: 4px; height: calc(100% - 16px);
        }
        .sc-process-item small { font-family: var(--font-mono); font-size: 0.64rem; letter-spacing: 0.18em; color: var(--sc-accent); font-weight: 600; }
        .sc-process-item h4 { font-family: var(--font-display); font-size: 1.38rem; font-weight: 400; margin: 0.25rem 0 0.35rem; }
        .sc-process-item p { margin: 0; font-size: 0.9rem; line-height: 1.68; color: var(--sc-muted); }

        /* Subsequent Sections (5 to 9) */
        .sc-sec { padding: clamp(4.2rem, 7vw, 6.2rem) 0; border-bottom: 1px solid var(--sc-line); }
        .sc-sec-white { background: var(--sc-surface); }
        .sc-sec-head { display: grid; grid-template-columns: 0.42fr 0.58fr; gap: 2rem; align-items: end; margin-bottom: clamp(2.2rem, 4vw, 3.4rem); }
        .sc-about-grid { display: grid; grid-template-columns: 0.88fr 1.12fr; gap: clamp(2rem, 5vw, 4.5rem); align-items: center; }
        .sc-about-frame {
            border-radius: 22px; overflow: hidden; aspect-ratio: 4 / 4.5;
            background: var(--sc-dark); position: relative;
        }
        .sc-about-frame img { width: 100%; height: 114%; object-fit: cover; transform: translateY(-7%) scale(1.06); will-change: transform; }
        .sc-diff-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.15rem; margin: 1.6rem 0; padding-top: 1.4rem; border-top: 1px solid var(--sc-line); }
        .sc-diff-item strong { display: block; font-size: 0.9rem; color: var(--sc-ink); margin-bottom: 0.2rem; }
        .sc-diff-item span { font-size: 0.84rem; color: var(--sc-muted); line-height: 1.58; }
        .sc-compliance { padding: 1rem 1.25rem; border-left: 3px solid var(--sc-accent); background: var(--sc-bg); font-size: 0.82rem; color: var(--sc-muted); line-height: 1.65; }

        .sc-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .sc-card {
            margin: 0; background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 18px; padding: 1.75rem;
            display: flex; flex-direction: column; justify-content: space-between; gap: 1.1rem;
        }
        .sc-media-card { padding: 0; overflow: hidden; }
        .sc-media-card .sc-media-box { aspect-ratio: 4 / 3; overflow: hidden; background: var(--sc-dark); }
        .sc-media-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(0.22, 1, 0.36, 1); }
        .sc-media-card:hover img { transform: scale(1.06); }
        .sc-media-card figcaption { padding: 1.25rem 1.4rem 1.5rem; }
        .sc-media-card small { font-family: var(--font-mono); font-size: 0.63rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--sc-accent); font-weight: 600; }
        .sc-media-card strong { display: block; font-family: var(--font-display); font-size: 1.45rem; font-weight: 400; margin: 0.35rem 0 0.4rem; }
        .sc-quote p { margin: 0; font-family: var(--font-display); font-style: italic; font-size: 1.3rem; line-height: 1.52; color: var(--sc-ink); }
        .sc-quote footer { font-family: var(--font-mono); font-size: 0.66rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--sc-muted); border-top: 1px solid var(--sc-line); padding-top: 0.85rem; }
        .sc-capture {
            margin-top: 2rem; padding: 2rem 2.25rem; border-radius: 18px;
            background: var(--sc-dark); color: #F3F6FA;
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .sc-capture h3 { font-family: var(--font-display); font-size: 1.8rem; font-weight: 400; margin: 0.3rem 0 0.35rem; color: #FFFFFF; }
        .sc-capture p { margin: 0; color: rgba(243,246,250,0.74); font-size: 0.92rem; max-width: 580px; }

        /* FAQ */
        .sc-faq { border-top: 1px solid var(--sc-line); }
        .sc-faq details { border-bottom: 1px solid var(--sc-line); padding: 1.3rem 0; }
        .sc-faq summary {
            font-family: var(--font-display); font-size: clamp(1.3rem, 2vw, 1.65rem); font-weight: 400;
            cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .sc-faq summary::-webkit-details-marker { display: none; }
        .sc-faq summary::after { content: '+'; font-family: var(--font-mono); color: var(--sc-accent); }
        .sc-faq details[open] summary::after { content: '—'; }
        .sc-faq p { margin: 0.85rem 0 0; color: var(--sc-muted); font-size: 0.94rem; line-height: 1.74; max-width: 780px; }

        /* CTA / Briefing / Footer */
        .sc-cta-dark { background: var(--sc-dark); color: #F3F6FA; padding: clamp(4.2rem, 7vw, 6.2rem) 0; }
        .sc-cta-dark h2 { font-family: var(--font-display); font-size: clamp(2.4rem, 4.5vw, 3.8rem); font-weight: 400; line-height: 1.04; margin: 0.6rem 0 0.95rem; color: #FFFFFF; max-width: 720px; }
        .sc-cta-dark p { margin: 0; color: rgba(243,246,250,0.75); max-width: 580px; line-height: 1.72; }
        .sc-cta-flex { display: flex; justify-content: space-between; align-items: flex-end; gap: 2rem; flex-wrap: wrap; }
        .sc-briefing-grid { display: grid; grid-template-columns: 0.92fr 1.08fr; gap: 3rem; align-items: start; }
        .sc-form { display: grid; gap: 1rem; background: var(--sc-surface); border: 1px solid var(--sc-line); border-radius: 18px; padding: 2rem; }
        .sc-form input { width: 100%; padding: 0.9rem 1rem; border: 1px solid var(--sc-line); border-radius: 10px; background: var(--sc-bg); color: var(--sc-ink); font-family: var(--font-body); font-size: 0.92rem; }

        .sc-footer { background: #050911; color: rgba(243,246,250,0.72); padding: 3.4rem 0 2.5rem; border-top: 1px solid rgba(255,255,255,0.08); }
        .sc-footer-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 2rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sc-footer strong { display: block; font-family: var(--font-display); font-size: 1.35rem; font-weight: 400; color: #FFFFFF; margin-bottom: 0.45rem; }
        .sc-footer span { font-size: 0.86rem; line-height: 1.66; display: block; }
        .sc-footer-legal { padding-top: 1.35rem; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; font-family: var(--font-mono); font-size: 0.66rem; color: rgba(243,246,250,0.45); }

        @media (max-width: 960px) {
            .sc-links, .sc-edge-rail { display: none; }
            .sc-hero-grid, .sc-story-grid, .sc-sec-head, .sc-about-grid,
            .sc-grid-3, .sc-briefing-grid, .sc-footer-grid { grid-template-columns: 1fr; }
            .sc-sticky-stage { position: relative; top: auto; min-height: 300px; }
            .sc-float-card { position: relative; left: auto; bottom: auto; margin-top: 1rem; max-width: none; }
            .sc-hero-stats, .sc-diff-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-scroll-craft" data-style-label="ESTILO SCROLL CRAFT" data-flagship="5k">
    <a class="pb-skip-link" href="#conteudo-principal">Ir para o conteúdo principal</a>

    <!-- Rail Vertical Lateral -->
    <nav class="sc-edge-rail" aria-label="Navegação rápida">
        <a href="#inicio" class="sc-edge-dot active" data-rail-target="inicio" title="Início"></a>
        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            <a href="#{{ $sec['id'] }}" class="sc-edge-dot" data-rail-target="{{ $sec['id'] }}" title="{{ $sec['title'] }}"></a>
        @endforeach
    </nav>

    <!-- AI-SECTION:header:start -->
    <header class="sc-nav">
        <div class="sc-wrap sc-nav-in">
            <a href="#inicio" class="sc-brand">
                {{ $brand }}
                <small>{{ $councilBadge ?: $pbSector['label'] }}</small>
            </a>
            <nav class="sc-links" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>
    <!-- AI-SECTION:header:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="sc-hero" data-section-type="hero" data-section-order="1">
            <div class="sc-hero-plane-bg" id="scPlaneBg" aria-hidden="true"></div>
            <div class="sc-wrap sc-hero-grid">
                <div id="scPlaneText">
                    <span class="sc-pill">{{ mb_strtoupper($pbSector['label'], 'UTF-8') }}@if($councilBadge) · {{ $councilBadge }}@endif</span>
                    <h1>
                        <span class="sc-mask"><span class="sc-mask-in">{{ $ctx['hero_title'] }}</span></span>
                    </h1>
                    <p class="sc-hero-sub sc-hero-fade">{{ $ctx['hero_subtitle'] }}</p>
                    <div class="sc-hero-actions sc-hero-fade">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn">{{ $pbSector['cta_principal'] }} →</a>
                        <a href="#servicos" class="sc-btn sc-btn-ghost">{{ $pbSector['cta_secundario'] ?? 'Explorar jornada' }}</a>
                    </div>
                    <div class="sc-hero-stats sc-hero-fade">
                        @foreach(array_slice($ctx['proof_highlights'] ?? [], 0, 3) as $hl)
                            <div>
                                <strong>{{ $hl['value'] }}</strong>
                                <span>{{ $hl['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="sc-hero-stage">
                    <div class="sc-hero-frame" id="scPlaneMedia">
                        @if(!empty($ctx['hero_video_url']))
                            <video src="{{ $ctx['hero_video_url'] }}" autoplay muted loop playsinline poster="{{ $ctx['hero_poster_url'] ?? ($heroImg ?: '') }}" id="scHeroImg" style="width:100%;height:114%;object-fit:cover;transform:translateY(-7%) scale(1.06);"></video>
                        @elseif($heroImg)
                            <img src="{{ $heroImg }}" alt="{{ $brand }}" id="scHeroImg">
                        @endif
                        <span class="sc-hero-frame-tag">{{ $councilBadge ?: $pbSector['label'] }}</span>
                    </div>
                    <div class="sc-float-card" id="scPlaneFloat">
                        <small>Destaque Real</small>
                        <strong>{{ $firstHighlight['value'] }}</strong>
                        <span>{{ $firstHighlight['label'] }}</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @if(count($storySections) > 0)
            @php $firstStory = $storySections[0]; @endphp
            <section class="sc-story-band" id="scStoryBand">
                <div class="sc-wrap sc-story-grid">
                    <aside class="sc-sticky-stage" id="scStickyStage" aria-live="polite">
                        @if($heroImg)
                            <img src="{{ $heroImg }}" alt="{{ $brand }}" class="sc-stage-media" id="scStageMedia">
                        @endif
                        <div class="sc-stage-top">
                            <span class="sc-stage-kicker" id="scStageKicker">{{ $pbSector['label'] }}</span>
                            <div class="sc-stage-num" id="scStageNum">01</div>
                        </div>
                        <div class="sc-stage-bot">
                            <h3 class="sc-stage-title" id="scStageTitle">{{ $firstStory['title'] }}</h3>
                            <p class="sc-stage-desc" id="scStageDesc">{{ $firstStory['description'] }}</p>
                            <div class="sc-stage-bar"><span id="scStageBarFill"></span></div>
                        </div>
                    </aside>

                    <div class="sc-story-chapters">
                        @foreach($storySections as $sIdx => $sec)
                            @php
                                $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT);
                                $stageImg = $sec['type'] === 'services_grid' ? ($servicesImg ?: $heroImg) : ($sec['type'] === 'influenciar_dor' ? ($aboutImg ?: $heroImg) : $heroImg);
                                $pct = round((($sIdx + 1) / max(1, count($storySections))) * 100);
                            @endphp
                            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
                            @if($sec['type'] === 'dor')
                                <section id="{{ $sec['id'] }}" class="sc-chapter" data-section-type="dor" data-section-order="{{ $sec['order'] }}"
                                         data-stage-num="01" data-stage-kicker="{{ $pbSector['label'] }}"
                                         data-stage-title="{{ $sec['title'] }}" data-stage-desc="{{ $sec['description'] }}"
                                         data-stage-img="{{ $stageImg }}" data-stage-pct="{{ $pct }}">
                                    <span class="sc-kicker">{{ $pbSector['label'] }}</span>
                                    <h2>{{ $sec['title'] }}</h2>
                                    <p class="sc-lead">{{ $sec['description'] }}</p>
                                    <div class="sc-pain-list">
                                        @foreach($sec['items'] as $idx => $pain)
                                            <article class="sc-pain-card sc-reveal">
                                                <span class="sc-pain-idx">0{{ $idx + 1 }}</span>
                                                <div>
                                                    <h3>{{ $pain['titulo'] ?? ($pain['title'] ?? '') }}</h3>
                                                    <p>{{ $pain['texto'] ?? ($pain['text'] ?? '') }}</p>
                                                </div>
                                            </article>
                                        @endforeach
                                    </div>
                                </section>

                            @elseif($sec['type'] === 'influenciar_dor')
                                @php
                                    $inf = is_array($sec['items'] ?? null) ? $sec['items'] : [];
                                    $sem = is_array($inf['sem_especialista'] ?? null) ? $inf['sem_especialista'] : [];
                                    $com = is_array($inf['com_especialista'] ?? null) ? $inf['com_especialista'] : [];
                                @endphp
                                <section id="{{ $sec['id'] }}" class="sc-chapter" data-section-type="influenciar_dor" data-section-order="{{ $sec['order'] }}"
                                         data-stage-num="02" data-stage-kicker="{{ $brand }}"
                                         data-stage-title="{{ $sec['title'] }}" data-stage-desc="{{ $sec['description'] }}"
                                         data-stage-img="{{ $stageImg }}" data-stage-pct="{{ $pct }}">
                                    <span class="sc-kicker">{{ $brand }}</span>
                                    <h2>{{ $sec['title'] }}</h2>
                                    <p class="sc-lead">{{ $sec['description'] }}</p>
                                    <div class="sc-compare">
                                        <div class="sc-compare-box is-bad sc-reveal">
                                            <span class="sc-compare-tag">✕ Sem acompanhamento especializado</span>
                                            <ul>
                                                @foreach($sem as $row)
                                                    <li><span style="color:#B91C1C; font-weight:700;">✕</span><span>{{ $row }}</span></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="sc-compare-box is-good sc-reveal">
                                            <span class="sc-compare-tag">✓ Com método · {{ $brand }}</span>
                                            <ul>
                                                @foreach($com as $row)
                                                    <li><span style="color:var(--sc-gold); font-weight:700;">✓</span><span>{{ $row }}</span></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    @if(!empty($inf['ponte_solucao']))
                                        <div class="sc-bridge">{{ $inf['ponte_solucao'] }}</div>
                                    @endif
                                </section>

                            @elseif($sec['type'] === 'services_grid')
                                <section id="{{ $sec['id'] }}" class="sc-chapter" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}"
                                         data-stage-num="03" data-stage-kicker="{{ $pbSector['label'] }}"
                                         data-stage-title="{{ $sec['title'] }}" data-stage-desc="{{ $sec['description'] }}"
                                         data-stage-img="{{ $stageImg }}" data-stage-pct="{{ $pct }}">
                                    <span class="sc-kicker">{{ $pbSector['label'] }}</span>
                                    <h2>{{ $sec['title'] }}</h2>
                                    <p class="sc-lead">{{ $sec['description'] }}</p>
                                    <div class="sc-service-list">
                                        @foreach($sec['items'] as $idx => $item)
                                            <article class="sc-service-row sc-reveal">
                                                <div class="sc-service-top">
                                                    <h3>{{ $item['title'] }}</h3>
                                                    <span class="sc-service-num">0{{ $idx + 1 }}</span>
                                                </div>
                                                <p>{{ $item['text'] }}</p>
                                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-service-link">{{ $pbSector['cta_principal'] }} →</a>
                                            </article>
                                        @endforeach
                                    </div>
                                    @if(!empty($sec['extra']['processo']))
                                        <div class="sc-process" id="scProcessWrap">
                                            <svg class="sc-process-svg" viewBox="0 0 4 300" preserveAspectRatio="none" aria-hidden="true">
                                                <line x1="2" y1="0" x2="2" y2="300" stroke="rgba(11,19,32,0.14)" stroke-width="2" />
                                                <line id="scProcessLine" x1="2" y1="0" x2="2" y2="300" stroke="{{ $accentLight }}" stroke-width="3" />
                                            </svg>
                                            @foreach(array_slice($sec['extra']['processo'], 0, 3) as $idx => $step)
                                                <div class="sc-process-item">
                                                    <small>0{{ $idx + 1 }}</small>
                                                    <h4>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h4>
                                                    <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </section>
                            @endif
                            <!-- AI-SECTION:{{ $sec['id'] }}:end -->
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @foreach($afterSections as $sec)
            @php $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT); @endphp
            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'property_showcase')
                <section id="{{ $sec['id'] }}" class="sc-sec sc-sec-white" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <div><span class="sc-kicker">{{ $numStr }} · Curadoria Imobiliária</span><h2>{{ $sec['title'] }}</h2></div>
                            <p class="sc-lead" style="margin:0;">{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $item)
                                <figure class="sc-card sc-media-card sc-reveal">
                                    <div class="sc-media-box">@if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">@endif</div>
                                    <figcaption>
                                        <small>{{ $item['tag'] ?? 'Selecionado' }}</small>
                                        <strong>{{ $item['title'] }}</strong>
                                        <div style="font-size:0.86rem; color:var(--sc-muted); margin-bottom:0.85rem;">{{ $item['meta'] }}</div>
                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-service-link">Solicitar ficha →</a>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="sc-capture">
                                <div>
                                    <span class="sc-stage-kicker">Captação de Proprietários</span>
                                    <h3>Quer vender ou alugar seu imóvel com segurança?</h3>
                                    <p>Avaliação técnica de mercado, produção fotográfica profissional e assessoria documental completa.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn sc-btn-light">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="sc-sec sc-sec-white" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <div><span class="sc-kicker">{{ $numStr }} · Portfólio Selecionado</span><h2>{{ $sec['title'] }}</h2></div>
                            <p class="sc-lead" style="margin:0;">{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $item)
                                <figure class="sc-card sc-media-card sc-reveal">
                                    <div class="sc-media-box">@if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">@endif</div>
                                    <figcaption><small>{{ $item['meta'] }}</small><strong>{{ $item['title'] }}</strong></figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'insurances_convenios')
                <section id="{{ $sec['id'] }}" class="sc-sec sc-sec-white" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <div><span class="sc-kicker">{{ $numStr }} · Convênios &amp; Estrutura</span><h2>{{ $sec['title'] }}</h2></div>
                            <p class="sc-lead" style="margin:0;">{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $item)
                                <article class="sc-card sc-reveal">
                                    <h3 style="font-family:var(--font-display); font-size:1.55rem; font-weight:400; margin:0;">{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p style="margin:0; font-size:0.92rem; line-height:1.7; color:var(--sc-muted);">{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="sc-sec sc-sec-white" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap sc-about-grid">
                        <div class="sc-about-frame" id="scAboutFrame">
                            @if($aboutImg)<img src="{{ $aboutImg }}" alt="{{ $brand }}" id="scAboutImg" loading="lazy">@endif
                            <span class="sc-hero-frame-tag">{{ $councilBadge ?: $pbSector['label'] }}</span>
                        </div>
                        <div>
                            <span class="sc-kicker">{{ $pbSector['label'] }}</span>
                            <h2>{{ $ctx['sobre_titulo'] }}</h2>
                            <p class="sc-lead" style="margin-bottom:1rem;">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])<p style="font-size:0.94rem; line-height:1.76; color:var(--sc-muted); margin:0;">{{ $ctx['sobre_texto_2'] }}</p>@endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="sc-diff-grid">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div class="sc-diff-item">
                                            <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="sc-compliance">
                                    <strong>Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }}@if($councilBadge) · {{ $councilBadge }}.@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <div><span class="sc-kicker">{{ $numStr }} · Ética &amp; Sigilo (CFP)</span><h2>{{ $sec['title'] }}</h2></div>
                            <p class="sc-lead" style="margin:0;">{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $idx => $eth)
                                <article class="sc-card sc-reveal">
                                    <span class="sc-kicker" style="margin:0;">0{{ $idx + 1 }} · CFP</span>
                                    <h3 style="font-family:var(--font-display); font-size:1.5rem; font-weight:400; margin:0;">{{ $eth['title'] }}</h3>
                                    <p style="margin:0; font-size:0.92rem; line-height:1.7; color:var(--sc-muted);">{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <div><span class="sc-kicker">{{ $numStr }} · Prova Social</span><h2>{{ $sec['title'] }}</h2></div>
                            <p class="sc-lead" style="margin:0;">{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="sc-card sc-quote sc-reveal">
                                    <p>“{{ $quote['text'] }}”</p>
                                    <footer>★★★★★ · {{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="sc-sec sc-sec-white" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <div><span class="sc-kicker">{{ $numStr }} · Esclarecimentos</span><h2>{{ $sec['title'] }}</h2></div>
                            <p class="sc-lead" style="margin:0;">{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-faq">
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
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap sc-briefing-grid">
                        <div>
                            <span class="sc-kicker">{{ $numStr }} · Formulário de Briefing</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="sc-lead">{{ $sec['description'] }}</p>
                            <p style="font-size:0.92rem; color:var(--sc-ink);"><strong>{{ $address }}</strong><br><span style="color:var(--sc-muted);">{{ $phone }} · {{ $email }}</span></p>
                        </div>
                        <form class="sc-form" onsubmit="return window.__pbSubmitBriefing ? window.__pbSubmitBriefing(event, this, '{{ $waLink }}') : (event.preventDefault(), window.open('{{ $waLink }}', '_blank', 'noopener'));">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e bairro/cidade" aria-label="Metragem e localização">
                            <button type="submit" class="sc-btn" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="sc-cta-dark" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap sc-cta-flex">
                        <div>
                            <span class="sc-stage-kicker">{{ $pbSector['label'] }} · Localização</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn sc-btn-light">{{ $pbSector['cta_final'] }} →</a>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn sc-btn-ghost" style="color:#fff; border-color:rgba(255,255,255,0.34);">Abrir no Mapa</a>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="sc-cta-dark" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                    <div class="sc-wrap sc-cta-flex">
                        <div>
                            <span class="sc-stage-kicker">{{ $pbSector['label'] }}</span>
                            <h2>{{ $pbSector['cta_final'] }}</h2>
                            <p>{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn sc-btn-light">{{ $pbSector['cta_principal'] }} →</a>
                            @if(preg_replace('/\D+/', '', (string) $phone) !== '')
                                <a href="tel:{{ preg_replace('/\D+/', '', (string) $phone) }}" class="sc-btn sc-btn-ghost" style="color:#fff; border-color:rgba(255,255,255,0.34);">{{ $phone }}</a>
                            @endif
                        </div>
                    </div>
                </section>
            @endif
            <!-- AI-SECTION:{{ $sec['id'] }}:end -->
        @endforeach
    </main>

    <!-- AI-SECTION:footer:start -->
    <footer class="sc-footer" data-section-type="footer">
        <div class="sc-wrap">
            <div class="sc-footer-grid">
                <div><strong>{{ $brand }}</strong><span>{{ $address }}</span></div>
                <div><strong>Atendimento</strong><span>{{ $phone }}<br>{{ $email }}</span></div>
                <div><strong>Registro Profissional</strong><span>{{ $councilBadge ?: $pbSector['council']['label'] }}</span></div>
            </div>
            <div class="sc-footer-legal">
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

            // Sticky Stage Updater
            const stageNum = document.getElementById('scStageNum');
            const stageKicker = document.getElementById('scStageKicker');
            const stageTitle = document.getElementById('scStageTitle');
            const stageDesc = document.getElementById('scStageDesc');
            const stageMedia = document.getElementById('scStageMedia');
            const stageBar = document.getElementById('scStageBarFill');

            const applyStage = (el) => {
                if (!el) return;
                if (stageNum) stageNum.textContent = el.dataset.stageNum || '';
                if (stageKicker) stageKicker.textContent = el.dataset.stageKicker || '';
                if (stageTitle) stageTitle.textContent = el.dataset.stageTitle || '';
                if (stageDesc) stageDesc.textContent = el.dataset.stageDesc || '';
                if (stageBar) stageBar.style.width = (el.dataset.stagePct || '33') + '%';
                if (stageMedia && el.dataset.stageImg && stageMedia.getAttribute('src') !== el.dataset.stageImg) {
                    stageMedia.classList.add('is-swapping');
                    setTimeout(() => {
                        stageMedia.src = el.dataset.stageImg;
                        stageMedia.classList.remove('is-swapping');
                    }, 180);
                }
            };

            const railDots = document.querySelectorAll('.sc-edge-dot');
            const setRail = (id) => {
                railDots.forEach(d => d.classList.toggle('active', d.dataset.railTarget === id));
            };

            if (reduced) return;

            const initGsap = () => {
                if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
                gsap.registerPlugin(ScrollTrigger);

                gsap.context(() => {
                    // 1. Hero Entrance
                    gsap.timeline({ defaults: { ease: 'power3.out' } })
                        .from('.sc-mask-in', { yPercent: 106, duration: 0.95 })
                        .from('.sc-hero-fade', { y: 20, opacity: 0, duration: 0.7, stagger: 0.1 }, '-=0.55')
                        .from('#scPlaneMedia', { clipPath: 'inset(10% 0% 0% 0%)', opacity: 0, duration: 0.95 }, '-=0.7')
                        .from('#scPlaneFloat', { y: 28, opacity: 0, duration: 0.75 }, '-=0.5');

                    // 2. Hero 3-Plane Multi-Depth Parallax Scrub (Desktop)
                    const mm = gsap.matchMedia();
                    mm.add('(min-width: 960px)', () => {
                        gsap.to('#scPlaneBg', { yPercent: 16, ease: 'none', scrollTrigger: { trigger: '#inicio', start: 'top top', end: 'bottom top', scrub: true } });
                        gsap.to('#scHeroImg', { yPercent: 12, scale: 1.0, ease: 'none', scrollTrigger: { trigger: '#inicio', start: 'top top', end: 'bottom top', scrub: true } });
                        gsap.to('#scPlaneFloat', { yPercent: -26, ease: 'none', scrollTrigger: { trigger: '#inicio', start: 'top top', end: 'bottom top', scrub: true } });
                    });

                    // 3. Sticky Stage Chapter Morphs
                    document.querySelectorAll('.sc-chapter').forEach((chap) => {
                        ScrollTrigger.create({
                            trigger: chap,
                            start: 'top 52%',
                            end: 'bottom 48%',
                            onEnter: () => applyStage(chap),
                            onEnterBack: () => applyStage(chap),
                        });
                    });

                    // 4. Vertical Edge Rail Sync
                    document.querySelectorAll('section[id]').forEach((sec) => {
                        ScrollTrigger.create({
                            trigger: sec,
                            start: 'top 50%',
                            end: 'bottom 50%',
                            onEnter: () => setRail(sec.id),
                            onEnterBack: () => setRail(sec.id),
                        });
                    });

                    // 5. Vertical Process SVG Line Draw
                    const procLine = document.getElementById('scProcessLine');
                    if (procLine && typeof procLine.getTotalLength === 'function') {
                        const len = procLine.getTotalLength();
                        gsap.set(procLine, { strokeDasharray: len, strokeDashoffset: len });
                        gsap.to(procLine, {
                            strokeDashoffset: 0,
                            ease: 'none',
                            scrollTrigger: { trigger: '#scProcessWrap', start: 'top 80%', end: 'bottom 60%', scrub: 0.5 },
                        });
                    }

                    // 6. Authority Frame Parallax + Unmask
                    const aboutFrame = document.getElementById('scAboutFrame');
                    const aboutImg = document.getElementById('scAboutImg');
                    if (aboutFrame) {
                        gsap.from(aboutFrame, {
                            clipPath: 'inset(12% 0% 0% 0%)', opacity: 0, duration: 0.9, ease: 'power3.out',
                            scrollTrigger: { trigger: aboutFrame, start: 'top 82%', once: true },
                        });
                    }
                    if (aboutImg) {
                        gsap.to(aboutImg, {
                            yPercent: 10, scale: 1.0, ease: 'none',
                            scrollTrigger: { trigger: '#scAboutFrame', start: 'top bottom', end: 'bottom top', scrub: true },
                        });
                    }

                    // 7. Reveal Cards
                    gsap.utils.toArray('.sc-reveal').forEach((card, i) => {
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
