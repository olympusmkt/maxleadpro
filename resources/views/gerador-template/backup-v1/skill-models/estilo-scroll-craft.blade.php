@php
    $c = is_array($copyData ?? null) ? $copyData : (is_array($copy ?? null) ? $copy : []);
    $playbook = app(\App\Services\Ai\PlaybookSectionBuilder::class)->build($c, $forcedSector ?? null);
    $pbSector = $playbook['sector'];
    $ctx = $playbook['context'];
    $pbSections = $playbook['sections'];
    $byEtapa = $playbook['sections_by_etapa'] ?? [];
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

    // Separa os blocos do palco sticky (Dor -> Influenciar a Dor -> Solução) dos blocos posteriores
    $storyTypes = ['dor', 'influenciar_dor', 'services_grid'];
    $storySections = array_values(array_filter($pbSections, fn ($s) => in_array($s['type'], $storyTypes, true)));
    $afterSections = array_values(array_filter($pbSections, fn ($s) => $s['type'] !== 'hero' && ! in_array($s['type'], $storyTypes, true)));
    $firstStory = $storySections[0] ?? null;
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — {{ $pbSector['label'] }} · Scroll Craft</title>
    <meta name="description" content="{{ $ctx['hero_subtitle'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --sc-bg: #F2F5F9;
            --sc-surface: #FFFFFF;
            --sc-navy: #0F172A;
            --sc-ink: #0F172A;
            --sc-muted: #475569;
            --sc-accent: {{ \App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#1E3A5F', false) }};
            --sc-accent-contrast: {{ \App\Services\TemplateGeneratorService::contrastColor(\App\Services\TemplateGeneratorService::readableAccent($pbSector['accent'] ?: '#1E3A5F', false)) }};
            --sc-gold: #8A6218;
            --sc-line: rgba(15, 23, 42, 0.10);
            --pb-accent: var(--sc-accent);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--sc-bg);
            color: var(--sc-ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        img { max-width: 100%; display: block; }
        .sc-wrap { max-width: 1180px; margin: 0 auto; padding: 0 clamp(1.25rem, 3vw, 2.25rem); }

        /* Edge Vertical Progress Rail */
        .sc-edge-rail {
            position: fixed; right: 18px; top: 50%; transform: translateY(-50%);
            z-index: 50; display: flex; flex-direction: column; gap: 10px;
            padding: 10px 6px; border-radius: 999px;
            background: rgba(255,255,255,0.72); backdrop-filter: blur(8px);
            border: 1px solid var(--sc-line);
        }
        .sc-edge-dot {
            width: 8px; height: 8px; border-radius: 999px;
            background: rgba(15,23,42,0.22); transition: all .25s ease;
            display: block; text-decoration: none;
        }
        .sc-edge-dot.active { height: 24px; background: var(--sc-accent); }

        /* Navbar */
        .sc-nav {
            position: sticky; top: 0; z-index: 45;
            background: rgba(242, 245, 249, 0.88); backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--sc-line);
        }
        .sc-nav-in {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1.25rem; padding: 0.9rem 0;
        }
        .sc-brand { font-weight: 800; font-size: 1rem; letter-spacing: -0.02em; color: var(--sc-ink); text-decoration: none; display: flex; align-items: center; gap: 0.6rem; }
        .sc-brand small { font-weight: 600; font-size: 0.72rem; color: var(--sc-muted); border-left: 1px solid var(--sc-line); padding-left: 0.6rem; }
        .sc-links { display: flex; gap: 1.5rem; align-items: center; }
        .sc-links a { font-size: 0.82rem; font-weight: 600; color: var(--sc-muted); text-decoration: none; transition: color .2s ease; }
        .sc-links a:hover { color: var(--sc-accent); }
        .sc-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.78rem 1.45rem; border-radius: 999px;
            background: var(--sc-accent); color: var(--sc-accent-contrast, #fff); text-decoration: none;
            font-weight: 700; font-size: 0.82rem; border: 1px solid var(--sc-accent);
            cursor: pointer; transition: transform .2s ease, opacity .2s ease;
        }
        .sc-btn:hover { transform: translateY(-1px); opacity: 0.94; }
        .sc-btn-ghost { background: var(--sc-surface); color: var(--sc-ink); border-color: var(--sc-line); }
        .sc-btn-ghost:hover { border-color: var(--sc-accent); color: var(--sc-accent); }

        /* 1. Multi-Plane Dimensional Hero */
        .sc-hero {
            min-height: 90vh; position: relative; overflow: hidden;
            display: flex; align-items: center; padding: clamp(3rem, 6vw, 5rem) 0;
        }
        .sc-plane-back {
            position: absolute; inset: 7% 9%; border-radius: 38px;
            background: linear-gradient(135deg, var(--sc-accent), var(--sc-navy));
            opacity: 0.065; pointer-events: none; will-change: transform;
        }
        .sc-plane-orb {
            position: absolute; width: 420px; height: 420px; right: -80px; top: -80px;
            border-radius: 999px; background: radial-gradient(circle, rgba(194,151,84,0.22), transparent 70%);
            pointer-events: none; will-change: transform;
        }
        .sc-hero-stage {
            position: relative; z-index: 2;
            display: grid; grid-template-columns: 1.08fr 0.92fr; gap: clamp(2rem, 5vw, 4rem); align-items: center;
        }
        .sc-kicker {
            display: inline-flex; align-items: center; gap: 0.45rem;
            font-size: 0.7rem; font-weight: 800; letter-spacing: 0.16em; text-transform: uppercase;
            color: var(--sc-accent);
        }
        .sc-hero h1 {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(2.65rem, 5.6vw, 4.9rem); line-height: 1.0;
            font-weight: 400; margin: 0.9rem 0 1.25rem; letter-spacing: -0.015em;
        }
        .sc-hero-sub { font-size: 1.02rem; color: var(--sc-muted); line-height: 1.72; max-width: 540px; margin: 0 0 1.9rem; }
        .sc-hero-actions { display: flex; gap: 0.8rem; flex-wrap: wrap; margin-bottom: 2rem; }
        .sc-metrics-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; padding-top: 1.25rem; border-top: 1px solid var(--sc-line); }
        .sc-metrics-row strong { display: block; font-family: 'Instrument Serif', serif; font-size: 1.55rem; font-weight: 400; color: var(--sc-ink); }
        .sc-metrics-row span { font-size: 0.74rem; color: var(--sc-muted); }

        .sc-depth-wrap { position: relative; }
        .sc-depth-card {
            border-radius: 28px; overflow: hidden;
            box-shadow: 0 34px 72px -28px rgba(15, 23, 42, 0.32);
            background: var(--sc-surface); border: 1px solid var(--sc-line);
        }
        .sc-depth-card img { width: 100%; aspect-ratio: 4 / 4.4; object-fit: cover; }
        .sc-depth-fallback {
            width: 100%; aspect-ratio: 4 / 4.4;
            background: linear-gradient(145deg, var(--sc-navy), var(--sc-accent));
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-family: 'Instrument Serif', serif; font-size: 2rem; padding: 2rem; text-align: center;
        }
        .sc-float-seal {
            position: absolute; left: -20px; bottom: 26px;
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 18px; padding: 0.95rem 1.25rem;
            box-shadow: 0 22px 46px -18px rgba(15, 23, 42, 0.28);
            max-width: 270px; will-change: transform;
        }
        .sc-float-seal strong { display: block; font-size: 0.86rem; color: var(--sc-accent); }
        .sc-float-seal span { font-size: 0.72rem; color: var(--sc-muted); display: block; margin-top: 2px; }

        /* 2-3-4. Sticky Split-Screen Scrollytelling (DOR -> INFLUENCIAR A DOR -> SOLUÇÃO) */
        .sc-story-band { padding: clamp(3.5rem, 6vw, 5.5rem) 0; }
        .sc-story-grid {
            display: grid; grid-template-columns: 0.88fr 1.12fr;
            gap: clamp(2rem, 4.5vw, 3.8rem); align-items: start;
        }
        .sc-sticky-stage {
            position: sticky; top: 92px;
            background: var(--sc-navy); color: #fff;
            border-radius: 28px; padding: 2.5rem 2.2rem;
            min-height: 510px; display: flex; flex-direction: column; justify-content: space-between;
            overflow: hidden; box-shadow: 0 30px 64px -28px rgba(15, 23, 42, 0.45);
        }
        .sc-stage-media {
            position: absolute; inset: 0; z-index: 0;
            background-size: cover; background-position: center;
            opacity: 0.28; transform: scale(1.06);
            transition: opacity 0.45s ease, transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            filter: saturate(0.85) contrast(1.08);
        }
        .sc-stage-media.is-swapping {
            opacity: 0.08;
            transform: scale(1.13);
        }
        .sc-sticky-stage::before {
            content: ''; position: absolute; inset: 0; z-index: 1;
            background:
                linear-gradient(180deg, rgba(15,23,42,0.72) 0%, rgba(15,23,42,0.88) 100%),
                radial-gradient(420px 320px at 88% 12%, rgba(194,151,84,0.3), transparent 65%);
            pointer-events: none;
        }
        .sc-reveal {
            opacity: 0; transform: translateY(34px) scale(0.985);
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .sc-reveal.is-in { opacity: 1; transform: translateY(0) scale(1); }
        .sc-stage-top, .sc-stage-bot { position: relative; z-index: 2; }
        .sc-stage-kicker { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; color: rgba(255,255,255,0.62); }
        .sc-stage-num { font-family: 'Instrument Serif', serif; font-size: 5.2rem; line-height: 0.95; color: var(--sc-gold); margin-top: 0.35rem; }
        .sc-stage-title { font-family: 'Instrument Serif', serif; font-size: 2.25rem; font-weight: 400; line-height: 1.08; margin: 0 0 0.7rem; }
        .sc-stage-desc { color: #CBD5E1; font-size: 0.9rem; line-height: 1.65; margin: 0 0 1.4rem; }
        .sc-stage-bar { height: 3px; background: rgba(255,255,255,0.14); border-radius: 999px; overflow: hidden; }
        .sc-stage-bar span { display: block; height: 100%; width: 33%; background: var(--sc-gold); transition: width .35s ease; }

        .sc-chapters { display: flex; flex-direction: column; gap: 1.75rem; }
        .sc-chapter-card {
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 24px; padding: clamp(1.75rem, 3vw, 2.4rem);
            transition: border-color .25s ease, box-shadow .25s ease;
        }
        .sc-chapter-card.is-active {
            border-color: var(--sc-accent);
            box-shadow: 0 22px 48px -28px rgba(15, 23, 42, 0.24);
        }
        .sc-chapter-card h2 {
            font-family: 'Instrument Serif', serif; font-size: clamp(1.8rem, 3vw, 2.45rem);
            font-weight: 400; line-height: 1.08; margin: 0.5rem 0 0.75rem;
        }
        .sc-chapter-lead { margin: 0 0 1.5rem; color: var(--sc-muted); font-size: 0.94rem; line-height: 1.68; }

        /* Inside Story: Pain List */
        .sc-pain-list { display: grid; gap: 0.9rem; }
        .sc-pain-row {
            padding: 1.15rem 1.25rem; border-radius: 16px;
            background: var(--sc-bg); border: 1px solid var(--sc-line);
        }
        .sc-pain-row strong { display: block; font-size: 0.95rem; margin-bottom: 0.3rem; color: var(--sc-ink); }
        .sc-pain-row p { margin: 0; font-size: 0.87rem; color: var(--sc-muted); line-height: 1.6; }

        /* Inside Story: Contrast */
        .sc-contrast-split { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .sc-contrast-pane { padding: 1.25rem; border-radius: 16px; border: 1px solid var(--sc-line); }
        .sc-contrast-bad { background: #FEF2F2; border-color: rgba(185, 28, 28, 0.16); }
        .sc-contrast-good { background: #F0FDF4; border-color: rgba(21, 128, 61, 0.2); }
        .sc-contrast-pane h3 { font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; margin: 0 0 0.85rem; }
        .sc-contrast-bad h3 { color: #991B1B; }
        .sc-contrast-good h3 { color: #166534; }
        .sc-contrast-pane ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.65rem; font-size: 0.85rem; line-height: 1.55; }
        .sc-contrast-pane li { display: grid; grid-template-columns: 16px 1fr; gap: 0.5rem; }
        .sc-bridge-pill {
            margin-top: 1.15rem; padding: 0.95rem 1.15rem; border-radius: 14px;
            background: var(--sc-navy); color: #fff; font-size: 0.86rem;
            display: flex; justify-content: space-between; align-items: center; gap: 0.8rem; flex-wrap: wrap;
        }
        .sc-bridge-pill a { color: var(--sc-gold); font-weight: 700; text-decoration: none; white-space: nowrap; }

        /* Inside Story: Services + Process */
        .sc-svc-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.95rem; }
        .sc-svc-item {
            padding: 1.2rem; border-radius: 16px; background: var(--sc-bg); border: 1px solid var(--sc-line);
            display: flex; flex-direction: column; justify-content: space-between; gap: 0.6rem;
        }
        .sc-svc-item small { font-size: 0.68rem; font-weight: 800; color: var(--sc-gold); letter-spacing: 0.14em; text-transform: uppercase; }
        .sc-svc-item h3 { margin: 0.2rem 0 0.35rem; font-size: 1rem; font-weight: 700; }
        .sc-svc-item p { margin: 0; font-size: 0.85rem; color: var(--sc-muted); line-height: 1.58; }
        .sc-svc-item a { font-size: 0.78rem; font-weight: 700; color: var(--sc-accent); text-decoration: none; }
        .sc-proc-strip {
            margin-top: 1.35rem; padding-top: 1.25rem; border-top: 1px solid var(--sc-line);
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.85rem;
        }
        .sc-proc-step strong { display: block; font-family: 'Instrument Serif', serif; font-size: 1.35rem; color: var(--sc-accent); font-weight: 400; }
        .sc-proc-step h4 { margin: 0.2rem 0 0.3rem; font-size: 0.86rem; }
        .sc-proc-step p { margin: 0; font-size: 0.8rem; color: var(--sc-muted); line-height: 1.55; }

        /* Standard Dimensional Sections below Story */
        .sc-sec { padding: clamp(3.5rem, 6vw, 5rem) 0; }
        .sc-sec-head { max-width: 720px; margin-bottom: 2.2rem; }
        .sc-sec-head h2 {
            font-family: 'Instrument Serif', serif; font-size: clamp(2rem, 3.8vw, 3.1rem);
            font-weight: 400; line-height: 1.06; margin: 0.45rem 0 0.7rem;
        }
        .sc-sec-head p { margin: 0; color: var(--sc-muted); font-size: 0.96rem; line-height: 1.7; }

        /* Sector Extras */
        .sc-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.35rem; }
        .sc-card {
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 22px; overflow: hidden;
            box-shadow: 0 16px 36px -26px rgba(15, 23, 42, 0.22);
        }
        .sc-card img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; }
        .sc-card-body { padding: 1.45rem; }
        .sc-card-body small { font-size: 0.68rem; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase; color: var(--sc-gold); display: block; margin-bottom: 0.35rem; }
        .sc-card-body h3 { margin: 0 0 0.45rem; font-size: 1.12rem; font-weight: 700; }
        .sc-card-body p { margin: 0; font-size: 0.88rem; color: var(--sc-muted); line-height: 1.62; }
        .sc-capture-card {
            margin-top: 1.75rem; padding: 2rem 2.2rem; border-radius: 24px;
            background: var(--sc-navy); color: #fff;
            display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .sc-capture-card h3 { font-family: 'Instrument Serif', serif; font-size: 1.9rem; font-weight: 400; margin: 0.3rem 0; }
        .sc-capture-card p { margin: 0; color: #CBD5E1; font-size: 0.9rem; max-width: 560px; }

        /* 5. Autoridade */
        .sc-about-grid { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: clamp(2rem, 5vw, 4rem); align-items: center; }
        .sc-diff-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.9rem; margin: 1.5rem 0; }
        .sc-diff-chip { padding: 1rem 1.1rem; border-radius: 16px; background: var(--sc-surface); border: 1px solid var(--sc-line); }
        .sc-diff-chip strong { display: block; font-size: 0.86rem; color: var(--sc-ink); margin-bottom: 0.2rem; }
        .sc-diff-chip span { font-size: 0.82rem; color: var(--sc-muted); line-height: 1.5; }
        .sc-compliance {
            padding: 1rem 1.25rem; border-radius: 16px;
            background: rgba(30, 58, 95, 0.06); border: 1px solid var(--sc-line);
            font-size: 0.82rem; color: var(--sc-muted); line-height: 1.6;
        }

        /* 6. Prova Social / Ética CFP */
        .sc-quote {
            margin: 0; padding: 1.85rem; border-radius: 22px;
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;
        }
        .sc-quote p { margin: 0; font-size: 0.94rem; line-height: 1.7; color: var(--sc-ink); }
        .sc-quote footer { font-size: 0.76rem; font-weight: 700; color: var(--sc-muted); }

        /* 7. FAQ */
        .sc-faq-grid { display: grid; gap: 0.85rem; }
        .sc-faq-item {
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 18px; padding: 1.25rem 1.5rem;
        }
        .sc-faq-item summary {
            font-weight: 700; font-size: 0.98rem; cursor: pointer; list-style: none;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .sc-faq-item summary::-webkit-details-marker { display: none; }
        .sc-faq-item summary::after { content: '+'; color: var(--sc-accent); font-size: 1.2rem; }
        .sc-faq-item[open] summary::after { content: '−'; }
        .sc-faq-item p { margin: 0.75rem 0 0; font-size: 0.9rem; color: var(--sc-muted); line-height: 1.68; }

        /* 8. CTA / Briefing / Map */
        .sc-cta-banner {
            background: linear-gradient(135deg, var(--sc-navy), var(--sc-accent));
            color: #fff; border-radius: 30px; padding: clamp(2.4rem, 5vw, 4rem);
            display: flex; justify-content: space-between; align-items: center; gap: 2rem; flex-wrap: wrap;
        }
        .sc-cta-banner h2 { font-family: 'Instrument Serif', serif; font-size: clamp(2rem, 4vw, 3.1rem); font-weight: 400; margin: 0.35rem 0 0.6rem; }
        .sc-cta-banner p { margin: 0; color: rgba(255,255,255,0.82); max-width: 560px; font-size: 0.95rem; line-height: 1.65; }
        .sc-briefing-card {
            background: var(--sc-surface); border: 1px solid var(--sc-line);
            border-radius: 28px; padding: clamp(2rem, 4vw, 3rem);
            display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: center;
        }
        .sc-form { display: grid; gap: 0.85rem; }
        .sc-form input {
            width: 100%; padding: 0.88rem 1rem; border-radius: 14px;
            border: 1px solid var(--sc-line); background: var(--sc-bg);
            font-family: inherit; font-size: 0.9rem; color: var(--sc-ink);
        }

        /* 9. Footer */
        .sc-footer { background: var(--sc-navy); color: #CBD5E1; padding: 3rem 0 2.4rem; margin-top: 2rem; font-size: 0.84rem; }
        .sc-footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 2rem; }
        .sc-footer strong { color: #fff; display: block; margin-bottom: 0.4rem; font-size: 0.98rem; }
        .sc-footer-legal {
            margin-top: 1.8rem; padding-top: 1.2rem; border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.75rem; color: #94A3B8; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        }

        @media (prefers-reduced-motion: reduce) {
            .sc-plane-back, .sc-plane-orb, .sc-float-seal { transform: none !important; }
        }
        @media (max-width: 960px) {
            .sc-links, .sc-edge-rail { display: none; }
            .sc-hero-stage, .sc-story-grid, .sc-about-grid, .sc-briefing-card, .sc-footer-grid { grid-template-columns: 1fr; }
            .sc-sticky-stage { position: static; min-height: auto; }
            .sc-contrast-split, .sc-svc-grid, .sc-proc-strip, .sc-grid-3, .sc-diff-grid, .sc-metrics-row { grid-template-columns: 1fr; }
            .sc-float-seal { left: 12px; bottom: 12px; }
        }
    </style>
</head>
<body class="skill-model estilo-scroll-craft" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-scroll-craft">
    <a href="#conteudo-principal" class="pb-skip-link">Pular para o conteúdo</a>

    <!-- Rail Vertical Lateral -->
    <nav class="sc-edge-rail" aria-label="Progresso dos capítulos">
        <a href="#inicio" class="sc-edge-dot active" data-rail-target="inicio" title="Início"></a>
        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            <a href="#{{ $sec['id'] }}" class="sc-edge-dot" data-rail-target="{{ $sec['id'] }}" title="{{ $sec['title'] }}"></a>
        @endforeach
    </nav>

    <!-- AI-SECTION:navbar:start -->
    <header class="sc-nav">
        <div class="sc-wrap sc-nav-in">
            <a href="#inicio" class="sc-brand">
                {{ $brand }}
                @if($councilBadge)<small>{{ $councilBadge }}</small>@endif
            </a>
            <nav class="sc-links" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>
    <!-- AI-SECTION:navbar:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="sc-hero" data-section-type="hero" data-section-order="1" data-rail-section="inicio">
            <div class="sc-plane-back" id="scPlaneBack" aria-hidden="true"></div>
            <div class="sc-plane-orb" id="scPlaneOrb" aria-hidden="true"></div>
            <div class="sc-wrap sc-hero-stage">
                <div>
                    <span class="sc-kicker">ESTILO SCROLL CRAFT · {{ mb_strtoupper($pbSector['label'], 'UTF-8') }}</span>
                    <h1>{{ $ctx['hero_title'] }}</h1>
                    <p class="sc-hero-sub">{{ $ctx['hero_subtitle'] }}</p>
                    <div class="sc-hero-actions">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn">{{ $pbSector['cta_principal'] }}</a>
                        <a href="#servicos" class="sc-btn sc-btn-ghost">{{ $pbSector['cta_secundario'] }}</a>
                    </div>
                    <div class="sc-metrics-row">
                        @foreach($ctx['proof_highlights'] as $hl)
                            <div>
                                <strong>{{ $hl['value'] }}</strong>
                                <span>{{ $hl['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="sc-depth-wrap">
                    <div class="sc-depth-card">
                        @if($heroImg)
                            <img src="{{ $heroImg }}" alt="{{ $brand }}">
                        @else
                            <div class="sc-depth-fallback">{{ $brand }}</div>
                        @endif
                    </div>
                    <div class="sc-float-seal" id="scFloatSeal">
                        <strong>{{ $councilBadge ?: $pbSector['label'] }}</strong>
                        <span>{{ $pbSector['council']['label'] ?: 'Atendimento Especializado' }}</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        <!-- PALCO SPLIT-SCREEN STICKY: DOR -> INFLUENCIAR A DOR -> SOLUÇÃO -->
        @if(!empty($storySections))
            <section class="sc-story-band">
                <div class="sc-wrap sc-story-grid">
                    <aside class="sc-sticky-stage" aria-live="polite">
                        <div class="sc-stage-media" id="scStageMedia" style="background-image:url('{{ $heroImg ?: '' }}');"></div>
                        <div class="sc-stage-top">
                            <span class="sc-stage-kicker" id="scStageKicker">CAPÍTULO ATIVO NO SCROLL</span>
                            <div class="sc-stage-num" id="scStageNum">02</div>
                        </div>
                        <div class="sc-stage-bot">
                            <h2 class="sc-stage-title" id="scStageTitle">{{ $firstStory['title'] ?? $pbSector['label'] }}</h2>
                            <p class="sc-stage-desc" id="scStageDesc">{{ $firstStory['description'] ?? $pbSector['objetivo'] }}</p>
                            <div class="sc-stage-bar"><span id="scStageBar"></span></div>
                        </div>
                    </aside>

                    <div class="sc-chapters">
                        @php
                            $stageImages = array_values(array_filter([
                                $heroImg,
                                $aboutImg,
                                $ctx['services_image'] ?: $heroImg,
                            ]));
                        @endphp
                        @foreach($storySections as $sIdx => $sec)
                            @php
                                $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT);
                                $kickerLabel = match ($sec['type']) {
                                    'dor' => 'CAPÍTULO '.$numStr.' · O CENÁRIO ATUAL (DOR)',
                                    'influenciar_dor' => 'CAPÍTULO '.$numStr.' · O CUSTO DE ADIAR',
                                    default => 'CAPÍTULO '.$numStr.' · A SOLUÇÃO EM DETALHES',
                                };
                                $chapterImg = $stageImages[$sIdx % max(count($stageImages), 1)] ?? $heroImg;
                            @endphp
                            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
                            <article
                                id="{{ $sec['id'] }}"
                                class="sc-chapter-card {{ $sIdx === 0 ? 'is-active' : '' }}"
                                data-section-type="{{ $sec['type'] }}"
                                data-section-order="{{ $sec['order'] }}"
                                data-rail-section="{{ $sec['id'] }}"
                                data-story-chapter="{{ $sIdx }}"
                                data-stage-num="{{ $numStr }}"
                                data-stage-kicker="{{ $kickerLabel }}"
                                data-stage-title="{{ $sec['title'] }}"
                                data-stage-desc="{{ $sec['description'] }}"
                                data-stage-img="{{ $chapterImg }}"
                            >
                                <span class="sc-kicker">{{ $kickerLabel }}</span>
                                <h2>{{ $sec['title'] }}</h2>
                                <p class="sc-chapter-lead">{{ $sec['description'] }}</p>

                                @if($sec['type'] === 'dor')
                                    <div class="sc-pain-list">
                                        @foreach($sec['items'] as $idx => $pain)
                                            <div class="sc-pain-row">
                                                <strong>0{{ $idx + 1 }}. {{ $pain['titulo'] ?? ($pain['title'] ?? '') }}</strong>
                                                <p>{{ $pain['texto'] ?? ($pain['text'] ?? '') }}</p>
                                            </div>
                                        @endforeach
                                    </div>

                                @elseif($sec['type'] === 'influenciar_dor')
                                    @php
                                        $inf = is_array($sec['items'] ?? null) ? $sec['items'] : [];
                                        $sem = is_array($inf['sem_especialista'] ?? null) ? $inf['sem_especialista'] : [];
                                        $com = is_array($inf['com_especialista'] ?? null) ? $inf['com_especialista'] : [];
                                    @endphp
                                    <div class="sc-contrast-split">
                                        <div class="sc-contrast-pane sc-contrast-bad">
                                            <h3>Sem acompanhamento</h3>
                                            <ul>
                                                @foreach($sem as $row)
                                                    <li><span>✕</span><span>{{ $row }}</span></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="sc-contrast-pane sc-contrast-good">
                                            <h3>Com {{ $brand }}</h3>
                                            <ul>
                                                @foreach($com as $row)
                                                    <li><span>✓</span><span>{{ $row }}</span></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    @if(!empty($inf['ponte_solucao']))
                                        <div class="sc-bridge-pill">
                                            <span>{{ $inf['ponte_solucao'] }}</span>
                                            <a href="#servicos">Ver solução ↓</a>
                                        </div>
                                    @endif

                                @elseif($sec['type'] === 'services_grid')
                                    <div class="sc-svc-grid">
                                        @foreach($sec['items'] as $idx => $item)
                                            <div class="sc-svc-item">
                                                <div>
                                                    <small>Serviço 0{{ $idx + 1 }}</small>
                                                    <h3>{{ $item['title'] }}</h3>
                                                    <p>{{ $item['text'] }}</p>
                                                </div>
                                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer">{{ $pbSector['cta_principal'] }} →</a>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if(!empty($sec['extra']['processo']))
                                        <div class="sc-proc-strip">
                                            @foreach(array_slice($sec['extra']['processo'], 0, 3) as $idx => $step)
                                                <div class="sc-proc-step">
                                                    <strong>0{{ $idx + 1 }}</strong>
                                                    <h4>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h4>
                                                    <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                            </article>
                            <!-- AI-SECTION:{{ $sec['id'] }}:end -->
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- BLOCOS RESTANTES (EXTRAS POR SETOR -> AUTORIDADE -> PROVA/ÉTICA -> FAQ -> CTA) -->
        @foreach($afterSections as $sec)
            @php $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT); @endphp
            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'property_showcase')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <span class="sc-kicker">{{ $numStr }} · Vitrine de Imóveis</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $item)
                                <article class="sc-card">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <div class="sc-card-body">
                                        <small>{{ $item['tag'] ?? 'Oportunidade' }}</small>
                                        <h3>{{ $item['title'] }}</h3>
                                        <p>{{ $item['meta'] }}</p>
                                        <div style="margin-top:0.85rem;">
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="font-size:0.8rem; font-weight:700; color:var(--sc-accent); text-decoration:none;">Solicitar ficha →</a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="sc-capture-card">
                                <div>
                                    <span class="sc-kicker" style="color:var(--sc-gold);">Captação de Proprietários</span>
                                    <h3>Quer vender ou alugar seu imóvel com segurança?</h3>
                                    <p>Avaliação técnica de mercado, fotos profissionais e assessoria documental completa até a escritura.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn" style="background:#fff; color:var(--sc-navy); border-color:#fff;">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <span class="sc-kicker">{{ $numStr }} · Portfólio Selecionado</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $item)
                                <article class="sc-card">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <div class="sc-card-body">
                                        <small>{{ $item['meta'] }}</small>
                                        <h3>{{ $item['title'] }}</h3>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'insurances_convenios')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <span class="sc-kicker">{{ $numStr }} · Estrutura & Convênios</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $idx => $item)
                                <article class="sc-card">
                                    <div class="sc-card-body">
                                        <small>Facilidade 0{{ $idx + 1 }}</small>
                                        <h3>{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                        <p>{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap sc-about-grid">
                        <div class="sc-depth-wrap">
                            <div class="sc-depth-card">
                                @if($aboutImg)
                                    <img src="{{ $aboutImg }}" alt="{{ $brand }}" loading="lazy">
                                @else
                                    <div class="sc-depth-fallback">{{ $brand }}</div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <span class="sc-kicker">{{ $numStr }} · Autoridade & Diferenciais</span>
                            <h2 style="font-family:'Instrument Serif',serif; font-size:clamp(2rem,3.6vw,3rem); font-weight:400; line-height:1.08; margin:0.5rem 0 0.9rem;">{{ $ctx['sobre_titulo'] }}</h2>
                            <p style="color:var(--sc-muted); line-height:1.75; margin:0 0 0.85rem;">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])
                                <p style="color:var(--sc-muted); line-height:1.75; margin:0;">{{ $ctx['sobre_texto_2'] }}</p>
                            @endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="sc-diff-grid">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div class="sc-diff-chip">
                                            <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="sc-compliance">
                                    <strong>Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }} @if($councilBadge)· {{ $councilBadge }}.@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <span class="sc-kicker">{{ $numStr }} · Ética, Sigilo e Acolhimento (CFP)</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $idx => $eth)
                                <article class="sc-card">
                                    <div class="sc-card-body">
                                        <small>Princípio 0{{ $idx + 1 }}</small>
                                        <h3>{{ $eth['title'] }}</h3>
                                        <p>{{ $eth['text'] }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <span class="sc-kicker">{{ $numStr }} · Prova Social</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-grid-3">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="sc-quote">
                                    <div>
                                        <div style="color:var(--sc-gold); margin-bottom:0.65rem; letter-spacing:0.12em;">★★★★★</div>
                                        <p>“{{ $quote['text'] }}”</p>
                                    </div>
                                    <footer>{{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-sec-head">
                            <span class="sc-kicker">{{ $numStr }} · Perguntas Frequentes</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="sc-faq-grid">
                            @foreach($sec['items'] as $idx => $qa)
                                <details class="sc-faq-item" {{ $idx === 0 ? 'open' : '' }}>
                                    <summary>{{ is_array($qa) ? ($qa[0] ?? '') : '' }}</summary>
                                    <p>{{ is_array($qa) ? ($qa[1] ?? '') : '' }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'briefing_form')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-briefing-card">
                            <div>
                                <span class="sc-kicker">{{ $numStr }} · Formulário de Briefing</span>
                                <h2 style="font-family:'Instrument Serif',serif; font-size:clamp(2rem,3.6vw,2.9rem); font-weight:400; margin:0.45rem 0 0.7rem;">{{ $sec['title'] }}</h2>
                                <p style="color:var(--sc-muted); line-height:1.7; margin:0 0 1.2rem;">{{ $sec['description'] }}</p>
                                <p style="font-size:0.88rem; margin:0;"><strong>{{ $address }}</strong><br><span style="color:var(--sc-muted);">{{ $phone }} · {{ $email }}</span></p>
                            </div>
                            <form class="sc-form" onsubmit="event.preventDefault(); window.open('{{ $waLink }}', '_blank', 'noopener');">
                                <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                                <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                                <input type="text" placeholder="Metragem aproximada e bairro/cidade" aria-label="Metragem e localização">
                                <button type="submit" class="sc-btn" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                            </form>
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="map_location" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-cta-banner">
                            <div>
                                <span class="sc-kicker" style="color:var(--sc-gold);">{{ $numStr }} · Localização & Agendamento</span>
                                <h2>{{ $sec['title'] }}</h2>
                                <p>{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                            </div>
                            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn" style="background:#fff; color:var(--sc-navy); border-color:#fff;">{{ $pbSector['cta_final'] }}</a>
                                <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn" style="background:transparent; color:#fff; border-color:rgba(255,255,255,0.4);">Ver no Mapa</a>
                            </div>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="sc-sec" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}" data-rail-section="{{ $sec['id'] }}">
                    <div class="sc-wrap">
                        <div class="sc-cta-banner">
                            <div>
                                <span class="sc-kicker" style="color:var(--sc-gold);">{{ $numStr }} · Próximo Passo</span>
                                <h2>{{ $pbSector['cta_final'] }}</h2>
                                <p>{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                            </div>
                            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="sc-btn" style="background:#fff; color:var(--sc-navy); border-color:#fff;">{{ $pbSector['cta_principal'] }}</a>
                                <a href="tel:{{ preg_replace('/\D+/', '', $phone) }}" class="sc-btn" style="background:transparent; color:#fff; border-color:rgba(255,255,255,0.4);">{{ $phone }}</a>
                            </div>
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
                <div>
                    <strong>{{ $brand }}</strong>
                    <span>{{ $address }}</span>
                </div>
                <div>
                    <strong>Contato</strong>
                    <span>{{ $phone }}<br>{{ $email }}</span>
                </div>
                <div>
                    <strong>Registro Profissional</strong>
                    <span>{{ $councilBadge ?: $pbSector['council']['label'] }}</span>
                </div>
            </div>
            <div class="sc-footer-legal">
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
            const back = document.getElementById('scPlaneBack');
            const orb = document.getElementById('scPlaneOrb');
            const seal = document.getElementById('scFloatSeal');
            const chapters = document.querySelectorAll('[data-story-chapter]');
            const railSections = document.querySelectorAll('[data-rail-section]');
            const railDots = document.querySelectorAll('[data-rail-target]');
            const sKicker = document.getElementById('scStageKicker');
            const sNum = document.getElementById('scStageNum');
            const sTitle = document.getElementById('scStageTitle');
            const sDesc = document.getElementById('scStageDesc');
            const sBar = document.getElementById('scStageBar');
            const sMedia = document.getElementById('scStageMedia');
            let lastStageIdx = -1;

            // Reveals dimensionais nas seções pós-storytelling (com fallback seguro)
            if (!reduced && 'IntersectionObserver' in window) {
                const postSecs = Array.from(document.querySelectorAll('.sc-sec .sc-wrap'));
                const revealPost = () => {
                    const limit = window.innerHeight + 140;
                    postSecs.forEach((el) => { if (el.getBoundingClientRect().top < limit) el.classList.add('is-in'); });
                };
                postSecs.forEach((el) => el.classList.add('sc-reveal'));
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.01, rootMargin: '100px 0px' });
                postSecs.forEach((el) => io.observe(el));
                revealPost();
                window.addEventListener('scroll', revealPost, { passive: true });
                setTimeout(() => postSecs.forEach((el) => el.classList.add('is-in')), 1600);
            }

            const onScroll = () => {
                const y = window.scrollY;
                if (!reduced) {
                    if (back) back.style.transform = `translate3d(0, ${Math.min(84, y * 0.14).toFixed(1)}px, 0) scale(${(1 + Math.min(0.06, y * 0.0001)).toFixed(3)})`;
                    if (orb) orb.style.transform = `translate3d(${Math.min(24, y * 0.04).toFixed(1)}px, ${Math.min(104, y * 0.18).toFixed(1)}px, 0)`;
                    if (seal) seal.style.transform = `translate3d(0, ${Math.max(-52, y * -0.11).toFixed(1)}px, 0)`;
                }

                if (chapters.length) {
                    let activeIdx = 0;
                    chapters.forEach((ch, idx) => {
                        if (ch.getBoundingClientRect().top < window.innerHeight * 0.48) activeIdx = idx;
                    });
                    chapters.forEach((ch, idx) => ch.classList.toggle('is-active', idx === activeIdx));
                    const active = chapters[activeIdx];
                    if (active && activeIdx !== lastStageIdx) {
                        lastStageIdx = activeIdx;
                        if (sKicker) sKicker.textContent = active.dataset.stageKicker || '';
                        if (sNum) sNum.textContent = active.dataset.stageNum || '02';
                        if (sTitle) sTitle.textContent = active.dataset.stageTitle || '';
                        if (sDesc) sDesc.textContent = active.dataset.stageDesc || '';
                        if (sBar) sBar.style.width = Math.round(((activeIdx + 1) / chapters.length) * 100) + '%';
                        if (sMedia && active.dataset.stageImg) {
                            sMedia.classList.add('is-swapping');
                            setTimeout(() => {
                                sMedia.style.backgroundImage = `url('${active.dataset.stageImg}')`;
                                sMedia.classList.remove('is-swapping');
                            }, 140);
                        }
                    }
                }

                if (railSections.length && railDots.length) {
                    let currentId = railSections[0].dataset.railSection;
                    railSections.forEach((sec) => {
                        if (sec.getBoundingClientRect().top < window.innerHeight * 0.45) {
                            currentId = sec.dataset.railSection;
                        }
                    });
                    railDots.forEach((dot) => dot.classList.toggle('active', dot.dataset.railTarget === currentId));
                }
            };

            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>
</body>
</html>
