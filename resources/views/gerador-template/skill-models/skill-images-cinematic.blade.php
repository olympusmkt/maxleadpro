{{-- Skill model: Imagens · Cinematic Still | skill: site-imagens | architecture: curated-editorial-stills --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Studio');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Direção Visual');
    $accent = $c['PRIMARY_COLOR'] ?? '#C8A46A';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $aboutImg = $c['MEDIA_ABOUT_IMAGE'] ?? $c['ABOUT_IMAGE'] ?? $heroImg;
    $servicesImg = $c['MEDIA_SERVICES_IMAGE'] ?? $c['SERVICES_IMAGE'] ?? $aboutImg;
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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root { --gold: {{ $accent }}; --bg: #070606; --ink: #F5F1EB; --muted: #A49B8F; --line: rgba(200,164,106,0.2); }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.65; overflow-x: clip; }
        h1, h2, h3 { font-family: 'Fraunces', Georgia, serif; font-weight: 400; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1240px; margin: 0 auto; padding: 0 28px; }

        .st-nav { padding: 22px 0; border-bottom: 1px solid var(--line); }
        .st-nav .wrap { display: flex; justify-content: space-between; align-items: center; }
        .st-btn { padding: 11px 24px; border-radius: 999px; background: var(--gold); color: #070606; font-weight: 600; font-size: 13px; }

        /* Full-Bleed Widescreen Still Hero */
        .still-hero { padding: 52px 0 72px; }
        .still-frame-wide {
            position: relative; width: 100%; aspect-ratio: 16/8.2; min-height: 360px;
            overflow: hidden; border-radius: 6px; margin-bottom: 34px;
        }
        .still-frame-wide img { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.76); }
        .still-caption {
            position: absolute; left: 28px; bottom: 24px; font-size: 11px; letter-spacing: 0.2em;
            text-transform: uppercase; color: var(--gold);
        }
        .still-hero-text { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 40px; align-items: end; }
        .still-hero-text h1 { font-size: clamp(2.3rem, 4.5vw, 4rem); line-height: 1.04; }
        .still-hero-text p { color: var(--muted); margin-bottom: 20px; }

        /* Curated Diptych Gallery */
        .diptych { padding: 64px 0 88px; border-top: 1px solid var(--line); }
        .diptych-grid { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 36px; align-items: start; }
        .still-card img { width: 100%; object-fit: cover; display: block; border-radius: 4px; margin-bottom: 16px; }
        .still-card.tall img { aspect-ratio: 4/4.6; }
        .still-card.wide img { aspect-ratio: 16/10; }
        .still-card h3 { font-size: 1.45rem; margin-bottom: 8px; }
        .still-card p { color: var(--muted); font-size: 0.94rem; }

        .st-cta { border-top: 1px solid var(--line); padding: 72px 0; text-align: center; }
        .st-cta h2 { font-size: clamp(2rem, 3.8vw, 3.2rem); margin-bottom: 14px; }
        .st-footer { border-top: 1px solid var(--line); padding: 28px 0; font-size: 12.5px; color: var(--muted); text-align: center; }

        @media (max-width: 860px) {
            .still-hero-text, .diptych-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model" data-skill="site-imagens" data-model="skill-images-cinematic">
    <header class="st-nav">
        <div class="wrap">
            <span style="font-family:'Fraunces',serif; font-size:1.25rem;">{{ $brand }}</span>
            <a href="{{ $whatsapp }}" target="_blank" class="st-btn">{{ $c['HERO_BTN_1'] ?? 'Conversar' }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="still-hero">
        <div class="wrap">
            <div class="still-frame-wide">
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
                <span class="still-caption">STILL 01 // {{ mb_strtoupper($niche, 'UTF-8') }}</span>
            </div>
            <div class="still-hero-text">
                <h1>{{ $c['HERO_TITULO'] ?? "Estética de cinema aplicada a {$niche}" }}</h1>
                <div>
                    <p>{{ $c['HERO_PARAGRAFO'] ?? '' }}</p>
                    <a href="{{ $whatsapp }}" target="_blank" class="st-btn">{{ $c['HERO_BTN_1'] ?? 'Solicitar atendimento' }} →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="diptych" id="servicos">
        <div class="wrap diptych-grid">
            <article class="still-card tall">
                <img src="{{ $aboutImg }}" alt="{{ $brand }}">
                <h3>{{ $c['SERVICO_CARD_1_TITULO'] ?? $c['SOBRE_TITULO'] ?? 'Direção & Experiência' }}</h3>
                <p>{{ $c['SERVICO_CARD_1_TEXTO'] ?? $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
            </article>
            <div style="display:grid; gap:34px;">
                <article class="still-card wide">
                    <img src="{{ $servicesImg }}" alt="{{ $brand }}">
                    <h3>{{ $c['SERVICO_CARD_2_TITULO'] ?? 'Execução Sob Medida' }}</h3>
                    <p>{{ $c['SERVICO_CARD_2_TEXTO'] ?? '' }}</p>
                </article>
                <article class="still-card">
                    <h3>{{ $c['SERVICO_CARD_3_TITULO'] ?? 'Atendimento Dedicado' }}</h3>
                    <p>{{ $c['SERVICO_CARD_3_TEXTO'] ?? '' }}</p>
                </article>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:contato:start -->
    <section class="st-cta" id="contato">
        <div class="wrap">
            <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Converse com a {$brand}" }}</h2>
            <p style="color:var(--muted); max-width:540px; margin:0 auto 24px;">{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
            <a href="{{ $whatsapp }}" target="_blank" class="st-btn" style="padding:15px 34px;">{{ $c['CTA_FINAL_BTN'] ?? 'INICIAR NO WHATSAPP' }}</a>
        </div>
    </section>

    <footer class="st-footer">© {{ date('Y') }} {{ $brand }} · {{ $niche }}</footer>
</body>
</html>
