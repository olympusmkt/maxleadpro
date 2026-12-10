@extends('layouts.admin')

@section('title', 'Templates de Mensagens WhatsApp')
@section('header_title', 'Templates de Mensagens WhatsApp')
@section('header_subtitle', 'Configure scripts por cenário com rotação anti-spam (Spintax) e variáveis dinâmicas [nome], [nicho] e [link_pagina].')

@section('styles')
<style>
    .msg-layout {
        display: grid;
        grid-template-columns: 360px minmax(0, 1fr);
        gap: 1.5rem;
        align-items: start;
    }
    @media (max-width: 1080px) { .msg-layout { grid-template-columns: 1fr; } }

    .mock-phone {
        width: 100%;
        max-width: 300px;
        background: #0B141A;
        border-radius: 26px;
        border: 6px solid #1E293B;
        overflow: hidden;
        margin: 1.25rem auto 0;
        box-shadow: var(--shadow-md);
    }
    .mock-phone-header {
        background: #075E54;
        color: #FFFFFF;
        padding: 0.85rem 1rem;
        font-size: 0.86rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .mock-phone-bg {
        min-height: 210px;
        padding: 1rem;
        background: #0F0B08;
    }
    .mock-bubble {
        background: #005C4B;
        color: #E9EDEF;
        padding: 0.75rem 0.9rem;
        border-radius: 12px 2px 12px 12px;
        font-size: 0.84rem;
        line-height: 1.45;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .msg-layout,
    .msg-layout > *,
    .tpl-box,
    .tpl-box form {
        min-width: 0;
        max-width: 100%;
    }
    .tpl-box {
        background: var(--bg-input);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 0.85rem;
        overflow: hidden;
    }
    .tpl-box textarea.form-control {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        word-break: break-word;
        overflow-x: hidden;
        font-size: 0.82rem;
        line-height: 1.55;
        padding-right: 1.3rem;
    }
</style>
@endsection

@section('content')
<div class="page-stack">
@php
    $scenarios = [
        'no_website_no_email' => ['title' => 'Sem Site e Sem E-mail', 'desc' => 'Leads Nível 1 (Inconsciente) — oportunidade máxima de estruturação digital.'],
        'no_website' => ['title' => 'Sem Site', 'desc' => 'Possuem e-mail mas não possuem site próprio.'],
        'generic_website' => ['title' => 'Site Genérico (Instagram / Linktree / Wix)', 'desc' => 'Leads Nível 2 — usam link genérico como site principal.'],
        'no_email' => ['title' => 'Sem E-mail Profissional', 'desc' => 'Possuem site, mas sem e-mail corporativo identificado.'],
        'complete_profile' => ['title' => 'Perfil Completo (Score Alto)', 'desc' => 'Foco em modernização de landing page, CRO e tráfego pago.'],
        'default' => ['title' => 'Padrão (Fallback)', 'desc' => 'Usado automaticamente quando nenhum cenário específico se aplica.'],
    ];
    $groupedTemplates = $templates->groupBy('scenario');
@endphp

<div class="msg-layout">
    <!-- Left: Creator + Live WhatsApp Preview -->
    <div style="position: sticky; top: 1.25rem;">
        <div class="card surface">
            <h3 class="card-title" style="margin-bottom: 0.65rem;"><i class="fab fa-whatsapp" style="color: #25D366;"></i> Novo Template</h3>
            <p style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 1rem;">
                Spintax suportado: <code>{Olá|Oi|Bom dia}</code>. Variáveis: <code>[nome]</code>, <code>[nicho]</code>, <code>[link_pagina]</code>.
            </p>
            <form action="{{ route('admin.messages.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Cenário de Disparo</label>
                    <select name="scenario" required class="form-select">
                        @foreach($scenarios as $key => $info)
                            <option value="{{ $key }}">{{ $info['title'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Mensagem</label>
                    <textarea id="new_template_textarea" name="content" required class="form-control" rows="4" placeholder="{Olá|Oi} [nome], vi sua empresa de [nicho] e preparei uma prévia: [link_pagina]" oninput="updateLivePreview(this)"></textarea>
                    <div style="display:flex; gap:0.4rem; margin-top:0.5rem; flex-wrap:wrap;">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="injectVar('new_template_textarea', '[nome]')">+ [nome]</button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="injectVar('new_template_textarea', '[nicho]')">+ [nicho]</button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="injectVar('new_template_textarea', '[link_pagina]')">+ [link_pagina]</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-save"></i> Salvar Template</button>
            </form>

            <div class="mock-phone">
                <div class="mock-phone-header">
                    <i class="fab fa-whatsapp" style="font-size: 1.1rem;"></i>
                    <span>Preview WhatsApp</span>
                </div>
                <div class="mock-phone-bg">
                    <div class="mock-bubble" id="live_preview_bubble">Digite ou clique em um template para visualizar a prévia aqui.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Scenarios List -->
    <div>
        @foreach($scenarios as $scenarioKey => $scenarioInfo)
            <div class="card surface">
                <div class="card-head" style="margin-bottom: 1rem;">
                    <div>
                        <h4 class="card-title" style="color: var(--accent);">{{ $scenarioInfo['title'] }}</h4>
                        <p class="card-subtitle">{{ $scenarioInfo['desc'] }}</p>
                    </div>
                    <span class="badge badge-neutral">{{ isset($groupedTemplates[$scenarioKey]) ? $groupedTemplates[$scenarioKey]->count() : 0 }} modelos</span>
                </div>

                @if(isset($groupedTemplates[$scenarioKey]))
                    @foreach($groupedTemplates[$scenarioKey] as $template)
                        <div class="tpl-box">
                            <form action="{{ route('admin.messages.update', $template) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="scenario" value="{{ $scenarioKey }}">
                                <textarea id="edit_textarea_{{ $template->id }}" name="content" class="form-control" rows="3" onfocus="updateLivePreview(this)" oninput="updateLivePreview(this)" required>{{ $template->content }}</textarea>
                                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.65rem; margin-top:0.7rem;">
                                    <div style="display:flex; gap:0.75rem; align-items:center; flex-wrap:wrap;">
                                        <span class="badge badge-info">Enviada {{ $template->usage_count }}x</span>
                                        <label style="font-size:0.82rem; display:flex; align-items:center; gap:0.35rem; cursor:pointer;">
                                            <input type="checkbox" name="is_active" value="1" {{ $template->is_active ? 'checked' : '' }} style="accent-color:var(--primary);">
                                            Ativa
                                        </label>
                                    </div>
                                    <div style="display:flex; gap:0.45rem;">
                                        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-save"></i> Salvar</button>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Excluir este template?')) document.getElementById('delete-form-{{ $template->id }}').submit();"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </form>
                            <form id="delete-form-{{ $template->id }}" action="{{ route('admin.messages.destroy', $template) }}" method="POST" style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @endforeach
                @else
                    <div style="font-size:0.84rem; color:var(--text-muted); padding:1rem; text-align:center; border:1px dashed var(--border-color); border-radius:10px;">
                        Nenhum template cadastrado para este cenário.
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
</div>
@endsection

@section('scripts')
<script>
    function updateLivePreview(el) {
        let text = el.value || '';
        text = text.replace(/\[nome\]/gi, 'Clínica Vértice');
        text = text.replace(/\[nicho\]/gi, 'Odontologia');
        text = text.replace(/\[link_pagina\]/gi, 'https://maxleadpro.app/preview/12');
        text = text.replace(/\{([^{}]*)\}/g, (_, p1) => {
            const opts = p1.split('|');
            return opts[Math.floor(Math.random() * opts.length)];
        });
        document.getElementById('live_preview_bubble').innerText = text.trim() || 'Digite uma mensagem para ver o preview.';
    }

    function injectVar(id, variable) {
        const ta = document.getElementById(id);
        const start = ta.selectionStart, end = ta.selectionEnd;
        ta.value = ta.value.substring(0, start) + variable + ta.value.substring(end);
        ta.focus();
        ta.selectionStart = ta.selectionEnd = start + variable.length;
        updateLivePreview(ta);
    }
</script>
@endsection
