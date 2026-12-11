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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --ed-paper: #F7F3EC;
            --ed-paper-alt: #EFE9DE;
            --ed-surface: #FFFDF9;
            --ed-ink: #151922;
            --ed-muted: #525969;
            --ed-rule: rgba(21, 25, 34, 0.14);
            --ed-accent: {{ \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#6B1D2C', false) }};
            --ed-accent-contrast: {{ \App\Services\TemplateGeneratorService::contrastColor(\App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#6B1D2C', false)) }};
            --ed-gold: #7A5A1E;
            --pb-accent: var(--ed-accent);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--ed-paper);
            color: var(--ed-ink);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        img { max-width: 100%; display: block; }
        .ed-wrap { max-width: 1180px; margin: 0 auto; padding: 0 clamp(1.25rem, 3vw, 2.25rem); }

        /* Masthead */
        .ed-masthead {
            position: sticky; top: 0; z-index: 45;
            background: rgba(247, 243, 236, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--ed-rule);
        }
        .ed-masthead-in {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1.5rem; padding: 1.05rem 0;
        }
        .ed-logo {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.24rem; font-weight: 700; color: var(--ed-ink);
            text-decoration: none; line-height: 1.15;
        }
        .ed-logo small {
            display: block; font-family: 'Inter', sans-serif;
            font-size: 0.62rem; letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--ed-gold); font-weight: 600; margin-top: 3px;
        }
        .ed-nav { display: flex; gap: 1.85rem; align-items: center; }
        .ed-nav a {
            font-size: 0.74rem; letter-spacing: 0.12em; text-transform: uppercase;
            font-weight: 600; color: var(--ed-muted); text-decoration: none;
            transition: color .2s ease;
        }
        .ed-nav a:hover { color: var(--ed-accent); }

        /* Buttons */
        .ed-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            padding: 0.85rem 1.55rem;
            background: var(--ed-ink); color: #fff;
            border: 1px solid var(--ed-ink);
            font-size: 0.76rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase;
            text-decoration: none; cursor: pointer;
            transition: background .22s ease, border-color .22s ease, color .22s ease;
        }
        .ed-btn:hover { background: var(--ed-accent); border-color: var(--ed-accent); color: var(--ed-accent-contrast, #fff); }
        .ed-btn-line { background: transparent; color: var(--ed-ink); }
        .ed-btn-line:hover { background: var(--ed-ink); border-color: var(--ed-ink); color: #fff; }
        .ed-cta-dark .ed-btn-line:hover { background: rgba(255,255,255,0.14); border-color: #fff; color: #fff; }
        .ed-btn-gold { background: #C29A58; border-color: #C29A58; color: #111318; }
        .ed-btn-gold:hover { background: #D4AE6E; border-color: #D4AE6E; color: #111318; }

        /* 1. PUV Hero Editorial */
        .ed-hero { padding: clamp(2.6rem, 5vw, 4.4rem) 0 clamp(3.2rem, 6vw, 4.8rem); border-bottom: 1px solid var(--ed-rule); }
        .ed-folio {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;
            padding-bottom: 0.85rem; margin-bottom: clamp(1.8rem, 4vw, 2.8rem);
            border-bottom: 1px solid var(--ed-rule);
            font-size: 0.68rem; letter-spacing: 0.19em; text-transform: uppercase;
            color: var(--ed-muted); font-weight: 600;
        }
        .ed-folio strong { color: var(--ed-accent); }
        .ed-hero-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: clamp(2rem, 4.5vw, 3.8rem); align-items: end; }
        .ed-hero h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2.35rem, 4.8vw, 4.25rem);
            line-height: 1.05; font-weight: 600; letter-spacing: -0.02em;
            margin: 0 0 1.35rem;
        }
        .ed-hero-sub {
            font-size: 1.04rem; line-height: 1.75; color: var(--ed-muted);
            max-width: 570px; margin: 0 0 2rem;
        }
        .ed-hero-actions { display: flex; gap: 0.85rem; flex-wrap: wrap; margin-bottom: 2.2rem; }
        .ed-proof-strip {
            display: grid; grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid var(--ed-rule); padding-top: 1.25rem; gap: 1.25rem;
        }
        .ed-proof-strip strong {
            display: block; font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.35rem; font-weight: 600; color: var(--ed-ink);
        }
        .ed-proof-strip span { font-size: 0.76rem; color: var(--ed-muted); line-height: 1.4; display: block; margin-top: 2px; }
        .ed-plate {
            margin: 0; border: 1px solid var(--ed-rule); padding: 10px;
            background: var(--ed-surface);
        }
        .ed-plate-img { width: 100%; aspect-ratio: 3 / 3.8; object-fit: cover; filter: sepia(8%) contrast(1.03); background: var(--ed-paper-alt); }
        .ed-plate-fallback {
            width: 100%; aspect-ratio: 3 / 3.8; background: linear-gradient(145deg, var(--ed-paper-alt), #E3DACB);
            display: flex; align-items: center; justify-content: center; text-align: center; padding: 2rem;
            font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--ed-muted);
        }
        .ed-plate figcaption {
            display: flex; justify-content: space-between; gap: 0.75rem;
            padding-top: 0.7rem; font-size: 0.66rem; letter-spacing: 0.14em;
            text-transform: uppercase; color: var(--ed-muted); font-weight: 600;
        }

        /* Editorial Sections */
        .ed-sec { padding: clamp(3.6rem, 6.5vw, 5.4rem) 0; border-bottom: 1px solid var(--ed-rule); }
        .ed-sec-alt { background: var(--ed-paper-alt); }
        .ed-sec-head {
            display: grid; grid-template-columns: 270px 1fr; gap: 2rem;
            margin-bottom: clamp(2rem, 4vw, 3rem); align-items: start;
        }
        .ed-kicker {
            font-size: 0.69rem; letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--ed-accent); font-weight: 700; padding-top: 0.45rem;
        }
        .ed-sec h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(1.85rem, 3.2vw, 2.75rem);
            line-height: 1.12; margin: 0 0 0.75rem; font-weight: 600;
        }
        .ed-sec-lead { margin: 0; font-size: 0.98rem; line-height: 1.72; color: var(--ed-muted); max-width: 660px; }

        /* 2. DOR — Ruled 3-column Dossier */
        .ed-pain-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid var(--ed-rule); border-bottom: 1px solid var(--ed-rule);
        }
        .ed-pain-col { padding: 2.1rem 1.85rem; border-right: 1px solid var(--ed-rule); }
        .ed-pain-col:last-child { border-right: none; }
        .ed-pain-num {
            font-family: 'Playfair Display', serif; font-style: italic;
            font-size: 1.65rem; color: var(--ed-accent); margin-bottom: 0.75rem; display: block;
        }
        .ed-pain-col h3 { font-family: 'Playfair Display', serif; font-size: 1.24rem; margin: 0 0 0.65rem; line-height: 1.28; }
        .ed-pain-col p { margin: 0; font-size: 0.91rem; line-height: 1.72; color: var(--ed-muted); }

        /* 3. INFLUENCIAR A DOR — Editorial Ledger Contrast */
        .ed-ledger {
            display: grid; grid-template-columns: 1fr 1fr;
            border: 1px solid var(--ed-rule); background: var(--ed-surface);
        }
        .ed-ledger-col { padding: clamp(1.75rem, 3vw, 2.5rem); }
        .ed-ledger-bad { border-right: 1px solid var(--ed-rule); background: rgba(21, 25, 34, 0.025); }
        .ed-ledger-good { border-top: 3px solid var(--ed-accent); }
        .ed-ledger-tag {
            display: inline-block; font-size: 0.68rem; letter-spacing: 0.18em; text-transform: uppercase;
            font-weight: 700; margin-bottom: 1.25rem; padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--ed-rule); width: 100%;
        }
        .ed-ledger-bad .ed-ledger-tag { color: #8B2635; }
        .ed-ledger-good .ed-ledger-tag { color: var(--ed-accent); }
        .ed-ledger ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.9rem; }
        .ed-ledger li { display: grid; grid-template-columns: 20px 1fr; gap: 0.7rem; font-size: 0.92rem; line-height: 1.62; color: var(--ed-ink); }
        .ed-ledger-bad li span:first-child { color: #9F1239; font-weight: 700; }
        .ed-ledger-good li span:first-child { color: var(--ed-accent); font-weight: 700; }
        .ed-bridge {
            margin-top: 1.5rem; padding: 1.2rem 1.6rem;
            border-left: 3px solid var(--ed-gold); background: var(--ed-surface);
            display: flex; justify-content: space-between; align-items: center; gap: 1.25rem; flex-wrap: wrap;
            font-size: 0.94rem; color: var(--ed-ink);
        }
        .ed-bridge a { font-size: 0.74rem; letter-spacing: 0.16em; text-transform: uppercase; font-weight: 700; color: var(--ed-accent); text-decoration: none; white-space: nowrap; }

        /* 4. SOLUÇÃO — Ruled Practice Index + Roman Process */
        .ed-index-row {
            display: grid; grid-template-columns: 64px 1.05fr 1.55fr auto;
            gap: 1.5rem; align-items: baseline;
            padding: 1.65rem 0; border-top: 1px solid var(--ed-rule);
            transition: background .2s ease;
        }
        .ed-index-row:last-child { border-bottom: 1px solid var(--ed-rule); }
        .ed-index-row:hover { background: rgba(255, 253, 249, 0.55); }
        .ed-index-num { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--ed-gold); font-style: italic; }
        .ed-index-row h3 { font-family: 'Playfair Display', serif; font-size: 1.32rem; margin: 0; font-weight: 600; line-height: 1.25; }
        .ed-index-row p { margin: 0; color: var(--ed-muted); font-size: 0.92rem; line-height: 1.68; }
        .ed-index-link {
            font-size: 0.72rem; letter-spacing: 0.16em; text-transform: uppercase;
            color: var(--ed-accent); text-decoration: none; font-weight: 700; white-space: nowrap;
        }
        .ed-process {
            margin-top: 2.8rem;
            display: grid; grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid var(--ed-rule); border-bottom: 1px solid var(--ed-rule);
            background: var(--ed-surface);
        }
        .ed-process-step { padding: 2rem 1.8rem; border-right: 1px solid var(--ed-rule); }
        .ed-process-step:last-child { border-right: none; }
        .ed-process-roman { font-family: 'Playfair Display', serif; font-size: 1.9rem; color: var(--ed-accent); margin-bottom: 0.65rem; }
        .ed-process-step h4 { font-family: 'Playfair Display', serif; font-size: 1.18rem; margin: 0 0 0.55rem; }
        .ed-process-step p { margin: 0; font-size: 0.89rem; line-height: 1.68; color: var(--ed-muted); }

        /* Optional Sector Extras (Portfolio / Imóveis / Convênios) */
        .ed-gallery { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .ed-gallery-card { margin: 0; border: 1px solid var(--ed-rule); background: var(--ed-surface); padding: 10px; }
        .ed-gallery-card img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; }
        .ed-gallery-card figcaption { padding: 0.95rem 0.4rem 0.35rem; }
        .ed-gallery-card small { display: block; font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--ed-gold); font-weight: 700; }
        .ed-gallery-card strong { display: block; font-family: 'Playfair Display', serif; font-size: 1.15rem; margin: 0.3rem 0 0.45rem; }
        .ed-prop-tag {
            display: inline-block; font-size: 0.65rem; letter-spacing: 0.14em; text-transform: uppercase;
            padding: 0.22rem 0.55rem; border: 1px solid var(--ed-accent); color: var(--ed-accent); font-weight: 700; margin-bottom: 0.45rem;
        }
        .ed-capture-band {
            margin-top: 2rem; padding: 2rem 2.2rem;
            border: 1px solid var(--ed-rule); border-left: 4px solid var(--ed-accent);
            background: var(--ed-surface);
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .ed-capture-band h3 { font-family: 'Playfair Display', serif; font-size: 1.5rem; margin: 0.3rem 0 0.4rem; }
        .ed-capture-band p { margin: 0; color: var(--ed-muted); font-size: 0.92rem; max-width: 600px; }

        /* 5. AUTORIDADE — Drop-Cap Biography */
        .ed-about-grid { display: grid; grid-template-columns: 0.85fr 1.15fr; gap: clamp(2rem, 5vw, 4rem); align-items: start; }
        .ed-dropcap { font-size: 0.98rem; line-height: 1.85; color: var(--ed-muted); margin: 0 0 1rem; }
        .ed-dropcap::first-letter {
            font-family: 'Playfair Display', Georgia, serif;
            float: left; font-size: 3.9rem; line-height: 0.8;
            padding-right: 0.65rem; padding-top: 0.25rem;
            color: var(--ed-accent); font-weight: 600;
        }
        .ed-diff-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;
            margin: 1.6rem 0; border-top: 1px solid var(--ed-rule); padding-top: 1.4rem;
        }
        .ed-diff-item strong { display: block; font-size: 0.88rem; color: var(--ed-ink); margin-bottom: 0.2rem; }
        .ed-diff-item span { font-size: 0.83rem; color: var(--ed-muted); line-height: 1.55; }
        .ed-compliance-note {
            margin-top: 1.4rem; padding: 1rem 1.25rem;
            border-left: 2px solid var(--ed-gold); background: rgba(169, 131, 68, 0.09);
            font-size: 0.82rem; color: var(--ed-muted); line-height: 1.65;
        }

        /* 6. PROVA SOCIAL / ÉTICA CFP */
        .ed-quotes-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .ed-quote {
            margin: 0; padding: 2rem 1.75rem;
            background: var(--ed-surface); border: 1px solid var(--ed-rule);
            display: flex; flex-direction: column; justify-content: space-between; gap: 1.25rem;
        }
        .ed-quote-mark { font-family: 'Playfair Display', serif; font-size: 2.8rem; line-height: 0.6; color: var(--ed-gold); }
        .ed-quote p { margin: 0; font-family: 'Playfair Display', serif; font-style: italic; font-size: 1.05rem; line-height: 1.65; color: var(--ed-ink); }
        .ed-quote footer { font-size: 0.74rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--ed-muted); border-top: 1px solid var(--ed-rule); padding-top: 0.85rem; }
        .ed-ethics-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            border: 1px solid var(--ed-rule); background: var(--ed-surface);
        }
        .ed-ethics-col { padding: 2.2rem 1.85rem; border-right: 1px solid var(--ed-rule); }
        .ed-ethics-col:last-child { border-right: none; }
        .ed-ethics-col h3 { font-family: 'Playfair Display', serif; font-size: 1.22rem; margin: 0 0 0.6rem; color: var(--ed-ink); }
        .ed-ethics-col p { margin: 0; font-size: 0.9rem; line-height: 1.7; color: var(--ed-muted); }

        /* 7. FAQ */
        .ed-faq-list { border-top: 1px solid var(--ed-rule); }
        .ed-faq-list details { border-bottom: 1px solid var(--ed-rule); padding: 1.25rem 0; }
        .ed-faq-list summary {
            font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 500;
            cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .ed-faq-list summary::-webkit-details-marker { display: none; }
        .ed-faq-list summary::after { content: '+'; color: var(--ed-accent); font-family: 'Inter', sans-serif; font-size: 1.25rem; }
        .ed-faq-list details[open] summary::after { content: '—'; }
        .ed-faq-list p { margin: 0.85rem 0 0; color: var(--ed-muted); font-size: 0.93rem; line-height: 1.72; max-width: 780px; }

        /* 8. CTA / Briefing / Map */
        .ed-cta-dark {
            background: var(--ed-ink); color: #F7F3EC;
            padding: clamp(3.5rem, 6vw, 5rem) 0;
        }
        .ed-cta-dark h2 { font-family: 'Playfair Display', serif; color: #fff; font-size: clamp(2rem, 3.8vw, 3.1rem); margin: 0.5rem 0 0.9rem; font-weight: 500; }
        .ed-cta-dark p { color: rgba(247, 243, 236, 0.76); margin: 0; max-width: 600px; line-height: 1.7; }
        .ed-cta-flex { display: flex; justify-content: space-between; align-items: center; gap: 2rem; flex-wrap: wrap; }
        .ed-briefing-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start; }
        .ed-form { display: grid; gap: 1rem; background: var(--ed-surface); border: 1px solid var(--ed-rule); padding: 2rem; }
        .ed-form input, .ed-form textarea {
            width: 100%; padding: 0.85rem 0.95rem;
            border: 1px solid var(--ed-rule); background: var(--ed-paper);
            font-family: inherit; font-size: 0.92rem; color: var(--ed-ink);
        }

        /* 9. Footer */
        .ed-footer { background: #10131B; color: #C5C2BA; padding: 3.2rem 0 2.5rem; font-size: 0.84rem; border-top: 1px solid rgba(255,255,255,0.08); }
        .ed-footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 2rem; }
        .ed-footer strong { color: #fff; font-family: 'Playfair Display', serif; font-size: 1.12rem; display: block; margin-bottom: 0.45rem; }
        .ed-footer-legal {
            margin-top: 2rem; padding-top: 1.25rem; border-top: 1px solid rgba(255,255,255,0.09);
            font-size: 0.75rem; color: #8F94A0; line-height: 1.65;
            display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        }

        @media (max-width: 960px) {
            .ed-nav { display: none; }
            .ed-hero-grid, .ed-sec-head, .ed-about-grid, .ed-ledger, .ed-briefing-grid, .ed-footer-grid { grid-template-columns: 1fr; }
            .ed-pain-grid, .ed-process, .ed-quotes-grid, .ed-ethics-grid, .ed-gallery { grid-template-columns: 1fr; }
            .ed-pain-col, .ed-process-step, .ed-ethics-col, .ed-ledger-bad { border-right: none; border-bottom: 1px solid var(--ed-rule); }
            .ed-index-row { grid-template-columns: 1fr; gap: 0.45rem; }
            .ed-proof-strip { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .ed-masthead-in { gap: 0.65rem; padding: 0.75rem 0; }
            .ed-logo { font-size: 1.02rem; min-width: 0; }
            .ed-logo small { display: none; }
            .ed-masthead .ed-btn { padding: 0.58rem 0.9rem; font-size: 0.68rem; letter-spacing: 0.06em; }
        }
    </style>
</head>
<body class="skill-model estilo-editorial" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-editorial">
    <a href="#conteudo-principal" class="pb-skip-link">Pular para o conteúdo</a>

    <!-- AI-SECTION:navbar:start -->
    <header class="ed-masthead">
        <div class="ed-wrap ed-masthead-in">
            <a href="#inicio" class="ed-logo">
                {{ $brand }}
                <small>{{ $councilBadge ?: $pbSector['label'] }}</small>
            </a>
            <nav class="ed-nav" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>
    <!-- AI-SECTION:navbar:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="ed-hero" data-section-type="hero" data-section-order="1">
            <div class="ed-wrap">
                <div class="ed-folio">
                    <span>ESTILO EDITORIAL · <strong>{{ mb_strtoupper($pbSector['label'], 'UTF-8') }}</strong></span>
                    <span>{{ $councilBadge ?: $pbSector['council']['label'] }}</span>
                </div>
                <div class="ed-hero-grid">
                    <div>
                        <h1>{{ $ctx['hero_title'] }}</h1>
                        <p class="ed-hero-sub">{{ $ctx['hero_subtitle'] }}</p>
                        <div class="ed-hero-actions">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn">{{ $pbSector['cta_principal'] }}</a>
                            <a href="#servicos" class="ed-btn ed-btn-line">{{ $pbSector['cta_secundario'] }}</a>
                        </div>
                        <div class="ed-proof-strip">
                            @foreach($ctx['proof_highlights'] as $hl)
                                <div>
                                    <strong>{{ $hl['value'] }}</strong>
                                    <span>{{ $hl['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <figure class="ed-plate">
                        @if($heroImg)
                            <img src="{{ $heroImg }}" alt="{{ $brand }}" class="ed-plate-img">
                        @else
                            <div class="ed-plate-fallback">{{ $brand }}</div>
                        @endif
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
                <section id="{{ $sec['id'] }}" class="ed-sec {{ $isAlt ? 'ed-sec-alt' : '' }}" data-section-type="dor" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Diagnóstico de Cenário</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-pain-grid">
                            @foreach($sec['items'] as $idx => $pain)
                                <article class="ed-pain-col">
                                    <span class="ed-pain-num">{{ $roman[$idx] ?? (($idx + 1).'.') }}</span>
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
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-alt" data-section-type="influenciar_dor" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · O Custo de Adiar</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-ledger">
                            <div class="ed-ledger-col ed-ledger-bad">
                                <span class="ed-ledger-tag">Sem acompanhamento especializado</span>
                                <ul>
                                    @foreach($sem as $row)
                                        <li><span>✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="ed-ledger-col ed-ledger-good">
                                <span class="ed-ledger-tag">Com método profissional · {{ $brand }}</span>
                                <ul>
                                    @foreach($com as $row)
                                        <li><span>✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="ed-bridge">
                                <span>{{ $inf['ponte_solucao'] }}</span>
                                <a href="#servicos">Conhecer a solução ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                <section id="{{ $sec['id'] }}" class="ed-sec" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Solução & Escopo</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div>
                            @foreach($sec['items'] as $idx => $item)
                                <article class="ed-index-row">
                                    <span class="ed-index-num">{{ $roman[$idx] ?? (($idx + 1).'.') }}</span>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['text'] }}</p>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-index-link">{{ $pbSector['cta_principal'] }} →</a>
                                </article>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['processo']))
                            <div class="ed-process">
                                @foreach(array_slice($sec['extra']['processo'], 0, 3) as $idx => $step)
                                    <div class="ed-process-step">
                                        <div class="ed-process-roman">{{ $romanUpper[$idx] ?? ($idx + 1) }}</div>
                                        <h4>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h4>
                                        <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                    </div>
                                @endforeach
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
                                <figure class="ed-gallery-card">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <figcaption>
                                        <span class="ed-prop-tag">{{ $item['tag'] ?? 'Selecionado' }}</span>
                                        <strong>{{ $item['title'] }}</strong>
                                        <small style="color:var(--ed-muted); text-transform:none; letter-spacing:0; font-weight:400; font-size:0.84rem;">{{ $item['meta'] }}</small>
                                        <div style="margin-top:0.75rem;">
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-index-link">Solicitar ficha →</a>
                                        </div>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="ed-capture-band">
                                <div>
                                    <div class="ed-kicker" style="padding-top:0;">Captação de Proprietários</div>
                                    <h3>Quer vender ou alugar seu imóvel com segurança?</h3>
                                    <p>Avaliação técnica de mercado, produção fotográfica editorial e assessoria documental do início à escritura.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn">Avaliar meu imóvel</a>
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
                                <figure class="ed-gallery-card">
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
                <section id="{{ $sec['id'] }}" class="ed-sec ed-sec-alt" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap">
                        <div class="ed-sec-head">
                            <div class="ed-kicker">{{ $numStr }} · Estrutura & Convênios</div>
                            <div>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            </div>
                        </div>
                        <div class="ed-ethics-grid">
                            @foreach($sec['items'] as $item)
                                <article class="ed-ethics-col">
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
                        <figure class="ed-plate">
                            @if($aboutImg)
                                <img src="{{ $aboutImg }}" alt="{{ $brand }}" class="ed-plate-img" loading="lazy">
                            @else
                                <div class="ed-plate-fallback">{{ $brand }}</div>
                            @endif
                            <figcaption>
                                <span>{{ $brand }}</span>
                                <span>{{ $councilBadge ?: $pbSector['label'] }}</span>
                            </figcaption>
                        </figure>
                        <div>
                            <div class="ed-kicker" style="padding-top:0; margin-bottom:0.75rem;">{{ $numStr }} · Autoridade & Credenciais</div>
                            <h2 style="margin-bottom:1.1rem;">{{ $ctx['sobre_titulo'] }}</h2>
                            <p class="ed-dropcap">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])
                                <p style="font-size:0.94rem; line-height:1.78; color:var(--ed-muted); margin:0;">{{ $ctx['sobre_texto_2'] }}</p>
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
                                <article class="ed-ethics-col">
                                    <span class="ed-pain-num" style="font-size:1.3rem;">{{ $romanUpper[$idx] ?? ($idx + 1) }}</span>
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
                                <blockquote class="ed-quote">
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
                            <div class="ed-kicker" style="padding-top:0; margin-bottom:0.75rem;">{{ $numStr }} · Formulário de Briefing</div>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="ed-sec-lead">{{ $sec['description'] }}</p>
                            <p style="margin-top:1.4rem; font-size:0.9rem; color:var(--ed-ink);">
                                <strong>{{ $address }}</strong><br>
                                <span style="color:var(--ed-muted);">{{ $phone }} · {{ $email }}</span>
                            </p>
                        </div>
                        <form class="ed-form" onsubmit="event.preventDefault(); window.open('{{ $waLink }}', '_blank', 'noopener');">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e bairro/cidade" aria-label="Metragem e localização">
                            <button type="submit" class="ed-btn" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="ed-cta-dark" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap ed-cta-flex">
                        <div>
                            <div class="ed-kicker" style="color:var(--ed-gold); padding-top:0;">{{ $numStr }} · Localização & Agendamento</div>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-btn-gold">{{ $pbSector['cta_final'] }}</a>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-btn-line" style="color:#fff; border-color:rgba(255,255,255,0.35);">Abrir no Mapa</a>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="ed-cta-dark" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                    <div class="ed-wrap ed-cta-flex">
                        <div>
                            <div class="ed-kicker" style="color:var(--ed-gold); padding-top:0;">{{ $numStr }} · Próximo Passo</div>
                            <h2>{{ $pbSector['cta_final'] }}</h2>
                            <p>{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                        </div>
                        <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="ed-btn ed-btn-gold">{{ $pbSector['cta_principal'] }}</a>
                            <a href="tel:{{ preg_replace('/\D+/', '', $phone) }}" class="ed-btn ed-btn-line" style="color:#fff; border-color:rgba(255,255,255,0.35);">{{ $phone }}</a>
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
</body>
</html>
