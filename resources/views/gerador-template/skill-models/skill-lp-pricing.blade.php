{{-- Skill model: LP Setor · Pricing Local | skill: lp-por-setor | architecture: anchored-3-tier-plans --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Serviços Locais');
    $accent = $c['PRIMARY_COLOR'] ?? '#C8794A';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';

    $plans = [
        [
            'tag' => 'Entrada',
            'name' => $c['SERVICO_CARD_1_TITULO'] ?? 'Plano Essencial',
            'desc' => $c['SERVICO_CARD_1_TEXTO'] ?? "Ideal para iniciar com segurança em {$niche}.",
            'featured' => false,
            'items' => [
                $c['BENEFICIO_1'] ?? 'Diagnóstico inicial completo',
                $c['BENEFICIO_2'] ?? "Atendimento dedicado em {$niche}",
                'Suporte direto via WhatsApp',
            ],
        ],
        [
            'tag' => 'Mais escolhido',
            'name' => $c['SERVICO_CARD_2_TITULO'] ?? 'Plano Recomendado',
            'desc' => $c['SERVICO_CARD_2_TEXTO'] ?? "Acompanhamento completo com prioridade na {$brand}.",
            'featured' => true,
            'items' => [
                'Tudo do Plano Essencial',
                $c['BENEFICIO_3'] ?? 'Execução prioritária com acompanhamento contínuo',
                $c['BENEFICIO_4'] ?? 'Plano personalizado para o seu objetivo',
                'Revisões e ajustes assistidos',
            ],
        ],
        [
            'tag' => 'Sob medida',
            'name' => $c['SERVICO_CARD_3_TITULO'] ?? 'Plano Completo',
            'desc' => $c['SERVICO_CARD_3_TEXTO'] ?? "Estrutura completa para demandas recorrentes em {$niche}.",
            'featured' => false,
            'items' => [
                'Tudo do Plano Recomendado',
                'Consultoria estratégica contínua',
                'Atendimento VIP e agenda flexível',
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — Planos e Soluções em {{ $niche }}</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --accent: {{ $accent }};
            --bg: #FFFDF8;
            --ink: #1C1917;
            --muted: #57534E;
            --line: #E7E5E4;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.6; overflow-x: clip; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.03em; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1160px; margin: 0 auto; padding: 0 24px; }

        .pr-header { background: rgba(255,253,248,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 50; }
        .pr-header .wrap { height: 72px; display: flex; justify-content: space-between; align-items: center; }
        .pr-brand { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.15rem; }
        .pr-btn {
            background: var(--accent); color: #fff; padding: 12px 24px; border-radius: 999px;
            font-weight: 700; font-size: 13.5px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        }

        .pr-hero { padding: 68px 0 56px; text-align: center; }
        .pr-badge {
            display: inline-block; padding: 6px 14px; border-radius: 999px;
            background: color-mix(in srgb, var(--accent) 14%, white); color: var(--accent);
            font-size: 12px; font-weight: 700; margin-bottom: 16px;
        }
        .pr-hero h1 { font-size: clamp(2.1rem, 4.2vw, 3.3rem); max-width: 780px; margin: 0 auto 14px; line-height: 1.08; }
        .pr-hero p { color: var(--muted); max-width: 600px; margin: 0 auto 28px; font-size: 1.04rem; }

        /* Anchored 3-Tier Plans */
        .plans-sec { padding: 12px 0 84px; }
        .plans-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; align-items: stretch; }
        .plan-card {
            background: #FFFFFF; border: 1px solid var(--line); border-radius: 24px; padding: 34px 28px;
            display: flex; flex-direction: column; justify-content: space-between; position: relative;
        }
        .plan-card.is-featured {
            background: #1C1917; color: #FAF8F5; border: 2px solid var(--accent);
            transform: translateY(-8px); box-shadow: 0 28px 64px rgba(28,25,23,0.18);
        }
        .plan-tag {
            display: inline-block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em;
            color: var(--accent); margin-bottom: 10px;
        }
        .plan-card h3 { font-size: 1.4rem; margin-bottom: 8px; }
        .plan-desc { font-size: 0.92rem; color: var(--muted); margin-bottom: 22px; }
        .plan-card.is-featured .plan-desc { color: #D6D3D1; }
        .plan-list { list-style: none; display: grid; gap: 11px; margin-bottom: 28px; font-size: 0.92rem; }
        .plan-list li { display: flex; gap: 9px; align-items: flex-start; }
        .plan-list .ok { color: var(--accent); font-weight: 800; }
        .plan-btn-outline {
            border: 1.5px solid var(--ink); color: var(--ink); padding: 12px 20px; border-radius: 999px;
            font-weight: 700; font-size: 13.5px; text-align: center; display: block;
        }

        /* Proof & Visual Strip */
        .pr-about { padding: 72px 0; border-top: 1px solid var(--line); background: #FFFFFF; }
        .pr-about-grid { display: grid; grid-template-columns: 0.95fr 1.05fr; gap: 48px; align-items: center; }
        .pr-about img { width: 100%; aspect-ratio: 4/3; object-fit: cover; border-radius: 20px; }

        .pr-footer { border-top: 1px solid var(--line); padding: 30px 0; font-size: 13px; color: var(--muted); }
        .pr-footer .wrap { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }

        @media (max-width: 900px) {
            .plans-grid, .pr-about-grid { grid-template-columns: 1fr; }
            .plan-card.is-featured { transform: none; }
        }
    </style>
</head>
<body class="skill-model" data-skill="lp-por-setor" data-model="skill-lp-pricing">
    <header class="pr-header">
        <div class="wrap">
            <span class="pr-brand">{{ $brand }}</span>
            <a href="{{ $whatsapp }}" target="_blank" class="pr-btn">{{ $c['HERO_BTN_1'] ?? 'Solicitar orçamento' }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="pr-hero">
        <div class="wrap">
            <span class="pr-badge">{{ $c['HERO_TAG'] ?? "Planos e pacotes em {$niche}" }}</span>
            <h1>{{ $c['HERO_TITULO'] ?? "Escolha o formato ideal em {$niche}" }}</h1>
            <p>{{ $c['HERO_PARAGRAFO'] ?? "Compare as opções de atendimento da {$brand} e solicite sua condição personalizada direto no WhatsApp." }}</p>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="plans-sec" id="planos">
        <div class="wrap">
            <div class="plans-grid">
                @foreach($plans as $plan)
                    <div class="plan-card {{ $plan['featured'] ? 'is-featured' : '' }}">
                        <div>
                            <span class="plan-tag">{{ $plan['tag'] }}</span>
                            <h3>{{ $plan['name'] }}</h3>
                            <p class="plan-desc">{{ $plan['desc'] }}</p>
                            <ul class="plan-list">
                                @foreach($plan['items'] as $it)
                                    <li><span class="ok">✓</span> <span>{{ $it }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        @if($plan['featured'])
                            <a href="{{ $whatsapp }}" target="_blank" class="pr-btn" style="width:100%;">Consultar este plano →</a>
                        @else
                            <a href="{{ $whatsapp }}" target="_blank" class="plan-btn-outline">Solicitar condição</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- AI-SECTION:sobre:start -->
    <section class="pr-about" id="sobre">
        <div class="wrap pr-about-grid">
            <img src="{{ $heroImg }}" alt="{{ $brand }}">
            <div>
                <span class="pr-badge">{{ $brand }}</span>
                <h2 style="font-size: clamp(1.8rem, 3vw, 2.5rem); margin-bottom: 14px;">{{ $c['SOBRE_TITULO'] ?? "Transparência do início ao fim" }}</h2>
                <p style="color:var(--muted); margin-bottom:22px;">{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" class="pr-btn">{{ $c['CTA_FINAL_BTN'] ?? 'FALAR COM ESPECIALISTA' }} →</a>
            </div>
        </div>
    </section>

    <footer class="pr-footer">
        <div class="wrap">
            <span>© {{ date('Y') }} {{ $brand }} · {{ $niche }}</span>
            <span>{{ $c['TELEFONE'] ?? '' }}</span>
        </div>
    </footer>
</body>
</html>
