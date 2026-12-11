@extends('layouts.admin')

@section('title', 'Páginas Geradas')
@section('header_title', 'Galeria de Páginas Geradas')
@section('header_subtitle', 'Inspecione em múltiplos dispositivos, edite variáveis extraídas e compartilhe links de apresentação com os clientes.')

@section('header_actions')
    <form method="POST" action="{{ route('admin.page-generator.refresh-sector-images') }}" style="margin:0;" onsubmit="return confirm('Reaplicar o acervo de imagens do setor nas páginas geradas? Fotos reais extraídas dos sites dos clientes serão preservadas.');">
        @csrf
        <button type="submit" class="btn btn-secondary btn-sm" title="Atualiza páginas antigas com as imagens do setor do lead">
            <i class="fas fa-images"></i> Imagens por Setor
        </button>
    </form>
    <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('newModelModal').classList.add('open')">
        <i class="fas fa-plus"></i> Gerar Novo Modelo
    </button>
    <a href="{{ route('admin.page-generator') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-wand-magic-sparkles"></i> Ir ao Estúdio
    </a>
@endsection

@section('styles')
<style>
    .pages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
        gap: 1.25rem;
        margin-bottom: 1.75rem;
    }
    .page-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: var(--transition);
    }
    .page-card:hover {
        border-color: rgba(200,121,74, 0.45);
        transform: translateY(-2px);
    }
    .page-card-cover {
        position: relative;
        aspect-ratio: 16 / 9;
        background: #140F0B;
        overflow: hidden;
        border-bottom: 1px solid var(--border-color);
    }
    .page-card-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    .page-card-body {
        padding: 1.15rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        flex: 1;
    }
    .preview-dock {
        display: none;
        flex-direction: column;
        background: #090604;
        border: 1px solid var(--border-strong);
        border-radius: var(--radius);
        overflow: hidden;
        height: 820px;
        margin-bottom: 1.75rem;
    }
    .preview-dock.open { display: flex; }
    .dock-bar {
        background: var(--bg-surface);
        padding: 0.75rem 1rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .dock-canvas {
        flex: 1;
        padding: 1.25rem;
        display: flex;
        justify-content: center;
        overflow: auto;
        background-image: radial-gradient(rgba(198,184,168,0.14) 1px, transparent 1px);
        background-size: 22px 22px;
    }
    .dock-frame {
        width: 100%;
        height: 100%;
        background: #FFF;
        border-radius: 10px;
        overflow: hidden;
        transition: width 0.3s ease;
        box-shadow: 0 25px 60px rgba(0,0,0,0.65);
    }
    .dock-frame iframe { width: 100%; height: 100%; border: none; }
</style>
@endsection

@section('content')
<div class="page-stack">
    <!-- Filter Bar -->
    <div class="card surface" style="padding: 1rem 1.25rem;">
        <form method="GET" action="{{ route('admin.page-generator.generated') }}" style="display:flex; gap:0.85rem; flex-wrap:wrap; align-items:end;">
            <div style="flex:2; min-width:220px;">
                <label class="form-label">Buscar Cliente ou Domínio</label>
                <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Nome do lead, site ou nicho...">
            </div>
            <div style="flex:1; min-width:180px;">
                <label class="form-label">Modelo</label>
                <select name="template_name" class="form-select">
                    <option value="">Todos os Modelos</option>
                    @foreach($templates as $tpl)
                        <option value="{{ $tpl['slug'] }}" {{ $templateFilter === $tpl['slug'] ? 'selected' : '' }}>{{ $tpl['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1; min-width:170px;">
                <label class="form-label">Nicho</label>
                <select name="niche" class="form-select">
                    <option value="">Todos os Nichos</option>
                    @foreach($niches as $n)
                        <option value="{{ $n }}" {{ $nicheFilter === $n ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex; gap:0.5rem;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filtrar</button>
                @if($search || $templateFilter || $nicheFilter)
                    <a href="{{ route('admin.page-generator.generated') }}" class="btn btn-secondary btn-sm">Limpar</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Acervo de Imagens por Setor -->
    <details class="card surface" style="padding: 0; margin-bottom: 1.25rem;" {{ collect($sectorCatalog)->where('image_count', 0)->count() > 0 ? 'open' : '' }}>
        <summary style="list-style:none; cursor:pointer; padding: 1rem 1.25rem; display:flex; align-items:center; justify-content:space-between; gap:0.75rem; flex-wrap:wrap;">
            <div>
                <div style="font-weight:800; font-size:0.95rem; color:var(--text-primary);">
                    <i class="fas fa-images" style="color:var(--accent); margin-right:6px;"></i>
                    Acervo de Imagens por Setor
                </div>
                <div style="font-size:0.78rem; color:var(--text-secondary); margin-top:3px;">
                    Nomeie os arquivos como <code>advogado-hero.jpg</code>, <code>advogado-sobre.jpg</code>, <code>advogado-servicos.jpg</code> em <code>public/images/setores/</code>. O gerador escolhe pelo nicho do lead.
                </div>
            </div>
            <span class="badge badge-primary">{{ collect($sectorCatalog)->sum('image_count') }} imagens</span>
        </summary>
        <div style="padding: 0 1.25rem 1.25rem;">
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap:0.75rem;">
                @foreach($sectorCatalog as $sectorItem)
                    <div style="border:1px solid var(--border-color); border-radius:10px; padding:0.6rem; background: {{ $sectorItem['image_count'] > 0 ? 'rgba(255,255,255,0.02)' : 'rgba(255,255,255,0.01)' }};">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:0.4rem; margin-bottom:0.45rem;">
                            <div style="font-size:0.76rem; font-weight:700; color:var(--text-primary); display:flex; align-items:center; gap:0.35rem;">
                                <i class="fas {{ $sectorItem['icon'] }}" style="color:{{ $sectorItem['accent'] }};"></i>
                                {{ $sectorItem['label'] }}
                            </div>
                            <span class="badge {{ $sectorItem['image_count'] > 0 ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.64rem;">{{ $sectorItem['image_count'] }}/4</span>
                        </div>
                        <div class="mono" style="font-size:0.66rem; color:var(--text-muted); margin-bottom:0.4rem;">{{ $sectorItem['slug'] }}</div>
                        <div style="display:flex; gap:4px;">
                            @php $previewFiles = $sectorVariants[$sectorItem['slug']] ?? []; @endphp
                            @forelse($previewFiles as $variantKey => $variantUrl)
                                <img src="{{ $variantUrl }}" alt="{{ $sectorItem['slug'] }}-{{ $variantKey }}" title="{{ $variantKey }}" style="width:100%; flex:1; height:34px; object-fit:cover; border-radius:5px; border:1px solid rgba(255,255,255,0.08);">
                            @empty
                                <div style="width:100%; height:34px; border-radius:5px; border:1px dashed var(--border-color); display:flex; align-items:center; justify-content:center; color:var(--text-muted);">
                                    <i class="fas fa-image" style="font-size:0.8rem;"></i>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </details>


    @if($customTemplates->isNotEmpty())
        <details class="card surface" style="padding:0; margin-bottom:1.25rem;">
            <summary style="list-style:none; cursor:pointer; padding:1rem 1.25rem; display:flex; align-items:center; justify-content:space-between; gap:0.75rem; flex-wrap:wrap;">
                <div>
                    <div style="font-weight:800; font-size:0.95rem; color:var(--text-primary);">
                        <i class="fas fa-bookmark" style="color:var(--accent); margin-right:6px;"></i>
                        Templates Salvos
                    </div>
                    <div style="font-size:0.78rem; color:var(--text-secondary); margin-top:3px;">
                        Modelos aprovados pelo admin a partir de páginas editadas com IA.
                    </div>
                </div>
                <span class="badge badge-primary">{{ $customTemplates->count() }}</span>
            </summary>
            <div style="padding:0 1.25rem 1.25rem; display:grid; grid-template-columns:repeat(auto-fill, minmax(230px, 1fr)); gap:0.75rem;">
                @foreach($customTemplates as $custom)
                    <div style="border:1px solid var(--border-color); border-radius:10px; padding:0.75rem; background:rgba(255,255,255,0.02);">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:0.4rem;">
                            <strong style="font-size:0.84rem; color:var(--text-primary);">{{ $custom->name }}</strong>
                            <i class="fas {{ $custom->icon ?: 'fa-layer-group' }}" style="color:{{ $custom->accent }};"></i>
                        </div>
                        <div style="font-size:0.7rem; color:var(--text-muted); margin:0.25rem 0 0.55rem;">
                            {{ $custom->category }} · base {{ $custom->base_template }}
                        </div>
                        <div style="display:flex; gap:0.4rem;">
                            <a href="{{ route('admin.page-generator.mockup', $custom->slug) }}" target="_blank" class="btn btn-secondary btn-sm" style="flex:1; justify-content:center;" title="Ver mockup">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('admin.page-generator.templates.destroy', $custom) }}" style="margin:0;" onsubmit="return confirm('Excluir o template?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Excluir template"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </details>
    @endif

    <div class="preview-dock" id="previewDock">
        <div class="dock-bar">
            <div style="display:flex; align-items:center; gap:0.65rem;">
                <strong id="dockTitle" style="font-size:0.9rem;">Preview Responsivo</strong>
                <span id="dockUrlBadge" class="badge badge-neutral mono" style="font-size:0.72rem;"></span>
            </div>
            <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                <button type="button" class="btn btn-secondary btn-sm dock-vp" onclick="setDockWidth('375px', this)"><i class="fas fa-mobile-screen"></i> Mobile</button>
                <button type="button" class="btn btn-secondary btn-sm dock-vp" onclick="setDockWidth('768px', this)"><i class="fas fa-tablet-screen-button"></i> Tablet</button>
                <button type="button" class="btn btn-secondary btn-sm dock-vp" onclick="setDockWidth('1280px', this)"><i class="fas fa-laptop"></i> Note</button>
                <button type="button" class="btn btn-primary btn-sm dock-vp" onclick="setDockWidth('100%', this)"><i class="fas fa-desktop"></i> Full</button>
                <a id="dockExtLink" href="#" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-up-right-from-square"></i> Nova Aba</a>
                <button type="button" class="btn btn-danger btn-sm" onclick="document.getElementById('previewDock').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="dock-canvas">
            <div class="dock-frame" id="dockFrame">
                <iframe id="dockIframe" src="about:blank"></iframe>
            </div>
        </div>
    </div>

    @if($pages->isEmpty())
        <div class="card surface" style="text-align:center; padding:3.5rem 1.5rem;">
            <i class="fas fa-globe" style="font-size:2.8rem; color:var(--primary); opacity:0.45; margin-bottom:1rem; display:block;"></i>
            <h3 style="margin-bottom:0.5rem;">Nenhuma página gerada ainda</h3>
            <p style="color:var(--text-secondary); margin-bottom:1.25rem;">Acesse o Estúdio de Páginas para clonar o site de um lead ou colar uma URL direta.</p>
            <a href="{{ route('admin.page-generator') }}" class="btn btn-primary"><i class="fas fa-wand-magic-sparkles"></i> Abrir Estúdio de Páginas</a>
        </div>
    @else
        <div class="pages-grid">
            @foreach($pages as $page)
                @php
                    $copy = $page->copy_data ?? [];
                    $coverImg = $copy['HERO_IMAGE'] ?? ($copy['scraped_images'][1] ?? ($copy['scraped_images'][0] ?? null));
                    $colors = $copy['scraped_colors'] ?? [$copy['PRIMARY_COLOR'] ?? '#C8794A'];
                    $tplInfo = $templates[$page->template_name] ?? ['name' => $page->template_name, 'accent' => '#C8794A'];
                    $previewUrl = route('admin.page-generator.preview', $page->id);
                    $imageSource = $copy['IMAGE_SOURCE'] ?? (str_starts_with((string) ($copy['HERO_IMAGE'] ?? ''), '/images/setores') ? 'sector' : 'client');
                    $clientImagesCount = (int) ($copy['CLIENT_IMAGES_COUNT'] ?? 0);
                @endphp
                <div class="page-card">
                    <div class="page-card-cover">
                        @if($coverImg)
                            <img src="{{ $coverImg }}" alt="{{ $page->lead->name ?? 'Preview' }}" onerror="this.style.display='none';">
                        @else
                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background: linear-gradient(135deg, {{ $colors[0] ?? '#C8794A' }}33, #110D0A);">
                                <i class="fas fa-globe" style="font-size:2.5rem; color:var(--text-muted);"></i>
                            </div>
                        @endif
                        <div style="position:absolute; top:10px; left:10px; display:flex; gap:6px; flex-wrap:wrap; max-width:calc(100% - 20px);">
                            <span class="badge badge-primary" style="background:rgba(11,9,7,0.85);">{{ $tplInfo['name'] }}</span>
                            <span class="badge {{ $imageSource === 'client' ? 'badge-success' : ($imageSource === 'sector' ? 'badge-neutral' : 'badge-warning') }}" style="background:rgba(11,9,7,0.85); font-size:0.62rem;" title="Fonte das imagens da página">
                                <i class="fas {{ $imageSource === 'client' ? 'fa-image' : ($imageSource === 'sector' ? 'fa-images' : 'fa-pen-nib') }}"></i>
                                {{ $imageSource === 'client' ? 'Imagens do site'.($clientImagesCount > 0 ? ' ('.$clientImagesCount.')' : '') : ($imageSource === 'sector' ? 'Imagens do setor' : 'Imagens escolhidas') }}
                            </span>
                            @php $gap = $gapCounts[$page->id] ?? null; @endphp
                            @if($gap && $gap['missing'] > 0)
                                <span class="badge {{ $gap['critical'] > 0 ? 'badge-danger' : 'badge-warning' }}" style="background:rgba(11,9,7,0.85); font-size:0.62rem;" title="Dados que o sniffer não extraiu — complete no AI Studio">
                                    <i class="fas fa-clipboard-question"></i>
                                    {{ $gap['missing'] }} dado(s) faltando
                                </span>
                            @endif
                        </div>
                        <div style="position:absolute; bottom:10px; right:10px; display:flex; gap:4px; background:rgba(11,9,7,0.8); padding:4px 6px; border-radius:8px;">
                            @foreach(array_slice($colors, 0, 3) as $hex)
                                <span title="{{ $hex }}" style="width:14px; height:14px; border-radius:4px; background:{{ $hex }}; border:1px solid rgba(255,255,255,0.35);"></span>
                            @endforeach
                        </div>
                    </div>

                    <div class="page-card-body">
                        <div>
                            <div style="font-weight:700; font-size:1rem; color:var(--text-primary);">{{ $page->lead->name ?? 'Lead #' . $page->lead_id }}</div>
                            <div style="font-size:0.78rem; color:var(--text-secondary); margin-top:2px;">
                                {{ $page->lead->niche ?? 'Geral' }} · Atualizado {{ $page->updated_at->diffForHumans() }}
                            </div>
                        </div>

                        <div style="display:flex; gap:0.45rem; flex-wrap:wrap; margin-top:auto;">
                            <button type="button" class="btn btn-primary btn-sm" style="flex:1;" onclick="openDockPreview('{{ $previewUrl }}', '{{ addslashes($page->lead->name ?? 'Preview') }} — {{ $tplInfo['name'] }}')">
                                <i class="fas fa-eye"></i> Preview
                            </button>
                            <a href="{{ route('admin.page-generator.commercial-pack', $page->id) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm" title="Apresentação Comercial (Linha Básica vs Flagship R$ 5.000+) + WhatsApp">
                                <i class="fas fa-briefcase" style="color:{{ ($tplInfo['tier'] ?? '') === 'flagship' ? '#F5C36A' : '#38BDF8' }};"></i> Proposta
                            </a>
                            <a href="{{ route('admin.page-generator.export-html', $page->id) }}" class="btn btn-secondary btn-sm" title="Exportar HTML estático pronto para deploy">
                                <i class="fas fa-download"></i>
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm" onclick='openEditVarsModal({{ $page->id }}, @json($page->lead->name ?? "Página"), @json($copy), @json($page->template_name))' title="Editar Variáveis Extraídas">
                                <i class="fas fa-sliders"></i> Variáveis
                            </button>
                            <a href="{{ route('admin.ai-studio', ['page' => $page->id]) }}" class="btn btn-secondary btn-sm" title="Editar esta página com IA">
                                <i class="fas fa-wand-magic-sparkles"></i>
                            </a>
                            @php
                                $tplFile = !empty($tplInfo['custom'])
                                    ? 'storage/app/templates/'.$page->template_name.'.blade.php'
                                    : 'resources/views/gerador-template/'.$page->template_name.'.blade.php';
                            @endphp
                            @if(file_exists(base_path($tplFile)))
                                <a href="{{ route('admin.ai-studio', ['page' => $page->id, 'mode' => 'app', 'file' => $tplFile]) }}" class="btn btn-secondary btn-sm" title="Editar o template desta página com IA">
                                    <i class="fas fa-code"></i>
                                </a>
                            @endif
                            @if(auth()->user()->isAdmin())
                                <button type="button" class="btn btn-secondary btn-sm" onclick="openSaveTemplateModal({{ $page->id }}, @json($page->lead->name ?? 'Página'), @json($page->template_name), @json($tplInfo['accent'] ?? '#C8794A'))" title="Salvar esta página como novo template">
                                    <i class="fas fa-bookmark"></i>
                                </button>
                            @endif
                            @if(!empty($page->lead?->website))
                                <button type="button" class="btn btn-secondary btn-sm" onclick="refreshClientImages({{ $page->id }})" title="Buscar novamente as imagens do site atual do cliente">
                                    <i class="fas fa-cloud-arrow-down"></i>
                                </button>
                            @endif
                            <button type="button" class="btn btn-secondary btn-sm" onclick="navigator.clipboard.writeText('{{ $previewUrl }}').then(()=>showToast('Link copiado!','info'))" title="Copiar Link">
                                <i class="fas fa-copy"></i>
                            </button>
                            <form action="{{ route('admin.page-generator.destroy', $page) }}" method="POST" class="secure-delete-form" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Remover Página"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Modal: Generate New Model -->
    <div id="newModelModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-magic" style="color:var(--primary);"></i> Gerar Novo Modelo</h3>
                <button type="button" class="modal-close" onclick="document.getElementById('newModelModal').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
            <form id="newModelForm" method="POST" action="#" onsubmit="return submitNewModel(event)">
                @csrf
                <div class="form-group">
                    <label class="form-label">Selecionar Lead</label>
                    <select id="newModelLeadId" class="form-select" required>
                        @foreach($allLeads as $l)
                            <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->niche ?: 'Geral' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Modelo de Template</label>
                    <select name="template_name" class="form-select" required>
                        @foreach($templates as $tpl)
                            <option value="{{ $tpl['slug'] }}">{{ $tpl['name'] }} — {{ $tpl['category'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('newModelModal').classList.remove('open')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-bolt"></i> Gerar Página</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Extracted Variables -->
    <div id="editVarsModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
        <div class="modal-box" style="max-width: 720px;">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-sliders" style="color:var(--accent);"></i> Editar Variáveis · <span id="editVarsTitle"></span></h3>
                <button type="button" class="modal-close" onclick="document.getElementById('editVarsModal').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
            <form id="editVarsForm" method="POST" action="#">
                @csrf
                @foreach($editableSchema as $groupName => $fields)
                    <div data-group="{{ \Illuminate\Support\Str::slug($groupName) }}" style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
                        <div style="font-size:0.76rem; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--accent); margin-bottom:0.75rem;">{{ $groupName }}</div>
                        <div class="grid-2" style="gap: 0.75rem;">
                            @foreach($fields as $varKey => $meta)
                                <div style="{{ $meta['type'] === 'textarea' ? 'grid-column: 1 / -1;' : '' }}">
                                    <label class="form-label">{{ $meta['label'] }}</label>
                                    @if($meta['type'] === 'textarea')
                                        <textarea name="copy[{{ $varKey }}]" data-var="{{ $varKey }}" class="form-control" rows="2"></textarea>
                                    @elseif($meta['type'] === 'color')
                                        <input type="color" name="copy[{{ $varKey }}]" data-var="{{ $varKey }}" class="form-control" style="height:40px; padding:4px;">
                                    @else
                                        <input type="text" name="copy[{{ $varKey }}]" data-var="{{ $varKey }}" class="form-control">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('editVarsModal').classList.remove('open')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar & Atualizar Preview</button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.save-template-modal')
</div>
@endsection

@section('scripts')
<script>
    const CUSTOM_VARS = @json($customVariablesByTemplate ?? []);

    document.addEventListener('template-saved', () => {
        setTimeout(() => window.location.reload(), 1600);
    });

    async function refreshClientImages(pageId) {
        if (!confirm('Buscar novamente as imagens do site atual do cliente? O hero, sobre, serviços e galeria serão atualizados com fotos reais do site.')) return;
        try {
            const response = await fetch(`/admin/page-generator/${pageId}/refresh-client-images`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const data = await response.json();
            if (typeof showToast === 'function') showToast(data.message || data.status, data.status === 'success' ? 'success' : 'error');
            if (data.status === 'success') setTimeout(() => window.location.reload(), 1400);
        } catch (error) {
            if (typeof showToast === 'function') showToast('Erro ao atualizar imagens: ' + error.message, 'error');
        }
    }

    function openDockPreview(url, title) {
        const dock = document.getElementById('previewDock');
        dock.classList.add('open');
        // Evita cache do navegador após edições feitas pela IA.
        const bust = url + (url.includes('?') ? '&' : '?') + 'v=' + Date.now();
        document.getElementById('dockTitle').innerText = title;
        document.getElementById('dockUrlBadge').innerText = url;
        document.getElementById('dockExtLink').href = bust;
        document.getElementById('dockIframe').src = bust;
        dock.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function setDockWidth(width, btn) {
        document.querySelectorAll('.dock-vp').forEach(b => {
            b.classList.remove('btn-primary');
            b.classList.add('btn-secondary');
        });
        btn.classList.remove('btn-secondary');
        btn.classList.add('btn-primary');
        document.getElementById('dockFrame').style.width = width;
    }

    function submitNewModel(e) {
        const leadId = document.getElementById('newModelLeadId').value;
        e.target.action = `/admin/page-generator/${leadId}/sniff`;
        showLoader();
        return true;
    }

    function openEditVarsModal(pageId, leadName, copyObj, templateName) {
        document.getElementById('editVarsTitle').innerText = leadName;
        const form = document.getElementById('editVarsForm');
        form.action = `/admin/page-generator/${pageId}/update-copy`;
        form.querySelectorAll('[data-var]').forEach(input => {
            const k = input.dataset.var;
            let val = copyObj[k] ?? '';
            if (input.type === 'color' && !/^#[0-9a-fA-F]{6}$/.test(val)) {
                val = '#C8794A';
            }
            input.value = val;
        });

        // O grupo de planos/preços só aparece em páginas que usam esse modelo.
        const pricingGroup = form.querySelector('[data-group="planos-precos"]');
        if (pricingGroup) {
            const showPricing = String(templateName || '').startsWith('template-pricing') || !!copyObj['PLANO_1_NOME'];
            pricingGroup.style.display = showPricing ? '' : 'none';
        }

        // Variáveis novas mapeadas no template personalizado (ex.: TRACKING_*).
        form.querySelectorAll('.custom-vars-block').forEach(el => el.remove());
        const vars = (CUSTOM_VARS && CUSTOM_VARS[templateName]) ? CUSTOM_VARS[templateName] : {};
        const keys = Object.keys(vars);
        if (keys.length > 0) {
            const block = document.createElement('div');
            block.className = 'custom-vars-block';
            block.style.cssText = 'margin-bottom:1.25rem; padding-bottom:1rem; border-bottom:1px solid var(--border-color);';
            block.innerHTML = `<div style="font-size:0.76rem; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--accent); margin-bottom:0.35rem;">Variáveis do Template</div>
                <div style="font-size:0.7rem; color:var(--text-muted); margin-bottom:0.75rem;">Mapeadas automaticamente a partir das alterações feitas por prompt neste modelo.</div>
                <div class="grid-2" style="gap:0.75rem;"></div>`;
            const grid = block.querySelector('.grid-2');

            keys.forEach(key => {
                const meta = vars[key] || {};
                const wrap = document.createElement('div');
                const isWide = meta.type === 'textarea';
                if (isWide) wrap.style.gridColumn = '1 / -1';

                const label = document.createElement('label');
                label.className = 'form-label';
                label.textContent = meta.label || key;

                let input;
                if (meta.type === 'textarea') {
                    input = document.createElement('textarea');
                    input.rows = 2;
                } else {
                    input = document.createElement('input');
                    input.type = meta.type === 'color' ? 'color' : 'text';
                    if (meta.type === 'color') {
                        input.style.height = '40px';
                        input.style.padding = '4px';
                    }
                }
                input.className = 'form-control';
                input.name = `copy[${key}]`;
                let value = copyObj[key] ?? meta.default ?? '';
                if (meta.type === 'color' && !/^#[0-9a-fA-F]{6}$/.test(value)) value = '#C8794A';
                input.value = value;

                wrap.appendChild(label);
                wrap.appendChild(input);
                grid.appendChild(wrap);
            });

            const actions = form.querySelector('.modal-actions');
            form.insertBefore(block, actions);
        }

        document.getElementById('editVarsModal').classList.add('open');
    }
</script>
@endsection
