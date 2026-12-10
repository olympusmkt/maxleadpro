{{-- Skill model: Copy · Oferta Express | skill: site-copy | base: template-lead-express | style: bold --}}
@php
    $c = $copyData ?? $copy ?? [];
    $primary = $c['PRIMARY_COLOR'] ?? '#EA580C';
    $secondary = $c['SECONDARY_COLOR'] ?? '#0B0F1A';
    $contrast = $c['PRIMARY_CONTRAST'] ?? '#FFFFFF';
    $brandName = $c['NOME_EMPRESA'] ?? ($lead->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead->niche ?? 'Serviços Especializados');
    $logoUrl = $c['LOGO_URL'] ?? null;
    $heroImg = $c['HERO_IMAGE'] ?? '/images/setores/generico-hero.jpg';
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';
    $headingFont = ($c['SECTOR_TYPOGRAPHY'] ?? 'sans') === 'serif'
        ? 'Fraunces, Georgia, serif'
        : 'Plus Jakarta Sans, sans-serif';
    $registro = trim((string) ($c['REGISTRO_PROFISSIONAL'] ?? ''));
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brandName }} | Oferta Especial</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root { --brand: {{ $primary }}; --contrast: {{ $contrast }}; --ink: #F8FAFC; --muted: #94A3B8; --bg: #080B12; --card: #10151F; --line: rgba(148,163,184,0.16); }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.55; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4 { font-family: {{ $headingFont }}; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; border-radius: 10px; padding: 14px 24px; font-weight: 800; font-size: 0.92rem; transition: transform .2s ease, box-shadow .2s ease; }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--brand); color: var(--contrast); box-shadow: 0 16px 36px -16px var(--brand); }
        .btn-outline { border: 1px solid var(--line); color: var(--ink); background: rgba(255,255,255,0.03); }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase; color: var(--brand); }
        .eyebrow::before { content: ''; width: 22px; height: 2px; background: var(--brand); }

        .topbar { background: var(--brand); color: var(--contrast); text-align: center; font-size: 0.78rem; font-weight: 700; padding: 8px 14px; }
        .nav { border-bottom: 1px solid var(--line); }
        .nav-inner { height: 70px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .brand { display: flex; align-items: center; gap: 9px; font-weight: 800; }
        .brand img { height: 32px; }
        .brand-mark { width: 34px; height: 34px; border-radius: 9px; background: var(--brand); color: var(--contrast); display: flex; align-items: center; justify-content: center; font-weight: 900; }
        .nav .btn { padding: 10px 18px; font-size: 0.8rem; }

        .hero { padding: 64px 0 54px; }
        .hero-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 40px; align-items: center; }
        .hero h1 { font-size: clamp(2.2rem, 4.6vw, 3.9rem); line-height: 1.03; letter-spacing: -0.03em; margin: 14px 0 16px; }
        .hero h1 span { color: var(--brand); }
        .hero p { color: var(--muted); font-size: 1rem; max-width: 560px; }
        .hero-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 24px; }
        .hero-proof { display: flex; gap: 18px; flex-wrap: wrap; margin-top: 24px; font-size: 0.78rem; color: var(--muted); }
        .hero-proof i { color: #FBBF24; margin-right: 5px; }
        .hero-media { position: relative; border-radius: 20px; overflow: hidden; border: 1px solid var(--line); }
        .hero-media img { width: 100%; height: 400px; object-fit: cover; display: block; }
        .hero-media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 45%, rgba(8,11,18,0.75)); }
        .hero-media .tag { position: absolute; top: 14px; left: 14px; z-index: 2; background: rgba(8,11,18,0.82); border: 1px solid var(--line); border-radius: 999px; padding: 7px 12px; font-size: 0.72rem; color: #E2E8F0; }
        .hero-media .tag i { color: var(--brand); }

        .benefits { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 44px; }
        .benefit { border: 1px solid var(--line); border-radius: 14px; padding: 18px; background: var(--card); }
        .benefit i { color: var(--brand); margin-bottom: 9px; display: block; }
        .benefit h4 { font-size: 0.86rem; margin-bottom: 4px; }
        .benefit p { font-size: 0.75rem; color: var(--muted); }

        .section { padding: 68px 0; }
        .section-head { text-align: center; max-width: 680px; margin: 0 auto 32px; }
        .section-head h2 { font-size: clamp(1.7rem, 3.4vw, 2.7rem); margin: 10px 0 8px; }
        .section-head p { color: var(--muted); font-size: 0.94rem; }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .step { border: 1px solid var(--line); border-radius: 16px; padding: 24px; background: var(--card); }
        .step b { width: 34px; height: 34px; border-radius: 9px; background: color-mix(in srgb, var(--brand) 16%, transparent); color: var(--brand); display: flex; align-items: center; justify-content: center; margin-bottom: 12px; font-size: 0.8rem; }
        .step h4 { font-size: 0.92rem; margin-bottom: 5px; }
        .step p { font-size: 0.8rem; color: var(--muted); }

        .faq-list { max-width: 780px; margin: 0 auto; display: grid; gap: 10px; }
        .faq-item { border: 1px solid var(--line); border-radius: 14px; background: var(--card); overflow: hidden; }
        .faq-q { width: 100%; background: none; border: 0; color: var(--ink); text-align: left; padding: 16px 18px; font: inherit; font-weight: 700; display: flex; justify-content: space-between; gap: 10px; cursor: pointer; }
        .faq-a { display: none; padding: 0 18px 16px; color: var(--muted); font-size: 0.84rem; }
        .faq-item.open .faq-a { display: block; }

        .offer { display: grid; grid-template-columns: 1fr 1fr; gap: 34px; align-items: center; }
        .offer-media img { width: 100%; height: 400px; object-fit: cover; border-radius: 20px; }
        .offer h2 { font-size: clamp(1.8rem, 3.4vw, 2.7rem); margin: 10px 0 12px; }
        .offer p { color: var(--muted); font-size: 0.92rem; margin-bottom: 10px; }
        .offer ul { list-style: none; display: flex; flex-direction: column; gap: 9px; margin: 18px 0 22px; }
        .offer li { display: flex; gap: 8px; font-size: 0.85rem; color: #CBD5E1; }
        .offer li i { color: var(--brand); margin-top: 3px; }

        .testimonials { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .testi { border: 1px solid var(--line); border-radius: 16px; padding: 22px; background: var(--card); }
        .testi .stars { color: #FBBF24; font-size: 0.7rem; margin-bottom: 9px; }
        .testi p { font-size: 0.83rem; color: #CBD5E1; margin-bottom: 13px; }
        .testi strong { font-size: 0.8rem; }
        .testi span { display: block; font-size: 0.7rem; color: var(--muted); }

        .final { padding: 0 0 80px; }
        .final-box { border: 1px solid color-mix(in srgb, var(--brand) 40%, var(--line)); border-radius: 22px; padding: 54px 26px; text-align: center; background: radial-gradient(circle at 50% 0%, color-mix(in srgb, var(--brand) 22%, transparent), transparent 65%), var(--card); }
        .final-box h2 { font-size: clamp(1.8rem, 3.6vw, 2.8rem); margin-bottom: 10px; }
        .final-box p { color: var(--muted); max-width: 560px; margin: 0 auto 22px; }
        .form { display: flex; gap: 8px; max-width: 520px; margin: 0 auto; flex-wrap: wrap; }
        .form input { flex: 1; min-width: 180px; background: rgba(0,0,0,0.3); border: 1px solid var(--line); color: var(--ink); border-radius: 10px; padding: 13px 14px; font: inherit; font-size: 0.85rem; }
        .form input::placeholder { color: var(--muted); }
        .wpp-float { position: fixed; right: 18px; bottom: 18px; width: 54px; height: 54px; border-radius: 50%; background: #25D366; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; box-shadow: 0 16px 32px -12px rgba(37,211,102,0.55); z-index: 40; }
        footer { border-top: 1px solid var(--line); padding: 24px 0; font-size: 0.75rem; color: var(--muted); }
        .footer-inner { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }

        @media (max-width: 950px) {
            .hero-grid, .offer { grid-template-columns: 1fr; }
            .hero-media img, .offer-media img { height: 300px; }
            .benefits { grid-template-columns: 1fr 1fr; }
            .steps, .testimonials { grid-template-columns: 1fr; }
        }
        @media (max-width: 540px) {
            .container { width: calc(100% - 28px); }
            .benefits { grid-template-columns: 1fr; }
            body { padding-bottom: 74px; }
            .nav .btn { display: none; }
        }
    </style>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<style id="skill-model-skin">
/* ===== Skill model: Copy · Oferta Express · skill site-copy · base template-lead-express ===== */
:root{
    --skill-accent: #F97316;
    --skill-accent-soft: #F973161f;
    --skill-bg: #0B0D10;
    --skill-bg-alt: #12161C;
    --skill-ink: #F5F1EA;
    --skill-muted: #B7AEA2;
    --skill-line: rgba(255,255,255,0.10);
    --brand-primary: #F97316 !important;
    --brand-secondary: #F5F1EA !important;
    --brand-contrast: #0A0806 !important;
    --ink-900: #F5F1EA !important;
    --ink-700: #B7AEA2 !important;
    --ink-500: #B7AEA2 !important;
    --surface-0: #0B0D10 !important;
    --surface-50: #12161C !important;
    --surface-100: #12161C !important;
    --border: rgba(255,255,255,0.10) !important;
}
body.skill-model{background:#0B0D10 !important;color:#F5F1EA !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .brand-wordmark{font-family:'Plus Jakarta Sans', 'Inter', sans-serif !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .logo-text,body.skill-model .brand-wordmark{color:#F5F1EA !important;}
body.skill-model .site-header,body.skill-model .header{background:rgba(11,13,16,0.92) !important;border-color:rgba(255,255,255,0.10) !important;}
body.skill-model .site-nav a,body.skill-model .nav a{color:#B7AEA2 !important;}
body.skill-model .site-nav a:hover,body.skill-model .nav a:hover{color:#F97316 !important;}
body.skill-model .hero{background:#12161C !important;}
body.skill-model .hero-sub,body.skill-model p,body.skill-model li{color:#B7AEA2 !important;}
body.skill-model .bg-soft,body.skill-model .sec-alt,body.skill-model .section{background:#12161C !important;color:#F5F1EA !important;}
body.skill-model .bg-dark{background:#F5F1EA !important;color:#0B0D10 !important;}
body.skill-model .btn-primary{background:#F97316 !important;color:#0A0806 !important;border-color:#F97316 !important;}
body.skill-model .btn-outline{border-color:#F5F1EA !important;color:#F5F1EA !important;}
body.skill-model .eyebrow{background:#F973161f !important;color:#F97316 !important;border-color:#F9731640 !important;}
body.skill-model .brand-badge{background:#F97316 !important;color:#0A0806 !important;}
body.skill-model .cover-frame{border-color:rgba(255,255,255,0.10) !important;}
body.skill-model .trust-pill i,body.skill-model .stat-value,body.skill-model .card-title{color:#F97316 !important;}body.skill-model .hero h1{text-transform:uppercase !important;font-weight:900 !important;letter-spacing:-0.035em !important;}
body.skill-model .btn,body.skill-model .eyebrow,body.skill-model .cover-frame,body.skill-model .card{border-radius:0 !important;}
body.skill-model .section{padding-top:56px !important;padding-bottom:56px !important;}
body.skill-model .eyebrow{letter-spacing:.22em !important;}
</style>
</head>
<body class="skill-model skin-bold">
    <div class="topbar"><i class="fas fa-bolt"></i> Atendimento rápido pelo WhatsApp · resposta em poucos minutos</div>
    <nav class="nav">
        <div class="container nav-inner">
            <a href="#inicio" class="brand">
                @if($logoUrl)<img src="{{ $logoUrl }}" alt="{{ $brandName }}">@else<span class="brand-mark">{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}</span>@endif
                <span>{{ $brandName }}</span>
            </a>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> Quero atendimento</a>
        </div>
    </nav>

    <!-- AI-SECTION:hero:start -->
    <header class="hero" id="inicio">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <span class="eyebrow">{{ $c['HERO_TAG'] ?? 'Oferta especial' }}</span>
                    <h1>{{ $c['HERO_TITULO'] ?? 'Resolva o que você precisa' }} <span>sem complicação.</span></h1>
                    <p>{{ $c['HERO_PARAGRAFO'] ?? '' }}</p>
                    <div class="hero-actions">
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['HERO_BTN_1'] ?? 'Falar no WhatsApp' }}</a>
                        <a href="#oferta" class="btn btn-outline">{{ $c['HERO_BTN_2'] ?? 'Ver detalhes' }}</a>
                    </div>
                    <div class="hero-proof">
                        <span><i class="fas fa-star"></i> {{ $c['HERO_BADGE_TITULO'] ?? 'Atendimento' }}</span>
                        <span><i class="fas fa-shield-halved"></i> Atendimento seguro</span>
                        <span><i class="fas fa-clock"></i> Resposta rápida</span>
                    </div>
                </div>
                <div class="hero-media">
                    <img src="{{ $heroImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/generico-hero.jpg';">
                    <span class="tag"><i class="fas fa-circle-check"></i> Vagas limitadas nesta semana</span>
                </div>
            </div>
            <div class="benefits">
                @for($i = 1; $i <= 4; $i++)
                    @if(!empty($c["BENEFICIO_{$i}"]))
                        <div class="benefit"><i class="fas {{ ['fa-check','fa-bolt','fa-heart','fa-award'][$i-1] ?? 'fa-check' }}"></i><h4>{{ $c["BENEFICIO_{$i}"] }}</h4><p>Feito para gerar resultado real no seu dia a dia.</p></div>
                    @endif
                @endfor
            </div>
        </div>
    </header>
    <!-- AI-SECTION:hero:end -->

    <!-- AI-SECTION:oferta:start -->
    <section class="section" id="oferta">
        <div class="container offer">
            <div class="offer-media"><img src="{{ $c['ABOUT_IMAGE'] ?? '/images/setores/generico-sobre.jpg' }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/generico-sobre.jpg';"></div>
            <div>
                <span class="eyebrow">Como funciona</span>
                <h2>{{ $c['SOBRE_TITULO'] ?? 'Simples, rápido e sem burocracia' }}</h2>
                <p>{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
                <ul>
                    <li><i class="fas fa-check-circle"></i> Você chama no WhatsApp e conta o que precisa.</li>
                    <li><i class="fas fa-check-circle"></i> Nossa equipe responde com a melhor solução.</li>
                    <li><i class="fas fa-check-circle"></i> Atendimento ágil, transparente e sem surpresas.</li>
                    <li><i class="fas fa-check-circle"></i> Acompanhamento até a entrega do resultado.</li>
                </ul>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['PREMIUM_BTN_TEXTO'] ?? 'Quero falar agora' }}</a>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:oferta:end -->

    <!-- AI-SECTION:prova:start -->
    @if(!empty($c['DEPOIMENTO_1_TEXTO']))
    <section class="section" style="padding-top:0;">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Quem já resolveu</span><h2>{{ $c['DEPOIMENTOS_TITULO'] ?? 'O que dizem sobre nós' }}</h2></div>
            <div class="testimonials">
                @for($i = 1; $i <= 3; $i++)
                    <article class="testi">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p>{{ $c["DEPOIMENTO_{$i}_TEXTO"] ?? '' }}</p>
                        <strong>{{ $c["DEPOIMENTO_{$i}_NOME"] ?? 'Cliente' }}</strong>
                        <span>{{ $c["DEPOIMENTO_{$i}_TIPO"] ?? $niche }}</span>
                    </article>
                @endfor
            </div>
        </div>
    </section>
    @endif
    <!-- AI-SECTION:prova:end -->

    <!-- AI-SECTION:faq:start -->
    <section class="section" id="faq" style="padding-top:0;">
        <div class="container">
            <div class="section-head"><span class="eyebrow">{{ $c['FAQ_TITULO'] ?? 'Dúvidas' }}</span><h2>{{ $c['FAQ_TITULO'] ?? 'Perguntas frequentes' }}</h2><p>{{ $c['FAQ_SUBTITULO'] ?? '' }}</p></div>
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

    <!-- AI-SECTION:cta:start -->
    <section class="final" id="contato">
        <div class="container">
            <div class="final-box">
                <h2>{{ $c['CTA_FINAL_TITULO'] ?? 'Pronto para resolver agora?' }}</h2>
                <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? 'Preencha seu nome e WhatsApp ou fale direto com a equipe.' }}</p>
                <form class="form" onsubmit="return sendExpress(event)">
                    <input type="text" id="expressName" placeholder="Seu nome" required>
                    <input type="tel" id="expressPhone" placeholder="Seu WhatsApp" required>
                    <button type="submit" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['CTA_FINAL_BTN'] ?? 'Quero atendimento' }}</button>
                </form>
                <div style="margin-top:14px; font-size:0.72rem; color:var(--muted);">Ao enviar, você será direcionado ao WhatsApp da equipe.</div>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:cta:end -->

    <footer><div class="container footer-inner"><span>&copy; {{ date('Y') }} {{ $brandName }}.</span><span>{{ $niche }} · {{ $c['TELEFONE'] ?? '' }}@if($registro !== '') · {{ $registro }}@endif</span></div></footer>
    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="wpp-float" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
    <script>
        function sendExpress(event) {
            event.preventDefault();
            const name = document.getElementById('expressName').value.trim();
            const phone = document.getElementById('expressPhone').value.trim();
            const base = @json($whatsapp);
            const sep = base.includes('?') ? '&' : '?';
            const text = encodeURIComponent('Olá! Meu nome é ' + name + ' e meu WhatsApp é ' + phone + '. Gostaria de um atendimento.');
            window.open(base + sep + 'text=' + text, '_blank', 'noopener');
            return false;
        }
    </script>
</body>
</html>
