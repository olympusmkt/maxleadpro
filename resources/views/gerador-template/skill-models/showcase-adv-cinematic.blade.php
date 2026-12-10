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
    <title>{{ $brand }} — Cinema Widescreen Noir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root { --bg: #050608; --surface: #0C0E13; --gold: #C8A46A; --ink: #F5F2EB; --muted: #8E93A0; --line: rgba(200,164,106,0.22); }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model { margin: 0; background: var(--bg); color: var(--ink); font-family: 'Inter', sans-serif; overflow-x: hidden; }
        /* Letterbox Bars */
        .cinema-bar-top, .cinema-bar-bot { position: fixed; left: 0; right: 0; height: 22px; background: #000; z-index: 60; pointer-events: none; }
        .cinema-bar-top { top: 0; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .cinema-bar-bot { bottom: 0; border-top: 1px solid rgba(255,255,255,0.06); }
        .cn-nav { position: fixed; top: 22px; left: 0; right: 0; z-index: 50; padding: 1.1rem 2.5rem; display: flex; justify-content: space-between; align-items: center; background: linear-gradient(to bottom, rgba(5,6,8,0.9), transparent); }
        .cn-brand { font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--ink); text-decoration: none; }
        .cn-scene-hud { font-size: 0.68rem; letter-spacing: 0.24em; text-transform: uppercase; color: var(--gold); border: 1px solid var(--line); padding: 0.35rem 0.85rem; border-radius: 999px; background: rgba(5,6,8,0.65); backdrop-filter: blur(8px); }
        .cn-cta { padding: 0.72rem 1.45rem; border: 1px solid var(--gold); color: var(--gold); text-decoration: none; font-size: 0.72rem; letter-spacing: 0.18em; text-transform: uppercase; transition: all .25s ease; }
        .cn-cta:hover { background: var(--gold); color: #050608; }

        /* Scroll-linked Widescreen Film Opening */
        .cn-reel-wrap { height: 190vh; position: relative; }
        .cn-reel-sticky { position: sticky; top: 0; height: 100vh; overflow: hidden; display: flex; align-items: center; justify-content: center; }
        .cn-reel-bg { position: absolute; inset: 0; background-size: cover; background-position: center; filter: brightness(0.38) contrast(1.12); transform: scale(1.12); transition: transform .1s linear, filter .1s linear; }
        .cn-reel-vignette { position: absolute; inset: 0; background: radial-gradient(circle at 50% 45%, transparent 20%, rgba(5,6,8,0.92) 85%); }
        .cn-reel-content { position: relative; z-index: 2; text-align: center; max-width: 920px; padding: 0 2rem; }
        .cn-reel-content h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(3rem, 7vw, 6.2rem); line-height: 0.96; font-weight: 400; margin: 1.2rem 0; letter-spacing: -0.01em; }
        .cn-reel-content h1 em { font-style: italic; color: var(--gold); }
        .cn-reel-content p { font-size: 1.05rem; color: rgba(245,242,235,0.74); max-width: 580px; margin: 0 auto 2rem; line-height: 1.7; font-weight: 300; }
        .cn-reel-progress { width: 220px; height: 2px; background: rgba(255,255,255,0.16); margin: 2rem auto 0; overflow: hidden; }
        .cn-reel-progress span { display: block; height: 100%; width: 18%; background: var(--gold); }

        /* Cinematic Dark Acts */
        .cn-act { padding: 7rem 2.5rem; max-width: 1220px; margin: 0 auto; border-top: 1px solid rgba(255,255,255,0.08); }
        .cn-act-num { font-size: 0.7rem; letter-spacing: 0.28em; text-transform: uppercase; color: var(--gold); margin-bottom: 1rem; display: block; }
        .cn-act h2 { font-family: 'Cormorant Garamond', serif; font-size: clamp(2.2rem, 4.5vw, 3.8rem); font-weight: 400; line-height: 1.06; margin: 0 0 2.5rem; max-width: 780px; }
        .cn-cinema-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1px; background: rgba(200,164,106,0.2); border: 1px solid rgba(200,164,106,0.2); }
        .cn-tile { background: var(--bg); padding: 3rem 2.5rem; transition: background .3s ease; }
        .cn-tile:hover { background: var(--surface); }
        .cn-tile small { font-size: 0.68rem; letter-spacing: 0.22em; color: var(--gold); text-transform: uppercase; }
        .cn-tile h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.85rem; font-weight: 500; margin: 0.7rem 0 0.9rem; }
        .cn-tile p { color: var(--muted); line-height: 1.75; margin: 0; font-size: 0.92rem; }

        .cn-split { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }
        .cn-frame { aspect-ratio: 16 / 10; overflow: hidden; border: 1px solid var(--line); position: relative; }
        .cn-frame img { width: 100%; height: 100%; object-fit: cover; filter: grayscale(25%) contrast(1.08); }
        .cn-timeline-item { padding: 1.6rem 0; border-bottom: 1px solid rgba(255,255,255,0.08); display: grid; grid-template-columns: 60px 1fr; gap: 1rem; }
        .cn-timeline-item strong { font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; color: var(--gold); font-weight: 500; }

        .cn-closing { text-align: center; padding: 8rem 2rem 9rem; background: radial-gradient(60% 60% at 50% 50%, rgba(200,164,106,0.14), transparent 70%); }
        @media (max-width: 900px) { .cn-cinema-grid, .cn-split { grid-template-columns: 1fr; } .cn-scene-hud { display: none; } }
    </style>
