{{-- Skill model: Publicação · Express Green | skill: site-publicacao | architecture: fast-launch-checklist-landing --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Serviços Especializados');
    $accent = $c['PRIMARY_COLOR'] ?? '#34D399';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — {{ $niche }}</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root { --green: {{ $accent }}; --bg: #07130D; --card: #0D1F16; --line: rgba(52,211,153,0.22); --ink: #ECFDF5; --muted: #94B8A7; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.6; overflow-x: clip; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1080px; margin: 0 auto; padding: 0 22px; }
        .mono { font-family: 'JetBrains Mono', monospace; font-size: 11px; letter-spacing: 0.12em; text-transform: uppercase; color: var(--green); }

        .ex-nav { border-bottom: 1px solid var(--line); padding: 16px 0; }
        .ex-nav .wrap { display: flex; justify-content: space-between; align-items: center; }
        .btn-green { background: var(--green); color: #05110B; font-weight: 800; padding: 12px 24px; border-radius: 10px; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px; }

        .ex-hero { padding: 64px 0 56px; }
        .ex-hero-card {
            background: linear-gradient(145deg, #0E2419, #091710); border: 1px solid var(--line);
            border-radius: 24px; padding: 40px; display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 36px; align-items: center;
        }
        .ex-hero h1 { font-size: clamp(2rem, 3.8vw, 3rem); line-height: 1.08; margin: 12px 0 14px; }
        .ex-hero p { color: var(--muted); margin-bottom: 24px; }
        .ex-hero img { width: 100%; aspect-ratio: 4/3; object-fit: cover; border-radius: 16px; border: 1px solid var(--line); }

        .ex-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; padding: 20px 0 64px; }
        .ex-item { background: var(--card); border: 1px solid var(--line); border-radius: 16px; padding: 22px; }
        .ex-item h3 { font-size: 1.05rem; margin: 8px 0 6px; }
        .ex-item p { font-size: 0.9rem; color: var(--muted); }

        .ex-cta { padding: 48px 30px; border-radius: 22px; border: 1px solid var(--green); background: var(--card); text-align: center; margin-bottom: 64px; }
        .ex-cta h2 { font-size: clamp(1.7rem, 3vw, 2.3rem); margin-bottom: 10px; }
        .ex-cta p { color: var(--muted); margin: 0 auto 22px; max-width: 540px; }
        footer { border-top: 1px solid var(--line); padding: 26px 0; font-size: 13px; color: var(--muted); text-align: center; }

        @media (max-width: 840px) {
            .ex-hero-card, .ex-grid { grid-template-columns: 1fr; padding: 24px; }
        }
    </style>
</head>
<body class="skill-model" data-skill="site-publicacao" data-model="skill-publish-express">
    <header class="ex-nav">
        <div class="wrap">
            <strong>{{ $brand }}</strong>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-green">{{ $c['HERO_BTN_1'] ?? 'Falar agora' }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="ex-hero">
        <div class="wrap">
            <div class="ex-hero-card">
                <div>
                    <span class="mono">● PRONTO PARA ATENDER · {{ $niche }}</span>
                    <h1>{{ $c['HERO_TITULO'] ?? "Entrega ágil e direta em {$niche}" }}</h1>
                    <p>{{ $c['HERO_PARAGRAFO'] ?? "Página enxuta, leve e pronta para gerar contatos imediatos para a {$brand}." }}</p>
                    <a href="{{ $whatsapp }}" target="_blank" class="btn-green">{{ $c['HERO_BTN_1'] ?? 'Iniciar no WhatsApp' }} →</a>
                </div>
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
            </div>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="wrap" id="servicos">
        <div class="ex-grid">
            @for($i = 1; $i <= 3; $i++)
                <div class="ex-item">
                    <span class="mono">CHECK 0{{ $i }}</span>
                    <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Entrega 0{$i}" }}</h3>
                    <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? "Solução objetiva em {$niche}." }}</p>
                </div>
            @endfor
        </div>
    </section>

    <!-- AI-SECTION:contato:start -->
    <section class="wrap" id="contato">
        <div class="ex-cta">
            <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Fale com a {$brand}" }}</h2>
            <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-green">{{ $c['CTA_FINAL_BTN'] ?? 'CHAMAR NO WHATSAPP' }} →</a>
        </div>
    </section>

    <footer>© {{ date('Y') }} {{ $brand }} · {{ $niche }}</footer>
</body>
</html>
