<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LF Resolve — Lopes Ferreira Consultoria Financeira</title>
    <meta name="description"
        content="Descubra como recuperar sua vida financeira, limpar seu nome e voltar a ter acesso a financiamentos, cartões e empréstimos com a Lopes Ferreira Consultoria Financeira.">

    <!-- SEO & Link Preview -->
    <meta property="og:title" content="LF Resolve — Lopes Ferreira Consultoria Financeira">
    <meta property="og:description"
        content="Limpe seu nome e recupere seu crédito. Especialistas em regularização de CPF, Score e Rating Bancário.">
    <meta property="og:image" content="{{ asset('images/lf-resolve/hero-credito.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('images/lf-resolve/hero-credito.png') }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="https://lfresolve.com.br">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LF Resolve">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="LF Resolve — Lopes Ferreira Consultoria Financeira">
    <meta name="twitter:description"
        content="Recupere sua vida financeira com a Lopes Ferreira. Regularização de CPF e aumento de Score.">
    <meta name="twitter:image" content="{{ asset('images/lf-resolve/hero-credito.png') }}">

    <link rel="icon" type="image/png" href="{{ asset('images/lf-resolve/logo-lf-resolve.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Outfit:wght@300;400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/phantom-x9.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lf-resolve.css') }}?v=17">
    @if(!empty($copy['PRIMARY_COLOR']) && strtoupper($copy['PRIMARY_COLOR']) !== '#0B2A6B')
    <style>
        :root {
            --purple: {{ $copy['PRIMARY_COLOR'] }};
            --navy: {{ $copy['PRIMARY_COLOR'] }};
            --purple-bright: {{ $copy['PRIMARY_COLOR'] }};
        }
    </style>
    @endif
</head>

