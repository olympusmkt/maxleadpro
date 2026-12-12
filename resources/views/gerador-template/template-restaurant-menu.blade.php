@php
    $c = $copyData ?? $copy ?? [];
    $primary = $c['PRIMARY_COLOR'] ?? '#B45309';
    $secondary = $c['SECONDARY_COLOR'] ?? '#431407';
    $contrast = $c['PRIMARY_CONTRAST'] ?? \App\Services\TemplateGeneratorService::contrastColor($primary);
    $brandName = $c['NOME_EMPRESA'] ?? ($lead->name ?? 'Nosso Restaurante');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead->niche ?? 'Gastronomia');
    $logoUrl = $c['LOGO_URL'] ?? null;
    $heroImg = $c['HERO_IMAGE'] ?? '/images/setores/restaurante-hero.jpg';
    $aboutImg = $c['ABOUT_IMAGE'] ?? '/images/setores/restaurante-sobre.jpg';
    $servicesImg = $c['SERVICES_IMAGE'] ?? '/images/setores/restaurante-servicos.jpg';
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brandName }} | {{ $niche }}</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root { --brand: {{ $primary }}; --contrast: {{ $contrast }}; --ink: #2B1A12; --muted: #7C6A5E; --cream: #FFF7ED; --line: #F1E4D6; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--cream); color: var(--ink); line-height: 1.6; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1160px, calc(100% - 40px)); margin: 0 auto; }
        h1, h2, .serif { font-family: 'Playfair Display', serif; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; border-radius: 999px; padding: 13px 24px; font-weight: 800; font-size: 0.9rem; transition: transform .2s ease; }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--brand); color: var(--contrast); box-shadow: 0 14px 30px -16px var(--brand); }
        .btn-outline { border: 1px solid rgba(255,255,255,0.5); color: #FFF; }
        .eyebrow { font-size: 0.72rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--brand); font-weight: 800; display: inline-flex; align-items: center; gap: 8px; }
        .eyebrow::before { content: ''; width: 22px; height: 2px; background: var(--brand); }

        .nav { position: absolute; top: 0; left: 0; right: 0; z-index: 20; padding: 20px 0; }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .brand { display: flex; align-items: center; gap: 9px; font-weight: 800; color: #FFF; }
        .brand img { height: 36px; }
        .brand-mark { width: 38px; height: 38px; border-radius: 50%; background: var(--brand); color: var(--contrast); display: flex; align-items: center; justify-content: center; font-weight: 900; }
        .nav-links { display: flex; gap: 22px; font-size: 0.84rem; color: rgba(255,255,255,0.85); }
        .nav-links a:hover { color: #FFF; }

        .hero { position: relative; min-height: 620px; display: flex; align-items: center; padding: 120px 0 70px; color: #FFF; overflow: hidden; }
        .hero-bg { position: absolute; inset: 0; }
        .hero-bg img { width: 100%; height: 100%; object-fit: cover; }
        .hero-bg::after { content: ''; position: absolute; inset: 0; background: linear-gradient(90deg, rgba(43,26,18,0.86) 0%, rgba(43,26,18,0.55) 50%, rgba(43,26,18,0.2) 100%); }
        .hero-content { position: relative; z-index: 2; max-width: 640px; }
        .hero h1 { font-size: clamp(2.4rem, 5vw, 4.3rem); line-height: 1.02; margin: 14px 0 18px; }
        .hero p { color: rgba(255,255,255,0.82); max-width: 520px; }
        .hero-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 26px; }
        .hero-badges { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 28px; font-size: 0.78rem; color: rgba(255,255,255,0.78); }
        .hero-badges i { color: #FBBF24; margin-right: 5px; }

        .section { padding: 78px 0; }
        .section-head { text-align: center; max-width: 680px; margin: 0 auto 36px; }
        .section-head h2 { font-size: clamp(1.8rem, 3.4vw, 2.8rem); margin: 10px 0 8px; }
        .section-head p { color: var(--muted); font-size: 0.94rem; }

        .menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .menu-card { background: #FFF; border: 1px solid var(--line); border-radius: 18px; padding: 24px; transition: transform .2s ease, box-shadow .2s ease; }
        .menu-card:hover { transform: translateY(-4px); box-shadow: 0 22px 44px -30px rgba(43,26,18,0.35); }
        .menu-card i { color: var(--brand); font-size: 1.1rem; margin-bottom: 12px; display: block; }
        .menu-card h4 { font-size: 1rem; margin-bottom: 5px; }
        .menu-card p { font-size: 0.83rem; color: var(--muted); }

        .experience { background: #FFF; }
        .gallery { display: grid; grid-template-columns: 1.2fr 1fr 1fr; grid-template-rows: 220px 220px; gap: 14px; }
        .g-item { position: relative; border-radius: 16px; overflow: hidden; }
        .g-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
        .g-item:hover img { transform: scale(1.05); }
        .g-item::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 45%, rgba(43,26,18,0.65)); }
        .g-item span { position: absolute; left: 16px; bottom: 14px; z-index: 2; color: #FFF; font-size: 0.82rem; font-weight: 700; }
        .g-item.tall { grid-row: span 2; }
        .g-item.wide { grid-column: span 2; }

        .steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
        .step { background: var(--cream); border: 1px solid var(--line); border-radius: 16px; padding: 22px; text-align: center; }
        .step b { width: 38px; height: 38px; border-radius: 50%; background: var(--brand); color: var(--contrast); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px; }
        .step h4 { font-size: 0.88rem; margin-bottom: 4px; }
        .step p { font-size: 0.76rem; color: var(--muted); }

        .testimonials { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .testi { background: #FFF; border: 1px solid var(--line); border-radius: 16px; padding: 22px; }
        .testi .stars { color: #F59E0B; font-size: 0.7rem; margin-bottom: 9px; }
        .testi p { font-size: 0.83rem; color: #4B3A30; margin-bottom: 13px; }
        .testi strong { font-size: 0.8rem; }
        .testi span { display: block; font-size: 0.7rem; color: var(--muted); }

        .final { padding: 0 0 84px; }
        .final-box { position: relative; overflow: hidden; border-radius: 24px; padding: 64px 26px; text-align: center; color: #FFF; }
        .final-bg { position: absolute; inset: 0; }
        .final-bg img { width: 100%; height: 100%; object-fit: cover; }
        .final-bg::after { content: ''; position: absolute; inset: 0; background: rgba(43,26,18,0.72); }
        .final-box > * { position: relative; z-index: 2; }
        .final-box h2 { font-size: clamp(1.9rem, 3.6vw, 2.8rem); margin-bottom: 10px; }
        .final-box p { color: rgba(255,255,255,0.82); max-width: 560px; margin: 0 auto 22px; }
        .wpp-float { position: fixed; right: 18px; bottom: 18px; width: 54px; height: 54px; border-radius: 50%; background: #25D366; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; box-shadow: 0 16px 32px -12px rgba(37,211,102,0.55); z-index: 40; }
        footer { background: #2B1A12; color: #D6C7BC; padding: 26px 0; font-size: 0.76rem; }
        .footer-inner { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }

        @media (max-width: 950px) {
            .menu-grid, .testimonials { grid-template-columns: 1fr 1fr; }
            .gallery { grid-template-columns: 1fr 1fr; grid-template-rows: 190px 190px 190px; }
            .g-item.tall { grid-row: span 1; }
            .g-item.wide { grid-column: span 2; }
            .steps { grid-template-columns: 1fr 1fr; }
            .nav-links { display: none; }
        }
        @media (max-width: 560px) {
            .container { width: calc(100% - 28px); }
            .menu-grid, .testimonials, .steps { grid-template-columns: 1fr; }
            .gallery { grid-template-columns: 1fr; grid-template-rows: repeat(4, 190px); }
            .g-item.wide { grid-column: span 1; }
            .hero { min-height: 560px; }
            body { padding-bottom: 74px; }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="container nav-inner">
            <a href="#inicio" class="brand">
                @if($logoUrl)<img src="{{ $logoUrl }}" alt="{{ $brandName }}">@else<span class="brand-mark">{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}</span>@endif
                <span>{{ $brandName }}</span>
            </a>
            <div class="nav-links"><a href="#cardapio">Cardápio</a><a href="#experiencia">Experiência</a><a href="#contato">Contato</a></div>
        </div>
    </nav>

    <!-- AI-SECTION:hero:start -->
    <header class="hero" id="inicio">
        <div class="hero-bg"><img src="{{ $heroImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/restaurante-hero.jpg';"></div>
        <div class="container hero-content">
            <span class="eyebrow" style="color:#FBBF24;">{{ $c['HERO_TAG'] ?? 'Gastronomia artesanal' }}</span>
            <h1>{{ $c['HERO_TITULO'] ?? 'Sabores que ficam na memória' }}</h1>
            <p>{{ $c['HERO_PARAGRAFO'] ?? '' }}</p>
            <div class="hero-actions">
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['HERO_BTN_1'] ?? 'Reservar pelo WhatsApp' }}</a>
                <a href="#cardapio" class="btn btn-outline">{{ $c['HERO_BTN_2'] ?? 'Ver o cardápio' }}</a>
            </div>
            <div class="hero-badges">
                <span><i class="fas fa-star"></i> {{ $c['HERO_BADGE_TITULO'] ?? 'Atendimento' }}</span>
                <span><i class="fas fa-leaf"></i> Ingredientes frescos</span>
                <span><i class="fas fa-clock"></i> Almoço & jantar</span>
            </div>
        </div>
    </header>
    <!-- AI-SECTION:hero:end -->

    <!-- AI-SECTION:cardapio:start -->
    <section class="section" id="cardapio">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Cardápio</span><h2>{{ $c['SERVICOS_TITULO'] ?? 'Do almoço ao doce' }}</h2><p>{{ $c['SERVICOS_SUBTITULO'] ?? '' }}</p></div>
            <div class="menu-grid">
                @for($i = 1; $i <= 6; $i++)
                    @if(!empty($c["SERVICO_CARD_{$i}_TITULO"]))
                        <article class="menu-card">
                            <i class="fas {{ ['fa-utensils','fa-wine-glass','fa-mug-hot','fa-cake-candles','fa-motorcycle','fa-champagne-glasses'][$i-1] ?? 'fa-bowl-food' }}"></i>
                            <h4>{{ $c["SERVICO_CARD_{$i}_TITULO"] }}</h4>
                            <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? '' }}</p>
                        </article>
                    @endif
                @endfor
            </div>
        </div>
    </section>
    <!-- AI-SECTION:cardapio:end -->

    <!-- AI-SECTION:experiencia:start -->
    <section class="section experience" id="experiencia">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Experiência</span><h2>Um pouco do que você encontra aqui</h2><p>Ambiente, pratos e detalhes que fazem {{ $brandName }} um lugar especial.</p></div>
            <div class="gallery">
                <div class="g-item tall"><img src="{{ $aboutImg }}" alt="Ambiente {{ $brandName }}" onerror="this.src='/images/setores/restaurante-sobre.jpg';"><span>Ambiente acolhedor</span></div>
                <div class="g-item"><img src="{{ $servicesImg }}" alt="Pratos {{ $brandName }}" onerror="this.src='/images/setores/restaurante-servicos.jpg';"><span>Pratos autorais</span></div>
                <div class="g-item"><img src="{{ $heroImg }}" alt="Sabores {{ $brandName }}" onerror="this.src='/images/setores/restaurante-hero.jpg';"><span>Ingredientes frescos</span></div>
                <div class="g-item wide"><img src="{{ $heroImg }}" alt="Encomendas {{ $brandName }}" onerror="this.src='/images/setores/restaurante-hero.jpg';"><span>Encomendas & celebrações</span></div>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:experiencia:end -->

    <!-- AI-SECTION:pedido:start -->
    <section class="section">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Como funciona</span><h2>Do pedido à mesa</h2><p>Simples, rápido e com todo o cuidado no preparo.</p></div>
            <div class="steps">
                <div class="step"><b>01</b><h4>Pedido realizado</h4><p>Escolha seus pratos e envie pelo WhatsApp.</p></div>
                <div class="step"><b>02</b><h4>Em preparação</h4><p>Nossa cozinha prepara tudo na hora, com ingredientes frescos.</p></div>
                <div class="step"><b>03</b><h4>Saiu para entrega</h4><p>Embalagem térmica para chegar quentinho até você.</p></div>
                <div class="step"><b>04</b><h4>Bom apetite!</h4><p>Aproveite cada garfada — e volte sempre.</p></div>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:pedido:end -->

    <!-- AI-SECTION:depoimentos:start -->
    @if(!empty($c['DEPOIMENTO_1_TEXTO']))
    <section class="section" style="padding-top:0;">
        <div class="container">
            <div class="section-head"><span class="eyebrow">Quem prova, volta</span><h2>O que dizem sobre o {{ $brandName }}</h2></div>
            <div class="testimonials">
                @for($i = 1; $i <= 3; $i++)
                    @continue(empty($c["DEPOIMENTO_{$i}_TEXTO"]))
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
    <!-- AI-SECTION:depoimentos:end -->

    <!-- AI-SECTION:contato:start -->
    <section class="final" id="contato">
        <div class="container">
            <div class="final-box">
                <div class="final-bg"><img src="{{ $heroImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/restaurante-hero.jpg';"></div>
                <h2>{{ $c['CTA_FINAL_TITULO'] ?? 'Reserve sua mesa' }}</h2>
                <p>{{ $c['CTA_FINAL_SUBTITULO'] ?? 'Fale com a gente pelo WhatsApp, faça sua reserva ou encomenda.' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fab fa-whatsapp"></i> {{ $c['CTA_FINAL_BTN'] ?? 'Reservar pelo WhatsApp' }}</a>
            </div>
        </div>
    </section>
    <!-- AI-SECTION:contato:end -->

    <footer><div class="container footer-inner"><span>&copy; {{ date('Y') }} {{ $brandName }}.</span><span>{{ $c['ENDERECO'] ?? '' }} · {{ $c['TELEFONE'] ?? '' }}</span></div></footer>
    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="wpp-float" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
@include('gerador-template.partials.universal-polish')
</body>
</html>
