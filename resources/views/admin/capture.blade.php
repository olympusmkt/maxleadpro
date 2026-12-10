@extends('layouts.admin')

@section('title', 'Captação de Leads')
@section('header_title', 'Captação de Leads')
@section('header_subtitle', 'Etapa 1 da Jornada · Busque empresas reais, elimine duplicatas automaticamente e calcule Score + Nível de Consciência.')

@section('header_actions')
    <a href="{{ route('admin.leads') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-ranking-star"></i> Ir para Ranking & Base
    </a>
@endsection

@section('content')
    @if(!$mapsConfigured)
        <div class="alert alert-warning">
            <i class="fas fa-triangle-exclamation"></i>
            <div><strong>Modo Demonstração (Mock):</strong> Nenhuma `GOOGLE_MAPS_API_KEY` configurada no `.env`. O sistema usará leads de exemplo para testes.</div>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1.45fr 1fr; gap: 1.5rem; align-items: start;" class="capture-grid">
        <!-- Left: Real-time Extractor -->
        <div class="card glass">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><i class="fas fa-satellite-dish" style="color: var(--primary);"></i> Varredura em Tempo Real</h3>
                    <p class="card-subtitle">Compatível com Google Places API (New) e Legacy · Deduplicação multi-chave ativa.</p>
                </div>
                <span class="badge badge-primary">Etapa 1 de 5</span>
            </div>

            <div id="setupContainer">
                <div class="form-group">
                    <label class="form-label" for="search_query">Termo de Pesquisa (Nicho + Cidade/Bairro) *</label>
                    <input type="text" id="search_query" class="form-control" placeholder="Ex: clínicas odontológicas em Campinas, SP" required>
                </div>

                <div class="grid-2" style="gap: 0.85rem; margin-bottom: 1rem;">
                    <div>
                        <label class="form-label" for="limit_results">Meta de Novos Leads</label>
                        <select id="limit_results" class="form-select">
                            <option value="5">5 novos leads</option>
                            <option value="10">10 novos leads</option>
                            <option value="20" selected>20 novos leads</option>
                            <option value="50">50 novos leads</option>
                            <option value="100">100 novos leads</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="delay_sec">Intervalo entre Processamentos</label>
                        <select id="delay_sec" class="form-select">
                            <option value="500">0.5s (Rápido)</option>
                            <option value="1000" selected>1.0s (Recomendado)</option>
                            <option value="2000">2.0s (Seguro)</option>
                        </select>
                    </div>
                </div>

                <div class="grid-2" style="gap: 0.85rem; margin-bottom: 1.15rem;">
                    <div>
                        <label class="form-label" for="search_location">Coordenadas (Opcional · Lat,Lng)</label>
                        <input type="text" id="search_location" class="form-control" placeholder="-23.550520,-46.633308">
                    </div>
                    <div>
                        <label class="form-label" for="search_radius">Raio em Metros (Opcional)</label>
                        <input type="number" id="search_radius" class="form-control" placeholder="5000" step="100">
                    </div>
                </div>

                <div class="alert alert-info" style="font-size: 0.82rem; margin-bottom: 1.15rem;">
                    <i class="fas fa-shield-halved"></i>
                    <span>Cada empresa encontrada passa por verificação de duplicata (Place ID, telefone, domínio e nome+DDD), extração de e-mail e cálculo automático de <strong>Score</strong> e <strong>Nível de Consciência</strong>.</span>
                </div>

                <button type="button" id="startExtractionBtn" class="btn btn-primary" style="width: 100%; padding: 0.85rem;" onclick="startExtraction()">
                    <i class="fas fa-play"></i> Iniciar Captação Guiada
                </button>
            </div>

            <div id="progressContainer" style="display: none;">
                <div id="radarAnimation" class="radar" style="margin-bottom: 1.25rem;"></div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.45rem;">
                    <span id="extractionStatusText" style="font-size: 0.88rem; font-weight: 700; color: var(--accent);">Inicializando...</span>
                    <span id="extractionPercent" style="font-size: 0.92rem; font-weight: 800;">0%</span>
                </div>

                <div class="aqc-meter" style="height: 10px; margin-bottom: 1rem;">
                    <div id="extractionProgressBar" class="aqc-fill" style="width: 0%; background: linear-gradient(90deg, var(--primary), var(--accent));"></div>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap; margin-bottom: 1rem;">
                    <span class="badge badge-success">Salvos: <strong id="liveSaved">0</strong></span>
                    <span class="badge badge-warning">Duplicatas: <strong id="liveDuplicates">0</strong></span>
                    <span class="badge badge-danger">Falhas: <strong id="liveErrors">0</strong></span>
                </div>

                <div id="logConsole" class="console-ui" style="height: 210px; overflow-y: auto; padding: 0.85rem; margin-bottom: 1rem;"></div>

                <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
                    <button type="button" id="stopScanBtn" class="btn btn-danger btn-sm" style="flex:1;" onclick="stopExtraction()">
                        <i class="fas fa-stop"></i> Interromper Varredura
                    </button>
                    <button type="button" id="closeConsoleBtn" class="btn btn-secondary" style="display:none; flex:1;" onclick="resetExtractionUI()">
                        <i class="fas fa-rotate"></i> Nova Busca
                    </button>
                    <a href="{{ route('admin.leads') }}" id="viewLeadsBtn" class="btn btn-primary" style="display:none; flex:1;">
                        <i class="fas fa-arrow-right"></i> Avançar para Etapa 2 (Ranking)
                    </a>
                </div>
            </div>
        </div>

        <!-- Right: Past Search Queries -->
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><i class="fas fa-history" style="color: var(--accent);"></i> Pesquisas Recentes</h3>
                    <p class="card-subtitle">Clique para filtrar ou continuar captando do mesmo nicho.</p>
                </div>
            </div>

            @if($queries->isEmpty())
                <p style="color: var(--text-secondary); font-size: 0.88rem;">Nenhuma pesquisa realizada ainda.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                    @foreach($queries as $q)
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; padding: 0.75rem 0.9rem; border-radius: 12px; background: var(--bg-input); border: 1px solid var(--border-color);">
                            <div style="min-width: 0;">
                                <a href="{{ route('admin.leads', ['query_filter' => $q->search_query]) }}" style="font-weight: 700; font-size: 0.9rem; color: var(--text-primary); display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $q->search_query }}
                                </a>
                                <div style="font-size: 0.76rem; color: var(--text-secondary); margin-top: 2px;">
                                    {{ $q->count }} leads · {{ $q->phone_count }} fones · {{ $q->email_count }} e-mails
                                </div>
                            </div>
                            <div style="display: flex; gap: 0.35rem; flex-shrink: 0;">
                                <button type="button" class="btn btn-secondary btn-sm" onclick="repeatSearch('{{ addslashes($q->search_query) }}')">Repetir</button>
                                <form action="{{ route('admin.leads.destroy-query') }}" method="POST" class="secure-delete-form" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="query" value="{{ $q->search_query }}">
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <style>
        @media (max-width: 1024px) { .capture-grid { grid-template-columns: 1fr !important; } }
    </style>
