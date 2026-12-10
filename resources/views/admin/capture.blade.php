@extends('layouts.admin')

@section('title', 'Captação de Leads')
@section('header_title', 'Captação de Leads')
@section('header_subtitle', 'Varredura guiada no Google Places, deduplicação multi-chave e enriquecimento com Score + Nível de Consciência.')

@section('header_actions')
    <a href="{{ route('admin.search-history') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-clock-rotate-left"></i> Histórico de buscas
    </a>
@endsection

@section('content')
<div class="page-stack">
    @if(!$mapsConfigured)
        <div class="alert alert-warning">
            <i class="fas fa-triangle-exclamation"></i>
            <div><strong>Modo Demonstração (Mock):</strong> Nenhuma <code>GOOGLE_MAPS_API_KEY</code> configurada no <code>.env</code>. O sistema usará leads de exemplo para testes.</div>
        </div>
    @endif

    <div class="capture-stage">
        <section class="capture-console">
            <div class="capture-radar" aria-hidden="true"><span></span><span></span><span></span><span></span></div>

            <div class="capture-eyebrow">Radar de captação · Google Places API</div>
            <h2 class="capture-title">Encontre as empresas que <em>importam</em>.</h2>
            <p class="capture-sub">
                Diga o nicho e a região. O radar varre os estabelecimentos reais, descarta o que já está na base,
                extrai e-mail e devolve cada lead com Score, Tier e Nível de Consciência.
            </p>

            <div id="setupContainer" class="capture-form">
                <div class="capture-field-main">
                    <label class="capture-field-label" for="search_query">Nicho + cidade / bairro</label>
                    <input type="text" id="search_query" class="form-control" placeholder="Ex: clínicas odontológicas em Campinas, SP" required>
                </div>

                <div class="capture-options">
                    <div>
                        <label class="capture-field-label" for="limit_results">Meta de novos leads</label>
                        <select id="limit_results" class="form-select">
                            <option value="5">5 leads</option>
                            <option value="10">10 leads</option>
                            <option value="20" selected>20 leads</option>
                            <option value="50">50 leads</option>
                            <option value="100">100 leads</option>
                        </select>
                    </div>
                    <div>
                        <label class="capture-field-label" for="delay_sec">Intervalo</label>
                        <select id="delay_sec" class="form-select">
                            <option value="500">0.5s · rápido</option>
                            <option value="1000" selected>1.0s · recomendado</option>
                            <option value="2000">2.0s · seguro</option>
                        </select>
                    </div>
                    <div>
                        <label class="capture-field-label" for="search_location">Coordenadas (lat,lng)</label>
                        <input type="text" id="search_location" class="form-control" placeholder="-23.550520,-46.633308">
                    </div>
                    <div>
                        <label class="capture-field-label" for="search_radius">Raio (metros)</label>
                        <input type="number" id="search_radius" class="form-control" placeholder="5000" step="100">
                    </div>
                </div>

                <div class="capture-launch">
                    <button type="button" id="startExtractionBtn" class="btn btn-primary" onclick="startExtraction()">
                        <i class="fas fa-play"></i> Iniciar varredura
                    </button>
                    <span class="capture-launch-note">
                        <i class="fas fa-shield-halved"></i>
                        Deduplicação por Place ID, telefone, domínio e nome + DDD
                    </span>
                </div>
            </div>

            <div id="progressContainer" style="display: none;">
                <div class="capture-progress-head">
                    <div>
                        <div class="capture-field-label">Varredura em andamento</div>
                        <div id="radarAnimation" class="radar" style="width:48px; height:48px; margin:0.5rem 0;"></div>
                        <div id="extractionStatusText" class="status">Inicializando...</div>
                    </div>
                    <div id="extractionPercent" class="pct">0%</div>
                </div>

                <div class="aqc-meter" style="height: 10px; margin-bottom: 1rem;">
                    <div id="extractionProgressBar" class="aqc-fill" style="width: 0%; background: linear-gradient(90deg, var(--primary), var(--accent));"></div>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: flex-start; flex-wrap: wrap; margin-bottom: 1rem;">
                    <span class="badge badge-success">Salvos: <strong id="liveSaved">0</strong></span>
                    <span class="badge badge-warning">Duplicatas: <strong id="liveDuplicates">0</strong></span>
                    <span class="badge badge-danger">Falhas: <strong id="liveErrors">0</strong></span>
                </div>

                <div id="logConsole" class="console-ui" style="height: 240px; overflow-y: auto; padding: 0.9rem; margin-bottom: 1rem;"></div>

                <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
                    <button type="button" id="stopScanBtn" class="btn btn-danger btn-sm" style="flex:1;" onclick="stopExtraction()">
                        <i class="fas fa-stop"></i> Interromper varredura
                    </button>
                    <button type="button" id="closeConsoleBtn" class="btn btn-secondary" style="display:none; flex:1;" onclick="resetExtractionUI()">
                        <i class="fas fa-rotate"></i> Nova busca
                    </button>
                    <a href="{{ route('admin.leads') }}" id="viewLeadsBtn" class="btn btn-primary" style="display:none; flex:1;">
                        <i class="fas fa-arrow-right"></i> Abrir ranking da base
                    </a>
                </div>
            </div>
        </section>

        <aside class="capture-side">
            <section class="surface">
                <div class="capture-log-head">
                    <h3>Pesquisas recentes</h3>
                    <span class="badge badge-neutral">{{ $queries->count() }}</span>
                </div>

                @if($queries->isEmpty())
                    <div class="empty-panel">
                        <i class="fas fa-satellite-dish"></i>
                        Nenhuma pesquisa ainda.<br>
                        Faça a primeira varredura para começar a alimentar a base.
                    </div>
                @else
                    <div class="log-list">
                        @foreach($queries as $q)
                            <div class="log-item">
                                <div class="log-item-body">
                                    <a href="{{ route('admin.leads', ['query_filter' => $q->search_query]) }}" title="{{ $q->search_query }}">{{ $q->search_query }}</a>
                                    <span>{{ $q->count }} leads · {{ $q->phone_count }} fones · {{ $q->email_count }} e-mails</span>
                                </div>
                                <div class="log-item-actions">
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="repeatSearch('{{ addslashes($q->search_query) }}')" title="Repetir busca">
                                        <i class="fas fa-rotate-right"></i>
                                    </button>
                                    <form action="{{ route('admin.leads.destroy-query') }}" method="POST" class="secure-delete-form" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="query" value="{{ $q->search_query }}">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Remover pesquisa"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="surface raised">
                <span class="surface-kicker">Próximo movimento</span>
                <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 400; margin: 0.35rem 0 0.5rem; line-height: 1.1;">
                    A base cresceu. <em style="color: var(--accent);">Agora ranqueie.</em>
                </h3>
                <p style="font-size: 0.76rem; color: var(--text-secondary); line-height: 1.6; margin-bottom: 1rem;">
                    Cada lead capturado já entra com Score, Tier e Nível de Consciência calculados. Abra o ranking para decidir quem atacar primeiro.
                </p>
                <a href="{{ route('admin.leads') }}" class="btn btn-primary btn-sm" style="width:100%;">
                    <i class="fas fa-ranking-star"></i> Abrir Ranking & Base
                </a>
            </section>
        </aside>
    </div>

    <div class="capture-method">
        <div class="method-step">
            <span class="method-num">01</span>
            <div class="method-copy">
                <strong>Varredura cirúrgica</strong>
                <span>Consulta o Google Places por nicho e região, página a página, até bater a meta.</span>
            </div>
        </div>
        <div class="method-step">
            <span class="method-num">02</span>
            <div class="method-copy">
                <strong>Enriquecimento automático</strong>
                <span>Extrai telefone, site e e-mail, e descarta duplicatas por quatro chaves independentes.</span>
            </div>
        </div>
        <div class="method-step">
            <span class="method-num">03</span>
            <div class="method-copy">
                <strong>Score & consciência</strong>
                <span>Classifica cada empresa por potencial comercial e maturidade digital antes de salvar.</span>
            </div>
        </div>
    </div>
</div>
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
        radar.style.width = '48px';
        radar.style.height = '48px';
        radar.style.margin = '0.5rem 0';
    }

    function repeatSearch(query) {
        document.getElementById('search_query').value = query;
        document.getElementById('search_query').focus();
        window.scrollTo({ top: 0, behavior: 'smooth' });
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
        radar.style.cssText = 'width:64px; height:64px; border-radius:50%; background:var(--success); color:#0C150D; display:flex; align-items:center; justify-content:center; font-size:1.6rem; margin:0.6rem 0;';
        radar.innerHTML = '<i class="fas fa-check"></i>';
        addLog(`=== CONCLUÍDO: ${saved} novos | ${duplicates} duplicatas | ${errors} falhas ===`, 'success');
        document.getElementById('closeConsoleBtn').style.display = 'inline-flex';
        const viewBtn = document.getElementById('viewLeadsBtn');
        viewBtn.href = "{{ route('admin.leads') }}?batch_id=" + window.currentBatchId;
        viewBtn.style.display = 'inline-flex';
    }
</script>
@endsection