</head>
<body class="skill-model showcase-adv-cinematic">
    <div class="cinema-bar-top"></div>
    <div class="cinema-bar-bot"></div>

    <header class="cn-nav">
        <a href="#inicio" class="cn-brand">{{ $brand }}</a>
        <span class="cn-scene-hud" id="cnHud">CENA 01 / 04 · ABERTURA</span>
        <a href="{{ $waLink }}" class="cn-cta">Consulta Sigilosa</a>
    </header>

    <section id="inicio" class="cn-reel-wrap">
        <div class="cn-reel-sticky">
            <div class="cn-reel-bg" id="cnReelBg" style="background-image:url('{{ $heroImg }}');"></div>
            <div class="cn-reel-vignette"></div>
            <div class="cn-reel-content">
                <span class="cn-act-num">SKILL: SITE CINEMATOGRÁFICO · {{ $oab }}</span>
                <h1>Quando o seu patrimônio exige <em>precisão absoluta.</em></h1>
                <p>Advocacia empresarial, sucessória e contenciosa conduzida em silêncio, estratégia e rigor técnico.</p>
                <a href="{{ $waLink }}" class="cn-cta" style="background:var(--gold); color:#050608;">Iniciar Análise Confidencial</a>
                <div class="cn-reel-progress"><span id="cnReelBar"></span></div>
            </div>
        </div>
    </section>

    <section class="cn-act" data-scene="CENA 02 / 04 · ATUAÇÃO">
        <span class="cn-act-num">ATO I · FRENTES DE ATUAÇÃO</span>
        <h2>Quatro pilares jurídicos para decisões que não admitem margem de erro.</h2>
        <div class="cn-cinema-grid">
            <article class="cn-tile"><small>Frente 01</small><h3>Direito Empresarial</h3><p>Contratos estratégicos, governança societária e prevenção de litígios entre sócios.</p></article>
            <article class="cn-tile"><small>Frente 02</small><h3>Sucessão & Patrimônio</h3><p>Holdings, inventários e arquitetura sucessória com proteção familiar duradoura.</p></article>
            <article class="cn-tile"><small>Frente 03</small><h3>Imobiliário & Civil</h3><p>Auditoria documental, regularizações complexas e defesa patrimonial em juízo.</p></article>
            <article class="cn-tile"><small>Frente 04</small><h3>Pareceres Técnicos</h3><p>Segunda opinião jurídica e mitigação de exposição antes de assinaturas críticas.</p></article>
        </div>
    </section>

    <section class="cn-act" data-scene="CENA 03 / 04 · MÉTODO">
        <div class="cn-split">
            <div class="cn-frame">
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
            </div>
            <div>
                <span class="cn-act-num">ATO II · PROTOCOLO DE DEFESA</span>
                <h2>Cada etapa desenhada para dar clareza antes da ação.</h2>
                <div class="cn-timeline-item"><strong>01</strong><div><h3 style="margin:0 0 0.3rem; font-weight:500;">Escuta & Sigilo</h3><p style="margin:0; color:var(--muted); font-size:0.9rem;">Reunião direta com sócio para diagnóstico inicial da urgência.</p></div></div>
                <div class="cn-timeline-item"><strong>02</strong><div><h3 style="margin:0 0 0.3rem; font-weight:500;">Auditoria Documental</h3><p style="margin:0; color:var(--muted); font-size:0.9rem;">Mapeamento de provas, riscos e teses sem promessas irreais.</p></div></div>
                <div class="cn-timeline-item"><strong>03</strong><div><h3 style="margin:0 0 0.3rem; font-weight:500;">Execução & Relato</h3><p style="margin:0; color:var(--muted); font-size:0.9rem;">Condução técnica com comunicação contínua e transparente.</p></div></div>
            </div>
        </div>
    </section>

    <section class="cn-closing" data-scene="CENA 04 / 04 · CONTATO">
        <span class="cn-act-num">ATO FINAL · {{ $oab }}</span>
        <h2 style="font-family:'Cormorant Garamond',serif; font-size:clamp(2.4rem,5vw,4.4rem); font-weight:400; margin:0 auto 1.4rem; max-width:700px;">Converse diretamente com um sócio.</h2>
        <p style="color:var(--muted); margin:0 auto 2rem; max-width:520px;">{{ $address }} · {{ $phone }}<br><small style="opacity:0.75;">Atuação em conformidade com o Provimento 205/2021 da OAB.</small></p>
        <a href="{{ $waLink }}" class="cn-cta" style="background:var(--gold); color:#050608;">Agendar Reunião Sigilosa</a>
    </section>

    <script>
        (function () {
            const bg = document.getElementById('cnReelBg');
            const bar = document.getElementById('cnReelBar');
            const hud = document.getElementById('cnHud');
            const acts = document.querySelectorAll('[data-scene]');
            window.addEventListener('scroll', () => {
                const max = Math.max(window.innerHeight, 1);
                const p = Math.min(1, Math.max(0, window.scrollY / max));
                if (bg) {
                    bg.style.transform = `scale(${(1.12 - p * 0.1).toFixed(3)}) translateY(${(-p * 30).toFixed(1)}px)`;
                    bg.style.filter = `brightness(${(0.38 + p * 0.16).toFixed(2)}) contrast(1.12)`;
                }
                if (bar) bar.style.width = Math.round(18 + p * 82) + '%';
                let label = 'CENA 01 / 04 · ABERTURA';
                acts.forEach(a => { if (a.getBoundingClientRect().top < window.innerHeight * 0.55) label = a.dataset.scene; });
                if (hud) hud.textContent = label;
            }, { passive: true });
        })();
    </script>
</body>
</html>
