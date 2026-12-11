<script>
const AI = {
    isAdmin: @json($isAdmin),
    mode: @json($presetMode ?? 'page'),
    presetFile: @json($presetFile),
    step: 1,
    clientTab: 'existing',
    baseModelFilter: 'all',
    conversationId: {{ $selected?->id ?? 'null' }},
    pageId: {{ $selected?->generated_page_id ?? $presetPageId ?? 'null' }},
    leadId: null,
    files: @json($initialFiles),
    defaultFiles: @json($defaultFiles),
    pages: @json($pageOptions),
    leadsWithoutPage: @json($leadsWithoutPage ?? []),
    templates: @json($templates),
    officialSlugs: ['estilo-editorial', 'estilo-cinematografico', 'estilo-scroll-craft', 'estilo-mouse-scrub', 'estilo-motionsites', 'estilo-gsap'],
    skillsCatalog: @json($skills),
    skills: @json(data_get($selected, 'context.skills', [])),
    skillModels: @json($skillModels ?? []),
    skillModelCatalog: @json($skillModelCatalog ?? []),
    mediaStatus: @json($mediaStatus),
    baseModel: @json($selected?->template_name ?? 'template-base'),
    officialStyle: null,
    previewSector: 'advocacia',
    stageSource: 'auto',
    stageVp: 'desktop',
    stageLastUrl: '',
    videoOptions: @json($videoOptions),
    videoKey: @json(data_get($selected, 'context.video_key')),
    defaultVideoKey: @json($defaultVideoKey),
    gaps: null,
    kit: null,
    projectMap: @json($projectMap),
    messages: [],
    proposals: [],
    busy: false,
    activeRunId: null,
    runPollTimer: null,
    diagnosticErrors: [],
    diagnosticSelected: new Set(),
    previewModalSlug: null,
    previewModalList: [],
    routes: {
        chat: @json(route('admin.ai-studio.chat')),
        runs: @json(route('admin.ai-studio.runs')),
        runShow: @json(route('admin.ai-studio.runs.show', ['run' => 'RUN'])),
        diagnostics: @json(route('admin.ai-studio.diagnostics')),
        diagnosticsStart: @json(route('admin.ai-studio.diagnostics.start')),
        templateVariation: @json(route('admin.ai-studio.templates.variation')),
        skillModel: @json(route('admin.ai-studio.skills.model')),
        conversation: @json(route('admin.ai-studio.conversation', ['conversation' => 'ID'])),
        apply: @json(route('admin.ai-studio.proposals.apply', ['proposal' => 'ID'])),
        correct: @json(route('admin.ai-studio.proposals.correct', ['proposal' => 'ID'])),
        manual: @json(route('admin.ai-studio.proposals.manual', ['proposal' => 'ID'])),
        reject: @json(route('admin.ai-studio.proposals.reject', ['proposal' => 'ID'])),
        undo: @json(route('admin.ai-studio.proposals.undo', ['proposal' => 'ID'])),
        settings: @json(route('admin.ai-studio.settings')),
        test: @json(route('admin.ai-studio.test')),
        testMedia: @json(route('admin.ai-studio.test-media')),
        gaps: @json(route('admin.ai-studio.gaps', ['page' => 'PAGE'])),
        gapsFill: @json(route('admin.ai-studio.gaps.fill', ['page' => 'PAGE'])),
        applyTemplate: @json(route('admin.ai-studio.pages.template', ['page' => 'PAGE'])),
        kit: @json(route('admin.ai-studio.kit', ['page' => 'PAGE'])),
        kitApply: @json(route('admin.ai-studio.kit.apply', ['page' => 'PAGE'])),
        kitSave: @json(route('admin.ai-studio.kit.save', ['page' => 'PAGE'])),
        mediaRefresh: @json(route('admin.ai-studio.media.refresh', ['job' => 'JOB'])),
        mediaRetry: @json(route('admin.ai-studio.media.retry', ['job' => 'JOB'])),
        mediaAttach: @json(route('admin.ai-studio.media.attach', ['job' => 'JOB'])),
        mockup: @json(route('admin.page-generator.mockup', ['template_name' => 'TPL'])),
        preview: @json(route('admin.page-generator.preview', ['page' => 'PAGE'])),
    },
    csrf: document.querySelector('meta[name="csrf-token"]')?.content || '',
};

/* =========================================================================
   Helpers & API
   ========================================================================= */
function apiFetch(url, options = {}) {
    return fetch(url, {
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': AI.csrf,
            ...(options.headers || {}),
        },
        ...options,
    }).then(async (res) => {
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(data.message || 'Erro HTTP ' + res.status);
        return data;
    });
}

function toast(message, type = 'info') {
    if (typeof showToast === 'function') {
        showToast(message, type);
        return;
    }
    const el = document.createElement('div');
    el.textContent = message;
    el.style.cssText = 'position:fixed;bottom:1.25rem;right:1.25rem;z-index:9999;padding:0.65rem 1rem;border-radius:10px;background:#1A1512;border:1px solid rgba(200,121,74,0.5);color:#FFF;font-size:0.8rem;box-shadow:0 12px 30px rgba(0,0,0,0.45);';
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 3800);
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[m]));
}

function withCacheBust(url) {
    if (!url) return '';
    const sep = url.includes('?') ? '&' : '?';
    return url + sep + '_v=' + Date.now();
}

function currentPage() {
    return AI.pages.find(p => Number(p.id) === Number(AI.pageId)) || null;
}

function currentLead() {
    return AI.leadsWithoutPage.find(l => Number(l.id) === Number(AI.leadId)) || null;
}

function effectiveTemplateSlug() {
    return AI.officialStyle || AI.baseModel || 'template-base';
}

function templateMeta(slug) {
    return AI.templates[slug] || { slug, name: slug, category: 'Modelo', accent: '#C8794A', description: '' };
}

function mockupUrlFor(slug, sector = null) {
    const base = AI.routes.mockup.replace('TPL', encodeURIComponent(slug));
    const sec = sector || AI.previewSector || 'advocacia';
    return base + (base.includes('?') ? '&' : '?') + 'sector=' + encodeURIComponent(sec);
}

function mapSectorToPlaybook(raw) {
    const s = String(raw || '').toLowerCase();
    const map = {
        advogado: 'advocacia',
        advocacia: 'advocacia',
        dentista: 'odontologia',
        odontologia: 'odontologia',
        estetica: 'estetica',
        psicologia: 'psicologia',
        psicologo: 'psicologia',
        saude: 'saude',
        medico: 'saude',
        clinica: 'saude',
        beleza: 'beleza',
        salao: 'beleza',
        arquitetura: 'arquitetura',
        imoveis: 'imoveis',
        imobiliaria: 'imoveis',
        fisioterapia: 'fisioterapia',
        nutricao: 'nutricao',
        veterinaria: 'veterinaria',
        contabilidade: 'contabilidade',
        construcao: 'construcao',
        educacao: 'educacao',
    };
    return map[s] || 'advocacia';
}

/* =========================================================================
   Hub Tabs & Mode Switch
   ========================================================================= */
function setHub(hub) {
    document.querySelectorAll('.ai-hub-tab').forEach(btn => btn.classList.toggle('active', btn.dataset.hub === hub));
    const map = { chat: 'hubPaneChat', diagnostics: 'hubPaneDiagnostics', models: 'hubPaneModels', logs: 'hubPaneLogs' };
    Object.entries(map).forEach(([k, id]) => {
        const el = document.getElementById(id);
        if (el) el.classList.toggle('active', k === hub);
    });
    if (hub === 'diagnostics') loadDiagnostics();
    if (hub === 'logs') loadRuns();
}

function setMode(mode) {
    if (mode === 'app' && !AI.isAdmin) return;
    AI.mode = mode;

    document.getElementById('modePage')?.classList.toggle('active', mode === 'page');
    document.getElementById('modeApp')?.classList.toggle('active', mode === 'app');

    const pipeline = document.getElementById('aisPipeline');
    const pageWs = document.getElementById('aisPageWorkspace');
    const appWs = document.getElementById('aisAppWorkspace');

    if (pipeline) pipeline.style.display = mode === 'page' ? 'grid' : 'none';
    if (pageWs) pageWs.style.display = mode === 'page' ? 'grid' : 'none';
    if (appWs) appWs.style.display = mode === 'app' ? 'grid' : 'none';

    // Move o bloco de chat entre Etapa 4 (modo página) e Workspace de Código (modo app)
    const chatRoot = document.getElementById('aiChatRoot');
    const s4Chat = document.getElementById('s4ChatPanel');
    const appMount = document.getElementById('appModeChatMount');
    if (chatRoot && s4Chat && appMount) {
        if (mode === 'app') {
            appMount.innerHTML = '';
            appMount.appendChild(chatRoot);
            renderFiles();
        } else {
            s4Chat.appendChild(chatRoot);
        }
    }

    const hint = document.getElementById('aiModeHint');
    if (hint) {
        hint.textContent = mode === 'app'
            ? 'Modo código · gera diff revisável com backup automático.'
            : 'Modo página · alterações reversíveis com 1 clique.';
    }
}