<body>
    <div id="progress-bar"></div>

    <!-- HEADER -->
    <header class="header" id="header">
        <div class="container">
            <div class="header-wrap">
                <a href="#top" class="logo">
                    <img src="{{ asset('images/lf-resolve/logo-lf-resolve.png') }}" alt="LF Resolve — Lopes Ferreira Consultoria Financeira" class="lf-logo-img">
                    <div>
                        <span class="logo-text">LF <span>RESOLVE</span></span>
                        <span class="lf-logo-sub">Lopes Ferreira Consultoria Financeira</span>
                    </div>
                </a>
                <nav class="nav">
                    <a href="#servicos">Serviços</a>
                    <a href="#como-funciona">Como Funciona</a>
                    <a href="#faq">Perguntas Frequentes</a>
                    <a href="#contato">Contato</a>
                </nav>
                <button type="button" class="btn btn-primary header-cta" style="padding: 10px 20px; font-size: 11.5px;" onclick="openOrderModal('Diagnóstico Financeiro Confidencial')">
                    <i class="fab fa-whatsapp"></i> Falar com Especialista
                </button>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero" id="top">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <span class="hero-tag"><i class="fas fa-shield-halved"></i> Solicite seu diagnóstico financeiro</span>
                    <h1>Seu nome está negativado e você já cansou de ouvir <span>“não” para crédito?</span></h1>
                    <p class="hero-desc">
                        Descubra como recuperar sua vida financeira, limpar seu nome e voltar a ter acesso a financiamentos, cartões e empréstimos.
                    </p>

                    <!-- REGULARIZE SEU CPF: SERASA & SPC -->
                    <div class="bureau-pill">
                        <span class="bureau-pill-label"><i class="fas fa-check-circle"></i> Regularize seu CPF</span>
                        <div class="bureau-logos">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <img src="{{ asset('images/lf-resolve/logo-serasa.png') }}" alt="Serasa Experian">
                            <img src="{{ asset('images/lf-resolve/logo-spc.jpg') }}" alt="SPC Brasil" class="spc-logo">
                            <img src="{{ asset('images/lf-resolve/logo-boa-vista2.png') }}" alt="Boa Vista SCPC" class="spc-logo">
                        </div>
                    </div>
                    </div>

                    <div class="hero-btns">
                        <button type="button" class="btn btn-primary" onclick="openOrderModal('Limpa Nome Pro 1 — Quero voltar a ter Crédito')">
                            <i class="fab fa-whatsapp"></i> Quero voltar a ter Crédito!
                        </button>
                        <a href="#servicos" class="btn btn-outline">
                            <i class="fas fa-layer-group"></i> Conheça nossos serviços
                        </a>
                    </div>

                    <div class="hero-trust">
                        <span><i class="fas fa-lock"></i> Normas da LGPD</span>
                        <span><i class="fas fa-calendar-check"></i> Assessoria por 1 Ano</span>
                        <span><i class="fas fa-user-shield"></i> Sigilo Garantido</span>
                    </div>
                </div>

                <!-- HERO INTERACTIVE SHOWCASE -->
                <div class="stage-3d-wrap">
                    <div class="stage-3d-card" id="heroStageCard">
                        <div class="stage-3d-top">
                            <span class="stage-mode-badge" id="angleLabel">LOPES FERREIRA CONSULTORIA</span>
                            <button type="button" class="orbit-btn" id="autoOrbitBtn" onclick="toggleAutoOrbit()">
                                <i class="fas fa-sync-alt"></i> ALTERNAR
                            </button>
                        </div>

                        <div class="stage-3d-viewport" id="stageViewport">
                            <div class="stage-3d-object" id="stageObject">
                                <img id="heroProductImg"
                                     src="{{ asset('images/lf-resolve/logo-lf-resolve.png') }}"
                                     alt="LF Resolve — Lopes Ferreira Consultoria Financeira"
                                     class="stage-3d-img">
                            </div>
                        </div>

                        <div class="angle-controls">
                            <button type="button" class="angle-btn active" data-angle="selo" onclick="setHeroView('selo', this)">
                                <i class="fas fa-award"></i> LF Resolve
                            </button>
                            <button type="button" class="angle-btn" data-angle="boavista" onclick="setHeroView('boavista', this)">
                                <i class="fas fa-money-bill-wave"></i> SCPC
                            </button>
                            <button type="button" class="angle-btn" data-angle="serasa" onclick="setHeroView('serasa', this)">
                                <i class="fas fa-file-shield"></i> Serasa
                            </button>
                            <button type="button" class="angle-btn" data-angle="spc" onclick="setHeroView('spc', this)">
                                <i class="fas fa-shield-alt"></i> SPC
                            </button>
                        </div>
                    </div>

                    <div class="hero-badge">
                        <div class="badge-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="badge-text">
                            <h4>Sigilo Garantido</h4>
                            <p>Lopes Ferreira Consultoria Financeira</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MARQUEE INFINITO -->
    <div class="marquee-container">
        <div class="marquee-content">
            <div class="marquee-item"><i class="fas fa-shield-halved"></i> REGULARIZE SEU CPF</div>
            <div class="marquee-item"><i class="fas fa-check-double"></i> LIMPA NOME PRO 1</div>
            <div class="marquee-item"><i class="fas fa-chart-line"></i> RATING COMERCIAL &amp; AUMENTO DE SCORE</div>
            <div class="marquee-item"><i class="fas fa-building-columns"></i> SERASA • SPC • CADASTROS PÚBLICOS</div>
            <div class="marquee-item"><i class="fas fa-lock"></i> SIGILO SOB AS NORMAS DA LGPD</div>
            <div class="marquee-item"><i class="fas fa-handshake"></i> ASSESSORIA COMPLETA POR UM ANO</div>
            <div class="marquee-item"><i class="fas fa-shield-halved"></i> REGULARIZE SEU CPF</div>
            <div class="marquee-item"><i class="fas fa-check-double"></i> LIMPA NOME PRO 1</div>
            <div class="marquee-item"><i class="fas fa-chart-line"></i> RATING COMERCIAL &amp; AUMENTO DE SCORE</div>
            <div class="marquee-item"><i class="fas fa-building-columns"></i> SERASA • SPC • CADASTROS PÚBLICOS</div>
            <div class="marquee-item"><i class="fas fa-lock"></i> SIGILO SOB AS NORMAS DA LGPD</div>
            <div class="marquee-item"><i class="fas fa-handshake"></i> ASSESSORIA COMPLETA POR UM ANO</div>
        </div>
    </div>

    <!-- STATS -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item reveal">
                    <h3>LGPD</h3>
                    <p>Sigilo e Segurança Total</p>
                </div>
                <div class="stat-item reveal">
                    <h3>1 Ano</h3>
                    <p>Assessoria Completa</p>
                </div>
                <div class="stat-item reveal">
                    <h3>Serasa &amp; SPC</h3>
                    <p>Análise + Cadastros Públicos e Rating</p>
                </div>
                <div class="stat-item reveal">
                    <h3>Score &amp; Rating</h3>
                    <p>Evolução do Perfil Bancário</p>
                </div>
            </div>
        </div>
    </section>

    <!-- STEP-BY-STEP INTERACTIVE ANIMATED CONSOLE: COMO FUNCIONA NOSSA CONSULTORIA -->
    <section class="drivers-section" id="como-funciona">
        <div class="container">
            <div class="section-header reveal">
                <span class="tech-label">Passo a Passo da Consultoria</span>
                <h2>Como funciona <span>nossa consultoria</span></h2>
                <p>Acompanhe em tempo real cada uma das 4 etapas do nosso processo: do envio sigiloso dos seus dados até o acompanhamento completo por um ano.</p>
            </div>

            <div class="exploded-console reveal">
                <div class="cyber-corner c-tl"></div>
                <div class="cyber-corner c-tr"></div>
                <div class="cyber-corner c-bl"></div>
                <div class="cyber-corner c-br"></div>

                <div class="exploded-toolbar">
                    <div>
                        <span class="tech-label" id="explodeStatus">ETAPA 01 // FORMULÁRIO SEGURO</span>
                    </div>

                    <div class="slider-box">
                        <div class="slider-labels">
                            <span>1. Envie seus dados</span>
                            <strong id="explodePercent">Passo 1 de 4</strong>
                            <span>4. Assessoria 1 Ano</span>
                        </div>
                        <input type="range" min="0" max="100" value="25" id="explodeSlider" class="explode-slider" oninput="updateJourneySlider(this.value)">
                    </div>

                    <button type="button" class="btn btn-outline-light" style="padding: 11px 22px; font-size: 11.5px;" onclick="nextJourneyStep()">
                        <i class="fas fa-forward"></i> Próxima Etapa
                    </button>
                </div>

                <!-- INTERACTIVE 4-SCENE STAGE -->
                <div class="lf-console-stage">
                    <div class="lf-scene-stage">

                        <!-- 3.1 SCENE 1: ENVIE SEUS DADOS (FORMULÁRIO SENDO PREENCHIDO) -->
                        <div class="lf-scene active" id="sceneForm">
                            <div class="anim-form-card">
                                <div class="anim-form-head">
                                    <strong><i class="fas fa-file-signature"></i> Diagnóstico Financeiro</strong>
                                    <span class="lgpd-pill"><i class="fas fa-lock"></i> LGPD</span>
                                </div>
                                <div class="anim-field">
                                    <label>Nome Completo</label>
                                    <div class="anim-input" id="afName">
                                        <span class="anim-text"></span>
                                        <i class="fas fa-check-circle field-ok"></i>
                                    </div>
                                </div>
                                <div class="anim-field">
                                    <label>CPF (Tratamento Sigiloso)</label>
                                    <div class="anim-input" id="afCpf">
                                        <span class="anim-text"></span>
                                        <i class="fas fa-check-circle field-ok"></i>
                                    </div>
                                </div>
                                <div class="anim-field">
                                    <label>WhatsApp para Retorno</label>
                                    <div class="anim-input" id="afPhone">
                                        <span class="anim-text"></span>
                                        <i class="fas fa-check-circle field-ok"></i>
                                    </div>
                                </div>
                                <div class="anim-field">
                                    <label>Objetivo Principal</label>
                                    <div class="anim-input" id="afGoal">
                                        <span class="anim-text"></span>
                                        <i class="fas fa-check-circle field-ok"></i>
                                    </div>
                                </div>
                                <div class="anim-form-submit" id="afSubmitBtn">
                                    <i class="fas fa-lock"></i> Enviar Dados com Sigilo LGPD
                                </div>
                            </div>
                        </div>

                        <!-- 3.2 SCENE 2: ANÁLISE COMPLETA (LUPA ESCANEANDO ITENS + CHECKS) -->
                        <div class="lf-scene" id="sceneLoupe">
                            <div class="anim-loupe-stage">
                                <div class="loupe-header">
                                    <span><i class="fas fa-radar"></i> Varredura de Crédito Ativa</span>
                                    <span style="color: #4ADE80;">Serasa • SPC • Cadastros Públicos</span>
                                </div>

                                <div class="lf-floating-loupe" id="floatingLoupe">
                                    <i class="fas fa-magnifying-glass"></i>
                                </div>

                                <div class="loupe-feed">
                                    <div class="loupe-item" data-ok="Mapeado">
                                        <div class="loupe-item-left">
                                            <div class="loupe-item-icon logo-box">
                                                <img src="{{ asset('images/lf-resolve/logo-serasa.png') }}" alt="Serasa">
                                            </div>
                                            <div>
                                                <strong>Consulta Serasa Experian</strong>
                                                <small>Apontamentos e restrições cadastrais</small>
                                            </div>
                                        </div>
                                        <span class="loupe-badge"><i class="fas fa-clock"></i> Aguardando</span>
                                    </div>

                                    <div class="loupe-item" data-ok="Mapeado">
                                        <div class="loupe-item-left">
                                            <div class="loupe-item-icon logo-box">
                                                <img src="{{ asset('images/lf-resolve/logo-spc.jpg') }}" alt="SPC">
                                            </div>
                                            <div>
                                                <strong>Consulta SPC Brasil</strong>
                                                <small>Registros comerciais e financeiros</small>
                                            </div>
                                        </div>
                                        <span class="loupe-badge"><i class="fas fa-clock"></i> Aguardando</span>
                                    </div>

                                    <div class="loupe-item" data-ok="Mapeado">
                                        <div class="loupe-item-left">
                                    <div class="loupe-item-icon logo-box">
                                        <img src="{{ asset('images/lf-resolve/logo-boa-vista2.png') }}" alt="Boa Vista">
                                    </div>
                                            <div>
                                                <strong>Consulta Boa Vista SCPC</strong>
                                                <small>Análise de restrições e histórico</small>
                                            </div>
                                        </div>
                                        <span class="loupe-badge"><i class="fas fa-clock"></i> Aguardando</span>
                                    </div>

                                    <div class="loupe-item" data-ok="Verificado">
                                        <div class="loupe-item-left">
                                            <div class="loupe-item-icon">
                                                <i class="fas fa-landmark"></i>
                                            </div>
                                            <div>
                                                <strong>Verificação de Cadastros</strong>
                                                <small>Pendências em cadastros públicos</small>
                                            </div>
                                        </div>
                                        <span class="loupe-badge"><i class="fas fa-clock"></i> Aguardando</span>
                                    </div>

                                    <div class="loupe-item" data-ok="Diagnosticado">
                                        <div class="loupe-item-left">
                                            <div class="loupe-item-icon">
                                                <i class="fas fa-chart-line"></i>
                                            </div>
                                            <div>
                                                <strong>Consulta de Rating &amp; Score</strong>
                                                <small>Perfil interno de risco bancário</small>
                                            </div>
                                        </div>
                                        <span class="loupe-badge"><i class="fas fa-clock"></i> Aguardando</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3.3 SCENE 3: PLANO PERSONALIZADO (CHECKLIST ANIMADO EM 3D) -->
                        <div class="lf-scene" id="sceneChecklist">
                            <div class="checklist-3d-wrap">
                                <div class="checklist-3d-card">
                                    <div class="cl3d-top">
                                        <strong><i class="fas fa-cubes" style="color: var(--gold-bright); margin-right: 6px;"></i> Plano Personalizado LF</strong>
                                        <span class="cl3d-pct" id="cl3dPct">0% Concluído</span>
                                    </div>
                                    <div class="cl3d-progress">
                                        <div class="cl3d-progress-bar" id="cl3dBar"></div>
                                    </div>
                                    <div class="cl3d-list">
                                        <div class="cl3d-item">
                                            <div class="cl3d-box"><i class="fas fa-check"></i></div>
                                            <div>
                                                <small>Passo 1</small>
                                                <strong>Limpa Nome Pro 1 (Blindagem Jurídica)</strong>
                                            </div>
                                        </div>
                                        <div class="cl3d-item">
                                            <div class="cl3d-box"><i class="fas fa-check"></i></div>
                                            <div>
                                                <small>Passo 2</small>
                                                <strong>Rating Comercial &amp; Aumento de Score</strong>
                                            </div>
                                        </div>
                                        <div class="cl3d-item">
                                            <div class="cl3d-box"><i class="fas fa-check"></i></div>
                                            <div>
                                                <small>Passo 3</small>
                                                <strong>Estratégia Sob Medida de Crédito</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3.4 SCENE 4: ASSESSORIA (MOCKUP WHATSAPP + VERIFICAÇÕES) -->
                        <div class="lf-scene" id="sceneWhatsApp">
                            <div class="wa-phone-mockup">
                                <div class="wa-header">
                                    <div class="wa-profile">
                                        <img src="{{ asset('images/lf-resolve/logo-lf-resolve.png') }}" alt="LF Resolve" class="wa-avatar">
                                        <div>
                                            <strong>Lopes Ferreira Consultoria <i class="fas fa-circle-check"></i></strong>
                                            <small>Online • Assessoria por 1 Ano</small>
                                        </div>
                                    </div>
                                    <i class="fab fa-whatsapp" style="color: #25D366; font-size: 20px;"></i>
                                </div>

                                <div class="wa-chat-body">
                                    <div class="wa-msg incoming">
                                        Olá! Sua análise Serasa, SPC e cadastros públicos foi concluída e o seu <strong>Limpa Nome Pro 1</strong> já está em andamento. ✅
                                        <div class="wa-meta"><span>09:14</span> <span class="ticks"><i class="fas fa-check-double"></i></span></div>
                                    </div>

                                    <div class="wa-msg outgoing">
                                        Ótimo! E depois da regularização vocês continuam acompanhando meu Rating?
                                        <div class="wa-meta"><span>09:15</span> <span class="ticks"><i class="fas fa-check-double"></i></span></div>
                                    </div>

                                    <div class="wa-msg incoming">
                                        Sim! Você tem <strong>acompanhamento completo por um ano</strong> com nosso especialista para evoluir seu Rating e destravar crédito.
                                        <div class="wa-meta"><span>09:15</span> <span class="ticks"><i class="fas fa-check-double"></i></span></div>
                                    </div>

                                    <div class="wa-typing" id="waTyping">
                                        <span></span><span></span><span></span>
                                    </div>

                                    <div class="wa-verify-strip" id="waVerifyStrip">
                                        <span class="wa-verify-chip"><i class="fas fa-check-circle"></i> CPF Regularizado</span>
                                        <span class="wa-verify-chip"><i class="fas fa-check-circle"></i> Rating Monitorado</span>
                                        <span class="wa-verify-chip"><i class="fas fa-check-circle"></i> Suporte 12 Meses</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT STEP SELECTOR TRACK -->
                    <div class="lf-stage-steps-track">
                        <div class="lf-track-row active" data-step="0" onclick="selectJourneyStep(0)">
                            <div class="lf-track-num">1</div>
                            <div>
                                <strong>Envie seus dados</strong>
                                <small>Com total segurança sob as normas da LGPD</small>
                            </div>
                        </div>
                        <div class="lf-track-row" data-step="1" onclick="selectJourneyStep(1)">
                            <div class="lf-track-num">2</div>
                            <div>
                                <strong>Análise Completa</strong>
                                <small>Serasa, cadastros públicos e Rating</small>
                            </div>
                        </div>
                        <div class="lf-track-row" data-step="2" onclick="selectJourneyStep(2)">
                            <div class="lf-track-num">3</div>
                            <div>
                                <strong>Plano Personalizado</strong>
                                <small>Estratégia sob medida</small>
                            </div>
                        </div>
                        <div class="lf-track-row" data-step="3" onclick="selectJourneyStep(3)">
                            <div class="lf-track-num">4</div>
                            <div>
                                <strong>Assessoria</strong>
                                <small>Acompanhamento completo por um ano.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4 QUICK PILLS -->
                <div class="lf-layer-selector-4">
                    <button type="button" class="layer-pill active" data-step="0" onclick="selectJourneyStep(0)">
                        <small>ETAPA 01</small>
                        <strong>Envie seus dados</strong>
                    </button>
                    <button type="button" class="layer-pill" data-step="1" onclick="selectJourneyStep(1)">
                        <small>ETAPA 02</small>
                        <strong>Análise Completa</strong>
                    </button>
                    <button type="button" class="layer-pill" data-step="2" onclick="selectJourneyStep(2)">
                        <small>ETAPA 03</small>
                        <strong>Plano Personalizado</strong>
                    </button>
                    <button type="button" class="layer-pill" data-step="3" onclick="selectJourneyStep(3)">
                        <small>ETAPA 04</small>
                        <strong>Assessoria</strong>
                    </button>
                </div>

                <!-- LIVE TELEMETRY READOUT -->
                <div class="driver-readout">
                    <div>
                        <span class="tech-label" id="readoutCode">ETAPA 01 // ENVIO PROTEGIDO LGPD</span>
                        <h3 class="readout-title" id="readoutTitle">1. Envie seus dados</h3>
                        <p class="readout-desc" id="readoutDesc">
                            Com total segurança sob as normas da LGPD. Todas as informações e documentos enviados são tratados com total sigilo, segurança e confidencialidade.
                        </p>
                    </div>
                    <div class="readout-metrics">
                        <div class="metric-box">
                            <span id="metric1Label">Proteção de Dados</span>
                            <strong id="metric1Val">Normas LGPD</strong>
                        </div>
                        <div class="metric-box">
                            <span id="metric2Label">Privacidade</span>
                            <strong id="metric2Val">100% Sigiloso</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6 SERVICES GRID (NOSSOS SERVIÇOS) -->
    <section class="services" id="servicos">
        <div class="container">
            <div class="section-header reveal">
                <span class="hero-tag">Nossos Serviços</span>
                <h2>Análise completa + <span>Estratégia personalizada</span></h2>
                <p>Soluções reais para regularizar sua situação cadastral, elevar seu Score e Rating bancário e recuperar seu acesso ao crédito.</p>
            </div>

            <div class="services-grid">
                <!-- 1. Limpa Nome -->
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-file-shield"></i></div>
                    <h3>Limpa Nome</h3>
                    <ul class="service-bullets">
                        <li><i class="fas fa-check-circle"></i> Limpa nome Pro 1</li>
                    </ul>
                    <p>Por meio de blindagem jurídica, atuamos pela exclusão das dívidas nos sistemas de consulta para você voltar ao mercado imediatamente.</p>
                    <span class="service-tag">// Regularize seu CPF</span>
                </div>

                <!-- 2. Score -->
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-gauge-high"></i></div>
                    <h3>Score</h3>
                    <ul class="service-bullets">
                        <li><i class="fas fa-check-circle"></i> Aumento de score</li>
                    </ul>
                    <p>Nome limpo, mas score baixo? O score pode permanecer baixo mesmo sem restrições — temos soluções para elevar sua pontuação.</p>
                    <span class="service-tag">// Score de Crédito</span>
                </div>

                <!-- 3. Rating Bancário -->
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Rating Bancário</h3>
                    <ul class="service-bullets">
                        <li><i class="fas fa-check-circle"></i> Rating comercial &amp; bancário</li>
                    </ul>
                    <p>O Rating é uma classificação interna e confidencial usada pelos próprios bancos para definir o perfil de risco de um cliente.</p>
                    <span class="service-tag">// Perfil de Risco Bancário</span>
                </div>

                <!-- 4. Diagnóstico -->
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-magnifying-glass-chart"></i></div>
                    <h3>Diagnóstico</h3>
                    <ul class="service-bullets">
                        <li><i class="fas fa-check-circle"></i> Consulta de rating</li>
                        <li><i class="fas fa-check-circle"></i> Consulta on-line</li>
                    </ul>
                    <p>Análise completa de Serasa, cadastros públicos e Rating para mapear com exatidão sua situação atual antes de traçar a estratégia.</p>
                    <span class="service-tag">// Análise Completa</span>
                </div>

                <!-- 5. MOVE -->
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-arrow-trend-up"></i></div>
                    <h3>MOVE</h3>
                    <ul class="service-bullets">
                        <li><i class="fas fa-check-circle"></i> Estratégia MOVE LF Resolve</li>
                    </ul>
                    <p>Solução especializada em movimentação e posicionamento financeiro estratégico para acelerar sua evolução de crédito no mercado.</p>
                    <span class="service-tag">// Programa MOVE</span>
                </div>

                <!-- 6. Veículos Financiados -->
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-car-side"></i></div>
                    <h3>Veículos Financiados</h3>
                    <ul class="service-bullets">
                        <li><i class="fas fa-check-circle"></i> Redução Juros Abusivo</li>
                        <li><i class="fas fa-check-circle"></i> Aquisição de veículos com dívidas</li>
                    </ul>
                    <p>Redução de juros abusivos em financiamentos e aquisição segura de veículos com dívidas.</p>
                    <span class="service-tag">// Financiamento de Veículos</span>
                </div>
            </div>

            <div style="text-align: center; margin-top: 36px;" class="reveal">
                <button type="button" class="btn btn-primary" style="padding: 16px 34px;" onclick="openOrderModal('Diagnóstico Financeiro Confidencial')">
                    <i class="fab fa-whatsapp"></i> Falar com um Especialista
                </button>
            </div>
        </div>
    </section>

    <!-- BENTO GRID DARK + INTERACTIVE RATING SIMULATOR -->
    <section class="bento-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="tech-label">Impacto Real no Seu Crédito</span>
                <h2 style="color: white;">Ter o nome negativado <span style="color: var(--gold-bright);">muda tudo…</span></h2>
                <p style="color: var(--gray-muted);">
                    Impede financiamentos, cartões de crédito, empréstimos e diversas oportunidades financeiras. Muitas pessoas convivem diariamente com essa angústia sem saber que existem soluções reais para regularizar sua situação.
                </p>
            </div>

            <div class="bento-grid">
                <div class="bento-item bento-1 reveal">
                    <div class="bento-title-mobile-center">
                        <span class="tech-label">Evolução Cadastral &amp; Bancária</span>
                        <h3 style="font-size: 26px; margin: 12px 0 8px;">Do Bloqueio ao <span style="color: var(--purple-light);">Rating Forte</span></h3>
                        <p style="color: var(--gray-muted); font-size: 14px;" id="eqDesc">
                            Cenário inicial: restrições no Serasa e SPC impedem financiamentos, cartões de crédito, empréstimos e diversas oportunidades financeiras.
                        </p>

                        <div class="eq-tabs">
                            <button type="button" class="eq-tab active" onclick="setRatingPreset('negativado', this)">Negativado</button>
                            <button type="button" class="eq-tab" onclick="setRatingPreset('limpanome', this)">Limpa Nome</button>
                            <button type="button" class="eq-tab" onclick="setRatingPreset('rating', this)">Rating Pro</button>
                            <button type="button" class="eq-tab" onclick="setRatingPreset('credito', this)">CPF Regular</button>
                        </div>
                    </div>

                    <div class="eq-bars" id="eqBars">
                        <div class="eq-col"><div class="eq-bar" style="height: 18%;"></div><span>CPF</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 22%;"></div><span>Serasa</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 20%;"></div><span>SPC</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 26%;"></div><span>Cadastros</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 15%;"></div><span>Rating</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 24%;"></div><span>Score</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 28%;"></div><span>Crédito</span></div>
                    </div>
                </div>

                <div class="bento-item bento-2 reveal">
                    <span class="tech-label">Blindagem Jurídica</span>
                    <h3 style="font-size: 23px; margin: 12px 0 10px; color: var(--white);">Regularização <span style="color: var(--purple-light);">Serasa, SPC &amp; Cadastros Públicos</span></h3>
                    <p style="color: var(--gray-muted); font-size: 14px; max-width: 540px;">
                        O Limpa Nome atua por meio de blindagem jurídica para forçar a exclusão das dívidas dos sistemas de consulta, limpando seu histórico cadastral para você voltar ao mercado imediatamente e deixar a negociação para depois.
                    </p>
                </div>

                <div class="bento-item reveal">
                    <i class="fas fa-briefcase" style="font-size: 26px; color: var(--purple-light); margin-bottom: 14px;"></i>
                    <h4 style="font-size: 18px; margin-bottom: 8px;">Autônomos, MEIs &amp; Empresas</h4>
                    <p style="color: var(--gray-muted); font-size: 14px;">Atendemos trabalhadores autônomos, profissionais liberais, MEIs e empresas com plano sob medida.</p>
                </div>

                <div class="bento-item reveal">
                    <i class="fas fa-user-lock" style="font-size: 26px; color: var(--purple-light); margin-bottom: 14px;"></i>
                    <h4 style="font-size: 18px; margin-bottom: 8px;">Sigilo Absoluto LGPD</h4>
                    <p style="color: var(--gray-muted); font-size: 14px;">Todas as informações e documentos enviados são tratados com total sigilo, segurança e confidencialidade.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SPLIT EDITORIAL: BENEFÍCIOS DE REGULARIZAR SEU CPF -->
    <section class="clutch-section">
        <div class="container">
            <div class="features-grid">
                <div class="lf-benefit-showcase reveal">
                    <div class="showcase-top-bar">
                        <span class="tech-label" style="color: var(--gold-bright);">Regularize seu CPF</span>
                        <img src="{{ asset('images/lf-resolve/logo-lf-resolve.png') }}" alt="Lopes & Ferreira Consultoria Financeira" class="showcase-seal">
                    </div>
                    <img src="{{ asset('images/lf-resolve/hero-credito.png') }}" alt="Recuperação de crédito com a LF Resolve" class="showcase-portrait">
                    <div class="showcase-bureaus">
                        <span style="font-family: var(--font-mono); font-size: 11px; font-weight: 700; color: var(--navy);">SERASA &amp; SPC</span>
                            <div style="display: flex; align-items: center; gap: 14px;">
                                <img src="{{ asset('images/lf-resolve/logo-serasa.png') }}" alt="Serasa Experian">
                                <img src="{{ asset('images/lf-resolve/logo-spc.jpg') }}" alt="SPC Brasil">
                                <img src="{{ asset('images/lf-resolve/logo-boa-vista2.png') }}" alt="Boa Vista SCPC">
                            </div>
                    </div>
                </div>

                <div class="reveal">
                    <span class="hero-tag">Benefícios Reais</span>
                    <h2 style="font-size: clamp(28px, 3.2vw, 38px); font-weight: 900; margin-bottom: 16px;">
                        Quais são os benefícios de <span style="color: var(--navy);">regularizar seu CPF?</span>
                    </h2>
                    <p style="color: var(--gray); font-size: 15.5px; margin-bottom: 24px;">
                        Volte a conquistar aprovações, condições justas e tranquilidade financeira com o acompanhamento da <strong>Lopes Ferreira Consultoria Financeira</strong>.
                    </p>

                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">
                            <h4>Maior facilidade para conseguir crédito</h4>
                            <p>Retire barreiras cadastrais que travam o seu CPF nas análises financeiras.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">
                            <h4>Possibilidade de aprovação de cartões</h4>
                            <p>Amplie suas chances de aprovação de cartões e limites compatíveis com seu perfil.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">
                            <h4>Melhores condições de financiamento</h4>
                            <p>Una nome regularizado a estratégias de Rating para buscar taxas mais favoráveis.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">
                            <h4>Mais credibilidade no mercado e tranquilidade financeira</h4>
                            <p>Recupere sua reputação comercial e o controle real da sua vida financeira.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ (ALL 9 EXACT QUESTIONS FROM COPY-LP.MD) -->
    <section class="faq-section" id="faq">
        <div class="container">
            <div class="section-header reveal">
                <span class="hero-tag">Dúvidas Frequentes</span>
                <h2>Perguntas e <span>Respostas</span></h2>
            </div>

            <div class="faq-container reveal">
                <div class="faq-item active">
                    <div class="faq-question">
                        Posso limpar meu nome mesmo com dívidas antigas?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sim. Cada caso passa por uma análise individual para verificar as possibilidades disponíveis e identificar a melhor solução para sua situação.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Depois de limpar meu nome, consigo fazer financiamento?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        A retirada das restrições pode facilitar o acesso ao crédito. Porém, a aprovação de financiamentos depende da análise da instituição financeira, considerando Rating, renda e histórico de crédito.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        O atendimento é seguro e sigiloso?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sim. Todas as informações e documentos enviados são tratados com total sigilo, segurança e confidencialidade.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Meu nome está limpo, mas meu score está baixo. O que fazer?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        O score pode permanecer baixo mesmo sem restrições. Temos soluções para aumentar o seu Rating. <em>O Rating é uma classificação interna e confidencial usada pelos próprios bancos para definir o perfil de risco de um cliente.</em>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Quais são os benefícios de regularizar meu CPF?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        ✅ Maior facilidade para conseguir crédito.<br>
                        ✅ Possibilidade de aprovação de cartões.<br>
                        ✅ Melhores condições de financiamento.<br>
                        ✅ Mais credibilidade no mercado.<br>
                        ✅ Mais tranquilidade financeira.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Vocês atendem autônomos e MEIs?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sim. Atendemos trabalhadores autônomos, profissionais liberais, MEIs e empresas.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Meu nome está no Serasa há mais de 5 anos. Ainda preciso pagar a dívida?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Após 5 anos a dívida deixa de aparecer nos órgãos públicos de proteção ao crédito, mas ela continua existindo internamente junto ao credor originário. Cada situação deve ser analisada estrategicamente.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Tenho uma dívida que já foi paga, mas meu nome continua negativado. O que fazer?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Nesse caso, reunimos os comprovantes e exigimos a regularização imediata do histórico cadastral por vias cabíveis.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        O Limpa Nome paga minhas dívidas?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Esqueça a ideia de pagar a dívida agora. O serviço de Limpa Nome não quita os seus débitos. O que nós fazemos, por meio de uma blindagem jurídica, é forçar a exclusão das suas dívidas dos sistemas de consulta. Nós limpamos o seu histórico cadastral e financeiro para você voltar ao mercado imediatamente, deixando a negociação para depois.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA (SEM TELEFONE POR EXTENSO — APENAS WHATSAPP + BOTÃO DO FORMULÁRIO MODAL) -->
    <section class="cta" id="contato">
        <div class="container">
            <div class="cta-box reveal">
                <span class="tech-label" style="justify-content: center;">Atendimento rápido • Solicite seu diagnóstico financeiro • Sigilo garantido</span>
                <h2>Pronto para voltar a ter crédito?</h2>
                <p>Clique no botão abaixo e fale com um especialista agora mesmo.</p>

                <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                    <a href="https://wa.me/5562982037925?text={{ urlencode('Olá! Gostaria de falar com um especialista da LF Resolve.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp-cta" style="padding: 17px 38px; font-size: 14px;">
                        <i class="fab fa-whatsapp" style="font-size: 17px;"></i> Falar no WhatsApp
                    </a>
                    <button type="button" class="btn btn-gold" style="padding: 17px 34px; font-size: 14px;" onclick="openOrderModal('Solicitar Diagnóstico Financeiro')">
                        <i class="fas fa-clipboard-check"></i> Formulário de Diagnóstico
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER COMPLETO (LINKS ÚTEIS, WHATSAPP E HORÁRIO DE FUNCIONAMENTO) -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid-lf">
                <!-- Col 1: Marca -->
                <div>
                    <a href="#top" class="logo" style="color: white;">
                        <img src="{{ asset('images/lf-resolve/logo-lf-resolve.png') }}" alt="Lopes Ferreira Consultoria Financeira" class="lf-logo-img">
                        <div>
                            <span class="logo-text" style="color: white;">LOPES <span>FERREIRA</span></span>
                            <span class="lf-logo-sub" style="color: var(--gold-bright);">Consultoria Financeira • LF Resolve</span>
                        </div>
                    </a>
                    <p class="footer-brand-desc">
                        Especialistas em regularização de CPF (Serasa, SPC e cadastros públicos), aumento de Score, Rating bancário, diagnóstico de crédito e veículos financiados, com atendimento 100% confidencial.
                    </p>
                </div>

                <!-- Col 2: Links Úteis -->
                <div>
                    <h4 class="footer-col-title">Links Úteis</h4>
                    <ul class="footer-list">
                        <li><a href="#servicos"><i class="fas fa-chevron-right" style="font-size: 10px; color: var(--gold);"></i> Serviços</a></li>
                        <li><a href="#como-funciona"><i class="fas fa-chevron-right" style="font-size: 10px; color: var(--gold);"></i> Como Funciona</a></li>
                        <li><a href="#faq"><i class="fas fa-chevron-right" style="font-size: 10px; color: var(--gold);"></i> Perguntas Frequentes</a></li>
                        <li><a href="https://www.instagram.com/lopeseferreiraconsultoria/" target="_blank" rel="noopener"><i class="fab fa-instagram" style="color: var(--gold);"></i> Siga no Instagram</a></li>
                    </ul>
                </div>

                <!-- Col 3: WhatsApp & Atendimento -->
                <div>
                    <h4 class="footer-col-title">WhatsApp Oficial</h4>
                    <div class="footer-wa-box">
                        <a href="https://wa.me/5562982037925?text={{ urlencode('Olá! Gostaria de falar com um especialista da LF Resolve.') }}" target="_blank" rel="noopener" class="footer-wa-btn">
                            <i class="fab fa-whatsapp" style="font-size: 18px;"></i> (62) 98203-7925
                        </a>
                        <a href="https://wa.me/5562984127618?text={{ urlencode('Olá! Gostaria de falar com um especialista da LF Resolve.') }}" target="_blank" rel="noopener" class="footer-wa-btn">
                            <i class="fab fa-whatsapp" style="font-size: 18px;"></i> (62) 98412-7618
                        </a>
                        <a href="https://wa.me/5562982889805?text={{ urlencode('Olá! Gostaria de falar com um especialista da LF Resolve.') }}" target="_blank" rel="noopener" class="footer-wa-btn">
                            <i class="fab fa-whatsapp" style="font-size: 18px;"></i> (62) 98288-9805
                        </a>
                        <button type="button" class="btn btn-outline-light" style="padding: 10px 16px; font-size: 11.5px; width: fit-content;" onclick="openOrderModal('Diagnóstico Financeiro Confidencial')">
                            <i class="fas fa-file-signature"></i> Solicitar Atendimento
                        </button>
                        <span style="font-size: 12px; color: var(--gray-muted);">
                            <i class="fas fa-shield-halved" style="color: var(--gold); margin-right: 5px;"></i> Atendimento 100% sigiloso (LGPD)
                        </span>
                    </div>
                </div>

                <!-- Col 4: Horário de Funcionamento -->
                <div>
                    <h4 class="footer-col-title">Horário de Funcionamento</h4>
                    <ul class="footer-hours">
                        <li><span>Status</span><strong>24h Online</strong></li>
                    </ul>
                    <p style="font-size: 12px; color: var(--gray-muted); margin-top: 10px;">
                        <i class="fas fa-globe" style="color: var(--gold); margin-right: 5px;"></i> Atendimento on-line para todo o Brasil.
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} Lopes Ferreira Consultoria Financeira • Todos os direitos reservados</span>
                <span>LF Resolve • Sigilo Garantido sob as normas da LGPD</span>
            </div>
        </div>
    </footer>

    <!-- FLOATING WHATSAPP CTA -->
    <a href="https://wa.me/5562982037925?text={{ urlencode('Olá! Gostaria de falar com um especialista da LF Resolve.') }}" target="_blank" rel="noopener" class="float-cta">
        <i class="fab fa-whatsapp" style="font-size: 18px;"></i> Falar no WhatsApp
    </a>

    <!-- INTERACTIVE CONSULTATION MODAL -->
    <div class="modal-backdrop" id="orderModal">
        <div class="modal-card">
            <button type="button" class="modal-close" onclick="closeOrderModal()">&times;</button>
            <span class="tech-label" style="margin-bottom: 10px;">Atendimento 100% Confidencial • LGPD</span>
            <h3 style="font-size: 23px; font-weight: 900; margin-bottom: 6px;">Solicite Seu Diagnóstico Financeiro</h3>
            <p style="font-size: 13px; color: var(--gray-muted); margin-bottom: 20px;">
                Preencha os dados abaixo para falar direto com um especialista da <strong>Lopes Ferreira Consultoria Financeira</strong> no WhatsApp.
            </p>

            <form id="orderForm" onsubmit="submitConsultation(event)">
                <div class="modal-field">
                    <label>Qual solução você procura?</label>
                    <select id="modalEdition">
                        <option value="Limpa Nome Pro 1 — Quero voltar a ter Crédito" selected>Limpa Nome Pro 1 — Regularizar CPF (Serasa/SPC)</option>
                        <option value="Aumento de Score">Aumento de Score</option>
                        <option value="Rating Bancário">Rating Bancário</option>
                        <option value="Diagnóstico — Consulta de Rating / On-line">Diagnóstico — Consulta de Rating / On-line</option>
                        <option value="MOVE — Estratégia de Movimentação Financeira">MOVE</option>
                        <option value="Veículos Financiados — Redução de Juros / Aquisição">Veículos Financiados — Redução de Juros / Aquisição</option>
                    </select>
                </div>
                <div class="modal-field">
                    <label>Seu Nome Completo</label>
                    <input type="text" id="modalName" required placeholder="Ex: Maria Oliveira">
                </div>
                <div class="modal-field">
                    <label>Seu WhatsApp com DDD</label>
                    <input type="tel" id="modalPhone" required placeholder="(62) 99999-9999">
                </div>
                <button type="submit" class="btn btn-gold" style="width: 100%; margin-top: 8px;">
                    <i class="fab fa-whatsapp"></i> Enviar e Falar no WhatsApp
                </button>
            </form>
            <div id="orderSuccess" style="display: none; text-align: center; padding: 18px 0;">
                <i class="fas fa-check-circle" style="font-size: 46px; color: var(--gold-bright); margin-bottom: 14px;"></i>
                <h4 style="font-size: 20px; margin-bottom: 8px;">Diagnóstico Iniciado!</h4>
                <p style="font-size: 14px; color: var(--gray-muted); margin-bottom: 18px;">
                    Se o WhatsApp não abriu automaticamente, clique abaixo para iniciar seu atendimento com a <strong>Lopes Ferreira Consultoria Financeira</strong>.
                </p>
                <a id="whatsappDirectLink" href="https://wa.me/5562982037925?text={{ urlencode('Olá! Gostaria de falar com um especialista da LF Resolve.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp-cta" style="margin-bottom: 10px;">
                    <i class="fab fa-whatsapp"></i> Abrir WhatsApp Agora
                </a>
                <br>
                <a href="https://wa.me/5562982037925?text={{ urlencode('Olá! Gostaria de falar com um especialista da LF Resolve.') }}" target="_blank" rel="noopener" class="btn btn-whatsapp-cta" style="margin-bottom: 10px;">
                    <i class="fab fa-whatsapp"></i> Abrir WhatsApp Oficial
                </a>
                <br>
                <button type="button" class="btn btn-outline-light" style="margin-top: 8px;" onclick="closeOrderModal()">Continuar no Site</button>
            </div>
        </div>
    </div>

    <script>
        window.LF_RESOLVE_ASSETS = {
            hero: "{{ asset('images/lf-resolve/hero-credito.png') }}",
            logo: "{{ asset('images/lf-resolve/logo-lf-resolve.png') }}",
            serasa: "{{ asset('images/lf-resolve/logo-serasa.png') }}",
            spc: "{{ asset('images/lf-resolve/logo-spc.jpg') }}",
            boavista: "{{ asset('images/lf-resolve/logo-boa-vista2.png') }}"
        };
    </script>
    <script src="{{ asset('js/lf-resolve.js') }}?v=11"></script>
@include('gerador-template.partials.universal-polish')
</body>

</html>
