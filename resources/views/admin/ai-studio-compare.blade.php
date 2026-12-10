@extends('layouts.admin')

@section('title', 'Showcase de Skills · 6 Estilos Oficiais — AI Studio')
@section('header_title', 'Showcase de Skills · 6 Estilos Oficiais')

@section('header_actions')
    <div style="display:flex; gap:6px; align-items:center;">
        <button type="button" class="btn btn-secondary btn-sm sh-icon-action" onclick="toggleSidebarCollapse()" title="Expandir área de preview (recolher menu)">
            <i class="fas fa-arrows-left-right-to-line"></i>
        </button>
        <a href="{{ route('admin.templates') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-layer-group"></i> Biblioteca
        </a>
        <a href="{{ route('admin.ai-studio') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-robot"></i> AI Studio
        </a>
    </div>
@endsection

@section('styles')
<style>
    /* Cabeçalho ultra-compacto para dar ~85%+ da tela aos previews */
    .main-content {
        padding: 0.55rem 1.15rem 1.25rem !important;
    }
    .topbar {
        padding: 0 0 0.5rem !important;
        margin-bottom: 0.6rem !important;
        align-items: center !important;
        gap: 0.75rem !important;
    }
    .topbar-left {
        padding-left: 0 !important;
        gap: 0 !important;
    }
    .topbar-left::before,
    .topbar-kicker,
    .page-subtitle,
    .topbar-search,
    .status-chip,
    .user-menu-copy {
        display: none !important;
    }
    .page-title {
        font-size: 1.05rem !important;
        line-height: 1.2 !important;
        letter-spacing: -0.01em !important;
    }
    .user-menu-trigger {
        padding: 0.25rem 0.45rem !important;
    }

    /* Barra slim de controles */
    .sh-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 0.45rem 0.65rem;
        margin-bottom: 0.65rem;
        background: rgba(18, 17, 16, 0.88);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 10px;
    }

    /* Seletor sóbrio e monocromático dos 6 Estilos Oficiais */
    .sh-style-bar {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .sh-style-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.34rem 0.68rem;
        border-radius: 7px;
        border: 1px solid transparent;
        background: transparent;
        color: rgba(235, 228, 218, 0.58);
        font-size: 0.74rem;
        font-weight: 600;
        letter-spacing: 0.01em;
        cursor: pointer;
        transition: background 0.16s ease, color 0.16s ease, border-color 0.16s ease;
        white-space: nowrap;
    }
    .sh-style-pill:hover {
        color: rgba(255, 255, 255, 0.9);
        background: rgba(255, 255, 255, 0.04);
    }
    .sh-style-pill.active {
        background: rgba(244, 238, 228, 0.11);
        border-color: rgba(244, 238, 228, 0.28);
        color: #FAF6F0;
    }
    .sh-style-num {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.65rem;
        opacity: 0.55;
    }
    .sh-style-pill.active .sh-style-num {
        opacity: 0.9;
    }

    /* Grupo direito: Setor + Dispositivo sincronizado + Colunas */
    .sh-right-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .sh-sector-select-wrap {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.28rem 0.6rem;
        border-radius: 7px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.03);
    }
    .sh-sector-select-wrap i {
        font-size: 0.7rem;
        color: rgba(235, 228, 218, 0.55);
    }
    .sh-sector-select-wrap select {
        background: transparent;
        border: 0;
        color: #F4EEE4;
        font-size: 0.75rem;
        font-weight: 600;
        outline: none;
        cursor: pointer;
        max-width: 175px;
    }
    .sh-sector-select-wrap select option {
        background: #141416;
        color: #F4EEE4;
    }

    /* Segmented controls sóbrios (Dispositivo e Colunas) */
    .sh-seg {
        display: inline-flex;
        align-items: center;
        padding: 2px;
        border-radius: 7px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.09);
        gap: 2px;
    }
    .sh-seg-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 0.26rem 0.58rem;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: rgba(235, 228, 218, 0.56);
        font-size: 0.72rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
        white-space: nowrap;
    }
    .sh-seg-btn:hover {
        color: #FAF6F0;
    }
    .sh-seg-btn.active {
        background: #FAF6F0;
        color: #111113;
    }

    /* Grade Lado a Lado */
    .sh-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        align-items: stretch;
    }
    .sh-grid[data-cols="1"] {
        grid-template-columns: 1fr;
    }
    .sh-grid[data-cols="2"] {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .sh-grid[data-cols="3"] {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    @media (max-width: 1080px) {
        .sh-grid[data-cols="3"] {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 780px) {
        .sh-grid[data-cols="2"],
        .sh-grid[data-cols="3"] {
            grid-template-columns: 1fr;
        }
    }

    /* Coluna de preview individual */
    .sh-col {
        background: #0D0D10;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 10px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .sh-col-head {
        height: 38px;
        padding: 0 0.7rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.02);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-shrink: 0;
    }
    .sh-col-title {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }
    .sh-col-title strong {
        font-size: 0.78rem;
        font-weight: 700;
        color: #F4EEE4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sh-col-meta {
        font-size: 0.66rem;
        color: rgba(235, 228, 218, 0.45);
        white-space: nowrap;
        flex-shrink: 0;
    }
    .sh-col-actions {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
    }
    .sh-mini-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: 24px;
        padding: 0 0.45rem;
        border-radius: 5px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.03);
        color: rgba(244, 238, 228, 0.78);
        font-size: 0.67rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.14s ease, color 0.14s ease, border-color 0.14s ease;
    }
    .sh-mini-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
        border-color: rgba(255, 255, 255, 0.22);
    }
    .sh-mini-btn-primary {
        background: rgba(244, 238, 228, 0.12);
        border-color: rgba(244, 238, 228, 0.25);
        color: #FAF6F0;
    }
    .sh-mini-btn-primary:hover {
        background: #FAF6F0;
        color: #111113;
    }

    /* Palco do iframe com escala proporcional limpa */
    .sh-col-stage {
        position: relative;
        width: 100%;
        height: calc(100vh - 162px);
        min-height: 580px;
        background: #09090B;
        overflow: hidden;
        display: flex;
        align-items: flex-start;
        justify-content: center;
    }
    .sh-col-stage.vp-tablet,
    .sh-col-stage.vp-mobile {
        padding: 14px 10px;
        background: radial-gradient(circle at 50% 0%, rgba(255, 255, 255, 0.04), #09090B 70%);
    }
    .sh-device-shell {
        position: relative;
        overflow: hidden;
        background: #FFFFFF;
        transition: border-radius 0.2s ease, box-shadow 0.2s ease;
    }
    .sh-col-stage.vp-tablet .sh-device-shell {
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
    }
    .sh-col-stage.vp-mobile .sh-device-shell {
        border-radius: 22px;
        border: 2px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.62);
    }
    .sh-iframe {
        display: block;
        border: 0;
        background: #FFFFFF;
        transform-origin: top left;
    }

    /* Gaveta discreta de modelos anteriores */
    .sh-legacy-footer {
        margin-top: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 0.65rem;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
    }
    .sh-intrinsic-note {
        font-size: 0.7rem;
        color: rgba(235, 228, 218, 0.45);
        letter-spacing: 0.01em;
    }
    .sh-legacy-trigger {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(235, 228, 218, 0.62);
        border-radius: 7px;
        padding: 0.3rem 0.65rem;
        font-size: 0.71rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.15s ease, border-color 0.15s ease;
    }
    .sh-legacy-trigger:hover {
        color: #FAF6F0;
        border-color: rgba(255, 255, 255, 0.24);
    }
    .sh-legacy-grid {
        margin-top: 0.75rem;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 0.65rem;
    }
    .sh-legacy-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 9px;
        padding: 0.75rem 0.85rem;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }
