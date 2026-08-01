<!-- Unified Lead Side-Panel -->
<style>
    .unified-panel-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(4px);
        z-index: 1040;
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .unified-panel {
        position: fixed;
        top: 0;
        right: -600px;
        width: 100%;
        max-width: 600px;
        height: 100vh;
        background: var(--bg-card);
        z-index: 1050;
        display: flex;
        flex-direction: column;
        transition: right 0.3s ease;
        box-shadow: -5px 0 30px rgba(0,0,0,0.5);
        border-left: 1px solid var(--border-color);
    }
    .unified-panel.open {
        right: 0;
    }
    .unified-panel-overlay.open {
        display: block;
        opacity: 1;
    }
    .panel-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        background: rgba(0,0,0,0.2);
    }
    .panel-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }
    .panel-subtitle {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }
    .close-panel-btn {
        background: none;
        border: none;
        color: var(--text-secondary);
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 50%;
        transition: all 0.2s;
    }
    .close-panel-btn:hover {
        background: rgba(255,255,255,0.1);
        color: white;
    }
    .panel-tabs {
        display: flex;
        border-bottom: 1px solid var(--border-color);
        background: rgba(0,0,0,0.1);
    }
    .panel-tab {
        flex: 1;
        padding: 1rem 0;
        text-align: center;
        background: none;
        border: none;
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
    }
    .panel-tab:hover {
        color: var(--text-primary);
        background: rgba(255,255,255,0.03);
    }
    .panel-tab.active {
        color: var(--primary);
        border-bottom-color: var(--primary);
        background: rgba(139, 92, 246, 0.05);
    }
    .panel-content-area {
        flex: 1;
        overflow-y: auto;
        padding: 1.5rem;
        position: relative;
    }
    .panel-tab-content {
        display: none;
    }
    .panel-tab-content.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    /* Skeleton Loader */
    .skeleton {
        background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
        border-radius: 4px;
    }
    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>

