{{-- Skill model: Scrub · Crimson Noir | skill: cinematic-scrub-landing | architecture: mouse-scrub-5-beats --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Sua Marca');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Experiência Exclusiva');
    $accent = $c['PRIMARY_COLOR'] ?? '#E05A5A';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $aboutImg = $c['MEDIA_ABOUT_IMAGE'] ?? $c['ABOUT_IMAGE'] ?? $heroImg;
    $videoUrl = $c['MEDIA_HERO_VIDEO_URL'] ?? $c['VIDEO_HERO_URL'] ?? null;
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';
    $registro = trim((string) ($c['REGISTRO_PROFISSIONAL'] ?? ''));

    $services = [];
    for ($i = 1; $i <= 3; $i++) {
        $services[] = [
            'num' => '0'.$i,
            'titulo' => $c["SERVICO_CARD_{$i}_TITULO"] ?? "Pilar 0{$i} em {$niche}",
            'texto' => $c["SERVICO_CARD_{$i}_TEXTO"] ?? "Entrega pensada nos mínimos detalhes para transformar a experiência em {$niche}.",
        ];
    }

    $process = [];
    for ($i = 1; $i <= 4; $i++) {
        $t = trim((string) ($c["PROCESSO_PASSO_{$i}_TITULO"] ?? ''));
        $d = trim((string) ($c["PROCESSO_PASSO_{$i}_TEXTO"] ?? ''));
        if ($t !== '') {
            $process[] = ['titulo' => $t, 'texto' => $d];
        }
    }
    if (empty($process)) {
        $process = [
            ['titulo' => 'Desejo & Contexto', 'texto' => 'Mapeamos o que torna a sua necessidade única antes de qualquer proposta.'],
            ['titulo' => 'Direção & Prova', 'texto' => 'Definimos estética, clareza e método sem promessas genéricas.'],
            ['titulo' => 'Execução Precisa', 'texto' => 'Cada etapa é conduzida com acompanhamento próximo e transparente.'],
            ['titulo' => 'Entrega & Continuidade', 'texto' => 'Resultado concreto pronto para sustentar o próximo nível.'],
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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,700;1,9..144,400&family=Space+Grotesk:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --accent: {{ $accent }};
            --noir: #090607;
            --noir-2: #140D0F;
            --ivory: #F6F1EA;
            --ivory-ink: #171214;
            --muted-dark: #B5A7AA;
            --muted-light: #5C4E52;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Space Grotesk', sans-serif; background: var(--noir); color: #F7F2F0; overflow-x: clip; line-height: 1.6; }
        h1, h2, h3 { font-family: 'Fraunces', Georgia, serif; letter-spacing: -0.025em; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1220px; margin: 0 auto; padding: 0 28px; }

        /* Top minimal nav */
        .scrub-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 60;
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 32px; background: linear-gradient(180deg, rgba(9,6,7,0.86), transparent);
        }
        .scrub-brand { font-family: 'Space Mono', monospace; font-size: 12px; letter-spacing: 0.2em; text-transform: uppercase; font-weight: 700; }
        .scrub-nav-links { display: flex; gap: 26px; font-size: 13px; color: rgba(255,255,255,0.78); }
        .scrub-nav-cta {
            padding: 9px 18px; border-radius: 999px; background: var(--accent); color: #090607;
            font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em;
        }

        /* Signature Mouse-Scrub Hero */
        .scrub-hero {
            position: relative; min-height: 100vh; display: flex; align-items: flex-end;
            padding: 120px 0 72px; overflow: hidden; cursor: ew-resize;
        }
        .scrub-backdrop {
            position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none;
        }
        .scrub-backdrop img, .scrub-backdrop video {
            width: 112%; height: 112%; object-fit: cover; position: absolute; top: -6%; left: -6%;
            filter: brightness(0.46) contrast(1.08) saturate(1.1);
            transition: transform 0.12s linear; will-change: transform;
        }
        .scrub-vignette {
            position: absolute; inset: 0;
            background: radial-gradient(circle at var(--mx, 50%) 45%, rgba(224,90,90,0.22), rgba(9,6,7,0.86) 68%);
        }
        .scrub-hero-inner { position: relative; z-index: 2; width: 100%; }
        .scrub-kicker {
            font-family: 'Space Mono', monospace; font-size: 11px; letter-spacing: 0.22em;
            text-transform: uppercase; color: var(--accent); display: inline-block; margin-bottom: 18px;
        }
        .scrub-hero h1 { font-size: clamp(2.8rem, 6.2vw, 5.4rem); line-height: 0.98; max-width: 920px; margin-bottom: 22px; }
        .scrub-hero h1 em { font-style: italic; color: var(--accent); font-weight: 400; }
        .scrub-hero p { max-width: 560px; font-size: 1.08rem; color: rgba(247,242,240,0.82); margin-bottom: 30px; }
        .scrub-actions { display: flex; gap: 14px; flex-wrap: wrap; align-items: center; }
        .btn-scrub {
            padding: 15px 30px; border-radius: 999px; font-weight: 700; font-size: 13px;
            letter-spacing: 0.08em; text-transform: uppercase; display: inline-flex; align-items: center; gap: 10px;
        }
        .btn-scrub-primary { background: var(--accent); color: #090607; }
        .btn-scrub-ghost { border: 1px solid rgba(255,255,255,0.32); color: #fff; background: rgba(255,255,255,0.06); }

        /* Live Timeline Scrubber HUD */
        .scrub-hud {
            margin-top: 44px; padding-top: 18px; border-top: 1px solid rgba(255,255,255,0.16);
            display: flex; align-items: center; gap: 18px; font-family: 'Space Mono', monospace; font-size: 11px; color: rgba(255,255,255,0.7);
        }
        .scrub-track { flex: 1; height: 3px; background: rgba(255,255,255,0.18); position: relative; border-radius: 99px; overflow: hidden; }
        .scrub-fill { position: absolute; left: 0; top: 0; bottom: 0; width: 35%; background: var(--accent); transition: width 0.08s linear; }

        /* 5 Opaque Narrative Beats (each sits above fixed backdrop) */
        .beat { position: relative; z-index: 5; padding: 104px 0; }
        .beat-1 { background: #120B0D; color: #F7F2F0; border-top: 1px solid rgba(224,90,90,0.28); }
        .beat-2 { background: var(--ivory); color: var(--ivory-ink); }
        .beat-3 { background: #0B0809; color: #F7F2F0; }
        .beat-4 { background: #EFE8DE; color: var(--ivory-ink); }
        .beat-5 { background: linear-gradient(135deg, var(--accent), #8A2424); color: #090607; }

        .beat-tag {
            font-family: 'Space Mono', monospace; font-size: 11px; letter-spacing: 0.2em;
            text-transform: uppercase; opacity: 0.72; display: block; margin-bottom: 14px;
        }
        .beat h2 { font-size: clamp(2rem, 4.2vw, 3.6rem); line-height: 1.06; margin-bottom: 20px; }

        /* Beat 1: Editorial Manifesto Split */
        .manifesto-grid { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 56px; align-items: center; }
        .manifesto-quote { font-family: 'Fraunces', serif; font-size: clamp(1.5rem, 2.5vw, 2.2rem); line-height: 1.3; font-style: italic; color: #F7F2F0; }
        .manifesto-card { padding: 32px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.03); border-radius: 18px; }

        /* Beat 2: 3-Act Ivory Columns */
        .acts-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 44px; }
        .act-card {
            background: #FFFFFF; padding: 36px 28px; border-radius: 6px;
            border-top: 3px solid var(--ivory-ink); box-shadow: 0 20px 45px rgba(23,18,20,0.06);
        }
        .act-num { font-family: 'Space Mono', monospace; font-size: 12px; color: var(--accent); font-weight: 700; display: block; margin-bottom: 18px; }
        .act-card h3 { font-size: 1.45rem; margin-bottom: 12px; }
        .act-card p { font-size: 0.95rem; color: var(--muted-light); }

        /* Beat 3: Horizontal Process Strip */
        .process-strip { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-top: 42px; }
        .process-step { padding: 26px 22px; border-left: 2px solid var(--accent); background: rgba(255,255,255,0.03); }
        .process-step strong { display: block; font-family: 'Fraunces', serif; font-size: 1.25rem; margin: 8px 0; }
        .process-step p { font-size: 0.9rem; color: var(--muted-dark); }

        /* Beat 4: Asymmetric Story + Image */
        .story-grid { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 52px; align-items: center; }
        .story-frame { aspect-ratio: 4/5; overflow: hidden; border-radius: 8px; }
        .story-frame img { width: 100%; height: 100%; object-fit: cover; }

        /* Beat 5: Final Bold Action */
        .final-box { text-align: center; max-width: 780px; margin: 0 auto; }
        .final-box p { font-size: 1.1rem; margin-bottom: 28px; opacity: 0.9; }
        .btn-dark-solid { background: #090607; color: #F7F2F0; padding: 17px 38px; border-radius: 999px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; font-size: 13px; display: inline-block; }

        .scrub-footer { position: relative; z-index: 5; background: #050304; padding: 36px 0; font-size: 13px; color: var(--muted-dark); }
        .scrub-footer .wrap { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 14px; }

        @media (max-width: 900px) {
            .scrub-nav-links { display: none; }
            .manifesto-grid, .acts-grid, .process-strip, .story-grid { grid-template-columns: 1fr; }
            .scrub-hero { cursor: default; padding-top: 100px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .scrub-backdrop img, .scrub-backdrop video { transition: none; transform: none !important; }
        }
    </style>
</head>
<body class="skill-model" data-skill="cinematic-scrub-landing" data-model="skill-scrub-noir">
    <div class="scrub-backdrop" aria-hidden="true">
        @if($videoUrl)
            <video id="scrubMedia" src="{{ $videoUrl }}" poster="{{ $heroImg }}" muted playsinline preload="metadata"></video>
        @else
            <img id="scrubMedia" src="{{ $heroImg }}" alt="{{ $brand }}">
        @endif
        <div class="scrub-vignette" id="scrubVignette"></div>
    </div>

    <header class="scrub-nav">
        <a href="#inicio" class="scrub-brand">{{ $brand }}</a>
        <nav class="scrub-nav-links">
            <a href="#ato-1">Manifesto</a>
            <a href="#ato-2">Soluções</a>
            <a href="#ato-3">Jornada</a>
            <a href="#ato-4">Sobre</a>
        </nav>
        <a href="{{ $whatsapp }}" target="_blank" class="scrub-nav-cta">{{ $c['HERO_BTN_1'] ?? 'Conversar' }}</a>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="scrub-hero" id="inicio">
        <div class="wrap scrub-hero-inner">
            <span class="scrub-kicker">00 // {{ $c['HERO_TAG'] ?? $niche }}</span>
            <h1>{{ $c['HERO_TITULO'] ?? "Presença que prende o olhar em {$niche}" }}</h1>
            <p>{{ $c['HERO_PARAGRAFO'] ?? "A {$brand} transforma cada detalhe de {$niche} em uma experiência memorável, direta e orientada a resultado." }}</p>
            <div class="scrub-actions">
                <a href="{{ $whatsapp }}" target="_blank" class="btn-scrub btn-scrub-primary">{{ $c['HERO_BTN_1'] ?? 'Solicitar atendimento' }} →</a>
                <a href="#ato-2" class="btn-scrub btn-scrub-ghost">{{ $c['HERO_BTN_2'] ?? 'Explorar atos' }}</a>
            </div>
            <div class="scrub-hud">
                <span>MOUSE-SCRUB TIMELINE</span>
                <div class="scrub-track"><div class="scrub-fill" id="scrubFill"></div></div>
                <span id="scrubPct">35%</span>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:manifesto:start -->
    <section class="beat beat-1" id="ato-1">
        <div class="wrap manifesto-grid">
            <div>
                <span class="beat-tag">BEAT 01 // POSICIONAMENTO</span>
                <p class="manifesto-quote">“{{ $c['SOBRE_TITULO'] ?? "Em {$niche}, confiança se constrói nos primeiros segundos — com clareza, critério e execução impecável." }}”</p>
            </div>
            <div class="manifesto-card">
                <span class="beat-tag" style="color: var(--accent);">POR QUE A {{ mb_strtoupper($brand, 'UTF-8') }}</span>
                <p style="color: var(--muted-dark);">{{ $c['SOBRE_PARAGRAFO'] ?? "Unimos atendimento consultivo, rigor técnico e foco absoluto no resultado de cada cliente." }}</p>
                @if($registro !== '')
                    <p style="margin-top: 14px; font-family: 'Space Mono', monospace; font-size: 12px; color: var(--accent);">{{ $registro }}</p>
                @endif
            </div>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="beat beat-2" id="ato-2">
        <div class="wrap">
            <span class="beat-tag">BEAT 02 // {{ $c['SERVICOS_TAG'] ?? 'NOSSAS SOLUÇÕES' }}</span>
            <h2>{{ $c['SERVICOS_TITULO'] ?? "O que entregamos em {$niche}" }}</h2>
            <div class="acts-grid">
                @foreach($services as $svc)
                    <article class="act-card">
                        <span class="act-num">ATO {{ $svc['num'] }}</span>
                        <h3>{{ $svc['titulo'] }}</h3>
                        <p>{{ $svc['texto'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- AI-SECTION:processo:start -->
    <section class="beat beat-3" id="ato-3">
        <div class="wrap">
            <span class="beat-tag">BEAT 03 // MÉTODO EM 4 ATOS</span>
            <h2>{{ $c['PROCESSO_TITULO'] ?? 'Da primeira conversa ao resultado' }}</h2>
            <div class="process-strip">
                @foreach($process as $idx => $step)
                    <div class="process-step">
                        <span class="beat-tag" style="color: var(--accent); margin-bottom: 4px;">0{{ $idx + 1 }}</span>
                        <strong>{{ $step['titulo'] }}</strong>
                        <p>{{ $step['texto'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- AI-SECTION:sobre:start -->
    <section class="beat beat-4" id="ato-4">
        <div class="wrap story-grid">
            <div class="story-frame">
                <img src="{{ $aboutImg }}" alt="{{ $brand }}">
            </div>
            <div>
                <span class="beat-tag">BEAT 04 // ESSÊNCIA &amp; PROVA</span>
                <h2>{{ $c['DIFERENCIAIS_TITULO'] ?? "Feito sob medida pela {$brand}" }}</h2>
                <p style="color: var(--muted-light); margin-bottom: 18px;">{{ $c['SOBRE_PARAGRAFO_2'] ?? $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
                <p style="color: var(--muted-light); font-weight: 600;">{{ $c['ENDERECO'] ?? '' }}</p>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:contato:start -->
    <section class="beat beat-5" id="contato">
        <div class="wrap final-box">
            <span class="beat-tag" style="color: #090607;">BEAT 05 // AÇÃO IMEDIATA</span>
            <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Fale agora com a {$brand}" }}</h2>
            <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? "Solicite seu atendimento personalizado em {$niche}." }}</p>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-dark-solid">{{ $c['CTA_FINAL_BTN'] ?? 'INICIAR CONVERSA NO WHATSAPP' }}</a>
        </div>
    </section>

    <footer class="scrub-footer">
        <div class="wrap">
            <span>© {{ date('Y') }} {{ $brand }} · {{ $niche }}</span>
            <span>{{ $c['TELEFONE'] ?? '' }} @if(!empty($c['EMAIL'])) · {{ $c['EMAIL'] }} @endif</span>
        </div>
    </footer>

    <script>
        (function () {
            const hero = document.getElementById('inicio');
            const media = document.getElementById('scrubMedia');
            const fill = document.getElementById('scrubFill');
            const pct = document.getElementById('scrubPct');
            const vig = document.getElementById('scrubVignette');
            if (!hero || !media || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            hero.addEventListener('mousemove', function (e) {
                const r = hero.getBoundingClientRect();
                const ratio = Math.max(0, Math.min(1, (e.clientX - r.left) / Math.max(1, r.width)));
                const percent = Math.round(ratio * 100);
                if (fill) fill.style.width = percent + '%';
                if (pct) pct.textContent = percent + '%';
                if (vig) vig.style.setProperty('--mx', percent + '%');

                if (media.tagName === 'VIDEO' && media.duration && isFinite(media.duration)) {
                    media.currentTime = ratio * media.duration;
                } else {
                    const tx = (ratio - 0.5) * -42;
                    const scale = 1.04 + Math.abs(ratio - 0.5) * 0.08;
                    media.style.transform = `translate3d(${tx}px, 0, 0) scale(${scale})`;
                }
            });
        })();
    </script>
</body>
</html>
