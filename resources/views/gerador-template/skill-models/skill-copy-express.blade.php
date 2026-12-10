{{-- Skill model: Copy · Oferta Express | skill: site-copy | architecture: direct-response-conversion-funnel --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Serviços Especializados');
    $accent = $c['PRIMARY_COLOR'] ?? '#F97316';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';

    $bullets = array_values(array_filter([
        $c['BENEFICIO_1'] ?? 'Diagnóstico objetivo antes de qualquer contratação',
        $c['BENEFICIO_2'] ?? "Atendimento especializado em {$niche}",
        $c['BENEFICIO_3'] ?? 'Execução rápida com acompanhamento transparente',
        $c['BENEFICIO_4'] ?? 'Foco total em resultado mensurável para você',
    ]));

    $faqs = [];
    for ($i = 1; $i <= 4; $i++) {
        $q = trim((string) ($c["FAQ_{$i}_PERGUNTA"] ?? ''));
        $a = trim((string) ($c["FAQ_{$i}_RESPOSTA"] ?? ''));
        if ($q !== '' && $a !== '') {
            $faqs[] = ['q' => $q, 'a' => $a];
        }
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --accent: {{ $accent }};
            --bg: #0B0D10;
            --card: #13171D;
            --border: rgba(255,255,255,0.1);
            --ink: #F8FAFC;
            --muted: #94A3B8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.6; overflow-x: clip; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.03em; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 0 22px; }

        /* Direct-Response Clarity Strip */
        .top-strip {
            background: var(--accent); color: #0B0D10; text-align: center;
            padding: 9px 16px; font-size: 12.5px; font-weight: 800; letter-spacing: 0.04em; text-transform: uppercase;
        }
        .dr-nav { border-bottom: 1px solid var(--border); padding: 16px 0; }
        .dr-nav .wrap { display: flex; justify-content: space-between; align-items: center; }
        .dr-brand { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.15rem; }

        .btn-dr {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            background: var(--accent); color: #0B0D10; font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; padding: 15px 28px; border-radius: 12px; font-size: 0.95rem;
            box-shadow: 0 14px 32px -10px color-mix(in srgb, var(--accent) 65%, transparent);
            transition: transform 0.2s ease;
        }
        .btn-dr:hover { transform: translateY(-2px); }

        /* Split High-Conversion Hero */
        .dr-hero { padding: 64px 0 76px; }
        .dr-hero-grid { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 44px; align-items: center; }
        .dr-pill {
            display: inline-block; padding: 6px 12px; border-radius: 8px;
            background: rgba(249,115,22,0.14); border: 1px solid rgba(249,115,22,0.35);
            color: var(--accent); font-size: 12px; font-weight: 700; margin-bottom: 16px;
        }
        .dr-hero h1 { font-size: clamp(2.1rem, 4.3vw, 3.5rem); line-height: 1.07; margin-bottom: 16px; }
        .dr-hero p { color: var(--muted); font-size: 1.05rem; margin-bottom: 22px; }
        .value-stack { list-style: none; display: grid; gap: 10px; margin-bottom: 28px; }
        .value-stack li { display: flex; align-items: flex-start; gap: 10px; font-size: 0.96rem; font-weight: 500; }
        .value-stack .ck { color: var(--accent); font-weight: 800; }

        .hero-box {
            border-radius: 20px; overflow: hidden; border: 1px solid var(--border);
            background: var(--card); box-shadow: 0 28px 70px rgba(0,0,0,0.55);
        }
        .hero-box img { width: 100%; aspect-ratio: 4/3.6; object-fit: cover; display: block; }
        .hero-box-foot { padding: 18px 20px; display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: var(--muted); }

        /* Comparison Block: Sem Estratégia vs Com a Marca */
        .compare-sec { padding: 72px 0; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); background: #0F1217; }
        .compare-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; margin-top: 32px; }
        .cmp-card { padding: 30px 26px; border-radius: 18px; border: 1px solid var(--border); background: var(--card); }
        .cmp-card.win { border-color: var(--accent); background: linear-gradient(180deg, rgba(249,115,22,0.10), var(--card)); }
        .cmp-card h3 { font-size: 1.25rem; margin-bottom: 16px; }
        .cmp-list { list-style: none; display: grid; gap: 11px; font-size: 0.93rem; color: var(--muted); }
        .cmp-card.win .cmp-list { color: var(--ink); }

        /* Deliverables Grid */
        .deliv-sec { padding: 80px 0; }
        .deliv-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-top: 34px; }
        .deliv-card { padding: 26px 22px; border-radius: 16px; background: var(--card); border: 1px solid var(--border); }
        .deliv-card h3 { font-size: 1.1rem; margin-bottom: 8px; }
        .deliv-card p { font-size: 0.9rem; color: var(--muted); }

        /* Objection-Crushing FAQ */
        .faq-sec { padding: 64px 0 84px; }
        .faq-stack { max-width: 820px; margin: 28px auto 0; display: grid; gap: 12px; }
        .faq-box { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 18px 22px; }
        .faq-box strong { display: block; font-size: 1rem; margin-bottom: 6px; }
        .faq-box p { font-size: 0.92rem; color: var(--muted); }

        /* Final Offer Box */
        .offer-cta {
            margin: 0 0 84px; padding: 52px 32px; border-radius: 22px; text-align: center;
            background: linear-gradient(135deg, rgba(249,115,22,0.18), #13171D);
            border: 1px solid var(--accent);
        }
        .offer-cta h2 { font-size: clamp(1.9rem, 3.6vw, 2.8rem); margin-bottom: 12px; }
        .offer-cta p { color: var(--muted); max-width: 560px; margin: 0 auto 24px; }

        .dr-footer { border-top: 1px solid var(--border); padding: 28px 0; font-size: 13px; color: var(--muted); text-align: center; }

        @media (max-width: 860px) {
            .dr-hero-grid, .compare-grid, .deliv-grid { grid-template-columns: 1fr; }
            .btn-dr { width: 100%; }
        }
    </style>
</head>
<body class="skill-model" data-skill="site-copy" data-model="skill-copy-express">
    <div class="top-strip">{{ $c['HERO_TAG'] ?? "ATENDIMENTO DIRETO EM {$niche} · RESPOSTA RÁPIDA NO WHATSAPP" }}</div>

    <header class="dr-nav">
        <div class="wrap">
            <span class="dr-brand">{{ $brand }}</span>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-dr" style="padding:10px 18px; font-size:12.5px;">{{ $c['HERO_BTN_1'] ?? 'Falar agora' }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="dr-hero">
        <div class="wrap dr-hero-grid">
            <div>
                <span class="dr-pill">{{ $niche }}</span>
                <h1>{{ $c['HERO_TITULO'] ?? "Resolva sua demanda em {$niche} com clareza e rapidez" }}</h1>
                <p>{{ $c['HERO_PARAGRAFO'] ?? "Atendimento direto da {$brand}, sem enrolação e com proposta clara desde o primeiro contato." }}</p>
                <ul class="value-stack">
                    @foreach($bullets as $b)
                        <li><span class="ck">✓</span> <span>{{ $b }}</span></li>
                    @endforeach
                </ul>
                <a href="{{ $whatsapp }}" target="_blank" class="btn-dr">{{ $c['HERO_BTN_1'] ?? 'QUERO SOLICITAR ATENDIMENTO' }} →</a>
            </div>
            <div class="hero-box">
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
                <div class="hero-box-foot">
                    <strong>{{ $brand }}</strong>
                    <span>{{ $c['TELEFONE'] ?? 'Atendimento via WhatsApp' }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:comparativo:start -->
    <section class="compare-sec">
        <div class="wrap">
            <h2 style="font-size: clamp(1.7rem, 3.2vw, 2.5rem); text-align:center;">Por que contratar com método faz diferença</h2>
            <div class="compare-grid">
                <div class="cmp-card">
                    <h3 style="color:#F87171;">✕ Abordagem genérica</h3>
                    <ul class="cmp-list">
                        <li>• Demora no retorno e falta de clareza sobre etapas</li>
                        <li>• Propostas padronizadas que ignoram o seu cenário real</li>
                        <li>• Ausência de acompanhamento após o primeiro contato</li>
                    </ul>
                </div>
                <div class="cmp-card win">
                    <h3 style="color:var(--accent);">✓ Com a {{ $brand }}</h3>
                    <ul class="cmp-list">
                        <li>✓ {{ $c['DIFERENCIAL_1_TITULO'] ?? 'Diagnóstico objetivo antes de começar' }}</li>
                        <li>✓ {{ $c['DIFERENCIAL_2_TITULO'] ?? 'Transparência em prazos e entregáveis' }}</li>
                        <li>✓ {{ $c['DIFERENCIAL_3_TITULO'] ?? 'Suporte ágil direto pelo WhatsApp' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="deliv-sec" id="servicos">
        <div class="wrap">
            <h2 style="font-size: clamp(1.7rem, 3.2vw, 2.5rem); text-align:center;">{{ $c['SERVICOS_TITULO'] ?? "Como podemos ajudar hoje" }}</h2>
            <div class="deliv-grid">
                @for($i = 1; $i <= 6; $i++)
                    <div class="deliv-card">
                        <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Solução 0{$i}" }}</h3>
                        <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? "Atendimento especializado em {$niche}." }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    @if(!empty($faqs))
    <!-- AI-SECTION:faq:start -->
    <section class="faq-sec" id="faq">
        <div class="wrap">
            <h2 style="font-size: clamp(1.7rem, 3vw, 2.4rem); text-align:center;">{{ $c['FAQ_TITULO'] ?? 'Dúvidas antes de chamar' }}</h2>
            <div class="faq-stack">
                @foreach($faqs as $f)
                    <div class="faq-box">
                        <strong>{{ $f['q'] }}</strong>
                        <p>{{ $f['a'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- AI-SECTION:contato:start -->
    <section class="wrap" id="contato">
        <div class="offer-cta">
            <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Pronto para dar o próximo passo?" }}</h2>
            <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? "Chame a equipe da {$brand} no WhatsApp e receba um direcionamento claro." }}</p>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-dr">{{ $c['CTA_FINAL_BTN'] ?? 'INICIAR ATENDIMENTO NO WHATSAPP' }} →</a>
        </div>
    </section>

    <footer class="dr-footer">
        <div class="wrap">© {{ date('Y') }} {{ $brand }} · {{ $niche }}</div>
    </footer>
</body>
</html>
