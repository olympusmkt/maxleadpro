@php
    $c = is_array($copyData ?? null) ? $copyData : (is_array($copy ?? null) ? $copy : []);
    $brand = $c['NOME_EMPRESA'] ?? 'Mendes & Valente Advogados';
    $oab = $c['REGISTRO_PROFISSIONAL'] ?? ($c['REGISTRO_CONSELHO'] ?? 'OAB/SP 412.890');
    $phone = $c['TELEFONE'] ?? '(11) 99812-4010';
    $email = $c['EMAIL'] ?? 'contato@mendesvalente.adv.br';
    $address = $c['ENDERECO'] ?? 'Av. Brigadeiro Faria Lima, 2100 · Jardins, São Paulo/SP';
    $waDigits = preg_replace('/\D+/', '', $phone);
    $waLink = $c['WHATSAPP_LINK'] ?? 'https://wa.me/55'.($waDigits ?: '11998124010').'?text='.urlencode('Olá, gostaria de agendar uma análise jurídica com '.$brand);
    $heroImg = $c['HERO_IMAGE'] ?? '/images/sectors/advocacia/hero.jpg';
    $aboutImg = $c['ABOUT_IMAGE'] ?? $heroImg;
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand }} — Editorial Clássico OAB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root {
            --paper: #F7F3EC;
            --paper-2: #EFE9DE;
            --ink: #151922;
            --muted: #555D6E;
            --rule: rgba(21, 25, 34, 0.14);
            --accent: #6B1D2C;
            --gold: #A98344;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.skill-model {
            margin: 0; background: var(--paper); color: var(--ink);
            font-family: 'Inter', system-ui, sans-serif; -webkit-font-smoothing: antialiased;
        }
        .ed-wrap { max-width: 1180px; margin: 0 auto; padding: 0 2rem; }
        .ed-masthead {
            border-bottom: 1px solid var(--rule); padding: 1.1rem 0;
            position: sticky; top: 0; z-index: 40;
            background: rgba(247, 243, 236, 0.94); backdrop-filter: blur(10px);
        }
        .ed-masthead-in { display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; }
        .ed-logo { font-family: 'Playfair Display', Georgia, serif; font-size: 1.25rem; font-weight: 700; letter-spacing: 0.01em; color: var(--ink); text-decoration: none; }
        .ed-logo small { display: block; font-family: 'Inter', sans-serif; font-size: 0.62rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--gold); font-weight: 600; margin-top: 2px; }
        .ed-nav { display: flex; gap: 2rem; }
        .ed-nav a { font-size: 0.8rem; letter-spacing: 0.08em; text-transform: uppercase; font-weight: 600; color: var(--muted); text-decoration: none; }
        .ed-nav a:hover { color: var(--accent); }
        .ed-btn {
            display: inline-flex; align-items: center; gap: 0.55rem; padding: 0.82rem 1.5rem;
            background: var(--ink); color: #fff; text-decoration: none; font-size: 0.78rem;
            font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; border: 1px solid var(--ink);
            transition: all .22s ease;
        }
        .ed-btn:hover { background: var(--accent); border-color: var(--accent); }
        .ed-btn-line { background: transparent; color: var(--ink); border: 1px solid var(--ink); }
        .ed-btn-line:hover { background: var(--ink); color: #fff; }

        /* Hero Magazine Editorial */
        .ed-hero { padding: 4.5rem 0 4rem; border-bottom: 1px solid var(--rule); }
        .ed-hero-meta { display: flex; justify-content: space-between; border-bottom: 1px solid var(--rule); padding-bottom: 0.9rem; margin-bottom: 2.5rem; font-size: 0.7rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--muted); font-weight: 600; }
        .ed-hero-grid { display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 3.5rem; align-items: end; }
        .ed-hero h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2.6rem, 5.2vw, 4.4rem); line-height: 1.04; font-weight: 600;
            margin: 0 0 1.5rem; letter-spacing: -0.02em;
        }
        .ed-hero h1 em { font-style: italic; color: var(--accent); font-weight: 500; }
        .ed-hero-sub { font-size: 1.05rem; line-height: 1.75; color: var(--muted); max-width: 560px; margin: 0 0 2rem; }
        .ed-portrait { position: relative; border: 1px solid var(--rule); padding: 10px; background: #fff; }
        .ed-portrait img { width: 100%; aspect-ratio: 3 / 4; object-fit: cover; display: block; filter: sepia(12%) contrast(1.03); }
        .ed-portrait-cap { display: flex; justify-content: space-between; padding-top: 0.7rem; font-size: 0.68rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--muted); }

        /* Ruled Practice Index (Table Style — zero generic cards) */
        .ed-sec { padding: 5rem 0; border-bottom: 1px solid var(--rule); }
        .ed-sec-alt { background: var(--paper-2); }
        .ed-sec-head { display: grid; grid-template-columns: 280px 1fr; gap: 2rem; margin-bottom: 3rem; align-items: start; }
        .ed-kicker { font-size: 0.7rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--accent); font-weight: 700; }
        .ed-sec h2 { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(1.9rem, 3.3vw, 2.8rem); line-height: 1.12; margin: 0; font-weight: 600; }
        .ed-index-row {
            display: grid; grid-template-columns: 70px 1.1fr 1.5fr auto; gap: 1.5rem; align-items: baseline;
            padding: 1.75rem 0; border-top: 1px solid var(--rule); transition: background .2s ease;
        }
        .ed-index-row:last-child { border-bottom: 1px solid var(--rule); }
        .ed-index-num { font-family: 'Playfair Display', serif; font-size: 1.25rem; color: var(--gold); font-style: italic; }
        .ed-index-row h3 { font-family: 'Playfair Display', serif; font-size: 1.35rem; margin: 0; font-weight: 600; }
        .ed-index-row p { margin: 0; color: var(--muted); font-size: 0.92rem; line-height: 1.65; }
        .ed-index-link { font-size: 0.72rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--accent); text-decoration: none; font-weight: 700; white-space: nowrap; }

        /* 3-Column Classic Manifesto + Process */
        .ed-steps { display: grid; grid-template-columns: repeat(3, 1fr); border-top: 1px solid var(--rule); border-bottom: 1px solid var(--rule); }
        .ed-step { padding: 2.2rem 2rem; border-right: 1px solid var(--rule); }
        .ed-step:last-child { border-right: none; }
        .ed-step-roman { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--accent); margin-bottom: 0.8rem; }
        .ed-step h3 { font-family: 'Playfair Display', serif; font-size: 1.25rem; margin: 0 0 0.65rem; }
        .ed-step p { margin: 0; font-size: 0.9rem; line-height: 1.7; color: var(--muted); }

        /* Drop-cap About */
        .ed-about { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 4rem; align-items: center; }
        .ed-dropcap::first-letter { font-family: 'Playfair Display', serif; float: left; font-size: 3.9rem; line-height: 0.82; padding-right: 0.65rem; padding-top: 0.25rem; color: var(--accent); }
        .ed-oab-note { margin-top: 1.5rem; padding: 1rem 1.25rem; border-left: 2px solid var(--gold); background: rgba(169,131,68,0.08); font-size: 0.82rem; color: var(--muted); line-height: 1.6; }

        /* FAQ */
        .ed-faq { border-top: 1px solid var(--rule); }
        .ed-faq details { border-bottom: 1px solid var(--rule); padding: 1.25rem 0; }
        .ed-faq summary { font-family: 'Playfair Display', serif; font-size: 1.2rem; cursor: pointer; list-style: none; display: flex; justify-content: space-between; }
        .ed-faq summary::after { content: '+'; color: var(--accent); font-family: 'Inter', sans-serif; }
        .ed-faq details[open] summary::after { content: '—'; }
        .ed-faq p { margin: 0.8rem 0 0; color: var(--muted); font-size: 0.92rem; line-height: 1.7; max-width: 760px; }

        .ed-footer { background: var(--ink); color: #D1CEC7; padding: 3.5rem 0; font-size: 0.84rem; }
        @media (max-width: 900px) {
            .ed-nav { display: none; }
            .ed-hero-grid, .ed-sec-head, .ed-about, .ed-steps { grid-template-columns: 1fr; }
            .ed-step { border-right: none; border-bottom: 1px solid var(--rule); padding: 1.6rem 0; }
            .ed-index-row { grid-template-columns: 1fr; gap: 0.5rem; }
        }
    </style>
</head>
<body class="skill-model showcase-adv-editorial">
    <header class="ed-masthead">
        <div class="ed-wrap ed-masthead-in">
            <a href="#inicio" class="ed-logo">{{ $brand }}<small>{{ $oab }} · São Paulo</small></a>
            <nav class="ed-nav">
                <a href="#areas">Áreas de Atuação</a>
                <a href="#atendimento">Atendimento</a>
                <a href="#escritorio">O Escritório</a>
                <a href="#duvidas">Dúvidas</a>
            </nav>
            <a href="{{ $waLink }}" class="ed-btn">Agendar Consulta</a>
        </div>
    </header>

    <section id="inicio" class="ed-hero">
        <div class="ed-wrap">
            <div class="ed-hero-meta">
                <span>SKILL: EDITORIAL CLÁSSICO · PLAYBOOK ADVOCACIA</span>
                <span>{{ $oab }} · PROVIMENTO 205/2021</span>
            </div>
            <div class="ed-hero-grid">
                <div>
                    <h1>Defesa técnica e <em>estratégia jurídica</em> com rigor e discrição.</h1>
                    <p class="ed-hero-sub">Atuação consultiva e contenciosa para empresas, famílias e proteção patrimonial. Análise documental criteriosa, sigilo absoluto e comunicação direta com os sócios.</p>
                    <div style="display:flex; gap:0.9rem; flex-wrap:wrap;">
                        <a href="{{ $waLink }}" class="ed-btn">Falar com Especialista</a>
                        <a href="#areas" class="ed-btn ed-btn-line">Índice de Áreas</a>
                    </div>
                </div>
                <figure class="ed-portrait" style="margin:0;">
                    <img src="{{ $heroImg }}" alt="{{ $brand }}">
                    <figcaption class="ed-portrait-cap"><span>Sócios Fundadores</span><span>{{ $oab }}</span></figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section id="areas" class="ed-sec">
        <div class="ed-wrap">
            <div class="ed-sec-head">
                <div class="ed-kicker">01 · Índice Jurídico</div>
                <h2>Áreas de atuação estruturadas para demandas de alta complexidade.</h2>
            </div>
            <div class="ed-index">
                <article class="ed-index-row">
                    <span class="ed-index-num">i.</span>
                    <h3>Direito Empresarial & Contratos</h3>
                    <p>Elaboração, revisão e negociação de contratos societários, acordos de sócios e blindagem jurídica preventiva para empresas.</p>
                    <a href="{{ $waLink }}" class="ed-index-link">Consultar →</a>
                </article>
                <article class="ed-index-row">
                    <span class="ed-index-num">ii.</span>
                    <h3>Planejamento Patrimonial e Sucessório</h3>
                    <p>Estruturação de holdings familiares, inventários judiciais e extrajudiciais, testamentos e organização sucessória sem conflitos.</p>
                    <a href="{{ $waLink }}" class="ed-index-link">Consultar →</a>
                </article>
                <article class="ed-index-row">
                    <span class="ed-index-num">iii.</span>
                    <h3>Direito Civil e Imobiliário</h3>
                    <p>Due diligence imobiliária, regularização registral, disputas contratuais e responsabilidade civil com atuação contenciosa estratégica.</p>
                    <a href="{{ $waLink }}" class="ed-index-link">Consultar →</a>
                </article>
                <article class="ed-index-row">
                    <span class="ed-index-num">iv.</span>
                    <h3>Consultoria Preventiva & Pareceres</h3>
                    <p>Análise de riscos antes da tomada de decisão executiva, reduzindo passivos e assegurando conformidade regulatória.</p>
                    <a href="{{ $waLink }}" class="ed-index-link">Consultar →</a>
                </article>
            </div>
        </div>
    </section>

    <section id="atendimento" class="ed-sec ed-sec-alt">
        <div class="ed-wrap">
            <div class="ed-sec-head">
                <div class="ed-kicker">02 · Método de Trabalho</div>
                <h2>Como conduzimos cada caso do relato inicial à estratégia final.</h2>
            </div>
            <div class="ed-steps">
                <div class="ed-step">
                    <div class="ed-step-roman">I</div>
                    <h3>Triagem Sigilosa</h3>
                    <p>Escuta técnica inicial para mapear urgência, jurisdição e documentação essencial sob sigilo profissional integral.</p>
                </div>
                <div class="ed-step">
                    <div class="ed-step-roman">II</div>
                    <h3>Análise Documental</h3>
                    <p>Estudo aprofundado das peças, contratos e precedentes aplicáveis, apresentando caminhos, prazos e riscos reais.</p>
                </div>
                <div class="ed-step">
                    <div class="ed-step-roman">III</div>
                    <h3>Acompanhamento Direto</h3>
                    <p>Condução transparente com relatórios claros a cada movimentação processual ou negociação extrajudicial.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="escritorio" class="ed-sec">
        <div class="ed-wrap ed-about">
            <figure class="ed-portrait" style="margin:0;">
                <img src="{{ $aboutImg }}" alt="Escritório {{ $brand }}">
                <figcaption class="ed-portrait-cap"><span>Sede Jardins · SP</span><span>Presencial e Online</span></figcaption>
            </figure>
            <div>
                <div class="ed-kicker" style="margin-bottom:0.8rem;">03 · O Escritório</div>
                <h2 style="margin-bottom:1.4rem;">Mais de 14 anos unindo rigor acadêmico e atuação prática.</h2>
                <p class="ed-dropcap" style="font-size:0.98rem; line-height:1.8; color:var(--muted); margin:0;">
                    Fundado com o propósito de oferecer advocacia artesanal e próxima, o escritório {{ $brand }} atua diretamente com os sócios em cada frente. Acreditamos na clareza técnica: explicamos cada risco e alternativa sem juridiquês e sem promessas irreais.
                </p>
                <div class="ed-oab-note">
                    <strong>Conformidade OAB:</strong> Este site tem caráter estritamente informativo, em observância ao Código de Ética e Disciplina e ao Provimento 205/2021 da OAB. {{ $oab }}.
                </div>
            </div>
        </div>
    </section>

    <section id="duvidas" class="ed-sec ed-sec-alt">
        <div class="ed-wrap">
            <div class="ed-sec-head">
                <div class="ed-kicker">04 · Perguntas Frequentes</div>
                <h2>Esclarecimentos antes da primeira consulta.</h2>
            </div>
            <div class="ed-faq">
                <details open>
                    <summary>Como funciona o atendimento inicial?</summary>
                    <p>Realizamos uma reunião presencial ou por videoconferência para compreender os fatos, revisar documentos iniciais e apresentar os caminhos jurídicos cabíveis.</p>
                </details>
                <details>
                    <summary>O escritório atende clientes fora de São Paulo?</summary>
                    <p>Sim. Atuamos em todo o território nacional com reuniões digitais e processos eletrônicos, mantendo o mesmo padrão de sigilo e acompanhamento.</p>
                </details>
                <details>
                    <summary>Como é garantido o sigilo das informações compartilhadas?</summary>
                    <p>Todo relato e documento enviado está protegido pelo sigilo profissional previsto no Estatuto da Advocacia, mesmo antes da formalização de contrato.</p>
                </details>
            </div>
        </div>
    </section>

    <footer class="ed-footer">
        <div class="ed-wrap" style="display:flex; justify-content:space-between; gap:2rem; flex-wrap:wrap; align-items:center;">
            <div>
                <strong style="color:#fff; font-family:'Playfair Display',serif; font-size:1.2rem; display:block;">{{ $brand }}</strong>
                <span>{{ $address }} · {{ $phone }} · {{ $email }}</span>
            </div>
            <a href="{{ $waLink }}" class="ed-btn" style="background:var(--gold); border-color:var(--gold); color:#111;">Agendar Análise de Caso</a>
        </div>
    </footer>
</body>
</html>
