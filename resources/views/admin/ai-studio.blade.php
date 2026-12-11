@extends('layouts.admin')

@section('title', 'MaxLead AI Studio')
@section('header_title', 'MaxLead AI Studio')

@section('header_actions')
    <a href="{{ route('admin.ai-studio.models-compare') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-columns"></i> Comparar Modelos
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
        if (isset($officialStyles[$slug])) continue;
        $baseModels[$slug] = $tpl;
    }

    $priorityOrder = ['template-base', 'template-cinematic', 'template-corporate', 'template-conversion', 'template-clinic-trust', 'template-pricing-local', 'template-pricing-pro', 'template-lead-express', 'template-restaurant-menu', 'phantom-x9', 'lf-resolve'];
    uksort($baseModels, function ($a, $b) use ($priorityOrder, $baseModels) {
        $ia = array_search($a, $priorityOrder, true);
        $ib = array_search($b, $priorityOrder, true);
        if ($ia !== false && $ib !== false) return $ia <=> $ib;
        if ($ia !== false) return -1;
        if ($ib !== false) return 1;
        return strcmp($baseModels[$a]['name'] ?? $a, $baseModels[$b]['name'] ?? $b);
    });

    $niches = collect($pageOptions)->pluck('niche')->filter()->unique()->sort()->values();
@endphp

