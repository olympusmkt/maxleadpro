@extends('layouts.admin')

@section('title', 'Biblioteca de Imagens')
@section('header_title', 'Biblioteca de Imagens')
@section('header_subtitle', 'Navegue pelo acervo, envie imagens por setor, mantenha um banco geral e troque as imagens de cada cliente já gerado.')

@section('header_actions')
    <a href="{{ route('admin.templates') }}" class="btn btn-secondary btn-sm"><i class="fas fa-layer-group"></i> Modelos</a>
    <a href="{{ route('admin.page-generator.generated') }}" class="btn btn-secondary btn-sm"><i class="fas fa-globe"></i> Páginas Geradas</a>
    <a href="{{ route('admin.page-generator') }}" class="btn btn-primary btn-sm"><i class="fas fa-wand-magic-sparkles"></i> Estúdio</a>
@endsection

@section('styles')
<style>
    .img-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 0.9rem; margin-bottom: 1.4rem; }
    .img-stat { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius); padding: 0.9rem 1rem; display: flex; align-items: center; gap: 0.75rem; }
    .img-stat-icon { width: 40px; height: 40px; border-radius: 10px; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .img-stat strong { display: block; font-size: 1.35rem; font-weight: 800; line-height: 1.1; }
    .img-stat span { font-size: 0.72rem; color: var(--text-secondary); }

    .img-tabs { display: flex; gap: 0.4rem; flex-wrap: wrap; margin-bottom: 1.1rem; }
    .img-tab { border: 1px solid var(--border-color); background: rgba(255,255,255,0.02); color: var(--text-secondary); border-radius: 999px; padding: 0.45rem 0.95rem; font-size: 0.78rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; }
    .img-tab.active { background: var(--primary-soft); color: #FFF; border-color: rgba(200,121,74,0.5); }
    .img-guide { display: flex; gap: 1rem; flex-wrap: wrap; border: 1px solid var(--border-color); background: linear-gradient(90deg, rgba(200,121,74,0.08), rgba(231,178,106,0.04)); border-radius: 10px; padding: 0.55rem 0.85rem; font-size: 0.73rem; color: var(--text-secondary); margin-bottom: 1rem; }
    .img-guide span { display: inline-flex; align-items: center; gap: 0.35rem; }
    .img-guide b { color: var(--text-primary); }
    .img-guide i { color: var(--accent); }

    .img-layout { display: grid; grid-template-columns: 300px minmax(0, 1fr); gap: 1.1rem; align-items: start; }
    .img-panel { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius); overflow: hidden; min-width: 0; }
    .img-panel-head { padding: 0.95rem 1.1rem; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; flex-wrap: wrap; }
    .img-panel-title { font-size: 0.92rem; font-weight: 800; display: flex; align-items: center; gap: 0.45rem; }
    .img-panel-title i { color: var(--accent); }
    .img-panel-body { padding: 1rem 1.1rem; }

    .sector-search { position: relative; margin-bottom: 0.6rem; }
    .sector-search i { position: absolute; left: 0.65rem; top: 50%; transform: translateY(-50%); font-size: 0.72rem; color: var(--text-muted); }
    .sector-search input { padding-left: 1.9rem; font-size: 0.78rem; }
    .sector-list { max-height: 520px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.25rem; }
    .sector-item { display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.55rem; border-radius: 8px; border: 1px solid transparent; text-decoration: none; color: var(--text-secondary); font-size: 0.77rem; }
    .sector-item:hover { background: rgba(200,121,74,0.08); color: var(--text-primary); }
    .sector-item.active { background: var(--primary-soft); border-color: rgba(200,121,74,0.35); color: #FFF; }
    .sector-item i { width: 15px; text-align: center; }
    .sector-item span { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sector-item .count { font-size: 0.64rem; color: var(--text-muted); }
    .sector-item.active .count { color: #F0D6BF; }
    .sector-dot { width: 6px; height: 6px; border-radius: 50%; background: #86B08A; box-shadow: 0 0 8px rgba(134,176,138,0.8); flex-shrink: 0; }

    .sector-hero { display: flex; align-items: flex-start; justify-content: space-between; gap: 0.8rem; flex-wrap: wrap; }
    .sector-hero-left { display: flex; align-items: center; gap: 0.75rem; }
    .sector-hero-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1rem; background: color-mix(in srgb, var(--sector-accent, #C8794A) 16%, transparent); color: var(--sector-accent, #C8794A); border: 1px solid color-mix(in srgb, var(--sector-accent, #C8794A) 30%, transparent); }
    .sector-hero h3 { font-size: 1.05rem; margin: 0; }
    .sector-hero small { color: var(--text-muted); font-size: 0.7rem; }

    .variant-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem; margin-top: 1rem; }
    .variant-card { background: rgba(255,255,255,0.02); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column; }
    .variant-card-head { display: flex; align-items: center; justify-content: space-between; gap: 0.4rem; padding: 0.6rem 0.7rem; border-bottom: 1px solid var(--border-color); }
    .variant-card-head strong { font-size: 0.8rem; }
    .variant-preview { position: relative; background: #140F0B; min-height: 130px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .variant-preview img { width: 100%; height: 170px; object-fit: cover; display: block; }
    .variant-preview .placeholder { color: var(--text-muted); font-size: 0.72rem; text-align: center; padding: 1rem; }
    .variant-body { padding: 0.65rem 0.7rem; display: flex; flex-direction: column; gap: 0.45rem; }
    .variant-url { font-size: 0.62rem; color: var(--text-muted); font-family: ui-monospace, monospace; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .variant-upload { display: flex; flex-direction: column; gap: 0.4rem; }
    .variant-upload input[type="file"] { font-size: 0.68rem; color: var(--text-secondary); }
    .variant-actions { display: flex; gap: 0.3rem; flex-wrap: wrap; }

    .help-box { margin-top: 1rem; border: 1px dashed var(--border-color); border-radius: 10px; padding: 0.7rem 0.85rem; background: rgba(200,121,74,0.04); font-size: 0.73rem; color: var(--text-secondary); line-height: 1.55; }
    .help-box summary { cursor: pointer; font-weight: 700; color: var(--text-primary); }
    .help-box ul { margin: 0.45rem 0 0 1rem; padding: 0; }

    .bank-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 0.7rem; }
    .bank-card { border: 1px solid var(--border-color); border-radius: 10px; overflow: hidden; background: rgba(255,255,255,0.02); }
    .bank-card-img { height: 120px; background: #140F0B; position: relative; }
    .bank-card-img img { width: 100%; height: 100%; object-fit: cover; }
    .bank-card-img video { width: 100%; height: 100%; object-fit: cover; display: block; }
    .bank-card-body { padding: 0.5rem 0.6rem; }
    .bank-card-name { font-size: 0.72rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bank-card-meta { font-size: 0.62rem; color: var(--text-muted); margin-top: 1px; }
    .bank-card-actions { display: flex; gap: 0.25rem; margin-top: 0.35rem; }

    .page-layout { display: grid; grid-template-columns: 320px minmax(0, 1fr); gap: 1rem; align-items: start; }
    .slot-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.8rem; }
    .slot-card { border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; background: rgba(255,255,255,0.02); }
    .slot-preview { height: 150px; background: #140F0B; position: relative; }
    .slot-preview img { width: 100%; height: 100%; object-fit: cover; }
    .slot-preview .empty { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.72rem; }
    .slot-body { padding: 0.55rem 0.65rem; }
    .slot-body strong { font-size: 0.78rem; display: block; }
    .slot-body .slot-url { font-size: 0.6rem; color: var(--text-muted); font-family: ui-monospace, monospace; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }
    .slot-body .btn { margin-top: 0.4rem; width: 100%; justify-content: center; }

    .gallery-grid { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.5rem; }
    .gallery-thumb { position: relative; width: 90px; height: 90px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-color); }
    .gallery-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .gallery-thumb button { position: absolute; top: 3px; right: 3px; width: 20px; height: 20px; border-radius: 50%; border: 0; background: rgba(11,9,7,0.85); color: #F0B3A8; cursor: pointer; font-size: 0.65rem; }

    .picker-tabs { display: flex; gap: 0.3rem; flex-wrap: wrap; margin-bottom: 0.7rem; }
    .picker-tab { border: 1px solid var(--border-color); background: rgba(255,255,255,0.02); color: var(--text-secondary); border-radius: 999px; padding: 0.3rem 0.7rem; font-size: 0.7rem; font-weight: 700; cursor: pointer; }
    .picker-tab.active { background: var(--primary-soft); color: #FFF; border-color: rgba(200,121,74,0.5); }
    .picker-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 0.5rem; max-height: 300px; overflow-y: auto; padding: 0.15rem; }
    .picker-img { position: relative; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; background: #140F0B; cursor: pointer; }
    .picker-img img { width: 100%; height: 92px; object-fit: cover; display: block; }
    .picker-img:hover { border-color: var(--primary); }
    .picker-img span { display: block; font-size: 0.6rem; color: var(--text-muted); padding: 0.2rem 0.3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .picker-pane { display: none; }
    .picker-pane.active { display: block; }
    .source-badge { font-size: 0.6rem; border-radius: 999px; padding: 0.1rem 0.4rem; border: 1px solid var(--border-color); color: var(--text-muted); }
    .source-badge.uploaded { color: #B4D6B6; border-color: rgba(134,176,138,0.35); background: rgba(134,176,138,0.08); }
    .source-badge.native { color: #B9D2DE; border-color: rgba(59,130,246,0.3); background: rgba(59,130,246,0.07); }
    .source-badge.fallback { color: #F2CE8E; border-color: rgba(224,162,62,0.3); background: rgba(224,162,62,0.07); }

    @media (max-width: 1100px) {
        .img-layout, .page-layout { grid-template-columns: 1fr; }
        .sector-list { max-height: 230px; }
    }
    @media (max-width: 720px) {
        .variant-grid, .slot-grid { grid-template-columns: 1fr; }
        .variant-preview img { height: 190px; }
    }
</style>
@endsection

@section('content')
<div class="page-stack">
    <div class="img-stats">
        <div class="img-stat"><div class="img-stat-icon"><i class="fas fa-layer-group"></i></div><div><strong>{{ $stats['sectors'] }}</strong><span>setores catalogados</span></div></div>
        <div class="img-stat"><div class="img-stat-icon" style="background:var(--success-soft); color:#B4D6B6;"><i class="fas fa-images"></i></div><div><strong>{{ $stats['sector_images'] }}</strong><span>imagens por setor</span></div></div>
        <div class="img-stat"><div class="img-stat-icon" style="background:rgba(231,178,106,0.15); color:#EBC29F;"><i class="fas fa-cloud-arrow-up"></i></div><div><strong>{{ $stats['uploaded'] }}</strong><span>uploads do admin</span></div></div>
        <div class="img-stat"><div class="img-stat-icon" style="background:var(--info-soft); color:#B9D2DE;"><i class="fas fa-photo-film"></i></div><div><strong>{{ $stats['bank'] }}</strong><span>imagens no banco geral</span></div></div>
        <div class="img-stat"><div class="img-stat-icon"><i class="fas fa-globe"></i></div><div><strong>{{ $stats['pages'] }}</strong><span>páginas de clientes</span></div></div>
    </div>

    <div class="img-tabs">
        <a href="{{ route('admin.images', ['tab' => 'sectors', 'sector' => $selectedSector]) }}" class="img-tab {{ $tab === 'sectors' ? 'active' : '' }}"><i class="fas fa-layer-group"></i> Acervo por setor</a>
        <a href="{{ route('admin.images', ['tab' => 'bank']) }}" class="img-tab {{ $tab === 'bank' ? 'active' : '' }}"><i class="fas fa-photo-film"></i> Banco geral ({{ $stats['bank'] }})</a>
        <a href="{{ route('admin.images', ['tab' => 'pages', 'page' => $selectedPage?->id]) }}" class="img-tab {{ $tab === 'pages' ? 'active' : '' }}"><i class="fas fa-user-pen"></i> Imagens por cliente</a>
    </div>

    @if($tab === 'sectors')
        <div class="img-guide">
            <span><i class="fas fa-1"></i> <b>Escolha o setor</b> na lista</span>
            <span><i class="fas fa-2"></i> <b>Envie ou substitua</b> as 4 imagens</span>
            <span><i class="fas fa-3"></i> <b>Aplique nas páginas</b> existentes</span>
        </div>
        <div class="img-layout">
            <aside class="img-panel">
                <div class="img-panel-head">
                    <div class="img-panel-title"><i class="fas fa-filter"></i> Setores</div>
                    <span class="badge badge-neutral" style="font-size:0.62rem;">{{ $stats['uploaded'] }} uploads</span>
                </div>
                <div class="img-panel-body">
                    <div class="sector-search">
                        <i class="fas fa-magnifying-glass"></i>
                        <input type="text" id="sectorSearch" class="form-control" placeholder="Buscar setor..." oninput="filterSectors()">
                    </div>
                    <div class="sector-list" id="sectorList">
                        @foreach($sectorCatalog->sortBy('label') as $sector)
                            <a href="{{ route('admin.images', ['tab' => 'sectors', 'sector' => $sector['slug']]) }}" class="sector-item {{ $sector['slug'] === $selectedSector ? 'active' : '' }}" data-search="{{ mb_strtolower($sector['label'].' '.$sector['slug'], 'UTF-8') }}">
                                <i class="fas {{ $sector['icon'] }}" style="color:{{ $sector['accent'] }};"></i>
                                <span>{{ $sector['label'] }}</span>
                                @if($sector['has_uploads'])<span class="sector-dot" title="Tem uploads"></span>@endif
                                <span class="count">{{ $sector['image_count'] }}/4</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <section class="img-panel">
                <div class="img-panel-head">
                    <div class="sector-hero-left">
                        <div class="sector-hero-icon" style="--sector-accent: {{ $sectorData['accent'] }};"><i class="fas {{ $sectorData['icon'] }}"></i></div>
                        <div>
                            <h3>{{ $sectorData['label'] }}</h3>
                            <small>{{ $sectorData['slug'] }} · {{ $sectorData['image_count'] }}/4 imagens @if($sectorData['uploaded_count'] > 0) · {{ $sectorData['uploaded_count'] }} upload(s) @endif</small>
                        </div>
                    </div>
                    <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                        <form method="POST" action="{{ route('admin.images.sector.apply') }}" onsubmit="showLoader()" style="margin:0;">
                            @csrf
                            <input type="hidden" name="sector" value="{{ $selectedSector }}">
                            <button type="submit" class="btn btn-secondary btn-sm" title="Atualizar páginas deste setor que usam imagens do acervo">
                                <i class="fas fa-arrows-rotate"></i> Aplicar nas páginas
                            </button>
                        </form>
                    </div>
                </div>
                <div class="img-panel-body">
                    <div class="variant-grid">
                        @php
                            $variantLabels = [
                                'hero' => ['Hero', 'Topo da página · vertical 4:5 (1200×1500)'],
                                'sobre' => ['Sobre', 'Seção sobre · paisagem 4:3 (1400×1050)'],
                                'servicos' => ['Serviços', 'Cards de serviços · paisagem 4:3 (1400×1050)'],
                                'cta' => ['CTA final', 'Chamada final · paisagem/retrato'],
                            ];
                        @endphp
                        @foreach($variantLabels as $variant => $meta)
                            @php
                                $url = $sectorImages[$variant] ?? null;
                                $source = $sectorSources[$variant] ?? 'fallback';
                                $sourceLabel = $source === 'uploaded' ? 'Upload do admin' : ($source === 'native' ? 'Acervo nativo' : 'Fallback');
                            @endphp
                            <article class="variant-card">
                                <div class="variant-card-head">
                                    <strong>{{ $meta[0] }}</strong>
                                    <span class="source-badge {{ $source }}">{{ $sourceLabel }}</span>
                                </div>
                                <div class="variant-preview">
                                    @if($url)
                                        <img src="{{ $url }}" alt="{{ $sectorData['label'] }} · {{ $meta[0] }}" loading="lazy">
                                    @else
                                        <div class="placeholder"><i class="fas fa-image" style="display:block; font-size:1.3rem; margin-bottom:0.3rem; opacity:0.4;"></i>Sem imagem</div>
                                    @endif
                                </div>
                                <div class="variant-body">
                                    <div class="variant-url" title="{{ $url }}">{{ $url ?: 'Sem imagem definida' }}</div>
                                    <div style="font-size:0.64rem; color:var(--text-muted);">{{ $meta[1] }}</div>
                                    <form class="variant-upload" method="POST" action="{{ route('admin.images.sector.upload') }}" enctype="multipart/form-data" onsubmit="showLoader()">
                                        @csrf
                                        <input type="hidden" name="sector" value="{{ $selectedSector }}">
                                        <input type="hidden" name="variant" value="{{ $variant }}">
                                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/avif" required>
                                        <label style="display:flex; align-items:center; gap:0.35rem; font-size:0.66rem; color:var(--text-muted);">
                                            <input type="checkbox" name="apply" value="1" checked style="accent-color:var(--primary);"> Aplicar nas páginas deste setor
                                        </label>
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-cloud-arrow-up"></i> Enviar imagem</button>
                                    </form>
                                    @if($source === 'uploaded')
                                        <form method="POST" action="{{ route('admin.images.sector.delete') }}" onsubmit="return confirm('Remover o upload e voltar à imagem padrão?') && showLoader();" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="sector" value="{{ $selectedSector }}">
                                            <input type="hidden" name="variant" value="{{ $variant }}">
                                            <button type="submit" class="btn btn-danger btn-sm" style="width:100%; justify-content:center;"><i class="fas fa-rotate-left"></i> Remover upload</button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <details class="help-box">
                        <summary><i class="fas fa-circle-info"></i> Como essas imagens são usadas?</summary>
                        <ul>
                            <li><strong>Hero</strong> aparece no topo da página.</li>
                            <li><strong>Sobre</strong> aparece na seção “Sobre” ou “Experiência”.</li>
                            <li><strong>Serviços</strong> é usada em cards e seções de serviços.</li>
                            <li><strong>CTA final</strong> é opcional e aparece no fechamento.</li>
                            <li>O upload no setor vale para <strong>novas páginas</strong>. Use “Aplicar nas páginas” para atualizar as páginas existentes que ainda usam imagens do setor.</li>
                            <li>Se o site do cliente tiver fotos próprias, elas continuam tendo prioridade na geração.</li>
                        </ul>
                    </details>
                </div>
            </section>
        </div>
    @elseif($tab === 'bank')
        <div class="img-guide">
            <span><i class="fas fa-1"></i> <b>Envie a imagem</b> com nome e categoria</span>
            <span><i class="fas fa-2"></i> <b>Organize</b> pelo filtro de categoria</span>
            <span><i class="fas fa-3"></i> <b>Use na aba Cliente</b> pelo seletor Biblioteca</span>
        </div>
        <div class="img-panel" style="margin-bottom:1rem;">
            <div class="img-panel-head">
                <div class="img-panel-title"><i class="fas fa-cloud-arrow-up"></i> Enviar para o banco geral</div>
                <span style="font-size:0.7rem; color:var(--text-muted);">Use em qualquer página pelo seletor “Biblioteca”</span>
            </div>
            <div class="img-panel-body">
                <form method="POST" action="{{ route('admin.images.bank.upload') }}" enctype="multipart/form-data" onsubmit="showLoader()">
                    @csrf
                    <div class="grid-3" style="gap:0.75rem;">
                        <div class="form-group" style="margin:0;">
                            <label class="form-label">Imagem *</label>
                            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/avif" required>
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label class="form-label">Nome</label>
                            <input type="text" name="name" class="form-control" placeholder="Ex.: Equipe no escritório">
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label class="form-label">Categoria</label>
                            <input type="text" name="category" class="form-control" list="bankCategories" placeholder="Ex.: Escritório">
                            <datalist id="bankCategories">
                                @foreach($categories as $category)
                                    <option value="{{ $category }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top:0.7rem;"><i class="fas fa-cloud-arrow-up"></i> Adicionar ao banco</button>
                </form>
            </div>
        </div>

        <div class="img-panel">
            <div class="img-panel-head">
                <div class="img-panel-title"><i class="fas fa-photo-film"></i> Banco geral</div>
                <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                    <input type="text" id="bankSearch" class="form-control" placeholder="Buscar..." style="font-size:0.75rem; width:170px;" oninput="filterBank()">
                    <select id="bankCategory" class="form-select" style="font-size:0.75rem; width:160px;" onchange="filterBank()">
                        <option value="">Todas as categorias</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="img-panel-body">
                @if($mediaAssets->isEmpty())
                    <div style="text-align:center; padding:2rem; color:var(--text-muted); font-size:0.82rem;">
                        <i class="fas fa-photo-film" style="font-size:1.8rem; opacity:0.3; display:block; margin-bottom:0.5rem;"></i>
                        Nenhuma imagem no banco geral. Envie a primeira acima.
                    </div>
                @else
                    <div class="bank-grid" id="bankGrid">
                        @foreach($mediaAssets as $asset)
                            <div class="bank-card" data-search="{{ mb_strtolower($asset->name.' '.$asset->category, 'UTF-8') }}" data-category="{{ $asset->category }}">
                                <div class="bank-card-img">
                                    @if(str_starts_with((string) $asset->mime, 'video/'))
                                        <video src="{{ $asset->url }}" muted loop playsinline preload="metadata"></video>
                                    @else
                                        <img src="{{ $asset->url }}" alt="{{ $asset->name }}" loading="lazy">
                                    @endif
                                </div>
                                <div class="bank-card-body">
                                    <div class="bank-card-name" title="{{ $asset->name }}">{{ $asset->name }}</div>
                                    <div class="bank-card-meta">{{ $asset->category ?: 'Geral' }}@if($asset->width) · {{ $asset->width }}×{{ $asset->height }}@endif</div>
                                    <div class="bank-card-actions">
                                        <button type="button" class="btn btn-secondary btn-sm" style="flex:1; justify-content:center;" onclick="navigator.clipboard.writeText('{{ $asset->url }}').then(()=>showToast('URL copiada!','info'))" title="Copiar URL"><i class="fas fa-copy"></i></button>
                                        @if(auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('admin.images.bank.delete', $asset) }}" onsubmit="return confirm('Excluir esta imagem do banco?') && showLoader();" style="margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Excluir"><i class="fas fa-trash"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div id="bankEmpty" style="display:none; text-align:center; padding:1.2rem; color:var(--text-muted); font-size:0.8rem;">Nenhuma imagem encontrada para este filtro.</div>
                @endif
            </div>
        </div>
    @else
        <div class="img-guide">
            <span><i class="fas fa-1"></i> <b>Escolha a página</b> do cliente</span>
            <span><i class="fas fa-2"></i> <b>Troque cada slot</b> com site, setor, banco, URL ou upload</span>
            <span><i class="fas fa-3"></i> <b>Salve</b> e confira o preview</span>
        </div>
        <div class="page-layout">
            <aside class="img-panel">
                <div class="img-panel-head"><div class="img-panel-title"><i class="fas fa-user-pen"></i> Cliente</div></div>
                <div class="img-panel-body">
                    <label class="form-label">Página gerada</label>
                    <select id="pageSelect" class="form-select" onchange="if(this.value){ window.location='{{ route('admin.images', ['tab' => 'pages']) }}&page='+this.value; }">
                        @forelse($pages as $page)
                            <option value="{{ $page->id }}" {{ $selectedPage?->id === $page->id ? 'selected' : '' }}>
                                {{ $page->lead->name ?? 'Lead #'.$page->lead_id }} · {{ $page->template_name }}
                            </option>
                        @empty
                            <option value="">Nenhuma página gerada</option>
                        @endforelse
                    </select>

                    @if($pagePayload)
                        <div style="margin-top:0.9rem; font-size:0.74rem; color:var(--text-secondary); line-height:1.55;">
                            <div><strong style="color:var(--text-primary);">{{ $pagePayload['lead'] }}</strong></div>
                            <div>{{ $pagePayload['niche'] }} · {{ $pagePayload['sector_label'] }}</div>
                            <div style="margin-top:0.35rem;">
                                <span class="source-badge {{ $pagePayload['image_source'] === 'client' ? 'uploaded' : ($pagePayload['image_source'] === 'sector' ? 'native' : 'fallback') }}">
                                    {{ $pagePayload['image_source'] === 'client' ? 'Imagens do site' : ($pagePayload['image_source'] === 'sector' ? 'Imagens do setor' : 'Imagens escolhidas') }}
                                </span>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:0.4rem; margin-top:0.9rem;">
                            <form method="POST" action="{{ $pagePayload['refresh_url'] }}" onsubmit="showLoader()">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm" style="width:100%; justify-content:center;"><i class="fas fa-cloud-arrow-down"></i> Re-sniffar site atual</button>
                            </form>
                            <a href="{{ $pagePayload['preview_url'] }}" target="_blank" class="btn btn-secondary btn-sm" style="width:100%; justify-content:center;"><i class="fas fa-eye"></i> Abrir preview</a>
                        </div>
                    @endif
                </div>
            </aside>

            <section class="img-panel">
                <div class="img-panel-head">
                    <div class="img-panel-title"><i class="fas fa-images"></i> Imagens da página</div>
                    <span style="font-size:0.7rem; color:var(--text-muted);">Escolha do site, do setor, do banco geral, por URL ou upload</span>
                </div>
                <div class="img-panel-body">
                    @if($pagePayload)
                        <form id="pageImagesForm" method="POST" action="{{ $pagePayload['update_url'] }}" onsubmit="showLoader()">
                            @csrf
                            <input type="hidden" name="hero" id="heroInput" value="{{ $pagePayload['hero'] }}">
                            <input type="hidden" name="about" id="aboutInput" value="{{ $pagePayload['about'] }}">
                            <input type="hidden" name="services" id="servicesInput" value="{{ $pagePayload['services'] }}">
                            <div id="galleryHidden"></div>

                            <div class="slot-grid">
                                @php
                                    $slots = [
                                        'hero' => ['Hero', $pagePayload['hero'], 'heroInput', 'heroPreview'],
                                        'about' => ['Sobre', $pagePayload['about'], 'aboutInput', 'aboutPreview'],
                                        'services' => ['Serviços', $pagePayload['services'], 'servicesInput', 'servicesPreview'],
                                    ];
                                @endphp
                                @foreach($slots as $key => $slot)
                                    <div class="slot-card">
                                        <div class="slot-preview">
                                            <img id="{{ $slot[3] }}" src="{{ $slot[1] ?: '' }}" alt="{{ $slot[0] }}" style="{{ $slot[1] ? '' : 'display:none;' }}">
                                            <div class="empty" id="{{ $slot[3] }}Empty" style="{{ $slot[1] ? 'display:none;' : '' }}">Sem imagem</div>
                                        </div>
                                        <div class="slot-body">
                                            <strong>{{ $slot[0] }}</strong>
                                            <div class="slot-url" id="{{ $slot[3] }}Url" title="{{ $slot[1] }}">{{ $slot[1] ?: 'Nenhuma imagem' }}</div>
                                            <button type="button" class="btn btn-secondary btn-sm" onclick="openPicker('{{ $key }}', '{{ $slot[0] }}')"><i class="fas fa-images"></i> Trocar imagem</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div style="margin-top:1rem;">
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; flex-wrap:wrap;">
                                    <div style="font-size:0.78rem; font-weight:800;">Galeria complementar</div>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="openPicker('gallery', 'Galeria')"><i class="fas fa-plus"></i> Adicionar imagem</button>
                                </div>
                                <div class="gallery-grid" id="galleryGrid"></div>
                            </div>

                            <div style="display:flex; gap:0.5rem; justify-content:flex-end; margin-top:1.1rem;">
                                <a href="{{ $pagePayload['preview_url'] }}" target="_blank" class="btn btn-secondary">Ver preview</a>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar imagens</button>
                            </div>
                        </form>
                    @else
                        <div style="text-align:center; padding:2rem; color:var(--text-muted); font-size:0.82rem;">Gere uma página primeiro para editar as imagens por cliente.</div>
                    @endif
                </div>
            </section>
        </div>

        @if($pagePayload)
            <!-- Modal picker -->
            <div id="pickerModal" class="modal-overlay" onclick="if(event.target === this) closePicker()">
                <div class="modal-box" style="max-width:760px;">
                    <div class="modal-header">
                        <h3 class="modal-title" style="font-size:1rem;"><i class="fas fa-images" style="color:var(--accent);"></i> <span id="pickerTitle">Escolher imagem</span></h3>
                        <button type="button" class="modal-close" onclick="closePicker()"><i class="fas fa-times"></i></button>
                    </div>

                    <div class="picker-tabs">
                        <button type="button" class="picker-tab active" onclick="pickerTab('client', this)">Site do cliente</button>
                        <button type="button" class="picker-tab" onclick="pickerTab('sector', this)">Acervo do setor</button>
                        <button type="button" class="picker-tab" onclick="pickerTab('bank', this)">Biblioteca</button>
                        <button type="button" class="picker-tab" onclick="pickerTab('url', this)">Colar URL</button>
                        <button type="button" class="picker-tab" onclick="pickerTab('upload', this)">Upload</button>
                    </div>

                    <div class="picker-pane active" id="pickerPaneClient"><div class="picker-grid" id="pickerClientGrid"></div></div>
                    <div class="picker-pane" id="pickerPaneSector"><div class="picker-grid" id="pickerSectorGrid"></div></div>
                    <div class="picker-pane" id="pickerPaneBank"><div class="picker-grid" id="pickerBankGrid"></div></div>
                    <div class="picker-pane" id="pickerPaneUrl">
                        <div style="display:flex; gap:0.5rem;">
                            <input type="text" id="pickerUrl" class="form-control" placeholder="https://... ou /storage/...">
                            <button type="button" class="btn btn-primary" onclick="usePickerUrl()"><i class="fas fa-check"></i> Usar</button>
                        </div>
                    </div>
                    <div class="picker-pane" id="pickerPaneUpload">
                        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                            <input type="file" id="pickerFile" class="form-control" accept="image/jpeg,image/png,image/webp,image/avif" style="flex:1; min-width:220px;">
                            <button type="button" class="btn btn-primary" id="pickerUploadBtn" onclick="uploadPickerFile()"><i class="fas fa-cloud-arrow-up"></i> Enviar e usar</button>
                        </div>
                        <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.4rem;">A imagem é salva para este cliente e pode ser usada em qualquer slot.</div>
                    </div>

                    <div id="pickerError" style="font-size:0.76rem; color:#F0B3A8; margin-top:0.6rem; display:none;"></div>
                </div>
            </div>
        @endif
    @endif
</div>
@endsection

@section('scripts')
<script>
    const IMAGE_LIBRARY = {
        bankDeleteUrl: @json(route('admin.images.bank.delete', 'ASSET')),
        page: @json($pagePayload),
    };

    function filterSectors() {
        const query = (document.getElementById('sectorSearch')?.value || '').toLowerCase().trim();
        document.querySelectorAll('#sectorList .sector-item').forEach(item => {
            item.style.display = (!query || (item.dataset.search || '').includes(query)) ? '' : 'none';
        });
    }

    function filterBank() {
        const query = (document.getElementById('bankSearch')?.value || '').toLowerCase().trim();
        const category = document.getElementById('bankCategory')?.value || '';
        let visible = 0;
        document.querySelectorAll('#bankGrid .bank-card').forEach(card => {
            const matchQuery = !query || (card.dataset.search || '').includes(query);
            const matchCategory = !category || (card.dataset.category || '') === category;
            const show = matchQuery && matchCategory;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        const empty = document.getElementById('bankEmpty');
        if (empty) empty.style.display = visible === 0 ? '' : 'none';
    }

    let pickerSlot = null;
    let pickerMode = 'single';
    let galleryState = [];

    function initGallery() {
        galleryState = (IMAGE_LIBRARY.page?.gallery || []).slice();
        renderGallery();
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function renderGallery() {
        const grid = document.getElementById('galleryGrid');
        const hidden = document.getElementById('galleryHidden');
        if (!grid || !hidden) return;

        grid.innerHTML = '';
        hidden.innerHTML = '';

        galleryState.forEach((url, index) => {
            const thumb = document.createElement('div');
            thumb.className = 'gallery-thumb';
            thumb.innerHTML = `<img src="${escapeHtml(url)}" alt="Galeria ${index + 1}">
                <button type="button" title="Remover" onclick="removeGallery(${index})"><i class="fas fa-times"></i></button>`;
            grid.appendChild(thumb);

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'gallery[]';
            input.value = url;
            hidden.appendChild(input);
        });
    }

    function removeGallery(index) {
        galleryState.splice(index, 1);
        renderGallery();
    }

    function openPicker(slot, label) {
        pickerSlot = slot;
        pickerMode = slot === 'gallery' ? 'gallery' : 'single';
        document.getElementById('pickerTitle').textContent = pickerMode === 'gallery' ? 'Adicionar à galeria' : 'Escolher imagem · ' + label;
        document.getElementById('pickerError').style.display = 'none';
        document.getElementById('pickerUrl').value = '';
        document.getElementById('pickerFile').value = '';

        renderPickerSources();
        pickerTab('client', document.querySelector('.picker-tab'));
        document.getElementById('pickerModal').classList.add('open');
    }

    function closePicker() {
        document.getElementById('pickerModal').classList.remove('open');
    }

    function pickerTab(tab, btn) {
        document.querySelectorAll('.picker-tab').forEach(el => el.classList.toggle('active', el === btn));
        ['client', 'sector', 'bank', 'url', 'upload'].forEach(name => {
            document.getElementById('pickerPane' + name.charAt(0).toUpperCase() + name.slice(1)).classList.toggle('active', name === tab);
        });
    }

    function renderPickerSources() {
        const page = IMAGE_LIBRARY.page || {};
        renderPickerGrid('pickerClientGrid', page.scraped_images || [], 'O site do cliente não retornou imagens.');
        renderPickerGrid('pickerSectorGrid', page.sector_images || [], 'Nenhuma imagem no acervo do setor.');
        renderPickerGrid('pickerBankGrid', (page.bank_images || []).map(item => item.url), 'Nenhuma imagem no banco geral.');
    }

    function renderPickerGrid(id, urls, emptyText) {
        const grid = document.getElementById(id);
        if (!grid) return;
        grid.innerHTML = '';
        if (!urls.length) {
            grid.innerHTML = `<div style="grid-column:1/-1; color:var(--text-muted); font-size:0.76rem; padding:0.6rem;">${escapeHtml(emptyText)}</div>`;
            return;
        }
        urls.forEach((url, index) => {
            const item = document.createElement('div');
            item.className = 'picker-img';
            item.innerHTML = `<img src="${escapeHtml(url)}" alt="Imagem ${index + 1}" loading="lazy"><span>${escapeHtml(url.split('/').pop())}</span>`;
            item.onclick = () => selectPickerImage(url);
            grid.appendChild(item);
        });
    }

    function selectPickerImage(url) {
        if (!url) return;
        if (pickerMode === 'gallery') {
            galleryState.push(url);
            renderGallery();
            closePicker();
            return;
        }

        const map = {
            hero: ['heroInput', 'heroPreview', 'heroPreviewUrl', 'heroPreviewEmpty'],
            about: ['aboutInput', 'aboutPreview', 'aboutPreviewUrl', 'aboutPreviewEmpty'],
            services: ['servicesInput', 'servicesPreview', 'servicesPreviewUrl', 'servicesPreviewEmpty'],
        };
        const ids = map[pickerSlot];
        if (!ids) return;

        const input = document.getElementById(ids[0]);
        const img = document.getElementById(ids[1]);
        const urlLabel = document.getElementById(ids[2]);
        const empty = document.getElementById(ids[3]);
        input.value = url;
        img.src = url;
        img.style.display = '';
        if (urlLabel) { urlLabel.textContent = url; urlLabel.title = url; }
        if (empty) empty.style.display = 'none';

        closePicker();
    }

    function usePickerUrl() {
        const url = document.getElementById('pickerUrl').value.trim();
        if (!url) return;
        if (!/^https?:\/\//i.test(url) && !url.startsWith('/storage/') && !url.startsWith('/images/')) {
            const error = document.getElementById('pickerError');
            error.textContent = 'Informe uma URL http(s) ou um caminho /storage/... ou /images/...';
            error.style.display = 'block';
            return;
        }
        selectPickerImage(url);
    }

    async function uploadPickerFile() {
        const input = document.getElementById('pickerFile');
        const error = document.getElementById('pickerError');
        const button = document.getElementById('pickerUploadBtn');

        if (!input.files || !input.files[0]) {
            error.textContent = 'Selecione um arquivo.';
            error.style.display = 'block';
            return;
        }
        if (!IMAGE_LIBRARY.page?.upload_url) return;

        const data = new FormData();
        data.append('image', input.files[0]);

        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';

        try {
            const response = await fetch(IMAGE_LIBRARY.page.upload_url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: data,
            });
            const result = await response.json();
            if (result.status === 'success' && result.url) {
                selectPickerImage(result.url);
                if (typeof showToast === 'function') showToast('Imagem enviada e aplicada.', 'success');
            } else {
                error.textContent = result.message || 'Falha ao enviar imagem.';
                error.style.display = 'block';
            }
        } catch (e) {
            error.textContent = 'Erro ao enviar: ' + e.message;
            error.style.display = 'block';
        } finally {
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-cloud-arrow-up"></i> Enviar e usar';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (ImageLibraryHasPage()) {
            initGallery();
        }
    });

    function ImageLibraryHasPage() {
        return !!IMAGE_LIBRARY.page;
    }
</script>
@endsection
