{{-- Skill model: Publicação · Express Green | skill: site-publicacao | base: template-conversion | style: bold --}}
@php
    $c = $copyData ?? $copy ?? [];
    $primary = $c['PRIMARY_COLOR'] ?? ($c['scraped_colors'][0] ?? '#EA580C');
    $contrast = $c['PRIMARY_CONTRAST'] ?? '#FFFFFF';
    $brandName = $c['NOME_EMPRESA'] ?? ($lead->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead->niche ?? 'Serviços Especializados');
    $logoUrl = $c['LOGO_URL'] ?? null;
    $heroImg = $c['HERO_IMAGE'] ?? ($c['scraped_images'][1] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg'));
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';
    $headingFont = ($c['SECTOR_TYPOGRAPHY'] ?? 'sans') === 'serif'
        ? 'Fraunces, Georgia, serif'
        : 'Plus Jakarta Sans, sans-serif';
    $registro = trim((string) ($c['REGISTRO_PROFISSIONAL'] ?? ''));
    $processo = [];
    for ($i = 1; $i <= 4; $i++) {
        $titulo = trim((string) ($c["PROCESSO_PASSO_{$i}_TITULO"] ?? ''));
        $texto = trim((string) ($c["PROCESSO_PASSO_{$i}_TEXTO"] ?? ''));
        if ($titulo !== '') {
            $processo[] = ['titulo' => $titulo, 'texto' => $texto];
        }
    }
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brandName }} | {{ $niche }}</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: {{ $primary }};
            --brand-contrast: {{ $contrast }};
            --dark: #0F172A;
            --muted: #475569;
            --light: #F8FAFC;
            --border: #E2E8F0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; color: var(--dark); background: #FFFFFF; line-height: 1.6; }
        h1, h2, h3 { font-family: {{ $headingFont }}; letter-spacing: -0.025em; }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1120px; margin: 0 auto; padding: 0 24px; }

        .topbar { background: var(--dark); color: #FFFFFF; font-size: 0.82rem; text-align: center; padding: 10px 16px; font-weight: 600; }
        .topbar strong { color: var(--brand); }

        .hero-wrap { padding: 56px 0 72px; background: linear-gradient(180deg, #FFFFFF 0%, var(--light) 100%); border-bottom: 1px solid var(--border); }
        .brand-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 44px; gap: 16px; }
        .brand-id { display: flex; align-items: center; gap: 10px; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.15rem; }
        .brand-id img { max-height: 40px; max-width: 160px; object-fit: contain; }

        .hero-split { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 44px; align-items: center; }
        .pill { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: color-mix(in srgb, var(--brand) 14%, white); color: var(--brand); font-weight: 700; font-size: 0.8rem; margin-bottom: 16px; }
        .hero-split h1 { font-size: clamp(2rem, 4vw, 3.1rem); line-height: 1.1; margin-bottom: 18px; }
        .hero-split p { font-size: 1.06rem; color: var(--muted); margin-bottom: 24px; }

        .cta-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            background: var(--brand); color: var(--brand-contrast); padding: 16px 32px;
            border-radius: 14px; font-weight: 800; font-size: 1rem; font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 14px 30px -10px color-mix(in srgb, var(--brand) 65%, transparent); transition: .2s; white-space: nowrap;
        }
        .cta-btn:hover { transform: translateY(-2px); filter: brightness(1.05); }

        .hero-photo { width: 100%; aspect-ratio: 4 / 3; border-radius: 22px; overflow: hidden; border: 4px solid #FFFFFF; box-shadow: 0 24px 50px -16px rgba(15, 23, 42, 0.25); }
        .hero-photo img { width: 100%; height: 100%; object-fit: cover; object-position: center; }

        .benefit-strip { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 24px 0 30px; }
        .benefit-item { display: flex; align-items: flex-start; gap: 8px; font-size: 0.9rem; font-weight: 600; }
        .benefit-item i { color: var(--brand); margin-top: 4px; }

        section { padding: 72px 0; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 36px; }
        .card { background: #FFFFFF; border: 1px solid var(--border); border-radius: 16px; padding: 26px; }
        .card h3 { font-size: 1.08rem; margin-bottom: 8px; }
        .card p { font-size: 0.92rem; color: var(--muted); }

        .step-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 36px; }
        .step { border: 1px solid var(--border); border-radius: 16px; padding: 26px; background: #FFFFFF; }
        .step b { width: 34px; height: 34px; border-radius: 999px; background: var(--brand); color: var(--brand-contrast); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 14px; font-size: 0.78rem; }
        .step h3 { font-size: 1.02rem; margin-bottom: 8px; }
        .step p { font-size: 0.9rem; color: var(--muted); }

        .faq-list { max-width: 780px; margin: 32px auto 0; display: grid; gap: 10px; }
        .faq-item { border: 1px solid var(--border); border-radius: 14px; background: #FFFFFF; overflow: hidden; }
        .faq-q { width: 100%; background: none; border: 0; text-align: left; padding: 18px 20px; font: inherit; font-weight: 700; display: flex; justify-content: space-between; gap: 12px; cursor: pointer; color: var(--dark); }
        .faq-a { display: none; padding: 0 20px 18px; color: var(--muted); font-size: 0.92rem; }
        .faq-item.open .faq-a { display: block; }

        .final-box { background: var(--dark); color: #FFFFFF; border-radius: 24px; padding: 52px 32px; text-align: center; }
        .final-box p { color: #CBD5E1; max-width: 560px; margin: 12px auto 28px; }

        .wpp-float { position: fixed; right: 20px; bottom: 20px; width: 56px; height: 56px; border-radius: 50%; background: #25D366; color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 1.65rem; box-shadow: 0 12px 26px rgba(37, 211, 102, 0.45); }

        @media (max-width: 900px) {
            .hero-split, .cards, .benefit-strip, .step-grid { grid-template-columns: 1fr; }
        }
    </style>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<style id="skill-model-skin">
/* ===== Skill model: Publicação · Express Green · skill site-publicacao · base template-conversion ===== */
:root{
    --skill-accent: #34D399;
    --skill-accent-soft: #34D3991f;
    --skill-bg: #07130D;
    --skill-bg-alt: #0C1B13;
    --skill-ink: #ECF7EF;
    --skill-muted: #A3B8A9;
    --skill-line: rgba(52,211,153,0.16);
    --brand-primary: #34D399 !important;
    --brand-secondary: #ECF7EF !important;
    --brand-contrast: #0A0806 !important;
    --ink-900: #ECF7EF !important;
    --ink-700: #A3B8A9 !important;
    --ink-500: #A3B8A9 !important;
    --surface-0: #07130D !important;
    --surface-50: #0C1B13 !important;
    --surface-100: #0C1B13 !important;
    --border: rgba(52,211,153,0.16) !important;
}
body.skill-model{background:#07130D !important;color:#ECF7EF !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .brand-wordmark{font-family:'Plus Jakarta Sans', 'Inter', sans-serif !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .logo-text,body.skill-model .brand-wordmark{color:#ECF7EF !important;}
body.skill-model .site-header,body.skill-model .header{background:rgba(7,19,13,0.92) !important;border-color:rgba(52,211,153,0.16) !important;}
body.skill-model .site-nav a,body.skill-model .nav a{color:#A3B8A9 !important;}
body.skill-model .site-nav a:hover,body.skill-model .nav a:hover{color:#34D399 !important;}
body.skill-model .hero{background:#0C1B13 !important;}
body.skill-model .hero-sub,body.skill-model p,body.skill-model li{color:#A3B8A9 !important;}
body.skill-model .bg-soft,body.skill-model .sec-alt,body.skill-model .section{background:#0C1B13 !important;color:#ECF7EF !important;}
body.skill-model .bg-dark{background:#ECF7EF !important;color:#07130D !important;}
body.skill-model .btn-primary{background:#34D399 !important;color:#0A0806 !important;border-color:#34D399 !important;}
body.skill-model .btn-outline{border-color:#ECF7EF !important;color:#ECF7EF !important;}
body.skill-model .eyebrow{background:#34D3991f !important;color:#34D399 !important;border-color:#34D39940 !important;}
body.skill-model .brand-badge{background:#34D399 !important;color:#0A0806 !important;}
body.skill-model .cover-frame{border-color:rgba(52,211,153,0.16) !important;}
body.skill-model .trust-pill i,body.skill-model .stat-value,body.skill-model .card-title{color:#34D399 !important;}body.skill-model .hero h1{text-transform:uppercase !important;font-weight:900 !important;letter-spacing:-0.035em !important;}
body.skill-model .btn,body.skill-model .eyebrow,body.skill-model .cover-frame,body.skill-model .card{border-radius:0 !important;}
body.skill-model .section{padding-top:56px !important;padding-bottom:56px !important;}
body.skill-model .eyebrow{letter-spacing:.22em !important;}
</style>
</head>
<body class="skill-model skin-bold">
    <div class="topbar">
        Atendimento rápido em <strong>{{ $niche }}</strong> · {{ $c['TELEFONE'] ?? 'Fale pelo WhatsApp' }}
    </div>

    <div class="hero-wrap">
        <div class="container">
            <div class="brand-row">
                <div class="brand-id">
                    @if(!empty($logoUrl))
                        <img src="{{ $logoUrl }}" alt="{{ $brandName }}" onerror="this.style.display='none';">
                    @endif
                    <span>{{ $brandName }}</span>
                </div>
                <a href="{{ $whatsapp }}" target="_blank" class="cta-btn" style="padding: 10px 20px; font-size: 0.85rem;">
                    <i class="fab fa-whatsapp"></i> {{ $c['SECTOR_CTA_PRIMARY'] ?? 'WhatsApp Direto' }}
                </a>
            </div>

            <div class="hero-split">
                <div>
                    <span class="pill"><i class="fas fa-bolt"></i> {{ $c['HERO_TAG'] ?? $niche }}</span>
                    <h1>{{ $c['HERO_TITULO'] ?? $brandName }}</h1>
                    <p>{{ $c['HERO_PARAGRAFO'] ?? '' }}</p>

                    <div class="benefit-strip">
                        @for($i = 1; $i <= 4; $i++)
                            @if(!empty($c["BENEFICIO_{$i}"]))
                                <div class="benefit-item"><i class="fas fa-check-circle"></i> <span>{{ $c["BENEFICIO_{$i}"] }}</span></div>
                            @endif
                        @endfor
                    </div>

                    @if($registro !== '')
                        <p style="display:flex; align-items:center; gap:8px; font-size:0.84rem; font-weight:600; color:var(--muted); margin-bottom:18px;"><i class="fas fa-id-badge" style="color:var(--brand);"></i>{{ $registro }}</p>
                    @endif

                    <a href="{{ $whatsapp }}" target="_blank" class="cta-btn">
                        <i class="fab fa-whatsapp"></i> {{ $c['HERO_BTN_1'] ?? 'SOLICITAR ATENDIMENTO AGORA' }}
                    </a>
                </div>

                <div class="hero-photo">
                    <img src="{{ $heroImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/generico-hero.jpg';">
                </div>
            </div>
        </div>
    </div>

    <!-- AI-SECTION:servicos:start -->
    <section>
        <div class="container">
            <h2 style="text-align:center; font-size:clamp(1.7rem,3vw,2.3rem);">{{ $c['SERVICOS_TITULO'] ?? "Como a {$brandName} resolve sua necessidade" }}</h2>
            <p style="text-align:center; color:var(--muted); max-width:640px; margin:10px auto 0;">{{ $c['SERVICOS_SUBTITULO'] ?? '' }}</p>

            <div class="cards">
                @for($i = 1; $i <= 3; $i++)
                    <div class="card">
                        <span style="display:inline-flex; width:36px; height:36px; border-radius:10px; background:var(--brand); color:var(--brand-contrast); align-items:center; justify-content:center; font-weight:800; margin-bottom:14px;">0{{ $i }}</span>
                        <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Serviço {$i}" }}</h3>
                        <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? '' }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    @if(! empty($processo))
        <!-- AI-SECTION:processo:start -->
        <section style="background: var(--light);">
            <div class="container">
                <div style="text-align:center;">
                    <span class="pill">{{ $c['PROCESSO_TAG'] ?? 'Como Funciona' }}</span>
                    <h2 style="font-size:clamp(1.6rem,3vw,2.3rem);">{{ $c['PROCESSO_TITULO'] ?? 'Como funciona o atendimento' }}</h2>
                    <p style="color:var(--muted); max-width:640px; margin:10px auto 0;">{{ $c['PROCESSO_SUBTITULO'] ?? '' }}</p>
                </div>
                <div class="step-grid" style="grid-template-columns: repeat({{ min(4, max(1, count($processo))) }}, 1fr);">
                    @foreach($processo as $index => $passo)
                        <div class="step">
                            <b>0{{ $index + 1 }}</b>
                            <h3>{{ $passo['titulo'] }}</h3>
                            <p>{{ $passo['texto'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- AI-SECTION:processo:end -->
    @endif

    <!-- AI-SECTION:depoimentos:start -->
    @if(!empty($c['DEPOIMENTO_1_TEXTO']))
    <section style="background: var(--light);">
        <div class="container">
            <h2 style="text-align:center; font-size:clamp(1.6rem,2.8vw,2.2rem);">{{ $c['DEPOIMENTOS_TITULO'] ?? 'Avaliações de Clientes' }}</h2>
            <div class="cards">
                @for($i = 1; $i <= 3; $i++)
                    <div class="card">
                        <div style="color:#F59E0B; margin-bottom:10px;"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p style="font-style:italic; margin-bottom:14px;">{{ $c["DEPOIMENTO_{$i}_TEXTO"] ?? '' }}</p>
                        <strong>{{ $c["DEPOIMENTO_{$i}_NOME"] ?? 'Cliente' }}</strong>
                        <div style="font-size:0.8rem; color:var(--muted);">{{ $c["DEPOIMENTO_{$i}_TIPO"] ?? $niche }}</div>
                    </div>
                @endfor
            </div>
        </div>
    </section>
    @endif

    <!-- AI-SECTION:faq:start -->
    <section id="faq">
        <div class="container">
            <div style="text-align:center;">
                <span class="pill">{{ $c['FAQ_TITULO'] ?? 'Dúvidas' }}</span>
                <h2 style="font-size:clamp(1.6rem,3vw,2.3rem);">{{ $c['FAQ_TITULO'] ?? 'Perguntas Frequentes' }}</h2>
                <p style="color:var(--muted); max-width:640px; margin:10px auto 0;">{{ $c['FAQ_SUBTITULO'] ?? '' }}</p>
            </div>
            <div class="faq-list">
                @for($i = 1; $i <= 4; $i++)
                    @if(!empty($c["FAQ_{$i}_PERGUNTA"]))
                        <div class="faq-item {{ $i === 1 ? 'open' : '' }}">
                            <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')"><span>{{ $c["FAQ_{$i}_PERGUNTA"] }}</span><i class="fas fa-chevron-down"></i></button>
                            <div class="faq-a">{{ $c["FAQ_{$i}_RESPOSTA"] ?? '' }}</div>
                        </div>
                    @endif
                @endfor
            </div>
        </div>
    </section>
    <!-- AI-SECTION:faq:end -->

    <!-- AI-SECTION:contato:start -->
    <section id="contato">
        <div class="container">
            <div class="final-box">
                <h2 style="font-size:clamp(1.7rem,3vw,2.4rem);">{{ $c['CTA_FINAL_TITULO'] ?? "Fale com a {$brandName}" }}</h2>
                <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" class="cta-btn">
                    <i class="fab fa-whatsapp"></i> {{ $c['CTA_FINAL_BTN'] ?? 'CHAMAR NO WHATSAPP' }}
                </a>
                <div style="margin-top:24px; font-size:0.85rem; color:#94A3B8;">
                    {{ $c['ENDERECO'] ?? '' }} @if(!empty($c['EMAIL'])) · {{ $c['EMAIL'] }} @endif @if($registro !== '') · {{ $registro }} @endif
                </div>
            </div>
        </div>
    </section>

    <a href="{{ $whatsapp }}" target="_blank" class="wpp-float" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
</body>
</html>
