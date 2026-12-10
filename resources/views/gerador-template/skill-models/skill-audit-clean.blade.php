{{-- Skill model: Auditoria · Clean Slate | skill: site-auditoria | architecture: wcag-aaa-clean-baseline --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Serviços Especializados');
    $accent = $c['PRIMARY_COLOR'] ?? '#334155';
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
    <style class="skill-model-skin">
        :root {
            --slate: {{ $accent }};
            --ink: #0F172A;
            --muted: #475569;
            --bg: #FFFFFF;
            --soft: #F8FAFC;
            --line: #CBD5E1;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; background: var(--bg); color: var(--ink); line-height: 1.65; }
        a { color: inherit; }
        a:focus-visible, button:focus-visible { outline: 3px solid var(--slate); outline-offset: 2px; }
        .wrap { max-width: 1080px; margin: 0 auto; padding: 0 24px; }
        .skip { position: absolute; left: -9999px; }
        .skip:focus { position: static; display: inline-block; padding: 8px 14px; background: var(--ink); color: #fff; }

        header { border-bottom: 2px solid var(--ink); background: #fff; }
        .hd { min-height: 68px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .hd-brand { font-weight: 800; font-size: 1.1rem; text-decoration: none; }
        .hd-nav { display: flex; gap: 20px; font-size: 0.92rem; }
        .hd-nav a { text-decoration: none; font-weight: 600; color: var(--muted); }
        .hd-nav a:hover { color: var(--ink); text-decoration: underline; }
        .btn-clean {
            display: inline-block; background: var(--ink); color: #fff; padding: 12px 22px;
            border-radius: 6px; font-weight: 700; text-decoration: none; font-size: 0.92rem;
        }

        .qa-hero { padding: 56px 0; border-bottom: 1px solid var(--line); }
        .qa-hero-grid { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 40px; align-items: center; }
        .qa-hero h1 { font-size: clamp(2rem, 3.6vw, 2.9rem); line-height: 1.15; margin: 10px 0 14px; }
        .qa-hero p { color: var(--muted); font-size: 1.02rem; margin-bottom: 22px; }
        .qa-hero img { width: 100%; aspect-ratio: 4/3; object-fit: cover; border-radius: 8px; border: 1px solid var(--line); }

        .qa-sec { padding: 56px 0; border-bottom: 1px solid var(--line); }
        .qa-table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        .qa-table th, .qa-table td { text-align: left; padding: 14px 16px; border-bottom: 1px solid var(--line); vertical-align: top; }
        .qa-table th { background: var(--soft); font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--muted); }

        .qa-cta { padding: 56px 0; background: var(--soft); text-align: center; }
        .qa-cta h2 { font-size: 1.9rem; margin-bottom: 10px; }
        .qa-cta p { color: var(--muted); max-width: 560px; margin: 0 auto 22px; }
        footer { padding: 26px 0; font-size: 0.88rem; color: var(--muted); }

        @media (max-width: 820px) {
            .hd-nav { display: none; }
            .qa-hero-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="skill-model" data-skill="site-auditoria" data-model="skill-audit-clean">
    <a class="skip" href="#conteudo">Pular para o conteúdo</a>
    <header>
        <div class="wrap hd">
            <a href="#conteudo" class="hd-brand">{{ $brand }}</a>
            <nav class="hd-nav" aria-label="Navegação principal">
                <a href="#servicos">Serviços</a>
                <a href="#sobre">Sobre</a>
                <a href="#contato">Contato</a>
            </nav>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-clean">{{ $c['HERO_BTN_1'] ?? 'Contato' }}</a>
        </div>
    </header>

    <main id="conteudo">
        <!-- AI-SECTION:hero:start -->
        <section class="qa-hero">
            <div class="wrap qa-hero-grid">
                <div>
                    <p style="font-size:0.82rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--slate);">{{ $niche }}</p>
                    <h1>{{ $c['HERO_TITULO'] ?? "Atendimento claro e confiável em {$niche}" }}</h1>
                    <p>{{ $c['HERO_PARAGRAFO'] ?? "A {$brand} entrega informação objetiva, acessibilidade e atendimento direto." }}</p>
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-clean">{{ $c['HERO_BTN_1'] ?? 'Solicitar atendimento' }}</a>
                </div>
                <img src="{{ $heroImg }}" alt="{{ $brand }} — {{ $niche }}">
            </div>
        </section>

        <!-- AI-SECTION:servicos:start -->
        <section class="qa-sec" id="servicos">
            <div class="wrap">
                <h2 style="font-size:1.75rem;">{{ $c['SERVICOS_TITULO'] ?? 'Escopo de serviços' }}</h2>
                <table class="qa-table">
                    <thead>
                        <tr><th>Serviço</th><th>Descrição</th></tr>
                    </thead>
                    <tbody>
                        @for($i = 1; $i <= 6; $i++)
                            <tr>
                                <td><strong>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Serviço 0{$i}" }}</strong></td>
                                <td style="color:var(--muted);">{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? "Atendimento especializado em {$niche}." }}</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </section>

        <!-- AI-SECTION:sobre:start -->
        <section class="qa-sec" id="sobre">
            <div class="wrap">
                <h2 style="font-size:1.75rem; margin-bottom:12px;">{{ $c['SOBRE_TITULO'] ?? "Sobre a {$brand}" }}</h2>
                <p style="color:var(--muted); max-width:740px;">{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
            </div>
        </section>

        <!-- AI-SECTION:contato:start -->
        <section class="qa-cta" id="contato">
            <div class="wrap">
                <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Fale com a {$brand}" }}</h2>
                <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-clean">{{ $c['CTA_FINAL_BTN'] ?? 'INICIAR ATENDIMENTO' }}</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap" style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">
            <span>© {{ date('Y') }} {{ $brand }} · {{ $niche }}</span>
            <span>{{ $c['TELEFONE'] ?? '' }} @if(!empty($c['EMAIL'])) · {{ $c['EMAIL'] }} @endif</span>
        </div>
    </footer>
</body>
</html>
