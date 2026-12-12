{{-- Renderizador dinâmico das seções do Playbook por Setor (estrutura-por-setor.json) --}}
@php
    $pbSector = $playbook['sector'];
    $pbSections = $playbook['sections'];
    $waLink = $waLink ?? '#contato';
    $brandName = $c['NOME_EMPRESA'] ?? 'Sua Marca';
    $phone = $c['TELEFONE'] ?? '(11) 99999-0000';
    $email = $c['EMAIL'] ?? 'contato@empresa.com.br';
    $address = $c['ENDERECO'] ?? 'Atendimento presencial e online';
    $regProf = trim((string) ($c['REGISTRO_PROFISSIONAL'] ?? ''));
    $regCons = trim((string) ($c['REGISTRO_CONSELHO'] ?? ''));
    $councilBadge = $regProf !== '' ? $regProf : ($regCons !== '' ? $regCons : ($pbSector['council']['label'] ?? ''));
    $aboutImg = $c['MEDIA_ABOUT_IMAGE'] ?? ($c['ABOUT_IMAGE'] ?? ($c['MEDIA_HERO_IMAGE'] ?? ($c['HERO_IMAGE'] ?? null)));
    $servicesImg = $c['MEDIA_SERVICES_IMAGE'] ?? ($c['SERVICES_IMAGE'] ?? ($c['MEDIA_HERO_IMAGE'] ?? ($c['HERO_IMAGE'] ?? null)));
    $phoneDigits = preg_replace('/\D+/', '', (string) $phone);
    $isDark = ($pbTheme ?? 'light') === 'dark';
@endphp

