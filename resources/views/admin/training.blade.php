@extends('layouts.admin')

@section('title', 'Treinamento Insano + MaxLeadPro 1.0')
@section('header_title', 'Treinamento Insano + MaxLeadPro 1.0')
@section('header_subtitle', 'Academia Comercial Gamificada · Marketing Digital Aplicado às Vendas + Domínio 100% da Plataforma.')

@section('header_actions')
    <button type="button" class="btn btn-primary btn-sm" onclick="openStepModal('{{ $nextStepSlug }}')">
        <i class="fas fa-play"></i> {{ $stats['completed_steps'] > 0 ? 'Continuar Jornada' : 'Iniciar Treinamento' }}
    </button>
    <button type="button" class="btn btn-secondary btn-sm" onclick="switchTrainingTab('guia')">
        <i class="fas fa-images"></i> Guia Visual (Prints)
    </button>
@endsection

@section('styles')
<style>
    .training-hero {
        background: linear-gradient(135deg, rgba(200,121,74, 0.22) 0%, rgba(26,20,15, 0.96) 55%, rgba(231,178,106, 0.14) 100%);
        border: 1px solid rgba(200,121,74, 0.38);
        border-radius: var(--radius-lg);
        padding: 1.5rem 1.75rem;
        margin-bottom: 1.5rem;
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 1.5rem;
        align-items: center;
    }
    @media (max-width: 1024px) { .training-hero { grid-template-columns: 1fr; } }

    .rank-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.4rem 0.9rem;
        border-radius: 999px;
        font-weight: 800;
        font-size: 0.82rem;
        border: 1px solid rgba(255,255,255,0.18);
        background: rgba(11,9,7, 0.65);
    }

    .tr-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 0.75rem;
        flex-wrap: wrap;
    }
    .tr-tab-btn {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        padding: 0.6rem 1.1rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.84rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
    }
    .tr-tab-btn:hover { color: #FFFFFF; border-color: var(--border-strong); }
    .tr-tab-btn.active {
        background: linear-gradient(145deg, var(--primary-hover), var(--primary));
        border-color: var(--primary);
        color: var(--primary-ink);
        box-shadow: 0 6px 20px -6px var(--primary-glow);
    }
    .tr-tab-pane { display: none; }
    .tr-tab-pane.active { display: block; }

    .module-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 1.35rem;
        margin-bottom: 1.25rem;
    }
    .steps-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.95rem;
        margin-top: 1rem;
    }
    @media (max-width: 1100px) { .steps-row { grid-template-columns: 1fr; } }

    .step-tile {
        background: var(--bg-input);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 1.05rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        cursor: pointer;
        transition: var(--transition);
        position: relative;
    }
    .step-tile:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
        background: rgba(200,121,74, 0.08);
    }
    .step-tile.completed {
        border-color: rgba(134,176,138, 0.45);
        background: rgba(134,176,138, 0.05);
    }

    /* Badges Grid */
    .badges-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 0.85rem;
    }
    .achievement-card {
        background: var(--bg-input);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        transition: var(--transition);
    }
    .achievement-card.locked { opacity: 0.45; filter: grayscale(0.8); }
    .achievement-card.unlocked { border-color: rgba(134,176,138, 0.45); background: rgba(134,176,138, 0.06); }

    /* Visual Guide Prints Grid */
    .guide-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 1.25rem;
    }
    @media (max-width: 640px) { .guide-grid { grid-template-columns: 1fr; } }
    .guide-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .guide-shot {
        position: relative;
        aspect-ratio: 16 / 10;
        background: #090604;
        overflow: hidden;
        border-bottom: 1px solid var(--border-color);
        cursor: zoom-in;
    }
    .guide-shot img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        transition: transform 0.3s ease;
    }
    .guide-shot:hover img { transform: scale(1.03); }

    /* Guided Interactive Step Player Modal */
    .player-modal {
        max-width: 920px;
        padding: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 92vh;
    }
    .player-header {
        padding: 1.2rem 1.5rem;
        background: var(--bg-surface);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
    }
    .player-body {
        padding: 1.5rem;
        overflow-y: auto;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }
    .player-footer {
        padding: 1rem 1.5rem;
        background: var(--bg-surface);
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .analogy-box {
        background: linear-gradient(135deg, rgba(231,178,106, 0.12), rgba(200,121,74, 0.1));
        border: 1px solid rgba(231,178,106, 0.35);
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
    }
    .script-box {
        background: #0B141A;
        border: 1px solid rgba(34, 197, 94, 0.35);
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
    }
    .quiz-option {
        width: 100%;
        text-align: left;
        background: var(--bg-input);
        border: 1.5px solid var(--border-strong);
        color: var(--text-primary);
        padding: 0.85rem 1rem;
        border-radius: 12px;
        cursor: pointer;
        font-size: 0.88rem;
        font-weight: 500;
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        transition: var(--transition);
    }
    .quiz-option:hover { border-color: var(--primary); background: rgba(200,121,74, 0.1); }
    .quiz-option.correct { border-color: var(--success); background: var(--success-soft); color: #EAF3EA; }
    .quiz-option.wrong { border-color: var(--danger); background: var(--danger-soft); color: #F6E9DB; }

    /* Floating "Nova dúvida" CTA */
    .fab-question {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 2600;
        background: linear-gradient(135deg, #E7B26A, #C8794A);
        color: #FFFFFF;
        border: none;
        border-radius: 999px;
        padding: 0.85rem 1.35rem;
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        cursor: pointer;
        box-shadow: 0 14px 35px rgba(200,121,74, 0.55);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .fab-question:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 18px 42px rgba(231,178,106, 0.5);
    }
</style>
@endsection

@section('content')
<div class="page-stack">
    <!-- Gamified Executive Hero -->
    <div class="training-hero">
        <div>
            <div style="display:flex; align-items:center; gap:0.65rem; flex-wrap:wrap; margin-bottom:0.75rem;">
                <span class="rank-pill" id="heroRankPill" style="color: {{ $stats['rank']['color'] }};">
                    <i class="fas {{ $stats['rank']['icon'] }}"></i>
                    <span id="heroRankName">{{ $stats['rank']['name'] }}</span>
                </span>
                <span class="badge badge-primary" id="heroXpBadge">{{ number_format($stats['total_xp'], 0, ',', '.') }} XP</span>
                <span class="badge badge-success" id="heroAssertBadge">Assertividade {{ $stats['assertiveness_pct'] }}%</span>
            </div>

            <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 0.45rem;">
                Domine o Marketing Aplicado às Vendas + MaxLeadPro
            </h2>
            <p style="font-size: 0.9rem; color: var(--text-secondary); max-width: 620px; margin-bottom: 1rem;">
                Avance pelas <strong>18 etapas guiadas</strong> sem pular fundamentos. Cada etapa concluída sem clicar em <em>"Voltar"</em> rende <strong>+35 XP bônus de Fluxo Perfeito</strong> e cada acerto de 1ª no desafio comercial rende <strong>+50 XP de Assertividade</strong>!
            </p>

            <div style="max-width: 520px;">
                <div style="display:flex; justify-content:space-between; font-size:0.78rem; color:var(--text-secondary); margin-bottom:4px;">
                    <span>Progresso Geral: <strong id="heroCompletedText" style="color:#FFF;">{{ $stats['completed_steps'] }}/{{ $stats['total_steps'] }}</strong> etapas</span>
                    <strong id="heroCompletionPct" style="color:var(--accent);">{{ $stats['completion_pct'] }}%</strong>
                </div>
                <div class="aqc-meter" style="height: 10px;">
                    <div id="heroCompletionBar" class="aqc-fill" style="width: {{ $stats['completion_pct'] }}%; background: linear-gradient(90deg, var(--primary), var(--accent));"></div>
                </div>
            </div>
        </div>

        <!-- Mini Gamification Metrics -->
        <div class="grid-2" style="gap: 0.75rem;">
            <div style="background: rgba(11,9,7,0.65); border: 1px solid var(--border-color); border-radius: 14px; padding: 0.95rem;">
                <div style="font-size: 0.74rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Fluxo Perfeito (0 Voltas)</div>
                <div id="kpiFlowPct" style="font-size: 1.5rem; font-weight: 800; color: var(--accent); margin-top: 2px;">{{ $stats['flow_efficiency_pct'] }}%</div>
                <div id="kpiBacktracks" style="font-size: 0.74rem; color: var(--text-secondary);">{{ $stats['total_backtracks'] }} clique(s) em Voltar</div>
            </div>
            <div style="background: rgba(11,9,7,0.65); border: 1px solid var(--border-color); border-radius: 14px; padding: 0.95rem;">
                <div style="font-size: 0.74rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Próxima Patente</div>
                <div id="kpiNextRank" style="font-size: 1.05rem; font-weight: 800; color: #FFFFFF; margin-top: 4px;">
                    {{ $stats['next_rank']['name'] ?? 'Patente Máxima!' }}
                </div>
                <div class="aqc-meter" style="margin-top: 8px;">
                    <div id="kpiRankBar" class="aqc-fill" style="width: {{ $stats['rank_progress_pct'] }}%; background: var(--warning);"></div>
                </div>
            </div>
            <div style="background: rgba(11,9,7,0.65); border: 1px solid var(--border-color); border-radius: 14px; padding: 0.95rem;">
                <div style="font-size: 0.74rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Conquistas</div>
                <div id="kpiBadges" style="font-size: 1.45rem; font-weight: 800; color: var(--warning); margin-top: 2px;">{{ $stats['badges_unlocked'] }}/{{ count($stats['badges']) }}</div>
                <div style="font-size: 0.74rem; color: var(--text-secondary);">Badges desbloqueadas</div>
            </div>
            <div style="background: rgba(11,9,7,0.65); border: 1px solid var(--border-color); border-radius: 14px; padding: 0.95rem;">
                <div style="font-size: 0.74rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Dúvidas Registradas</div>
                <div id="kpiQuestions" style="font-size: 1.45rem; font-weight: 800; color: var(--info); margin-top: 2px;">{{ $questions->count() }}</div>
                <div style="font-size: 0.74rem; color: var(--text-secondary);">{{ $questions->where('status', 'aberta')->count() }} em aberto</div>
            </div>
        </div>
    </div>

    <!-- Platform Navigation Tabs -->
    <div class="tr-tabs">
        <button type="button" class="tr-tab-btn active" id="trTabBtn-trilha" onclick="switchTrainingTab('trilha')">
            <i class="fas fa-route"></i> Trilha Guiada (6 Módulos · 18 Passos)
        </button>
        <button type="button" class="tr-tab-btn" id="trTabBtn-guia" onclick="switchTrainingTab('guia')">
            <i class="fas fa-images"></i> Guia Visual com Prints ({{ count($visualGuide) }} Telas)
        </button>
        <button type="button" class="tr-tab-btn" id="trTabBtn-ranking" onclick="switchTrainingTab('ranking')">
            <i class="fas fa-trophy"></i> Placar & Conquistas
        </button>
        <button type="button" class="tr-tab-btn" id="trTabBtn-logs" onclick="switchTrainingTab('logs')">
            <i class="fas fa-clipboard-list"></i> Logs, Dificuldades & Dúvidas
            @if($questions->where('status', 'aberta')->count() > 0)
                <span class="badge badge-warning">{{ $questions->where('status', 'aberta')->count() }}</span>
            @endif
        </button>
    </div>

    <!-- TAB 1: TRILHA GUIADA -->
    <div class="tr-tab-pane active" id="trTabPane-trilha">
        @foreach($modules as $mod)
            @php
                $modTotal = count($mod['steps']);
                $modDone = collect($mod['steps'])->filter(fn($s) => ($progressMap[$s['slug']]->status ?? '') === 'completed')->count();
                $modPct = $modTotal > 0 ? round(($modDone / $modTotal) * 100) : 0;
            @endphp
            <div class="module-card">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:0.9rem;">
                        <div style="width:46px; height:46px; border-radius:12px; background:{{ $mod['color'] }}22; border:1px solid {{ $mod['color'] }}55; color:{{ $mod['color'] }}; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0;">
                            <i class="fas {{ $mod['icon'] }}"></i>
                        </div>
                        <div>
                            <div style="font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:{{ $mod['color'] }};">Módulo {{ $mod['number'] }}</div>
                            <h3 style="font-size:1.12rem; font-weight:800;">{{ $mod['title'] }}</h3>
                            <p style="font-size:0.84rem; color:var(--text-secondary);">{{ $mod['subtitle'] }}</p>
                        </div>
                    </div>
                    <div style="min-width: 150px; text-align:right;">
                        <span class="badge {{ $modPct === 100 ? 'badge-success' : 'badge-neutral' }}">{{ $modDone }}/{{ $modTotal }} concluídas</span>
                        <div class="aqc-meter" style="margin-top:6px;">
                            <div class="aqc-fill" style="width: {{ $modPct }}%; background: {{ $mod['color'] }};"></div>
                        </div>
                    </div>
                </div>

                <div class="steps-row">
                    @foreach($mod['steps'] as $step)
                        @php
                            $p = $progressMap[$step['slug']] ?? null;
                            $isDone = ($p->status ?? '') === 'completed';
                            $isPerfect = $isDone && ($p->backtracks_count ?? 0) === 0;
                            $hasDiff = (bool) ($p->difficulty_flagged ?? false);
                        @endphp
                        <div class="step-tile {{ $isDone ? 'completed' : '' }}" id="tile-{{ $step['slug'] }}" onclick="openStepModal('{{ $step['slug'] }}')">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.4rem;">
                                <span class="badge {{ $isDone ? 'badge-success' : 'badge-neutral' }}" id="tileStatus-{{ $step['slug'] }}">
                                    <i class="fas {{ $isDone ? 'fa-circle-check' : 'fa-circle-play' }}"></i>
                                    {{ $isDone ? 'Concluída' : 'Iniciar' }}
                                </span>
                                <span style="font-size:0.74rem; color:var(--text-muted); font-weight:600;">
                                    <i class="fas fa-clock"></i> {{ $step['duration_min'] }} min · +{{ $step['xp_base'] }} XP
                                </span>
                            </div>

                            <h4 style="font-size:0.95rem; font-weight:700; color:var(--text-primary); line-height:1.3;">{{ $step['title'] }}</h4>
                            <p style="font-size:0.8rem; color:var(--text-secondary); flex:1;">{{ $step['subtitle'] }}</p>

                            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.4rem; padding-top:0.55rem; border-top:1px solid var(--border-color); flex-wrap:wrap;">
                                <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                                    @if($isPerfect)
                                        <span class="badge badge-info" style="font-size:0.66rem;"><i class="fas fa-bolt"></i> 0 Voltas</span>
                                    @endif
                                    @if($hasDiff)
                                        <span class="badge badge-warning" style="font-size:0.66rem;"><i class="fas fa-flag"></i> Dificuldade</span>
                                    @endif
                                </div>
                                <span style="font-size:0.78rem; font-weight:700; color:var(--accent);">Abrir Etapa <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- TAB 2: GUIA VISUAL COM PRINTS REAIS -->
    <div class="tr-tab-pane" id="trTabPane-guia">
        <div class="alert alert-info" style="margin-bottom: 1.25rem;">
            <i class="fas fa-camera"></i>
            <span><strong>Guia de Reforço Visual:</strong> Prints reais das 9 telas principais do MaxLeadPro com instruções práticas de "como usar" e dica comercial. Clique em qualquer print para ampliar em tela cheia.</span>
        </div>

        <div class="guide-grid">
            @foreach($visualGuide as $g)
                <div class="guide-card">
                    <div class="guide-shot" onclick="openLightbox('{{ asset($g['image']) }}', '{{ addslashes($g['title']) }}')">
                        <img src="{{ asset($g['image']) }}?v={{ file_exists(public_path($g['image'])) ? filemtime(public_path($g['image'])) : 1 }}" alt="{{ $g['title'] }}">
                        <span class="badge badge-primary" style="position:absolute; top:10px; left:10px; background:rgba(11,9,7,0.88);">{{ $g['step_tag'] }}</span>
                        <span class="badge badge-neutral" style="position:absolute; bottom:10px; right:10px; background:rgba(11,9,7,0.88);"><i class="fas fa-magnifying-glass-plus"></i> Ampliar</span>
                    </div>
                    <div style="padding: 1.15rem; display:flex; flex-direction:column; gap:0.75rem; flex:1;">
                        <div>
                            <h3 style="font-size: 1rem; font-weight: 800; margin-bottom: 0.3rem;">{{ $g['title'] }}</h3>
                            <p style="font-size: 0.82rem; color: var(--text-secondary);">{{ $g['summary'] }}</p>
                        </div>

                        <div style="background: var(--bg-input); border: 1px solid var(--border-color); border-radius: 10px; padding: 0.8rem;">
                            <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; color: var(--accent); margin-bottom: 0.45rem;">Como Usar na Prática</div>
                            <ol style="padding-left: 1.1rem; font-size: 0.8rem; color: var(--text-primary); display: grid; gap: 0.35rem;">
                                @foreach($g['how_to_use'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ol>
                        </div>

                        <div style="font-size: 0.78rem; color: #B4D6B6; background: var(--success-soft); border: 1px solid rgba(134,176,138,0.3); padding: 0.65rem 0.8rem; border-radius: 10px;">
                            <strong><i class="fas fa-lightbulb"></i> Dica Insana:</strong> {{ $g['pro_tip'] }}
                        </div>

                        <div style="margin-top:auto; display:flex; justify-content:space-between; gap:0.5rem;">
                            <a href="{{ route($g['route']) }}" target="_blank" class="btn btn-primary btn-sm" style="flex:1;">
                                <i class="fas fa-up-right-from-square"></i> Abrir Tela Real
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="openQuestionModal('{{ addslashes($g['title']) }}')">
                                <i class="fas fa-question-circle"></i> Dúvida
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- TAB 3: PLACAR & CONQUISTAS -->
    <div class="tr-tab-pane" id="trTabPane-ranking">
        <div class="card surface">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><i class="fas fa-medal" style="color: var(--warning);"></i> Conquistas & Badges</h3>
                    <p class="card-subtitle">Desbloqueie insígnias concluindo módulos, mantendo alta assertividade e avançando sem voltar.</p>
                </div>
            </div>
            <div class="badges-grid" id="badgesGrid">
                @foreach($stats['badges'] as $b)
                    <div class="achievement-card {{ $b['unlocked'] ? 'unlocked' : 'locked' }}">
                        <div style="width:44px; height:44px; border-radius:12px; background:{{ $b['color'] }}22; color:{{ $b['color'] }}; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0;">
                            <i class="fas {{ $b['icon'] }}"></i>
                        </div>
                        <div>
                            <div style="font-weight:800; font-size:0.88rem;">{{ $b['title'] }}</div>
                            <div style="font-size:0.75rem; color:var(--text-secondary);">{{ $b['desc'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card surface">
            <div class="card-head">
                <div>
                    <h3 class="card-title"><i class="fas fa-ranking-star" style="color: var(--accent);"></i> Placar Comercial da Agência</h3>
                    <p class="card-subtitle">Ranking atualizado em tempo real por XP, assertividade e eficiência de fluxo (zero voltas).</p>
                </div>
            </div>
            <div class="table-wrapper table-shell">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vendedor / Operador</th>
                            <th>Patente</th>
                            <th>XP Total</th>
                            <th>Conclusão</th>
                            <th>Assertividade</th>
                            <th>Fluxo (0 Voltas)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaderboard as $idx => $row)
                            <tr>
                                <td style="font-weight:800; color:{{ $idx === 0 ? 'var(--warning)' : 'var(--text-secondary)' }};">#{{ $idx + 1 }}</td>
                                <td style="font-weight:700;">{{ $row['name'] }} @if($row['user_id'] === auth()->id()) <span class="badge badge-primary">Você</span> @endif</td>
                                <td><span class="badge badge-neutral" style="color:{{ $row['rank']['color'] }};"><i class="fas {{ $row['rank']['icon'] }}"></i> {{ $row['rank']['name'] }}</span></td>
                                <td style="font-weight:800; color:var(--accent);">{{ number_format($row['xp'], 0, ',', '.') }} XP</td>
                                <td>{{ $row['completion_pct'] }}%</td>
                                <td style="color:var(--success); font-weight:700;">{{ $row['assertiveness_pct'] }}%</td>
                                <td>{{ $row['flow_efficiency_pct'] }}% <span style="font-size:0.74rem; color:var(--text-muted);">({{ $row['backtracks'] }} voltas)</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 4: LOGS, DIFICULDADES & CENTRAL DE DÚVIDAS -->
    <div class="tr-tab-pane" id="trTabPane-logs">
        <div class="grid-2" style="align-items:start;">
            <!-- Questions List -->
            <div class="card surface">
                <div class="card-head">
                    <div>
                        <h3 class="card-title"><i class="fas fa-circle-question" style="color: var(--accent);"></i> Central de Dúvidas</h3>
                        <p class="card-subtitle">Perguntas registradas pelo botão flutuante "Nova dúvida".</p>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" onclick="openQuestionModal('Central de Dúvidas')">
                        <i class="fas fa-plus"></i> Nova Dúvida
                    </button>
                </div>

                <div id="questionsListContainer" style="display:flex; flex-direction:column; gap:0.85rem;">
                    @forelse($questions as $q)
                        <div style="background: var(--bg-input); border: 1px solid {{ $q->status === 'aberta' ? 'rgba(224,162,62,0.4)' : 'rgba(134,176,138,0.35)' }}; border-radius: 12px; padding: 1rem;">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; flex-wrap:wrap; margin-bottom:0.45rem;">
                                <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                                    <span class="badge {{ $q->status === 'aberta' ? 'badge-warning' : 'badge-success' }}">{{ ucfirst($q->status) }}</span>
                                    <span class="badge badge-info">{{ $q->category }}</span>
                                    <span class="badge badge-neutral">Prioridade: {{ $q->priority }}</span>
                                </div>
                                <span style="font-size:0.74rem; color:var(--text-muted);">{{ $q->created_at->format('d/m H:i') }}</span>
                            </div>
                            <div style="font-size:0.78rem; color:var(--text-secondary); margin-bottom:0.35rem;">
                                <strong>{{ $q->user->name ?? 'Operador' }}</strong> · Contexto: {{ $q->screen_context ?: ($q->step_slug ?: 'Geral') }}
                            </div>
                            <p style="font-size:0.88rem; color:var(--text-primary); margin-bottom:0.65rem;">{{ $q->question }}</p>

                            @if($q->answer)
                                <div style="background: var(--success-soft); border-left: 3px solid var(--success); padding: 0.65rem 0.85rem; border-radius: 8px; font-size:0.84rem; color:#EAF3EA;">
                                    <strong>Resposta ({{ $q->answerer->name ?? 'Gestor' }}):</strong> {{ $q->answer }}
                                </div>
                            @elseif(auth()->user()->isAdmin())
                                <form action="{{ route('admin.training.questions.answer', $q) }}" method="POST" style="display:flex; gap:0.5rem; margin-top:0.5rem;">
                                    @csrf
                                    <input type="text" name="answer" class="form-control" placeholder="Escreva a resposta para o vendedor..." required style="font-size:0.82rem; padding:0.5rem 0.75rem;">
                                    <button type="submit" class="btn btn-success btn-sm">Responder</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p style="color:var(--text-secondary); font-size:0.86rem;">Nenhuma dúvida registrada ainda. Use o botão flutuante <strong>Nova dúvida</strong> a qualquer momento!</p>
                    @endforelse
                </div>
            </div>

            <!-- Logs & Difficulties -->
            <div style="display:flex; flex-direction:column; gap:1.25rem;">
                @if($difficulties->isNotEmpty())
                    <div class="card surface" style="border-color: rgba(224,162,62,0.4); margin-bottom:0;">
                        <h3 class="card-title" style="color:var(--warning); margin-bottom:0.85rem;"><i class="fas fa-flag"></i> Dificuldades Sinalizadas ({{ $difficulties->count() }})</h3>
                        <div style="display:flex; flex-direction:column; gap:0.65rem;">
                            @foreach($difficulties as $d)
                                <div style="background:var(--bg-input); border:1px solid var(--border-color); border-radius:10px; padding:0.75rem; font-size:0.84rem;">
                                    <strong>{{ $d->user->name ?? 'Aluno' }}</strong> na etapa <span style="color:var(--accent);">{{ $d->step_slug }}</span>
                                    <div style="color:var(--text-secondary); margin-top:3px;">{{ $d->difficulty_note }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="card surface" style="margin-bottom:0;">
                    <div class="card-head" style="margin-bottom:0.85rem;">
                        <div>
                            <h3 class="card-title"><i class="fas fa-terminal" style="color: var(--primary);"></i> Log de Atividades do Treinamento</h3>
                            <p class="card-subtitle">Registro detalhado de avanços, quizzes, retornos ("Voltar") e dificuldades.</p>
                        </div>
                    </div>
                    <div style="max-height: 460px; overflow-y: auto; display:flex; flex-direction:column; gap:0.5rem;">
                        @forelse($logs as $log)
                            <div style="background:var(--bg-input); border:1px solid var(--border-color); border-radius:10px; padding:0.65rem 0.85rem; font-size:0.8rem;">
                                <div style="display:flex; justify-content:space-between; gap:0.5rem; margin-bottom:3px;">
                                    <strong style="color:var(--text-primary);">{{ $log->user->name ?? 'Operador' }}</strong>
                                    <span style="color:var(--text-muted); font-size:0.72rem;">{{ $log->created_at->format('d/m H:i:s') }}</span>
                                </div>
                                <div style="color:var(--text-secondary);">{{ $log->description }}</div>
                                @if($log->xp_delta > 0)
                                    <span class="badge badge-success" style="margin-top:4px; font-size:0.68rem;">+{{ $log->xp_delta }} XP</span>
                                @endif
                            </div>
                        @empty
                            <p style="color:var(--text-secondary); font-size:0.85rem;">Nenhum evento registrado ainda. Inicie a Etapa 1 para gerar logs.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INTERACTIVE GUIDED STEP MODAL (WITH VOLTAR / PRÓXIMO + QUIZ + SCRIPT + PRINT) -->
    <div id="stepPlayerModal" class="modal-overlay" onclick="if(event.target === this) closeStepModal()">
        <div class="modal-box player-modal">
            <div class="player-header">
                <div style="min-width:0;">
                    <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap; margin-bottom:0.35rem;">
                        <span id="pmModuleBadge" class="badge badge-primary">Módulo 1</span>
                        <span id="pmStepCounter" class="badge badge-neutral">Passo 1 de 18</span>
                        <span id="pmFlowBadge" class="badge badge-info"><i class="fas fa-bolt"></i> Bônus Fluxo Perfeito (+35 XP)</span>
                    </div>
                    <h3 id="pmTitle" style="font-size:1.25rem; font-weight:800; color:#FFFFFF;">--</h3>
                    <p id="pmSubtitle" style="font-size:0.84rem; color:var(--text-secondary); margin-top:2px;">--</p>
                </div>
                <div style="display:flex; gap:0.5rem; align-items:center;">
                    <a id="pmPlatformLink" href="#" target="_blank" class="btn btn-secondary btn-sm">
                        <i class="fas fa-up-right-from-square"></i> <span id="pmPlatformLabel">Abrir Tela</span>
                    </a>
                    <button type="button" class="modal-close" onclick="closeStepModal()"><i class="fas fa-times"></i></button>
                </div>
            </div>

            <div class="player-body" id="pmBody">
                <!-- Real Screen Print -->
                <div style="flex-shrink: 0; border-radius: 14px; overflow: hidden; border: 1px solid var(--border-strong); background: #090604; cursor: zoom-in; height: 220px; position: relative;" onclick="openLightbox(document.getElementById('pmScreenshot').src, document.getElementById('pmTitle').innerText)">
                    <img id="pmScreenshot" src="" alt="Print da tela" style="width:100%; height:100%; object-fit:cover; object-position:top center; display:block;">
                    <span class="badge badge-neutral" style="position:absolute; bottom:10px; right:10px; background:rgba(11,9,7,0.88);"><i class="fas fa-magnifying-glass-plus"></i> Ampliar Print</span>
                </div>

                <!-- Market Analogy -->
                <div class="analogy-box">
                    <div style="font-size:0.74rem; font-weight:800; text-transform:uppercase; letter-spacing:0.07em; color:var(--accent); margin-bottom:0.35rem;">
                        <i class="fas fa-lightbulb"></i> Analogia de Mercado · <span id="pmAnalogyMarket"></span>
                    </div>
                    <p id="pmAnalogyText" style="font-size:0.9rem; color:#F6EFE4; margin:0;"></p>
                </div>

                <!-- Concepts & MaxLeadPro Walkthrough -->
                <div class="grid-2" style="gap: 1rem;">
                    <div style="background:var(--bg-input); border:1px solid var(--border-color); border-radius:14px; padding:1rem;">
                        <div style="font-size:0.76rem; font-weight:800; text-transform:uppercase; color:var(--primary); margin-bottom:0.65rem;">
                            <i class="fas fa-brain"></i> Fundamentos Comerciais
                        </div>
                        <ul id="pmConceptsList" style="padding-left:1.1rem; font-size:0.84rem; color:var(--text-primary); display:grid; gap:0.5rem;"></ul>
                    </div>

                    <div style="background:var(--bg-input); border:1px solid var(--border-color); border-radius:14px; padding:1rem;">
                        <div style="font-size:0.76rem; font-weight:800; text-transform:uppercase; color:var(--accent); margin-bottom:0.65rem;">
                            <i class="fas fa-list-check"></i> Passo a Passo no MaxLeadPro
                        </div>
                        <ol id="pmWalkthroughList" style="padding-left:1.15rem; font-size:0.84rem; color:var(--text-primary); display:grid; gap:0.5rem;"></ol>
                    </div>
                </div>

                <!-- Ready-to-Copy Commercial Script -->
                <div class="script-box">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; margin-bottom:0.5rem; flex-wrap:wrap;">
                        <span style="font-size:0.76rem; font-weight:800; text-transform:uppercase; color:#9BC79E;">
                            <i class="fab fa-whatsapp"></i> <span id="pmScriptTitle">Script Comercial</span>
                        </span>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="copyCurrentScript()">
                            <i class="fas fa-copy"></i> Copiar Script
                        </button>
                    </div>
                    <p id="pmScriptBody" style="font-size:0.88rem; color:#E9EDEF; margin:0; white-space:pre-wrap;"></p>
                </div>

                <!-- Validation Quiz -->
                <div style="background:var(--bg-surface); border:1px solid rgba(200,121,74,0.35); border-radius:14px; padding:1.15rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.65rem; flex-wrap:wrap; gap:0.5rem;">
                        <span style="font-size:0.76rem; font-weight:800; text-transform:uppercase; color:var(--primary);">
                            <i class="fas fa-bullseye"></i> Validação de Assertividade (+50 XP 1ª tentativa)
                        </span>
                        <span id="pmQuizStatusBadge" class="badge badge-neutral">Responda para validar</span>
                    </div>
                    <p id="pmQuizQuestion" style="font-weight:700; font-size:0.95rem; margin-bottom:0.85rem;"></p>
                    <div id="pmQuizOptions" style="display:grid; gap:0.55rem;"></div>
                    <div id="pmQuizFeedback" style="display:none; margin-top:0.85rem; padding:0.75rem 0.9rem; border-radius:10px; font-size:0.84rem;"></div>
                </div>

                <!-- Difficulty Flag Box -->
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.65rem; padding-top:0.4rem;">
                    <button type="button" class="btn btn-ghost btn-sm" style="color:var(--warning);" onclick="toggleDifficultyInput()">
                        <i class="fas fa-flag"></i> Sinalizar Dificuldade nesta Etapa
                    </button>
                    <button type="button" class="btn btn-ghost btn-sm" style="color:var(--accent);" onclick="openQuestionModal()">
                        <i class="fas fa-circle-question"></i> Registrar Nova Dúvida
                    </button>
                </div>
                <div id="pmDifficultyBox" style="display:none; background:var(--warning-soft); border:1px solid rgba(224,162,62,0.4); border-radius:12px; padding:0.85rem;">
                    <label class="form-label" style="color:#F2CE8E;">Descreva sua dificuldade (fica salva no log para o gestor te apoiar):</label>
                    <div style="display:flex; gap:0.5rem;">
                        <input type="text" id="pmDifficultyInput" class="form-control" placeholder="Ex: Tive dúvida ao configurar o filtro ou quebrar a objeção...">
                        <button type="button" class="btn btn-warning btn-sm" onclick="submitDifficulty()">Registrar</button>
                    </div>
                </div>
            </div>

            <div class="player-footer">
                <button type="button" id="pmPrevBtn" class="btn btn-secondary" onclick="goPrevStep()">
                    <i class="fas fa-arrow-left"></i> Voltar
                </button>
                <div style="font-size:0.78rem; color:var(--text-secondary);" id="pmBacktrackHint">
                    Avançar sem voltar garante <strong>+35 XP</strong> de Fluxo Perfeito!
                </div>
                <button type="button" id="pmNextBtn" class="btn btn-primary" onclick="completeAndNextStep()">
                    <span id="pmNextBtnText">Concluir & Próximo Passo</span> <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- FLOATING "NOVA DÚVIDA" BUTTON -->
    <button type="button" class="fab-question" onclick="openQuestionModal()" title="Registrar dúvida específica para o time de liderança">
        <i class="fas fa-circle-question" style="font-size: 1.1rem;"></i>
        <span>Nova dúvida</span>
    </button>

    <!-- MODAL: NOVA DÚVIDA -->
    <div id="questionModal" class="modal-overlay" style="z-index: 2700;" onclick="if(event.target === this) this.classList.remove('open')">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-circle-question" style="color: var(--accent);"></i> Registrar Nova Dúvida</h3>
                <button type="button" class="modal-close" onclick="document.getElementById('questionModal').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
            <form id="questionForm" onsubmit="submitNewQuestion(event)">
                @csrf
                <input type="hidden" name="module_slug" id="qModuleSlug">
                <input type="hidden" name="step_slug" id="qStepSlug">
                <div class="form-group">
                    <label class="form-label">Tela / Etapa de Contexto</label>
                    <input type="text" name="screen_context" id="qScreenContext" class="form-control" readonly>
                </div>
                <div class="grid-2" style="gap: 0.75rem;">
                    <div class="form-group">
                        <label class="form-label">Categoria</label>
                        <select name="category" id="qCategory" class="form-select">
                            <option value="plataforma">Uso da Plataforma</option>
                            <option value="marketing">Marketing Digital</option>
                            <option value="scripts_objecoes">Scripts & Objeções</option>
                            <option value="fechamento">Fechamento & Contratos</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prioridade</label>
                        <select name="priority" id="qPriority" class="form-select">
                            <option value="baixa">Baixa</option>
                            <option value="media" selected>Média</option>
                            <option value="alta">Alta (Bloqueio Comercial)</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Qual é a sua dúvida? *</label>
                    <textarea name="question" id="qText" class="form-control" rows="4" required minlength="5" placeholder="Descreva o cenário, a objeção do cliente ou a tela onde ficou com dúvida..."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('questionModal').classList.remove('open')">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="qSubmitBtn"><i class="fas fa-paper-plane"></i> Salvar Dúvida</button>
                </div>
            </form>
        </div>
    </div>

    <!-- IMAGE LIGHTBOX MODAL -->
    <div id="lightboxModal" class="modal-overlay" style="z-index: 2800;" onclick="this.classList.remove('open')">
        <div style="max-width: 94vw; max-height: 92vh; text-align: center;" onclick="event.stopPropagation()">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
                <strong id="lbTitle" style="color:#FFFFFF; font-size:1rem;"></strong>
                <button type="button" class="modal-close" onclick="document.getElementById('lightboxModal').classList.remove('open')"><i class="fas fa-times"></i></button>
            </div>
            <img id="lbImg" src="" alt="Print ampliado" style="max-width: 92vw; max-height: 82vh; border-radius: 12px; border: 1px solid var(--border-strong); box-shadow: var(--shadow-lg);">
        </div>
    </div>
</div>
@endsection

@section('scripts')
@php
    $stepsPayload = collect($allSteps)->map(function ($s) use ($progressMap) {
        $p = $progressMap[$s['slug']] ?? null;
        return array_merge($s, [
            'platform_url' => route($s['platform_route']),
            'screenshot_url' => asset($s['screenshot']),
            'user_status' => $p->status ?? 'not_started',
            'quiz_correct' => $p->quiz_correct ?? null,
            'backtracks_count' => $p->backtracks_count ?? 0,
            'difficulty_flagged' => (bool) ($p->difficulty_flagged ?? false),
        ]);
    })->values();
@endphp
<script>
    const TRAINING_STEPS = @json($stepsPayload);
    const EVENT_URL = "{{ route('admin.training.event') }}";
    const QUESTION_URL = "{{ route('admin.training.questions.store') }}";
    const CSRF_TOKEN = "{{ csrf_token() }}";

    let currentStepIdx = 0;
    let stepOpenedAt = Date.now();

    function switchTrainingTab(tab) {
        document.querySelectorAll('.tr-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tr-tab-pane').forEach(p => p.classList.remove('active'));
        document.getElementById('trTabBtn-' + tab)?.classList.add('active');
        document.getElementById('trTabPane-' + tab)?.classList.add('active');
    }

    function openLightbox(src, title) {
        document.getElementById('lbImg').src = src;
        document.getElementById('lbTitle').innerText = title || 'Visualização';
        document.getElementById('lightboxModal').classList.add('open');
    }

    function openStepModal(stepSlug) {
        const idx = TRAINING_STEPS.findIndex(s => s.slug === stepSlug);
        currentStepIdx = idx >= 0 ? idx : 0;
        renderCurrentStep();
        document.getElementById('stepPlayerModal').classList.add('open');
        sendStepEvent('start', TRAINING_STEPS[currentStepIdx].slug);
    }

    function closeStepModal() {
        document.getElementById('stepPlayerModal').classList.remove('open');
    }

    function renderCurrentStep() {
        const s = TRAINING_STEPS[currentStepIdx];
        stepOpenedAt = Date.now();

        document.getElementById('pmModuleBadge').innerText = `Módulo ${s.module_number} · ${s.module_title}`;
        document.getElementById('pmStepCounter').innerText = `Passo ${s.global_order} de ${TRAINING_STEPS.length}`;
        document.getElementById('pmTitle').innerText = s.title;
        document.getElementById('pmSubtitle').innerText = s.subtitle;
        document.getElementById('pmPlatformLink').href = s.platform_url;
        document.getElementById('pmPlatformLabel').innerText = s.platform_label;
        document.getElementById('pmScreenshot').src = s.screenshot_url;

        document.getElementById('pmAnalogyMarket').innerText = s.analogy.market;
        document.getElementById('pmAnalogyText').innerText = s.analogy.text;

        document.getElementById('pmConceptsList').innerHTML = s.concepts.map(c => `<li>${c}</li>`).join('');
        document.getElementById('pmWalkthroughList').innerHTML = s.walkthrough.map(w => `<li>${w}</li>`).join('');

        document.getElementById('pmScriptTitle').innerText = s.script.title;
        document.getElementById('pmScriptBody').innerText = s.script.body;

        // Flow bonus badge
        const fb = document.getElementById('pmFlowBadge');
        if (s.backtracks_count === 0) {
            fb.className = 'badge badge-info';
            fb.innerHTML = '<i class="fas fa-bolt"></i> Fluxo Perfeito (+35 XP)';
        } else {
            fb.className = 'badge badge-warning';
            fb.innerHTML = `<i class="fas fa-rotate-left"></i> ${s.backtracks_count} retorno(s)`;
        }

        // Quiz rendering
        document.getElementById('pmQuizQuestion').innerText = s.quiz.question;
        const optWrap = document.getElementById('pmQuizOptions');
        const letters = ['A', 'B', 'C', 'D'];
        optWrap.innerHTML = s.quiz.options.map((opt, i) => `
            <button type="button" class="quiz-option" id="quizOpt-${i}" onclick="answerQuiz(${i})">
                <strong style="color:var(--accent);">${letters[i]}.</strong>
                <span>${opt}</span>
            </button>
        `).join('');

        const quizStatus = document.getElementById('pmQuizStatusBadge');
        const feedback = document.getElementById('pmQuizFeedback');
        if (s.quiz_correct === true) {
            quizStatus.className = 'badge badge-success';
            quizStatus.innerText = 'Validado ✓';
            document.getElementById(`quizOpt-${s.quiz.correct}`)?.classList.add('correct');
            feedback.style.display = 'block';
            feedback.style.background = 'var(--success-soft)';
            feedback.style.color = '#B4D6B6';
            feedback.innerHTML = `<strong><i class="fas fa-circle-check"></i> Correto!</strong> ${s.quiz.explanation}`;
        } else {
            quizStatus.className = 'badge badge-neutral';
            quizStatus.innerText = 'Responda para validar';
            feedback.style.display = 'none';
        }

        document.getElementById('pmDifficultyBox').style.display = 'none';
        document.getElementById('pmDifficultyInput').value = '';

        // Prev/Next controls
        document.getElementById('pmPrevBtn').disabled = (currentStepIdx === 0);
        const isLast = (currentStepIdx === TRAINING_STEPS.length - 1);
        document.getElementById('pmNextBtnText').innerText = isLast ? 'Concluir Treinamento 100%' : 'Concluir & Próximo Passo';

        document.getElementById('pmBody').scrollTop = 0;
    }

    async function sendStepEvent(action, stepSlug, extra = {}) {
        try {
            const res = await fetch(EVENT_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                body: JSON.stringify({ action, step_slug: stepSlug, ...extra })
            });
            const data = await res.json();
            if (res.ok && data.stats) {
                refreshGamificationUI(data.stats);
            }
            return data;
        } catch (err) {
            console.error(err);
            return null;
        }
    }

    async function answerQuiz(optIndex) {
        const s = TRAINING_STEPS[currentStepIdx];
        const data = await sendStepEvent('quiz', s.slug, { selected_option: optIndex });
        if (!data) return;

        document.querySelectorAll('.quiz-option').forEach(b => b.classList.remove('correct', 'wrong'));
        const btn = document.getElementById('quizOpt-' + optIndex);
        const fb = document.getElementById('pmQuizFeedback');
        const badge = document.getElementById('pmQuizStatusBadge');

        fb.style.display = 'block';
        if (data.correct) {
            s.quiz_correct = true;
            btn.classList.add('correct');
            badge.className = 'badge badge-success';
            badge.innerText = 'Validado ✓';
            fb.style.background = 'var(--success-soft)';
            fb.style.color = '#B4D6B6';
            fb.innerHTML = `<strong><i class="fas fa-circle-check"></i> Excelente!</strong> ${data.explanation}`;
            showToast('Resposta certa! Bônus de Assertividade garantido.', 'success');
        } else {
            btn.classList.add('wrong');
            badge.className = 'badge badge-danger';
            badge.innerText = 'Tente novamente';
            fb.style.background = 'var(--danger-soft)';
            fb.style.color = '#F0B3A8';
            fb.innerHTML = `<strong><i class="fas fa-circle-xmark"></i> Ainda não é essa!</strong> Releia os fundamentos acima e tente novamente.`;
        }
    }

    async function goPrevStep() {
        if (currentStepIdx <= 0) return;
        const curr = TRAINING_STEPS[currentStepIdx];
        const data = await sendStepEvent('backtrack', curr.slug);
        if (data && typeof data.backtracks_count === 'number') {
            curr.backtracks_count = data.backtracks_count;
        }
        showToast('Retorno registrado no log (etapa anterior aberta).', 'warning');
        currentStepIdx--;
        renderCurrentStep();
        sendStepEvent('start', TRAINING_STEPS[currentStepIdx].slug);
    }

    async function completeAndNextStep() {
        const s = TRAINING_STEPS[currentStepIdx];
        const elapsed = Math.max(1, Math.round((Date.now() - stepOpenedAt) / 1000));
        const data = await sendStepEvent('complete', s.slug, { time_spent: elapsed });

        if (data && data.status === 'success') {
            s.user_status = 'completed';
            const tile = document.getElementById('tile-' + s.slug);
            const tileStatus = document.getElementById('tileStatus-' + s.slug);
            if (tile) tile.classList.add('completed');
            if (tileStatus) {
                tileStatus.className = 'badge badge-success';
                tileStatus.innerHTML = '<i class="fas fa-circle-check"></i> Concluída';
            }

            if (data.xp_delta > 0) {
                showToast(`Etapa concluída! +${data.xp_delta} XP conquistados!`, 'success');
            } else {
                showToast('Etapa revisada e confirmada!', 'info');
            }
        }

        if (currentStepIdx < TRAINING_STEPS.length - 1) {
            currentStepIdx++;
            renderCurrentStep();
            sendStepEvent('start', TRAINING_STEPS[currentStepIdx].slug);
        } else {
            closeStepModal();
            showToast('🏆 Parabéns! Você completou 100% do Treinamento Insano + MaxLeadPro 1.0!', 'success');
        }
    }

    function toggleDifficultyInput() {
        const box = document.getElementById('pmDifficultyBox');
        box.style.display = box.style.display === 'none' ? 'block' : 'none';
        if (box.style.display === 'block') document.getElementById('pmDifficultyInput').focus();
    }

    async function submitDifficulty() {
        const s = TRAINING_STEPS[currentStepIdx];
        const note = document.getElementById('pmDifficultyInput').value.trim() || 'Sinalizou dificuldade nesta etapa.';
        const data = await sendStepEvent('difficulty', s.slug, { note });
        if (data && data.status === 'success') {
            s.difficulty_flagged = true;
            document.getElementById('pmDifficultyBox').style.display = 'none';
            showToast(data.message || 'Dificuldade registrada no log!', 'warning');
        }
    }

    function copyCurrentScript() {
        const txt = document.getElementById('pmScriptBody').innerText;
        navigator.clipboard.writeText(txt).then(() => showToast('Script copiado para a área de transferência!', 'info'));
    }

    function refreshGamificationUI(stats) {
        document.getElementById('heroRankName').innerText = stats.rank.name;
        document.getElementById('heroRankPill').style.color = stats.rank.color;
        document.getElementById('heroXpBadge').innerText = `${stats.total_xp.toLocaleString('pt-BR')} XP`;
        document.getElementById('heroAssertBadge').innerText = `Assertividade ${stats.assertiveness_pct}%`;
        document.getElementById('heroCompletedText').innerText = `${stats.completed_steps}/${stats.total_steps}`;
        document.getElementById('heroCompletionPct').innerText = `${stats.completion_pct}%`;
        document.getElementById('heroCompletionBar').style.width = `${stats.completion_pct}%`;
        document.getElementById('kpiFlowPct').innerText = `${stats.flow_efficiency_pct}%`;
        document.getElementById('kpiBacktracks').innerText = `${stats.total_backtracks} clique(s) em Voltar`;
        document.getElementById('kpiNextRank').innerText = stats.next_rank ? stats.next_rank.name : 'Patente Máxima!';
        document.getElementById('kpiRankBar').style.width = `${stats.rank_progress_pct}%`;
        document.getElementById('kpiBadges').innerText = `${stats.badges_unlocked}/${stats.badges.length}`;
    }

    // Floating "Nova dúvida" modal
    function openQuestionModal(customContext = null) {
        const modalOpen = document.getElementById('stepPlayerModal').classList.contains('open');
        const curr = TRAINING_STEPS[currentStepIdx];
        if (customContext) {
            document.getElementById('qModuleSlug').value = '';
            document.getElementById('qStepSlug').value = '';
            document.getElementById('qScreenContext').value = customContext;
        } else if (modalOpen && curr) {
            document.getElementById('qModuleSlug').value = curr.module_slug;
            document.getElementById('qStepSlug').value = curr.slug;
            document.getElementById('qScreenContext').value = `Módulo ${curr.module_number} · ${curr.title}`;
        } else {
            document.getElementById('qModuleSlug').value = '';
            document.getElementById('qStepSlug').value = '';
            document.getElementById('qScreenContext').value = 'Treinamento Insano + MaxLeadPro 1.0';
        }
        document.getElementById('qText').value = '';
        document.getElementById('questionModal').classList.add('open');
        setTimeout(() => document.getElementById('qText').focus(), 60);
    }

    async function submitNewQuestion(e) {
        e.preventDefault();
        const btn = document.getElementById('qSubmitBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';

        try {
            const fd = new FormData(document.getElementById('questionForm'));
            const res = await fetch(QUESTION_URL, {
                method: 'POST',
                body: fd,
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
            });
            const data = await res.json();
            if (res.ok && data.status === 'success') {
                document.getElementById('questionModal').classList.remove('open');
                showToast(data.message, 'success');
                const kpi = document.getElementById('kpiQuestions');
                if (kpi) kpi.innerText = parseInt(kpi.innerText || '0') + 1;
            } else {
                showToast(data.message || 'Erro ao salvar dúvida.', 'error');
            }
        } catch (err) {
            showToast('Erro de conexão ao salvar dúvida.', 'error');
        }

        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Salvar Dúvida';
    }
</script>
@endsection
