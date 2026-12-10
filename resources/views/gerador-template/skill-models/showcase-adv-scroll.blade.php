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
    <title>{{ $brand }} — Scroll Craft Dimensional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root { --bg: #F3F5F8; --ink: #0F172A; --muted: #475569; --accent: #1E3A5F; --gold: #C29754; --surface: #FFFFFF; --line: rgba(15,23,42,0.1); }
        * { box-sizing: border-box; }
        body.skill-model { margin: 0; background: var(--bg); color: var(--ink); font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Edge Vertical Progress Rail */
        .sc-edge-rail { position: fixed; right: 18px; top: 50%; transform: translateY(-50%); z-index: 50; display: flex; flex-direction: column; gap: 10px; }
        .sc-edge-dot { width: 8px; height: 8px; border-radius: 999px; background: rgba(15,23,42,0.22); transition: all .25s ease; }
        .sc-edge-dot.active { height: 26px; background: var(--accent); }

        .sc-nav { position: sticky; top: 0; z-index: 40; background: rgba(243,245,248,0.88); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); padding: 0.9rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .sc-brand { font-weight: 800; font-size: 1rem; letter-spacing: -0.02em; color: var(--ink); text-decoration: none; }
        .sc-btn { padding: 0.72rem 1.4rem; border-radius: 999px; background: var(--accent); color: #fff; text-decoration: none; font-weight: 700; font-size: 0.82rem; }

        /* Dimensional Multi-Plane Hero */
        .sc-hero { min-height: 92vh; position: relative; overflow: hidden; display: grid; place-items: center; padding: 4rem 2rem; }
        .sc-plane-back { position: absolute; inset: 8% 12%; border-radius: 36px; background: linear-gradient(135deg, #1E3A5F, #0F172A); opacity: 0.07; transform: translateY(0); }
        .sc-hero-stage { position: relative; z-index: 2; max-width: 1120px; width: 100%; display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 3.5rem; align-items: center; }
        .sc-hero h1 { font-family: 'Instrument Serif', Georgia, serif; font-size: clamp(3rem, 6vw, 5.2rem); line-height: 0.98; font-weight: 400; margin: 0.9rem 0 1.2rem; }
        .sc-hero h1 em { color: var(--accent); }
        .sc-hero p { font-size: 1.02rem; color: var(--muted); line-height: 1.7; max-width: 520px; margin: 0 0 1.8rem; }
        .sc-depth-card { position: relative; border-radius: 28px; overflow: hidden; box-shadow: 0 32px 70px -28px rgba(15,23,42,0.35); background: #fff; }
        .sc-depth-card img { width: 100%; aspect-ratio: 4 / 4.5; object-fit: cover; display: block; }
        .sc-float-seal { position: absolute; left: -18px; bottom: 28px; background: #fff; border: 1px solid var(--line); border-radius: 18px; padding: 1rem 1.25rem; box-shadow: 0 20px 44px -18px rgba(15,23,42,0.28); }
        .sc-float-seal strong { display: block; font-size: 0.92rem; color: var(--accent); }
        .sc-float-seal span { font-size: 0.72rem; color: var(--muted); }

        /* Sticky Split-Screen Scrollytelling */
        .sc-story { max-width: 1160px; margin: 0 auto; padding: 5rem 2rem; display: grid; grid-template-columns: 0.95fr 1.05fr; gap: 4rem; align-items: start; }
        .sc-sticky-visual { position: sticky; top: 96px; background: #0F172A; color: #fff; border-radius: 28px; padding: 2.6rem; min-height: 480px; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; }
        .sc-sticky-visual::before { content: ''; position: absolute; inset: 0; background: radial-gradient(420px 320px at 85% 15%, rgba(194,151,84,0.28), transparent 65%); pointer-events: none; }
        .sc-vis-num { font-family: 'Instrument Serif', serif; font-size: 5rem; line-height: 1; color: var(--gold); position: relative; }
        .sc-vis-title { font-family: 'Instrument Serif', serif; font-size: 2.35rem; line-height: 1.08; margin: 0.5rem 0; position: relative; }
        .sc-vis-desc { color: #CBD5E1; font-size: 0.92rem; line-height: 1.65; position: relative; }
        .sc-chapters { display: flex; flex-direction: column; gap: 2rem; }
        .sc-chapter { background: var(--surface); border: 1px solid var(--line); border-radius: 22px; padding: 2.4rem; min-height: 290px; display: flex; flex-direction: column; justify-content: center; transition: border-color .25s ease, transform .25s ease; }
        .sc-chapter.is-active { border-color: var(--accent); box-shadow: 0 18px 40px -24px rgba(30,58,95,0.25); }
        .sc-chapter small { font-size: 0.7rem; font-weight: 800; letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold); }
        .sc-chapter h3 { font-family: 'Instrument Serif', serif; font-size: 2rem; font-weight: 400; margin: 0.5rem 0 0.7rem; }
        .sc-chapter p { margin: 0; color: var(--muted); line-height: 1.7; font-size: 0.94rem; }

        .sc-footer-cta { max-width: 1120px; margin: 2rem auto 5rem; background: var(--accent); color: #fff; border-radius: 30px; padding: 4rem 3rem; display: flex; justify-content: space-between; align-items: center; gap: 2rem; flex-wrap: wrap; }
        @media (max-width: 900px) { .sc-hero-stage, .sc-story { grid-template-columns: 1fr; } .sc-sticky-visual { position: static; min-height: 300px; } .sc-float-seal { left: 12px; } .sc-edge-rail { display: none; } }
    </style>
</head>
<body class="skill-model showcase-adv-scroll">
    <div class="sc-edge-rail" aria-hidden="true">
        <span class="sc-edge-dot active" data-rail="0"></span>
        <span class="sc-edge-dot" data-rail="1"></span>
        <span class="sc-edge-dot" data-rail="2"></span>
        <span class="sc-edge-dot" data-rail="3"></span>
    </div>

    <header class="sc-nav">
        <a href="#inicio" class="sc-brand">{{ $brand }} · <span style="color:var(--muted); font-weight:500;">{{ $oab }}</span></a>
        <a href="{{ $waLink }}" class="sc-btn">Agendar Análise</a>
    </header>

    <section id="inicio" class="sc-hero">
        <div class="sc-plane-back" id="scPlaneBack"></div>
        <div class="sc-hero-stage">
            <div>
                <span style="font-size:0.72rem; font-weight:800; letter-spacing:0.16em; color:var(--accent); text-transform:uppercase;">SKILL: SCROLL CRAFT · NARRATIVA EM CAPÍTULOS</span>
                <h1>Cada caso jurídico merece uma <em>arquitetura própria.</em></h1>
                <p>Role para acompanhar como o painel lateral fixo muda a cada capítulo da nossa atuação — da triagem sigilosa à execução patrimonial.</p>
                <a href="{{ $waLink }}" class="sc-btn" style="display:inline-block;">Falar com Especialista</a>
            </div>
            <div class="sc-depth-card" id="scDepthCard">
                <img src="{{ $heroImg }}" alt="{{ $brand }}">
                <div class="sc-float-seal" id="scFloatSeal">
                    <strong>{{ $oab }}</strong>
                    <span>Provimento 205/2021 · Sigilo Integral</span>
                </div>
            </div>
        </div>
    </section>

    <section class="sc-story">
        <aside class="sc-sticky-visual">
            <div>
                <span style="font-size:0.7rem; letter-spacing:0.2em; text-transform:uppercase; color:rgba(255,255,255,0.6);">CAPÍTULO ATIVO NO SCROLL</span>
                <div class="sc-vis-num" id="scVisNum">01</div>
            </div>
            <div>
                <h2 class="sc-vis-title" id="scVisTitle">Direito Empresarial & Contratos</h2>
                <p class="sc-vis-desc" id="scVisDesc">Estruturação societária, acordos de sócios e blindagem contratual para crescimento seguro.</p>
            </div>
        </aside>

        <div class="sc-chapters">
            <article class="sc-chapter is-active" data-ch="0" data-num="01" data-title="Direito Empresarial & Contratos" data-desc="Estruturação societária, acordos de sócios e blindagem contratual para crescimento seguro.">
                <small>Capítulo 01 · Empresas</small>
                <h3>Governança e contratos sem lacunas</h3>
                <p>Revisamos relações societárias, fornecedores críticos e contratos estratégicos para evitar litígios silenciosos que travam o caixa da empresa.</p>
            </article>
            <article class="sc-chapter" data-ch="1" data-num="02" data-title="Planejamento Patrimonial" data-desc="Holdings familiares, inventários e sucessão estruturada com previsibilidade tributária legal.">
                <small>Capítulo 02 · Patrimônio</small>
                <h3>Sucessão organizada com serenidade</h3>
                <p>Protegemos o patrimônio construído ao longo de gerações com arquitetura sucessória clara, reduzindo atritos familiares e custos desnecessários.</p>
            </article>
            <article class="sc-chapter" data-ch="2" data-num="03" data-title="Contencioso Estratégico" data-desc="Atuação firme em disputas cíveis e imobiliárias com auditoria documental profunda.">
                <small>Capítulo 03 · Defesa</small>
                <h3>Teses sólidas e acompanhamento próximo</h3>
                <p>Cada peça nasce de análise documental rigorosa e comunicação franca sobre riscos, prazos e possibilidades reais — sem promessas vazias.</p>
            </article>
            <article class="sc-chapter" data-ch="3" data-num="04" data-title="Atendimento Direto com Sócios" data-desc="Reuniões presenciais em São Paulo ou por vídeo em todo o Brasil, sob sigilo absoluto.">
                <small>Capítulo 04 · Próximo Passo</small>
                <h3>Sigilo desde a primeira mensagem</h3>
                <p>Você conversa diretamente com quem conduzirá sua estratégia jurídica, com cronograma claro desde o primeiro encontro.</p>
            </article>
        </div>
    </section>

    <section class="sc-footer-cta">
        <div>
            <h2 style="font-family:'Instrument Serif',serif; font-size:2.6rem; font-weight:400; margin:0 0 0.5rem;">Pronto para conversar sobre o seu caso?</h2>
            <p style="margin:0; opacity:0.82; font-size:0.92rem;">{{ $address }} · {{ $phone }} · {{ $oab }}</p>
        </div>
        <a href="{{ $waLink }}" class="sc-btn" style="background:#fff; color:var(--accent);">Agendar Consulta no WhatsApp</a>
    </section>

    <script>
        (function () {
            const back = document.getElementById('scPlaneBack');
            const seal = document.getElementById('scFloatSeal');
            const chapters = document.querySelectorAll('.sc-chapter');
            const dots = document.querySelectorAll('.sc-edge-dot');
            const vNum = document.getElementById('scVisNum');
            const vTitle = document.getElementById('scVisTitle');
            const vDesc = document.getElementById('scVisDesc');

            window.addEventListener('scroll', () => {
                const y = window.scrollY;
                if (back) back.style.transform = `translateY(${Math.min(60, y * 0.12)}px)`;
                if (seal) seal.style.transform = `translateY(${Math.max(-36, y * -0.08)}px)`;

                let activeIdx = 0;
                chapters.forEach((ch, idx) => {
                    if (ch.getBoundingClientRect().top < window.innerHeight * 0.48) activeIdx = idx;
                });
                chapters.forEach((ch, idx) => ch.classList.toggle('is-active', idx === activeIdx));
                dots.forEach((d, idx) => d.classList.toggle('active', idx === activeIdx));
                const active = chapters[activeIdx];
                if (active) {
                    vNum.textContent = active.dataset.num;
                    vTitle.textContent = active.dataset.title;
                    vDesc.textContent = active.dataset.desc;
                }
            }, { passive: true });
        })();
    </script>
</body>
</html>