</style>
@endsection

@section('content')
@php
    $officialOrder = [
        'estilo-editorial' => ['num' => '01', 'short' => 'Editorial'],
        'estilo-cinematografico' => ['num' => '02', 'short' => 'Cinematográfico'],
        'estilo-scroll-craft' => ['num' => '03', 'short' => 'Scroll Craft'],
        'estilo-mouse-scrub' => ['num' => '04', 'short' => 'Mouse-Scrub'],
        'estilo-motionsites' => ['num' => '05', 'short' => 'MotionSites 3D'],
        'estilo-gsap' => ['num' => '06', 'short' => 'GSAP ScrollTrigger'],
    ];

    $bySlug = collect($models)->keyBy('slug');
    $officialStyles = [];
    foreach ($officialOrder as $slug => $meta) {
        if ($bySlug->has($slug)) {
            $item = $bySlug->get($slug);
            $officialStyles[] = $item + [
                'num' => $meta['num'],
                'short_label' => $meta['short'],
                'preview_base' => route('admin.page-generator.mockup', $slug),
                'studio_url' => route('admin.page-generator', ['template' => $slug]),
                'ai_url' => route('admin.ai-studio', ['skill' => $item['skill'] ?? '', 'model' => $slug]),
            ];
        }
    }

    $others = array_values(array_filter($models, fn ($m) => ! array_key_exists($m['slug'] ?? '', $officialOrder)));
    $selectedSector = $activeSector ?: 'advocacia';

    // Determinar colunas e estilos iniciais a partir da query string
    $requestedCols = (int) request()->query('cols', 2);
    if (! in_array($requestedCols, [1, 2, 3], true)) {
        $requestedCols = 2;
    }

    $requestedViewport = (string) request()->query('vp', 'desktop');
    if (! in_array($requestedViewport, ['desktop', 'tablet', 'mobile'], true)) {
        $requestedViewport = 'desktop';
    }

    $officialSlugsList = array_column($officialStyles, 'slug');
    $initialSlugs = [];
    $stylesParam = trim((string) request()->query('styles', ''));
    if ($stylesParam !== '') {
        foreach (explode(',', $stylesParam) as $candidate) {
            $candidate = trim($candidate);
            if (in_array($candidate, $officialSlugsList, true) && ! in_array($candidate, $initialSlugs, true)) {
                $initialSlugs[] = $candidate;
            }
        }
    }

    $singleStyle = trim((string) request()->query('style', ''));
    if ($singleStyle !== '' && in_array($singleStyle, $officialSlugsList, true) && ! in_array($singleStyle, $initialSlugs, true)) {
        array_unshift($initialSlugs, $singleStyle);
    }

    foreach ($officialSlugsList as $fallbackSlug) {
        if (count($initialSlugs) >= $requestedCols) {
            break;
        }
        if (! in_array($fallbackSlug, $initialSlugs, true)) {
            $initialSlugs[] = $fallbackSlug;
        }
    }
    $initialSlugs = array_slice($initialSlugs, 0, $requestedCols);
