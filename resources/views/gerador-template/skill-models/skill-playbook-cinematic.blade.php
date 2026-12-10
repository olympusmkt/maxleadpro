@php
    $c = is_array($copyData ?? null) ? $copyData : (is_array($copy ?? null) ? $copy : []);
    $playbook = app(\App\Services\Ai\PlaybookSectionBuilder::class)->build($c, $forcedSector ?? null);
    $pbSector = $playbook['sector'];
    $pbTheme = 'dark';
    $brand = $c['NOME_EMPRESA'] ?? 'Sua Marca';
    $heroTitle = $c['HERO_TITULO'] ?? $brand;
    $heroSub = $c['HERO_SUBTITULO'] ?? ($pbSector['objetivo'] ?? '');
    $heroImg = $c['MEDIA_HERO_POSTER'] ?? ($c['HERO_IMAGE'] ?? null);
    $heroVideo = $c['MEDIA_HERO_VIDEO_URL'] ?? ($c['VIDEO_HERO_URL'] ?? null);
    $phone = $c['TELEFONE'] ?? '(11) 99999-0000';
    $waDigits = preg_replace('/\D+/', '', $phone);
    $waLink = $waDigits ? 'https://wa.me/55'.$waDigits.'?text='.urlencode('Olá! Gostaria de falar com '.$brand) : '#contato';
    $councilBadge = $c['REGISTRO_CONSELHO'] ?? ($pbSector['council']['label'] ?? '');
    $isSerif = ($pbSector['tipografia'] ?? 'sans') === 'serif';
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} · Cinematográfico ({{ $pbSector['label'] }})</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --pb-bg: #08090D;
            --pb-bg-alt: #0E1017;
            --pb-surface: #141722;
            --pb-ink: #F8FAFC;
            --pb-muted: #9CA3AF;
            --pb-border: rgba(255, 255, 255, 0.10);
            --pb-accent: {{ $pbSector['accent'] }};
            --pb-accent-2: {{ $pbSector['secondary'] }};
            --pb-font-head: {!! $isSerif ? "'Cormorant Garamond', Georgia, serif" : "'Plus Jakarta Sans', 'Inter', sans-serif" !!};
            --pb-font-body: 'Inter', system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model { margin: 0; font-family: var(--pb-font-body); background: var(--pb-bg); color: var(--pb-ink); -webkit-font-smoothing: antialiased; }
        .cine-nav { position: fixed; top: 0; left: 0; right: 0; z-index: 50; background: rgba(8, 9, 13, 0.72); backdrop-filter: blur(14px); border-bottom: 1px solid var(--pb-border); }
        .cine-nav-in { max-width: 1180px; margin: 0 auto; padding: 0.9rem 1.5rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .cine-brand { font-family: var(--pb-font-head); font-size: 1.25rem; font-weight: 700; color: #fff; text-decoration: none; letter-spacing: 0.02em; }
        .cine-links { display: flex; gap: 1.35rem; }
        .cine-links a { font-size: 0.82rem; font-weight: 600; color: rgba(255,255,255,0.75); text-decoration: none; }
        .cine-links a:hover { color: #fff; }
        .cine-hero { position: relative; min-height: 92vh; display: flex; align-items: flex-end; padding: 7rem 0 4.5rem; overflow: hidden; }
        .cine-backdrop { position: absolute; inset: 0; z-index: 0; }
        .cine-backdrop img, .cine-backdrop video { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.45) contrast(1.08); transform: scale(1.03); }
        .cine-backdrop::after { content: ''; position: absolute; inset: 0; background: radial-gradient(75% 65% at 75% 25%, color-mix(in srgb, var(--pb-accent) 26%, transparent), transparent 65%), linear-gradient(to top, var(--pb-bg) 8%, rgba(8,9,13,0.45) 55%, rgba(8,9,13,0.65)); }
        .cine-hero-inner { position: relative; z-index: 2; width: 100%; }
        .cine-filmbar { display: inline-flex; align-items: center; gap: 0.6rem; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.16em; text-transform: uppercase; color: #fff; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.18); padding: 0.4rem 0.9rem; border-radius: 999px; margin-bottom: 1.2rem; }
        .cine-filmbar i { width: 7px; height: 7px; border-radius: 999px; background: var(--pb-accent); display: inline-block; }
        .cine-hero h1 { font-family: var(--pb-font-head); font-size: clamp(2.4rem, 5.4vw, 4.4rem); line-height: 1.03; margin: 0 0 1.1rem; max-width: 860px; }
        .cine-hero p { font-size: 1.08rem; line-height: 1.65; color: rgba(248,250,252,0.78); max-width: 620px; margin: 0 0 1.8rem; }
        .cine-meta-strip { margin-top: 2.8rem; padding-top: 1.2rem; border-top: 1px solid rgba(255,255,255,0.14); display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; font-size: 0.78rem; color: rgba(255,255,255,0.65); }
        .cine-footer { background: #050609; border-top: 1px solid var(--pb-border); padding: 2.8rem 0; font-size: 0.84rem; color: var(--pb-muted); }
        @media (max-width: 900px) { .cine-links { display: none; } }
    </style>
    @include('gerador-template.partials.playbook-styles')
</head>
<body class="skill-model skill-playbook-cinematic" data-sector="{{ $pbSector['slug'] }}">
    <header class="cine-nav">
        <div class="cine-nav-in">
            <a href="#inicio" class="cine-brand">{{ $brand }}</a>
            <nav class="cine-links">
                @foreach($playbook['nav_links'] as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" class="pb-btn pb-btn-primary" style="padding:0.58rem 1.1rem; font-size:0.8rem;">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section id="inicio" class="cine-hero">
        <div class="cine-backdrop">
            @if($heroVideo)
                <video src="{{ $heroVideo }}" poster="{{ $heroImg }}" autoplay muted loop playsinline></video>
            @elseif($heroImg)
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
            @endif
        </div>
        <div class="pb-wrap cine-hero-inner">
            <div class="cine-filmbar"><i></i> PLAYBOOK CINEMATOGRÁFICO · {{ $pbSector['label'] }} @if($councilBadge) · {{ $councilBadge }} @endif</div>
            <h1>{{ $heroTitle }}</h1>
            <p>{{ $heroSub }}</p>
            <div style="display:flex; gap:0.8rem; flex-wrap:wrap;">
                <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                <a href="#servicos" class="pb-btn pb-btn-ghost" style="color:#fff; border-color:rgba(255,255,255,0.28);">{{ $pbSector['cta_secundario'] }}</a>
            </div>
            <div class="cine-meta-strip">
                <span>Direção do setor: {{ $pbSector['label'] }}</span>
                <span>{{ count($playbook['sections']) }} seções estruturadas pelo playbook</span>
                <span>{{ $phone }}</span>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:hero:end -->

    @include('gerador-template.partials.playbook-sections', ['playbook' => $playbook, 'c' => $c, 'waLink' => $waLink, 'pbTheme' => 'dark'])

    <footer class="cine-footer">
        <div class="pb-wrap" style="display:flex; justify-content:space-between; gap:1.5rem; flex-wrap:wrap;">
            <div><strong style="color:#fff;">{{ $brand }}</strong> · {{ $c['ENDERECO'] ?? '' }}</div>
            <div>{{ $councilBadge }} · {{ $pbSector['cuidados'] ?? '' }}</div>
        </div>
    </footer>
</body>
</html>
