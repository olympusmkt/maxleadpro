@extends('layouts.admin')

@section('title', 'Configurações de Mensagens WhatsApp')
@section('header_title', 'Mensagens do WhatsApp')

@section('styles')
<style>
    .scenario-section {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    .scenario-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--primary);
    }
    .scenario-desc {
        font-size: 0.85rem;
        color: var(--text-secondary);
        margin-bottom: 1.5rem;
    }
    .template-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        position: relative;
    }
    .template-card textarea {
        width: 100%;
        background: var(--bg-input);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        padding: 0.75rem;
        border-radius: 8px;
        min-height: 80px;
        resize: vertical;
        margin-bottom: 0.5rem;
    }
    .template-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .badge-count {
        background: rgba(255, 255, 255, 0.1);
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    /* Smartphone Mockup */
    .mock-phone {
        width: 280px;
        height: 550px;
        background: #111;
        border-radius: 36px;
        border: 12px solid #333;
        position: relative;
        overflow: hidden;
        margin: 2rem auto;
        box-shadow: 0 20px 40px rgba(0,0,0,0.5);
    }
    .mock-phone-header {
        background: #075E54;
        color: white;
        padding: 1.5rem 1rem 0.5rem;
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .mock-phone-bg {
        background: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png');
        height: 100%;
        padding: 1rem;
        background-size: cover;
    }
    .mock-bubble {
        background: #DCF8C6;
        color: #303030;
        padding: 0.75rem;
        border-radius: 8px 0 8px 8px;
        font-size: 0.85rem;
        width: fit-content;
        max-width: 90%;
        margin-left: auto;
        word-wrap: break-word;
        white-space: pre-wrap;
        box-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }
</style>
@endsection

@section('content')

@php
    $scenarios = [
        'no_website_no_email' => ['title' => 'Sem Site e Sem E-mail', 'desc' => 'Leads com AQC baixo (oportunidade máxima). Não possuem site e nem e-mail.'],
        'no_website' => ['title' => 'Sem Site', 'desc' => 'Leads que possuem e-mail, mas não possuem site.'],
        'generic_website' => ['title' => 'Site Genérico', 'desc' => 'Leads que usam Instagram, Facebook ou Linktree como site principal.'],
        'no_email' => ['title' => 'Sem E-mail Profissional', 'desc' => 'Leads que possuem site, mas não foi encontrado um e-mail profissional.'],
        'complete_profile' => ['title' => 'Perfil Completo (AQC Alto)', 'desc' => 'Leads com todos os dados. Foco em vender serviços avançados (Tráfego, SEO avançado).'],
        'default' => ['title' => 'Padrão (Fallback)', 'desc' => 'Mensagem padrão usada quando nenhum cenário acima se aplica perfeitamente.'],
    ];

    $groupedTemplates = $templates->groupBy('scenario');
@endphp

<div class="row" style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Form to add new template -->
    <div style="flex: 1; min-width: 300px;">
        <div class="card" style="position: sticky; top: 2rem;">
            <div class="card-header">
                <h3 class="card-title">Adicionar Nova Mensagem</h3>
            </div>
            <div class="card-body">
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1rem;">
                    Variáveis disponíveis: <strong>[nome]</strong>, <strong>[nicho]</strong><br>
                    Proteção Anti-Spam (Spintax): Use chaves e barras para rotacionar palavras. Exemplo: <code>{Olá|Oi|Bom dia}, tudo {bem|certo}?</code>
                </p>
                <form action="{{ route('admin.messages.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Cenário</label>
                        <select name="scenario" required class="status-select" style="width: 100%; border: 1px solid var(--border-color); background: var(--bg-input); padding: 0.5rem; color: var(--text-primary); border-radius: 6px;">
                            @foreach($scenarios as $key => $info)
                                <option value="{{ $key }}">{{ $info['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mensagem</label>
                        <textarea id="new_template_textarea" name="content" required placeholder="Olá [nome], somos especialistas em [nicho]..." style="width: 100%; background: var(--bg-input); border: 1px solid var(--border-color); color: var(--text-primary); padding: 0.75rem; border-radius: 8px; min-height: 120px;" onkeyup="updateLivePreview(this)"></textarea>
                        
                        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                            <button type="button" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="injectVar('new_template_textarea', '[nome]')">+ [nome]</button>
                            <button type="button" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="injectVar('new_template_textarea', '[nicho]')">+ [nicho]</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Salvar Mensagem</button>
                </form>
            </div>
        </div>
        
        <!-- Smartphone Mockup -->
        <div class="mock-phone">
            <div class="mock-phone-header">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Lead (Preview)
            </div>
            <div class="mock-phone-bg">
                <div class="mock-bubble" id="live_preview_bubble">Digite uma mensagem para ver o preview.</div>
            </div>
        </div>
    </div>

    <!-- List of templates by scenario -->
    <div style="flex: 2; min-width: 400px;">
        @foreach($scenarios as $scenarioKey => $scenarioInfo)
            <div class="scenario-section">
                <h4 class="scenario-title">{{ $scenarioInfo['title'] }}</h4>
                <p class="scenario-desc">{{ $scenarioInfo['desc'] }}</p>

                @if(isset($groupedTemplates[$scenarioKey]))
                    @foreach($groupedTemplates[$scenarioKey] as $template)
                        <div class="template-card">
                            <form action="{{ route('admin.messages.update', $template) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="scenario" value="{{ $scenarioKey }}">
                                <textarea id="edit_textarea_{{ $template->id }}" name="content" onkeyup="updateLivePreview(this)" required>{{ $template->content }}</textarea>
                                <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                                    <button type="button" class="btn btn-secondary" style="padding: 0.2rem 0.4rem; font-size: 0.7rem;" onclick="injectVar('edit_textarea_{{ $template->id }}', '[nome]')">+ [nome]</button>
                                    <button type="button" class="btn btn-secondary" style="padding: 0.2rem 0.4rem; font-size: 0.7rem;" onclick="injectVar('edit_textarea_{{ $template->id }}', '[nicho]')">+ [nicho]</button>
                                </div>
                                
                                <div class="template-actions">
                                    <div style="display: flex; gap: 1rem; align-items: center;">
                                        <span class="badge-count" title="Vezes que esta mensagem foi enviada">
                                            Enviada: <strong>{{ $template->usage_count }}</strong>
                                        </span>
                                        <label style="font-size: 0.8rem; display: flex; align-items: center; gap: 0.25rem;">
                                            <input type="checkbox" name="is_active" value="1" {{ $template->is_active ? 'checked' : '' }}>
                                            Ativa
                                        </label>
                                    </div>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <button type="submit" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.8rem;">Salvar</button>
                                        <button type="button" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.8rem;" onclick="event.preventDefault(); if(confirm('Tem certeza?')) document.getElementById('delete-form-{{ $template->id }}').submit();">Excluir</button>
                                    </div>
                                </div>
                            </form>
                            <form id="delete-form-{{ $template->id }}" action="{{ route('admin.messages.destroy', $template) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @endforeach
                @else
                    <div style="font-size: 0.85rem; color: var(--text-secondary); padding: 1rem; text-align: center; border: 1px dashed var(--border-color); border-radius: 8px;">
                        Nenhuma mensagem configurada para este cenário.
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

@endsection

@section('scripts')
<script>
    function updateLivePreview(textareaEl) {
        let text = textareaEl.value;
        // Mock the variables
        text = text.replace(/\[nome\]/gi, "João Silva");
        text = text.replace(/\[nicho\]/gi, "Odontologia");
        
        // Mock Spintax
        text = text.replace(/\{([^{}]*)\}/g, function(match, p1) {
            let options = p1.split('|');
            return options[Math.floor(Math.random() * options.length)];
        });
        
        if(!text.trim()) {
            document.getElementById('live_preview_bubble').innerText = "Digite uma mensagem para ver o preview.";
        } else {
            document.getElementById('live_preview_bubble').innerText = text;
        }
    }

    function injectVar(textareaId, variable) {
        const textarea = document.getElementById(textareaId);
        const startPos = textarea.selectionStart;
        const endPos = textarea.selectionEnd;
        textarea.value = textarea.value.substring(0, startPos) + variable + textarea.value.substring(endPos, textarea.value.length);
        textarea.focus();
        textarea.selectionStart = startPos + variable.length;
        textarea.selectionEnd = startPos + variable.length;
        updateLivePreview(textarea);
    }
</script>
@endsection
