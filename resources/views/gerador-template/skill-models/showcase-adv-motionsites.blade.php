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
    <title>{{ $brand }} — MotionSites 3D Bento</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style class="skill-model-skin">
        :root { --bg: #050711; --panel: rgba(255,255,255,0.035); --border: rgba(255,255,255,0.11); --blue: #3B82F6; --cyan: #22D3EE; --ink: #F8FAFC; --muted: #94A3B8; }
        * { box-sizing: border-box; }
        body.skill-model {
            margin: 0; background: var(--bg); color: var(--ink); font-family: 'Space Grotesk', sans-serif;
            background-image: radial-gradient(700px 420px at 18% 8%, rgba(59,130,246,0.18), transparent 65%), radial-gradient(640px 420px at 86% 24%, rgba(34,211,238,0.12), transparent 65%);
        }
        .mt-wrap { max-width: 1180px; margin: 0 auto; padding: 0 1.6rem; }
        .mt-nav { position: sticky; top: 0; z-index: 40; background: rgba(5,7,17,0.75); backdrop-filter: blur(18px); border-bottom: 1px solid var(--border); padding: 0.9rem 0; }
        .mt-nav-in { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .mt-mono { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; letter-spacing: 0.08em; }
        .mt-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.78rem 1.45rem; border-radius: 12px; background: linear-gradient(135deg, var(--blue), #2563EB); color: #fff; text-decoration: none; font-weight: 700; font-size: 0.84rem; box-shadow: 0 0 28px rgba(59,130,246,0.35); }
        .mt-btn-ghost { background: var(--panel); border: 1px solid var(--border); box-shadow: none; }

        /* Hero Bento 3D */
        .mt-hero { padding: 4.5rem 0 3rem; }
        .mt-bento-top { display: grid; grid-template-columns: 1.35fr 0.65fr; gap: 1.25rem; }
        .mt-card3d {
            background: var(--panel); border: 1px solid var(--border); border-radius: 26px; padding: 2.4rem;
            position: relative; overflow: hidden; transform-style: preserve-3d; transition: transform .16s ease-out, border-color .25s ease;
        }
        .mt-card3d:hover { border-color: rgba(59,130,246,0.55); }
        .mt-hero h1 { font-size: clamp(2.4rem, 5vw, 4.1rem); line-height: 1.02; letter-spacing: -0.03em; margin: 1.1rem 0 1.2rem; }
        .mt-grad { background: linear-gradient(90deg, #FFFFFF, #93C5FD, #22D3EE); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .mt-side-stack { display: flex; flex-direction: column; gap: 1.25rem; }
        .mt-photo-tile { border-radius: 26px; overflow: hidden; border: 1px solid var(--border); flex: 1; min-height: 230px; position: relative; }
        .mt-photo-tile img { width: 100%; height: 100%; object-fit: cover; display: block; filter: brightness(0.75) saturate(1.1); }
        .mt-telemetry { background: rgba(59,130,246,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: 22px; padding: 1.5rem; }

        /* Interactive Practice Switcher */
        .mt-sec { padding: 4.5rem 0; }
        .mt-tabs { display: flex; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 1.6rem; }
        .mt-tab { padding: 0.65rem 1.2rem; border-radius: 12px; border: 1px solid var(--border); background: var(--panel); color: var(--muted); font: inherit; font-size: 0.84rem; font-weight: 600; cursor: pointer; transition: all .2s ease; }
        .mt-tab.active, .mt-tab:hover { background: var(--blue); border-color: var(--blue); color: #fff; }
        .mt-tab-panel { display: none; grid-template-columns: 1.1fr 0.9fr; gap: 1.5rem; background: var(--panel); border: 1px solid var(--border); border-radius: 26px; padding: 2.5rem; align-items: center; }
        .mt-tab-panel.active { display: grid; }
        .mt-checklist { list-style: none; padding: 0; margin: 1.2rem 0 0; display: grid; gap: 0.65rem; }
        .mt-checklist li { display: flex; gap: 0.6rem; align-items: center; color: #CBD5E1; font-size: 0.92rem; }
        .mt-checklist li::before { content: '▸'; color: var(--cyan); }

        /* 3D Bento Grid for Method */
        .mt-grid3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        @media (max-width: 900px) { .mt-bento-top, .mt-tab-panel, .mt-grid3 { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="skill-model showcase-adv-motionsites">
    <header class="mt-nav">
        <div class="mt-wrap mt-nav-in">
            <div style="display:flex; align-items:center; gap:0.8rem;">
                <strong>{{ $brand }}</strong>
                <span class="mt-mono" style="color:var(--cyan); background:rgba(34,211,238,0.1); padding:0.25rem 0.6rem; border-radius:8px;">{{ $oab }}</span>
            </div>
            <a href="{{ $waLink }}" class="mt-btn">Iniciar Triagem →</a>
        </div>
    </header>

    <section class="mt-hero">
        <div class="mt-wrap mt-bento-top">
            <div class="mt-card3d" data-tilt>
                <span class="mt-mono" style="color:var(--cyan);">SKILL: MOTIONSITES 3D BENTO · ADVOCACIA</span>
                <h1>Arquitetura jurídica <span class="mt-grad">de precisão digital.</span></h1>
                <p style="color:var(--muted); font-size:1.05rem; line-height:1.65; max-width:560px; margin:0 0 1.8rem;">
                    Estruturamos defesa empresarial, proteção patrimonial e contencioso estratégico com transparência de etapas, sigilo absoluto e atendimento direto com os sócios.
                </p>
                <div style="display:flex; gap:0.8rem; flex-wrap:wrap;">
                    <a href="{{ $waLink }}" class="mt-btn">Falar com Especialista</a>
                    <a href="#frentes" class="mt-btn mt-btn-ghost">Explorar Frentes</a>
                </div>
            </div>
            <div class="mt-side-stack">
                <div class="mt-photo-tile">
                    <img src="{{ $heroImg }}" alt="{{ $brand }}">
                </div>
                <div class="mt-telemetry">
                    <div class="mt-mono" style="color:var(--cyan); margin-bottom:0.4rem;">COMPLIANCE · PROVIMENTO 205/2021</div>
                    <strong style="font-size:1.15rem; display:block;">{{ $oab }}</strong>
                    <span style="font-size:0.82rem; color:var(--muted);">Atendimento presencial em SP e 100% digital para todo o Brasil.</span>
                </div>
            </div>
        </div>
    </section>

    <section id="frentes" class="mt-sec">
        <div class="mt-wrap">
            <span class="mt-mono" style="color:var(--cyan);">SELETOR INTERATIVO DE ÁREAS</span>
            <h2 style="font-size:clamp(1.9rem,3.6vw,2.9rem); margin:0.5rem 0 1.6rem;">Clique para inspecionar cada frente jurídica.</h2>
            <div class="mt-tabs">
                <button type="button" class="mt-tab active" onclick="openMtTab(0, this)">01 · Empresarial</button>
                <button type="button" class="mt-tab" onclick="openMtTab(1, this)">02 · Patrimônio & Sucessão</button>
                <button type="button" class="mt-tab" onclick="openMtTab(2, this)">03 · Civil & Imobiliário</button>
                <button type="button" class="mt-tab" onclick="openMtTab(3, this)">04 · Preventivo</button>
            </div>

            <div class="mt-tab-panel active" data-mt-panel="0">
                <div>
                    <span class="mt-mono" style="color:var(--blue);">FRENTE 01</span>
                    <h3 style="font-size:1.9rem; margin:0.5rem 0;">Direito Empresarial & Contratos</h3>
                    <p style="color:var(--muted); line-height:1.7;">Blindagem contratual, acordos de sócios e governança jurídica para empresas em expansão.</p>
                    <ul class="mt-checklist">
                        <li>Revisão crítica de contratos comerciais e SLA</li>
                        <li>Prevenção de disputas societárias</li>
                        <li>Pareceres executivos para tomada de decisão</li>
                    </ul>
                </div>
                <div class="mt-card3d" data-tilt style="background:rgba(59,130,246,0.08);">
                    <span class="mt-mono" style="color:var(--cyan);">ENTREGÁVEL PRINCIPAL</span>
                    <h4 style="font-size:1.3rem; margin:0.6rem 0;">Mapa de Risco & Estratégia</h4>
                    <p style="color:var(--muted); font-size:0.9rem; line-height:1.6;">Diagnóstico documental completo com plano de mitigação claro e sem juridiquês.</p>
                    <a href="{{ $waLink }}" class="mt-btn" style="margin-top:1rem;">Solicitar Análise</a>
                </div>
            </div>

            <div class="mt-tab-panel" data-mt-panel="1">
                <div>
                    <span class="mt-mono" style="color:var(--blue);">FRENTE 02</span>
                    <h3 style="font-size:1.9rem; margin:0.5rem 0;">Planejamento Patrimonial & Sucessório</h3>
                    <p style="color:var(--muted); line-height:1.7;">Holdings familiares, inventários e organização sucessória para preservar ativos entre gerações.</p>
                    <ul class="mt-checklist">
                        <li>Estruturação societária familiar</li>
                        <li>Inventários judiciais e extrajudiciais</li>
                        <li>Testamentos e doações com reserva de usufruto</li>
                    </ul>
                </div>
                <div class="mt-card3d" data-tilt style="background:rgba(34,211,238,0.08);">
                    <span class="mt-mono" style="color:var(--cyan);">FOCO PATRIMONIAL</span>
                    <h4 style="font-size:1.3rem; margin:0.6rem 0;">Sucessão sem Conflitos</h4>
                    <p style="color:var(--muted); font-size:0.9rem; line-height:1.6;">Previsibilidade jurídica e proteção familiar sob sigilo absoluto.</p>
                    <a href="{{ $waLink }}" class="mt-btn" style="margin-top:1rem;">Conversar com Sócio</a>
                </div>
            </div>

            <div class="mt-tab-panel" data-mt-panel="2">
                <div>
                    <span class="mt-mono" style="color:var(--blue);">FRENTE 03</span>
                    <h3 style="font-size:1.9rem; margin:0.5rem 0;">Direito Civil & Imobiliário</h3>
                    <p style="color:var(--muted); line-height:1.7;">Due diligence registral, regularização imobiliária e atuação em litígios cíveis de alto valor.</p>
                    <ul class="mt-checklist">
                        <li>Auditoria completa antes da compra ou venda</li>
                        <li>Distratos, atrasos e vícios construtivos</li>
                        <li>Defesa possessória e responsabilidade civil</li>
                    </ul>
                </div>
                <div class="mt-card3d" data-tilt>
                    <span class="mt-mono" style="color:var(--cyan);">SEGURANÇA REGISTRAL</span>
                    <h4 style="font-size:1.3rem; margin:0.6rem 0;">Due Diligence Completa</h4>
                    <p style="color:var(--muted); font-size:0.9rem; line-height:1.6;">Verificação de certidões, ônus e passivos ocultos antes da escritura.</p>
                    <a href="{{ $waLink }}" class="mt-btn" style="margin-top:1rem;">Consultar Imobiliário</a>
                </div>
            </div>

            <div class="mt-tab-panel" data-mt-panel="3">
                <div>
                    <span class="mt-mono" style="color:var(--blue);">FRENTE 04</span>
                    <h3 style="font-size:1.9rem; margin:0.5rem 0;">Consultoria Preventiva & Pareceres</h3>
                    <p style="color:var(--muted); line-height:1.7;">Acompanhamento jurídico contínuo para evitar que problemas operacionais virem ações judiciais.</p>
                    <ul class="mt-checklist">
                        <li>Segunda opinião técnica em casos em andamento</li>
                        <li>Revisão de notificações extrajudiciais</li>
                        <li>Suporte direto por vídeo ou presencial</li>
                    </ul>
                </div>
                <div class="mt-card3d" data-tilt>
                    <span class="mt-mono" style="color:var(--cyan);">DECISÃO SEGURA</span>
                    <h4 style="font-size:1.3rem; margin:0.6rem 0;">Parecer Técnico Objetivo</h4>
                    <p style="color:var(--muted); font-size:0.9rem; line-height:1.6;">Clareza sobre prazos, riscos e caminhos legais possíveis.</p>
                    <a href="{{ $waLink }}" class="mt-btn" style="margin-top:1rem;">Agendar Reunião</a>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-sec" style="padding-top:1rem;">
        <div class="mt-wrap mt-grid3">
            <div class="mt-card3d" data-tilt><span class="mt-mono" style="color:var(--cyan);">STEP 01</span><h3>Relato & Sigilo</h3><p style="color:var(--muted); font-size:0.9rem;">Triagem confidencial para entender fatos e urgência.</p></div>
            <div class="mt-card3d" data-tilt><span class="mt-mono" style="color:var(--cyan);">STEP 02</span><h3>Análise Documental</h3><p style="color:var(--muted); font-size:0.9rem;">Estudo técnico de contratos, provas e riscos reais.</p></div>
            <div class="mt-card3d" data-tilt><span class="mt-mono" style="color:var(--cyan);">STEP 03</span><h3>Acompanhamento</h3><p style="color:var(--muted); font-size:0.9rem;">Comunicação clara em cada marco do caso.</p></div>
        </div>
    </section>

    <footer style="border-top:1px solid var(--border); padding:2.5rem 0; margin-top:2rem; color:var(--muted); font-size:0.82rem;">
        <div class="mt-wrap" style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <span><strong style="color:#fff;">{{ $brand }}</strong> · {{ $address }} · {{ $phone }}</span>
            <span class="mt-mono">{{ $oab }} · Conteúdo informativo</span>
        </div>
    </footer>

    <script>
        function openMtTab(idx, btn) {
            document.querySelectorAll('.mt-tab').forEach(b => b.classList.toggle('active', b === btn));
            document.querySelectorAll('[data-mt-panel]').forEach(p => p.classList.toggle('active', Number(p.dataset.mtPanel) === idx));
        }
        document.querySelectorAll('[data-tilt]').forEach(card => {
            card.addEventListener('pointermove', (e) => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                card.style.transform = `perspective(900px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg)`;
            });
            card.addEventListener('pointerleave', () => { card.style.transform = ''; });
        });
    </script>
</body>
</html>