/* =========================================================================
   4-Step Navigation & Pipeline Sync
   ========================================================================= */
function setStep4Tab(tab) {
    document.querySelectorAll('[data-s4-tab]').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.s4Tab === tab);
    });
    document.getElementById('s4GeneratePanel')?.classList.toggle('active', tab === 'generate');
    document.getElementById('s4ChatPanel')?.classList.toggle('active', tab === 'chat');
}

function goToStep(step) {
    AI.step = Math.max(1, Math.min(4, Number(step) || 1));

    for (let i = 1; i <= 4; i++) {
        document.getElementById('stepView' + i)?.classList.toggle('active', i === AI.step);
        document.getElementById('stepTab' + i)?.classList.toggle('is-active', i === AI.step);
    }

    syncPipelineSummary();
    if (AI.stageSource === 'auto') {
        refreshStagePreview(false);
    }
}

function syncPipelineSummary() {
    const page = currentPage();
    const lead = currentLead();
    const baseMeta = templateMeta(AI.baseModel);
    const effSlug = effectiveTemplateSlug();
    const effMeta = templateMeta(effSlug);
    const styleMeta = AI.officialStyle ? templateMeta(AI.officialStyle) : null;

    // Step 1
    const hasTarget = !!(page || lead);
    document.getElementById('stepTab1')?.classList.toggle('is-done', hasTarget && AI.step !== 1);
    const sn1 = document.getElementById('stepNum1'); if (sn1) sn1.innerHTML = hasTarget ? '<i class="fas fa-check"></i>' : '1';
    const sv1 = document.getElementById('stepVal1'); if (sv1) sv1.textContent = page ? page.name : (lead ? lead.name : 'Selecionar...');

    // Step 2
    document.getElementById('stepTab2')?.classList.toggle('is-done', !!AI.baseModel && AI.step > 2);
    const sv2 = document.getElementById('stepVal2'); if (sv2) sv2.textContent = baseMeta.name || AI.baseModel;

    // Step 3
    document.getElementById('stepTab3')?.classList.toggle('is-done', (!!styleMeta || AI.skills.length > 0) && AI.step > 3);
    const sv3 = document.getElementById('stepVal3'); if (sv3) sv3.textContent = styleMeta ? styleMeta.name : 'Usar Modelo Base';

    // Step 4
    const sv4 = document.getElementById('stepVal4'); if (sv4) sv4.textContent = hasTarget ? (effMeta.name || effSlug) : 'Aguardando cliente';

    // Step 4 Plan Card
    const planClientVal = document.getElementById('planClientVal');
    const planClientNote = document.getElementById('planClientNote');
    const planTemplateVal = document.getElementById('planTemplateVal');
    const planTemplateNote = document.getElementById('planTemplateNote');
    const planSkillsVal = document.getElementById('planSkillsVal');
    const planSkillsNote = document.getElementById('planSkillsNote');
    const planVideoVal = document.getElementById('planVideoVal');
    const planVideoNote = document.getElementById('planVideoNote');

    if (planClientVal) {
        if (page) {
            planClientVal.textContent = page.name;
            planClientNote.textContent = `Página #${page.id} · Atual: ${page.template_name}`;
        } else if (lead) {
            planClientVal.textContent = lead.name;
            planClientNote.textContent = `Lead #${lead.id} · Será criada nova página`;
        } else {
            planClientVal.textContent = 'Nenhum cliente selecionado';
            planClientNote.textContent = 'Volte à Etapa 1 para escolher';
        }
    }

    if (planTemplateVal) {
        planTemplateVal.textContent = effMeta.name || effSlug;
        planTemplateNote.textContent = styleMeta
            ? `Estilo Oficial (${styleMeta.skill || 'skill'})`
            : `Modelo Base (${effSlug})`;
    }

    if (planSkillsVal) {
        if (AI.skills.length > 0) {
            planSkillsVal.textContent = AI.skills.join(', ');
            planSkillsNote.textContent = `${AI.skills.length} skill(s) carregada(s) no prompt da IA`;
        } else {
            planSkillsVal.textContent = 'Padrão do setor';
            planSkillsNote.textContent = 'Selecione skills na Etapa 3 se desejar';
        }
    }

    const vOpt = videoOptionByKey(AI.videoKey || AI.defaultVideoKey);
    if (planVideoVal && vOpt) {
        planVideoVal.textContent = vOpt.label;
        planVideoNote.textContent = `Custo vídeo: R$ ${Number(vOpt.estimated_cost_brl || 0).toFixed(2).replace('.', ',')}`;
    }

    // Highlight active cards
    document.querySelectorAll('#aisBaseModelGrid .ais-visual-card[data-bm-slug]').forEach(card => {
        const slug = card.dataset.bmSlug;
        const isSel = slug === AI.baseModel;
        const isCurrent = page && page.template === slug;
        card.classList.toggle('is-selected', isSel);
        const st = card.querySelector('[data-bm-status]');
        if (st) {
            st.textContent = isSel ? '✓ Selecionado' : (isCurrent ? 'Em uso' : 'Prévia');
            st.style.color = isSel ? '#E7B26A' : (isCurrent ? '#9BC79E' : '');
        }
    });

    document.querySelectorAll('#aisStyleGrid .ais-visual-card[data-style-slug]').forEach(card => {
        const slug = card.dataset.styleSlug;
        const isSel = slug === AI.officialStyle;
        card.classList.toggle('is-selected', isSel);
        const st = card.querySelector('[data-st-status]');
        if (st) {
            st.textContent = isSel ? '✓ Estilo ativo' : 'Prévia';
            st.style.color = isSel ? '#E7B26A' : '';
        }
    });

    const keepBtn = document.getElementById('keepBaseOnlyBtn');
    if (keepBtn) {
        keepBtn.classList.toggle('btn-secondary', !AI.officialStyle);
        keepBtn.classList.toggle('btn-ghost', !!AI.officialStyle);
    }
}

/* =========================================================================
   Step 1: Client & Existing Pages Selector
   ========================================================================= */
function setClientListTab(tab) {
    AI.clientTab = tab;
    document.querySelectorAll('[data-client-tab]').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.clientTab === tab);
    });
    renderClientCards();
}

