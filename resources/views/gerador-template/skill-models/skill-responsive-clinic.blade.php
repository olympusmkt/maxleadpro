{{-- Skill model: Responsivo · Clinic Coral | skill: site-responsivo | base: template-clinic-trust | style: soft --}}
@php
    $c = $copyData ?? $copy ?? [];
    $primary = $c['PRIMARY_COLOR'] ?? '#0D9488';
    $secondary = $c['SECONDARY_COLOR'] ?? '#0F172A';
    $contrast = $c['PRIMARY_CONTRAST'] ?? '#FFFFFF';
    $brandName = $c['NOME_EMPRESA'] ?? ($lead->name ?? 'Sua Clínica');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead->niche ?? 'Saúde');
    $logoUrl = $c['LOGO_URL'] ?? null;
    $heroImg = $c['HERO_IMAGE'] ?? '/images/setores/medico-hero.jpg';
    $aboutImg = $c['ABOUT_IMAGE'] ?? $heroImg;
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root { --brand: {{ $primary }}; --contrast: {{ $contrast }}; --ink: #0F172A; --muted: #64748B; --line: #E2E8F0; --soft: #F0FDFA; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #FFF; color: var(--ink); line-height: 1.6; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4 { font-family: {{ $headingFont }}; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1160px, calc(100% - 40px)); margin: 0 auto; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; border-radius: 10px; padding: 13px 22px; font-weight: 800; font-size: 0.9rem; transition: transform .2s ease; white-space: nowrap; }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--brand); color: var(--contrast); box-shadow: 0 14px 30px -16px var(--brand); }
        .btn-outline { border: 1px solid var(--line); background: #FFF; color: var(--ink); }
        .eyebrow { font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--brand); font-weight: 800; display: inline-flex; align-items: center; gap: 8px; }
        .eyebrow::before { content: ''; width: 22px; height: 2px; background: var(--brand); }

        .nav { position: sticky; top: 0; z-index: 20; background: rgba(255,255,255,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); }
        .nav-inner { height: 72px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .brand { display: flex; align-items: center; gap: 9px; font-weight: 800; }
        .brand img { height: 34px; }
        .brand-mark { width: 36px; height: 36px; border-radius: 10px; background: var(--brand); color: var(--contrast); display: flex; align-items: center; justify-content: center; font-weight: 900; }
        .nav-links { display: flex; gap: 18px; font-size: 0.84rem; color: var(--muted); }
        .nav-links a { white-space: nowrap; }
        .nav-links a:hover { color: var(--brand); }

        .hero { background: linear-gradient(180deg, var(--soft), #FFF); padding: 70px 0 46px; }
        .hero-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 40px; align-items: center; }
        .hero h1 { font-size: clamp(2.1rem, 4vw, 3.4rem); line-height: 1.06; letter-spacing: -0.03em; margin: 12px 0 16px; }
        .hero p { color: var(--muted); max-width: 560px; }
        .hero-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 24px; }
        .trust { display: flex; gap: 18px; flex-wrap: wrap; margin-top: 26px; color: var(--muted); font-size: 0.78rem; }
        .trust i { color: var(--brand); margin-right: 5px; }
        .hero-media { position: relative; border-radius: 22px; overflow: hidden; box-shadow: 0 30px 60px -32px rgba(15,23,42,0.35); }
        .hero-media img { width: 100%; height: 420px; object-fit: cover; display: block; }
        .hero-media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 55%, rgba(15,23,42,0.35)); }
        .hero-card { position: absolute; left: 16px; bottom: 16px; z-index: 2; background: rgba(255,255,255,0.96); border-radius: 12px; padding: 11px 14px; display: flex; align-items: center; gap: 9px; font-size: 0.78rem; font-weight: 700; }
        .hero-card i { color: var(--brand); }

        .section { padding: 74px 0; }
        .section-head { text-align: center; max-width: 680px; margin: 0 auto 34px; }
        .section-head h2 { font-size: clamp(1.6rem, 3vw, 2.4rem); margin: 10px 0 8px; letter-spacing: -0.02em; }
        .section-head p { color: var(--muted); font-size: 0.94rem; }
        .services { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .service { border: 1px solid var(--line); border-radius: 16px; padding: 24px; background: #FFF; transition: transform .2s ease, box-shadow .2s ease; }
        .service:hover { transform: translateY(-3px); box-shadow: 0 18px 40px -28px rgba(15,23,42,0.3); }
        .service i { width: 40px; height: 40px; border-radius: 10px; background: var(--soft); color: var(--brand); display: flex; align-items: center; justify-content: center; margin-bottom: 14px; }
        .service h4 { font-size: 0.96rem; margin-bottom: 5px; }
        .service p { font-size: 0.82rem; color: var(--muted); }

        .processo-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .passo { border: 1px solid var(--line); border-radius: 16px; padding: 24px; background: #FFF; }
        .passo-num { width: 36px; height: 36px; border-radius: 999px; background: var(--brand); color: var(--contrast); display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.78rem; margin-bottom: 12px; }
        .passo h4 { font-size: 0.95rem; margin-bottom: 6px; }
        .passo p { font-size: 0.82rem; color: var(--muted); }

        .about { background: var(--soft); }
        .about-grid { display: grid; grid-template-columns: 0.95fr 1.05fr; gap: 36px; align-items: center; }
        .about-media img { width: 100%; height: 360px; object-fit: cover; border-radius: 20px; }
        .about h2 { font-size: clamp(1.6rem, 3vw, 2.4rem); margin: 10px 0 14px; }
        .about p { color: var(--muted); font-size: 0.92rem; margin-bottom: 10px; }
        .check-list { list-style: none; display: flex; flex-direction: column; gap: 9px; margin: 18px 0 22px; }
        .check-list li { font-size: 0.84rem; color: #334155; display: flex; gap: 8px; }
        .check-list i { color: var(--brand); margin-top: 3px; }

        .metrics { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-top: 40px; }
        .metric { border: 1px solid var(--line); border-radius: 14px; padding: 20px; text-align: center; background: #FFF; }
        .metric strong { display: block; font-size: 1.6rem; color: var(--brand); }
        .metric span { font-size: 0.76rem; color: var(--muted); }

        .testimonials { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .testi { border: 1px solid var(--line); border-radius: 16px; padding: 22px; background: #FFF; }
        .testi .stars { color: #F59E0B; font-size: 0.72rem; margin-bottom: 10px; }
        .testi p { font-size: 0.84rem; color: #334155; margin-bottom: 14px; }
        .testi strong { font-size: 0.8rem; }
        .testi span { display: block; font-size: 0.7rem; color: var(--muted); }

        .faq { max-width: 780px; margin: 0 auto; display: flex; flex-direction: column; gap: 9px; }
        .faq-item { border: 1px solid var(--line); border-radius: 12px; background: #FFF; overflow: hidden; }
        .faq-q { width: 100%; background: none; border: 0; text-align: left; padding: 15px 17px; font: inherit; font-weight: 700; font-size: 0.88rem; display: flex; justify-content: space-between; gap: 10px; cursor: pointer; color: var(--ink); }
        .faq-a { display: none; padding: 0 17px 15px; color: var(--muted); font-size: 0.83rem; }
        .faq-item.open .faq-a { display: block; }
        .faq-item.open .faq-q i { transform: rotate(180deg); }
        .faq-q i { transition: transform .2s; }

        .final { padding: 0 0 80px; }
        .final-box { background: linear-gradient(135deg, var(--brand), #115E59); color: #FFF; border-radius: 22px; padding: 54px 26px; text-align: center; }
        .final-box h2 { font-size: clamp(1.7rem, 3.2vw, 2.5rem); margin-bottom: 10px; }
        .final-box p { color: #D1FAE5; max-width: 560px; margin: 0 auto 22px; }
        .final-box .btn { background: #FFF; color: #115E59; }
        .wpp-float { position: fixed; right: 18px; bottom: 18px; width: 54px; height: 54px; border-radius: 50%; background: #25D366; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; box-shadow: 0 16px 32px -12px rgba(37,211,102,0.55); z-index: 40; }
        footer { border-top: 1px solid var(--line); padding: 24px 0; font-size: 0.76rem; color: var(--muted); }
        .footer-inner { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }

        @media (max-width: 950px) {
            .hero-grid, .about-grid { grid-template-columns: 1fr; }
            .hero-media img, .about-media img { height: 300px; }
            .services, .testimonials, .processo-grid { grid-template-columns: 1fr 1fr; }
            .metrics { grid-template-columns: 1fr 1fr; }
            .nav-links { display: none; }
        }
        @media (max-width: 560px) {
            .container { width: calc(100% - 28px); }
            .services, .testimonials, .processo-grid { grid-template-columns: 1fr; }
            body { padding-bottom: 74px; }
        }
    </style>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<style id="skill-model-skin">
/* ===== Skill model: Responsivo · Clinic Coral · skill site-responsivo · base template-clinic-trust ===== */
:root{
    --skill-accent: #E06A5A;
    --skill-accent-soft: #E06A5A1f;
    --skill-bg: #FFF9F7;
    --skill-bg-alt: #FBEFEC;
    --skill-ink: #221513;
    --skill-muted: #6E5A56;
    --skill-line: #EEDBD7;
    --brand-primary: #E06A5A !important;
    --brand-secondary: #221513 !important;
    --brand-contrast: #FFFFFF !important;
    --ink-900: #221513 !important;
    --ink-700: #6E5A56 !important;
    --ink-500: #6E5A56 !important;
    --surface-0: #FFF9F7 !important;
    --surface-50: #FBEFEC !important;
    --surface-100: #FBEFEC !important;
    --border: #EEDBD7 !important;
}
body.skill-model{background:#FFF9F7 !important;color:#221513 !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .brand-wordmark{font-family:'Fraunces', 'Playfair Display', Georgia, serif !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .logo-text,body.skill-model .brand-wordmark{color:#221513 !important;}
body.skill-model .site-header,body.skill-model .header{background:rgba(255,255,255,0.92) !important;border-color:#EEDBD7 !important;}
body.skill-model .site-nav a,body.skill-model .nav a{color:#6E5A56 !important;}
body.skill-model .site-nav a:hover,body.skill-model .nav a:hover{color:#E06A5A !important;}
body.skill-model .hero{background:#FBEFEC !important;}
body.skill-model .hero-sub,body.skill-model p,body.skill-model li{color:#6E5A56 !important;}
body.skill-model .bg-soft,body.skill-model .sec-alt,body.skill-model .section{background:#FBEFEC !important;color:#221513 !important;}
body.skill-model .bg-dark{background:#221513 !important;color:#FFF9F7 !important;}
body.skill-model .btn-primary{background:#E06A5A !important;color:#FFFFFF !important;border-color:#E06A5A !important;}
body.skill-model .btn-outline{border-color:#221513 !important;color:#221513 !important;}
body.skill-model .eyebrow{background:#E06A5A1f !important;color:#E06A5A !important;border-color:#E06A5A40 !important;}
body.skill-model .brand-badge{background:#E06A5A !important;color:#FFFFFF !important;}
body.skill-model .cover-frame{border-color:#EEDBD7 !important;}
body.skill-model .trust-pill i,body.skill-model .stat-value,body.skill-model .card-title{color:#E06A5A !important;}body.skill-model .hero-grid{grid-template-columns:1fr !important;text-align:center !important;gap:42px !important;}
body.skill-model .hero-sub{margin-left:auto !important;margin-right:auto !important;}
body.skill-model .hero-actions{justify-content:center !important;}
body.skill-model .hero-media{max-width:820px;margin:0 auto;}
body.skill-model .btn,body.skill-model .eyebrow,body.skill-model .cover-frame,body.skill-model .card{border-radius:28px !important;}
body.skill-model .section{padding-top:76px !important;padding-bottom:76px !important;}
</style>
</head>
<body class="skill-model skin-soft">
    <nav class="nav">
        <div class="container nav-inner">
            <a href="#inicio" class="brand">
                @if($logoUrl)<img src="{{ $logoUrl }}" alt="{{ $brandName }}">@else<span class="brand-mark">{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}</span>@endif
                <span>{{ $brandName }}</span>
            </a>
            <div class="nav-links"><a href="#especialidades">{{ $c['MENU_1'] ?? 'Especialidades' }}</a><a href="#processo">{{ $c['MENU_2'] ?? 'Como funciona' }}</a><a href="#sobre">{{ $c['MENU_3'] ?? 'Sobre' }}</a><a href="#faq">{{ $c['MENU_4'] ?? 'Dúvidas' }}</a></div>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['SECTOR_CTA_PRIMARY'] ?? 'Agendar' }}</a>
        </div>
    </nav>

    <!-- AI-SECTION:hero:start -->
    <header class="hero" id="inicio">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">{{ $c['HERO_TAG'] ?? 'Atendimento especializado' }}</span>
                <h1>{{ $c['HERO_TITULO'] ?? 'Cuidado especializado para a sua saúde' }}</h1>
                <p>{{ $c['HERO_PARAGRAFO'] ?? '' }}</p>
                <div class="hero-actions">
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['HERO_BTN_1'] ?? 'Agendar atendimento' }}</a>
                    <a href="#especialidades" class="btn btn-outline">{{ $c['HERO_BTN_2'] ?? 'Ver especialidades' }}</a>
                </div>
                <div class="trust">
                    @if($registro !== '')
                        <span><i class="fas fa-id-badge"></i> {{ $registro }}</span>
                    @else
                        <span><i class="fas fa-user-doctor"></i> Equipe especializada</span>
                    @endif
                    <span><i class="fas fa-star"></i> {{ $c['HERO_BADGE_TITULO'] ?? 'Atendimento' }} · {{ $c['HERO_BADGE_SUBTITULO'] ?? 'Humano e consultivo' }}</span>
                </div>
            </div>
            <div class="hero-media">
                <img src="{{ $heroImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/medico-hero.jpg';">
                <div class="hero-card"><i class="fas fa-heart-pulse"></i> Atendimento humano e acolhedor</div>
            </div>
        </div>
    </header>
    <!-- AI-SECTION:hero:end -->

    <!-- AI-SECTION:especialidades:start -->
    <section class="section" id="especialidades">
        <div class="container">
            <div class="section-head"><span class="eyebrow">{{ $c['SERVICOS_TAG'] ?? 'Especialidades' }}</span><h2>{{ $c['SERVICOS_TITULO'] ?? 'Como podemos cuidar de você' }}</h2><p>{{ $c['SERVICOS_SUBTITULO'] ?? '' }}</p></div>
            <div class="services">
                @for($i = 1; $i <= 6; $i++)
                    @if(!empty($c["SERVICO_CARD_{$i}_TITULO"]))
                        <article class="service">
                            <i class="fas {{ ['fa-stethoscope','fa-heart-pulse','fa-microscope','fa-user-doctor','fa-calendar-check','fa-shield-heart'][$i-1] ?? 'fa-plus' }}"></i>
                            <h4>{{ $c["SERVICO_CARD_{$i}_TITULO"] }}</h4>
                            <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? '' }}</p>
                        </article>
                    @endif
                @endfor
            </div>
            <div class="metrics">
                @for($i = 1; $i <= 4; $i++)
                    <div class="metric"><strong>{{ $c["METRIC_{$i}_VAL"] ?? '—' }}</strong><span>{{ $c["METRIC_{$i}_LBL"] ?? '' }}</span></div>
                @endfor
            </div>
        </div>
    </section>
    <!-- AI-SECTION:especialidades:end -->

    @if(! empty($processo))
        <!-- AI-SECTION:processo:start -->
        <section class="section" id="processo" style="padding-top:0;">
            <div class="container">
                <div class="section-head"><span class="eyebrow">{{ $c['PROCESSO_TAG'] ?? 'Como funciona' }}</span><h2>{{ $c['PROCESSO_TITULO'] ?? 'Como funciona o atendimento' }}</h2><p>{{ $c['PROCESSO_SUBTITULO'] ?? '' }}</p></div>
                <div class="processo-grid" style="grid-template-columns: repeat({{ min(4, max(1, count($processo))) }}, 1fr);">
                    @foreach($processo as $index => $passo)
                        <article class="passo">
                            <span class="passo-num">0{{ $index + 1 }}</span>
                            <h4>{{ $passo['titulo'] }}</h4>
                            <p>{{ $passo['texto'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- AI-SECTION:processo:end -->
    @endif

    <!-- AI-SECTION:sobre:start -->
    <section class="section about" id="sobre">
        <div class="container about-grid">
            <div class="about-media"><img src="{{ $aboutImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/medico-sobre.jpg';"></div>
            <div>
                <span class="eyebrow">{{ $c['SOBRE_TAG'] ?? 'Sobre' }}</span>
                <h2>{{ $c['SOBRE_TITULO'] ?? 'Cuidado que começa na escuta' }}</h2>
                <p>{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
                <p>{{ $c['SOBRE_PARAGRAFO_2'] ?? '' }}</p>
                <ul class="check-list">
                    @for($i = 1; $i <= 4; $i++)
                        @if(!empty($c["BENEFICIO_{$i}"]))<li><i class="fas fa-check-circle"></i> {{ $c["BENEFICIO_{$i}"] }}</li>@endif
                    @endfor
                </ul>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> Falar com a equipe</a>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:sobre:end -->

    <!-- AI-SECTION:depoimentos:start -->
    @if(!empty($c['DEPOIMENTO_1_TEXTO']))
    <section class="section">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Depoimentos</span><h2>{{ $c['DEPOIMENTOS_TITULO'] ?? 'Quem confia, recomenda' }}</h2></div>
            <div class="testimonials">
                @for($i = 1; $i <= 3; $i++)
                    <article class="testi">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p>{{ $c["DEPOIMENTO_{$i}_TEXTO"] ?? '' }}</p>
                        <strong>{{ $c["DEPOIMENTO_{$i}_NOME"] ?? 'Paciente' }}</strong>
                        <span>{{ $c["DEPOIMENTO_{$i}_TIPO"] ?? $niche }}</span>
                    </article>
                @endfor
            </div>
        </div>
    </section>
    @endif
    <!-- AI-SECTION:depoimentos:end -->

    <!-- AI-SECTION:faq:start -->
    <section class="section" style="padding-top:0;" id="faq">
        <div class="container">
            <div class="section-head"><span class="eyebrow">{{ $c['FAQ_TITULO'] ?? 'Dúvidas' }}</span><h2>{{ $c['FAQ_TITULO'] ?? 'Perguntas frequentes' }}</h2></div>
            <div class="faq">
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

    <!-- AI-SECTION:cta:start -->
    <section class="final">
        <div class="container">
            <div class="final-box">
                <h2>{{ $c['CTA_FINAL_TITULO'] ?? 'Cuide da sua saúde hoje' }}</h2>
                <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? 'Agende seu atendimento pelo WhatsApp com a nossa equipe.' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn"><i class="fab fa-whatsapp"></i> {{ $c['CTA_FINAL_BTN'] ?? 'Agendar pelo WhatsApp' }}</a>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:cta:end -->

    <footer><div class="container footer-inner"><span>&copy; {{ date('Y') }} {{ $brandName }}.</span><span>{{ $niche }} · {{ $c['TELEFONE'] ?? '' }} · {{ $c['ENDERECO'] ?? '' }}@if($registro !== '') · {{ $registro }}@endif</span></div></footer>
    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="wpp-float" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
</body>
</html>
