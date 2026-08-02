@extends('layouts.admin')

@section('title', 'Painel de Geração (Builder)')

@section('content')
<style>
    /* CSS Variables for Builder */
    :root {
        --builder-bg: #0f111a;
        --builder-panel: rgba(255, 255, 255, 0.03);
        --builder-border: rgba(255, 255, 255, 0.08);
        --builder-primary: #8B5CF6;
        --builder-primary-hover: #7C3AED;
        --builder-text: #E2E8F0;
        --builder-muted: #94A3B8;
        --builder-radius: 16px;
    }

    /* Resets & Base for Builder */
    .builder-layout * {
        box-sizing: border-box;
    }
    
    .builder-layout {
        display: grid;
        grid-template-columns: 380px 1fr;
        gap: 24px;
        align-items: start;
        margin-bottom: 2rem;
    }

    /* Mobile Fallback */
    @media (max-width: 1024px) {
        .builder-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Panels */
    .builder-panel {
        background: var(--builder-panel);
        border: 1px solid var(--builder-border);
        border-radius: var(--builder-radius);
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .builder-sidebar {
        display: flex;
        flex-direction: column;
        gap: 24px;
        position: sticky;
        top: 24px;
    }

    .panel-header {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--builder-muted);
        margin-bottom: 8px;
    }
    .panel-header .badge-step {
        background: var(--builder-primary);
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
    }

    /* Inputs & Search */
    .builder-search {
        position: relative;
    }
    .builder-search i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--builder-muted);
    }
    .builder-search input {
        width: 100%;
        background: rgba(0,0,0,0.2) !important;
        border: 1px solid var(--builder-border) !important;
        color: var(--builder-text) !important;
        padding: 12px 16px 12px 48px;
        border-radius: 12px;
        font-size: 0.95rem;
        outline: none;
        transition: border-color 0.2s;
    }
    .builder-search input:focus {
        border-color: var(--builder-primary) !important;
    }

    /* Lead List Container */
    .lead-list-container {
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-height: 300px;
        overflow-y: auto;
        padding-right: 8px;
    }
    
    /* Scrollbar Styling */
    .lead-list-container::-webkit-scrollbar { width: 6px; }
    .lead-list-container::-webkit-scrollbar-track { background: transparent; }
    .lead-list-container::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    .lead-list-container::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

    /* Lead Item */
    .lead-card {
        background: rgba(0,0,0,0.3);
        border: 1px solid transparent;
        border-radius: 12px;
        padding: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .lead-card:hover {
        background: rgba(255,255,255,0.05);
    }
    .lead-card.active {
        background: rgba(139, 92, 246, 0.1);
        border-color: var(--builder-primary);
    }
    
    .lead-card-checkbox {
        margin-top: 4px;
        accent-color: var(--builder-primary);
        width: 18px;
        height: 18px;
        cursor: pointer;
    }
    
    .lead-card-content {
        flex: 1;
        min-width: 0;
    }
    .lead-card-title {
        color: var(--builder-text);
        font-weight: 600;
        font-size: 0.95rem;
        margin: 0 0 4px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .lead-card-meta {
        color: var(--builder-muted);
        font-size: 0.8rem;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .badge-auto { background: rgba(16, 185, 129, 0.15); color: #34d399; font-size: 0.7rem; padding: 2px 8px; border-radius: 12px; }
    .badge-manual { background: rgba(245, 158, 11, 0.15); color: #fbbf24; font-size: 0.7rem; padding: 2px 8px; border-radius: 12px; }

    /* Template Card */
    .template-card {
        background: rgba(0,0,0,0.3);
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .template-card:hover {
        background: rgba(255,255,255,0.05);
    }
    .template-card.active {
        background: linear-gradient(145deg, rgba(139, 92, 246, 0.15), rgba(0,0,0,0.3));
        border-color: var(--builder-primary);
    }
    .template-icon {
        width: 48px;
        height: 48px;
        background: rgba(255,255,255,0.05);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--builder-muted);
        transition: all 0.2s ease;
    }
    .template-card.active .template-icon {
        background: var(--builder-primary);
        color: white;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
    }
    
    /* Main Action Button */
    .builder-btn {
        width: 100%;
        padding: 16px;
        border-radius: 12px;
        border: none;
        background: var(--builder-primary);
        color: white;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .builder-btn:hover:not(:disabled) {
        background: var(--builder-primary-hover);
        box-shadow: 0 4px 20px rgba(139, 92, 246, 0.3);
        transform: translateY(-2px);
    }
    .builder-btn:disabled {
        background: rgba(255,255,255,0.05);
        color: rgba(255,255,255,0.2);
        cursor: not-allowed;
    }
    .builder-btn.btn-warning-mode {
        background: #F59E0B;
        color: #000;
    }
    .builder-btn.btn-warning-mode:hover:not(:disabled) {
        background: #D97706;
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
    }

    /* Canvas Area (Right Side) */
    .canvas-container {
        background: #000;
        border: 1px solid var(--builder-border);
        border-radius: var(--builder-radius);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        min-height: 700px;
        position: relative;
    }
    
    /* Subtle dot grid pattern */
    .canvas-bg {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.07) 1.5px, transparent 1.5px);
        background-size: 28px 28px;
        pointer-events: none;
        z-index: 0;
    }

    .canvas-toolbar {
        position: relative;
        z-index: 10;
        background: rgba(15, 17, 26, 0.8);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--builder-border);
        padding: 12px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .window-controls {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .dot { width: 12px; height: 12px; border-radius: 50%; }
    .dot-r { background: #ff5f56; }
    .dot-y { background: #ffbd2e; }
    .dot-g { background: #27c93f; }
    .url-bar {
        font-family: monospace;
        color: var(--builder-muted);
        font-size: 0.85rem;
        background: rgba(0,0,0,0.3);
        padding: 4px 12px;
        border-radius: 6px;
        margin-left: 8px;
    }

    .device-toggles {
        display: flex;
        background: rgba(0,0,0,0.3);
        border-radius: 8px;
        padding: 4px;
        gap: 4px;
    }
    .device-btn {
        background: transparent;
        border: none;
        color: var(--builder-muted);
        padding: 6px 16px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .device-btn:hover { color: white; }
    .device-btn.active {
        background: rgba(255,255,255,0.1);
        color: white;
    }

    .canvas-body {
        flex: 1;
        position: relative;
        background: #090a0f;
        z-index: 5;
        display: flex;
        align-items: stretch;
        justify-content: center;
        padding: 32px 16px;
        overflow-y: auto;
    }

    .empty-state {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--builder-muted);
        text-align: center;
    }
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 16px;
        opacity: 0.5;
    }

    .iframe-box {
        width: 100%;
        height: 100%;
        min-height: 600px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        overflow: hidden;
        transition: width 0.3s ease-in-out;
        display: none;
    }
    .iframe-box iframe {
        width: 100%;
        height: 100%;
        border: none;
        display: block;
    }
    
    /* Ensure no weird spacing in the main app layout */
    .content-wrapper {
        padding-top: 0 !important;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="font-weight: 700; color: white; margin: 0;">
        <i class="fas fa-layer-group text-primary" style="margin-right: 12px;"></i> Builder Studio
    </h2>
</div>

<form action="#" method="POST" id="sniffForm">
    @csrf
    <input type="hidden" name="lead_id" id="selected_lead_id" value="">
    <input type="hidden" name="template_name" id="selected_template_name" value="">

    <div class="builder-layout">
        
        <!-- SIDEBAR -->
        <div class="builder-sidebar">
            
            <!-- STEP 1: LEADS -->
            <div class="builder-panel">
                <div class="panel-header">
                    <span class="badge-step">1</span> Fila de Leads
                </div>
                
                <div class="builder-search">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchLeadInput" placeholder="Buscar por nome ou nicho...">
                </div>

                <div class="lead-list-container">
                    @forelse($leads as $lead)
                        <div class="lead-card" 
                             data-id="{{ $lead->id }}" 
                             data-name="{{ strtolower($lead->name) }}" 
                             data-niche="{{ strtolower($lead->niche) }}" 
                             data-type="{{ $lead->website_type }}"
                             onclick="toggleLead(this)">
                             
                            <input type="checkbox" class="lead-card-checkbox" onclick="event.stopPropagation(); toggleLead(this.closest('.lead-card'))">
                            
                            <div class="lead-card-content">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h4 class="lead-card-title">{{ $lead->name }}</h4>
                                    @if($lead->website_type == 'custom')
                                        <span class="badge-auto">Auto</span>
                                    @else
                                        <span class="badge-manual">Manual</span>
                                    @endif
                                </div>
                                <p class="lead-card-meta">
                                    {{ $lead->niche }} &bull; {{ $lead->website ?? 'Sem site' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center" style="padding: 30px 10px; color: var(--builder-muted);">
                            <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 12px; opacity: 0.3;"></i>
                            <br>Nenhum lead pendente
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- STEP 2: TEMPLATES -->
            <div class="builder-panel">
                <div class="panel-header">
                    <span class="badge-step">2</span> Template
                </div>
                
                <div class="template-card" data-template="template-base" onclick="selectTemplate(this)">
                    <div class="template-icon"><i class="fas fa-magic"></i></div>
                    <div>
                        <h4 style="margin: 0 0 4px 0; color: white; font-size: 1rem; font-weight: 600;">Premium Dark</h4>
                        <p style="margin: 0; color: var(--builder-muted); font-size: 0.8rem;">Glassmorphism focado em conversão</p>
                    </div>
                </div>

                <!-- ACTION BUTTON -->
                <button type="button" class="builder-btn" id="btnSubmit" disabled onclick="handleGenerationAction()">
                    <i class="fas fa-bolt" id="btnIcon"></i>
                    <span id="btnText">Aguardando Seleção</span>
                </button>
            </div>
            
        </div>

        <!-- CANVAS -->
        <div class="canvas-container">
            <div class="canvas-bg"></div>
            
            <div class="canvas-toolbar">
                <div class="window-controls">
                    <div class="dot dot-r"></div>
                    <div class="dot dot-y"></div>
                    <div class="dot dot-g"></div>
                    <span class="url-bar">preview.local</span>
                </div>

                <div class="device-toggles">
                    <button type="button" class="device-btn" onclick="resizeCanvas('375px', this)"><i class="fas fa-mobile-alt"></i></button>
                    <button type="button" class="device-btn" onclick="resizeCanvas('768px', this)"><i class="fas fa-tablet-alt"></i></button>
                    <button type="button" class="device-btn active" onclick="resizeCanvas('100%', this)"><i class="fas fa-desktop"></i></button>
                </div>

                <div>
                    <button type="button" class="device-btn" style="background: rgba(255,255,255,0.05);" onclick="openExternalPreview()">
                        <i class="fas fa-external-link-alt"></i> Expandir
                    </button>
                </div>
            </div>

            <div class="canvas-body">
                <div class="empty-state" id="emptyState">
                    <i class="fas fa-border-none"></i>
                    <h3 style="font-size: 1.2rem; color: white; margin-bottom: 8px;">Área de Preview</h3>
                    <p style="font-size: 0.9rem; margin: 0;">Selecione um template à esquerda para renderizar.</p>
                </div>

                <div class="empty-state" id="inlineProgressState" style="display: none; width: 100%; height: 100%; flex-direction: column; justify-content: center; align-items: center;">
                    <div id="inlineLoading">
                        <div class="spinner-border" style="color: var(--builder-primary); width: 4rem; height: 4rem; margin-bottom: 24px;" role="status"></div>
                        <h4 style="color: white; font-weight: 700;">Construindo Página...</h4>
                        <p style="color: var(--builder-muted); font-size: 1rem; margin-bottom: 20px;">Analisando dados do lead e gerando código-fonte.</p>
                        <div class="progress" style="width: 300px; height: 8px; background: rgba(255,255,255,0.1); border-radius: 4px; overflow: hidden; margin: 0 auto;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%; background: var(--builder-primary);"></div>
                        </div>
                    </div>

                    <div id="inlineSuccess" style="display: none;">
                        <i class="fas fa-check-circle" style="color: #10B981; font-size: 5rem; margin-bottom: 24px;"></i>
                        <h3 style="color: white; font-weight: 700;">Geração Bem Sucedida!</h3>
                        <p id="inlineSuccessMsg" style="color: var(--builder-muted); font-size: 1rem; margin-bottom: 30px;">Todas as páginas foram processadas.</p>
                        <div style="display: flex; gap: 16px; justify-content: center;">
                            <button type="button" class="btn btn-secondary" style="padding: 12px 24px; border-radius: 8px;" onclick="window.location.reload()">Voltar</button>
                            <a href="#" id="inlineSuccessLinkBtn" class="btn" style="background: var(--builder-primary); color: white; padding: 12px 24px; border-radius: 8px; font-weight: 600; display: none;">Ver Resultados</a>
                        </div>
                    </div>

                    <div id="inlineError" style="display: none;">
                        <i class="fas fa-times-circle" style="color: #EF4444; font-size: 5rem; margin-bottom: 24px;"></i>
                        <h3 style="color: white; font-weight: 700;">Erro na Geração</h3>
                        <p id="inlineErrorMsg" style="color: var(--builder-muted); font-size: 1rem; margin-bottom: 30px;">Ocorreu um problema ao comunicar com o servidor.</p>
                        <button type="button" class="btn btn-secondary" style="padding: 12px 24px; border-radius: 8px;" onclick="resetInlineState()">Tentar Novamente</button>
                    </div>
                </div>
                
                <div class="iframe-box" id="iframeBox">
                    <iframe id="previewIframe" src="about:blank"></iframe>
                </div>
            </div>
        </div>

    </div>
</form>

<!-- MODAL: MANUAL WARNING -->
<div class="modal fade" id="manualWarnModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: var(--builder-bg); border: 1px solid var(--builder-border); border-radius: var(--builder-radius);">
      <div class="modal-header" style="border-bottom: 1px solid var(--builder-border);">
        <h5 class="modal-title" style="color: #F59E0B;"><i class="fas fa-exclamation-triangle"></i> Requer Geração Manual</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="color: var(--builder-muted); font-size: 0.95rem;">
        <p>Você selecionou leads genéricos (ex: Instagram) que não possuem site extraível.</p>
        <p>Deseja enviar estes leads para a <strong>Fila de Geração Manual</strong> onde a cópia será construída por chat?</p>
      </div>
      <div class="modal-footer" style="border-top: 1px solid var(--builder-border);">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-warning" onclick="executeGeneration()">Confirmar Envio</button>
      </div>
    </div>
  </div>
</div>



@endsection

@section('scripts')
<script>
    let activeLeads = [];
    let activeTemplate = null;

    // Search Filter
    document.getElementById('searchLeadInput').addEventListener('input', function(e) {
        const val = e.target.value.toLowerCase();
        document.querySelectorAll('.lead-card').forEach(card => {
            const name = card.getAttribute('data-name');
            const niche = card.getAttribute('data-niche');
            card.style.display = (name.includes(val) || niche.includes(val)) ? 'flex' : 'none';
        });
    });

    // Lead Selection
    function toggleLead(cardElement) {
        const id = cardElement.getAttribute('data-id');
        const type = cardElement.getAttribute('data-type');
        const checkbox = cardElement.querySelector('.lead-card-checkbox');
        
        // Toggle UI
        const isActive = cardElement.classList.contains('active');
        if (isActive) {
            cardElement.classList.remove('active');
            checkbox.checked = false;
            activeLeads = activeLeads.filter(l => l.id !== id);
        } else {
            cardElement.classList.add('active');
            checkbox.checked = true;
            if(!activeLeads.find(l => l.id === id)) {
                activeLeads.push({ id, type });
            }
        }
        
        // Update Form & Button
        document.getElementById('selected_lead_id').value = activeLeads.map(l => l.id).join(',');
        updateMainButton();
    }

    // Template Selection
    function selectTemplate(cardElement) {
        document.querySelectorAll('.template-card').forEach(c => c.classList.remove('active'));
        cardElement.classList.add('active');
        
        activeTemplate = cardElement.getAttribute('data-template');
        document.getElementById('selected_template_name').value = activeTemplate;
        
        // Update Preview Area
        document.getElementById('emptyState').style.display = 'none';
        const box = document.getElementById('iframeBox');
        box.style.display = 'block';
        box.style.opacity = '0.4';
        
        const iframe = document.getElementById('previewIframe');
        iframe.src = `/admin/page-generator/mockup/${activeTemplate}`;
        iframe.onload = () => { box.style.opacity = '1'; };

        updateMainButton();
    }

    // Main Button Logic
    function updateMainButton() {
        const btn = document.getElementById('btnSubmit');
        const icon = document.getElementById('btnIcon');
        const text = document.getElementById('btnText');
        const form = document.getElementById('sniffForm');

        if (activeLeads.length > 0 && activeTemplate) {
            btn.disabled = false;
            const hasManual = activeLeads.some(l => l.type !== 'custom');
            
            if (hasManual) {
                form.action = '/admin/page-generator/batch-manual';
                btn.className = 'builder-btn btn-warning-mode';
                icon.className = 'fas fa-hand-paper';
                text.innerText = `Processar Manual (${activeLeads.length})`;
            } else {
                form.action = '/admin/page-generator/batch-sniff';
                btn.className = 'builder-btn';
                icon.className = 'fas fa-magic';
                text.innerText = `Gerar Auto (${activeLeads.length})`;
            }
        } else {
            btn.disabled = true;
            btn.className = 'builder-btn';
            icon.className = 'fas fa-bolt';
            text.innerText = 'Aguardando Seleção';
        }
    }

    // Execution Flow
    function handleGenerationAction() {
        const hasManual = activeLeads.some(l => l.type !== 'custom');
        if (hasManual) {
            if (typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(document.getElementById('manualWarnModal')).show();
            } else {
                // Fallback se o bootstrap não estiver no window
                alert("Alguns leads selecionados requerem geração manual. Redirecionando...");
                executeGeneration();
            }
        } else {
            executeGeneration();
        }
    }

    function resetInlineState() {
        document.getElementById('inlineProgressState').style.display = 'none';
        
        if (activeTemplate) {
            document.getElementById('iframeBox').style.display = 'block';
        } else {
            document.getElementById('emptyState').style.display = 'flex';
        }
    }

    function executeGeneration() {
        // Hide warning modal if open
        const warnModalEl = document.getElementById('manualWarnModal');
        if (typeof bootstrap !== 'undefined') {
            const warnModal = bootstrap.Modal.getInstance(warnModalEl);
            if(warnModal) warnModal.hide();
        }

        // Show Inline Progress
        document.getElementById('emptyState').style.display = 'none';
        document.getElementById('iframeBox').style.display = 'none';
        
        const progressState = document.getElementById('inlineProgressState');
        progressState.style.display = 'flex';
        
        document.getElementById('inlineLoading').style.display = 'block';
        document.getElementById('inlineSuccess').style.display = 'none';
        document.getElementById('inlineError').style.display = 'none';
        
        // AJAX Request
        const form = document.getElementById('sniffForm');
        const formData = new FormData(form);
        formData.append('_accept', 'application/json');

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('inlineLoading').style.display = 'none';
            
            if (data.status === 'success' || data.success) {
                document.getElementById('inlineSuccess').style.display = 'block';
                document.getElementById('inlineSuccessMsg').innerText = data.message || "Ação concluída.";
                if (data.redirect_url) {
                    const lnk = document.getElementById('inlineSuccessLinkBtn');
                    lnk.href = data.redirect_url;
                    lnk.style.display = 'inline-block';
                }
            } else {
                document.getElementById('inlineError').style.display = 'block';
                document.getElementById('inlineErrorMsg').innerText = data.message || "Erro retornado pelo servidor.";
            }
        })
        .catch(err => {
            console.error(err);
            document.getElementById('inlineLoading').style.display = 'none';
            document.getElementById('inlineError').style.display = 'block';
            document.getElementById('inlineErrorMsg').innerText = "Erro fatal de conexão.";
        });
    }

    // Canvas Resizing
    function resizeCanvas(width, btnEl) {
        document.querySelectorAll('.device-btn').forEach(b => b.classList.remove('active'));
        btnEl.classList.add('active');
        document.getElementById('iframeBox').style.width = width;
    }

    function openExternalPreview() {
        if(activeTemplate) {
            window.open(`/admin/page-generator/mockup/${activeTemplate}`, '_blank');
        }
    }
</script>
@endsection
