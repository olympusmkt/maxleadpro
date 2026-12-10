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
    $heroVariant = $pbSector['hero_variant'] ?? 'authority_split';
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} · {{ $pbSector['label'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --pb-bg: #FCFBF9;
            --pb-bg-alt: #F4F1EC;
            --pb-surface: #FFFFFF;
            --pb-ink: #111827;
            --pb-muted: #4B5563;
            --pb-border: rgba(17, 24, 39, 0.10);
            --pb-accent: {{ $pbSector['accent'] }};
            --pb-accent-2: {{ $pbSector['secondary'] }};
            --pb-font-head: {!! $isSerif ? "'Playfair Display', Georgia, serif" : "'Plus Jakarta Sans', 'Inter', sans-serif" !!};
            --pb-font-body: 'Inter', system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model { margin: 0; font-family: var(--pb-font-body); background: var(--pb-bg); color: var(--pb-ink); -webkit-font-smoothing: antialiased; }
        .pb-nav { position: sticky; top: 0; z-index: 40; background: rgba(252, 251, 249, 0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--pb-border); }
        .pb-nav-in { max-width: 1180px; margin: 0 auto; padding: 0.9rem 1.5rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .pb-brand { font-family: var(--pb-font-head); font-size: 1.12rem; font-weight: 700; color: var(--pb-ink); text-decoration: none; display: flex; align-items: center; gap: 0.55rem; }
        .pb-brand-dot { width: 10px; height: 10px; border-radius: 999px; background: var(--pb-accent); }
        .pb-nav-links { display: flex; gap: 1.4rem; align-items: center; }
        .pb-nav-links a { font-size: 0.86rem; font-weight: 600; color: var(--pb-muted); text-decoration: none; }
        .pb-nav-links a:hover { color: var(--pb-accent); }
        .pb-hero { padding: clamp(3rem, 7vw, 5.5rem) 0; background: radial-gradient(900px 420px at 88% 0%, color-mix(in srgb, var(--pb-accent) 12%, transparent), transparent 70%), var(--pb-bg); }
        .pb-hero-grid { display: grid; grid-template-columns: 1.08fr 0.92fr; gap: clamp(2rem, 5vw, 4rem); align-items: center; }
        .pb-hero-center { text-align: center; max-width: 820px; margin: 0 auto; }
        .pb-hero-full { position: relative; min-height: 76vh; display: flex; align-items: flex-end; padding: 4rem 0; background-size: cover; background-position: center; color: #fff; }
        .pb-hero-full::before { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(10,12,18,0.88) 12%, rgba(10,12,18,0.35) 60%, rgba(10,12,18,0.2)); }
        .pb-hero-full .pb-wrap { position: relative; z-index: 2; width: 100%; }
        .pb-hero-full h1, .pb-hero-full p { color: #fff; }
        .pb-hero h1 { font-family: var(--pb-font-head); font-size: clamp(2.15rem, 4.4vw, 3.65rem); line-height: 1.07; letter-spacing: -0.025em; margin: 0 0 1.1rem; }
        .pb-hero-sub { font-size: 1.06rem; line-height: 1.65; color: var(--pb-muted); margin: 0 0 1.6rem; max-width: 600px; }
        .pb-hero-center .pb-hero-sub { margin-inline: auto; }
        .pb-badge-row { display: flex; gap: 0.55rem; flex-wrap: wrap; margin-bottom: 1.1rem; align-items: center; }
        .pb-hero-center .pb-badge-row { justify-content: center; }
        .pb-badge { display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; padding: 0.34rem 0.78rem; border-radius: 999px; background: color-mix(in srgb, var(--pb-accent) 12%, transparent); color: var(--pb-accent); border: 1px solid color-mix(in srgb, var(--pb-accent) 28%, transparent); }
        .pb-hero-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .pb-hero-center .pb-hero-actions { justify-content: center; }
        .pb-hero-media { position: relative; border-radius: 24px; overflow: hidden; border: 1px solid var(--pb-border); aspect-ratio: 4 / 4.2; background: var(--pb-bg-alt); box-shadow: 0 24px 60px -30px rgba(17,24,39,0.28); }
        .pb-hero-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .pb-search-bar { margin-top: 1.5rem; background: var(--pb-surface); border: 1px solid var(--pb-border); border-radius: 16px; padding: 0.6rem; display: grid; grid-template-columns: 1fr 1fr auto; gap: 0.5rem; box-shadow: 0 16px 40px -24px rgba(17,24,39,0.2); }
        .pb-search-bar span { padding: 0.65rem 0.9rem; font-size: 0.84rem; color: var(--pb-muted); border-right: 1px solid var(--pb-border); }
        .pb-search-bar span:last-of-type { border-right: none; }
        .pb-footer { background: #111827; color: #D1D5DB; padding: 2.8rem 0; font-size: 0.84rem; }
        .pb-footer-in { display: flex; justify-content: space-between; align-items: flex-start; gap: 2rem; flex-wrap: wrap; }
        .pb-footer strong { color: #FFFFFF; display: block; margin-bottom: 0.35rem; font-size: 0.96rem; }
        .pb-footer-compliance { margin-top: 1.4rem; padding-top: 1.1rem; border-top: 1px solid rgba(255,255,255,0.1); font-size: 0.76rem; color: #9CA3AF; }
        @media (max-width: 900px) {
            .pb-nav-links { display: none; }
            .pb-hero-grid { grid-template-columns: 1fr; }
            .pb-search-bar { grid-template-columns: 1fr; }
            .pb-search-bar span { border-right: none; border-bottom: 1px solid var(--pb-border); }
        }
    </style>
    @include('gerador-template.partials.playbook-styles')
</head>
<body class="skill-model skill-playbook-setor" data-sector="{{ $pbSector['slug'] }}" data-hero-variant="{{ $heroVariant }}">
    <!-- AI-SECTION:navbar:start -->
    <header class="pb-nav">
        <div class="pb-nav-in">
            <a href="#inicio" class="pb-brand"><span class="pb-brand-dot"></span> {{ $brand }}</a>
            <nav class="pb-nav-links">
                @foreach($playbook['nav_links'] as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" class="pb-btn pb-btn-primary" style="padding:0.62rem 1.15rem; font-size:0.82rem;">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>
    <!-- AI-SECTION:navbar:end -->

    <!-- AI-SECTION:hero:start -->
    @if($heroVariant === 'fullscreen_portfolio')
        <section id="inicio" class="pb-hero pb-hero-full" style="background-image: url('{{ $heroImg ?: '' }}'); background-color: #18181B;">
            <div class="pb-wrap">
                <div class="pb-badge-row">
                    <span class="pb-badge" style="background:rgba(255,255,255,0.14); color:#fff; border-color:rgba(255,255,255,0.28);">{{ $pbSector['label'] }}</span>
                    @if($councilBadge)<span class="pb-badge" style="background:rgba(255,255,255,0.1); color:#fff; border-color:rgba(255,255,255,0.2);">{{ $councilBadge }}</span>@endif
                </div>
                <h1 style="max-width:780px;">{{ $heroTitle }}</h1>
                <p class="pb-hero-sub" style="color:rgba(255,255,255,0.84);">{{ $heroSub }}</p>
                <div class="pb-hero-actions">
                    <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                    <a href="#portfolio" class="pb-btn pb-btn-ghost" style="color:#fff; border-color:rgba(255,255,255,0.35);">{{ $pbSector['cta_secundario'] }}</a>
                </div>
            </div>
        </section>
    @elseif($heroVariant === 'calm_welcome')
        <section id="inicio" class="pb-hero">
            <div class="pb-wrap pb-hero-center">
                <div class="pb-badge-row">
                    <span class="pb-badge">{{ $pbSector['label'] }}</span>
                    @if($councilBadge)<span class="pb-badge">{{ $councilBadge }}</span>@endif
                </div>
                <h1>{{ $heroTitle }}</h1>
                <p class="pb-hero-sub">{{ $heroSub }}</p>
                <div class="pb-hero-actions">
                    <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                    <a href="#servicos" class="pb-btn pb-btn-ghost">{{ $pbSector['cta_secundario'] }}</a>
                </div>
            </div>
        </section>
    @else
        <section id="inicio" class="pb-hero">
            <div class="pb-wrap pb-hero-grid">
                <div>
                    <div class="pb-badge-row">
                        <span class="pb-badge">{{ $pbSector['label'] }}</span>
                        @if($councilBadge)<span class="pb-badge">{{ $councilBadge }}</span>@endif
                    </div>
                    <h1>{{ $heroTitle }}</h1>
                    <p class="pb-hero-sub">{{ $heroSub }}</p>
                    <div class="pb-hero-actions">
                        <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                        <a href="#servicos" class="pb-btn pb-btn-ghost">{{ $pbSector['cta_secundario'] }}</a>
                    </div>
                    @if($heroVariant === 'search_showcase')
                        <div class="pb-search-bar">
                            <span>Tipo: Apartamento, Casa, Lançamento</span>
                            <span>Finalidade: Compra ou Locação</span>
                            <a href="#portfolio" class="pb-btn pb-btn-primary" style="padding:0.62rem 1.15rem; font-size:0.82rem;">Explorar imóveis</a>
                        </div>
                    @endif
                </div>
                <div class="pb-hero-media">
                    @if($heroImg)
                        <img src="{{ $heroImg }}" alt="{{ $brand }}">
                    @else
                        <div class="pb-shot-fallback">{{ $brand }}</div>
                    @endif
                </div>
            </div>
        </section>
    @endif
    <!-- AI-SECTION:hero:end -->

    @include('gerador-template.partials.playbook-sections', ['playbook' => $playbook, 'c' => $c, 'waLink' => $waLink, 'pbTheme' => 'light'])

    <footer class="pb-footer">
        <div class="pb-wrap">
            <div class="pb-footer-in">
                <div>
                    <strong>{{ $brand }}</strong>
                    <span>{{ $c['ENDERECO'] ?? 'Atendimento presencial e online' }}</span>
                </div>
                <div>
                    <strong>Contato</strong>
                    <span>{{ $phone }} · {{ $c['EMAIL'] ?? '' }}</span>
                </div>
                @if($councilBadge)
                    <div>
                        <strong>Registro</strong>
                        <span>{{ $councilBadge }}</span>
                    </div>
                @endif
            </div>
            @if(!empty($pbSector['cuidados']))
                <div class="pb-footer-compliance">{{ $pbSector['cuidados'] }}</div>
            @endif
        </div>
    </footer>
</body>
</html>