<div class="unified-panel-overlay" id="unifiedPanelOverlay" onclick="closeUnifiedPanel()"></div>
<div class="unified-panel" id="unifiedPanel">
    <div class="panel-header">
        <div>
            <div class="panel-title" id="up-lead-name"><div class="skeleton" style="width: 200px; height: 24px;"></div></div>
            <div class="panel-subtitle" id="up-lead-niche"><div class="skeleton" style="width: 100px; height: 16px; margin-top: 4px;"></div></div>
        </div>
        <button type="button" class="close-panel-btn" onclick="closeUnifiedPanel()">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    
    <div class="panel-tabs">
        <button class="panel-tab active" onclick="switchUnifiedTab('geral')" id="tab-btn-geral">Geral</button>
        <button class="panel-tab" onclick="switchUnifiedTab('financeiro')" id="tab-btn-financeiro">Financeiro</button>
        <button class="panel-tab" onclick="switchUnifiedTab('gerador')" id="tab-btn-gerador">Gerador</button>
        <button class="panel-tab" onclick="switchUnifiedTab('historico')" id="tab-btn-historico">Histórico</button>
    </div>

    <div class="panel-content-area">
        <!-- Loader during Ajax -->
        <div id="up-loader" style="display: flex; flex-direction: column; gap: 1rem;">
            <div class="skeleton" style="width: 100%; height: 60px;"></div>
            <div class="skeleton" style="width: 100%; height: 120px;"></div>
            <div class="skeleton" style="width: 100%; height: 60px;"></div>
        </div>

        <!-- Tab: Geral -->
        <div class="panel-tab-content" id="tab-content-geral">
            <div class="card mb-3" style="background: rgba(0,0,0,0.2);">
                <div style="margin-bottom: 1rem;">
                    <strong style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase;">Contato</strong>
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                        <i class="fas fa-phone text-muted"></i> <span id="up-lead-phone">--</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                        <i class="fas fa-envelope text-muted"></i> <span id="up-lead-email">--</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                        <i class="fas fa-globe text-muted"></i> <span id="up-lead-website">--</span>
                    </div>
                </div>
                <div style="margin-bottom: 1rem;">
                    <strong style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase;">Endereço</strong>
                    <p id="up-lead-address" style="margin-top: 0.5rem; margin-bottom: 0;">--</p>
                </div>
                <div style="margin-bottom: 1rem; padding-top: 0.5rem; border-top: 1px dashed rgba(255,255,255,0.1);">
                    <strong style="color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase;">Timestamps de Sistema</strong>
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; font-size: 0.85rem;">
                        <i class="fas fa-search text-muted" style="width: 14px; text-align: center;"></i> Capturado em: <span id="up-lead-created" style="color: var(--accent); font-weight: 600;">--</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; font-size: 0.85rem;">
                        <i class="fas fa-clock text-muted" style="width: 14px; text-align: center;"></i> Última atualização: <span id="up-lead-updated" style="color: var(--text-primary); font-weight: 600;">--</span>
                    </div>
                </div>
                <div>
                    <button class="btn btn-primary" id="up-wa-btn" style="width: 100%;" onclick="openPanelWhatsApp()"><i class="fab fa-whatsapp"></i> Iniciar Conversa no WhatsApp</button>
                </div>
            </div>
        </div>

        <!-- Tab: Financeiro -->
        <div class="panel-tab-content" id="tab-content-financeiro">
            <div class="alert alert-info" style="font-size: 0.85rem;">
                Atualize o status do contrato e o valor do ticket para calcular o MRR.
            </div>
            <form id="up-financial-form" onsubmit="submitUnifiedFinancial(event)">
                <input type="hidden" id="up-fin-lead-id">
                <div class="mb-3">
                    <label class="form-label">Valor do Ticket (Mensalidade)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-white">R$</span>
                        <input type="text" id="up-fin-ticket" class="form-control" placeholder="Ex: 1500,00" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status do Contrato</label>
                    <select id="up-fin-status" class="form-select">
                        <option value="sem_contrato">Sem Contrato</option>
                        <option value="ativo">Ativo</option>
                        <option value="cancelado">Cancelado</option>
                        <option value="expirado">Expirado</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success w-100" id="up-fin-submit-btn"><i class="fas fa-save"></i> Salvar Financeiro</button>
                <div id="up-fin-msg" class="mt-2 text-center" style="display: none; font-size: 0.85rem;"></div>
            </form>
        </div>

        <!-- Tab: Gerador -->
        <div class="panel-tab-content" id="tab-content-gerador">
            <div id="up-generator-empty" style="display: none;">
                <div class="alert alert-warning text-center">
                    Nenhuma página gerada para este lead ainda.
                </div>
                <div class="card p-3 text-center" style="background: rgba(0,0,0,0.2);">
                    <h5><i class="fas fa-magic text-primary"></i> Gerar Primeira Página</h5>
                    <p class="text-muted" style="font-size: 0.85rem;">Extraia dados do site original e gere uma landing page de alta conversão.</p>
                    <button class="btn btn-primary" onclick="generatePageFromPanel()"><i class="fas fa-bolt"></i> Gerar Agora (Template Base)</button>
                </div>
            </div>
            <div id="up-generator-list" style="display: none;">
                <h6 class="mb-3">Páginas Geradas</h6>
                <div id="up-pages-container" style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <!-- Injected via JS -->
                </div>
                
                <div class="mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                    <button class="btn btn-outline-primary btn-sm w-100" onclick="generatePageFromPanel()"><i class="fas fa-plus"></i> Gerar Outro Modelo</button>
                </div>
            </div>
            
            <!-- Inline iframe preview within panel -->
            <div id="up-preview-container" style="display: none; margin-top: 1.5rem; border: 1px solid #333; border-radius: 8px; overflow: hidden; height: 400px; background: #fff; position: relative;">
                <div style="background: #222; padding: 4px 10px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333;">
                    <span style="font-size: 0.75rem; color: #aaa;">Preview Ao Vivo</span>
                    <button type="button" onclick="document.getElementById('up-preview-container').style.display='none'" style="background:none;border:none;color:#ff5f56;cursor:pointer;"><i class="fas fa-times-circle"></i></button>
                </div>
                <iframe id="up-preview-iframe" style="width: 100%; height: calc(100% - 30px); border: none;"></iframe>
            </div>
        </div>

        <!-- Tab: Histórico -->
        <div class="panel-tab-content" id="tab-content-historico">
            <div id="up-history-timeline" style="border-left: 2px solid var(--border-color); margin-left: 10px; padding-left: 15px;">
                <!-- Injected via JS -->
            </div>
        </div>

    </div>
