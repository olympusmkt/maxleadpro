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
    $roman = ['i.', 'ii.', 'iii.', 'iv.', 'v.', 'vi.'];
    $romanUpper = ['I', 'II', 'III', 'IV', 'V', 'VI'];

    $accentLight = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#6B1D2C', false);
    $accentDark = \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#C8A46A', true);
    $accentContrast = \App\Services\TemplateGeneratorService::contrastColor($accentLight);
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --ed-paper: #F6F1E7;
            --ed-paper-alt: #ECE4D5;
            --ed-surface: #FBF8F2;
            --ed-ink: #111317;
            --ed-ink-soft: #191C23;
            --ed-muted: #525763;
            --ed-rule: rgba(17, 19, 23, 0.14);
            --ed-rule-dark: rgba(246, 241, 231, 0.16);
            --ed-accent: {{ $accentLight }};
            --ed-accent-contrast: {{ $accentContrast }};
            --ed-accent-dark: {{ $accentDark }};
            --ed-accent-dark-contrast: {{ $accentDarkContrast }};
            --ed-brass: #A67C3D;
            --pb-accent: var(--ed-accent);
            --font-display: 'Cormorant Garamond', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, monospace;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--ed-paper);
            color: var(--ed-ink);
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        img { max-width: 100%; display: block; }
        .ed-wrap { max-width: 1240px; margin: 0 auto; padding: 0 clamp(1.25rem, 3.5vw, 2.75rem); }

        /* Progress Bar + Masthead */
        .ed-masthead {
            position: sticky; top: 0; z-index: 50;
            background: rgba(246, 241, 231, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--ed-rule);
            transition: background .3s ease, box-shadow .3s ease;
        }
        .ed-masthead.is-scrolled {
            background: rgba(246, 241, 231, 0.96);
            box-shadow: 0 12px 34px -24px rgba(17, 19, 23, 0.32);
        }
        .ed-progress-track {
            position: absolute; left: 0; right: 0; bottom: -1px; height: 2px;
            background: transparent; overflow: hidden; pointer-events: none;
        }
        .ed-progress-bar {
            height: 100%; width: 100%;
            background: var(--ed-accent);
            transform-origin: left center;
            transform: scaleX(0);
            will-change: transform;
        }
        .ed-masthead-in {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1.5rem; padding: 1.05rem 0;
            transition: padding .25s ease;
        }
        .ed-masthead.is-scrolled .ed-masthead-in { padding: 0.72rem 0; }
        .ed-logo {
            font-family: var(--font-display);
            font-size: 1.48rem; font-weight: 700; color: var(--ed-ink);
            text-decoration: none; line-height: 1.05; letter-spacing: -0.01em;
        }
        .ed-logo small {
            display: block; font-family: var(--font-mono);
            font-size: 0.6rem; letter-spacing: 0.22em; text-transform: uppercase;
            color: var(--ed-brass); font-weight: 600; margin-top: 3px;
        }
        .ed-nav { display: flex; gap: 1.9rem; align-items: center; }
        .ed-nav a {
            position: relative;
            font-family: var(--font-mono);
            font-size: 0.69rem; letter-spacing: 0.14em; text-transform: uppercase;
            font-weight: 500; color: var(--ed-muted); text-decoration: none;
            padding: 0.2rem 0; transition: color .2s ease;
        }
        .ed-nav a::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: -2px; height: 1px;
            background: var(--ed-accent); transform: scaleX(0); transform-origin: right;
            transition: transform .3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .ed-nav a:hover { color: var(--ed-ink); }
        .ed-nav a:hover::after { transform: scaleX(1); transform-origin: left; }

        /* Buttons (Tactile & High Contrast) */
        .ed-btn {
            position: relative; overflow: hidden;
            display: inline-flex; align-items: center; justify-content: center; gap: 0.65rem;
            padding: 0.95rem 1.8rem;
            background: var(--ed-ink); color: #F6F1E7;
            border: 1px solid var(--ed-ink);
            font-family: var(--font-mono);
            font-size: 0.73rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase;
            text-decoration: none; cursor: pointer;
            transition: background .28s ease, border-color .28s ease, color .28s ease, transform .28s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .ed-btn:hover { background: var(--ed-accent); border-color: var(--ed-accent); color: var(--ed-accent-contrast); }
        .ed-btn-line { background: transparent; color: var(--ed-ink); border-color: rgba(17, 19, 23, 0.32); }
        .ed-btn-line:hover { background: var(--ed-ink); border-color: var(--ed-ink); color: #F6F1E7; }
        .ed-btn-accent {
            background: var(--ed-accent-dark); border-color: var(--ed-accent-dark);
            color: var(--ed-accent-dark-contrast);
        }
        .ed-btn-accent:hover { filter: brightness(1.08); }
        .ed-btn-ghost-dark {
            background: transparent; color: #F6F1E7; border-color: rgba(246, 241, 231, 0.34);
        }
        .ed-btn-ghost-dark:hover { background: rgba(246, 241, 231, 0.12); border-color: #F6F1E7; color: #FFFFFF; }

        /* Hairline animated rule */
        .ed-rule-line {
            height: 1px; width: 100%; background: var(--ed-rule);
            transform-origin: left center;
        }

        /* 1. HERO MONOGRÁFICO VIVO */
        .ed-hero {
            position: relative;
            padding: clamp(2.2rem, 4.5vw, 3.8rem) 0 clamp(3.6rem, 6.5vw, 5.4rem);
            border-bottom: 1px solid var(--ed-rule);
        }
        .ed-folio {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;
            padding-bottom: 0.9rem; margin-bottom: clamp(2rem, 4vw, 3.2rem);
            border-bottom: 1px solid var(--ed-rule);
            font-family: var(--font-mono); font-size: 0.66rem; letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--ed-muted);
        }
        .ed-folio strong { color: var(--ed-accent); font-weight: 600; }
        .ed-hero-grid {
            display: grid; grid-template-columns: 1.28fr 0.72fr;
            gap: clamp(2rem, 5vw, 4.5rem); align-items: end;
        }
        .ed-hero-title {
            font-family: var(--font-display);
            font-size: clamp(2.85rem, 6.1vw, 5.35rem);
            line-height: 0.98; font-weight: 600; letter-spacing: -0.025em;
            margin: 0 0 1.5rem;
            color: var(--ed-ink);
        }
        .ed-mask-line { display: block; overflow: hidden; padding-bottom: 0.06em; }
        .ed-mask-inner { display: block; will-change: transform, opacity; }
        .ed-hero-sub {
            font-size: clamp(1rem, 1.25vw, 1.12rem); line-height: 1.78;
            color: var(--ed-muted); max-width: 560px; margin: 0 0 2.1rem;
        }
        .ed-hero-actions { display: flex; gap: 0.9rem; flex-wrap: wrap; margin-bottom: 2.6rem; }
        .ed-proof-strip {
            display: grid; grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid var(--ed-rule); padding-top: 1.35rem; gap: 1.35rem;
        }
        .ed-proof-strip strong {
            display: block; font-family: var(--font-display);
            font-size: 1.65rem; font-weight: 600; color: var(--ed-ink); line-height: 1.1;
        }
        .ed-proof-strip span {
            font-size: 0.78rem; color: var(--ed-muted); line-height: 1.45;
            display: block; margin-top: 0.25rem;
        }

        /* Hero Photographic Plate with Scroll Parallax & Clip Reveal */
        .ed-plate {
            position: relative; margin: 0;
            padding: 12px; background: var(--ed-surface);
            border: 1px solid var(--ed-rule);
        }
        .ed-plate-frame {
            position: relative; overflow: hidden;
            aspect-ratio: 3 / 3.9; background: var(--ed-paper-alt);
        }
        .ed-plate-img {
            width: 100%; height: 112%; object-fit: cover;
            transform: translateY(-6%) scale(1.06);
            filter: contrast(1.04) saturate(0.94);
            will-change: transform;
        }
        .ed-plate-fallback {
            width: 100%; height: 100%;
            background: linear-gradient(155deg, var(--ed-paper-alt), #DFD4C0);
            display: flex; align-items: center; justify-content: center; text-align: center;
            padding: 2rem; font-family: var(--font-display); font-size: 2rem; font-style: italic;
            color: var(--ed-muted);
        }
        .ed-plate-badge {
            position: absolute; left: 14px; bottom: 14px; z-index: 2;
            padding: 0.42rem 0.72rem;
            background: rgba(17, 19, 23, 0.84); color: #F6F1E7;
            backdrop-filter: blur(8px);
            font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.16em; text-transform: uppercase;
        }
        .ed-plate figcaption {
            display: flex; justify-content: space-between; gap: 0.75rem;
            padding-top: 0.8rem;
            font-family: var(--font-mono); font-size: 0.63rem; letter-spacing: 0.14em;
            text-transform: uppercase; color: var(--ed-muted);
        }

        /* Section Rhythm & Editorial Headers */
        .ed-sec { padding: clamp(4.2rem, 7.5vw, 6.8rem) 0; border-bottom: 1px solid var(--ed-rule); position: relative; }
        .ed-sec-alt { background: var(--ed-paper-alt); }
        .ed-sec-dark {
            background: var(--ed-ink); color: #F6F1E7;
            border-bottom: 1px solid var(--ed-rule-dark);
        }
        .ed-kicker {
            font-family: var(--font-mono);
            font-size: 0.68rem; letter-spacing: 0.22em; text-transform: uppercase;
            color: var(--ed-accent); font-weight: 600;
            display: inline-flex; align-items: center; gap: 0.55rem;
        }
        .ed-kicker::before { content: ''; width: 20px; height: 1px; background: currentColor; display: inline-block; }
        .ed-sec-dark .ed-kicker { color: var(--ed-accent-dark); }
        .ed-sec h2 {
            font-family: var(--font-display);
            font-size: clamp(2.15rem, 4.1vw, 3.55rem);
            line-height: 1.04; margin: 0.65rem 0 0.85rem; font-weight: 600; letter-spacing: -0.02em;
        }
        .ed-sec-lead { margin: 0; font-size: 0.99rem; line-height: 1.76; color: var(--ed-muted); max-width: 640px; }
        .ed-sec-dark .ed-sec-lead { color: rgba(246, 241, 231, 0.74); }
        .ed-sec-head {
            display: grid; grid-template-columns: 290px 1fr; gap: clamp(1.5rem, 4vw, 3rem);
            margin-bottom: clamp(2.4rem, 4.5vw, 3.8rem); align-items: start;
        }

        /* 2. DOR — Coluna Editorial Sticky + Capítulos Deslizantes */
        .ed-sticky-split {
            display: grid; grid-template-columns: 0.42fr 0.58fr;
            gap: clamp(2rem, 5vw, 5rem); align-items: start;
        }
        .ed-sticky-col {
            position: sticky; top: 108px;
        }
        .ed-chapter-meter {
            margin-top: 2rem; padding-top: 1.4rem;
            border-top: 1px solid var(--ed-rule);
            display: flex; align-items: center; gap: 1.15rem;
        }
        .ed-chapter-num {
            font-family: var(--font-display); font-size: 2.6rem; font-weight: 600;
            line-height: 1; color: var(--ed-accent); min-width: 56px;
        }
        .ed-chapter-bar-wrap { flex: 1; }
        .ed-chapter-label {
            font-family: var(--font-mono); font-size: 0.64rem; letter-spacing: 0.16em;
            text-transform: uppercase; color: var(--ed-muted); margin-bottom: 0.45rem; display: block;
        }
        .ed-chapter-rail { height: 2px; background: var(--ed-rule); overflow: hidden; }
        .ed-chapter-fill {
            height: 100%; width: 100%; background: var(--ed-accent);
            transform-origin: left center; transform: scaleX(0.25);
        }
        .ed-pain-stack { display: flex; flex-direction: column; }
        .ed-pain-item {
            padding: clamp(2rem, 3.5vw, 2.8rem) 0;
            border-top: 1px solid var(--ed-rule);
            display: grid; grid-template-columns: 76px 1fr; gap: 1.25rem; align-items: start;
            transition: opacity .35s ease;
        }
        .ed-pain-item:last-child { border-bottom: 1px solid var(--ed-rule); }
        .ed-pain-num {
            font-family: var(--font-display); font-style: italic;
            font-size: 2.3rem; line-height: 0.9; color: var(--ed-accent);
        }
        .ed-pain-item h3 {
            font-family: var(--font-display); font-size: clamp(1.45rem, 2.2vw, 1.85rem);
            margin: 0 0 0.65rem; line-height: 1.18; font-weight: 600;
        }
        .ed-pain-item p { margin: 0; font-size: 0.95rem; line-height: 1.76; color: var(--ed-muted); }

        /* 3. INFLUENCIAR A DOR — Ato Escuro Dramático + Ledger Vivo */
        .ed-ledger-dark {
            position: relative;
            display: grid; grid-template-columns: 1fr 1fr;
            border-top: 1px solid var(--ed-rule-dark);
            border-bottom: 1px solid var(--ed-rule-dark);
        }
        .ed-ledger-spine {
            position: absolute; left: 50%; top: 0; bottom: 0; width: 1px;
            background: var(--ed-accent-dark);
            transform-origin: top center;
        }
        .ed-ledger-col { padding: clamp(2rem, 4vw, 3.2rem) clamp(1.5rem, 3vw, 2.75rem); }
        .ed-ledger-bad { background: rgba(255, 255, 255, 0.02); }
        .ed-ledger-good { background: rgba(255, 255, 255, 0.045); }
        .ed-ledger-tag {
            display: flex; align-items: center; justify-content: space-between;
            font-family: var(--font-mono); font-size: 0.68rem; letter-spacing: 0.18em; text-transform: uppercase;
            font-weight: 600; margin-bottom: 1.6rem; padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--ed-rule-dark);
        }
        .ed-ledger-bad .ed-ledger-tag { color: #F09B9B; }
        .ed-ledger-good .ed-ledger-tag { color: var(--ed-accent-dark); }
        .ed-ledger-dark ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 1.15rem; }
        .ed-ledger-dark li {
            display: grid; grid-template-columns: 22px 1fr; gap: 0.85rem;
            font-size: 0.95rem; line-height: 1.66; color: rgba(246, 241, 231, 0.88);
        }
        .ed-ledger-bad li span:first-child { color: #E87A7A; font-family: var(--font-mono); font-weight: 700; }
        .ed-ledger-good li span:first-child { color: var(--ed-accent-dark); font-family: var(--font-mono); font-weight: 700; }
        .ed-bridge-dark {
            margin-top: 2.2rem; padding: 1.5rem 2rem;
            border-left: 2px solid var(--ed-accent-dark);
            background: rgba(246, 241, 231, 0.04);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
            font-family: var(--font-display); font-size: 1.35rem; font-style: italic; color: #F6F1E7;
        }
        .ed-bridge-dark a {
            font-family: var(--font-mono); font-style: normal;
            font-size: 0.7rem; letter-spacing: 0.18em; text-transform: uppercase;
            font-weight: 600; color: var(--ed-accent-dark); text-decoration: none; white-space: nowrap;
        }

        /* 4. SOLUÇÃO — Índice Pautado Interativo + Processo com Linha SVG */
        .ed-index-list { border-bottom: 1px solid var(--ed-rule); }
        .ed-index-row {
            position: relative;
            display: grid; grid-template-columns: 74px 1.05fr 1.55fr auto;
            gap: 1.6rem; align-items: baseline;
            padding: clamp(1.55rem, 2.8vw, 2.15rem) 1rem;
            border-top: 1px solid var(--ed-rule);
            overflow: hidden;
            transition: color .28s ease;
        }
        .ed-index-row::before {
            content: ''; position: absolute; inset: 0; z-index: 0;
            background: var(--ed-surface);
            transform: scaleY(0); transform-origin: bottom center;
            transition: transform .35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .ed-index-row:hover::before { transform: scaleY(1); }
        .ed-index-row > * { position: relative; z-index: 1; }
        .ed-index-num {
            font-family: var(--font-mono); font-size: 0.76rem; letter-spacing: 0.12em;
            color: var(--ed-brass); font-weight: 600;
        }
        .ed-index-row h3 {
            font-family: var(--font-display); font-size: clamp(1.4rem, 2.1vw, 1.8rem);
            margin: 0; font-weight: 600; line-height: 1.18;
            transition: transform .28s cubic-bezier(0.22, 1, 0.36, 1), color .28s ease;
        }
        .ed-index-row:hover h3 { transform: translateX(6px); color: var(--ed-accent); }
        .ed-index-row p { margin: 0; color: var(--ed-muted); font-size: 0.93rem; line-height: 1.68; }
        .ed-index-link {
            font-family: var(--font-mono); font-size: 0.69rem; letter-spacing: 0.16em; text-transform: uppercase;
            color: var(--ed-accent); text-decoration: none; font-weight: 600; white-space: nowrap;
            display: inline-flex; align-items: center; gap: 0.4rem;
        }

        /* Processo SVG Draw */
        .ed-process-wrap { margin-top: clamp(3rem, 5vw, 4.4rem); position: relative; }
        .ed-process-svg { width: 100%; height: 22px; display: block; margin-bottom: 1.2rem; overflow: visible; }
        .ed-process-svg .ed-svg-base { stroke: var(--ed-rule); stroke-width: 1.5; fill: none; }
        .ed-process-svg .ed-svg-draw { stroke: var(--ed-accent); stroke-width: 2; fill: none; }
        .ed-process-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: clamp(1.5rem, 3vw, 2.5rem);
        }
        .ed-process-step { padding-top: 0.5rem; }
        .ed-process-roman {
            font-family: var(--font-display); font-size: 2.3rem; font-style: italic;
            color: var(--ed-accent); line-height: 1; margin-bottom: 0.7rem;
        }
        .ed-process-step h4 {
            font-family: var(--font-display); font-size: 1.38rem; margin: 0 0 0.55rem; font-weight: 600;
        }
        .ed-process-step p { margin: 0; font-size: 0.9rem; line-height: 1.7; color: var(--ed-muted); }

        /* Curadoria / Portfólio / Imóveis */
        .ed-gallery { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.75rem; }
        .ed-gallery-card {
            margin: 0; border: 1px solid var(--ed-rule); background: var(--ed-surface); padding: 12px;
            transition: transform .35s cubic-bezier(0.22, 1, 0.36, 1), border-color .3s ease;
        }
        .ed-gallery-card:hover { transform: translateY(-4px); border-color: var(--ed-accent); }
        .ed-gallery-media { overflow: hidden; aspect-ratio: 4 / 3; background: var(--ed-paper-alt); }
        .ed-gallery-card img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform .65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .ed-gallery-card:hover img { transform: scale(1.06); }
        .ed-gallery-card figcaption { padding: 1.05rem 0.35rem 0.3rem; }
        .ed-gallery-card small {
            display: block; font-family: var(--font-mono); font-size: 0.65rem;
            letter-spacing: 0.16em; text-transform: uppercase; color: var(--ed-brass); font-weight: 600;
        }
        .ed-gallery-card strong {
            display: block; font-family: var(--font-display); font-size: 1.3rem;
            margin: 0.35rem 0 0.45rem; font-weight: 600; line-height: 1.2;
        }
        .ed-prop-tag {
            display: inline-block; font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.14em;
            text-transform: uppercase; padding: 0.24rem 0.58rem;
            border: 1px solid var(--ed-accent); color: var(--ed-accent); font-weight: 600; margin-bottom: 0.45rem;
        }
        .ed-capture-band {
            margin-top: 2.2rem; padding: 2rem 2.4rem;
            border: 1px solid var(--ed-rule); border-left: 3px solid var(--ed-accent);
            background: var(--ed-surface);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .ed-capture-band h3 { font-family: var(--font-display); font-size: 1.7rem; margin: 0.35rem 0 0.4rem; }
        .ed-capture-band p { margin: 0; color: var(--ed-muted); font-size: 0.93rem; max-width: 600px; }

        /* 5. AUTORIDADE — Prancha Unmask + Capitular Escultórica */
        .ed-about-grid {
            display: grid; grid-template-columns: 0.84fr 1.16fr;
            gap: clamp(2.2rem, 5.5vw, 4.8rem); align-items: start;
        }
        .ed-dropcap { font-size: 1.02rem; line-height: 1.85; color: var(--ed-muted); margin: 0 0 1.1rem; }
        .ed-dropcap::first-letter {
            font-family: var(--font-display);
            float: left; font-size: 4.6rem; line-height: 0.76;
            padding-right: 0.7rem; padding-top: 0.22rem;
            color: var(--ed-accent); font-weight: 600;
        }
        .ed-diff-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem 1.75rem;
            margin: 1.85rem 0; border-top: 1px solid var(--ed-rule); padding-top: 1.65rem;
        }
        .ed-diff-item strong { display: block; font-size: 0.9rem; color: var(--ed-ink); margin-bottom: 0.25rem; }
        .ed-diff-item span { font-size: 0.84rem; color: var(--ed-muted); line-height: 1.58; }
        .ed-compliance-note {
            margin-top: 1.5rem; padding: 1.1rem 1.35rem;
            border-left: 2px solid var(--ed-brass); background: rgba(166, 124, 61, 0.08);
            font-size: 0.83rem; color: var(--ed-muted); line-height: 1.68;
        }

        /* 6. PROVA SOCIAL / ÉTICA CFP */
        .ed-quotes-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.75rem; }
        .ed-quote {
            margin: 0; padding: 2.2rem 1.9rem;
            background: var(--ed-surface); border-top: 2px solid var(--ed-accent);
            border-right: 1px solid var(--ed-rule); border-bottom: 1px solid var(--ed-rule); border-left: 1px solid var(--ed-rule);
            display: flex; flex-direction: column; justify-content: space-between; gap: 1.4rem;
        }
        .ed-quote-mark { font-family: var(--font-display); font-size: 3.4rem; line-height: 0.55; color: var(--ed-brass); }
        .ed-quote p { margin: 0; font-family: var(--font-display); font-style: italic; font-size: 1.24rem; line-height: 1.58; color: var(--ed-ink); }
        .ed-quote footer {
            font-family: var(--font-mono); font-size: 0.68rem; letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--ed-muted); border-top: 1px solid var(--ed-rule); padding-top: 0.9rem;
        }
        .ed-ethics-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid var(--ed-rule); border-bottom: 1px solid var(--ed-rule);
            background: var(--ed-surface);
        }
        .ed-ethics-col { padding: 2.35rem 1.95rem; border-right: 1px solid var(--ed-rule); }
        .ed-ethics-col:last-child { border-right: none; }
        .ed-ethics-col h3 { font-family: var(--font-display); font-size: 1.42rem; margin: 0 0 0.65rem; color: var(--ed-ink); font-weight: 600; }
        .ed-ethics-col p { margin: 0; font-size: 0.92rem; line-height: 1.72; color: var(--ed-muted); }

        /* 7. FAQ */
        .ed-faq-list { border-top: 1px solid var(--ed-rule); }
        .ed-faq-list details { border-bottom: 1px solid var(--ed-rule); padding: 1.35rem 0; }
        .ed-faq-list summary {
            font-family: var(--font-display); font-size: clamp(1.25rem, 2vw, 1.55rem); font-weight: 600;
            cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1.25rem;
        }
        .ed-faq-list summary::-webkit-details-marker { display: none; }
        .ed-faq-list summary::after {
            content: '+'; color: var(--ed-accent); font-family: var(--font-mono);
            font-size: 1.15rem; transition: transform .25s ease;
        }
        .ed-faq-list details[open] summary::after { content: '—'; }
        .ed-faq-list p { margin: 0.9rem 0 0; color: var(--ed-muted); font-size: 0.95rem; line-height: 1.75; max-width: 780px; }

        /* 8. CTA / Briefing / Map */
        .ed-cta-dark {
            background: var(--ed-ink); color: #F6F1E7;
            padding: clamp(4.2rem, 7vw, 6.2rem) 0;
            position: relative;
        }
        .ed-cta-dark h2 {
            font-family: var(--font-display); color: #FFFFFF;
            font-size: clamp(2.35rem, 4.6vw, 3.9rem); line-height: 1.03;
            margin: 0.7rem 0 1rem; font-weight: 600; max-width: 720px;
        }
        .ed-cta-dark p { color: rgba(246, 241, 231, 0.76); margin: 0; max-width: 580px; line-height: 1.74; font-size: 1rem; }
        .ed-cta-flex { display: flex; justify-content: space-between; align-items: flex-end; gap: 2.5rem; flex-wrap: wrap; }
        .ed-briefing-grid { display: grid; grid-template-columns: 0.92fr 1.08fr; gap: clamp(2rem, 5vw, 4rem); align-items: start; }
        .ed-form {
            display: grid; gap: 1.05rem; background: var(--ed-surface);
            border: 1px solid var(--ed-rule); padding: clamp(1.6rem, 3vw, 2.4rem);
        }
        .ed-form input, .ed-form textarea {
            width: 100%; padding: 0.92rem 1rem;
            border: 1px solid var(--ed-rule); background: var(--ed-paper);
            color: var(--ed-ink); font-family: var(--font-body); font-size: 0.92rem;
            outline: none; transition: border-color .2s ease;
        }
        .ed-form input:focus, .ed-form textarea:focus { border-color: var(--ed-accent); }

        /* 9. FOOTER */
        .ed-footer {
            background: #0B0D10; color: rgba(246, 241, 231, 0.74);
            padding: 3.4rem 0 2.4rem;
            border-top: 1px solid var(--ed-rule-dark);
        }
        .ed-footer-grid {
            display: grid; grid-template-columns: 1.3fr 1fr 1fr;
            gap: 2rem; padding-bottom: 2.2rem;
            border-bottom: 1px solid var(--ed-rule-dark);
        }
        .ed-footer strong {
            display: block; font-family: var(--font-display); font-size: 1.25rem;
            color: #FFFFFF; margin-bottom: 0.55rem; font-weight: 600;
        }
        .ed-footer span { font-size: 0.86rem; line-height: 1.65; display: block; }
        .ed-footer-legal {
            padding-top: 1.4rem; display: flex; justify-content: space-between;
            gap: 1rem; flex-wrap: wrap;
            font-family: var(--font-mono); font-size: 0.68rem; color: rgba(246, 241, 231, 0.52);
        }

        /* Responsive Mobile-First Refinements */
        @media (max-width: 960px) {
            .ed-nav { display: none; }
            .ed-hero-grid, .ed-sticky-split, .ed-sec-head, .ed-ledger-dark,
            .ed-process-grid, .ed-gallery, .ed-about-grid, .ed-quotes-grid,
            .ed-ethics-grid, .ed-briefing-grid, .ed-footer-grid {
                grid-template-columns: 1fr;
            }
            .ed-sticky-col { position: static; }
            .ed-ledger-spine { display: none; }
            .ed-index-row { grid-template-columns: 44px 1fr; gap: 0.65rem 1rem; padding: 1.35rem 0.25rem; }
            .ed-index-row p, .ed-index-row .ed-index-link { grid-column: 2; }
            .ed-ethics-col { border-right: none; border-bottom: 1px solid var(--ed-rule); }
            .ed-ethics-col:last-child { border-bottom: none; }
            .ed-proof-strip { grid-template-columns: 1fr; gap: 0.9rem; }
            .ed-diff-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-editorial" data-style-label="ESTILO EDITORIAL" data-flagship="5k">
    <a class="pb-skip-link" href="#conteudo-principal">Ir para o conteúdo principal</a>

    <!-- AI-SECTION:header:start -->
    <header class="ed-masthead" id="edMasthead">
        <div class="ed-wrap ed-masthead-in">
            <a href="#topo" class="ed-logo">
                {{ $brand }}
                <small>{{ $pbSector['label'] }}@if($councilBadge) · {{ $councilBadge }}@endif</small>
            </a>
            <nav class="ed-nav" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-magnetic">{{ $pbSector['cta_principal'] }}</a>
        </div>
        <div class="ed-progress-track" aria-hidden="true">
            <div class="ed-progress-bar" id="edProgressBar"></div>
        </div>
    </header>
    <!-- AI-SECTION:header:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="topo" class="ed-hero" data-section-type="hero" data-section-order="1">
            <div class="ed-wrap">
                <div class="ed-folio">
                    <span><strong>{{ $pbSector['label'] }}</strong> · {{ $brand }}</span>
                    <span>{{ $councilBadge ?: $address }}</span>
                </div>

                <div class="ed-hero-grid">
                    <div>
                        <h1 class="ed-hero-title" id="edHeroTitle">
                            <span class="ed-mask-line"><span class="ed-mask-inner">{{ $ctx['hero_title'] }}</span></span>
                        </h1>
                        <p class="ed-hero-sub ed-hero-fade">{{ $ctx['hero_subtitle'] }}</p>
                        <div class="ed-hero-actions ed-hero-fade">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-magnetic">{{ $pbSector['cta_principal'] }} <span aria-hidden="true">→</span></a>
                            <a href="#servicos" class="ed-btn ed-btn-line">{{ $pbSector['cta_secundario'] ?? 'Explorar atuação' }}</a>
                        </div>
                        <div class="ed-proof-strip ed-hero-fade">
                            @foreach(array_slice($ctx['proof_highlights'] ?? [], 0, 3) as $m)
                                <div>
                                    <strong>{{ $m['value'] }}</strong>
                                    <span>{{ $m['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <figure class="ed-plate" id="edHeroPlate">
                        <div class="ed-plate-frame">
                            @if($heroImg)
                                <img src="{{ $heroImg }}" alt="{{ $brand }}" class="ed-plate-img" id="edHeroImg">
                            @else
                                <div class="ed-plate-fallback">{{ $brand }}</div>
                            @endif
                            <span class="ed-plate-badge">{{ $pbSector['label'] }}</span>
                        </div>
                        <figcaption>
                            <span>{{ $pbSector['label'] }}</span>
                            <span>{{ $councilBadge ?: 'Atendimento Especializado' }}</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            @php
                $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT);
                $isAlt = ($sec['order'] % 2 === 1);
            @endphp

            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'dor')
                @php $painCount = max(1, count($sec['items'] ?? [])); @endphp
                <section id="{{ $sec['id'] }}" class="ed-sec {{ $isAlt ? 'ed-sec-alt' : '' }}" data-section-type="dor" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap ed-sticky-split">
                        <div class="ed-sticky-col">
                            <div class="ed-kicker">{{ $pbSector['label'] }}</div>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ed-sec-lead">{{ $sec['description'] }}</p>

                            <div class="ed-chapter-meter" aria-hidden="true">
                                <div class="ed-chapter-num" id="edPainCounter">01</div>
                                <div class="ed-chapter-bar-wrap">
                                    <div class="ed-chapter-rail">
                                        <div class="ed-chapter-fill" id="edPainFill"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ed-pain-stack" id="edPainStack">
                            @foreach($sec['items'] as $idx => $pain)
                                <article class="ed-pain-item" data-pain-index="{{ $idx + 1 }}">
                                    <span class="ed-pain-num">{{ $roman[$idx] ?? (($idx + 1).'.') }}</span>
                                    <div>
                                        <h3>{{ $pain['titulo'] ?? ($pain['title'] ?? '') }}</h3>
                                        <p>{{ $pain['texto'] ?? ($pain['text'] ?? '') }}</p>
                                    </div>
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
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-dark" data-section-type="influenciar_dor" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · O Custo de Adiar</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-ledger-dark" id="edLedgerDark">
                            <span class="ed-ledger-spine" id="edLedgerSpine" aria-hidden="true"></span>
                            <div class="ed-ledger-col ed-ledger-bad">
                                <div class="ed-ledger-tag">
                                    <span>Sem método especializado</span>
                                    <span>Risco</span>
                                </div>
                                <ul>
                                    @foreach($sem as $row)
                                        <li class="ed-ledger-row"><span>✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="ed-ledger-col ed-ledger-good">
                                <div class="ed-ledger-tag">
                                    <span>Com direção · {{ $brand }}</span>
                                    <span>Precisão</span>
                                </div>
                                <ul>
                                    @foreach($com as $row)
                                        <li class="ed-ledger-row"><span>✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="ed-bridge-dark">
                                <span>“{{ $inf['ponte_solucao'] }}”</span>
                                <a href="#servicos">Avançar para a solução ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                <section id="{{ $sec['id'] }}" class="ed-sec" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Solução &amp; Escopo</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-index-list" id="edServicesList">
                            @foreach($sec['items'] as $idx => $item)
                                <article class="ed-index-row">
                                    <span class="ed-index-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }} /</span>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['text'] }}</p>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-index-link">{{ $pbSector['cta_principal'] }} <span aria-hidden="true">→</span></a>
                                </article>
                            @endforeach
                        </div>

                        @if(!empty($sec['extra']['processo']))
                            <div class="ed-process-wrap" id="edProcessWrap">
                                <svg class="ed-process-svg" viewBox="0 0 1200 22" preserveAspectRatio="none" aria-hidden="true">
                                    <line class="ed-svg-base" x1="0" y1="11" x2="1200" y2="11" />
                                    <line class="ed-svg-draw" id="edProcessLine" x1="0" y1="11" x2="1200" y2="11" />
                                </svg>
                                <div class="ed-process-grid">
                                    @foreach(array_slice($sec['extra']['processo'], 0, 3) as $idx => $step)
                                        <div class="ed-process-step">
                                            <div class="ed-process-roman">{{ $romanUpper[$idx] ?? ($idx + 1) }}</div>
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
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-alt" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Curadoria Imobiliária</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-gallery">
                            @foreach($sec['items'] as $item)
                                <figure class="ed-gallery-card ed-reveal-card">
                                    <div class="ed-gallery-media">
                                        @if(!empty($item['image']))
                                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                        @endif
                                    </div>
                                    <figcaption>
                                        <span class="ed-prop-tag">{{ $item['tag'] ?? 'Selecionado' }}</span>
                                        <strong>{{ $item['title'] }}</strong>
                                        <small style="color:var(--ed-muted); text-transform:none; letter-spacing:0; font-family:var(--font-body); font-weight:400; font-size:0.84rem;">{{ $item['meta'] }}</small>
                                        <div style="margin-top:0.8rem;">
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-index-link">Solicitar ficha →</a>
                                        </div>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="ed-capture-band">
                                <div>
                                    <div class="ed-kicker">Captação de Proprietários</div>
                                    <h3>Quer vender ou alugar seu imóvel com segurança?</h3>
                                    <p>Avaliação técnica de mercado, produção fotográfica editorial e assessoria documental do início à escritura.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-magnetic">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-alt" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Seleção de Trabalhos</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-gallery">
                            @foreach($sec['items'] as $item)
                                <figure class="ed-gallery-card ed-reveal-card">
                                    <div class="ed-gallery-media">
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
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-alt" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Estrutura &amp; Convênios</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-ethics-grid">
                            @foreach($sec['items'] as $item)
                                <article class="ed-ethics-col ed-reveal-card">
                                    <h3>{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p>{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="ed-sec" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap ed-about-grid">
                        <figure class="ed-plate" id="edAboutPlate">
                            <div class="ed-plate-frame">
                                @if($aboutImg)
                                    <img src="{{ $aboutImg }}" alt="{{ $brand }}" class="ed-plate-img" id="edAboutImg" loading="lazy">
                                @else
                                    <div class="ed-plate-fallback">{{ $brand }}</div>
                                @endif
                            </div>
                            <figcaption>
                                <span>{{ $brand }}</span>
                                <span>{{ $councilBadge ?: $pbSector['label'] }}</span>
                            </figcaption>
                        </figure>
                        <div>
                            <div class="ed-kicker">{{ $pbSector['label'] }}</div>
                            <h2 style="margin-bottom:1.25rem;">{{ $ctx['sobre_titulo'] }}</h2>
                            <p class="ed-dropcap">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])
                                <p style="font-size:0.96rem; line-height:1.8; color:var(--ed-muted); margin:0;">{{ $ctx['sobre_texto_2'] }}</p>
                            @endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="ed-diff-grid">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div class="ed-diff-item">
                                            <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="ed-compliance-note">
                                    <strong>Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }}
                                    @if($councilBadge) · {{ $councilBadge }}.@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-alt" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Ética, Sigilo e Acolhimento (CFP)</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-ethics-grid">
                            @foreach($sec['items'] as $idx => $eth)
                                <article class="ed-ethics-col ed-reveal-card">
                                    <span class="ed-pain-num" style="font-size:1.5rem; display:block; margin-bottom:0.65rem;">{{ $romanUpper[$idx] ?? ($idx + 1) }}</span>
                                    <h3>{{ $eth['title'] }}</h3>
                                    <p>{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-alt" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Prova Social</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-quotes-grid">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="ed-quote ed-reveal-card">
                                    <div>
                                        <div class="ed-quote-mark">“</div>
                                        <p>{{ $quote['text'] }}</p>
                                    </div>
                                    <footer>★★★★★ · {{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="ed-sec" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Esclarecimentos</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-faq-list">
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
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-alt" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap ed-briefing-grid">
                        <div>
                            <div class="ed-kicker">{{ $numStr }} · Formulário de Briefing</div>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            <p style="margin-top:1.5rem; font-size:0.92rem; color:var(--ed-ink);">
                                <strong>{{ $address }}</strong><br>
                                <span style="color:var(--ed-muted);">{{ $phone }} · {{ $email }}</span>
                            </p>
                        </div>
                        <form class="ed-form" onsubmit="return window.__pbSubmitBriefing ? window.__pbSubmitBriefing(event, this, '{{ $waLink }}') : (event.preventDefault(), window.open('{{ $waLink }}', '_blank', 'noopener'));">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e bairro/cidade" aria-label="Metragem e localização">
                            <button type="submit" class="ed-btn ed-magnetic" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="ed-cta-dark" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap ed-cta-flex">
                        <div>
                            <div class="ed-kicker" style="color:var(--ed-accent-dark);">{{ $pbSector['label'] }} · Localização</div>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.9rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-btn-accent ed-magnetic">{{ $pbSector['cta_final'] }}</a>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-btn-ghost-dark">Abrir no Mapa</a>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="ed-cta-dark" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap ed-cta-flex">
                        <div>
                            <div class="ed-kicker" style="color:var(--ed-accent-dark);">{{ $pbSector['label'] }}</div>
                            <h2>{{ $pbSector['cta_final'] }}</h2>
                            <p>{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.9rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-btn-accent ed-magnetic">{{ $pbSector['cta_principal'] }}</a>
                            @if(preg_replace('/\D+/', '', (string) $phone) !== '')
                                <a href="tel:{{ preg_replace('/\D+/', '', (string) $phone) }}" class="ed-btn ed-btn-ghost-dark">{{ $phone }}</a>
                            @endif
                        </div>
                    </div>
                </section>
            @endif
            <!-- AI-SECTION:{{ $sec['id'] }}:end -->
        @endforeach
    </main>

    <!-- AI-SECTION:footer:start -->
    <footer class="ed-footer" data-section-type="footer">
        <div class="ed-wrap">
            <div class="ed-footer-grid">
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
            <div class="ed-footer-legal">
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
            const masthead = document.getElementById('edMasthead');
            const toggleHeader = () => {
                if (masthead) masthead.classList.toggle('is-scrolled', window.scrollY > 24);
            };
            window.addEventListener('scroll', toggleHeader, { passive: true });
            toggleHeader();

            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) return;

            const initGsap = () => {
                if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
                gsap.registerPlugin(ScrollTrigger);

                gsap.context(() => {
                    // 1. Global Editorial Progress Bar
                    const progressBar = document.getElementById('edProgressBar');
                    if (progressBar) {
                        gsap.to(progressBar, {
                            scaleX: 1,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: document.body,
                                start: 'top top',
                                end: 'bottom bottom',
                                scrub: 0.25,
                            },
                        });
                    }

                    // 2. Hero Choreographed Mask Entrance
                    const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
                    heroTl
                        .from('.ed-mask-inner', { yPercent: 105, duration: 0.95 })
                        .from('.ed-hero-fade', { y: 22, opacity: 0, duration: 0.7, stagger: 0.1 }, '-=0.55')
                        .from('#edHeroPlate', { clipPath: 'inset(12% 0% 0% 0%)', opacity: 0, duration: 1.05 }, '-=0.75');

                    // 3. Hero Plate Scrub Parallax
                    const heroImg = document.getElementById('edHeroImg');
                    if (heroImg) {
                        gsap.to(heroImg, {
                            yPercent: 10,
                            scale: 1.0,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: '#topo',
                                start: 'top top',
                                end: 'bottom top',
                                scrub: true,
                            },
                        });
                    }

                    // 4. Pain Chapters Counter + Vertical Fill Scrub
                    const painItems = gsap.utils.toArray('#edPainStack .ed-pain-item');
                    const painCounter = document.getElementById('edPainCounter');
                    const painFill = document.getElementById('edPainFill');
                    if (painItems.length && painFill) {
                        gsap.to(painFill, {
                            scaleX: 1,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: '#edPainStack',
                                start: 'top 75%',
                                end: 'bottom 65%',
                                scrub: 0.4,
                            },
                        });
                        painItems.forEach((item, idx) => {
                            gsap.from(item, {
                                y: 32,
                                opacity: 0,
                                duration: 0.75,
                                ease: 'power2.out',
                                scrollTrigger: {
                                    trigger: item,
                                    start: 'top 84%',
                                    once: true,
                                },
                            });
                            ScrollTrigger.create({
                                trigger: item,
                                start: 'top 55%',
                                end: 'bottom 45%',
                                onEnter: () => { if (painCounter) painCounter.textContent = String(idx + 1).padStart(2, '0'); },
                                onEnterBack: () => { if (painCounter) painCounter.textContent = String(idx + 1).padStart(2, '0'); },
                            });
                        });
                    }

                    // 5. Dark Act Ledger Spine Draw + Staggered Rows
                    const ledgerSpine = document.getElementById('edLedgerSpine');
                    if (ledgerSpine) {
                        gsap.from(ledgerSpine, {
                            scaleY: 0,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: '#edLedgerDark',
                                start: 'top 78%',
                                end: 'bottom 65%',
                                scrub: 0.5,
                            },
                        });
                    }
                    const ledgerRows = gsap.utils.toArray('#edLedgerDark .ed-ledger-row');
                    if (ledgerRows.length) {
                        gsap.from(ledgerRows, {
                            x: -16,
                            opacity: 0,
                            duration: 0.6,
                            stagger: 0.06,
                            ease: 'power2.out',
                            scrollTrigger: { trigger: '#edLedgerDark', start: 'top 78%', once: true },
                        });
                    }

                    // 6. Services Ruled Index Stagger + Process SVG Line Draw
                    const serviceRows = gsap.utils.toArray('#edServicesList .ed-index-row');
                    if (serviceRows.length) {
                        gsap.from(serviceRows, {
                            y: 26,
                            opacity: 0,
                            duration: 0.65,
                            stagger: 0.08,
                            ease: 'power2.out',
                            scrollTrigger: { trigger: '#edServicesList', start: 'top 82%', once: true },
                        });
                    }
                    const procLine = document.getElementById('edProcessLine');
                    if (procLine && typeof procLine.getTotalLength === 'function') {
                        const len = procLine.getTotalLength();
                        gsap.set(procLine, { strokeDasharray: len, strokeDashoffset: len });
                        gsap.to(procLine, {
                            strokeDashoffset: 0,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: '#edProcessWrap',
                                start: 'top 80%',
                                end: 'bottom 65%',
                                scrub: 0.6,
                            },
                        });
                    }

                    // 7. Authority Plate Curtain Unmask + Parallax
                    const aboutPlate = document.getElementById('edAboutPlate');
                    const aboutImg = document.getElementById('edAboutImg');
                    if (aboutPlate) {
                        gsap.from(aboutPlate, {
                            clipPath: 'inset(14% 0% 0% 0%)',
                            opacity: 0,
                            duration: 0.95,
                            ease: 'power3.out',
                            scrollTrigger: { trigger: aboutPlate, start: 'top 82%', once: true },
                        });
                    }
                    if (aboutImg) {
                        gsap.to(aboutImg, {
                            yPercent: 10,
                            scale: 1.0,
                            ease: 'none',
                            scrollTrigger: {
                                trigger: '#edAboutPlate',
                                start: 'top bottom',
                                end: 'bottom top',
                                scrub: true,
                            },
                        });
                    }

                    // 8. Editorial Cards Subtle Cascade
                    gsap.utils.toArray('.ed-reveal-card').forEach((card, i) => {
                        gsap.from(card, {
                            y: 24,
                            opacity: 0,
                            duration: 0.7,
                            delay: (i % 3) * 0.07,
                            ease: 'power2.out',
                            scrollTrigger: { trigger: card, start: 'top 86%', once: true },
                        });
                    });

                    // 9. Desktop-only Subtle Magnetic CTA
                    const mm = gsap.matchMedia();
                    mm.add('(min-width: 960px) and (pointer: fine)', () => {
                        document.querySelectorAll('.ed-magnetic').forEach((btn) => {
                            const onMove = (e) => {
                                const r = btn.getBoundingClientRect();
                                const x = (e.clientX - r.left - r.width / 2) * 0.16;
                                const y = (e.clientY - r.top - r.height / 2) * 0.16;
                                gsap.to(btn, { x, y, duration: 0.35, ease: 'power2.out' });
                            };
                            const onLeave = () => gsap.to(btn, { x: 0, y: 0, duration: 0.45, ease: 'elastic.out(1, 0.5)' });
                            btn.addEventListener('mousemove', onMove);
                            btn.addEventListener('mouseleave', onLeave);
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
