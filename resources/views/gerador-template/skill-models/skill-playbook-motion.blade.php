@php
    $c = is_array($copyData ?? null) ? $copyData : (is_array($copy ?? null) ? $copy : []);
    $playbook = app(\App\Services\Ai\PlaybookSectionBuilder::class)->build($c, $forcedSector ?? null);
    $pbSector = $playbook['sector'];
    $pbTheme = 'dark';
    $brand = $c['NOME_EMPRESA'] ?? 'Sua Marca';
    $heroTitle = $c['HERO_TITULO'] ?? $brand;
    $heroSub = $c['HERO_SUBTITULO'] ?? ($pbSector['objetivo'] ?? '');
    $heroImg = $c['HERO_IMAGE'] ?? null;
    $phone = $c['TELEFONE'] ?? '(11) 99999-0000';
    $waDigits = preg_replace('/\D+/', '', $phone);
    $waLink = $c['WHATSAPP_LINK'] ?? ($waDigits ? 'https://wa.me/55'.$waDigits.'?text='.urlencode('Olá! Gostaria de falar com '.$brand) : '#contato');
    $councilBadge = $c['REGISTRO_PROFISSIONAL'] ?? ($c['REGISTRO_CONSELHO'] ?? ($pbSector['council']['label'] ?? ''));
    $isSerif = ($pbSector['tipografia'] ?? 'sans') === 'serif';
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? $heroSub }}">
    <title>{{ $brand }} · MotionSites ({{ $pbSector['label'] }})</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --pb-bg: #07080F;
            --pb-bg-alt: #0D101C;
            --pb-surface: #131829;
            --pb-ink: #F8FAFC;
            --pb-muted: #94A3B8;
            --pb-border: rgba(255, 255, 255, 0.10);
            --pb-accent: {{ $pbSector['accent'] }};
            --pb-accent-2: {{ $pbSector['secondary'] }};
            --pb-font-head: {!! $isSerif ? "'Playfair Display', Georgia, serif" : "'Space Grotesk', 'Inter', sans-serif" !!};
            --pb-font-body: 'Inter', system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model { margin: 0; font-family: var(--pb-font-body); background: var(--pb-bg); color: var(--pb-ink); -webkit-font-smoothing: antialiased; }
        .ms-nav { position: sticky; top: 0; z-index: 50; background: rgba(7, 8, 15, 0.8); backdrop-filter: blur(16px); border-bottom: 1px solid var(--pb-border); }
        .ms-nav-in { max-width: 1180px; margin: 0 auto; padding: 0.9rem 1.5rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .ms-brand { font-family: var(--pb-font-head); font-size: 1.15rem; font-weight: 700; color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
        .ms-orb { width: 11px; height: 11px; border-radius: 999px; background: var(--pb-accent); box-shadow: 0 0 18px var(--pb-accent); }
        .ms-links { display: flex; gap: 1.3rem; }
        .ms-links a { font-size: 0.82rem; font-weight: 600; color: var(--pb-muted); text-decoration: none; }
        .ms-links a:hover { color: #fff; }
        .ms-hero { padding: clamp(3.4rem, 7vw, 5.5rem) 0; background: radial-gradient(760px 420px at 80% 10%, color-mix(in srgb, var(--pb-accent) 24%, transparent), transparent 68%), var(--pb-bg); }
        .ms-bento { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 1.5rem; align-items: stretch; }
        .ms-panel { background: linear-gradient(180deg, rgba(255,255,255,0.05), rgba(255,255,255,0.015)); border: 1px solid rgba(255,255,255,0.12); border-radius: 26px; padding: clamp(1.8rem, 4vw, 3rem); display: flex; flex-direction: column; justify-content: space-between; gap: 1.6rem; }
        .ms-kicker { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase; color: #fff; background: color-mix(in srgb, var(--pb-accent) 26%, transparent); border: 1px solid color-mix(in srgb, var(--pb-accent) 55%, transparent); padding: 0.36rem 0.85rem; border-radius: 999px; width: fit-content; }
        .ms-hero h1 { font-family: var(--pb-font-head); font-size: clamp(2.15rem, 4.4vw, 3.6rem); line-height: 1.05; letter-spacing: -0.025em; margin: 0; }
        .ms-hero p { font-size: 1.02rem; line-height: 1.65; color: var(--pb-muted); margin: 0; }
        .ms-kpis { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.75rem; padding-top: 1.2rem; border-top: 1px solid var(--pb-border); }
        .ms-kpi strong { display: block; font-size: 1.1rem; color: #fff; }
        .ms-kpi span { font-size: 0.72rem; color: var(--pb-muted); }
        .ms-stage { position: relative; border-radius: 26px; overflow: hidden; border: 1px solid rgba(255,255,255,0.14); min-height: 380px; background: var(--pb-surface); }
        .ms-stage img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .35s ease; }
        .ms-stage:hover img { transform: scale(1.04); }
        .ms-glass { position: absolute; left: 1rem; right: 1rem; bottom: 1rem; background: rgba(7, 8, 15, 0.76); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.14); border-radius: 16px; padding: 0.9rem 1.05rem; display: flex; justify-content: space-between; align-items: center; gap: 0.8rem; }
        .ms-glass strong { font-size: 0.84rem; display: block; color: #fff; }
        .ms-glass span { font-size: 0.72rem; color: var(--pb-muted); }
        @media (max-width: 920px) { .ms-links { display: none; } .ms-bento { grid-template-columns: 1fr; } .ms-kpis { grid-template-columns: 1fr; } }
    </style>
    @include('gerador-template.partials.playbook-styles')
</head>
<body class="skill-model skill-playbook-motion" data-sector="{{ $pbSector['slug'] }}">
    <a href="#servicos" class="pb-skip-link">Pular para o conteúdo</a>

    <header class="ms-nav">
        <div class="ms-nav-in">
            <a href="#inicio" class="ms-brand"><span class="ms-orb"></span> {{ $brand }}</a>
            <nav class="ms-links">
                @foreach($playbook['nav_links'] as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" class="pb-btn pb-btn-primary" style="padding:0.56rem 1.1rem; font-size:0.8rem;">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <main>
        <section id="inicio" class="ms-hero">
            <div class="pb-wrap ms-bento">
                <div class="ms-panel">
                    <div style="display:flex; flex-direction:column; gap:1rem;">
                        <span class="ms-kicker">MOTIONSITES 3D · {{ $pbSector['label'] }}</span>
                        <h1>{{ $heroTitle }}</h1>
                        <p>{{ $heroSub }}</p>
                        <div style="display:flex; gap:0.75rem; flex-wrap:wrap; margin-top:0.35rem;">
                            <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                            <a href="#servicos" class="pb-btn pb-btn-ghost" style="color:#fff; border-color:rgba(255,255,255,0.22);">{{ $pbSector['cta_secundario'] }}</a>
                        </div>
                    </div>
                    <div class="ms-kpis">
                        <div class="ms-kpi"><strong>{{ $pbSector['label'] }}</strong><span>Playbook ativo</span></div>
                        <div class="ms-kpi"><strong>{{ count($playbook['sections']) }} blocos</strong><span>Estrutura do nicho</span></div>
                        <div class="ms-kpi"><strong>{{ $pbSector['council']['sigla'] ?? 'OK' }}</strong><span>{{ $councilBadge ?: 'Conformidade' }}</span></div>
                    </div>
                </div>
                <div class="ms-stage">
                    @if($heroImg)
                        <img src="{{ $heroImg }}" alt="{{ $brand }}">
                    @else
                        <div class="pb-shot-fallback">{{ $brand }}</div>
                    @endif
                    <div class="ms-glass">
                        <div>
                            <strong>{{ $brand }}</strong>
                            <span>{{ $c['ENDERECO'] ?? 'Atendimento presencial e online' }}</span>
                        </div>
                        <span class="pb-kicker" style="margin:0;">{{ $phone }}</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @include('gerador-template.partials.playbook-sections', ['playbook' => $playbook, 'c' => $c, 'waLink' => $waLink, 'pbTheme' => 'dark'])
    </main>

    <footer style="padding:2.5rem 0; background:#04050A; border-top:1px solid var(--pb-border); color:var(--pb-muted); font-size:0.82rem;">
        <div class="pb-wrap" style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <span><strong style="color:#fff;">{{ $brand }}</strong> · {{ $c['ENDERECO'] ?? '' }}</span>
            <span>{{ $councilBadge }} · {{ $pbSector['cuidados'] ?? '' }}</span>
        </div>
    </footer>
</body>
</html>
