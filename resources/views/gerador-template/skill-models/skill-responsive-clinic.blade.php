{{-- Skill model: Responsivo · Clinic Coral | skill: site-responsivo | architecture: mobile-first-touch-sheet --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Clínica');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Atendimento Especializado');
    $accent = $c['PRIMARY_COLOR'] ?? '#E06A5A';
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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root { --coral: {{ $accent }}; --bg: #FFF9F7; --ink: #271917; --muted: #6C5551; --line: #F0DFDA; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.65; padding-bottom: 84px; overflow-x: clip; }
        h1, h2, h3 { font-family: 'Fraunces', Georgia, serif; letter-spacing: -0.02em; }
        a { color: inherit; text-decoration: none; }
        .sheet { max-width: 760px; margin: 0 auto; padding: 0 18px; }

        .mf-top { padding: 16px 0; border-bottom: 1px solid var(--line); background: #fff; position: sticky; top: 0; z-index: 40; }
        .mf-top .sheet { display: flex; justify-content: space-between; align-items: center; }
        .mf-brand { font-family: 'Fraunces', serif; font-weight: 700; font-size: 1.15rem; }

        .mf-hero { padding: 36px 0 32px; }
        .mf-tag { display: inline-block; padding: 6px 12px; border-radius: 999px; background: #FDECE8; color: var(--coral); font-size: 12px; font-weight: 700; margin-bottom: 12px; }
        .mf-hero h1 { font-size: clamp(1.85rem, 5vw, 2.7rem); line-height: 1.12; margin-bottom: 12px; }
        .mf-hero p { color: var(--muted); font-size: 1rem; margin-bottom: 20px; }
        .mf-hero img { width: 100%; aspect-ratio: 16/11; object-fit: cover; border-radius: 22px; margin-bottom: 20px; }

        .touch-btn {
            display: flex; align-items: center; justify-content: center; width: 100%; min-height: 54px;
            background: var(--coral); color: #fff; border-radius: 16px; font-weight: 700; font-size: 1rem;
        }

        .mf-stack { display: grid; gap: 14px; padding: 24px 0 40px; }
        .mf-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; padding: 20px; }
        .mf-card h3 { font-size: 1.15rem; margin-bottom: 6px; }
        .mf-card p { font-size: 0.94rem; color: var(--muted); }

        .mf-sticky-bar {
            position: fixed; left: 0; right: 0; bottom: 0; z-index: 60;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(12px);
            border-top: 1px solid var(--line); padding: 12px 18px;
        }
        .mf-sticky-bar .sheet { padding: 0; }
    </style>
</head>
<body class="skill-model" data-skill="site-responsivo" data-model="skill-responsive-clinic">
    <header class="mf-top">
        <div class="sheet">
            <span class="mf-brand">{{ $brand }}</span>
            <span style="font-size:12px; font-weight:700; color:var(--coral);">{{ $niche }}</span>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <main class="sheet">
        <section class="mf-hero">
            <span class="mf-tag">Mobile-First · {{ $niche }}</span>
            <h1>{{ $c['HERO_TITULO'] ?? "Atendimento ágil na palma da mão em {$niche}" }}</h1>
            <p>{{ $c['HERO_PARAGRAFO'] ?? "Experiência pensada para leitura confortável e agendamento em um toque com a {$brand}." }}</p>
            <img src="{{ $heroImg }}" alt="{{ $brand }}">
            <a href="{{ $whatsapp }}" target="_blank" class="touch-btn">{{ $c['HERO_BTN_1'] ?? 'Agendar pelo WhatsApp' }} →</a>
        </section>

        <!-- AI-SECTION:servicos:start -->
        <section class="mf-stack" id="servicos">
            <h2 style="font-size:1.55rem;">{{ $c['SERVICOS_TITULO'] ?? 'Como podemos ajudar' }}</h2>
            @for($i = 1; $i <= 4; $i++)
                <div class="mf-card">
                    <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Serviço 0{$i}" }}</h3>
                    <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? "Cuidado personalizado em {$niche}." }}</p>
                </div>
            @endfor
        </section>

        <!-- AI-SECTION:sobre:start -->
        <section class="mf-card" style="margin-bottom:32px;" id="sobre">
            <h2 style="font-size:1.45rem; margin-bottom:8px;">{{ $c['SOBRE_TITULO'] ?? "Sobre a {$brand}" }}</h2>
            <p style="color:var(--muted);">{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
        </section>
    </main>

    <div class="mf-sticky-bar">
        <div class="sheet">
            <a href="{{ $whatsapp }}" target="_blank" class="touch-btn">{{ $c['CTA_FINAL_BTN'] ?? 'Falar agora no WhatsApp' }}</a>
        </div>
    </div>
</body>
</html>