@endsection

@section('scripts')
<script>
    let extractionActive = false;
    let nextPageToken = null;
    let lastQuery = '';
    const logConsole = document.getElementById('logConsole');

    function addLog(text, type = 'info') {
        const line = document.createElement('div');
        line.style.marginBottom = '4px';
        line.style.color = type === 'success' ? '#86B08A' : type === 'error' ? '#E2988C' : type === 'warning' ? '#E0A23E' : '#C6B8A8';
        line.textContent = `[${new Date().toLocaleTimeString()}] ${text}`;
        logConsole.appendChild(line);
        logConsole.scrollTop = logConsole.scrollHeight;
    }

    function stopExtraction() {
        extractionActive = false;
        addLog('Interrupção solicitada pelo operador...', 'warning');
    }

    function resetExtractionUI() {
        document.getElementById('setupContainer').style.display = 'block';
        document.getElementById('progressContainer').style.display = 'none';
        document.getElementById('closeConsoleBtn').style.display = 'none';
        document.getElementById('viewLeadsBtn').style.display = 'none';
        document.getElementById('stopScanBtn').style.display = 'inline-flex';
        document.getElementById('liveSaved').innerText = '0';
        document.getElementById('liveDuplicates').innerText = '0';
        document.getElementById('liveErrors').innerText = '0';
        document.getElementById('extractionProgressBar').style.width = '0%';
        document.getElementById('extractionPercent').innerText = '0%';
        logConsole.innerHTML = '';
        const radar = document.getElementById('radarAnimation');
        radar.className = 'radar';
        radar.innerHTML = '';
        radar.removeAttribute('style');
        radar.style.marginBottom = '1.25rem';
    }

    function repeatSearch(query) {
        document.getElementById('search_query').value = query;
        document.getElementById('search_query').focus();
    }

    async function startExtraction() {
        const query = document.getElementById('search_query').value.trim();
        const limit = parseInt(document.getElementById('limit_results').value);
        const delay = parseInt(document.getElementById('delay_sec').value);
        const locationCoords = document.getElementById('search_location').value.trim();
        const searchRadius = document.getElementById('search_radius').value.trim();

        if (!query || query.length < 3) {
            showToast('Informe um termo de pesquisa com pelo menos 3 caracteres.', 'warning');
            return;
        }

        extractionActive = true;
        window.currentBatchId = 'batch_' + Date.now() + '_' + Math.random().toString(36).substring(2, 9);
        if (lastQuery !== query) { nextPageToken = null; lastQuery = query; }

        document.getElementById('setupContainer').style.display = 'none';
        document.getElementById('progressContainer').style.display = 'block';
        document.getElementById('stopScanBtn').style.display = 'inline-flex';

        try {
            await fetch("{{ route('admin.leads.start-session') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ batch_id: window.currentBatchId, query: query, location: locationCoords || null })
            });
            addLog('Sessão de busca registrada.');
        } catch (e) {}

        let savedCount = 0, duplicateCount = 0, errorCount = 0, pageNumber = 1;

        try {
            while (extractionActive && savedCount < limit) {
                document.getElementById('extractionStatusText').innerText = `Buscando página ${pageNumber}...`;
                addLog(`Consultando Google Places: "${query}" (Página ${pageNumber})...`);

                const searchRes = await fetch("{{ route('admin.leads.ajax-search') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ query, pagetoken: nextPageToken, location: locationCoords || null, radius: searchRadius || null })
                });
                const searchData = await searchRes.json();

                if (!searchRes.ok || searchData.status === 'error') {
                    throw new Error(searchData.message || 'Erro ao consultar Google Places API.');
                }

                const rawPlaces = searchData.places || [];
                nextPageToken = searchData.next_page_token || null;
                addLog(`${rawPlaces.length} estabelecimento(s) encontrados na página ${pageNumber}.`, 'success');
                if (rawPlaces.length === 0) break;

                for (let i = 0; i < rawPlaces.length; i++) {
                    if (!extractionActive || savedCount >= limit) break;
                    const place = rawPlaces[i];
                    document.getElementById('extractionStatusText').innerText = `Processando: ${place.name.substring(0, 26)}...`;

                    try {
                        const procRes = await fetch("{{ route('admin.leads.ajax-process') }}", {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({
                                place_id: place.place_id,
                                name: place.name,
                                address: place.address,
                                phone: place.phone ?? null,
                                website: place.website ?? null,
                                rating: place.rating ?? null,
                                user_ratings_total: place.user_ratings_total ?? null,
                                search_query: query,
                                batch_id: window.currentBatchId
                            })
                        });
                        const procData = await procRes.json();

                        if (procData.status === 'duplicate') {
                            duplicateCount++;
                            document.getElementById('liveDuplicates').innerText = duplicateCount;
                            addLog(`• Duplicata ignorada: ${place.name} (${procData.reason || 'já existe'})`, 'warning');
                        } else if (procData.status === 'success') {
                            savedCount++;
                            document.getElementById('liveSaved').innerText = savedCount;
                            const l = procData.lead;
                            addLog(`✓ ${l.name} | Tier ${l.priority_tier} (Score ${l.profile_score}) | E-mail: ${l.email || 'N/A'}`, 'success');
                            const pct = Math.min(100, Math.round((savedCount / limit) * 100));
                            document.getElementById('extractionProgressBar').style.width = `${pct}%`;
                            document.getElementById('extractionPercent').innerText = `${pct}%`;
                        } else {
                            errorCount++;
                            document.getElementById('liveErrors').innerText = errorCount;
                            addLog(`✕ ${procData.message || 'Falha ao salvar.'}`, 'error');
                        }
                    } catch (err) {
                        errorCount++;
                        document.getElementById('liveErrors').innerText = errorCount;
                        addLog(`✕ Erro em ${place.name}: ${err.message}`, 'error');
                    }

                    if (savedCount < limit && extractionActive) {
                        await new Promise(r => setTimeout(r, delay));
                    }
                }

                if (savedCount >= limit || !nextPageToken || !extractionActive) break;
                addLog('Aguardando 2s para próxima página...', 'info');
                await new Promise(r => setTimeout(r, 2000));
                pageNumber++;
            }
            finishExtraction(savedCount, duplicateCount, errorCount);
        } catch (error) {
            addLog(`FALHA NA API: ${error.message}`, 'error');
            document.getElementById('extractionStatusText').innerText = 'Varredura Interrompida';
            document.getElementById('stopScanBtn').style.display = 'none';
            document.getElementById('closeConsoleBtn').style.display = 'inline-flex';
        }
    }

    function finishExtraction(saved, duplicates, errors) {
        extractionActive = false;
        document.getElementById('extractionStatusText').innerText = 'Varredura Concluída!';
        document.getElementById('stopScanBtn').style.display = 'none';
        const radar = document.getElementById('radarAnimation');
        radar.className = '';
        radar.style.cssText = 'width:84px; height:84px; border-radius:50%; background:var(--success); color:#0C150D; display:flex; align-items:center; justify-content:center; font-size:2rem; margin:0 auto 1.25rem;';
        radar.innerHTML = '<i class="fas fa-check"></i>';
        addLog(`=== CONCLUÍDO: ${saved} novos | ${duplicates} duplicatas | ${errors} falhas ===`, 'success');
        document.getElementById('closeConsoleBtn').style.display = 'inline-flex';
        const viewBtn = document.getElementById('viewLeadsBtn');
        viewBtn.href = "{{ route('admin.leads') }}?batch_id=" + window.currentBatchId;
        viewBtn.style.display = 'inline-flex';
    }
</script>
@endsection