function renderClientCards() {
    const container = document.getElementById('aisClientList');
    if (!container) return;

    const q = (document.getElementById('clientSearchInput')?.value || '').trim().toLowerCase();
    const niche = (document.getElementById('clientNicheFilter')?.value || '').trim().toLowerCase();

    if (AI.clientTab === 'existing') {
        const filtered = AI.pages.filter(p => {
            if (niche && (p.niche || '').toLowerCase() !== niche) return false;
            if (!q) return true;
            return `${p.name} ${p.niche} ${p.template_name} ${p.template} ${p.website || ''}`.toLowerCase().includes(q);
        });

        const badge = document.getElementById('clientCountBadge');
        if (badge) badge.textContent = `${filtered.length} página(s)`;

        if (!filtered.length) {
            container.innerHTML = '<div class="ai-empty">Nenhuma página encontrada com esse filtro.</div>';
            return;
        }

        container.innerHTML = filtered.map(p => {
            const selected = Number(p.id) === Number(AI.pageId);
            const initial = escapeHtml((p.name || 'C').trim().charAt(0).toUpperCase());
            const host = p.website ? escapeHtml(p.website.replace(/^https?:\/\//i, '').split('/')[0]) : '';
            const comp = Number(p.gap_completion || 0);
            return `
                <button type="button" class="ais-client-card ${selected ? 'is-selected' : ''}" data-page-id="${p.id}" onclick="selectExistingPage(${p.id})">
                    <div class="ais-client-avatar" style="background:${escapeHtml(p.accent || '#C8794A')};">${initial}</div>
                    <div class="ais-client-info">
                        <div class="ais-client-name">
                            <span>${escapeHtml(p.name)}</span>
                            ${p.niche ? `<span class="badge badge-neutral" style="font-size:0.58rem;">${escapeHtml(p.niche)}</span>` : ''}
                        </div>
                        <div class="ais-client-sub">
                            <span><i class="fas fa-layer-group"></i> ${escapeHtml(p.template_name || p.template)}</span>
                            ${host ? `<span>· Site antigo: ${host}</span>` : ''}
                        </div>
                    </div>
                    <div class="ais-client-right">
                        <span class="ais-completion-pill ${comp >= 80 ? 'is-good' : 'is-warn'}">${comp}% dados</span>
                        ${p.updated_human ? `<span style="font-size:0.6rem; color:var(--text-muted);">${escapeHtml(p.updated_human)}</span>` : ''}
                    </div>
                </button>
            `;
        }).join('');
    } else {
        const filtered = AI.leadsWithoutPage.filter(l => {
            if (niche && (l.niche || '').toLowerCase() !== niche) return false;
            if (!q) return true;
            return `${l.name} ${l.niche} ${l.website || ''}`.toLowerCase().includes(q);
        });

        const badge = document.getElementById('clientCountBadge');
        if (badge) badge.textContent = `${filtered.length} lead(s)`;

        if (!filtered.length) {
            container.innerHTML = '<div class="ai-empty">Nenhum lead sem página encontrado.</div>';
            return;
        }

        container.innerHTML = filtered.map(l => {
            const selected = Number(l.id) === Number(AI.leadId);
            const initial = escapeHtml((l.name || 'L').trim().charAt(0).toUpperCase());
            return `
                <button type="button" class="ais-client-card ${selected ? 'is-selected' : ''}" data-lead-id="${l.id}" onclick="selectNewLead(${l.id})">
                    <div class="ais-client-avatar" style="background:#3B5B6D;">${initial}</div>
                    <div class="ais-client-info">
                        <div class="ais-client-name">
                            <span>${escapeHtml(l.name)}</span>
                            ${l.niche ? `<span class="badge badge-neutral" style="font-size:0.58rem;">${escapeHtml(l.niche)}</span>` : ''}
                        </div>
                        <div class="ais-client-sub">
                            <span><i class="fas fa-sparkles"></i> Nova página será gerada na Etapa 4</span>
                        </div>
                    </div>
                    <div class="ais-client-right">
                        <span class="ais-completion-pill">Score ${l.score || 0}</span>
                    </div>
                </button>
            `;
        }).join('');
    }
}

function selectExistingPage(id) {
    AI.leadId = null;
    setPage(id);
    renderClientCards();
}

function selectNewLead(id) {
    AI.pageId = null;
    AI.leadId = Number(id);
    const lead = currentLead();
    if (lead) {
        AI.previewSector = mapSectorToPlaybook(lead.sector || lead.niche);
        const secSel = document.getElementById('previewSectorSelect');
        if (secSel) secSel.value = AI.previewSector;
    }
    const sel = document.getElementById('pageSelect');
    if (sel) sel.value = '';
    updateSelectedClientBar();
    renderClientCards();
    syncPipelineSummary();
    setStageSource('auto');
}

function setPage(id) {
    AI.pageId = id ? Number(id) : null;
    const sel = document.getElementById('pageSelect');
    if (sel) sel.value = AI.pageId || '';

    const page = currentPage();
    if (page) {
        AI.leadId = null;
        AI.previewSector = mapSectorToPlaybook(page.sector || page.niche);
        const secSel = document.getElementById('previewSectorSelect');
        if (secSel) secSel.value = AI.previewSector;

        // Sincroniza modelo base ou estilo oficial se a página já usa um deles
        if (AI.officialSlugs.includes(page.template)) {
            AI.officialStyle = page.template;
            const stMeta = templateMeta(page.template);
            if (stMeta.base_template) AI.baseModel = stMeta.base_template;
            if (stMeta.skill && !AI.skills.includes(stMeta.skill)) {
                AI.skills = [...new Set([...AI.skills, stMeta.skill])];
            }
        } else if (page.template && AI.templates[page.template]) {
            AI.baseModel = page.template;
            AI.officialStyle = null;
        }

        loadGaps();
        loadKit();
    }

    updateSelectedClientBar();
    renderSkillChips();
    syncPipelineSummary();
    refreshStagePreview(false);
}

function updateSelectedClientBar() {
    const page = currentPage();
    const lead = currentLead();
    const bar = document.getElementById('selectedClientQuickBar');
    const title = document.getElementById('selectedClientTitle');
    const oldLink = document.getElementById('oldSiteLink');
    const oldTab = document.getElementById('stageOldSiteTab');
    const gapBtn = document.getElementById('gapFillBtn');
    const saveBtn = document.getElementById('saveTemplateBtn');
    const editBtn = document.getElementById('editTemplateBtn');
    const hint = document.getElementById('step1Hint');

    if (!page && !lead) {
        if (bar) bar.style.display = 'none';
        if (oldTab) oldTab.style.display = 'none';
        if (hint) hint.textContent = 'Selecione um cliente para avançar.';
        return;
    }

    if (bar) bar.style.display = 'block';
    const website = page ? page.website : (lead ? lead.website : null);
    if (title) title.textContent = page ? `${page.name} · ${page.template_name}` : `${lead.name} (novo lead)`;
    if (oldLink) {
        oldLink.style.display = website ? 'inline-flex' : 'none';
        if (website) oldLink.href = website;
    }
    if (oldTab) oldTab.style.display = website ? 'inline-flex' : 'none';
    if (gapBtn) gapBtn.disabled = !page;
    if (saveBtn) saveBtn.style.display = (AI.isAdmin && page) ? 'inline-flex' : 'none';
    if (editBtn) editBtn.style.display = (AI.isAdmin && page && page.template_file) ? 'inline-flex' : 'none';
    if (hint) hint.textContent = page
        ? `Selecionado: ${page.name}. Avance para escolher o Modelo Base.`
        : `Lead ${lead.name} selecionado. Avance para escolher Modelo Base e Estilo.`;
}

/* =========================================================================
   Step 2: Base Model Selector
   ========================================================================= */
function setBaseModelFilter(kind) {
    AI.baseModelFilter = kind;
    document.querySelectorAll('[data-bm-cat]').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.bmCat === kind);
    });
    filterBaseModels();
}

function filterBaseModels() {
    const q = (document.getElementById('baseModelSearch')?.value || '').trim().toLowerCase();
    document.querySelectorAll('#aisBaseModelGrid .ais-visual-card').forEach(card => {
        const matchKind = AI.baseModelFilter === 'all' || card.dataset.bmKind === AI.baseModelFilter;
        const matchText = !q || (card.dataset.bmSearch || '').includes(q);
        card.style.display = (matchKind && matchText) ? '' : 'none';
    });
}

function chooseBaseModel(slug) {
    if (!slug || !AI.templates[slug]) return;
    if (AI.officialSlugs.includes(slug)) {
        chooseOfficialStyle(slug);
        return;
    }
    AI.baseModel = slug;
    const sel = document.getElementById('modelSelect');
    if (sel) sel.value = slug;

    const meta = templateMeta(slug);
    if (meta.skill && !AI.skills.includes(meta.skill)) {
        AI.skills = [...new Set([meta.skill, ...AI.skills])].slice(0, 4);
        renderSkillChips();
    }

    syncPipelineSummary();
    AI.stageSource = 'auto';
    updateStageTabUI();
    refreshStagePreview(false);
}

function setPreviewSector(sector) {
    AI.previewSector = sector || 'advocacia';
    refreshStagePreview(false);
}

/* =========================================================================
   Step 3: Official Style (Skill-based) & Complementary Skills
   ========================================================================= */
function chooseOfficialStyle(slug) {
    if (!slug || !AI.templates[slug]) return;
    AI.officialStyle = slug;
    const meta = templateMeta(slug);
    if (meta.skill) {
        AI.skills = [...new Set([meta.skill, ...AI.skills])].slice(0, 4);
    }
    renderSkillChips();
    syncPipelineSummary();
    AI.stageSource = 'auto';
    updateStageTabUI();
    refreshStagePreview(false);
}

function clearOfficialStyle() {
    AI.officialStyle = null;
    syncPipelineSummary();
    AI.stageSource = 'auto';
    updateStageTabUI();
    refreshStagePreview(false);
    toast('Mantendo o Modelo Base da Etapa 2.', 'info');
}

function renderSkillChips(filter = '') {
    const container = document.getElementById('aisSkillChips');
    if (!container) return;

    const q = String(filter || document.getElementById('skillFilter')?.value || '').trim().toLowerCase();
    const list = (AI.skillsCatalog || []).filter(s => {
        if (!q) return true;
        return `${s.id} ${s.name} ${s.description || ''} ${(s.tags || []).join(' ')}`.toLowerCase().includes(q);
    });

    container.innerHTML = list.map(s => {
        const active = AI.skills.includes(s.id);
        return `
            <button type="button" class="ais-skill-chip ${active ? 'is-active' : ''}" onclick="toggleSkill('${escapeHtml(s.id)}')" title="${escapeHtml(s.description || s.name)}">
                <i class="fas ${active ? 'fa-check-circle' : 'fa-plus'}"></i>
                <span>${escapeHtml(s.name)}</span>
            </button>
        `;
    }).join('');

    const countEl = document.getElementById('skillCount');
    if (countEl) countEl.textContent = AI.skills.length;

    const createBox = document.getElementById('skillCreateBox');
    if (createBox) {
        const hasModels = AI.skills.some(id => (AI.skillModels[id] || []).length > 0);
        createBox.style.display = hasModels ? 'flex' : 'none';
    }
}

function toggleSkill(id) {
    if (AI.skills.includes(id)) {
        AI.skills = AI.skills.filter(s => s !== id);
    } else {
        if (AI.skills.length >= 4) {
            toast('Você pode combinar até 4 skills por execução.', 'info');
            return;
        }
        AI.skills = [...AI.skills, id];
    }
    renderSkillChips();
    syncPipelineSummary();
}

function useModelFromCatalog(slug) {
    setHub('chat');
    setMode('page');
    if (AI.officialSlugs.includes(slug)) {
        chooseOfficialStyle(slug);
        goToStep(3);
    } else {
        chooseBaseModel(slug);
        goToStep(2);
    }
    toast(`Modelo "${templateMeta(slug).name}" selecionado no Estúdio.`, 'success');
}

