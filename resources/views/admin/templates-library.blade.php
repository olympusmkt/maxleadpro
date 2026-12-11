@extends('layouts.admin')

@section('title', 'Biblioteca de Modelos')
@section('header_title', 'Biblioteca de Modelos')

@section('header_actions')
    <div style="display:flex; gap:6px; align-items:center;">
        <a href="{{ route('admin.ai-studio.models-compare', ['cols' => 2]) }}" class="btn btn-primary btn-sm" id="libTopCompareLink">
            <i class="fas fa-columns"></i> Comparar lado a lado
        </a>
        <a href="{{ route('admin.page-generator') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-wand-magic-sparkles"></i> Estúdio
        </a>
        <a href="{{ route('admin.ai-studio') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-robot"></i> AI Studio
        </a>
    </div>
@endsection

@section('styles')
<style>
    /* Cabeçalho compacto e limpo */
    .main-content {
        padding: 0.75rem 1.4rem 2rem !important;
    }
    .topbar {
        padding: 0 0 0.65rem !important;
        margin-bottom: 0.9rem !important;
        align-items: center !important;
    }
    .topbar-left {
        padding-left: 0 !important;
        gap: 0.15rem !important;
    }
    .topbar-left::before,
    .topbar-kicker,
    .page-subtitle {
        display: none !important;
    }
    .page-title {
        font-size: 1.25rem !important;
        line-height: 1.15 !important;
    }

    /* Faixa discreta de métricas + seletor de setor único */
    .lib-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 0.55rem 0.85rem;
        margin-bottom: 1rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 10px;
    }
    .lib-kpi-strip {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        font-size: 0.74rem;
        color: rgba(235, 228, 218, 0.62);
    }
    .lib-kpi-strip strong {
        color: #FAF6F0;
        font-weight: 700;
        margin-right: 3px;
    }
    .lib-kpi-sep {
        color: rgba(255, 255, 255, 0.16);
    }
    .lib-sector-control {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0.28rem 0.65rem;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.03);
    }
    .lib-sector-control label {
        font-size: 0.71rem;
        font-weight: 600;
        color: rgba(235, 228, 218, 0.58);
        margin: 0;
        white-space: nowrap;
    }
    .lib-sector-control select {
        background: transparent;
        border: 0;
        color: #FAF6F0;
        font-size: 0.75rem;
        font-weight: 600;
        outline: none;
        cursor: pointer;
    }
    .lib-sector-control select option {
        background: #141416;
        color: #FAF6F0;
    }

    /* Seção principal: 6 Estilos Oficiais */
    .lib-official-section {
        margin-bottom: 1.5rem;
    }
    .lib-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }
    .lib-section-title {
        font-size: 0.98rem;
        font-weight: 700;
        color: #FAF6F0;
        letter-spacing: -0.01em;
    }
    .lib-intrinsic-line {
        font-size: 0.72rem;
        color: rgba(235, 228, 218, 0.52);
        margin-top: 0.2rem;
    }
    .lib-official-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
    }
    @media (max-width: 1100px) {
        .lib-official-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 680px) {
        .lib-official-grid { grid-template-columns: 1fr; }
    }

    /* Card oficial sóbrio com mini-preview real */
    .lib-official-card {
        background: #101012;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: border-color 0.18s ease, transform 0.18s ease;
    }
    .lib-official-card:hover {
        border-color: rgba(244, 238, 228, 0.26);
        transform: translateY(-2px);
    }
    .lib-thumb-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        background: #08080A;
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        overflow: hidden;
    }
    .lib-thumb-iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 1280px;
        height: 800px;
        border: 0;
        transform-origin: top left;
        pointer-events: none;
        background: #FFFFFF;
    }
    .lib-thumb-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        padding: 0.5rem;
        background: linear-gradient(180deg, transparent 60%, rgba(0, 0, 0, 0.55) 100%);
        opacity: 0;
        transition: opacity 0.16s ease;
    }
    .lib-official-card:hover .lib-thumb-overlay {
        opacity: 1;
    }
    .lib-official-body {
        padding: 0.85rem 0.95rem 0.9rem;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        flex: 1;
    }
    .lib-official-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .lib-official-name {
        font-size: 0.86rem;
        font-weight: 700;
        color: #FAF6F0;
        line-height: 1.25;
    }
    .lib-official-skill {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.64rem;
        color: rgba(235, 228, 218, 0.45);
        flex-shrink: 0;
    }
    .lib-official-desc {
        font-size: 0.73rem;
        color: rgba(235, 228, 218, 0.62);
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 34px;
    }
    .lib-official-actions {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: auto;
        padding-top: 0.5rem;
    }

    /* Botões sóbrios para cards */
    .lib-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 29px;
        padding: 0 0.65rem;
        border-radius: 7px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.03);
        color: rgba(244, 238, 228, 0.82);
        font-size: 0.72rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .lib-btn:hover {
        background: rgba(255, 255, 255, 0.09);
        color: #FFFFFF;
        border-color: rgba(255, 255, 255, 0.22);
    }
    .lib-btn-primary {
        background: rgba(244, 238, 228, 0.12);
        border-color: rgba(244, 238, 228, 0.26);
        color: #FAF6F0;
    }
    .lib-btn-primary:hover {
        background: #FAF6F0;
        color: #111113;
    }

    /* Abas limpas do catálogo complementar */
    .lib-nav-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-bottom: 0.7rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .lib-tabs {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
        padding: 3px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.07);
    }
    .lib-tab {
        border: 0;
        background: transparent;
        color: rgba(235, 228, 218, 0.58);
        border-radius: 6px;
        padding: 0.36rem 0.75rem;
        font-size: 0.74rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .lib-tab:hover {
        color: #FAF6F0;
    }
    .lib-tab.active {
        background: #FAF6F0;
        color: #111113;
    }

    /* Grades secundárias (Prontos, Personalizados, Skills legadas) */
    .lib-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(255px, 1fr));
        gap: 0.85rem;
    }
    .lib-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.075);
        border-radius: 11px;
        padding: 0.9rem;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        transition: border-color 0.16s ease;
    }
    .lib-card:hover {
        border-color: rgba(255, 255, 255, 0.18);
    }
    .lib-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .lib-card-name {
        font-size: 0.84rem;
        font-weight: 700;
        color: #FAF6F0;
        line-height: 1.25;
    }
    .lib-card-tag {
        font-size: 0.62rem;
        font-weight: 600;
        color: rgba(235, 228, 218, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 5px;
        padding: 0.12rem 0.4rem;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .lib-card-sub {
        font-size: 0.68rem;
        color: rgba(235, 228, 218, 0.45);
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }
    .lib-card-desc {
        font-size: 0.73rem;
        color: rgba(235, 228, 218, 0.62);
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 34px;
    }
    .lib-vars {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
        margin-top: 2px;
        max-height: 44px;
        overflow: hidden;
    }
    .lib-var {
        font-size: 0.6rem;
        padding: 0.08rem 0.36rem;
        border-radius: 4px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: rgba(235, 228, 218, 0.52);
    }
    .lib-actions {
        display: flex;
        gap: 5px;
        margin-top: auto;
        padding-top: 0.55rem;
        flex-wrap: wrap;
    }
    .lib-empty {
        border: 1px dashed rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        padding: 1.75rem;
        text-align: center;
        color: rgba(235, 228, 218, 0.52);
        font-size: 0.8rem;
        grid-column: 1 / -1;
    }

    /* Famílias de Skills Cinematográficas */
    .lib-skills-wrap {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .lib-family-block {
        background: rgba(255, 255, 255, 0.015);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 12px;
        padding: 0.95rem 1rem;
    }
    .lib-family-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 0.7rem;
        padding-bottom: 0.55rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }
    .lib-family-title {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: rgba(244, 238, 228, 0.86);
    }
    .lib-family-meta {
        font-size: 0.7rem;
        color: rgba(235, 228, 218, 0.45);
    }
    .lib-skill-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin-bottom: 0.8rem;
    }
    .lib-skill-pill {
        font-size: 0.69rem;
        font-weight: 600;
        color: rgba(235, 228, 218, 0.6);
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 6px;
        padding: 0.2rem 0.55rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: background 0.14s ease, color 0.14s ease, border-color 0.14s ease;
    }
    .lib-skill-pill:hover,
    .lib-skill-pill.active {
        background: rgba(244, 238, 228, 0.11);
        color: #FAF6F0;
        border-color: rgba(244, 238, 228, 0.25);
    }
    .lib-skill-pill code {
        font-size: 0.62rem;
        opacity: 0.65;
    }
</style>
@endsection

@section('content')
@php
    $officialSlugs = [
        'estilo-editorial',
        'estilo-cinematografico',
        'estilo-scroll-craft',
        'estilo-mouse-scrub',
        'estilo-motionsites',
        'estilo-gsap',
    ];
    $officialModels = [];
    foreach ($officialSlugs as $oSlug) {
        if (isset($skillModelsCatalog[$oSlug])) {
            $officialModels[] = $skillModelsCatalog[$oSlug];
        }
    }
    $legacySkillsModelsCount = max(0, ($stats['skill_models'] ?? 0) - count($officialModels));
@endphp

<div class="page-stack" style="gap:0;">
    {{-- Faixa única slim: métricas essenciais + seletor global de setor --}}
    <div class="lib-topbar">
        <div class="lib-kpi-strip">
            <span><strong>{{ count($officialModels) }}</strong> Flagship R$ 5.000+</span>
            <span class="lib-kpi-sep">·</span>
            <span><strong>{{ $stats['builtin'] }}</strong> Linha Básica · Giro de Caixa</span>
            <span class="lib-kpi-sep">·</span>
            <span><strong>{{ $stats['custom'] }}</strong> Personalizados</span>
            <span class="lib-kpi-sep">·</span>
            <span><strong>{{ $legacySkillsModelsCount }}</strong> Backup v1</span>
            <span class="lib-kpi-sep">·</span>
            <span><strong>{{ $stats['sectors'] }}</strong> Setores</span>
        </div>

        @if(!empty($playbookSectors))
            <div class="lib-sector-control">
                <label for="libSectorSelect">Setor:</label>
                <select id="libSectorSelect" onchange="applyLibrarySector(this.value)">
                    @foreach($playbookSectors as $sec)
                        <option value="{{ $sec['slug'] }}">
                            {{ $sec['label'] }}@if(!empty($sec['council'])) ({{ $sec['council'] }})@endif
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>

    {{-- Destaque principal: 6 Estilos Oficiais --}}
    @if(count($officialModels) > 0)
        <section class="lib-official-section" id="officialStylesSection">
            <div class="lib-section-head">
                <div>
                    <div class="lib-section-title">6 Estilos Oficiais · Flagship R$ 5.000+</div>
                    <div class="lib-intrinsic-line">
                        Prateleira Imersiva Awwwards/Apple · Playbook 14 Setores · Funil 9 Blocos · Compliance OAB/CRO/CRP/CRM/CAU/CRECI · 0 tokens
                    </div>
                </div>
                <a href="{{ route('admin.ai-studio.models-compare', ['cols' => 2]) }}" class="lib-btn lib-btn-primary lib-compare-all-link">
                    <i class="fas fa-columns"></i> Abrir Vitrine Lado a Lado
                </a>
            </div>

            <div class="lib-official-grid">
                @foreach($officialModels as $model)
                    @php
                        $mockupUrl = route('admin.page-generator.mockup', ['template_name' => $model['slug'], 'sector' => 'advocacia']);
                        $compareUrl = route('admin.ai-studio.models-compare', ['style' => $model['slug'], 'cols' => 2, 'sector' => 'advocacia']);
                    @endphp
                    <article class="lib-official-card" data-kind="official" data-slug="{{ $model['slug'] }}">
                        <div class="lib-thumb-wrap">
                            <iframe class="lib-thumb-iframe"
                                    src="{{ $mockupUrl }}"
                                    data-base-mockup="{{ route('admin.page-generator.mockup', $model['slug']) }}"
                                    title="Preview {{ $model['name'] }}"
                                    loading="lazy"
                                    tabindex="-1"></iframe>
                            <div class="lib-thumb-overlay">
                                <a href="{{ $compareUrl }}"
                                   data-base-compare="{{ route('admin.ai-studio.models-compare', ['style' => $model['slug'], 'cols' => 2]) }}"
                                   class="lib-btn lib-btn-primary lib-compare-link">
                                    <i class="fas fa-columns"></i> Comparar lado a lado
                                </a>
                            </div>
                        </div>
                        <div class="lib-official-body">
                            <div class="lib-official-top">
                                <div class="lib-official-name">{{ $model['name'] }}</div>
                                <span class="lib-official-skill">{{ $model['skill'] }}</span>
                            </div>
                            <div class="lib-official-desc">{{ $model['description'] }}</div>
                            <div class="lib-official-actions">
                                <a href="{{ $mockupUrl }}"
                                   data-base-mockup="{{ route('admin.page-generator.mockup', $model['slug']) }}"
                                   target="_blank"
                                   class="lib-btn lib-mockup-link">
                                    <i class="fas fa-eye"></i> Mockup
                                </a>
                                <a href="{{ $compareUrl }}"
                                   data-base-compare="{{ route('admin.ai-studio.models-compare', ['style' => $model['slug'], 'cols' => 2]) }}"
                                   class="lib-btn lib-compare-link"
                                   title="Abrir este estilo lado a lado na Vitrine">
                                    <i class="fas fa-columns"></i> Lado a lado
                                </a>
                                <a href="{{ route('admin.page-generator', ['template' => $model['slug']]) }}"
                                   class="lib-btn lib-btn-primary"
                                   style="flex:1;">
                                    <i class="fas fa-bolt"></i> Usar
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Prateleira complementar: Linha Básica · Giro de Caixa, Personalizados e Backup v1 --}}
    <div class="lib-nav-bar">
        <div class="lib-tabs" role="tablist" aria-label="Filtrar catálogo complementar">
            <button type="button" class="lib-tab active" data-filter="ready" onclick="filterLibrary('ready', this)">
                Linha Básica · Giro de Caixa ({{ $stats['builtin'] }})
            </button>
            <button type="button" class="lib-tab" data-filter="custom" onclick="filterLibrary('custom', this)">
                Personalizados ({{ $stats['custom'] }})
            </button>
            <button type="button" class="lib-tab" data-filter="skills" onclick="filterLibrary('skills', this)">
                Backup v1 · Skills Legado ({{ $legacySkillsModelsCount }})
            </button>
            <button type="button" class="lib-tab" data-filter="all" onclick="filterLibrary('all', this)">
                Todos ({{ $legacySkillsModelsCount + $stats['builtin'] + $stats['custom'] }})
            </button>
        </div>
    </div>

    {{-- Aba Legado: Skills Cinematográficas (oculto por padrão, preservado intacto) --}}
    <div class="lib-skills-wrap" id="skillsLibrarySection" style="display:none;">
        @foreach($skillFamilies as $family)
            @php
                $familyModelsCount = 0;
                foreach ($family['skills'] as $sk) {
                    foreach ($sk['models'] as $md) {
                        if (! in_array($md['slug'] ?? '', $officialSlugs, true)) {
                            $familyModelsCount++;
                        }
                    }
                }
            @endphp
            <div class="lib-family-block" data-family="{{ $family['group'] }}">
                <div class="lib-family-head">
                    <div class="lib-family-title">{{ $family['group'] }}</div>
                    <div class="lib-family-meta">
                        {{ $family['skills_count'] }} {{ $family['skills_count'] === 1 ? 'skill' : 'skills' }} · {{ $familyModelsCount }} {{ $familyModelsCount === 1 ? 'modelo' : 'modelos' }}
                    </div>
                </div>

                <div class="lib-skill-pills">
                    <button type="button" class="lib-skill-pill active" onclick="filterFamilySkill(this, 'all')">Todas</button>
                    @foreach($family['skills'] as $skill)
                        @php
                            $nonOfficialCount = count(array_filter($skill['models'], fn ($m) => ! in_array($m['slug'] ?? '', $officialSlugs, true)));
                        @endphp
                        <button type="button" class="lib-skill-pill" onclick="filterFamilySkill(this, '{{ $skill['id'] }}')" title="{{ $skill['description'] ?? '' }}">
                            <span>{{ $skill['name'] }}</span>
                            <code>{{ $skill['id'] }}</code>
                            <span style="opacity:0.65;">({{ $nonOfficialCount }})</span>
                        </button>
                    @endforeach
                </div>

                <div class="lib-grid">
                    @foreach($family['skills'] as $skill)
                        @foreach($skill['models'] as $model)
                            @continue(in_array($model['slug'] ?? '', $officialSlugs, true))
                            <div class="lib-card" data-kind="skills" data-skill="{{ $skill['id'] }}">
                                <div class="lib-card-head">
                                    <div class="lib-card-name">{{ $model['name'] }}</div>
                                    <span class="lib-card-tag">{{ $skill['name'] }}</span>
                                </div>
                                <div class="lib-card-sub">{{ $skill['id'] }} · {{ $model['slug'] }}</div>
                                <div class="lib-card-desc">{{ $model['description'] ?? ($skill['description'] ?? '') }}</div>
                                <div class="lib-actions">
                                    <a href="{{ route('admin.page-generator.mockup', ['template_name' => $model['slug'], 'sector' => 'advocacia']) }}"
                                       data-base-mockup="{{ route('admin.page-generator.mockup', $model['slug']) }}"
                                       target="_blank"
                                       class="lib-btn lib-mockup-link">
                                        <i class="fas fa-eye"></i> Mockup
                                    </a>
                                    <a href="{{ route('admin.ai-studio', ['skill' => $skill['id'], 'model' => $model['slug']]) }}"
                                       class="lib-btn"
                                       title="Abrir no AI Studio">
                                        <i class="fas fa-robot"></i>
                                    </a>
                                    <a href="{{ route('admin.page-generator', ['template' => $model['slug']]) }}"
                                       class="lib-btn lib-btn-primary"
                                       style="flex:1;">
                                        <i class="fas fa-bolt"></i> Usar
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- Linha Básica · Giro de Caixa (visível por padrão) e Personalizados (sob aba) --}}
    <div class="lib-grid" id="libraryGrid" style="display:grid; margin-top:1rem;">
        @foreach($builtIn as $slug => $tpl)
            <div class="lib-card" data-kind="ready">
                <div class="lib-card-head">
                    <div class="lib-card-name">{{ $tpl['name'] }}</div>
                    <span class="lib-card-tag">Linha Básica</span>
                </div>
                <div class="lib-card-sub">{{ $tpl['category'] ?? 'Modelo' }}</div>
                <div class="lib-card-desc">{{ $tpl['description'] ?? '' }}</div>
                <div class="lib-actions">
                    <a href="{{ route('admin.page-generator.mockup', $slug) }}" target="_blank" class="lib-btn">
                        <i class="fas fa-eye"></i> Mockup
                    </a>
                    <a href="{{ route('admin.page-generator', ['template' => $slug]) }}" class="lib-btn lib-btn-primary" style="flex:1;">
                        <i class="fas fa-bolt"></i> Usar no Estúdio
                    </a>
                </div>
            </div>
        @endforeach

        @forelse($customTemplates as $custom)
            @php $vars = $customVariablesByTemplate[$custom->slug] ?? []; @endphp
            <div class="lib-card" data-kind="custom" data-name="{{ $custom->name }}" style="display:none;">
                <div class="lib-card-head">
                    <div class="lib-card-name">{{ $custom->name }}</div>
                    <span class="lib-card-tag">Personalizado</span>
                </div>
                <div class="lib-card-sub">{{ $custom->category }} · base {{ $custom->base_template }}</div>
                <div class="lib-card-desc">{{ $custom->description }}</div>

                @if(count($vars) > 0)
                    <div class="lib-vars" title="{{ implode(', ', array_keys($vars)) }}">
                        @foreach(array_slice($vars, 0, 6) as $var)
                            <span class="lib-var">{{ $var['label'] }}</span>
                        @endforeach
                        @if(count($vars) > 6)
                            <span class="lib-var">+{{ count($vars) - 6 }}</span>
                        @endif
                    </div>
                @endif

                <div class="lib-actions">
                    <a href="{{ route('admin.page-generator.mockup', $custom->slug) }}" target="_blank" class="lib-btn" title="Mockup"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.page-generator', ['template' => $custom->slug]) }}" class="lib-btn lib-btn-primary" style="flex:1;"><i class="fas fa-bolt"></i> Usar</a>
                    @if(auth()->user()->isAdmin())
                        <button type="button" class="lib-btn" title="Duplicar para adaptar sem novo prompt"
                            onclick="openDuplicateModal({{ $custom->id }}, this.closest('.lib-card').dataset.name)">
                            <i class="fas fa-copy"></i>
                        </button>
                        <form method="POST" action="{{ route('admin.page-generator.templates.destroy', $custom) }}" style="margin:0;" onsubmit="return confirm('Excluir este modelo personalizado?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="lib-btn" style="color:#F0B3A8;" title="Excluir"><i class="fas fa-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="lib-empty" style="display:none;">
                Nenhum modelo personalizado salvo ainda. Edite uma página com o AI Studio e salve como novo template.
                <div style="margin-top:0.75rem;"><a href="{{ route('admin.ai-studio') }}" class="lib-btn lib-btn-primary"><i class="fas fa-robot"></i> Abrir AI Studio</a></div>
            </div>
        @endforelse
    </div>

    <!-- Modal: duplicar modelo personalizado -->
    <div id="duplicateModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
        <div class="modal-box" style="max-width:480px;">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-copy" style="color:var(--accent);"></i> Adaptar modelo</h3>
                <button type="button" class="modal-close" onclick="document.getElementById('duplicateModal').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
            <div style="font-size:0.78rem; color:var(--text-secondary); line-height:1.55; margin-bottom:0.9rem;">
                Cria uma cópia do modelo <strong>sem gastar novos prompts</strong>. Depois ajuste o que precisar no AI Studio e use no Estúdio.
            </div>
            <div class="form-group">
                <label class="form-label">Nome do novo modelo *</label>
                <input type="text" id="duplicateName" class="form-control" maxlength="120">
            </div>
            <div id="duplicateResult" style="font-size:0.78rem; display:none; margin-bottom:0.6rem;"></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('duplicateModal').classList.remove('open')">Cancelar</button>
                <button type="button" class="btn btn-primary" id="duplicateBtn" onclick="submitDuplicate()"><i class="fas fa-copy"></i> Criar cópia</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const DUP_URL = @json(route('admin.templates.duplicate', 'TEMPLATE'));
    const COMPARE_BASE_URL = @json(route('admin.ai-studio.models-compare', ['cols' => 2]));
    let duplicateId = null;

    function scaleOfficialThumbs() {
        document.querySelectorAll('.lib-thumb-wrap').forEach(wrap => {
            const iframe = wrap.querySelector('.lib-thumb-iframe');
            if (!iframe) return;
            const scale = wrap.clientWidth / 1280;
            iframe.style.transform = `scale(${scale.toFixed(4)})`;
        });
    }

    function filterLibrary(kind, btn) {
        document.querySelectorAll('.lib-tab').forEach(tab => tab.classList.toggle('active', tab === btn));
        const skillsSection = document.getElementById('skillsLibrarySection');
        const mainGrid = document.getElementById('libraryGrid');

        if (skillsSection) {
            skillsSection.style.display = (kind === 'all' || kind === 'skills') ? '' : 'none';
        }
        if (mainGrid) {
            mainGrid.style.display = (kind === 'skills') ? 'none' : 'grid';
        }

        document.querySelectorAll('#libraryGrid .lib-card').forEach(card => {
            card.style.display = (kind === 'all' || card.dataset.kind === kind) ? '' : 'none';
        });
        document.querySelectorAll('#libraryGrid .lib-empty').forEach(empty => {
            empty.style.display = (kind === 'custom' || kind === 'all') ? '' : 'none';
        });
    }

    function filterFamilySkill(btn, skillId) {
        const block = btn.closest('.lib-family-block');
        if (!block) return;
        block.querySelectorAll('.lib-skill-pill').forEach(p => p.classList.toggle('active', p === btn));
        block.querySelectorAll('.lib-card').forEach(card => {
            card.style.display = (skillId === 'all' || card.dataset.skill === skillId) ? '' : 'none';
        });
    }

    function applyLibrarySector(sectorSlug) {
        const encoded = encodeURIComponent(sectorSlug);

        document.querySelectorAll('.lib-mockup-link').forEach(link => {
            const base = link.dataset.baseMockup;
            if (!base) return;
            link.href = base + '?sector=' + encoded;
        });

        document.querySelectorAll('.lib-thumb-iframe').forEach(iframe => {
            const base = iframe.dataset.baseMockup;
            if (!base) return;
            iframe.src = base + '?sector=' + encoded;
        });

        document.querySelectorAll('.lib-compare-link').forEach(link => {
            const base = link.dataset.baseCompare;
            if (!base) return;
            const sep = base.includes('?') ? '&' : '?';
            link.href = base + sep + 'sector=' + encoded;
        });

        const compareAll = COMPARE_BASE_URL + (COMPARE_BASE_URL.includes('?') ? '&' : '?') + 'sector=' + encoded;
        document.querySelectorAll('.lib-compare-all-link, #libTopCompareLink').forEach(link => {
            link.href = compareAll;
        });
    }

    function openDuplicateModal(id, name) {
        duplicateId = id;
        document.getElementById('duplicateName').value = name + ' — Adaptado';
        document.getElementById('duplicateResult').style.display = 'none';
        document.getElementById('duplicateResult').innerHTML = '';
        document.getElementById('duplicateModal').classList.add('open');
        setTimeout(() => document.getElementById('duplicateName').select(), 50);
    }

    async function submitDuplicate() {
        const name = document.getElementById('duplicateName').value.trim();
        const result = document.getElementById('duplicateResult');
        const button = document.getElementById('duplicateBtn');

        if (!name) {
            result.style.display = 'block';
            result.innerHTML = '<span style="color:#F0B3A8;">Informe um nome.</span>';
            return;
        }

        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Criando...';

        try {
            const response = await fetch(DUP_URL.replace('TEMPLATE', duplicateId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ name }),
            });
            const data = await response.json();

            if (data.status === 'success') {
                result.style.display = 'block';
                result.innerHTML = `<div style="color:#B4D6B6; font-weight:700; margin-bottom:0.4rem;">✓ ${data.message}</div>
                    <a href="${data.template.studio_url}" class="btn btn-primary btn-sm"><i class="fas fa-bolt"></i> Usar no Estúdio</a>
                    <a href="${data.template.preview_url}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Mockup</a>`;
                if (typeof showToast === 'function') showToast(data.message, 'success');
                setTimeout(() => window.location.reload(), 1800);
            } else {
                const validation = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                result.style.display = 'block';
                result.innerHTML = `<span style="color:#F0B3A8;">${data.message || validation || 'Falha ao criar cópia.'}</span>`;
            }
        } catch (error) {
            result.style.display = 'block';
            result.innerHTML = `<span style="color:#F0B3A8;">Erro: ${error.message}</span>`;
        } finally {
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-copy"></i> Criar cópia';
        }
    }

    window.addEventListener('resize', scaleOfficialThumbs);
    document.addEventListener('DOMContentLoaded', scaleOfficialThumbs);
</script>
@include('admin.partials.hover-preview-stage')
@endsection
