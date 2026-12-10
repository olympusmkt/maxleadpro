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
    <title>{{ $brand }} — Mouse-Scrub Interativo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        * { box-sizing: border-box; }
        body.skill-model { margin: 0; font-family: 'Inter', sans-serif; background: #0A080C; color: #fff; overflow-x: hidden; }
        /* Fixed Mouse-Scrub Backdrop */
        .ms-backdrop { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
        .ms-bg-img { position: absolute; inset: -6%; background-size: cover; background-position: center; filter: brightness(0.42) contrast(1.1); transition: transform .12s ease-out; }
        .ms-beam { position: absolute; inset: 0; background: radial-gradient(520px 520px at var(--mx, 50%) var(--my, 45%), rgba(224, 90, 90, 0.28), transparent 65%); }
        .ms-layer { position: relative; z-index: 2; }
        .ms-hero { min-height: 100vh; display: flex; flex-direction: column; justify-content: space-between; padding: 1.8rem 2.5rem 2.8rem; }
        .ms-top { display: flex; justify-content: space-between; align-items: center; }
        .ms-brand { font-family: 'Fraunces', serif; font-size: 1.35rem; color: #fff; text-decoration: none; }
        .ms-cta { padding: 0.78rem 1.5rem; border-radius: 999px; background: #E05A5A; color: #fff; text-decoration: none; font-weight: 700; font-size: 0.82rem; }
        .ms-hero-mid { max-width: 820px; padding: 3rem 0; }
        .ms-hero-mid h1 { font-family: 'Fraunces', serif; font-size: clamp(2.8rem, 6.2vw, 5.4rem); line-height: 0.98; margin: 1rem 0; font-weight: 600; }
        .ms-hero-mid h1 em { font-style: italic; color: #F5B5B5; }
        .ms-hero-mid p { font-size: 1.08rem; color: rgba(255,255,255,0.8); max-width: 560px; line-height: 1.65; }
        .ms-scrub-bar { display: flex; align-items: center; gap: 1rem; background: rgba(10,8,12,0.68); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.16); border-radius: 999px; padding: 0.7rem 1.2rem; }
        .ms-scrub-bar span { font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; font-weight: 700; white-space: nowrap; }
        .ms-track { flex: 1; height: 5px; background: rgba(255,255,255,0.16); border-radius: 999px; overflow: hidden; }
        .ms-fill { height: 100%; width: 42%; background: linear-gradient(90deg, #E05A5A, #F5B5B5); }

        /* 5 Starkly Contrasting Opaque Narrative Beats */
        .beat { position: relative; z-index: 4; padding: 6rem 2.5rem; }
        .beat-in { max-width: 1120px; margin: 0 auto; }
        .beat-tag { font-size: 0.7rem; font-weight: 800; letter-spacing: 0.2em; text-transform: uppercase; display: inline-block; margin-bottom: 1rem; }
        .beat h2 { font-family: 'Fraunces', serif; font-size: clamp(2.1rem, 4vw, 3.3rem); line-height: 1.08; margin: 0 0 1.4rem; }

        /* Beat 1: Deep Navy Tension */
        .beat-1 { background: #0E1B2E; color: #F8FAFC; }
        .beat-1 .beat-tag { color: #7DD3FC; }
        .beat-1-cols { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 3rem; align-items: center; }
        .beat-stat-box { border: 1px solid rgba(255,255,255,0.14); padding: 2rem; border-radius: 20px; background: rgba(255,255,255,0.03); }

        /* Beat 2: Warm Cream Clarity */
        .beat-2 { background: #F5EFE6; color: #1A1614; }
        .beat-2 .beat-tag { color: #9F2B2B; }
        .beat-2-list { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-top: 2rem; }
        .beat-2-card { background: #FFFFFF; padding: 2rem; border-radius: 18px; border: 1px solid rgba(26,22,20,0.1); }
        .beat-2-card h3 { font-family: 'Fraunces', serif; margin: 0 0 0.6rem; font-size: 1.35rem; }
        .beat-2-card p { margin: 0; color: #57534E; line-height: 1.65; font-size: 0.92rem; }

        /* Beat 3: Forest Slate Method */
        .beat-3 { background: #132520; color: #ECFDF5; }
        .beat-3 .beat-tag { color: #6EE7B7; }
        .beat-3-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-top: 2.2rem; }
        .beat-3-step { border-top: 2px solid #6EE7B7; padding-top: 1.2rem; }

        /* Beat 4: Crimson Noir Action */
        .beat-4 { background: #1C0D12; color: #FFF1F2; text-align: center; padding: 7rem 2rem; }
        .beat-4 .beat-tag { color: #FDA4AF; }
        @media (max-width: 860px) { .beat-1-cols, .beat-2-list, .beat-3-steps { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="skill-model showcase-adv-scrub">
    <div class="ms-backdrop">
        <div class="ms-bg-img" id="msBgImg" style="background-image:url('{{ $heroImg }}');"></div>
        <div class="ms-beam" id="msBeam"></div>
    </div>

    <div class="ms-layer">
        <section class="ms-hero">
            <div class="ms-top">
                <a href="#" class="ms-brand">{{ $brand }}</a>
                <span style="font-size:0.72rem; letter-spacing:0.16em; opacity:0.75;">{{ $oab }}</span>
                <a href="{{ $waLink }}" class="ms-cta">Falar Agora</a>
            </div>

            <div class="ms-hero-mid">
                <span class="beat-tag" style="color:#F5B5B5;">SKILL: MOUSE-SCRUB INTERATIVO · MOVA O CURSOR</span>
                <h1>A cena muda conforme você <em>decide agir.</em></h1>
                <p>Mova o cursor na horizontal para explorar a profundidade do palco. Abaixo, uma narrativa em 4 atos de alto contraste para decisões jurídicas críticas.</p>
                <a href="{{ $waLink }}" class="ms-cta" style="display:inline-block; margin-top:0.8rem;">Agendar Triagem Confidencial</a>
            </div>

            <div class="ms-scrub-bar">
                <span>CURSOR SCRUB</span>
                <div class="ms-track"><div class="ms-fill" id="msFill"></div></div>
                <span id="msTime">00:03.4 / 00:08.0</span>
            </div>
        </section>

        <section class="beat beat-1">
            <div class="beat-in beat-1-cols">
                <div>
                    <span class="beat-tag">BEAT 01 · O RISCO SILENCIOSO</span>
                    <h2>Contratos mal revisados custam caro quando o conflito estoura.</h2>
                    <p style="color:#CBD5E1; line-height:1.75; font-size:1rem;">Empresas e famílias frequentemente descobrem vulnerabilidades jurídicas tarde demais. Nossa atuação preventiva e contenciosa antecipa cenários antes que virem prejuízo patrimonial.</p>
                </div>
                <div class="beat-stat-box">
                    <div style="font-size:0.72rem; letter-spacing:0.16em; color:#7DD3FC; text-transform:uppercase; margin-bottom:0.6rem;">Atuação Verificada</div>
                    <strong style="font-family:'Fraunces',serif; font-size:2rem; display:block; margin-bottom:0.5rem;">{{ $oab }}</strong>
                    <p style="margin:0; color:#94A3B8; font-size:0.88rem; line-height:1.6;">Sigilo profissional integral desde a primeira mensagem. Atendimento em conformidade com o Provimento 205/2021.</p>
                </div>
            </div>
        </section>

        <section class="beat beat-2">
            <div class="beat-in">
                <span class="beat-tag">BEAT 02 · ONDE ATUAMOS</span>
                <h2>Quatro frentes jurídicas de precisão.</h2>
                <div class="beat-2-list">
                    <div class="beat-2-card"><h3>Empresarial & Societário</h3><p>Acordos de sócios, contratos comerciais complexos e defesa de interesses corporativos.</p></div>
                    <div class="beat-2-card"><h3>Sucessão & Holding</h3><p>Planejamento patrimonial e inventários estruturados para preservar o legado familiar.</p></div>
                    <div class="beat-2-card"><h3>Imobiliário & Civil</h3><p>Due diligence de imóveis, disputas possessórias e reparação de danos contratuais.</p></div>
                    <div class="beat-2-card"><h3>Consultoria Preventiva</h3><p>Pareceres técnicos claros para embasar assinaturas e negociações de alto valor.</p></div>
                </div>
            </div>
        </section>

        <section class="beat beat-3">
            <div class="beat-in">
                <span class="beat-tag">BEAT 03 · CLAREZA NO PROCESSO</span>
                <h2>Três passos transparentes, sem juridiquês.</h2>
                <div class="beat-3-steps">
                    <div class="beat-3-step"><h3>01. Triagem Sigilosa</h3><p style="color:#A7F3D0; opacity:0.85; font-size:0.9rem; line-height:1.65;">Você relata o cenário e mapeamos a urgência imediatamente.</p></div>
                    <div class="beat-3-step"><h3>02. Estratégia Documental</h3><p style="color:#A7F3D0; opacity:0.85; font-size:0.9rem; line-height:1.65;">Analisamos provas, riscos e alternativas reais antes de agir.</p></div>
                    <div class="beat-3-step"><h3>03. Defesa Contínua</h3><p style="color:#A7F3D0; opacity:0.85; font-size:0.9rem; line-height:1.65;">Acompanhamento direto com os sócios em cada decisão.</p></div>
                </div>
            </div>
        </section>

        <section class="beat beat-4">
            <div class="beat-in" style="max-width:680px;">
                <span class="beat-tag">BEAT 04 · PRÓXIMO PASSO</span>
                <h2>Proteja suas decisões com orientação técnica.</h2>
                <p style="color:#FECDD3; opacity:0.85; margin:0 0 2rem; line-height:1.7;">{{ $address }} · {{ $phone }} · {{ $oab }}</p>
                <a href="{{ $waLink }}" class="ms-cta" style="padding:1rem 2rem; font-size:0.9rem;">Falar com um Sócio no WhatsApp</a>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const bg = document.getElementById('msBgImg');
            const beam = document.getElementById('msBeam');
            const fill = document.getElementById('msFill');
            const time = document.getElementById('msTime');
            window.addEventListener('pointermove', (e) => {
                const rx = Math.min(1, Math.max(0, e.clientX / Math.max(window.innerWidth, 1)));
                const ry = Math.min(1, Math.max(0, e.clientY / Math.max(window.innerHeight, 1)));
                if (bg) bg.style.transform = `translate3d(${((rx - 0.5) * -42).toFixed(1)}px, ${((ry - 0.5) * -22).toFixed(1)}px, 0) scale(1.08)`;
                if (beam) {
                    beam.style.setProperty('--mx', (rx * 100).toFixed(1) + '%');
                    beam.style.setProperty('--my', (ry * 100).toFixed(1) + '%');
                }
                if (fill) fill.style.width = Math.round(rx * 100) + '%';
                if (time) time.textContent = `00:0${(rx * 8).toFixed(1)} / 00:08.0`;
            }, { passive: true });
        })();
    </script>
</body>
</html>