/* =========================================================================
   Right Column: Live Preview Stage
   ========================================================================= */
function setStageSource(source) {
    AI.stageSource = source;
    updateStageTabUI();
    refreshStagePreview(false);
}

function updateStageTabUI() {
    document.querySelectorAll('.ais-stage-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.stageSource === AI.stageSource);
    });
}

const VIRTUAL_VIEWPORTS = {
    desktop: 1440,
    tablet: 768,
    mobile: 390,
};

function applyStageFidelityScale() {
    const viewport = document.getElementById('aisStageViewport');
    const wrap = document.getElementById('aisStageFrameWrap');
    const iframe = document.getElementById('aisStageIframe');
    const badge = document.getElementById('stageScaleBadge');
    if (!viewport || !wrap || !iframe) return;

    const targetWidth = VIRTUAL_VIEWPORTS[AI.stageVp] || 1440;
    const availW = Math.max(220, viewport.clientWidth - 24);
    const availH = Math.max(260, viewport.clientHeight - 24);
    const scale = Math.min(1, availW / targetWidth);

    const renderedW = Math.round(targetWidth * scale);
    const virtualH = Math.ceil(availH / scale);

    wrap.style.width = renderedW + 'px';
    wrap.style.height = availH + 'px';

    iframe.style.width = targetWidth + 'px';
    iframe.style.height = virtualH + 'px';
    iframe.style.transform = `scale(${scale})`;

    if (badge) {
        badge.textContent = `${targetWidth}px · ${Math.round(scale * 100)}%`;
    }
}

function applyModalFidelityScale(vp) {
    const stage = document.getElementById('aiPmStage');
    const wrap = document.getElementById('aiPmFrameWrap');
    const iframe = document.getElementById('aiPmIframe');
    if (!stage || !wrap || !iframe) return;

    const targetWidth = VIRTUAL_VIEWPORTS[vp || 'desktop'] || 1440;
    const availW = Math.max(260, stage.clientWidth - 28);
    const availH = Math.max(280, stage.clientHeight - 28);
    const scale = Math.min(1, availW / targetWidth);

    wrap.style.width = Math.round(targetWidth * scale) + 'px';
    wrap.style.height = availH + 'px';

    iframe.style.width = targetWidth + 'px';
    iframe.style.height = Math.ceil(availH / scale) + 'px';
    iframe.style.transform = `scale(${scale})`;
}

function setStageViewport(vp) {
    AI.stageVp = vp;
    const viewport = document.getElementById('aisStageViewport');
    if (viewport) {
        viewport.classList.remove('vp-desktop', 'vp-tablet', 'vp-mobile');
        viewport.classList.add('vp-' + vp);
    }
    document.querySelectorAll('#stageVpSeg button').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.vp === vp);
    });
    applyStageFidelityScale();
}

function resolveStageTarget() {
    const page = currentPage();
    const lead = currentLead();

    if (AI.stageSource === 'old_site') {
        const url = page?.website || lead?.website || null;
        return {
            url,
            external: url,
            isOldSite: true,
            label: url ? `Site antigo de ${page?.name || lead?.name}` : 'Cliente não possui site antigo cadastrado.',
            slug: null,
        };
    }

    if (AI.stageSource === 'current_page') {
        if (page) {
            return {
                url: page.url,
                external: page.url,
                label: `Página atual de <strong>${escapeHtml(page.name)}</strong> (${escapeHtml(page.template_name)})`,
                slug: page.template,
            };
        }
        return { url: null, external: null, label: 'Nenhuma página existente selecionada.', slug: null };
    }

    // stageSource === 'auto': acompanha a etapa atual
    if (AI.step === 1) {
        if (page) {
            return {
                url: page.url,
                external: page.url,
                label: `Página atual de <strong>${escapeHtml(page.name)}</strong> · ${escapeHtml(page.template_name)}`,
                slug: page.template,
            };
        }
        if (lead) {
            const slug = effectiveTemplateSlug();
            const url = mockupUrlFor(slug, AI.previewSector);
            return {
                url,
                external: url,
                label: `Simulação para novo lead <strong>${escapeHtml(lead.name)}</strong> (${escapeHtml(templateMeta(slug).name)})`,
                slug,
            };
        }
        return { url: null, external: null, label: 'Selecione um cliente na Etapa 1 para visualizar a página.', slug: null };
    }

    if (AI.step === 2) {
        const slug = AI.baseModel || 'template-base';
        const url = mockupUrlFor(slug, AI.previewSector);
        return {
            url,
            external: url,
            label: `Prévia do Modelo Base: <strong>${escapeHtml(templateMeta(slug).name)}</strong> · Setor: ${escapeHtml(AI.previewSector)}`,
            slug,
        };
    }

    if (AI.step === 3) {
        const slug = effectiveTemplateSlug();
        const kind = AI.officialStyle ? 'Estilo da Skill' : 'Modelo Base';
        const url = mockupUrlFor(slug, AI.previewSector);
        return {
            url,
            external: url,
            label: `Prévia (${kind}): <strong>${escapeHtml(templateMeta(slug).name)}</strong> · Setor: ${escapeHtml(AI.previewSector)}`,
            slug,
        };
    }

    // Step 4: se tem página existente, mostra a página (se o modelo escolhido for igual ao dela) ou o preview do modelo escolhido
    if (page) {
        const eff = effectiveTemplateSlug();
        if (page.template === eff) {
            return {
                url: page.url,
                external: page.url,
                label: `Resultado atual da página <strong>${escapeHtml(page.name)}</strong> (${escapeHtml(templateMeta(eff).name)})`,
                slug: eff,
            };
        }
        const url = mockupUrlFor(eff, AI.previewSector);
        return {
            url,
            external: url,
            label: `Prévia do que será aplicado em <strong>${escapeHtml(page.name)}</strong>: ${escapeHtml(templateMeta(eff).name)}`,
            slug: eff,
        };
    }

    const slug = effectiveTemplateSlug();
    const url = mockupUrlFor(slug, AI.previewSector);
    return {
        url,
        external: url,
        label: `Prévia do modelo selecionado: <strong>${escapeHtml(templateMeta(slug).name)}</strong>`,
        slug,
    };
}

function refreshStagePreview(forceReload = false) {
    const target = resolveStageTarget();
    const statusEl = document.getElementById('stageStatusText');
    const extEl = document.getElementById('stageExternalLink');
    const emptyEl = document.getElementById('aisStageEmpty');
    const wrapEl = document.getElementById('aisStageFrameWrap');
    const iframe = document.getElementById('aisStageIframe');
    const loading = document.getElementById('aisStageLoading');

    if (statusEl) statusEl.innerHTML = `<i class="fas fa-eye" style="color:#E7B26A; margin-right:5px;"></i> ${target.label}`;
    const barEl = document.getElementById('stageStatusBar');
    if (barEl) {
        const isSaved = AI.stageSource === 'current_page' || (AI.step === 1 && !!currentPage()) || (AI.step === 4 && currentPage() && currentPage().template === effectiveTemplateSlug());
        barEl.classList.toggle('is-live-saved', !!isSaved);
    }
    if (extEl) {
        extEl.style.display = target.external ? 'inline-flex' : 'none';
        if (target.external) extEl.href = target.external;
    }

    if (!target.url) {
        if (emptyEl) emptyEl.style.display = 'flex';
        if (wrapEl) wrapEl.style.display = 'none';
        if (loading) loading.classList.remove('is-active');
        AI.stageLastUrl = '';
        return;
    }

    if (emptyEl) emptyEl.style.display = 'none';
    if (wrapEl) wrapEl.style.display = 'block';
    applyStageFidelityScale();

    if (forceReload || AI.stageLastUrl !== target.url) {
        AI.stageLastUrl = target.url;
        if (loading) loading.classList.add('is-active');
        iframe.onload = () => {
            if (loading) loading.classList.remove('is-active');
        };
        iframe.src = forceReload ? withCacheBust(target.url) : target.url;
    }
}

function expandStageToModal() {
    const target = resolveStageTarget();
    if (!target.url) {
        toast('Selecione uma página ou modelo primeiro.', 'info');
        return;
    }
    openAiPreviewModal({
        url: target.url,
        title: target.label.replace(/<[^>]+>/g, ''),
        badge: AI.officialStyle ? 'Estilo Skill' : 'Prévia',
        slug: target.slug,
    });
}

/* =========================================================================
   Step 4: Guided Page Generation (Applies Selectors + Optional AI Run)
   ========================================================================= */
function setGenStepState(idx, state, text) {
    const el = document.getElementById('genProg' + idx);
    if (!el) return;
    el.className = 'ais-gen-step-row ' + (state ? 'is-' + state : '');
    const icon = state === 'done' ? 'fa-circle-check' : (state === 'running' ? 'fa-spinner fa-spin' : (state === 'error' ? 'fa-circle-xmark' : 'fa-circle-dot'));
    el.innerHTML = `<i class="fas ${icon}"></i> <span>${escapeHtml(text)}</span>`;
}

