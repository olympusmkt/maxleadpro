{{-- Skill model: Briefing · Atelier | skill: site-briefing | architecture: executive-scope-blueprint --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Serviços Especializados');
    $accent = $c['PRIMARY_COLOR'] ?? '#2F6F68';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';

    $phases = [];
    for ($i = 1; $i <= 4; $i++) {
        $phases[] = [
            'num' => '0'.$i,
            'titulo' => $c["PROCESSO_PASSO_{$i}_TITULO"] ?? match ($i) {
                1 => 'Briefing & Diagnóstico',
                2 => 'Definição de Escopo',
                3 => 'Execução Estruturada',
                default => 'Entrega & Acompanhamento',
            },
            'texto' => $c["PROCESSO_PASSO_{$i}_TEXTO"] ?? "Etapa conduzida com critérios claros e alinhamento direto com a {$brand}.",
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — Escopo &amp; Atendimento em {{ $niche }}</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=IBM+Plex+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --pine: {{ $accent }};
            --paper: #FAF8F5;
            --white: #FFFFFF;
            --ink: #16201E;
            --muted: #52615E;
            --line: #DFDBD2;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--paper); color: var(--ink); line-height: 1.6; overflow-x: clip; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
        .mono { font-family: 'IBM Plex Mono', monospace; font-size: 11px; letter-spacing: 0.14em; text-transform: uppercase; }

        .bp-header { background: var(--white); border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 50; }
        .bp-header .wrap { height: 70px; display: flex; justify-content: space-between; align-items: center; }
        .bp-logo { font-weight: 700; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; }
        .bp-dot { width: 10px; height: 10px; border-radius: 3px; background: var(--pine); }
        .bp-nav { display: flex; gap: 24px; font-size: 14px; color: var(--muted); }
        .btn-pine {
            background: var(--pine); color: #fff; padding: 11px 22px; border-radius: 10px;
            font-weight: 700; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px;
        }

        /* Blueprint Summary Hero */
        .bp-hero { padding: 64px 0 72px; border-bottom: 1px solid var(--line); }
        .bp-hero-grid { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 48px; align-items: center; }
        .bp-hero h1 { font-size: clamp(2.1rem, 3.8vw, 3.2rem); line-height: 1.1; margin: 14px 0 18px; letter-spacing: -0.025em; }
        .bp-hero p { color: var(--muted); font-size: 1.03rem; margin-bottom: 24px; }
        .scope-chips { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 26px; }
        .scope-chip { background: var(--white); border: 1px solid var(--line); padding: 7px 13px; border-radius: 8px; font-size: 12.5px; font-weight: 500; }

        .blueprint-card {
            background: var(--white); border: 1px solid var(--line); border-radius: 18px; overflow: hidden;
            box-shadow: 0 22px 50px rgba(22,32,30,0.06);
        }
        .blueprint-card-bar {
            padding: 12px 18px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between;
            background: #F4F1EA; color: var(--muted);
        }
        .blueprint-card img { width: 100%; aspect-ratio: 16/10; object-fit: cover; display: block; }
        .blueprint-card-meta { padding: 18px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 13px; }
        .blueprint-card-meta strong { display: block; color: var(--pine); font-size: 14px; }

        /* 4-Phase Roadmap */
        .bp-roadmap { padding: 80px 0; }
        .roadmap-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-top: 32px; }
        .phase-card { background: var(--white); border: 1px solid var(--line); border-radius: 14px; padding: 24px 20px; }
        .phase-num { color: var(--pine); font-weight: 600; margin-bottom: 12px; display: block; }
        .phase-card h3 { font-size: 1.08rem; margin-bottom: 8px; }
        .phase-card p { font-size: 0.9rem; color: var(--muted); }

        /* Deliverables Matrix */
        .bp-matrix { padding: 72px 0; background: var(--white); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .matrix-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-top: 32px; }
        .matrix-item { padding: 22px; border: 1px solid var(--line); border-radius: 12px; background: var(--paper); }
        .matrix-item h3 { font-size: 1.05rem; margin-bottom: 6px; color: var(--pine); }
        .matrix-item p { font-size: 0.9rem; color: var(--muted); }

        /* Acceptance / CTA */
        .bp-cta { padding: 72px 0; }
        .bp-cta-box {
            background: var(--ink); color: #FAF8F5; border-radius: 20px; padding: 52px 38px;
            display: flex; justify-content: space-between; align-items: center; gap: 28px; flex-wrap: wrap;
        }
        .bp-cta-box h2 { font-size: clamp(1.8rem, 3vw, 2.5rem); max-width: 560px; }
        .bp-footer { border-top: 1px solid var(--line); padding: 28px 0; font-size: 13px; color: var(--muted); }
        .bp-footer .wrap { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }

        @media (max-width: 900px) {
            .bp-nav { display: none; }
            .bp-hero-grid, .roadmap-grid, .matrix-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model" data-skill="site-briefing" data-model="skill-briefing-atelier">
    <header class="bp-header">
        <div class="wrap">
            <a href="#inicio" class="bp-logo"><span class="bp-dot"></span> {{ $brand }}</a>
            <nav class="bp-nav">
                <a href="#etapas">Etapas</a>
                <a href="#entregaveis">Entregáveis</a>
                <a href="#contato">Briefing</a>
            </nav>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-pine">{{ $c['HERO_BTN_1'] ?? 'Iniciar briefing' }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="bp-hero" id="inicio">
        <div class="wrap bp-hero-grid">
            <div>
                <span class="mono" style="color:var(--pine);">ESCOPO &amp; CLAREZA · {{ $niche }}</span>
                <h1>{{ $c['HERO_TITULO'] ?? "Planejamento e execução sob medida em {$niche}" }}</h1>
                <p>{{ $c['HERO_PARAGRAFO'] ?? "Transformamos sua demanda em um plano claro, com etapas definidas e acompanhamento próximo da {$brand}." }}</p>
                <div class="scope-chips">
                    <span class="scope-chip">✓ Escopo transparente</span>
                    <span class="scope-chip">✓ Critérios claros</span>
                    <span class="scope-chip">✓ Contato direto</span>
                </div>
                <a href="{{ $whatsapp }}" target="_blank" class="btn-pine" style="padding:14px 28px;">{{ $c['HERO_BTN_1'] ?? 'Solicitar proposta' }} →</a>
            </div>
            <div class="blueprint-card">
                <div class="blueprint-card-bar mono">
                    <span>BRIEFING // {{ mb_strtoupper($brand, 'UTF-8') }}</span>
                    <span>ATIVO</span>
                </div>
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
                <div class="blueprint-card-meta">
                    <div><span>Especialidade</span><strong>{{ $niche }}</strong></div>
                    <div><span>Atendimento</span><strong>{{ $c['TELEFONE'] ?? 'Online & Presencial' }}</strong></div>
                </div>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:processo:start -->
    <section class="bp-roadmap" id="etapas">
        <div class="wrap">
            <span class="mono" style="color:var(--pine);">FLUXO DE TRABALHO</span>
            <h2 style="font-size: clamp(1.8rem, 3vw, 2.5rem); margin-top:8px;">Como estruturamos cada entrega</h2>
            <div class="roadmap-grid">
                @foreach($phases as $p)
                    <div class="phase-card">
                        <span class="mono phase-num">FASE {{ $p['num'] }}</span>
                        <h3>{{ $p['titulo'] }}</h3>
                        <p>{{ $p['texto'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="bp-matrix" id="entregaveis">
        <div class="wrap">
            <span class="mono" style="color:var(--pine);">MATRIZ DE ENTREGÁVEIS</span>
            <h2 style="font-size: clamp(1.8rem, 3vw, 2.5rem); margin-top:8px;">{{ $c['SERVICOS_TITULO'] ?? "Soluções em {$niche}" }}</h2>
            <div class="matrix-grid">
                @for($i = 1; $i <= 6; $i++)
                    <div class="matrix-item">
                        <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Entregável 0{$i}" }}</h3>
                        <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? "Atendimento especializado em {$niche}." }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- AI-SECTION:contato:start -->
    <section class="bp-cta" id="contato">
        <div class="wrap">
            <div class="bp-cta-box">
                <div>
                    <span class="mono" style="color:#9BE0D8;">ALINHAMENTO INICIAL</span>
                    <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Envie seu briefing para a {$brand}" }}</h2>
                    <p style="color:#B7C4C1; margin-top:8px;">{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
                </div>
                <a href="{{ $whatsapp }}" target="_blank" class="btn-pine" style="padding:15px 30px;">{{ $c['CTA_FINAL_BTN'] ?? 'FALAR NO WHATSAPP' }} →</a>
            </div>
        </div>
    </section>

    <footer class="bp-footer">
        <div class="wrap">
            <span>© {{ date('Y') }} {{ $brand }} · {{ $niche }}</span>
            <span>{{ $c['ENDERECO'] ?? '' }}</span>
        </div>
    </footer>
</body>
</html>
