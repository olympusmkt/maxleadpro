{{-- Skill model: LP Setor · Pricing Local | skill: lp-por-setor | base: template-pricing-local | style: pricing --}}
@php
    $c = $copyData ?? $copy ?? [];
    $primary = $c['PRIMARY_COLOR'] ?? '#0F766E';
    $secondary = $c['SECONDARY_COLOR'] ?? '#0F172A';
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
    <title>{{ $brandName }} | Planos e Preços</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root { --brand: {{ $primary }}; --brand-contrast: {{ $contrast }}; --ink: #0F172A; --muted: #64748B; --bg: #F8FAFC; --card: #FFFFFF; --line: #E2E8F0; --soft: #F1F5F9; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.55; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4 { font-family: {{ $headingFont }}; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1160px, calc(100% - 40px)); margin: 0 auto; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; border-radius: 10px; padding: 13px 22px; font-weight: 800; font-size: 0.9rem; transition: transform .2s ease, box-shadow .2s ease; }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--brand); color: var(--brand-contrast); box-shadow: 0 14px 30px -16px var(--brand); }
        .btn-outline { border: 1px solid var(--line); color: var(--ink); background: #FFF; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.14em; color: var(--brand); }
        .eyebrow::before { content: ''; width: 22px; height: 2px; background: var(--brand); }

        .nav { background: rgba(255,255,255,0.9); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 20; }
        .nav-inner { height: 72px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .brand { display: flex; align-items: center; gap: 9px; font-weight: 800; }
        .brand img { height: 34px; }
        .brand-mark { width: 36px; height: 36px; border-radius: 10px; background: var(--brand); color: var(--brand-contrast); display: flex; align-items: center; justify-content: center; font-weight: 900; }
        .nav-links { display: flex; gap: 22px; font-size: 0.84rem; color: var(--muted); }
        .nav-links a:hover { color: var(--brand); }

        .hero { padding: 70px 0 38px; }
        .hero-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 40px; align-items: center; }
        .hero h1 { font-size: clamp(2.1rem, 4vw, 3.4rem); line-height: 1.06; letter-spacing: -0.03em; margin: 14px 0 16px; }
        .hero p { color: var(--muted); font-size: 1rem; max-width: 560px; }
        .hero-chips { display: flex; gap: 9px; flex-wrap: wrap; margin-top: 22px; }
        .hero-chips span { background: #FFF; border: 1px solid var(--line); border-radius: 999px; padding: 7px 12px; font-size: 0.76rem; color: var(--muted); }
        .hero-chips i { color: var(--brand); margin-right: 5px; }
        .hero-media { position: relative; border-radius: 22px; overflow: hidden; box-shadow: 0 28px 60px -30px rgba(15,23,42,0.4); }
        .hero-media img { width: 100%; height: 380px; object-fit: cover; display: block; }
        .hero-media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 45%, rgba(15,23,42,0.45)); }
        .hero-media .float { position: absolute; left: 16px; bottom: 16px; z-index: 2; background: rgba(255,255,255,0.96); border-radius: 12px; padding: 10px 14px; font-size: 0.78rem; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 8px; }

        .plans { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 46px; }
        .plan { background: var(--card); border: 1px solid var(--line); border-radius: 18px; padding: 26px 22px; display: flex; flex-direction: column; position: relative; }
        .plan.featured { border-color: color-mix(in srgb, var(--brand) 45%, var(--line)); box-shadow: 0 24px 50px -32px color-mix(in srgb, var(--brand) 55%, transparent); transform: translateY(-6px); }
        .plan-badge { position: absolute; top: -12px; right: 18px; background: var(--brand); color: var(--brand-contrast); border-radius: 999px; padding: 5px 11px; font-size: 0.64rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; }
        .plan h3 { font-size: 1.05rem; }
        .plan-desc { color: var(--muted); font-size: 0.8rem; min-height: 38px; margin-top: 4px; }
        .plan-price { margin: 18px 0 4px; display: flex; align-items: baseline; gap: 5px; }
        .plan-price strong { font-size: 2rem; font-weight: 800; letter-spacing: -0.03em; }
        .plan-price span { color: var(--muted); font-size: 0.74rem; }
        .plan ul { list-style: none; margin: 18px 0 22px; display: flex; flex-direction: column; gap: 9px; }
        .plan li { font-size: 0.82rem; color: #334155; display: flex; gap: 8px; }
        .plan li i { color: var(--brand); margin-top: 3px; }
        .plan .btn { margin-top: auto; width: 100%; }

        .guarantee { margin-top: 22px; display: flex; gap: 18px; flex-wrap: wrap; justify-content: center; color: var(--muted); font-size: 0.78rem; }
        .guarantee i { color: var(--brand); margin-right: 5px; }

        .section { padding: 72px 0; }
        .section-head { text-align: center; max-width: 680px; margin: 0 auto 34px; }
        .section-head h2 { font-size: clamp(1.6rem, 3vw, 2.4rem); margin: 10px 0 8px; letter-spacing: -0.02em; }
        .section-head p { color: var(--muted); font-size: 0.94rem; }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .step { background: #FFF; border: 1px solid var(--line); border-radius: 16px; padding: 22px; }
        .step b { width: 34px; height: 34px; border-radius: 9px; background: color-mix(in srgb, var(--brand) 12%, white); color: var(--brand); display: flex; align-items: center; justify-content: center; margin-bottom: 12px; font-size: 0.8rem; }
        .step h4 { font-size: 0.92rem; margin-bottom: 5px; }
        .step p { font-size: 0.8rem; color: var(--muted); }

        .faq { max-width: 780px; margin: 0 auto; display: flex; flex-direction: column; gap: 9px; }
        .faq-item { border: 1px solid var(--line); border-radius: 12px; background: #FFF; overflow: hidden; }
        .faq-q { width: 100%; background: none; border: 0; text-align: left; padding: 15px 17px; font: inherit; font-weight: 700; font-size: 0.88rem; display: flex; justify-content: space-between; gap: 10px; cursor: pointer; color: var(--ink); }
        .faq-a { display: none; padding: 0 17px 15px; color: var(--muted); font-size: 0.83rem; }
        .faq-item.open .faq-a { display: block; }
        .faq-item.open .faq-q i { transform: rotate(180deg); }
        .faq-q i { transition: transform .2s; }

        .final { padding: 0 0 80px; }
        .final-box { background: linear-gradient(135deg, var(--ink), #1E293B); color: #FFF; border-radius: 22px; padding: 54px 26px; text-align: center; }
        .final-box h2 { font-size: clamp(1.7rem, 3.2vw, 2.5rem); margin-bottom: 10px; }
        .final-box p { color: #CBD5E1; max-width: 560px; margin: 0 auto 22px; }
        .final-box .btn-primary { background: var(--brand); color: var(--brand-contrast); }
        .wpp-float { position: fixed; right: 18px; bottom: 18px; width: 54px; height: 54px; border-radius: 50%; background: #25D366; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; box-shadow: 0 16px 32px -12px rgba(37,211,102,0.55); z-index: 40; }
        footer { border-top: 1px solid var(--line); padding: 24px 0; font-size: 0.76rem; color: var(--muted); }
        .footer-inner { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }

        @media (max-width: 950px) {
            .hero-grid { grid-template-columns: 1fr; }
            .hero-media img { height: 300px; }
            .plans { grid-template-columns: 1fr; max-width: 540px; margin: 36px auto 0; }
            .plan.featured { transform: none; }
            .steps { grid-template-columns: 1fr; }
            .nav-links { display: none; }
        }
        @media (max-width: 540px) {
            .container { width: calc(100% - 28px); }
            body { padding-bottom: 74px; }
        }
    </style>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<style id="skill-model-skin">
/* ===== Skill model: LP Setor · Pricing Local · skill lp-por-setor · base template-pricing-local ===== */
:root{
    --skill-accent: #C8794A;
    --skill-accent-soft: #C8794A1f;
    --skill-bg: #FFFDF8;
    --skill-bg-alt: #F7F0E2;
    --skill-ink: #1A1712;
    --skill-muted: #6B6252;
    --skill-line: #E8DDCA;
    --brand-primary: #C8794A !important;
    --brand-secondary: #1A1712 !important;
    --brand-contrast: #FFFFFF !important;
    --ink-900: #1A1712 !important;
    --ink-700: #6B6252 !important;
    --ink-500: #6B6252 !important;
    --surface-0: #FFFDF8 !important;
    --surface-50: #F7F0E2 !important;
    --surface-100: #F7F0E2 !important;
    --border: #E8DDCA !important;
}
body.skill-model{background:#FFFDF8 !important;color:#1A1712 !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .brand-wordmark{font-family:'Plus Jakarta Sans', 'Inter', sans-serif !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .logo-text,body.skill-model .brand-wordmark{color:#1A1712 !important;}
body.skill-model .site-header,body.skill-model .header{background:rgba(255,255,255,0.92) !important;border-color:#E8DDCA !important;}
body.skill-model .site-nav a,body.skill-model .nav a{color:#6B6252 !important;}
body.skill-model .site-nav a:hover,body.skill-model .nav a:hover{color:#C8794A !important;}
body.skill-model .hero{background:#F7F0E2 !important;}
body.skill-model .hero-sub,body.skill-model p,body.skill-model li{color:#6B6252 !important;}
body.skill-model .bg-soft,body.skill-model .sec-alt,body.skill-model .section{background:#F7F0E2 !important;color:#1A1712 !important;}
body.skill-model .bg-dark{background:#1A1712 !important;color:#FFFDF8 !important;}
body.skill-model .btn-primary{background:#C8794A !important;color:#FFFFFF !important;border-color:#C8794A !important;}
body.skill-model .btn-outline{border-color:#1A1712 !important;color:#1A1712 !important;}
body.skill-model .eyebrow{background:#C8794A1f !important;color:#C8794A !important;border-color:#C8794A40 !important;}
body.skill-model .brand-badge{background:#C8794A !important;color:#FFFFFF !important;}
body.skill-model .cover-frame{border-color:#E8DDCA !important;}
body.skill-model .trust-pill i,body.skill-model .stat-value,body.skill-model .card-title{color:#C8794A !important;}body.skill-model .btn,body.skill-model .eyebrow{border-radius:8px !important;}
body.skill-model .card{border-radius:10px !important;}
body.skill-model .section{padding-top:64px !important;padding-bottom:64px !important;}
</style>
</head>
<body class="skill-model skin-pricing">
    <nav class="nav">
        <div class="container nav-inner">
            <a href="#inicio" class="brand">
                @if($logoUrl)<img src="{{ $logoUrl }}" alt="{{ $brandName }}">@else<span class="brand-mark">{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}</span>@endif
                <span>{{ $brandName }}</span>
            </a>
            <div class="nav-links"><a href="#planos">Planos</a><a href="#como-funciona">Como funciona</a><a href="#faq">Dúvidas</a></div>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </nav>

    <!-- AI-SECTION:hero:start -->
    <header class="hero" id="inicio">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <span class="eyebrow">{{ $c['PRICING_TAG'] ?? 'Planos & Preços' }}</span>
                    <h1>{{ $c['PRICING_TITULO'] ?? 'Planos claros para resultados reais' }}</h1>
                    <p>{{ $c['PRICING_SUBTITULO'] ?? 'Escolha o nível de acompanhamento ideal para o seu momento. Sem letras miúdas.' }}</p>
                    <div class="hero-chips">
                        <span><i class="fas fa-check"></i> Escopo definido</span>
                        <span><i class="fas fa-check"></i> Atendimento próximo</span>
                        <span><i class="fas fa-star"></i> {{ $c['HERO_BADGE_TITULO'] ?? 'Atendimento' }}</span>
                    </div>
                </div>
                <div class="hero-media">
                    <img src="{{ $heroImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/generico-hero.jpg';">
                    <div class="float"><i class="fas fa-shield-halved" style="color:var(--brand);"></i> Compromisso com o resultado</div>
                </div>
            </div>

            <div class="plans" id="planos">
                @for($i = 1; $i <= 3; $i++)
                    @php $featured = !empty($c["PLANO_{$i}_DESTAQUE"]); @endphp
                    <article class="plan {{ $featured ? 'featured' : '' }}">
                        @if($featured)<span class="plan-badge">{{ $c["PLANO_{$i}_DESTAQUE"] }}</span>@endif
                        <h3>{{ $c["PLANO_{$i}_NOME"] ?? 'Plano '.$i }}</h3>
                        <p class="plan-desc">{{ $c["PLANO_{$i}_DESCRICAO"] ?? '' }}</p>
                        <div class="plan-price"><strong>{{ $c["PLANO_{$i}_PRECO"] ?? 'R$ 0' }}</strong><span>/ {{ $c["PLANO_{$i}_PERIODO"] ?? 'projeto' }}</span></div>
                        <ul>
                            @for($j = 1; $j <= 5; $j++)
                                @if(!empty($c["PLANO_{$i}_ITEM_{$j}"]))<li><i class="fas fa-check-circle"></i> {{ $c["PLANO_{$i}_ITEM_{$j}"] }}</li>@endif
                            @endfor
                        </ul>
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn {{ $featured ? 'btn-primary' : 'btn-outline' }}">{{ $c["PLANO_{$i}_CTA"] ?? 'Escolher plano' }}</a>
                    </article>
                @endfor
            </div>
            <div class="guarantee">
                <span><i class="fas fa-lock"></i> {{ $c['PRICING_GARANTIA'] ?? 'Transparência em cada etapa.' }}</span>
                <span><i class="fas fa-circle-info"></i> {{ $c['PRICING_NOTA'] ?? 'Valores de exemplo. Personalize no editor.' }}</span>
            </div>
        </div>
    </header>
    <!-- AI-SECTION:hero:end -->

    <!-- AI-SECTION:como-funciona:start -->
    <section class="section" id="como-funciona" style="padding-top:40px;">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Como funciona</span>
                <h2>Do primeiro contato à entrega</h2>
                <p>Um processo simples, com acompanhamento próximo e comunicação clara.</p>
            </div>
            <div class="steps">
                <div class="step"><b>01</b><h4>Diagnóstico</h4><p>Entendemos o seu momento, objetivos e prioridades.</p></div>
                <div class="step"><b>02</b><h4>Plano sob medida</h4><p>Recomendamos o nível de atendimento ideal para você.</p></div>
                <div class="step"><b>03</b><h4>Execução e acompanhamento</h4><p>Colocamos o plano em prática com prazos e retorno claros.</p></div>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:como-funciona:end -->

    <!-- AI-SECTION:faq:start -->
    <section class="section" id="faq" style="padding-top:0;">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Dúvidas</span><h2>{{ $c['FAQ_TITULO'] ?? 'Perguntas frequentes' }}</h2></div>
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
                <h2>{{ $c['CTA_FINAL_TITULO'] ?? 'Vamos encontrar o plano ideal?' }}</h2>
                <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? 'Fale com a equipe pelo WhatsApp e receba uma recomendação personalizada.' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['CTA_FINAL_BTN'] ?? 'Falar no WhatsApp' }}</a>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:cta:end -->

    <footer><div class="container footer-inner"><span>&copy; {{ date('Y') }} {{ $brandName }}.</span><span>{{ $niche }} · {{ $c['TELEFONE'] ?? '' }}@if($registro !== '') · {{ $registro }}@endif</span></div></footer>
    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="wpp-float" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
</body>
</html>