async function applySelectedTemplateOnly() {
    const toggle = document.getElementById('planRunAiToggle');
    const prev = toggle ? toggle.checked : false;
    if (toggle) toggle.checked = false;
    try {
        await executeGuidedGeneration();
    } finally {
        if (toggle) toggle.checked = prev;
    }
}

async function executeGuidedGeneration() {
    const page = currentPage();
    const lead = currentLead();

    if (!page && !lead) {
        toast('Selecione um cliente ou página na Etapa 1 primeiro.', 'error');
        goToStep(1);
        return;
    }

    const targetSlug = effectiveTemplateSlug();
    const targetMeta = templateMeta(targetSlug);
    const runAi = !!document.getElementById('planRunAiToggle')?.checked;
    const progress = document.getElementById('aisGenProgress');
    const mainBtn = document.getElementById('generatePageMainBtn');
    const badge = document.getElementById('planActionBadge');

    if (progress) progress.classList.add('is-visible');
    if (mainBtn) mainBtn.disabled = true;
    if (badge) { badge.textContent = 'Gerando...'; badge.className = 'badge badge-warning'; }

    setGenStepState(1, 'running', '1. Validando cliente e preparando página...');
    setGenStepState(2, '', '2. Aplicando modelo/estilo selecionado...');
    setGenStepState(3, '', runAi ? '3. Personalizando conteúdo com as skills de IA...' : '3. Etapa de IA desmarcada (aplicação direta do layout).');

    try {
        let activePage = page;

        // 1) Se for um lead sem página, cria a página já com o template escolhido!
        if (!activePage && lead) {
            const created = await apiFetch(lead.generate_url, {
                method: 'POST',
                body: JSON.stringify({ template_name: targetSlug }),
            });

            const newPageObj = {
                id: created.page_id,
                lead_id: lead.id,
                name: lead.name,
                niche: lead.niche || '',
                website: lead.website || null,
                template: targetSlug,
                template_name: targetMeta.name || targetSlug,
                accent: targetMeta.accent || '#C8794A',
                is_custom: !!targetMeta.custom,
                base_template: targetMeta.base_template || targetSlug,
                template_file: targetMeta.file || null,
                skill: targetMeta.skill || null,
                sector: lead.sector || AI.previewSector,
                url: created.preview_url || AI.routes.preview.replace('PAGE', created.page_id),
                gap_count: 0,
                gap_critical: 0,
                gap_completion: 70,
                updated_human: 'agora',
            };

            AI.pages.unshift(newPageObj);
            AI.leadsWithoutPage = AI.leadsWithoutPage.filter(l => Number(l.id) !== Number(lead.id));
            AI.pageId = newPageObj.id;
            AI.leadId = null;
            activePage = newPageObj;
            renderClientCards();
            updateSelectedClientBar();
            setGenStepState(1, 'done', `1. Nova página criada para ${lead.name} (#${newPageObj.id}).`);
            setGenStepState(2, 'done', `2. Modelo "${targetMeta.name}" aplicado na criação.`);
        } else {
            setGenStepState(1, 'done', `1. Página de ${activePage.name} validada (#${activePage.id}).`);

            // 2) Aplica o modelo/estilo escolhido se for diferente (ou sempre confirma se admin)
            if (AI.isAdmin && activePage.template !== targetSlug) {
                setGenStepState(2, 'running', `2. Aplicando "${targetMeta.name}" na página...`);
                const res = await apiFetch(AI.routes.applyTemplate.replace('PAGE', activePage.id), {
                    method: 'POST',
                    body: JSON.stringify({ template: targetSlug }),
                });
                activePage.template = res.template || targetSlug;
                activePage.template_name = res.template_name || targetMeta.name;
                activePage.template_file = res.template_file || activePage.template_file;
                if (res.page_url) activePage.url = res.page_url;
                setGenStepState(2, 'done', `2. Layout atualizado para "${activePage.template_name}".${res.media_note ? ' ' + res.media_note : ''}`);
            } else {
                setGenStepState(2, 'done', `2. Layout "${activePage.template_name}" mantido.`);
            }
        }

        syncPipelineSummary();
        AI.stageSource = 'current_page';
        updateStageTabUI();
        refreshStagePreview(true);

        // 3) Se marcado, roda o Assistente IA com as skills e instruções
        if (runAi) {
            setGenStepState(3, 'running', '3. Executando Assistente IA com as skills selecionadas...');
            const customPrompt = (document.getElementById('aiPrompt')?.value || '').trim();
            const styleDesc = AI.officialStyle
                ? `Estilo Oficial "${targetMeta.name}" (skill ${targetMeta.skill || 'padrão'})`
                : `Modelo Base "${targetMeta.name}"`;
            const autoPrompt = customPrompt
                ? `Adapte esta página para o ${styleDesc} seguindo as skills ativas. Instruções adicionais do operador: ${customPrompt}`
                : `Adapte a copy, headline, diferenciais e seções desta página para o ${styleDesc}, aplicando o playbook do setor (${activePage.niche || AI.previewSector}) com clareza e foco em conversão, preservando os dados reais do cliente.`;

            await sendPrompt(autoPrompt);
            setGenStepState(3, 'done', '3. Personalização com IA concluída! Prévia atualizada ao lado.');
        }

        if (badge) { badge.textContent = 'Concluído'; badge.className = 'badge badge-success'; }
        toast(`Página de ${activePage.name} atualizada com sucesso!`, 'success');
    } catch (e) {
        setGenStepState(3, 'error', 'Erro: ' + e.message);
        if (badge) { badge.textContent = 'Atenção'; badge.className = 'badge badge-danger'; }
        toast(e.message, 'error');
    } finally {
        if (mainBtn) mainBtn.disabled = false;
    }
}

/* =========================================================================
   Video Options, Kit & Gaps
   ========================================================================= */
function videoOptionByKey(key) {
    return (AI.videoOptions || []).find(v => v.key === key) || (AI.videoOptions || [])[0] || null;
}

function setVideoModel(key, updateSelect = true) {
    AI.videoKey = key || AI.defaultVideoKey;
    const sel = document.getElementById('videoModelSelect');
    if (updateSelect && sel) sel.value = AI.videoKey;
    document.querySelectorAll('#videoModal [data-video-key]').forEach(btn => {
        btn.classList.toggle('is-selected', btn.dataset.videoKey === AI.videoKey);
    });
    syncPipelineSummary();
}

function openVideoModal() {
    setVideoModel(AI.videoKey || AI.defaultVideoKey, false);
    document.getElementById('videoModal')?.classList.add('open');
}

function chooseVideoModel(key) {
    setVideoModel(key, true);
    document.getElementById('videoModal')?.classList.remove('open');
    toast('Vídeo da abertura atualizado.', 'success');
}

function openModelModal() {
    renderModelModal();
    document.getElementById('modelModal')?.classList.add('open');
}

function renderModelModal() {
    const q = (document.getElementById('modelModalFilter')?.value || '').trim().toLowerCase();
    const eff = effectiveTemplateSlug();
    document.querySelectorAll('#modelModalGrid .ai-model-option').forEach(btn => {
        const txt = `${btn.dataset.name || ''} ${btn.dataset.skill || ''} ${btn.dataset.category || ''} ${btn.dataset.modelKey || ''}`.toLowerCase();
        btn.style.display = (!q || txt.includes(q)) ? '' : 'none';
        btn.classList.toggle('is-selected', btn.dataset.modelKey === eff);
    });
}

async function loadGaps() {
    if (!AI.pageId) return;
    try {
        const data = await apiFetch(AI.routes.gaps.replace('PAGE', AI.pageId));
        AI.gaps = data.gaps;
        const badge = document.getElementById('gapScore');
        if (badge && AI.gaps) {
            badge.textContent = `${AI.gaps.completion ?? 0}% completo · ${(AI.gaps.missing || []).length} pendente(s)`;
        }
    } catch (e) {}
}

function openGapModal() {
    if (!AI.pageId || !AI.gaps) {
        toast('Selecione uma página existente primeiro.', 'info');
        return;
    }
    const fields = document.getElementById('gapFormFields');
    const items = AI.gaps.missing || [];
    if (!items.length) {
        fields.innerHTML = '<div class="ai-empty" style="grid-column:1/-1;">Todos os dados principais desta página já estão preenchidos!</div>';
    } else {
        fields.innerHTML = items.map(item => `
            <div class="form-group">
                <label class="form-label" style="font-size:0.74rem;">${escapeHtml(item.label || item.key)} ${item.critical ? '<span style="color:#F0B3A8;">*</span>' : ''}</label>
                <input type="text" class="form-control" name="answers[${escapeHtml(item.key)}]" data-gap-key="${escapeHtml(item.key)}" placeholder="${escapeHtml(item.hint || '')}">
            </div>
        `).join('');
    }
    document.getElementById('aiGapModal')?.classList.add('open');
}

