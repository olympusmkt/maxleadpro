<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $copyData['NOME_EMPRESA'] ?? '' }} | {{ $copyData['NICHO_EMPRESA'] ?? '' }}</title>
    <link rel="icon" type="image/png" href="/fotos/pincelada-andyara-png.png">
    <meta name="description"
        content="{{ $copyData['NOME_EMPRESA'] ?? '' }}: {{ $copyData['META_DESCRIPTION'] ?? '' }}">
    <meta name="keywords"
        content="{{ $copyData['NOME_EMPRESA'] ?? '' }}, {{ $copyData['META_KEYWORDS'] ?? '' }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $copyData['URL_EMPRESA'] ?? '#' }}">
    <meta property="og:title" content="{{ $copyData['NOME_EMPRESA'] ?? '' }} | {{ $copyData['NICHO_EMPRESA'] ?? '' }}">
    <meta property="og:description"
        content="Descubra a sua melhor versão com a {{ $copyData['NOME_EMPRESA'] ?? '' }}. Especializada em Estética Avançada e {{ $copyData['MENU_2'] ?? '' }} Injetável.">
    <meta property="og:image" content="{{ $copyData['scraped_images'][0] ?? '/fotos/logo-cliente.png' }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ $copyData['URL_EMPRESA'] ?? '#' }}">
    <meta property="twitter:title" content="{{ $copyData['NOME_EMPRESA'] ?? '' }} | {{ $copyData['NICHO_EMPRESA'] ?? '' }}">
    <meta property="twitter:description"
        content="Descubra a sua melhor versão com a {{ $copyData['NOME_EMPRESA'] ?? '' }}. Especializada em Estética Avançada e {{ $copyData['MENU_2'] ?? '' }} Injetável.">
    <meta property="twitter:image" content="{{ $copyData['scraped_images'][0] ?? '/fotos/logo-cliente.png' }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Montserrat:wght@400;700;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --premium-primary: {{ isset($copyData['scraped_colors'][0]) ? $copyData['scraped_colors'][0] : '#567D6B' }};
            --premium-secondary: {{ isset($copyData['scraped_colors'][1]) ? $copyData['scraped_colors'][1] : '#B9A89E' }};
        }
        {!! file_get_contents(resource_path('views/gerador-template/template-base.css')) !!}
    </style>
</head>

