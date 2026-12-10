{{-- Skill model: MotionSites · Tech Violet | skill: motionsites-web-builder | base: phantom-x9 | style: tech --}}
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRONOS PHANTOM X9 PRO — Headset Gamer Wireless 7.1 Planar</title>
    <meta name="description"
        content="KRONOS PHANTOM X9 PRO: Drivers planares de grafeno 50mm, latência wireless de 0.8ms, áudio espacial 360° e 90h de bateria. Ouça cada passo antes do clutch.">

    <link rel="icon" type="image/png" href="{{ asset('images/insane-logo/insane-logo-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Outfit:wght@300;400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/phantom-x9.css') }}">
    @if(!empty($copy['PRIMARY_COLOR']) && strtoupper($copy['PRIMARY_COLOR']) !== '#7C3AED')
    <style>
        :root {
            --purple: {{ $copy['PRIMARY_COLOR'] }};
            --purple-bright: {{ $copy['PRIMARY_COLOR'] }};
            --purple-neon: {{ $copy['PRIMARY_COLOR'] }};
        }
    </style>
    @endif
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<style id="skill-model-skin">
/* ===== Skill model: MotionSites · Tech Violet · skill motionsites-web-builder · base phantom-x9 ===== */
:root{
    --skill-accent: #8B5CF6;
    --skill-accent-soft: #8B5CF61f;
    --skill-bg: #07060D;
    --skill-bg-alt: #0E0B18;
    --skill-ink: #F4F1FF;
    --skill-muted: #A9A2C4;
    --skill-line: rgba(139,92,246,0.20);
    --brand-primary: #8B5CF6 !important;
    --brand-secondary: #F4F1FF !important;
    --brand-contrast: #0A0806 !important;
    --ink-900: #F4F1FF !important;
    --ink-700: #A9A2C4 !important;
    --ink-500: #A9A2C4 !important;
    --surface-0: #07060D !important;
    --surface-50: #0E0B18 !important;
    --surface-100: #0E0B18 !important;
    --border: rgba(139,92,246,0.20) !important;
}
body.skill-model{background:#07060D !important;color:#F4F1FF !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .brand-wordmark{font-family:'Plus Jakarta Sans', 'Inter', sans-serif !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .logo-text,body.skill-model .brand-wordmark{color:#F4F1FF !important;}
body.skill-model .site-header,body.skill-model .header{background:rgba(7,6,13,0.92) !important;border-color:rgba(139,92,246,0.20) !important;}
body.skill-model .site-nav a,body.skill-model .nav a{color:#A9A2C4 !important;}
body.skill-model .site-nav a:hover,body.skill-model .nav a:hover{color:#8B5CF6 !important;}
body.skill-model .hero{background:#0E0B18 !important;}
body.skill-model .hero-sub,body.skill-model p,body.skill-model li{color:#A9A2C4 !important;}
body.skill-model .bg-soft,body.skill-model .sec-alt,body.skill-model .section{background:#0E0B18 !important;color:#F4F1FF !important;}
body.skill-model .bg-dark{background:#F4F1FF !important;color:#07060D !important;}
body.skill-model .btn-primary{background:#8B5CF6 !important;color:#0A0806 !important;border-color:#8B5CF6 !important;}
body.skill-model .btn-outline{border-color:#F4F1FF !important;color:#F4F1FF !important;}
body.skill-model .eyebrow{background:#8B5CF61f !important;color:#8B5CF6 !important;border-color:#8B5CF640 !important;}
body.skill-model .brand-badge{background:#8B5CF6 !important;color:#0A0806 !important;}
body.skill-model .cover-frame{border-color:rgba(139,92,246,0.20) !important;}
body.skill-model .trust-pill i,body.skill-model .stat-value,body.skill-model .card-title{color:#8B5CF6 !important;}body.skill-model .hero h1{text-transform:uppercase !important;letter-spacing:-.02em !important;}
body.skill-model .btn,body.skill-model .eyebrow,body.skill-model .cover-frame,body.skill-model .card{border-radius:2px !important;}
body.skill-model .section{padding-top:72px !important;padding-bottom:72px !important;}
</style>
</head>

<body class="skill-model skin-tech">
    <div id="progress-bar"></div>

    <!-- HEADER -->
    <header class="header" id="header">
        <div class="container">
            <div class="header-wrap">
                <a href="#top" class="logo">
                    <div class="logo-mark">K9</div>
                    <span class="logo-text">KRONOS <span>PHANTOM</span></span>
                </a>
                <nav class="nav">
                    <a href="#drivers-3d">Drivers 3D</a>
                    <a href="#engenharia">Engenharia</a>
                    <a href="#ecossistema">EQ Pro</a>
                    <a href="#edicoes">Edições</a>
                    <a href="#faq">FAQ</a>
                </nav>
                <button type="button" class="btn btn-primary header-cta" style="padding: 11px 22px; font-size: 12px;" onclick="openOrderModal('Phantom X9 PRO Wireless — R$ 897')">
                    <i class="fas fa-bolt"></i> Garantir o Meu
                </button>
            </div>
        </div>
    </header>

    <!-- HERO WITH 3D INTERACTIVE STAGE -->
    <section class="hero" id="top">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <span class="hero-tag"><i class="fas fa-crosshairs"></i> ESPORTS FLAGSHIP 2026 • WIRELESS 7.1 PLANAR</span>
                    <h1>Ouça o Inimigo Antes de Ele <span>Aparecer na Tela</span></h1>
                    <p class="hero-desc">
                        O <strong>KRONOS PHANTOM X9 PRO</strong> une drivers planares de grafeno 50mm, latência wireless de <strong>0.8ms</strong> e áudio posicional 360° para transformar cada passo em informação letal no clutch.
                    </p>

                    <div class="hero-price-pill">
                        <span class="hero-price-old">R$ 1.290</span>
                        <span class="hero-price-now">R$ 897</span>
                        <span class="hero-price-sub">12x R$ 74,75 s/ juros</span>
                    </div>

                    <div class="hero-btns">
                        <button type="button" class="btn btn-primary" onclick="openOrderModal('Phantom X9 PRO Wireless — R$ 897')">
                            <i class="fas fa-headset"></i> Garantir Meu Phantom X9
                        </button>
                        <a href="#drivers-3d" class="btn btn-outline">
                            <i class="fas fa-cubes"></i> Abrir Drivers em 3D
                        </a>
                    </div>

                    <div class="hero-trust">
                        <span><i class="fas fa-shipping-fast"></i> Frete Grátis Expresso</span>
                        <span><i class="fas fa-shield-alt"></i> Garantia de 2 Anos</span>
                        <span><i class="fas fa-gamepad"></i> PC • PS5 • Switch • Mobile</span>
                    </div>
                </div>

                <!-- 3D MULTI-ANGLE INTERACTIVE VIEWPORT -->
                <div class="stage-3d-wrap">
                    <div class="stage-3d-card" id="heroStageCard">
                        <div class="stage-3d-top">
                            <span class="stage-mode-badge" id="angleLabel">ÂNGULO 01 // VISTA 3/4 FRONTAL</span>
                            <button type="button" class="orbit-btn" id="autoOrbitBtn" onclick="toggleAutoOrbit()">
                                <i class="fas fa-sync-alt"></i> AUTO-3D
                            </button>
                        </div>

                        <div class="stage-3d-viewport" id="stageViewport">
                            <div class="stage-3d-object" id="stageObject">
                                <img id="heroProductImg"
                                     src="{{ asset('images/phantom-x9/angle-hero.jpg') }}"
                                     alt="KRONOS PHANTOM X9 PRO — Vista 3D"
                                     class="stage-3d-img">
                            </div>
                            <span class="stage-drag-hint"><i class="fas fa-arrows-alt-h"></i> Mova ou arraste para inclinar em 3D</span>
                        </div>

                        <div class="angle-controls">
                            <button type="button" class="angle-btn active" data-angle="hero" onclick="setHeroAngle('hero', this)">
                                <i class="fas fa-cube"></i> 3/4 Hero
                            </button>
                            <button type="button" class="angle-btn" data-angle="side" onclick="setHeroAngle('side', this)">
                                <i class="fas fa-headphones"></i> Perfil 90°
                            </button>
                            <button type="button" class="angle-btn" data-angle="rear" onclick="setHeroAngle('rear', this)">
                                <i class="fas fa-sliders-h"></i> Traseiro
                            </button>
                            <button type="button" class="angle-btn" data-angle="xray" onclick="setHeroAngle('xray', this)">
                                <i class="fas fa-microchip"></i> Raio-X
                            </button>
                        </div>
                    </div>

                    <div class="hero-badge">
                        <div class="badge-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="badge-text">
                            <h4>0.8ms Zero Delay</h4>
                            <p>Drivers Planares 50mm</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MARQUEE INFINITO -->
    <div class="marquee-container">
        <div class="marquee-content">
            <div class="marquee-item"><i class="fas fa-wave-square"></i> 50MM GRAPHENE DRIVERS</div>
            <div class="marquee-item"><i class="fas fa-bolt"></i> 0.8MS PHANTOM-LINK 2.4GHZ</div>
            <div class="marquee-item"><i class="fas fa-crosshairs"></i> 360° SPATIAL FOOTSTEP ENGINE</div>
            <div class="marquee-item"><i class="fas fa-battery-full"></i> 90H AUTONOMIA REAL</div>
            <div class="marquee-item"><i class="fas fa-microphone-alt"></i> CLEARCAST AI NOISE CANCEL</div>
            <div class="marquee-item"><i class="fas fa-feather-alt"></i> 248G CHASSI ULTRA-LEVE</div>
            <div class="marquee-item"><i class="fas fa-wave-square"></i> 50MM GRAPHENE DRIVERS</div>
            <div class="marquee-item"><i class="fas fa-bolt"></i> 0.8MS PHANTOM-LINK 2.4GHZ</div>
            <div class="marquee-item"><i class="fas fa-crosshairs"></i> 360° SPATIAL FOOTSTEP ENGINE</div>
            <div class="marquee-item"><i class="fas fa-battery-full"></i> 90H AUTONOMIA REAL</div>
            <div class="marquee-item"><i class="fas fa-microphone-alt"></i> CLEARCAST AI NOISE CANCEL</div>
            <div class="marquee-item"><i class="fas fa-feather-alt"></i> 248G CHASSI ULTRA-LEVE</div>
        </div>
    </div>

    <!-- STATS -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item reveal">
                    <h3>0.8ms</h3>
                    <p>Latência Wireless</p>
                </div>
                <div class="stat-item reveal">
                    <h3>50mm</h3>
                    <p>Drivers Grafeno</p>
                </div>
                <div class="stat-item reveal">
                    <h3>90h</h3>
                    <p>Bateria Contínua</p>
                </div>
                <div class="stat-item reveal">
                    <h3>248g</h3>
                    <p>Peso Competitivo</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SHOWSTOPPER: INTERACTIVE EXPLODED VIEW (INTERNAL DRIVERS EXPANSION) -->
    <section class="drivers-section" id="drivers-3d">
        <div class="container">
            <div class="section-header reveal">
                <span class="tech-label">Engenharia Acústica Interativa</span>
                <h2>Abertura & Expansão <span>Interna dos Drivers</span></h2>
                <p>Deslize o controle ou clique em <strong>Expandir Periférico</strong> para abrir o chassi acústico do PHANTOM X9 PRO e inspecionar cada camada interna em tempo real.</p>
            </div>

            <div class="exploded-console reveal">
                <div class="cyber-corner c-tl"></div>
                <div class="cyber-corner c-tr"></div>
                <div class="cyber-corner c-bl"></div>
                <div class="cyber-corner c-br"></div>

                <div class="exploded-toolbar">
                    <div>
                        <span class="tech-label" id="explodeStatus">SISTEMA EXPANDIDO // 100% RAIO-X ACÚSTICO</span>
                    </div>

                    <div class="slider-box">
                        <div class="slider-labels">
                            <span>0% Fechado</span>
                            <strong id="explodePercent">100% Expandido</strong>
                            <span>100% Drivers</span>
                        </div>
                        <input type="range" min="0" max="100" value="100" id="explodeSlider" class="explode-slider" oninput="updateExplosion(this.value)">
                    </div>

                    <button type="button" class="btn btn-outline-light" id="explodeToggleBtn" style="padding: 12px 24px; font-size: 12px;" onclick="toggleExplosion()">
                        <i class="fas fa-compress-arrows-alt"></i> Fechar Chassi
                    </button>
                </div>

                <!-- 3D EXPANSION VIEWPORT -->
                <div class="exploded-stage scanning" id="explodedStage">
                    <div class="exploded-layer-closed" id="closedLayer" style="opacity: 0; transform: scale(0.92);">
                        <img src="{{ asset('images/phantom-x9/angle-side.jpg') }}" alt="Chassi Fechado PHANTOM X9 PRO">
                    </div>

                    <div class="exploded-layer-open" id="openLayer" style="opacity: 1; transform: scale(1);">
                        <img src="{{ asset('images/phantom-x9/drivers-exploded.jpg') }}" alt="Vista Explodida Interna — Drivers de Áudio 50mm">
                    </div>

                    <div class="scan-beam"></div>

                    <!-- 6 HOTSPOTS ALIGNED TO THE 6 LAYERS -->
                    <div class="hotspots-overlay" id="hotspotsOverlay">
                        <button type="button" class="hotspot" style="left: 16%; top: 50%;" onclick="selectDriverLayer(0)" data-layer="0" title="Memory Foam Cool-Gel">01</button>
                        <button type="button" class="hotspot" style="left: 31%; top: 50%;" onclick="selectDriverLayer(1)" data-layer="1" title="Malha Acústica">02</button>
                        <button type="button" class="hotspot active" style="left: 42%; top: 48%;" onclick="selectDriverLayer(2)" data-layer="2" title="Driver Planar Grafeno 50mm">03</button>
                        <button type="button" class="hotspot" style="left: 52%; top: 49%;" onclick="selectDriverLayer(3)" data-layer="3" title="Imã de Neodímio N52">04</button>
                        <button type="button" class="hotspot" style="left: 65%; top: 50%;" onclick="selectDriverLayer(4)" data-layer="4" title="Câmara Acústica Dual-Chamber">05</button>
                        <button type="button" class="hotspot" style="left: 83%; top: 50%;" onclick="selectDriverLayer(5)" data-layer="5" title="Chassi Obsidiana + LED Violet">06</button>
                    </div>
                </div>

                <!-- 6 LAYER QUICK PILLS -->
                <div class="layer-selector-grid">
                    <button type="button" class="layer-pill" data-layer="0" onclick="selectDriverLayer(0)">
                        <small>CAMADA 01</small>
                        <strong>Memory Foam Cool-Gel</strong>
                    </button>
                    <button type="button" class="layer-pill" data-layer="1" onclick="selectDriverLayer(1)">
                        <small>CAMADA 02</small>
                        <strong>Malha Micro-Acústica</strong>
                    </button>
                    <button type="button" class="layer-pill active" data-layer="2" onclick="selectDriverLayer(2)">
                        <small>CAMADA 03</small>
                        <strong>Driver Grafeno 50mm</strong>
                    </button>
                    <button type="button" class="layer-pill" data-layer="3" onclick="selectDriverLayer(3)">
                        <small>CAMADA 04</small>
                        <strong>Imã Neodímio N52</strong>
                    </button>
                    <button type="button" class="layer-pill" data-layer="4" onclick="selectDriverLayer(4)">
                        <small>CAMADA 05</small>
                        <strong>Dual-Chamber Shell</strong>
                    </button>
                    <button type="button" class="layer-pill" data-layer="5" onclick="selectDriverLayer(5)">
                        <small>CAMADA 06</small>
                        <strong>Chassi + Halo Violet</strong>
                    </button>
                </div>

                <!-- LIVE TELEMETRY READOUT -->
                <div class="driver-readout">
                    <div>
                        <span class="tech-label" id="readoutCode">CAMADA 03 // NÚCLEO DE ÁUDIO</span>
                        <h3 class="readout-title" id="readoutTitle">Driver Planar de Grafeno 50mm</h3>
                        <p class="readout-desc" id="readoutDesc">
                            Diafragma composto de grafeno ultrarrígido que responde em microssegundos sem deformação. Separa com nitidez cirúrgica passos leves no piso, recargas de arma e direcionamento vertical em jogos competitivos.
                        </p>
                    </div>
                    <div class="readout-metrics">
                        <div class="metric-box">
                            <span id="metric1Label">Resposta de Frequência</span>
                            <strong id="metric1Val">10Hz – 45kHz</strong>
                        </div>
                        <div class="metric-box">
                            <span id="metric2Label">Distorção Harmônica</span>
                            <strong id="metric2Val">&lt; 0.08% THD</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6 FEATURES GRID (INSANE SERVICES GRID PATTERN) -->
    <section class="services" id="engenharia">
        <div class="container">
            <div class="section-header reveal">
                <span class="hero-tag">Hardware Nível Torneio</span>
                <h2>Construído Para <span>Vencer Cada Round</span></h2>
                <p>Sem recursos enfeite. Cada componente do PHANTOM X9 PRO existe para entregar vantagem competitiva mensurável.</p>
            </div>

            <div class="services-grid">
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-crosshairs"></i></div>
                    <h3>Radar Sonoro 360°</h3>
                    <p>Espacialização 7.1 calibrada para FPS tático. Identifique exatamente se o inimigo está no bombsite A, escada ou acima de você.</p>
                    <span class="service-tag">// Precisão Positional Pro</span>
                </div>

                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-wifi"></i></div>
                    <h3>Dual-Wireless 0.8ms</h3>
                    <p>Dongle USB-C 2.4GHz Phantom-Link sem compressão perceptível + Bluetooth 5.4 simultâneo para Discord ou música no celular.</p>
                    <span class="service-tag">// Zero Delay Competitivo</span>
                </div>

                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-microphone-lines"></i></div>
                    <h3>Mic ClearCast IA</h3>
                    <p>Microfone boom destacável com cancelamento neural que elimina barulho de teclado mecânico, ventilador e ruído ambiente.</p>
                    <span class="service-tag">// Voz Limpa de Broadcast</span>
                </div>

                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-bolt"></i></div>
                    <h3>90h + Carga Turbo</h3>
                    <p>Esqueça cabos durante a semana inteira. Apenas 15 minutos no USB-C garantem mais 12 horas seguidas de gameplay.</p>
                    <span class="service-tag">// Maratona Sem Pausas</span>
                </div>

                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-feather"></i></div>
                    <h3>248g + Cool-Gel</h3>
                    <p>Arco em alumínio escovado ultra-leve com almofadas Memory Foam infundidas com gel térmico — zero pressão após 8 horas de ranked.</p>
                    <span class="service-tag">// Conforto Zero Fadiga</span>
                </div>

                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-sliders"></i></div>
                    <h3>Kronos EQ Hub</h3>
                    <p>Salve até 4 perfis de equalização direto na memória interna do headset (CS2, Valorant, Warzone e Cinema) sem pesar o PC.</p>
                    <span class="service-tag">// Memória On-Board</span>
                </div>
            </div>
        </div>
    </section>

    <!-- BENTO GRID DARK + INTERACTIVE PRO-PLAYER EQ -->
    <section class="bento-section" id="ecossistema">
        <div class="container">
            <div class="section-header reveal">
                <span class="tech-label">Kronos Audio Hub</span>
                <h2 style="color: white;">Equalização <span>Feita Para Clutch</span></h2>
                <p style="color: var(--gray-muted);">Teste ao vivo abaixo como os perfis acústicos on-board moldam cada banda de frequência para seu estilo de jogo.</p>
            </div>

            <div class="bento-grid">
                <div class="bento-item bento-1 reveal">
                    <div>
                        <span class="tech-label">Interactive EQ Simulator</span>
                        <h3 style="font-size: 28px; margin: 12px 0 8px;">Perfis de <span style="color: var(--purple-light);">Pro Players</span></h3>
                        <p style="color: var(--gray-muted); font-size: 14px;" id="eqDesc">
                            Realce cirúrgico em 2kHz–8kHz para amplificar passos, pinos de granada e recargas sem estourar graves.
                        </p>

                        <div class="eq-tabs">
                            <button type="button" class="eq-tab active" onclick="setEqPreset('fps', this)">FPS / Passos</button>
                            <button type="button" class="eq-tab" onclick="setEqPreset('br', this)">Battle Royale</button>
                            <button type="button" class="eq-tab" onclick="setEqPreset('moba', this)">MOBA / Calls</button>
                            <button type="button" class="eq-tab" onclick="setEqPreset('cinema', this)">Imersão / Música</button>
                        </div>
                    </div>

                    <div class="eq-bars" id="eqBars">
                        <div class="eq-col"><div class="eq-bar" style="height: 36%;"></div><span>32Hz</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 44%;"></div><span>64Hz</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 58%;"></div><span>250Hz</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 76%;"></div><span>1kHz</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 92%;"></div><span>4kHz</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 86%;"></div><span>8kHz</span></div>
                        <div class="eq-col"><div class="eq-bar" style="height: 68%;"></div><span>16kHz</span></div>
                    </div>
                </div>

                <div class="bento-item bento-2 reveal">
                    <span class="tech-label">Dual Stream Audio</span>
                    <h3 style="font-size: 24px; margin: 12px 0 10px; color: var(--white);">PC + Celular <span style="color: var(--purple-light);">Ao Mesmo Tempo</span></h3>
                    <p style="color: var(--gray-muted); font-size: 14px; max-width: 520px;">
                        Ouça o som do jogo no PC ou PS5 em 2.4GHz sem atraso enquanto recebe ligações, áudios do WhatsApp ou playlist do Spotify via Bluetooth 5.4 simultaneamente.
                    </p>
                </div>

                <div class="bento-item reveal">
                    <i class="fas fa-bolt" style="font-size: 28px; color: var(--purple-light); margin-bottom: 14px;"></i>
                    <h4 style="font-size: 19px; margin-bottom: 8px;">15min = 12h</h4>
                    <p style="color: var(--gray-muted); font-size: 14px;">Carregamento rápido USB-C enquanto você vai buscar água entre as partidas.</p>
                </div>

                <div class="bento-item reveal">
                    <i class="fas fa-shield-halved" style="font-size: 28px; color: var(--purple-light); margin-bottom: 14px;"></i>
                    <h4 style="font-size: 19px; margin-bottom: 8px;">2 Anos Garantia</h4>
                    <p style="color: var(--gray-muted); font-size: 14px;">Troca expressa nacional no Brasil e suporte dedicado para gamers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING / EDITIONS (INSANE 3-COL STYLE) -->
    <section class="pricing-section" id="edicoes">
        <div class="container">
            <div class="section-header reveal">
                <span class="hero-tag">Lote de Lançamento • Estoque Limitado</span>
                <h2>Escolha Sua Edição <span>PHANTOM X9</span></h2>
                <p>Frete expresso grátis para todo o Brasil, 12x sem juros e 30 dias de teste em gameplay real.</p>
            </div>

            <div class="pricing-grid">
                <!-- Standard -->
                <div class="pricing-card reveal">
                    <span class="pricing-tier">Edição Wired Pro</span>
                    <h3 class="pricing-name">Phantom X9 Standard</h3>
                    <div class="pricing-price">R$ 597<span>/à vista</span></div>
                    <div class="pricing-installments">ou 12x de R$ 49,75 sem juros</div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> Drivers Planares de Grafeno 50mm</li>
                        <li><i class="fas fa-check-circle"></i> Cabo USB-C / P2 Trançado Zero-Drag</li>
                        <li><i class="fas fa-check-circle"></i> Microfone Destacável ClearCast IA</li>
                        <li><i class="fas fa-check-circle"></i> Almofadas Memory Foam Cool-Gel</li>
                        <li><i class="fas fa-check-circle"></i> Garantia Nacional de 2 Anos</li>
                    </ul>
                    <button type="button" class="btn btn-outline" style="width: 100%;" onclick="openOrderModal('Phantom X9 Standard — R$ 597')">
                        Escolher Standard
                    </button>
                </div>

                <!-- PRO Wireless (Featured) -->
                <div class="pricing-card featured reveal">
                    <div class="popular-ribbon">⚡ Mais Escolhido pelos Pro Players</div>
                    <span class="pricing-tier">Edição Flagship</span>
                    <h3 class="pricing-name">Phantom X9 PRO Wireless</h3>
                    <div class="pricing-price">R$ 897<span>/à vista</span></div>
                    <div class="pricing-installments">ou 12x de R$ 74,75 sem juros • <strong style="color: var(--purple-light);">5% OFF no PIX</strong></div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> Tudo da Edição Standard</li>
                        <li><i class="fas fa-check-circle"></i> <strong>Wireless 2.4GHz Phantom-Link (0.8ms)</strong></li>
                        <li><i class="fas fa-check-circle"></i> <strong>Bluetooth 5.4 Dual-Audio Simultâneo</strong></li>
                        <li><i class="fas fa-check-circle"></i> Bateria 90h + Carga Turbo 15min = 12h</li>
                        <li><i class="fas fa-check-circle"></i> Anel LED Violet Sync + Kronos EQ On-Board</li>
                        <li><i class="fas fa-check-circle"></i> Frete Grátis Expresso 24h</li>
                    </ul>
                    <button type="button" class="btn btn-primary" style="width: 100%;" onclick="openOrderModal('Phantom X9 PRO Wireless — R$ 897')">
                        Garantir PRO Wireless <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

                <!-- Kit Streamer -->
                <div class="pricing-card reveal">
                    <span class="pricing-tier">Bundle Completo</span>
                    <h3 class="pricing-name">X9 PRO + Kit Streamer</h3>
                    <div class="pricing-price">R$ 1.197<span>/à vista</span></div>
                    <div class="pricing-installments">ou 12x de R$ 99,75 sem juros</div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check-circle"></i> <strong>Phantom X9 PRO Wireless Completo</strong></li>
                        <li><i class="fas fa-check-circle"></i> Base Carregadora Magnética RGB Violet</li>
                        <li><i class="fas fa-check-circle"></i> Hard Case Rígido de Viagem / LAN</li>
                        <li><i class="fas fa-check-circle"></i> Par Extra de Almofadas Breathable Mesh</li>
                        <li><i class="fas fa-check-circle"></i> Suporte VIP Prioritário + Garantia 2 Anos</li>
                    </ul>
                    <button type="button" class="btn btn-black" style="width: 100%;" onclick="openOrderModal('X9 PRO + Kit Streamer — R$ 1.197')">
                        Garantir Kit Streamer
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- LIFESTYLE & CLUTCH SECTION -->
    <section class="clutch-section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-img reveal">
                    <img src="{{ asset('images/phantom-x9/setup-gamer.jpg') }}" alt="Setup Gamer Minimalista com KRONOS PHANTOM X9 PRO">
                </div>
                <div class="reveal">
                    <span class="hero-tag">Design Minimalista Obsidiana & Branco</span>
                    <h2 style="font-size: clamp(30px, 3.6vw, 42px); font-weight: 900; margin-bottom: 18px;">
                        Estética Clean no Setup. <span style="color: var(--purple);">Brutalidade no Áudio.</span>
                    </h2>
                    <p style="color: var(--gray); font-size: 16px; margin-bottom: 28px;">
                        Sem plástico barato nem RGB exagerado. O PHANTOM X9 PRO eleva o visual do seu setup com acabamento fosco premium, detalhes em branco ártico e iluminação violeta cirúrgica.
                    </p>

                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">
                            <h4>Isolamento Passivo -32dB</h4>
                            <p>Bloqueie ruídos externos e mantenha foco absoluto na call do seu time em partidas decisivas.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">
                            <h4>Controles Táteis no Earcup</h4>
                            <p>Roda de volume em alumínio recartilhado e botão mute com LED violeta instantâneo ao alcance do polegar.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-dot"></div>
                        <div class="feature-text">
                            <h4>Multiplataforma Plug & Play</h4>
                            <p>Troque do PC para o PS5, Nintendo Switch ou smartphone em 1 clique sem parear novamente.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header reveal">
                <span class="tech-label">Feedback da Comunidade</span>
                <h2 style="color: white;">Aprovado Por Quem <span>Joga em Alto Nível</span></h2>
            </div>

            <div class="testimonials-grid">
                <div class="testi-card reveal">
                    <div>
                        <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testi-quote">"No CS2 a diferença nos passos de longa distância é absurda. Troquei um headset de R$ 1.800 pelo Phantom X9 PRO e o áudio posicional dele é muito mais limpo."</p>
                    </div>
                    <div class="testi-author">
                        <strong>Lucas "Vexx" Andrade</strong>
                        <span>GC LVL 20 • FPS COMPETITIVO</span>
                    </div>
                </div>

                <div class="testi-card reveal">
                    <div>
                        <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testi-quote">"Faço live de 7 horas todo dia e simplesmente esqueço que estou de headset. O microfone corta 100% do meu teclado mecânico e o acabamento branco/roxo ficou surreal na câmera."</p>
                    </div>
                    <div class="testi-author">
                        <strong>Camila "Kira" Monteiro</strong>
                        <span>STREAMER TWITCH • 180K FOLLOWERS</span>
                    </div>
                </div>

                <div class="testi-card reveal">
                    <div>
                        <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testi-quote">"Uso no PS5 via dongle 2.4GHz e ao mesmo tempo no Discord pelo celular no Bluetooth. A bateria durou quase duas semanas inteiras jogando toda noite."</p>
                    </div>
                    <div class="testi-author">
                        <strong>Rafael Mendes</strong>
                        <span>VALORANT IMMORTAL • PS5 & PC</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq-section" id="faq">
        <div class="container">
            <div class="section-header reveal">
                <span class="hero-tag">Tire Suas Dúvidas</span>
                <h2>Perguntas <span>Frequentes</span></h2>
            </div>

            <div class="faq-container reveal">
                <div class="faq-item active">
                    <div class="faq-question">
                        O KRONOS PHANTOM X9 PRO funciona no PS5, PC e celular?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sim! Ele acompanha dongle USB-C 2.4GHz (com adaptador USB-A incluso) compatível com PC, Mac, PS5, PS4 e Nintendo Switch, além de Bluetooth 5.4 para smartphones e tablets — podendo usar os dois ao mesmo tempo.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Realmente não tem atraso (delay) no modo sem fio?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Zero atraso perceptível. O protocolo proprietário Phantom-Link 2.4GHz opera em 0.8ms (menos de 1 milissegundo), entrega áudio sem perda e foi validado para FPS competitivo de alto nível.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Posso testar o headset e devolver se não curtir?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Com certeza. Você tem 30 dias de garantia de satisfação para testar em suas partidas reais + 2 anos de garantia nacional contra qualquer defeito de fabricação.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        O microfone pode ser removido para usar fora de casa?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sim! O boom mic ClearCast é 100% destacável com encaixe magnético de precisão. Ao remover, o headset ativa automaticamente um microfone embutido discreto para ligações via Bluetooth.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="cta">
        <div class="container">
            <div class="cta-box reveal">
                <span class="tech-label" style="justify-content: center;">Lote 01 • Desconto de Lançamento Ativo</span>
                <h2>Pronto Para Ouvir Cada Detalhe do Jogo?</h2>
                <p>Garanta hoje seu KRONOS PHANTOM X9 PRO com frete expresso grátis, 30 dias de teste e 2 anos de garantia nacional.</p>
                <button type="button" class="btn btn-primary" style="padding: 18px 44px; font-size: 15px;" onclick="openOrderModal('Phantom X9 PRO Wireless — R$ 897')">
                    <i class="fas fa-bolt"></i> GARANTIR MEU PHANTOM X9 PRO
                </button>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <a href="#top" class="logo" style="color: white;">
                    <div class="logo-mark">K9</div>
                    <span class="logo-text" style="color: white;">KRONOS <span>PHANTOM</span></span>
                </a>
                <div class="footer-links">
                    <a href="#drivers-3d">Drivers 3D</a>
                    <a href="#engenharia">Engenharia</a>
                    <a href="#ecossistema">EQ Pro</a>
                    <a href="#edicoes">Edições</a>
                    <a href="#faq">FAQ</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} KRONOS AUDIO • Modelo Conceito PHANTOM X9 PRO.</span>
                <span>Template Showcase by <strong style="color: var(--purple-light);">Insane Marketing</strong></span>
            </div>
        </div>
    </footer>

    <!-- FLOATING CTA -->
    <button type="button" class="float-cta" onclick="openOrderModal('Phantom X9 PRO Wireless — R$ 897')">
        <i class="fas fa-shopping-bag"></i> Comprar Agora • R$ 897
    </button>

    <!-- ORDER MODAL -->
    <div class="modal-backdrop" id="orderModal">
        <div class="modal-card">
            <button type="button" class="modal-close" onclick="closeOrderModal()">&times;</button>
            <span class="tech-label" style="margin-bottom: 10px;">Checkout Express // Lote 01</span>
            <h3 style="font-size: 24px; font-weight: 900; margin-bottom: 6px;">Reserve Seu PHANTOM X9</h3>
            <p style="font-size: 13px; color: var(--gray-muted); margin-bottom: 22px;">
                Frete expresso grátis + 5% de desconto no PIX ou 12x sem juros no cartão.
            </p>

            <form id="orderForm" onsubmit="submitDemoOrder(event)">
                <div class="modal-field">
                    <label>Edição Escolhida</label>
                    <select id="modalEdition">
                        <option value="Phantom X9 Standard — R$ 597">Phantom X9 Standard — R$ 597</option>
                        <option value="Phantom X9 PRO Wireless — R$ 897" selected>Phantom X9 PRO Wireless — R$ 897 (Mais Escolhido)</option>
                        <option value="X9 PRO + Kit Streamer — R$ 1.197">X9 PRO + Kit Streamer — R$ 1.197</option>
                    </select>
                </div>
                <div class="modal-field">
                    <label>Seu Nome / Nick</label>
                    <input type="text" id="modalName" required placeholder="Ex: Gabriel Silva">
                </div>
                <div class="modal-field">
                    <label>WhatsApp com DDD</label>
                    <input type="tel" id="modalPhone" required placeholder="(11) 99999-9999">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px;">
                    <i class="fas fa-lock"></i> Finalizar Reserva Segura
                </button>
            </form>
            <div id="orderSuccess" style="display: none; text-align: center; padding: 18px 0;">
                <i class="fas fa-check-circle" style="font-size: 46px; color: var(--purple-light); margin-bottom: 14px;"></i>
                <h4 style="font-size: 20px; margin-bottom: 8px;">Reserva Confirmada!</h4>
                <p style="font-size: 14px; color: var(--gray-muted); margin-bottom: 18px;">
                    Seu <strong>KRONOS PHANTOM X9</strong> foi pré-reservado. Esta é uma demonstração interativa de alta conversão criada sobre o template da <strong>Insane Marketing</strong>.
                </p>
                <button type="button" class="btn btn-outline-light" onclick="closeOrderModal()">Continuar Explorando</button>
            </div>
        </div>
    </div>

    <script>
        window.PHANTOM_X9_ASSETS = {
            hero: "{{ asset('images/phantom-x9/angle-hero.jpg') }}",
            side: "{{ asset('images/phantom-x9/angle-side.jpg') }}",
            rear: "{{ asset('images/phantom-x9/angle-rear.jpg') }}",
            xray: "{{ asset('images/phantom-x9/drivers-exploded.jpg') }}"
        };
    </script>
    <script src="{{ asset('js/phantom-x9.js') }}"></script>
</body>

</html>
