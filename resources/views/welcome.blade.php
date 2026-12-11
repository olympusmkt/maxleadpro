<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B0907">
    <title>MaxLeadPro — Growth OS de prospecção e fechamento</title>
    <meta name="description" content="Capte, qualifique, gere presença digital e conduza cada oportunidade até o contrato. O Growth OS que une inteligência de mercado e execução comercial.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/custom-admin.css') }}?v={{ filemtime(public_path('css/custom-admin.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
</head>
<body>
    <div class="radial-bg"></div>

    <nav class="lp-nav" aria-label="Navegação principal">
        <div class="lp-nav-inner">
            <a href="{{ route('home') }}" class="logo-container">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20V6l8 7 8-7v14" />
                    </svg>
                </div>
                <div>
                    <span class="logo-text">MaxLead<span>Pro</span></span>
                    <div class="brand-tag">Growth OS 2.0</div>
                </div>
            </a>

            <div class="lp-links">
                <a href="#problema" class="lp-link">O problema</a>
                <a href="#metodo" class="lp-link">O método</a>
                <a href="#plataforma" class="lp-link">Plataforma</a>
                <a href="#resultados" class="lp-link">Resultados</a>
            </div>

            <div class="lp-nav-actions">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm">Ir para o Painel</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Entrar</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Acessar o sistema</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="lp-main">
        <!-- Hero -->
        <section class="lp-hero">
            <div class="lp-container">
                <div class="lp-hero-grid">
                    <div>
                        <span class="lp-eyebrow">Inteligência de mercado aplicada</span>
                        <h1>Vendas inteligentes.<br><em>Prospecção em piloto automático.</em></h1>
                        <p class="lp-hero-sub">
                            O MaxLeadPro encontra as empresas certas, calcula a temperatura de cada
                            oportunidade e entrega o próximo passo comercial pronto para executar.
                            Menos lista fria. Mais conversa com quem já pode comprar.
                        </p>

                        <div class="lp-cta-row">
                            @auth
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Ir para o Painel</a>
                                <a href="{{ route('admin.ai-studio') }}" class="btn btn-secondary">Abrir AI Studio</a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-primary">Assumir o controle</a>
                                <a href="{{ route('login') }}" class="btn btn-secondary">Já tenho acesso</a>
                            @endauth
                        </div>

                        <div class="lp-hero-note">
                            <span class="dot"></span>
                            Score, tier e nível de consciência calculados em tempo real.
                        </div>

                        <div class="lp-proof">
                            <div class="lp-proof-item">
                                <strong>1.2M+</strong>
                                <span>Leads enriquecidos</span>
                            </div>
                            <div class="lp-proof-item">
                                <strong>3x</strong>
                                <span>Conversão comercial</span>
                            </div>
                            <div class="lp-proof-item">
                                <strong>5</strong>
                                <span>Etapas até o contrato</span>
                            </div>
                        </div>
                    </div>

                    <div class="lp-cockpit-wrap">
                        <div class="lp-cockpit" aria-hidden="true">
                            <div class="lp-cockpit-top">
                                <span class="pulse"></span>
                                Radar de oportunidades
                                <span class="lp-live">ao vivo</span>
                            </div>

                            <div class="lp-lead">
                                <div class="lp-lead-avatar">TC</div>
                                <div>
                                    <strong>TechCorp Solutions</strong>
                                    <span>Consultoria B2B · São Paulo</span>
                                </div>
                                <div class="lp-tier">S</div>
                            </div>

                            <div class="lp-score-row">
                                <div>
                                    <span>Score</span>
                                    <strong>98</strong>
                                </div>
                                <div class="lp-meter"><span style="width: 98%"></span></div>
                            </div>

                            <div class="lp-ai">
                                <span class="lp-ai-label">Próxima ação · IA</span>
                                <p>Enviar prévia do novo site e abrir conversa sobre autoridade digital. Janela ideal: hoje, 16h.</p>
                            </div>

                            <div class="lp-mini-grid">
                                <div>
                                    <span>MRR potencial</span>
                                    <strong>R$ 2.400</strong>
                                </div>
                                <div>
                                    <span>Probabilidade</span>
                                    <strong>92%</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Problem -->
        <section class="lp-section" id="problema">
            <div class="lp-container">
                <div class="lp-section-head">
                    <span class="lp-eyebrow">O custo invisível</span>
                    <h2>O problema não é falta de lead. É falta de <em>critério</em>.</h2>
                    <p>Quando a operação comercial cresce sem método, o esforço aumenta e a receita não acompanha. O MaxLeadPro existe para inverter essa lógica.</p>
                </div>

                <div class="lp-cards-3">
                    <article class="lp-problem-card">
                        <div class="lp-problem-num">01</div>
                        <h3>Listas frias, moral baixa</h3>
                        <p>Disparar para contatos comprados queima reputação, domínio e a confiança do time. O resultado é mais volume e menos conversa.</p>
                    </article>
                    <article class="lp-problem-card">
                        <div class="lp-problem-num">02</div>
                        <h3>Tempo perdido em triagem</h3>
                        <p>O vendedor gasta o dia procurando informação e preenchendo CRM. Sobra pouco tempo para a única atividade que fecha: conversar.</p>
                    </article>
                    <article class="lp-problem-card">
                        <div class="lp-problem-num">03</div>
                        <h3>Pipeline sem visão real</h3>
                        <p>Duplicatas, dados velhos e etapas mal definidas escondem o que realmente está perto de fechar. A gestão decide no escuro.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Method -->
        <section class="lp-section" id="metodo">
            <div class="lp-container">
                <div class="lp-section-head">
                    <span class="lp-eyebrow">A jornada guiada</span>
                    <h2>Da captação ao contrato, em <em>cinco movimentos</em>.</h2>
                    <p>O sistema conduz o operador. Cada etapa tem um objetivo claro, os dados certos e um próximo passo sugerido.</p>
                </div>

                <div class="lp-steps">
                    <div class="lp-step">
                        <div class="lp-step-num">01</div>
                        <h3>Captar</h3>
                        <p>Varredura cirúrgica por nicho e região, com deduplicação e enriquecimento automático.</p>
                    </div>
                    <div class="lp-step">
                        <div class="lp-step-num">02</div>
                        <h3>Rankear</h3>
                        <p>Score, tier e nível de consciência para saber quem atacar primeiro.</p>
                    </div>
                    <div class="lp-step">
                        <div class="lp-step-num">03</div>
                        <h3>Gerar presença</h3>
                        <p>Páginas de alta conversão criadas a partir da identidade real do lead.</p>
                    </div>
                    <div class="lp-step">
                        <div class="lp-step-num">04</div>
                        <h3>Prospectar</h3>
                        <p>Kanban, cadência e templates com contexto para abrir conversa sem parecer robô.</p>
                    </div>
                    <div class="lp-step">
                        <div class="lp-step-num">05</div>
                        <h3>Fechar</h3>
                        <p>Proposta, minuta em PDF, MRR e histórico completo no mesmo lugar.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Platform -->
        <section class="lp-section" id="plataforma">
            <div class="lp-container">
                <div class="lp-split">
                    <div>
                        <span class="lp-eyebrow">Plataforma completa</span>
                        <h2 style="font-family: var(--font-display); font-size: clamp(2.2rem, 4.2vw, 3.6rem); font-weight: 400; line-height: 1.04; letter-spacing: -0.025em; color: var(--text-primary); margin-bottom: 0;">
                            Inteligência que ataca.<br>Operação que <em style="color: var(--accent); font-style: italic;">fecha</em>.
                        </h2>

                        <div class="lp-feature-list">
                            <div class="lp-feature">
                                <div class="lp-feature-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><path d="m21 21-4.3-4.3"></path></svg>
                                </div>
                                <div>
                                    <h3>Website Sniffer</h3>
                                    <p>Extraia contatos, redes, paleta, logo e imagens reais do site do lead. A matéria-prima da abordagem chega pronta.</p>
                                </div>
                            </div>

                            <div class="lp-feature">
                                <div class="lp-feature-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"></path></svg>
                                </div>
                                <div>
                                    <h3>Score preditivo</h3>
                                    <p>Completude, oportunidade digital, reputação e engajamento viram um número acionável. Prioridade deixa de ser opinião.</p>
                                </div>
                            </div>

                            <div class="lp-feature">
                                <div class="lp-feature-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"></path><path d="M4 10h16M9 10v9"></path></svg>
                                </div>
                                <div>
                                    <h3>CRM Kanban com IA</h3>
                                    <p>Sete fases comerciais, templates contextuais e sugestão do que dizer. O funil deixa de ser um cemitério de cards.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <aside class="lp-side-card">
                        <span class="lp-eyebrow">O coração do sistema</span>
                        <h3>Sales Copilot &amp; Estúdio de Páginas</h3>
                        <p>
                            Gere uma prévia real do novo site do cliente em segundos, com a identidade
                            dele, e conduza a conversa com prova visual. O fechamento deixa de ser abstrato.
                        </p>

                        <div class="lp-quote">
                            <div class="lp-quote-label">
                                <span class="dot" style="width:6px;height:6px;border-radius:50%;background:var(--success);"></span>
                                Exemplo de próxima ação
                            </div>
                            <p>“Lead com site antigo e boa reputação no Google. Apresentar comparação mobile antes × depois e propor redesign com tráfego.”</p>
                        </div>

                        <div class="lp-side-stats">
                            <div>
                                <span>Tempo de prévia</span>
                                <strong>&lt; 30s</strong>
                            </div>
                            <div>
                                <span>Modelos prontos</span>
                                <strong>3+</strong>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <!-- Results -->
        <section class="lp-section" id="resultados">
            <div class="lp-container">
                <div class="lp-section-head center">
                    <span class="lp-eyebrow">Resultados que importam</span>
                    <h2>Parar de caçar. Começar a <em>fechar</em>.</h2>
                    <p>Uma operação desenhada para reduzir tempo de triagem, aumentar a qualidade da conversa e tornar a receita previsível.</p>
                </div>

                <div class="lp-stats-band">
                    <div class="lp-stat">
                        <strong>1.2M+</strong>
                        <span>Leads enriquecidos</span>
                    </div>
                    <div class="lp-stat">
                        <strong>3x</strong>
                        <span>Aumento em conversão</span>
                    </div>
                    <div class="lp-stat">
                        <strong>99.9%</strong>
                        <span>Disponibilidade</span>
                    </div>
                    <div class="lp-stat">
                        <strong>∞</strong>
                        <span>Escalabilidade</span>
                    </div>
                </div>

                <div class="lp-testimonials" style="margin-top: 1.2rem;">
                    <article class="lp-testimonial">
                        <div class="lp-stars">★★★★★</div>
                        <blockquote>“O Sniffer economizou 40 horas semanais da minha equipe. Colocamos a URL e a inteligência do lead chega pronta em segundos.”</blockquote>
                        <div class="lp-person">
                            <div class="lp-person-avatar">MR</div>
                            <div>
                                <strong>Marcos Resende</strong>
                                <span>Diretor Comercial · Nexus</span>
                            </div>
                        </div>
                    </article>

                    <article class="lp-testimonial">
                        <div class="lp-stars">★★★★★</div>
                        <blockquote>“Cancelamos três ferramentas. Ter captação, página, funil e contrato no mesmo lugar mudou a forma como a agência vende.”</blockquote>
                        <div class="lp-person">
                            <div class="lp-person-avatar">CF</div>
                            <div>
                                <strong>Camila Fontes</strong>
                                <span>CEO · Agência Grow</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="lp-final">
            <div class="lp-final-inner">
                <span class="lp-eyebrow" style="justify-content: center;">A próxima oportunidade já existe</span>
                <h2>O próximo cliente não vai <em>esperar</em>.</h2>
                <p>A infraestrutura está pronta. A inteligência está treinada. Falta você colocar as oportunidades certas no funil.</p>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Voltar para o Painel</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary">Criar minha máquina de vendas</a>
                @endauth
                <div class="lp-final-note">Sem cartão de crédito · Acesso imediato · Dados protegidos</div>
            </div>
        </section>
    </main>

    <footer class="lp-footer">
        <div class="lp-footer-inner">
            <a href="{{ route('home') }}" class="logo-container" style="padding: 0; margin: 0;">
                <div class="logo-icon" style="width: 32px; height: 32px; border-radius: 10px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width: 17px; height: 17px;">
                        <path d="M4 20V6l8 7 8-7v14" />
                    </svg>
                </div>
                <span class="logo-text" style="font-size: 1.2rem;">MaxLead<span>Pro</span></span>
            </a>

            <p>&copy; {{ date('Y') }} MaxLeadPro · Growth OS · Enterprise AI CRM</p>

            <div class="lp-footer-links">
                <a href="#">Privacidade e LGPD</a>
                <a href="#">Termos de uso</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}">Painel</a>
                @else
                    <a href="{{ route('login') }}">Entrar</a>
                @endauth
            </div>
        </div>
    </footer>
</body>
</html>
