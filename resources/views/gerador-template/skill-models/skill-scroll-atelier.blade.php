{{-- Skill model: Scroll · Atelier | skill: scroll-craft | architecture: dimensional-layered-sticky-story --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Atelier');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Serviços Especializados');
    $accent = $c['PRIMARY_COLOR'] ?? '#E7B26A';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $aboutImg = $c['MEDIA_ABOUT_IMAGE'] ?? $c['ABOUT_IMAGE'] ?? $heroImg;
    $servicesImg = $c['MEDIA_SERVICES_IMAGE'] ?? $c['SERVICES_IMAGE'] ?? $aboutImg;
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';

    $chapters = [];
    for ($i = 1; $i <= 4; $i++) {
        $chapters[] = [
            'num' => '0'.$i,
            'titulo' => $c["SERVICO_CARD_{$i}_TITULO"] ?? ($c["PROCESSO_PASSO_{$i}_TITULO"] ?? "Capítulo 0{$i}"),
            'texto' => $c["SERVICO_CARD_{$i}_TEXTO"] ?? ($c["PROCESSO_PASSO_{$i}_TEXTO"] ?? "Etapa conduzida com precisão pela {$brand} em {$niche}."),
            'img' => match ($i) { 1 => $heroImg, 2 => $aboutImg, 3 => $servicesImg, default => $heroImg },
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} · {{ $niche }}</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --bg: #0B0906;
            --bg-elev: #15110C;
            --gold: {{ $accent }};
            --ink: #F5EFE6;
            --muted: #A69A8A;
            --line: rgba(231, 178, 106, 0.22);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--ink); overflow-x: clip; line-height: 1.65; }
        h1, h2, h3 { font-family: 'Fraunces', Georgia, serif; font-weight: 500; letter-spacing: -0.02em; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1220px; margin: 0 auto; padding: 0 28px; }

        /* Scroll Progress Rail */
        .scroll-rail {
            position: fixed; right: 20px; top: 50%; transform: translateY(-50%);
            width: 3px; height: 140px; background: rgba(255,255,255,0.12); border-radius: 99px; z-index: 70;
        }
        .scroll-rail-fill { width: 100%; height: 0%; background: var(--gold); border-radius: 99px; }

        /* Header */
        .at-header {
            position: sticky; top: 0; z-index: 60; background: rgba(11,9,6,0.88);
            backdrop-filter: blur(14px); border-bottom: 1px solid var(--line);
        }
        .at-header-inner { height: 74px; display: flex; align-items: center; justify-content: space-between; }
        .at-brand { font-family: 'Fraunces', serif; font-size: 1.25rem; letter-spacing: 0.02em; }
        .at-nav { display: flex; gap: 26px; font-size: 0.88rem; color: var(--muted); }
        .at-btn {
            padding: 10px 22px; border-radius: 999px; background: var(--gold); color: #0B0906;
            font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 8px;
        }

        /* Dimensional Layered Hero */
        .layered-hero {
            position: relative; min-height: 92vh; display: grid; place-items: center;
            padding: 72px 0 96px; overflow: hidden;
        }
        .plane-bg {
            position: absolute; inset: -8% 0; z-index: 0;
            background: radial-gradient(circle at 70% 30%, rgba(231,178,106,0.16), transparent 55%);
        }
        .layered-grid { position: relative; z-index: 2; display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 56px; align-items: center; }
        .mono-tag { font-family: 'JetBrains Mono', monospace; font-size: 11px; letter-spacing: 0.18em; text-transform: uppercase; color: var(--gold); margin-bottom: 18px; display: block; }
        .layered-hero h1 { font-size: clamp(2.5rem, 4.8vw, 4.4rem); line-height: 1.04; margin-bottom: 20px; }
        .layered-hero p { color: var(--muted); font-size: 1.05rem; max-width: 520px; margin-bottom: 30px; }

        .depth-stack { position: relative; height: 470px; }
        .depth-card-back {
            position: absolute; top: 0; right: 0; width: 82%; height: 390px;
            border-radius: 22px; overflow: hidden; border: 1px solid var(--line);
            box-shadow: 0 30px 80px rgba(0,0,0,0.65);
        }
        .depth-card-back img { width: 100%; height: 100%; object-fit: cover; }
        .depth-card-front {
            position: absolute; bottom: 0; left: 0; width: 62%; padding: 22px 24px;
            background: rgba(21,17,12,0.92); backdrop-filter: blur(16px);
            border: 1px solid var(--line); border-radius: 18px;
        }
        .depth-card-front strong { display: block; font-family: 'Fraunces', serif; font-size: 1.25rem; color: var(--gold); margin-bottom: 4px; }
        .depth-card-front span { font-size: 0.85rem; color: var(--muted); }

        /* Signature Sticky Scrollytelling Section */
        .sticky-story { padding: 110px 0; border-top: 1px solid var(--line); }
        .sticky-grid { display: grid; grid-template-columns: 0.95fr 1.05fr; gap: 64px; align-items: start; }
        .sticky-stage {
            position: sticky; top: 104px; border-radius: 24px; overflow: hidden;
            border: 1px solid var(--line); background: var(--bg-elev);
        }
        .sticky-stage-media { aspect-ratio: 4/4.3; overflow: hidden; position: relative; }
        .sticky-stage-media img { width: 100%; height: 100%; object-fit: cover; transition: opacity 0.35s ease, transform 0.5s ease; }
        .sticky-stage-meta {
            padding: 20px 24px; display: flex; justify-content: space-between; align-items: center;
            border-top: 1px solid var(--line);
        }
        .sticky-stage-num { font-family: 'JetBrains Mono', monospace; font-size: 12px; color: var(--gold); }

        .chapters-col { display: flex; flex-direction: column; gap: 28px; }
        .chapter-card {
            padding: 36px 32px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.02); transition: border-color 0.3s, background 0.3s;
        }
        .chapter-card.is-active { border-color: var(--gold); background: rgba(231,178,106,0.07); }
        .chapter-card h3 { font-size: 1.65rem; margin: 10px 0 12px; }
        .chapter-card p { color: var(--muted); }

        /* Closing Band */
        .at-cta {
            margin: 64px 0 96px; padding: 64px 42px; border-radius: 28px;
            background: linear-gradient(145deg, #1A140D, #0E0B08); border: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between; gap: 32px; flex-wrap: wrap;
        }
        .at-cta h2 { font-size: clamp(1.9rem, 3.4vw, 2.9rem); max-width: 620px; }

        .at-footer { border-top: 1px solid var(--line); padding: 34px 0; font-size: 0.85rem; color: var(--muted); }
        .at-footer .wrap { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 14px; }

        @media (max-width: 900px) {
            .at-nav, .scroll-rail { display: none; }
            .layered-grid, .sticky-grid { grid-template-columns: 1fr; }
            .sticky-stage { position: relative; top: 0; }
            .depth-stack { height: 360px; }
            .depth-card-back { width: 100%; height: 290px; }
            .depth-card-front { width: 88%; }
        }
    </style>
</head>
<body class="skill-model" data-skill="scroll-craft" data-model="skill-scroll-atelier">
    <div class="scroll-rail" aria-hidden="true"><div class="scroll-rail-fill" id="scrollRailFill"></div></div>

    <header class="at-header">
        <div class="wrap at-header-inner">
            <a href="#inicio" class="at-brand">{{ $brand }}</a>
            <nav class="at-nav">
                <a href="#jornada">Jornada</a>
                <a href="#sobre">Atelier</a>
                <a href="#contato">Contato</a>
            </nav>
            <a href="{{ $whatsapp }}" target="_blank" class="at-btn">{{ $c['HERO_BTN_1'] ?? 'Agendar conversa' }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="layered-hero" id="inicio">
        <div class="plane-bg"></div>
        <div class="wrap layered-grid">
            <div>
                <span class="mono-tag">{{ $c['HERO_TAG'] ?? "Scroll Craft · {$niche}" }}</span>
                <h1>{{ $c['HERO_TITULO'] ?? "Cada detalhe em {$niche}, conduzido como obra" }}</h1>
                <p>{{ $c['HERO_PARAGRAFO'] ?? "A {$brand} combina direção autoral, clareza e atendimento sob medida para entregar resultados consistentes." }}</p>
                <div style="display:flex; gap:14px; flex-wrap:wrap;">
                    <a href="{{ $whatsapp }}" target="_blank" class="at-btn" style="padding:14px 28px;">{{ $c['HERO_BTN_1'] ?? 'Solicitar atendimento' }} →</a>
                    <a href="#jornada" style="padding:14px 24px; border:1px solid var(--line); border-radius:999px; font-size:0.9rem;">Ver capítulos</a>
                </div>
            </div>
            <div class="depth-stack">
                <div class="depth-card-back" id="parallaxBack">
                    <img src="{{ $heroImg }}" alt="{{ $brand }}">
                </div>
                <div class="depth-card-front" id="parallaxFront">
                    <strong>{{ $c['HERO_BADGE_TITULO'] ?? 'Atendimento Sob Medida' }}</strong>
                    <span>{{ $c['HERO_BADGE_SUBTITULO'] ?? $niche }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="sticky-story" id="jornada">
        <div class="wrap">
            <span class="mono-tag">EXPERIÊNCIA EM CAPÍTULOS</span>
            <h2 style="font-size: clamp(2rem, 3.8vw, 3.2rem); margin-bottom: 44px;">{{ $c['SERVICOS_TITULO'] ?? "Como a {$brand} atua em {$niche}" }}</h2>
            <div class="sticky-grid">
                <div class="sticky-stage">
                    <div class="sticky-stage-media">
                        <img id="stickyStageImg" src="{{ $chapters[0]['img'] }}" alt="{{ $brand }}">
                    </div>
                    <div class="sticky-stage-meta">
                        <span class="sticky-stage-num" id="stickyStageNum">CAPÍTULO 01 / 04</span>
                        <span id="stickyStageLabel" style="font-size:0.88rem; color:var(--ink);">{{ $chapters[0]['titulo'] }}</span>
                    </div>
                </div>
                <div class="chapters-col" id="sobre">
                    @foreach($chapters as $idx => $ch)
                        <article class="chapter-card {{ $idx === 0 ? 'is-active' : '' }}" data-img="{{ $ch['img'] }}" data-num="CAPÍTULO {{ $ch['num'] }} / 04" data-label="{{ $ch['titulo'] }}">
                            <span class="mono-tag" style="margin-bottom:4px;">{{ $ch['num'] }}</span>
                            <h3>{{ $ch['titulo'] }}</h3>
                            <p>{{ $ch['texto'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:contato:start -->
    <section class="wrap" id="contato">
        <div class="at-cta">
            <div>
                <span class="mono-tag">PRÓXIMO PASSO</span>
                <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Converse diretamente com a {$brand}" }}</h2>
                <p style="color:var(--muted); margin-top:10px; max-width:560px;">{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
            </div>
            <a href="{{ $whatsapp }}" target="_blank" class="at-btn" style="padding:16px 32px;">{{ $c['CTA_FINAL_BTN'] ?? 'FALAR NO WHATSAPP' }}</a>
        </div>
    </section>

    <footer class="at-footer">
        <div class="wrap">
            <span>© {{ date('Y') }} {{ $brand }} · {{ $niche }}</span>
            <span>{{ $c['TELEFONE'] ?? '' }} @if(!empty($c['ENDERECO'])) · {{ $c['ENDERECO'] }} @endif</span>
        </div>
    </footer>

    <script>
        (function () {
            const rail = document.getElementById('scrollRailFill');
            const back = document.getElementById('parallaxBack');
            const front = document.getElementById('parallaxFront');
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            window.addEventListener('scroll', function () {
                const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
                if (rail) rail.style.height = Math.min(100, (window.scrollY / max) * 100) + '%';
                if (!reduced && window.scrollY < 900) {
                    if (back) back.style.transform = `translateY(${window.scrollY * 0.08}px)`;
                    if (front) front.style.transform = `translateY(${window.scrollY * -0.06}px)`;
                }
            }, { passive: true });

            const cards = document.querySelectorAll('.chapter-card');
            const stageImg = document.getElementById('stickyStageImg');
            const stageNum = document.getElementById('stickyStageNum');
            const stageLabel = document.getElementById('stickyStageLabel');
            if ('IntersectionObserver' in window && cards.length) {
                const io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        cards.forEach(c => c.classList.remove('is-active'));
                        entry.target.classList.add('is-active');
                        if (stageImg && entry.target.dataset.img) stageImg.src = entry.target.dataset.img;
                        if (stageNum) stageNum.textContent = entry.target.dataset.num || '';
                        if (stageLabel) stageLabel.textContent = entry.target.dataset.label || '';
                    });
                }, { rootMargin: '-35% 0px -45% 0px' });
                cards.forEach(c => io.observe(c));
            }
        })();
    </script>
</body>
</html>