</div>

<script>
    let currentUnifiedLead = null;

    function switchUnifiedTab(tabName) {
        document.querySelectorAll('.panel-tab').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.panel-tab-content').forEach(el => el.classList.remove('active'));
        
        document.getElementById('tab-btn-' + tabName).classList.add('active');
        document.getElementById('tab-content-' + tabName).classList.add('active');
    }

    function openUnifiedPanel(leadId, defaultTab = 'geral') {
        // Show panel
        document.getElementById('unifiedPanelOverlay').classList.add('open');
        document.getElementById('unifiedPanel').classList.add('open');
        
        // Show loader, hide contents
        document.getElementById('up-loader').style.display = 'flex';
        document.querySelectorAll('.panel-tab-content').forEach(el => el.classList.remove('active'));
        
        // Hide preview if it was open
        document.getElementById('up-preview-container').style.display = 'none';

        // Fetch Lead Details via AJAX
        fetch(`/admin/leads/${leadId}/details`)
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    populateUnifiedPanel(data.lead);
                    document.getElementById('up-loader').style.display = 'none';
                    switchUnifiedTab(defaultTab);
                }
            })
            .catch(err => {
                console.error("Erro ao carregar detalhes do lead", err);
                document.getElementById('up-loader').innerHTML = '<div class="alert alert-danger">Erro ao carregar dados.</div>';
            });
    }

    function closeUnifiedPanel() {
        document.getElementById('unifiedPanelOverlay').classList.remove('open');
        document.getElementById('unifiedPanel').classList.remove('open');
    }

    function populateUnifiedPanel(lead) {
        currentUnifiedLead = lead;
        
        // Header
        document.getElementById('up-lead-name').innerText = lead.name;
        document.getElementById('up-lead-niche').innerText = lead.niche || 'Sem Nicho';
        
        // Geral
        document.getElementById('up-lead-phone').innerText = lead.phone || 'Sem Telefone';
        document.getElementById('up-lead-email').innerText = lead.email || 'Sem Email';
        document.getElementById('up-lead-website').innerText = lead.website || 'Sem Site';
        document.getElementById('up-lead-address').innerText = lead.address || 'Sem Endereço';
        
        // Timestamps
        document.getElementById('up-lead-created').innerText = new Date(lead.created_at).toLocaleString('pt-BR');
        document.getElementById('up-lead-updated').innerText = new Date(lead.updated_at).toLocaleString('pt-BR');
        
        // Financeiro
        document.getElementById('up-fin-lead-id').value = lead.id;
        document.getElementById('up-fin-ticket').value = lead.ticket_value || '';
        document.getElementById('up-fin-status').value = lead.contract_status || 'sem_contrato';
        document.getElementById('up-fin-msg').style.display = 'none';

        // Gerador
        const pagesContainer = document.getElementById('up-pages-container');
        pagesContainer.innerHTML = '';
        if (lead.generated_pages && lead.generated_pages.length > 0) {
            document.getElementById('up-generator-empty').style.display = 'none';
            document.getElementById('up-generator-list').style.display = 'block';
            
            lead.generated_pages.forEach(page => {
                const url = `/admin/generated-pages/${page.id}/preview`;
                const div = document.createElement('div');
                div.style.background = 'rgba(0,0,0,0.2)';
                div.style.padding = '0.75rem';
                div.style.borderRadius = '8px';
                div.style.display = 'flex';
                div.style.justifyContent = 'space-between';
                div.style.alignItems = 'center';
                
                div.innerHTML = `
                    <div>
                        <strong style="display: block;">${page.template_name}</strong>
                        <small class="text-muted">${new Date(page.created_at).toLocaleDateString('pt-BR')}</small>
                    </div>
                    <button class="btn btn-sm btn-secondary" onclick="showPanelPreview('${url}')"><i class="fas fa-eye"></i> Ver</button>
                `;
                pagesContainer.appendChild(div);
            });
        } else {
            document.getElementById('up-generator-empty').style.display = 'block';
            document.getElementById('up-generator-list').style.display = 'none';
        }

        // Historico
        const timeline = document.getElementById('up-history-timeline');
        timeline.innerHTML = '';
        if (lead.activities && lead.activities.length > 0) {
            lead.activities.forEach(act => {
                const div = document.createElement('div');
                div.style.position = 'relative';
                div.style.marginBottom = '1.5rem';
                
                div.innerHTML = `
                    <div style="position: absolute; left: -21px; top: 0; width: 12px; height: 12px; border-radius: 50%; background: var(--primary);"></div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">${new Date(act.created_at).toLocaleString('pt-BR')}</div>
                    <div style="font-size: 0.9rem; color: var(--text-primary);">${act.description}</div>
                `;
                timeline.appendChild(div);
            });
        } else {
            timeline.innerHTML = '<p class="text-muted text-center" style="font-size: 0.85rem;">Nenhuma atividade registrada.</p>';
        }
    }

    function showPanelPreview(url) {
        document.getElementById('up-preview-container').style.display = 'block';
        document.getElementById('up-preview-iframe').src = url;
    }

    function openPanelWhatsApp() {
        if(currentUnifiedLead) {
            if(typeof openDynamicWhatsApp === 'function') {
                openDynamicWhatsApp(currentUnifiedLead.id);
            } else {
                window.open(`https://api.whatsapp.com/send?phone=${currentUnifiedLead.phone.replace(/\D/g, '')}`, '_blank');
            }
        }
    }

    async function submitUnifiedFinancial(e) {
        e.preventDefault();
        const btn = document.getElementById('up-fin-submit-btn');
        const msg = document.getElementById('up-fin-msg');
        btn.disabled = true;
        btn.innerHTML = 'Salvando...';
        
        const leadId = document.getElementById('up-fin-lead-id').value;
        const ticket = document.getElementById('up-fin-ticket').value;
        const status = document.getElementById('up-fin-status').value;

        try {
            const formData = new FormData();
            formData.append('lead_id', leadId);
            formData.append('ticket_value', ticket);
            formData.append('contract_status', status);
            // Need CSRF token, it might not be bound if partial is decoupled, so we fetch it from a meta tag
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            formData.append('_token', token);

            const res = await fetch("/admin/financial/update", {
                method: "POST",
                body: formData
            });

            if (res.ok) {
                msg.style.display = 'block';
                msg.className = 'mt-2 text-center text-success';
                msg.innerText = 'Salvo com sucesso!';
            } else {
                msg.style.display = 'block';
                msg.className = 'mt-2 text-center text-danger';
                msg.innerText = 'Erro ao salvar.';
            }
        } catch (error) {
            msg.style.display = 'block';
            msg.className = 'mt-2 text-center text-danger';
            msg.innerText = 'Erro de rede.';
        }
        
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Salvar Financeiro';
    }

    function generatePageFromPanel() {
        if(!currentUnifiedLead) return;
        
        // Redirect to generation logic or make Ajax call to generate
        // The most direct way in the current flow is to make a form POST to sniff
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/page-generator/${currentUnifiedLead.id}/sniff`;
        
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = token;
        
        const template = document.createElement('input');
        template.type = 'hidden';
        template.name = 'template_name';
        template.value = 'template-base';
        
        form.appendChild(csrf);
        form.appendChild(template);
        document.body.appendChild(form);
        form.submit();
    }
</script>
