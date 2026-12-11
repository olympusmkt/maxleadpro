@if($isAdmin)
<div id="aiSettingsModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 720px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-gear" style="color:var(--accent);"></i> Configurar IA</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('aiSettingsModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <form id="aiSettingsForm" onsubmit="saveAiSettings(event)">
            <div class="ai-setting-block" style="border-color: rgba(200,121,74,0.45); background: rgba(200,121,74,0.05);">
                <div class="ai-setting-title"><i class="fas fa-comment-dots"></i> DeepSeek — chat</div>
                <div class="form-group" style="margin-bottom:0.5rem;">
                    <label class="form-label">Chave da API DeepSeek</label>
                    <input type="password" id="aiDeepseekKey" name="deepseek_api_key" class="form-control" autocomplete="off" placeholder="sk-...">
                    <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.3rem;" id="aiDeepseekHint">
                        @if(!empty($settings['keys']['deepseek']['has_key']))
                            Chave salva: {{ $settings['keys']['deepseek']['preview'] }}. Deixe em branco para manter.
                        @else
                            Nenhuma chave DeepSeek salva ainda.
                        @endif
                    </div>
                    <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.3rem;">
                        O chat usa sempre <code>https://api.deepseek.com/v1</code> · modelo <code>deepseek-chat</code>.
                    </div>
                </div>
            </div>

            <div class="ai-setting-block" style="border-color: rgba(231,178,106,0.35); background: rgba(231,178,106,0.04);">
                <div class="ai-setting-title"><i class="fas fa-photo-film"></i> OpenRouter — imagens e vídeos</div>
                <div class="form-group" style="margin-bottom:0.5rem;">
                    <label class="form-label">Chave da API OpenRouter</label>
                    <input type="password" id="aiOpenrouterKey" name="openrouter_api_key" class="form-control" autocomplete="off" placeholder="sk-or-v1-...">
                    <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.3rem;" id="aiOpenrouterHint">
                        @if(!empty($settings['media']['has_key']))
                            Chave salva: {{ $settings['media']['key_preview'] }}. Deixe em branco para manter.
                        @else
                            Nenhuma chave OpenRouter salva ainda.
                        @endif
                    </div>
                    <div style="font-size:0.68rem; color:var(--text-muted); margin-top:0.25rem;">
                        Perfil padrão: <strong>{{ $mediaStatus['default_profile'] ?? 'economy' }}</strong>
                        · teto R$ {{ number_format($mediaStatus['budget_brl'] ?? 0.30, 2, ',', '.') }}
                        · ffmpeg: <span style="color:{{ !empty($mediaStatus['ffmpeg']) ? '#B4D6B6' : '#F0B3A8' }}">{{ !empty($mediaStatus['ffmpeg']) ? 'ok' : 'ausente' }}</span>
                    </div>
                </div>
            </div>

            <div class="modal-actions" style="justify-content:space-between; margin-top:0.8rem;">
                <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="testAiConnection()"><i class="fas fa-plug"></i> Testar chat</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="testMediaConnection()"><i class="fas fa-plug"></i> Testar mídia</button>
                </div>
                <div style="display:flex; gap:0.4rem;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('aiSettingsModal').classList.remove('open')">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
                </div>
            </div>
            <div id="aiTestResult" style="font-size:0.76rem; margin-top:0.6rem;"></div>
            <div id="aiMediaTestResult" style="font-size:0.76rem; margin-top:0.3rem;"></div>
        </form>
    </div>
</div>
@endif

<div id="aiGapModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 720px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-clipboard-question" style="color:var(--accent);"></i> Completar dados do lead</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('aiGapModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <form id="aiGapForm" onsubmit="submitGaps(event)">
            <p style="font-size:0.76rem; color:var(--text-secondary); margin-bottom:0.75rem;">
                Preencha o que o sniffer não conseguiu extrair. Os campos vazios são ignorados; você pode completar aos poucos.
            </p>
            <div class="ai-gap-form" id="gapFormFields"></div>
            <div class="modal-actions" style="justify-content:flex-end; margin-top:1rem;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('aiGapModal').classList.remove('open')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar dados</button>
            </div>
        </form>
    </div>
</div>

<div id="modelModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 980px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-layer-group" style="color:var(--accent);"></i> Escolher modelo do site</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('modelModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <div style="display:flex; gap:0.5rem; align-items:center; margin-bottom:0.65rem; flex-wrap:wrap;">
            <input type="text" id="modelModalFilter" class="form-control" placeholder="Filtrar por nome, skill ou categoria..." style="flex:1; min-width:200px;" oninput="renderModelModal()" autocomplete="off">
        </div>
        <div class="ai-model-grid" id="modelModalGrid">
            @foreach($templates as $key => $tpl)
                <button type="button" class="ai-model-option" data-model-key="{{ $key }}" data-skill="{{ $tpl['skill'] ?? '' }}" data-custom="{{ !empty($tpl['custom']) ? '1' : '0' }}" data-name="{{ $tpl['name'] ?? $key }}" data-category="{{ $tpl['category'] ?? 'Modelo' }}" onclick="chooseBaseModel('{{ $key }}'); document.getElementById('modelModal').classList.remove('open');">
                    <div class="ai-model-option-icon"><i class="fas {{ $tpl['icon'] ?? 'fa-layer-group' }}"></i></div>
                    <div class="ai-model-option-body">
                        <div style="display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap;">
                            <strong>{{ $tpl['name'] }}</strong>
                            @if(!empty($tpl['skill']))
                                <span class="badge badge-neutral" style="font-size:0.54rem;">{{ $tpl['skill'] }}</span>
                            @endif
                            @if(!empty($tpl['custom']))
                                <span class="badge badge-success" style="font-size:0.54rem;">Personalizado</span>
                            @endif
                        </div>
                        <div class="ai-model-option-cat">{{ $tpl['category'] ?? 'Modelo' }}@if(!empty($tpl['badge'])) · {{ $tpl['badge'] }}@endif</div>
                        <p>{{ $tpl['description'] ?? '' }}</p>
                    </div>
                    <span class="ai-model-option-check"><i class="fas fa-check"></i></span>
                </button>
            @endforeach
        </div>
    </div>
</div>

<div id="aiPreviewModal" class="modal-overlay" onclick="if(event.target === this) closeAiPreviewModal()">
    <div class="modal-box ai-preview-modal-box">
        <div class="ai-pm-bar">
            <div class="ai-pm-title">
                <div class="ai-pm-nav" id="aiPmNav">
                    <button type="button" onclick="stepPreviewModalStyle(-1)" title="Estilo anterior (←)"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" onclick="stepPreviewModalStyle(1)" title="Próximo estilo (→)"><i class="fas fa-chevron-right"></i></button>
                </div>
                <span class="badge badge-primary" id="aiPmBadge" style="font-size:0.62rem;">Preview</span>
                <strong id="aiPmTitle" style="font-size:0.86rem; color:#FFF;">Visualização</strong>
            </div>
            <div class="ai-pm-vp" id="aiPmVpSeg">
                <button type="button" class="active" data-vp="desktop" onclick="setAiPreviewViewport('desktop')"><i class="fas fa-desktop"></i> Desktop</button>
                <button type="button" data-vp="tablet" onclick="setAiPreviewViewport('tablet')"><i class="fas fa-tablet-screen-button"></i> Tablet</button>
                <button type="button" data-vp="mobile" onclick="setAiPreviewViewport('mobile')"><i class="fas fa-mobile-screen"></i> Mobile</button>
            </div>
            <div style="display:flex; align-items:center; gap:6px;">
                @if($isAdmin)
                    <button type="button" class="btn btn-primary btn-sm" id="aiPmApplyBtn" onclick="applyModelFromPreviewModal()">
                        <i class="fas fa-check"></i> Aplicar na página
                    </button>
                @endif
                <a href="#" id="aiPmExternal" target="_blank" class="btn btn-secondary btn-sm">
                    <i class="fas fa-up-right-from-square"></i> Nova aba
                </a>
                <button type="button" class="modal-close" onclick="closeAiPreviewModal()" title="Fechar (ESC)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="ai-pm-stage vp-desktop" id="aiPmStage">
            <div class="ai-pm-frame-wrap" id="aiPmFrameWrap">
                <iframe id="aiPmIframe" class="ai-pm-iframe" title="Preview interativo"></iframe>
            </div>
        </div>
    </div>
</div>

<div id="videoModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 900px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-video" style="color:var(--accent);"></i> Modelo de vídeo da abertura</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('videoModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <p style="font-size:0.75rem; color:var(--text-secondary); margin:0 0 0.7rem; line-height:1.5;">
            O modelo escolhido vale para o próximo kit gerado e pode ser trocado antes de gerar mídia.
            Imagens seguem no FLUX Klein; o custo abaixo é de <strong>1 vídeo curto</strong> (4s, sem áudio) e varia com o câmbio.
        </p>
        <div class="ai-model-grid">
            @foreach($videoOptions as $option)
                <button type="button" class="ai-model-option" data-video-key="{{ $option['key'] }}" onclick="chooseVideoModel('{{ $option['key'] }}')">
                    <div class="ai-model-option-icon"><i class="fas {{ $option['mode'] === 'local' ? 'fa-microchip' : 'fa-film' }}"></i></div>
                    <div class="ai-model-option-body">
                        <div style="display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap;">
                            <strong>{{ $option['label'] }}</strong>
                            <span class="badge badge-primary" style="font-size:0.56rem;">{{ $option['short'] }}</span>
                            @if($option['mode'] === 'ai')
                                <span class="badge badge-secondary" style="font-size:0.56rem;">{{ $option['resolution'] }} · {{ $option['duration'] }}s · sem áudio</span>
                            @endif
                        </div>
                        <div class="ai-model-option-cat">
                            R$ {{ number_format((float) $option['estimated_cost_brl'], 2, ',', '.') }} por vídeo
                            @if($option['estimated_cost_usd'] > 0)
                                · ≈ US$ {{ number_format((float) $option['estimated_cost_usd'], 2, ',', '.') }}
                            @else
                                · sem API
                            @endif
                        </div>
                        <p>{{ $option['description'] }} {{ $option['note'] }}</p>
                    </div>
                    <span class="ai-model-option-check"><i class="fas fa-check"></i></span>
                </button>
            @endforeach
        </div>
    </div>
</div>

@if($isAdmin)
<div id="aiManualModal" class="modal-overlay" onclick="if(event.target === this) this.classList.remove('open')">
    <div class="modal-box" style="max-width: 820px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-screwdriver-wrench" style="color:var(--accent);"></i> Ajuste manual da proposta</h3>
            <button type="button" class="modal-close" onclick="document.getElementById('aiManualModal').classList.remove('open')"><i class="fas fa-times"></i></button>
        </div>
        <p style="font-size:0.76rem; color:var(--text-secondary); margin-bottom:0.7rem;">
            Use quando a IA não conseguir casar o trecho. Corrija o <code>search</code> ou troque para <code>write</code> com o conteúdo completo. O sistema valida antes de salvar.
        </p>
        <form id="aiManualForm" onsubmit="submitManualCorrection(event)">
            <div id="aiManualFields" style="display:flex; flex-direction:column; gap:0.85rem;"></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('aiManualModal').classList.remove('open')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Validar ajuste</button>
            </div>
        </form>
    </div>
</div>
@endif

@include('partials.save-template-modal')
