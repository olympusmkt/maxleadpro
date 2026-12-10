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
    <title>{{ $brand }} · Mouse-Scrub ({{ $pbSector['label'] }})</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --pb-bg: #07070A;
            --pb-bg-alt: #0E0F15;
            --pb-surface: #151722;
            --pb-ink: #F9FAFB;
            --pb-muted: #9CA3AF;
            --pb-border: rgba(255, 255, 255, 0.10);
            --pb-accent: {{ $pbSector['accent'] }};
            --pb-accent-2: {{ $pbSector['secondary'] }};
            --pb-font-head: {!! $isSerif ? "'Cormorant Garamond', Georgia, serif" : "'Plus Jakarta Sans', 'Inter', sans-serif" !!};
            --pb-font-body: 'Inter', system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        body.skill-model { margin: 0; font-family: var(--pb-font-body); background: var(--pb-bg); color: var(--pb-ink); overflow-x: hidden; }
        .scrub-fixed { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
        .scrub-fixed img, .scrub-fixed video { width: 108%; height: 108%; object-fit: cover; filter: brightness(0.42) saturate(1.1); transition: transform .18s ease-out; transform: translate3d(0,0,0) scale(1.04); }
        .scrub-fixed::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(7,7,10,0.45), rgba(7,7,10,0.82)); }
        .scrub-layer { position: relative; z-index: 2; }
        .scrub-hero { min-height: 94vh; display: flex; flex-direction: column; justify-content: space-between; padding: 1.5rem 0 3.2rem; }
        .scrub-top { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .scrub-brand { font-family: var(--pb-font-head); font-size: 1.2rem; font-weight: 700; color: #fff; text-decoration: none; }
        .scrub-links { display: flex; gap: 1.2rem; }
        .scrub-links a { font-size: 0.8rem; color: rgba(255,255,255,0.75); text-decoration: none; font-weight: 600; }
        .scrub-center { max-width: 820px; padding: 4rem 0 2rem; }
        .scrub-hud { display: inline-flex; align-items: center; gap: 0.7rem; font-size: 0.68rem; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase; padding: 0.42rem 0.9rem; border-radius: 999px; background: rgba(0,0,0,0.55); border: 1px solid rgba(255,255,255,0.18); color: #fff; margin-bottom: 1.2rem; }
        .scrub-hero h1 { font-family: var(--pb-font-head); font-size: clamp(2.4rem, 5.2vw, 4.3rem); line-height: 1.03; margin: 0 0 1rem; }
        .scrub-hero p { font-size: 1.06rem; line-height: 1.65; color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 0 1.6rem; }
        .scrub-timeline { display: flex; align-items: center; gap: 1rem; font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.7); }
        .scrub-track { flex: 1; height: 4px; background: rgba(255,255,255,0.16); border-radius: 999px; overflow: hidden; }
        .scrub-fill { height: 100%; width: 32%; background: var(--pb-accent); transition: width .12s linear; }
        .scrub-opaque { position: relative; z-index: 3; background: var(--pb-bg); box-shadow: 0 -24px 60px rgba(0,0,0,0.65); }
        @media (max-width: 900px) { .scrub-links { display: none; } }
    </style>
    @include('gerador-template.partials.playbook-styles')
</head>
<body class="skill-model skill-playbook-scrub" data-sector="{{ $pbSector['slug'] }}">
    <div class="scrub-fixed">
        @if($heroVideo)
            <video id="pbScrubVideo" src="{{ $heroVideo }}" poster="{{ $heroImg }}" muted playsinline preload="metadata"></video>
        @elseif($heroImg)
            <img id="pbScrubImg" src="{{ $heroImg }}" alt="{{ $brand }}">
        @endif
    </div>

    <div class="scrub-layer">
        <!-- AI-SECTION:hero:start -->
        <section id="inicio" class="scrub-hero">
            <div class="pb-wrap scrub-top">
                <a href="#inicio" class="scrub-brand">{{ $brand }}</a>
                <nav class="scrub-links">
                    @foreach($playbook['nav_links'] as $link)
                        <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                    @endforeach
                </nav>
                <a href="{{ $waLink }}" class="pb-btn pb-btn-primary" style="padding:0.56rem 1.05rem; font-size:0.78rem;">{{ $pbSector['cta_principal'] }}</a>
            </div>

            <div class="pb-wrap scrub-center">
                <div class="scrub-hud">MOUSE-SCRUB TIMELINE · {{ $pbSector['label'] }} @if($councilBadge) · {{ $councilBadge }} @endif</div>
                <h1>{{ $heroTitle }}</h1>
                <p>{{ $heroSub }}</p>
                <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                    <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                    <a href="#servicos" class="pb-btn pb-btn-ghost" style="color:#fff; border-color:rgba(255,255,255,0.28);">{{ $pbSector['cta_secundario'] }}</a>
                </div>
            </div>

            <div class="pb-wrap scrub-timeline">
                <span>Mova o cursor</span>
                <div class="scrub-track"><div class="scrub-fill" id="pbScrubFill"></div></div>
                <span id="pbScrubPct">32%</span>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        <main class="scrub-opaque">
            @include('gerador-template.partials.playbook-sections', ['playbook' => $playbook, 'c' => $c, 'waLink' => $waLink, 'pbTheme' => 'dark'])
            <footer style="padding:2.4rem 0; border-top:1px solid var(--pb-border); background:#050508; color:var(--pb-muted); font-size:0.82rem;">
                <div class="pb-wrap" style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <span><strong style="color:#fff;">{{ $brand }}</strong> · {{ $c['ENDERECO'] ?? '' }}</span>
                    <span>{{ $councilBadge }} · {{ $pbSector['cuidados'] ?? '' }}</span>
                </div>
            </footer>
        </main>
    </div>

    <script>
        (function () {
            const vid = document.getElementById('pbScrubVideo');
            const img = document.getElementById('pbScrubImg');
            const fill = document.getElementById('pbScrubFill');
            const pct = document.getElementById('pbScrubPct');
            window.addEventListener('pointermove', (e) => {
                const ratio = Math.min(1, Math.max(0, e.clientX / Math.max(window.innerWidth, 1)));
                if (fill) fill.style.width = Math.round(ratio * 100) + '%';
                if (pct) pct.textContent = Math.round(ratio * 100) + '%';
                if (vid && vid.duration && Number.isFinite(vid.duration)) {
                    vid.currentTime = ratio * vid.duration;
                } else if (img) {
                    const shift = (ratio - 0.5) * -28;
                    img.style.transform = `translate3d(${shift}px, 0, 0) scale(1.06)`;
                }
            }, { passive: true });
        })();
    </script>
</body>
</html>