<div class="ais-shell">
    {{-- Barra única compacta: Hub + Modo + Nova conversa --}}
    <div class="ais-command-bar">
        <nav class="ais-hub-tabs" aria-label="Áreas do AI Studio">
            <button type="button" class="ais-hub-tab ai-hub-tab active" data-hub="chat" onclick="setHub('chat')">
                <i class="fas fa-wand-magic-sparkles"></i> Estúdio Guiado
            </button>
            @if($isAdmin)
                <button type="button" class="ais-hub-tab ai-hub-tab" data-hub="diagnostics" onclick="setHub('diagnostics')">
                    <i class="fas fa-stethoscope"></i> Diagnóstico
                </button>
            @endif
            <button type="button" class="ais-hub-tab ai-hub-tab" data-hub="models" onclick="setHub('models')">
                <i class="fas fa-layer-group"></i> Catálogo
            </button>
            <button type="button" class="ais-hub-tab ai-hub-tab" data-hub="logs" onclick="setHub('logs')">
                <i class="fas fa-chart-line"></i> Logs &amp; Custos
            </button>
        </nav>

        <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
            <div class="ais-mode-seg" role="group" aria-label="Modo de edição">
                <button type="button" class="ais-mode-btn active" id="modePage" onclick="setMode('page')">
                    <i class="fas fa-file-lines"></i> Página
                </button>
                <button type="button" class="ais-mode-btn" id="modeApp" onclick="setMode('app')" {{ $isAdmin ? '' : 'disabled title="Somente administradores"' }}>
                    <i class="fas fa-code"></i> Código
                </button>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" onclick="newConversation()" title="Iniciar nova conversa com a IA">
                <i class="fas fa-plus"></i> Nova conversa
            </button>
        </div>
    </div>

    {{-- =====================================================================
         ABA 1: ESTÚDIO GUIADO (4 ETAPAS + PALCO 60%)
         ===================================================================== --}}
    <div id="hubPaneChat" class="ai-hub-pane active">
        {{-- Stepper Horizontal Compacto --}}
        <div class="ais-stepper-bar" id="aisPipeline" style="margin-bottom:0.65rem;">
            <button type="button" class="ais-step-pill is-active" id="stepTab1" onclick="goToStep(1)">
                <span class="ais-step-num" id="stepNum1">1</span>
                <span class="ais-step-copy">
                    <span class="ais-step-label">1 · Cliente &amp; Página</span>
                    <span class="ais-step-val" id="stepVal1">Selecionar...</span>
                </span>
            </button>
            <button type="button" class="ais-step-pill" id="stepTab2" onclick="goToStep(2)">
                <span class="ais-step-num" id="stepNum2">2</span>
                <span class="ais-step-copy">
                    <span class="ais-step-label">2 · Modelo Base</span>
                    <span class="ais-step-val" id="stepVal2">Editorial Premium</span>
                </span>
            </button>
            <button type="button" class="ais-step-pill" id="stepTab3" onclick="goToStep(3)">
                <span class="ais-step-num" id="stepNum3">3</span>
                <span class="ais-step-copy">
                    <span class="ais-step-label">3 · Estilo (Skill)</span>
                    <span class="ais-step-val" id="stepVal3">Usar Modelo Base</span>
                </span>
            </button>
            <button type="button" class="ais-step-pill" id="stepTab4" onclick="goToStep(4)">
                <span class="ais-step-num" id="stepNum4">4</span>
                <span class="ais-step-copy">
                    <span class="ais-step-label">4 · Gerar &amp; Refinar</span>
                    <span class="ais-step-val" id="stepVal4">Pronto para gerar</span>
                </span>
            </button>
        </div>

        {{-- SPLIT 40% / 60% --}}
        <div class="ais-grid" id="aisPageWorkspace">
            {{-- COLUNA ESQUERDA: CONSTRUTOR FOCADO --}}
            <section class="ais-builder">
                <select id="pageSelect" style="display:none;" onchange="setPage(this.value)">
                    <option value="">Selecione...</option>
                    @foreach($pageOptions as $page)
                        <option value="{{ $page['id'] }}">{{ $page['name'] }}</option>
                    @endforeach
                </select>
                <select id="modelSelect" style="display:none;" onchange="chooseBaseModel(this.value)">
                    @foreach($templates as $key => $tpl)
                        <option value="{{ $key }}">{{ $tpl['name'] }}</option>
                    @endforeach
                </select>

                {{-- PASSO 1: CLIENTE & PÁGINA --}}
                <div class="ais-step-pane active" id="stepView1">
                    <div class="ais-pane-head">
                        <div>
                            <h2>1. Selecione o Cliente ou Página</h2>
                            <p>Clique para carregar a página real no palco ao lado.</p>
                        </div>
                        <span class="badge badge-neutral" id="clientCountBadge">{{ count($pageOptions) }}</span>
                    </div>

                    <div class="ais-pane-body">
                        <div class="ais-toolbar">
                            <div class="ais-search">
                                <i class="fas fa-magnifying-glass"></i>
                                <input type="text" id="clientSearchInput" placeholder="Buscar cliente, nicho ou modelo..." oninput="renderClientCards()">
                            </div>
                            <select id="clientNicheFilter" class="form-select" style="width:auto; max-width:140px; font-size:0.74rem;" onchange="renderClientCards()">
                                <option value="">Todos nichos</option>
                                @foreach($niches as $niche)
                                    <option value="{{ $niche }}">{{ $niche }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="ais-tabs-mini">
                            <button type="button" class="ais-tab-mini active" data-client-tab="existing" onclick="setClientListTab('existing')">
                                Páginas existentes ({{ count($pageOptions) }})
                            </button>
                            <button type="button" class="ais-tab-mini" data-client-tab="leads" onclick="setClientListTab('leads')">
                                Leads sem página ({{ count($leadsWithoutPage ?? []) }})
                            </button>
                        </div>

                        <div class="ais-client-list" id="aisClientList">
                            @forelse($pageOptions as $page)
                                <button type="button" class="ais-client-card" data-page-id="{{ $page['id'] }}" onclick="selectExistingPage({{ $page['id'] }})">
                                    <div class="ais-avatar" style="background:{{ $page['accent'] }};">{{ mb_strtoupper(mb_substr($page['name'], 0, 1, 'UTF-8'), 'UTF-8') }}</div>
                                    <div class="ais-c-info">
                                        <div class="ais-c-name">{{ $page['name'] }}</div>
                                        <div class="ais-c-meta">{{ $page['template_name'] }}@if(!empty($page['website'])) · Site antigo: {{ parse_url($page['website'], PHP_URL_HOST) ?: $page['website'] }}@endif</div>
                                    </div>
                                    <span class="ais-pct {{ ($page['gap_completion'] ?? 0) >= 80 ? 'good' : 'warn' }}">{{ $page['gap_completion'] ?? 0 }}%</span>
                                </button>
                            @empty
                                <div class="ai-empty">Nenhuma página gerada ainda.</div>
                            @endforelse
                        </div>

                        <div id="selectedClientQuickBar" style="display:none; padding:0.65rem 0.75rem; border-radius:10px; background:rgba(200,121,74,0.08); border:1px solid rgba(200,121,74,0.28);">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; margin-bottom:0.45rem;">
                                <strong id="selectedClientTitle" style="font-size:0.8rem; color:#FFF;">Cliente</strong>
                                <span id="gapScore" class="badge badge-neutral" style="font-size:0.62rem;">—</span>
                            </div>
                            <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                                <a href="#" id="oldSiteLink" target="_blank" class="btn btn-secondary btn-sm" style="display:none;"><i class="fas fa-globe"></i> Site antigo</a>
                                <button type="button" class="btn btn-secondary btn-sm" id="gapFillBtn" onclick="openGapModal()" disabled><i class="fas fa-pen"></i> Dados</button>
                                <button type="button" class="btn btn-secondary btn-sm" id="saveTemplateBtn" style="display:none;" onclick="saveCurrentPageAsTemplate()"><i class="fas fa-bookmark"></i> Salvar modelo</button>
                                <button type="button" class="btn btn-secondary btn-sm" id="editTemplateBtn" style="display:none;" onclick="editTemplateFile()"><i class="fas fa-code"></i> Blade</button>
                            </div>
                        </div>
                    </div>

                    <div class="ais-pane-foot">
                        <span style="font-size:0.7rem; color:var(--text-muted);" id="step1Hint">Escolha um cliente</span>
                        <button type="button" class="btn btn-primary btn-sm" onclick="goToStep(2)">
                            Avançar: Modelo Base <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                {{-- PASSO 2: MODELO BASE --}}
                <div class="ais-step-pane" id="stepView2">
                    <div class="ais-pane-head">
                        <div>
                            <h2>2. Modelo Base (Modelo do site)</h2>
                            <p>Clique em um card para simular o layout fiel no palco ao lado.</p>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm" onclick="openModelModal()"><i class="fas fa-table-cells-large"></i></button>
                    </div>

                    <div class="ais-pane-body">
                        <div class="ais-toolbar">
                            <div class="ais-search">
                                <i class="fas fa-magnifying-glass"></i>
                                <input type="text" id="baseModelSearch" placeholder="Filtrar modelo base..." oninput="filterBaseModels()">
                            </div>
                            <select id="previewSectorSelect" class="form-select" style="width:auto; max-width:140px; font-size:0.74rem;" onchange="setPreviewSector(this.value)">
                                @foreach(($playbookSectors ?? []) as $sec)
                                    <option value="{{ $sec['slug'] }}">{{ $sec['label'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="ais-tabs-mini">
                            <button type="button" class="ais-tab-mini active" data-bm-cat="all" onclick="setBaseModelFilter('all')">Todos</button>
                            <button type="button" class="ais-tab-mini" data-bm-cat="native" onclick="setBaseModelFilter('native')">Linha Básica · Giro</button>
                            <button type="button" class="ais-tab-mini" data-bm-cat="custom" onclick="setBaseModelFilter('custom')">Personalizados</button>
                            <button type="button" class="ais-tab-mini" data-bm-cat="skill" onclick="setBaseModelFilter('skill')">Backup v1</button>
                        </div>

                        <div class="ais-card-grid" id="aisBaseModelGrid">
                            @foreach($baseModels as $slug => $tpl)
                                @php
                                    $isCustom = !empty($tpl['custom']);
                                    $isSkillM = !empty($tpl['skill_model']);
                                    $bmKind = $isCustom ? 'custom' : ($isSkillM ? 'skill' : 'native');
                                    $surf = $tpl['surface'] ?? '#0F172A';
                                    $acc = $tpl['accent'] ?? '#C8794A';
                                @endphp
                                <button type="button"
                                        class="ais-visual-card"
                                        data-bm-slug="{{ $slug }}"
                                        data-bm-kind="{{ $bmKind }}"
                                        data-bm-search="{{ mb_strtolower(($tpl['name'] ?? $slug).' '.($tpl['category'] ?? '').' '.($tpl['description'] ?? ''), 'UTF-8') }}"
                                        onclick="chooseBaseModel('{{ $slug }}')">
                                    <div class="ais-vc-banner" style="background: linear-gradient(125deg, {{ $surf }} 58%, {{ $acc }} 100%);">
                                        <span class="ais-vc-mini-wire">
                                            <span class="ais-vc-dot" style="background:{{ $surf }};"></span>
                                            <span class="ais-vc-dot" style="background:{{ $acc }};"></span>
                                        </span>
                                        <span class="badge" style="font-size:0.56rem; background:rgba(0,0,0,0.55); color:#FFF;">{{ $tpl['badge'] ?? ($isCustom ? 'Custom' : 'Base') }}</span>
                                    </div>
                                    <div class="ais-vc-body">
                                        <div class="ais-vc-title">{{ $tpl['name'] ?? $slug }}</div>
                                        <p class="ais-vc-desc">{{ $tpl['description'] ?? '' }}</p>
                                        <div class="ais-vc-foot">
                                            <span>{{ $tpl['category'] ?? 'Base' }}</span>
                                            <span data-bm-status="{{ $slug }}">Prévia</span>
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="ais-pane-foot">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="goToStep(1)"><i class="fas fa-arrow-left"></i> Voltar</button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="goToStep(3)">Avançar: Estilo (Skill) <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                {{-- PASSO 3: ESTILO FLAGSHIP R$ 5.000+ (SKILL) --}}
                <div class="ais-step-pane" id="stepView3">
                    <div class="ais-pane-head">
                        <div>
                            <h2>3. Flagship R$ 5.000+ (Estilos Oficiais)</h2>
                            <p>Escolha um dos 6 Estilos Flagship imersivos ou mantenha a Linha Básica da Etapa 2.</p>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm" id="keepBaseOnlyBtn" onclick="clearOfficialStyle()">Só Linha Básica</button>
                    </div>

                    <div class="ais-pane-body">
                        <div class="ais-card-grid" id="aisStyleGrid">
                            @foreach($officialStyles as $slug => $st)
                                @php
                                    $surf = $st['surface'] ?? '#0B0907';
                                    $acc = $st['accent'] ?? '#C8794A';
                                @endphp
                                <button type="button"
                                        class="ais-visual-card"
                                        data-style-slug="{{ $slug }}"
                                        data-style-skill="{{ $st['skill'] ?? '' }}"
                                        onclick="chooseOfficialStyle('{{ $slug }}')">
                                    <div class="ais-vc-banner" style="background: linear-gradient(125deg, {{ $surf }} 52%, {{ $acc }} 100%);">
                                        <span class="badge" style="font-size:0.56rem; background:rgba(0,0,0,0.62); color:#F3DC9B;">
                                            <i class="fas {{ $st['icon'] ?? 'fa-wand-sparkles' }}"></i> {{ $st['skill'] ?? 'skill' }}
                                        </span>
                                        <span class="ais-vc-mini-wire">
                                            <span class="ais-vc-dot" style="background:{{ $surf }};"></span>
                                            <span class="ais-vc-dot" style="background:{{ $acc }};"></span>
                                        </span>
                                    </div>
                                    <div class="ais-vc-body">
                                        <div class="ais-vc-title">{{ $st['name'] }}</div>
                                        <p class="ais-vc-desc">{{ $st['description'] ?? '' }}</p>
                                        <div class="ais-vc-foot">
                                            <span>{{ ($st['theme'] ?? 'dark') === 'light' ? 'Claro' : 'Escuro' }} · {{ strtoupper($st['font'] ?? 'sans') }}</span>
                                            <span data-st-status="{{ $slug }}">Prévia</span>
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        <div class="ais-box-subtle">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
                                <strong style="font-size:0.74rem; color:#FFF;">
                                    <i class="fas fa-book-open" style="color:#E7B26A;"></i> Skills extras para a IA <span id="skillCount" class="badge badge-primary" style="font-size:0.6rem;">0</span>
                                </strong>
                                <input type="text" id="skillFilter" placeholder="Filtrar..." oninput="renderSkillChips(this.value)" style="width:120px; padding:0.22rem 0.5rem; font-size:0.7rem; background:rgba(0,0,0,0.28); border:1px solid var(--border-color); border-radius:6px; color:#FFF;">
                            </div>
                            <div class="ais-skill-chips" id="aisSkillChips"></div>
                            @if($isAdmin)
                                <div id="skillCreateBox" style="display:none; justify-content:flex-end;">
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="createModelFromSkill()"><i class="fas fa-clone"></i> Gerar modelo da skill</button>
                                </div>
                            @endif
                        </div>

                        <div class="ais-box-subtle">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
                                <strong style="font-size:0.74rem; color:#FFF;"><i class="fas fa-film" style="color:#E7B26A;"></i> Vídeo da abertura &amp; Kit de mídia do setor</strong>
                                <button type="button" class="btn btn-ghost btn-sm" style="font-size:0.66rem;" onclick="openVideoModal()">Ver modelos e custos</button>
                            </div>
                            <div style="display:grid; grid-template-columns:1fr auto; gap:0.4rem;">
                                <select id="videoModelSelect" class="form-select" style="font-size:0.74rem;" onchange="setVideoModel(this.value)">
                                    @foreach($videoOptions as $option)
                                        <option value="{{ $option['key'] }}">{{ $option['label'] }} — R$ {{ number_format((float) ($option['estimated_cost_brl'] ?? 0), 2, ',', '.') }}</option>
                                    @endforeach
                                </select>
                                <div style="display:flex; gap:0.3rem;">
                                    <button type="button" class="btn btn-secondary btn-sm" id="kitApplyBtn" onclick="applyKitPage()" disabled title="Aplicar kit aprovado do setor (R$ 0)"><i class="fas fa-box-open"></i></button>
                                    <button type="button" class="btn btn-ghost btn-sm" id="kitSaveBtn" onclick="saveKitPage()" disabled title="Salvar kit do setor"><i class="fas fa-floppy-disk"></i></button>
                                </div>
                            </div>
                            <div id="kitInfo" style="font-size:0.68rem; color:var(--text-muted);">Selecione uma página na Etapa 1 para ver o kit do setor.</div>
                        </div>
                    </div>

                    <div class="ais-pane-foot">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="goToStep(2)"><i class="fas fa-arrow-left"></i> Voltar</button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="goToStep(4)">Avançar: Gerar Página <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                {{-- PASSO 4: GERAR PÁGINA & CHAT IA (COM 2 SUB-ABAS LIMPAS) --}}
                <div class="ais-step-pane" id="stepView4">
                    <div class="ais-pane-head">
                        <div>
                            <h2>4. Gerar Página &amp; Refinar com IA</h2>
                            <p>Revise os seletores, aplique em 1 clique ou refine no chat.</p>
                        </div>
                        <span class="badge badge-primary" id="planActionBadge" style="font-size:0.64rem;">Pronto</span>
                    </div>

                    <div class="ais-pane-body">
                        <div class="ais-s4-tabs">
                            <button type="button" class="ais-s4-tab active" data-s4-tab="generate" onclick="setStep4Tab('generate')">
                                <i class="fas fa-rocket"></i> Gerar / Aplicar
                            </button>
                            <button type="button" class="ais-s4-tab" data-s4-tab="chat" onclick="setStep4Tab('chat')">
                                <i class="fas fa-comments"></i> Chat &amp; Refino IA
                            </button>
                        </div>

                        {{-- Sub-aba 4A: Resumo & Geração --}}
                        <div class="ais-s4-panel active" id="s4GeneratePanel">
                            <div class="ais-recipe">
                                <div class="ais-recipe-grid">
                                    <div class="ais-recipe-cell">
                                        <small>1. Cliente / Página</small>
                                        <strong id="planClientVal">Nenhum</strong>
                                        <span id="planClientNote">Volte à Etapa 1</span>
                                    </div>
                                    <div class="ais-recipe-cell">
                                        <small>2. Modelo / Estilo Final</small>
                                        <strong id="planTemplateVal">Editorial Premium</strong>
                                        <span id="planTemplateNote">Modelo base</span>
                                    </div>
                                    <div class="ais-recipe-cell">
                                        <small>3. Skills da IA</small>
                                        <strong id="planSkillsVal">Padrão do setor</strong>
                                        <span id="planSkillsNote">Diretrizes ativas</span>
                                    </div>
                                    <div class="ais-recipe-cell">
                                        <small>4. Vídeo / Mídia</small>
                                        <strong id="planVideoVal">Local</strong>
                                        <span id="planVideoNote">R$ 0,00</span>
                                    </div>
                                </div>

                                <label class="ais-gen-toggle">
                                    <input type="checkbox" id="planRunAiToggle" checked>
                                    <span><strong>Rodar IA após aplicar o layout</strong> para adaptar copy, seções e diretrizes das skills selecionadas.</span>
                                </label>

                                <button type="button" class="btn btn-primary" id="generatePageMainBtn" onclick="executeGuidedGeneration()" style="width:100%; justify-content:center; padding:0.75rem;">
                                    <i class="fas fa-wand-magic-sparkles"></i> Gerar / Aplicar Página Agora
                                </button>
                                @if($isAdmin)
                                    <button type="button" class="btn btn-secondary btn-sm" id="applyOnlyBtn" onclick="applySelectedTemplateOnly()" style="width:100%; justify-content:center;">
                                        <i class="fas fa-check"></i> Aplicar somente o layout (sem IA)
                                    </button>
                                @endif

                                <div class="ais-gen-progress" id="aisGenProgress">
                                    <div class="ais-gen-step-row" id="genProg1"><i class="fas fa-circle-dot"></i> <span>1. Validando cliente e página...</span></div>
                                    <div class="ais-gen-step-row" id="genProg2"><i class="fas fa-circle-dot"></i> <span>2. Aplicando modelo/estilo...</span></div>
                                    <div class="ais-gen-step-row" id="genProg3"><i class="fas fa-circle-dot"></i> <span>3. Personalizando com IA...</span></div>
                                </div>
                            </div>

                            <div class="ais-box-subtle">
                                <strong style="font-size:0.72rem; color:#FFF;"><i class="fas fa-clock-rotate-left" style="color:#E7B26A;"></i> Conversas &amp; Modelos recentes</strong>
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
                        </div>

                        {{-- Sub-aba 4B: Chat & Propostas --}}
                        <div class="ais-s4-panel" id="s4ChatPanel">
                            <div id="aiChatRoot" style="display:flex; flex-direction:column; gap:0.55rem; flex:1; min-height:0;">
                                <div class="ai-chips">
                                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Gere o kit cinematográfico desta página</button>
                                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Aplique o playbook do setor nesta página</button>
                                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Revise ortografia e clareza</button>
                                </div>

                                <div class="ai-thread" id="aiThread">
                                    <div class="ai-empty" id="aiEmpty">
                                        <h3>Assistente IA pronto</h3>
                                        <p>Peça qualquer ajuste de copy, seções, cores ou geração de mídia aqui.</p>
                                    </div>
                                </div>

                                <div id="aiRunPanel" class="ai-run-panel" style="display:none;">
                                    <div class="ai-run-head">
                                        <span style="font-size:0.68rem; font-weight:800; color:var(--text-muted);">EXECUÇÃO</span>
                                        <span id="aiRunStatus" class="badge badge-info">aguardando</span>
                                        <span id="aiRunCost" class="badge badge-neutral">R$ 0,0000</span>
                                        <span id="aiRunElapsed" class="ai-run-elapsed">0s</span>
                                    </div>
                                    <div id="aiRunSteps" class="ai-run-steps"></div>
                                </div>

                                <div id="aiProposals" class="ai-proposals-tray"></div>

                                <div class="ai-composer">
                                    <textarea id="aiPrompt" placeholder="Descreva o ajuste desejado para esta página..." onkeydown="composerKeydown(event)"></textarea>
                                    <div class="ai-composer-bar">
                                        <span class="ai-busy" id="aiBusy"><span class="ai-dot"></span> Executando agente...</span>
                                        <span id="aiModeHint" style="font-size:0.68rem; color:var(--text-muted);">Alterações reversíveis com 1 clique.</span>
                                        <button type="button" class="btn btn-primary btn-sm" id="aiSendBtn" onclick="sendPrompt()">
                                            <i class="fas fa-paper-plane"></i> Enviar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ais-pane-foot">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="goToStep(3)"><i class="fas fa-arrow-left"></i> Voltar</button>
                        <button type="button" class="btn btn-ghost btn-sm" onclick="refreshStagePreview(true)"><i class="fas fa-rotate"></i> Recarregar palco</button>
                    </div>
                </div>
            </section>

            {{-- COLUNA DIREITA (60%): PALCO BROWSER-STYLE FIEL --}}
            <aside class="ais-stage" aria-label="Palco de prévia fiel">
                <div class="ais-browser-chrome">
                    <div class="ais-stage-tabs">
                        <button type="button" class="ais-stage-tab active" data-stage-source="auto" onclick="setStageSource('auto')">
                            <i class="fas fa-wand-magic-sparkles"></i> Prévia da Etapa
                        </button>
                        <button type="button" class="ais-stage-tab" data-stage-source="current_page" onclick="setStageSource('current_page')">
                            <i class="fas fa-file-lines"></i> Página Salva
                        </button>
                        <button type="button" class="ais-stage-tab" data-stage-source="old_site" onclick="setStageSource('old_site')" id="stageOldSiteTab" style="display:none;">
                            <i class="fas fa-globe"></i> Site Antigo
                        </button>
                    </div>

                    <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                        <div class="ais-vp-group" id="stageVpSeg">
                            <button type="button" class="active" data-vp="desktop" onclick="setStageViewport('desktop')" title="Desktop 1440px fiel"><i class="fas fa-desktop"></i> PC</button>
                            <button type="button" data-vp="tablet" onclick="setStageViewport('tablet')" title="Tablet 768px fiel"><i class="fas fa-tablet-screen-button"></i> Tablet</button>
                            <button type="button" data-vp="mobile" onclick="setStageViewport('mobile')" title="Mobile 390px fiel"><i class="fas fa-mobile-screen"></i> Mobile</button>
                        </div>
                        <span class="ais-scale-pill" id="stageScaleBadge">1440px</span>
                        <button type="button" class="btn btn-ghost btn-sm" onclick="refreshStagePreview(true)" title="Recarregar"><i class="fas fa-rotate"></i></button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="expandStageToModal()" title="Tela cheia"><i class="fas fa-expand"></i></button>
                    </div>
                </div>

                <div class="ais-stage-status" id="stageStatusBar">
                    <span id="stageStatusText"><i class="fas fa-eye" style="color:#E7B26A;"></i> Selecione um cliente, modelo ou estilo.</span>
                    <a href="#" id="stageExternalLink" target="_blank" style="color:#E7B26A; font-weight:700; text-decoration:none; display:none; white-space:nowrap;">
                        Abrir aba <i class="fas fa-up-right-from-square" style="font-size:0.62rem;"></i>
                    </a>
                </div>

                <div class="ais-stage-viewport vp-desktop" id="aisStageViewport">
                    <div class="ais-stage-loading" id="aisStageLoading">
                        <i class="fas fa-spinner fa-spin"></i> Renderizando prévia fiel...
                    </div>
                    <div class="ais-stage-empty" id="aisStageEmpty">
                        <i class="fas fa-display" style="font-size:2rem; color:#C8794A; opacity:0.8;"></i>
                        <strong style="color:#FFF;">Palco de Prévia Fiel</strong>
                        <p style="max-width:320px; font-size:0.76rem; margin:0;">Escolha um cliente, modelo base ou estilo à esquerda para inspecionar o resultado real em 1440px, 768px ou 390px.</p>
                    </div>
                    <div class="ais-stage-frame-wrap" id="aisStageFrameWrap" style="display:none;">
                        <iframe id="aisStageIframe" class="ais-stage-iframe" title="Prévia fiel do AI Studio"></iframe>
                    </div>
                </div>
            </aside>
        </div>

        {{-- WORKSPACE MODO CÓDIGO (ADMIN) --}}
        @if($isAdmin)
        <div class="ais-grid mode-app" id="aisAppWorkspace" style="display:none;">
            <aside class="ais-builder">
                <div class="ais-pane-head">
                    <div>
                        <h2>Arquivos no Contexto</h2>
                        <p>Selecione os arquivos para a IA propor diffs.</p>
                    </div>
                    <span id="fileCount" class="badge badge-primary">0</span>
                </div>
                <div class="ais-pane-body">
                    <div class="ais-search">
                        <i class="fas fa-magnifying-glass"></i>
                        <input type="text" id="fileFilter" placeholder="Filtrar arquivos..." oninput="renderFiles()">
                    </div>
                    <div class="ai-files" id="fileList"></div>
                </div>
            </aside>
            <section class="ais-builder" style="max-height:calc(100vh - 180px);">
                <div class="ais-pane-head">
                    <div>
                        <h2>Assistente de Código &amp; Templates</h2>
                        <p>Diff revisável com backup automático e opção de desfazer.</p>
                    </div>
                </div>
                <div class="ais-pane-body" id="appModeChatMount"></div>
            </section>
        </div>
        @endif
    </div>

    {{-- ABAS SECUNDÁRIAS: DIAGNÓSTICO, CATÁLOGO, LOGS --}}
    @if($isAdmin)
    <div id="hubPaneDiagnostics" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <h3>Diagnóstico do sistema</h3>
                <p>Verifica banco, storage, chaves, fila, ffmpeg, lint e erros recentes.</p>
            </div>
            <div style="display:flex; gap:0.4rem;">
                <button type="button" class="btn btn-secondary btn-sm" onclick="loadDiagnostics()"><i class="fas fa-rotate"></i> Atualizar</button>
                <button type="button" class="btn btn-primary btn-sm" onclick="startDiagnostic()" id="aiDiagnoseBtn"><i class="fas fa-stethoscope"></i> Diagnosticar com IA</button>
            </div>
        </div>
        <div id="aiHealthGrid" class="ai-health-grid"><div class="ai-empty">Carregando...</div></div>
        <div class="studio-split">
            <div class="studio-panel">
                <div class="studio-panel-head"><h4>Erros recentes</h4><span id="aiErrorCount" class="badge badge-neutral">0</span></div>
                <div id="aiErrorList" class="ai-error-list"><div class="ai-empty">Nenhum erro carregado.</div></div>
            </div>
            <div class="studio-panel">
                <div class="studio-panel-head"><h4>Resultado do diagnóstico</h4></div>
                <div id="aiDiagnosticResult" class="ai-diagnostic-result"><div class="ai-empty">Clique em Diagnosticar com IA.</div></div>
            </div>
        </div>
    </div>
    @endif

    <div id="hubPaneModels" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <h3>Catálogo de Modelos &amp; Variações</h3>
                <p>Visualize, use no Estúdio, edite com IA ou crie variações sem sobrescrever o original.</p>
            </div>
            <a href="{{ route('admin.page-generator.generated') }}" class="btn btn-secondary btn-sm"><i class="fas fa-globe"></i> Páginas geradas</a>
        </div>
        <div class="ai-model-catalog" id="aiModelsGrid">
            @foreach($templates as $key => $tpl)
                @php
                    $isCustom = !empty($tpl['custom']);
                    $file = $isCustom ? 'storage/app/templates/'.$key.'.blade.php' : ($tpl['file'] ?? 'resources/views/gerador-template/'.$key.'.blade.php');
                @endphp
                <article class="ai-model-hub-card">
                    <div class="ai-model-hub-icon" style="color:{{ $tpl['accent'] ?? '#C8794A' }}; background:color-mix(in srgb, {{ $tpl['accent'] ?? '#C8794A' }} 14%, transparent);">
                        <i class="fas {{ $tpl['icon'] ?? 'fa-layer-group' }}"></i>
                    </div>
                    <div class="ai-model-hub-copy">
                        <strong>{{ $tpl['name'] ?? $key }}</strong>
                        <span>{{ $tpl['category'] ?? 'Modelo' }}</span>
                        <p>{{ \Illuminate\Support\Str::limit($tpl['description'] ?? '', 120) }}</p>
                        <code>{{ $file }}</code>
                    </div>
                    <div class="ai-model-hub-actions">
                        <button type="button" class="btn btn-primary btn-sm" onclick="useModelFromCatalog('{{ $key }}')"><i class="fas fa-wand-magic-sparkles"></i> Usar</button>
                        @if($isAdmin)
                            <button type="button" class="btn btn-secondary btn-sm" onclick="editModelWithAi('{{ $key }}')"><i class="fas fa-code"></i></button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="createVariation('{{ $key }}')"><i class="fas fa-clone"></i></button>
                        @endif
                        <button type="button" class="btn btn-ghost btn-sm" onclick="openAiPreviewModal({ url: '{{ route('admin.page-generator.mockup', $key) }}', title: @js($tpl['name'] ?? $key), badge: 'Catálogo', slug: '{{ $key }}' })"><i class="fas fa-eye"></i></button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <div id="hubPaneLogs" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <h3>Logs &amp; Custos</h3>
                <p>Acompanhe execuções de IA, tokens e jobs de mídia.</p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" onclick="loadRuns()"><i class="fas fa-rotate"></i> Atualizar</button>
        </div>
        <div id="aiLogStats" class="ai-log-stats"><div class="ai-empty">Carregando...</div></div>
        <div class="studio-split">
            <div class="studio-panel">
                <div class="studio-panel-head"><h4>Execuções de IA</h4><span id="aiRunCount" class="badge badge-neutral">0</span></div>
                <div id="aiRunList" class="ai-log-list"><div class="ai-empty">Nenhuma execução.</div></div>
            </div>
            <div class="studio-panel">
                <div class="studio-panel-head"><h4>Mídia gerada</h4></div>
                <div id="aiMediaLogList" class="ai-log-list"><div class="ai-empty">Nenhum job de mídia.</div></div>
            </div>
        </div>
    </div>
</div>

@include('admin.partials.ai-studio.modals')
@endsection

@section('scripts')
    @include('admin.partials.ai-studio.scripts')
@endsection
