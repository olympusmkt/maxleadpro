new_blade = """@extends('layouts.admin')

@section('title', 'Gerador de Páginas & Sniffer')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-magic text-primary"></i> Gerador de Páginas & Sniffer</h2>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
        @if(session('generated_url'))
            <hr>
            <a href="{{ session('generated_url') }}" target="_blank" class="btn btn-sm btn-success">
                <i class="fas fa-external-link-alt"></i> Visualizar Página Gerada
            </a>
        @endif
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <p class="text-muted">Selecione um lead da sua base. O sistema irá varrer (sniff) sites originais, ou encaminhar sites genéricos (redes sociais) para a Fila de Geração Manual.</p>
        
        <form action="#" method="POST" id="sniffForm">
            @csrf
            <div class="mb-3">
                <label for="lead_id" class="form-label">Selecione o Lead</label>
                <select name="lead_id" id="lead_id" class="form-select" required onchange="updateFormAction(this)">
                    <option value="" disabled selected data-type="">-- Escolha um Lead --</option>
                    
                    <optgroup label="Prontos para Automático (Sites Originais)">
                        @foreach($leads->where('website_type', 'custom') as $lead)
                            <option value="{{ $lead->id }}" data-type="custom">
                                {{ $lead->name }} ({{ $lead->niche }}) - {{ $lead->website }}
                            </option>
                        @endforeach
                    </optgroup>

                    <optgroup label="Requer Geração Manual (Genéricos ou Sem Site)">
                        @foreach($leads->whereIn('website_type', ['generic', 'none']) as $lead)
                            <option value="{{ $lead->id }}" data-type="generic">
                                {{ $lead->name }} ({{ $lead->niche }}) - {{ $lead->website ?? 'Sem Site' }}
                                @if($lead->manual_page_required)
                                    [NA FILA MANUAL]
                                @endif
                            </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
            
            <button type="button" class="btn btn-primary" id="btnSubmit" disabled onclick="handleSubmit()">
                <i class="fas fa-search-plus" id="btnIcon"></i> <span id="btnText">Analisar Site e Gerar Página</span>
            </button>
        </form>
    </div>
</div>

<!-- Modal de Confirmação para Geração Manual -->
<div class="modal fade" id="manualGenerationModal" tabindex="-1" aria-labelledby="manualGenerationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="manualGenerationModalLabel">Geração Manual Necessária</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>O site deste lead é genérico (rede social) ou inexistente. Não há dados estruturados suficientes para o robô extrair a copy de forma automática.</p>
        <p>Deseja cadastrar este lead na <strong>Fila de Geração Manual</strong>? Isso permitirá que a IA crie o conteúdo via chat.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-warning" onclick="confirmManualGeneration()">Sim, Cadastrar Manualmente</button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
    let currentLeadType = '';
    
    function updateFormAction(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const leadId = selectedOption.value;
        const type = selectedOption.getAttribute('data-type');
        
        currentLeadType = type;
        
        const form = document.getElementById('sniffForm');
        const btn = document.getElementById('btnSubmit');
        const btnText = document.getElementById('btnText');
        const btnIcon = document.getElementById('btnIcon');
        
        if (leadId) {
            btn.disabled = false;
            if (type === 'custom') {
                form.action = `/admin/page-generator/sniff/${leadId}`;
                btnText.innerText = 'Analisar Site e Gerar Página';
                btnIcon.className = 'fas fa-search-plus';
                btn.className = 'btn btn-primary';
            } else {
                form.action = `/admin/page-generator/mark-manual/${leadId}`;
                btnText.innerText = 'Cadastrar para Geração Manual';
                btnIcon.className = 'fas fa-pen-square';
                btn.className = 'btn btn-warning';
            }
        } else {
            form.action = '#';
            btn.disabled = true;
        }
    }
    
    function handleSubmit() {
        if (currentLeadType === 'custom') {
            document.getElementById('sniffForm').submit();
        } else {
            // Show Bootstrap modal
            var manualModal = new bootstrap.Modal(document.getElementById('manualGenerationModal'));
            manualModal.show();
        }
    }
    
    function confirmManualGeneration() {
        document.getElementById('sniffForm').submit();
    }
</script>
@endsection
"""

filepath = r'd:/Aplicacoes/maxleadpro/resources/views/admin/page-generator.blade.php'
with open(filepath, 'w', encoding='utf-8') as f:
    f.write(new_blade)