async function submitGaps(event) {
    event.preventDefault();
    if (!AI.pageId) return;
    const answers = {};
    document.querySelectorAll('#gapFormFields [data-gap-key]').forEach(input => {
        if (input.value.trim() !== '') answers[input.dataset.gapKey] = input.value.trim();
    });
    if (!Object.keys(answers).length) {
        toast('Preencha pelo menos um campo.', 'info');
        return;
    }
    try {
        const res = await apiFetch(AI.routes.gapsFill.replace('PAGE', AI.pageId), {
            method: 'POST',
            body: JSON.stringify({ answers }),
        });
        AI.gaps = res.gaps;
        document.getElementById('aiGapModal')?.classList.remove('open');
        toast(res.message || 'Dados salvos.', 'success');
        refreshStagePreview(true);
        loadGaps();
    } catch (e) {
        toast(e.message, 'error');
    }
}

async function loadKit() {
    if (!AI.pageId) return;
    try {
        const res = await apiFetch(AI.routes.kit.replace('PAGE', AI.pageId));
        AI.kit = res.kit;
        const info = document.getElementById('kitInfo');
        const applyBtn = document.getElementById('kitApplyBtn');
        const saveBtn = document.getElementById('kitSaveBtn');
        if (info && AI.kit) {
            info.textContent = AI.kit.available
                ? `Kit disponível para o setor "${AI.kit.sector_label || AI.kit.sector}": ${AI.kit.name || 'Padrão aprovado'} (R$ 0).`
                : `Nenhum kit salvo ainda para o setor "${AI.kit.sector_label || AI.kit.sector}".`;
        }
        if (applyBtn) applyBtn.disabled = !AI.kit?.available;
        if (saveBtn) saveBtn.disabled = !AI.isAdmin;
    } catch (e) {}
}

async function applyKitPage() {
    if (!AI.pageId) return;
    try {
        const res = await apiFetch(AI.routes.kitApply.replace('PAGE', AI.pageId), {
            method: 'POST',
            body: JSON.stringify({ preserve_client_images: true }),
        });
        toast(res.message || 'Kit aplicado!', 'success');
        refreshStagePreview(true);
    } catch (e) {
        toast(e.message, 'error');
    }
}

async function saveKitPage() {
    if (!AI.pageId || !AI.isAdmin) return;
    const name = prompt('Nome do kit reutilizável para este setor:');
    if (!name || name.trim().length < 3) return;
    try {
        const res = await apiFetch(AI.routes.kitSave.replace('PAGE', AI.pageId), {
            method: 'POST',
            body: JSON.stringify({ name: name.trim() }),
        });
        toast(res.message || 'Kit salvo!', 'success');
        loadKit();
    } catch (e) {
        toast(e.message, 'error');
    }
}

function saveCurrentPageAsTemplate() {
    const page = currentPage();
    if (!page || typeof openSaveTemplateModal !== 'function') return;
    openSaveTemplateModal(page.id, page.name, page.base_template || page.template, page.accent);
}

function editTemplateFile() {
    const page = currentPage();
    if (!page || !page.template_file || !AI.isAdmin) return;
    if (!AI.files.includes(page.template_file)) AI.files.push(page.template_file);
    setMode('app');
    toast(`Arquivo ${page.template_file} adicionado ao contexto de código.`, 'info');
}

function editModelWithAi(key) {
    const meta = templateMeta(key);
    const file = meta.custom ? `storage/app/templates/${key}.blade.php` : (meta.file || `resources/views/gerador-template/${key}.blade.php`);
    if (!AI.files.includes(file)) AI.files.push(file);
    setHub('chat');
    setMode('app');
    toast(`Editando ${file} no modo Código.`, 'info');
}

async function createVariation(source) {
    if (!AI.isAdmin) return;
    const name = prompt('Nome da nova variação de modelo:');
    if (!name || name.trim().length < 3) return;
    try {
        const res = await apiFetch(AI.routes.templateVariation, {
            method: 'POST',
            body: JSON.stringify({ source, name: name.trim() }),
        });
        toast(res.message || 'Variação criada!', 'success');
        window.location.reload();
    } catch (e) {
        toast(e.message, 'error');
    }
}

async function createModelFromSkill() {
    if (!AI.isAdmin) return;
    const skillId = AI.skills.find(id => (AI.skillModels[id] || []).length > 0);
    if (!skillId) {
        toast('Selecione uma skill que possua modelos base.', 'info');
        return;
    }
    const source = AI.skillModels[skillId][0];
    const name = prompt(`Nome do novo modelo baseado na skill "${skillId}":`);
    if (!name || name.trim().length < 3) return;
    try {
        const res = await apiFetch(AI.routes.skillModel, {
            method: 'POST',
            body: JSON.stringify({ source, name: name.trim(), skill: skillId }),
        });
        toast(res.message || 'Modelo criado!', 'success');
        window.location.reload();
    } catch (e) {
        toast(e.message, 'error');
    }
}

/* =========================================================================
   Chat, Run Polling & Proposals
   ========================================================================= */
function useSuggestion(btn) {
    const textarea = document.getElementById('aiPrompt');
    if (textarea) {
        textarea.value = btn.textContent.trim();
        textarea.focus();
    }
}

function composerKeydown(event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendPrompt();
    }
}

function setBusy(busy) {
    AI.busy = busy;
    document.getElementById('aiBusy')?.classList.toggle('show', busy);
    const btn = document.getElementById('aiSendBtn');
    if (btn) btn.disabled = busy;
}

function renderText(text) {
    return escapeHtml(text || '').replace(/\n/g, '<br>');
}

function renderMessages() {
    const thread = document.getElementById('aiThread');
    if (!thread) return;
    if (!AI.messages.length) {
        thread.innerHTML = `
            <div class="ai-empty" id="aiEmpty">
                <div class="ai-empty-icon"><i class="fas fa-wand-magic-sparkles"></i></div>
                <h3>Assistente pronto para refinar</h3>
                <p>Clique em <strong>Gerar / Aplicar Página</strong> acima ou envie um pedido específico abaixo.</p>
            </div>
        `;
        return;
    }
    thread.innerHTML = AI.messages.map(m => `
        <div class="ai-bubble ${m.role === 'user' ? 'user' : 'assistant'}">
            <div class="ai-avatar"><i class="fas ${m.role === 'user' ? 'fa-user' : 'fa-robot'}"></i></div>
            <div class="ai-text">${renderText(m.content)}</div>
        </div>
    `).join('');
    thread.scrollTop = thread.scrollHeight;
}

function diffHtml(diff) {
    return String(diff || '').split('\n').map(line => {
        const esc = escapeHtml(line);
        if (line.startsWith('+')) return `<span class="d-add">${esc}</span>`;
        if (line.startsWith('-')) return `<span class="d-del">${esc}</span>`;
        if (line.startsWith('@@') || line.startsWith('---') || line.startsWith('+++')) return `<span class="d-head">${esc}</span>`;
        return esc;
    }).join('\n');
}

function upsertProposal(proposal) {
    if (!proposal || !proposal.id) return;
    const idx = AI.proposals.findIndex(p => Number(p.id) === Number(proposal.id));
    if (idx >= 0) AI.proposals[idx] = proposal;
    else AI.proposals.push(proposal);
}

function renderProposals() {
    const tray = document.getElementById('aiProposals');
    if (!tray) return;
    if (!AI.proposals.length) {
        tray.innerHTML = '';
        return;
    }
    tray.innerHTML = AI.proposals.map(p => {
        const statusClass = p.status === 'applied' ? 'badge-success' : (p.status === 'failed' ? 'badge-danger' : (p.status === 'rejected' ? 'badge-neutral' : 'badge-warning'));
        return `
            <div class="ai-proposal">
                <div class="ai-proposal-head">
                    <strong><i class="fas fa-code-branch"></i> ${escapeHtml(p.summary || ('Proposta #' + p.id))}</strong>
                    <span class="badge ${statusClass}" style="font-size:0.62rem;">${escapeHtml(p.status)}</span>
                </div>
                ${p.diff ? `<pre class="ai-proposal-diff">${diffHtml(p.diff)}</pre>` : ''}
                ${p.error ? `<div style="padding:0.5rem 0.75rem; font-size:0.74rem; color:#F0B3A8;">${escapeHtml(p.error)}</div>` : ''}
                <div class="ai-proposal-actions">
                    ${p.status === 'pending' ? `<button type="button" class="btn btn-primary btn-sm" onclick="applyProposal(${p.id})"><i class="fas fa-check"></i> Aplicar</button>` : ''}
                    ${p.status === 'applied' ? `<button type="button" class="btn btn-secondary btn-sm" onclick="undoProposal(${p.id})"><i class="fas fa-rotate-left"></i> Desfazer</button>` : ''}
                    ${p.status === 'failed' && p.kind === 'files' && AI.isAdmin ? `<button type="button" class="btn btn-secondary btn-sm" onclick="retryProposalWithAi(${p.id})"><i class="fas fa-wand-magic-sparkles"></i> Corrigir com IA</button>` : ''}
                    ${p.status === 'pending' ? `<button type="button" class="btn btn-ghost btn-sm" onclick="rejectProposal(${p.id})">Descartar</button>` : ''}
                </div>
            </div>
        `;
    }).join('');
}