@foreach($pbSections as $sec)
    @continue($sec['type'] === 'hero')
    <!-- AI-SECTION:{{ $sec['id'] }}:start -->
    <section id="{{ $sec['id'] }}" class="pb-sec pb-sec-{{ $sec['type'] }}" data-section-type="{{ $sec['type'] }}" data-section-order="{{ $sec['order'] }}">
        <div class="pb-wrap">
            @if($sec['type'] === 'dor')
                <div class="pb-head">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Desafios Comuns</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-grid pb-grid-3">
                    @foreach($sec['items'] as $idx => $pain)
                        <article class="pb-card pb-card-pain">
                            <span class="pb-pain-badge">Sinal 0{{ $idx + 1 }}</span>
                            <h3>{{ $pain['titulo'] ?? ($pain['title'] ?? '') }}</h3>
                            <p>{{ $pain['texto'] ?? ($pain['text'] ?? '') }}</p>
                        </article>
                    @endforeach
                </div>

            @elseif($sec['type'] === 'influenciar_dor')
                @php
                    $inf = is_array($sec['items'] ?? null) ? $sec['items'] : [];
                    $sem = is_array($inf['sem_especialista'] ?? null) ? $inf['sem_especialista'] : [];
                    $com = is_array($inf['com_especialista'] ?? null) ? $inf['com_especialista'] : [];
                @endphp
                <div class="pb-head pb-head-center">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · O Custo de Adiar</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-contrast-grid">
                    <div class="pb-contrast-card pb-contrast-bad">
                        <span class="pb-contrast-tag">Sem acompanhamento especializado</span>
                        <ul>
                            @foreach($sem as $row)
                                <li><span class="pb-x">✕</span><span>{{ $row }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="pb-contrast-card pb-contrast-good">
                        <span class="pb-contrast-tag">Com método profissional · {{ $brandName }}</span>
                        <ul>
                            @foreach($com as $row)
                                <li><span class="pb-v">✓</span><span>{{ $row }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @if(!empty($inf['ponte_solucao']))
                    <div class="pb-bridge">
                        <span>{{ $inf['ponte_solucao'] }}</span>
                        <a href="#servicos" class="pb-link" style="margin:0; padding:0;">Ver a solução ↓</a>
                    </div>
                @endif

            @elseif($sec['type'] === 'services_grid')
                <div class="pb-head">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · A Solução ({{ $pbSector['label'] }})</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-grid pb-grid-{{ count($sec['items']) >= 4 ? '4' : '3' }}">
                    @foreach($sec['items'] as $idx => $item)
                        <article class="pb-card {{ $sec['has_media'] ? 'pb-card-visual' : 'pb-card-clean' }}">
                            <div class="pb-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</div>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                            <a href="{{ $waLink }}" class="pb-link">{{ $pbSector['cta_principal'] }} →</a>
                        </article>
                    @endforeach
                </div>
                @if(!empty($sec['extra']['processo']))
                    <div class="pb-steps" style="margin-top:2rem;">
                        @foreach($sec['extra']['processo'] as $idx => $step)
                            <div class="pb-step">
                                <div class="pb-step-n">0{{ $idx + 1 }}</div>
                                <h3>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h3>
                                <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

            @elseif($sec['type'] === 'when_to_seek')
                <div class="pb-head pb-head-center">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Acolhimento</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-grid pb-grid-2">
                    @foreach($sec['items'] as $item)
                        <article class="pb-card pb-card-calm">
                            <span class="pb-dot"></span>
                            <div>
                                <h3>{{ $item['title'] }}</h3>
                                <p>{{ $item['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

            @elseif($sec['type'] === 'portfolio_gallery')
                <div class="pb-head pb-head-split">
                    <div>
                        <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Portfólio & Vitrine</span>
                        <h2>{{ $sec['title'] }}</h2>
                    </div>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-gallery">
                    @foreach($sec['items'] as $idx => $item)
                        <figure class="pb-shot {{ $idx === 0 ? 'pb-shot-wide' : '' }}">
                            @if(!empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                            @else
                                <div class="pb-shot-fallback">{{ $pbSector['label'] }}</div>
                            @endif
                            <figcaption>
                                <span>{{ $item['meta'] }}</span>
                                <strong>{{ $item['title'] }}</strong>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>

            @elseif($sec['type'] === 'property_showcase')
                <div class="pb-head pb-head-split">
                    <div>
                        <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Oportunidades</span>
                        <h2>{{ $sec['title'] }}</h2>
                    </div>
                    <div class="pb-pills">
                        <span class="pb-pill pb-pill-on">Todos</span>
                        <span class="pb-pill">Venda</span>
                        <span class="pb-pill">Locação</span>
                        <span class="pb-pill">Alto Padrão</span>
                    </div>
                </div>
                <div class="pb-grid pb-grid-3">
                    @foreach($sec['items'] as $item)
                        <article class="pb-prop">
                            <div class="pb-prop-media">
                                @if(!empty($item['image']))
                                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                                @endif
                                <span class="pb-prop-tag">{{ $item['tag'] }}</span>
                            </div>
                            <div class="pb-prop-body">
                                <h3>{{ $item['title'] }}</h3>
                                <p>{{ $item['meta'] }}</p>
                                <a href="{{ $waLink }}" class="pb-link">Solicitar ficha e visita →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if(!empty($sec['extra']['owner_capture']))
                    <div class="pb-capture" style="margin-top:1.75rem;">
                        <div>
                            <span class="pb-kicker">Captação de Proprietários</span>
                            <h3 style="margin:0 0 0.4rem; font-family:var(--pb-font-head); font-size:1.45rem;">Quer vender ou alugar seu imóvel com segurança?</h3>
                            <p>Avaliação técnica de mercado, fotos profissionais e assessoria documental completa.</p>
                        </div>
                        <div class="pb-capture-actions">
                            <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">Avaliar meu imóvel</a>
                            <small>{{ $councilBadge }}</small>
                        </div>
                    </div>
                @endif

            @elseif($sec['type'] === 'owner_capture')
                <div class="pb-capture">
                    <div>
                        <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Proprietários</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p>{{ $sec['description'] }}</p>
                    </div>
                    <div class="pb-capture-actions">
                        <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">Avaliar meu imóvel gratuitamente</a>
                        <small>{{ $councilBadge }} · Divulgação qualificada e assessoria jurídica</small>
                    </div>
                </div>

            @elseif($sec['type'] === 'process_steps')
                <div class="pb-head">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Jornada</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-steps">
                    @foreach($sec['items'] as $idx => $step)
                        <div class="pb-step">
                            <div class="pb-step-n">0{{ $idx + 1 }}</div>
                            <h3>{{ $step['titulo'] ?? ($step['title'] ?? 'Etapa '.($idx + 1)) }}</h3>
                            <p>{{ $step['texto'] ?? ($step['text'] ?? '') }}</p>
                        </div>
                    @endforeach
                </div>

            @elseif($sec['type'] === 'differentials' || $sec['type'] === 'insurances_convenios')
                <div class="pb-head">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · {{ $sec['type'] === 'insurances_convenios' ? 'Facilidades' : 'Diferenciais' }}</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-grid pb-grid-{{ count($sec['items']) >= 4 ? '4' : '3' }}">
                    @foreach($sec['items'] as $item)
                        <article class="pb-card pb-card-diff">
                            <div class="pb-check">✓</div>
                            <h3>{{ $item['titulo'] ?? ($item['title'] ?? '') }}</h3>
                            <p>{{ $item['texto'] ?? ($item['text'] ?? '') }}</p>
                        </article>
                    @endforeach
                </div>

            @elseif($sec['type'] === 'educational_articles')
                <div class="pb-head">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Orientação Técnica</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-grid pb-grid-3">
                    @foreach($sec['items'] as $idx => $art)
                        <article class="pb-card pb-card-editorial">
                            <span class="pb-kicker">Guia 0{{ $idx + 1 }}</span>
                            <h3>{{ $art['title'] }}</h3>
                            <p>{{ $art['text'] }}</p>
                        </article>
                    @endforeach
                </div>

            @elseif($sec['type'] === 'about_credentials')
                <div class="pb-about">
                    <div class="pb-about-media">
                        @if($aboutImg)
                            <img src="{{ $aboutImg }}" alt="{{ $brandName }}" loading="lazy">
                        @else
                            <div class="pb-shot-fallback">{{ $brandName }}</div>
                        @endif
                        @if($councilBadge)
                            <div class="pb-council-tag">{{ $councilBadge }}</div>
                        @endif
                    </div>
                    <div class="pb-about-copy">
                        <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Autoridade & Diferenciais</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p class="pb-lead">{{ $c['SOBRE_TITULO'] ?? $brandName }}</p>
                        <p>{{ trim((string) ($c['SOBRE_PARAGRAFO'] ?? '')) ?: (trim((string) ($c['SOBRE_TEXTO'] ?? '')) ?: $sec['description']) }}</p>
                        @if(!empty($sec['extra']['diferenciais']))
                            <div class="pb-diff-mini">
                                @foreach(array_slice($sec['extra']['diferenciais'], 0, 4) as $diff)
                                    <div class="pb-diff-chip">
                                        <strong>✓ {{ $diff['titulo'] ?? ($diff['title'] ?? '') }}</strong>
                                        <span>{{ $diff['texto'] ?? ($diff['text'] ?? '') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if(!empty($pbSector['compliance']))
                            <div class="pb-compliance-box">
                                <strong>Conformidade & Ética:</strong> {{ $pbSector['compliance'] }}
                            </div>
                        @endif
                        <div style="margin-top:1.4rem;">
                            <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                        </div>
                    </div>
                </div>

            @elseif($sec['type'] === 'ethics_trust')
                <div class="pb-head pb-head-center">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Ética & Sigilo (CFP)</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-grid pb-grid-3">
                    @foreach($sec['items'] as $eth)
                        <article class="pb-card pb-card-calm">
                            <span class="pb-dot"></span>
                            <div>
                                <h3>{{ $eth['title'] }}</h3>
                                <p>{{ $eth['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

            @elseif($sec['type'] === 'testimonials')
                <div class="pb-head">
                    <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Prova Social</span>
                    <h2>{{ $sec['title'] }}</h2>
                    <p>{{ $sec['description'] }}</p>
                </div>
                <div class="pb-grid pb-grid-3">
                    @foreach($sec['items'] as $quote)
                        <blockquote class="pb-quote">
                            <div class="pb-stars">★★★★★</div>
                            <p>“{{ $quote['text'] }}”</p>
                            <footer>{{ $quote['author'] }}</footer>
                        </blockquote>
                    @endforeach
                </div>

            @elseif($sec['type'] === 'faq_accordion')
                <div class="pb-faq-layout">
                    <div class="pb-head" style="margin-bottom:0;">
                        <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Dúvidas</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p>{{ $sec['description'] }}</p>
                    </div>
                    <div class="pb-faq-list">
                        @foreach($sec['items'] as $idx => $qa)
                            <details class="pb-faq-item" {{ $idx === 0 ? 'open' : '' }}>
                                <summary>{{ is_array($qa) ? ($qa[0] ?? '') : '' }}</summary>
                                <p>{{ is_array($qa) ? ($qa[1] ?? '') : '' }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>

            @elseif($sec['type'] === 'briefing_form')
                <div class="pb-briefing">
                    <div>
                        <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Briefing de Projeto</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p>{{ $sec['description'] }}</p>
                        <p style="margin-top:0.8rem;"><strong>{{ $address }}</strong><br>{{ $phone }} · {{ $email }}</p>
                    </div>
                    <form class="pb-form" onsubmit="return window.__pbSubmitBriefing ? window.__pbSubmitBriefing(event, this, '{{ $waLink }}') : (event.preventDefault(), window.open('{{ $waLink }}', '_blank', 'noopener'));">
                        <input type="text" placeholder="Seu nome" required>
                        <input type="text" placeholder="Tipo de projeto (Residencial, Reforma, Comercial)" required>
                        <input type="text" placeholder="Metragem aproximada e cidade/bairro">
                        <button type="submit" class="pb-btn pb-btn-primary" style="width:100%; justify-content:center;">{{ $pbSector['cta_final'] }}</button>
                    </form>
                </div>

            @elseif($sec['type'] === 'map_location')
                <div class="pb-cta-box">
                    <div>
                        <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Localização & Agendamento</span>
                        <h2>{{ $sec['title'] }}</h2>
                        <p>{{ $address }} · {{ $phone }}</p>
                        <p style="margin-top:0.4rem; opacity:0.8;">{{ $sec['description'] }}</p>
                    </div>
                    <div class="pb-cta-actions">
                        <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_final'] }}</a>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" class="pb-btn pb-btn-ghost">Abrir no Google Maps</a>
                    </div>
                </div>

            @else
                <div class="pb-cta-box">
                    <div>
                        <span class="pb-kicker">{{ str_pad((string) $sec['order'], 2, '0', STR_PAD_LEFT) }} · Próximo Passo</span>
                        <h2>{{ $pbSector['cta_final'] }}</h2>
                        <p>{{ $pbSector['objetivo_conversao'] ?: $sec['description'] }}</p>
                    </div>
                    <div class="pb-cta-actions">
                        <a href="{{ $waLink }}" class="pb-btn pb-btn-primary">{{ $pbSector['cta_principal'] }}</a>
                        @if($phoneDigits !== '')
                            <a href="tel:{{ $phoneDigits }}" class="pb-btn pb-btn-ghost">{{ $phone }}</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>
    <!-- AI-SECTION:{{ $sec['id'] }}:end -->
@endforeach

@include('gerador-template.partials.playbook-intrinsic', ['waLink' => $waLink, 'brand' => $brandName])