<body>
    <div id="progress-bar"></div>

    <header class="header" id="header">
        <div class="container">
            <div class="header-wrap">
                <a href="#" class="logo">
                    <!-- [IMAGEM PADRÃO - TAMANHO: 400x150] Salve a logo... -->
                    <img src="{{ $copyData['scraped_images'][0] ?? '/fotos/logo-cliente.png' }}" alt="{{ $copyData['NOME_EMPRESA'] ?? '' }}" onerror="this.onerror=null; this.src='https://placehold.co/400x150?text=Logo+do+Cliente+(400x150)';">
                </a>
                <nav class="nav">
                    <a href="#home">Início</a>
                    <a href="#sobre">Sobre</a>
                    <a href="#estetica-integrada">{{ $copyData['MENU_1'] ?? '' }}</a>
                    <a href="#servicos">{{ $copyData['MENU_2'] ?? '' }}</a>
                    <a href="#faq">Dúvidas</a>
                    <a href="#contato">Contato</a>
                </nav>
                <div class="header-btns">
                    <a href="{{ $copyData['WHATSAPP_LINK'] ?? '#' }}" class="btn btn-pink"
                        style="padding: 10px 24px; font-size: 14px;">
                        <i class="fab fa-whatsapp"></i> <span class="btn-text">AGENDAR CONSULTA</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <section class="hero" id="home">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-text">
                    <span class="hero-tag">{{ $copyData['HERO_TAG'] ?? '' }}</span>

                    <!-- Desktop Text Title -->
                    <h1
                        style="font-size: 56px; font-weight: 900; line-height: 1.1; margin-bottom: 24px; color: var(--premium-black);">
                        {{ $copyData['NOME_EMPRESA'] ?? '' }}<br>
                        <span
                            style="color: var(--premium-primary); font-size: 40px; font-weight: 400; font-family: 'Outfit', sans-serif;">{{ $copyData['NICHO_EMPRESA'] ?? 'Especialista' }} & {{ $copyData['MENU_2'] ?? '' }}</span>
                    </h1>

                    <!-- Mobile Image Title -->
                    <h1 class="mobile-hero-logo"
                        style="display: none; font-size: 40px; font-weight: 900; line-height: 1.1; margin-bottom: 24px; color: var(--premium-black);">
                        {{ $copyData['NOME_EMPRESA'] ?? '' }}<br><span
                            style="color: var(--premium-primary); font-size: 26px; font-weight: 400;">Estética &
                            {{ $copyData['MENU_2'] ?? '' }}</span></h1>

                    <p>{{ $copyData['HERO_PARAGRAFO'] ?? '' }}</p>
                    <div class="hero-btns">
                        <a href="#estetica-integrada" class="btn btn-pink">{{ $copyData['HERO_BTN_1'] ?? '' }}</a>
                        <a href="#contato" class="btn btn-outline">{{ $copyData['HERO_BTN_2'] ?? '' }}</a>
                    </div>
                </div>
                <div class="hero-img">
                    <div
                        style="position: absolute; right: 10%; bottom: 0; width: 450px; height: 450px; background: var(--premium-primary); border-radius: 50%; opacity: 0.15; filter: blur(60px); z-index: -1;">
                    </div>
                    <!-- [IMAGEM PADRÃO - TAMANHO: 800x1200] ... -->
                    <img src="{{ $copyData['scraped_images'][1] ?? '/fotos/foto-principal.jpg' }}" alt="{{ $copyData['NOME_EMPRESA'] ?? '' }}" onerror="this.onerror=null; this.src='https://placehold.co/800x1200?text=Foto+Principal+(800x1200)';"
                        style="position: relative; z-index: 5; border-radius: 0; box-shadow: none; width: 100%; height: auto; object-fit: contain; object-position: center;">
                    <div class="hero-badge">
                        <div class="badge-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <div class="badge-text">
                            <h4>{{ $copyData['HERO_BADGE_TITULO'] ?? '' }}</h4>
                            <p>{{ $copyData['HERO_BADGE_SUBTITULO'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="marquee-container">
        <div class="marquee-content">
            <div class="marquee-item"><i class="fas fa-leaf"></i> {{ $copyData['MARQUEE_1'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-apple-alt"></i> {{ $copyData['MARQUEE_2'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-syringe"></i> {{ $copyData['MARQUEE_3'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-weight"></i> {{ $copyData['MARQUEE_4'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-spa"></i> {{ $copyData['MARQUEE_5'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-shield-alt"></i> {{ $copyData['MARQUEE_6'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-clinic-medical"></i> {{ $copyData['MARQUEE_7'] ?? '' }}</div>
            <!-- Repeat for seamless loop -->
            <div class="marquee-item"><i class="fas fa-leaf"></i> {{ $copyData['MARQUEE_1'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-apple-alt"></i> {{ $copyData['MARQUEE_2'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-syringe"></i> {{ $copyData['MARQUEE_3'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-weight"></i> {{ $copyData['MARQUEE_4'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-spa"></i> {{ $copyData['MARQUEE_5'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-shield-alt"></i> {{ $copyData['MARQUEE_6'] ?? '' }}</div>
            <div class="marquee-item"><i class="fas fa-clinic-medical"></i> {{ $copyData['MARQUEE_7'] ?? '' }}</div>
        </div>
    </div>

    <section class="features" id="sobre" style="background: var(--premium-white);">
        <div class="container">
            <div class="features-grid">
                <div class="feature-content reveal">
                    <span class="hero-tag">{{ $copyData['SOBRE_TAG'] ?? '' }}</span>
                    <h2>{{ $copyData['NOME_EMPRESA'] ?? '' }}</h2>
                    <h3 style="color: var(--premium-primary); margin-bottom: 20px;">{{ $copyData['CARGO_ESPECIALIDADE'] ?? '' }}
                    </h3>
                    <p style="margin-bottom: 15px; color: var(--premium-gray);">{{ $copyData['SOBRE_PARAGRAFO'] ?? '' }}</p>
                    <div class="feature-item reveal" style="margin-bottom: 0;">
                        <div class="feature-dot" style="margin-top: 5px;"></div>
                        <div class="feature-text">
                            <h4 style="margin: 0; color: var(--premium-primary);">{{ $copyData['REGISTRO_PROFISSIONAL'] ?? '' }}</h4>
                        </div>
                    </div>
                </div>
                <div class="feature-img reveal delay-1"
                    style="border-radius: 30px; overflow: hidden;">
                    <img src="{{ $copyData['scraped_images'][2] ?? '/fotos/sobre.jpg' }}" alt="{{ $copyData['NOME_EMPRESA'] ?? '' }}"
                        style="width: 100%; height: auto; max-height: 550px; object-fit: cover; object-position: top; border-radius: 30px;">
                </div>
            </div>
        </div>
    </section>





    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item reveal">
                    <div class="stat-icon"><i class="fas fa-award"></i></div>
                    <h3>Especialista</h3>
                    <p>Estética Avançada &<br>{{ $copyData['MENU_2'] ?? '' }}</p>
                </div>
                <div class="stat-item reveal delay-1">
                    <div class="stat-icon"><i class="fas fa-leaf"></i></div>
                    <h3>Referência</h3>
                    <p>Resultados Naturais<br>& Harmoniosos</p>
                </div>
                <div class="stat-item reveal delay-2">
                    <div class="stat-icon"><i class="fas fa-id-card"></i></div>
                    <h3>CRF-MG</h3>
                    <p>Registro Profissional<br>Ativo: 33910</p>
                </div>
                <div class="stat-item reveal delay-3">
                    <div class="stat-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Segurança</h3>
                    <p>100% Sigilo, Ética<br>& Cuidado Humano</p>
                </div>
            </div>
        </div>
    </section>

    <section class="services bg-pink-soft" id="servicos">
        <div class="container">
            <div class="section-header reveal">
                <h2>{{ $copyData['MENU_2'] ?? '' }} & <span>Qualidade de Vida</span></h2>
                <p style="max-width: 800px; margin: 0 auto; font-size: 18px;">Com protocolos exclusivos de alta
                    performance construídos, estudados e dosados de modo individual para o <strong>seu biotipo</strong>,
                    minha missão é te proporcionar:</p>
            </div>

            <div class="benefits-container" style="max-width: 800px; margin: 0 auto 60px;">
                <div class="benefit-card reveal delay-1">
                    <div class="service-icon"><i class="fas fa-brain"></i></div>
                    <p>{{ $copyData['BENEFICIO_1'] ?? '' }}</p>
                </div>

                <div class="benefit-card reveal delay-2">
                    <div class="service-icon"><i class="fas fa-shield-alt"></i></div>
                    <p>{{ $copyData['BENEFICIO_2'] ?? '' }}</p>
                </div>

                <div class="benefit-card reveal delay-3">
                    <div class="service-icon"><i class="fas fa-leaf"></i></div>
                    <p>{{ $copyData['BENEFICIO_3'] ?? '' }}</p>
                </div>

                <div class="benefit-card reveal delay-4">
                    <div class="service-icon"><i class="fas fa-users"></i></div>
                    <p>{{ $copyData['BENEFICIO_4'] ?? '' }}</p>
                </div>

                <div class="benefit-card reveal delay-1">
                    <div class="service-icon"><i class="fas fa-compass"></i></div>
                    <p>{{ $copyData['BENEFICIO_5'] ?? '' }}</p>
                </div>

                <div class="reveal delay-2"
                    style="background: var(--premium-white); padding: 30px; border-radius: 16px; border-left: 4px solid var(--premium-primary); box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-top: 30px;">
                    <p
                        style="margin: 0; font-weight: 500; font-size: 16px; color: var(--premium-gray); line-height: 1.6;">
                        A estética integrada aliada à suplementação é um compromisso contínuo com você mesmo. Nossa
                        missão é
                        {{ $copyData['BENEFICIO_EXTRA'] ?? '' }}</p>
                </div>
            </div>
            <div class="services-grid">
                <!-- Service 1 -->
                <div class="service-card reveal">
                    <div class="service-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>{{ $copyData['SERVICO_CARD_1_TITULO'] ?? '' }}</h3>
                    <p>Investigação detalhada da composição corporal para guiar o direcionamento do tratamento estético
                        e plano alimentar mais adequado e preciso.</p>
                    <a href="#contato" class="service-link">Saber mais <i class="fas fa-arrow-right"></i></a>
                </div>
                <!-- Service 2 -->
                <div class="service-card reveal delay-1">
                    <div class="service-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h3>{{ $copyData['MENU_2'] ?? '' }} <br> Personalizada</h3>
                    <p>Reposição de vitaminas, minerais e compostos bioativos, prescritos sob medida para complementar e
                        potencializar os resultados.</p>
                    <a href="#contato" class="service-link">Saber mais <i class="fas fa-arrow-right"></i></a>
                </div>
                <!-- Service 3 -->
                <div class="service-card reveal delay-2">
                    <div class="service-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>{{ $copyData['MENU_2'] ?? '' }} Estética</h3>
                    <p>Ativos e nutrientes essenciais que combatem a ação de radicais livres, protegem o colágeno e
                        potencializam os procedimentos estéticos.</p>
                    <a href="#contato" class="service-link">Saber mais <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="features" style="background: #050505; color: white;">
        <div class="container">
            <div class="section-header reveal">
                <span class="hero-tag" style="background: var(--premium-accent); color: #000000;">Especialidades</span>
                <h2 style="color: white;">Uma Abordagem <span>Diferenciada</span></h2>
                <p style="color: #888;">Ética, tecnologia avançada e senso estético refinado para realçar o que você tem
                    de melhor.</p>
            </div>

            <div class="bento-grid">
                <div class="bento-item bento-1 glass-card reveal delay-1">
                    <h3 style="font-size: 32px; margin-bottom: 20px; color: var(--premium-primary);">Avaliação <br>
                        <span style="color: var(--premium-white);">Individualizada</span>
                    </h3>
                    <p style="color: rgba(255,255,255,0.7);">Análise facial e corporal completa para planejar protocolos
                        seguros, respeitando sua anatomia e desejos.</p>
                    <div
                        style="position: absolute; bottom: -20px; right: -20px; font-size: 150px; opacity: 0.05; font-weight: 900; color: var(--premium-primary);">
                        EST</div>
                </div>
                <div class="bento-item bento-2 glass-card reveal delay-2">
                    <h3 style="color: var(--premium-primary);">Ética & Ciência</h3>
                    <p style="color: rgba(255,255,255,0.7);">Prática clínica baseada em evidências, garantindo um
                        processo terapêutico
                        {{ $copyData['BENTO_TEXT_2_2'] ?? '' }}</p>
                </div>
                <div class="bento-item bento-3 glass-card reveal delay-3">
                    <i class="fas fa-lock glow-gold"
                        style="color: var(--premium-gold-mid); font-size: 30px; margin-bottom: 15px;"></i>
                    <h4 style="color: var(--premium-white);">Sigilo Total</h4>
                    <p style="font-size: 14px; opacity: 0.7; color: var(--premium-white);">Conformidade rigorosa com o
                        código de ética.</p>
                </div>
                <div class="bento-item bento-4 glass-card reveal delay-4">
                    <i class="fas fa-heartbeat glow-gold"
                        style="color: var(--premium-primary); font-size: 30px; margin-bottom: 15px;"></i>
                    <h4 style="color: var(--premium-white);">Empatia & Escuta</h4>
                    <p style="font-size: 14px; opacity: 0.7; color: var(--premium-white);">Cuidado humanizado e
                        acolhimento em cada sessão.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="services" id="investimento" style="background: white;">
        <div class="container">
            <div class="section-header reveal">
                <h2>Diferenciais do <span>Atendimento</span></h2>
                <p>Um ambiente pensado para o seu bem-estar, com infraestrutura moderna e acolhedora.</p>
            </div>

            <div class="services-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                <div class="service-card reveal">
                    <div class="service-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Salas Climatizadas</h3>
                    <p>Ambientes com controle de temperatura para garantir o máximo conforto durante os atendimentos.
                    </p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon">
                        <i class="fas fa-wifi"></i>
                    </div>
                    <h3>Wi-fi de Alta Velocidade</h3>
                    <p>{{ $copyData['DIFERENCIAL_WIFI_TEXTO'] ?? '' }}</p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon">
                        <i class="fas fa-couch"></i>
                    </div>
                    <h3>Mobiliário Ergonômico</h3>
                    <p>Móveis selecionados para proporcionar ergonomia e um design sofisticado e aconchegante.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="features" style="background: var(--premium-white); padding-top: 0;">
        <div class="container" style="text-align: center;">
            <div style="max-width: 800px; margin: 0 auto 50px;">
                <span class="hero-tag">Meu Consultório</span>
                <h2 style="font-size: 38px; margin-top: 15px; margin-bottom: 20px;">Clínica Premium de Alta Performance</h2>
                <p style="font-size: 18px; color: var(--premium-gray);">Diferente de atendimentos comuns, aqui focamos em criar uma atmosfera de acolhimento e profissionalismo.</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; text-align: left; margin-top: 40px;">
                <div class="service-card reveal" style="padding: 35px 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <div class="service-icon" style="width: 50px; height: 50px; font-size: 20px; margin-bottom: 20px;"><i class="fas fa-hand-holding-heart"></i></div>
                    <h4 style="font-size: 20px; margin-bottom: 12px;">Atendimento Acolhedor</h4>
                    <p style="font-size: 15px; color: var(--premium-gray); line-height: 1.6;">Prezamos por um ambiente seguro e humanizado, onde cada paciente sinta-se confortável para expressar sua individualidade sem julgamentos.</p>
                </div>
                <div class="service-card reveal delay-1" style="padding: 35px 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <div class="service-icon" style="width: 50px; height: 50px; font-size: 20px; margin-bottom: 20px;"><i class="fas fa-user-shield"></i></div>
                    <h4 style="font-size: 20px; margin-bottom: 12px;">Abordagem Profissional</h4>
                    <p style="font-size: 15px; color: var(--premium-gray); line-height: 1.6;">Com um trabalho embasado na ética e na ciência, oferecemos recursos sólidos para o desenvolvimento e evolução de cada caso.</p>
                </div>
                <div class="service-card reveal delay-2" style="padding: 35px 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <div class="service-icon" style="width: 50px; height: 50px; font-size: 20px; margin-bottom: 20px;"><i class="fas fa-spa"></i></div>
                    <h4 style="font-size: 20px; margin-bottom: 12px;">Foco no Bem-Estar</h4>
                    <p style="font-size: 15px; color: var(--premium-gray); line-height: 1.6;">Proporcionamos uma experiência de cuidado contínuo e acolhimento, ajudando você a trilhar o caminho rumo ao equilíbrio emocional.</p>
                </div>
            </div>
        </div>
    </section>


    <section class="services bg-pink-soft" id="estetica-integrada" style="padding-bottom: 60px;">
        <div class="container">
            <div class="features-grid" style="margin-bottom: 60px;">
                <div class="feature-content reveal">
                    <span class="hero-tag" style="background: var(--premium-accent); color: #000000">Estética Avançada &
                        Saúde Integrada</span>
                    <h2>{{ $copyData['NOME_EMPRESA'] ?? '' }}</h2>
                    <h3 style="color: var(--premium-primary); margin-bottom: 20px; font-size: 24px;">{{ $copyData['CARGO_ESPECIALIDADE'] ?? '' }}
                        | {{ $copyData['REGISTRO_PROFISSIONAL'] ?? '' }}</h3>
                    <p style="color: var(--premium-gray);">Especializada em procedimentos avançados que aliam ciência,
                        técnica e sensibilidade estética. Nosso foco é realçar sua beleza natural, promover saúde e
                        gerar resultados seguros e eficazes.</p>
                </div>
                <div class="feature-img right-bottom reveal delay-1">
                    <img src="{{ $copyData['scraped_images'][3] ?? '/fotos/servicos.jpg' }}" alt="{{ $copyData['NOME_EMPRESA'] ?? '' }}"
                        style="object-fit: cover; object-position: center;">
                </div>
            </div>

            <div class="services-grid" style="margin-bottom: 50px;">
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-syringe"></i></div>
                    <h3>{{ $copyData['SERVICO_CARD_1_TITULO'] ?? '' }}</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        {{ $copyData['SERVICO_CARD_1_TEXTO'] ?? '' }}
                    </p>
                </div>

                <div class="service-card reveal delay-1">
                    <div class="service-icon"><i class="fas fa-spa"></i></div>
                    <h3>{{ $copyData['SERVICO_CARD_2_TITULO'] ?? '' }}</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        {{ $copyData['SERVICO_CARD_2_TEXTO'] ?? '' }}
                    </p>
                </div>

                <div class="service-card reveal delay-2">
                    <div class="service-icon"><i class="fas fa-vial"></i></div>
                    <h3>{{ $copyData['MENU_2'] ?? '' }} Injetável</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        Protocolos personalizados para imunidade, mais energia, saúde da pele e cabelos, auxílio no
                        {{ $copyData['SERVICO_CARD_3_TEXTO_RESTO'] ?? '' }}
                    </p>
                </div>

                <div class="service-card reveal delay-3">
                    <div class="service-icon"><i class="fas fa-weight"></i></div>
                    <h3>{{ $copyData['SERVICO_CARD_4_TITULO'] ?? '' }}</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        Protocolos para redução de peso e melhora metabólica. Tratamento para gordura localizada
                        trabalhando o abdômen, flancos, culote e braços.
                    </p>
                </div>

                <div class="service-card reveal delay-4">
                    <div class="service-icon"><i class="fas fa-child"></i></div>
                    <h3>{{ $copyData['SERVICO_CARD_5_TITULO'] ?? '' }}</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        {{ $copyData['SERVICO_CARD_5_TEXTO'] ?? '' }}
                    </p>
                </div>

                <div class="service-card reveal delay-1">
                    <div class="service-icon"><i class="fas fa-compress-alt"></i></div>
                    <h3>Estrias com Microderme</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        Promove uma renovação controlada da pele, estimulando colágeno e elastina. Auxilia na melhora da
                        textura, aparência e profundidade das estrias.<br><br>
                        <strong>Benefícios:</strong>
                        <span
                            style="display: block; font-size: 13px; margin-top: 5px; opacity: 0.9; line-height: 1.45;">
                            • Estimula a produção de colágeno<br>
                            • Melhora a textura e qualidade da pele<br>
                            • Reduz a aparência das estrias<br>
                            • Promove maior firmeza e uniformidade<br>
                            • Procedimento seguro e com recuperação rápida
                        </span>
                    </p>
                </div>

                <div class="service-card reveal delay-2">
                    <div class="service-icon"><i class="fas fa-bolt"></i></div>
                    <h3>EZBody</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        Tecnologia inovadora com estímulos eletromagnéticos de alta intensidade para contrações
                        musculares profundas, auxiliando na definição e fortalecimento muscular.<br><br>
                        <strong>Benefícios:</strong>
                        <span
                            style="display: block; font-size: 13px; margin-top: 5px; opacity: 0.9; line-height: 1.45;">
                            • Fortalecimento e tonificação muscular<br>
                            • Auxílio na definição corporal<br>
                            • Contribuição para redução de gordura localizada*<br>
                            • Melhora da firmeza e contorno corporal<br>
                            • Procedimento rápido e seguro<br>
                            <small
                                style="font-size: 10px; display: block; margin-top: 5px; line-height: 1.2; opacity: 0.8;">*Os
                                resultados podem variar conforme características individuais e hábitos
                                saudáveis.</small>
                        </span>
                    </p>
                </div>

                <div class="service-card reveal delay-3">
                    <div class="service-icon"><i class="fas fa-spa"></i></div>
                    <h3>Tratamento para Alopecia</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        Estimula o crescimento dos fios, fortalece os folículos capilares e reduz a queda com protocolos
                        personalizados como microagulhamento e terapias regenerativas.<br><br>
                        <strong>Benefícios:</strong>
                        <span
                            style="display: block; font-size: 13px; margin-top: 5px; opacity: 0.9; line-height: 1.45;">
                            • Redução da queda capilar<br>
                            • Estímulo ao crescimento de novos fios<br>
                            • Fortalecimento dos folículos capilares<br>
                            • Melhora da densidade e espessura capilar<br>
                            • Tratamento personalizado e seguro
                        </span>
                    </p>
                </div>

                <div class="service-card reveal delay-4">
                    <div class="service-icon"><i class="fas fa-burn"></i></div>
                    <h3>Lipo Enzimática</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
                        Procedimento minimamente invasivo que aplica ativos diretamente na região tratada (abdômen,
                        flancos, culotes, papada, etc.) para reduzir gordura localizada.<br><br>
                        <strong>Benefícios:</strong>
                        <span
                            style="display: block; font-size: 13px; margin-top: 5px; opacity: 0.9; line-height: 1.45;">
                            • Auxilia na redução de gordura localizada<br>
                            • Melhora o contorno corporal e facial<br>
                            • Procedimento rápido e seguro<br>
                            • Tratamento personalizado conforme a necessidade<br>
                            • Pode ser associado a outros protocolos estéticos
                        </span>
                    </p>
                </div>

                <div class="service-card reveal delay-5"
                    style="background: var(--premium-black); color: white; border-color: transparent;">
                    <div class="service-icon" style="background: rgba(255,255,255,0.1);"><i class="fas fa-star"
                            style="color: var(--premium-primary);"></i></div>
                    <h3 style="color: white;">Atendimento Premium</h3>
                    <p style="margin-bottom: 10px; font-size: 14px; opacity: 0.8; color: white; text-align: left;">
                        Atendimento personalizado com técnicas atualizadas e seguras. Focamos em avaliação criteriosa e
                        resultados altamente naturais.
                    </p>
                </div>
            </div>

            <div class="cta-box reveal"
                style="padding: 40px; text-align: center; border-radius: 20px; box-shadow: 0 20px 40px var(--premium-pink-shadow); background: var(--premium-white); border: 1px solid var(--rosa-quartzo);">
                <h3 style="font-size: 26px; color: var(--premium-black); font-style: italic; margin-bottom: 20px;">
                    {{ $copyData['CTA_INTERMEDIARIA_TEXTO'] ?? '' }}</h3>
                <a href="{{ $copyData['WHATSAPP_LINK'] ?? '#' }}" class="btn btn-pink" target="_blank" style="padding: 14px 30px;">
                    <i class="fab fa-whatsapp"></i> AGENDAR AVALIAÇÃO
                </a>
            </div>
        </div>
    </section>

    <section class="gallery" id="ambiente" style="padding: 80px 0;">
        <div class="container">
            <!-- High-Contrast Premium CTA -->
            <div class="cta-premium reveal"
                style="background: linear-gradient(135deg, var(--premium-primary) 0%, var(--premium-black) 100%); padding: 60px 40px; border-radius: 30px; text-align: center; border: 1px solid rgba(86,125,107,0.3); box-shadow: 0 25px 50px rgba(0,0,0,0.15);">
                <span class="hero-tag" style="background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2); margin-bottom: 24px;">Nosso Atendimento</span>
                <h3
                    style="font-size: 32px; font-weight: 800; margin-bottom: 16px; color: white; font-family: 'Montserrat', sans-serif;">
                    Vivencie uma experiência de autocuidado e alta performance</h3>
                <p style="font-size: 18px; margin-bottom: 20px; color: white; opacity: 0.95;">
                    Oferecemos um espaço acolhedor e seguro, projetado para o seu conforto.
                </p>
                <p
                    style="font-size: 16px; margin-bottom: 30px; opacity: 0.8; color: var(--rosa-quartzo); max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                    Agende sua consulta e venha conhecer um espaço projetado exclusivamente para a sua beleza e
                    bem-estar em Uberlândia.</p>
                <a href="{{ $copyData['WHATSAPP_LINK'] ?? '#' }}" target="_blank" class="btn btn-pink"
                    style="padding: 16px 40px; font-size: 16px; font-weight: 700; border-radius: 100px; box-shadow: 0 12px 30px rgba(185, 168, 158, 0.4);">
                    <i class="fab fa-whatsapp" style="font-size: 20px;"></i> {{ $copyData['PREMIUM_BTN_TEXTO'] ?? '' }}
                </a>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <div class="container">
            <span class="hero-tag" style="background: rgba(255,255,255,0.1); color: white;">Relatos</span>
            <h2 style="font-size: 42px; margin-top: 20px;">{{ $copyData['DEPOIMENTOS_TITULO'] ?? '' }}</h2>

            <div class="testimonial-slider-container reveal"
                style="position: relative; overflow: hidden; max-width: 800px; margin: 60px auto 0;">
                <div class="testimonial-track" id="testTrack"
                    style="display: flex; transition: transform 0.5s ease-in-out;">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-item"
                        style="width: 100%; flex-shrink: 0; padding: 0 15px; box-sizing: border-box;">
                        <i class="fas fa-quote-left"
                            style="font-size: 40px; color: var(--premium-primary); margin-bottom: 30px;"></i>
                        <p>{{ $copyData['DEPOIMENTO_1_TEXTO'] ?? '' }}</p>
                        <div class="client-info">
                            <h5>{{ $copyData['DEPOIMENTO_1_NOME'] ?? '' }}</h5>
                            <span>{{ $copyData['DEPOIMENTO_1_TIPO'] ?? '' }}</span>
                        </div>
                    </div>
                    <!-- Testimonial 2 -->
                    <div class="testimonial-item"
                        style="width: 100%; flex-shrink: 0; padding: 0 15px; box-sizing: border-box;">
                        <i class="fas fa-quote-left"
                            style="font-size: 40px; color: var(--premium-primary); margin-bottom: 30px;"></i>
                        <p>"Eu tinha muita vergonha das estrias na região do glúteo e coxas. Fiz o protocolo de
                            {{ $copyData['DEPOIMENTO_2_TEXTO_1'] ?? '' }}
                            terceira sessão. A pele ficou muito mais firme e uniforme."</p>
                        <div class="client-info">
                            <h5>M. C.</h5>
                            <span>Paciente de Microderme</span>
                        </div>
                    </div>
                    <!-- Testimonial 3 -->
                    <div class="testimonial-item"
                        style="width: 100%; flex-shrink: 0; padding: 0 15px; box-sizing: border-box;">
                        <i class="fas fa-quote-left"
                            style="font-size: 40px; color: var(--premium-primary); margin-bottom: 30px;"></i>
                        <p>"Associei o EZBody ao meu processo de definição e fiquei chocada com o resultado. Senti meus
                            músculos do abdômen e pernas muito mais firmes e fortes, e o contorno corporal mudou
                            bastante. É super rápido e não dói nada."</p>
                        <div class="client-info">
                            <h5>R. T.</h5>
                            <span>Paciente de EZBody</span>
                        </div>
                    </div>
                    <!-- Testimonial 4 -->
                    <div class="testimonial-item"
                        style="width: 100%; flex-shrink: 0; padding: 0 15px; box-sizing: border-box;">
                        <i class="fas fa-quote-left"
                            style="font-size: 40px; color: var(--premium-primary); margin-bottom: 30px;"></i>
                        <p>"Fiz a Lipo Enzimática para gordura localizada nos flancos e papada. O atendimento foi super
                            {{ $copyData['DEPOIMENTO_4_TEXTO_1'] ?? '' }}
                            roupas bem mais folgadas e a autoestima lá em cima."</p>
                        <div class="client-info">
                            <h5>G. B.</h5>
                            <span>Paciente de Lipo Enzimática</span>
                        </div>
                    </div>
                    <!-- Testimonial 5 -->
                    <div class="testimonial-item"
                        style="width: 100%; flex-shrink: 0; padding: 0 15px; box-sizing: border-box;">
                        <i class="fas fa-quote-left"
                            style="font-size: 40px; color: var(--premium-primary); margin-bottom: 30px;"></i>
                        <p>"O tratamento capilar para alopecia salvou meus fios. Meu cabelo estava caindo muito devido
                            ao estresse e, após a avaliação e o início do protocolo personalizado, a queda reduziu
                            drasticamente e comecei a notar o nascimento de novos fios mais grossos."</p>
                        <div class="client-info">
                            <h5>L. F.</h5>
                            <span>Paciente de Tratamento Capilar</span>
                        </div>
                    </div>
                </div>
                <!-- Navigation dots -->
                <div class="testimonial-nav" id="testNav"
                    style="display: flex; justify-content: center; gap: 10px; margin-top: 30px;"></div>
            </div>
        </div>
    </section>


    <section class="features bg-pink-soft" id="faq">
        <div class="container">
            <div class="section-header reveal">
                <h2>Dúvidas <span>Frequentes?</span></h2>
                <p>Listamos as perguntas mais comuns para que você venha para o seu momento de autocuidado com 100% de
                    confiança.</p>
            </div>

            <div class="faq-container reveal">
                <div class="faq-item">
                    <div class="faq-question">
                        Quanto tempo duram os resultados dos procedimentos?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        A duração depende do procedimento, do metabolismo e do estilo de vida. O botox dura de 3-6
                        meses, e bioestimuladores podem durar até 18-24 meses. A nutrição diária, prescrita em seu
                        plano, interfere ativamente na manutenção.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        Como funciona o atendimento online?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sim, oferecemos suporte e orientações nutricionais também na modalidade online, proporcionando
                        flexibilidade. A parte estética injetável, evidentemente, é exclusivamente presencial para
                        garantir a máxima segurança.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        Existe um momento ideal para começar a cuidar da pele e fazer botox preventivo?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        A partir dos 25 anos perdemos colágeno de forma gradativa. Procedimentos sutis preventivos
                        ajudam a evitar rugas profundas no futuro. Quanto antes houver gerenciamento de envelhecimento,
                        melhores as reservas de colágeno.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta" id="contato">
        <div class="container">
            <div class="cta-box reveal">
                <h2>{{ $copyData['CTA_FINAL_TITULO'] ?? '' }}</h2>
                <p style="font-size: 20px; margin-bottom: 40px; opacity: 0.8;">Agende sua avaliação estética para darmos
                    o primeiro passo rumo à harmonização e aos cuidados estruturados.</p>
                <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ $copyData['WHATSAPP_LINK'] ?? '#' }}" class="btn btn-primary">
                        <i class="fab fa-whatsapp"></i> AGENDAR AGORA
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-about">
                    <div class="footer-logo" style="margin-bottom: 30px;">
                        <img src="{{ $copyData['scraped_images'][0] ?? '/fotos/logo-cliente.png' }}" alt="{{ $copyData['NOME_EMPRESA'] ?? '' }}"
                            style="height: 70px; width: auto; object-fit: contain;">
                    </div>
                    <p>Especialista em Estética Avançada e {{ $copyData['MENU_2'] ?? '' }} focada em resultados reais, longevidade
                        orgânica e
                        elevação contínua da sua autoestima.</p>
                    <div class="social-links">
                        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="footer-links">
                    <h4>Navegação</h4>
                    <ul>
                        <li><a href="#home">Início</a></li>
                        <li><a href="#sobre">Sobre</a></li>
                        <li><a href="#estetica-integrada">{{ $copyData['MENU_1'] ?? '' }}</a></li>
                        <li><a href="#servicos">{{ $copyData['MENU_2'] ?? '' }}</a></li>
                        <li><a href="#faq">Dúvidas</a></li>
                        <li><a href="#contato">Contato</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Serviços</h4>
                    <ul>
                        <li><a href="#estetica-integrada">Estética Facial</a></li>
                        <li><a href="#estetica-integrada">EZBody</a></li>
                        <li><a href="#estetica-integrada">Lipo Enzimática</a></li>
                        <li><a href="#estetica-integrada">Tratamento de Estrias</a></li>
                        <li><a href="#estetica-integrada">Tratamento para Alopecia</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Fale Conosco</h4>
                    <ul>
                        <li style="flex-direction: column; align-items: flex-start;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px;">
                                <i class="fas fa-map-marker-alt"
                                    style="color: var(--premium-primary); margin-right: 10px;"></i>
                                <span style="font-size: 14px;">Av Serra do mar, 920 — São Jorge<br>
                                    Uberlândia/MG</span>
                            </div>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=Av+Serra+do+mar+920+Sao+Jorge+Uberlandia+MG"
                                target="_blank" class="btn btn-primary"
                                style="padding: 8px 16px; font-size: 12px; margin-left: 25px; margin-bottom: 20px;">
                                <i class="fas fa-directions"></i> COMO CHEGAR
                            </a>
                        </li>
                        <li><i class="fas fa-envelope" style="color: var(--premium-primary); margin-right: 10px;"></i>
                            <a href="mailto:contato@draandyara.com.br"
                                style="color: var(--premium-gray); text-decoration: none;">contato@draandyara.com.br</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 {{ $copyData['NOME_EMPRESA'] ?? '' }}. Todos os direitos reservados.</p>
                <p style="display: flex; align-items: center; gap: 8px;">Desenvolvido por <a
                        href="https://insanemarketing.online" target="_blank" style="display: flex;"><img
                            src="/fotos/insane-logo-text.png" alt="INSANE MARKETING"
                            style="height: 28px; width: auto; filter: grayscale(1) invert(0.2); opacity: 0.8; transition: 0.3s;"></a>
                </p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/5534996793390" class="wpp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        // Header Scroll Effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('header');
            const progressBar = document.getElementById('progress-bar');

            // Header opacity
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            // Progress bar
            const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = (window.scrollY / totalHeight) * 100;
            progressBar.style.width = `${progress}%`;
        });

        // FAQ Accordion
        document.querySelectorAll('.faq-question').forEach(item => {
            item.addEventListener('click', () => {
                const parent = item.parentElement;
                parent.classList.toggle('active');
            });
        });

        // Reveal Animations
        const revealElements = document.querySelectorAll('.reveal');
        const revealOnScroll = () => {
            revealElements.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    el.classList.add('visible');
                }
            });
        };

        window.addEventListener('scroll', revealOnScroll);
        // Initial check
        revealOnScroll();

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Clinic Slider Logic
        const track = document.getElementById('galTrack');
        const prevBtn = document.getElementById('galPrev');
        const nextBtn = document.getElementById('galNext');
        const navDotsContainer = document.getElementById('galNav');
        const gallerySlider = document.querySelector('.gallery-slider');
        let currentSlide = 0;

        if (track) {
            const allImages = track.querySelectorAll('img');
            let imagesLoaded = 0;
            const totalInitialImages = allImages.length;

            const initSlider = () => {
                const slides = track.querySelectorAll('img');
                const totalSlides = slides.length;

                if (totalSlides === 0) {
                    if (gallerySlider) gallerySlider.style.display = 'none';
                    return;
                }

                let autoSlideInterval;

                function updateSlider() {
                    track.style.transform = `translateX(-${currentSlide * 100}%)`;
                    const dots = document.querySelectorAll('.gallery-dot');
                    dots.forEach(dot => dot.classList.remove('active'));
                    if (dots[currentSlide]) dots[currentSlide].classList.add('active');
                }

                function nextSlide() {
                    currentSlide = (currentSlide + 1) % totalSlides;
                    updateSlider();
                }

                function prevSlide() {
                    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                    updateSlider();
                }

                function goToSlide(index) {
                    currentSlide = index;
                    updateSlider();
                }

                function resetTimer() {
                    clearInterval(autoSlideInterval);
                    autoSlideInterval = setInterval(nextSlide, 5000);
                }

                // Generate dots
                navDotsContainer.innerHTML = '';
                for (let i = 0; i < totalSlides; i++) {
                    const dot = document.createElement('div');
                    dot.classList.add('gallery-dot');
                    if (i === 0) dot.classList.add('active');
                    dot.addEventListener('click', () => {
                        goToSlide(i);
                        resetTimer();
                    });
                    navDotsContainer.appendChild(dot);
                }

                nextBtn.addEventListener('click', () => {
                    nextSlide();
                    resetTimer();
                });
                prevBtn.addEventListener('click', () => {
                    prevSlide();
                    resetTimer();
                });

                resetTimer();
            };

            let checkedCount = 0;
            const checkDone = () => {
                checkedCount++;
                if (checkedCount === totalInitialImages) {
                    initSlider();
                }
            };

            allImages.forEach(img => {
                if (img.complete) {
                    if (img.naturalWidth === 0) {
                        img.remove();
                    }
                    checkDone();
                } else {
                    img.addEventListener('load', checkDone);
                    img.addEventListener('error', () => {
                        img.remove();
                        checkDone();
                    });
                }
            });
        }

        // Testimonial Slider Logic
        const testTrack = document.getElementById('testTrack');
        const testNav = document.getElementById('testNav');
        if (testTrack && testNav) {
            const testSlides = testTrack.querySelectorAll('.testimonial-item');
            const totalTestSlides = testSlides.length;
            let currentTestSlide = 0;
            let testInterval;

            function updateTestSlider() {
                testTrack.style.transform = `translateX(-${currentTestSlide * 100}%)`;
                const dots = testNav.querySelectorAll('.testimonial-dot');
                dots.forEach((dot, index) => {
                    if (index === currentTestSlide) {
                        dot.style.background = "var(--premium-primary)";
                        dot.style.width = "24px";
                        dot.style.borderRadius = "10px";
                    } else {
                        dot.style.background = "rgba(255, 255, 255, 0.3)";
                        dot.style.width = "12px";
                        dot.style.borderRadius = "50%";
                    }
                });
            }

            function nextTestSlide() {
                currentTestSlide = (currentTestSlide + 1) % totalTestSlides;
                updateTestSlider();
            }

            function goToTestSlide(index) {
                currentTestSlide = index;
                updateTestSlider();
            }

            function resetTestTimer() {
                clearInterval(testInterval);
                testInterval = setInterval(nextTestSlide, 6000);
            }

            for (let i = 0; i < totalTestSlides; i++) {
                const dot = document.createElement('div');
                dot.classList.add('testimonial-dot');
                dot.style.cssText = "width: 12px; height: 12px; border-radius: 50%; background: rgba(255, 255, 255, 0.3); cursor: pointer; transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);";
                if (i === 0) {
                    dot.style.background = "var(--premium-primary)";
                    dot.style.width = "24px";
                    dot.style.borderRadius = "10px";
                }
                dot.addEventListener('click', () => {
                    goToTestSlide(i);
                    resetTestTimer();
                });
                testNav.appendChild(dot);
            }

            resetTestTimer();
        }
    </script>
</body>

</html>
