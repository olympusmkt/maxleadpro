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
    .ai-mode-btn.active { background: var(--primary-soft); border-color: rgba(124,92,255,0.5); color: #FFF; }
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
        background: linear-gradient(135deg, rgba(124,92,255,0.35), rgba(34,211,238,0.18));
        border: 1px solid rgba(124,92,255,0.35); color: #EDE9FE;
    }
    .ai-bubble { display: flex; gap: 0.65rem; align-items: flex-start; }
    .ai-bubble.user { flex-direction: row-reverse; }
    .ai-avatar {
        width: 30px; height: 30px; border-radius: 9px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 0.72rem;
        background: rgba(148,163,184,0.14); color: var(--text-secondary); border: 1px solid var(--border-color);
    }
    .ai-bubble.user .ai-avatar { background: var(--primary-soft); color: #DDD6FE; border-color: rgba(124,92,255,0.3); }
    .ai-text {
        max-width: 86%; padding: 0.7rem 0.9rem; border-radius: 12px; font-size: 0.86rem; line-height: 1.55;
        background: rgba(255,255,255,0.035); border: 1px solid var(--border-color); color: var(--text-primary);
        white-space: normal; word-break: break-word;
    }
    .ai-bubble.user .ai-text { background: rgba(124,92,255,0.12); border-color: rgba(124,92,255,0.24); }
    .ai-text pre { background: rgba(0,0,0,0.35); border-radius: 8px; padding: 0.6rem; overflow-x: auto; font-size: 0.74rem; margin: 0.4rem 0; }
    .ai-text code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }

    .ai-proposal {
        border: 1px solid rgba(124,92,255,0.35); border-radius: 12px; overflow: hidden; background: rgba(124,92,255,0.05);
    }
    .ai-proposal-head {
        display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; flex-wrap: wrap;
        padding: 0.6rem 0.8rem; background: rgba(124,92,255,0.1); border-bottom: 1px solid rgba(124,92,255,0.2);
        font-size: 0.78rem;
    }
    .ai-proposal-diff {
        max-height: 260px; overflow: auto; margin: 0; padding: 0.7rem 0.85rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.72rem; line-height: 1.5;
        background: #070A12; color: #CBD5E1; white-space: pre-wrap; word-break: break-word;
    }
    .ai-proposal-diff .d-add { color: #4ADE80; }
    .ai-proposal-diff .d-del { color: #F87171; }
    .ai-proposal-diff .d-head { color: #93C5FD; font-weight: 700; }
    .ai-proposal-actions { display: flex; gap: 0.4rem; flex-wrap: wrap; padding: 0.6rem 0.8rem; border-top: 1px solid rgba(124,92,255,0.18); }

    .ai-composer { border-top: 1px solid var(--border-color); padding: 0.85rem 1rem 1rem; background: var(--bg-surface); }
    .ai-composer textarea {
        width: 100%; resize: vertical; min-height: 74px; max-height: 220px;
        background: var(--bg-input, rgba(0,0,0,0.2)); color: var(--text-primary);
        border: 1px solid var(--border-color); border-radius: 10px; padding: 0.7rem 0.85rem;
        font-size: 0.86rem; line-height: 1.5; outline: none;
    }
    .ai-composer textarea:focus { border-color: rgba(124,92,255,0.55); box-shadow: 0 0 0 3px rgba(124,92,255,0.12); }
    .ai-composer-bar { display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; margin-top: 0.55rem; flex-wrap: wrap; }
    .ai-chips { display: flex; gap: 0.35rem; flex-wrap: wrap; }
    .ai-chip {
        border: 1px dashed var(--border-color); background: transparent; color: var(--text-secondary);
        border-radius: 999px; padding: 0.25rem 0.6rem; font-size: 0.7rem; cursor: pointer;
    }
    .ai-chip:hover { color: #FFF; border-color: rgba(124,92,255,0.5); }
    .ai-conv-list { max-height: 230px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.3rem; }
    .ai-conv {
        display: flex; align-items: center; gap: 0.45rem; justify-content: space-between;
        padding: 0.42rem 0.55rem; border-radius: 8px; font-size: 0.76rem; color: var(--text-secondary);
        border: 1px solid transparent; cursor: pointer;
    }
    .ai-conv:hover, .ai-conv.active { background: rgba(124,92,255,0.1); border-color: rgba(124,92,255,0.28); color: #FFF; }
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
    .ai-sector.has-img { border-color: rgba(34,197,94,0.4); color: #86EFAC; background: rgba(34,197,94,0.07); }
    .ai-busy { display: none; align-items: center; gap: 0.5rem; font-size: 0.76rem; color: var(--accent); }
    .ai-busy.on { display: inline-flex; }
    .ai-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--accent); animation: aiPulse 1s infinite alternate; }
    @keyframes aiPulse { from { opacity: 0.3; transform: scale(0.8); } to { opacity: 1; transform: scale(1.15); } }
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
                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Deixe o hero mais persuasivo e específico para o setor</button>
                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Troque as imagens pelas do setor e ajuste os textos</button>
                    <button type="button" class="ai-chip" onclick="useSuggestion(this)">Revise ortografia, acentuação e clareza de toda a página</button>
                </div>
            </div>
        </div>

        <div id="aiProposals" style="padding: 0 1.15rem; display:flex; flex-direction:column; gap:0.75rem;"></div>

        <div class="ai-composer">
            <textarea id="aiPrompt" placeholder="Ex.: Ajuste a página para o setor de advocacia: hero mais direto, serviços de direito de família e trabalhista, imagens do acervo do setor." onkeydown="composerKeydown(event)"></textarea>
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
    <div class="modal-box" style="max-width: 560px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-gear" style="color:var(--accent);"></i> Configurar IA</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('aiSettingsModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <form id="aiSettingsForm" onsubmit="saveAiSettings(event)">
            <div class="form-group">
                <label class="form-label">Provedor</label>
                <select id="aiProvider" name="provider" class="form-select" onchange="applyProviderDefaults()">
                    @foreach($providers as $key => $provider)
                        <option value="{{ $key }}" data-base="{{ $provider['default_base_url'] }}" data-model="{{ $provider['default_model'] }}" data-hint="{{ $provider['hint'] }}">{{ $provider['label'] }}</option>
                    @endforeach
                </select>
                <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.3rem;" id="aiProviderHint">{{ $providers['deepseek']['hint'] }}</div>
            </div>
            <div class="grid-2" style="gap:0.75rem;">
                <div class="form-group">
                    <label class="form-label">Modelo</label>
                    <input type="text" id="aiModel" name="model" class="form-control" placeholder="gpt-4o-mini" required>
                </div>
                <div class="form-group">
                    <label class="form-label">URL Base</label>
                    <input type="text" id="aiBaseUrl" name="base_url" class="form-control" placeholder="https://api.openai.com/v1" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Chave da API</label>
                <input type="password" id="aiApiKey" name="api_key" class="form-control" autocomplete="off" placeholder="Cole a chave (fica criptografada no servidor)">
                <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.3rem;" id="aiKeyHint"></div>
            </div>
            <div class="grid-2" style="gap:0.75rem;">
                <div class="form-group">
                    <label class="form-label">Temperatura</label>
                    <input type="number" id="aiTemperature" name="temperature" class="form-control" step="0.1" min="0" max="1.5" value="0.2">
                </div>
                <div class="form-group">
                    <label class="form-label">Máx. tokens</label>
                    <input type="number" id="aiMaxTokens" name="max_tokens" class="form-control" min="512" max="32000" value="8000">
                </div>
            </div>
            <div style="font-size:0.7rem; color:var(--text-muted); line-height:1.5; border:1px dashed var(--border-color); border-radius:8px; padding:0.55rem 0.65rem;">
                <i class="fas fa-circle-info" style="color:var(--accent);"></i>
                Em deploy serverless (Vercel), configure a chave por variáveis de ambiente (<code>AI_PROVIDER</code>, <code>AI_API_KEY</code>, <code>AI_MODEL</code>). O modo <strong>Conteúdo</strong> funciona normalmente; o modo <strong>Código</strong> é destinado a ambientes self-hosted, pois grava arquivos no servidor.
            </div>
            <div class="modal-actions" style="justify-content:space-between;">
                <button type="button" class="btn btn-secondary btn-sm" onclick="testAiConnection()"><i class="fas fa-plug"></i> Testar conexão</button>
                <div style="display:flex; gap:0.4rem;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('aiSettingsModal').classList.remove('open')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
                </div>
            </div>
            <div id="aiTestResult" style="font-size:0.76rem; margin-top:0.6rem;"></div>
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
        projectMap: @json($projectMap),
        settings: @json($settings),
        providers: @json($providers),
        routes: {
            chat: @json(route('admin.ai-studio.chat')),
            conversation: @json(route('admin.ai-studio.conversation', 'CONV')),
            destroy: @json(route('admin.ai-studio.conversation.destroy', 'CONV')),
            apply: @json(route('admin.ai-studio.proposals.apply', 'PROP')),
            reject: @json(route('admin.ai-studio.proposals.reject', 'PROP')),
            undo: @json(route('admin.ai-studio.proposals.undo', 'PROP')),
            settings: @json(route('admin.ai-studio.settings')),
            test: @json(route('admin.ai-studio.test')),
        },
        proposals: [],
        messages: [],
        busy: false,
    };

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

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
        ensureTemplateContext();
        updateTemplateButtons();
        updateEmptyState();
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
            const needsCorrection = proposal.status === 'invalid' || proposal.status === 'failed'
                || (proposal.status === 'pending' && hasPreviewErrors);

            const card = document.createElement('div');
            card.className = 'ai-proposal';
            card.innerHTML = `
                <div class="ai-proposal-head">
                    <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                        <i class="fas ${proposal.kind === 'copy' ? 'fa-pen-nib' : 'fa-code'}" style="color:var(--accent);"></i>
                        <strong>${proposal.kind === 'copy' ? 'Conteúdo da página' : 'Edição de código'}</strong>
                        ${statusBadge}
                    </div>
                    <span style="color:var(--text-muted); font-size:0.72rem;">${escapeHtml(proposal.summary || '')}</span>
                </div>
                ${proposal.diff ? `<pre class="ai-proposal-diff">${diffHtml(proposal.diff)}</pre>` : ''}
                ${proposal.error ? `<div style="padding:0.5rem 0.8rem; color:#FCA5A5; font-size:0.74rem;">${escapeHtml(proposal.error)}</div>` : ''}
                <div class="ai-proposal-actions"></div>
            `;

            const actions = card.querySelector('.ai-proposal-actions');
            if (needsCorrection) {
                actions.innerHTML = `
                    <button type="button" class="btn btn-primary btn-sm" onclick="retryProposalWithAi(${proposal.id})"><i class="fas fa-wand-magic-sparkles"></i> Corrigir com IA</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="rejectProposal(${proposal.id})"><i class="fas fa-xmark"></i> Descartar</button>
                `;
            } else if (proposal.status === 'pending') {
                actions.innerHTML = `
                    <button type="button" class="btn btn-primary btn-sm" onclick="applyProposal(${proposal.id})"><i class="fas fa-check"></i> Aplicar alterações</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="rejectProposal(${proposal.id})"><i class="fas fa-xmark"></i> Descartar</button>
                `;
            } else if (proposal.status === 'applied') {
                actions.innerHTML = `
                    ${proposal.kind === 'copy' && proposal.page_id ? `<a href="/admin/page-generator/preview/${proposal.page_id}?v=${Date.now()}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Ver página</a>` : ''}
                    <button type="button" class="btn btn-secondary btn-sm" onclick="undoProposal(${proposal.id})"><i class="fas fa-rotate-left"></i> Desfazer</button>
                `;
            }

            wrap.appendChild(card);
        });
    }

    function retryProposalWithAi(id) {
        const proposal = AI.proposals.find(p => p.id === id);
        if (!proposal) return;

        const errors = (proposal.preview || [])
            .filter(item => item.ok === false)
            .map(item => `${item.path}: ${item.error}`);
        const errorText = errors.length ? errors.join(' | ') : (proposal.error || 'trecho não encontrado');

        setMode('app');
        const input = document.getElementById('aiPrompt');
        input.value = `A proposta anterior falhou ao editar o arquivo. Erro: ${errorText}. `
            + `Corrija usando action=replace com um trecho copiado literalmente do arquivo, ou action=insert_before/insert_after usando uma âncora <!-- AI-SECTION:nome:start --> existente. `
            + `Mantenha o mesmo objetivo que eu pedi e devolva o file_ops completo.`;
        input.focus();
        toast('Pedindo correção à IA com o conteúdo real do arquivo...', 'info');
        sendPrompt();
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
            pushMessage('assistant', data.reply || 'Pedido processado.');
            if (data.proposal) upsertProposal(data.proposal);
            (data.proposals || []).forEach(upsertProposal);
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

    async function applyProposal(id) {
        if (!confirm('Aplicar esta alteração? Um backup automático será criado antes da edição.')) return;
        setBusy(true);
        try {
            const response = await apiFetch(AI.routes.apply.replace('PROP', id), { method: 'POST' });
            const data = await response.json();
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

            setMode(AI.mode);
            if (AI.pageId) {
                document.getElementById('pageSelect').value = String(AI.pageId);
                setPage(AI.pageId);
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
        const s = AI.settings;
        document.getElementById('aiProvider').value = s.provider || 'deepseek';
        const providerSelect = document.getElementById('aiProvider');
        document.getElementById('aiProviderHint').textContent = providerSelect.options[providerSelect.selectedIndex]?.dataset.hint || '';
        document.getElementById('aiModel').value = s.model || '';
        document.getElementById('aiBaseUrl').value = s.base_url || '';
        document.getElementById('aiTemperature').value = s.temperature ?? 0.2;
        document.getElementById('aiMaxTokens').value = s.max_tokens ?? 8000;
        document.getElementById('aiKeyHint').textContent = s.has_key
            ? `Chave atual: ${s.key_preview}. Deixe em branco para manter.`
            : 'Nenhuma chave configurada ainda.';
        modal.classList.add('open');
    }

    function applyProviderDefaults() {
        const select = document.getElementById('aiProvider');
        const option = select.options[select.selectedIndex];
        document.getElementById('aiBaseUrl').value = option.dataset.base || '';
        document.getElementById('aiModel').value = option.dataset.model || '';
        document.getElementById('aiProviderHint').textContent = option.dataset.hint || '';
    }

    async function saveAiSettings(event) {
        event.preventDefault();
        const form = event.target;
        const payload = {
            provider: form.provider.value,
            model: form.model.value,
            base_url: form.base_url.value,
            api_key: form.api_key.value,
            temperature: form.temperature.value,
            max_tokens: form.max_tokens.value,
        };

        try {
            const response = await apiFetch(AI.routes.settings, { method: 'POST', body: JSON.stringify(payload) });
            const data = await response.json();
            if (data.status === 'success') {
                AI.settings = data.settings;
                form.api_key.value = '';
                document.getElementById('aiKeyHint').textContent = `Chave atual: ${data.settings.key_preview || '—'}`;
                const badge = document.getElementById('aiStatusBadge');
                badge.className = 'badge badge-success';
                badge.innerHTML = '<i class="fas fa-circle-check"></i> IA conectada';
                document.getElementById('aiSettingsModal').classList.remove('open');
                toast('Configuração salva.', 'success');
            } else {
                toast(data.message || 'Falha ao salvar.', 'error');
            }
        } catch (error) {
            toast('Erro ao salvar configuração: ' + error.message, 'error');
        }
    }

    async function testAiConnection() {
        const target = document.getElementById('aiTestResult');
        target.innerHTML = '<span style="color:var(--accent);">Testando conexão...</span>';
        try {
            const response = await apiFetch(AI.routes.test, { method: 'POST' });
            const data = await response.json();
            target.innerHTML = data.status === 'success'
                ? `<span style="color:#86EFAC;">✓ ${escapeHtml(data.message)}</span>`
                : `<span style="color:#FCA5A5;">✗ ${escapeHtml(data.message)}</span>`;
        } catch (error) {
            target.innerHTML = `<span style="color:#FCA5A5;">✗ ${escapeHtml(error.message)}</span>`;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        setMode(AI.mode);
        if (AI.pageId) {
            document.getElementById('pageSelect').value = String(AI.pageId);
            setPage(AI.pageId);
        }
        renderFiles();
        updateEmptyState();

        if (AI.conversationId) {
            loadConversation(AI.conversationId);
        }
    });
</script>
@endsection
