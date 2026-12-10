{{-- Skill model: Auditoria · Clean Slate | skill: site-auditoria | base: template-base | style: editorial --}}
@php
    $c = $copyData ?? $copy ?? [];
    $primary = $c['PRIMARY_COLOR'] ?? ($c['scraped_colors'][0] ?? '#0F766E');
    $secondary = $c['SECONDARY_COLOR'] ?? ($c['scraped_colors'][1] ?? '#0F172A');
    $contrast = $c['PRIMARY_CONTRAST'] ?? '#FFFFFF';
    $brandName = $c['NOME_EMPRESA'] ?? ($lead->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead->niche ?? 'Serviços Especializados');
    $logoUrl = $c['LOGO_URL'] ?? null;
    $heroImg = $c['HERO_IMAGE'] ?? ($c['scraped_images'][1] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg'));
    $aboutImg = $c['ABOUT_IMAGE'] ?? ($c['scraped_images'][2] ?? $heroImg);
    $servicesImg = $c['SERVICES_IMAGE'] ?? ($c['scraped_images'][3] ?? $aboutImg);
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';
    $forceCinematic = ! empty($c['FORCE_CINEMATIC']);
    $headingFont = ($c['SECTOR_TYPOGRAPHY'] ?? 'sans') === 'serif'
        ? 'Fraunces, Georgia, serif'
        : 'Plus Jakarta Sans, Inter, sans-serif';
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
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: {{ $primary }};
            --brand-secondary: {{ $secondary }};
            --brand-contrast: {{ $contrast }};
            --ink-900: #0F172A;
            --ink-700: #334155;
            --ink-500: #64748B;
            --surface-0: #FFFFFF;
            --surface-50: #F8FAFC;
            --surface-100: #F1F5F9;
            --border: #E2E8F0;
            --radius-md: 14px;
            --radius-lg: 24px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--ink-900);
            background: var(--surface-0);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4, .brand-wordmark { font-family: {{ $headingFont }}; letter-spacing: -0.025em; }
        a { text-decoration: none; color: inherit; }
        img { display: block; max-width: 100%; }

        .container { width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 24px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 14px 28px; border-radius: 999px; font-weight: 700; font-size: 0.95rem;
            font-family: 'Plus Jakarta Sans', sans-serif; transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
            cursor: pointer; border: 2px solid transparent; white-space: nowrap;
        }
        .btn-primary {
            background: var(--brand-primary); color: var(--brand-contrast);
            box-shadow: 0 10px 25px -8px color-mix(in srgb, var(--brand-primary) 55%, transparent);
        }
        .btn-primary:hover { transform: translateY(-2px); opacity: 0.94; }
        .btn-outline { background: transparent; color: var(--ink-900); border-color: var(--ink-900); }
        .btn-outline:hover { background: var(--ink-900); color: #FFFFFF; }

        /* Header */
        .site-header {
            position: sticky; top: 0; z-index: 100;
            background: rgba(255,255,255,0.92); backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }
        .header-inner { height: 78px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand-logo { display: inline-flex; align-items: center; gap: 12px; }
        .brand-logo img { max-height: 44px; max-width: 180px; width: auto; object-fit: contain; }
        .brand-badge {
            width: 40px; height: 40px; border-radius: 12px; background: var(--brand-primary); color: var(--brand-contrast);
            display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem;
        }
        .brand-wordmark { font-weight: 800; font-size: 1.15rem; color: var(--ink-900); white-space: nowrap; }
        .site-nav { display: flex; align-items: center; gap: 22px; }
        .site-nav a { font-size: 0.88rem; font-weight: 600; color: var(--ink-700); transition: color .2s; white-space: nowrap; }
        .site-nav a:hover { color: var(--brand-primary); }

        /* Hero */
        .hero { padding: 72px 0 88px; background: linear-gradient(180deg, var(--surface-50) 0%, var(--surface-0) 100%); }
        .hero-grid { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 56px; align-items: center; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 14px; border-radius: 999px; font-size: 0.8rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.06em;
            background: color-mix(in srgb, var(--brand-primary) 12%, white);
            color: var(--brand-primary); border: 1px solid color-mix(in srgb, var(--brand-primary) 25%, transparent);
            margin-bottom: 20px;
        }
        .hero h1 { font-size: clamp(2.1rem, 4.2vw, 3.4rem); font-weight: 800; line-height: 1.1; color: var(--ink-900); margin-bottom: 18px; }
        .hero-sub { font-size: 1.08rem; color: var(--ink-700); margin-bottom: 32px; max-width: 560px; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 36px; }
        .hero-trust { display: flex; flex-wrap: wrap; gap: 24px; padding-top: 24px; border-top: 1px solid var(--border); }
        .trust-pill { display: flex; align-items: center; gap: 10px; font-size: 0.88rem; color: var(--ink-700); font-weight: 600; }
        .trust-pill i { color: var(--brand-primary); }

        .hero-media { position: relative; }
        .cover-frame {
            width: 100%; overflow: hidden; border-radius: var(--radius-lg); background: var(--surface-100);
            border: 1px solid var(--border); box-shadow: 0 24px 55px -20px rgba(15, 23, 42, 0.22);
        }
        .cover-frame img { width: 100%; height: 100%; object-fit: cover; object-position: center; }
        .cover-frame video { width: 100%; height: 100%; object-fit: cover; object-position: center; display: block; }
        .ratio-4-5 { aspect-ratio: 4 / 5; }
        .ratio-4-3 { aspect-ratio: 4 / 3; }
        .ratio-16-10 { aspect-ratio: 16 / 10; }
        .floating-card {
            position: absolute; left: -24px; bottom: 28px;
            background: #FFFFFF; border: 1px solid var(--border); border-radius: 16px;
            padding: 16px 20px; display: flex; align-items: center; gap: 14px;
            box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.2);
        }
        .floating-icon {
            width: 44px; height: 44px; border-radius: 12px; background: var(--brand-primary); color: var(--brand-contrast);
            display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
        }

        /* Marquee */
        .marquee { background: var(--ink-900); color: #FFFFFF; padding: 18px 0; overflow: hidden; }
        .marquee-track { display: flex; gap: 40px; width: max-content; animation: scrollMarquee 26s linear infinite; }
        .marquee-item { display: inline-flex; align-items: center; gap: 10px; font-size: 0.85rem; font-weight: 700; letter-spacing: 0.08em; white-space: nowrap; }
        .marquee-item i { color: var(--brand-primary); }
        @keyframes scrollMarquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

        /* Sections */
        section { padding: 88px 0; }
        .bg-soft { background: var(--surface-50); }
        .bg-dark { background: #0B0F19; color: #F8FAFC; }
        .section-head { text-align: center; max-width: 720px; margin: 0 auto 56px; }
        .section-head h2 { font-size: clamp(1.8rem, 3.2vw, 2.6rem); font-weight: 800; line-height: 1.15; margin-bottom: 14px; }
        .section-head p { font-size: 1.02rem; color: var(--ink-500); }
        .bg-dark .section-head p { color: #94A3B8; }

        /* Stats strip */
        .metrics-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .metric-card {
            background: var(--surface-0); border: 1px solid var(--border); border-radius: var(--radius-md);
            padding: 26px 22px; text-align: center;
        }
        .metric-val { font-size: 1.85rem; font-weight: 800; color: var(--brand-primary); font-family: 'Plus Jakarta Sans', sans-serif; }
        .metric-lbl { font-size: 0.88rem; color: var(--ink-500); margin-top: 6px; font-weight: 500; }

        /* About */
        .split-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; }
        .check-list { list-style: none; display: grid; gap: 12px; margin: 24px 0 30px; }
        .check-list li { display: flex; align-items: flex-start; gap: 12px; font-weight: 500; color: var(--ink-700); }
        .check-list i { color: var(--brand-primary); margin-top: 4px; }

        /* Services */
        .cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .service-card {
            background: var(--surface-0); border: 1px solid var(--border); border-radius: var(--radius-md);
            padding: 30px 26px; display: flex; flex-direction: column; gap: 14px;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }
        .service-card:hover { transform: translateY(-4px); border-color: var(--brand-primary); box-shadow: 0 18px 36px -18px rgba(15, 23, 42, 0.16); }
        .card-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: color-mix(in srgb, var(--brand-primary) 14%, white); color: var(--brand-primary);
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.2rem;
        }
        .service-card h3 { font-size: 1.15rem; font-weight: 700; color: var(--ink-900); }
        .service-card p { font-size: 0.94rem; color: var(--ink-500); flex: 1; }
        .card-link { font-size: 0.88rem; font-weight: 700; color: var(--brand-primary); display: inline-flex; align-items: center; gap: 6px; }

        /* Processo */
        .processo-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .processo-card {
            position: relative; background: var(--surface-0); border: 1px solid var(--border);
            border-radius: var(--radius-md); padding: 30px 26px;
        }
        .processo-num {
            width: 38px; height: 38px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center;
            background: var(--brand-primary); color: var(--brand-contrast); font-weight: 800; font-size: 0.85rem; margin-bottom: 16px;
        }
        .processo-card h3 { font-size: 1.08rem; margin-bottom: 8px; }
        .processo-card p { font-size: 0.92rem; color: var(--ink-500); }

        /* Bento Dark */
        .bento-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
        .bento-card {
            background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius-md); padding: 32px;
        }
        .bento-card h3 { font-size: 1.25rem; color: #FFFFFF; margin: 14px 0 10px; }
        .bento-card p { color: #CBD5E1; font-size: 0.95rem; }

        /* Testimonials */
        .testi-card { background: var(--surface-0); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 28px; display: flex; flex-direction: column; gap: 16px; }
        .stars { color: #F59E0B; font-size: 0.9rem; }
        .testi-quote { color: var(--ink-700); font-size: 0.95rem; font-style: italic; flex: 1; }
        .testi-author strong { display: block; font-size: 0.95rem; color: var(--ink-900); }
        .testi-author span { font-size: 0.8rem; color: var(--ink-500); }

        /* FAQ */
        .faq-list { max-width: 780px; margin: 0 auto; display: grid; gap: 14px; }
        .faq-item { background: var(--surface-0); border: 1px solid var(--border); border-radius: var(--radius-md); overflow: hidden; }
        .faq-q {
            width: 100%; background: none; border: none; padding: 20px 24px;
            display: flex; justify-content: space-between; align-items: center; gap: 16px;
            font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1rem; color: var(--ink-900);
            text-align: left; cursor: pointer;
        }
        .faq-a { padding: 0 24px 20px; color: var(--ink-700); font-size: 0.95rem; display: none; }
        .faq-item.open .faq-a { display: block; }
        .faq-item.open .faq-q i { transform: rotate(180deg); }

        /* Final CTA */
        .cta-banner {
            background: linear-gradient(135deg, var(--ink-900) 0%, #1E293B 100%);
            color: #FFFFFF; border-radius: var(--radius-lg); padding: 64px 40px; text-align: center;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .cta-banner h2 { font-size: clamp(1.8rem, 3.2vw, 2.5rem); margin-bottom: 14px; }
        .cta-banner p { color: #CBD5E1; max-width: 600px; margin: 0 auto 28px; font-size: 1.05rem; }

        /* Footer */
        footer { background: #090D16; color: #CBD5E1; padding: 64px 0 32px; }
        .footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1.2fr; gap: 40px; padding-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        footer h4 { color: #FFFFFF; font-size: 1rem; margin-bottom: 16px; }
        footer ul { list-style: none; display: grid; gap: 10px; font-size: 0.9rem; }
        footer a:hover { color: #FFFFFF; }
        .footer-bottom { padding-top: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 0.84rem; color: #94A3B8; }

        /* Floating WhatsApp */
        .wpp-float {
            position: fixed; right: 24px; bottom: 24px; z-index: 90;
            width: 58px; height: 58px; border-radius: 50%; background: #25D366; color: #FFFFFF;
            display: flex; align-items: center; justify-content: center; font-size: 1.75rem;
            box-shadow: 0 12px 30px rgba(37, 211, 102, 0.45); transition: transform .2s ease;
        }
        .wpp-float:hover { transform: scale(1.06); }

        @media (max-width: 960px) {
            .hero-grid, .split-grid, .cards-grid, .bento-grid, .processo-grid, .footer-grid { grid-template-columns: 1fr; }
            .metrics-grid { grid-template-columns: repeat(2, 1fr); }
            .site-nav { display: none; }
            .floating-card { left: 16px; bottom: 16px; }
            section { padding: 60px 0; }
            .hero { padding: 48px 0 64px; }
        }
        @media (max-width: 520px) {
            .metrics-grid { grid-template-columns: 1fr; }
            .cta-banner { padding: 40px 22px; }
        }
    </style>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<style id="skill-model-skin">
/* ===== Skill model: Auditoria · Clean Slate · skill site-auditoria · base template-base ===== */
:root{
    --skill-accent: #334155;
    --skill-accent-soft: #3341551f;
    --skill-bg: #FFFFFF;
    --skill-bg-alt: #F4F5F7;
    --skill-ink: #111827;
    --skill-muted: #5B6472;
    --skill-line: #E2E6EC;
    --brand-primary: #334155 !important;
    --brand-secondary: #111827 !important;
    --brand-contrast: #FFFFFF !important;
    --ink-900: #111827 !important;
    --ink-700: #5B6472 !important;
    --ink-500: #5B6472 !important;
    --surface-0: #FFFFFF !important;
    --surface-50: #F4F5F7 !important;
    --surface-100: #F4F5F7 !important;
    --border: #E2E6EC !important;
}
body.skill-model{background:#FFFFFF !important;color:#111827 !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .brand-wordmark{font-family:'Plus Jakarta Sans', 'Inter', sans-serif !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .logo-text,body.skill-model .brand-wordmark{color:#111827 !important;}
body.skill-model .site-header,body.skill-model .header{background:rgba(255,255,255,0.92) !important;border-color:#E2E6EC !important;}
body.skill-model .site-nav a,body.skill-model .nav a{color:#5B6472 !important;}
body.skill-model .site-nav a:hover,body.skill-model .nav a:hover{color:#334155 !important;}
body.skill-model .hero{background:#F4F5F7 !important;}
body.skill-model .hero-sub,body.skill-model p,body.skill-model li{color:#5B6472 !important;}
body.skill-model .bg-soft,body.skill-model .sec-alt,body.skill-model .section{background:#F4F5F7 !important;color:#111827 !important;}
body.skill-model .bg-dark{background:#111827 !important;color:#FFFFFF !important;}
body.skill-model .btn-primary{background:#334155 !important;color:#FFFFFF !important;border-color:#334155 !important;}
body.skill-model .btn-outline{border-color:#111827 !important;color:#111827 !important;}
body.skill-model .eyebrow{background:#3341551f !important;color:#334155 !important;border-color:#33415540 !important;}
body.skill-model .brand-badge{background:#334155 !important;color:#FFFFFF !important;}
body.skill-model .cover-frame{border-color:#E2E6EC !important;}
body.skill-model .trust-pill i,body.skill-model .stat-value,body.skill-model .card-title{color:#334155 !important;}body.skill-model .hero-grid{grid-template-columns:1.05fr .95fr !important;gap:64px !important;}
body.skill-model .hero h1{font-size:clamp(2.5rem,4.8vw,4.1rem) !important;font-weight:500 !important;line-height:1.02 !important;}
body.skill-model .btn,body.skill-model .eyebrow,body.skill-model .cover-frame,body.skill-model .card{border-radius:2px !important;}
body.skill-model .section{padding-top:84px !important;padding-bottom:84px !important;}
</style>
</head>
<body class="skill-model skin-editorial">
    <header class="site-header">
        <div class="container header-inner">
            <a href="#inicio" class="brand-logo">
                @if(!empty($logoUrl))
                    <img src="{{ $logoUrl }}" alt="{{ $brandName }}" onerror="this.style.display='none';">
                @else
                    <span class="brand-badge">{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}</span>
                @endif
                <span class="brand-wordmark">{{ $brandName }}</span>
            </a>

            <nav class="site-nav">
                <a href="#servicos">{{ $c['MENU_1'] ?? 'Soluções' }}</a>
                <a href="#processo">{{ $c['MENU_2'] ?? 'Como funciona' }}</a>
                <a href="#sobre">{{ $c['MENU_3'] ?? 'Sobre' }}</a>
                <a href="#faq">{{ $c['MENU_4'] ?? 'Dúvidas' }}</a>
            </nav>

            <a href="{{ $whatsapp }}" target="_blank" class="btn btn-primary" style="padding: 10px 20px; font-size: 0.85rem;">
                <i class="fab fa-whatsapp"></i> {{ $c['SECTOR_CTA_PRIMARY'] ?? 'Falar Agora' }}
            </a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    @if($forceCinematic || !empty($c['MEDIA_HERO_FRAMES']))
        @include('gerador-template.partials.cinematic-hero', ['forceCinematic' => $forceCinematic])
    @else
    <section class="hero" id="inicio">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow"><i class="fas fa-sparkles"></i> {{ $c['HERO_TAG'] ?? $niche }}</span>
                <h1>{{ $c['HERO_TITULO'] ?? $brandName }}</h1>
                <p class="hero-sub">{{ $c['HERO_PARAGRAFO'] ?? '' }}</p>
                <div class="hero-actions">
                    <a href="{{ $whatsapp }}" target="_blank" class="btn btn-primary">
                        <i class="fab fa-whatsapp"></i> {{ $c['HERO_BTN_1'] ?? 'Solicitar Atendimento' }}
                    </a>
                    <a href="#servicos" class="btn btn-outline">{{ $c['HERO_BTN_2'] ?? 'Ver Soluções' }}</a>
                </div>
                <div class="hero-trust">
                    @if($registro !== '')
                        <div class="trust-pill"><i class="fas fa-id-badge"></i> {{ $registro }}</div>
                    @endif
                    <div class="trust-pill"><i class="fas fa-star"></i> {{ $c['HERO_BADGE_TITULO'] ?? 'Atendimento' }} · {{ $c['HERO_BADGE_SUBTITULO'] ?? 'Humano e consultivo' }}</div>
                </div>
            </div>

            <div class="hero-media">
                <div class="cover-frame ratio-4-5">
                    @if(!empty($c['VIDEO_HERO_URL']))
                        <video autoplay muted loop playsinline preload="metadata" poster="{{ $c['VIDEO_HERO_POSTER'] ?? $heroImg }}">
                            <source src="{{ $c['VIDEO_HERO_URL'] }}" type="video/mp4">
                        </video>
                    @else
                        <img src="{{ $heroImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/generico-hero.jpg';">
                    @endif
                </div>
                <div class="floating-card">
                    <div class="floating-icon"><i class="fas fa-award"></i></div>
                    <div>
                        <strong style="display:block; font-size:0.95rem; color:var(--ink-900);">{{ $c['HERO_BADGE_TITULO'] ?? 'Excelência' }}</strong>
                        <span style="font-size:0.8rem; color:var(--ink-500);">{{ $c['HERO_BADGE_SUBTITULO'] ?? $niche }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <div class="marquee">
        <div class="marquee-track">
            @for($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                <div class="marquee-item"><i class="fas fa-circle"></i> {{ $c['MARQUEE_1'] ?? $niche }}</div>
                <div class="marquee-item"><i class="fas fa-circle"></i> {{ $c['MARQUEE_2'] ?? 'ATENDIMENTO CONSULTIVO' }}</div>
                <div class="marquee-item"><i class="fas fa-circle"></i> {{ $c['MARQUEE_3'] ?? 'ALTA PERFORMANCE' }}</div>
                <div class="marquee-item"><i class="fas fa-circle"></i> {{ $c['MARQUEE_4'] ?? 'QUALIDADE COMPROVADA' }}</div>
                <div class="marquee-item"><i class="fas fa-circle"></i> {{ $c['MARQUEE_5'] ?? 'RESULTADOS REAIS' }}</div>
                <div class="marquee-item"><i class="fas fa-circle"></i> {{ $c['MARQUEE_6'] ?? $brandName }}</div>
            @endfor
        </div>
    </div>

    <!-- AI-SECTION:metricas:start -->
    <section class="bg-soft" style="padding: 56px 0;">
        <div class="container metrics-grid">
            @for($i = 1; $i <= 4; $i++)
                <div class="metric-card">
                    <div class="metric-val">{{ $c["METRIC_{$i}_VAL"] ?? '100%' }}</div>
                    <div class="metric-lbl">{{ $c["METRIC_{$i}_LBL"] ?? 'Qualidade' }}</div>
                </div>
            @endfor
        </div>
    </section>

    </section>

    <!-- AI-SECTION:servicos:start -->
    <section class="bg-soft" id="servicos">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">{{ $c['SERVICOS_TAG'] ?? 'Soluções' }}</span>
                <h2>{{ $c['SERVICOS_TITULO'] ?? "Nossas Soluções em {$niche}" }}</h2>
                <p>{{ $c['SERVICOS_SUBTITULO'] ?? '' }}</p>
            </div>
            @php $icons = ['fa-compass', 'fa-layer-group', 'fa-bolt', 'fa-shield-halved', 'fa-chart-line', 'fa-handshake']; @endphp
            <div class="cards-grid">
                @for($i = 1; $i <= 6; $i++)
                    <div class="service-card">
                        <div class="card-icon"><i class="fas {{ $icons[$i - 1] }}"></i></div>
                        <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Solução {$i}" }}</h3>
                        <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? '' }}</p>
                        <a href="{{ $whatsapp }}" target="_blank" class="card-link">Solicitar informações <i class="fas fa-arrow-right"></i></a>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    @if(! empty($processo))
        <!-- AI-SECTION:processo:start -->
        <section id="processo">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">{{ $c['PROCESSO_TAG'] ?? 'Como Funciona' }}</span>
                    <h2>{{ $c['PROCESSO_TITULO'] ?? 'Como funciona o atendimento' }}</h2>
                    <p>{{ $c['PROCESSO_SUBTITULO'] ?? '' }}</p>
                </div>
                <div class="processo-grid" style="grid-template-columns: repeat({{ min(4, max(1, count($processo))) }}, 1fr);">
                    @foreach($processo as $index => $passo)
                        <div class="processo-card">
                            <span class="processo-num">0{{ $index + 1 }}</span>
                            <h3>{{ $passo['titulo'] }}</h3>
                            <p>{{ $passo['texto'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- AI-SECTION:processo:end -->
    @endif

    <!-- AI-SECTION:sobre:start -->
    <section id="sobre">
        <div class="container split-grid">
            <div class="cover-frame ratio-4-3">
                <img src="{{ $aboutImg }}" alt="Sobre {{ $brandName }}" onerror="this.src='/images/setores/generico-sobre.jpg';">
            </div>
            <div>
                <span class="eyebrow">{{ $c['SOBRE_TAG'] ?? 'Sobre Nós' }}</span>
                <h2 style="font-size: clamp(1.75rem, 3vw, 2.4rem); margin-bottom: 16px;">{{ $c['SOBRE_TITULO'] ?? $brandName }}</h2>
                <p style="color: var(--ink-700); margin-bottom: 14px;">{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
                <p style="color: var(--ink-500); font-size: 0.96rem;">{{ $c['SOBRE_PARAGRAFO_2'] ?? '' }}</p>
                @if($registro !== '')
                    <p class="trust-pill" style="margin-bottom: 18px;"><i class="fas fa-id-badge"></i> {{ $registro }}</p>
                @endif
                <ul class="check-list">
                    @for($i = 1; $i <= 4; $i++)
                        @if(!empty($c["BENEFICIO_{$i}"]))
                            <li><i class="fas fa-check-circle"></i> <span>{{ $c["BENEFICIO_{$i}"] }}</span></li>
                        @endif
                    @endfor
                </ul>
                <a href="{{ $whatsapp }}" target="_blank" class="btn btn-primary">
                    <i class="fab fa-whatsapp"></i> {{ $c['SECTOR_CTA_PRIMARY'] ?? $c['PREMIUM_BTN_TEXTO'] ?? 'Falar com Especialista' }}
                </a>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:diferenciais:start -->
    <section class="bg-dark" id="diferenciais">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow" style="background: rgba(255,255,255,0.08); color: #FFFFFF; border-color: rgba(255,255,255,0.16);">{{ $c['DIFERENCIAIS_TAG'] ?? 'Diferenciais' }}</span>
                <h2 style="color: #FFFFFF;">{{ $c['DIFERENCIAIS_TITULO'] ?? 'Por que somos referência' }}</h2>
                <p>{{ $c['DIFERENCIAIS_SUBTITULO'] ?? '' }}</p>
            </div>
            @php $dIcons = ['fa-sliders', 'fa-shield-alt', 'fa-bolt', 'fa-trophy']; @endphp
            <div class="bento-grid">
                @for($i = 1; $i <= 4; $i++)
                    <div class="bento-card">
                        <div class="card-icon" style="background: color-mix(in srgb, var(--brand-primary) 24%, transparent); color: #FFFFFF;"><i class="fas {{ $dIcons[$i - 1] }}"></i></div>
                        <h3>{{ $c["DIFERENCIAL_{$i}_TITULO"] ?? "Diferencial {$i}" }}</h3>
                        <p>{{ $c["DIFERENCIAL_{$i}_TEXTO"] ?? '' }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- AI-SECTION:depoimentos:start -->
    @if(!empty($c['DEPOIMENTO_1_TEXTO']))
    <section class="bg-soft">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">{{ $c['DEPOIMENTOS_TAG'] ?? 'Depoimentos' }}</span>
                <h2>{{ $c['DEPOIMENTOS_TITULO'] ?? 'O que dizem nossos clientes' }}</h2>
            </div>
            <div class="cards-grid">
                @for($i = 1; $i <= 3; $i++)
                    <div class="testi-card">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testi-quote">{{ $c["DEPOIMENTO_{$i}_TEXTO"] ?? '' }}</p>
                        <div class="testi-author">
                            <strong>{{ $c["DEPOIMENTO_{$i}_NOME"] ?? 'Cliente' }}</strong>
                            <span>{{ $c["DEPOIMENTO_{$i}_TIPO"] ?? $niche }}</span>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>
    @endif

    <!-- AI-SECTION:faq:start -->
    <section id="faq">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Dúvidas</span>
                <h2>{{ $c['FAQ_TITULO'] ?? 'Perguntas Frequentes' }}</h2>
                <p>{{ $c['FAQ_SUBTITULO'] ?? '' }}</p>
            </div>
            <div class="faq-list">
                @for($i = 1; $i <= 4; $i++)
                    <div class="faq-item {{ $i === 1 ? 'open' : '' }}">
                        <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                            <span>{{ $c["FAQ_{$i}_PERGUNTA"] ?? '' }}</span>
                            <i class="fas fa-chevron-down" style="transition: transform .2s;"></i>
                        </button>
                        <div class="faq-a">{{ $c["FAQ_{$i}_RESPOSTA"] ?? '' }}</div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- AI-SECTION:contato:start -->
    <section id="contato" style="padding-top: 24px;">
        <div class="container">
            <div class="cta-banner">
                <h2>{{ $c['CTA_FINAL_TITULO'] ?? "Fale agora com a {$brandName}" }}</h2>
                <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" class="btn btn-primary" style="padding: 16px 36px; font-size: 1rem;">
                    <i class="fab fa-whatsapp"></i> {{ $c['CTA_FINAL_BTN'] ?? 'INICIAR ATENDIMENTO' }}
                </a>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:footer:start -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="brand-logo" style="margin-bottom: 16px;">
                        <span class="brand-badge">{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}</span>
                        <span class="brand-wordmark" style="color: #FFFFFF;">{{ $brandName }}</span>
                    </div>
                    <p style="font-size: 0.9rem; max-width: 340px;">{{ $c['FOOTER_SOBRE'] ?? '' }}</p>
                </div>
                <div>
                    <h4>Navegação</h4>
                    <ul>
                        <li><a href="#inicio">Início</a></li>
                        <li><a href="#servicos">{{ $c['MENU_1'] ?? 'Soluções' }}</a></li>
                        <li><a href="#processo">{{ $c['MENU_2'] ?? 'Como funciona' }}</a></li>
                        <li><a href="#sobre">{{ $c['MENU_3'] ?? 'Sobre' }}</a></li>
                        <li><a href="#faq">{{ $c['MENU_4'] ?? 'Dúvidas' }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Contato</h4>
                    <ul>
                        @if(!empty($c['TELEFONE']))<li><i class="fas fa-phone" style="color:var(--brand-primary); width:18px;"></i> {{ $c['TELEFONE'] }}</li>@endif
                        @if(!empty($c['EMAIL']))<li><i class="fas fa-envelope" style="color:var(--brand-primary); width:18px;"></i> {{ $c['EMAIL'] }}</li>@endif
                        @if(!empty($c['ENDERECO']))<li><i class="fas fa-map-marker-alt" style="color:var(--brand-primary); width:18px;"></i> {{ $c['ENDERECO'] }}</li>@endif
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ $brandName }}. Todos os direitos reservados.</span>
                <span>{{ $niche }}@if($registro !== '') · {{ $registro }}@endif</span>
            </div>
        </div>
    </footer>

    <a href="{{ $whatsapp }}" target="_blank" class="wpp-float" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
</body>
</html>
