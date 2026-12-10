@extends('layouts.admin')

@section('title', 'MaxLead AI Studio')
@section('header_title', 'MaxLead AI Studio')
@section('header_subtitle', 'Altere qualquer detalhe da página ou da aplicação com um único prompt. Você revisa antes de aplicar.')

@section('header_actions')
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
<style>
    .ai-shell {
        display: grid;
        grid-template-columns: 330px minmax(0, 1fr);
        gap: 1.25rem;
        align-items: start;
    }
    .ai-sidebar, .ai-main {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .ai-sidebar { position: sticky; top: 1rem; }
    .ai-side-section { padding: 0.9rem 1rem; border-bottom: 1px solid var(--border-color); }
    .ai-side-section:last-child { border-bottom: none; }
    .ai-label {
        font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em;
        color: var(--text-muted); margin-bottom: 0.5rem; display: block;
    }
    .ai-mode-switch { display: grid; grid-template-columns: 1fr 1fr; gap: 0.4rem; }
    .ai-mode-btn {
        border: 1px solid var(--border-color); background: rgba(255,255,255,0.02); color: var(--text-secondary);
        border-radius: 9px; padding: 0.55rem 0.5rem; font-size: 0.76rem; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 0.35rem; transition: var(--transition);
    }
    .ai-mode-btn.active { background: var(--primary-soft); border-color: rgba(200,121,74,0.5); color: #FFF; }
    .ai-mode-btn i { font-size: 0.8rem; }

    .ai-thread {
        height: min(60vh, 620px);
        overflow-y: auto;
        padding: 1.15rem 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
        scroll-behavior: smooth;
    }
    .ai-empty {
        margin: auto; text-align: center; max-width: 460px; padding: 1rem;
    }
    .ai-empty-icon {
        width: 58px; height: 58px; border-radius: 16px; margin: 0 auto 0.9rem;
        display: flex; align-items: center; justify-content: center; font-size: 1.35rem;
        background: linear-gradient(135deg, rgba(200,121,74,0.35), rgba(231,178,106,0.18));
        border: 1px solid rgba(200,121,74,0.35); color: #F6E9DB;
    }
    .ai-bubble { display: flex; gap: 0.65rem; align-items: flex-start; }
    .ai-bubble.user { flex-direction: row-reverse; }
    .ai-avatar {
        width: 30px; height: 30px; border-radius: 9px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 0.72rem;
        background: rgba(198,184,168,0.14); color: var(--text-secondary); border: 1px solid var(--border-color);
    }
    .ai-bubble.user .ai-avatar { background: var(--primary-soft); color: #F0D6BF; border-color: rgba(200,121,74,0.3); }
    .ai-text {
        max-width: 86%; padding: 0.7rem 0.9rem; border-radius: 12px; font-size: 0.86rem; line-height: 1.55;
        background: rgba(255,255,255,0.035); border: 1px solid var(--border-color); color: var(--text-primary);
        white-space: normal; word-break: break-word;
    }
    .ai-bubble.user .ai-text { background: rgba(200,121,74,0.12); border-color: rgba(200,121,74,0.24); }
    .ai-text pre { background: rgba(0,0,0,0.35); border-radius: 8px; padding: 0.6rem; overflow-x: auto; font-size: 0.74rem; margin: 0.4rem 0; }
    .ai-text code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }

    .ai-proposal {
        border: 1px solid rgba(200,121,74,0.35); border-radius: 12px; overflow: hidden; background: rgba(200,121,74,0.05);
    }
    .ai-proposal-head {
        display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; flex-wrap: wrap;
        padding: 0.6rem 0.8rem; background: rgba(200,121,74,0.1); border-bottom: 1px solid rgba(200,121,74,0.2);
        font-size: 0.78rem;
    }
    .ai-proposal-diff {
        max-height: 260px; overflow: auto; margin: 0; padding: 0.7rem 0.85rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.72rem; line-height: 1.5;
        background: #0A0705; color: #D6C9BA; white-space: pre-wrap; word-break: break-word;
    }
    .ai-proposal-diff .d-add { color: #9BC79E; }
    .ai-proposal-diff .d-del { color: #E2988C; }
    .ai-proposal-diff .d-head { color: #B9D2DE; font-weight: 700; }
    .ai-proposal-actions { display: flex; gap: 0.4rem; flex-wrap: wrap; padding: 0.6rem 0.8rem; border-top: 1px solid rgba(200,121,74,0.18); }

    .ai-composer { border-top: 1px solid var(--border-color); padding: 0.85rem 1rem 1rem; background: var(--bg-surface); }
    .ai-composer textarea {
        width: 100%; resize: vertical; min-height: 74px; max-height: 220px;
        background: var(--bg-input, rgba(0,0,0,0.2)); color: var(--text-primary);
        border: 1px solid var(--border-color); border-radius: 10px; padding: 0.7rem 0.85rem;
        font-size: 0.86rem; line-height: 1.5; outline: none;
    }
    .ai-composer textarea:focus { border-color: rgba(200,121,74,0.55); box-shadow: 0 0 0 3px rgba(200,121,74,0.12); }
    .ai-composer-bar { display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; margin-top: 0.55rem; flex-wrap: wrap; }
    .ai-chips { display: flex; gap: 0.35rem; flex-wrap: wrap; }
    .ai-chip {
        border: 1px dashed var(--border-color); background: transparent; color: var(--text-secondary);
        border-radius: 999px; padding: 0.25rem 0.6rem; font-size: 0.7rem; cursor: pointer;
    }
    .ai-chip:hover { color: #FFF; border-color: rgba(200,121,74,0.5); }
    .ai-conv-list { max-height: 230px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.3rem; }
    .ai-conv {
        display: flex; align-items: center; gap: 0.45rem; justify-content: space-between;
        padding: 0.42rem 0.55rem; border-radius: 8px; font-size: 0.76rem; color: var(--text-secondary);
        border: 1px solid transparent; cursor: pointer;
    }
    .ai-conv:hover, .ai-conv.active { background: rgba(200,121,74,0.1); border-color: rgba(200,121,74,0.28); color: #FFF; }
    .ai-conv-title { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ai-files { max-height: 210px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 9px; padding: 0.4rem; }
    .ai-file {
        display: flex; align-items: center; gap: 0.45rem; padding: 0.28rem 0.35rem; border-radius: 6px;
        font-size: 0.72rem; color: var(--text-secondary); font-family: ui-monospace, menlo, monospace;
        cursor: pointer;
    }
    .ai-file:hover { background: rgba(255,255,255,0.04); color: #FFF; }
    .ai-file input { accent-color: var(--primary); }
    .ai-file span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ai-sectors { display: flex; flex-wrap: wrap; gap: 0.3rem; max-height: 130px; overflow-y: auto; }
    .ai-sector {
        font-size: 0.67rem; padding: 0.18rem 0.45rem; border-radius: 999px; border: 1px solid var(--border-color);
        color: var(--text-secondary); background: rgba(255,255,255,0.02);
    }
    .ai-sector.has-img { border-color: rgba(134,176,138,0.4); color: #B4D6B6; background: rgba(134,176,138,0.07); }
    .ai-busy { display: none; align-items: center; gap: 0.5rem; font-size: 0.76rem; color: var(--accent); }
    .ai-busy.on { display: inline-flex; }
    .ai-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--accent); animation: aiPulse 1s infinite alternate; }
    @keyframes aiPulse { from { opacity: 0.3; transform: scale(0.8); } to { opacity: 1; transform: scale(1.15); } }

    .ai-skills { display: flex; flex-direction: column; gap: 0.55rem; max-height: 300px; overflow-y: auto; padding-right: 2px; }
    .ai-skill-group { display: flex; flex-direction: column; gap: 0.28rem; }
    .ai-skill-group-label { font-size: 0.58rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-secondary); opacity: 0.75; }
    .ai-skill-row { display: flex; flex-wrap: wrap; gap: 0.3rem; }
    .ai-skill {
        display: inline-flex; align-items: center; gap: 0.35rem; cursor: pointer;
        font-size: 0.68rem; padding: 0.28rem 0.5rem; border-radius: 999px;
        border: 1px solid var(--border-color); color: var(--text-secondary); background: rgba(255,255,255,0.02);
        transition: var(--transition);
    }
    .ai-skill:hover { color: #FFF; border-color: rgba(200,121,74,0.45); }
    .ai-skill.active { background: rgba(200,121,74,0.16); border-color: rgba(200,121,74,0.55); color: #F6E9DB; }
    .ai-skill i { font-size: 0.68rem; }
    .ai-gaps { display: flex; flex-direction: column; gap: 0.25rem; max-height: 220px; overflow-y: auto; }
    .ai-gap {
        display: flex; align-items: center; justify-content: space-between; gap: 0.4rem;
        font-size: 0.71rem; padding: 0.28rem 0.4rem; border-radius: 7px;
        border: 1px solid transparent; color: var(--text-secondary); cursor: pointer;
    }
    .ai-gap:hover { background: rgba(255,255,255,0.04); color: #FFF; }
    .ai-gap .prio { font-size: 0.56rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; padding: 1px 5px; border-radius: 4px; }
    .ai-gap .prio.critical { background: rgba(216,107,90,0.14); color: #F0B3A8; }
    .ai-gap .prio.recommended { background: rgba(224,162,62,0.12); color: #F2CE8E; }
    .ai-gap .prio.optional { background: rgba(198,184,168,0.12); color: #D6C9BA; }

    .ai-media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 0.55rem; padding: 0.7rem 0.8rem; }
    .ai-media-card { border: 1px solid var(--border-color); border-radius: 10px; overflow: hidden; background: #0A0705; }
    .ai-media-card img, .ai-media-card video { width: 100%; height: 104px; object-fit: cover; display: block; background: #140F0B; }
    .ai-media-body { padding: 0.42rem 0.5rem; font-size: 0.68rem; color: var(--text-secondary); }
    .ai-media-body strong { display: block; color: var(--text-primary); font-size: 0.7rem; }
    .ai-media-actions { display: flex; gap: 0.25rem; padding: 0 0.5rem 0.5rem; flex-wrap: wrap; }
    .ai-gap-form { display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; }
    .ai-gap-form .full { grid-column: 1 / -1; }
    @media (max-width: 640px) { .ai-gap-form { grid-template-columns: 1fr; } }

    .ai-setting-block { border: 1px solid var(--border-color); border-radius: 10px; padding: 0.7rem 0.8rem; margin-bottom: 0.7rem; background: rgba(255,255,255,0.015); }
    .ai-setting-title { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); margin-bottom: 0.55rem; display: flex; align-items: center; gap: 0.4rem; }
    .ai-model-row { display: flex; flex-wrap: wrap; gap: 0.3rem; margin-top: 0.35rem; }
    .ai-model-pill {
        font-size: 0.64rem; border: 1px solid var(--border-color); background: transparent; color: var(--text-secondary);
        border-radius: 999px; padding: 0.18rem 0.45rem; cursor: pointer; display: inline-flex; align-items: center; gap: 0.3rem;
    }
    .ai-model-pill:hover { color: #FFF; border-color: rgba(200,121,74,0.5); }
    .ai-model-pill a { color: var(--accent); }
    .ai-key-row { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding: 0.3rem 0.4rem; border-radius: 7px; font-size: 0.7rem; color: var(--text-secondary); }
    .ai-key-row:hover { background: rgba(255,255,255,0.03); }
    .ai-key-row .ok { color: #B4D6B6; }
    .ai-key-row .off { color: var(--text-muted); }
    .ai-model-card { border: 1px solid var(--border-color); border-radius: 9px; padding: 0.5rem 0.6rem; background: rgba(255,255,255,0.02); font-size: 0.7rem; color: var(--text-secondary); line-height: 1.45; }
    .ai-model-card strong { color: var(--text-primary); display: block; font-size: 0.76rem; }
    .ai-model-card .badge { font-size: 0.58rem; margin-left: 0.3rem; }
    .ai-cine-prompt { margin-top: 0.55rem; border: 1px dashed rgba(224,162,62,0.5); background: rgba(224,162,62,0.06); border-radius: 9px; padding: 0.55rem 0.65rem; }
    .ai-cine-prompt-text { font-size: 0.72rem; line-height: 1.45; color: #F2CE8E; background: rgba(0,0,0,0.25); border-radius: 6px; padding: 0.45rem 0.55rem; }
    .ai-model-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 0.6rem; max-height: 68vh; overflow-y: auto; padding-right: 0.2rem; }
    .ai-model-option {
        display: flex; align-items: flex-start; gap: 0.6rem; text-align: left; width: 100%;
        border: 1px solid var(--border-color); border-radius: 11px; padding: 0.7rem 0.75rem;
        background: rgba(255,255,255,0.02); color: var(--text-secondary); cursor: pointer; transition: var(--transition);
    }
    .ai-model-option:hover { border-color: rgba(200,121,74,0.45); background: rgba(200,121,74,0.06); }
    .ai-model-option.is-new { border-color: rgba(224,162,62,0.55); background: rgba(224,162,62,0.06); }
    .ai-model-option.active { border-color: var(--primary); box-shadow: 0 0 0 2px rgba(200,121,74,0.18); }
    .ai-model-option-icon { width: 34px; height: 34px; flex-shrink: 0; border-radius: 9px; display: flex; align-items: center; justify-content: center; background: rgba(200,121,74,0.14); color: #EEC3A4; }
    .ai-model-option.is-new .ai-model-option-icon { background: rgba(224,162,62,0.16); color: #F2CE8E; }
    .ai-model-option-body { min-width: 0; flex: 1; }
    .ai-model-option-body strong { color: var(--text-primary); font-size: 0.8rem; }
    .ai-model-option-cat { font-size: 0.62rem; color: var(--text-muted); margin-top: 1px; }
    .ai-model-option-body p { font-size: 0.68rem; line-height: 1.45; margin: 0.3rem 0 0; color: var(--text-secondary); }
    .ai-model-option-check { opacity: 0; color: var(--primary); }
    .ai-model-option.active .ai-model-option-check { opacity: 1; }

    @media (max-width: 1024px) {
        .ai-shell { grid-template-columns: 1fr; }
        .ai-sidebar { position: static; }
        .ai-thread { height: 55vh; }
    }
</style>
@endsection

@section('content')
<div class="ai-shell">
    <aside class="ai-sidebar">
        <div class="ai-side-section">
            <span class="ai-label">O que você quer editar?</span>
            <div class="ai-mode-switch">
                <button type="button" class="ai-mode-btn active" id="modePage" onclick="setMode('page')">
                    <i class="fas fa-file-lines"></i> Conteúdo
                </button>
                <button type="button" class="ai-mode-btn" id="modeApp" onclick="setMode('app')" {{ $isAdmin ? '' : 'disabled title="Somente administradores"' }}>
                    <i class="fas fa-code"></i> Código
                </button>
            </div>
            <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.45rem; line-height:1.45;">
                Conteúdo: textos, cores, imagens e serviços da página. Código: templates, serviços e views do app.
            </div>
        </div>

        <div class="ai-side-section" id="modelSection">
            <span class="ai-label">Modelo do site</span>
            <select id="modelSelect" class="form-select" style="font-size:0.8rem;" onchange="setModel(this.value)">
                @foreach($templates as $key => $tpl)
                    <option value="{{ $key }}"
                        data-name="{{ $tpl['name'] }}"
                        data-badge="{{ $tpl['badge'] ?? '' }}"
                        data-description="{{ $tpl['description'] ?? '' }}"
                        data-cinematic="{{ $key === 'template-cinematic' ? '1' : '0' }}">
                        {{ $tpl['name'] }}{{ !empty($tpl['badge']) ? ' · '.$tpl['badge'] : '' }}
                    </option>
                @endforeach
            </select>
            <div class="ai-model-card" id="modelInfo" style="margin-top:0.45rem;"></div>
            <div style="display:flex; gap:0.35rem; margin-top:0.4rem;">
                <button type="button" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;" onclick="setModel('template-cinematic')">
                    <i class="fas fa-film"></i> Premium
                </button>
                <button type="button" class="btn btn-secondary btn-sm" style="flex:1; justify-content:center;" onclick="openModelModal()">
                    <i class="fas fa-layer-group"></i> Modelos
                </button>
            </div>
            @if($isAdmin)
                <button type="button" class="btn btn-secondary btn-sm" id="applyModelBtn" style="width:100%; justify-content:center; margin-top:0.4rem;" onclick="applyModel()">
                    <i class="fas fa-wand-magic-sparkles"></i> Aplicar modelo nesta página
                </button>
            @endif

            <div id="cinePromptBox" class="ai-cine-prompt" style="display:none;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.4rem; margin-bottom:0.35rem;">
                    <strong style="font-size:0.7rem; color:#F2CE8E;"><i class="fas fa-film"></i> Prompt do kit cinematográfico</strong>
                    <button type="button" class="btn btn-secondary btn-sm" style="padding:0.18rem 0.45rem; font-size:0.62rem;" onclick="copyCinePrompt()">
                        <i class="fas fa-copy"></i> Copiar
                    </button>
                </div>
                <div id="cinePromptText" class="ai-cine-prompt-text"></div>
                <button type="button" class="btn btn-primary btn-sm" style="width:100%; justify-content:center; margin-top:0.4rem;" onclick="useCinePrompt()">
                    <i class="fas fa-paper-plane"></i> Usar no chat
                </button>
                <div style="font-size:0.62rem; color:var(--text-muted); margin-top:0.35rem; line-height:1.4;">
                    O modelo escolhido e o perfil econômico já vão no contexto. Não precisa adicionar mais nada ao prompt.
                </div>
            </div>
        </div>

        <div class="ai-side-section" id="videoSection">
            <span class="ai-label">Vídeo da abertura</span>
            <select id="videoModelSelect" class="form-select" style="font-size:0.8rem;" onchange="setVideoModel(this.value)">
                @foreach($videoOptions as $option)
                    <option value="{{ $option['key'] }}" {{ $option['key'] === $defaultVideoKey ? 'selected' : '' }}>
                        {{ $option['label'] }} · R$ {{ number_format((float) $option['estimated_cost_brl'], 2, ',', '.') }}
                    </option>
                @endforeach
            </select>
            <div class="ai-model-card" id="videoModelInfo" style="margin-top:0.45rem;"></div>
            <button type="button" class="btn btn-secondary btn-sm" style="width:100%; justify-content:center; margin-top:0.4rem;" onclick="openVideoModal()">
                <i class="fas fa-video"></i> Ver modelos e custos
            </button>
            <div style="font-size:0.62rem; color:var(--text-muted); margin-top:0.35rem; line-height:1.4;">
                Vale para o próximo kit gerado. Imagens continuam no FLUX Klein; o custo mostrado é de 1 vídeo curto.
            </div>
        </div>

        <div class="ai-side-section" id="pageSelectorSection">
            <span class="ai-label">Página alvo</span>
            <select id="pageSelect" class="form-select" style="font-size:0.8rem;" onchange="setPage(this.value)">
                <option value="">Selecione uma página...</option>
                @foreach($pages as $p)
                    <option value="{{ $p->id }}">{{ $p->lead->name ?? 'Lead #' . $p->lead_id }} · {{ $templates[$p->template_name]['name'] ?? $p->template_name }}</option>
                @endforeach
            </select>
            <a id="pagePreviewLink" href="#" target="_blank" class="btn btn-ghost btn-sm" style="display:none; width:100%; margin-top:0.5rem; justify-content:center;">
                <i class="fas fa-up-right-from-square"></i> Abrir preview
            </a>
            <a id="oldSiteLink" href="#" target="_blank" rel="noopener" class="btn btn-ghost btn-sm" style="display:none; width:100%; margin-top:0.35rem; justify-content:center;" title="Abrir o site anterior do cliente">
                <i class="fas fa-clock-rotate-left"></i> Ver site antigo
            </a>
            @if($isAdmin)
                <button type="button" id="editTemplateBtn" class="btn btn-secondary btn-sm" style="display:none; width:100%; margin-top:0.35rem; justify-content:center;" onclick="editTemplateFile()">
                    <i class="fas fa-code"></i> Editar template com IA
                </button>
                <button type="button" id="saveTemplateBtn" class="btn btn-secondary btn-sm" style="display:none; width:100%; margin-top:0.35rem; justify-content:center;" onclick="saveCurrentPageAsTemplate()">
                    <i class="fas fa-bookmark"></i> Salvar como novo template
                </button>
            @endif
        </div>

        <div class="ai-side-section" id="filesSection" style="display:none;">
            <span class="ai-label">Arquivos de contexto</span>
            <input type="text" id="fileFilter" class="form-control" placeholder="Filtrar arquivos..." style="font-size:0.76rem; padding:0.42rem 0.6rem; margin-bottom:0.4rem;" oninput="renderFiles()">
            <div class="ai-files" id="fileList"></div>
            <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.4rem;" id="fileCount"></div>
        </div>

        <div class="ai-side-section">
            <span class="ai-label">Imagens por setor</span>
            <div class="ai-sectors">
                @foreach($sectorCatalog as $s)
                    <span class="ai-sector {{ $s['image_count'] > 0 ? 'has-img' : '' }}" title="{{ $s['slug'] }} · {{ $s['image_count'] }}/4 imagens">
                        {{ $s['label'] }} · {{ $s['image_count'] }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="ai-side-section" id="skillsSection">
            <span class="ai-label">Skills de criação</span>
            <div class="ai-skills" id="skillList"></div>
            <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.4rem;" id="skillCount"></div>
        </div>

        <div class="ai-side-section" id="gapsSection">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
                <span class="ai-label" style="margin:0;">Dados faltantes</span>
                <span class="badge badge-neutral" id="gapScore" style="font-size:0.62rem;">—</span>
            </div>
            <div class="ai-gaps" id="gapList">
                <div style="font-size:0.72rem; color:var(--text-muted);">Selecione uma página para ver o que o sniffer não extraiu.</div>
            </div>
            <div style="display:flex; gap:0.35rem; margin-top:0.5rem;">
                <button type="button" class="btn btn-secondary btn-sm" style="flex:1; justify-content:center;" onclick="openGapModal()" id="gapFillBtn" disabled>
                    <i class="fas fa-pen-to-square"></i> Preencher
                </button>
                <button type="button" class="btn btn-secondary btn-sm" style="flex:1; justify-content:center;" onclick="askAboutGaps()" id="gapAskBtn" disabled>
                    <i class="fas fa-comments"></i> Perguntar
                </button>
            </div>
        </div>

        <div class="ai-side-section" id="kitSection">
            <span class="ai-label">Kit de mídia do setor</span>
            <div id="kitInfo" style="font-size:0.72rem; color:var(--text-muted);">Selecione uma página.</div>
            <div style="font-size:0.64rem; color:var(--text-muted); margin-top:0.3rem; line-height:1.4;">
                Fotos reais do time/ambiente do cliente são preservadas; o hero pode ser trocado pelo kit.
            </div>
            <div style="display:flex; gap:0.35rem; margin-top:0.5rem;">
                <button type="button" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;" onclick="applyKitPage()" id="kitApplyBtn" disabled>
                    <i class="fas fa-box-open"></i> Reutilizar (R$ 0)
                </button>
                <button type="button" class="btn btn-secondary btn-sm" style="flex:1; justify-content:center;" onclick="saveKitPage()" id="kitSaveBtn" disabled>
                    <i class="fas fa-bookmark"></i> Salvar kit
                </button>
            </div>
        </div>

        <div class="ai-side-section">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
                <span class="ai-label" style="margin:0;">Conversas</span>
                <button type="button" class="btn btn-ghost btn-sm" onclick="newConversation()" style="padding:0.2rem 0.4rem; font-size:0.68rem;">
                    <i class="fas fa-plus"></i> Nova
                </button>
            </div>
            <div class="ai-conv-list" id="conversationList" style="margin-top:0.45rem;">
                @forelse($conversations as $conv)
                    <div class="ai-conv" data-conv="{{ $conv->id }}" onclick="loadConversation({{ $conv->id }})">
                        <span class="ai-conv-title">
                            <i class="fas {{ $conv->mode === 'app' ? 'fa-code' : 'fa-file-lines' }}" style="opacity:0.6; margin-right:4px;"></i>
                            {{ $conv->title ?: 'Conversa #' . $conv->id }}
                        </span>
                        <i class="fas fa-chevron-right" style="font-size:0.6rem; opacity:0.4;"></i>
                    </div>
                @empty
                    <div style="font-size:0.74rem; color:var(--text-muted);">Nenhuma conversa ainda.</div>
                @endforelse
            </div>
        </div>
    </aside>

    <section class="ai-main">
        <div class="ai-thread" id="aiThread">
            <div class="ai-empty" id="aiEmpty">
                <div class="ai-empty-icon"><i class="fas fa-wand-magic-sparkles"></i></div>
                <h3 style="margin-bottom:0.4rem; font-size:1.05rem;">Digite o que precisa ajustar</h3>
                <p style="color:var(--text-secondary); font-size:0.82rem; line-height:1.55;">
                    Descreva a alteração em português. No modo <strong>Conteúdo</strong>, eu reescrevo textos, trocos imagens, cores e serviços da página selecionada. No modo <strong>Código</strong>, eu edito os arquivos do projeto e mostro o diff para você aprovar.
                </p>
                <div class="ai-chips" style="justify-content:center; margin-top:0.9rem;">
                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Aplique o playbook do setor nesta página (copy, processo, FAQ e registro real)</button>
                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Deixe o hero mais persuasivo e específico para o setor</button>
                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Troque as imagens pelas do setor e ajuste os textos</button>
                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Revise ortografia, acentuação e clareza de toda a página</button>
                </div>
            </div>
        </div>

        <div id="aiProposals" style="padding: 0 1.15rem; display:flex; flex-direction:column; gap:0.75rem;"></div>

        <div class="ai-composer">
            <textarea id="aiPrompt" placeholder="Ex.: Aplique o playbook do setor nesta página: hero, serviços, processo, FAQ, paleta e registro real, sem inventar provas." onkeydown="composerKeydown(event)"></textarea>
            <div class="ai-composer-bar">
                <div style="display:flex; align-items:center; gap:0.6rem;">
                    <span class="ai-busy" id="aiBusy"><span class="ai-dot"></span> Trabalhando...</span>
                    <span style="font-size:0.68rem; color:var(--text-muted);" id="aiModeHint">Modo conteúdo · a alteração é aplicada e pode ser desfeita.</span>
                </div>
                <div style="display:flex; gap:0.4rem;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="newConversation()" title="Limpar conversa"><i class="fas fa-eraser"></i></button>
                    <button type="button" class="btn btn-primary btn-sm" id="aiSendBtn" onclick="sendPrompt()">
                        <i class="fas fa-paper-plane"></i> Enviar
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>

@if($isAdmin)
<div id="aiSettingsModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 720px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-gear" style="color:var(--accent);"></i> Configurar IA</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('aiSettingsModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
                <form id="aiSettingsForm" onsubmit="saveAiSettings(event)">
            <div class="ai-setting-block" style="border-color: rgba(200,121,74,0.45); background: rgba(200,121,74,0.05);">
                <div class="ai-setting-title"><i class="fas fa-comment-dots"></i> DeepSeek — chat</div>
                <div class="form-group" style="margin-bottom:0.5rem;">
                    <label class="form-label">Chave da API DeepSeek</label>
                    <input type="password" id="aiDeepseekKey" name="deepseek_api_key" class="form-control" autocomplete="off" placeholder="sk-...">
                    <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.3rem;" id="aiDeepseekHint">
                        @if(!empty($settings['keys']['deepseek']['has_key']))
                            Chave salva: {{ $settings['keys']['deepseek']['preview'] }}. Deixe em branco para manter.
                        @else
                            Nenhuma chave DeepSeek salva ainda.
                        @endif
                    </div>
                    <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.3rem;">
                        O chat usa sempre <code>https://api.deepseek.com/v1</code> · modelo <code>deepseek-chat</code>.
                    </div>
                    <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.2rem;">
                        <a href="https://platform.deepseek.com/api_keys" target="_blank" style="color:var(--accent);">Criar chave</a>
                        · env <code>AI_KEY_DEEPSEEK</code> ou <code>DEEPSEEK_API_KEY</code>
                    </div>
                </div>
            </div>

            <div class="ai-setting-block" style="border-color: rgba(231,178,106,0.35); background: rgba(231,178,106,0.04);">
                <div class="ai-setting-title"><i class="fas fa-photo-film"></i> OpenRouter — imagens e vídeos</div>
                <div class="form-group" style="margin-bottom:0.5rem;">
                    <label class="form-label">Chave da API OpenRouter</label>
                    <input type="password" id="aiOpenrouterKey" name="openrouter_api_key" class="form-control" autocomplete="off" placeholder="sk-or-v1-...">
                    <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.3rem;" id="aiOpenrouterHint">
                        @if(!empty($settings['media']['has_key']))
                            Chave salva: {{ $settings['media']['key_preview'] }}. Deixe em branco para manter.
                        @else
                            Nenhuma chave OpenRouter salva ainda.
                        @endif
                    </div>
                    <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.3rem;">
                        Usada internamente pelo sistema para gerar imagens e vídeos. URL e modelos são os padrões da documentação.
                    </div>
                    <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.2rem;">
                        <a href="https://openrouter.ai/keys" target="_blank" style="color:var(--accent);">Criar chave</a>
                        · env <code>AI_MEDIA_API_KEY</code> ou <code>OPENROUTER_API_KEY</code>
                    </div>
                    <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.25rem;">
                        Perfil padrão: <strong>{{ $mediaStatus['default_profile'] ?? 'economy' }}</strong>
                        · teto R$ {{ number_format($mediaStatus['budget_brl'] ?? 0.30, 2, ',', '.') }}
                        · ffmpeg: <span style="color:{{ !empty($mediaStatus['ffmpeg']) ? '#B4D6B6' : '#F0B3A8' }}">{{ !empty($mediaStatus['ffmpeg']) ? 'ok' : 'ausente' }}</span>
                    </div>
                </div>
            </div>

            <div style="font-size:0.7rem; color:var(--text-muted); line-height:1.5; border:1px dashed var(--border-color); border-radius:8px; padding:0.55rem 0.65rem;">
                <i class="fas fa-circle-info" style="color:var(--accent);"></i>
                O chat continua no DeepSeek. O OpenRouter é usado apenas para mídia, não para conversar.
            </div>

            <div class="modal-actions" style="justify-content:space-between; margin-top:0.8rem;">
                <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="testAiConnection()"><i class="fas fa-plug"></i> Testar chat</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="testMediaConnection()"><i class="fas fa-plug"></i> Testar mídia</button>
                </div>
                <div style="display:flex; gap:0.4rem;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('aiSettingsModal').classList.remove('open')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
                </div>
            </div>
            <div id="aiTestResult" style="font-size:0.76rem; margin-top:0.6rem;"></div>
            <div id="aiMediaTestResult" style="font-size:0.76rem; margin-top:0.3rem;"></div>
        </form>
    </div>
</div>
@endif

<div id="aiGapModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 720px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-clipboard-question" style="color:var(--accent);"></i> Completar dados do lead</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('aiGapModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <form id="aiGapForm" onsubmit="submitGaps(event)">
            <p style="font-size:0.76rem; color:var(--text-secondary); margin-bottom:0.75rem;">
                Preencha o que o sniffer não conseguiu extrair. Os campos vazios são ignorados; você pode completar aos poucos.
            </p>
            <div class="ai-gap-form" id="gapFormFields"></div>
            <div class="modal-actions" style="justify-content:flex-end; margin-top:1rem;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('aiGapModal').classList.remove('open')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar dados</button>
            </div>
        </form>
    </div>
</div>

<div id="modelModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 980px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-layer-group" style="color:var(--accent);"></i> Escolher modelo do site</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('modelModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        @php
            $modelOptions = $templates;
            if (isset($modelOptions['template-cinematic'])) {
                $modelOptions = ['template-cinematic' => $modelOptions['template-cinematic']] + $modelOptions;
            }
        @endphp
        <div class="ai-model-grid">
            @foreach($modelOptions as $key => $tpl)
                <button type="button" class="ai-model-option {{ $key === 'template-cinematic' ? 'is-new' : '' }}" data-model-key="{{ $key }}" onclick="chooseModel('{{ $key }}')">
                    <div class="ai-model-option-icon"><i class="fas {{ $tpl['icon'] ?? 'fa-layer-group' }}"></i></div>
                    <div class="ai-model-option-body">
                        <div style="display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap;">
                            <strong>{{ $tpl['name'] }}</strong>
                            @if($key === 'template-cinematic')
                                <span class="badge badge-warning" style="font-size:0.56rem;">Novo · Frames</span>
                            @endif
                        </div>
                        <div class="ai-model-option-cat">{{ $tpl['category'] ?? 'Modelo' }}@if(!empty($tpl['badge'])) · {{ $tpl['badge'] }}@endif</div>
                        <p>{{ $tpl['description'] ?? '' }}</p>
                    </div>
                    <span class="ai-model-option-check"><i class="fas fa-check"></i></span>
                </button>
            @endforeach
        </div>
    </div>
</div>

<div id="videoModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 900px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-video" style="color:var(--accent);"></i> Modelo de vídeo da abertura</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('videoModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <p style="font-size:0.74rem; color:var(--text-secondary); margin:0 0 0.7rem; line-height:1.5;">
            O modelo escolhido vale para o próximo kit gerado e pode ser trocado antes de gerar mídia.
            Imagens seguem no FLUX Klein; o custo abaixo é de <strong>1 vídeo curto</strong> (4s, sem áudio) e varia com o câmbio.
        </p>
        <div class="ai-model-grid">
            @foreach($videoOptions as $option)
                <button type="button" class="ai-model-option {{ $option['key'] === 'veo-3.1-lite' ? 'is-new' : '' }}" data-video-key="{{ $option['key'] }}" onclick="chooseVideoModel('{{ $option['key'] }}')">
                    <div class="ai-model-option-icon"><i class="fas {{ $option['mode'] === 'local' ? 'fa-microchip' : 'fa-film' }}"></i></div>
                    <div class="ai-model-option-body">
                        <div style="display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap;">
                            <strong>{{ $option['label'] }}</strong>
                            <span class="badge badge-primary" style="font-size:0.56rem;">{{ $option['short'] }}</span>
                            @if($option['mode'] === 'ai')
                                <span class="badge badge-secondary" style="font-size:0.56rem;">{{ $option['resolution'] }} · {{ $option['duration'] }}s · sem áudio</span>
                            @endif
                        </div>
                        <div class="ai-model-option-cat">
                            R$ {{ number_format((float) $option['estimated_cost_brl'], 2, ',', '.') }} por vídeo
                            @if($option['estimated_cost_usd'] > 0)
                                · ≈ US$ {{ number_format((float) $option['estimated_cost_usd'], 2, ',', '.') }}
                            @else
                                · sem API
                            @endif
                        </div>
                        <p>{{ $option['description'] }} {{ $option['note'] }}</p>
                    </div>
                    <span class="ai-model-option-check"><i class="fas fa-check"></i></span>
                </button>
            @endforeach
        </div>
        <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.65rem; line-height:1.5;">
            Total do kit = imagens (≈ R$ 0,05) + vídeo escolhido. Opções acima do teto de
            R$ {{ number_format((float) $mediaStatus['budget_brl'], 2, ',', '.') }} pedem confirmação antes de gerar.
        </div>
    </div>
</div>

@include('partials.save-template-modal')
@endsection

@section('scripts')
<script>
    const AI = {
        isAdmin: @json($isAdmin),
        mode: @json($presetMode ?? 'page'),
        presetFile: @json($presetFile),
        conversationId: {{ $selected?->id ?? 'null' }},
        pageId: {{ $selected?->generated_page_id ?? $presetPageId ?? 'null' }},
        files: @json($initialFiles),
        defaultFiles: @json($defaultFiles),
        pages: @json($pageOptions),
        skillsCatalog: @json($skills),
        skills: @json(data_get($selected, 'context.skills', [])),
        mediaStatus: @json($mediaStatus),
        model: @json($selected?->template_name ?? 'template-base'),
        videoOptions: @json($videoOptions),
        videoKey: @json(data_get($selected, 'context.video_key')),
        defaultVideoKey: @json($defaultVideoKey),
        gaps: null,
        kit: null,
        projectMap: @json($projectMap),
        settings: @json($settings),
        routes: {
            chat: @json(route('admin.ai-studio.chat')),
            conversation: @json(route('admin.ai-studio.conversation', 'CONV')),
            destroy: @json(route('admin.ai-studio.conversation.destroy', 'CONV')),
            apply: @json(route('admin.ai-studio.proposals.apply', 'PROP')),
            correct: @json(route('admin.ai-studio.proposals.correct', 'PROP')),
            reject: @json(route('admin.ai-studio.proposals.reject', 'PROP')),
            undo: @json(route('admin.ai-studio.proposals.undo', 'PROP')),
            settings: @json(route('admin.ai-studio.settings')),
            test: @json(route('admin.ai-studio.test')),
            testMedia: @json(route('admin.ai-studio.test-media')),
            gaps: @json(route('admin.ai-studio.gaps', 'PAGE')),
            fillGaps: @json(route('admin.ai-studio.gaps.fill', 'PAGE')),
            kit: @json(route('admin.ai-studio.kit', 'PAGE')),
            kitApply: @json(route('admin.ai-studio.kit.apply', 'PAGE')),
            kitSave: @json(route('admin.ai-studio.kit.save', 'PAGE')),
            pagesTemplate: @json(route('admin.ai-studio.pages.template', 'PAGE')),
            refreshMedia: @json(route('admin.ai-studio.media.refresh', 'JOB')),
            retryMedia: @json(route('admin.ai-studio.media.retry', 'JOB')),
            attachMedia: @json(route('admin.ai-studio.media.attach', 'JOB')),
        },
        proposals: [],
        messages: [],
        busy: false,
    };

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const CINE_PROMPT = {!! json_encode('Gere o kit cinematográfico desta página: hero, sobre, serviços, CTA e vídeo de abertura.', JSON_UNESCAPED_UNICODE) !!};

    function apiFetch(url, options = {}) {
        return fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                ...(options.headers || {}),
            },
        });
    }

    function toast(message, type = 'info') {
        if (typeof window.showToast === 'function') {
            window.showToast(message, type);
            return;
        }
        console[type === 'error' ? 'error' : 'log'](message);
    }

    function setMode(mode) {
        if (mode === 'app' && !AI.isAdmin) {
            toast('Somente administradores podem editar o código.', 'error');
            return;
        }
        AI.mode = mode;
        document.getElementById('modePage').classList.toggle('active', mode === 'page');
        document.getElementById('modeApp').classList.toggle('active', mode === 'app');
        document.getElementById('filesSection').style.display = mode === 'app' ? '' : 'none';
        document.getElementById('pageSelectorSection').style.display = mode === 'app' ? '' : '';
        document.getElementById('aiModeHint').textContent = mode === 'page'
            ? 'Modo conteúdo · a alteração é aplicada e pode ser desfeita.'
            : 'Modo código · você revisa o diff antes de aplicar (backup automático).';
        document.getElementById('aiPrompt').placeholder = mode === 'page'
            ? 'Ex.: Ajuste o hero e os serviços para o setor de odontologia, com tom acolhedor.'
            : 'Ex.: No template-base, reduza o espaço entre as seções e deixe o botão do WhatsApp fixo no mobile.';
        renderFiles();
        ensureTemplateContext();
        updateTemplateButtons();
        updateEmptyState();
    }

    function setPage(id) {
        AI.pageId = id ? parseInt(id, 10) : null;
        const page = AI.pages.find(p => p.id === AI.pageId);
        const link = document.getElementById('pagePreviewLink');
        if (page) {
            link.href = withCacheBust(page.url);
            link.style.display = '';
            document.getElementById('aiPrompt').placeholder = `Ex.: Ajuste a página de ${page.name} (${page.niche || 'setor'}) para ficar mais persuasiva e com imagens do setor.`;
        } else {
            link.style.display = 'none';
        }

        const oldSite = document.getElementById('oldSiteLink');
        if (oldSite) {
            if (page && page.website) {
                oldSite.href = page.website;
                oldSite.style.display = '';
            } else {
                oldSite.style.display = 'none';
            }
        }
        ensureTemplateContext();
        updateTemplateButtons();
        updateEmptyState();
        loadGaps();
        loadKit();
        syncModelToPage();
    }

    function setModel(key, updateSelect = true) {
        const select = document.getElementById('modelSelect');
        if (!select) return;
        if (key && updateSelect) select.value = key;
        if (!select.value) select.selectedIndex = 0;
        AI.model = select.value;

        const option = select.selectedOptions[0];
        const info = document.getElementById('modelInfo');
        if (info && option) {
            info.innerHTML = `<strong>${escapeHtml(option.dataset.name || option.textContent.trim())}
                ${option.dataset.badge ? `<span class="badge badge-primary">${escapeHtml(option.dataset.badge)}</span>` : ''}
                </strong><span>${escapeHtml(option.dataset.description || '')}</span>`;
        }

        const cinematic = AI.model === 'template-cinematic';
        const box = document.getElementById('cinePromptBox');
        const text = document.getElementById('cinePromptText');
        if (box) box.style.display = cinematic ? '' : 'none';
        if (text) text.textContent = CINE_PROMPT;

        document.querySelectorAll('.ai-model-option').forEach(el => {
            el.classList.toggle('active', el.dataset.modelKey === AI.model);
        });
    }

    function openModelModal() {
        setModel(document.getElementById('modelSelect')?.value || AI.model);
        document.getElementById('modelModal')?.classList.add('open');
    }

    function chooseModel(key) {
        setModel(key);
        document.getElementById('modelModal')?.classList.remove('open');
        if (key === 'template-cinematic') {
            toast('Premium Cinematográfico selecionado. Use o prompt do kit.', 'info');
        }
    }

    function videoOptionByKey(key) {
        const options = AI.videoOptions || [];
        return options.find(o => o.key === key) || options[0] || null;
    }

    function setVideoModel(key, updateSelect = true) {
        const option = videoOptionByKey(key) || videoOptionByKey(AI.videoKey);
        if (!option) return;
        AI.videoKey = option.key;

        const select = document.getElementById('videoModelSelect');
        if (select && updateSelect) select.value = option.key;

        try { localStorage.setItem('mlp_ai_video', option.key); } catch (e) {}

        const info = document.getElementById('videoModelInfo');
        if (info) {
            const price = option.mode === 'local'
                ? 'R$ 0,00 (ffmpeg no servidor)'
                : `R$ ${Number(option.estimated_cost_brl || 0).toFixed(2)} por vídeo`;
            info.innerHTML = `<strong>${escapeHtml(option.label)}
                <span class="badge badge-primary">${escapeHtml(option.short || '')}</span>
                ${option.mode === 'ai' ? `<span class="badge badge-secondary">${escapeHtml(option.resolution)} · ${Number(option.duration || 0)}s</span>` : ''}
                </strong>
                <span>${escapeHtml(option.description || '')}</span>
                <span style="color:#F2CE8E; font-weight:700; font-size:0.7rem;">${escapeHtml(price)}</span>`;
        }

        document.querySelectorAll('.ai-model-option[data-video-key]').forEach(el => {
            el.classList.toggle('active', el.dataset.videoKey === option.key);
        });

        // Mantém as propostas pendentes alinhadas com o seletor da barra lateral.
        document.querySelectorAll('.ai-video-select').forEach(sel => {
            sel.value = option.key;
            updateMediaEstimate(Number(sel.dataset.proposalId));
        });
    }

    function openVideoModal() {
        setVideoModel(AI.videoKey);
        document.getElementById('videoModal')?.classList.add('open');
    }

    function chooseVideoModel(key) {
        setVideoModel(key);
        document.getElementById('videoModal')?.classList.remove('open');
        const option = videoOptionByKey(key);
        if (option) toast('Vídeo da abertura: ' + option.label + ' · R$ ' + Number(option.estimated_cost_brl || 0).toFixed(2), 'info');
    }

    function syncModelToPage() {
        const page = currentPage();
        setModel(page?.template || 'template-base');
    }

    async function applyModel() {
        const page = currentPage();
        if (!page) {
            toast('Selecione uma página primeiro.', 'error');
            return;
        }
        const select = document.getElementById('modelSelect');
        const key = select.value;
        const name = select.selectedOptions[0]?.dataset.name || key;
        if (key === page.template) {
            const sameLink = document.getElementById('pagePreviewLink');
            if (sameLink) {
                sameLink.href = withCacheBust(page.url);
                sameLink.style.display = '';
            }
            toast('Este já é o modelo da página. Preview atualizado.', 'info');
            return;
        }
        if (!confirm(`Trocar o modelo da página para "${name}"? A copy e os dados são preservados.`)) return;

        setBusy(true);
        if (key === 'template-cinematic') {
            toast('Aplicando o Premium Cinematográfico e preparando os frames (pode levar até 40s)...', 'info');
        }
        try {
            const response = await apiFetch(AI.routes.pagesTemplate.replace('PAGE', page.id), {
                method: 'POST',
                body: JSON.stringify({ template: key }),
            });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao aplicar modelo.');
            page.template = data.template;
            page.template_name = data.template_name;
            page.template_file = data.template_file;
            const link = document.getElementById('pagePreviewLink');
            link.href = withCacheBust(data.page_url);
            link.style.display = '';
            link.innerHTML = '<i class="fas fa-up-right-from-square"></i> Abrir preview do novo layout';
            toast(data.message + ' Abra o preview para conferir.', 'success');
            if (data.media_note) setTimeout(() => toast(data.media_note, 'info'), 500);
            setModel(key);
        } catch (error) {
            toast(error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    function copyCinePrompt() {
        navigator.clipboard.writeText(CINE_PROMPT)
            .then(() => toast('Prompt copiado. Cole no chat.', 'success'))
            .catch(() => toast('Não foi possível copiar. Selecione o texto manualmente.', 'error'));
    }

    function useCinePrompt() {
        const input = document.getElementById('aiPrompt');
        input.value = CINE_PROMPT;
        input.focus();
        toast('Prompt colocado no chat. Envie quando quiser.', 'info');
    }

    function ensureTemplateContext() {
        const page = currentPage();
        if (AI.mode !== 'app' || !page || !page.template_file) return;
        if (!AI.files.includes(page.template_file)) {
            AI.files.push(page.template_file);
            renderFiles();
        }
    }

    function updateTemplateButtons() {
        const page = currentPage();
        const editBtn = document.getElementById('editTemplateBtn');
        const saveBtn = document.getElementById('saveTemplateBtn');
        if (editBtn) editBtn.style.display = page && page.template_file ? '' : 'none';
        if (saveBtn) saveBtn.style.display = page ? '' : 'none';
    }

    function editTemplateFile() {
        const page = currentPage();
        if (!page) {
            toast('Selecione uma página primeiro.', 'error');
            return;
        }
        if (!page.template_file) {
            toast('O Blade deste template não foi localizado.', 'error');
            return;
        }
        setMode('app');
        if (page.template_file && !AI.files.includes(page.template_file)) {
            AI.files.push(page.template_file);
            renderFiles();
        }
        const input = document.getElementById('aiPrompt');
        input.value = `Ajuste o template ${page.template} usado pela página de ${page.name}. Melhore o layout, o espaçamento e a hierarquia visual sem quebrar o restante.`;
        input.focus();
        toast('Template carregado no contexto. Descreva o ajuste e eu mostro o diff.', 'info');
    }

    function saveCurrentPageAsTemplate() {
        const page = currentPage();
        if (!page) {
            toast('Selecione uma página primeiro.', 'error');
            return;
        }
        openSaveTemplateModal(page.id, page.name, page.base_template || page.template, page.accent);
    }

    function currentPage() {
        return AI.pages.find(p => p.id === AI.pageId) || null;
    }

    function renderSkills() {
        const wrap = document.getElementById('skillList');
        if (!wrap) return;
        wrap.innerHTML = '';
        const groups = {};
        (AI.skillsCatalog || []).forEach(skill => {
            const group = skill.group || 'Geral';
            (groups[group] = groups[group] || []).push(skill);
        });
        Object.keys(groups).forEach(groupName => {
            const groupEl = document.createElement('div');
            groupEl.className = 'ai-skill-group';
            const label = document.createElement('div');
            label.className = 'ai-skill-group-label';
            label.textContent = groupName;
            groupEl.appendChild(label);
            const row = document.createElement('div');
            row.className = 'ai-skill-row';
            groups[groupName].forEach(skill => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ai-skill' + (AI.skills.includes(skill.id) ? ' active' : '');
                btn.title = (skill.description || '') + (skill.when_to_use ? '\n\nQuando usar: ' + skill.when_to_use : '') + (skill.origin ? '\n\nFonte: ' + skill.origin : '');
                btn.innerHTML = `<i class="fas ${skill.icon || 'fa-book-open'}"></i> ${escapeHtml(skill.name)}`;
                btn.onclick = () => toggleSkill(skill.id);
                row.appendChild(btn);
            });
            groupEl.appendChild(row);
            wrap.appendChild(groupEl);
        });
        const count = document.getElementById('skillCount');
        if (count) count.textContent = AI.skills.length
            ? `${AI.skills.length} skill(s) fixada(s) nesta conversa`
            : 'Opcional: fixe uma skill para orientar mídia, copy e layout.';
    }

    function toggleSkill(id) {
        if (AI.skills.includes(id)) {
            AI.skills = AI.skills.filter(item => item !== id);
        } else {
            AI.skills.push(id);
        }
        renderSkills();
    }

    async function loadGaps() {
        const list = document.getElementById('gapList');
        const score = document.getElementById('gapScore');
        const fillBtn = document.getElementById('gapFillBtn');
        const askBtn = document.getElementById('gapAskBtn');
        if (!list) return;

        if (!AI.pageId) {
            AI.gaps = null;
            list.innerHTML = '<div style="font-size:0.72rem; color:var(--text-muted);">Selecione uma página para ver o que o sniffer não extraiu.</div>';
            if (score) score.textContent = '—';
            if (fillBtn) fillBtn.disabled = true;
            if (askBtn) askBtn.disabled = true;
            return;
        }

        list.innerHTML = '<div style="font-size:0.72rem; color:var(--text-muted);">Analisando dados...</div>';
        try {
            const response = await apiFetch(AI.routes.gaps.replace('PAGE', AI.pageId));
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao carregar.');
            AI.gaps = data.gaps;
            renderGaps(data.gaps);
            if (score) score.textContent = `${data.gaps.completion}%`;
            if (fillBtn) fillBtn.disabled = !(data.gaps.missing || []).length;
            if (askBtn) askBtn.disabled = !(data.gaps.missing || []).length;
        } catch (error) {
            list.innerHTML = `<div style="font-size:0.72rem; color:#F0B3A8;">${escapeHtml(error.message)}</div>`;
        }
    }

    function renderGaps(report) {
        const list = document.getElementById('gapList');
        if (!list) return;
        const missing = report.missing || [];
        if (!missing.length) {
            list.innerHTML = '<div style="font-size:0.72rem; color:#B4D6B6;"><i class="fas fa-circle-check"></i> Nenhum dado crítico faltando.</div>';
            return;
        }
        list.innerHTML = '';
        missing.slice(0, 14).forEach(gap => {
            const row = document.createElement('div');
            row.className = 'ai-gap';
            row.title = gap.question;
            row.innerHTML = `<span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${escapeHtml(gap.label)}</span>
                <span class="prio ${escapeHtml(gap.priority)}">${escapeHtml(gap.priority)}</span>`;
            row.onclick = () => {
                const input = document.getElementById('aiPrompt');
                input.value = `${gap.label}: `;
                input.focus();
            };
            list.appendChild(row);
        });
        if (missing.length > 14) {
            const more = document.createElement('div');
            more.style.cssText = 'font-size:0.66rem; color:var(--text-muted); padding:0.2rem 0.4rem;';
            more.textContent = `+${missing.length - 14} outro(s) campo(s)`;
            list.appendChild(more);
        }
    }

    async function loadKit() {
        const info = document.getElementById('kitInfo');
        const applyBtn = document.getElementById('kitApplyBtn');
        const saveBtn = document.getElementById('kitSaveBtn');
        if (!info) return;

        if (!AI.pageId) {
            AI.kit = null;
            info.textContent = 'Selecione uma página.';
            if (applyBtn) applyBtn.disabled = true;
            if (saveBtn) saveBtn.disabled = true;
            return;
        }

        if (saveBtn) saveBtn.disabled = false;
        info.textContent = 'Buscando kit do setor...';
        try {
            const response = await apiFetch(AI.routes.kit.replace('PAGE', AI.pageId));
            const data = await response.json();
            AI.kit = data.kit || null;
            if (AI.kit) {
                info.innerHTML = `<strong style="color:var(--text-primary);">${escapeHtml(AI.kit.name)}</strong><br>
                    setor ${escapeHtml(AI.kit.sector_slug)} · estilo ${escapeHtml(AI.kit.style_key)}<br>
                    <span style="color:#B4D6B6;">reutilizar = R$ 0,00</span>`;
                if (applyBtn) applyBtn.disabled = false;
            } else {
                info.innerHTML = 'Nenhum kit aprovado para este setor.<br>Gere a mídia e clique em <strong>Salvar kit</strong> para reutilizar depois.';
                if (applyBtn) applyBtn.disabled = true;
            }
        } catch (error) {
            info.textContent = error.message;
            if (applyBtn) applyBtn.disabled = true;
        }
    }

    async function applyKitPage() {
        if (!AI.pageId) return;
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.kitApply.replace('PAGE', AI.pageId), { method: 'POST' });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao aplicar o kit.');
            toast(data.message, 'success');
            if (data.page_url) {
                const link = document.getElementById('pagePreviewLink');
                link.href = withCacheBust(data.page_url);
                link.style.display = '';
            }
        } catch (error) {
            toast(error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    async function saveKitPage() {
        if (!AI.pageId) return;
        const name = window.prompt('Nome do kit (ex.: Piscina Luxo Escuro):', currentPage()?.name ? `Kit ${currentPage().name}` : 'Kit do setor');
        if (!name) return;
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.kitSave.replace('PAGE', AI.pageId), {
                method: 'POST',
                body: JSON.stringify({ name }),
            });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao salvar o kit.');
            toast(data.message, 'success');
            AI.kit = data.kit;
            loadKit();
        } catch (error) {
            toast(error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    function askAboutGaps() {
        if (!AI.gaps || !(AI.gaps.missing || []).length) return;
        const questions = AI.gaps.missing.slice(0, 12).map((gap, i) => `${i + 1}. ${gap.label} — ${gap.question}`).join('\n');
        const input = document.getElementById('aiPrompt');
        input.value = `Complete os dados de ${AI.gaps.lead_name} que o sniffer não encontrou (responda o que souber):\n${questions}`;
        input.focus();
        toast('Perguntas inseridas no chat. Responda e a IA aplica os dados.', 'info');
    }

    function openGapModal() {
        if (!AI.gaps) return;
        const wrap = document.getElementById('gapFormFields');
        wrap.innerHTML = '';
        const missing = AI.gaps.missing || [];
        if (!missing.length) {
            toast('Não há dados faltantes nesta página.', 'info');
            return;
        }

        missing.forEach(gap => {
            const group = document.createElement('div');
            group.className = gap.type === 'textarea' || gap.type === 'images' ? 'form-group full' : 'form-group';
            const label = document.createElement('label');
            label.className = 'form-label';
            label.textContent = gap.label + (gap.priority === 'critical' ? ' *' : '');
            const input = gap.type === 'textarea' || gap.type === 'images'
                ? document.createElement('textarea')
                : document.createElement('input');
            if (input.tagName === 'TEXTAREA') {
                input.rows = gap.type === 'images' ? 2 : 3;
                input.placeholder = gap.type === 'images' ? 'Uma URL por linha' : '';
            } else {
                input.type = gap.type === 'email' ? 'email' : (gap.type === 'url' ? 'text' : 'text');
                input.placeholder = gap.type === 'phone' ? '(11) 99999-9999' : (gap.type === 'color' ? '#C8794A' : '');
            }
            input.className = 'form-control';
            input.dataset.gapKey = gap.key;
            input.name = gap.key;
            group.appendChild(label);
            group.appendChild(input);
            wrap.appendChild(group);
        });

        document.getElementById('aiGapModal').classList.add('open');
    }

    async function submitGaps(event) {
        event.preventDefault();
        if (!AI.pageId) return;
        const answers = {};
        document.querySelectorAll('#gapFormFields [data-gap-key]').forEach(input => {
            const value = input.value.trim();
            if (value !== '') answers[input.dataset.gapKey] = value;
        });
        if (!Object.keys(answers).length) {
            toast('Preencha pelo menos um campo.', 'error');
            return;
        }

        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.fillGaps.replace('PAGE', AI.pageId), {
                method: 'POST',
                body: JSON.stringify({ answers }),
            });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao salvar.');
            toast(data.message, 'success');
            document.getElementById('aiGapModal').classList.remove('open');
            AI.gaps = data.gaps;
            renderGaps(data.gaps);
            document.getElementById('gapScore').textContent = `${data.gaps.completion}%`;
            if (data.page_url) {
                const link = document.getElementById('pagePreviewLink');
                link.href = withCacheBust(data.page_url);
                link.style.display = '';
            }
        } catch (error) {
            toast(error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    function allMediaJobs() {
        const jobs = [];
        (AI.proposals || []).forEach(proposal => {
            (proposal.media_jobs || []).forEach(job => jobs.push(job));
        });
        return jobs;
    }

    async function refreshMedia(id) {
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.refreshMedia.replace('JOB', id));
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao consultar.');
            AI.proposals.forEach(proposal => {
                if (!proposal.media_jobs) return;
                const index = proposal.media_jobs.findIndex(job => job.id === data.job.id);
                if (index >= 0) proposal.media_jobs[index] = data.job;
            });
            renderProposals();
            toast(`Status: ${data.job.status}`, data.job.status === 'failed' ? 'error' : 'info');
        } catch (error) {
            toast(error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    async function retryMedia(id) {
        if (!confirm('Reenviar esta mídia? Uma nova geração pode gerar novo custo no OpenRouter.')) return;
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.retryMedia.replace('JOB', id), { method: 'POST' });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao reenviar.');
            AI.proposals.forEach(proposal => {
                if (!proposal.media_jobs) return;
                const index = proposal.media_jobs.findIndex(job => job.id === data.job.id);
                if (index >= 0) proposal.media_jobs[index] = data.job;
            });
            renderProposals();
            toast(`Status: ${data.job.status}`, data.job.status === 'failed' ? 'error' : 'success');
        } catch (error) {
            toast(error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    async function attachMedia(id) {
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.attachMedia.replace('JOB', id), { method: 'POST', body: JSON.stringify({}) });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao aplicar.');
            toast(data.message, 'success');
            if (data.page_url) {
                const link = document.getElementById('pagePreviewLink');
                link.href = withCacheBust(data.page_url);
                link.style.display = '';
            }
        } catch (error) {
            toast(error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    function withCacheBust(url) {
        return url + (url.includes('?') ? '&' : '?') + 'v=' + Date.now();
    }

    function useSuggestion(btn) {
        document.getElementById('aiPrompt').value = btn.textContent.trim();
        document.getElementById('aiPrompt').focus();
    }

    function composerKeydown(event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendPrompt();
        }
    }

    function setBusy(busy) {
        AI.busy = busy;
        document.getElementById('aiBusy').classList.toggle('on', busy);
        document.getElementById('aiSendBtn').disabled = busy;
    }

    function updateEmptyState() {
        const empty = document.getElementById('aiEmpty');
        empty.style.display = AI.messages.length === 0 && AI.proposals.length === 0 ? '' : 'none';
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function renderText(text) {
        let safe = escapeHtml(text);
        safe = safe.replace(/```([\s\S]*?)```/g, '<pre>$1</pre>');
        safe = safe.replace(/`([^`\n]+)`/g, '<code>$1</code>');
        safe = safe.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        safe = safe.replace(/\n/g, '<br>');
        return safe;
    }

    function scrollThread() {
        const thread = document.getElementById('aiThread');
        thread.scrollTop = thread.scrollHeight;
    }

    function renderMessages() {
        const thread = document.getElementById('aiThread');
        thread.querySelectorAll('.ai-bubble').forEach(node => node.remove());

        AI.messages.forEach(message => {
            const bubble = document.createElement('div');
            bubble.className = 'ai-bubble ' + (message.role === 'user' ? 'user' : 'assistant');
            const avatar = message.role === 'user'
                ? (AI.isAdmin ? 'ADM' : 'OP')
                : '<i class="fas fa-wand-magic-sparkles"></i>';
            bubble.innerHTML = `
                <div class="ai-avatar">${avatar}</div>
                <div class="ai-text">${renderText(message.content)}</div>
            `;
            thread.appendChild(bubble);
        });
        updateEmptyState();
        scrollThread();
    }

    function pushMessage(role, content) {
        AI.messages.push({ role, content });
        renderMessages();
    }

    function diffHtml(diff) {
        return escapeHtml(diff || '').split('\n').map(line => {
            let cls = '';
            if (line.startsWith('+')) cls = 'd-add';
            else if (line.startsWith('-')) cls = 'd-del';
            else if (line.startsWith('###')) cls = 'd-head';
            return `<span class="${cls}">${line}</span>`;
        }).join('\n');
    }

    function upsertProposal(proposal) {
        const index = AI.proposals.findIndex(p => p.id === proposal.id);
        if (index >= 0) AI.proposals[index] = proposal;
        else AI.proposals.unshift(proposal);
        renderProposals();
    }

    function renderProposals() {
        const wrap = document.getElementById('aiProposals');
        wrap.innerHTML = '';
        const kindMeta = {
            copy: { icon: 'fa-pen-nib', label: 'Conteúdo da página' },
            lead: { icon: 'fa-id-card', label: 'Dados do lead' },
            media: { icon: 'fa-photo-film', label: 'Mídia (OpenRouter)' },
            files: { icon: 'fa-code', label: 'Edição de código' },
        };

        AI.proposals.forEach(proposal => {
            const statusBadge = ({
                pending: '<span class="badge badge-warning">Aguardando aprovação</span>',
                applied: '<span class="badge badge-success">Aplicado</span>',
                rejected: '<span class="badge badge-neutral">Descartado</span>',
                reverted: '<span class="badge badge-neutral">Desfeito</span>',
                failed: '<span class="badge badge-danger">Falhou</span>',
                invalid: '<span class="badge badge-danger">Precisa de correção</span>',
            })[proposal.status] || `<span class="badge badge-neutral">${escapeHtml(proposal.status)}</span>`;

            const hasPreviewErrors = (proposal.preview || []).some(item => item.ok === false);
            const needsCorrection = proposal.kind === 'files' && (proposal.status === 'invalid' || proposal.status === 'failed'
                || (proposal.status === 'pending' && hasPreviewErrors));
            const meta = kindMeta[proposal.kind] || { icon: 'fa-wand-magic-sparkles', label: proposal.kind };

            const card = document.createElement('div');
            card.className = 'ai-proposal';
            card.innerHTML = `
                <div class="ai-proposal-head">
                    <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                        <i class="fas ${meta.icon}" style="color:var(--accent);"></i>
                        <strong>${meta.label}</strong>
                        ${statusBadge}
                    </div>
                    <span style="color:var(--text-muted); font-size:0.72rem;">${escapeHtml(proposal.summary || '')}</span>
                </div>
                ${proposal.diff ? `<pre class="ai-proposal-diff">${diffHtml(proposal.diff)}</pre>` : ''}
                ${mediaJobsHtml(proposal)}
                ${proposal.error ? `<div style="padding:0.5rem 0.8rem; color:#F0B3A8; font-size:0.74rem;">${escapeHtml(proposal.error)}</div>` : ''}
                <div class="ai-proposal-actions"></div>
            `;

            const actions = card.querySelector('.ai-proposal-actions');
            if (needsCorrection) {
                actions.innerHTML = `
                    <button type="button" class="btn btn-primary btn-sm" onclick="retryProposalWithAi(${proposal.id})"><i class="fas fa-wand-magic-sparkles"></i> Corrigir com IA</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="rejectProposal(${proposal.id})"><i class="fas fa-xmark"></i> Descartar</button>
                `;
            } else if (proposal.status === 'pending') {
                if (proposal.kind === 'media') {
                    const options = (proposal.media_video_options && proposal.media_video_options.length)
                        ? proposal.media_video_options
                        : (AI.videoOptions || []);
                    const currentVideo = proposal.media_video_key || AI.videoKey || 'local';
                    const selected = options.find(o => o.key === currentVideo) || options[0] || {};
                    const selectHtml = options.map(o => `<option value="${escapeHtml(o.key)}" ${o.key === currentVideo ? 'selected' : ''}>${escapeHtml(o.label)} — R$ ${Number(o.estimated_cost_brl || 0).toFixed(2)}</option>`).join('');
                    const total = selected.total_brl != null ? selected.total_brl : (proposal.media_estimate?.total_brl || 0);
                    const estimate = `R$ ${Number(total).toFixed(2)} no total${selected.within_budget === false ? ' (acima do teto)' : ''}`;
                    const kit = proposal.media_kit
                        ? `<button type="button" class="btn btn-primary btn-sm" onclick="applyKitPage()"><i class="fas fa-box-open"></i> Reutilizar kit (R$ 0)</button>`
                        : '';

                    actions.innerHTML = `
                        <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap; width:100%;">
                            <select class="form-select ai-video-select" data-proposal-id="${proposal.id}" style="font-size:0.72rem; max-width:260px;" onchange="updateMediaEstimate(${proposal.id})">${selectHtml}</select>
                            <span id="mediaEstimate-${proposal.id}" style="font-size:0.72rem; color:var(--text-secondary); font-weight:700;">${escapeHtml(estimate)}</span>
                            ${kit}
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" onclick="applyProposal(${proposal.id})"><i class="fas fa-photo-film"></i> Gerar mídia</button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="rejectProposal(${proposal.id})"><i class="fas fa-xmark"></i> Descartar</button>
                    `;
                } else {
                    actions.innerHTML = `
                        <button type="button" class="btn btn-primary btn-sm" onclick="applyProposal(${proposal.id})"><i class="fas fa-check"></i> Aplicar alterações</button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="rejectProposal(${proposal.id})"><i class="fas fa-xmark"></i> Descartar</button>
                    `;
                }
            } else if (proposal.status === 'applied') {
                if (proposal.kind === 'media') {
                    actions.innerHTML = `
                        ${proposal.page_id ? `<a href="/admin/page-generator/preview/${proposal.page_id}?v=${Date.now()}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Ver página</a>` : ''}
                        <button type="button" class="btn btn-secondary btn-sm" onclick="AI.proposals.forEach(p => (p.media_jobs || []).filter(j => ['processing','queued'].includes(j.status)).forEach(j => refreshMedia(j.id)));"><i class="fas fa-rotate"></i> Atualizar status</button>
                    `;
                } else {
                    actions.innerHTML = `
                        ${proposal.page_id ? `<a href="/admin/page-generator/preview/${proposal.page_id}?v=${Date.now()}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Ver página</a>` : ''}
                        <button type="button" class="btn btn-secondary btn-sm" onclick="undoProposal(${proposal.id})"><i class="fas fa-rotate-left"></i> Desfazer</button>
                    `;
                }
            }

            wrap.appendChild(card);
        });
    }

    function mediaJobsHtml(proposal) {
        if (proposal.kind !== 'media') return '';
        const jobs = proposal.media_jobs || [];
        if (!jobs.length) return '';

        const items = jobs.map(job => {
            const preview = job.status === 'completed' && job.url
                ? (job.kind === 'video'
                    ? `<video src="${escapeHtml(job.url)}" muted playsinline controls></video>`
                    : `<a href="${escapeHtml(job.url)}" target="_blank"><img src="${escapeHtml(job.url)}" alt="${escapeHtml(job.label || 'Mídia IA')}"></a>`)
                : `<div style="height:104px; display:flex; align-items:center; justify-content:center; color:var(--text-muted); font-size:0.7rem; background:#140F0B;">
                        <i class="fas ${job.status === 'failed' ? 'fa-triangle-exclamation' : 'fa-hourglass-half'}" style="font-size:1.1rem;"></i>
                   </div>`;

            const badgeClass = job.status === 'completed' ? 'badge-success'
                : (job.status === 'failed' ? 'badge-danger' : 'badge-warning');

            const action = job.status === 'completed'
                ? `<button type="button" class="btn btn-primary btn-sm" style="font-size:0.64rem; padding:0.22rem 0.45rem;" onclick="attachMedia(${job.id})"><i class="fas fa-check"></i> Usar</button>`
                : (job.status === 'failed'
                    ? `<button type="button" class="btn btn-primary btn-sm" style="font-size:0.64rem; padding:0.22rem 0.45rem;" onclick="retryMedia(${job.id})"><i class="fas fa-rotate-right"></i> Tentar novamente</button>`
                    : `<button type="button" class="btn btn-secondary btn-sm" style="font-size:0.64rem; padding:0.22rem 0.45rem;" onclick="refreshMedia(${job.id})"><i class="fas fa-rotate"></i> Atualizar</button>`);

            return `<div class="ai-media-card">
                ${preview}
                <div class="ai-media-body">
                    <strong>${escapeHtml(job.label || job.target_key || 'Mídia')}</strong>
                    <span class="badge ${badgeClass}" style="font-size:0.58rem; margin-top:2px;">${escapeHtml(job.status)}</span>
                    ${job.target_key ? `<div style="font-size:0.62rem; color:var(--text-muted); margin-top:2px;">${escapeHtml(job.target_key)}</div>` : ''}
                    ${job.model ? `<div style="font-size:0.6rem; color:var(--text-muted); margin-top:1px;">${escapeHtml(job.model)}</div>` : ''}
                    ${job.cost ? `<div style="font-size:0.6rem; color:var(--text-muted); margin-top:1px;">custo: US$ ${Number(job.cost).toFixed(2)}</div>` : ''}
                    ${job.error ? `<div style="color:#F0B3A8; font-size:0.62rem; margin-top:2px;">${escapeHtml(job.error)}</div>` : ''}
                </div>
                <div class="ai-media-actions">
                    ${action}
                    ${job.url ? `<a class="btn btn-secondary btn-sm" style="font-size:0.64rem; padding:0.22rem 0.45rem;" href="${escapeHtml(job.url)}" target="_blank"><i class="fas fa-up-right-from-square"></i></a>` : ''}
                </div>
            </div>`;
        }).join('');

        return `<div class="ai-media-grid">${items}</div>`;
    }

    async function retryProposalWithAi(id) {
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.correct.replace('PROP', id), { method: 'POST' });
            const data = await response.json();
            if (data.proposal) upsertProposal(data.proposal);
            toast(data.message || data.status, data.status === 'success' ? 'success' : 'error');
        } catch (error) {
            toast('Erro ao corrigir: ' + error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    async function sendPrompt() {
        if (AI.busy) return;
        const input = document.getElementById('aiPrompt');
        const prompt = input.value.trim();
        if (!prompt) return;

        if (AI.mode === 'page' && !AI.pageId) {
            toast('Selecione a página que você quer editar.', 'error');
            return;
        }

        pushMessage('user', prompt);
        input.value = '';
        setBusy(true);

        try {
            const response = await apiFetch(AI.routes.chat, {
                method: 'POST',
                body: JSON.stringify({
                    conversation_id: AI.conversationId,
                    mode: AI.mode,
                    page_id: AI.pageId,
                    prompt,
                    files: AI.files,
                    skills: AI.skills,
                    model_key: AI.model,
                    video_key: AI.videoKey,
                }),
            });
            const data = await response.json();

            if (data.status !== 'success') {
                const validation = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                const message = data.message || validation || 'Falha ao processar o pedido.';
                pushMessage('assistant', '⚠️ ' + message);
                toast(message, 'error');
                return;
            }

            AI.conversationId = data.conversation_id || AI.conversationId;
            if (Array.isArray(data.skills)) {
                AI.skills = data.skills;
                renderSkills();
            }
            if (data.gaps) {
                AI.gaps = data.gaps;
                renderGaps(data.gaps);
                const score = document.getElementById('gapScore');
                if (score) score.textContent = `${data.gaps.completion}%`;
            }
            pushMessage('assistant', data.reply || 'Pedido processado.');
            if (data.proposal) upsertProposal(data.proposal);
            (data.proposals || []).forEach(upsertProposal);
            if (data.media_jobs) {
                const mediaProposal = (data.proposals || []).find(p => p.kind === 'media');
                if (mediaProposal) {
                    mediaProposal.media_jobs = data.media_jobs;
                    upsertProposal(mediaProposal);
                }
            }
            if (data.applied) toast('Alterações aplicadas na página.', 'success');
            if (data.page_url) {
                const link = document.getElementById('pagePreviewLink');
                link.href = withCacheBust(data.page_url);
                link.style.display = '';
            }
            await refreshConversationList();
        } catch (error) {
            pushMessage('assistant', '⚠️ Não foi possível falar com o servidor: ' + error.message);
            toast('Erro de conexão.', 'error');
        } finally {
            setBusy(false);
            document.getElementById('aiPrompt').focus();
        }
    }

    function updateMediaEstimate(id) {
        const proposal = AI.proposals.find(p => p.id === id);
        const select = document.querySelector(`.ai-video-select[data-proposal-id="${id}"]`);
        const target = document.getElementById(`mediaEstimate-${id}`);
        if (!proposal || !select || !target) return;
        const options = (proposal.media_video_options && proposal.media_video_options.length)
            ? proposal.media_video_options
            : (AI.videoOptions || []);
        const option = options.find(o => o.key === select.value);
        if (!option) return;
        const total = option.total_brl != null ? option.total_brl : (proposal.media_estimate?.total_brl || 0);
        target.textContent = `R$ ${Number(total).toFixed(2)} no total${option.within_budget === false ? ' (acima do teto)' : ''}`;
    }

    async function applyProposal(id) {
        const proposal = AI.proposals.find(p => p.id === id);
        const isMedia = proposal && proposal.kind === 'media';
        const select = document.querySelector(`.ai-video-select[data-proposal-id="${id}"]`);
        const videoKey = select ? select.value : (proposal?.media_video_key || AI.videoKey || null);
        let override = false;

        if (isMedia) {
            const options = (proposal.media_video_options && proposal.media_video_options.length)
                ? proposal.media_video_options
                : (AI.videoOptions || []);
            const option = options.find(o => o.key === videoKey);
            const budget = Number(proposal.media_estimate?.budget_brl ?? 0.30);
            const total = option?.total_brl != null ? Number(option.total_brl) : Number(proposal.media_estimate?.total_brl ?? 0);
            if (option && (option.within_budget === false || total > budget)) {
                if (!confirm(`Estimativa R$ ${total.toFixed(2)} acima do teto de R$ ${budget.toFixed(2)}. Gerar mesmo assim?`)) {
                    return;
                }
                override = true;
            } else if (!confirm('Gerar estas mídias? O custo estimado será cobrado pelo OpenRouter.')) {
                return;
            }
        } else if (!confirm('Aplicar esta alteração? Um backup automático será criado antes da edição.')) {
            return;
        }

        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.apply.replace('PROP', id), {
                method: 'POST',
                body: isMedia
                    ? JSON.stringify({ profile: proposal.media_profile || 'economy', video_key: videoKey, override_budget: override })
                    : JSON.stringify({}),
            });
            const data = await response.json();
            if (data.proposal && data.media_jobs) data.proposal.media_jobs = data.media_jobs;
            if (data.proposal) upsertProposal(data.proposal);
            toast(data.message || data.status, data.status === 'success' ? 'success' : 'error');
        } catch (error) {
            toast('Erro ao aplicar: ' + error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    async function rejectProposal(id) {
        try {
            const response = await apiFetch(AI.routes.reject.replace('PROP', id), { method: 'POST' });
            const data = await response.json();
            if (data.proposal) upsertProposal(data.proposal);
            toast('Proposta descartada.', 'info');
        } catch (error) {
            toast('Erro ao descartar: ' + error.message, 'error');
        }
    }

    async function undoProposal(id) {
        if (!confirm('Desfazer esta alteração e restaurar o estado anterior?')) return;
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.undo.replace('PROP', id), { method: 'POST' });
            const data = await response.json();
            if (data.proposal) upsertProposal(data.proposal);
            toast(data.message || data.status, data.status === 'success' ? 'success' : 'error');
        } catch (error) {
            toast('Erro ao desfazer: ' + error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    async function loadConversation(id) {
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.conversation.replace('CONV', id));
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao carregar.');

            const conv = data.conversation;
            AI.conversationId = conv.id;
            AI.mode = conv.mode || 'page';
            AI.pageId = conv.page_id || null;
            AI.files = (conv.context && conv.context.files && conv.context.files.length)
                ? conv.context.files
                : AI.defaultFiles;
            AI.messages = (conv.messages || []).map(m => ({ role: m.role, content: m.content }));
            AI.proposals = conv.proposals || [];
            AI.skills = conv.skills || [];
            AI.gaps = conv.gaps || null;
            renderSkills();
            if (AI.gaps) renderGaps(AI.gaps);

            setMode(AI.mode);
            if (AI.pageId) {
                document.getElementById('pageSelect').value = String(AI.pageId);
                setPage(AI.pageId);
            }
            if (conv.model_key) {
                setModel(conv.model_key);
            }
            if (conv.video_key) {
                setVideoModel(conv.video_key);
            }
            if (conv.page_url) {
                const link = document.getElementById('pagePreviewLink');
                link.href = withCacheBust(conv.page_url);
                link.style.display = '';
            }

            renderMessages();
            renderProposals();
            document.querySelectorAll('.ai-conv').forEach(el => {
                el.classList.toggle('active', Number(el.dataset.conv) === Number(id));
            });
        } catch (error) {
            toast('Erro ao carregar conversa: ' + error.message, 'error');
        } finally {
            setBusy(false);
        }
    }

    function newConversation() {
        AI.conversationId = null;
        AI.messages = [];
        AI.proposals = [];
        AI.files = [...AI.defaultFiles];
        document.getElementById('aiPrompt').value = '';
        document.getElementById('aiProposals').innerHTML = '';
        document.querySelectorAll('.ai-conv').forEach(el => el.classList.remove('active'));
        renderMessages();
        loadGaps();
        loadKit();
        updateEmptyState();
        document.getElementById('aiPrompt').focus();
    }

    async function refreshConversationList() {
        // Mantém a lista atualizada sem recarregar a página.
        try {
            const response = await apiFetch(window.location.href);
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const fresh = doc.getElementById('conversationList');
            if (fresh) document.getElementById('conversationList').innerHTML = fresh.innerHTML;
        } catch (e) { /* silencioso */ }
    }

    function renderFiles() {
        const wrap = document.getElementById('fileList');
        if (!wrap) return;
        const filter = (document.getElementById('fileFilter')?.value || '').toLowerCase();
        wrap.innerHTML = '';

        Object.entries(AI.projectMap).forEach(([group, files]) => {
            const visible = files.filter(file => file.toLowerCase().includes(filter));
            if (!visible.length) return;

            const groupLabel = document.createElement('div');
            groupLabel.style.cssText = 'font-size:0.62rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); font-weight:800; padding:0.4rem 0.35rem 0.2rem;';
            groupLabel.textContent = group;
            wrap.appendChild(groupLabel);

            visible.forEach(file => {
                const label = document.createElement('label');
                label.className = 'ai-file';
                label.innerHTML = `
                    <input type="checkbox" value="${escapeHtml(file)}" ${AI.files.includes(file) ? 'checked' : ''} onchange="toggleFile(this)">
                    <span title="${escapeHtml(file)}">${escapeHtml(file.replace(group + '/', ''))}</span>
                `;
                wrap.appendChild(label);
            });
        });

        document.getElementById('fileCount').textContent = `${AI.files.length} arquivo(s) no contexto da IA`;
    }

    function toggleFile(input) {
        const file = input.value;
        if (input.checked) {
            if (!AI.files.includes(file)) AI.files.push(file);
        } else {
            AI.files = AI.files.filter(item => item !== file);
        }
        document.getElementById('fileCount').textContent = `${AI.files.length} arquivo(s) no contexto da IA`;
    }

    function openAiSettings() {
        const modal = document.getElementById('aiSettingsModal');
        if (!modal) return;

        const keys = (AI.settings || {}).keys || {};
        const ds = keys.deepseek || { has_key: false, preview: '' };
        const or = keys.openrouter || { has_key: false, preview: '' };

        document.getElementById('aiDeepseekKey').value = '';
        document.getElementById('aiOpenrouterKey').value = '';
        document.getElementById('aiDeepseekHint').textContent = ds.has_key
            ? `Chave salva: ${ds.preview}. Deixe em branco para manter.`
            : 'Nenhuma chave DeepSeek salva ainda.';
        document.getElementById('aiOpenrouterHint').textContent = or.has_key
            ? `Chave salva: ${or.preview}. Deixe em branco para manter.`
            : 'Nenhuma chave OpenRouter salva ainda.';
        document.getElementById('aiTestResult').innerHTML = '';
        document.getElementById('aiMediaTestResult').innerHTML = '';

        modal.classList.add('open');
    }

    async function saveAiSettings(event) {
        event.preventDefault();
        const form = event.target;
        const payload = {
            deepseek_api_key: form.deepseek_api_key.value,
            openrouter_api_key: form.openrouter_api_key.value,
        };

        try {
            const response = await apiFetch(AI.routes.settings, { method: 'POST', body: JSON.stringify(payload) });
            const data = await response.json();
            if (data.status === 'success') {
                AI.settings = data.settings;
                form.deepseek_api_key.value = '';
                form.openrouter_api_key.value = '';

                const keys = data.settings.keys || {};
                const ds = keys.deepseek || { has_key: false, preview: '' };
                const or = keys.openrouter || { has_key: false, preview: '' };
                document.getElementById('aiDeepseekHint').textContent = ds.has_key
                    ? `Chave salva: ${ds.preview}. Deixe em branco para manter.`
                    : 'Nenhuma chave DeepSeek salva ainda.';
                document.getElementById('aiOpenrouterHint').textContent = or.has_key
                    ? `Chave salva: ${or.preview}. Deixe em branco para manter.`
                    : 'Nenhuma chave OpenRouter salva ainda.';

                const badge = document.getElementById('aiStatusBadge');
                if (data.settings.configured) {
                    badge.className = 'badge badge-success';
                    badge.innerHTML = '<i class="fas fa-circle-check"></i> IA conectada';
                }
                document.getElementById('aiSettingsModal').classList.remove('open');
                toast('Chaves salvas.', 'success');
            } else {
                toast(data.message || 'Falha ao salvar.', 'error');
            }
        } catch (error) {
            toast('Erro ao salvar: ' + error.message, 'error');
        }
    }

    async function testAiConnection() {
        const target = document.getElementById('aiTestResult');
        target.innerHTML = '<span style="color:var(--accent);">Testando chat (DeepSeek)...</span>';
        try {
            const response = await apiFetch(AI.routes.test, { method: 'POST' });
            const data = await response.json();
            target.innerHTML = data.status === 'success'
                ? `<span style="color:#B4D6B6;">✓ ${escapeHtml(data.message)}</span>`
                : `<span style="color:#F0B3A8;">✗ ${escapeHtml(data.message)}</span>`;
        } catch (error) {
            target.innerHTML = `<span style="color:#F0B3A8;">✗ ${escapeHtml(error.message)}</span>`;
        }
    }

    async function testMediaConnection() {
        const target = document.getElementById('aiMediaTestResult');
        target.innerHTML = '<span style="color:var(--accent);">Testando mídia (OpenRouter)...</span>';
        try {
            const response = await apiFetch(AI.routes.testMedia, { method: 'POST' });
            const data = await response.json();
            target.innerHTML = data.status === 'success'
                ? `<span style="color:#B4D6B6;">✓ ${escapeHtml(data.message)}</span>`
                : `<span style="color:#F0B3A8;">✗ ${escapeHtml(data.message)}</span>`;
        } catch (error) {
            target.innerHTML = `<span style="color:#F0B3A8;">✗ ${escapeHtml(error.message)}</span>`;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        let storedVideo = null;
        try { storedVideo = localStorage.getItem('mlp_ai_video'); } catch (e) {}
        setVideoModel(AI.videoKey || storedVideo || AI.defaultVideoKey);

        setMode(AI.mode);
        if (AI.pageId) {
            document.getElementById('pageSelect').value = String(AI.pageId);
            setPage(AI.pageId);
        } else {
            setModel(AI.model);
        }
        renderFiles();
        renderSkills();
        loadGaps();
        loadKit();
        updateEmptyState();

        if (AI.conversationId) {
            loadConversation(AI.conversationId);
        }
    });
</script>
@endsection
