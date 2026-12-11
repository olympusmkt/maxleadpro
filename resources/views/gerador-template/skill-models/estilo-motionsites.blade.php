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
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — {{ $pbSector['label'] }} · MotionSites 3D Bento</title>
    <meta name="description" content="{{ $ctx['hero_subtitle'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --mt-bg: #050711;
            --mt-panel: rgba(255, 255, 255, 0.038);
            --mt-panel-2: rgba(255, 255, 255, 0.06);
            --mt-border: rgba(255, 255, 255, 0.11);
            --mt-blue: #3B82F6;
            --mt-cyan: #22D3EE;
            --mt-accent: {{ $pbSector['accent'] ?: '#3B82F6' }};
            --mt-ink: #F8FAFC;
            --mt-muted: #94A3B8;
            --pb-accent: var(--mt-blue);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background-color: var(--mt-bg);
            color: var(--mt-ink);
            font-family: 'Space Grotesk', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
            background-image:
                radial-gradient(760px 440px at 14% 6%, rgba(59, 130, 246, 0.20), transparent 65%),
                radial-gradient(660px 420px at 88% 20%, rgba(34, 211, 238, 0.13), transparent 65%),
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 48px 48px, 48px 48px;
        }
        img { max-width: 100%; display: block; }
        .mt-wrap { max-width: 1180px; margin: 0 auto; padding: 0 clamp(1.2rem, 3vw, 2rem); }
        .mt-mono { font-family: 'JetBrains Mono', monospace; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; }

        /* Navbar */
        .mt-nav {
            position: sticky; top: 0; z-index: 45;
            background: rgba(5, 7, 17, 0.78); backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--mt-border);
        }
        .mt-nav-in { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 0.9rem 0; }
        .mt-brand { display: flex; align-items: center; gap: 0.75rem; color: #fff; text-decoration: none; font-weight: 700; font-size: 1rem; }
        .mt-pill-mono {
            font-family: 'JetBrains Mono', monospace; font-size: 0.68rem;
            color: var(--mt-cyan); background: rgba(34, 211, 238, 0.10);
            border: 1px solid rgba(34, 211, 238, 0.25);
            padding: 0.24rem 0.6rem; border-radius: 8px;
        }
        .mt-links { display: flex; gap: 1.5rem; align-items: center; }
        .mt-links a { font-size: 0.82rem; font-weight: 500; color: var(--mt-muted); text-decoration: none; transition: color .2s ease; }
        .mt-links a:hover { color: #fff; }
        .mt-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.8rem 1.45rem; border-radius: 12px;
            background: linear-gradient(135deg, var(--mt-blue), #2563EB); color: #fff;
            text-decoration: none; font-weight: 700; font-size: 0.83rem; border: 1px solid rgba(59,130,246,0.5);
            box-shadow: 0 0 28px rgba(59, 130, 246, 0.32); cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .mt-btn:hover { transform: translateY(-1px); box-shadow: 0 0 36px rgba(34, 211, 238, 0.42); }
        .mt-btn-ghost { background: var(--mt-panel); border-color: var(--mt-border); box-shadow: none; }
        .mt-btn-ghost:hover { border-color: var(--mt-cyan); box-shadow: none; }

        /* 3D Tilt Glass Card + Specular Glare */
        .mt-card3d {
            background: var(--mt-panel); border: 1px solid var(--mt-border);
            border-radius: 24px; padding: clamp(1.6rem, 3vw, 2.3rem);
            backdrop-filter: blur(14px);
            position: relative; overflow: hidden;
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform .16s ease-out, border-color .25s ease, box-shadow .25s ease;
        }
        .mt-card3d::after {
            content: '';
            position: absolute; inset: 0; pointer-events: none;
            background: radial-gradient(320px 320px at var(--gx, 50%) var(--gy, 50%), rgba(34, 211, 238, 0.16), transparent 65%);
            opacity: 0;
            transition: opacity .22s ease;
        }
        .mt-card3d:hover {
            border-color: rgba(59, 130, 246, 0.62);
            box-shadow: 0 24px 60px -28px rgba(34, 211, 238, 0.26);
        }
        .mt-card3d:hover::after { opacity: 1; }
        .mt-card3d > * { position: relative; z-index: 1; }
        .mt-reveal {
            opacity: 0;
            transform: perspective(1000px) translateY(28px) rotateX(4deg);
            transition: opacity 0.68s cubic-bezier(0.22, 1, 0.36, 1), transform 0.68s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .mt-reveal.is-in {
            opacity: 1;
            transform: perspective(1000px) translateY(0) rotateX(0deg);
        }

        /* Kinetic Marquee Ticker */
        .mt-ticker {
            overflow: hidden;
            border-top: 1px solid var(--mt-border);
            border-bottom: 1px solid var(--mt-border);
            background: rgba(255, 255, 255, 0.02);
            padding: 0.75rem 0;
            margin: 0.5rem 0 1.2rem;
        }
        .mt-ticker-track {
            display: flex; gap: 2.2rem; width: max-content;
            animation: mtMarquee 26s linear infinite;
            font-size: 0.72rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase;
            color: rgba(148, 163, 184, 0.85);
        }
        .mt-ticker-track span { display: inline-flex; align-items: center; gap: 0.6rem; white-space: nowrap; }
        .mt-ticker-track strong { color: var(--mt-cyan); }
        @keyframes mtMarquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
        @media (prefers-reduced-motion: reduce) {
            .mt-ticker-track { animation: none; }
        }

        /* 1. Hero Bento 3D */
        .mt-hero { padding: clamp(2.8rem, 5vw, 4.5rem) 0 2.5rem; }
        .mt-bento-top { display: grid; grid-template-columns: 1.32fr 0.68fr; gap: 1.25rem; }
        .mt-hero h1 {
            font-size: clamp(2.3rem, 4.8vw, 4rem); line-height: 1.03;
            letter-spacing: -0.03em; margin: 1rem 0 1.15rem; font-weight: 700;
        }
        .mt-grad {
            background: linear-gradient(90deg, #FFFFFF 10%, #93C5FD 60%, #22D3EE 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .mt-hero-sub { color: var(--mt-muted); font-size: 1.02rem; line-height: 1.68; max-width: 560px; margin: 0 0 1.8rem; }
        .mt-hero-actions { display: flex; gap: 0.8rem; flex-wrap: wrap; margin-bottom: 1.8rem; }
        .mt-kpi-row {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.9rem;
            padding-top: 1.25rem; border-top: 1px solid var(--mt-border);
        }
        .mt-kpi-row strong { display: block; font-size: 1.25rem; color: #fff; }
        .mt-kpi-row span { font-size: 0.74rem; color: var(--mt-muted); }
        .mt-side-stack { display: flex; flex-direction: column; gap: 1.25rem; }
        .mt-photo-tile {
            border-radius: 24px; overflow: hidden; border: 1px solid var(--mt-border);
            flex: 1; min-height: 240px; position: relative; background: #0B1022;
        }
        .mt-photo-tile img { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.78) contrast(1.06); }
        .mt-telemetry {
            background: rgba(59, 130, 246, 0.10); border: 1px solid rgba(59, 130, 246, 0.30);
            border-radius: 22px; padding: 1.45rem;
        }

        /* Sections */
        .mt-sec { padding: clamp(3.4rem, 6vw, 5rem) 0; }
        .mt-sec-head { max-width: 760px; margin-bottom: 2rem; }
        .mt-sec-head h2 { font-size: clamp(1.85rem, 3.4vw, 2.85rem); line-height: 1.08; letter-spacing: -0.025em; margin: 0.5rem 0 0.7rem; }
        .mt-sec-head p { margin: 0; color: var(--mt-muted); font-size: 0.96rem; line-height: 1.7; }

        .mt-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        .mt-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; }

        /* 3. Contrast Diff */
        .mt-diff-bad { border-color: rgba(244, 63, 94, 0.28); background: rgba(244, 63, 94, 0.05); }
        .mt-diff-good { border-color: rgba(34, 211, 238, 0.35); background: rgba(34, 211, 238, 0.06); }
        .mt-list { list-style: none; margin: 1.1rem 0 0; padding: 0; display: grid; gap: 0.75rem; font-size: 0.91rem; line-height: 1.6; color: #CBD5E1; }
        .mt-list li { display: grid; grid-template-columns: 20px 1fr; gap: 0.6rem; }
        .mt-bridge {
            margin-top: 1.25rem; padding: 1.25rem 1.6rem; border-radius: 18px;
            background: rgba(59, 130, 246, 0.12); border: 1px solid rgba(59, 130, 246, 0.32);
            display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;
        }
        .mt-bridge a { color: var(--mt-cyan); font-weight: 700; text-decoration: none; font-size: 0.84rem; }

        /* 4. Interactive Tabs for Solução */
        .mt-tabs { display: flex; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 1.4rem; }
        .mt-tab {
            padding: 0.68rem 1.2rem; border-radius: 12px;
            border: 1px solid var(--mt-border); background: var(--mt-panel);
            color: var(--mt-muted); font: inherit; font-size: 0.84rem; font-weight: 600;
            cursor: pointer; transition: all .2s ease;
        }
        .mt-tab.active, .mt-tab:hover { background: var(--mt-blue); border-color: var(--mt-blue); color: #fff; }
        .mt-tab-panel {
            display: none; grid-template-columns: 1.15fr 0.85fr; gap: 1.5rem;
            background: var(--mt-panel); border: 1px solid var(--mt-border);
            border-radius: 26px; padding: clamp(1.6rem, 3vw, 2.4rem); align-items: center;
            backdrop-filter: blur(16px);
        }
        .mt-tab-panel.active { display: grid; }
        .mt-tab-panel h3 { font-size: clamp(1.5rem, 2.6vw, 2rem); margin: 0.45rem 0 0.7rem; }

        /* Sector Extras */
        .mt-media-card {
            background: var(--mt-panel); border: 1px solid var(--mt-border);
            border-radius: 22px; overflow: hidden;
        }
        .mt-media-card img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; }
        .mt-media-body { padding: 1.4rem; }
        .mt-media-body h3 { margin: 0.4rem 0 0.4rem; font-size: 1.14rem; }
        .mt-media-body p { margin: 0; font-size: 0.88rem; color: var(--mt-muted); line-height: 1.6; }

        /* 5. Autoridade */
        .mt-split { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: clamp(1.8rem, 4.5vw, 3.5rem); align-items: center; }
        .mt-diff-mini { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.85rem; margin: 1.4rem 0; }
        .mt-diff-mini div { padding: 0.95rem 1.05rem; border-radius: 14px; background: var(--mt-panel-2); border: 1px solid var(--mt-border); }
        .mt-diff-mini strong { display: block; font-size: 0.86rem; color: #fff; margin-bottom: 0.2rem; }
        .mt-diff-mini span { font-size: 0.8rem; color: var(--mt-muted); line-height: 1.5; }
        .mt-compliance {
            padding: 1rem 1.25rem; border-radius: 14px;
            background: rgba(34, 211, 238, 0.08); border: 1px solid rgba(34, 211, 238, 0.25);
            font-size: 0.81rem; color: #CBD5E1; line-height: 1.6;
        }

        /* 7. FAQ */
        .mt-faq-grid { display: grid; gap: 0.85rem; }
        .mt-faq-item {
            background: var(--mt-panel); border: 1px solid var(--mt-border);
            border-radius: 16px; padding: 1.2rem 1.45rem;
        }
        .mt-faq-item summary {
            font-weight: 600; font-size: 0.98rem; cursor: pointer; list-style: none;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .mt-faq-item summary::-webkit-details-marker { display: none; }
        .mt-faq-item summary::after { content: '+'; color: var(--mt-cyan); font-size: 1.2rem; }
        .mt-faq-item[open] summary::after { content: '−'; }
        .mt-faq-item p { margin: 0.75rem 0 0; font-size: 0.9rem; color: var(--mt-muted); line-height: 1.68; }

        /* 8. CTA / Briefing */
        .mt-cta-box {
            border-radius: 28px; padding: clamp(2.2rem, 5vw, 3.8rem);
            background: linear-gradient(135deg, rgba(59,130,246,0.22), rgba(34,211,238,0.10) 55%, rgba(255,255,255,0.03));
            border: 1px solid rgba(59,130,246,0.38);
            display: flex; justify-content: space-between; align-items: center; gap: 2rem; flex-wrap: wrap;
        }
        .mt-form { display: grid; gap: 0.85rem; }
        .mt-form input {
            width: 100%; padding: 0.88rem 1rem; border-radius: 12px;
            background: rgba(5, 7, 17, 0.75); border: 1px solid var(--mt-border);
            color: #fff; font-family: inherit; font-size: 0.9rem;
        }

        /* 9. Footer */
        .mt-footer { border-top: 1px solid var(--mt-border); padding: 3rem 0 2.4rem; margin-top: 2rem; color: var(--mt-muted); font-size: 0.83rem; }
        .mt-footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 2rem; }
        .mt-footer strong { color: #fff; display: block; margin-bottom: 0.4rem; font-size: 0.96rem; }
        .mt-footer-legal {
            margin-top: 1.8rem; padding-top: 1.2rem; border-top: 1px solid var(--mt-border);
            font-size: 0.74rem; color: #94A3B8; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        }

        @media (prefers-reduced-motion: reduce) {
            .mt-card3d { transform: none !important; transition: none !important; }
        }
        @media (max-width: 960px) {
            .mt-links { display: none; }
            .mt-bento-top, .mt-grid-3, .mt-grid-2, .mt-tab-panel, .mt-split, .mt-diff-mini, .mt-kpi-row, .mt-footer-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .mt-pill-mono { display: none; }
            .mt-nav-in { gap: 0.6rem; padding: 0.75rem 0; }
            .mt-nav .mt-btn { padding: 0.55rem 0.9rem; font-size: 0.74rem; }
        }
    </style>
</head>
<body class="skill-model estilo-motionsites" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-motionsites">
    <a href="#conteudo-principal" class="pb-skip-link">Pular para o conteúdo</a>

    <!-- AI-SECTION:navbar:start -->
    <header class="mt-nav">
        <div class="mt-wrap mt-nav-in">
            <a href="#inicio" class="mt-brand">
                <span>{{ $brand }}</span>
                @if($councilBadge)<span class="mt-pill-mono">{{ $councilBadge }}</span>@endif
            </a>
            <nav class="mt-links" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_principal'] }} →</a>
        </div>
    </header>
    <!-- AI-SECTION:navbar:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="mt-hero" data-section-type="hero" data-section-order="1">
            <div class="mt-wrap mt-bento-top">
                <div class="mt-card3d" data-tilt>
                    <span class="mt-mono" style="color:var(--mt-cyan);">ESTILO MOTIONSITES 3D BENTO · {{ mb_strtoupper($pbSector['label'], 'UTF-8') }}</span>
                    <h1><span class="mt-grad">{{ $ctx['hero_title'] }}</span></h1>
                    <p class="mt-hero-sub">{{ $ctx['hero_subtitle'] }}</p>
                    <div class="mt-hero-actions">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_principal'] }}</a>
                        <a href="#servicos" class="mt-btn mt-btn-ghost">{{ $pbSector['cta_secundario'] }}</a>
                    </div>
                    <div class="mt-kpi-row">
                        @foreach($ctx['proof_highlights'] as $hl)
                            <div>
                                <strong>{{ $hl['value'] }}</strong>
                                <span>{{ $hl['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-side-stack">
                    <div class="mt-photo-tile">
                        @if($heroImg)
                            <img src="{{ $heroImg }}" alt="{{ $brand }}">
                        @endif
                    </div>
                    <div class="mt-telemetry mt-card3d" data-tilt>
                        <div class="mt-mono" style="color:var(--mt-cyan); margin-bottom:0.35rem;">COMPLIANCE · {{ $pbSector['council']['sigla'] ?: 'VERIFICADO' }}</div>
                        <strong style="font-size:1.1rem; display:block; margin-bottom:0.25rem;">{{ $councilBadge ?: $pbSector['label'] }}</strong>
                        <span style="font-size:0.82rem; color:var(--mt-muted); line-height:1.5; display:block;">{{ $address }}</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        <div class="mt-ticker" aria-hidden="true">
            <div class="mt-ticker-track">
                @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                    <span><strong>✦</strong> {{ $brand }}</span>
                    <span><strong>✦</strong> {{ $pbSector['label'] }}</span>
                    @if($councilBadge)<span><strong>✦</strong> {{ $councilBadge }}</span>@endif
                    @foreach($ctx['proof_highlights'] as $hl)
                        <span><strong>{{ $hl['value'] }}</strong> {{ $hl['label'] }}</span>
                    @endforeach
                @endfor
            </div>
        </div>

        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            @php $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT); @endphp

            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'dor')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="dor" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · DIAGNÓSTICO DE CENÁRIO (DOR)</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $idx => $pain)
                                <article class="mt-card3d" data-tilt>
                                    <span class="mt-mono" style="color:var(--mt-cyan);">SIGNAL_0{{ $idx + 1 }}</span>
                                    <h3 style="margin:0.65rem 0 0.55rem; font-size:1.22rem;">{{ $pain['titulo'] ?? ($pain['title'] ?? '') }}</h3>
                                    <p style="margin:0; color:var(--mt-muted); font-size:0.9rem; line-height:1.68;">{{ $pain['texto'] ?? ($pain['text'] ?? '') }}</p>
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
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · COMPARATIVO DE RISCO</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-2">
                            <div class="mt-card3d mt-diff-bad" data-tilt>
                                <span class="mt-mono" style="color:#FDA4AF;">SEM ACOMPANHAMENTO ESPECIALIZADO</span>
                                <ul class="mt-list">
                                    @foreach($sem as $row)
                                        <li><span style="color:#FDA4AF;">✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mt-card3d mt-diff-good" data-tilt>
                                <span class="mt-mono" style="color:var(--mt-cyan);">COM MÉTODO PROFISSIONAL · {{ mb_strtoupper($brand, 'UTF-8') }}</span>
                                <ul class="mt-list">
                                    @foreach($com as $row)
                                        <li><span style="color:var(--mt-cyan);">✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="mt-bridge">
                                <span style="font-size:0.93rem;">{{ $inf['ponte_solucao'] }}</span>
                                <a href="#servicos">Inspecionar soluções ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · SELETOR INTERATIVO DE SOLUÇÕES</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-tabs" role="tablist">
                            @foreach($sec['items'] as $idx => $item)
                                <button type="button" class="mt-tab {{ $idx === 0 ? 'active' : '' }}" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}" onclick="openMtTab({{ $idx }}, this)">
                                    0{{ $idx + 1 }} · {{ $item['title'] }}
                                </button>
                            @endforeach
                        </div>
                        @foreach($sec['items'] as $idx => $item)
                            <div class="mt-tab-panel {{ $idx === 0 ? 'active' : '' }}" data-mt-panel="{{ $idx }}">
                                <div>
                                    <span class="mt-mono" style="color:var(--mt-blue);">SOLUÇÃO 0{{ $idx + 1 }} · {{ mb_strtoupper($pbSector['label'], 'UTF-8') }}</span>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p style="color:var(--mt-muted); line-height:1.72; margin:0 0 1.4rem;">{{ $item['text'] }}</p>
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_principal'] }} →</a>
                                </div>
                                <div class="mt-card3d" data-tilt style="background:rgba(59,130,246,0.09);">
                                    <span class="mt-mono" style="color:var(--mt-cyan);">ATENDIMENTO {{ $pbSector['council']['sigla'] ?: 'DIRETO' }}</span>
                                    <h4 style="font-size:1.25rem; margin:0.55rem 0 0.5rem;">Escopo claro desde o primeiro contato</h4>
                                    <p style="color:var(--mt-muted); font-size:0.88rem; line-height:1.65; margin:0;">Condução personalizada por {{ $brand }} com comunicação transparente em cada etapa.</p>
                                </div>
                            </div>
                        @endforeach

                        @if(!empty($sec['extra']['processo']))
                            <div class="mt-grid-3" style="margin-top:1.5rem;">
                                @foreach(array_slice($sec['extra']['processo'], 0, 3) as $idx => $step)
                                    <div class="mt-card3d" data-tilt>
                                        <span class="mt-mono" style="color:var(--mt-cyan);">STEP_0{{ $idx + 1 }}</span>
                                        <h4 style="margin:0.55rem 0 0.45rem; font-size:1.12rem;">{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h4>
                                        <p style="margin:0; color:var(--mt-muted); font-size:0.88rem; line-height:1.65;">{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'property_showcase')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · VITRINE DE IMÓVEIS</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $item)
                                <article class="mt-media-card" data-tilt>
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <div class="mt-media-body">
                                        <span class="mt-mono" style="color:var(--mt-cyan);">{{ $item['tag'] ?? 'Selecionado' }}</span>
                                        <h3>{{ $item['title'] }}</h3>
                                        <p>{{ $item['meta'] }}</p>
                                        <div style="margin-top:0.85rem;">
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="color:var(--mt-cyan); font-weight:700; font-size:0.82rem; text-decoration:none;">Solicitar ficha →</a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="mt-cta-box" style="margin-top:1.5rem;">
                                <div>
                                    <span class="mt-mono" style="color:var(--mt-cyan);">Captação de Proprietários</span>
                                    <h3 style="font-size:1.65rem; margin:0.35rem 0 0.4rem;">Quer vender ou alugar seu imóvel com destaque?</h3>
                                    <p style="margin:0; color:var(--mt-muted); max-width:560px;">Avaliação técnica de mercado, fotos profissionais e assessoria documental completa.</p>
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
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · PORTFÓLIO SELECIONADO</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $item)
                                <article class="mt-media-card" data-tilt>
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <div class="mt-media-body">
                                        <span class="mt-mono" style="color:var(--mt-cyan);">{{ $item['meta'] }}</span>
                                        <h3>{{ $item['title'] }}</h3>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'insurances_convenios')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · CONVÊNIOS & ESTRUTURA</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $idx => $item)
                                <article class="mt-card3d" data-tilt>
                                    <span class="mt-mono" style="color:var(--mt-cyan);">MOD_0{{ $idx + 1 }}</span>
                                    <h3 style="margin:0.6rem 0 0.45rem; font-size:1.18rem;">{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p style="margin:0; color:var(--mt-muted); font-size:0.89rem; line-height:1.65;">{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap mt-split">
                        <div class="mt-photo-tile" style="min-height:360px;">
                            @if($aboutImg)
                                <img src="{{ $aboutImg }}" alt="{{ $brand }}" loading="lazy">
                            @endif
                        </div>
                        <div>
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · AUTORIDADE & CREDENCIAIS</span>
                            <h2 style="font-size:clamp(1.85rem,3.3vw,2.75rem); margin:0.5rem 0 0.9rem; line-height:1.08;">{{ $ctx['sobre_titulo'] }}</h2>
                            <p style="color:var(--mt-muted); line-height:1.72; margin:0 0 0.85rem;">{{ $ctx['sobre_texto'] }}</p>
                            @if($ctx['sobre_texto_2'])
                                <p style="color:var(--mt-muted); line-height:1.72; margin:0;">{{ $ctx['sobre_texto_2'] }}</p>
                            @endif
                            @if(!empty($sec['extra']['diferenciais']))
                                <div class="mt-diff-mini">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                        <div>
                                            <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                            <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($pbSector['compliance']))
                                <div class="mt-compliance">
                                    <strong style="color:var(--mt-cyan);">Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                    {{ $pbSector['compliance'] }} @if($councilBadge)· {{ $councilBadge }}.@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · ÉTICA, SIGILO E ACOLHIMENTO (CFP)</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $idx => $eth)
                                <article class="mt-card3d" data-tilt>
                                    <span class="mt-mono" style="color:var(--mt-cyan);">CFP_0{{ $idx + 1 }}</span>
                                    <h3 style="margin:0.6rem 0 0.45rem; font-size:1.18rem;">{{ $eth['title'] }}</h3>
                                    <p style="margin:0; color:var(--mt-muted); font-size:0.9rem; line-height:1.68;">{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · PROVA SOCIAL VERIFICADA</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-grid-3">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="mt-card3d" data-tilt style="margin:0; display:flex; flex-direction:column; justify-content:space-between; gap:1rem;">
                                    <div>
                                        <div style="color:var(--mt-cyan); margin-bottom:0.65rem;">★★★★★</div>
                                        <p style="margin:0; color:#E2E8F0; line-height:1.68; font-size:0.94rem;">“{{ $quote['text'] }}”</p>
                                    </div>
                                    <footer class="mt-mono" style="color:var(--mt-muted);">{{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-sec-head">
                            <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · PERGUNTAS FREQUENTES</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p>{{ $sec['description'] }}</p>
                        </div>
                        <div class="mt-faq-grid">
                            @foreach($sec['items'] as $idx => $qa)
                                <details class="mt-faq-item" {{ $idx === 0 ? 'open' : '' }}>
                                    <summary>{{ is_array($qa) ? ($qa[0] ?? '') : '' }}</summary>
                                    <p>{{ is_array($qa) ? ($qa[1] ?? '') : '' }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'briefing_form')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="briefing_form" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-card3d mt-split">
                            <div>
                                <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · Formulário de Briefing</span>
                                <h2 style="font-size:clamp(1.85rem,3.3vw,2.7rem); margin:0.5rem 0 0.75rem;">{{ $sec['title'] }}</h2>
                                <p style="color:var(--mt-muted); line-height:1.7; margin:0 0 1.2rem;">{{ $sec['description'] }}</p>
                                <p style="font-size:0.88rem; margin:0;">{{ $address }}<br><span style="color:var(--mt-muted);">{{ $phone }} · {{ $email }}</span></p>
                            </div>
                            <form class="mt-form" onsubmit="event.preventDefault(); window.open('{{ $waLink }}', '_blank', 'noopener');">
                                <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                                <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                                <input type="text" placeholder="Metragem aproximada e cidade/bairro" aria-label="Metragem e localização">
                                <button type="submit" class="mt-btn" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                            </form>
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-cta-box">
                            <div>
                                <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · LOCALIZAÇÃO & AGENDAMENTO</span>
                                <h2 style="font-size:clamp(1.85rem,3.5vw,2.8rem); margin:0.4rem 0 0.6rem;">{{ $sec['title'] }}</h2>
                                <p style="margin:0; color:#CBD5E1; max-width:560px;">{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                            </div>
                            <div style="display:flex; gap:0.8rem; flex-wrap:wrap;">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_final'] }}</a>
                                <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn mt-btn-ghost">Abrir no Mapa</a>
                            </div>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="mt-sec" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                    <div class="mt-wrap">
                        <div class="mt-cta-box">
                            <div>
                                <span class="mt-mono" style="color:var(--mt-cyan);">{{ $numStr }} · PRÓXIMO PASSO</span>
                                <h2 style="font-size:clamp(1.9rem,3.6vw,2.9rem); margin:0.4rem 0 0.6rem;">{{ $pbSector['cta_final'] }}</h2>
                                <p style="margin:0; color:#CBD5E1; max-width:560px;">{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                            </div>
                            <div style="display:flex; gap:0.8rem; flex-wrap:wrap;">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="mt-btn">{{ $pbSector['cta_principal'] }}</a>
                                <a href="tel:{{ preg_replace('/\D+/', '', $phone) }}" class="mt-btn mt-btn-ghost">{{ $phone }}</a>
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
            <div class="mt-footer-legal">
                <span>{{ $pbSector['compliance'] ?: ($brand.' · Todos os direitos reservados.') }}</span>
                <span>© {{ date('Y') }} {{ $brand }}</span>
            </div>
        </div>
    </footer>
    <!-- AI-SECTION:footer:end -->

    @include('gerador-template.partials.playbook-intrinsic', ['waLink' => $waLink, 'brand' => $brand])

    <script>
        function openMtTab(idx, btn) {
            document.querySelectorAll('.mt-tab').forEach((b) => {
                const isTarget = b === btn;
                b.classList.toggle('active', isTarget);
                b.setAttribute('aria-selected', isTarget ? 'true' : 'false');
            });
            document.querySelectorAll('[data-mt-panel]').forEach((p) => {
                p.classList.toggle('active', Number(p.dataset.mtPanel) === idx);
            });
        }

        (function () {
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) return;

            document.querySelectorAll('[data-tilt]').forEach((card) => {
                card.addEventListener('pointermove', (e) => {
                    const r = card.getBoundingClientRect();
                    const px = (e.clientX - r.left) / Math.max(r.width, 1);
                    const py = (e.clientY - r.top) / Math.max(r.height, 1);
                    const x = px - 0.5;
                    const y = py - 0.5;
                    card.style.setProperty('--gx', (px * 100).toFixed(1) + '%');
                    card.style.setProperty('--gy', (py * 100).toFixed(1) + '%');
                    card.style.transform = `perspective(1050px) rotateX(${(-y * 8.5).toFixed(2)}deg) rotateY(${(x * 8.5).toFixed(2)}deg) translateY(-2px)`;
                });
                card.addEventListener('pointerleave', () => { card.style.transform = ''; });
            });

            if ('IntersectionObserver' in window) {
                const cards = Array.from(document.querySelectorAll('.mt-sec .mt-card3d'));
                const revealCards = () => {
                    const limit = window.innerHeight + 140;
                    cards.forEach((el) => { if (el.getBoundingClientRect().top < limit) el.classList.add('is-in'); });
                };
                cards.forEach((el, idx) => {
                    el.classList.add('mt-reveal');
                    el.style.transitionDelay = ((idx % 3) * 75) + 'ms';
                });
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.01, rootMargin: '100px 0px' });
                cards.forEach((el) => io.observe(el));
                revealCards();
                window.addEventListener('scroll', revealCards, { passive: true });
                setTimeout(() => cards.forEach((el) => el.classList.add('is-in')), 1600);
            }
        })();
    </script>
</body>
</html>
