{{-- Skill model: LP Setor · Clinical Calm | skill: lp-por-setor | architecture: humanized-clinic-trust --}}
@php
    $c = $copyData ?? $copy ?? [];
    $brand = $c['NOME_EMPRESA'] ?? ($lead?->name ?? 'Clínica');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead?->niche ?? 'Saúde & Bem-estar');
    $accent = $c['PRIMARY_COLOR'] ?? '#0D9488';
    $heroImg = $c['MEDIA_HERO_IMAGE'] ?? $c['HERO_IMAGE'] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg');
    $aboutImg = $c['MEDIA_ABOUT_IMAGE'] ?? $c['ABOUT_IMAGE'] ?? $heroImg;
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';
    $registro = trim((string) ($c['REGISTRO_PROFISSIONAL'] ?? ''));
    if (in_array(mb_strtolower($registro), ['', 'atendimento certificado'], true)) {
        $registro = '';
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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --teal: {{ $accent }};
            --teal-soft: color-mix(in srgb, var(--teal) 10%, #FFFFFF);
            --ivory: #F8FAF9;
            --ink: #132A27;
            --muted: #4E6663;
            --line: #DDE8E6;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #FFFFFF; color: var(--ink); line-height: 1.65; overflow-x: clip; }
        h1, h2, h3 { font-family: 'Fraunces', Georgia, serif; font-weight: 600; letter-spacing: -0.02em; }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1160px; margin: 0 auto; padding: 0 24px; }

        .cl-header { position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); }
        .cl-header .wrap { height: 74px; display: flex; justify-content: space-between; align-items: center; }
        .cl-brand { font-family: 'Fraunces', serif; font-size: 1.25rem; font-weight: 600; color: var(--ink); }
        .cl-nav { display: flex; gap: 24px; font-size: 0.9rem; color: var(--muted); }
        .btn-teal {
            background: var(--teal); color: #fff; padding: 12px 24px; border-radius: 999px;
            font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px;
        }

        /* Soft Centered-Split Hero */
        .cl-hero { padding: 68px 0 80px; background: linear-gradient(180deg, var(--ivory) 0%, #FFFFFF 100%); }
        .cl-hero-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 52px; align-items: center; }
        .cl-pill { display: inline-block; padding: 6px 14px; border-radius: 999px; background: var(--teal-soft); color: var(--teal); font-size: 12.5px; font-weight: 700; margin-bottom: 16px; }
        .cl-hero h1 { font-size: clamp(2.1rem, 4vw, 3.2rem); line-height: 1.12; margin-bottom: 16px; }
        .cl-hero p { color: var(--muted); font-size: 1.03rem; margin-bottom: 26px; }
        .cl-hero-photo { position: relative; }
        .cl-hero-photo img { width: 100%; aspect-ratio: 4/4.2; object-fit: cover; border-radius: 36px 36px 120px 36px; box-shadow: 0 28px 60px rgba(19,42,39,0.12); }
        .cl-cred-card {
            position: absolute; left: -18px; bottom: 24px; background: #fff; padding: 16px 20px;
            border-radius: 18px; border: 1px solid var(--line); box-shadow: 0 18px 40px rgba(19,42,39,0.1);
        }
        .cl-cred-card strong { display: block; font-size: 0.95rem; color: var(--teal); }
        .cl-cred-card span { font-size: 0.82rem; color: var(--muted); }

        /* Patient Care Journey Ribbon */
        .journey-sec { padding: 72px 0; background: var(--ivory); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .journey-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-top: 30px; }
        .journey-step { background: #fff; border: 1px solid var(--line); border-radius: 20px; padding: 24px 20px; }
        .journey-num {
            width: 34px; height: 34px; border-radius: 50%; background: var(--teal-soft); color: var(--teal);
            display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; margin-bottom: 12px;
        }
        .journey-step h3 { font-size: 1.1rem; margin-bottom: 6px; }
        .journey-step p { font-size: 0.88rem; color: var(--muted); }

        /* Treatments Soft Cards */
        .treat-sec { padding: 80px 0; }
        .treat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 34px; }
        .treat-card { padding: 28px 24px; border-radius: 22px; background: var(--ivory); border: 1px solid var(--line); }
        .treat-card h3 { font-size: 1.2rem; margin-bottom: 8px; }
        .treat-card p { font-size: 0.92rem; color: var(--muted); }

        /* Specialist About */
        .spec-sec { padding: 64px 0 84px; }
        .spec-box {
            display: grid; grid-template-columns: 0.85fr 1.15fr; gap: 44px; align-items: center;
            background: var(--ivory); border: 1px solid var(--line); border-radius: 28px; padding: 36px;
        }
        .spec-box img { width: 100%; aspect-ratio: 4/4; object-fit: cover; border-radius: 22px; }

        .cl-footer { border-top: 1px solid var(--line); padding: 30px 0; font-size: 13px; color: var(--muted); }
        .cl-footer .wrap { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }

        @media (max-width: 900px) {
            .cl-nav { display: none; }
            .cl-hero-grid, .journey-grid, .treat-grid, .spec-box { grid-template-columns: 1fr; }
            .cl-cred-card { position: static; margin-top: 14px; }
        }
    </style>
</head>
<body class="skill-model" data-skill="lp-por-setor" data-model="skill-lp-clinic">
    <header class="cl-header">
        <div class="wrap">
            <a href="#inicio" class="cl-brand">{{ $brand }}</a>
            <nav class="cl-nav">
                <a href="#jornada">Atendimento</a>
                <a href="#tratamentos">Especialidades</a>
                <a href="#sobre">Sobre</a>
            </nav>
            <a href="{{ $whatsapp }}" target="_blank" class="btn-teal">{{ $c['HERO_BTN_1'] ?? 'Agendar consulta' }}</a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="cl-hero" id="inicio">
        <div class="wrap cl-hero-grid">
            <div>
                <span class="cl-pill">{{ $c['HERO_TAG'] ?? "Cuidado humanizado · {$niche}" }}</span>
                <h1>{{ $c['HERO_TITULO'] ?? "Acolhimento e excelência clínica em {$niche}" }}</h1>
                <p>{{ $c['HERO_PARAGRAFO'] ?? "Na {$brand}, cada atendimento é planejado com escuta atenta, clareza e foco no seu bem-estar." }}</p>
                <a href="{{ $whatsapp }}" target="_blank" class="btn-teal" style="padding:14px 28px;">{{ $c['HERO_BTN_1'] ?? 'Agendar avaliação' }} →</a>
            </div>
            <div class="cl-hero-photo">
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
                <div class="cl-cred-card">
                    <strong>{{ $registro !== '' ? $registro : $brand }}</strong>
                    <span>{{ $niche }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:processo:start -->
    <section class="journey-sec" id="jornada">
        <div class="wrap">
            <span class="cl-pill">JORNADA DO PACIENTE</span>
            <h2 style="font-size: clamp(1.8rem, 3vw, 2.5rem);">Como funciona seu atendimento</h2>
            <div class="journey-grid">
                @for($i = 1; $i <= 4; $i++)
                    <div class="journey-step">
                        <span class="journey-num">{{ $i }}</span>
                        <h3>{{ $c["PROCESSO_PASSO_{$i}_TITULO"] ?? "Etapa 0{$i}" }}</h3>
                        <p>{{ $c["PROCESSO_PASSO_{$i}_TEXTO"] ?? "Condução acolhedora e transparente em cada etapa." }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="treat-sec" id="tratamentos">
        <div class="wrap">
            <span class="cl-pill">{{ $c['SERVICOS_TAG'] ?? 'ESPECIALIDADES' }}</span>
            <h2 style="font-size: clamp(1.8rem, 3vw, 2.5rem);">{{ $c['SERVICOS_TITULO'] ?? "Tratamentos e cuidados" }}</h2>
            <div class="treat-grid">
                @for($i = 1; $i <= 6; $i++)
                    <div class="treat-card">
                        <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Atendimento 0{$i}" }}</h3>
                        <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? "Protocolo individualizado em {$niche}." }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- AI-SECTION:sobre:start -->
    <section class="spec-sec" id="sobre">
        <div class="wrap">
            <div class="spec-box">
                <img src="{{ $aboutImg }}" alt="{{ $brand }}">
                <div>
                    <span class="cl-pill">SOBRE A {{ mb_strtoupper($brand, 'UTF-8') }}</span>
                    <h2 style="font-size: clamp(1.8rem, 3vw, 2.4rem); margin-bottom:14px;">{{ $c['SOBRE_TITULO'] ?? "Cuidado próximo e ético" }}</h2>
                    <p style="color:var(--muted); margin-bottom:20px;">{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
                    <a href="{{ $whatsapp }}" target="_blank" class="btn-teal">{{ $c['CTA_FINAL_BTN'] ?? 'FALAR PELO WHATSAPP' }} →</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="cl-footer">
        <div class="wrap">
            <span>© {{ date('Y') }} {{ $brand }} · {{ $niche }}@if($registro !== '') · {{ $registro }}@endif</span>
            <span>{{ $c['ENDERECO'] ?? '' }}</span>
        </div>
    </footer>
</body>
</html>