function renderRunPanel(run) {
    const panel = document.getElementById('aiRunPanel');
    if (!panel || !run) return;
    panel.style.display = 'block';
    document.getElementById('aiRunStatus').textContent = run.status || 'executando';
    document.getElementById('aiRunCost').textContent = 'R$ ' + Number(run.estimated_cost_brl || 0).toFixed(4).replace('.', ',');
    document.getElementById('aiRunElapsed').textContent = run.duration_ms ? `${(run.duration_ms / 1000).toFixed(1)}s` : 'agora';
    const stepsEl = document.getElementById('aiRunSteps');
    if (stepsEl) {
        stepsEl.innerHTML = (run.steps || []).map(st => `
            <div class="ai-run-step">
                <i class="fas ${st.status === 'done' ? 'fa-check-circle' : (st.status === 'failed' ? 'fa-circle-xmark' : 'fa-spinner fa-spin')}" style="margin-top:2px; color:${st.status === 'done' ? '#9BC79E' : '#E7B26A'};"></i>
                <span><strong>${escapeHtml(st.title || st.stage)}</strong>${st.detail ? ' — ' + escapeHtml(st.detail) : ''}</span>
            </div>
        `).join('');
    }
}

function stopRunPolling() {
    if (AI.runPollTimer) {
        clearInterval(AI.runPollTimer);
        AI.runPollTimer = null;
    }
}

function applyChatResult(data, run = null) {
    if (data.conversation_id) AI.conversationId = data.conversation_id;
    if (data.reply) AI.messages.push({ role: 'assistant', content: data.reply });
    if (Array.isArray(data.proposals)) data.proposals.forEach(upsertProposal);
    else if (data.proposal) upsertProposal(data.proposal);
    if (run) renderRunPanel(run);
    renderMessages();
    renderProposals();
    if (AI.mode === 'page' && AI.pageId) {
        AI.stageSource = 'current_page';
        updateStageTabUI();
        refreshStagePreview(true);
    }
}

async function sendPrompt(overridePrompt = null) {
    const textarea = document.getElementById('aiPrompt');
    const promptText = overridePrompt !== null ? String(overridePrompt).trim() : (textarea?.value || '').trim();
    if (promptText.length < 3) {
        toast('Escreva uma instrução com pelo menos 3 caracteres.', 'info');
        return;
    }
    if (AI.mode === 'page' && !AI.pageId) {
        toast('Selecione uma página na Etapa 1 primeiro.', 'error');
        goToStep(1);
        return;
    }

    AI.messages.push({ role: 'user', content: promptText });
    renderMessages();
    if (textarea && overridePrompt === null) textarea.value = '';
    setBusy(true);

    try {
        const res = await apiFetch(AI.routes.chat, {
            method: 'POST',
            body: JSON.stringify({
                conversation_id: AI.conversationId,
                mode: AI.mode,
                page_id: AI.mode === 'page' ? AI.pageId : null,
                prompt: promptText,
                files: AI.mode === 'app' ? AI.files : [],
                skills: (AI.skills || []).slice(0, 4),
                model_key: effectiveTemplateSlug(),
                video_key: AI.videoKey || AI.defaultVideoKey,
            }),
        });

        if (res.conversation_id) AI.conversationId = res.conversation_id;
        if (res.run) renderRunPanel(res.run);

        if (res.queued && res.run_id) {
            const startedAt = Date.now();
            await new Promise((resolve, reject) => {
                stopRunPolling();
                AI.runPollTimer = setInterval(async () => {
                    try {
                        const elapsedSec = Math.round((Date.now() - startedAt) / 1000);
                        const statusRes = await apiFetch(AI.routes.runShow.replace('RUN', res.run_id));
                        const run = statusRes.run;
                        renderRunPanel(run);

                        const lastStep = Array.isArray(run.steps) && run.steps.length ? run.steps[run.steps.length - 1] : null;
                        if (run.status === 'queued') {
                            setGenStepState(3, 'running', `3. Aguardando fila iniciar o agente (${elapsedSec}s)...`);
                            if (elapsedSec > 35) {
                                stopRunPolling();
                                reject(new Error('O worker da fila não iniciou a tarefa em 35s. Verifique o serviço de fila.'));
                                return;
                            }
                        } else if (run.status === 'running') {
                            const label = lastStep?.title ? `${lastStep.title} (${elapsedSec}s)` : `Processando com IA (${elapsedSec}s)...`;
                            setGenStepState(3, 'running', `3. ${label}`);
                            if (elapsedSec > 180) {
                                stopRunPolling();
                                reject(new Error('Tempo limite excedido (180s) aguardando resposta da IA.'));
                                return;
                            }
                        }

                        if (run.status === 'completed' || run.status === 'failed') {
                            stopRunPolling();
                            if (run.status === 'completed' && run.result) {
                                applyChatResult(run.result, run);
                                resolve();
                            } else {
                                reject(new Error(run.error || 'Falha na execução do agente.'));
                            }
                        }
                    } catch (err) {
                        stopRunPolling();
                        reject(err);
                    }
                }, 1400);
            });
        } else {
            applyChatResult(res, res.run || null);
        }
    } catch (e) {
        AI.messages.push({ role: 'assistant', content: 'Erro: ' + e.message });
        renderMessages();
        toast(e.message, 'error');
        throw e;
    } finally {
        setBusy(false);
    }
}

async function applyProposal(id) {
    try {
        const res = await apiFetch(AI.routes.apply.replace('ID', id), { method: 'POST', body: JSON.stringify({}) });
        if (res.proposal) upsertProposal(res.proposal);
        renderProposals();
        toast(res.message || 'Proposta aplicada!', 'success');
        refreshStagePreview(true);
    } catch (e) { toast(e.message, 'error'); }
}

async function rejectProposal(id) {
    try {
        const res = await apiFetch(AI.routes.reject.replace('ID', id), { method: 'POST' });
        if (res.proposal) upsertProposal(res.proposal);
        renderProposals();
        toast('Proposta descartada.', 'info');
    } catch (e) { toast(e.message, 'error'); }
}

async function undoProposal(id) {
    try {
        const res = await apiFetch(AI.routes.undo.replace('ID', id), { method: 'POST' });
        if (res.proposal) upsertProposal(res.proposal);
        renderProposals();
        toast(res.message || 'Alteração desfeita.', 'info');
        refreshStagePreview(true);
    } catch (e) { toast(e.message, 'error'); }
}

async function retryProposalWithAi(id) {
    try {
        const res = await apiFetch(AI.routes.correct.replace('ID', id), { method: 'POST' });
        if (res.proposal) upsertProposal(res.proposal);
        renderProposals();
        toast(res.message || 'Correção solicitada.', 'info');
    } catch (e) { toast(e.message, 'error'); }
}

async function loadConversation(id) {
    try {
        const res = await apiFetch(AI.routes.conversation.replace('ID', id));
        const c = res.conversation;
        AI.conversationId = c.id;
        AI.messages = c.messages || [];
        AI.proposals = c.proposals || [];
        AI.skills = [...new Set(c.skills || [])].slice(0, 4);
        if (c.mode) setMode(c.mode);
        if (c.page_id) setPage(c.page_id);
        renderSkillChips();
        renderMessages();
        renderProposals();
        if (AI.mode === 'page') { goToStep(4); setStep4Tab('chat'); }
    } catch (e) { toast(e.message, 'error'); }
}

function newConversation() {
    AI.conversationId = null;
    AI.messages = [];
    AI.proposals = [];
    document.getElementById('aiRunPanel').style.display = 'none';
    renderMessages();
    renderProposals();
    toast('Nova conversa iniciada.', 'info');
}

/* =========================================================================
   App Code Mode Files
   ========================================================================= */
function renderFiles() {
    const list = document.getElementById('fileList');
    const count = document.getElementById('fileCount');
    if (!list) return;
    const q = (document.getElementById('fileFilter')?.value || '').trim().toLowerCase();
    const all = Object.values(AI.projectMap || {}).flat();
    const filtered = all.filter(f => !q || String(f).toLowerCase().includes(q));
    if (count) count.textContent = AI.files.length;
    list.innerHTML = filtered.slice(0, 120).map(file => {
        const checked = AI.files.includes(file);
        return `
            <label class="ai-file-item">
                <input type="checkbox" ${checked ? 'checked' : ''} onchange="toggleFile('${escapeHtml(file)}', this.checked)">
                <code>${escapeHtml(file)}</code>
            </label>
        `;
    }).join('');
}

function toggleFile(file, checked) {
    if (checked) {
        if (!AI.files.includes(file)) AI.files.push(file);
    } else {
        AI.files = AI.files.filter(f => f !== file);
    }
    const count = document.getElementById('fileCount');
    if (count) count.textContent = AI.files.length;
}

/* =========================================================================
   Fullscreen Preview Modal
   ========================================================================= */
