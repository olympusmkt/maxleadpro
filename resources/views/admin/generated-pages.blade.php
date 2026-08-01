@extends('layouts.admin')

@section('title', 'Páginas Geradas')

@section('content')
<style>
    .preview-panel {
        background: #111;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #333;
        display: none;
        flex-direction: column;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        height: 800px;
        margin-top: 24px;
    }
    .mockup-header {
        background: #222;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid #333;
    }
    .mockup-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #444;
    }
    .mockup-dot.red { background: #ff5f56; }
    .mockup-dot.yellow { background: #ffbd2e; }
    .mockup-dot.green { background: #27c93f; }
    .mockup-url {
        flex: 1;
        background: #111;
        border: 1px solid #333;
        color: #888;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 12px;
        text-align: center;
        margin-left: 10px;
    }
    .iframe-container {
        flex: 1;
        background: #e9ecef;
        position: relative;
        overflow-x: auto;
        overflow-y: auto;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 20px;
    }
    .iframe-wrapper {
        width: 100%;
        height: 100%;
        margin: 0 auto;
        transition: width 0.3s ease;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .iframe-wrapper iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
    .iframe-overlay {
        position: absolute;
        top:0; left:0; right:0; bottom:0;
        background: rgba(0,0,0,0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        z-index: 10;
        transition: opacity 0.3s;
    }
    .mockup-controls {
        display: flex;
        gap: 10px;
        margin-left: 15px;
    }
    .mockup-controls button {
        background: #333;
        color: #aaa;
        border: none;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .mockup-controls button:hover, .mockup-controls button.active {
        background: var(--bs-primary);
        color: white;
    }
    .badge-preview-btn {
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        padding: 0.35em 0.65em;
        font-size: 0.75em;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25rem;
        background-color: var(--bs-secondary);
        color: #fff;
        transition: all 0.2s;
        border: none;
    }
    .badge-preview-btn:hover {
        background-color: var(--bs-primary);
        color: #fff;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-file-code text-primary"></i> Páginas Geradas</h2>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <p class="text-muted">Abaixo estão os Leads que já possuem páginas geradas. Um lead pode ter várias versões (modelos) de páginas geradas.</p>

        @if($leadsWithPages->isEmpty())
            <div class="alert alert-info">Nenhuma página gerada ainda. Vá para a <a href="{{ route('admin.page-generator') }}">Fila de Geração</a> para começar.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Lead</th>
                            <th>Nicho</th>
                            <th>Modelos Gerados</th>
                            <th>Ações Rápidas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leadsWithPages as $lead)
                            <tr>
                                <td>
                                    <strong>{{ $lead->name }}</strong><br>
                                    <small class="text-muted">{{ $lead->website }}</small>
                                </td>
                                <td>{{ $lead->niche }}</td>
                                <td>
                                    @foreach($lead->generatedPages as $page)
                                        <button type="button" class="badge-preview-btn mb-1" onclick="showPreview('{{ route('admin.page-generator.preview', $page->id) }}', '{{ $page->template_name }}')">
                                            {{ $page->template_name }} 
                                            <i class="fas fa-eye ms-1"></i>
                                        </button><br>
                                    @endforeach
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#generateNewModelModal" data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}">
                                        <i class="fas fa-plus"></i> Novo Modelo
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Preview Panel (Below Table) -->
<div class="preview-panel" id="previewPanel">
    <div class="mockup-header">
        <div class="mockup-dot red" onclick="document.getElementById('previewPanel').style.display='none'" style="cursor:pointer;" title="Fechar Preview"></div>
        <div class="mockup-dot yellow"></div>
        <div class="mockup-dot green"></div>
        <div class="mockup-controls">
            <button type="button" class="btn-resp" data-width="375px" onclick="changeIframeSize(this, '375px')"><i class="fas fa-mobile-alt"></i> Mobile</button>
            <button type="button" class="btn-resp" data-width="768px" onclick="changeIframeSize(this, '768px')"><i class="fas fa-tablet-alt"></i> Tablet</button>
            <button type="button" class="btn-resp" data-width="1366px" onclick="changeIframeSize(this, '1366px')"><i class="fas fa-laptop"></i> Notebook</button>
            <button type="button" class="btn-resp active" data-width="100%" onclick="changeIframeSize(this, '100%')"><i class="fas fa-desktop"></i> Full</button>
            <button type="button" onclick="openPreviewNewWindow()"><i class="fas fa-external-link-alt"></i> Nova Aba</button>
        </div>
        <div class="mockup-url"><i class="fas fa-lock"></i> <span id="previewUrlText">preview.local</span></div>
    </div>
    <div class="iframe-container">
        <div class="iframe-overlay" id="iframeOverlay">
            Carregando Preview...
        </div>
        <div class="iframe-wrapper" id="iframeWrapper">
            <iframe id="mockupIframe" src="about:blank"></iframe>
        </div>
    </div>
</div>

<!-- Modal to generate new model -->
<div class="modal fade" id="generateNewModelModal" tabindex="-1" aria-labelledby="generateNewModelModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="generateNewModelModalLabel">Gerar Novo Modelo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST" id="newModelForm">
          @csrf
          <div class="modal-body">
            <p>Escolha um novo modelo para gerar para o lead <strong id="modalLeadName"></strong>.</p>
            <div class="mb-3">
                <label for="template_name_modal" class="form-label">Modelo (Template)</label>
                <select name="template_name" id="template_name_modal" class="form-select">
                    <option value="template-base">Template Base (Clássico)</option>
                    <!-- <option value="template-premium">Template Premium (Exemplo)</option> -->
                </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-magic"></i> Gerar Página</button>
          </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
    var generateNewModelModal = document.getElementById('generateNewModelModal')
    generateNewModelModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget
        var leadId = button.getAttribute('data-lead-id')
        var leadName = button.getAttribute('data-lead-name')
        
        var modalTitleName = document.getElementById('modalLeadName')
        var form = document.getElementById('newModelForm')
        
        modalTitleName.textContent = leadName
        form.action = `/admin/page-generator/${leadId}/sniff`
    });

    let currentPreviewUrl = null;

    function showPreview(url, templateName) {
        currentPreviewUrl = url;
        
        // Show the preview panel
        document.getElementById('previewPanel').style.display = 'flex';
        document.getElementById('previewUrlText').innerText = `preview/${templateName}`;
        
        // Load iframe mockup
        document.getElementById('iframeOverlay').style.opacity = '1';
        document.getElementById('iframeOverlay').style.display = 'flex';
        document.getElementById('iframeOverlay').innerText = 'Carregando Preview...';
        
        document.getElementById('mockupIframe').src = url;
        
        document.getElementById('mockupIframe').onload = function() {
            document.getElementById('iframeOverlay').style.opacity = '0';
            setTimeout(() => {
                document.getElementById('iframeOverlay').style.display = 'none';
            }, 300);
            
            // Scroll to preview smoothly
            document.getElementById('previewPanel').scrollIntoView({ behavior: 'smooth', block: 'start' });
        };
    }

    // Iframe Responsiveness Functions
    function changeIframeSize(button, width) {
        document.querySelectorAll('.btn-resp').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        document.getElementById('iframeWrapper').style.width = width;
    }
    
    function openPreviewNewWindow() {
        if (currentPreviewUrl) {
            window.open(currentPreviewUrl, '_blank');
        }
    }
</script>
@endsection
