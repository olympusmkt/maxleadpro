@php
    $saveTemplateUrl = route('admin.page-generator.save-template', 'PAGE');
    $saveTemplateLibraryUrl = route('admin.templates');
@endphp

<div id="saveTemplateModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 620px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-bookmark" style="color:var(--accent);"></i> Salvar como Novo Template</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('saveTemplateModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <form id="saveTemplateForm" onsubmit="submitSaveTemplate(event)">
            <input type="hidden" id="saveTemplatePageId" value="">
            <input type="hidden" id="saveTemplateBase" value="template-base">

            <div style="font-size:0.78rem; color:var(--text-secondary); line-height:1.55; margin-bottom:0.9rem;">
                O layout aprovado será salvo e aparecerá no catálogo de modelos para gerar novas páginas.
                Identidade, contatos, imagens e setor de cada novo lead continuam sendo preenchidos automaticamente.
            </div>

            <div class="form-group">
                <label class="form-label">Nome do template *</label>
                <input type="text" id="saveTemplateName" class="form-control" maxlength="120" required placeholder="Ex.: Advocacia Editorial Premium">
            </div>

            <div class="grid-2" style="gap:0.75rem;">
                <div class="form-group">
                    <label class="form-label">Categoria</label>
                    <input type="text" id="saveTemplateCategory" class="form-control" maxlength="120" placeholder="Ex.: Autoridade & Serviços">
                </div>
                <div class="form-group">
                    <label class="form-label">Selo / Badge</label>
                    <input type="text" id="saveTemplateBadge" class="form-control" maxlength="60" placeholder="Ex.: Aprovado">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Descrição</label>
                <textarea id="saveTemplateDescription" class="form-control" rows="2" maxlength="600" placeholder="Para que tipo de cliente este modelo é ideal?"></textarea>
            </div>

            <div class="grid-2" style="gap:0.75rem;">
                <div class="form-group">
                    <label class="form-label">Cor de destaque</label>
                    <input type="color" id="saveTemplateAccent" class="form-control" style="height:40px; padding:4px;" value="#7C5CFF">
                </div>
                <div class="form-group">
                    <label class="form-label">Ícone (Font Awesome)</label>
                    <input type="text" id="saveTemplateIcon" class="form-control" maxlength="60" value="fa-layer-group" placeholder="fa-layer-group">
                </div>
            </div>

            <label style="display:flex; align-items:flex-start; gap:0.55rem; font-size:0.8rem; color:var(--text-secondary); cursor:pointer; margin-bottom:0.9rem;">
                <input type="checkbox" id="saveTemplateIncludeCopy" checked style="accent-color:var(--primary); margin-top:3px;">
                <span>Incluir os textos aprovados desta página (headline, serviços, benefícios, FAQ e depoimentos). Se desmarcar, o template mantém apenas o layout e o conteúdo é gerado pelo setor de cada lead.</span>
            </label>

            <label style="display:flex; align-items:flex-start; gap:0.55rem; font-size:0.8rem; color:var(--text-secondary); cursor:pointer; margin-bottom:0.9rem;">
                <input type="checkbox" id="saveTemplateUseOnPage" checked style="accent-color:var(--primary); margin-top:3px;">
                <span><strong>Usar este template nesta página</strong> (recomendado). A página passa a apontar para o template salvo, garantindo que o layout aprovado persista mesmo após rebuild do container.</span>
            </label>

            <div id="saveTemplateResult" style="font-size:0.8rem; margin-bottom:0.75rem; display:none;"></div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('saveTemplateModal').classList.remove('open')">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="saveTemplateSubmit"><i class="fas fa-bookmark"></i> Salvar Template</button>
            </div>
        </form>
    </div>
</div>

<script>
    const SAVE_TEMPLATE_URL = @json($saveTemplateUrl);
    const SAVE_TEMPLATE_LIBRARY_URL = @json($saveTemplateLibraryUrl);

    function openSaveTemplateModal(pageId, pageName, baseTemplate, accent) {
        if (!pageId) {
            if (typeof showToast === 'function') showToast('Selecione uma página primeiro.', 'error');
            return;
        }

        document.getElementById('saveTemplatePageId').value = pageId;
        document.getElementById('saveTemplateBase').value = baseTemplate || 'template-base';
        document.getElementById('saveTemplateName').value = (pageName || 'Página') + ' — Template Aprovado';
        document.getElementById('saveTemplateCategory').value = '';
        document.getElementById('saveTemplateBadge').value = 'Aprovado';
        document.getElementById('saveTemplateDescription').value = 'Template aprovado a partir da página de ' + (pageName || 'um cliente') + '.';
        document.getElementById('saveTemplateAccent').value = /^#[0-9a-fA-F]{6}$/.test(accent || '') ? accent : '#7C5CFF';
        document.getElementById('saveTemplateIcon').value = 'fa-layer-group';
        document.getElementById('saveTemplateIncludeCopy').checked = true;
        document.getElementById('saveTemplateUseOnPage').checked = true;
        document.getElementById('saveTemplateResult').style.display = 'none';
        document.getElementById('saveTemplateResult').innerHTML = '';
        document.getElementById('saveTemplateModal').classList.add('open');
    }

    async function submitSaveTemplate(event) {
        event.preventDefault();
        const pageId = document.getElementById('saveTemplatePageId').value;
        const button = document.getElementById('saveTemplateSubmit');
        const result = document.getElementById('saveTemplateResult');

        const payload = {
            name: document.getElementById('saveTemplateName').value.trim(),
            category: document.getElementById('saveTemplateCategory').value.trim(),
            badge: document.getElementById('saveTemplateBadge').value.trim(),
            description: document.getElementById('saveTemplateDescription').value.trim(),
            accent: document.getElementById('saveTemplateAccent').value,
            icon: document.getElementById('saveTemplateIcon').value.trim(),
            base_template: document.getElementById('saveTemplateBase').value,
            include_copy: document.getElementById('saveTemplateIncludeCopy').checked ? 1 : 0,
            use_on_page: document.getElementById('saveTemplateUseOnPage').checked ? 1 : 0,
        };

        if (!payload.name) {
            result.style.display = 'block';
            result.innerHTML = '<span style="color:#FCA5A5;">Informe um nome para o template.</span>';
            return;
        }

        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';

        try {
            const response = await fetch(SAVE_TEMPLATE_URL.replace('PAGE', pageId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
            });
            const data = await response.json();

            if (data.status === 'success') {
                result.style.display = 'block';
                result.innerHTML = `<div style="color:#86EFAC; font-weight:700; margin-bottom:0.35rem;">✓ ${data.message}${data.template?.used_on_page ? ' Esta página agora usa o novo template.' : ''}</div>
                    <a href="${data.preview_url}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Ver mockup</a>
                    <a href="${SAVE_TEMPLATE_LIBRARY_URL}" class="btn btn-secondary btn-sm"><i class="fas fa-layer-group"></i> Biblioteca</a>
                    <a href="${data.studio_url}" class="btn btn-primary btn-sm"><i class="fas fa-wand-magic-sparkles"></i> Ir ao Estúdio</a>`;
                if (typeof showToast === 'function') showToast(data.message, 'success');
                document.dispatchEvent(new CustomEvent('template-saved', { detail: data.template }));
            } else {
                const validation = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                result.style.display = 'block';
                result.innerHTML = `<span style="color:#FCA5A5;">${data.message || validation || 'Falha ao salvar o template.'}</span>`;
            }
        } catch (error) {
            result.style.display = 'block';
            result.innerHTML = `<span style="color:#FCA5A5;">Erro ao salvar: ${error.message}</span>`;
        } finally {
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-bookmark"></i> Salvar Template';
        }
    }
</script>
