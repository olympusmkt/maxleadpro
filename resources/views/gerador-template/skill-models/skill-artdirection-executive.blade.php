{{-- Skill model: Direção · Executive Dark | skill: site-direcao-de-arte | architecture: swiss-monograph-grid --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Studio Executivo');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Consultoria & Direção');
    $accent = $c['PRIMARY_COLOR'] ?? '#C8794A';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $aboutImg = $c['MEDIA_ABOUT_IMAGE'] ?? $c['ABOUT_IMAGE'] ?? $heroImg;
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';

    $indexItems = [];
    for ($i = 1; $i <= 6; $i++) {
        $indexItems[] = [
            'num' => str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            'titulo' => $c["SERVICO_CARD_{$i}_TITULO"] ?? "Disciplina 0{$i}",
            'texto' => $c["SERVICO_CARD_{$i}_TEXTO"] ?? "Execução estratégica e direção sob medida em {$niche}.",
        ];
    }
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --bg: #0A0D12;
            --surface: #11161F;
            --copper: {{ $accent }};
            --ink: #F2EEE8;
            --muted: #939AA6;
            --hairline: rgba(242, 238, 232, 0.14);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.6; overflow-x: clip; }
        h1, h2, h3 { font-family: 'Cormorant Garamond', Georgia, serif; font-weight: 600; letter-spacing: -0.02em; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1260px; margin: 0 auto; padding: 0 32px; }

        /* Hairline Swiss Header */
        .mono-header { border-bottom: 1px solid var(--hairline); }
        .mono-header-grid { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; height: 76px; }
        .mono-code { font-family: 'IBM Plex Mono', monospace; font-size: 11px; letter-spacing: 0.16em; text-transform: uppercase; color: var(--muted); }
        .mono-title { font-family: 'Cormorant Garamond', serif; font-size: 1.55rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
        .mono-cta-link { justify-self: end; font-family: 'IBM Plex Mono', monospace; font-size: 11px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--copper); border-bottom: 1px solid var(--copper); padding-bottom: 3px; }

        /* Monograph Oversized Editorial Hero */
        .mono-hero { padding: 72px 0 0; border-bottom: 1px solid var(--hairline); }
        .mono-hero-top { display: grid; grid-template-columns: 1.35fr 0.65fr; gap: 48px; align-items: end; padding-bottom: 52px; }
        .mono-hero h1 { font-size: clamp(3rem, 6.2vw, 5.6rem); line-height: 0.96; }
        .mono-hero h1 em { font-style: italic; color: var(--copper); font-weight: 500; }
        .mono-hero-side p { color: var(--muted); font-size: 0.98rem; margin-bottom: 24px; }
        .btn-copper {
            display: inline-flex; align-items: center; gap: 10px; padding: 14px 28px;
            background: var(--copper); color: #0A0D12; font-family: 'IBM Plex Mono', monospace;
            font-size: 12px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;
        }
        .mono-hero-frame {
            display: grid; grid-template-columns: 2fr 1fr; border-top: 1px solid var(--hairline);
        }
        .mono-hero-photo { height: 420px; overflow: hidden; border-right: 1px solid var(--hairline); }
        .mono-hero-photo img { width: 100%; height: 100%; object-fit: cover; filter: contrast(1.06); }
        .mono-hero-spec { padding: 36px 32px; display: flex; flex-direction: column; justify-content: space-between; }
        .spec-row { padding: 14px 0; border-bottom: 1px solid var(--hairline); display: flex; justify-content: space-between; font-size: 0.88rem; }
        .spec-row span { color: var(--muted); font-family: 'IBM Plex Mono', monospace; font-size: 11px; text-transform: uppercase; }

        /* Numbered Monograph Index (01..06) */
        .index-section { padding: 96px 0; border-bottom: 1px solid var(--hairline); }
        .index-head { display: flex; justify-content: space-between; align-items: end; margin-bottom: 44px; flex-wrap: wrap; gap: 16px; }
        .index-head h2 { font-size: clamp(2.2rem, 4vw, 3.6rem); line-height: 1; }
        .index-row {
            display: grid; grid-template-columns: 76px 1fr 1.3fr; gap: 24px; align-items: baseline;
            padding: 26px 0; border-top: 1px solid var(--hairline); transition: background 0.25s, padding-left 0.25s;
        }
        .index-row:last-child { border-bottom: 1px solid var(--hairline); }
        .index-row:hover { background: rgba(200,121,74,0.06); padding-left: 14px; }
        .index-num { font-family: 'IBM Plex Mono', monospace; font-size: 12px; color: var(--copper); }
        .index-row h3 { font-size: 1.7rem; }
        .index-row p { color: var(--muted); font-size: 0.94rem; }

        /* Asymmetric Editorial About */
        .editorial-about { padding: 96px 0; display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
        .editorial-about img { width: 100%; aspect-ratio: 4/3; object-fit: cover; border: 1px solid var(--hairline); }

        /* Closing Hairline CTA */
        .mono-cta {
            border-top: 1px solid var(--hairline); border-bottom: 1px solid var(--hairline);
            padding: 84px 0; text-align: center; background: var(--surface);
        }
        .mono-cta h2 { font-size: clamp(2.4rem, 4.5vw, 4rem); margin: 14px 0 22px; }
        .mono-footer { padding: 34px 0; font-family: 'IBM Plex Mono', monospace; font-size: 11px; color: var(--muted); }
        .mono-footer .wrap { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }

        @media (max-width: 900px) {
            .mono-header-grid { grid-template-columns: 1fr auto; }
            .mono-header-grid .mono-code { display: none; }
            .mono-hero-top, .mono-hero-frame, .index-row, .editorial-about { grid-template-columns: 1fr; }
            .mono-hero-photo { height: 280px; border-right: none; border-bottom: 1px solid var(--hairline); }
        }
    </style>
</head>
<body class="skill-model" data-skill="site-direcao-de-arte" data-model="skill-artdirection-executive">
    <header class="mono-header">
        <div class="wrap mono-header-grid">
            <span class="mono-code">{{ $niche }}</span>
            <a href="#inicio" class="mono-title">{{ $brand }}</a>
            <a href="{{ $whatsapp }}" target="_blank" class="mono-cta-link">{{ $c['HERO_BTN_1'] ?? 'Contato' }} ↗</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="mono-hero" id="inicio">
        <div class="wrap mono-hero-top">
            <h1>{{ $c['HERO_TITULO'] ?? "Direção e autoridade em {$niche}" }}</h1>
            <div class="mono-hero-side">
                <p>{{ $c['HERO_PARAGRAFO'] ?? "A {$brand} constrói presença, clareza e entrega de alto padrão em {$niche}." }}</p>
                <a href="{{ $whatsapp }}" target="_blank" class="btn-copper">{{ $c['HERO_BTN_1'] ?? 'Iniciar conversa' }} →</a>
            </div>
        </div>
        <div class="wrap">
            <div class="mono-hero-frame">
                <div class="mono-hero-photo">
                    <img src="{{ $heroImg }}" alt="{{ $brand }}">
                </div>
                <div class="mono-hero-spec">
                    <div>
                        <span class="mono-code" style="color:var(--copper);">ESPECIFICAÇÃO</span>
                        <div class="spec-row"><span>Especialidade</span><strong>{{ $niche }}</strong></div>
                        <div class="spec-row"><span>Formato</span><strong>Atendimento Consultivo</strong></div>
                        <div class="spec-row"><span>Contato</span><strong>{{ $c['TELEFONE'] ?? 'WhatsApp Direto' }}</strong></div>
                    </div>
                    <p style="font-size:0.85rem; color:var(--muted); margin-top:20px;">{{ $c['ENDERECO'] ?? '' }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="index-section" id="servicos">
        <div class="wrap">
            <div class="index-head">
                <div>
                    <span class="mono-code" style="color:var(--copper);">ÍNDICE DE SOLUÇÕES</span>
                    <h2>{{ $c['SERVICOS_TITULO'] ?? "Áreas de atuação" }}</h2>
                </div>
                <span class="mono-code">01 — 06</span>
            </div>
            @foreach($indexItems as $item)
                <div class="index-row">
                    <span class="index-num">{{ $item['num'] }}</span>
                    <h3>{{ $item['titulo'] }}</h3>
                    <p>{{ $item['texto'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- AI-SECTION:sobre:start -->
    <section class="wrap editorial-about" id="sobre">
        <div>
            <span class="mono-code" style="color:var(--copper); display:block; margin-bottom:14px;">SOBRE A MARCA</span>
            <h2 style="font-size: clamp(2rem, 3.6vw, 3.2rem); margin-bottom: 18px;">{{ $c['SOBRE_TITULO'] ?? "Por que escolher a {$brand}" }}</h2>
            <p style="color:var(--muted); margin-bottom:16px;">{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
            <p style="color:var(--muted);">{{ $c['SOBRE_PARAGRAFO_2'] ?? '' }}</p>
        </div>
        <img src="{{ $aboutImg }}" alt="{{ $brand }}">
    </section>

    <!-- AI-SECTION:contato:start -->
    <section class="mono-cta" id="contato">
        <div class="wrap">
            <span class="mono-code" style="color:var(--copper);">ATENDIMENTO DIRETO</span>
            <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Fale com a {$brand}" }}</h2>
            <p style="color:var(--muted); max-width:560px; margin:0 auto 28px;">{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-copper">{{ $c['CTA_FINAL_BTN'] ?? 'SOLICITAR ATENDIMENTO' }} →</a>
        </div>
    </section>

    <footer class="mono-footer">
        <div class="wrap">
            <span>© {{ date('Y') }} {{ mb_strtoupper($brand, 'UTF-8') }}</span>
            <span>{{ $niche }}</span>
        </div>
    </footer>
</body>
</html>
