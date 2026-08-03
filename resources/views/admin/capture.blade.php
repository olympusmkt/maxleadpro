@extends('layouts.admin')

@section('title', 'Captação de Leads')
@section('header_title', 'Captação de Leads')

@section('content')
    <!-- Live Scrape & Query Management -->
    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- Left: AJAX Search & Trigger Extraction -->
        <div class="card glass" id="extractionCard">
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text-primary);">Extrair Leads em Tempo Real</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1.5rem;">
                Configure a busca. A API do Google Places e o crawler de e-mails rodarão sequencialmente no backend.
            </p>
            
            <div id="setupContainer">
                <div class="form-group">
                    <label class="form-label" for="search_query">Termo da Pesquisa (Search Query)</label>
                    <input type="text" id="search_query" class="form-control" placeholder="Ex: dentistas em Pinheiros, São Paulo" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="form-label" for="limit_results">Limite de Resultados</label>
                        <select id="limit_results" class="form-control">
                            <option value="5">5 resultados</option>
                            <option value="10">10 resultados</option>
                            <option value="20" selected>20 resultados</option>
                            <option value="50">50 resultados</option>
                            <option value="100">100 resultados</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="delay_sec">Delay entre Chamadas</label>
                        <select id="delay_sec" class="form-control">
                            <option value="500">0.5 segundo</option>
                            <option value="1000" selected>1.0 segundo (Recomendado)</option>
                            <option value="2000">2.0 segundos</option>
                            <option value="3000">3.0 segundos</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="form-label" for="search_location">Localização (Opcional - Lat,Lng)</label>
                        <input type="text" id="search_location" class="form-control" placeholder="-23.550520,-46.633308">
                    </div>
                    <div>
                        <label class="form-label" for="search_radius">Raio em Metros (Opcional)</label>
                        <input type="number" id="search_radius" class="form-control" placeholder="5000" step="100">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--text-secondary); background: rgba(255,255,255,0.02); padding: 0.75rem; border: 1px dashed var(--border-color); border-radius: 6px;">
                    O robô navegará automaticamente entre as páginas do Google até atingir o limite de leads <strong>novos e válidos</strong> que você solicitou, ou até o Google não ter mais resultados.
                </div>

                <button type="button" id="startExtractionBtn" class="btn btn-primary" style="width: 100%;" onclick="startExtraction()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75l-2.489-2.489m0 0a3.375 3.375 0 10-4.773-4.773 3.375 3.375 0 004.773 4.773z" />
                    </svg>
                    Iniciar Varredura em Tempo Real
                </button>
            </div>

            <div id="progressContainer" style="display: none; margin-top: 0.5rem; text-align: center;">
                <div id="radarAnimation" class="radar" style="margin-bottom: 1.5rem; transition: all 0.3s; margin-left: auto; margin-right: auto;"></div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <span id="extractionStatusText" style="font-size: 0.9rem; font-weight: 600; color: var(--accent);">Inicializando...</span>
                    <span id="extractionPercent" style="font-size: 0.95rem; font-weight: 700; color: var(--text-primary);">0%</span>
                </div>
                
                <!-- Progress Bar -->
                <div style="width: 100%; height: 10px; background: rgba(255,255,255,0.05); border-radius: 5px; overflow: hidden; margin-bottom: 1rem; border: 1px solid var(--border-color);">
                    <div id="extractionProgressBar" style="width: 0%; height: 100%; background: linear-gradient(90deg, var(--primary), var(--accent)); transition: width 0.3s ease;"></div>
                </div>

                <!-- Live stats during run -->
                <div style="display: flex; gap: 1rem; margin-bottom: 1rem; font-size: 0.85rem; color: var(--text-secondary); justify-content: center;">
                    <div style="background: rgba(16,185,129,0.1); padding: 0.25rem 0.75rem; border-radius: 8px;">Sucesso: <span id="liveSaved" style="color: var(--success); font-weight: 600;">0</span></div>
                    <div style="background: rgba(255,255,255,0.05); padding: 0.25rem 0.75rem; border-radius: 8px;">Duplicatas: <span id="liveDuplicates" style="color: var(--text-secondary); font-weight: 600;">0</span></div>
                    <div style="background: rgba(239,68,68,0.1); padding: 0.25rem 0.75rem; border-radius: 8px;">Falhas: <span id="liveErrors" style="color: var(--danger); font-weight: 600;">0</span></div>
                </div>

                <!-- Logs console screen -->
                <div style="text-align: left; margin-bottom: 0.5rem;"><span class="badge badge-info">Terminal Ativo</span></div>
                <div id="logConsole" class="console-ui" style="text-align: left; height: 180px; overflow-y: auto; padding: 1rem; border-radius: 8px; font-size: 0.82rem; line-height: 1.5; white-space: pre-wrap;"></div>

                <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem;">
                    <button type="button" id="closeConsoleBtn" class="btn btn-secondary" style="display: none; flex: 1; padding: 0.6rem;" onclick="resetExtractionUI()">
                        Nova Varredura
                    </button>
                    <a href="{{ route('admin.leads') }}" id="viewLeadsBtn" class="btn btn-primary" style="display: none; flex: 1; padding: 0.6rem; text-decoration: none;">
                        Visualizar Leads
                    </a>
                </div>
            </div>
        </div>

        <!-- Right: Search query list -->
        <div class="card glass">
            <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 1.25rem;">Histórico de Buscas</h3>
            
            @if($queries->isEmpty())
                <p style="color: var(--text-secondary); font-size: 0.9rem;">Nenhuma pesquisa realizada ainda.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($queries as $q)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 8px; background: rgba(255,255,255,0.01);">
                            <div>
                                <a href="{{ route('admin.leads', ['query_filter' => $q->search_query]) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 600; font-size: 0.95rem;">
                                    {{ $q->search_query }}
                                </a>
                                <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                    {{ $q->count }} leads ({{ $q->email_count }} e-mails, {{ $q->phone_count }} fones)
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 0.5rem;">
                                <button type="button" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="repeatSearch('{{ addslashes($q->search_query) }}')">
                                    Mais
                                </button>
                                
                                <form action="{{ route('admin.leads.destroy-query') }}" method="POST" class="secure-delete-form">
                                    @csrf
                                    <input type="hidden" name="query" value="{{ $q->search_query }}">
                                    <button type="submit" class="btn-delete-secure" style="background: none; border: none; color: var(--danger); cursor: pointer; padding: 0.25rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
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
        const span = document.createElement('span');
        span.style.display = 'block';
        span.style.marginBottom = '4px';
        
        if (type === 'success') span.style.color = '#34D399';
        else if (type === 'error') span.style.color = '#EF4444';
        else if (type === 'warning') span.style.color = '#F59E0B';
        else span.style.color = '#94A3B8';
        
        span.textContent = `[${new Date().toLocaleTimeString()}] ${text}`;
        logConsole.appendChild(span);
        logConsole.scrollTop = logConsole.scrollHeight;
    }

    function resetExtractionUI() {
        document.getElementById('setupContainer').style.display = 'block';
        document.getElementById('progressContainer').style.display = 'none';
        document.getElementById('closeConsoleBtn').style.display = 'none';
        document.getElementById('viewLeadsBtn').style.display = 'none';
        
        document.getElementById('liveSaved').innerText = '0';
        document.getElementById('liveDuplicates').innerText = '0';
        document.getElementById('liveErrors').innerText = '0';
        document.getElementById('extractionProgressBar').style.width = '0%';
        document.getElementById('extractionPercent').innerText = '0%';
        logConsole.innerHTML = '';
        
        const radar = document.getElementById('radarAnimation');
        if (radar) {
            radar.className = 'radar';
            radar.style.background = 'transparent';
            radar.style.border = '';
            radar.style.color = '';
            radar.style.display = 'block';
            radar.style.alignItems = '';
            radar.style.justifyContent = '';
            radar.style.fontSize = '';
            radar.innerHTML = '';
        }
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
            alert('Por favor, insira um termo de pesquisa de no mínimo 3 caracteres.');
            return;
        }

        extractionActive = true;
        
        // Generate unique batch ID for this extraction session
        window.currentBatchId = 'batch_' + Date.now() + '_' + Math.random().toString(36).substring(2, 9);
        
        if (lastQuery !== query) {
            nextPageToken = null;
            lastQuery = query;
        }

        document.getElementById('setupContainer').style.display = 'none';
        document.getElementById('progressContainer').style.display = 'block';
        
        try {
            await fetch("{{ route('admin.leads.start-session') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ 
                    batch_id: window.currentBatchId,
                    query: query 
                })
            });
            addLog('Sessão de busca registrada no banco de dados.');
        } catch (e) {
            console.error('Erro ao registrar sessão:', e);
        }
        
        let savedCount = 0;
        let duplicateCount = 0;
        let errorCount = 0;
        let pageNumber = 1;

        try {
            while (extractionActive && savedCount < limit) {
                document.getElementById('extractionStatusText').innerText = `Buscando página ${pageNumber}...`;
                addLog(`Iniciando busca por: "${query}" (Página ${pageNumber})...`);
                
                if (nextPageToken) {
                    addLog(`Usando token de paginação para carregar mais resultados...`);
                }

                // 1. Puxar próxima página de lugares
                const searchResponse = await fetch("{{ route('admin.leads.ajax-search') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ 
                        query: query,
                        pagetoken: nextPageToken,
                        location: locationCoords ? locationCoords : null,
                        radius: searchRadius ? searchRadius : null
                    })
                });

                const searchData = await searchResponse.json();

                if (!searchResponse.ok || searchData.status === 'error') {
                    const errMsg = searchData.message || 'Erro ao conectar à API do Google Places.';
                    addLog(`FALHA NA API: ${errMsg}`, 'error');
                    throw new Error(errMsg);
                }

                const rawPlaces = searchData.places || [];
                nextPageToken = searchData.next_page_token || null;
                
                addLog(`Google Maps retornou ${rawPlaces.length} estabelecimentos nesta página.`, 'success');

                if (rawPlaces.length === 0) {
                    addLog('Nenhum resultado retornado nesta página. Fim das buscas.', 'warning');
                    break;
                }

                // 2. Processar lugares da página atual
                for (let i = 0; i < rawPlaces.length; i++) {
                    if (!extractionActive || savedCount >= limit) break;

                    const place = rawPlaces[i];
                    document.getElementById('extractionStatusText').innerText = `Verificando: ${place.name.substring(0, 20)}...`;
                    
                    try {
                        const processResponse = await fetch("{{ route('admin.leads.ajax-process') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                place_id: place.place_id,
                                name: place.name,
                                address: place.address,
                                search_query: query,
                                batch_id: window.currentBatchId
                            })
                        });

                        const processData = await processResponse.json();

                        if (!processResponse.ok) {
                            throw new Error(processData.message || 'Falha ao processar detalhes.');
                        }

                        if (processData.status === 'duplicate') {
                            duplicateCount++;
                            document.getElementById('liveDuplicates').innerText = duplicateCount;
                        } else if (processData.status === 'success') {
                            savedCount++;
                            document.getElementById('liveSaved').innerText = savedCount;
                            addLog(`-> Salvo: ${place.name} | E-mail: ${processData.lead.email || 'N/A'}`, 'success');
                            
                            // Atualiza % com base nos salvos reais
                            const percent = Math.min(100, Math.round((savedCount / limit) * 100));
                            document.getElementById('extractionProgressBar').style.width = `${percent}%`;
                            document.getElementById('extractionPercent').innerText = `${percent}%`;
                        } else {
                            errorCount++;
                            document.getElementById('liveErrors').innerText = errorCount;
                        }

                    } catch (err) {
                        errorCount++;
                        document.getElementById('liveErrors').innerText = errorCount;
                        addLog(`-> Erro ao processar local: ${err.message}`, 'error');
                    }

                    if (savedCount < limit && extractionActive) {
                        await new Promise(resolve => setTimeout(resolve, delay));
                    }
                }

                // Verifica se precisa continuar para a próxima página
                if (savedCount >= limit) {
                    addLog(`Meta de ${limit} novos leads atingida!`, 'success');
                    break;
                }

                if (!nextPageToken) {
                    addLog(`Não há mais páginas no Google. Encerrando com ${savedCount} leads.`, 'warning');
                    break;
                }

                // Delay OBRIGATÓRIO de 2 segundos exigido pelo Google para o nextPageToken virar válido
                document.getElementById('extractionStatusText').innerText = 'Aguardando Google liberar próxima página...';
                addLog('O Google exige 2 segundos antes de liberar a próxima página. Aguardando...', 'info');
                await new Promise(resolve => setTimeout(resolve, 2000));
                pageNumber++;
            }

            finishExtraction(savedCount, duplicateCount, errorCount);

        } catch (error) {
            addLog(`Varredura interrompida: ${error.message}`, 'error');
            document.getElementById('extractionStatusText').innerText = 'Falha na Varredura';
            document.getElementById('closeConsoleBtn').style.display = 'block';
        }
    }

    function finishExtraction(saved, duplicates, errors) {
        extractionActive = false;
        document.getElementById('extractionStatusText').innerText = 'Varredura Concluída!';
        document.getElementById('extractionStatusText').style.color = 'var(--success)';
        
        const radar = document.getElementById('radarAnimation');
        if (radar) {
            radar.className = '';
            radar.style.background = 'var(--success)';
            radar.style.border = 'none';
            radar.style.color = 'white';
            radar.style.display = 'flex';
            radar.style.alignItems = 'center';
            radar.style.justifyContent = 'center';
            radar.style.fontSize = '2.5rem';
            radar.innerHTML = '<i class="fas fa-check"></i>';
        }

        addLog(`=== PROCESSO FINALIZADO ===`, 'success');
        addLog(`Leads Salvos: ${saved} | Duplicatas: ${duplicates} | Falhas: ${errors}`);
        
        document.getElementById('closeConsoleBtn').style.display = 'block';
        
        const viewBtn = document.getElementById('viewLeadsBtn');
        viewBtn.href = "{{ route('admin.leads') }}?batch_id=" + window.currentBatchId;
        viewBtn.style.display = 'block';
    }
</script>
@endsection
