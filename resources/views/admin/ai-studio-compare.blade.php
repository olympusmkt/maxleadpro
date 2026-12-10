@extends('layouts.admin')

@section('title', 'Showcase de Skills · Advocacia — AI Studio')
@section('header_title', 'Showcase de Skills · Setor Jurídico (Advocacia)')
@section('header_subtitle', 'Mesmo escritório (Mendes & Valente · OAB/SP) renderizado isoladamente por cada skill em escala real.')

@section('header_actions')
    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <button type="button" class="btn btn-primary btn-sm sh-vp-btn" onclick="setShowcaseViewport('desktop', this)">
            <i class="fas fa-desktop"></i> Desktop
        </button>
        <button type="button" class="btn btn-secondary btn-sm sh-vp-btn" onclick="setShowcaseViewport('tablet', this)">
            <i class="fas fa-tablet-screen-button"></i> Tablet
        </button>
        <button type="button" class="btn btn-secondary btn-sm sh-vp-btn" onclick="setShowcaseViewport('mobile', this)">
            <i class="fas fa-mobile-screen"></i> Mobile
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
    .sh-bar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
        margin-bottom: 0.9rem;
    }
    .sh-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0.58rem 1rem;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        background: var(--bg-card);
        color: var(--text-secondary);
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
    }
    .sh-tab:hover {
        border-color: var(--primary);
        color: var(--text-primary);
    }
    .sh-tab.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #FFFFFF;
    }
    .sh-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        flex-shrink: 0;
    }
    .sh-shell {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .sh-meta {
        padding: 0.78rem 1.1rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .sh-stage {
        background: #07080C;
        display: flex;
        justify-content: center;
        padding: 0;
        transition: padding .2s ease;
    }
    .sh-stage.is-tablet, .sh-stage.is-mobile {
        padding: 18px 0;
    }
    .sh-iframe {
        width: 100%;
        height: calc(100vh - 235px);
        min-height: 680px;
        border: 0;
        background: #FFFFFF;
        transition: width .22s ease, border-radius .22s ease;
    }
    .sh-stage.is-tablet .sh-iframe {
        width: 768px;
        border-radius: 18px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
    }
    .sh-stage.is-mobile .sh-iframe {
        width: 390px;
        border-radius: 24px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
    }
    .sh-legacy-toggle {
        margin-top: 1.25rem;
        display: flex;
        justify-content: flex-end;
    }
    .sh-legacy-grid {
        margin-top: 0.9rem;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 0.85rem;
    }
    .sh-legacy-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0.9rem 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
</style>
@endsection

@section('content')
@php
    $showcases = array_values(array_filter($models, fn ($m) => str_starts_with($m['slug'] ?? '', 'showcase-adv-')));
    $others = array_values(array_filter($models, fn ($m) => ! str_starts_with($m['slug'] ?? '', 'showcase-adv-')));
    $first = $showcases[0] ?? ($models[0] ?? null);
@endphp

<div class="page-stack" style="gap:0;">
    <div class="sh-bar" id="shTabBar">
        @foreach($showcases as $idx => $item)
            <button type="button"
                    class="sh-tab {{ $idx === 0 ? 'active' : '' }}"
                    data-slug="{{ $item['slug'] }}"
                    data-name="{{ $item['name'] }}"
                    data-skill="{{ $item['skill'] }}"
                    data-desc="{{ $item['description'] ?? '' }}"
                    data-preview="{{ route('admin.page-generator.mockup', ['template_name' => $item['slug'], 'sector' => 'advocacia']) }}"
                    data-studio="{{ route('admin.page-generator', ['template' => $item['slug']]) }}"
                    data-ai="{{ route('admin.ai-studio', ['skill' => $item['skill'], 'model' => $item['slug']]) }}"
                    onclick="selectShowcase(this)">
                <span class="sh-dot" style="background:{{ $item['accent'] ?? '#C8A46A' }};"></span>
                <span>{{ str_replace('Advocacia · ', '', $item['name']) }}</span>
            </button>
        @endforeach
    </div>

    @if($first)
        <div class="sh-shell">
            <div class="sh-meta">
                <div>
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                        <strong id="shTitle" style="font-size:0.95rem; color:var(--text-primary);">{{ $first['name'] }}</strong>
                        <span id="shSkill" class="badge badge-primary mono" style="font-size:0.68rem;">{{ $first['skill'] }}</span>
                    </div>
                    <div id="shDesc" style="font-size:0.76rem; color:var(--text-secondary); margin-top:3px;">{{ $first['description'] ?? '' }}</div>
                </div>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <a id="shStudioLink" href="{{ route('admin.page-generator', ['template' => $first['slug']]) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-bolt"></i> Usar no Estúdio
                    </a>
                    <a id="shAiLink" href="{{ route('admin.ai-studio', ['skill' => $first['skill'], 'model' => $first['slug']]) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-robot"></i> Abrir no Chat
                    </a>
                    <a id="shFullLink" href="{{ route('admin.page-generator.mockup', ['template_name' => $first['slug'], 'sector' => 'advocacia']) }}" target="_blank" class="btn btn-secondary btn-sm">
                        <i class="fas fa-up-right-from-square"></i> Tela Cheia
                    </a>
                    @if($isAdmin)
                        <button type="button" class="btn btn-secondary btn-sm" onclick="duplicateActiveShowcase()">
                            <i class="fas fa-clone"></i> Duplicar
                        </button>
                    @endif
                </div>
            </div>

            <div class="sh-stage" id="shStage">
                <iframe id="shIframe" class="sh-iframe" src="{{ route('admin.page-generator.mockup', ['template_name' => $first['slug'], 'sector' => 'advocacia']) }}" title="{{ $first['name'] }}"></iframe>
            </div>
        </div>
    @endif

    @if(count($others) > 0)
        <div class="sh-legacy-toggle">
            <button type="button" class="btn btn-secondary btn-sm" onclick="const el = document.getElementById('shLegacyWrap'); el.style.display = el.style.display === 'none' ? 'grid' : 'none';">
                <i class="fas fa-folder-open"></i> Modelos anteriores mantidos intactos ({{ count($others) }})
            </button>
        </div>

        <div id="shLegacyWrap" class="sh-legacy-grid" style="display:none;">
            @foreach($others as $other)
                <div class="sh-legacy-card">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:6px;">
                        <strong style="font-size:0.84rem; color:var(--text-primary);">{{ $other['name'] }}</strong>
                        <span class="badge badge-neutral mono" style="font-size:0.62rem;">{{ $other['skill'] ?? '' }}</span>
                    </div>
                    <div style="font-size:0.72rem; color:var(--text-secondary);">{{ \Illuminate\Support\Str::limit($other['description'] ?? '', 95) }}</div>
                    <div style="display:flex; gap:6px; margin-top:auto; padding-top:0.35rem;">
                        <a href="{{ route('admin.page-generator.mockup', $other['slug']) }}" target="_blank" class="btn btn-secondary btn-sm">Mockup</a>
                        <a href="{{ route('admin.page-generator', ['template' => $other['slug']]) }}" class="btn btn-primary btn-sm">Usar</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    let activeShowcase = {
        slug: @json($first['slug'] ?? ''),
        name: @json($first['name'] ?? ''),
        skill: @json($first['skill'] ?? ''),
    };

    function selectShowcase(btn) {
        document.querySelectorAll('#shTabBar .sh-tab').forEach(b => b.classList.toggle('active', b === btn));
        activeShowcase = {
            slug: btn.dataset.slug,
            name: btn.dataset.name,
            skill: btn.dataset.skill,
        };
        document.getElementById('shTitle').textContent = btn.dataset.name;
        document.getElementById('shSkill').textContent = btn.dataset.skill;
        document.getElementById('shDesc').textContent = btn.dataset.desc;
        document.getElementById('shIframe').src = btn.dataset.preview;
        document.getElementById('shFullLink').href = btn.dataset.preview;
        document.getElementById('shStudioLink').href = btn.dataset.studio;
        document.getElementById('shAiLink').href = btn.dataset.ai;
    }

    function setShowcaseViewport(vp, btn) {
        document.querySelectorAll('.sh-vp-btn').forEach(b => {
            b.classList.remove('btn-primary');
            b.classList.add('btn-secondary');
        });
        btn.classList.remove('btn-secondary');
        btn.classList.add('btn-primary');
        const stage = document.getElementById('shStage');
        stage.classList.toggle('is-tablet', vp === 'tablet');
        stage.classList.toggle('is-mobile', vp === 'mobile');
    }

    async function duplicateActiveShowcase() {
        const name = prompt('Nome do novo template reutilizável:', activeShowcase.name + ' · Custom');
        if (!name || name.trim().length < 3) return;
        try {
            const res = await fetch("{{ route('admin.ai-studio.skills.model') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                },
                body: JSON.stringify({ source: activeShowcase.slug, name: name.trim(), skill: activeShowcase.skill })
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
</script>
@endsection
