@extends('layouts.admin')

@section('title', 'Painel Executivo')
@section('header_title', 'Painel Executivo')
@section('header_subtitle', 'Pulso da operação, prioridades comerciais e próximos movimentos em uma única tela.')

@section('content')
    @php
        $currentUser = auth()->user();
        $firstName = explode(' ', trim($currentUser->name ?? 'Operador'))[0] ?? 'Operador';
        $totalLeads = max(0, (int) ($stats['total_leads'] ?? 0));
        $leadsToday = max(0, (int) ($stats['leads_today'] ?? 0));
        $closedClients = max(0, (int) ($stats['closed_clients'] ?? 0));
        $activeContracts = max(0, (int) ($stats['active_contracts'] ?? 0));
        $mrr = (float) ($stats['mrr'] ?? 0);
        $arr = $mrr * 12;
        $pipeline = (float) ($stats['pipeline_value'] ?? 0);
        $ticket = (float) ($stats['avg_ticket'] ?? 0);
        $avgScore = max(0, min(100, (int) ($stats['avg_score'] ?? 0)));
        $duplicates = max(0, (int) ($stats['duplicates_groups'] ?? 0));
        $withPhone = max(0, (int) ($stats['with_phone'] ?? 0));
        $withEmail = max(0, (int) ($stats['with_email'] ?? 0));
        $totalPages = max(0, (int) ($stats['total_pages'] ?? 0));
        $leadsWithPages = max(0, (int) ($stats['leads_with_pages'] ?? 0));
        $modelsCount = max(0, (int) ($stats['models_count'] ?? 0));
        $activeTemplates = max(0, (int) ($stats['active_templates'] ?? 0));
        $totalTemplates = max(0, (int) ($stats['total_templates'] ?? 0));
        $templateUses = max(0, (int) ($stats['template_uses'] ?? 0));
        $totalSearches = max(0, (int) ($stats['total_searches'] ?? 0));

        $denominator = max(1, $totalLeads);
        $conversion = (int) round(($closedClients / $denominator) * 100);
        $pageCoverage = (int) round(($leadsWithPages / $denominator) * 100);
        $contactCoverage = (int) round(($withPhone / $denominator) * 100);
        $clientCoverage = (int) round(($activeContracts / max(1, $closedClients)) * 100);
        $templateCoverage = (int) round(($activeTemplates / max(1, $totalTemplates)) * 100);
        $modelCoverage = min(100, $modelsCount * 9);

        $stageDefinitions = [
            'sem_contato' => ['label' => 'Sem contato', 'color' => '#9D8D7D'],
            'contato_inicial' => ['label' => 'Contato inicial', 'color' => '#B99C7E'],
            'respondeu' => ['label' => 'Respondeu', 'color' => '#D0A56B'],
            'processando' => ['label' => 'Processando', 'color' => '#DEA45C'],
            'interesse' => ['label' => 'Interesse', 'color' => '#D98E5F'],
            'proposta_enviada' => ['label' => 'Proposta enviada', 'color' => '#C8794A'],
            'fechado' => ['label' => 'Fechado', 'color' => '#86B08A'],
        ];

        $prospecting = $stats['prospecting'] ?? [];
        $funnelStages = [];
        foreach ($stageDefinitions as $key => $definition) {
            $funnelStages[$key] = array_merge($definition, [
                'count' => max(0, (int) ($prospecting[$key] ?? 0)),
            ]);
        }
        $funnelTotal = array_sum(array_column($funnelStages, 'count'));
        $funnelMax = max(1, max(array_column($funnelStages, 'count')));

        $awarenessCounts = $stats['awareness'] ?? [];
        $awarenessTotal = array_sum(array_map('intval', array_values($awarenessCounts)));
        $awarenessSegments = [];
        $awarenessAccum = 0;
        foreach ($awarenessMeta as $key => $meta) {
            $count = max(0, (int) ($awarenessCounts[$key] ?? 0));
            if ($awarenessTotal > 0 && $count > 0) {
                $start = $awarenessAccum;
                $awarenessAccum += ($count / $awarenessTotal) * 100;
                $awarenessSegments[] = $meta['color'] . ' ' . round($start, 2) . '% ' . round($awarenessAccum, 2) . '%';
            }
        }
        $donutBackground = $awarenessSegments
            ? 'conic-gradient(' . implode(', ', $awarenessSegments) . ')'
            : 'conic-gradient(rgba(235, 216, 192, 0.12) 0 100%)';

        $now = now()->timezone('America/Sao_Paulo');
        $dateLabel = $now->locale('pt_BR')->translatedFormat('l, d \d\e F');
        $hour = (int) $now->format('H');
        $greeting = $hour < 12 ? 'Bom dia' : ($hour < 18 ? 'Boa tarde' : 'Boa noite');

        if ($duplicates > 0) {
            $nextFocus = 'limpar duplicatas e proteger a integridade da base';
        } elseif ($leadsWithPages < $totalLeads) {
            $nextFocus = 'gerar presença digital para os leads que ainda não têm página';
        } elseif (($funnelStages['proposta_enviada']['count'] ?? 0) > 0) {
            $nextFocus = 'fechar as propostas que já estão na mesa';
        } elseif ($funnelStages['sem_contato']['count'] > 0) {
            $nextFocus = 'transformar contatos frios em conversas qualificadas';
        } else {
            $nextFocus = 'alimentar o funil com novas oportunidades cirúrgicas';
        }

        $tierMeta = \App\Services\LeadIntelligenceService::TIER_META;
        $priorityLeads = collect($topRankedLeads)->take(6);
        $activities = collect($recentActivities ?? [])->take(5);
        $pages = collect($recentPages)->take(4);
    @endphp

    <div class="page-stack">
        <!-- Hero / Pulse -->
        <section class="dash-hero">
            <div class="dash-hero-main">
                <span class="dash-eyebrow">{{ $dateLabel }} · Operação ao vivo</span>
                <h2 class="dash-title">{{ $greeting }}, {{ $firstName }}.<br><em>A operação está em movimento.</em></h2>
                <p class="dash-sub">
                    Você tem <strong style="color: var(--text-primary);">{{ $totalLeads }}</strong> leads na base,
                    <strong style="color: var(--text-primary);">{{ $leadsToday }}</strong> novos hoje e
                    <strong style="color: var(--text-primary);">{{ $activeContracts }}</strong> contratos ativos.
                    O próximo movimento é {{ $nextFocus }}.
                </p>

                <div class="dash-actions">
                    <a href="{{ route('admin.prospecting') }}" class="btn btn-primary">
                        <i class="fas fa-columns"></i> Trabalhar o funil
                    </a>
                    <a href="{{ route('admin.capture') }}" class="btn btn-secondary">
                        <i class="fas fa-satellite-dish"></i> Nova captação
                    </a>
                    <a href="{{ route('admin.page-generator') }}" class="btn btn-ghost">
                        <i class="fas fa-wand-magic-sparkles"></i> Gerar página
                    </a>
                </div>
            </div>

            <aside class="dash-pulse">
                <span class="pulse-label">Pulso da operação</span>
                <div class="pulse-ring" style="--pulse: {{ $avgScore }};">
                    <div class="pulse-ring-inner">
                        <strong>{{ $avgScore }}</strong>
                        <span>score médio</span>
                    </div>
                </div>
                <div class="pulse-rows">
                    <div class="pulse-row">
                        <span>Conversão da base</span>
                        <strong>{{ $conversion }}%</strong>
                    </div>
                    <div class="pulse-row">
                        <span>Cobertura de páginas</span>
                        <strong>{{ $pageCoverage }}%</strong>
                    </div>
                    <div class="pulse-row">
                        <span>Duplicatas</span>
                        <strong style="color: {{ $duplicates > 0 ? 'var(--warning)' : 'var(--success)' }};">{{ $duplicates > 0 ? $duplicates . ' grupos' : 'Base limpa' }}</strong>
                    </div>
                </div>
            </aside>
        </section>

        <!-- 5 Pillars -->
        <section class="metric-grid">
            <a href="{{ route('admin.financial') }}" class="metric-card">
                <div class="metric-top">
                    <span class="metric-icon" style="background: var(--success-soft); color: var(--success);"><i class="fas fa-handshake"></i></span>
                    <span class="metric-trend">{{ $activeContracts }} ativos</span>
                </div>
                <div class="metric-label">Clientes</div>
                <div class="metric-value">{{ $closedClients }}</div>
                <div class="metric-meta">MRR R$ {{ number_format($mrr, 2, ',', '.') }} · {{ $activeContracts }} contratos ativos</div>
                <div class="metric-progress"><span style="width: {{ $clientCoverage }}%;"></span></div>
            </a>

            <a href="{{ route('admin.page-generator.generated') }}" class="metric-card">
                <div class="metric-top">
                    <span class="metric-icon" style="background: var(--primary-soft); color: var(--accent);"><i class="fas fa-globe"></i></span>
                    <span class="metric-trend">{{ $pageCoverage }}% cobertura</span>
                </div>
                <div class="metric-label">Páginas geradas</div>
                <div class="metric-value">{{ $totalPages }}</div>
                <div class="metric-meta">{{ $leadsWithPages }} de {{ $totalLeads }} leads com LP</div>
                <div class="metric-progress"><span style="width: {{ $pageCoverage }}%;"></span></div>
            </a>

            <a href="{{ route('admin.templates') }}" class="metric-card">
                <div class="metric-top">
                    <span class="metric-icon" style="background: var(--accent-soft); color: var(--accent);"><i class="fas fa-layer-group"></i></span>
                    <span class="metric-trend">catálogo</span>
                </div>
                <div class="metric-label">Modelos de LP</div>
                <div class="metric-value">{{ $modelsCount }}</div>
                <div class="metric-meta">Modelos prontos para preenchimento dinâmico</div>
                <div class="metric-progress"><span style="width: {{ $modelCoverage }}%;"></span></div>
            </a>

            <a href="{{ route('admin.leads') }}" class="metric-card">
                <div class="metric-top">
                    <span class="metric-icon" style="background: var(--info-soft); color: var(--info);"><i class="fas fa-address-book"></i></span>
                    <span class="metric-trend">{{ $withPhone + $withEmail }} acionáveis</span>
                </div>
                <div class="metric-label">Contatos na base</div>
                <div class="metric-value">{{ $totalLeads }}</div>
                <div class="metric-meta">{{ $withPhone }} fones · {{ $withEmail }} e-mails · {{ $totalSearches }} buscas</div>
                <div class="metric-progress"><span style="width: {{ $contactCoverage }}%;"></span></div>
            </a>

            <a href="{{ route('admin.messages') }}" class="metric-card">
                <div class="metric-top">
                    <span class="metric-icon" style="background: var(--warning-soft); color: var(--warning);"><i class="fab fa-whatsapp"></i></span>
                    <span class="metric-trend">{{ $templateUses }} disparos</span>
                </div>
                <div class="metric-label">Templates WhatsApp</div>
                <div class="metric-value">{{ $activeTemplates }}</div>
                <div class="metric-meta">{{ $totalTemplates }} cadastrados · {{ $activeTemplates }} ativos</div>
                <div class="metric-progress"><span style="width: {{ $templateCoverage }}%;"></span></div>
            </a>
        </section>

        <!-- Funnel + Awareness -->
        <section class="dash-grid-2">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h3 class="panel-title"><i class="fas fa-filter"></i> Funil comercial</h3>
                        <p class="panel-sub">Distribuição atual dos leads pelas sete fases da operação.</p>
                    </div>
                    <a href="{{ route('admin.prospecting') }}" class="panel-link">Abrir kanban <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="funnel-board">
                    @foreach($funnelStages as $stage)
                        <div class="funnel-stage">
                            <div class="funnel-label">
                                <span class="funnel-dot" style="background: {{ $stage['color'] }}; color: {{ $stage['color'] }};"></span>
                                {{ $stage['label'] }}
                            </div>
                            <div class="funnel-bar">
                                <span style="width: {{ (int) round(($stage['count'] / $funnelMax) * 100) }}%; background: {{ $stage['color'] }};"></span>
                            </div>
                            <div class="funnel-count">{{ $stage['count'] }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="funnel-foot">
                    <span><strong>{{ $funnelTotal }}</strong> leads no funil</span>
                    <span><strong>{{ $funnelStages['fechado']['count'] }}</strong> fechados · <strong>{{ $conversion }}%</strong> de conversão</span>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h3 class="panel-title"><i class="fas fa-layer-group"></i> Consciência do lead</h3>
                        <p class="panel-sub">Maturidade digital e comercial da base.</p>
                    </div>
                    <a href="{{ route('admin.leads') }}" class="panel-link">Filtrar <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="donut-wrap">
                    <div class="donut" style="background: {{ $donutBackground }};">
                        <div class="donut-center">
                            <strong>{{ $awarenessTotal }}</strong>
                            <span>leads classificados</span>
                        </div>
                    </div>

                    <div class="legend">
                        @foreach($awarenessMeta as $key => $meta)
                            <a href="{{ route('admin.leads', ['awareness_level' => $key]) }}" class="legend-item">
                                <span class="legend-swatch" style="background: {{ $meta['color'] }};"></span>
                                {{ $meta['short'] ?? $meta['label'] }}
                                <span class="legend-value">{{ (int) ($awarenessCounts[$key] ?? 0) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Priority queue + Revenue -->
        <section class="dash-grid-3">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h3 class="panel-title"><i class="fas fa-ranking-star"></i> Fila prioritária</h3>
                        <p class="panel-sub">Maior score, maior oportunidade. Clique para abrir o painel do lead.</p>
                    </div>
                    <a href="{{ route('admin.leads') }}" class="panel-link">Ver todos <i class="fas fa-arrow-right"></i></a>
                </div>

                @if($priorityLeads->isNotEmpty())
                    <div class="priority-list">
                        @foreach($priorityLeads as $lead)
                            @php
                                $initials = collect(preg_split('/\s+/', trim($lead->name ?? '')))
                                    ->filter()
                                    ->map(fn ($word) => mb_substr($word, 0, 1))
                                    ->take(2)
                                    ->implode('');
                                $leadTier = $lead->priority_tier;
                                $leadTierMeta = $leadTier ? ($tierMeta[$leadTier] ?? null) : null;
                            @endphp
                            <button type="button" class="priority-item" onclick="openUnifiedPanel({{ $lead->id }})" title="Abrir painel de {{ $lead->name }}">
                                <span class="priority-avatar">{{ mb_strtoupper($initials) }}</span>
                                <span class="priority-copy">
                                    <strong>{{ $lead->name }}</strong>
                                    <span>{{ $lead->niche ?: 'Sem nicho' }} · {{ $lead->city ?: 'Cidade não informada' }}</span>
                                </span>
                                @if($leadTierMeta)
                                    <span class="priority-tier" style="color: {{ $leadTierMeta['color'] }}; background: {{ $leadTierMeta['bg'] }};">{{ $leadTier }}</span>
                                @endif
                                <span class="priority-score">
                                    <strong>{{ (int) $lead->profile_score }}</strong>
                                    <span>score</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-satellite-dish"></i>
                        Nenhum lead na base ainda. Comece captando um nicho cirúrgico.
                    </div>
                @endif
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h3 class="panel-title"><i class="fas fa-file-invoice-dollar"></i> Receita & contratos</h3>
                        <p class="panel-sub">Saúde financeira da operação.</p>
                    </div>
                    <a href="{{ route('admin.financial') }}" class="panel-link">Abrir <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="revenue-grid">
                    <div class="revenue-item">
                        <span>MRR ativo</span>
                        <strong>R$ {{ number_format($mrr, 2, ',', '.') }}</strong>
                    </div>
                    <div class="revenue-item">
                        <span>ARR projetado</span>
                        <strong>R$ {{ number_format($arr, 2, ',', '.') }}</strong>
                    </div>
                    <div class="revenue-item">
                        <span>Pipeline em proposta</span>
                        <strong>R$ {{ number_format($pipeline, 2, ',', '.') }}</strong>
                    </div>
                    <div class="revenue-item">
                        <span>Ticket médio</span>
                        <strong>R$ {{ number_format($ticket, 2, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="revenue-foot">
                    <span><strong>{{ $activeContracts }}</strong> contratos ativos</span>
                    @if($duplicates > 0)
                        <a href="{{ route('admin.leads') }}#duplicatesPanel" class="badge badge-warning">{{ $duplicates }} grupos de duplicatas</a>
                    @else
                        <span class="badge badge-success">Base limpa</span>
                    @endif
                </div>
            </div>
        </section>

        <!-- Pages + Activity -->
        <section class="dash-grid-3">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h3 class="panel-title"><i class="fas fa-globe"></i> Páginas recentes</h3>
                        <p class="panel-sub">Últimas presenças digitais criadas para os leads.</p>
                    </div>
                    <a href="{{ route('admin.page-generator.generated') }}" class="panel-link">Ver biblioteca <i class="fas fa-arrow-right"></i></a>
                </div>

                @if($pages->isNotEmpty())
                    <div class="pages-mini-grid">
                        @foreach($pages as $page)
                            <a href="{{ route('admin.page-generator.preview', $page->id) }}" target="_blank" class="page-mini">
                                <span class="page-mini-thumb">{{ mb_strtoupper(mb_substr($page->lead->name ?? 'LP', 0, 1)) }}</span>
                                <span class="page-mini-copy">
                                    <strong>{{ $page->lead->name ?? 'Página sem lead' }}</strong>
                                    <span>{{ $page->template_name }} · {{ $page->updated_at?->diffForHumans() }}</span>
                                </span>
                                <i class="fas fa-arrow-up-right-from-square"></i>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-wand-magic-sparkles"></i>
                        Nenhuma página gerada ainda. Use o Estúdio de Páginas para criar a primeira.
                    </div>
                @endif

                @if(!empty($availableModels))
                    <div class="model-chips">
                        @foreach(collect($availableModels)->take(6) as $slug => $model)
                            <span class="badge badge-neutral">{{ $model['name'] ?? $slug }}</span>
                        @endforeach
                        @if(count($availableModels) > 6)
                            <span class="badge badge-primary">+{{ count($availableModels) - 6 }}</span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h3 class="panel-title"><i class="fas fa-clock-rotate-left"></i> Atividade recente</h3>
                        <p class="panel-sub">O que aconteceu por último na operação.</p>
                    </div>
                    <a href="{{ route('admin.prospecting.history') }}" class="panel-link">Histórico <i class="fas fa-arrow-right"></i></a>
                </div>

                @if($activities->isNotEmpty())
                    <div class="timeline">
                        @foreach($activities as $activity)
                            <div class="timeline-item">
                                <strong>{{ $activity->lead->name ?? 'Lead removido' }}</strong>
                                <span>{{ $activity->description }}</span>
                                <small>{{ $activity->created_at?->diffForHumans() }}</small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-clock"></i>
                        Sem atividades registradas. Mova um card no funil para começar a construir o histórico.
                    </div>
                @endif
            </div>
        </section>

        <!-- Quick actions -->
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h3 class="panel-title"><i class="fas fa-bolt"></i> Próximos movimentos</h3>
                    <p class="panel-sub">Atalhos para as ações que mais movem a receita.</p>
                </div>
            </div>

            <div class="quick-grid">
                <a href="{{ route('admin.capture') }}" class="quick-card">
                    <span class="quick-icon"><i class="fas fa-satellite-dish"></i></span>
                    <strong>Captar novos leads</strong>
                    <span>Varra um nicho, enriqueça contatos e alimente a base com score.</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="{{ route('admin.page-generator') }}" class="quick-card">
                    <span class="quick-icon"><i class="fas fa-wand-magic-sparkles"></i></span>
                    <strong>Gerar presença digital</strong>
                    <span>Crie uma prévia real do novo site do cliente em segundos.</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="{{ route('admin.prospecting') }}" class="quick-card">
                    <span class="quick-icon"><i class="fas fa-columns"></i></span>
                    <strong>Trabalhar o funil</strong>
                    <span>Abra o kanban, dispare a abordagem certa e avance as etapas.</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="{{ route('admin.training') }}" class="quick-card">
                    <span class="quick-icon"><i class="fas fa-graduation-cap"></i></span>
                    <strong>Evoluir no treinamento</strong>
                    <span>Ganhe XP, suba de patente e domine o método comercial.</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </section>
    </div>
@endsection
