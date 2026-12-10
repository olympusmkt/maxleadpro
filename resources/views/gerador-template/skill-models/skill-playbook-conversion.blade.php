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
    <title>{{ $brand }} · Alta Conversão ({{ $pbSector['label'] }})</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --pb-bg: #FFFFFF;
            --pb-bg-alt: #F6F7F9;
            --pb-surface: #FFFFFF;
            --pb-ink: #0F172A;
            --pb-muted: #475569;
            --pb-border: rgba(15, 23, 42, 0.11);
            --pb-accent: {{ $pbSector['accent'] }};
            --pb-accent-2: {{ $pbSector['secondary'] }};
            --pb-font-head: {!! $isSerif ? "'Playfair Display', Georgia, serif" : "'Plus Jakarta Sans', 'Inter', sans-serif" !!};
            --pb-font-body: 'Inter', system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model { margin: 0; font-family: var(--pb-font-body); background: var(--pb-bg); color: var(--pb-ink); -webkit-font-smoothing: antialiased; }
        .cv-bar { background: var(--pb-accent); color: #fff; font-size: 0.74rem; font-weight: 700; text-align: center; padding: 0.45rem 1rem; letter-spacing: 0.03em; }
        .cv-nav { position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-bottom: 1px solid var(--pb-border); }
        .cv-nav-in { max-width: 1180px; margin: 0 auto; padding: 0.85rem 1.5rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .cv-brand { font-family: var(--pb-font-head); font-size: 1.15rem; font-weight: 800; color: var(--pb-ink); text-decoration: none; }
        .cv-links { display: flex; gap: 1.2rem; }
        .cv-links a { font-size: 0.84rem; font-weight: 600; color: var(--pb-muted); text-decoration: none; }
        .cv-hero { padding: clamp(2.8rem, 6vw, 4.6rem) 0; background: linear-gradient(180deg, color-mix(in srgb, var(--pb-accent) 7%, #FFFFFF), #FFFFFF); }
        .cv-hero-grid { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 2.5rem; align-items: center; }
        .cv-hero h1 { font-family: var(--pb-font-head); font-size: clamp(2.1rem, 4.2vw, 3.35rem); line-height: 1.08; margin: 0 0 1rem; letter-spacing: -0.025em; }
        .cv-hero p { font-size: 1.04rem; line-height: 1.6; color: var(--pb-muted); margin: 0 0 1.4rem; }
        .cv-bullets { list-style: none; padding: 0; margin: 0 0 1.6rem; display: grid; gap: 0.55rem; }
        .cv-bullets li { display: flex; align-items: center; gap: 0.55rem; font-size: 0.92rem; font-weight: 600; color: var(--pb-ink); }
        .cv-bullets li::before { content: '✓'; width: 20px; height: 20px; border-radius: 999px; background: color-mix(in srgb, var(--pb-accent) 16%, transparent); color: var(--pb-accent); display: inline-flex; align-items: center; justify-content: center; font-size: 0.72rem; font-weight: 800; flex-shrink: 0; }
        .cv-lead-card { background: #FFFFFF; border: 1px solid var(--pb-border); border-radius: 22px; padding: 1.65rem; box-shadow: 0 24px 54px -26px rgba(15, 23, 42, 0.22); }
        .cv-lead-card h2 { font-family: var(--pb-font-head); font-size: 1.32rem; margin: 0 0 0.35rem; color: var(--pb-ink); }
        .cv-lead-card p { font-size: 0.84rem; color: var(--pb-muted); margin: 0 0 1.1rem; }
        .cv-lead-card input { width: 100%; padding: 0.78rem 0.95rem; border-radius: 10px; border: 1px solid var(--pb-border); margin-bottom: 0.65rem; font: inherit; font-size: 0.88rem; }
        .cv-trust { margin-top: 0.85rem; font-size: 0.74rem; color: var(--pb-muted); text-align: center; }
        @media (max-width: 900px) { .cv-links { display: none; } .cv-hero-grid { grid-template-columns: 1fr; } }
    </style>
    @include('gerador-template.partials.playbook-styles')
</head>
<body class="skill-model skill-playbook-conversion" data-sector="{{ $pbSector['slug'] }}">
    <a href="#servicos" class="pb-skip-link">Pular para o conteúdo</a>

    <div class="cv-bar">{{ $pbSector['label'] }} @if($councilBadge) · {{ $councilBadge }} @endif · Atendimento ágil pelo WhatsApp</div>

    <header class="cv-nav">
        <div class="cv-nav-in">
            <a href="#inicio" class="cv-brand">{{ $brand }}</a>
            <nav class="cv-links">
                @foreach($playbook['nav_links'] as $link)
                    <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ $waLink }}" class="pb-btn pb-btn-primary" style="padding:0.56rem 1.1rem; font-size:0.8rem;">{{ $pbSector['cta_principal'] }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <main>
        <section id="inicio" class="cv-hero">
            <div class="pb-wrap cv-hero-grid">
                <div>
                    <span class="pb-kicker">ALTA CONVERSÃO · {{ $pbSector['label'] }}</span>
                    <h1>{{ $heroTitle }}</h1>
                    <p>{{ $heroSub }}</p>
                    <ul class="cv-bullets">
                        @foreach(array_slice($playbook['sections'], 1, 3) as $s)
                            <li>{{ $s['title'] }}</li>
                        @endforeach
                    </ul>
                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                        <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                        <a href="#servicos" class="pb-btn pb-btn-ghost">{{ $pbSector['cta_secundario'] }}</a>
                    </div>
                </div>
                <div class="cv-lead-card">
                    <h2>{{ $pbSector['cta_final'] }}</h2>
                    <p>{{ $pbSector['objetivo_conversao'] ?: 'Preencha seus dados para falar direto com a equipe no WhatsApp.' }}</p>
                    <form onsubmit="event.preventDefault(); window.open('{{ $waLink }}', '_blank');">
                        <input type="text" placeholder="Seu nome completo" required>
                        <input type="tel" placeholder="Seu WhatsApp com DDD" required>
                        <input type="text" placeholder="Como podemos ajudar?">
                        <button type="submit" class="pb-btn pb-btn-primary" style="width:100%; justify-content:center;">{{ $pbSector['cta_principal'] }}</button>
                    </form>
                    <div class="cv-trust">{{ $councilBadge ?: 'Atendimento sigiloso e sem compromisso' }}</div>
                </div>
            </div>
        </section>
        <!-- AI-SECTION:hero:end -->

        @include('gerador-template.partials.playbook-sections', ['playbook' => $playbook, 'c' => $c, 'waLink' => $waLink, 'pbTheme' => 'light'])
    </main>

    <footer style="padding:2.4rem 0; background:#0F172A; color:#94A3B8; font-size:0.82rem;">
        <div class="pb-wrap" style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <span><strong style="color:#fff;">{{ $brand }}</strong> · {{ $c['ENDERECO'] ?? '' }}</span>
            <span>{{ $councilBadge }} · {{ $pbSector['cuidados'] ?? '' }}</span>
        </div>
    </footer>
</body>
</html>
