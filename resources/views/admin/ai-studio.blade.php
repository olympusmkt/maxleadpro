@extends('layouts.admin')

@section('title', 'MaxLead AI Studio')
@section('header_title', 'MaxLead AI Studio')
@section('header_subtitle', 'Selecione o cliente, escolha o modelo base e o estilo por skill com prévia ao vivo e gere a página com transparência total.')

@section('header_actions')
    <a href="{{ route('admin.ai-studio.models-compare') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-columns"></i> Comparar Modelos por Skill
    </a>
    <span id="aiStatusBadge" class="badge {{ $settings['configured'] ? 'badge-success' : 'badge-danger' }}" style="display:inline-flex; align-items:center; gap:6px;">
        <i class="fas {{ $settings['configured'] ? 'fa-circle-check' : 'fa-triangle-exclamation' }}"></i>
        {{ $settings['configured'] ? 'IA conectada' : 'IA não configurada' }}
    </span>
    @if($isAdmin)
        <button type="button" class="btn btn-secondary btn-sm" onclick="openAiSettings()">
            <i class="fas fa-gear"></i> Configurar IA
        </button>
    @endif
@endsection

@section('styles')
    @include('admin.partials.ai-studio.styles')
@endsection

@section('content')
@php
    $officialStyleSlugs = [
        'estilo-editorial',
        'estilo-cinematografico',
        'estilo-scroll-craft',
        'estilo-mouse-scrub',
        'estilo-motionsites',
        'estilo-gsap',
    ];

    $officialStyles = [];
    foreach ($officialStyleSlugs as $slug) {
        if (isset($templates[$slug])) {
            $officialStyles[$slug] = $templates[$slug];
        }
    }

    $baseModels = [];
    foreach ($templates as $slug => $tpl) {
        if (isset($officialStyles[$slug])) {
            continue;
        }
        $baseModels[$slug] = $tpl;
    }

    // Coloca Premium Cinematográfico e Editorial Premium no topo para fácil acesso
    $priorityOrder = ['template-base', 'template-cinematic', 'template-corporate', 'template-conversion', 'template-clinic-trust', 'template-pricing-local', 'template-pricing-pro', 'template-lead-express', 'template-restaurant-menu', 'phantom-x9', 'lf-resolve'];
    uksort($baseModels, function ($a, $b) use ($priorityOrder, $baseModels) {
        $ia = array_search($a, $priorityOrder, true);
        $ib = array_search($b, $priorityOrder, true);
        if ($ia !== false && $ib !== false) return $ia <=> $ib;
        if ($ia !== false) return -1;
        if ($ib !== false) return 1;
        $ca = !empty($baseModels[$a]['custom']) ? 0 : 1;
        $cb = !empty($baseModels[$b]['custom']) ? 0 : 1;
        if ($ca !== $cb) return $ca <=> $cb;
        return strcmp($baseModels[$a]['name'] ?? $a, $baseModels[$b]['name'] ?? $b);
    });

    $niches = collect($pageOptions)->pluck('niche')->filter()->unique()->sort()->values();
@endphp

