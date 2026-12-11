@extends('layouts.admin')

@section('title', 'MaxLead AI Studio')
@section('header_title', 'MaxLead AI Studio')
@section('header_subtitle', 'Altere qualquer detalhe da página ou da aplicação com um único prompt. Você revisa antes de aplicar.')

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

    /* ------------------------------------------------------------------
       AI Hub 2.0 — tabs, execução, diagnóstico, modelos e logs
       ------------------------------------------------------------------ */
    .ai-hub { display: flex; flex-direction: column; gap: 1rem; }
    .ai-hub-tabs {
        display: flex; align-items: center; gap: 0.3rem; padding: 0.35rem;
        border: 1px solid var(--border-color); border-radius: 14px;
        background: rgba(22,17,13,0.72); overflow-x: auto;
    }
    .ai-hub-tab {
        display: inline-flex; align-items: center; gap: 0.45rem; white-space: nowrap;
        padding: 0.55rem 0.8rem; border-radius: 10px; border: 1px solid transparent;
        background: transparent; color: var(--text-secondary);
        font-family: var(--font-sans); font-size: 0.76rem; font-weight: 600; cursor: pointer;
        transition: var(--transition);
    }
    .ai-hub-tab:hover { color: var(--text-primary); background: rgba(246,239,228,0.045); }
    .ai-hub-tab.active {
        color: #FFF9F0; background: linear-gradient(90deg, rgba(200,121,74,0.18), rgba(200,121,74,0.035));
        border-color: rgba(200,121,74,0.35);
    }
    .ai-hub-tab i { color: var(--accent); font-size: 0.72rem; }
    .ai-hub-pane { display: none; }
    .ai-hub-pane.active { display: block; animation: pageEnter 0.28s ease; }
    .ai-hub-head {
        display: flex; align-items: flex-start; justify-content: space-between;
        gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem;
    }
    .ai-hub-title { font-family: var(--font-display); font-size: 1.75rem; font-weight: 400; color: var(--text-primary); line-height: 1.1; }
    .ai-hub-sub { font-size: 0.78rem; color: var(--text-secondary); max-width: 760px; line-height: 1.55; margin-top: 0.25rem; }
    .ai-hub-actions { display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap; }

    .ai-run-panel {
        margin: 0.75rem 1.15rem 0;
        border: 1px solid rgba(231,178,106,0.22);
        border-radius: 14px;
        background: linear-gradient(165deg, rgba(31,24,18,0.72), rgba(16,12,9,0.82));
        overflow: hidden;
    }
    .ai-run-head {
        display: flex; align-items: center; gap: 0.55rem; flex-wrap: wrap;
        padding: 0.55rem 0.7rem; border-bottom: 1px solid var(--border-color);
        background: rgba(246,239,228,0.025);
    }
    .ai-run-elapsed { margin-left: auto; font-family: var(--font-mono); font-size: 0.66rem; color: var(--text-muted); }
    .ai-run-steps { display: flex; flex-direction: column; padding: 0.35rem 0.55rem 0.55rem; max-height: 240px; overflow-y: auto; }
    .ai-run-step { display: flex; align-items: flex-start; gap: 0.5rem; padding: 0.38rem 0.2rem; border-bottom: 1px solid rgba(235,216,192,0.06); }
    .ai-run-step:last-child { border-bottom: none; }
    .ai-run-step-icon {
        width: 20px; height: 20px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.58rem; flex-shrink: 0; margin-top: 1px;
        background: rgba(246,239,228,0.06); color: var(--text-muted);
    }
    .ai-run-step.done .ai-run-step-icon { background: var(--success-soft); color: var(--success); }
    .ai-run-step.running .ai-run-step-icon { background: var(--accent-soft); color: var(--accent); animation: aiPulse 1s infinite alternate; }
    .ai-run-step.warning .ai-run-step-icon { background: var(--warning-soft); color: var(--warning); }
    .ai-run-step.failed .ai-run-step-icon { background: var(--danger-soft); color: var(--danger); }
    .ai-run-step-copy { flex: 1; min-width: 0; }
    .ai-run-step-copy strong { display: block; font-size: 0.7rem; color: var(--text-primary); font-weight: 600; }
    .ai-run-step-copy span { display: block; font-size: 0.63rem; color: var(--text-muted); line-height: 1.4; margin-top: 1px; }
    .ai-run-step-duration { font-family: var(--font-mono); font-size: 0.56rem; color: var(--text-muted); white-space: nowrap; margin-top: 2px; }

    .ai-split-2 { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr); gap: 0.85rem; align-items: start; }
    .ai-panel {
        border: 1px solid var(--border-color); border-radius: 16px; padding: 1rem;
        background: linear-gradient(165deg, rgba(29,22,17,0.9), rgba(17,13,10,0.96));
        min-width: 0;
    }
    .ai-panel-head { display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; margin-bottom: 0.7rem; }
    .ai-panel-head h4 { font-family: var(--font-display); font-size: 1.15rem; font-weight: 400; color: var(--text-primary); display: flex; align-items: center; gap: 0.4rem; }
    .ai-panel-head h4 i { color: var(--accent); font-size: 0.75rem; }
    .ai-empty { padding: 1.4rem 0.8rem; text-align: center; font-size: 0.72rem; color: var(--text-muted); line-height: 1.6; }

    .ai-health-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 0.6rem; margin-bottom: 0.85rem; }
    .ai-health-card {
        border: 1px solid var(--border-color); border-radius: 12px; padding: 0.7rem 0.75rem;
        background: rgba(246,239,228,0.025); min-width: 0;
    }
    .ai-health-card-head { display: flex; align-items: center; gap: 0.45rem; margin-bottom: 0.35rem; }
    .ai-health-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
    .ai-health-card strong { font-size: 0.72rem; color: var(--text-primary); font-weight: 600; }
    .ai-health-card p { font-size: 0.63rem; color: var(--text-muted); line-height: 1.45; }
    .ai-health-card .ai-health-state { margin-left: auto; font-size: 0.56rem; text-transform: uppercase; letter-spacing: 0.07em; font-weight: 700; }

    .ai-error-list, .ai-log-list { display: flex; flex-direction: column; gap: 0.45rem; max-height: 520px; overflow-y: auto; }
    .ai-error-item {
        display: flex; gap: 0.55rem; padding: 0.55rem 0.6rem; border-radius: 10px;
        border: 1px solid var(--border-color); background: rgba(11,9,7,0.35); cursor: pointer;
    }
    .ai-error-item:hover { border-color: rgba(200,121,74,0.32); }
    .ai-error-item input { margin-top: 2px; }
    .ai-error-copy { min-width: 0; flex: 1; }
    .ai-error-copy strong { display: block; font-size: 0.7rem; color: var(--text-primary); line-height: 1.4; word-break: break-word; }
    .ai-error-copy span { display: block; font-size: 0.6rem; color: var(--text-muted); margin-top: 2px; }
    .ai-error-copy small { display: block; font-family: var(--font-mono); font-size: 0.55rem; color: var(--text-muted); margin-top: 3px; word-break: break-all; }
    .ai-diagnostic-result { display: flex; flex-direction: column; gap: 0.75rem; max-height: 640px; overflow-y: auto; padding-right: 2px; }
    .ai-diag-block { border: 1px solid var(--border-color); border-radius: 12px; padding: 0.85rem 0.95rem; background: rgba(11,9,7,0.42); }
    .ai-diag-block.is-highlight { border-color: rgba(200,121,74,0.42); background: rgba(200,121,74,0.06); }
    .ai-diag-block.is-error { border-color: rgba(239,68,68,0.4); background: rgba(239,68,68,0.07); }
    .ai-diag-head { display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; flex-wrap: wrap; }
    .ai-diag-block strong.ai-diag-label { display: block; font-size: 0.66rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--accent); margin-bottom: 0.45rem; }
    .ai-diag-block p, .ai-diag-prose { font-size: 0.78rem; color: var(--text-primary); line-height: 1.62; margin: 0; word-break: break-word; }
    .ai-diag-prose p { margin: 0 0 0.5rem; }
    .ai-diag-prose p:last-child { margin-bottom: 0; }
    .ai-diag-prose code, .ai-diag-list code { font-family: var(--font-mono); font-size: 0.7rem; padding: 0.08rem 0.34rem; border-radius: 5px; background: rgba(255,255,255,0.08); color: #F2CE8E; }
    .ai-diag-hash { font-family: var(--font-mono); font-size: 0.66rem; padding: 0.06rem 0.32rem; border-radius: 4px; background: rgba(200,121,74,0.18); color: #F5D5B0; margin-right: 4px; }
    .ai-diag-list { margin: 0.25rem 0 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 0.45rem; }
    .ai-diag-list li { display: flex; gap: 0.55rem; align-items: flex-start; font-size: 0.76rem; color: var(--text-secondary); line-height: 1.55; padding: 0.45rem 0.55rem; border-radius: 8px; background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.05); }
    .ai-diag-num { font-family: var(--font-mono); font-size: 0.66rem; font-weight: 700; color: var(--accent); background: rgba(200,121,74,0.14); border-radius: 5px; padding: 0.1rem 0.38rem; flex-shrink: 0; margin-top: 1px; }
    .ai-diag-steps-details summary { cursor: pointer; list-style: none; display: flex; align-items: center; justify-content: space-between; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); font-weight: 700; }
    .ai-diag-steps-details summary::-webkit-details-marker { display: none; }
    .ai-diag-steps-details[open] summary { margin-bottom: 0.55rem; color: var(--accent); }

    /* Seletor customizado de Modelos com Hover Live-Preview */
    .ai-model-picker { position: relative; width: 100%; }
    .ai-model-picker-btn {
        width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
        padding: 0.48rem 0.65rem; border-radius: 9px;
        background: rgba(11,9,7,0.55); border: 1px solid var(--border-color);
        color: var(--text-primary); font-size: 0.74rem; font-weight: 600;
        cursor: pointer; text-align: left; transition: border-color 0.16s ease;
    }
    .ai-model-picker-btn:hover, .ai-model-picker.open .ai-model-picker-btn { border-color: var(--accent); }
    .ai-model-picker-btn span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ai-model-picker-menu {
        display: none; position: absolute; left: 0; right: 0; top: calc(100% + 5px); z-index: 1200;
        background: #141210; border: 1px solid rgba(244,238,228,0.2); border-radius: 11px;
        box-shadow: 0 22px 55px rgba(0,0,0,0.75); overflow: hidden;
    }
    .ai-model-picker.open .ai-model-picker-menu { display: block; }
    .ai-picker-search {
        width: 100%; border: 0; border-bottom: 1px solid rgba(255,255,255,0.08);
        background: rgba(255,255,255,0.03); color: var(--text-primary);
        padding: 0.48rem 0.65rem; font-size: 0.72rem; outline: none;
    }
    .ai-picker-list { max-height: 310px; overflow-y: auto; padding: 0.3rem; }
    .ai-picker-group {
        font-size: 0.58rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;
        color: var(--accent); padding: 0.42rem 0.45rem 0.2rem;
    }
    .ai-picker-item {
        width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 6px;
        padding: 0.4rem 0.5rem; border: 0; border-radius: 7px; background: transparent;
        color: var(--text-secondary); font-size: 0.72rem; text-align: left; cursor: pointer;
        transition: background 0.12s ease, color 0.12s ease;
    }
    .ai-picker-item:hover { background: rgba(244,238,228,0.09); color: #FAF6F0; }
    .ai-picker-item.active { background: rgba(200,121,74,0.18); color: #FAF6F0; font-weight: 600; }
    .ai-picker-name { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ai-picker-hint { font-size: 0.58rem; opacity: 0.5; flex-shrink: 0; }

    .ai-log-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 0.55rem; margin-bottom: 0.85rem; }
    .ai-log-stat { border: 1px solid var(--border-color); border-radius: 12px; padding: 0.65rem 0.75rem; background: rgba(246,239,228,0.025); }
    .ai-log-stat span { display: block; font-size: 0.55rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); font-weight: 700; }
    .ai-log-stat strong { display: block; font-family: var(--font-display); font-size: 1.3rem; font-weight: 400; color: var(--text-primary); margin-top: 0.15rem; line-height: 1; }
    .ai-log-stat small { display: block; font-size: 0.58rem; color: var(--text-muted); margin-top: 0.2rem; }
    .ai-log-entry { border: 1px solid var(--border-color); border-radius: 10px; padding: 0.55rem 0.6rem; background: rgba(11,9,7,0.35); }
    .ai-log-entry summary { list-style: none; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
    .ai-log-entry summary::-webkit-details-marker { display: none; }
    .ai-log-entry summary strong { font-size: 0.68rem; color: var(--text-primary); font-weight: 600; }
    .ai-log-entry summary span { font-size: 0.58rem; color: var(--text-muted); }
    .ai-log-entry .badge { font-size: 0.55rem; }
    .ai-log-detail { margin-top: 0.55rem; padding-top: 0.55rem; border-top: 1px solid var(--border-color); }
    .ai-log-detail .ai-run-step { padding: 0.25rem 0; }
    .ai-log-detail p { font-size: 0.65rem; color: var(--text-muted); line-height: 1.5; word-break: break-word; }

    .ai-model-catalog { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 0.7rem; }
    .ai-model-hub-card {
        display: flex; flex-direction: column; gap: 0.6rem; padding: 0.85rem; border-radius: 14px;
        border: 1px solid var(--border-color); background: linear-gradient(165deg, rgba(31,24,18,0.82), rgba(17,13,10,0.9));
        min-width: 0; transition: var(--transition);
    }
    .ai-model-hub-card:hover { border-color: rgba(200,121,74,0.34); transform: translateY(-2px); }
    .ai-model-hub-icon {
        width: 36px; height: 36px; border-radius: 10px; border: 1px solid; display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.82rem;
    }
    .ai-model-hub-copy strong { display: block; font-size: 0.8rem; color: var(--text-primary); }
    .ai-model-hub-copy > span { display: block; font-size: 0.6rem; color: var(--text-muted); margin-top: 2px; }
    .ai-model-hub-copy p { font-size: 0.66rem; color: var(--text-secondary); line-height: 1.5; margin-top: 0.35rem; min-height: 2.9em; }
    .ai-model-hub-copy code {
        display: block; margin-top: 0.3rem; font-family: var(--font-mono);
        font-size: 0.54rem; color: var(--text-muted); background: transparent;
        padding: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .ai-model-hub-actions { display: flex; align-items: center; gap: 0.3rem; margin-top: auto; padding-top: 0.35rem; border-top: 1px solid var(--border-color); }
    .ai-model-hub-actions .btn { padding: 0.32rem 0.55rem; font-size: 0.64rem; }

    .ai-manual-field { border: 1px solid var(--border-color); border-radius: 10px; padding: 0.7rem; background: rgba(11,9,7,0.35); }
    .ai-manual-field strong { display: block; font-size: 0.72rem; color: var(--text-primary); }
    .ai-manual-field span { display: block; font-size: 0.62rem; color: var(--text-danger, var(--danger)); margin-top: 2px; }
    .ai-manual-field textarea { width: 100%; min-height: 70px; margin-top: 0.4rem; }
    .ai-manual-field select { margin-top: 0.35rem; }

    @media (max-width: 1100px) {
        .ai-split-2 { grid-template-columns: 1fr; }
    }

    /* ------------------------------------------------------------------
       Studio workspace — layout enxuto do AI Studio
       ------------------------------------------------------------------ */
    .studio { display: flex; flex-direction: column; gap: 0.7rem; }
    .studio-nav {
        display: flex; align-items: center; gap: 0.3rem; padding: 0.35rem;
        border: 1px solid var(--border-color); border-radius: 14px;
        background: rgba(22,17,13,0.72); overflow-x: auto;
    }
    .studio-nav-spacer { flex: 1; }
    .studio-new-chat { margin-left: auto; white-space: nowrap; }

    .studio-workspace {
        display: grid;
        grid-template-columns: 300px minmax(0, 1fr);
        height: calc(100vh - 310px);
        min-height: 580px;
        border: 1px solid var(--border-color);
        border-radius: 20px;
        background: linear-gradient(165deg, rgba(23,18,13,0.96), rgba(14,11,8,0.98));
        overflow: hidden;
    }
    .studio-rail {
        display: flex; flex-direction: column; min-width: 0;
        padding: 0.9rem 0.9rem 1rem;
        border-right: 1px solid var(--border-color);
        overflow-y: auto;
        background: rgba(17,13,10,0.55);
    }
    .rail-section { padding: 0.7rem 0; border-bottom: 1px solid rgba(235,216,192,0.08); }
    .rail-section:first-child { padding-top: 0; }
    .rail-label {
        display: flex; align-items: center; gap: 0.35rem;
        font-size: 0.58rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.14em; color: var(--text-muted); margin-bottom: 0.45rem;
    }
    .rail-label i { color: var(--accent); }
    .rail-hint { font-size: 0.62rem; line-height: 1.5; color: var(--text-muted); margin-top: 0.4rem; }
    .rail-actions { display: flex; flex-wrap: wrap; gap: 0.35rem; margin-top: 0.45rem; }
    .rail-actions .btn { padding: 0.32rem 0.55rem; font-size: 0.64rem; }
    .rail-details { border-bottom: 1px solid rgba(235,216,192,0.08); padding: 0.55rem 0; }
    .rail-details:last-child { border-bottom: none; }
    .rail-details summary {
        list-style: none; cursor: pointer; display: flex; align-items: center; gap: 0.45rem;
        font-size: 0.72rem; font-weight: 600; color: var(--text-secondary);
    }
    .rail-details summary::-webkit-details-marker { display: none; }
    .rail-details summary i { color: var(--accent); font-size: 0.66rem; }
    .rail-details[open] summary { color: var(--text-primary); }
    .rail-count {
        margin-left: auto; font-size: 0.56rem; font-weight: 700;
        color: var(--text-muted); background: rgba(246,239,228,0.06);
        border-radius: 999px; padding: 1px 6px;
    }
    .rail-details .ai-files, .rail-details .ai-skills, .rail-details .ai-gaps { margin-top: 0.5rem; }
    .rail-details .ai-files { max-height: 210px; }
    .rail-details .ai-skills { max-height: 230px; }
    .rail-details .ai-gaps { max-height: 210px; }

    .studio-main {
        display: flex; flex-direction: column; min-width: 0; min-height: 0;
        background: rgba(11,9,7,0.35);
    }
    .studio-thread-wrap { flex: 1; display: flex; flex-direction: column; min-height: 0; }
    .studio-main .ai-thread {
        flex: 1; height: auto; min-height: 0; overflow-y: auto;
        padding: 1.1rem 1.2rem 0.5rem;
    }
    .studio-main .ai-empty { margin: auto; }
    .studio-main .ai-empty h3 {
        font-family: var(--font-display); font-size: 1.4rem; font-weight: 400;
        color: var(--text-primary); margin-bottom: 0.4rem;
    }
    .studio-main .ai-empty p { font-size: 0.8rem; line-height: 1.6; }
    .studio-main .ai-run-panel { margin: 0.5rem 1rem 0.5rem; flex-shrink: 0; }
    .studio-main .ai-run-steps { max-height: 170px; }
    .ai-proposals-tray {
        flex-shrink: 0; max-height: 220px; overflow-y: auto;
        padding: 0 1rem 0.35rem;
        display: flex; flex-direction: column; gap: 0.55rem;
    }
    .ai-proposals-tray:empty { display: none; }
    .studio-main .ai-composer { flex-shrink: 0; background: rgba(17,13,10,0.85); }
    .composer-hint { display: flex; flex-direction: column; gap: 0.15rem; }
    .composer-hint #aiModeHint { font-size: 0.64rem; color: var(--text-muted); }
    .studio-main .ai-busy { margin-bottom: 0; }

    .studio-view-head {
        display: flex; align-items: flex-start; justify-content: space-between;
        gap: 1rem; flex-wrap: wrap; margin-bottom: 0.9rem;
    }
    .studio-view-head h3 {
        font-family: var(--font-display); font-size: 1.75rem; font-weight: 400;
        color: var(--text-primary); line-height: 1.1; margin-top: 0.1rem;
    }
    .studio-view-head p { font-size: 0.76rem; line-height: 1.55; color: var(--text-secondary); max-width: 760px; margin-top: 0.2rem; }
    .studio-view-actions { display: flex; gap: 0.4rem; flex-wrap: wrap; }
    .studio-split { display: grid; grid-template-columns: minmax(0,1.1fr) minmax(0,0.9fr); gap: 0.8rem; align-items: start; }
    .studio-panel {
        border: 1px solid var(--border-color); border-radius: 16px; padding: 1rem;
        background: linear-gradient(165deg, rgba(29,22,17,0.9), rgba(17,13,10,0.96));
        min-width: 0;
    }
    .studio-panel-head {
        display: flex; align-items: center; justify-content: space-between;
        gap: 0.6rem; margin-bottom: 0.7rem;
    }
    .studio-panel-head h4 {
        font-family: var(--font-display); font-size: 1.15rem; font-weight: 400;
        color: var(--text-primary); display: flex; align-items: center; gap: 0.4rem;
    }
    .studio-panel-head h4 i { color: var(--accent); font-size: 0.75rem; }
    .studio .ai-model-catalog { grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
    .studio .ai-log-list, .studio .ai-error-list, .studio .ai-diagnostic-result { max-height: 460px; }

    @media (max-width: 1100px) {
        .studio-workspace { grid-template-columns: 1fr; height: auto; min-height: 0; }
        .studio-rail { border-right: none; border-bottom: 1px solid var(--border-color); max-height: 420px; }
        .studio-main { min-height: 620px; }
        .studio-split { grid-template-columns: 1fr; }
    }

    @media (max-width: 1024px) {
        .ai-shell { grid-template-columns: 1fr; }
        .ai-sidebar { position: static; }
        .ai-thread { height: 55vh; }
    }

    /* ---------- Skill picker & modelos por skill ---------- */
    .ai-skill-picker { display: flex; flex-direction: column; gap: 0.6rem; }
    .ai-skill-picker-head {
        display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
    }
    .ai-skill-picker-head strong { font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-secondary); }
    .ai-skill-search {
        width: 100%; height: 34px; border-radius: 8px; border: 1px solid var(--border-color);
        background: rgba(9,7,5,0.5); color: var(--text-primary); padding: 0 0.6rem; font-size: 0.72rem;
    }
    .ai-skill-groups { display: flex; flex-direction: column; gap: 0.7rem; max-height: 360px; overflow-y: auto; padding-right: 2px; }
    .ai-skill-group-title { font-size: 0.54rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.28rem; }
    .ai-skill-card {
        display: flex; gap: 0.55rem; align-items: flex-start; width: 100%; text-align: left;
        padding: 0.55rem 0.6rem; border-radius: 11px; border: 1px solid var(--border-color);
        background: rgba(246,239,228,0.02); cursor: pointer; transition: var(--transition);
    }
    .ai-skill-card:hover { border-color: rgba(231,178,106,0.35); background: rgba(200,121,74,0.06); }
    .ai-skill-card.active { border-color: rgba(200,121,74,0.6); background: rgba(200,121,74,0.12); box-shadow: inset 0 0 0 1px rgba(200,121,74,0.12); }
    .ai-skill-card-icon {
        width: 28px; height: 28px; flex: 0 0 28px; display: inline-flex; align-items: center; justify-content: center;
        border-radius: 8px; background: rgba(200,121,74,0.12); color: var(--accent); font-size: 0.72rem;
    }
    .ai-skill-card-copy { min-width: 0; flex: 1; }
    .ai-skill-card-copy strong { display: block; font-size: 0.74rem; color: var(--text-primary); line-height: 1.25; }
    .ai-skill-card-copy span { display: block; font-size: 0.62rem; color: var(--text-muted); line-height: 1.4; margin-top: 0.1rem; }
    .ai-skill-card-meta { display: flex; gap: 0.25rem; flex-wrap: wrap; margin-top: 0.28rem; }
    .ai-skill-card-meta em {
        font-style: normal; font-size: 0.5rem; letter-spacing: 0.06em; text-transform: uppercase;
        padding: 0.1rem 0.35rem; border-radius: 999px; border: 1px solid var(--border-color); color: var(--text-muted);
    }
    .ai-skill-card-check { color: var(--accent); font-size: 0.7rem; opacity: 0; margin-top: 0.2rem; }
    .ai-skill-card.active .ai-skill-card-check { opacity: 1; }
    .ai-skill-models { display: flex; flex-wrap: wrap; gap: 0.3rem; margin-top: 0.1rem; }
    .ai-skill-model {
        display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.25rem 0.5rem; border-radius: 999px;
        border: 1px solid var(--border-color); background: rgba(246,239,228,0.03); color: var(--text-secondary);
        font-size: 0.62rem; cursor: pointer; transition: var(--transition);
    }
    .ai-skill-model:hover { color: var(--text-primary); border-color: rgba(231,178,106,0.4); }
    .ai-skill-model.active { background: var(--primary-soft); border-color: rgba(200,121,74,0.55); color: #FFF9F0; }
    .ai-skill-model i { font-size: 0.55rem; color: var(--accent); }
    .ai-skill-empty { font-size: 0.66rem; color: var(--text-muted); line-height: 1.5; }
    .ai-model-group-label {
        grid-column: 1 / -1; font-size: 0.54rem; letter-spacing: 0.16em; text-transform: uppercase;
        color: var(--accent); display: flex; align-items: center; gap: 0.5rem; margin: 0.2rem 0 0.1rem;
    }
    .ai-model-group-label::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg, var(--border-color), transparent); }
    .ai-model-option[data-skill] .ai-model-option-cat { color: var(--accent); }
    .ai-saved-model {
        display: flex; align-items: center; gap: 0.7rem; padding: 0.7rem 0.8rem; border-radius: 12px;
        border: 1px solid rgba(134,176,138,0.35); background: rgba(134,176,138,0.08); margin-top: 0.6rem;
    }
    .ai-saved-model i { color: var(--success); }
    .ai-saved-model strong { display: block; font-size: 0.78rem; color: var(--text-primary); }
    .ai-saved-model span { display: block; font-size: 0.65rem; color: var(--text-secondary); }
    .ai-composer-skills {
        display: flex; align-items: center; gap: 0.35rem; flex-wrap: wrap;
        padding: 0.55rem 0.9rem 0.1rem; border-bottom: 1px solid var(--border-color);
    }
    .ai-composer-skill {
        display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.45rem;
        border-radius: 999px; border: 1px solid rgba(200,121,74,0.35); background: rgba(200,121,74,0.10);
        color: var(--accent); font-size: 0.56rem; letter-spacing: 0.04em;
    }
    .ai-composer-skill i { font-size: 0.5rem; }
    .ai-composer-model {
        display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.45rem;
        border-radius: 999px; border: 1px solid var(--border-color); background: rgba(246,239,228,0.03);
        color: var(--text-secondary); font-size: 0.56rem;
    }
    .ai-composer-model i { color: var(--accent); font-size: 0.5rem; }

    /* ---------- Fluxo Guiado em Steps (Clean-up do AI Studio) ---------- */
    .ai-stepper {
        display: flex; align-items: center; gap: 0.35rem;
        padding: 0.45rem 0.55rem; border-radius: 10px;
        background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.07);
        margin-bottom: 0.25rem;
    }
    .ai-stepper-item {
        flex: 1; display: flex; align-items: center; gap: 0.35rem;
        font-size: 0.62rem; font-weight: 600; color: var(--text-muted); min-width: 0;
    }
    .ai-stepper-dot {
        width: 18px; height: 18px; border-radius: 999px; flex-shrink: 0;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.58rem; font-weight: 700;
        background: rgba(255,255,255,0.06); color: var(--text-muted);
        border: 1px solid rgba(255,255,255,0.12);
    }
    .ai-stepper-item.is-done { color: var(--text-primary); }
    .ai-stepper-item.is-done .ai-stepper-dot {
        background: rgba(52,211,153,0.18); border-color: rgba(52,211,153,0.45); color: #6EE7B7;
    }
    .ai-stepper-item.is-active { color: #FAF6F0; }
    .ai-stepper-item.is-active .ai-stepper-dot {
        background: rgba(200,121,74,0.22); border-color: rgba(200,121,74,0.55); color: var(--accent);
    }
    .ai-step-card {
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        padding: 0.72rem 0.75rem;
        background: rgba(255,255,255,0.018);
        display: flex; flex-direction: column; gap: 0.5rem;
    }
    .ai-step-card.is-warning {
        border-color: rgba(245,158,11,0.38);
        background: rgba(245,158,11,0.04);
    }
    .ai-step-head {
        display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
    }
    .ai-step-title {
        display: flex; align-items: center; gap: 0.45rem;
        font-size: 0.72rem; font-weight: 700; color: #FAF6F0;
    }
    .ai-step-badge {
        font-size: 0.56rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
        padding: 0.14rem 0.42rem; border-radius: 999px;
        background: rgba(255,255,255,0.06); color: var(--text-muted);
    }
    .ai-step-badge.is-ok { background: rgba(52,211,153,0.15); color: #6EE7B7; }
    .ai-step-badge.is-warn { background: rgba(245,158,11,0.16); color: #FCD34D; }
    .ai-quick-help {
        display: flex; flex-direction: column; gap: 0.35rem;
    }
    .ai-quick-help-btn {
        width: 100%; display: flex; align-items: center; gap: 0.45rem;
        padding: 0.44rem 0.58rem; border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.025);
        color: var(--text-secondary); font-size: 0.7rem; font-weight: 500;
        text-align: left; cursor: pointer; transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .ai-quick-help-btn:hover {
        background: rgba(200,121,74,0.12); border-color: rgba(200,121,74,0.4); color: #FAF6F0;
    }
    .ai-quick-help-btn i { color: var(--accent); font-size: 0.68rem; width: 14px; text-align: center; }
    .ai-advanced-drawer {
        border: 1px dashed rgba(255,255,255,0.12);
        border-radius: 11px; padding: 0.5rem 0.65rem;
        background: rgba(255,255,255,0.01);
    }
    .ai-advanced-drawer > summary {
        cursor: pointer; list-style: none;
        display: flex; align-items: center; justify-content: space-between;
        font-size: 0.68rem; font-weight: 700; color: var(--text-muted);
        letter-spacing: 0.04em;
    }
    .ai-advanced-drawer > summary::-webkit-details-marker { display: none; }
    .ai-advanced-drawer[open] > summary { color: #FAF6F0; margin-bottom: 0.55rem; }
    .ai-advanced-body { display: flex; flex-direction: column; gap: 0.55rem; }
    .ai-context-banner {
        display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; flex-wrap: wrap;
        padding: 0.52rem 1rem; border-bottom: 1px solid var(--border-color);
        background: rgba(255,255,255,0.02); font-size: 0.72rem; color: var(--text-secondary);
        flex-shrink: 0;
    }
    .ai-context-banner.is-warn {
        background: rgba(245,158,11,0.07); border-bottom-color: rgba(245,158,11,0.28); color: #FDE68A;
    }
    .ai-context-pills { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
    .ai-context-pill {
        display: inline-flex; align-items: center; gap: 0.35rem;
        padding: 0.18rem 0.5rem; border-radius: 999px;
        background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.09);
        font-size: 0.66rem; color: #FAF6F0; font-weight: 600;
    }
    .ai-context-pill i { color: var(--accent); font-size: 0.6rem; }

    /* Modal de Preview Interativo (Desktop / Tablet / Mobile) */
    .ai-preview-modal-box {
        width: min(94vw, 1380px);
        max-width: 94vw !important;
        height: 90vh;
        padding: 0 !important;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #0D0D10;
        border: 1px solid rgba(244,238,228,0.18);
    }
    .ai-pm-bar {
        display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;
        padding: 0.65rem 0.95rem;
        border-bottom: 1px solid rgba(255,255,255,0.09);
        background: rgba(255,255,255,0.025);
        flex-shrink: 0;
    }
    .ai-pm-title {
        display: flex; align-items: center; gap: 0.55rem; min-width: 0;
    }
    .ai-pm-title strong {
        font-size: 0.86rem; color: #FAF6F0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .ai-pm-vp {
        display: inline-flex; gap: 2px; padding: 2px; border-radius: 7px;
        background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);
    }
    .ai-pm-vp button {
        border: 0; background: transparent; color: rgba(235,228,218,0.6);
        font-size: 0.7rem; font-weight: 600; padding: 0.25rem 0.6rem; border-radius: 5px;
        cursor: pointer; display: inline-flex; align-items: center; gap: 5px;
    }
    .ai-pm-vp button.active { background: #FAF6F0; color: #111113; }
    .ai-pm-stage {
        flex: 1; background: #070709; display: flex; justify-content: center; align-items: stretch;
        overflow: hidden; padding: 0; transition: padding 0.18s ease;
    }
    .ai-pm-stage.vp-tablet, .ai-pm-stage.vp-mobile { padding: 14px 12px; }
    .ai-pm-iframe {
        width: 100%; height: 100%; border: 0; background: #FFFFFF;
        transition: width 0.2s ease, border-radius 0.2s ease;
    }
    .ai-pm-stage.vp-tablet .ai-pm-iframe { width: 768px; border-radius: 14px; box-shadow: 0 24px 60px rgba(0,0,0,0.65); }
    .ai-pm-stage.vp-mobile .ai-pm-iframe { width: 390px; border-radius: 22px; box-shadow: 0 24px 60px rgba(0,0,0,0.7); }

    /* Mini-preview ao vivo dentro do Passo 2 */
    .ai-live-thumb {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 9px;
        overflow: hidden;
        background: #08080A;
        border: 1px solid rgba(255,255,255,0.1);
        cursor: pointer;
    }
    .ai-live-thumb-iframe {
        position: absolute;
        top: 0; left: 0;
        width: 1280px; height: 800px;
        border: 0;
        background: #FFFFFF;
        transform-origin: top left;
        pointer-events: none;
    }
    .ai-live-thumb-cta {
        position: absolute; inset: 0;
        display: flex; align-items: flex-end; justify-content: space-between;
        padding: 0.45rem 0.55rem;
        background: linear-gradient(180deg, transparent 48%, rgba(0,0,0,0.78) 100%);
        color: #FAF6F0;
        font-size: 0.66rem; font-weight: 600;
        transition: background 0.18s ease;
    }
    .ai-live-thumb:hover .ai-live-thumb-cta {
        background: linear-gradient(180deg, rgba(0,0,0,0.12) 20%, rgba(0,0,0,0.85) 100%);
    }
    .ai-live-thumb-pill {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 0.18rem 0.48rem; border-radius: 999px;
        background: rgba(244,238,228,0.16); backdrop-filter: blur(6px);
        border: 1px solid rgba(244,238,228,0.28);
        font-size: 0.62rem;
    }
    .ai-pm-nav {
        display: inline-flex; align-items: center; gap: 3px;
    }
    .ai-pm-nav button {
        width: 26px; height: 26px; border-radius: 6px;
        border: 1px solid rgba(255,255,255,0.14); background: rgba(255,255,255,0.04);
        color: #FAF6F0; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.68rem;
    }
    .ai-pm-nav button:hover { background: rgba(255,255,255,0.12); }
</style>
@endsection

@section('content')
<div class="studio">
    <nav class="studio-nav" aria-label="Áreas do AI Studio">
        <button type="button" class="ai-hub-tab active" data-hub="chat" onclick="setHub('chat')">
            <i class="fas fa-comments"></i><span>Assistente</span>
        </button>
        @if($isAdmin)
            <button type="button" class="ai-hub-tab" data-hub="diagnostics" onclick="setHub('diagnostics')">
                <i class="fas fa-stethoscope"></i><span>Diagnóstico</span>
            </button>
        @endif
        <button type="button" class="ai-hub-tab" data-hub="models" onclick="setHub('models')">
            <i class="fas fa-layer-group"></i><span>Modelos</span>
        </button>
        <button type="button" class="ai-hub-tab" data-hub="logs" onclick="setHub('logs')">
            <i class="fas fa-chart-line"></i><span>Logs & custos</span>
        </button>
        <span class="studio-nav-spacer"></span>
        <button type="button" class="btn btn-ghost btn-sm studio-new-chat" onclick="newConversation()">
            <i class="fas fa-plus"></i> Nova conversa
        </button>
    </nav>

    <div id="hubPaneChat" class="ai-hub-pane active">
        <div class="studio-workspace">
            <aside class="studio-rail">
                {{-- Barra de progresso guiada em 3 passos --}}
                <div class="ai-stepper" aria-label="Etapas do fluxo guiado">
                    <div class="ai-stepper-item is-active" id="wizStep1">
                        <span class="ai-stepper-dot">1</span><span>Alvo</span>
                    </div>
                    <div class="ai-stepper-item" id="wizStep2">
                        <span class="ai-stepper-dot">2</span><span>Estilo</span>
                    </div>
                    <div class="ai-stepper-item" id="wizStep3">
                        <span class="ai-stepper-dot">3</span><span>Chat IA</span>
                    </div>
                </div>

                {{-- PASSO 1: O que editar (Alvo) --}}
                <div class="ai-step-card" id="stepCard1">
                    <div class="ai-step-head">
                        <div class="ai-step-title">
                            <span class="ai-stepper-dot" style="width:19px;height:19px;">1</span>
                            <span>Escolha o que editar</span>
                        </div>
                        <span class="ai-step-badge" id="stepBadge1">Pendente</span>
                    </div>

                    <div class="ai-mode-switch">
                        <button type="button" class="ai-mode-btn active" id="modePage" onclick="setMode('page')">
                            <i class="fas fa-file-lines"></i> Página
                        </button>
                        <button type="button" class="ai-mode-btn" id="modeApp" onclick="setMode('app')" {{ $isAdmin ? '' : 'disabled title="Somente administradores"' }}>
                            <i class="fas fa-code"></i> Código
                        </button>
                    </div>

                    <div id="pageSelectorSection" style="display:flex; flex-direction:column; gap:0.45rem;">
                        <select id="pageSelect" class="form-select" onchange="setPage(this.value)">
                            <option value="">Selecione uma página do cliente...</option>
                            @foreach($pageOptions as $page)
                                <option value="{{ $page['id'] }}">{{ $page['name'] }} · {{ $page['template_name'] }}</option>
                            @endforeach
                        </select>
                        <div class="rail-actions">
                            <a href="#" id="pagePreviewLink" target="_blank" class="btn btn-ghost btn-sm" style="display:none;" onclick="event.preventDefault(); openCurrentPagePreviewModal();">
                                <i class="fas fa-eye"></i> Preview
                            </a>
                            <a href="#" id="oldSiteLink" target="_blank" class="btn btn-ghost btn-sm" style="display:none;">
                                <i class="fas fa-globe"></i> Site antigo
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm" id="saveTemplateBtn" style="display:none;" onclick="saveCurrentPageAsTemplate()" title="Salvar como modelo reutilizável">
                                <i class="fas fa-bookmark"></i> Salvar
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" id="editTemplateBtn" style="display:none;" onclick="editTemplateFile()" title="Editar código Blade do template">
                                <i class="fas fa-code"></i> Blade
                            </button>
                        </div>
                    </div>
                </div>

                {{-- PASSO 2: Estilo Visual (Modelo do site com hover preview) --}}
                <div class="ai-step-card" id="modelSection">
                    <div class="ai-step-head">
                        <div class="ai-step-title">
                            <span class="ai-stepper-dot" style="width:19px;height:19px;">2</span>
                            <span>Modelo do site</span>
                        </div>
                        <span class="ai-step-badge is-ok" id="stepBadge2">Pronto</span>
                    </div>
                    @php
                        $pickerOfficialSlugs = [
                            'estilo-editorial',
                            'estilo-cinematografico',
                            'estilo-scroll-craft',
                            'estilo-mouse-scrub',
                            'estilo-motionsites',
                            'estilo-gsap',
                        ];
                        $pickerOfficial = [];
                        $pickerCustom = [];
                        $pickerLegacy = [];
                        foreach ($pickerOfficialSlugs as $oSlug) {
                            if (isset($templates[$oSlug])) {
                                $pickerOfficial[$oSlug] = $templates[$oSlug];
                            }
                        }
                        foreach ($templates as $tKey => $tItem) {
                            if (isset($pickerOfficial[$tKey])) continue;
                            if (! empty($tItem['custom'])) {
                                $pickerCustom[$tKey] = $tItem;
                            } else {
                                $pickerLegacy[$tKey] = $tItem;
                            }
                        }
                    @endphp
                    <div class="ai-model-picker" id="aiModelPicker">
                        <button type="button" class="ai-model-picker-btn" id="aiModelPickerBtn" onclick="toggleModelPicker(event)">
                            <span id="aiModelPickerLabel">Selecionar modelo...</span>
                            <i class="fas fa-chevron-down" style="font-size:0.65rem; opacity:0.65;"></i>
                        </button>
                        <div class="ai-model-picker-menu" id="aiModelPickerMenu">
                            <input type="text" class="ai-picker-search" id="aiModelPickerSearch" placeholder="Filtrar modelos (passe o mouse p/ preview)..." oninput="filterModelPicker(this.value)">
                            <div class="ai-picker-list" id="aiModelPickerList">
                                @if(count($pickerOfficial) > 0)
                                    <div class="ai-picker-group">6 Estilos Oficiais (Padrão)</div>
                                    @foreach($pickerOfficial as $key => $tpl)
                                        <button type="button" class="ai-picker-item"
                                                data-slug="{{ $key }}"
                                                data-search="{{ mb_strtolower(($tpl['name'] ?? '').' '.$key.' '.($tpl['badge'] ?? ''), 'UTF-8') }}"
                                                data-hover-preview-url="{{ route('admin.page-generator.mockup', $key) }}"
                                                data-preview-name="{{ $tpl['name'] }}"
                                                onclick="chooseModelFromPicker('{{ $key }}')">
                                            <span class="ai-picker-name">{{ $tpl['name'] }}</span>
                                            <span class="ai-picker-hint"><i class="fas fa-eye"></i></span>
                                        </button>
                                    @endforeach
                                @endif
                                @if(count($pickerCustom) > 0)
                                    <div class="ai-picker-group">Personalizados ({{ count($pickerCustom) }})</div>
                                    @foreach($pickerCustom as $key => $tpl)
                                        <button type="button" class="ai-picker-item"
                                                data-slug="{{ $key }}"
                                                data-search="{{ mb_strtolower(($tpl['name'] ?? '').' '.$key.' '.($tpl['badge'] ?? ''), 'UTF-8') }}"
                                                data-hover-preview-url="{{ route('admin.page-generator.mockup', $key) }}"
                                                data-preview-name="{{ $tpl['name'] }}"
                                                onclick="chooseModelFromPicker('{{ $key }}')">
                                            <span class="ai-picker-name">{{ $tpl['name'] }}</span>
                                            <span class="ai-picker-hint"><i class="fas fa-eye"></i></span>
                                        </button>
                                    @endforeach
                                @endif
                                @if(count($pickerLegacy) > 0)
                                    <div class="ai-picker-group">Outros / Legados ({{ count($pickerLegacy) }})</div>
                                    @foreach($pickerLegacy as $key => $tpl)
                                        <button type="button" class="ai-picker-item"
                                                data-slug="{{ $key }}"
                                                data-search="{{ mb_strtolower(($tpl['name'] ?? '').' '.$key.' '.($tpl['badge'] ?? ''), 'UTF-8') }}"
                                                data-hover-preview-url="{{ route('admin.page-generator.mockup', $key) }}"
                                                data-preview-name="{{ $tpl['name'] }}"
                                                onclick="chooseModelFromPicker('{{ $key }}')">
                                            <span class="ai-picker-name">{{ $tpl['name'] }}</span>
                                            <span class="ai-picker-hint"><i class="fas fa-eye"></i></span>
                                        </button>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <select id="modelSelect" class="form-select" style="display:none;" onchange="setModel(this.value)">
                        @foreach($templates as $key => $tpl)
                            <option value="{{ $key }}"
                                data-name="{{ $tpl['name'] }}"
                                data-badge="{{ $tpl['badge'] ?? '' }}"
                                data-description="{{ $tpl['description'] ?? '' }}"
                                data-skill="{{ $tpl['skill'] ?? '' }}"
                                data-custom="{{ !empty($tpl['custom']) ? '1' : '0' }}"
                                data-cinematic="{{ $key === 'template-cinematic' ? '1' : '0' }}">
                                {{ $tpl['name'] }}{{ !empty($tpl['badge']) ? ' · '.$tpl['badge'] : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="ai-model-card" id="modelInfo" style="display:none;"></div>
                    <div class="ai-live-thumb" id="aiLiveThumb" onclick="openSelectedModelPreviewModal()" title="Clique para abrir em tela cheia (Desktop / Tablet / Mobile)">
                        <iframe id="aiLiveThumbIframe" class="ai-live-thumb-iframe" title="Preview ao vivo do estilo selecionado" tabindex="-1"></iframe>
                        <div class="ai-live-thumb-cta">
                            <span id="aiLiveThumbLabel">Preview ao vivo</span>
                            <span class="ai-live-thumb-pill"><i class="fas fa-expand"></i> Expandir</span>
                        </div>
                    </div>
                    <div class="rail-actions">
                        @if($isAdmin)
                            <button type="button" class="btn btn-primary btn-sm" id="applyModelBtn" onclick="applyModel()" style="flex:1; justify-content:center;">
                                <i class="fas fa-check"></i> Aplicar estilo
                            </button>
                        @endif
                        <a href="{{ route('admin.ai-studio.models-compare', ['cols' => 2]) }}" class="btn btn-secondary btn-sm" title="Comparar os 6 estilos lado a lado">
                            <i class="fas fa-columns"></i> Comparar
                        </a>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="openModelModal()" title="Abrir catálogo completo">
                            <i class="fas fa-layer-group"></i>
                        </button>
                    </div>
                    <div id="cinePromptBox" class="ai-cine-prompt" style="display:none;">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:0.4rem; margin-bottom:0.35rem;">
                            <strong style="font-size:0.68rem; color:#F2CE8E;"><i class="fas fa-film"></i> Prompt cinematográfico</strong>
                            <button type="button" class="btn btn-secondary btn-sm" style="padding:0.16rem 0.4rem; font-size:0.6rem;" onclick="copyCinePrompt()">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                        <div id="cinePromptText" class="ai-cine-prompt-text"></div>
                        <button type="button" class="btn btn-primary btn-sm" style="width:100%; justify-content:center; margin-top:0.4rem;" onclick="useCinePrompt()">
                            <i class="fas fa-paper-plane"></i> Usar no chat
                        </button>
                    </div>
                </div>

                {{-- PASSO 3: Pedir à IA / Suporte rápido ao operador --}}
                <div class="ai-step-card" id="stepCard3">
                    <div class="ai-step-head">
                        <div class="ai-step-title">
                            <span class="ai-stepper-dot" style="width:19px;height:19px;">3</span>
                            <span>Ações &amp; Suporte IA</span>
                        </div>
                        <span class="ai-step-badge is-ok">Chat pronto</span>
                    </div>
                    <div class="ai-quick-help">
                        <button type="button" class="ai-quick-help-btn" onclick="askAiOperatorHelp('Me oriente passo a passo: o que devo ajustar primeiro nesta página para deixá-la pronta para apresentar ao cliente?')">
                            <i class="fas fa-life-ring"></i><span>Pedir auxílio ao assistente IA</span>
                        </button>
                        <button type="button" class="ai-quick-help-btn" onclick="askAiOperatorHelp('Aplique o playbook do setor nesta página revisando clareza, copy e compliance.')">
                            <i class="fas fa-wand-magic-sparkles"></i><span>Aplicar playbook do setor</span>
                        </button>
                        <button type="button" class="ai-quick-help-btn" onclick="askAiOperatorHelp('Qual dos 6 Estilos Oficiais combina mais com este nicho e por quê?')">
                            <i class="fas fa-palette"></i><span>Recomendar melhor estilo</span>
                        </button>
                    </div>
                </div>

                {{-- OPÇÕES AVANÇADAS (recolhidas por padrão para zero poluição visual) --}}
                <details class="ai-advanced-drawer" id="aiAdvancedDrawer">
                    <summary>
                        <span><i class="fas fa-sliders" style="margin-right:5px; color:var(--accent);"></i> Opções avançadas &amp; Histórico</span>
                        <i class="fas fa-chevron-down" style="font-size:0.62rem;"></i>
                    </summary>
                    <div class="ai-advanced-body">
                        <details class="rail-details" id="skillsSection">
                            <summary><i class="fas fa-book-open"></i> Skill de criação <span id="skillCount" class="rail-count">0</span></summary>
                            <div class="ai-skill-picker" style="margin-top:0.45rem;">
                                <input type="text" id="skillFilter" class="ai-skill-search" placeholder="Buscar skill..." oninput="renderSkills(this.value)" autocomplete="off">
                                <div id="skillModelsBox" style="display:none;">
                                    <span class="rail-label" style="display:block; margin:0.15rem 0 0.35rem;">Modelos desta skill</span>
                                    <div class="ai-skill-models" id="skillModelChips"></div>
                                    @if($isAdmin)
                                        <button type="button" class="btn btn-secondary btn-sm" style="width:100%; justify-content:center; margin-top:0.45rem;" id="skillCreateModelBtn" onclick="createModelFromSkill()">
                                            <i class="fas fa-clone"></i> Gerar novo modelo da skill
                                        </button>
                                    @endif
                                </div>
                                <div class="ai-skill-groups" id="skillList"></div>
                            </div>
                        </details>

                        <details class="rail-details" id="videoSection">
                            <summary><i class="fas fa-film"></i> Mídia da abertura</summary>
                            <select id="videoModelSelect" class="form-select" onchange="setVideoModel(this.value)">
                                @foreach($videoOptions as $option)
                                    <option value="{{ $option['key'] }}">{{ $option['label'] }} — R$ {{ number_format((float) ($option['estimated_cost_brl'] ?? 0), 2, ',', '.') }}</option>
                                @endforeach
                            </select>
                            <div class="ai-model-card" id="videoModelInfo" style="margin-top:0.45rem;"></div>
                            <button type="button" class="btn btn-secondary btn-sm" style="width:100%; justify-content:center; margin-top:0.45rem;" onclick="openVideoModal()">
                                <i class="fas fa-circle-info"></i> Ver modelos e custos
                            </button>
                        </details>

                        <details class="rail-details" id="filesSection" style="display:none;">
                            <summary><i class="fas fa-code"></i> Arquivos no contexto <span id="fileCount" class="rail-count">0</span></summary>
                            <input type="text" id="fileFilter" class="form-control" placeholder="Filtrar arquivos..." oninput="renderFiles()" style="margin-bottom:0.45rem;">
                            <div class="ai-files" id="fileList"></div>
                        </details>

                        <details class="rail-details" id="gapsSection">
                            <summary><i class="fas fa-circle-exclamation"></i> Dados faltantes <span id="gapScore" class="rail-count">—</span></summary>
                            <div class="ai-gaps" id="gapList"></div>
                            <div class="rail-actions">
                                <button type="button" class="btn btn-secondary btn-sm" id="gapFillBtn" onclick="openGapModal()" disabled>
                                    <i class="fas fa-pen"></i> Preencher
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" id="gapAskBtn" onclick="askAboutGaps()" disabled>
                                    <i class="fas fa-comment-dots"></i> Perguntar
                                </button>
                            </div>
                        </details>

                        <details class="rail-details" id="kitSection">
                            <summary><i class="fas fa-box-open"></i> Kit de mídia do setor</summary>
                            <div id="kitInfo" style="font-size:0.68rem; color:var(--text-muted); line-height:1.5;">Selecione uma página.</div>
                            <div class="rail-actions">
                                <button type="button" class="btn btn-primary btn-sm" id="kitApplyBtn" onclick="applyKitPage()" disabled>
                                    <i class="fas fa-box-open"></i> Reutilizar (R$ 0)
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" id="kitSaveBtn" onclick="saveKitPage()" disabled>
                                    <i class="fas fa-floppy-disk"></i> Salvar kit
                                </button>
                            </div>
                        </details>

                        <details class="rail-details" id="modelHistorySection">
                            <summary><i class="fas fa-layer-group"></i> Histórico de modelos <span id="modelHistoryCount" class="rail-count">{{ count($modelHistory ?? []) }}</span></summary>
                            <div class="ai-conv-list" id="modelHistoryList" style="margin-top:0.45rem;">
                                @forelse(($modelHistory ?? []) as $mh)
                                    <div class="ai-conv ai-model-hist-item"
                                         data-slug="{{ $mh['slug'] }}"
                                         data-hover-preview-url="{{ $mh['page_url'] ?? $mh['preview_url'] }}"
                                         data-preview-name="{{ $mh['name'] }}"
                                         onclick="openHistoryModelModal('{{ $mh['slug'] }}', {{ $mh['page_id'] ? (int) $mh['page_id'] : 'null' }}, @js($mh['page_url'] ?? $mh['preview_url']), @js($mh['name']), @js($mh['kind_label']))">
                                        <div style="min-width:0; flex:1;">
                                            <span class="ai-conv-title" style="display:block;">{{ $mh['name'] }}</span>
                                            <small style="display:block; font-size:0.56rem; color:var(--text-muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $mh['context'] }}@if(!empty($mh['when'])) · {{ $mh['when'] }}@endif</small>
                                        </div>
                                        <span class="badge {{ $mh['kind'] === 'saved' ? 'badge-success' : 'badge-neutral' }}" style="font-size:0.52rem; flex-shrink:0;">{{ $mh['kind_label'] }}</span>
                                        <i class="fas fa-eye" style="font-size:0.65rem; color:var(--accent); opacity:0.85;" title="Abrir preview na modal"></i>
                                    </div>
                                @empty
                                    <div class="rail-hint">Nenhum modelo usado ainda.</div>
                                @endforelse
                            </div>
                        </details>

                        <details class="rail-details">
                            <summary><i class="fas fa-clock-rotate-left"></i> Histórico de conversas</summary>
                            <div class="ai-conv-list" id="conversationList" style="margin-top:0.45rem;">
                                @forelse($conversations as $conv)
                                    <div class="ai-conv" data-conv="{{ $conv->id }}" onclick="loadConversation({{ $conv->id }})">
                                        <span class="ai-conv-title">{{ $conv->title ?: 'Conversa #'.$conv->id }}</span>
                                        <span class="badge badge-neutral" style="font-size:0.52rem;">{{ $conv->mode === 'app' ? 'Código' : 'Conteúdo' }}</span>
                                    </div>
                                @empty
                                    <div class="rail-hint">Nenhuma conversa ainda.</div>
                                @endforelse
                            </div>
                        </details>
                    </div>
                </details>
            </aside>

            <main class="studio-main">
                {{-- Barra de contexto ao vivo (evita erros de alvo vazio) --}}
                <div class="ai-context-banner" id="aiContextBanner">
                    <div class="ai-context-pills">
                        <span class="ai-context-pill" id="ctxTargetPill"><i class="fas fa-file-lines"></i> Selecione uma página no Passo 1</span>
                        <span class="ai-context-pill" id="ctxModelPill"><i class="fas fa-layer-group"></i> Modelo</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:5px; flex-wrap:wrap;">
                        <button type="button" class="btn btn-secondary btn-sm" id="ctxPreviewBtn" style="font-size:0.68rem;" onclick="openCurrentPagePreviewModal()" title="Abrir preview da página gerada em tela cheia">
                            <i class="fas fa-eye"></i> Ver página
                        </button>
                        <button type="button" class="btn btn-ghost btn-sm" style="font-size:0.68rem;" onclick="openModelHistoryShortcut()" title="Abrir Histórico de modelos">
                            <i class="fas fa-clock-rotate-left"></i> Histórico
                        </button>
                        <button type="button" class="btn btn-ghost btn-sm" style="font-size:0.68rem;" onclick="askAiOperatorHelp('Preciso de suporte para usar o AI Studio nesta página. O que você recomenda fazer agora?')">
                            <i class="fas fa-headset"></i> Ajuda IA
                        </button>
                    </div>
                </div>

                <div class="studio-thread-wrap">
                    <div class="ai-thread" id="aiThread">
                        <div class="ai-empty" id="aiEmpty">
                            <div class="ai-empty-icon"><i class="fas fa-wand-magic-sparkles"></i></div>
                            <h3>Passo 3 · Converse com o Assistente IA</h3>
                            <p>Escolha a página (Passo 1) e o estilo visual (Passo 2), depois peça qualquer ajuste de copy, layout ou tire dúvidas operacionais aqui.</p>
                            <div class="ai-chips" style="justify-content:center; margin-top:0.9rem;">
                                <button type="button" class="ai-chip" onclick="useSuggestion(this)">Aplique o playbook do setor nesta página</button>
                                <button type="button" class="ai-chip" onclick="useSuggestion(this)">Revise ortografia e clareza mantendo o tamanho</button>
                                <button type="button" class="ai-chip" onclick="useSuggestion(this)">Me ajude a escolher o melhor estilo para este cliente</button>
                            </div>
                        </div>
                    </div>

                    <div id="aiRunPanel" class="ai-run-panel" style="display:none;">
                        <div class="ai-run-head">
                            <span class="rail-label" style="margin:0;"><i class="fas fa-route" style="color:var(--accent);"></i> Execução</span>
                            <span id="aiRunStatus" class="badge badge-info">aguardando</span>
                            <span id="aiRunCost" class="badge badge-neutral">R$ 0,0000</span>
                            <span id="aiRunElapsed" class="ai-run-elapsed">0s</span>
                        </div>
                        <div id="aiRunSteps" class="ai-run-steps"></div>
                    </div>

                    <div id="aiProposals" class="ai-proposals-tray"></div>
                </div>

                <div class="ai-composer">
                    <div class="ai-composer-skills" id="aiComposerSkills"></div>
                    <textarea id="aiPrompt" placeholder="Descreva o que precisa ajustar..." onkeydown="composerKeydown(event)"></textarea>
                    <div class="ai-composer-bar">
                        <div class="composer-hint">
                            <span class="ai-busy" id="aiBusy"><span class="ai-dot"></span> Executando agente...</span>
                            <span id="aiModeHint">Modo conteúdo · alteração aplicada e reversível.</span>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" id="aiSendBtn" onclick="sendPrompt()">
                            <i class="fas fa-paper-plane"></i> Enviar
                        </button>
                    </div>
                </div>
            </main>
        </div>
    </div>

    @if($isAdmin)
    <div id="hubPaneDiagnostics" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <span class="rail-label">Saúde & erros</span>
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

    <div id="hubPaneModels" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <span class="rail-label">Catálogo</span>
                <h3>Modelos & variações</h3>
                <p>Edite com IA e crie variações sem sobrescrever o original. O modelo escolhido no Assistente é o que será aplicado à página.</p>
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
                <article class="ai-model-hub-card" data-model="{{ $key }}" data-skill="{{ $tpl['skill'] ?? '' }}" data-hover-preview-url="{{ route('admin.page-generator.mockup', $key) }}" data-preview-name="{{ $tpl['name'] ?? $key }}">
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
                        <button type="button" class="btn btn-secondary btn-sm" onclick="editModelWithAi('{{ $key }}')">
                            <i class="fas fa-code"></i> Editar
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="createVariation('{{ $key }}')">
                            <i class="fas fa-clone"></i> Variação
                        </button>
                        <a href="{{ route('admin.page-generator.mockup', $key) }}" target="_blank" class="btn btn-ghost btn-sm" title="Abrir preview">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <div id="hubPaneLogs" class="ai-hub-pane">
        <div class="studio-view-head">
            <div>
                <span class="rail-label">Auditoria & custos</span>
                <h3>Logs & custos</h3>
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
        <div class="ai-model-modal-bar" style="display:flex; gap:0.5rem; align-items:center; margin-bottom:0.65rem; flex-wrap:wrap;">
            <input type="text" id="modelModalFilter" class="form-control" placeholder="Filtrar por nome, skill ou categoria..." style="flex:1; min-width:200px;" oninput="renderModelModal()" autocomplete="off">
            <label style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.68rem; color:var(--text-secondary); white-space:nowrap;">
                <input type="checkbox" id="modelModalAll" onchange="renderModelModal()"> Todos os modelos
            </label>
        </div>
        <div class="ai-model-grid" id="modelModalGrid">
            @foreach($modelOptions as $key => $tpl)
                <button type="button" class="ai-model-option {{ $key === 'template-cinematic' ? 'is-new' : '' }}" data-model-key="{{ $key }}" data-skill="{{ $tpl['skill'] ?? '' }}" data-custom="{{ !empty($tpl['custom']) ? '1' : '0' }}" data-name="{{ $tpl['name'] ?? $key }}" data-category="{{ $tpl['category'] ?? 'Modelo' }}" onclick="chooseModel('{{ $key }}')">
                    <div class="ai-model-option-icon"><i class="fas {{ $tpl['icon'] ?? 'fa-layer-group' }}"></i></div>
                    <div class="ai-model-option-body">
                        <div style="display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap;">
                            <strong>{{ $tpl['name'] }}</strong>
                            @if($key === 'template-cinematic')
                                <span class="badge badge-warning" style="font-size:0.56rem;">Novo · Frames</span>
                            @endif
                            @if(!empty($tpl['skill']))
                                <span class="badge badge-neutral" style="font-size:0.52rem;">{{ $tpl['skill'] }}</span>
                            @endif
                            @if(!empty($tpl['custom']))
                                <span class="badge badge-success" style="font-size:0.52rem;">Personalizado</span>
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

<div id="aiPreviewModal" class="modal-overlay" onclick="if(event.target === this) closeAiPreviewModal()">
    <div class="modal-box ai-preview-modal-box">
        <div class="ai-pm-bar">
            <div class="ai-pm-title">
                <div class="ai-pm-nav" id="aiPmNav">
                    <button type="button" onclick="stepPreviewModalStyle(-1)" title="Estilo anterior (←)"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" onclick="stepPreviewModalStyle(1)" title="Próximo estilo (→)"><i class="fas fa-chevron-right"></i></button>
                </div>
                <span class="badge badge-primary" id="aiPmBadge" style="font-size:0.6rem;">Preview</span>
                <strong id="aiPmTitle">Visualização do modelo</strong>
            </div>
            <div class="ai-pm-vp" id="aiPmVpSeg">
                <button type="button" class="active" data-vp="desktop" onclick="setAiPreviewViewport('desktop')"><i class="fas fa-desktop"></i> Desktop</button>
                <button type="button" data-vp="tablet" onclick="setAiPreviewViewport('tablet')"><i class="fas fa-tablet-screen-button"></i> Tablet</button>
                <button type="button" data-vp="mobile" onclick="setAiPreviewViewport('mobile')"><i class="fas fa-mobile-screen"></i> Mobile</button>
            </div>
            <div style="display:flex; align-items:center; gap:6px;">
                @if($isAdmin)
                    <button type="button" class="btn btn-primary btn-sm" id="aiPmApplyBtn" onclick="applyModelFromPreviewModal()">
                        <i class="fas fa-check"></i> Aplicar na página
                    </button>
                @endif
                <a href="#" id="aiPmExternal" target="_blank" class="btn btn-secondary btn-sm">
                    <i class="fas fa-up-right-from-square"></i> Nova aba
                </a>
                <button type="button" class="modal-close" onclick="closeAiPreviewModal()" title="Fechar (ESC)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="ai-pm-stage vp-desktop" id="aiPmStage">
            <iframe id="aiPmIframe" class="ai-pm-iframe" title="Preview interativo"></iframe>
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

@if($isAdmin)
<div id="aiManualModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 820px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-screwdriver-wrench" style="color:var(--accent);"></i> Ajuste manual da proposta</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('aiManualModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <p class="modal-desc">Use quando a IA não conseguir casar o trecho. Corrija o <code>search</code> ou troque para <code>write</code> com o conteúdo completo. O sistema valida antes de salvar.</p>
        <form id="aiManualForm" onsubmit="submitManualCorrection(event)">
            <div id="aiManualFields" style="display:flex; flex-direction:column; gap:0.85rem;"></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('aiManualModal').classList.remove('open')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Validar ajuste</button>
            </div>
        </form>
    </div>
</div>
@endif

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
        skillModels: @json($skillModels ?? []),
        skillModelCatalog: @json($skillModelCatalog ?? []),
        modelModalAll: false,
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
            runs: @json(route('admin.ai-studio.runs')),
            run: @json(route('admin.ai-studio.runs.show', 'RUN')),
            diagnostics: @json(route('admin.ai-studio.diagnostics')),
            diagnosticStart: @json(route('admin.ai-studio.diagnostics.start')),
            manual: @json(route('admin.ai-studio.proposals.manual', 'PROP')),
            variation: @json(route('admin.ai-studio.templates.variation')),
            skillModel: @json(route('admin.ai-studio.skills.model')),
            duplicateTemplate: @json(route('admin.templates.duplicate', 'TEMPLATE')),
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
        hub: 'chat',
        runPollTimer: null,
        activeRunId: null,
        activeRunStartedAt: null,
        diagnosticErrors: [],
        diagnosticHealth: [],
        diagnosticProposals: {},
        logsLoaded: false,
        templates: @json($templates),
        manualProposalId: null,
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

    function setHub(hub) {
        AI.hub = hub;
        document.querySelectorAll('.ai-hub-tab').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.hub === hub);
        });
        document.querySelectorAll('.ai-hub-pane').forEach(pane => pane.classList.remove('active'));
        const pane = document.getElementById('hubPane' + hub.charAt(0).toUpperCase() + hub.slice(1));
        if (pane) pane.classList.add('active');
        if (hub === 'diagnostics' && !AI.diagnosticHealth.length) loadDiagnostics();
        if (hub === 'logs' && !AI.logsLoaded) loadRuns();
        if (hub === 'chat') setTimeout(() => document.getElementById('aiPrompt')?.focus(), 40);
    }

    function formatDuration(ms) {
        const value = Number(ms || 0);
        if (value < 1000) return Math.max(0, Math.round(value)) + 'ms';
        if (value < 60000) return (value / 1000).toFixed(1) + 's';
        return Math.floor(value / 60000) + 'm ' + Math.round((value % 60000) / 1000) + 's';
    }

    function formatMoney(value) {
        return Number(value || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 4 });
    }

    function formatTokens(value) {
        return Number(value || 0).toLocaleString('pt-BR');
    }

    function statusBadgeClass(status) {
        return status === 'completed' ? 'badge-success'
            : status === 'failed' ? 'badge-danger'
            : status === 'running' ? 'badge-info'
            : status === 'queued' ? 'badge-warning'
            : 'badge-neutral';
    }

    function runStepIcon(status) {
        return status === 'running' ? 'fa-circle-notch fa-spin'
            : status === 'done' ? 'fa-check'
            : status === 'warning' ? 'fa-triangle-exclamation'
            : status === 'failed' ? 'fa-xmark'
            : 'fa-clock';
    }

    function formatInlineRich(raw) {
        return escapeHtml(raw || '')
            .replace(/\[([a-f0-9]{6,12})\]/gi, '<span class="ai-diag-hash">$1</span>')
            .replace(/`([^`]+)`/g, '<code>$1</code>')
            .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    }

    function formatDiagText(raw) {
        const text = String(raw || '').trim();
        if (!text) return '';

        // Detecta listas numeradas inline como "1) ... 2) ... 3) ..."
        const inlineNumbered = text.match(/(?:^|\s)\d+\)\s+/g);
        if (inlineNumbered && inlineNumbered.length >= 2) {
            const parts = text.split(/(?:^|\s)(?=\d+\)\s+)/).map(s => s.trim()).filter(Boolean);
            const items = [];
            const intro = [];
            parts.forEach(part => {
                const m = part.match(/^(\d+)\)\s+([\s\S]+)$/);
                if (m) {
                    items.push(`<li><span class="ai-diag-num">${m[1]}</span><span>${formatInlineRich(m[2])}</span></li>`);
                } else {
                    intro.push(`<p>${formatInlineRich(part)}</p>`);
                }
            });
            return `${intro.join('')}<ol class="ai-diag-list">${items.join('')}</ol>`;
        }

        // Quebra por linhas/parágrafos
        const lines = text.split(/\n+/).map(l => l.trim()).filter(Boolean);
        const listItems = [];
        const out = [];
        const flushList = () => {
            if (listItems.length) {
                out.push(`<ol class="ai-diag-list">${listItems.join('')}</ol>`);
                listItems.length = 0;
            }
        };

        lines.forEach(line => {
            const m = line.match(/^(?:(\d+)[\.\)]|[-•*])\s+(.+)$/);
            if (m) {
                const num = m[1] || '•';
                listItems.push(`<li><span class="ai-diag-num">${escapeHtml(num)}</span><span>${formatInlineRich(m[2])}</span></li>`);
            } else {
                flushList();
                out.push(`<p>${formatInlineRich(line)}</p>`);
            }
        });
        flushList();

        return `<div class="ai-diag-prose">${out.join('')}</div>`;
    }

    function runStepsHtml(steps) {
        if (!Array.isArray(steps) || !steps.length) {
            return '<div class="ai-empty">Aguardando a primeira etapa do agente...</div>';
        }
        return steps.map(step => `
            <div class="ai-run-step ${escapeHtml(step.status)}">
                <span class="ai-run-step-icon"><i class="fas ${runStepIcon(step.status)}"></i></span>
                <span class="ai-run-step-copy">
                    <strong>${escapeHtml(step.title)}</strong>
                    ${step.detail ? `<div style="margin-top:3px;">${formatDiagText(step.detail)}</div>` : ''}
                </span>
                <span class="ai-run-step-duration">${step.duration_ms ? formatDuration(step.duration_ms) : ''}</span>
            </div>
        `).join('');
    }

    function renderRunPanel(run) {
        if (!run) return;
        const panel = document.getElementById('aiRunPanel');
        panel.style.display = '';
        const badge = document.getElementById('aiRunStatus');
        badge.textContent = run.status || 'executando';
        badge.className = 'badge ' + statusBadgeClass(run.status);
        document.getElementById('aiRunCost').textContent = 'R$ ' + formatMoney(run.cost_brl);
        const started = run.started_at ? new Date(run.started_at).getTime() : (AI.activeRunStartedAt || Date.now());
        const elapsed = ['completed', 'failed'].includes(run.status) ? run.duration_ms : Math.max(0, Date.now() - started);
        document.getElementById('aiRunElapsed').textContent = formatDuration(elapsed);
        document.getElementById('aiRunSteps').innerHTML = runStepsHtml(run.steps);
    }

    function stopRunPolling() {
        if (AI.runPollTimer) {
            clearInterval(AI.runPollTimer);
            AI.runPollTimer = null;
        }
    }

    function pollRun(runId, handlers = {}) {
        stopRunPolling();
        AI.activeRunId = runId;
        AI.activeRunStartedAt = Date.now();

        const tick = async () => {
            if (AI.activeRunId !== runId) return;
            try {
                const response = await apiFetch(AI.routes.run.replace('RUN', runId));
                const data = await response.json();
                if (data.status !== 'success') {
                    stopRunPolling();
                    if (handlers.onError) handlers.onError(data.message || 'Falha ao consultar execução.');
                    return;
                }
                const run = data.run;
                if (handlers.onUpdate) handlers.onUpdate(run);
                if (['completed', 'failed'].includes(run.status)) {
                    stopRunPolling();
                    if (handlers.onComplete) handlers.onComplete(run);
                }
            } catch (error) {
                stopRunPolling();
                if (handlers.onError) handlers.onError(error.message);
            }
        };

        tick();
        AI.runPollTimer = setInterval(tick, 1500);
    }

    function applyChatResult(data, run = null) {
        if (run && run.status === 'failed') {
            pushMessage('assistant', '⚠️ ' + (run.error || 'A execução falhou.'));
            toast(run.error || 'A execução falhou.', 'error');
            return;
        }

        AI.conversationId = data.conversation_id || AI.conversationId;
        if (Array.isArray(data.skills)) {
            AI.skills = data.skills;
            renderSkills();
            renderSkillModels();
            renderModelOptions();
        }
        if (data.saved_template) {
            renderSavedTemplate(data.saved_template);
            updateTemplatesAfterSave(data.saved_template);
        }
        if (data.gaps) {
            AI.gaps = data.gaps;
            renderGaps(data.gaps);
            const score = document.getElementById('gapScore');
            if (score) score.textContent = `${data.gaps.completion}%`;
        }
        if (data.reply) pushMessage('assistant', data.reply);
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
            if (link) {
                link.href = withCacheBust(data.page_url);
                link.style.display = '';
            }
        }
        if (run && run.result) {
            // Atualiza custo/tokens no cabeçalho do run.
            renderRunPanel(run);
        }
        refreshConversationList();
    }

    async function loadDiagnostics() {
        const grid = document.getElementById('aiHealthGrid');
        grid.innerHTML = '<div class="ai-empty">Verificando banco, storage, chaves, fila e erros recentes...</div>';
        try {
            const response = await apiFetch(AI.routes.diagnostics);
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao carregar diagnóstico.');
            AI.diagnosticHealth = data.health || [];
            AI.diagnosticErrors = data.errors || [];
            renderHealth(AI.diagnosticHealth);
            renderDiagnosticErrors(AI.diagnosticErrors);
        } catch (error) {
            grid.innerHTML = `<div class="ai-empty">${escapeHtml(error.message)}</div>`;
        }
    }

    function renderHealth(checks) {
        const grid = document.getElementById('aiHealthGrid');
        if (!Array.isArray(checks) || !checks.length) {
            grid.innerHTML = '<div class="ai-empty">Sem verificações.</div>';
            return;
        }
        const colors = { ok: 'var(--success)', warning: 'var(--warning)', error: 'var(--danger)' };
        grid.innerHTML = checks.map(check => {
            const color = colors[check.status] || 'var(--info)';
            return `
                <div class="ai-health-card">
                    <div class="ai-health-card-head">
                        <span class="ai-health-dot" style="background:${color}"></span>
                        <strong>${escapeHtml(check.label)}</strong>
                        <span class="ai-health-state" style="color:${color}">${escapeHtml(check.status)}</span>
                    </div>
                    <p>${escapeHtml(check.detail)}</p>
                </div>
            `;
        }).join('');
    }

    function renderDiagnosticErrors(errors) {
        AI.diagnosticErrors = errors || [];
        const list = document.getElementById('aiErrorList');
        const count = document.getElementById('aiErrorCount');
        if (count) count.textContent = AI.diagnosticErrors.length;
        if (!AI.diagnosticErrors.length) {
            list.innerHTML = '<div class="ai-empty">Nenhum erro recente encontrado. O log pode estar limpo.</div>';
            return;
        }
        list.innerHTML = AI.diagnosticErrors.map(error => `
            <label class="ai-error-item">
                <input type="checkbox" class="ai-error-checkbox" value="${escapeHtml(error.hash)}">
                <span class="ai-error-copy">
                    <strong>${escapeHtml(error.message)}</strong>
                    <span>${escapeHtml(error.timestamp)} · ${escapeHtml(error.level)}</span>
                    ${error.file ? `<small>${escapeHtml(error.file)}:${escapeHtml(error.line || '?')}</small>` : ''}
                </span>
            </label>
        `).join('');
    }

    async function startDiagnostic() {
        if (AI.busy) return;
        const selected = Array.from(document.querySelectorAll('.ai-error-checkbox:checked')).map(input => input.value);
        const hashes = selected.length ? selected : AI.diagnosticErrors.map(error => error.hash);
        if (!hashes.length) {
            toast('Atualize os erros primeiro.', 'warning');
            return;
        }

        AI.busy = true;
        document.getElementById('aiDiagnoseBtn').disabled = true;
        const result = document.getElementById('aiDiagnosticResult');
        result.innerHTML = '<div class="ai-empty">Criando diagnóstico e enfileirando o agente...</div>';

        try {
            const response = await apiFetch(AI.routes.diagnosticStart, {
                method: 'POST',
                body: JSON.stringify({ error_hashes: hashes }),
            });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao iniciar diagnóstico.');
            renderDiagnosticResult(data.run);
            pollRun(data.run_id, {
                onUpdate: renderDiagnosticResult,
                onComplete: (run) => {
                    AI.busy = false;
                    document.getElementById('aiDiagnoseBtn').disabled = false;
                    renderDiagnosticResult(run);
                    toast(run.status === 'failed' ? 'Diagnóstico falhou.' : 'Diagnóstico concluído.', run.status === 'failed' ? 'error' : 'success');
                    loadRuns();
                },
                onError: (message) => {
                    AI.busy = false;
                    document.getElementById('aiDiagnoseBtn').disabled = false;
                    result.innerHTML = `<div class="ai-empty">${escapeHtml(message)}</div>`;
                },
            });
        } catch (error) {
            AI.busy = false;
            document.getElementById('aiDiagnoseBtn').disabled = false;
            result.innerHTML = `<div class="ai-empty">${escapeHtml(error.message)}</div>`;
        }
    }

    function reviewDiagnosticProposal(runId) {
        const proposal = (AI.diagnosticProposals || {})[runId];
        if (!proposal) {
            toast('Proposta não encontrada.', 'warning');
            return;
        }
        setHub('chat');
        upsertProposal(proposal);
    }

    function renderDiagnosticResult(run) {
        const target = document.getElementById('aiDiagnosticResult');
        if (!run) {
            target.innerHTML = '<div class="ai-empty">Nenhum resultado.</div>';
            return;
        }

        const statusLabels = {
            queued: 'Na fila',
            running: 'Analisando...',
            completed: 'Concluído',
            failed: 'Falhou',
        };
        const statusLabel = statusLabels[run.status] || run.status || 'Executando';
        const isDone = run.status === 'completed' || run.status === 'failed';

        const blocks = [];
        blocks.push(`
            <div class="ai-diag-block">
                <div class="ai-diag-head">
                    <span class="badge ${statusBadgeClass(run.status)}">${escapeHtml(statusLabel)}</span>
                    <span style="font-size:0.72rem; color:var(--text-secondary);">
                        ${formatTokens(run.tokens_total)} tokens · R$ ${formatMoney(run.cost_brl)} · ${formatDuration(run.duration_ms)}
                    </span>
                </div>
            </div>
        `);

        const result = run.result || {};
        if (result.reply) {
            blocks.push(`<div class="ai-diag-block is-highlight"><strong class="ai-diag-label">Conclusão da IA</strong>${formatDiagText(result.reply)}</div>`);
        }
        if (result.diagnosis) {
            blocks.push(`<div class="ai-diag-block"><strong class="ai-diag-label">Causa raiz identificada</strong>${formatDiagText(result.diagnosis)}</div>`);
        }
        if (Array.isArray(result.plan) && result.plan.length) {
            blocks.push(`
                <div class="ai-diag-block">
                    <strong class="ai-diag-label">Plano de ação (${result.plan.length} item${result.plan.length === 1 ? '' : 's'})</strong>
                    <ol class="ai-diag-list">${result.plan.map((step, idx) => `<li><span class="ai-diag-num">${idx + 1}</span><span>${formatInlineRich(step)}</span></li>`).join('')}</ol>
                </div>
            `);
        }
        if (result.proposal) {
            AI.diagnosticProposals = AI.diagnosticProposals || {};
            AI.diagnosticProposals[run.id] = result.proposal;
            blocks.push(`
                <div class="ai-diag-block is-highlight">
                    <strong class="ai-diag-label">Proposta de correção pronta</strong>
                    ${formatDiagText(result.proposal.summary || 'Correções validadas e prontas para revisão.')}
                    <button type="button" class="btn btn-primary btn-sm" style="margin-top:0.6rem;" onclick="reviewDiagnosticProposal(${run.id})">
                        <i class="fas fa-code-pull-request"></i> Revisar e aplicar no chat
                    </button>
                </div>
            `);
        }
        if (run.error) {
            blocks.push(`<div class="ai-diag-block is-error"><strong class="ai-diag-label" style="color:#F87171;">Erro da execução</strong>${formatDiagText(run.error)}</div>`);
        }

        const stepCount = Array.isArray(run.steps) ? run.steps.length : 0;
        blocks.push(`
            <div class="ai-diag-block">
                <details class="ai-diag-steps-details" ${isDone ? '' : 'open'}>
                    <summary>
                        <span>Etapas técnicas da execução (${stepCount})</span>
                        <i class="fas fa-chevron-down"></i>
                    </summary>
                    ${runStepsHtml(run.steps)}
                </details>
            </div>
        `);

        target.innerHTML = blocks.join('');
    }

    async function loadRuns() {
        const stats = document.getElementById('aiLogStats');
        stats.innerHTML = '<div class="ai-empty">Carregando logs e custos...</div>';
        try {
            const response = await apiFetch(AI.routes.runs);
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao carregar logs.');
            AI.logsLoaded = true;
            renderLogStats(data.stats || {}, data.media_stats || {});
            renderRuns(data.runs || []);
            renderMediaLogs(data.media_jobs || []);
        } catch (error) {
            stats.innerHTML = `<div class="ai-empty">${escapeHtml(error.message)}</div>`;
        }
    }

    function renderLogStats(stats, media) {
        const target = document.getElementById('aiLogStats');
        const cards = [
            ['Execuções hoje', formatTokens(stats.runs_today || 0), `${formatTokens(stats.runs_month || 0)} no mês`],
            ['Custo chat hoje', 'R$ ' + formatMoney(stats.cost_today_brl || 0), `Mês: R$ ${formatMoney(stats.cost_month_brl || 0)}`],
            ['Tokens hoje', formatTokens(stats.tokens_today || 0), `Mês: ${formatTokens(stats.tokens_month || 0)}`],
            ['Falhas', formatTokens(stats.failures_today || 0), `${formatTokens(stats.failures_month || 0)} no mês`],
            ['Duração média', formatDuration(stats.avg_duration_ms || 0), 'Mês corrente'],
            ['Mídia hoje', 'R$ ' + formatMoney(media.today_cost_brl || 0), `Estimado: R$ ${formatMoney(media.today_estimated_brl || 0)}`],
        ];
        target.innerHTML = cards.map(([label, value, meta]) => `
            <div class="ai-log-stat"><span>${escapeHtml(label)}</span><strong>${escapeHtml(value)}</strong><small>${escapeHtml(meta)}</small></div>
        `).join('');
    }

    function renderRuns(runs) {
        const list = document.getElementById('aiRunList');
        const count = document.getElementById('aiRunCount');
        if (count) count.textContent = runs.length;
        if (!runs.length) {
            list.innerHTML = '<div class="ai-empty">Nenhuma execução registrada ainda.</div>';
            return;
        }
        list.innerHTML = runs.map(run => `
            <details class="ai-log-entry">
                <summary>
                    <span class="badge ${statusBadgeClass(run.status)}">${escapeHtml(run.status)}</span>
                    <strong>#${run.id} · ${escapeHtml(run.kind)}</strong>
                    <span>${escapeHtml(run.conversation_title || ('Página ' + (run.page_name || run.page_id || '-')))}</span>
                    <span style="margin-left:auto;">${formatTokens(run.tokens_total)} tokens · R$ ${formatMoney(run.cost_brl)} · ${formatDuration(run.duration_ms)}</span>
                </summary>
                <div class="ai-log-detail">
                    <p><strong>Prompt:</strong> ${escapeHtml(run.prompt || '')}</p>
                    ${run.reply ? `<p><strong>Resposta:</strong> ${escapeHtml(run.reply)}</p>` : ''}
                    ${run.error ? `<p style="color:var(--danger);"><strong>Erro:</strong> ${escapeHtml(run.error)}</p>` : ''}
                    <p><strong>Modelo:</strong> ${escapeHtml(run.provider || '-')} / ${escapeHtml(run.model || '-')} · ${escapeHtml(run.created_at || '')}</p>
                    ${runStepsHtml(run.steps)}
                </div>
            </details>
        `).join('');
    }

    function renderMediaLogs(jobs) {
        const list = document.getElementById('aiMediaLogList');
        if (!jobs.length) {
            list.innerHTML = '<div class="ai-empty">Nenhum job de mídia registrado.</div>';
            return;
        }
        list.innerHTML = jobs.map(job => `
            <div class="ai-log-entry">
                <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
                    <span class="badge ${statusBadgeClass(job.status)}">${escapeHtml(job.status)}</span>
                    <strong>#${job.id} · ${escapeHtml(job.kind)}</strong>
                    <span>${escapeHtml(job.label || job.target_key || '-')}</span>
                    <span style="margin-left:auto;">R$ ${formatMoney(job.cost || job.estimated_cost || 0)}</span>
                </div>
                <p style="font-size:0.6rem; color:var(--text-muted); margin-top:0.25rem;">${escapeHtml(job.page_name || '-')} · ${escapeHtml(job.model || '-')} · ${escapeHtml(job.created_at || '')}</p>
            </div>
        `).join('');
    }

    function editModelWithAi(key) {
        if (!AI.isAdmin) {
            toast('Somente administradores podem editar templates.', 'error');
            return;
        }
        const tpl = AI.templates[key] || {};
        const file = tpl.custom
            ? `storage/app/templates/${key}.blade.php`
            : `resources/views/gerador-template/${key}.blade.php`;

        if (!AI.files.includes(file)) {
            AI.files.push(file);
            renderFiles();
        }
        setMode('app');
        setHub('chat');
        const input = document.getElementById('aiPrompt');
        input.value = `Analise o template ${tpl.name || key} (${file}) e proponha as melhorias necessárias, preservando as variáveis Blade e o maior número possível de modelos existentes.`;
        input.focus();
        toast('Template adicionado ao contexto de código.', 'info');
    }

    async function createVariation(source, name) {
        if (!AI.isAdmin) {
            toast('Somente administradores podem criar variações.', 'error');
            return;
        }
        const baseName = name || (AI.templates[source] && AI.templates[source].name) || source;
        const newName = window.prompt('Nome da nova variação (o modelo original será preservado):', `${baseName} · Variação`);
        if (!newName) return;

        try {
            const response = await apiFetch(AI.routes.variation, {
                method: 'POST',
                body: JSON.stringify({ source, name: newName }),
            });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao criar variação.');
            toast(data.message, 'success');
            if (data.template) {
                const grid = document.getElementById('aiModelsGrid');
                const card = document.createElement('article');
                card.className = 'ai-model-hub-card';
                card.innerHTML = `
                    <div class="ai-model-hub-icon" style="color:var(--accent); background:var(--accent-soft); border-color:rgba(231,178,106,0.3);"><i class="fas fa-clone"></i></div>
                    <div class="ai-model-hub-copy">
                        <strong>${escapeHtml(data.template.name)}</strong>
                        <span>Variação IA · Personalizado</span>
                        <p>Variação criada a partir de ${escapeHtml(baseName)}. O modelo original foi preservado.</p>
                        <code style="font-size:0.6rem; color:var(--text-muted);">storage/app/templates/${escapeHtml(data.template.slug)}.blade.php</code>
                    </div>
                    <div class="ai-model-hub-actions">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="editModelWithAi('${escapeHtml(data.template.slug)}')"><i class="fas fa-code"></i> Editar</button>
                        <a href="${escapeHtml(data.template.studio_url)}" target="_blank" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-up-right-from-square"></i> Abrir</a>
                    </div>
                `;
                grid.prepend(card);
            }
        } catch (error) {
            toast(error.message, 'error');
        }
    }

    function openManualCorrection(proposalId) {
        const proposal = AI.proposals.find(p => p.id === proposalId);
        if (!proposal || !Array.isArray(proposal.manual) || !proposal.manual.length) {
            toast('Esta proposta não tem dados para ajuste manual.', 'warning');
            return;
        }
        AI.manualProposalId = proposalId;
        const fields = document.getElementById('aiManualFields');
        fields.innerHTML = proposal.manual.map((hint, index) => `
            <div class="ai-manual-field" data-index="${index}" data-path="${escapeHtml(hint.path)}">
                <strong>${escapeHtml(hint.path)}</strong>
                <span>${escapeHtml(hint.error || '')}</span>
                <select class="form-select ai-manual-action">
                    ${['replace','insert_before','insert_after','write'].map(action => `<option value="${action}" ${action === (hint.action || 'replace') ? 'selected' : ''}>${action}</option>`).join('')}
                </select>
                <textarea class="form-control ai-manual-search" placeholder="search / âncora exata">${escapeHtml(hint.search || '')}</textarea>
                <textarea class="form-control ai-manual-replace" placeholder="replace / conteúdo">${escapeHtml(hint.replace || hint.content || '')}</textarea>
            </div>
        `).join('');
        document.getElementById('aiManualModal').classList.add('open');
    }

    async function submitManualCorrection(event) {
        event.preventDefault();
        const fields = Array.from(document.querySelectorAll('#aiManualFields .ai-manual-field'));
        const ops = fields.map(field => ({
            path: field.dataset.path,
            action: field.querySelector('.ai-manual-action').value,
            search: field.querySelector('.ai-manual-search').value,
            replace: field.querySelector('.ai-manual-replace').value,
            content: field.querySelector('.ai-manual-replace').value,
        }));

        try {
            const response = await apiFetch(AI.routes.manual.replace('PROP', AI.manualProposalId), {
                method: 'POST',
                body: JSON.stringify({ ops }),
            });
            const data = await response.json();
            if (data.proposal) upsertProposal(data.proposal);
            if (data.status !== 'success') throw new Error(data.message || 'Ajuste inválido.');
            document.getElementById('aiManualModal').classList.remove('open');
            toast(data.message || 'Ajuste validado.', 'success');
            loadRuns();
        } catch (error) {
            toast(error.message, 'error');
        }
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
        if (typeof syncWizardSteps === 'function') syncWizardSteps();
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
        if (typeof syncWizardSteps === 'function') syncWizardSteps();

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

    function toggleModelPicker(e) {
        if (e) e.stopPropagation();
        const picker = document.getElementById('aiModelPicker');
        if (!picker) return;
        const willOpen = !picker.classList.contains('open');
        picker.classList.toggle('open', willOpen);
        if (willOpen) {
            const search = document.getElementById('aiModelPickerSearch');
            if (search) {
                search.value = '';
                filterModelPicker('');
                setTimeout(() => search.focus(), 30);
            }
            if (typeof window.bindMlpHoverPreviews === 'function') window.bindMlpHoverPreviews();
        } else if (typeof window.mlpHideHoverPreview === 'function') {
            window.mlpHideHoverPreview();
        }
    }

    function filterModelPicker(query) {
        const q = String(query || '').trim().toLowerCase();
        document.querySelectorAll('#aiModelPickerList .ai-picker-item').forEach(btn => {
            const hay = btn.dataset.search || '';
            btn.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
    }

    function chooseModelFromPicker(slug) {
        const picker = document.getElementById('aiModelPicker');
        if (picker) picker.classList.remove('open');
        if (typeof window.mlpHideHoverPreview === 'function') window.mlpHideHoverPreview();
        setModel(slug, true);
        recordModelHistoryEntry(slug, 'Selecionado');
    }

    let aiPreviewModalSlug = null;
    const AI_OFFICIAL_STYLE_CYCLE = [
        'estilo-editorial',
        'estilo-cinematografico',
        'estilo-scroll-craft',
        'estilo-mouse-scrub',
        'estilo-motionsites',
        'estilo-gsap',
    ];

    function syncLiveMiniPreview() {
        const wrap = document.getElementById('aiLiveThumb');
        const iframe = document.getElementById('aiLiveThumbIframe');
        const label = document.getElementById('aiLiveThumbLabel');
        if (!wrap || !iframe) return;

        const scale = Math.max(0.15, wrap.clientWidth / 1280);
        iframe.style.transform = `scale(${scale.toFixed(4)})`;

        const slug = AI.model || document.getElementById('modelSelect')?.value;
        if (!slug) return;
        const tpl = AI.templates && AI.templates[slug];
        const page = AI.pages.find(p => p.id === AI.pageId);
        const mockupBase = @json(route('admin.page-generator.mockup', 'SLUG'));
        const sectorQuery = page && page.sector ? ('?sector=' + encodeURIComponent(page.sector)) : '';
        const targetUrl = (page && page.template === slug && page.url)
            ? withCacheBust(page.url)
            : (mockupBase.replace('SLUG', encodeURIComponent(slug)) + sectorQuery);

        if (label) {
            label.textContent = (page && page.template === slug)
                ? 'Página atual · ' + ((tpl && tpl.name) || slug)
                : ((tpl && tpl.name) || slug);
        }
        if (iframe.dataset.loadedUrl !== targetUrl) {
            iframe.dataset.loadedUrl = targetUrl;
            iframe.src = targetUrl;
        }
    }

    function openModelHistoryShortcut() {
        const adv = document.getElementById('aiAdvancedDrawer');
        const hist = document.getElementById('modelHistorySection');
        if (adv) adv.open = true;
        if (hist) {
            hist.open = true;
            hist.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function stepPreviewModalStyle(delta) {
        const pool = AI_OFFICIAL_STYLE_CYCLE.filter(s => AI.templates && AI.templates[s]);
        if (!pool.length) return;
        const idx = pool.indexOf(aiPreviewModalSlug);
        const nextIdx = idx === -1 ? 0 : (idx + delta + pool.length) % pool.length;
        const nextSlug = pool[nextIdx];
        setModel(nextSlug, true);
        openSelectedModelPreviewModal();
    }

    function openAiPreviewModal({ url, title, badge = 'Modelo', slug = null }) {
        if (!url) return;
        if (typeof window.mlpHideHoverPreview === 'function') window.mlpHideHoverPreview();
        aiPreviewModalSlug = slug;

        const modal = document.getElementById('aiPreviewModal');
        const iframe = document.getElementById('aiPmIframe');
        const titleEl = document.getElementById('aiPmTitle');
        const badgeEl = document.getElementById('aiPmBadge');
        const ext = document.getElementById('aiPmExternal');
        const applyBtn = document.getElementById('aiPmApplyBtn');
        const nav = document.getElementById('aiPmNav');

        if (titleEl) titleEl.textContent = title || 'Preview';
        if (badgeEl) badgeEl.textContent = badge || 'Preview';
        if (ext) ext.href = url;
        if (applyBtn) applyBtn.style.display = slug ? '' : 'none';
        if (nav) nav.style.display = slug ? 'inline-flex' : 'none';
        if (iframe) iframe.src = withCacheBust(url);

        setAiPreviewViewport('desktop');
        modal?.classList.add('open');
    }

    function closeAiPreviewModal() {
        document.getElementById('aiPreviewModal')?.classList.remove('open');
    }

    function setAiPreviewViewport(vp) {
        const stage = document.getElementById('aiPmStage');
        if (stage) {
            stage.classList.toggle('vp-desktop', vp === 'desktop');
            stage.classList.toggle('vp-tablet', vp === 'tablet');
            stage.classList.toggle('vp-mobile', vp === 'mobile');
        }
        document.querySelectorAll('#aiPmVpSeg button').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.vp === vp);
        });
    }

    function openSelectedModelPreviewModal() {
        const slug = AI.model || document.getElementById('modelSelect')?.value;
        if (!slug) {
            toast('Selecione um modelo primeiro.', 'warning');
            return;
        }
        const tpl = AI.templates && AI.templates[slug];
        const mockupBase = @json(route('admin.page-generator.mockup', 'SLUG'));
        const page = AI.pages.find(p => p.id === AI.pageId);
        const sectorQuery = page && page.sector ? ('?sector=' + encodeURIComponent(page.sector)) : '';
        openAiPreviewModal({
            url: mockupBase.replace('SLUG', encodeURIComponent(slug)) + sectorQuery,
            title: (tpl && tpl.name) ? tpl.name : slug,
            badge: 'Mockup do modelo',
            slug,
        });
    }

    function openCurrentPagePreviewModal() {
        const page = AI.pages.find(p => p.id === AI.pageId);
        if (!page || !page.url) {
            toast('Selecione uma página no Passo 1 primeiro.', 'warning');
            return;
        }
        openAiPreviewModal({
            url: page.url,
            title: `${page.name} · ${page.template_name || page.template}`,
            badge: 'Página gerada',
            slug: null,
        });
    }

    function openHistoryModelModal(slug, pageId, url, name, badgeLabel) {
        selectModelFromHistory(slug, pageId);
        openAiPreviewModal({
            url,
            title: name || slug,
            badge: pageId ? 'Página gerada · ' + (badgeLabel || 'Aplicado') : (badgeLabel || 'Modelo'),
            slug,
        });
    }

    function applyModelFromPreviewModal() {
        if (aiPreviewModalSlug) {
            setModel(aiPreviewModalSlug, true);
        }
        closeAiPreviewModal();
        applyModel();
    }

    document.addEventListener('keydown', (e) => {
        const modalOpen = document.getElementById('aiPreviewModal')?.classList.contains('open');
        if (e.key === 'Escape') closeAiPreviewModal();
        if (modalOpen && aiPreviewModalSlug && e.key === 'ArrowRight') stepPreviewModalStyle(1);
        if (modalOpen && aiPreviewModalSlug && e.key === 'ArrowLeft') stepPreviewModalStyle(-1);
    });
    window.addEventListener('resize', syncLiveMiniPreview);

    function selectModelFromHistory(slug, pageId = null) {
        if (typeof window.mlpHideHoverPreview === 'function') window.mlpHideHoverPreview();
        if (pageId) {
            const pageSelect = document.getElementById('pageSelect');
            if (pageSelect && Array.from(pageSelect.options).some(o => Number(o.value) === Number(pageId))) {
                pageSelect.value = String(pageId);
                setPage(pageId);
            }
        }
        setModel(slug, true);
        toast('Modelo selecionado no Passo 2.', 'success');
    }

    function recordModelHistoryEntry(slug, kindLabel = 'Recente') {
        const tpl = AI.templates && AI.templates[slug];
        if (!tpl) return;
        const list = document.getElementById('modelHistoryList');
        const countEl = document.getElementById('modelHistoryCount');
        if (!list) return;

        const emptyHint = list.querySelector('.rail-hint');
        if (emptyHint) emptyHint.remove();

        const existing = list.querySelector(`.ai-model-hist-item[data-slug="${slug}"][data-local="1"]`);
        if (existing) existing.remove();

        const mockupBase = @json(route('admin.page-generator.mockup', 'SLUG'));
        const previewUrl = mockupBase.replace('SLUG', encodeURIComponent(slug));
        const page = AI.pages.find(p => p.id === AI.pageId);
        const ctx = page ? page.name : 'AI Studio';

        const row = document.createElement('div');
        row.className = 'ai-conv ai-model-hist-item';
        row.dataset.slug = slug;
        row.dataset.local = '1';
        row.dataset.hoverPreviewUrl = previewUrl;
        row.dataset.previewName = tpl.name || slug;
        row.onclick = () => openHistoryModelModal(slug, page ? page.id : null, page ? page.url : previewUrl, tpl.name || slug, kindLabel);
        row.innerHTML = `
            <div style="min-width:0; flex:1;">
                <span class="ai-conv-title" style="display:block;">${escapeHtml(tpl.name || slug)}</span>
                <small style="display:block; font-size:0.56rem; color:var(--text-muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(ctx)} · agora</small>
            </div>
            <span class="badge badge-info" style="font-size:0.52rem; flex-shrink:0;">${escapeHtml(kindLabel)}</span>
            <i class="fas fa-eye" style="font-size:0.65rem; color:var(--accent); opacity:0.85;" title="Abrir preview na modal"></i>
        `;
        list.prepend(row);
        if (countEl) countEl.textContent = String(list.querySelectorAll('.ai-model-hist-item').length);
        if (typeof window.bindMlpHoverPreviews === 'function') window.bindMlpHoverPreviews();
    }

    document.addEventListener('click', (e) => {
        const picker = document.getElementById('aiModelPicker');
        if (picker && picker.classList.contains('open') && !picker.contains(e.target)) {
            picker.classList.remove('open');
            if (typeof window.mlpHideHoverPreview === 'function') window.mlpHideHoverPreview();
        }
    });

    function setModel(key, updateSelect = true) {
        const select = document.getElementById('modelSelect');
        if (!select) return;
        if (key && updateSelect) select.value = key;
        if (!select.value) select.selectedIndex = 0;
        AI.model = select.value;

        const option = select.selectedOptions[0];
        const pickerLabel = document.getElementById('aiModelPickerLabel');
        if (pickerLabel && option) {
            pickerLabel.textContent = option.dataset.name || option.textContent.trim();
        }
        document.querySelectorAll('#aiModelPickerList .ai-picker-item').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.slug === AI.model);
        });
        if (typeof syncWizardSteps === 'function') syncWizardSteps();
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

        renderSkillModels();
        renderComposerSkills();
    }

    function openModelModal() {
        setModel(document.getElementById('modelSelect')?.value || AI.model);
        renderModelModal();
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
            link.innerHTML = '<i class="fas fa-eye"></i> Preview';
            toast(data.message, 'success');
            if (data.media_note) setTimeout(() => toast(data.media_note, 'info'), 500);
            setModel(key);
            recordModelHistoryEntry(key, 'Aplicado');
            syncLiveMiniPreview();
            openCurrentPagePreviewModal();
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

    function skillModelsFor(skillId) {
        return (AI.skillModels && AI.skillModels[skillId]) ? AI.skillModels[skillId].slice() : [];
    }

    function activeSkillModelKeys() {
        const keys = [];
        (AI.skills || []).forEach(id => {
            skillModelsFor(id).forEach(key => {
                if (AI.templates[key] && !keys.includes(key)) keys.push(key);
            });
        });
        return keys;
    }

    function renderSkills(filter = '') {
        const wrap = document.getElementById('skillList');
        if (!wrap) return;

        const term = String(filter || '').trim().toLowerCase();
        const skills = (AI.skillsCatalog || []).filter(skill => {
            if (!term) return true;
            const haystack = `${skill.name} ${skill.description} ${(skill.tags || []).join(' ')} ${skill.group}`.toLowerCase();
            return haystack.includes(term);
        });

        wrap.innerHTML = '';
        const groups = {};
        skills.forEach(skill => {
            const group = skill.group || 'Geral';
            (groups[group] = groups[group] || []).push(skill);
        });

        Object.keys(groups).forEach(groupName => {
            const groupEl = document.createElement('div');
            groupEl.className = 'ai-skill-group';

            const label = document.createElement('div');
            label.className = 'ai-skill-group-title';
            label.textContent = groupName;
            groupEl.appendChild(label);

            const list = document.createElement('div');
            list.style.display = 'flex';
            list.style.flexDirection = 'column';
            list.style.gap = '0.35rem';

            groups[groupName].forEach(skill => {
                const active = AI.skills.includes(skill.id);
                const models = skillModelsFor(skill.id);
                const caps = (skill.capabilities || []).slice(0, 3)
                    .map(cap => `<em>${escapeHtml(cap)}</em>`)
                    .join('');
                const modelTag = models.length
                    ? `<em style="color:var(--accent); border-color:rgba(200,121,74,0.35);">${models.length} modelo${models.length > 1 ? 's' : ''}</em>`
                    : '';

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ai-skill-card' + (active ? ' active' : '');
                btn.title = (skill.description || '') + (skill.when_to_use ? '\n\nQuando usar: ' + skill.when_to_use : '');
                btn.innerHTML = `
                    <span class="ai-skill-card-icon"><i class="fas ${skill.icon || 'fa-book-open'}"></i></span>
                    <span class="ai-skill-card-copy">
                        <strong>${escapeHtml(skill.name)}</strong>
                        <span>${escapeHtml((skill.description || '').slice(0, 96))}</span>
                        <span class="ai-skill-card-meta">${caps}${modelTag}</span>
                    </span>
                    <i class="fas fa-check ai-skill-card-check"></i>`;
                btn.onclick = () => toggleSkill(skill.id);
                list.appendChild(btn);
            });

            groupEl.appendChild(list);
            wrap.appendChild(groupEl);
        });

        const count = document.getElementById('skillCount');
        if (count) count.textContent = AI.skills.length ? String(AI.skills.length) : '0';
    }

    function toggleSkill(id) {
        if (AI.skills.includes(id)) {
            AI.skills = AI.skills.filter(item => item !== id);
        } else {
            if (AI.skills.length >= 4) {
                toast('Máximo de 4 skills por conversa.', 'warning');
                return;
            }
            AI.skills.push(id);
        }

        renderSkills(document.getElementById('skillFilter')?.value || '');

        const skillKeys = activeSkillModelKeys();
        if (skillKeys.length && !skillKeys.includes(AI.model)) {
            AI.model = skillKeys[0];
        }

        renderSkillModels();
        renderModelOptions();
    }

    function renderSkillModels() {
        const box = document.getElementById('skillModelsBox');
        const wrap = document.getElementById('skillModelChips');
        if (!box || !wrap) return;

        const keys = activeSkillModelKeys();
        if (!keys.length) {
            box.style.display = 'none';
            wrap.innerHTML = '';
            return;
        }

        box.style.display = '';
        wrap.innerHTML = '';
        keys.forEach(key => {
            const meta = AI.templates[key] || {};
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ai-skill-model' + (AI.model === key ? ' active' : '');
            btn.innerHTML = `<i class="fas ${meta.icon || 'fa-layer-group'}"></i> ${escapeHtml(meta.name || key)}`;
            btn.onclick = () => chooseModel(key);
            wrap.appendChild(btn);
        });
    }

    function renderComposerSkills() {
        const box = document.getElementById('aiComposerSkills');
        if (!box) return;

        const parts = [];
        (AI.skills || []).forEach(id => {
            const skill = (AI.skillsCatalog || []).find(item => item.id === id);
            if (skill) {
                parts.push(`<span class="ai-composer-skill"><i class="fas ${skill.icon || 'fa-book-open'}"></i>${escapeHtml(skill.name)}</span>`);
            }
        });

        const meta = AI.templates[AI.model] || {};
        if (AI.model) {
            parts.push(`<span class="ai-composer-model"><i class="fas ${meta.icon || 'fa-layer-group'}"></i>${escapeHtml(meta.name || AI.model)}</span>`);
        }

        box.innerHTML = parts.join('');
        box.style.display = parts.length ? '' : 'none';
    }

    function renderModelOptions() {
        const select = document.getElementById('modelSelect');
        if (!select) return;

        const skillKeys = activeSkillModelKeys();
        const allKeys = Object.keys(AI.templates || {});
        const current = AI.model || select.value;

        const groups = [];
        if (skillKeys.length) {
            groups.push({ label: 'Modelos da skill', keys: skillKeys });
            const others = allKeys.filter(key => !skillKeys.includes(key));
            if (others.length) groups.push({ label: 'Outros modelos', keys: others });
        } else {
            groups.push({ label: 'Todos os modelos', keys: allKeys });
        }

        select.innerHTML = '';
        groups.forEach(group => {
            if (!group.keys.length) return;
            const optgroup = document.createElement('optgroup');
            optgroup.label = group.label;
            group.keys.forEach(key => {
                const meta = AI.templates[key] || {};
                const option = document.createElement('option');
                option.value = key;
                option.dataset.name = meta.name || key;
                option.dataset.badge = meta.badge || '';
                option.dataset.description = meta.description || '';
                option.dataset.skill = meta.skill || '';
                option.dataset.custom = meta.custom ? '1' : '0';
                option.dataset.cinematic = key === 'template-cinematic' ? '1' : '0';
                option.textContent = (meta.name || key) + (meta.badge ? ' · ' + meta.badge : '');
                optgroup.appendChild(option);
            });
            select.appendChild(optgroup);
        });

        const keys = Array.from(select.options).map(option => option.value);
        if (keys.includes(current)) select.value = current;
        else if (keys.length) select.value = keys[0];

        setModel(select.value, false);
        renderModelModal();
    }

    function renderModelModal() {
        const grid = document.getElementById('modelModalGrid');
        if (!grid) return;

        const term = (document.getElementById('modelModalFilter')?.value || '').trim().toLowerCase();
        const showAll = !!document.getElementById('modelModalAll')?.checked;
        const skillKeys = activeSkillModelKeys();
        const allKeys = Object.keys(AI.templates || {});

        let skillMatches = skillKeys;
        let otherKeys = allKeys.filter(key => !skillKeys.includes(key));

        const matches = (key) => {
            if (!term) return true;
            const meta = AI.templates[key] || {};
            return `${meta.name} ${meta.category} ${meta.description} ${meta.skill}`.toLowerCase().includes(term);
        };

        skillMatches = skillMatches.filter(matches);
        otherKeys = otherKeys.filter(matches);

        grid.innerHTML = '';

        const addLabel = (text) => {
            const label = document.createElement('div');
            label.className = 'ai-model-group-label';
            label.textContent = text;
            grid.appendChild(label);
        };

        const addCards = (keys) => {
            keys.forEach(key => {
                const meta = AI.templates[key] || {};
                const card = document.createElement('button');
                card.type = 'button';
                card.className = 'ai-model-option' + (AI.model === key ? ' active' : '');
                card.dataset.modelKey = key;
                card.dataset.skill = meta.skill || '';
                card.innerHTML = `
                    <div class="ai-model-option-icon"><i class="fas ${meta.icon || 'fa-layer-group'}"></i></div>
                    <div class="ai-model-option-body">
                        <div style="display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap;">
                            <strong>${escapeHtml(meta.name || key)}</strong>
                            ${meta.skill ? `<span class="badge badge-neutral" style="font-size:0.52rem;">${escapeHtml(meta.skill)}</span>` : ''}
                            ${meta.custom ? `<span class="badge badge-success" style="font-size:0.52rem;">Personalizado</span>` : ''}
                        </div>
                        <div class="ai-model-option-cat">${escapeHtml(meta.category || 'Modelo')}${meta.badge ? ' · ' + escapeHtml(meta.badge) : ''}</div>
                        <p>${escapeHtml(meta.description || '')}</p>
                    </div>
                    <span class="ai-model-option-check"><i class="fas fa-check"></i></span>`;
                card.onclick = () => chooseModel(key);
                grid.appendChild(card);
            });
        };

        if (skillMatches.length) {
            addLabel('Modelos da skill');
            addCards(skillMatches);
        }

        if (showAll || !skillKeys.length) {
            if (skillMatches.length && otherKeys.length) addLabel('Outros modelos');
            addCards(otherKeys);
        }

        if (!grid.children.length) {
            grid.innerHTML = '<div class="ai-empty" style="grid-column:1/-1;">Nenhum modelo encontrado. Marque “Todos os modelos” ou limpe o filtro.</div>';
        }
    }

    function updateTemplatesAfterSave(saved) {
        if (!saved || !saved.slug) return;

        const sourceMeta = AI.templates[saved.source] || {};
        const meta = {
            slug: saved.slug,
            name: saved.name || saved.slug,
            category: sourceMeta.category || 'Modelo salvo',
            badge: 'IA · Novo',
            description: 'Modelo criado automaticamente a partir de ' + (sourceMeta.name || saved.source || 'um modelo existente') + '.',
            accent: sourceMeta.accent || '#C8794A',
            surface: sourceMeta.surface || '#0B0907',
            icon: sourceMeta.icon || 'fa-wand-sparkles',
            custom: true,
            skill: saved.skill_id || null,
            skill_model: false,
            base_template: saved.source || 'template-base',
            file: saved.file,
        };

        AI.templates[saved.slug] = meta;
        if (!AI.skillModelCatalog) AI.skillModelCatalog = {};
        AI.skillModelCatalog[saved.slug] = meta;

        if (saved.skill_id) {
            if (!AI.skillModels[saved.skill_id]) AI.skillModels[saved.skill_id] = [];
            if (!AI.skillModels[saved.skill_id].includes(saved.slug)) AI.skillModels[saved.skill_id].push(saved.slug);
        }

        if (saved.use_on_page && AI.pageId) {
            const page = AI.pages.find(p => p.id === AI.pageId);
            if (page) {
                page.template = saved.slug;
                page.template_name = saved.name;
                page.template_file = saved.file;
                page.base_template = saved.source;
            }
            AI.model = saved.slug;
        }

        renderSkills(document.getElementById('skillFilter')?.value || '');
        renderSkillModels();
        renderModelOptions();
    }

    function renderSavedTemplate(saved) {
        if (!saved || !saved.slug) return;

        const tray = document.getElementById('aiProposals');
        if (!tray) return;

        const card = document.createElement('div');
        card.className = 'ai-saved-model';
        card.innerHTML = `
            <i class="fas fa-clone"></i>
            <div style="flex:1; min-width:0;">
                <strong>Novo modelo salvo: ${escapeHtml(saved.name || saved.slug)}</strong>
                <span>${saved.use_on_page ? 'A página já usa este modelo. ' : ''}Reutilizável em outros clientes · <code style="font-size:0.62rem;">${escapeHtml(saved.file || '')}</code></span>
            </div>
            <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                <button type="button" class="btn btn-secondary btn-sm" onclick="editModelWithAi('${escapeHtml(saved.slug)}')"><i class="fas fa-code"></i> Editar</button>
                <a href="${escapeHtml(saved.preview_url || '#')}" target="_blank" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i> Preview</a>
            </div>`;
        tray.prepend(card);

        toast(`Modelo '${saved.name || saved.slug}' salvo automaticamente.`, 'success');
    }

    async function createModelFromSkill() {
        if (!AI.isAdmin) {
            toast('Somente administradores podem gerar modelos.', 'error');
            return;
        }

        const skillId = (AI.skills || [])[0];
        if (!skillId) {
            toast('Escolha uma skill primeiro.', 'warning');
            return;
        }

        const keys = skillModelsFor(skillId);
        const source = (AI.model && keys.includes(AI.model)) ? AI.model : (keys[0] || AI.model || 'template-base');
        const meta = AI.templates[source] || {};
        const suggested = (meta.name || 'Modelo') + ' · Novo';

        const name = window.prompt('Nome do novo modelo (será salvo como template reutilizável):', suggested);
        if (!name) return;

        try {
            const response = await apiFetch(AI.routes.skillModel, {
                method: 'POST',
                body: JSON.stringify({ source, name, skill: skillId }),
            });
            const data = await response.json();
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao criar modelo.');

            const saved = data.template;
            const newMeta = {
                slug: saved.slug,
                name: saved.name,
                category: meta.category || 'Modelo salvo',
                badge: 'Novo · IA',
                description: 'Criado a partir de ' + (meta.name || source) + ' e pronto para reutilizar em outros clientes.',
                accent: meta.accent || '#C8794A',
                surface: meta.surface || '#0B0907',
                icon: meta.icon || 'fa-layer-group',
                custom: true,
                skill: skillId,
                skill_model: false,
                base_template: source,
                file: saved.file,
            };

            AI.templates[saved.slug] = newMeta;
            AI.skillModelCatalog[saved.slug] = newMeta;
            if (!AI.skillModels[skillId]) AI.skillModels[skillId] = [];
            if (!AI.skillModels[skillId].includes(saved.slug)) AI.skillModels[skillId].push(saved.slug);

            renderSkills(document.getElementById('skillFilter')?.value || '');
            renderSkillModels();
            renderModelOptions();
            setModel(saved.slug);
            toast(`Modelo '${saved.name}' criado e salvo.`, 'success');
        } catch (error) {
            toast(error.message, 'error');
        }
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
            const meta = message.meta || {};
            const diagnosis = meta.diagnosis
                ? `<div class="ai-diag-block" style="margin-top:0.55rem;"><strong>Causa raiz</strong><p>${escapeHtml(meta.diagnosis)}</p></div>`
                : '';
            const plan = Array.isArray(meta.plan) && meta.plan.length
                ? `<div class="ai-diag-block" style="margin-top:0.55rem;"><strong>Plano do agente</strong><ol>${meta.plan.map(step => `<li>${escapeHtml(step)}</li>`).join('')}</ol></div>`
                : '';
            const usage = meta.tokens_total
                ? `<div style="font-size:0.58rem; color:var(--text-muted); margin-top:0.35rem;">run #${escapeHtml(meta.run_id || '-')} · ${formatTokens(meta.tokens_total)} tokens · R$ ${formatMoney(meta.cost_brl)}</div>`
                : '';
            bubble.innerHTML = `
                <div class="ai-avatar">${avatar}</div>
                <div class="ai-text">${renderText(message.content)}${diagnosis}${plan}${usage}</div>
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
                ${proposal.diagnosis ? `<div class="ai-diag-block" style="margin:0.5rem 0.8rem;"><strong>Causa raiz</strong><p>${escapeHtml(proposal.diagnosis)}</p></div>` : ''}
                ${Array.isArray(proposal.plan) && proposal.plan.length ? `<div class="ai-diag-block" style="margin:0.5rem 0.8rem;"><strong>Plano do agente</strong><ol>${proposal.plan.map(step => `<li>${escapeHtml(step)}</li>`).join('')}</ol></div>` : ''}
                ${proposal.correction && proposal.correction.attempts && proposal.correction.attempts.length ? `<div style="padding:0.35rem 0.8rem; font-size:0.66rem; color:var(--text-muted);">Correção automática: ${proposal.correction.attempts.length} tentativa(s) · ${escapeHtml(proposal.correction.last_status || '')}</div>` : ''}
                ${mediaJobsHtml(proposal)}
                ${proposal.error ? `<div style="padding:0.5rem 0.8rem; color:#F0B3A8; font-size:0.74rem;">${escapeHtml(proposal.error)}</div>` : ''}
                <div class="ai-proposal-actions"></div>
            `;

            const actions = card.querySelector('.ai-proposal-actions');
            if (needsCorrection) {
                actions.innerHTML = `
                    <button type="button" class="btn btn-primary btn-sm" onclick="retryProposalWithAi(${proposal.id})"><i class="fas fa-wand-magic-sparkles"></i> Corrigir com IA</button>
                    ${(proposal.manual && proposal.manual.length) ? `<button type="button" class="btn btn-secondary btn-sm" onclick="openManualCorrection(${proposal.id})"><i class="fas fa-screwdriver-wrench"></i> Ajuste manual</button>` : ''}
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
        stopRunPolling();
        try {
            const response = await apiFetch(AI.routes.correct.replace('PROP', id), { method: 'POST' });
            const data = await response.json();
            if (data.proposal) upsertProposal(data.proposal);
            if (data.status !== 'success') throw new Error(data.message || 'Falha ao iniciar correção.');

            if (data.run) renderRunPanel(data.run);
            toast(data.message || 'Correção iniciada.', 'info');

            if (data.run_id) {
                pollRun(data.run_id, {
                    onUpdate: renderRunPanel,
                    onComplete: (run) => {
                        setBusy(false);
                        if (run.result && run.result.proposal) upsertProposal(run.result.proposal);
                        toast(run.status === 'failed' ? (run.error || 'Correção falhou.') : (run.result?.reply || 'Correção concluída.'), run.status === 'failed' ? 'error' : 'success');
                        loadRuns();
                    },
                    onError: (message) => {
                        setBusy(false);
                        toast('Erro ao corrigir: ' + message, 'error');
                    },
                });
            } else {
                setBusy(false);
            }
        } catch (error) {
            setBusy(false);
            toast('Erro ao corrigir: ' + error.message, 'error');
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
        stopRunPolling();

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
                setBusy(false);
                return;
            }

            AI.conversationId = data.conversation_id || AI.conversationId;
            AI.activeRunId = data.run_id;
            AI.activeRunStartedAt = Date.now();
            if (data.run) renderRunPanel(data.run);

            toast('Execução iniciada. Acompanhe as etapas abaixo.', 'info');

            pollRun(data.run_id, {
                onUpdate: renderRunPanel,
                onComplete: (run) => {
                    setBusy(false);
                    applyChatResult(run.result || {}, run);
                    document.getElementById('aiPrompt')?.focus();
                },
                onError: (message) => {
                    setBusy(false);
                    pushMessage('assistant', '⚠️ Não foi possível acompanhar a execução: ' + message);
                    toast(message, 'error');
                },
            });
        } catch (error) {
            pushMessage('assistant', '⚠️ Não foi possível falar com o servidor: ' + error.message);
            toast('Erro de conexão.', 'error');
            setBusy(false);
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
            AI.messages = (conv.messages || []).map(m => ({ role: m.role, content: m.content, meta: m.meta || {} }));
            stopRunPolling();
            AI.activeRunId = null;
            document.getElementById('aiRunPanel').style.display = 'none';
            AI.proposals = conv.proposals || [];
            AI.skills = conv.skills || [];
            AI.gaps = conv.gaps || null;
            renderSkills();
            renderSkillModels();
            renderModelOptions();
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
        stopRunPolling();
        AI.activeRunId = null;
        AI.conversationId = null;
        AI.messages = [];
        AI.proposals = [];
        AI.files = [...AI.defaultFiles];
        document.getElementById('aiPrompt').value = '';
        document.getElementById('aiProposals').innerHTML = '';
        document.getElementById('aiRunPanel').style.display = 'none';
        document.querySelectorAll('.ai-conv').forEach(el => el.classList.remove('active'));
        renderMessages();
        loadGaps();
        loadKit();
        updateEmptyState();
        syncWizardSteps();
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

    function syncWizardSteps() {
        const isCode = AI.mode === 'app';
        const page = AI.pages.find(p => p.id === AI.pageId);
        const step1Ok = isCode || Boolean(page);

        const w1 = document.getElementById('wizStep1');
        const w2 = document.getElementById('wizStep2');
        const w3 = document.getElementById('wizStep3');
        const card1 = document.getElementById('stepCard1');
        const b1 = document.getElementById('stepBadge1');
        const banner = document.getElementById('aiContextBanner');
        const targetPill = document.getElementById('ctxTargetPill');
        const modelPill = document.getElementById('ctxModelPill');

        if (w1) {
            w1.classList.toggle('is-done', step1Ok);
            w1.classList.toggle('is-active', !step1Ok);
        }
        if (w2) {
            w2.classList.toggle('is-done', step1Ok && Boolean(AI.model));
            w2.classList.toggle('is-active', step1Ok && !AI.model);
        }
        if (w3) {
            w3.classList.toggle('is-active', step1Ok);
            w3.classList.toggle('is-done', false);
        }
        if (card1) card1.classList.toggle('is-warning', !step1Ok);
        if (b1) {
            b1.textContent = step1Ok ? (isCode ? 'Modo Código' : 'Selecionada') : 'Escolha 1º';
            b1.className = 'ai-step-badge ' + (step1Ok ? 'is-ok' : 'is-warn');
        }

        const select = document.getElementById('modelSelect');
        const opt = select ? select.selectedOptions[0] : null;
        const modelName = opt?.dataset?.name || AI.model || 'Modelo padrão';

        if (banner) banner.classList.toggle('is-warn', !step1Ok);
        if (targetPill) {
            if (isCode) {
                targetPill.innerHTML = `<i class="fas fa-code"></i> Modo Código (Blade / Serviços)`;
            } else if (page) {
                targetPill.innerHTML = `<i class="fas fa-check-circle" style="color:#6EE7B7;"></i> ${escapeHtml(page.name)}`;
            } else {
                targetPill.innerHTML = `<i class="fas fa-triangle-exclamation" style="color:#FCD34D;"></i> Passo 1: selecione uma página à esquerda antes de editar`;
            }
        }
        if (modelPill) {
            modelPill.innerHTML = `<i class="fas fa-layer-group"></i> ${escapeHtml(modelName)}`;
        }
        const ctxPreviewBtn = document.getElementById('ctxPreviewBtn');
        if (ctxPreviewBtn) {
            ctxPreviewBtn.style.display = page ? '' : 'none';
        }
        if (typeof syncLiveMiniPreview === 'function') syncLiveMiniPreview();
    }

    function askAiOperatorHelp(promptText) {
        if (typeof setHub === 'function') setHub('chat');
        const input = document.getElementById('aiPrompt');
        if (!input) return;
        input.value = promptText;
        input.focus();
        if (AI.mode === 'page' && !AI.pageId) {
            const sel = document.getElementById('pageSelect');
            if (sel) sel.focus();
            toast('Selecione uma página no Passo 1 primeiro (ou clique em Enviar para suporte geral).', 'warning');
            return;
        }
        sendPrompt();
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
        const urlParams = new URLSearchParams(window.location.search);
        const paramSkill = urlParams.get('skill');
        const paramModel = urlParams.get('model');
        if (paramSkill && !AI.skills.includes(paramSkill)) {
            AI.skills.push(paramSkill);
        }
        if (paramModel && AI.templates[paramModel]) {
            AI.model = paramModel;
        }

        renderFiles();
        renderSkills();
        renderSkillModels();
        renderModelOptions();
        if (paramModel && AI.templates[paramModel] && typeof setModel === 'function') {
            setModel(paramModel);
        }
        loadGaps();
        loadKit();
        updateEmptyState();
        syncWizardSteps();

        if (AI.conversationId) {
            loadConversation(AI.conversationId);
        }
    });
</script>
@include('admin.partials.hover-preview-stage')
@endsection
