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

    // Divide o título do hero em até 3 linhas cinéticas para o masked reveal do GSAP
    $words = preg_split('/\s+/', trim($ctx['hero_title'])) ?: [$brand];
    $chunkSize = max(1, (int) ceil(count($words) / 3));
    $heroLines = array_map(fn ($chunk) => implode(' ', $chunk), array_chunk($words, $chunkSize));
    $heroLines = array_slice($heroLines, 0, 3);
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — {{ $pbSector['label'] }} · GSAP ScrollTrigger</title>
    <meta name="description" content="{{ $ctx['hero_subtitle'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --gs-bg: #0B0D0C;
            --gs-surface: #141816;
            --gs-surface-2: #1A201D;
            --gs-sector-raw: {{ $pbSector['accent'] ?: '#D4B475' }};
            --gs-gold: color-mix(in srgb, var(--gs-sector-raw) 30%, #F3DC9B 70%);
            --gs-lime: #D9F99D;
            --gs-ink: #F4F5F0;
            --gs-muted: #9BA39D;
            --gs-line: rgba(255, 255, 255, 0.12);
            --pb-accent: var(--gs-gold);
        }
        .gs-scroll-progress {
            position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 65;
            background: rgba(255, 255, 255, 0.06); pointer-events: none;
        }
        .gs-scroll-progress span {
            display: block; width: 100%; height: 100%;
            background: var(--gs-gold);
            transform: scaleX(0); transform-origin: left center;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0;
            background: var(--gs-bg);
            color: var(--gs-ink);
            font-family: 'Inter', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        img { max-width: 100%; display: block; }
        .gs-wrap { max-width: 1180px; margin: 0 auto; padding: 0 clamp(1.25rem, 3vw, 2.2rem); }

        /* Navbar */
        .gs-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 50;
            background: rgba(11, 13, 12, 0.82); backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--gs-line);
        }
        .gs-nav-in { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 0.95rem 0; }
        .gs-brand { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.04rem; letter-spacing: 0.02em; color: #fff; text-decoration: none; }
        .gs-links { display: flex; gap: 1.5rem; align-items: center; }
        .gs-links a { font-size: 0.78rem; font-weight: 600; color: var(--gs-muted); text-decoration: none; letter-spacing: 0.06em; text-transform: uppercase; transition: color .2s ease; }
        .gs-links a:hover { color: var(--gs-gold); }
        .gs-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.82rem 1.55rem; border-radius: 999px;
            background: var(--gs-gold); color: #0B0D0C; border: 1px solid var(--gs-gold);
            font-weight: 700; font-size: 0.82rem; text-decoration: none; cursor: pointer;
            transition: transform .2s ease, background .2s ease;
        }
        .gs-btn:hover { background: #E3C78C; transform: translateY(-1px); }
        .gs-btn-ghost { background: transparent; color: var(--gs-ink); border-color: var(--gs-line); }
        .gs-btn-ghost:hover { background: rgba(255,255,255,0.08); color: #fff; }

        /* 1. Kinetic Split-Line Hero */
        .gs-hero { min-height: 96vh; display: flex; align-items: center; padding: 6.8rem 0 4rem; position: relative; }
        .gs-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            font-size: 0.7rem; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase;
            color: var(--gs-gold); border: 1px solid rgba(212,180,117,0.35);
            padding: 0.42rem 0.95rem; border-radius: 999px; margin-bottom: 1.4rem;
        }
        .gs-line-mask { overflow: hidden; }
        .gs-hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2.4rem, 5.8vw, 5.2rem); line-height: 0.98;
            letter-spacing: -0.03em; margin: 0; font-weight: 800;
        }
        .gs-hero-row {
            display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 2.5rem;
            align-items: end; margin-top: 2.4rem; padding-top: 2rem; border-top: 1px solid var(--gs-line);
        }
        .gs-hero p { color: var(--gs-muted); font-size: 1.02rem; max-width: 560px; line-height: 1.7; margin: 0 0 1.6rem; }
        .gs-hero-actions { display: flex; gap: 0.8rem; flex-wrap: wrap; }
        .gs-hero-metrics { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 1.6rem; }
        .gs-hero-metrics strong { display: block; font-family: 'Syne', sans-serif; font-size: 1.35rem; color: var(--gs-gold); }
        .gs-hero-metrics span { font-size: 0.74rem; color: var(--gs-muted); }
        .gs-hero-frame {
            border-radius: 24px; overflow: hidden; border: 1px solid var(--gs-line);
            aspect-ratio: 16 / 10; background: var(--gs-surface);
        }
        .gs-hero-frame img { width: 100%; height: 100%; object-fit: cover; filter: contrast(1.06); }

        /* Standard GSAP Sections */
        .gs-sec { padding: clamp(4rem, 7vw, 6rem) 0; border-top: 1px solid var(--gs-line); }
        .gs-kicker { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--gs-gold); display: inline-block; margin-bottom: 0.6rem; }
        .gs-sec h2 { font-family: 'Syne', sans-serif; font-size: clamp(1.9rem, 3.6vw, 3.1rem); line-height: 1.06; margin: 0 0 0.75rem; max-width: 780px; }
        .gs-lead { color: var(--gs-muted); font-size: 0.97rem; line-height: 1.72; max-width: 660px; margin: 0 0 2.4rem; }

        .gs-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.35rem; }
        .gs-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.35rem; }
        .gs-card {
            background: var(--gs-surface); border: 1px solid var(--gs-line);
            border-radius: 22px; padding: 2rem;
        }
        .gs-card-num { font-family: 'Syne', sans-serif; font-size: 1.4rem; color: var(--gs-gold); font-weight: 800; display: block; margin-bottom: 0.75rem; }
        .gs-card h3 { font-family: 'Syne', sans-serif; font-size: 1.28rem; margin: 0 0 0.55rem; line-height: 1.18; }
        .gs-card p { margin: 0; color: var(--gs-muted); font-size: 0.91rem; line-height: 1.68; }

        /* 3. Contrast */
        .gs-bad { border-color: rgba(248, 113, 113, 0.28); }
        .gs-good { border-color: rgba(217, 249, 157, 0.35); background: linear-gradient(160deg, rgba(217,249,157,0.06), var(--gs-surface) 60%); }
        .gs-list { list-style: none; margin: 1rem 0 0; padding: 0; display: grid; gap: 0.75rem; font-size: 0.91rem; line-height: 1.6; color: #E2E6E3; }
        .gs-list li { display: grid; grid-template-columns: 20px 1fr; gap: 0.65rem; }
        .gs-bridge {
            margin-top: 1.4rem; padding: 1.25rem 1.65rem; border-radius: 18px;
            background: var(--gs-surface-2); border: 1px solid rgba(212,180,117,0.32);
            display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;
        }
        .gs-bridge a { color: var(--gs-gold); font-weight: 700; text-decoration: none; font-size: 0.84rem; }

        /* 4. GSAP Pinned Horizontal Track for Solução */
        .gs-h-section { overflow: hidden; background: #101311; border-top: 1px solid var(--gs-line); border-bottom: 1px solid var(--gs-line); }
        .gs-h-head {
            padding: 3.5rem clamp(1.25rem, 3vw, 2.2rem) 1.5rem;
            max-width: 1180px; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: flex-end; gap: 1.5rem; flex-wrap: wrap;
        }
        .gs-h-head h2 { font-family: 'Syne', sans-serif; font-size: clamp(1.9rem, 3.6vw, 3.1rem); margin: 0.3rem 0 0; }
        .gs-h-track { display: flex; gap: 1.4rem; padding: 1.5rem clamp(1.25rem, 3vw, 2.2rem) 4rem; width: max-content; }
        .gs-h-card {
            width: min(440px, 84vw); min-height: 340px;
            background: var(--gs-surface); border: 1px solid var(--gs-line);
            border-radius: 24px; padding: 2.2rem;
            display: flex; flex-direction: column; justify-content: space-between; flex-shrink: 0;
        }
        .gs-h-card small { font-size: 0.7rem; letter-spacing: 0.18em; color: var(--gs-gold); font-weight: 700; text-transform: uppercase; }
        .gs-h-card h3 { font-family: 'Syne', sans-serif; font-size: 1.65rem; margin: 0.75rem 0; line-height: 1.12; }
        .gs-h-card p { color: var(--gs-muted); font-size: 0.93rem; line-height: 1.68; margin: 0; }

        /* 5. SVG Scroll-Drawn Authority & Process Rail */
        .gs-svg-grid { display: grid; grid-template-columns: 60px 1fr; gap: 2rem; margin-top: 2.5rem; }
        .gs-svg-rail { position: relative; display: flex; justify-content: center; }
        .gs-svg-items { display: flex; flex-direction: column; gap: 1.6rem; }
        .gs-about-split { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 2.5rem; align-items: center; margin-bottom: 2.5rem; }
        .gs-about-img { border-radius: 22px; overflow: hidden; border: 1px solid var(--gs-line); aspect-ratio: 4 / 3.4; }
        .gs-about-img img { width: 100%; height: 100%; object-fit: cover; }
        .gs-compliance {
            margin-top: 1.4rem; padding: 1rem 1.25rem; border-radius: 14px;
            border-left: 3px solid var(--gs-gold); background: rgba(212,180,117,0.08);
            font-size: 0.82rem; color: var(--gs-muted); line-height: 1.65;
        }

        /* Media Extras */
        .gs-media-card { background: var(--gs-surface); border: 1px solid var(--gs-line); border-radius: 22px; overflow: hidden; }
        .gs-media-card img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; }
        .gs-media-body { padding: 1.45rem; }
        .gs-media-body h3 { font-family: 'Syne', sans-serif; font-size: 1.2rem; margin: 0.35rem 0 0.4rem; }
        .gs-media-body p { margin: 0; font-size: 0.88rem; color: var(--gs-muted); }

        /* 7. FAQ */
        .gs-faq-list { border-top: 1px solid var(--gs-line); }
        .gs-faq-list details { border-bottom: 1px solid var(--gs-line); padding: 1.25rem 0; }
        .gs-faq-list summary {
            font-family: 'Syne', sans-serif; font-size: 1.18rem; cursor: pointer; list-style: none;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .gs-faq-list summary::-webkit-details-marker { display: none; }
        .gs-faq-list summary::after { content: '+'; color: var(--gs-gold); font-family: 'Inter', sans-serif; }
        .gs-faq-list details[open] summary::after { content: '−'; }
        .gs-faq-list p { margin: 0.8rem 0 0; color: var(--gs-muted); font-size: 0.92rem; line-height: 1.72; max-width: 780px; }

        /* 8. CTA / Briefing */
        .gs-closing {
            padding: clamp(4.5rem, 8vw, 7rem) 0; text-align: center; border-top: 1px solid var(--gs-line);
            background: radial-gradient(60% 70% at 50% 100%, rgba(212,180,117,0.16), transparent 70%);
        }
        .gs-closing h2 { font-family: 'Syne', sans-serif; font-size: clamp(2.1rem, 4.5vw, 3.8rem); margin: 0.5rem auto 1rem; max-width: 760px; }
        .gs-form { display: grid; gap: 0.9rem; padding: 2rem; border-radius: 22px; background: var(--gs-surface); border: 1px solid var(--gs-line); text-align: left; }
        .gs-form input {
            width: 100%; padding: 0.88rem 1rem; border-radius: 12px;
            background: #0B0D0C; border: 1px solid var(--gs-line);
            color: #fff; font-family: inherit; font-size: 0.9rem;
        }

        /* 9. Footer */
        .gs-footer { background: #070908; border-top: 1px solid var(--gs-line); padding: 3rem 0 2.4rem; color: var(--gs-muted); font-size: 0.83rem; }
        .gs-footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 2rem; }
        .gs-footer strong { color: #fff; font-family: 'Syne', sans-serif; display: block; margin-bottom: 0.4rem; font-size: 0.98rem; }
        .gs-footer-legal {
            margin-top: 1.8rem; padding-top: 1.2rem; border-top: 1px solid var(--gs-line);
            font-size: 0.74rem; color: #9BA39E; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        }

        @media (max-width: 900px) {
            .gs-links { display: none; }
            .gs-hero-row, .gs-grid-3, .gs-grid-2, .gs-about-split, .gs-footer-grid { grid-template-columns: 1fr; }
            .gs-h-track { flex-direction: column; width: auto; }
            .gs-h-card { width: 100%; min-height: auto; }
            .gs-svg-grid { grid-template-columns: 1fr; }
            .gs-svg-rail { display: none; }
            .gs-hero-metrics { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .gs-nav-in { gap: 0.6rem; padding: 0.72rem 0; }
            .gs-nav .gs-btn { padding: 0.55rem 0.9rem; font-size: 0.74rem; }
            .gs-badge { border-radius: 12px; line-height: 1.4; }
        }
    </style>
</head>
<body class="skill-model estilo-gsap" data-sector="{{ $pbSector['slug'] }}" data-style="estilo-gsap">
    <a href="#conteudo-principal" class="pb-skip-link">Pular para o conteúdo</a>
    <div class="gs-scroll-progress" aria-hidden="true"><span id="gsScrollBar"></span></div>

    <!-- AI-SECTION:navbar:start -->
    <header class="gs-nav">
        <div class="gs-wrap gs-nav-in">
            <a href="#inicio" class="gs-brand">{{ $brand }}</a>
            <nav class="gs-links" aria-label="Navegação principal">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>
    <!-- AI-SECTION:navbar:end -->

    <main id="conteudo-principal">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="gs-hero" data-section-type="hero" data-section-order="1">
            <div class="gs-wrap" style="width:100%;">
                <div class="gs-badge gs-anim-hero">ESTILO GSAP 3 + SCROLLTRIGGER · {{ mb_strtoupper($pbSector['label'], 'UTF-8') }} @if($councilBadge)· {{ $councilBadge }}@endif</div>
                <h1>
                    @foreach($heroLines as $lIdx => $line)
                        <div class="gs-line-mask"><div class="gs-line" @if($lIdx === 1) style="color:var(--gs-gold);" @endif>{{ $line }}</div></div>
                    @endforeach
                </h1>
                <div class="gs-hero-row gs-anim-hero">
                    <div>
                        <p>{{ $ctx['hero_subtitle'] }}</p>
                        <div class="gs-hero-actions">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn">{{ $pbSector['cta_principal'] }} →</a>
                            <a href="#servicos" class="gs-btn gs-btn-ghost">{{ $pbSector['cta_secundario'] }}</a>
                        </div>
                        <div class="gs-hero-metrics">
                            @foreach($ctx['proof_highlights'] as $hl)
                                <div>
                                    <strong>{{ $hl['value'] }}</strong>
                                    <span>{{ $hl['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="gs-hero-frame">
                        @if($heroImg)
                            <img src="{{ $heroImg }}" alt="{{ $brand }}">
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @foreach($pbSections as $sec)
            @continue($sec['type'] === 'hero')
            @php $numStr = str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT); @endphp

            <!-- AI-SECTION:{{ $sec['id'] }}:start -->
            @if($sec['type'] === 'dor')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="dor" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $numStr }} · O CENÁRIO ATUAL (DOR)</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="gs-lead">{{ $sec['description'] }}</p>
                        <div class="gs-grid-3 gs-stagger-group">
                            @foreach($sec['items'] as $idx => $pain)
                                <article class="gs-card gs-reveal">
                                    <span class="gs-card-num">0{{ $idx + 1 }}</span>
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
                        <span class="gs-kicker">{{ $numStr }} · O CUSTO DE ADIAR</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="gs-lead">{{ $sec['description'] }}</p>
                        <div class="gs-grid-2 gs-stagger-group">
                            <div class="gs-card gs-bad gs-reveal">
                                <span class="gs-kicker" style="color:#FCA5A5;">Sem acompanhamento especializado</span>
                                <ul class="gs-list">
                                    @foreach($sem as $row)
                                        <li><span style="color:#FCA5A5;">✕</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="gs-card gs-good gs-reveal">
                                <span class="gs-kicker" style="color:var(--gs-lime);">Com método profissional · {{ $brand }}</span>
                                <ul class="gs-list">
                                    @foreach($com as $row)
                                        <li><span style="color:var(--gs-lime);">✓</span><span>{{ $row }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @if(!empty($inf['ponte_solucao']))
                            <div class="gs-bridge">
                                <span>{{ $inf['ponte_solucao'] }}</span>
                                <a href="#servicos">Deslizar para a solução ↓</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'services_grid')
                <section id="{{ $sec['id'] }}" class="gs-h-section" data-section-type="services_grid" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-h-head">
                        <div>
                            <span class="gs-kicker">{{ $numStr }} · TRILHA HORIZONTAL PINADA · A SOLUÇÃO</span>
                            <h2>{{ $sec['title'] }}</h2>
                        </div>
                        <span style="font-size:0.82rem; color:var(--gs-muted);">Role verticalmente para percorrer as soluções →</span>
                    </div>
                    <div class="gs-h-track" id="gsHorizontalTrack">
                        @foreach($sec['items'] as $idx => $item)
                            <article class="gs-h-card">
                                <div>
                                    <small>0{{ $idx + 1 }} · {{ $pbSector['label'] }}</small>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['text'] }}</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="color:var(--gs-gold); text-decoration:none; font-weight:700; font-size:0.84rem;">{{ $pbSector['cta_principal'] }} →</a>
                            </article>
                        @endforeach
                        @if(!empty($sec['extra']['processo']))
                            @foreach(array_slice($sec['extra']['processo'], 0, 3) as $pIdx => $step)
                                <article class="gs-h-card" style="background:#191F1B; border-color:rgba(212,180,117,0.28);">
                                    <div>
                                        <small>Etapa 0{{ $pIdx + 1 }} · Método</small>
                                        <h3>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($pIdx + 1)) }}</h3>
                                        <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                                    </div>
                                    <span style="font-size:0.74rem; letter-spacing:0.16em; text-transform:uppercase; color:var(--gs-lime);">Processo estruturado</span>
                                </article>
                            @endforeach
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'property_showcase')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="property_showcase" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $numStr }} · VITRINE DE IMÓVEIS</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="gs-lead">{{ $sec['description'] }}</p>
                        <div class="gs-grid-3 gs-stagger-group">
                            @foreach($sec['items'] as $item)
                                <article class="gs-media-card gs-reveal">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <div class="gs-media-body">
                                        <span class="gs-kicker" style="margin-bottom:0.2rem;">{{ $item['tag'] ?? 'Selecionado' }}</span>
                                        <h3>{{ $item['title'] }}</h3>
                                        <p>{{ $item['meta'] }}</p>
                                        <div style="margin-top:0.8rem;">
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" style="color:var(--gs-gold); font-weight:700; font-size:0.82rem; text-decoration:none;">Solicitar ficha →</a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        @if(!empty($sec['extra']['owner_capture']))
                            <div class="gs-bridge" style="margin-top:1.75rem; padding:1.8rem 2rem;">
                                <div>
                                    <span class="gs-kicker" style="margin-bottom:0.2rem;">Captação de Proprietários</span>
                                    <h3 style="font-family:'Syne',sans-serif; margin:0.25rem 0 0.35rem; font-size:1.5rem;">Quer vender ou alugar seu imóvel com segurança?</h3>
                                    <p style="margin:0; color:var(--gs-muted); font-size:0.9rem;">Avaliação técnica de mercado, fotos profissionais e assessoria documental completa.</p>
                                </div>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn">Avaliar meu imóvel</a>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'portfolio_gallery')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="portfolio_gallery" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $numStr }} · PORTFÓLIO SELECIONADO</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="gs-lead">{{ $sec['description'] }}</p>
                        <div class="gs-grid-3 gs-stagger-group">
                            @foreach($sec['items'] as $item)
                                <article class="gs-media-card gs-reveal">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                    @endif
                                    <div class="gs-media-body">
                                        <span class="gs-kicker" style="margin-bottom:0.2rem;">{{ $item['meta'] }}</span>
                                        <h3>{{ $item['title'] }}</h3>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'insurances_convenios')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="insurances_convenios" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $numStr }} · CONVÊNIOS & ESTRUTURA</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="gs-lead">{{ $sec['description'] }}</p>
                        <div class="gs-grid-3 gs-stagger-group">
                            @foreach($sec['items'] as $idx => $item)
                                <article class="gs-card gs-reveal">
                                    <span class="gs-card-num">0{{ $idx + 1 }}</span>
                                    <h3>{{ $item['title'] ?? ($item['titulo'] ?? '') }}</h3>
                                    <p>{{ $item['text'] ?? ($item['texto'] ?? '') }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'about_credentials')
                <section id="{{ $sec['id'] }}" class="gs-sec gs-svg-section" data-section-type="about_credentials" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <div class="gs-about-split">
                            <div class="gs-about-img">
                                @if($aboutImg)
                                    <img src="{{ $aboutImg }}" alt="{{ $brand }}" loading="lazy">
                                @endif
                            </div>
                            <div>
                                <span class="gs-kicker">{{ $numStr }} · AUTORIDADE & LINHA DE MÉTODO (SVG SCRUB)</span>
                                <h2>{{ $ctx['sobre_titulo'] }}</h2>
                                <p style="color:var(--gs-muted); line-height:1.75; margin:0 0 0.85rem;">{{ $ctx['sobre_texto'] }}</p>
                                @if($ctx['sobre_texto_2'])
                                    <p style="color:var(--gs-muted); line-height:1.75; margin:0;">{{ $ctx['sobre_texto_2'] }}</p>
                                @endif
                                @if(!empty($pbSector['compliance']))
                                    <div class="gs-compliance">
                                        <strong style="color:var(--gs-gold);">Conformidade {{ $pbSector['council']['sigla'] ?: $pbSector['label'] }}:</strong>
                                        {{ $pbSector['compliance'] }} @if($councilBadge)· {{ $councilBadge }}.@endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if(!empty($sec['extra']['diferenciais']))
                            <div class="gs-svg-grid">
                                <div class="gs-svg-rail" aria-hidden="true">
                                    <svg width="4" height="100%" viewBox="0 0 4 420" preserveAspectRatio="none" style="height:100%;">
                                        <line x1="2" y1="0" x2="2" y2="420" stroke="rgba(255,255,255,0.14)" stroke-width="4" />
                                        <line id="gsSvgLine" x1="2" y1="0" x2="2" y2="420" stroke="#D4B475" stroke-width="4" stroke-dasharray="420" stroke-dashoffset="420" />
                                    </svg>
                                </div>
                                <div class="gs-svg-items gs-stagger-group">
                                    @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $dIdx => $diff)
                                        <div class="gs-card gs-reveal">
                                            <span class="gs-kicker">Diferencial 0{{ $dIdx + 1 }}</span>
                                            <h3>{{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</h3>
                                            <p>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

            @elseif($sec['type'] === 'ethics_trust')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="ethics_trust" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $numStr }} · ÉTICA, SIGILO E ACOLHIMENTO (CFP)</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="gs-lead">{{ $sec['description'] }}</p>
                        <div class="gs-grid-3 gs-stagger-group">
                            @foreach($sec['items'] as $idx => $eth)
                                <article class="gs-card gs-reveal">
                                    <span class="gs-card-num">0{{ $idx + 1 }}</span>
                                    <h3>{{ $eth['title'] }}</h3>
                                    <p>{{ $eth['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'testimonials')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="testimonials" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $numStr }} · PROVA SOCIAL</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="gs-lead">{{ $sec['description'] }}</p>
                        <div class="gs-grid-3 gs-stagger-group">
                            @foreach($sec['items'] as $quote)
                                <blockquote class="gs-card gs-reveal" style="margin:0; display:flex; flex-direction:column; justify-content:space-between; gap:1rem;">
                                    <div>
                                        <div style="color:var(--gs-gold); margin-bottom:0.65rem;">★★★★★</div>
                                        <p style="color:#E7EAE8; font-size:0.95rem;">“{{ $quote['text'] }}”</p>
                                    </div>
                                    <footer style="font-size:0.76rem; color:var(--gs-muted); text-transform:uppercase; letter-spacing:0.1em;">{{ $quote['author'] }}</footer>
                                </blockquote>
                            @endforeach
                        </div>
                    </div>
                </section>

            @elseif($sec['type'] === 'faq_accordion')
                <section id="{{ $sec['id'] }}" class="gs-sec" data-section-type="faq_accordion" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $numStr }} · PERGUNTAS FREQUENTES</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="gs-lead">{{ $sec['description'] }}</p>
                        <div class="gs-faq-list">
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
                    <div class="gs-wrap gs-about-split" style="margin-bottom:0;">
                        <div>
                            <span class="gs-kicker">{{ $numStr }} · Formulário de Briefing</span>
                            <h2>{{ $sec['title'] }}</h2>
                            <p class="gs-lead">{{ $sec['description'] }}</p>
                            <p style="font-size:0.9rem;">{{ $address }}<br><span style="color:var(--gs-muted);">{{ $phone }} · {{ $email }}</span></p>
                        </div>
                        <form class="gs-form" onsubmit="event.preventDefault(); window.open('{{ $waLink }}', '_blank', 'noopener');">
                            <input type="text" placeholder="Seu nome completo" aria-label="Seu nome completo" required>
                            <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Interiores, Comercial)" aria-label="Tipo de projeto" required>
                            <input type="text" placeholder="Metragem aproximada e cidade/bairro" aria-label="Metragem e localização">
                            <button type="submit" class="gs-btn" style="width:100%;">{{ $pbSector['cta_final'] }}</button>
                        </form>
                    </div>
                </section>

            @elseif($sec['type'] === 'map_location')
                <section id="{{ $sec['id'] }}" class="gs-closing" data-section-type="map_location" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $numStr }} · LOCALIZAÇÃO & AGENDAMENTO</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p style="color:var(--gs-muted); margin:0 auto 2rem; max-width:580px;">{{ $address }} · {{ $phone }}<br>{{ $sec['description'] }}</p>
                        <div style="display:flex; justify-content:center; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn">{{ $pbSector['cta_final'] }}</a>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn gs-btn-ghost">Abrir no Google Maps</a>
                        </div>
                    </div>
                </section>

            @else
                <section id="{{ $sec['id'] }}" class="gs-closing" data-section-type="final_cta" data-section-order="{{ $sec['order'] }}">
                    <div class="gs-wrap">
                        <span class="gs-kicker">{{ $councilBadge ?: mb_strtoupper($pbSector['label'], 'UTF-8') }}</span>
                        <h2>{{ $pbSector['cta_final'] }}</h2>
                        <p style="color:var(--gs-muted); margin:0 auto 2rem; max-width:580px;">{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                        <div style="display:flex; justify-content:center; gap:0.85rem; flex-wrap:wrap;">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="gs-btn">{{ $pbSector['cta_principal'] }}</a>
                            <a href="tel:{{ preg_replace('/\D+/', '', $phone) }}" class="gs-btn gs-btn-ghost">{{ $phone }}</a>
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
            <div class="gs-footer-legal">
                <span>{{ $pbSector['compliance'] ?: ($brand.' · Todos os direitos reservados.') }}</span>
                <span>© {{ date('Y') }} {{ $brand }}</span>
            </div>
        </div>
    </footer>
    <!-- AI-SECTION:footer:end -->

    @include('gerador-template.partials.playbook-intrinsic', ['waLink' => $waLink, 'brand' => $brand])

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script>
        (function () {
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced || typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
            gsap.registerPlugin(ScrollTrigger);

            // 0. Barra de progresso global vinculada ao ScrollTrigger
            const scrollBar = document.getElementById('gsScrollBar');
            if (scrollBar) {
                gsap.to(scrollBar, {
                    scaleX: 1,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: document.body,
                        start: 'top top',
                        end: 'bottom bottom',
                        scrub: 0.2
                    }
                });
            }

            // 1. Kinetic Hero Timeline
            gsap.from('.gs-line', { yPercent: 110, duration: 0.9, stagger: 0.12, ease: 'power4.out' });
            gsap.from('.gs-anim-hero', { opacity: 0, y: 24, duration: 0.8, stagger: 0.14, delay: 0.18, ease: 'power3.out' });
            gsap.from('.gs-hero-frame img', { scale: 1.12, duration: 1.15, ease: 'power3.out' });

            // 2. Desktop Pinned Horizontal Scroll Track (Solução)
            const hWrap = document.querySelector('.gs-h-section');
            const hTrack = document.getElementById('gsHorizontalTrack');
            if (hWrap && hTrack && window.innerWidth > 900) {
                const getDist = () => Math.max(0, hTrack.scrollWidth - window.innerWidth + 48);
                if (getDist() > 40) {
                    gsap.to(hTrack, {
                        x: () => -getDist(),
                        ease: 'none',
                        scrollTrigger: {
                            trigger: hWrap,
                            pin: true,
                            scrub: 0.8,
                            end: () => '+=' + (getDist() + 220),
                            invalidateOnRefresh: true
                        }
                    });
                }
            }

            // 3. SVG Line Draw on Scroll (Autoridade)
            const svgLine = document.getElementById('gsSvgLine');
            const svgSec = document.querySelector('.gs-svg-section');
            if (svgLine && svgSec) {
                gsap.to(svgLine, {
                    strokeDashoffset: 0,
                    ease: 'none',
                    scrollTrigger: { trigger: svgSec, start: 'top 65%', end: 'bottom 70%', scrub: true }
                });
            }

            // 4. Staggered Reveals per Group
            document.querySelectorAll('.gs-stagger-group').forEach((group) => {
                const items = group.querySelectorAll('.gs-reveal');
                if (!items.length) return;
                gsap.from(items, {
                    opacity: 0, y: 34, duration: 0.7, stagger: 0.14, ease: 'power2.out',
                    scrollTrigger: { trigger: group, start: 'top 82%' }
                });
            });

            window.addEventListener('load', () => ScrollTrigger.refresh());
        })();
    </script>
</body>
</html>
