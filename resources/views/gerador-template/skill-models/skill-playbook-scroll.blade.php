@php
    $c = is_array($copyData ?? null) ? $copyData : (is_array($copy ?? null) ? $copy : []);
    $playbook = app(\App\Services\Ai\PlaybookSectionBuilder::class)->build($c, $forcedSector ?? null);
    $pbSector = $playbook['sector'];
    $pbTheme = 'light';
    $brand = $c['NOME_EMPRESA'] ?? 'Sua Marca';
    $heroTitle = $c['HERO_TITULO'] ?? $brand;
    $heroSub = $c['HERO_SUBTITULO'] ?? ($pbSector['objetivo'] ?? '');
    $heroImg = $c['HERO_IMAGE'] ?? null;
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
    <title>{{ $brand }} · Scroll Craft ({{ $pbSector['label'] }})</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --pb-bg: #F8F7F4;
            --pb-bg-alt: #EFECE6;
            --pb-surface: #FFFFFF;
            --pb-ink: #12151E;
            --pb-muted: #525B6B;
            --pb-border: rgba(18, 21, 30, 0.10);
            --pb-accent: {{ $pbSector['accent'] }};
            --pb-accent-2: {{ $pbSector['secondary'] }};
            --pb-font-head: {!! $isSerif ? "'Playfair Display', Georgia, serif" : "'Plus Jakarta Sans', 'Inter', sans-serif" !!};
            --pb-font-body: 'Inter', system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model { margin: 0; font-family: var(--pb-font-body); background: var(--pb-bg); color: var(--pb-ink); }
        .sc-rail { position: fixed; top: 0; left: 0; right: 0; height: 3px; background: rgba(18,21,30,0.08); z-index: 60; }
        .sc-rail-bar { height: 100%; width: 0%; background: var(--pb-accent); transition: width .1s linear; }
        .sc-nav { position: sticky; top: 3px; z-index: 50; background: rgba(248,247,244,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--pb-border); }
        .sc-nav-in { max-width: 1180px; margin: 0 auto; padding: 0.85rem 1.5rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .sc-brand { font-family: var(--pb-font-head); font-weight: 700; font-size: 1.15rem; color: var(--pb-ink); text-decoration: none; }
        .sc-links { display: flex; gap: 1.25rem; }
        .sc-links a { font-size: 0.84rem; font-weight: 600; color: var(--pb-muted); text-decoration: none; }
        .sc-hero { padding: clamp(3.5rem, 8vw, 6.2rem) 0; overflow: hidden; }
        .sc-hero-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 3rem; align-items: center; }
        .sc-chapter-pill { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase; color: var(--pb-accent); background: color-mix(in srgb, var(--pb-accent) 12%, transparent); border: 1px solid color-mix(in srgb, var(--pb-accent) 26%, transparent); padding: 0.36rem 0.82rem; border-radius: 999px; margin-bottom: 1.1rem; }
        .sc-hero h1 { font-family: var(--pb-font-head); font-size: clamp(2.25rem, 4.6vw, 3.8rem); line-height: 1.06; margin: 0 0 1.1rem; letter-spacing: -0.025em; }
        .sc-hero p { font-size: 1.05rem; line-height: 1.65; color: var(--pb-muted); margin: 0 0 1.6rem; }
        .sc-stage { position: relative; border-radius: 26px; overflow: hidden; border: 1px solid var(--pb-border); aspect-ratio: 4 / 4.3; background: var(--pb-bg-alt); }
        .sc-stage img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .25s ease-out; }
        .sc-float-card { position: absolute; left: 1.1rem; right: 1.1rem; bottom: 1.1rem; background: rgba(255,255,255,0.92); backdrop-filter: blur(10px); border: 1px solid rgba(18,21,30,0.08); border-radius: 16px; padding: 0.95rem 1.1rem; display: flex; justify-content: space-between; align-items: center; gap: 0.8rem; }
        .sc-float-card strong { font-size: 0.86rem; display: block; color: var(--pb-ink); }
        .sc-float-card span { font-size: 0.74rem; color: var(--pb-muted); }
        @media (max-width: 900px) { .sc-links { display: none; } .sc-hero-grid { grid-template-columns: 1fr; } }
    </style>
    @include('gerador-template.partials.playbook-styles')
</head>
<body class="skill-model skill-playbook-scroll" data-sector="{{ $pbSector['slug'] }}">
    <div class="sc-rail"><div class="sc-rail-bar" id="pbScrollRail"></div></div>

    <header class="sc-nav">
        <div class="sc-nav-in">
            <a href="#inicio" class="sc-brand">{{ $brand }}</a>
            <nav class="sc-links">
                @foreach($playbook['nav_links'] as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" class="pb-btn pb-btn-primary" style="padding:0.58rem 1.12rem; font-size:0.8rem;">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section id="inicio" class="sc-hero">
        <div class="pb-wrap sc-hero-grid">
            <div>
                <span class="sc-chapter-pill">EXPERIÊNCIA EM CAPÍTULOS · {{ $pbSector['label'] }}</span>
                <h1>{{ $heroTitle }}</h1>
                <p>{{ $heroSub }}</p>
                <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                    <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                    <a href="#servicos" class="pb-btn pb-btn-ghost">{{ $pbSector['cta_secundario'] }}</a>
                </div>
            </div>
            <div class="sc-stage">
                @if($heroImg)
                    <img id="pbParallaxImg" src="{{ $heroImg }}" alt="{{ $brand }}">
                @else
                    <div class="pb-shot-fallback">{{ $brand }}</div>
                @endif
                <div class="sc-float-card">
                    <div>
                        <strong>{{ $pbSector['label'] }}</strong>
                        <span>{{ $councilBadge ?: count($playbook['sections']).' capítulos guiados pelo playbook' }}</span>
                    </div>
                    <span class="pb-kicker" style="margin:0;">{{ count($playbook['sections']) }} seções</span>
                </div>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:hero:end -->

    @include('gerador-template.partials.playbook-sections', ['playbook' => $playbook, 'c' => $c, 'waLink' => $waLink, 'pbTheme' => 'light'])

    <footer style="padding:2.5rem 0; background:#12151E; color:#9CA3AF; font-size:0.82rem;">
        <div class="pb-wrap" style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <span><strong style="color:#fff;">{{ $brand }}</strong> · {{ $c['ENDERECO'] ?? '' }}</span>
            <span>{{ $councilBadge }} · {{ $pbSector['cuidados'] ?? '' }}</span>
        </div>
    </footer>

    <script>
        (function () {
            const bar = document.getElementById('pbScrollRail');
            const img = document.getElementById('pbParallaxImg');
            window.addEventListener('scroll', () => {
                const max = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
                const p = Math.min(1, Math.max(0, window.scrollY / max));
                if (bar) bar.style.width = (p * 100) + '%';
                if (img) img.style.transform = `translateY(${Math.min(28, window.scrollY * 0.06)}px) scale(1.04)`;
            }, { passive: true });
        })();
    </script>
</body>
</html>
