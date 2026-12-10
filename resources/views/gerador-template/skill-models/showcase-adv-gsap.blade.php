@php
    $c = is_array($copyData ?? null) ? $copyData : (is_array($copy ?? null) ? $copy : []);
    $brand = $c['NOME_EMPRESA'] ?? 'Mendes & Valente Advogados';
    $oab = $c['REGISTRO_PROFISSIONAL'] ?? ($c['REGISTRO_CONSELHO'] ?? 'OAB/SP 412.890');
    $phone = $c['TELEFONE'] ?? '(11) 99812-4010';
    $address = $c['ENDERECO'] ?? 'Av. Brigadeiro Faria Lima, 2100 · São Paulo/SP';
    $waDigits = preg_replace('/\D+/', '', $phone);
    $waLink = $c['WHATSAPP_LINK'] ?? 'https://wa.me/55'.($waDigits ?: '11998124010').'?text='.urlencode('Olá, gostaria de falar com '.$brand);
    $heroImg = $c['HERO_IMAGE'] ?? '/images/sectors/advocacia/hero.jpg';
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — GSAP ScrollTrigger Coreografado</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root { --bg: #0B0D0C; --surface: #141816; --lime: #D9F99D; --gold: #D4B475; --ink: #F4F5F0; --muted: #9BA39D; --line: rgba(255,255,255,0.12); }
        * { box-sizing: border-box; }
        body.skill-model { margin: 0; background: var(--bg); color: var(--ink); font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .gs-nav { position: fixed; top: 0; left: 0; right: 0; z-index: 50; padding: 1.05rem 2.2rem; display: flex; justify-content: space-between; align-items: center; background: rgba(11,13,12,0.78); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); }
        .gs-brand { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.05rem; letter-spacing: 0.02em; color: #fff; text-decoration: none; }
        .gs-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.78rem 1.5rem; border-radius: 999px; background: var(--gold); color: #0B0D0C; font-weight: 700; font-size: 0.82rem; text-decoration: none; }

        /* Kinetic Split-Line Hero */
        .gs-hero { min-height: 100vh; display: flex; align-items: center; padding: 7rem 2.2rem 4rem; position: relative; }
        .gs-hero-in { max-width: 1180px; margin: 0 auto; width: 100%; }
        .gs-badge { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold); border: 1px solid rgba(212,180,117,0.35); padding: 0.42rem 0.95rem; border-radius: 999px; margin-bottom: 1.5rem; }
        .gs-line-mask { overflow: hidden; }
        .gs-hero h1 { font-family: 'Syne', sans-serif; font-size: clamp(2.8rem, 6.8vw, 6.2rem); line-height: 0.95; letter-spacing: -0.03em; margin: 0; font-weight: 800; }
        .gs-hero-sub-row { display: grid; grid-template-columns: 1fr auto; gap: 2rem; align-items: end; margin-top: 2.5rem; padding-top: 2rem; border-top: 1px solid var(--line); }
        .gs-hero p { color: var(--muted); font-size: 1.05rem; max-width: 560px; line-height: 1.65; margin: 0; }

        /* GSAP Pinned Horizontal Scroll Gallery */
        .gs-h-section { overflow: hidden; background: #101311; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .gs-h-head { padding: 3.5rem 2.2rem 1.5rem; max-width: 1180px; margin: 0 auto; display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
        .gs-h-head h2 { font-family: 'Syne', sans-serif; font-size: clamp(1.9rem, 3.6vw, 3rem); margin: 0.4rem 0 0; }
        .gs-h-track { display: flex; gap: 1.5rem; padding: 1.5rem 2.2rem 4rem; width: max-content; }
        .gs-h-card { width: min(440px, 84vw); min-height: 360px; background: var(--surface); border: 1px solid var(--line); border-radius: 24px; padding: 2.2rem; display: flex; flex-direction: column; justify-content: space-between; flex-shrink: 0; }
        .gs-h-card small { font-size: 0.72rem; letter-spacing: 0.18em; color: var(--gold); font-weight: 700; text-transform: uppercase; }
        .gs-h-card h3 { font-family: 'Syne', sans-serif; font-size: 1.75rem; margin: 0.8rem 0; line-height: 1.1; }
        .gs-h-card p { color: var(--muted); font-size: 0.94rem; line-height: 1.68; margin: 0; }

        /* SVG Scroll-Drawn Process */
        .gs-process { max-width: 1100px; margin: 0 auto; padding: 6rem 2.2rem; }
        .gs-proc-grid { display: grid; grid-template-columns: 80px 1fr; gap: 2rem; margin-top: 3rem; position: relative; }
        .gs-svg-rail { position: relative; display: flex; justify-content: center; }
        .gs-proc-items { display: flex; flex-direction: column; gap: 2.5rem; }
        .gs-proc-card { background: var(--surface); border: 1px solid var(--line); border-radius: 20px; padding: 2rem; }
        .gs-proc-card h3 { font-family: 'Syne', sans-serif; font-size: 1.45rem; margin: 0 0 0.5rem; }
        .gs-proc-card p { margin: 0; color: var(--muted); line-height: 1.65; }

        .gs-closing { padding: 6rem 2.2rem; text-align: center; border-top: 1px solid var(--line); background: radial-gradient(60% 70% at 50% 100%, rgba(212,180,117,0.16), transparent 70%); }
        @media (max-width: 820px) {
            .gs-hero-sub-row { grid-template-columns: 1fr; }
            .gs-h-track { flex-direction: column; width: auto; }
            .gs-h-card { width: 100%; min-height: auto; }
            .gs-proc-grid { grid-template-columns: 1fr; }
            .gs-svg-rail { display: none; }
        }
    </style>
</head>
<body class="skill-model showcase-adv-gsap">
    <header class="gs-nav">
        <a href="#inicio" class="gs-brand">{{ $brand }}</a>
        <span style="font-size:0.72rem; letter-spacing:0.14em; color:var(--gold);">{{ $oab }}</span>
        <a href="{{ $waLink }}" class="gs-btn">Agendar Consulta</a>
    </header>

    <section id="inicio" class="gs-hero">
        <div class="gs-hero-in">
            <div class="gs-badge gs-anim-hero">SKILL: GSAP 3 + SCROLLTRIGGER · COREOGRAFIA DE SCROLL</div>
            <h1>
                <div class="gs-line-mask"><div class="gs-line">ESTRATÉGIA</div></div>
                <div class="gs-line-mask"><div class="gs-line" style="color:var(--gold);">JURÍDICA EM</div></div>
                <div class="gs-line-mask"><div class="gs-line">MOVIMENTO.</div></div>
            </h1>
            <div class="gs-hero-sub-row gs-anim-hero">
                <p>Role para ativar a trilha horizontal pinada com GSAP ScrollTrigger e a linha de processo sincronizada ao scroll. Advocacia empresarial e patrimonial sob o Provimento 205/2021.</p>
                <a href="{{ $waLink }}" class="gs-btn" style="padding:1rem 1.8rem;">Falar com Especialista →</a>
            </div>
        </div>
    </section>

    <section class="gs-h-section" id="gsHorizontalWrap">
        <div class="gs-h-head">
            <div>
                <span style="font-size:0.72rem; letter-spacing:0.18em; color:var(--gold); font-weight:700;">GSAP SCROLLTRIGGER · TRILHA HORIZONTAL PINADA</span>
                <h2>Áreas de Atuação</h2>
            </div>
            <span style="font-size:0.8rem; color:var(--muted);">Role verticalmente para deslizar os cards →</span>
        </div>
        <div class="gs-h-track" id="gsHorizontalTrack">
            <article class="gs-h-card">
                <div><small>01 · Empresarial</small><h3>Contratos & Societário</h3><p>Acordos de sócios, governança corporativa e blindagem contratual para decisões de alto impacto.</p></div>
                <a href="{{ $waLink }}" style="color:var(--gold); text-decoration:none; font-weight:700; font-size:0.84rem;">Consultar frente →</a>
            </article>
            <article class="gs-h-card">
                <div><small>02 · Patrimônio</small><h3>Holdings & Sucessão</h3><p>Planejamento sucessório, inventários e proteção familiar conduzidos com técnica e discrição.</p></div>
                <a href="{{ $waLink }}" style="color:var(--gold); text-decoration:none; font-weight:700; font-size:0.84rem;">Consultar frente →</a>
            </article>
            <article class="gs-h-card">
                <div><small>03 · Imobiliário</small><h3>Due Diligence & Civil</h3><p>Auditoria documental, regularizações complexas e defesa patrimonial em juízo ou fora dele.</p></div>
                <a href="{{ $waLink }}" style="color:var(--gold); text-decoration:none; font-weight:700; font-size:0.84rem;">Consultar frente →</a>
            </article>
            <article class="gs-h-card">
                <div><small>04 · Preventivo</small><h3>Pareceres Técnicos</h3><p>Análise clara de cenários, prazos e riscos reais antes de assinar contratos ou iniciar litígios.</p></div>
                <a href="{{ $waLink }}" style="color:var(--gold); text-decoration:none; font-weight:700; font-size:0.84rem;">Consultar frente →</a>
            </article>
        </div>
    </section>

    <section class="gs-process">
        <span style="font-size:0.72rem; letter-spacing:0.18em; color:var(--gold); font-weight:700;">GSAP SVG SCRUB + STAGGER REVEAL</span>
        <h2 style="font-family:'Syne',sans-serif; font-size:clamp(1.9rem,3.6vw,3rem); margin:0.4rem 0 0;">Como funciona o atendimento</h2>
        <div class="gs-proc-grid">
            <div class="gs-svg-rail">
                <svg width="4" height="100%" viewBox="0 0 4 420" preserveAspectRatio="none" style="height:100%;">
                    <line x1="2" y1="0" x2="2" y2="420" stroke="rgba(255,255,255,0.14)" stroke-width="4" />
                    <line id="gsSvgLine" x1="2" y1="0" x2="2" y2="420" stroke="#D4B475" stroke-width="4" stroke-dasharray="420" stroke-dashoffset="420" />
                </svg>
            </div>
            <div class="gs-proc-items">
                <div class="gs-proc-card gs-reveal"><h3>01 · Relato e triagem sigilosa</h3><p>Você compartilha o cenário com sigilo profissional garantido e identificamos a frente jurídica imediata.</p></div>
                <div class="gs-proc-card gs-reveal"><h3>02 · Análise documental e estratégia</h3><p>Revisamos contratos, provas e jurisprudência para apresentar alternativas reais sem promessas irreais.</p></div>
                <div class="gs-proc-card gs-reveal"><h3>03 · Execução e acompanhamento</h3><p>Atuação próxima com comunicação objetiva em cada etapa, presencial em São Paulo ou 100% online.</p></div>
            </div>
        </div>
    </section>

    <section class="gs-closing">
        <span style="font-size:0.72rem; letter-spacing:0.18em; color:var(--gold); font-weight:700;">{{ $oab }} · PROVIMENTO 205/2021</span>
        <h2 style="font-family:'Syne',sans-serif; font-size:clamp(2.2rem,4.6vw,3.8rem); margin:0.7rem auto 1rem; max-width:720px;">Agende uma análise técnica do seu caso.</h2>
        <p style="color:var(--muted); margin:0 auto 2rem;">{{ $address }} · {{ $phone }}</p>
        <a href="{{ $waLink }}" class="gs-btn" style="padding:1rem 2rem;">Falar no WhatsApp</a>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script>
        (function () {
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced || typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
            gsap.registerPlugin(ScrollTrigger);

            // 1. Kinetic Hero Timeline
            gsap.from('.gs-line', { yPercent: 110, duration: 0.9, stagger: 0.12, ease: 'power4.out' });
            gsap.from('.gs-anim-hero', { opacity: 0, y: 24, duration: 0.8, stagger: 0.14, delay: 0.2, ease: 'power3.out' });

            // 2. Desktop Pinned Horizontal Scroll Gallery
            const wrap = document.getElementById('gsHorizontalWrap');
            const track = document.getElementById('gsHorizontalTrack');
            if (wrap && track && window.innerWidth > 820) {
                const getDistance = () => Math.max(0, track.scrollWidth - window.innerWidth + 48);
                gsap.to(track, {
                    x: () => -getDistance(),
                    ease: 'none',
                    scrollTrigger: {
                        trigger: wrap,
                        pin: true,
                        scrub: 0.8,
                        end: () => '+=' + (getDistance() + 260),
                        invalidateOnRefresh: true
                    }
                });
            }

            // 3. SVG Line Draw on Scroll
            const svgLine = document.getElementById('gsSvgLine');
            if (svgLine) {
                gsap.to(svgLine, {
                    strokeDashoffset: 0,
                    ease: 'none',
                    scrollTrigger: { trigger: '.gs-process', start: 'top 65%', end: 'bottom 70%', scrub: true }
                });
            }

            // 4. Staggered Process Reveals
            gsap.from('.gs-reveal', {
                opacity: 0, y: 36, duration: 0.7, stagger: 0.18, ease: 'power2.out',
                scrollTrigger: { trigger: '.gs-proc-items', start: 'top 78%' }
            });
        })();
    </script>
</body>
</html>
