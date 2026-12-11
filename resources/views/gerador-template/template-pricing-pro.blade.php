@php
    $c = $copyData ?? $copy ?? [];
    $primary = \App\Services\TemplateGeneratorService::readableAccent($c['PRIMARY_COLOR'] ?? '#F59E0B', true);
    $secondary = $c['SECONDARY_COLOR'] ?? '#0B0F1A';
    $contrast = \App\Services\TemplateGeneratorService::contrastColor($primary, '#FFFFFF', '#0B0F1A');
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
    <title>{{ $brandName }} | Planos & Preços</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: {{ $primary }};
            --brand-contrast: {{ $contrast }};
            --ink: #F8FAFC;
            --muted: #94A3B8;
            --bg: #070A12;
            --card: #0D1220;
            --line: rgba(148,163,184,0.16);
            --radius: 20px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.55; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, h4 { font-family: {{ $headingFont }}; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1180px, calc(100% - 40px)); margin: 0 auto; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; border-radius: 999px; padding: 14px 26px; font-weight: 800; font-size: 0.92rem; transition: transform .2s ease, box-shadow .2s ease; }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--brand); color: var(--brand-contrast); box-shadow: 0 14px 34px -14px var(--brand); }
        .btn-outline { border: 1px solid var(--line); color: var(--ink); background: rgba(255,255,255,0.03); }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 0.74rem; font-weight: 800; letter-spacing: 0.16em; text-transform: uppercase; color: var(--brand); }
        .eyebrow::before { content: ''; width: 24px; height: 1px; background: var(--brand); }

        .nav { position: sticky; top: 0; z-index: 20; background: rgba(7,10,18,0.82); backdrop-filter: blur(14px); border-bottom: 1px solid var(--line); }
        .nav-inner { height: 74px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.05rem; }
        .brand img { height: 36px; width: auto; }
        .brand-mark { width: 38px; height: 38px; border-radius: 12px; background: linear-gradient(135deg, var(--brand), #FBBF24); color: #0B0F1A; display: flex; align-items: center; justify-content: center; font-weight: 900; }
        .nav-links { display: flex; gap: 26px; font-size: 0.86rem; color: var(--muted); }
        .nav-links a:hover { color: var(--ink); }
        .nav .btn { padding: 10px 18px; font-size: 0.82rem; }

        .hero { position: relative; padding: 96px 0 64px; overflow: hidden; }
        .hero::before { content: ''; position: absolute; inset: -30% 10% auto; height: 520px; background: radial-gradient(ellipse, color-mix(in srgb, var(--brand) 22%, transparent), transparent 65%); filter: blur(20px); pointer-events: none; }
        .hero-head { max-width: 780px; margin: 0 auto 42px; text-align: center; position: relative; }
        .hero-head h1 { font-size: clamp(2.2rem, 5vw, 4rem); line-height: 1.05; font-weight: 800; letter-spacing: -0.03em; margin: 16px 0 18px; }
        .hero-head p { color: var(--muted); font-size: 1.05rem; max-width: 620px; margin: 0 auto; }
        .hero-badges { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-top: 26px; }
        .hero-badges span { border: 1px solid var(--line); border-radius: 999px; padding: 8px 14px; font-size: 0.78rem; color: #CBD5E1; background: rgba(255,255,255,0.03); }
        .hero-badges i { color: var(--brand); margin-right: 6px; }

        .plans { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; align-items: stretch; }
        .plan { position: relative; background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.015)); border: 1px solid var(--line); border-radius: var(--radius); padding: 30px 26px; display: flex; flex-direction: column; }
        .plan.featured { border-color: color-mix(in srgb, var(--brand) 55%, var(--line)); box-shadow: 0 28px 70px -38px color-mix(in srgb, var(--brand) 70%, transparent); background: linear-gradient(180deg, color-mix(in srgb, var(--brand) 10%, rgba(255,255,255,0.03)), rgba(255,255,255,0.015)); }
        .plan-badge { position: absolute; top: -13px; right: 22px; background: var(--brand); color: var(--brand-contrast); border-radius: 999px; padding: 6px 12px; font-size: 0.68rem; font-weight: 900; letter-spacing: 0.06em; text-transform: uppercase; }
        .plan h3 { font-size: 1.15rem; margin-bottom: 6px; }
        .plan-desc { color: var(--muted); font-size: 0.84rem; min-height: 42px; }
        .plan-price { margin: 22px 0 6px; display: flex; align-items: baseline; gap: 6px; }
        .plan-price strong { font-size: clamp(1.9rem, 3vw, 2.5rem); font-weight: 800; letter-spacing: -0.03em; }
        .plan-price span { color: var(--muted); font-size: 0.78rem; }
        .plan ul { list-style: none; display: flex; flex-direction: column; gap: 11px; margin: 22px 0 26px; }
        .plan li { display: flex; gap: 9px; font-size: 0.84rem; color: #CBD5E1; }
        .plan li i { color: var(--brand); margin-top: 3px; }
        .plan .btn { margin-top: auto; width: 100%; }

        .guarantee { margin-top: 26px; display: flex; align-items: center; justify-content: center; gap: 18px; flex-wrap: wrap; border: 1px solid var(--line); border-radius: 16px; padding: 18px 22px; color: var(--muted); font-size: 0.84rem; background: rgba(255,255,255,0.02); }
        .guarantee i { color: var(--brand); margin-right: 6px; }

        .section { padding: 80px 0; }
        .section-head { max-width: 700px; margin: 0 auto 36px; text-align: center; }
        .section-head h2 { font-size: clamp(1.7rem, 3.4vw, 2.6rem); margin: 12px 0 10px; letter-spacing: -0.02em; }
        .section-head p { color: var(--muted); }
        .features { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .feature { border: 1px solid var(--line); border-radius: 16px; padding: 22px; background: rgba(255,255,255,0.02); }
        .feature i { color: var(--brand); font-size: 1.1rem; margin-bottom: 12px; display: block; }
        .feature h4 { font-size: 0.95rem; margin-bottom: 6px; }
        .feature p { color: var(--muted); font-size: 0.8rem; }

        .faq { max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 10px; }
        .faq-item { border: 1px solid var(--line); border-radius: 14px; background: rgba(255,255,255,0.02); overflow: hidden; }
        .faq-q { width: 100%; background: none; border: 0; color: var(--ink); text-align: left; padding: 16px 18px; font: inherit; font-weight: 700; display: flex; justify-content: space-between; gap: 10px; cursor: pointer; }
        .faq-a { display: none; padding: 0 18px 16px; color: var(--muted); font-size: 0.86rem; }
        .faq-item.open .faq-a { display: block; }
        .faq-q i { transition: transform .2s; }
        .faq-item.open .faq-q i { transform: rotate(180deg); }

        .final { padding: 0 0 90px; }
        .final-box { text-align: center; border-radius: 24px; padding: 60px 26px; border: 1px solid color-mix(in srgb, var(--brand) 35%, var(--line)); background: radial-gradient(circle at 50% 0%, color-mix(in srgb, var(--brand) 18%, transparent), transparent 60%), #0D1220; }
        .final-box h2 { font-size: clamp(1.8rem, 3.6vw, 2.8rem); margin-bottom: 12px; }
        .final-box p { color: var(--muted); max-width: 560px; margin: 0 auto 24px; }
        .wpp-float { position: fixed; right: 18px; bottom: 18px; width: 56px; height: 56px; border-radius: 50%; background: #25D366; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 16px 34px -12px rgba(37,211,102,0.6); z-index: 40; }

        footer { border-top: 1px solid var(--line); padding: 28px 0; color: var(--muted); font-size: 0.78rem; }
        .footer-inner { display: flex; justify-content: space-between; gap: 14px; flex-wrap: wrap; }

        @media (max-width: 980px) {
            .plans { grid-template-columns: 1fr; max-width: 560px; margin: 0 auto; }
            .features { grid-template-columns: 1fr 1fr; }
            .nav-links { display: none; }
            .hero { padding: 70px 0 48px; }
        }
        @media (max-width: 560px) {
            .features { grid-template-columns: 1fr; }
            .container { width: calc(100% - 28px); }
            .plan { padding: 26px 20px; }
            body { padding-bottom: 76px; }
            .wpp-float { width: 50px; height: 50px; font-size: 1.3rem; }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="container nav-inner">
            <a href="#inicio" class="brand">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $brandName }}">
                @else
                    <span class="brand-mark">{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}</span>
                @endif
                <span>{{ $brandName }}</span>
            </a>
            <div class="nav-links">
                <a href="#planos">Planos</a>
                <a href="#beneficios">Benefícios</a>
                <a href="#faq">Dúvidas</a>
            </div>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> Falar agora</a>
        </div>
    </nav>

    <!-- AI-SECTION:hero:start -->
    <header class="hero" id="inicio">
        <div class="container">
            <div class="hero-head">
                <span class="eyebrow">{{ $c['PRICING_TAG'] ?? 'Planos & Investimento' }}</span>
                <h1>{{ $c['PRICING_TITULO'] ?? 'Escolha o plano ideal para o seu momento' }}</h1>
                <p>{{ $c['PRICING_SUBTITULO'] ?? 'Valores de referência com escopo claro, acompanhamento e foco em resultado.' }}</p>
                <div class="hero-badges">
                    <span><i class="fas fa-shield-halved"></i> Sem surpresas</span>
                    <span><i class="fas fa-headset"></i> Atendimento próximo</span>
                    <span><i class="fas fa-star"></i> {{ $c['HERO_BADGE_TITULO'] ?? 'Atendimento' }} · {{ $c['HERO_BADGE_SUBTITULO'] ?? 'Humano e consultivo' }}</span>
                </div>
            </div>

            <div class="plans" id="planos">
                @for($i = 1; $i <= 3; $i++)
                    @php $featured = !empty($c["PLANO_{$i}_DESTAQUE"]); @endphp
                    <article class="plan {{ $featured ? 'featured' : '' }}">
                        @if($featured)
                            <span class="plan-badge">{{ $c["PLANO_{$i}_DESTAQUE"] }}</span>
                        @endif
                        <h3>{{ $c["PLANO_{$i}_NOME"] ?? 'Plano '.$i }}</h3>
                        <p class="plan-desc">{{ $c["PLANO_{$i}_DESCRICAO"] ?? '' }}</p>
                        <div class="plan-price">
                            <strong>{{ $c["PLANO_{$i}_PRECO"] ?? 'R$ 0' }}</strong>
                            <span>/ {{ $c["PLANO_{$i}_PERIODO"] ?? 'projeto' }}</span>
                        </div>
                        <ul>
                            @for($j = 1; $j <= 5; $j++)
                                @if(!empty($c["PLANO_{$i}_ITEM_{$j}"]))
                                    <li><i class="fas fa-check"></i> {{ $c["PLANO_{$i}_ITEM_{$j}"] }}</li>
                                @endif
                            @endfor
                        </ul>
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn {{ $featured ? 'btn-primary' : 'btn-outline' }}">
                            {{ $c["PLANO_{$i}_CTA"] ?? 'Quero este plano' }}
                        </a>
                    </article>
                @endfor
            </div>
            <div class="guarantee">
                <span><i class="fas fa-lock"></i> {{ $c['PRICING_GARANTIA'] ?? 'Transparência total em cada etapa.' }}</span>
                <span><i class="fas fa-circle-info"></i> {{ $c['PRICING_NOTA'] ?? 'Valores de exemplo. Personalize conforme a sua tabela.' }}</span>
            </div>
        </div>
    </header>
    <!-- AI-SECTION:hero:end -->

    <!-- AI-SECTION:beneficios:start -->
    <section class="section" id="beneficios">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Por que escolher</span>
                <h2>O que está incluso em todos os planos</h2>
                <p>Padrão de atendimento e compromisso com o resultado em qualquer nível de investimento.</p>
            </div>
            <div class="features">
                <div class="feature"><i class="fas fa-bullseye"></i><h4>Escopo claro</h4><p>Tudo o que será entregue fica definido antes de começar.</p></div>
                <div class="feature"><i class="fas fa-bolt"></i><h4>Execução ágil</h4><p>Processo organizado, prazos combinados e comunicação direta.</p></div>
                <div class="feature"><i class="fas fa-chart-line"></i><h4>Foco em resultado</h4><p>Cada entrega pensada para gerar avanço real no seu negócio.</p></div>
                <div class="feature"><i class="fab fa-whatsapp"></i><h4>Suporte próximo</h4><p>Canal direto para dúvidas, ajustes e acompanhamento.</p></div>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:beneficios:end -->

    <!-- AI-SECTION:faq:start -->
    <section class="section" id="faq" style="padding-top:0;">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Dúvidas</span>
                <h2>{{ $c['FAQ_TITULO'] ?? 'Perguntas frequentes' }}</h2>
                <p>{{ $c['FAQ_SUBTITULO'] ?? 'Tire suas dúvidas antes de escolher o plano.' }}</p>
            </div>
            <div class="faq">
                @for($i = 1; $i <= 4; $i++)
                    @if(!empty($c["FAQ_{$i}_PERGUNTA"]))
                        <div class="faq-item {{ $i === 1 ? 'open' : '' }}">
                            <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                                <span>{{ $c["FAQ_{$i}_PERGUNTA"] }}</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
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
                <h2>{{ $c['CTA_FINAL_TITULO'] ?? 'Pronto para começar?' }}</h2>
                <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? 'Fale com a equipe e receba uma recomendação personalizada.' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['CTA_FINAL_BTN'] ?? 'Falar no WhatsApp' }}</a>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:cta:end -->

    <footer>
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} {{ $brandName }}. Todos os direitos reservados.</span>
            <span>{{ $niche }} · {{ $c['TELEFONE'] ?? '' }} · {{ $c['EMAIL'] ?? '' }}@if($registro !== '') · {{ $registro }}@endif</span>
        </div>
    </footer>

    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="wpp-float" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
@include('gerador-template.partials.universal-polish')
</body>
</html>
