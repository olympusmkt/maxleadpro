@extends('layouts.admin')

@section('title', 'Estúdio de Páginas')
@section('header_title', 'Estúdio de Páginas')
@section('header_subtitle', 'Escolha um modelo, gere páginas para um ou vários leads e acompanhe a fila manual e o acervo por setor.')

@section('header_actions')
    <a href="{{ route('admin.ai-studio.models-compare', ['cols' => 2]) }}" class="btn btn-primary btn-sm">
        <i class="fas fa-columns"></i> Comparar lado a lado
    </a>
    <a href="{{ route('admin.templates') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-layer-group"></i> Biblioteca
    </a>
    <a href="{{ route('admin.page-generator.generated') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-globe"></i> Páginas Geradas
    </a>
    <a href="{{ route('admin.ai-studio') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-wand-magic-sparkles"></i> AI Studio
    </a>
@endsection

@section('styles')
<style>
    .studio-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        gap: 1.25rem;
        align-items: start;
    }
    .studio-main, .studio-side { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    .studio-side { position: sticky; top: 1rem; }
    .studio-card {
        background: linear-gradient(170deg, rgba(28,22,17,0.9), rgba(17,13,10,0.96));
        border: 1px solid var(--border-color);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: none;
    }
    .studio-card-head {
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        background: linear-gradient(180deg, rgba(255,255,255,0.03), transparent);
    }
    .studio-card-title { font-family: var(--font-display); font-size: 1.3rem; font-weight: 400; color: var(--text-primary); display: flex; align-items: center; gap: 0.5rem; }
    .studio-card-title i { color: var(--accent); }
    .studio-card-body { padding: 1.25rem; }
    .studio-card-body.tight { padding: 0.85rem 1rem; }

    .builder-tabs { display: inline-flex; padding: 3px; border-radius: 10px; background: rgba(0,0,0,0.22); border: 1px solid var(--border-color); gap: 3px; }
    .builder-tab {
        border: 0; background: transparent; color: var(--text-secondary); padding: 0.42rem 0.85rem;
        border-radius: 8px; font-size: 0.78rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 0.35rem;
    }
    .builder-tab.active { background: var(--primary-soft); color: #FFF; box-shadow: inset 0 0 0 1px rgba(200,121,74,0.35); }

    .tpl-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
        gap: 0.75rem;
    }
    .tpl-card {
        position: relative;
        text-align: left;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background: rgba(246,239,228,0.025);
        padding: 0.8rem;
        color: var(--text-secondary);
        cursor: pointer;
        transition: var(--transition);
        overflow: hidden;
    }
    .tpl-card::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(350px 150px at 10% 0%, color-mix(in srgb, var(--tpl-accent, #C8794A) 22%, transparent), transparent 70%);
        opacity: 0.55;
        pointer-events: none;
    }
    .tpl-card:hover { border-color: color-mix(in srgb, var(--tpl-accent, #C8794A) 55%, var(--border-color)); transform: translateY(-2px); }
    .tpl-card.active { border-color: var(--tpl-accent, #C8794A); box-shadow: 0 0 0 1px var(--tpl-accent, #C8794A), 0 18px 40px -28px var(--tpl-accent, #C8794A); background: color-mix(in srgb, var(--tpl-accent, #C8794A) 8%, var(--bg-card)); }
    .tpl-filters { display: flex; gap: 0.35rem; flex-wrap: wrap; margin-bottom: 0.7rem; }
    .tpl-filter { border: 1px solid var(--border-color); background: rgba(255,255,255,0.02); color: var(--text-secondary); border-radius: 999px; padding: 0.3rem 0.7rem; font-size: 0.7rem; font-weight: 700; cursor: pointer; }
    .tpl-filter.active { background: var(--primary-soft); color: #FFF; border-color: rgba(200,121,74,0.5); }
    .tpl-top { position: relative; display: flex; align-items: flex-start; justify-content: space-between; gap: 0.4rem; }
    .tpl-icon {
        width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center;
        background: color-mix(in srgb, var(--tpl-accent, #C8794A) 16%, transparent);
        color: var(--tpl-accent, #C8794A); border: 1px solid color-mix(in srgb, var(--tpl-accent, #C8794A) 32%, transparent);
        font-size: 0.9rem;
    }
    .tpl-name { position: relative; font-weight: 800; font-size: 0.85rem; color: var(--text-primary); margin-top: 0.55rem; line-height: 1.25; }
    .tpl-cat { position: relative; font-size: 0.67rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; margin-top: 0.2rem; }
    .tpl-desc { position: relative; font-size: 0.72rem; color: var(--text-secondary); line-height: 1.45; margin-top: 0.45rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .tpl-eye {
        width: 26px; height: 26px; border-radius: 7px; border: 1px solid var(--border-color);
        background: rgba(0,0,0,0.2); color: var(--text-secondary); display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 0.68rem; flex-shrink: 0;
    }
    .tpl-eye:hover { color: #FFF; border-color: var(--border-strong); }

    .lead-toolbar { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; margin-bottom: 0.75rem; }
    .lead-search { flex: 1; min-width: 190px; position: relative; }
    .lead-search i { position: absolute; left: 0.7rem; top: 50%; transform: translateY(-50%); font-size: 0.75rem; color: var(--text-muted); }
    .lead-search input { padding-left: 2rem; }
    .lead-list { max-height: 430px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 10px; background: rgba(0,0,0,0.12); }
    .lead-row {
        display: grid; grid-template-columns: auto minmax(0, 1fr) auto; gap: 0.7rem; align-items: center;
        padding: 0.65rem 0.8rem; border-bottom: 1px solid var(--border-color); cursor: pointer; transition: background 0.18s ease;
    }
    .lead-row:last-child { border-bottom: 0; }
    .lead-row:hover { background: rgba(200,121,74,0.07); }
    .lead-row.checked { background: rgba(200,121,74,0.1); }
    .lead-row input[type="checkbox"] { accent-color: var(--primary); width: 15px; height: 15px; cursor: pointer; }
    .lead-name { font-size: 0.82rem; font-weight: 700; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lead-meta { font-size: 0.7rem; color: var(--text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }
    .lead-meta a { color: var(--accent); text-decoration: none; }
    .lead-badges { display: flex; align-items: center; gap: 0.3rem; flex-wrap: wrap; justify-content: flex-end; max-width: 260px; }
    .lead-score { font-size: 0.68rem; font-weight: 800; color: var(--text-muted); background: rgba(255,255,255,0.04); border: 1px solid var(--border-color); border-radius: 999px; padding: 0.1rem 0.45rem; }
    .lead-empty { padding: 1.4rem; text-align: center; color: var(--text-muted); font-size: 0.8rem; }

    .action-bar {
        display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;
        margin-top: 1rem; padding: 0.85rem 1rem; border: 1px solid var(--border-color); border-radius: 11px;
        background: linear-gradient(90deg, rgba(200,121,74,0.1), rgba(231,178,106,0.04));
    }
    .action-bar-info { font-size: 0.8rem; color: var(--text-secondary); }
    .action-bar-info strong { color: var(--text-primary); }
    .action-bar-buttons { display: flex; gap: 0.45rem; flex-wrap: wrap; }

    .url-pane { display: none; }
    .url-pane.active { display: block; }
    .lead-pane { display: none; }
    .lead-pane.active { display: block; }

    .recent-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 0.85rem; }
    .recent-card { border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; background: rgba(246,239,228,0.025); }
    .recent-cover { height: 96px; background: #140F0B; position: relative; overflow: hidden; }
    .recent-cover img { width: 100%; height: 100%; object-fit: cover; }
    .recent-cover .tpl-pill { position: absolute; top: 7px; left: 7px; font-size: 0.62rem; background: rgba(11,9,7,0.82); border: 1px solid rgba(255,255,255,0.12); color: #F6EFE4; border-radius: 999px; padding: 0.12rem 0.45rem; }
    .recent-body { padding: 0.7rem 0.8rem; }
    .recent-name { font-size: 0.82rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .recent-meta { font-size: 0.68rem; color: var(--text-muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .recent-actions { display: flex; gap: 0.3rem; margin-top: 0.55rem; }

    .side-list { display: flex; flex-direction: column; gap: 0.45rem; }
    .side-item {
        display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
        padding: 0.55rem 0.6rem; border: 1px solid var(--border-color); border-radius: 9px;
        background: rgba(255,255,255,0.02); font-size: 0.76rem; color: var(--text-secondary);
    }
    .side-item strong { color: var(--text-primary); font-size: 0.78rem; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .side-item small { color: var(--text-muted); font-size: 0.66rem; display: block; margin-top: 1px; }
    .side-item .side-actions { display: flex; gap: 0.3rem; flex-shrink: 0; }
    .side-empty { font-size: 0.76rem; color: var(--text-muted); padding: 0.4rem 0.1rem; }
    .sector-row { display: flex; align-items: center; gap: 0.55rem; font-size: 0.74rem; color: var(--text-secondary); padding: 0.3rem 0; }
    .sector-bar { flex: 1; height: 5px; border-radius: 99px; background: rgba(198,184,168,0.16); overflow: hidden; }
    .sector-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, var(--primary), var(--accent)); }

    @media (max-width: 1100px) {
        .studio-grid { grid-template-columns: 1fr; }
        .studio-side { position: static; }
    }
    @media (max-width: 640px) {
        .tpl-grid { grid-template-columns: 1fr 1fr; }
        .lead-badges { display: none; }
        .action-bar { align-items: stretch; }
        .action-bar-buttons { width: 100%; }
        .action-bar-buttons .btn { flex: 1; justify-content: center; }
        .recent-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="page-stack">
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:1rem;">
            <i class="fas fa-circle-exclamation"></i>
            <div style="flex:1;">
                <strong>Revise os dados:</strong>
                <ul style="margin:0.35rem 0 0 1rem; padding:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="metric-strip">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-value">{{ number_format($stats['leads'], 0, ',', '.') }}</div>
                <div class="stat-label">Leads na base</div>
                <div class="stat-meta">{{ $stats['ready'] }} com site próprio</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--success-soft); color:#B4D6B6;"><i class="fas fa-bolt"></i></div>
            <div>
                <div class="stat-value">{{ number_format($stats['ready'], 0, ',', '.') }}</div>
                <div class="stat-label">Prontos para gerar</div>
                <div class="stat-meta">{{ $stats['pending_ready'] }} ainda sem página</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--warning-soft); color:#F2CE8E;"><i class="fas fa-clock"></i></div>
            <div>
                <div class="stat-value">{{ number_format($stats['queued'], 0, ',', '.') }}</div>
                <div class="stat-label">Fila manual</div>
                <div class="stat-meta">{{ $stats['manual'] }} sem site/rede social</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--info-soft); color:#B9D2DE;"><i class="fas fa-globe"></i></div>
            <div>
                <div class="stat-value">{{ number_format($stats['pages'], 0, ',', '.') }}</div>
                <div class="stat-label">Páginas geradas</div>
                <div class="stat-meta">{{ $stats['templates'] }} modelos no catálogo</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(231,178,106,0.15); color:#EBC29F;"><i class="fas fa-bookmark"></i></div>
            <div>
                <div class="stat-value">{{ number_format($stats['custom_templates'], 0, ',', '.') }}</div>
                <div class="stat-label">Templates salvos</div>
                <div class="stat-meta">criados a partir de páginas aprovadas</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(143,174,191,0.15); color:#B9D2DE;"><i class="fas fa-images"></i></div>
            <div>
                <div class="stat-value">{{ $stats['sectors'] }}</div>
                <div class="stat-label">Setores mapeados</div>
                <div class="stat-meta">{{ $stats['sector_images'] }} imagens no acervo</div>
            </div>
        </div>
    </div>

    <div class="studio-grid">
        <div class="studio-main">
            <div class="studio-card" id="builder">
                <div class="studio-card-head">
                    <div>
                        <div class="studio-card-title"><i class="fas fa-wand-magic-sparkles"></i> Criar nova página</div>
                        <div class="card-subtitle">Escolha o modelo, selecione um ou vários leads e gere em segundos.</div>
                    </div>
                    <div class="builder-tabs">
                        <button type="button" class="builder-tab active" id="tabLead" onclick="switchPane('lead')">
                            <i class="fas fa-list-check"></i> Cliente da base
                        </button>
                        <button type="button" class="builder-tab" id="tabUrl" onclick="switchPane('url')">
                            <i class="fas fa-link"></i> Colar URL
                        </button>
                    </div>
                </div>

                @php
                    $officialOrder = [
                        'estilo-editorial',
                        'estilo-cinematografico',
                        'estilo-scroll-craft',
                        'estilo-mouse-scrub',
                        'estilo-motionsites',
                        'estilo-gsap',
                    ];
                    $orderedTemplates = [];
                    foreach ($officialOrder as $oSlug) {
                        if (isset($templates[$oSlug])) {
                            $orderedTemplates[$oSlug] = $templates[$oSlug] + ['studio_group' => 'official'];
                        }
                    }
                    foreach ($templates as $tSlug => $tMeta) {
                        if (! isset($orderedTemplates[$tSlug]) && ($tMeta['tier'] ?? '') === 'basic') {
                            $orderedTemplates[$tSlug] = $tMeta + ['studio_group' => 'basic'];
                        }
                    }
                    foreach ($templates as $tSlug => $tMeta) {
                        if (! isset($orderedTemplates[$tSlug]) && ! empty($tMeta['custom'])) {
                            $orderedTemplates[$tSlug] = $tMeta + ['studio_group' => 'custom'];
                        }
                    }
                    foreach ($templates as $tSlug => $tMeta) {
                        if (! isset($orderedTemplates[$tSlug])) {
                            $orderedTemplates[$tSlug] = $tMeta + ['studio_group' => 'legacy'];
                        }
                    }
                    $officialCount = count(array_filter($orderedTemplates, fn ($t) => ($t['studio_group'] ?? '') === 'official'));
                    $basicCount = count(array_filter($orderedTemplates, fn ($t) => ($t['studio_group'] ?? '') === 'basic'));
                    $customCount = count(array_filter($orderedTemplates, fn ($t) => ($t['studio_group'] ?? '') === 'custom'));
                    $legacyCount = count(array_filter($orderedTemplates, fn ($t) => ($t['studio_group'] ?? '') === 'legacy'));
                    $defaultSlug = $officialCount > 0 ? array_key_first($orderedTemplates) : array_key_first($templates);
                @endphp

                <div class="studio-card-body">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:0.6rem; flex-wrap:wrap; margin-bottom:0.6rem;">
                        <div style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted);">
                            1. Escolha o estilo visual
                        </div>
                        <div id="selectedTemplateLabel" style="font-size:0.74rem; color:var(--text-secondary);"></div>
                    </div>

                    <div style="display:flex; align-items:center; justify-content:space-between; gap:0.6rem; flex-wrap:wrap; border:1px solid rgba(255,255,255,0.08); background:rgba(255,255,255,0.02); border-radius:9px; padding:0.48rem 0.7rem; margin-bottom:0.7rem;">
                        <div style="font-size:0.72rem; color:var(--text-secondary);">
                            <strong style="color:#FAF6F0;">Padrão Oficial</strong>
                            · Playbook 14 Setores · Funil 9 Blocos · Compliance · 0 tokens
                        </div>
                        <a href="{{ route('admin.ai-studio.models-compare', ['cols' => 2]) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-columns"></i> Comparar lado a lado
                        </a>
                    </div>

                    <div class="tpl-filters">
                        <button type="button" class="tpl-filter active" data-filter="official" onclick="filterTemplates('official', this)">6 Estilos Oficiais · Flagship 5k+ ({{ $officialCount }})</button>
                        <button type="button" class="tpl-filter" data-filter="basic" onclick="filterTemplates('basic', this)">Linha Básica · Giro de Caixa ({{ $basicCount }})</button>
                        <button type="button" class="tpl-filter" data-filter="custom" onclick="filterTemplates('custom', this)">Personalizados ({{ $customCount }})</button>
                        <button type="button" class="tpl-filter" data-filter="legacy" onclick="filterTemplates('legacy', this)">Backup v1 ({{ $legacyCount }})</button>
                    </div>

                    <div class="tpl-grid" id="templateGrid">
                        @foreach($orderedTemplates as $slug => $tpl)
                            @php $group = $tpl['studio_group'] ?? 'legacy'; @endphp
                            <div class="tpl-card {{ $slug === $defaultSlug ? 'active' : '' }}" data-slug="{{ $slug }}" data-name="{{ $tpl['name'] }}" data-preview-url="{{ route('admin.page-generator.mockup', $slug) }}" data-kind="{{ $group }}" style="--tpl-accent: {{ $tpl['accent'] ?? '#C8794A' }}; {{ $group !== 'official' ? 'display:none;' : '' }}" onclick="selectTemplate('{{ $slug }}', this)">
                                <div class="tpl-top">
                                    <div class="tpl-icon"><i class="fas {{ $tpl['icon'] ?? 'fa-layer-group' }}"></i></div>
                                    <div style="display:flex; gap:0.25rem; align-items:center;">
                                        @if(!empty($tpl['custom']))
                                            <span class="badge badge-success" style="font-size:0.58rem;">Personalizado</span>
                                            @if(!empty($tpl['custom_variables_count']))
                                                <span class="badge badge-info" style="font-size:0.58rem;">{{ $tpl['custom_variables_count'] }} var.</span>
                                            @endif
                                        @endif
                                        <button type="button" class="tpl-eye" title="Ver mockup" onclick="event.stopPropagation(); openTemplatePreview('{{ $slug }}', this.closest('.tpl-card').dataset.name)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="tpl-name">{{ $tpl['name'] }}</div>
                                <div class="tpl-cat">{{ $tpl['category'] ?? 'Modelo' }}</div>
                                <div class="tpl-desc">{{ $tpl['description'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="lead-pane active" id="paneLead" style="margin-top:1.35rem;">
                        <form id="generateForm" method="POST" action="{{ route('admin.page-generator.batchSniff') }}" onsubmit="return submitGenerate(event)">
                            @csrf
                            <input type="hidden" name="lead_id" id="selectedLeadIds" value="">
                            <input type="hidden" name="template_name" id="formTemplate" value="{{ $defaultSlug }}">

                            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.6rem; flex-wrap:wrap; margin-bottom:0.6rem;">
                                <div style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted);">
                                    2. Selecione os leads
                                </div>
                                <span id="visibleLeadsCount" style="font-size:0.7rem; color:var(--text-muted);"></span>
                            </div>

                            <div class="lead-toolbar">
                                <div class="lead-search">
                                    <i class="fas fa-magnifying-glass"></i>
                                    <input type="text" class="form-control" id="leadSearch" placeholder="Buscar por nome, nicho, site ou tipo..." oninput="filterLeads()">
                                </div>
                                <label style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.73rem; color:var(--text-secondary); cursor:pointer; white-space:nowrap;">
                                    <input type="checkbox" id="checkVisible" onchange="toggleAllVisible(this.checked)" style="accent-color:var(--primary);">
                                    Todos visíveis
                                </label>
                                <button type="button" class="btn btn-ghost btn-sm" onclick="clearSelection()"><i class="fas fa-eraser"></i></button>
                            </div>

                            <div class="lead-list" id="leadList">
                                @forelse($leads as $lead)
                                    @php
                                        $type = $lead->website_type ?? 'none';
                                        $typeLabel = $type === 'custom' ? 'Site próprio' : ($type === 'generic' ? 'Rede social' : 'Sem site');
                                        $typeClass = $type === 'custom' ? 'badge-success' : ($type === 'generic' ? 'badge-warning' : 'badge-danger');
                                        $url = trim((string) ($lead->website ?? ''));
                                        $search = mb_strtolower(($lead->name ?? '').' '.($lead->niche ?? '').' '.$url.' '.$typeLabel, 'UTF-8');
                                    @endphp
                                    <label class="lead-row" data-search="{{ $search }}" data-id="{{ $lead->id }}">
                                        <input type="checkbox" name="lead_check" value="{{ $lead->id }}" onchange="syncSelected()">
                                        <div style="min-width:0;">
                                            <div class="lead-name" title="{{ $lead->name }}">{{ $lead->name }}</div>
                                            <div class="lead-meta">
                                                {{ $lead->niche ?: 'Sem nicho' }}
                                                @if($url)
                                                    · <a href="{{ $url }}" target="_blank" rel="noopener" onclick="event.preventDefault(); event.stopPropagation(); window.open(this.href, '_blank', 'noopener');">{{ preg_replace('~^https?://~i', '', $url) }}</a>
                                                @else
                                                    · sem site
                                                @endif
                                            </div>
                                        </div>
                                        <div class="lead-badges">
                                            <span class="badge {{ $typeClass }}" style="font-size:0.6rem;">{{ $typeLabel }}</span>
                                            @if($lead->manual_page_required)
                                                <span class="badge badge-warning" style="font-size:0.6rem;">Fila manual</span>
                                            @endif
                                            @if($lead->generated_pages_count > 0)
                                                <span class="badge badge-info" style="font-size:0.6rem;">{{ $lead->generated_pages_count }} pág.</span>
                                            @endif
                                            @if($lead->rating > 0)
                                                <span style="font-size:0.66rem; color:#F2CE8E; white-space:nowrap;"><i class="fas fa-star"></i> {{ number_format((float) $lead->rating, 1, ',', '') }}</span>
                                            @endif
                                            <span class="lead-score" title="Score de perfil">S{{ (int) $lead->profile_score }}</span>
                                        </div>
                                    </label>
                                @empty
                                    <div class="lead-empty">Nenhum lead na base. Comece pela Captação de Leads.</div>
                                @endforelse
                                <div class="lead-empty" id="leadNoResults" style="display:none;">Nenhum lead encontrado para esta busca.</div>
                            </div>

                            <div class="action-bar">
                                <div class="action-bar-info">
                                    <strong id="selectedCount">0</strong> lead(s) selecionado(s)
                                    <span id="selectedTemplateHint" style="display:block; font-size:0.7rem; color:var(--text-muted); margin-top:2px;"></span>
                                </div>
                                <div class="action-bar-buttons">
                                    <button type="button" class="btn btn-secondary btn-sm" id="queueBtn" onclick="queueSelected()" disabled>
                                        <i class="fas fa-clock"></i> Enviar p/ fila manual
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-sm" id="generateBtn" disabled>
                                        <i class="fas fa-bolt"></i> <span id="generateBtnText">Gerar página</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <form id="queueForm" method="POST" action="{{ route('admin.page-generator.batchManual') }}" style="display:none;">
                            @csrf
                            <input type="hidden" name="lead_id" id="queueLeadIds" value="">
                        </form>
                    </div>

                    <div class="url-pane" id="paneUrl" style="margin-top:1.35rem;">
                        <form id="urlForm" method="POST" action="{{ route('admin.page-generator.sniffUrl') }}" onsubmit="return submitUrl(event)">
                            @csrf
                            <input type="hidden" name="template_name" id="urlTemplate" value="{{ $defaultSlug }}">
                            <div class="form-group">
                                <label class="form-label">URL do site do cliente *</label>
                                <input type="text" name="manual_url" class="form-control" placeholder="https://site-do-cliente.com.br" required>
                            </div>
                            <div class="grid-2" style="gap:0.85rem;">
                                <div class="form-group">
                                    <label class="form-label">Nome do cliente</label>
                                    <input type="text" name="manual_name" class="form-control" placeholder="Opcional — detectamos pelo site">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nicho / setor</label>
                                    <input type="text" name="manual_niche" class="form-control" placeholder="Ex.: Restaurante, Advocacia, Odontologia">
                                </div>
                            </div>
                            <div class="grid-2" style="gap:0.85rem;">
                                <div class="form-group">
                                    <label class="form-label">WhatsApp / telefone</label>
                                    <input type="text" name="manual_phone" class="form-control" placeholder="(00) 00000-0000">
                                </div>
                                <div class="form-group" style="display:flex; align-items:flex-end;">
                                    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                                        <i class="fas fa-clone"></i> Clonar site e gerar página
                                    </button>
                                </div>
                            </div>
                            <div style="font-size:0.73rem; color:var(--text-muted); line-height:1.55;">
                                O sniffer extrai textos, cores, logo e imagens. Duplicatas são reaproveitadas automaticamente.
                                O modelo selecionado acima é usado nesta geração.
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="studio-card">
                <div class="studio-card-head">
                    <div>
                        <div class="studio-card-title"><i class="fas fa-clock-rotate-left"></i> Últimas páginas</div>
                        <div class="card-subtitle">Acesse o preview, edite com IA ou abra a galeria completa.</div>
                    </div>
                    <a href="{{ route('admin.page-generator.generated') }}" class="btn btn-secondary btn-sm">Ver todas <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="studio-card-body">
                    @if($recentPages->isEmpty())
                        <div style="text-align:center; padding:1.5rem; color:var(--text-muted); font-size:0.82rem;">
                            <i class="fas fa-globe" style="font-size:1.8rem; opacity:0.35; display:block; margin-bottom:0.5rem;"></i>
                            Nenhuma página gerada ainda. Escolha um lead acima para começar.
                        </div>
                    @else
                        <div class="recent-grid">
                            @foreach($recentPages as $page)
                                @php
                                    $copy = $page->copy_data ?? [];
                                    $cover = $copy['HERO_IMAGE'] ?? ($copy['scraped_images'][0] ?? null);
                                    $tplInfo = $templates[$page->template_name] ?? null;
                                @endphp
                                <div class="recent-card">
                                    <div class="recent-cover">
                                        @if($cover)
                                            <img src="{{ $cover }}" alt="{{ $page->lead->name ?? 'Página' }}" loading="lazy" onerror="this.style.display='none';">
                                        @endif
                                        <span class="tpl-pill">{{ $tplInfo['name'] ?? $page->template_name }}</span>
                                    </div>
                                    <div class="recent-body">
                                        <div class="recent-name">{{ $page->lead->name ?? 'Lead #'.$page->lead_id }}</div>
                                        <div class="recent-meta">{{ $page->lead->niche ?? 'Geral' }} · {{ $page->updated_at->diffForHumans() }}</div>
                                        <div class="recent-actions">
                                            <a href="{{ route('admin.page-generator.preview', $page->id) }}" target="_blank" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                                                <i class="fas fa-eye"></i> Preview
                                            </a>
                                            <a href="{{ route('admin.ai-studio', ['page' => $page->id]) }}" class="btn btn-secondary btn-sm" title="Editar com IA">
                                                <i class="fas fa-wand-magic-sparkles"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <aside class="studio-side">
            <div class="studio-card">
                <div class="studio-card-head">
                    <div class="studio-card-title" style="font-size:0.9rem;"><i class="fas fa-bookmark"></i> Templates salvos</div>
                    <a href="{{ route('admin.page-generator.generated') }}" class="btn btn-ghost btn-sm" title="Gerenciar"><i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="studio-card-body tight">
                    @if($customTemplates->isEmpty())
                        <div class="side-empty">
                            Nenhum template salvo ainda. Edite uma página com IA, aprove e use <strong>Salvar como novo template</strong>.
                        </div>
                    @else
                        <div class="side-list">
                            @foreach($customTemplates->take(6) as $custom)
                                <div class="side-item">
                                    <div style="min-width:0;">
                                        <strong title="{{ $custom->name }}">{{ $custom->name }}</strong>
                                        <small>{{ $custom->category }} · base {{ $custom->base_template }}</small>
                                    </div>
                                    <div class="side-actions">
                                        <a href="{{ route('admin.page-generator.mockup', $custom->slug) }}" target="_blank" class="btn btn-secondary btn-sm" title="Ver mockup"><i class="fas fa-eye"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="studio-card">
                <div class="studio-card-head">
                    <div class="studio-card-title" style="font-size:0.9rem;"><i class="fas fa-clock"></i> Fila manual</div>
                    <span class="badge badge-warning" style="font-size:0.65rem;">{{ $stats['queued'] }}</span>
                </div>
                <div class="studio-card-body tight">
                    @if($manualLeads->isEmpty())
                        <div class="side-empty">Nenhum lead aguardando geração manual.</div>
                    @else
                        <div class="side-list">
                            @foreach($manualLeads as $lead)
                                <div class="side-item">
                                    <div style="min-width:0;">
                                        <strong title="{{ $lead->name }}">{{ $lead->name }}</strong>
                                        <small>{{ $lead->niche ?: 'Sem nicho' }} · {{ $lead->website ? 'rede social' : 'sem site' }}</small>
                                    </div>
                                    <div class="side-actions">
                                        <a href="{{ route('admin.leads') }}?search={{ urlencode($lead->name) }}" class="btn btn-secondary btn-sm" title="Ver lead"><i class="fas fa-user"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="studio-card">
                <div class="studio-card-head">
                    <div class="studio-card-title" style="font-size:0.9rem;"><i class="fas fa-images"></i> Acervo por setor</div>
                    <span class="badge badge-neutral" style="font-size:0.65rem;">{{ $stats['sector_images'] }} imagens</span>
                </div>
                <div class="studio-card-body tight">
                    @foreach(collect($sectorCatalog)->where('image_count', '>', 0)->sortByDesc('image_count')->take(8) as $sector)
                        <div class="sector-row" title="{{ $sector['slug'] }}">
                            <i class="fas {{ $sector['icon'] }}" style="color:{{ $sector['accent'] }}; width:14px;"></i>
                            <span style="width:92px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $sector['label'] }}</span>
                            <div class="sector-bar"><span style="width: {{ min(100, ($sector['image_count'] / 4) * 100) }}%;"></span></div>
                            <span style="font-size:0.66rem; color:var(--text-muted);">{{ $sector['image_count'] }}/4</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="studio-card">
                <div class="studio-card-head">
                    <div class="studio-card-title" style="font-size:0.9rem;"><i class="fas fa-bolt"></i> Atalhos</div>
                </div>
                <div class="studio-card-body tight">
                    <div class="side-list">
                        <a href="{{ route('admin.ai-studio') }}" class="side-item" style="text-decoration:none;">
                            <div><strong>AI Studio</strong><small>editar páginas e templates por prompt</small></div>
                            <i class="fas fa-arrow-right" style="opacity:0.5;"></i>
                        </a>
                        <a href="{{ route('admin.page-generator.generated') }}" class="side-item" style="text-decoration:none;">
                            <div><strong>Páginas Geradas</strong><small>preview, variáveis e templates salvos</small></div>
                            <i class="fas fa-arrow-right" style="opacity:0.5;"></i>
                        </a>
                        <a href="{{ route('admin.leads') }}" class="side-item" style="text-decoration:none;">
                            <div><strong>Ranking & Base</strong><small>filtrar e priorizar leads</small></div>
                            <i class="fas fa-arrow-right" style="opacity:0.5;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Modal: preview do template -->
    <div id="templatePreviewModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
        <div class="modal-box" style="max-width: 1100px; padding: 1rem;">
            <div class="modal-header" style="margin-bottom:0.7rem;">
                <h3 class="modal-title" style="font-size:1rem;"><i class="fas fa-eye" style="color:var(--accent);"></i> <span id="templatePreviewTitle">Preview do modelo</span></h3>
                <button type="button" class="modal-close" onclick="document.getElementById('templatePreviewModal').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
            <div style="height:70vh; border:1px solid var(--border-color); border-radius:10px; overflow:hidden; background:#FFF;">
                <iframe id="templatePreviewFrame" src="about:blank" style="width:100%; height:100%; border:0;" title="Preview do template"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const STUDIO = {
        template: @json($defaultSlug ?? array_key_first($templates)),
        templateName: @json($orderedTemplates[$defaultSlug]['name'] ?? ($templates[array_key_first($templates)]['name'] ?? 'Modelo')),
        presetTemplate: @json($presetTemplate),
        mockupUrl: @json(route('admin.page-generator.mockup', 'SLUG')),
    };

    function filterTemplates(kind, btn) {
        document.querySelectorAll('.tpl-filter').forEach(tab => tab.classList.toggle('active', tab === btn));
        document.querySelectorAll('#templateGrid .tpl-card').forEach(card => {
            card.style.display = (kind === 'all' || card.dataset.kind === kind) ? '' : 'none';
        });
    }

    function selectTemplate(slug, el) {
        STUDIO.template = slug;
        STUDIO.templateName = el?.dataset?.name || slug;
        document.querySelectorAll('#templateGrid .tpl-card').forEach(card => card.classList.toggle('active', card.dataset.slug === slug));
        document.getElementById('formTemplate').value = slug;
        document.getElementById('urlTemplate').value = slug;
        document.getElementById('selectedTemplateLabel').innerHTML = '<i class="fas fa-check-circle" style="color:#B4D6B6;"></i> ' + escapeStudio(STUDIO.templateName);
        document.getElementById('selectedTemplateHint').textContent = 'Modelo: ' + STUDIO.templateName;
        checkSelectionState();
    }

    function switchPane(pane) {
        document.getElementById('tabLead').classList.toggle('active', pane === 'lead');
        document.getElementById('tabUrl').classList.toggle('active', pane === 'url');
        document.getElementById('paneLead').classList.toggle('active', pane === 'lead');
        document.getElementById('paneUrl').classList.toggle('active', pane === 'url');
    }

    function escapeStudio(value) {
        return String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function selectedCheckboxes() {
        return Array.from(document.querySelectorAll('#leadList input[name="lead_check"]:checked'));
    }

    function syncSelected() {
        const selected = selectedCheckboxes();
        document.querySelectorAll('#leadList .lead-row').forEach(row => {
            const check = row.querySelector('input[name="lead_check"]');
            row.classList.toggle('checked', !!check?.checked);
        });
        document.getElementById('selectedCount').textContent = selected.length;
        document.getElementById('generateBtnText').textContent = selected.length > 1 ? `Gerar ${selected.length} páginas` : 'Gerar página';
        checkSelectionState();
    }

    function checkSelectionState() {
        const count = selectedCheckboxes().length;
        const disabled = count === 0;
        document.getElementById('generateBtn').disabled = disabled;
        document.getElementById('queueBtn').disabled = disabled;
        document.getElementById('selectedLeadIds').value = selectedCheckboxes().map(i => i.value).join(',');
        document.getElementById('queueLeadIds').value = document.getElementById('selectedLeadIds').value;
    }

    function filterLeads() {
        const query = (document.getElementById('leadSearch').value || '').toLowerCase().trim();
        let visible = 0;
        document.querySelectorAll('#leadList .lead-row').forEach(row => {
            const match = !query || (row.dataset.search || '').includes(query);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        document.getElementById('visibleLeadsCount').textContent = visible + ' lead(s) visível(is)';
        document.getElementById('leadNoResults').style.display = visible === 0 ? '' : 'none';
    }

    function toggleAllVisible(checked) {
        document.querySelectorAll('#leadList .lead-row').forEach(row => {
            if (row.style.display === 'none') return;
            const input = row.querySelector('input[name="lead_check"]');
            if (input) input.checked = checked;
        });
        syncSelected();
    }

    function clearSelection() {
        document.querySelectorAll('#leadList input[name="lead_check"]').forEach(input => input.checked = false);
        const checkVisible = document.getElementById('checkVisible');
        if (checkVisible) checkVisible.checked = false;
        syncSelected();
    }

    function submitGenerate(event) {
        const count = selectedCheckboxes().length;
        if (count === 0) {
            event.preventDefault();
            showToast('Selecione pelo menos um lead.', 'error');
            return false;
        }
        document.getElementById('selectedLeadIds').value = selectedCheckboxes().map(i => i.value).join(',');
        showLoader();
        return true;
    }

    function queueSelected() {
        const selected = selectedCheckboxes();
        if (selected.length === 0) {
            showToast('Selecione pelo menos um lead.', 'error');
            return;
        }
        if (!confirm(`Enviar ${selected.length} lead(s) para a fila de geração manual?`)) return;
        document.getElementById('queueLeadIds').value = selected.map(i => i.value).join(',');
        showLoader();
        document.getElementById('queueForm').submit();
    }

    function submitUrl(event) {
        if (!document.querySelector('#urlForm input[name="manual_url"]').value.trim()) {
            event.preventDefault();
            showToast('Informe a URL do site.', 'error');
            return false;
        }
        showLoader();
        return true;
    }

    function openTemplatePreview(slug, name) {
        document.getElementById('templatePreviewTitle').textContent = 'Preview · ' + name;
        const frame = document.getElementById('templatePreviewFrame');
        frame.src = STUDIO.mockupUrl.replace('SLUG', encodeURIComponent(slug)) + '?v=' + Date.now();
        document.getElementById('templatePreviewModal').classList.add('open');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const preset = STUDIO.presetTemplate
            ? document.querySelector(`#templateGrid .tpl-card[data-slug="${STUDIO.presetTemplate}"]`)
            : null;
        if (preset && preset.dataset.kind && preset.dataset.kind !== 'official') {
            const tab = document.querySelector(`.tpl-filter[data-filter="${preset.dataset.kind}"]`);
            if (tab) filterTemplates(preset.dataset.kind, tab);
        }
        const first = preset || document.querySelector('#templateGrid .tpl-card[data-kind="official"]') || document.querySelector('#templateGrid .tpl-card');
        if (first) selectTemplate(first.dataset.slug, first);
        filterLeads();
        syncSelected();
    });
</script>
@include('admin.partials.hover-preview-stage')
@endsection
