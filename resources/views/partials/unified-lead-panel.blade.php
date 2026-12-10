<!-- Unified Lead Side-Panel (Pure CSS, High Contrast) -->
<style>
    .unified-panel-overlay {
        position: fixed;
        inset: 0;
        background: rgba(6,5,4, 0.72);
        backdrop-filter: blur(5px);
        z-index: 1040;
        display: none;
        opacity: 0;
        transition: opacity 0.25s ease;
    }
    .unified-panel {
        position: fixed;
        top: 0;
        right: -620px;
        width: 100%;
        max-width: 600px;
        height: 100vh;
        background: var(--bg-surface, #110D0A);
        z-index: 1050;
        display: flex;
        flex-direction: column;
        transition: right 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: -10px 0 40px rgba(0, 0, 0, 0.65);
        border-left: 1px solid var(--border-strong);
    }
    .unified-panel.open { right: 0; }
    .unified-panel-overlay.open { display: block; opacity: 1; }
    .up-header {
        padding: 1.2rem 1.3rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        background: linear-gradient(180deg, rgba(30,23,17,0.9), rgba(17,13,10,0.95));
    }
    .up-tabs {
        display: flex;
        border-bottom: 1px solid var(--border-color);
        background: rgba(11,9,7, 0.35);
    }
    .up-tab {
        flex: 1;
        padding: 0.85rem 0.5rem;
        text-align: center;
        background: none;
        border: none;
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 0.82rem;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
    }
    .up-tab:hover { color: #FFF9F0; background: rgba(246, 239, 228, 0.04); }
    .up-tab.active { color: var(--accent); border-bottom-color: var(--primary); background: rgba(200,121,74, 0.10); }
    .up-body { flex: 1; overflow-y: auto; padding: 1.15rem 1.25rem; }
    .up-tab-pane { display: none; }
    .up-tab-pane.active { display: block; }
    .up-box {
        background: linear-gradient(170deg, rgba(28,22,17,0.9), rgba(17,13,10,0.96));
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 1rem;
        margin-bottom: 0.85rem;
    }
    .up-skeleton {
        background: linear-gradient(90deg, rgba(255,255,255,0.04) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.04) 75%);
        background-size: 200% 100%;
        animation: upLoad 1.4s infinite;
        border-radius: 8px;
    }
    @keyframes upLoad { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
</style>

<div class="unified-panel-overlay" id="unifiedPanelOverlay" onclick="closeUnifiedPanel()"></div>
<div class="unified-panel" id="unifiedPanel">
    <div class="up-header">
        <div style="min-width: 0;">
            <div style="display:flex; align-items:center; gap:0.55rem; flex-wrap:wrap;">
                <span id="up-lead-tier" class="tier-badge" style="background: var(--primary-soft); color: var(--primary);">-</span>
                <h3 id="up-lead-name" style="font-family: var(--font-display); font-size: 1.35rem; font-weight: 400; color: #FFF9F0; margin: 0;">Carregando...</h3>
            </div>
            <div id="up-lead-meta" style="font-size: 0.82rem; color: var(--text-secondary); margin-top: 0.35rem;">--</div>
        </div>
        <button type="button" class="modal-close" onclick="closeUnifiedPanel()" aria-label="Fechar Painel">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="up-tabs">
        <button type="button" class="up-tab active" onclick="switchUnifiedTab('geral')" id="tab-btn-geral"><i class="fas fa-id-card"></i> Perfil</button>
        <button type="button" class="up-tab" onclick="switchUnifiedTab('gerador')" id="tab-btn-gerador"><i class="fas fa-globe"></i> Páginas</button>
        <button type="button" class="up-tab" onclick="switchUnifiedTab('financeiro')" id="tab-btn-financeiro"><i class="fas fa-file-contract"></i> Contrato</button>
        <button type="button" class="up-tab" onclick="switchUnifiedTab('historico')" id="tab-btn-historico"><i class="fas fa-clock-rotate-left"></i> Histórico</button>
    </div>

    <div class="up-body">
        <div id="up-loader" style="display: flex; flex-direction: column; gap: 0.85rem;">
            <div class="up-skeleton" style="height: 76px;"></div>
            <div class="up-skeleton" style="height: 140px;"></div>
            <div class="up-skeleton" style="height: 80px;"></div>
        </div>

        <!-- Tab: Geral & Inteligência -->
        <div class="up-tab-pane" id="tab-content-geral">
            <div class="up-box">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
                    <span style="font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); letter-spacing:0.06em;">Inteligência & Consciência</span>
                    <span id="up-lead-awareness" class="badge badge-primary">--</span>
                </div>
                <div id="up-awareness-desc" style="font-size:0.82rem; color:var(--text-secondary); margin-bottom:0.85rem;">--</div>
                <div style="font-size:0.78rem; color:var(--accent); font-weight:600; margin-bottom:0.85rem;">
                    <i class="fas fa-lightbulb"></i> Próxima Ação: <span id="up-awareness-action">--</span>
                </div>

                <!-- Score Breakdown Bars -->
                <div id="up-score-breakdown" style="display:grid; grid-template-columns:1fr 1fr; gap:0.65rem; padding-top:0.75rem; border-top:1px solid var(--border-color);"></div>
            </div>

            <div class="up-box">
                <div style="font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); letter-spacing:0.06em; margin-bottom:0.75rem;">Dados de Contato</div>
                <div style="display:grid; gap:0.55rem; font-size:0.88rem;">
                    <div><i class="fas fa-phone" style="color:var(--accent); width:20px;"></i> <span id="up-lead-phone">--</span></div>
                    <div><i class="fas fa-envelope" style="color:var(--success); width:20px;"></i> <span id="up-lead-email">--</span></div>
                    <div><i class="fas fa-globe" style="color:var(--primary); width:20px;"></i> <span id="up-lead-website">--</span></div>
                    <div><i class="fas fa-map-marker-alt" style="color:var(--warning); width:20px;"></i> <span id="up-lead-address">--</span></div>
                </div>
                <div style="margin-top:0.85rem; padding-top:0.75rem; border-top:1px dashed var(--border-color); font-size:0.78rem; color:var(--text-secondary); display:flex; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;">
                    <span>Capturado: <strong id="up-lead-created" style="color:var(--text-primary);">--</strong></span>
                    <span>Atualizado: <strong id="up-lead-updated" style="color:var(--text-primary);">--</strong></span>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.75rem;">
                <button type="button" class="btn btn-success" id="up-wa-btn" onclick="openPanelWhatsApp()">
                    <i class="fab fa-whatsapp"></i> Chamar WhatsApp
                </button>
                <button type="button" class="btn btn-primary" onclick="switchUnifiedTab('gerador')">
                    <i class="fas fa-wand-magic-sparkles"></i> Gerar / Ver Página
                </button>
            </div>
        </div>

        <!-- Tab: Gerador de Páginas -->
        <div class="up-tab-pane" id="tab-content-gerador">
            <div class="up-box">
                <div style="font-size:0.78rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.65rem;">Gerar Nova Landing Page</div>
                <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
                    <select id="up-template-select" class="form-select" style="flex:1; min-width:180px;">
                        <option value="template-base">Editorial Premium</option>
                        <option value="template-corporate">Corporativo Executive</option>
                        <option value="template-conversion">Landing Express Pro</option>
                    </select>
                    <button type="button" class="btn btn-primary btn-sm" onclick="generatePageFromPanel()">
                        <i class="fas fa-bolt"></i> Gerar Agora
                    </button>
                </div>
            </div>

            <div id="up-generator-empty" class="alert alert-warning" style="display:none;">
                <i class="fas fa-circle-info"></i> Nenhuma página gerada para este lead ainda.
            </div>

            <div id="up-generator-list" style="display:none;">
                <div style="font-size:0.78rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.6rem;">Páginas Geradas</div>
                <div id="up-pages-container" style="display:flex; flex-direction:column; gap:0.6rem;"></div>
            </div>

            <div id="up-preview-container" style="display:none; margin-top:1rem; border:1px solid var(--border-strong); border-radius:12px; overflow:hidden; height:420px; background:#FFF;">
                <div style="background:#1A1410; padding:0.45rem 0.75rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-color);">
                    <span style="font-size:0.76rem; color:var(--text-secondary);"><i class="fas fa-eye"></i> Preview Ao Vivo</span>
                    <div style="display:flex; gap:0.5rem;">
                        <a id="up-preview-ext" href="#" target="_blank" class="btn btn-secondary btn-sm" style="padding:0.2rem 0.55rem; font-size:0.72rem;"><i class="fas fa-up-right-from-square"></i></a>
                        <button type="button" onclick="document.getElementById('up-preview-container').style.display='none'" class="btn btn-danger btn-sm" style="padding:0.2rem 0.55rem; font-size:0.72rem;"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <iframe id="up-preview-iframe" style="width:100%; height:calc(100% - 36px); border:none;"></iframe>
            </div>
        </div>

        <!-- Tab: Financeiro & Contrato -->
        <div class="up-tab-pane" id="tab-content-financeiro">
            <form id="up-financial-form" onsubmit="submitUnifiedFinancial(event)" class="up-box">
                <input type="hidden" id="up-fin-lead-id">
                <div class="form-group">
                    <label class="form-label">Valor Mensal / Ticket (R$)</label>
                    <input type="text" id="up-fin-ticket" class="form-control" placeholder="Ex: 1500,00" required>
                </div>
                <div class="grid-2" style="gap:0.75rem;">
                    <div class="form-group">
                        <label class="form-label">Status do Contrato</label>
                        <select id="up-fin-status" class="form-select">
                            <option value="sem_contrato">Sem Contrato</option>
                            <option value="ativo">Ativo</option>
                            <option value="cancelado">Cancelado</option>
                            <option value="expirado">Expirado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Duração (Meses)</label>
                        <input type="number" id="up-fin-duration" class="form-control" min="1" max="60" value="12">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Observações / Escopo</label>
                    <textarea id="up-fin-notes" class="form-control" rows="2" placeholder="Ex: Criação de LP + Gestão de Tráfego..."></textarea>
                </div>
                <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-success" style="flex:1;" id="up-fin-submit-btn"><i class="fas fa-save"></i> Salvar Contrato</button>
                    <a id="up-contract-doc-btn" href="#" target="_blank" class="btn btn-secondary"><i class="fas fa-file-pdf"></i> Gerar Minuta</a>
                </div>
                <div id="up-fin-msg" style="display:none; margin-top:0.75rem; font-size:0.84rem; text-align:center;"></div>
            </form>
        </div>

        <!-- Tab: Histórico -->
        <div class="up-tab-pane" id="tab-content-historico">
            <div id="up-history-timeline" style="border-left: 2px solid var(--border-strong); margin-left: 8px; padding-left: 16px;"></div>
        </div>
    </div>
</div>

<script>
    let currentUnifiedLead = null;

    function switchUnifiedTab(tabName) {
        document.querySelectorAll('.up-tab').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.up-tab-pane').forEach(el => el.classList.remove('active'));
        document.getElementById('tab-btn-' + tabName)?.classList.add('active');
        document.getElementById('tab-content-' + tabName)?.classList.add('active');
    }

    function openUnifiedPanel(leadId, defaultTab = 'geral') {
        document.getElementById('unifiedPanelOverlay').classList.add('open');
        document.getElementById('unifiedPanel').classList.add('open');
        document.getElementById('up-loader').style.display = 'flex';
        document.querySelectorAll('.up-tab-pane').forEach(el => el.classList.remove('active'));
        document.getElementById('up-preview-container').style.display = 'none';

        fetch(`/admin/leads/${leadId}/details`, { headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    populateUnifiedPanel(data.lead);
                    document.getElementById('up-loader').style.display = 'none';
                    switchUnifiedTab(defaultTab);
                }
            })
            .catch(() => {
                document.getElementById('up-loader').innerHTML = '<div class="alert alert-danger">Erro ao carregar detalhes do lead.</div>';
            });
    }

    function closeUnifiedPanel() {
        document.getElementById('unifiedPanelOverlay').classList.remove('open');
        document.getElementById('unifiedPanel').classList.remove('open');
    }

    function populateUnifiedPanel(lead) {
        currentUnifiedLead = lead;

        const tierMeta = lead.tier_meta || { color: '#C6B8A8', bg: 'rgba(198,184,168,0.16)' };
        const awMeta = lead.awareness_meta || { label: 'Inconsciente', color: '#D86B5A', bg: 'rgba(216,107,90,0.16)', desc: '', action: '' };

        const tierEl = document.getElementById('up-lead-tier');
        tierEl.innerText = lead.priority_tier || 'C';
        tierEl.style.background = tierMeta.bg;
        tierEl.style.color = tierMeta.color;

        document.getElementById('up-lead-name').innerText = lead.name;
        document.getElementById('up-lead-meta').innerText = `${lead.niche || 'Geral'} · Score ${lead.profile_score ?? 0}/100 · AQC ${lead.aqc ?? 0}%`;

        const awBadge = document.getElementById('up-lead-awareness');
        awBadge.innerText = awMeta.label;
        awBadge.style.background = awMeta.bg;
        awBadge.style.color = awMeta.color;
        document.getElementById('up-awareness-desc').innerText = awMeta.desc || '';
        document.getElementById('up-awareness-action').innerText = awMeta.action || '';

        const bd = lead.score_breakdown || {};
        const metrics = [
            { label: 'Completude', val: bd.completeness ?? 0, max: bd.completeness_max ?? 45, color: '#8FAEBF' },
            { label: 'Oportunidade Digital', val: bd.digital_opportunity ?? 0, max: bd.digital_opportunity_max ?? 30, color: '#C8794A' },
            { label: 'Reputação', val: bd.reputation ?? 0, max: bd.reputation_max ?? 15, color: '#E0A23E' },
            { label: 'Engajamento', val: bd.engagement ?? 0, max: bd.engagement_max ?? 10, color: '#86B08A' },
        ];
        document.getElementById('up-score-breakdown').innerHTML = metrics.map(m => {
            const pct = m.max > 0 ? Math.round((m.val / m.max) * 100) : 0;
            return `<div>
                <div style="display:flex; justify-content:space-between; font-size:0.74rem; color:var(--text-secondary);">
                    <span>${m.label}</span><strong>${m.val}/${m.max}</strong>
                </div>
                <div class="aqc-meter"><div class="aqc-fill" style="width:${pct}%; background:${m.color};"></div></div>
            </div>`;
        }).join('');

        document.getElementById('up-lead-phone').innerText = lead.phone || 'Sem Telefone';
        document.getElementById('up-lead-email').innerText = lead.email || 'Sem E-mail';
        document.getElementById('up-lead-website').innerHTML = lead.website
            ? `<a href="${lead.website}" target="_blank" style="color:var(--accent); text-decoration:underline;">${lead.website}</a>`
            : 'Sem Site';
        document.getElementById('up-lead-address').innerText = lead.address || 'Sem Endereço';
        document.getElementById('up-lead-created').innerText = new Date(lead.created_at).toLocaleString('pt-BR');
        document.getElementById('up-lead-updated').innerText = new Date(lead.updated_at).toLocaleString('pt-BR');

        // Financeiro
        document.getElementById('up-fin-lead-id').value = lead.id;
        document.getElementById('up-fin-ticket').value = lead.ticket_value || '';
        document.getElementById('up-fin-status').value = lead.contract_status || 'sem_contrato';
        document.getElementById('up-fin-duration').value = lead.contract_duration_months || 12;
        document.getElementById('up-fin-notes').value = lead.contract_notes || '';
        document.getElementById('up-contract-doc-btn').href = `/admin/financial/${lead.id}/contract-preview`;
        document.getElementById('up-fin-msg').style.display = 'none';

        // Páginas Geradas (fixed route URL!)
        const pagesContainer = document.getElementById('up-pages-container');
        pagesContainer.innerHTML = '';
        if (lead.generated_pages && lead.generated_pages.length > 0) {
            document.getElementById('up-generator-empty').style.display = 'none';
            document.getElementById('up-generator-list').style.display = 'block';
            lead.generated_pages.forEach(page => {
                const url = `/admin/page-generator/preview/${page.id}`;
                const div = document.createElement('div');
                div.style.cssText = 'background:var(--bg-card); border:1px solid var(--border-color); padding:0.75rem; border-radius:10px; display:flex; justify-content:space-between; align-items:center; gap:0.5rem;';
                div.innerHTML = `
                    <div>
                        <strong style="display:block; font-size:0.88rem;">${page.template_name}</strong>
                        <small style="color:var(--text-muted);">${new Date(page.updated_at).toLocaleString('pt-BR')}</small>
                    </div>
                    <div style="display:flex; gap:0.4rem;">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="showPanelPreview('${url}')"><i class="fas fa-eye"></i> Preview</button>
                        <a href="${url}" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-up-right-from-square"></i></a>
                    </div>`;
                pagesContainer.appendChild(div);
            });
        } else {
            document.getElementById('up-generator-empty').style.display = 'flex';
            document.getElementById('up-generator-list').style.display = 'none';
        }

        // Histórico
        const timeline = document.getElementById('up-history-timeline');
        timeline.innerHTML = '';
        if (lead.activities && lead.activities.length > 0) {
            lead.activities.forEach(act => {
                const div = document.createElement('div');
                div.style.cssText = 'position:relative; margin-bottom:1.15rem;';
                div.innerHTML = `
                    <div style="position:absolute; left:-22px; top:3px; width:10px; height:10px; border-radius:50%; background:var(--primary);"></div>
                    <div style="font-size:0.74rem; color:var(--text-muted);">${new Date(act.created_at).toLocaleString('pt-BR')}</div>
                    <div style="font-size:0.86rem; color:var(--text-primary); margin-top:2px;">${act.description}</div>`;
                timeline.appendChild(div);
            });
        } else {
            timeline.innerHTML = '<p style="color:var(--text-secondary); font-size:0.84rem;">Nenhuma atividade registrada ainda.</p>';
        }
    }

    function showPanelPreview(url) {
        document.getElementById('up-preview-container').style.display = 'block';
        document.getElementById('up-preview-ext').href = url;
        document.getElementById('up-preview-iframe').src = url;
    }

    async function openPanelWhatsApp() {
        if (!currentUnifiedLead) return;
        if (!currentUnifiedLead.phone) {
            if (typeof showToast === 'function') showToast('Este lead não possui telefone cadastrado.', 'warning');
            return;
        }
        if (typeof openDynamicWhatsApp === 'function') {
            openDynamicWhatsApp(currentUnifiedLead.id);
            return;
        }
        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch(`/admin/prospecting/get-whatsapp-link/${currentUnifiedLead.id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token }
            });
            const data = await res.json();
            if (res.ok && data.url) {
                window.open(data.url, '_blank');
            }
        } catch (e) {
            window.open(`https://wa.me/${currentUnifiedLead.phone.replace(/\D/g, '')}`, '_blank');
        }
    }

    async function submitUnifiedFinancial(e) {
        e.preventDefault();
        const btn = document.getElementById('up-fin-submit-btn');
        const msg = document.getElementById('up-fin-msg');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';

        try {
            const formData = new FormData();
            formData.append('lead_id', document.getElementById('up-fin-lead-id').value);
            formData.append('ticket_value', document.getElementById('up-fin-ticket').value);
            formData.append('contract_status', document.getElementById('up-fin-status').value);
            formData.append('contract_duration_months', document.getElementById('up-fin-duration').value);
            formData.append('contract_notes', document.getElementById('up-fin-notes').value);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'));

            const res = await fetch('/admin/financial/update', { method: 'POST', body: formData });
            msg.style.display = 'block';
            if (res.ok) {
                msg.style.color = 'var(--success)';
                msg.innerText = 'Contrato e dados financeiros salvos com sucesso!';
            } else {
                msg.style.color = 'var(--danger)';
                msg.innerText = 'Erro ao salvar dados financeiros.';
            }
        } catch (err) {
            msg.style.display = 'block';
            msg.style.color = 'var(--danger)';
            msg.innerText = 'Erro de conexão.';
        }

        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Salvar Contrato';
    }

    function generatePageFromPanel() {
        if (!currentUnifiedLead) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/page-generator/${currentUnifiedLead.id}/sniff`;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const tpl = document.createElement('input');
        tpl.type = 'hidden';
        tpl.name = 'template_name';
        tpl.value = document.getElementById('up-template-select').value;

        form.appendChild(csrf);
        form.appendChild(tpl);
        document.body.appendChild(form);
        form.submit();
    }
</script>