<div class="ais-root">
    {{-- Barra superior do Hub + Modo --}}
    <div class="ais-topbar">
        <nav class="ais-hub-tabs" aria-label="Áreas do AI Studio">
            <button type="button" class="ais-hub-tab ai-hub-tab active" data-hub="chat" onclick="setHub('chat')">
                <i class="fas fa-wand-magic-sparkles"></i><span>Estúdio Guiado</span>
            </button>
            @if($isAdmin)
                <button type="button" class="ais-hub-tab ai-hub-tab" data-hub="diagnostics" onclick="setHub('diagnostics')">
                    <i class="fas fa-stethoscope"></i><span>Diagnóstico</span>
                </button>
            @endif
            <button type="button" class="ais-hub-tab ai-hub-tab" data-hub="models" onclick="setHub('models')">
                <i class="fas fa-layer-group"></i><span>Catálogo de Modelos</span>
            </button>
            <button type="button" class="ais-hub-tab ai-hub-tab" data-hub="logs" onclick="setHub('logs')">
                <i class="fas fa-chart-line"></i><span>Logs &amp; Custos</span>
            </button>
        </nav>

        <div class="ais-topbar-right">
            <div class="ais-mode-seg" role="group" aria-label="Modo de edição">
                <button type="button" class="ais-mode-btn active" id="modePage" onclick="setMode('page')">
                    <i class="fas fa-file-lines"></i> Página do Cliente
                </button>
                <button type="button" class="ais-mode-btn" id="modeApp" onclick="setMode('app')" {{ $isAdmin ? '' : 'disabled title="Somente administradores"' }}>
                    <i class="fas fa-code"></i> Código da App
                </button>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" onclick="newConversation()">
                <i class="fas fa-plus"></i> Nova conversa
            </button>
        </div>
    </div>

    {{-- =====================================================================
         ABA 1: ESTÚDIO GUIADO (4 ETAPAS + PALCO DE PRÉVIA AO VIVO)
         ===================================================================== --}}
    <div id="hubPaneChat" class="ai-hub-pane active">

        {{-- Trilha horizontal em 4 Etapas (visível no modo Página) --}}
        <div class="ais-pipeline" id="aisPipeline" aria-label="Etapas de criação">
            <button type="button" class="ais-step-tab is-active" id="stepTab1" onclick="goToStep(1)">
                <span class="ais-step-num" id="stepNum1">1</span>
                <span class="ais-step-meta">
                    <span class="ais-step-kicker">Etapa 1 · Cliente &amp; Página</span>
                    <span class="ais-step-value" id="stepVal1">Selecionar cliente...</span>
                    <span class="ais-step-sub" id="stepSub1">Escolha uma página existente ou lead</span>
                </span>
            </button>

            <button type="button" class="ais-step-tab" id="stepTab2" onclick="goToStep(2)">
                <span class="ais-step-num" id="stepNum2">2</span>
                <span class="ais-step-meta">
                    <span class="ais-step-kicker">Etapa 2 · Modelo Base</span>
                    <span class="ais-step-value" id="stepVal2">Editorial Premium</span>
                    <span class="ais-step-sub" id="stepSub2">Estrutura base do site</span>
                </span>
            </button>

            <button type="button" class="ais-step-tab" id="stepTab3" onclick="goToStep(3)">
                <span class="ais-step-num" id="stepNum3">3</span>
                <span class="ais-step-meta">
                    <span class="ais-step-kicker">Etapa 3 · Estilo (Skill)</span>
                    <span class="ais-step-value" id="stepVal3">Usar Modelo Base</span>
                    <span class="ais-step-sub" id="stepSub3">Defina estilo oficial e skills IA</span>
                </span>
            </button>

            <button type="button" class="ais-step-tab" id="stepTab4" onclick="goToStep(4)">
                <span class="ais-step-num" id="stepNum4">4</span>
                <span class="ais-step-meta">
                    <span class="ais-step-kicker">Etapa 4 · Gerar &amp; Refinar</span>
                    <span class="ais-step-value" id="stepVal4">Revisar e gerar página</span>
                    <span class="ais-step-sub" id="stepSub4">Aplicar seletores + Assistente IA</span>
                </span>
            </button>
        </div>

        {{-- WORKSPACE MODO PÁGINA: Coluna Esquerda (Etapas) + Coluna Direita (Palco de Prévia ao Vivo) --}}
        <div class="ais-workspace" id="aisPageWorkspace">
            {{-- COLUNA ESQUERDA: CONSTRUTOR POR ETAPAS --}}
            <section class="ais-panel">
                {{-- Select oculto sincronizado para compatibilidade --}}
                <select id="pageSelect" style="display:none;" onchange="setPage(this.value)">
                    <option value="">Selecione uma página...</option>
                    @foreach($pageOptions as $page)
                        <option value="{{ $page['id'] }}">{{ $page['name'] }} · {{ $page['template_name'] }}</option>
                    @endforeach
                </select>
                <select id="modelSelect" style="display:none;" onchange="chooseBaseModel(this.value)">
                    @foreach($templates as $key => $tpl)
                        <option value="{{ $key }}">{{ $tpl['name'] }}</option>
                    @endforeach
                </select>

                {{-- ================= ETAPA 1: CLIENTE & PÁGINA ================= --}}
                <div class="ais-step-view active" id="stepView1">
                    <div class="ais-panel-head">
                        <div>
                            <span class="ais-panel-kicker"><i class="fas fa-user-check"></i> Etapa 1 de 4</span>
                            <h2 class="ais-panel-title">Escolha o Cliente ou Página Existente</h2>
                            <p class="ais-panel-desc">Clique em qualquer cliente abaixo para carregar imediatamente a prévia da página atual ao lado e inspecionar dados e site antigo.</p>
                        </div>
                        <span class="badge badge-neutral" id="clientCountBadge">{{ count($pageOptions) }} páginas</span>
                    </div>

                    <div class="ais-panel-body">
                        <div class="ais-step-guide">
                            <i class="fas fa-circle-info"></i>
                            <span><strong>Passo 1:</strong> Selecione uma página existente para editar ou um lead sem página para criar do zero. A prévia fiel (1440px / 768px / 390px) aparece à direita.</span>
                        </div>
                        <div class="ais-filter-row">
                            <div class="ais-search-wrap">
                                <i class="fas fa-magnifying-glass"></i>
                                <input type="text" id="clientSearchInput" class="ais-search-input" placeholder="Buscar cliente, nicho ou modelo..." oninput="renderClientCards()">
                            </div>
                            <select id="clientNicheFilter" class="form-select" style="width:auto; min-width:140px; font-size:0.78rem;" onchange="renderClientCards()">
                                <option value="">Todos os nichos</option>
                                @foreach($niches as $niche)
                                    <option value="{{ $niche }}">{{ $niche }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="ais-pill-group">
                            <button type="button" class="ais-filter-pill active" data-client-tab="existing" onclick="setClientListTab('existing')">
                                <i class="fas fa-globe"></i> Páginas existentes ({{ count($pageOptions) }})
                            </button>
                            <button type="button" class="ais-filter-pill" data-client-tab="leads" onclick="setClientListTab('leads')">
                                <i class="fas fa-user-plus"></i> Leads sem página ({{ count($leadsWithoutPage ?? []) }})
                            </button>
                        </div>

                        <div class="ais-client-list" id="aisClientList">
                            {{-- Renderizado via JS + fallback SSR com nomes para acessibilidade/testes --}}
                            @forelse($pageOptions as $page)
                                <button type="button" class="ais-client-card" data-page-id="{{ $page['id'] }}" onclick="selectExistingPage({{ $page['id'] }})">
                                    <div class="ais-client-avatar" style="background: {{ $page['accent'] }};">
                                        {{ mb_strtoupper(mb_substr($page['name'], 0, 1, 'UTF-8'), 'UTF-8') }}
                                    </div>
                                    <div class="ais-client-info">
                                        <div class="ais-client-name">
                                            <span>{{ $page['name'] }}</span>
                                            @if(!empty($page['niche']))
                                                <span class="badge badge-neutral" style="font-size:0.58rem;">{{ $page['niche'] }}</span>
                                            @endif
                                        </div>
                                        <div class="ais-client-sub">
                                            <span><i class="fas fa-layer-group"></i> {{ $page['template_name'] }}</span>
                                            @if(!empty($page['website']))
                                                <span>· Site antigo: {{ parse_url($page['website'], PHP_URL_HOST) ?: $page['website'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="ais-client-right">
                                        <span class="ais-completion-pill {{ ($page['gap_completion'] ?? 0) >= 80 ? 'is-good' : 'is-warn' }}">
                                            {{ $page['gap_completion'] ?? 0 }}% dados
                                        </span>
                                    </div>
                                </button>
                            @empty
                                <div class="ai-empty">Nenhuma página gerada ainda. Selecione um lead na aba “Leads sem página”.</div>
                            @endforelse
                        </div>

                        {{-- Barra rápida do cliente selecionado --}}
                        <div id="selectedClientQuickBar" style="display:none; padding:0.7rem 0.85rem; border-radius:10px; background:rgba(200,121,74,0.08); border:1px solid rgba(200,121,74,0.28);">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; flex-wrap:wrap; margin-bottom:0.45rem;">
                                <strong id="selectedClientTitle" style="font-size:0.84rem; color:#FFF;">Cliente</strong>
                                <span id="gapScore" class="badge badge-neutral" style="font-size:0.65rem;">—</span>
                            </div>
                            <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                                <a href="#" id="oldSiteLink" target="_blank" class="btn btn-secondary btn-sm" style="display:none;">
                                    <i class="fas fa-globe"></i> Site antigo
                                </a>
                                <button type="button" class="btn btn-secondary btn-sm" id="gapFillBtn" onclick="openGapModal()" disabled>
                                    <i class="fas fa-pen"></i> Completar dados
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" id="saveTemplateBtn" style="display:none;" onclick="saveCurrentPageAsTemplate()">
                                    <i class="fas fa-bookmark"></i> Salvar modelo
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" id="editTemplateBtn" style="display:none;" onclick="editTemplateFile()">
                                    <i class="fas fa-code"></i> Editar Blade
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="ais-panel-foot">
                        <span style="font-size:0.72rem; color:var(--text-muted);" id="step1Hint">Selecione um cliente para avançar.</span>
                        <button type="button" class="btn btn-primary btn-sm" onclick="goToStep(2)">
                            Próxima etapa: Modelo Base <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                {{-- ================= ETAPA 2: MODELO BASE ================= --}}
                <div class="ais-step-view" id="stepView2">
                    <div class="ais-panel-head">
                        <div>
                            <span class="ais-panel-kicker"><i class="fas fa-layer-group"></i> Etapa 2 de 4 · Modelo do site</span>
                            <h2 class="ais-panel-title">Escolha o Modelo Base</h2>
                            <p class="ais-panel-desc">Selecione a estrutura base que será aplicada à página. Cada clique atualiza instantaneamente a prévia ao vivo ao lado no setor do cliente.</p>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm" onclick="openModelModal()" title="Ver catálogo expandido">
                            <i class="fas fa-table-cells-large"></i> Catálogo
                        </button>
                    </div>

                    <div class="ais-panel-body">
                        <div class="ais-step-guide">
                            <i class="fas fa-layer-group"></i>
                            <span><strong>Passo 2:</strong> Escolha a estrutura base do site. Alterne <strong>Desktop / Tablet / Mobile</strong> no palco ao lado para inspecionar o resultado real sem distorções.</span>
                        </div>
                        <div class="ais-filter-row">
                            <div class="ais-search-wrap">
                                <i class="fas fa-magnifying-glass"></i>
                                <input type="text" id="baseModelSearch" class="ais-search-input" placeholder="Filtrar modelo base..." oninput="filterBaseModels()">
                            </div>
                            <select id="previewSectorSelect" class="form-select" style="width:auto; min-width:145px; font-size:0.76rem;" onchange="setPreviewSector(this.value)" title="Setor usado na prévia">
                                @foreach(($playbookSectors ?? []) as $sec)
                                    <option value="{{ $sec['slug'] }}">Setor: {{ $sec['label'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="ais-pill-group">
                            <button type="button" class="ais-filter-pill active" data-bm-cat="all" onclick="setBaseModelFilter('all')">Todos ({{ count($baseModels) }})</button>
                            <button type="button" class="ais-filter-pill" data-bm-cat="native" onclick="setBaseModelFilter('native')">Nativos</button>
                            <button type="button" class="ais-filter-pill" data-bm-cat="custom" onclick="setBaseModelFilter('custom')">Personalizados</button>
                            <button type="button" class="ais-filter-pill" data-bm-cat="skill" onclick="setBaseModelFilter('skill')">Modelos de Skill</button>
                        </div>

                        <div class="ais-model-grid" id="aisBaseModelGrid">
                            @foreach($baseModels as $slug => $tpl)
                                @php
                                    $isCustom = !empty($tpl['custom']);
                                    $isSkillM = !empty($tpl['skill_model']);
                                    $bmKind = $isCustom ? 'custom' : ($isSkillM ? 'skill' : 'native');
                                @endphp
                                <button type="button"
                                        class="ais-model-card"
                                        data-bm-slug="{{ $slug }}"
                                        data-bm-kind="{{ $bmKind }}"
                                        data-bm-search="{{ mb_strtolower(($tpl['name'] ?? $slug).' '.($tpl['category'] ?? '').' '.($tpl['description'] ?? '').' '.($tpl['skill'] ?? ''), 'UTF-8') }}"
                                        onclick="chooseBaseModel('{{ $slug }}')">
                                    <div class="ais-model-top">
                                        <span class="ais-model-icon" style="color: {{ $tpl['accent'] ?? '#C8794A' }}; background: color-mix(in srgb, {{ $tpl['accent'] ?? '#C8794A' }} 16%, transparent);">
                                            <i class="fas {{ $tpl['icon'] ?? 'fa-layer-group' }}"></i>
                                        </span>
                                        <span class="badge {{ $slug === 'template-cinematic' ? 'badge-warning' : ($isCustom ? 'badge-success' : 'badge-neutral') }}" style="font-size:0.56rem;">
                                            {{ $tpl['badge'] ?? ($isCustom ? 'Personalizado' : 'Base') }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="ais-model-title">{{ $tpl['name'] ?? $slug }}</div>
                                        <div class="ais-model-cat">{{ $tpl['category'] ?? 'Modelo base' }}</div>
                                    </div>
                                    <p class="ais-model-desc">{{ $tpl['description'] ?? 'Estrutura pronta para aplicação imediata.' }}</p>
                                    <div class="ais-model-foot">
                                        <span><i class="fas fa-eye"></i> Prévia ao vivo</span>
                                        <span class="ais-bm-status" data-bm-status="{{ $slug }}">Selecionar</span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="ais-panel-foot">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="goToStep(1)">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="goToStep(3)">
                            Próxima etapa: Estilo (Skill) <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                {{-- ================= ETAPA 3: ESTILO (BASEADO NA SKILL) ================= --}}
                <div class="ais-step-view" id="stepView3">
                    <div class="ais-panel-head">
                        <div>
                            <span class="ais-panel-kicker"><i class="fas fa-palette"></i> Etapa 3 de 4 · Direção por Skill</span>
                            <h2 class="ais-panel-title">Escolha o Estilo baseado na Skill</h2>
                            <p class="ais-panel-desc">Aplique um dos 6 Estilos Oficiais guiados por Skill (com funil completo de 9 blocos) ou mantenha o Modelo Base puro + skills complementares para a IA.</p>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm" onclick="clearOfficialStyle()" id="keepBaseOnlyBtn" title="Usar apenas o modelo base escolhido na Etapa 2">
                            <i class="fas fa-rotate-left"></i> Só Modelo Base
                        </button>
                    </div>

                    <div class="ais-panel-body">
                        <div class="ais-step-guide">
                            <i class="fas fa-wand-magic-sparkles"></i>
                            <span><strong>Passo 3:</strong> Selecione um dos <strong>6 Estilos Oficiais (Skill)</strong> com direção de arte pronta, ou clique em <em>Só Modelo Base</em> e combine skills complementares para a IA.</span>
                        </div>
                        {{-- 6 Estilos Oficiais baseados em Skill --}}
                        <div class="ais-style-grid" id="aisStyleGrid">
                            @foreach($officialStyles as $slug => $st)
                                <button type="button"
                                        class="ais-style-card"
                                        data-style-slug="{{ $slug }}"
                                        data-style-skill="{{ $st['skill'] ?? '' }}"
                                        onclick="chooseOfficialStyle('{{ $slug }}')">
                                    <div class="ais-style-swatch">
                                        <span class="ais-skill-tag">
                                            <i class="fas {{ $st['icon'] ?? 'fa-wand-sparkles' }}"></i>
                                            {{ $st['skill'] ?? 'skill' }}
                                        </span>
                                        <span class="ais-swatch-dots" title="Superfície e destaque">
                                            <span class="ais-swatch-dot" style="background: {{ $st['surface'] ?? '#0B0907' }};"></span>
                                            <span class="ais-swatch-dot" style="background: {{ $st['accent'] ?? '#C8794A' }};"></span>
                                        </span>
                                    </div>
                                    <div class="ais-model-title">{{ $st['name'] }}</div>
                                    <p class="ais-model-desc">{{ $st['description'] ?? '' }}</p>
                                    <div class="ais-model-foot">
                                        <span>{{ ($st['theme'] ?? 'dark') === 'light' ? 'Tema Claro' : 'Tema Escuro' }} · {{ strtoupper($st['font'] ?? 'sans') }}</span>
                                        <span class="ais-st-status" data-st-status="{{ $slug }}">Ver prévia</span>
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        {{-- Skills Complementares da IA --}}
                        <div class="ais-extra-skills-box">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; flex-wrap:wrap;">
                                <strong style="font-size:0.78rem; color:#FFF;">
                                    <i class="fas fa-book-open" style="color:#E7B26A;"></i> Skills ativas para orientar a IA
                                    <span id="skillCount" class="badge badge-primary" style="font-size:0.62rem; margin-left:4px;">0</span>
                                </strong>
                                <input type="text" id="skillFilter" class="ais-search-input" style="max-width:190px; padding:0.32rem 0.6rem; font-size:0.72rem;" placeholder="Filtrar skills..." oninput="renderSkillChips(this.value)">
                            </div>
                            <div class="ais-skill-chips" id="aisSkillChips"></div>
                            @if($isAdmin)
                                <div id="skillCreateBox" style="display:none; padding-top:0.35rem; border-top:1px dashed var(--border-color); align-items:center; justify-content:space-between; gap:0.5rem;">
                                    <span style="font-size:0.7rem; color:var(--text-secondary);">Quer salvar uma variação permanente desta skill?</span>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="createModelFromSkill()">
                                        <i class="fas fa-clone"></i> Gerar novo modelo da skill
                                    </button>
                                </div>
                            @endif
                        </div>

                        {{-- Mídia da abertura + Kit de mídia do setor --}}
                        <div class="ais-media-box">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; flex-wrap:wrap;">
                                <strong style="font-size:0.76rem; color:#FFF;">
                                    <i class="fas fa-film" style="color:#E7B26A;"></i> Vídeo da abertura &amp; Kit de mídia do setor
                                </strong>
                                <button type="button" class="btn btn-ghost btn-sm" style="font-size:0.68rem;" onclick="openVideoModal()">
                                    <i class="fas fa-circle-info"></i> Ver modelos e custos
                                </button>
                            </div>
                            <div style="display:grid; grid-template-columns:1fr auto; gap:0.5rem; align-items:center;">
                                <select id="videoModelSelect" class="form-select" style="font-size:0.76rem;" onchange="setVideoModel(this.value)">
                                    @foreach($videoOptions as $option)
                                        <option value="{{ $option['key'] }}">{{ $option['label'] }} — R$ {{ number_format((float) ($option['estimated_cost_brl'] ?? 0), 2, ',', '.') }}</option>
                                    @endforeach
                                </select>
                                <div style="display:flex; gap:0.35rem;">
                                    <button type="button" class="btn btn-secondary btn-sm" id="kitApplyBtn" onclick="applyKitPage()" disabled title="Aplicar kit aprovado do setor sem custo de API">
                                        <i class="fas fa-box-open"></i> Reutilizar (R$ 0)
                                    </button>
                                    <button type="button" class="btn btn-ghost btn-sm" id="kitSaveBtn" onclick="saveKitPage()" disabled title="Salvar mídia atual como kit do setor">
                                        <i class="fas fa-floppy-disk"></i>
                                    </button>
                                </div>
                            </div>
                            <div id="kitInfo" style="font-size:0.7rem; color:var(--text-muted); line-height:1.4;">Selecione uma página na Etapa 1 para ver o kit do setor.</div>
                        </div>
                    </div>

                    <div class="ais-panel-foot">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="goToStep(2)">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="goToStep(4)">
                            Próxima etapa: Revisar &amp; Gerar <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                {{-- ================= ETAPA 4: REVISAR, GERAR & ASSISTENTE IA ================= --}}
                <div class="ais-step-view" id="stepView4">
                    <div class="ais-panel-head">
                        <div>
                            <span class="ais-panel-kicker"><i class="fas fa-rocket"></i> Etapa 4 de 4 · Execução Transparente</span>
                            <h2 class="ais-panel-title">Revisar Seletores, Gerar &amp; Refinar com IA</h2>
                            <p class="ais-panel-desc">Confira exatamente o que será aplicado à página do cliente. Você pode gerar em 1 clique e continuar refinando no chat abaixo.</p>
                        </div>
                    </div>

                    <div class="ais-panel-body">
                        {{-- Plano de Geração ("O que será feito") --}}
                        <div class="ais-plan-card">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
                                <strong style="font-size:0.8rem; color:#F2CE8E;"><i class="fas fa-list-check"></i> Plano do que será feito</strong>
                                <span class="badge badge-primary" id="planActionBadge" style="font-size:0.62rem;">Pronto</span>
                            </div>

                            <div class="ais-plan-grid">
                                <div class="ais-plan-item">
                                    <span class="ais-plan-label">1. Cliente / Página</span>
                                    <span class="ais-plan-val" id="planClientVal">Nenhum selecionado</span>
                                    <span class="ais-plan-note" id="planClientNote">Volte à Etapa 1 para escolher</span>
                                </div>
                                <div class="ais-plan-item">
                                    <span class="ais-plan-label">2. Modelo / Estilo Final</span>
                                    <span class="ais-plan-val" id="planTemplateVal">Editorial Premium</span>
                                    <span class="ais-plan-note" id="planTemplateNote">Modelo base selecionado</span>
                                </div>
                                <div class="ais-plan-item">
                                    <span class="ais-plan-label">3. Skills da IA</span>
                                    <span class="ais-plan-val" id="planSkillsVal">Nenhuma skill extra</span>
                                    <span class="ais-plan-note" id="planSkillsNote">Diretrizes de copy e layout</span>
                                </div>
                                <div class="ais-plan-item">
                                    <span class="ais-plan-label">4. Vídeo / Mídia</span>
                                    <span class="ais-plan-val" id="planVideoVal">Local (Ken Burns)</span>
                                    <span class="ais-plan-note" id="planVideoNote">Custo estimado R$ 0,00</span>
                                </div>
                            </div>

                            <label class="ais-gen-toggle">
                                <input type="checkbox" id="planRunAiToggle" checked>
                                <span><strong>Personalizar copy e estrutura com IA após aplicar o modelo</strong> (usa as skills selecionadas para adaptar headline, serviços e narrativa ao cliente).</span>
                            </label>

                            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                                <button type="button" class="btn btn-primary" id="generatePageMainBtn" onclick="executeGuidedGeneration()" style="flex:1; justify-content:center;">
                                    <i class="fas fa-wand-magic-sparkles"></i> Gerar / Aplicar Página com Seletores
                                </button>
                                @if($isAdmin)
                                    <button type="button" class="btn btn-secondary" id="applyOnlyBtn" onclick="applySelectedTemplateOnly()" title="Troca apenas o layout/estilo na página sem chamar a IA">
                                        <i class="fas fa-check"></i> Só aplicar layout
                                    </button>
                                @endif
                            </div>

                            {{-- Progresso visual ao vivo da geração --}}
                            <div class="ais-gen-progress" id="aisGenProgress">
                                <div class="ais-gen-step-row" id="genProg1"><i class="fas fa-circle-dot"></i> <span>1. Validando cliente e preparando página...</span></div>
                                <div class="ais-gen-step-row" id="genProg2"><i class="fas fa-circle-dot"></i> <span>2. Aplicando modelo/estilo selecionado...</span></div>
                                <div class="ais-gen-step-row" id="genProg3"><i class="fas fa-circle-dot"></i> <span>3. Personalizando conteúdo com as skills de IA...</span></div>
                            </div>
                        </div>

                        {{-- Assistente IA (Chat + Run Panel + Propostas) --}}
                        <div style="display:flex; flex-direction:column; gap:0.6rem;">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; flex-wrap:wrap;">
                                <strong style="font-size:0.8rem; color:#FFF;"><i class="fas fa-comments" style="color:#E7B26A;"></i> Assistente IA · Refino Contínuo</strong>
                                <div class="ai-chips">
                                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Gere o kit cinematográfico desta página</button>
                                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Aplique o playbook do setor nesta página</button>
                                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Revise ortografia e clareza mantendo o tamanho</button>
                                </div>
                            </div>

                            <div class="ai-thread" id="aiThread">
                                <div class="ai-empty" id="aiEmpty">
                                    <div class="ai-empty-icon"><i class="fas fa-wand-magic-sparkles"></i></div>
                                    <h3>Assistente pronto para refinar</h3>
                                    <p>Clique em <strong>Gerar / Aplicar Página</strong> acima ou envie um pedido específico abaixo (copy, seções, cores, kit de mídia).</p>
                                </div>
                            </div>

                            <div id="aiRunPanel" class="ai-run-panel" style="display:none;">
                                <div class="ai-run-head">
                                    <span style="font-size:0.7rem; font-weight:800; text-transform:uppercase; color:var(--text-muted);"><i class="fas fa-route" style="color:var(--accent);"></i> Execução IA</span>
                                    <span id="aiRunStatus" class="badge badge-info">aguardando</span>
                                    <span id="aiRunCost" class="badge badge-neutral">R$ 0,0000</span>
                                    <span id="aiRunElapsed" class="ai-run-elapsed">0s</span>
                                </div>
                                <div id="aiRunSteps" class="ai-run-steps"></div>
                            </div>

                            <div id="aiProposals" class="ai-proposals-tray"></div>

                            <div class="ai-composer">
                                <textarea id="aiPrompt" placeholder="Instruções extras para a IA (ex.: enfatize atendimento emergencial 24h, tom mais acolhedor, gere o kit cinematográfico...)" onkeydown="composerKeydown(event)"></textarea>
                                <div class="ai-composer-bar">
                                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.72rem; color:var(--text-muted);">
                                        <span class="ai-busy" id="aiBusy"><span class="ai-dot"></span> Executando agente...</span>
                                        <span id="aiModeHint">Modo página · alterações reversíveis com 1 clique.</span>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm" id="aiSendBtn" onclick="sendPrompt()">
                                        <i class="fas fa-paper-plane"></i> Enviar no chat
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Gavetas compactas de Históricos --}}
                        <details class="ais-drawer">
                            <summary>
                                <span><i class="fas fa-clock-rotate-left" style="margin-right:5px; color:#E7B26A;"></i> Histórico de conversas ({{ count($conversations) }}) &amp; Modelos usados ({{ count($modelHistory ?? []) }})</span>
                                <i class="fas fa-chevron-down" style="font-size:0.65rem;"></i>
                            </summary>
                            <div class="ais-drawer-body">
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.75rem;">
                                    <div>
                                        <div style="font-size:0.66rem; font-weight:800; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.35rem;">Conversas</div>
                                        <div class="ai-conv-list" id="conversationList">
                                            @forelse($conversations as $conv)
                                                <div class="ai-conv" data-conv="{{ $conv->id }}" onclick="loadConversation({{ $conv->id }})">
                                                    <span class="ai-conv-title">{{ $conv->title ?: 'Conversa #'.$conv->id }}</span>
                                                    <span class="badge badge-neutral" style="font-size:0.52rem;">{{ $conv->mode === 'app' ? 'Código' : 'Página' }}</span>
                                                </div>
                                            @empty
                                                <div style="font-size:0.7rem; color:var(--text-muted);">Nenhuma conversa ainda.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                    <div>
                                        <div style="font-size:0.66rem; font-weight:800; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.35rem;">Modelos recentes</div>
                                        <div class="ai-conv-list" id="modelHistoryList">
                                            @forelse(($modelHistory ?? []) as $mh)
                                                <div class="ai-conv" onclick="openAiPreviewModal({ url: @js($mh['page_url'] ?? $mh['preview_url']), title: @js($mh['name']), badge: @js($mh['kind_label']), slug: @js($mh['slug']) })">
                                                    <span class="ai-conv-title">{{ $mh['name'] }}</span>
                                                    <span class="badge {{ $mh['kind'] === 'saved' ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.52rem;">{{ $mh['kind_label'] }}</span>
                                                </div>
                                            @empty
                                                <div style="font-size:0.7rem; color:var(--text-muted);">Nenhum modelo recente.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </details>
                    </div>

                    <div class="ais-panel-foot">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="goToStep(3)">
                            <i class="fas fa-arrow-left"></i> Voltar para Estilo
                        </button>
                        <button type="button" class="btn btn-ghost btn-sm" onclick="refreshStagePreview(true)">
                            <i class="fas fa-rotate"></i> Atualizar prévia
                        </button>
                    </div>
                </div>
            </section>

            {{-- COLUNA DIREITA: PALCO DE PRÉVIA INTERATIVA AO VIVO (SEMPRE VISÍVEL) --}}
            <aside class="ais-stage-card" aria-label="Palco de prévia ao vivo">
                <div class="ais-stage-head">
                    <div class="ais-stage-tabs" role="tablist">
                        <button type="button" class="ais-stage-tab active" data-stage-source="auto" onclick="setStageSource('auto')">
                            <i class="fas fa-wand-magic-sparkles"></i> Prévia da Etapa
                        </button>
                        <button type="button" class="ais-stage-tab" data-stage-source="current_page" onclick="setStageSource('current_page')">
                            <i class="fas fa-file-lines"></i> Página Atual
                        </button>
                        <button type="button" class="ais-stage-tab" data-stage-source="old_site" onclick="setStageSource('old_site')" id="stageOldSiteTab" style="display:none;">
                            <i class="fas fa-globe"></i> Site Antigo
                        </button>
                    </div>

                    <div style="display:flex; align-items:center; gap:0.4rem;">
                        <span class="ais-scale-badge" id="stageScaleBadge" title="Largura real renderizada e zoom automático">1440px</span>
                        <div class="ais-stage-vp" id="stageVpSeg">
                            <button type="button" class="active" data-vp="desktop" onclick="setStageViewport('desktop')" title="Desktop (1440px fiel)"><i class="fas fa-desktop"></i></button>
                            <button type="button" data-vp="tablet" onclick="setStageViewport('tablet')" title="Tablet (768px fiel)"><i class="fas fa-tablet-screen-button"></i></button>
                            <button type="button" data-vp="mobile" onclick="setStageViewport('mobile')" title="Mobile (390px fiel)"><i class="fas fa-mobile-screen"></i></button>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm" onclick="refreshStagePreview(true)" title="Recarregar prévia">
                            <i class="fas fa-rotate"></i>
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="expandStageToModal()" title="Abrir prévia em tela cheia">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>

                <div class="ais-stage-banner">
                    <span id="stageStatusText"><i class="fas fa-eye" style="color:#E7B26A; margin-right:5px;"></i> Selecione um cliente, modelo ou estilo para visualizar ao vivo.</span>
                    <a href="#" id="stageExternalLink" target="_blank" style="color:#E7B26A; font-weight:700; text-decoration:none; display:none; white-space:nowrap;">
                        Nova aba <i class="fas fa-up-right-from-square" style="font-size:0.65rem;"></i>
                    </a>
                </div>

                <div class="ais-stage-viewport vp-desktop" id="aisStageViewport">
                    <div class="ais-stage-loading" id="aisStageLoading">
                        <i class="fas fa-spinner fa-spin"></i> Carregando prévia...
                    </div>
                    <div class="ais-stage-empty" id="aisStageEmpty">
                        <i class="fas fa-display" style="font-size:2rem; color:#C8794A; opacity:0.8;"></i>
                        <strong style="color:#FFF; font-size:0.95rem;">Palco de Prévia Interativa</strong>
                        <p style="max-width:340px; font-size:0.78rem; margin:0;">
                            Escolha uma página existente na Etapa 1, um Modelo Base na Etapa 2 ou um Estilo por Skill na Etapa 3 para ver o resultado real aqui.
                        </p>
                    </div>
                    <div class="ais-stage-frame-wrap" id="aisStageFrameWrap" style="display:none;">
                        <iframe id="aisStageIframe" class="ais-stage-iframe" title="Prévia ao vivo do AI Studio"></iframe>
                    </div>
                </div>

                <div class="ais-stage-foot">
                    <span id="stageFootHint" style="font-size:0.7rem; color:var(--text-muted);">
                        Dica: alterne Desktop, Tablet e Mobile para conferir a responsividade antes de gerar.
                    </span>
                    <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                        <a href="{{ route('admin.ai-studio.models-compare', ['cols' => 2]) }}" class="btn btn-ghost btn-sm" style="font-size:0.7rem;">
                            <i class="fas fa-columns"></i> Comparar 6 estilos
                        </a>
                        <button type="button" class="btn btn-primary btn-sm" style="font-size:0.7rem;" onclick="goToStep(4)">
                            <i class="fas fa-rocket"></i> Ir para Geração
                        </button>
                    </div>
                </div>
            </aside>
        </div>

        {{-- WORKSPACE MODO CÓDIGO DA APP (ADMIN) --}}
        @if($isAdmin)
        <div class="ais-workspace mode-app" id="aisAppWorkspace" style="display:none;">
            <aside class="ais-panel">
                <div class="ais-panel-head">
                    <div>
                        <span class="ais-panel-kicker"><i class="fas fa-code"></i> Modo Código (Admin)</span>
                        <h2 class="ais-panel-title">Arquivos no Contexto</h2>
                        <p class="ais-panel-desc">Selecione os arquivos do projeto que a IA deve ler antes de propor diffs.</p>
                    </div>
                    <span id="fileCount" class="badge badge-primary">0</span>
                </div>
                <div class="ais-panel-body">
                    <input type="text" id="fileFilter" class="ais-search-input" placeholder="Filtrar arquivos..." oninput="renderFiles()">
                    <div class="ai-files" id="fileList"></div>
                </div>
            </aside>
            <section class="ais-panel">
                <div class="ais-panel-head">
                    <div>
                        <span class="ais-panel-kicker"><i class="fas fa-terminal"></i> Engenharia Assistida</span>
                        <h2 class="ais-panel-title">Assistente de Código &amp; Templates</h2>
                        <p class="ais-panel-desc">Todas as alterações de código geram diff revisável com backup automático e opção de desfazer.</p>
                    </div>
                </div>
                <div class="ais-panel-body" id="appModeChatMount">
                    {{-- O chat principal (aiThread / aiRunPanel / aiProposals / composer) é reaproveitado ou espelhado aqui quando modo = app --}}
                    <div class="ai-empty">Carregando workspace de código...</div>
                </div>
            </section>
        </div>
        @endif
    </div>

    {{-- =====================================================================
         ABA 2: DIAGNÓSTICO (ADMIN)
         ===================================================================== --}}
    @if($isAdmin)
    <div id="hubPaneDiagnostics" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <span class="ais-panel-kicker">Saúde &amp; Erros</span>
                <h3>Diagnóstico do sistema</h3>
                <p>Verifica banco, storage, chaves, fila, ffmpeg, lint e erros recentes. A IA devolve causa raiz, plano e diff.</p>
            </div>
            <div class="studio-view-actions">
                <button type="button" class="btn btn-secondary btn-sm" onclick="loadDiagnostics()">
                    <i class="fas fa-rotate"></i> Atualizar
                </button>
                <button type="button" class="btn btn-primary btn-sm" onclick="startDiagnostic()" id="aiDiagnoseBtn">
                    <i class="fas fa-stethoscope"></i> Diagnosticar com IA
                </button>
            </div>
        </div>

        <div id="aiHealthGrid" class="ai-health-grid">
            <div class="ai-empty">Abra a aba para carregar a saúde do sistema.</div>
        </div>

        <div class="studio-split">
            <div class="studio-panel">
                <div class="studio-panel-head">
                    <h4><i class="fas fa-bug"></i> Erros recentes</h4>
                    <span id="aiErrorCount" class="badge badge-neutral">0</span>
                </div>
                <div id="aiErrorList" class="ai-error-list">
                    <div class="ai-empty">Nenhum erro carregado ainda.</div>
                </div>
            </div>
            <div class="studio-panel">
                <div class="studio-panel-head">
                    <h4><i class="fas fa-wand-magic-sparkles"></i> Resultado do diagnóstico</h4>
                </div>
                <div id="aiDiagnosticResult" class="ai-diagnostic-result">
                    <div class="ai-empty">Selecione erros e clique em “Diagnosticar com IA”.</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- =====================================================================
         ABA 3: CATÁLOGO DE MODELOS
         ===================================================================== --}}
    <div id="hubPaneModels" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <span class="ais-panel-kicker">Catálogo Completo</span>
                <h3>Modelos &amp; Variações</h3>
                <p>Visualize, edite com IA ou crie variações sem sobrescrever o original. Qualquer modelo pode ser selecionado nas Etapas 2 e 3 do Estúdio.</p>
            </div>
            <a href="{{ route('admin.page-generator.generated') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-globe"></i> Páginas geradas
            </a>
        </div>

        <div class="ai-model-catalog" id="aiModelsGrid">
            @foreach($templates as $key => $tpl)
                @php
                    $isCustom = !empty($tpl['custom']);
                    $file = $isCustom
                        ? 'storage/app/templates/'.$key.'.blade.php'
                        : ($tpl['file'] ?? 'resources/views/gerador-template/'.$key.'.blade.php');
                @endphp
                <article class="ai-model-hub-card" data-model="{{ $key }}" data-skill="{{ $tpl['skill'] ?? '' }}">
                    <div class="ai-model-hub-icon" style="color: {{ $tpl['accent'] ?? '#C8794A' }}; background: color-mix(in srgb, {{ $tpl['accent'] ?? '#C8794A' }} 14%, transparent); border-color: color-mix(in srgb, {{ $tpl['accent'] ?? '#C8794A' }} 30%, transparent);">
                        <i class="fas {{ $tpl['icon'] ?? 'fa-layer-group' }}"></i>
                    </div>
                    <div class="ai-model-hub-copy">
                        <strong>{{ $tpl['name'] ?? $key }}</strong>
                        <span>{{ $tpl['category'] ?? 'Modelo' }} · {{ $isCustom ? 'Personalizado' : (!empty($tpl['skill_model']) ? 'Skill' : 'Nativo') }}@if(!empty($tpl['badge'])) · {{ $tpl['badge'] }}@endif</span>
                        <p>{{ \Illuminate\Support\Str::limit($tpl['description'] ?? 'Sem descrição.', 140) }}</p>
                        <code>{{ $file }}</code>
                    </div>
                    <div class="ai-model-hub-actions">
                        <button type="button" class="btn btn-primary btn-sm" onclick="useModelFromCatalog('{{ $key }}')">
                            <i class="fas fa-wand-magic-sparkles"></i> Usar no Estúdio
                        </button>
                        @if($isAdmin)
                            <button type="button" class="btn btn-secondary btn-sm" onclick="editModelWithAi('{{ $key }}')">
                                <i class="fas fa-code"></i> Editar
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="createVariation('{{ $key }}')">
                                <i class="fas fa-clone"></i> Variação
                            </button>
                        @endif
                        <button type="button" class="btn btn-ghost btn-sm" onclick="openAiPreviewModal({ url: '{{ route('admin.page-generator.mockup', $key) }}', title: @js($tpl['name'] ?? $key), badge: 'Catálogo', slug: '{{ $key }}' })" title="Abrir preview">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    {{-- =====================================================================
         ABA 4: LOGS & CUSTOS
         ===================================================================== --}}
    <div id="hubPaneLogs" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <span class="ais-panel-kicker">Auditoria &amp; Custos</span>
                <h3>Logs &amp; Custos</h3>
                <p>Cada execução registra etapas, arquivos, tokens, duração e custo estimado. Use para acompanhar consumo e investigar falhas.</p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" onclick="loadRuns()">
                <i class="fas fa-rotate"></i> Atualizar
            </button>
        </div>

        <div id="aiLogStats" class="ai-log-stats">
            <div class="ai-empty">Abra a aba para carregar o histórico.</div>
        </div>

        <div class="studio-split">
            <div class="studio-panel">
                <div class="studio-panel-head">
                    <h4><i class="fas fa-microchip"></i> Execuções de IA</h4>
                    <span id="aiRunCount" class="badge badge-neutral">0</span>
                </div>
                <div id="aiRunList" class="ai-log-list">
                    <div class="ai-empty">Nenhuma execução carregada ainda.</div>
                </div>
            </div>
            <div class="studio-panel">
                <div class="studio-panel-head">
                    <h4><i class="fas fa-photo-film"></i> Mídia gerada</h4>
                </div>
                <div id="aiMediaLogList" class="ai-log-list">
                    <div class="ai-empty">Nenhum job de mídia carregado ainda.</div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.partials.ai-studio.modals')
@endsection

@section('scripts')
    @include('admin.partials.ai-studio.scripts')
@endsection