function openAiPreviewModal({ url, title, badge = 'Preview', slug = null }) {
    AI.previewModalSlug = slug;
    AI.modalVp = 'desktop';
    document.getElementById('aiPmTitle').textContent = title || 'Visualização';
    document.getElementById('aiPmBadge').textContent = badge;
    document.getElementById('aiPmExternal').href = url;
    document.getElementById('aiPmIframe').src = url;
    const applyBtn = document.getElementById('aiPmApplyBtn');
    if (applyBtn) applyBtn.style.display = (AI.isAdmin && slug && AI.pageId) ? 'inline-flex' : 'none';
    document.getElementById('aiPreviewModal')?.classList.add('open');
    setAiPreviewViewport('desktop');
    setTimeout(() => applyModalFidelityScale(AI.modalVp || 'desktop'), 60);
}

function closeAiPreviewModal() {
    document.getElementById('aiPreviewModal')?.classList.remove('open');
}

function setAiPreviewViewport(vp) {
    AI.modalVp = vp;
    const stage = document.getElementById('aiPmStage');
    if (stage) {
        stage.classList.remove('vp-desktop', 'vp-tablet', 'vp-mobile');
        stage.classList.add('vp-' + vp);
    }
    document.querySelectorAll('#aiPmVpSeg button').forEach(b => b.classList.toggle('active', b.dataset.vp === vp));
    applyModalFidelityScale(vp);
}

function stepPreviewModalStyle(delta) {
    const list = AI.officialSlugs;
    const idx = Math.max(0, list.indexOf(AI.previewModalSlug));
    const next = list[(idx + delta + list.length) % list.length];
    openAiPreviewModal({
        url: mockupUrlFor(next, AI.previewSector),
        title: templateMeta(next).name,
        badge: 'Estilo Oficial',
        slug: next,
    });
}

async function applyModelFromPreviewModal() {
    if (!AI.previewModalSlug) return;
    if (AI.officialSlugs.includes(AI.previewModalSlug)) chooseOfficialStyle(AI.previewModalSlug);
    else chooseBaseModel(AI.previewModalSlug);
    closeAiPreviewModal();
    goToStep(4);
    await applySelectedTemplateOnly();
}

/* =========================================================================
   Diagnostics, Logs & Settings
   ========================================================================= */
async function loadDiagnostics() {
    try {
        const res = await apiFetch(AI.routes.diagnostics);
        const grid = document.getElementById('aiHealthGrid');
        if (grid) {
            grid.innerHTML = (res.health || []).map(c => `
                <div class="ai-stat-card">
                    <div style="font-size:0.7rem; color:var(--text-muted);">${escapeHtml(c.label || c.key)}</div>
                    <div style="font-size:0.86rem; font-weight:800; color:${c.status === 'ok' ? '#9BC79E' : '#F0B3A8'}; margin-top:4px;">${escapeHtml(c.message || c.status)}</div>
                </div>
            `).join('');
        }
        AI.diagnosticErrors = res.errors || [];
        document.getElementById('aiErrorCount').textContent = AI.diagnosticErrors.length;
        const errList = document.getElementById('aiErrorList');
        if (errList) {
            errList.innerHTML = AI.diagnosticErrors.length
                ? AI.diagnosticErrors.map(e => `<div class="ai-stat-card"><strong style="font-size:0.74rem; color:#F0B3A8;">${escapeHtml(e.message)}</strong><div style="font-size:0.66rem; color:var(--text-muted); margin-top:3px;">${escapeHtml(e.file || '')}:${escapeHtml(e.line || '')}</div></div>`).join('')
                : '<div class="ai-empty">Nenhum erro recente encontrado.</div>';
        }
    } catch (e) { toast(e.message, 'error'); }
}

async function startDiagnostic() {
    try {
        const res = await apiFetch(AI.routes.diagnosticsStart, { method: 'POST', body: JSON.stringify({}) });
        toast('Diagnóstico iniciado.', 'success');
        if (res.conversation_id) loadConversation(res.conversation_id);
    } catch (e) { toast(e.message, 'error'); }
}

async function loadRuns() {
    try {
        const res = await apiFetch(AI.routes.runs);
        const stats = document.getElementById('aiLogStats');
        if (stats && res.stats) {
            stats.innerHTML = `
                <div class="ai-stat-card"><div style="font-size:0.68rem; color:var(--text-muted);">Execuções</div><strong style="font-size:1.1rem; color:#FFF;">${res.stats.total ?? 0}</strong></div>
                <div class="ai-stat-card"><div style="font-size:0.68rem; color:var(--text-muted);">Concluídas</div><strong style="font-size:1.1rem; color:#9BC79E;">${res.stats.completed ?? 0}</strong></div>
                <div class="ai-stat-card"><div style="font-size:0.68rem; color:var(--text-muted);">Custo estimado</div><strong style="font-size:1.1rem; color:#E7B26A;">R$ ${Number(res.stats.cost_brl || 0).toFixed(4).replace('.', ',')}</strong></div>
            `;
        }
        const runs = res.runs || [];
        document.getElementById('aiRunCount').textContent = runs.length;
        document.getElementById('aiRunList').innerHTML = runs.length
            ? runs.map(r => `<div class="ai-stat-card"><div style="display:flex; justify-content:space-between; gap:6px;"><strong style="font-size:0.76rem; color:#FFF;">${escapeHtml(r.prompt || 'Execução')}</strong><span class="badge badge-neutral" style="font-size:0.6rem;">${escapeHtml(r.status)}</span></div></div>`).join('')
            : '<div class="ai-empty">Nenhuma execução registrada.</div>';
        const jobs = res.media_jobs || [];
        document.getElementById('aiMediaLogList').innerHTML = jobs.length
            ? jobs.map(j => `<div class="ai-stat-card"><strong style="font-size:0.75rem; color:#FFF;">${escapeHtml(j.target_key || j.kind)}</strong> · <span style="font-size:0.7rem; color:var(--text-muted);">${escapeHtml(j.status)}</span></div>`).join('')
            : '<div class="ai-empty">Nenhum job de mídia registrado.</div>';
    } catch (e) { toast(e.message, 'error'); }
}

function openAiSettings() {
    document.getElementById('aiSettingsModal')?.classList.add('open');
}

async function saveAiSettings(event) {
    event.preventDefault();
    const form = event.target;
    const payload = {
        deepseek_api_key: form.deepseek_api_key?.value || '',
        openrouter_api_key: form.openrouter_api_key?.value || '',
    };
    try {
        const res = await apiFetch(AI.routes.settings, { method: 'POST', body: JSON.stringify(payload) });
        toast(res.message || 'Configurações salvas!', 'success');
        document.getElementById('aiSettingsModal')?.classList.remove('open');
    } catch (e) { toast(e.message, 'error'); }
}

async function testAiConnection() {
    const out = document.getElementById('aiTestResult');
    if (out) out.textContent = 'Testando DeepSeek...';
    try {
        const res = await apiFetch(AI.routes.test, { method: 'POST' });
        if (out) out.innerHTML = `<span style="color:#9BC79E;">✓ ${escapeHtml(res.message)}</span>`;
    } catch (e) {
        if (out) out.innerHTML = `<span style="color:#F0B3A8;">✗ ${escapeHtml(e.message)}</span>`;
    }
}

async function testMediaConnection() {
    const out = document.getElementById('aiMediaTestResult');
    if (out) out.textContent = 'Testando OpenRouter...';
    try {
        const res = await apiFetch(AI.routes.testMedia, { method: 'POST' });
        if (out) out.innerHTML = `<span style="color:#9BC79E;">✓ ${escapeHtml(res.message)}</span>`;
    } catch (e) {
        if (out) out.innerHTML = `<span style="color:#F0B3A8;">✗ ${escapeHtml(e.message)}</span>`;
    }
}

function submitManualCorrection(event) {
    event.preventDefault();
    document.getElementById('aiManualModal')?.classList.remove('open');
}

/* =========================================================================
   Bootstrap
   ========================================================================= */
document.addEventListener('DOMContentLoaded', () => {
    AI.skills = [...new Set(AI.skills || [])].slice(0, 4);
    setVideoModel(AI.videoKey || AI.defaultVideoKey, true);
    renderClientCards();
    renderSkillChips();
    setMode(AI.mode || 'page');

    if (AI.pageId) {
        setPage(AI.pageId);
    } else if (AI.pages.length > 0) {
        setPage(AI.pages[0].id);
        renderClientCards();
    } else {
        syncPipelineSummary();
        refreshStagePreview(false);
    }

    if (AI.conversationId) {
        loadConversation(AI.conversationId);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAiPreviewModal();
    });

    const stageVpEl = document.getElementById('aisStageViewport');
    if (stageVpEl && typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(() => applyStageFidelityScale()).observe(stageVpEl);
    }
    window.addEventListener('resize', () => {
        applyStageFidelityScale();
        if (document.getElementById('aiPreviewModal')?.classList.contains('open')) {
            applyModalFidelityScale(AI.modalVp || 'desktop');
        }
    });
    setTimeout(() => applyStageFidelityScale(), 80);
});
</script>