@endphp

<div class="page-stack" style="gap:0;">
    {{-- Barra slim única: seletor sóbrio dos 6 Estilos + Setor + Dispositivo sincronizado + Colunas --}}
    <div class="sh-toolbar" role="toolbar" aria-label="Controles da vitrine comparativa">
        <div class="sh-style-bar" id="shStyleBar" role="group" aria-label="Selecionar estilos para comparação">
            @foreach($officialStyles as $item)
                @php $isActive = in_array($item['slug'], $initialSlugs, true); @endphp
                <button type="button"
                        class="sh-style-pill {{ $isActive ? 'active' : '' }}"
                        data-slug="{{ $item['slug'] }}"
                        aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                        onclick="toggleCompareStyle('{{ $item['slug'] }}')">
                    <span class="sh-style-num">{{ $item['num'] }}</span>
                    <span>{{ $item['short_label'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="sh-right-controls">
            @if(!empty($playbookSectors))
                <div class="sh-sector-select-wrap" title="Alterar setor em todos os previews simultaneamente">
                    <i class="fas fa-briefcase" aria-hidden="true"></i>
                    <select id="shSectorSelect" aria-label="Setor do playbook" onchange="changeCompareSector(this.value)">
                        @foreach($playbookSectors as $sec)
                            <option value="{{ $sec['slug'] }}"
                                    data-label="{{ $sec['label'] }}"
                                    {{ $sec['slug'] === $selectedSector ? 'selected' : '' }}>
                                {{ $sec['label'] }}@if(!empty($sec['council'])) ({{ $sec['council'] }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            {{-- Responsividade sincronizada (alterna TODOS os previews lado a lado juntos) --}}
            <div class="sh-seg" id="shViewportSeg" role="group" aria-label="Dispositivo sincronizado">
                <button type="button" class="sh-seg-btn {{ $requestedViewport === 'desktop' ? 'active' : '' }}" data-vp="desktop" onclick="setCompareViewport('desktop')" title="Desktop sincronizado (1366px escalado)">
                    <i class="fas fa-desktop"></i><span>Desktop</span>
                </button>
                <button type="button" class="sh-seg-btn {{ $requestedViewport === 'tablet' ? 'active' : '' }}" data-vp="tablet" onclick="setCompareViewport('tablet')" title="Tablet sincronizado (768px)">
                    <i class="fas fa-tablet-screen-button"></i><span>Tablet</span>
                </button>
                <button type="button" class="sh-seg-btn {{ $requestedViewport === 'mobile' ? 'active' : '' }}" data-vp="mobile" onclick="setCompareViewport('mobile')" title="Mobile sincronizado (390px)">
                    <i class="fas fa-mobile-screen"></i><span>Mobile</span>
                </button>
            </div>

            {{-- Modo de comparação: 2 lado a lado | 3 lado a lado | Foco 1x1 --}}
            <div class="sh-seg" id="shColsSeg" role="group" aria-label="Quantidade de modelos lado a lado">
                <button type="button" class="sh-seg-btn {{ $requestedCols === 2 ? 'active' : '' }}" data-cols="2" onclick="setCompareCols(2)" title="2 modelos lado a lado">
                    2×
                </button>
                <button type="button" class="sh-seg-btn {{ $requestedCols === 3 ? 'active' : '' }}" data-cols="3" onclick="setCompareCols(3)" title="3 modelos lado a lado">
                    3×
                </button>
                <button type="button" class="sh-seg-btn {{ $requestedCols === 1 ? 'active' : '' }}" data-cols="1" onclick="setCompareCols(1)" title="Foco em 1 modelo (1×1)">
                    Foco
                </button>
            </div>
        </div>
    </div>

    {{-- Grade de previews reais LADO A LADO --}}
    <div id="shGrid" class="sh-grid" data-cols="{{ $requestedCols }}"></div>

    {{-- Rodapé discreto: nota da camada intrínseca + gaveta de modelos anteriores --}}
    <div class="sh-legacy-footer">
        <span class="sh-intrinsic-note">
            Playbook 14 Setores · Funil 9 Blocos · Compliance setorial · 0 tokens
        </span>

        @if(count($others) > 0)
            <button type="button" class="sh-legacy-trigger" onclick="toggleLegacyDrawer(this)" aria-expanded="false">
                <i class="fas fa-folder-open"></i>
                <span>Modelos anteriores mantidos intactos ({{ count($others) }})</span>
            </button>
        @endif
    </div>

    @if(count($others) > 0)
        <div id="shLegacyWrap" class="sh-legacy-grid" style="display:none;">
            @foreach($others as $other)
                <div class="sh-legacy-card" data-legacy-slug="{{ $other['slug'] }}">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:6px;">
                        <strong style="font-size:0.79rem; color:var(--text-primary);">{{ $other['name'] }}</strong>
                        <span style="font-size:0.62rem; color:var(--text-muted); font-family:monospace;">{{ $other['skill'] ?? '' }}</span>
                    </div>
                    <div style="font-size:0.71rem; color:var(--text-secondary);">{{ \Illuminate\Support\Str::limit($other['description'] ?? '', 85) }}</div>
                    <div style="display:flex; gap:5px; margin-top:auto; padding-top:0.3rem;">
                        <a href="{{ route('admin.page-generator.mockup', $other['slug']) }}" target="_blank" class="sh-mini-btn">Mockup</a>
                        <a href="{{ route('admin.page-generator', ['template' => $other['slug']]) }}" class="sh-mini-btn sh-mini-btn-primary">Usar</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    const SH_STYLES = @json($officialStyles);
    const SH_STYLE_MAP = Object.fromEntries(SH_STYLES.map(s => [s.slug, s]));
    const SH_IS_ADMIN = @json((bool) $isAdmin);
    const SH_DUP_ENDPOINT = @json(route('admin.ai-studio.skills.model'));
    const SH_CSRF = document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());

    const shState = {
        cols: @json($requestedCols),
        viewport: @json($requestedViewport),
        sector: @json($selectedSector),
        activeSlugs: @json($initialSlugs),
    };

    const VP_WIDTHS = {
        desktop: 1366,
        tablet: 768,
        mobile: 390,
    };

    let stageResizeObserver = null;

    function previewUrlFor(slug) {
        const meta = SH_STYLE_MAP[slug];
        if (!meta) return '';
        const sep = meta.preview_base.includes('?') ? '&' : '?';
        return meta.preview_base + sep + 'sector=' + encodeURIComponent(shState.sector);
    }

    function currentSectorLabel() {
        const sel = document.getElementById('shSectorSelect');
        const opt = sel ? sel.options[sel.selectedIndex] : null;
        return opt?.dataset?.label || shState.sector;
    }

    function syncUrlParams() {
        const url = new URL(window.location.href);
        url.searchParams.set('sector', shState.sector);
        url.searchParams.set('cols', String(shState.cols));
        url.searchParams.set('vp', shState.viewport);
        url.searchParams.set('styles', shState.activeSlugs.join(','));
        url.searchParams.delete('style');
        window.history.replaceState({}, '', url.toString());
    }

    function syncToolbarState() {
        document.querySelectorAll('#shStyleBar .sh-style-pill').forEach(btn => {
            const active = shState.activeSlugs.includes(btn.dataset.slug);
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        document.querySelectorAll('#shViewportSeg .sh-seg-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.vp === shState.viewport);
        });

        document.querySelectorAll('#shColsSeg .sh-seg-btn').forEach(btn => {
            btn.classList.toggle('active', Number(btn.dataset.cols) === shState.cols);
        });
    }

    function scaleStage(stageEl) {
        const shell = stageEl.querySelector('.sh-device-shell');
        const iframe = stageEl.querySelector('.sh-iframe');
        if (!shell || !iframe) return;

        const vp = shState.viewport;
        stageEl.classList.toggle('vp-desktop', vp === 'desktop');
        stageEl.classList.toggle('vp-tablet', vp === 'tablet');
        stageEl.classList.toggle('vp-mobile', vp === 'mobile');

        const padX = vp === 'desktop' ? 0 : 20;
        const padY = vp === 'desktop' ? 0 : 28;
        const availW = Math.max(240, stageEl.clientWidth - padX);
        const availH = Math.max(360, stageEl.clientHeight - padY);
        const targetW = VP_WIDTHS[vp] || 1366;

        if (vp === 'desktop' && availW >= targetW) {
            shell.style.width = '100%';
            shell.style.height = availH + 'px';
            iframe.style.width = '100%';
            iframe.style.height = availH + 'px';
            iframe.style.transform = 'none';
            return;
        }

        const scale = Math.min(1, availW / targetW);
        const visualW = Math.round(targetW * scale);
        const iframeH = Math.round(availH / scale);

        shell.style.width = visualW + 'px';
        shell.style.height = availH + 'px';
        iframe.style.width = targetW + 'px';
        iframe.style.height = iframeH + 'px';
        iframe.style.transform = scale < 0.999 ? `scale(${scale.toFixed(4)})` : 'none';
    }

    function rescaleAllStages() {
        document.querySelectorAll('#shGrid .sh-col-stage').forEach(scaleStage);
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderGrid() {
        const grid = document.getElementById('shGrid');
        if (!grid) return;

        grid.dataset.cols = String(shState.cols);

        if (stageResizeObserver) {
            stageResizeObserver.disconnect();
        }

        const sectorLabel = currentSectorLabel();
        const visibleSlugs = shState.activeSlugs.slice(0, shState.cols);

        grid.innerHTML = visibleSlugs.map(slug => {
            const m = SH_STYLE_MAP[slug];
            if (!m) return '';
            const url = previewUrlFor(slug);
            const focusBtn = shState.cols > 1
                ? `<button type="button" class="sh-mini-btn" onclick="focusSingleStyle('${escapeHtml(slug)}')" title="Focar em 1×1"><i class="fas fa-expand"></i></button>`
                : '';
            const dupBtn = SH_IS_ADMIN
                ? `<button type="button" class="sh-mini-btn" onclick="duplicateStyle('${escapeHtml(slug)}')" title="Duplicar modelo"><i class="fas fa-clone"></i></button>`
                : '';

            return `
                <article class="sh-col" data-col-slug="${escapeHtml(slug)}">
                    <header class="sh-col-head">
                        <div class="sh-col-title">
                            <strong>${escapeHtml(m.num)} · ${escapeHtml(m.short_label)}</strong>
                            <span class="sh-col-meta">${escapeHtml(sectorLabel)}</span>
                        </div>
                        <div class="sh-col-actions">
                            ${focusBtn}
                            <a href="${escapeHtml(url)}" target="_blank" class="sh-mini-btn sh-col-full" title="Abrir em tela cheia">
                                <i class="fas fa-up-right-from-square"></i>
                            </a>
                            <a href="${escapeHtml(m.ai_url)}" class="sh-mini-btn" title="Abrir no AI Studio">
                                <i class="fas fa-robot"></i>
                            </a>
                            ${dupBtn}
                            <a href="${escapeHtml(m.studio_url)}" class="sh-mini-btn sh-mini-btn-primary" title="Usar no Estúdio">
                                <i class="fas fa-bolt"></i><span>Usar</span>
                            </a>
                        </div>
                    </header>
                    <div class="sh-col-stage vp-${escapeHtml(shState.viewport)}">
                        <div class="sh-device-shell">
                            <iframe class="sh-iframe" src="${escapeHtml(url)}" title="${escapeHtml(m.name)}" loading="eager"></iframe>
                        </div>
                    </div>
                </article>
            `;
        }).join('');

        stageResizeObserver = new ResizeObserver(entries => {
            for (const entry of entries) {
                scaleStage(entry.target);
            }
        });

        grid.querySelectorAll('.sh-col-stage').forEach(stage => {
            stageResizeObserver.observe(stage);
            scaleStage(stage);
        });

        syncToolbarState();
        syncUrlParams();
    }

    function toggleCompareStyle(slug) {
        if (!SH_STYLE_MAP[slug]) return;

        if (shState.cols === 1) {
            shState.activeSlugs = [slug];
            renderGrid();
            return;
        }

        const idx = shState.activeSlugs.indexOf(slug);
        if (idx !== -1) {
            if (shState.activeSlugs.length <= 1) return;
            shState.activeSlugs.splice(idx, 1);
            // Completa com o próximo estilo não ativo para manter a grade cheia
            const next = SH_STYLES.find(s => !shState.activeSlugs.includes(s.slug));
            if (next && shState.activeSlugs.length < shState.cols) {
                shState.activeSlugs.push(next.slug);
            }
        } else {
            if (shState.activeSlugs.length >= shState.cols) {
                shState.activeSlugs.shift();
            }
            shState.activeSlugs.push(slug);
        }

        renderGrid();
    }

    function setCompareCols(cols) {
        shState.cols = cols;
        if (shState.activeSlugs.length > cols) {
            shState.activeSlugs = shState.activeSlugs.slice(0, cols);
        } else {
            for (const s of SH_STYLES) {
                if (shState.activeSlugs.length >= cols) break;
                if (!shState.activeSlugs.includes(s.slug)) {
                    shState.activeSlugs.push(s.slug);
                }
            }
        }
        renderGrid();
    }

    function focusSingleStyle(slug) {
        shState.cols = 1;
        shState.activeSlugs = [slug];
        renderGrid();
    }

    function setCompareViewport(vp) {
        if (!VP_WIDTHS[vp]) return;
        shState.viewport = vp;
        syncToolbarState();
        rescaleAllStages();
        syncUrlParams();
    }

    function changeCompareSector(sectorSlug) {
        shState.sector = sectorSlug || 'advocacia';
        const sectorLabel = currentSectorLabel();

        document.querySelectorAll('#shGrid .sh-col').forEach(col => {
            const slug = col.dataset.colSlug;
            const url = previewUrlFor(slug);
            const iframe = col.querySelector('.sh-iframe');
            const fullLink = col.querySelector('.sh-col-full');
            const meta = col.querySelector('.sh-col-meta');
            if (iframe && url) iframe.src = url;
            if (fullLink && url) fullLink.href = url;
            if (meta) meta.textContent = sectorLabel;
        });

        syncUrlParams();
    }

    function toggleLegacyDrawer(btn) {
        const el = document.getElementById('shLegacyWrap');
        if (!el) return;
        const open = el.style.display === 'none';
        el.style.display = open ? 'grid' : 'none';
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    async function duplicateStyle(slug) {
        const meta = SH_STYLE_MAP[slug];
        if (!meta) return;
        const name = prompt('Nome do novo template reutilizável:', meta.name + ' · Custom');
        if (!name || name.trim().length < 3) return;
        try {
            const res = await fetch(SH_DUP_ENDPOINT, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': SH_CSRF,
                },
                body: JSON.stringify({ source: meta.slug, name: name.trim(), skill: meta.skill })
            });
            const data = await res.json();
            if (!res.ok || data.status !== 'success') {
                throw new Error(data.message || 'Erro ao duplicar modelo.');
            }
            alert(data.message);
            window.location.reload();
        } catch (err) {
            alert(err.message);
        }
    }

    window.addEventListener('resize', rescaleAllStages);
    document.addEventListener('DOMContentLoaded', renderGrid);
</script>
@endsection
