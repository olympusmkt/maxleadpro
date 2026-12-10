{{-- Skill model: Vídeo · Gold Frames | skill: site-videos-cinematograficos | architecture: widescreen-storyboard-frames --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Marca');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Experiência Visual');
    $accent = $c['PRIMARY_COLOR'] ?? '#E7B26A';
    $heroImg = $c['MEDIA_HERO_POSTER'] ?? $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $videoUrl = $c['MEDIA_HERO_VIDEO_URL'] ?? $c['VIDEO_HERO_URL'] ?? null;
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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root { --gold: {{ $accent }}; --bg: #0A0805; --panel: #14100A; --ink: #F7F1E6; --muted: #AA9D88; --line: rgba(231,178,106,0.25); }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.6; overflow-x: clip; }
        h1, h2, h3 { font-family: 'Fraunces', Georgia, serif; font-weight: 500; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1220px; margin: 0 auto; padding: 0 26px; }
        .tc { font-family: 'JetBrains Mono', monospace; font-size: 11px; letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold); }

        /* Cinema Letterbox Hero */
        .reel-hero { position: relative; min-height: 88vh; display: flex; align-items: flex-end; padding: 90px 0 64px; overflow: hidden; border-bottom: 1px solid var(--line); }
        .reel-bg { position: absolute; inset: 0; z-index: 0; }
        .reel-bg img, .reel-bg video { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.45) contrast(1.08); }
        .reel-inner { position: relative; z-index: 2; width: 100%; }
        .reel-inner h1 { font-size: clamp(2.5rem, 5.2vw, 4.6rem); line-height: 1.02; max-width: 820px; margin: 14px 0 18px; }
        .reel-inner p { max-width: 560px; color: rgba(247,241,230,0.82); margin-bottom: 26px; }
        .btn-gold { padding: 14px 30px; border-radius: 999px; background: var(--gold); color: #0A0805; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; }

        /* Storyboard Frames Strip */
        .frames-sec { padding: 84px 0; }
        .frames-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 32px; }
        .frame-box { background: var(--panel); border: 1px solid var(--line); border-radius: 14px; padding: 22px 20px; }
        .frame-box h3 { font-size: 1.2rem; margin: 10px 0 8px; }
        .frame-box p { font-size: 0.9rem; color: var(--muted); }

        .reel-cta { margin: 0 0 84px; padding: 56px 36px; border-radius: 22px; background: var(--panel); border: 1px solid var(--line); text-align: center; }
        .reel-cta h2 { font-size: clamp(1.9rem, 3.4vw, 2.9rem); margin-bottom: 12px; }
        footer { border-top: 1px solid var(--line); padding: 28px 0; text-align: center; font-size: 12.5px; color: var(--muted); }

        @media (max-width: 900px) { .frames-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="skill-model" data-skill="site-videos-cinematograficos" data-model="skill-video-gold">
    <!-- AI-SECTION:hero:start -->
    <section class="reel-hero">
        <div class="reel-bg" aria-hidden="true">
            @if($videoUrl)
                <video src="{{ $videoUrl }}" poster="{{ $heroImg }}" autoplay muted loop playsinline></video>
            @else
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
            @endif
        </div>
        <div class="wrap reel-inner">
            <span class="tc">00:00:01 // {{ $brand }} · {{ $niche }}</span>
            <h1>{{ $c['HERO_TITULO'] ?? "Abertura cinematográfica para {$brand}" }}</h1>
            <p>{{ $c['HERO_PARAGRAFO'] ?? '' }}</p>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-gold">{{ $c['HERO_BTN_1'] ?? 'Solicitar atendimento' }} →</a>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="frames-sec" id="servicos">
        <div class="wrap">
            <span class="tc">SEQUÊNCIA EM 4 CENAS</span>
            <h2 style="font-size: clamp(1.9rem, 3.4vw, 2.8rem); margin-top:8px;">{{ $c['SERVICOS_TITULO'] ?? "Nossa atuação em {$niche}" }}</h2>
            <div class="frames-grid">
                @for($i = 1; $i <= 4; $i++)
                    <div class="frame-box">
                        <span class="tc">CENA 0{{ $i }}</span>
                        <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? ($c["PROCESSO_PASSO_{$i}_TITULO"] ?? "Cena 0{$i}") }}</h3>
                        <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? ($c["PROCESSO_PASSO_{$i}_TEXTO"] ?? "Entrega planejada em {$niche}.") }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- AI-SECTION:contato:start -->
    <section class="wrap" id="contato">
        <div class="reel-cta">
            <span class="tc">ENCERRAMENTO</span>
            <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Vamos conversar sobre seu projeto" }}</h2>
            <p style="color:var(--muted); max-width:540px; margin:0 auto 24px;">{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-gold">{{ $c['CTA_FINAL_BTN'] ?? 'FALAR NO WHATSAPP' }} →</a>
        </div>
    </section>

    <footer>© {{ date('Y') }} {{ $brand }} · {{ $niche }}</footer>
</body>
</html>
