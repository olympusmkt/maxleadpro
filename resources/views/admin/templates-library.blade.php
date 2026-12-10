@extends('layouts.admin')

@section('title', 'Biblioteca de Modelos')
@section('header_title', 'Biblioteca de Modelos')
@section('header_subtitle', 'Modelos prontos e personalizados criados a partir do seu histórico. Reaproveite, adapte e gere páginas sem gastar novos prompts.')

@section('header_actions')
    <a href="{{ route('admin.ai-studio.models-compare') }}" class="btn btn-secondary btn-sm"><i class="fas fa-film"></i> Comparar Skills</a>
    <a href="{{ route('admin.page-generator') }}" class="btn btn-secondary btn-sm"><i class="fas fa-wand-magic-sparkles"></i> Estúdio de Páginas</a>
    <a href="{{ route('admin.ai-studio') }}" class="btn btn-primary btn-sm"><i class="fas fa-robot"></i> AI Studio</a>
@endsection

@section('styles')
<style>
    .lib-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
    .lib-stat { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius); padding: 1.1rem 1.2rem; display: flex; align-items: center; gap: 0.9rem; }
    .lib-stat-icon { width: 42px; height: 42px; border-radius: 11px; display: flex; align-items: center; justify-content: center; background: var(--primary-soft); color: var(--primary); }
    .lib-stat strong { display: block; font-size: 1.4rem; font-weight: 800; line-height: 1.1; }
    .lib-stat span { font-size: 0.76rem; color: var(--text-secondary); }
    .lib-tabs { display: flex; gap: 0.4rem; flex-wrap: wrap; margin-bottom: 1.1rem; }
    .lib-tab { border: 1px solid var(--border-color); background: rgba(255,255,255,0.02); color: var(--text-secondary); border-radius: 999px; padding: 0.45rem 0.9rem; font-size: 0.78rem; font-weight: 700; cursor: pointer; }
    .lib-tab.active { background: var(--primary-soft); color: #FFF; border-color: rgba(200,121,74,0.5); }
    .lib-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem; }
    .lib-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; padding: 1.05rem; display: flex; flex-direction: column; position: relative; overflow: hidden; transition: var(--transition); }
    .lib-card::before { content: ''; position: absolute; inset: 0; background: radial-gradient(300px 140px at 8% 0%, color-mix(in srgb, var(--card-accent, #C8794A) 18%, transparent), transparent 70%); opacity: 0.6; pointer-events: none; }
    .lib-card:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--card-accent, #C8794A) 45%, var(--border-color)); }
    .lib-card > * { position: relative; }
    .lib-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 0.5rem; }
    .lib-icon { width: 34px; height: 34px; border-radius: 9px; background: color-mix(in srgb, var(--card-accent, #C8794A) 16%, transparent); color: var(--card-accent, #C8794A); display: flex; align-items: center; justify-content: center; border: 1px solid color-mix(in srgb, var(--card-accent, #C8794A) 30%, transparent); }
    .lib-badges { display: flex; gap: 0.25rem; flex-wrap: wrap; justify-content: flex-end; }
    .lib-name { font-size: 0.9rem; font-weight: 800; margin-top: 0.6rem; color: var(--text-primary); line-height: 1.25; }
    .lib-cat { font-size: 0.66rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); font-weight: 700; margin-top: 0.15rem; }
    .lib-desc { font-size: 0.75rem; color: var(--text-secondary); line-height: 1.5; margin-top: 0.5rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; min-height: 50px; }
    .lib-meta { font-size: 0.68rem; color: var(--text-muted); margin-top: 0.55rem; }
    .lib-vars { display: flex; gap: 0.25rem; flex-wrap: wrap; margin-top: 0.55rem; max-height: 54px; overflow: hidden; }
    .lib-var { font-size: 0.6rem; padding: 0.1rem 0.38rem; border-radius: 999px; border: 1px solid var(--border-color); color: var(--text-muted); background: rgba(255,255,255,0.02); }
    .lib-actions { display: flex; gap: 0.35rem; margin-top: auto; padding-top: 0.75rem; flex-wrap: wrap; }
    .lib-empty { border: 1px dashed var(--border-color); border-radius: 14px; padding: 2rem; text-align: center; color: var(--text-muted); font-size: 0.82rem; grid-column: 1 / -1; }
    .lib-skills-wrap { display: flex; flex-direction: column; gap: 1.4rem; margin-bottom: 1.5rem; }
    .lib-family-block { background: rgba(255,255,255,0.015); border: 1px solid var(--border-color); border-radius: 16px; padding: 1.15rem; }
    .lib-family-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.6rem; margin-bottom: 0.9rem; padding-bottom: 0.7rem; border-bottom: 1px solid var(--border-color); }
    .lib-family-title { font-size: 0.84rem; font-weight: 800; letter-spacing: 0.04em; text-transform: uppercase; color: var(--accent); display: flex; align-items: center; gap: 0.5rem; }
    .lib-family-meta { font-size: 0.72rem; color: var(--text-muted); font-weight: 600; }
    .lib-skill-pills { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-bottom: 0.95rem; }
    .lib-skill-pill { font-size: 0.7rem; font-weight: 600; color: var(--text-secondary); background: rgba(255,255,255,0.025); border: 1px solid var(--border-color); border-radius: 999px; padding: 0.24rem 0.65rem; display: inline-flex; align-items: center; gap: 0.35rem; cursor: pointer; transition: var(--transition); }
    .lib-skill-pill:hover, .lib-skill-pill.active { background: var(--primary-soft); color: #FFF; border-color: rgba(200,121,74,0.5); }
    .lib-skill-pill code { font-size: 0.64rem; opacity: 0.75; }
    @media (max-width: 640px) { .lib-grid { grid-template-columns: 1fr; } }
</style>
@endsection

@section('content')
<div class="page-stack">
    <div class="lib-stats">
        <div class="lib-stat"><div class="lib-stat-icon" style="background:rgba(200,121,74,0.16); color:var(--accent);"><i class="fas fa-film"></i></div><div><strong>{{ $stats['skills'] }} · {{ $stats['skill_models'] }}</strong><span>Skills cinematográficas · Modelos</span></div></div>
        <div class="lib-stat"><div class="lib-stat-icon"><i class="fas fa-layer-group"></i></div><div><strong>{{ $stats['builtin'] }}</strong><span>Modelos prontos</span></div></div>
        <div class="lib-stat"><div class="lib-stat-icon" style="background:rgba(231,178,106,0.15); color:#EBC29F;"><i class="fas fa-bookmark"></i></div><div><strong>{{ $stats['custom'] }}</strong><span>Personalizados salvos</span></div></div>
        <div class="lib-stat"><div class="lib-stat-icon" style="background:var(--success-soft); color:#B4D6B6;"><i class="fas fa-code-branch"></i></div><div><strong>{{ $stats['variables'] }}</strong><span>Variáveis novas mapeadas</span></div></div>
        <div class="lib-stat"><div class="lib-stat-icon" style="background:var(--info-soft); color:#B9D2DE;"><i class="fas fa-images"></i></div><div><strong>{{ $stats['sectors'] }}</strong><span>Setores no acervo</span></div></div>
    </div>

    <div class="lib-tabs" style="align-items:center; justify-content:space-between;">
        <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
            <button type="button" class="lib-tab active" data-filter="all" onclick="filterLibrary('all', this)">Todos ({{ $stats['skill_models'] + $stats['builtin'] + $stats['custom'] }})</button>
            <button type="button" class="lib-tab" data-filter="skills" onclick="filterLibrary('skills', this)"><i class="fas fa-film" style="margin-right:4px;"></i> Skills Cinematográficas ({{ $stats['skills'] }} skills · {{ $stats['skill_models'] }} modelos)</button>
            <button type="button" class="lib-tab" data-filter="ready" onclick="filterLibrary('ready', this)">Prontos ({{ $stats['builtin'] }})</button>
            <button type="button" class="lib-tab" data-filter="custom" onclick="filterLibrary('custom', this)">Personalizados ({{ $stats['custom'] }})</button>
        </div>
        @if(!empty($playbookSectors))
            <div style="display:flex; align-items:center; gap:0.45rem;">
                <label for="libSectorSelect" style="font-size:0.72rem; color:var(--text-secondary); font-weight:700;">Simular setor no Mockup:</label>
                <select id="libSectorSelect" class="form-control" style="width:auto; min-width:190px; padding:0.32rem 0.65rem; font-size:0.75rem;" onchange="applyLibrarySector(this.value)">
                    @foreach($playbookSectors as $sec)
                        <option value="{{ $sec['slug'] }}">{{ $sec['label'] }} ({{ $sec['sections_count'] }} seções)</option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>

    <div class="lib-skills-wrap" id="skillsLibrarySection">
        @foreach($skillFamilies as $family)
            <div class="lib-family-block" data-family="{{ $family['group'] }}">
                <div class="lib-family-head">
                    <div class="lib-family-title">
                        <i class="fas fa-clapperboard"></i>
                        <span>{{ $family['group'] }}</span>
                    </div>
                    <div class="lib-family-meta">
                        {{ $family['skills_count'] }} {{ $family['skills_count'] === 1 ? 'skill' : 'skills' }} · {{ $family['models_count'] }} {{ $family['models_count'] === 1 ? 'modelo' : 'modelos' }}
                    </div>
                </div>

                <div class="lib-skill-pills">
                    <button type="button" class="lib-skill-pill active" onclick="filterFamilySkill(this, 'all')">Todas da família</button>
                    @foreach($family['skills'] as $skill)
                        <button type="button" class="lib-skill-pill" onclick="filterFamilySkill(this, '{{ $skill['id'] }}')" title="{{ $skill['description'] ?? '' }}">
                            <span>{{ $skill['name'] }}</span>
                            <code>{{ $skill['id'] }}</code>
                            <span style="opacity:0.75;">({{ $skill['models_count'] }})</span>
                        </button>
                    @endforeach
                </div>

                <div class="lib-grid">
                    @foreach($family['skills'] as $skill)
                        @foreach($skill['models'] as $model)
                            <div class="lib-card" data-kind="skills" data-skill="{{ $skill['id'] }}" style="--card-accent: {{ $model['accent'] ?? '#C8794A' }};">
                                <div class="lib-top">
                                    <div class="lib-icon"><i class="fas {{ $model['icon'] ?? 'fa-film' }}"></i></div>
                                    <div class="lib-badges">
                                        <span class="badge badge-primary" style="font-size:0.58rem;">{{ $skill['name'] }}</span>
                                        <span class="badge badge-neutral" style="font-size:0.58rem;">{{ $skill['source'] ?? $skill['category'] ?? 'skill' }}</span>
                                    </div>
                                </div>
                                <div class="lib-name">{{ $model['name'] }}</div>
                                <div class="lib-cat">{{ $skill['id'] }} · {{ $model['badge'] ?? $model['category'] ?? 'Skill Model' }}</div>
                                <div class="lib-desc">{{ $model['description'] ?? ($skill['description'] ?? '') }}</div>
                                <div class="lib-actions">
                                    <a href="{{ route('admin.page-generator.mockup', ['template_name' => $model['slug'], 'sector' => 'advocacia']) }}" data-base-mockup="{{ route('admin.page-generator.mockup', $model['slug']) }}" target="_blank" class="btn btn-secondary btn-sm lib-mockup-link"><i class="fas fa-eye"></i> Mockup</a>
                                    <a href="{{ route('admin.ai-studio', ['skill' => $skill['id'], 'model' => $model['slug']]) }}" class="btn btn-secondary btn-sm" title="Abrir no AI Studio com esta skill e modelo"><i class="fas fa-robot"></i> AI Studio</a>
                                    <a href="{{ route('admin.page-generator', ['template' => $model['slug']]) }}" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;"><i class="fas fa-bolt"></i> Usar</a>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="lib-grid" id="libraryGrid">
        @foreach($builtIn as $slug => $tpl)
            <div class="lib-card" data-kind="ready" style="--card-accent: {{ $tpl['accent'] ?? '#C8794A' }};">
                <div class="lib-top">
                    <div class="lib-icon"><i class="fas {{ $tpl['icon'] ?? 'fa-layer-group' }}"></i></div>
                    <div class="lib-badges">
                        <span class="badge badge-neutral" style="font-size:0.58rem;">Pronto</span>
                        <span class="badge badge-primary" style="font-size:0.58rem;">{{ $tpl['badge'] ?? 'Modelo' }}</span>
                    </div>
                </div>
                <div class="lib-name">{{ $tpl['name'] }}</div>
                <div class="lib-cat">{{ $tpl['category'] ?? 'Modelo' }}</div>
                <div class="lib-desc">{{ $tpl['description'] ?? '' }}</div>
                <div class="lib-actions">
                    <a href="{{ route('admin.page-generator.mockup', $slug) }}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Mockup</a>
                    <a href="{{ route('admin.page-generator', ['template' => $slug]) }}" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;"><i class="fas fa-bolt"></i> Usar no Estúdio</a>
                </div>
            </div>
        @endforeach

        @forelse($customTemplates as $custom)
            @php $vars = $customVariablesByTemplate[$custom->slug] ?? []; @endphp
            <div class="lib-card" data-kind="custom" data-name="{{ $custom->name }}" style="--card-accent: {{ $custom->accent ?? '#D98E5F' }};">
                <div class="lib-top">
                    <div class="lib-icon"><i class="fas {{ $custom->icon ?: 'fa-bookmark' }}"></i></div>
                    <div class="lib-badges">
                        <span class="badge badge-success" style="font-size:0.58rem;">Personalizado</span>
                        @if(count($vars) > 0)
                            <span class="badge badge-info" style="font-size:0.58rem;">{{ count($vars) }} variáveis</span>
                        @endif
                    </div>
                </div>
                <div class="lib-name">{{ $custom->name }}</div>
                <div class="lib-cat">{{ $custom->category }} · base {{ $custom->base_template }}</div>
                <div class="lib-desc">{{ $custom->description }}</div>
                <div class="lib-meta"><i class="fas fa-clock"></i> {{ $custom->created_at?->format('d/m/Y H:i') }} · {{ $custom->badge }}</div>

                @if(count($vars) > 0)
                    <div class="lib-vars" title="{{ implode(', ', array_keys($vars)) }}">
                        @foreach(array_slice($vars, 0, 8) as $var)
                            <span class="lib-var">{{ $var['label'] }}</span>
                        @endforeach
                        @if(count($vars) > 8)
                            <span class="lib-var">+{{ count($vars) - 8 }}</span>
                        @endif
                    </div>
                @endif

                <div class="lib-actions">
                    <a href="{{ route('admin.page-generator.mockup', $custom->slug) }}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.page-generator', ['template' => $custom->slug]) }}" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;"><i class="fas fa-bolt"></i> Usar</a>
                    @if(auth()->user()->isAdmin())
                        <button type="button" class="btn btn-secondary btn-sm" title="Duplicar para adaptar sem novo prompt"
                            onclick="openDuplicateModal({{ $custom->id }}, this.closest('.lib-card').dataset.name)">
                            <i class="fas fa-copy"></i>
                        </button>
                        <form method="POST" action="{{ route('admin.page-generator.templates.destroy', $custom) }}" style="margin:0;" onsubmit="return confirm('Excluir este modelo personalizado?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Excluir"><i class="fas fa-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="lib-empty">
                <i class="fas fa-bookmark" style="font-size:1.8rem; opacity:0.35; display:block; margin-bottom:0.6rem;"></i>
                Nenhum modelo personalizado ainda. Edite uma página com o AI Studio, aprove e clique em <strong>Salvar como novo template</strong>.
                <div style="margin-top:0.8rem;"><a href="{{ route('admin.ai-studio') }}" class="btn btn-primary btn-sm"><i class="fas fa-robot"></i> Abrir AI Studio</a></div>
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
    let duplicateId = null;

    function filterLibrary(kind, btn) {
        document.querySelectorAll('.lib-tab').forEach(tab => tab.classList.toggle('active', tab === btn));
        const skillsSection = document.getElementById('skillsLibrarySection');
        const mainGrid = document.getElementById('libraryGrid');

        if (skillsSection) {
            skillsSection.style.display = (kind === 'all' || kind === 'skills') ? '' : 'none';
        }
        if (mainGrid) {
            mainGrid.style.display = (kind === 'skills') ? 'none' : '';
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
        document.querySelectorAll('.lib-mockup-link').forEach(link => {
            const base = link.dataset.baseMockup;
            if (!base) return;
            link.href = base + '?sector=' + encodeURIComponent(sectorSlug);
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
</script>
@endsection
