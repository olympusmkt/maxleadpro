<style>
    /* =====================================================================
       MaxLead AI Studio 3.0 — Studio Layout (Compact Header + 40/60 Split)
       ===================================================================== */
    /* Compacta o topbar do layout admin apenas nesta página para maximizar a área útil */
    .main-content {
        padding: 0.65rem 1.15rem 1rem !important;
    }
    .topbar {
        padding: 0 0 0.55rem !important;
        margin-bottom: 0.65rem !important;
    }
    .topbar-kicker, .page-subtitle { display: none !important; }
    .page-title { font-size: 1.15rem !important; }

    .ais-shell {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    /* Barra única superior: Hub + Passos + Modo */
    .ais-command-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        flex-wrap: wrap;
        padding: 0.42rem 0.6rem;
        background: rgba(18, 15, 13, 0.92);
        border: 1px solid var(--border-color);
        border-radius: 12px;
    }
    .ais-hub-tabs {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        flex-wrap: wrap;
    }
    .ais-hub-tab {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.72rem;
        border-radius: 8px;
        border: 1px solid transparent;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ais-hub-tab:hover { color: #FFF; background: rgba(255, 255, 255, 0.05); }
    .ais-hub-tab.active {
        background: rgba(200, 121, 74, 0.18);
        border-color: rgba(200, 121, 74, 0.48);
        color: #FFF;
    }

    .ais-mode-seg {
        display: inline-flex;
        background: rgba(0, 0, 0, 0.35);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 2px;
        gap: 2px;
    }
    .ais-mode-btn {
        border: none;
        background: transparent;
        color: var(--text-secondary);
        border-radius: 6px;
        padding: 0.32rem 0.65rem;
        font-size: 0.72rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .ais-mode-btn.active {
        background: rgba(200, 121, 74, 0.26);
        color: #FFF;
        box-shadow: inset 0 0 0 1px rgba(200, 121, 74, 0.45);
    }
    .ais-mode-btn:disabled { opacity: 0.4; cursor: not-allowed; }

    .ai-hub-pane { display: none; }
    .ai-hub-pane.active { display: block; }

    /* =====================================================================
       Stepper Horizontal Slim (4 Etapas com Resumo Vivo)
       ===================================================================== */
    .ais-stepper-bar {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.5rem;
    }
    .ais-step-pill {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.55rem 0.75rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 11px;
        color: var(--text-primary);
        cursor: pointer;
        text-align: left;
        transition: all 0.16s ease;
    }
    .ais-step-pill:hover {
        border-color: rgba(200, 121, 74, 0.45);
        background: rgba(255, 255, 255, 0.03);
    }
    .ais-step-pill.is-active {
        border-color: #D48A5A;
        background: linear-gradient(135deg, rgba(200, 121, 74, 0.18), rgba(200, 121, 74, 0.04));
        box-shadow: 0 6px 20px -10px rgba(200, 121, 74, 0.55);
    }
    .ais-step-pill.is-done { border-color: rgba(155, 199, 158, 0.38); }
    .ais-step-num {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 800;
        background: rgba(255, 255, 255, 0.06);
        color: var(--text-secondary);
    }
    .ais-step-pill.is-active .ais-step-num {
        background: linear-gradient(135deg, #C8794A, #E7B26A);
        color: #120B06;
    }
    .ais-step-pill.is-done .ais-step-num {
        background: rgba(155, 199, 158, 0.2);
        color: #9BC79E;
    }
    .ais-step-copy { min-width: 0; flex: 1; }
    .ais-step-label {
        display: block;
        font-size: 0.6rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
    }
    .ais-step-pill.is-active .ais-step-label { color: #E7B26A; }
    .ais-step-val {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: #FFF;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 1px;
    }

    /* =====================================================================
       Split Principal 40% Construtor / 60% Palco Browser-Style
       ===================================================================== */
    .ais-grid {
        display: grid;
        grid-template-columns: minmax(390px, 41%) minmax(0, 59%);
        gap: 0.85rem;
        align-items: stretch;
        min-height: calc(100vh - 185px);
    }
    .ais-grid.mode-app {
        grid-template-columns: 310px minmax(0, 1fr);
    }

    .ais-builder {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        max-height: calc(100vh - 180px);
    }
    .ais-step-pane {
        display: none;
        flex-direction: column;
        height: 100%;
        min-height: 0;
    }
    .ais-step-pane.active { display: flex; }

    .ais-pane-head {
        padding: 0.85rem 1rem 0.72rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        background: rgba(255, 255, 255, 0.015);
        flex-shrink: 0;
    }
    .ais-pane-head h2 {
        margin: 0;
        font-size: 0.96rem;
        font-weight: 800;
        color: #FFF;
        line-height: 1.2;
    }
    .ais-pane-head p {
        margin: 0.2rem 0 0;
        font-size: 0.73rem;
        color: var(--text-secondary);
    }
    .ais-pane-body {
        padding: 0.8rem 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
        overflow-y: auto;
        flex: 1;
        min-height: 0;
    }
    .ais-pane-foot {
        padding: 0.68rem 1rem;
        border-top: 1px solid var(--border-color);
        background: rgba(0, 0, 0, 0.22);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    /* Search & Filter */
    .ais-toolbar {
        display: flex;
        gap: 0.45rem;
        align-items: center;
        flex-wrap: wrap;
    }
    .ais-search {
        position: relative;
        flex: 1;
        min-width: 165px;
    }
    .ais-search i {
        position: absolute;
        left: 0.7rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.72rem;
        color: var(--text-muted);
        pointer-events: none;
    }
    .ais-search input {
        width: 100%;
        padding: 0.46rem 0.7rem 0.46rem 2rem;
        background: rgba(0, 0, 0, 0.28);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: #FFF;
        font-size: 0.78rem;
        outline: none;
    }
    .ais-search input:focus { border-color: rgba(200, 121, 74, 0.65); }

    .ais-tabs-mini {
        display: inline-flex;
        gap: 0.25rem;
        flex-wrap: wrap;
    }
    .ais-tab-mini {
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-secondary);
        border-radius: 999px;
        padding: 0.26rem 0.62rem;
        font-size: 0.69rem;
        font-weight: 700;
        cursor: pointer;
    }
    .ais-tab-mini.active {
        background: rgba(200, 121, 74, 0.22);
        border-color: rgba(200, 121, 74, 0.6);
        color: #FFF;
    }

    /* Step 1: Client Cards */
    .ais-client-list {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .ais-client-card {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.65rem 0.78rem;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-primary);
        cursor: pointer;
        text-align: left;
        width: 100%;
        transition: all 0.14s ease;
    }
    .ais-client-card:hover {
        border-color: rgba(200, 121, 74, 0.48);
        background: rgba(200, 121, 74, 0.06);
    }
    .ais-client-card.is-selected {
        border-color: #D48A5A;
        background: linear-gradient(135deg, rgba(200, 121, 74, 0.18), rgba(200, 121, 74, 0.04));
        box-shadow: inset 3px 0 0 #E7B26A;
    }
    .ais-avatar {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.8rem;
        color: #FFF;
    }
    .ais-c-info { min-width: 0; flex: 1; }
    .ais-c-name {
        font-size: 0.82rem;
        font-weight: 700;
        color: #FFF;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
    }
    .ais-c-meta {
        font-size: 0.69rem;
        color: var(--text-secondary);
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ais-pct {
        font-size: 0.63rem;
        font-weight: 700;
        padding: 0.14rem 0.45rem;
        border-radius: 999px;
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        flex-shrink: 0;
    }
    .ais-pct.good { color: #9BC79E; border-color: rgba(155, 199, 158, 0.35); background: rgba(155, 199, 158, 0.1); }
    .ais-pct.warn { color: #F2CE8E; border-color: rgba(242, 206, 142, 0.35); background: rgba(242, 206, 142, 0.1); }

    /* Step 2 & 3: Visual Model / Style Cards with Palette Strip */
    .ais-card-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.55rem;
    }
    .ais-visual-card {
        display: flex;
        flex-direction: column;
        border-radius: 11px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-primary);
        overflow: hidden;
        cursor: pointer;
        text-align: left;
        transition: all 0.15s ease;
    }
    .ais-shell select option {
        background: #14110F;
        color: #F5EFE7;
    }
    .ais-visual-card:hover {
        border-color: rgba(231, 178, 106, 0.55);
        transform: translateY(-1px);
    }
    .ais-visual-card.is-selected {
        border-color: #E7B26A;
        background: linear-gradient(155deg, rgba(231, 178, 106, 0.16), rgba(200, 121, 74, 0.03));
        box-shadow: 0 0 0 1px rgba(231, 178, 106, 0.35);
    }
    .ais-vc-banner {
        height: 44px;
        padding: 0.45rem 0.65rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .ais-vc-mini-wire {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .ais-vc-dot {
        width: 11px;
        height: 11px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.35);
    }
    .ais-vc-body {
        padding: 0.65rem 0.72rem;
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
        flex: 1;
    }
    .ais-vc-title {
        font-size: 0.8rem;
        font-weight: 800;
        color: #FFF;
        line-height: 1.22;
    }
    .ais-vc-desc {
        font-size: 0.69rem;
        color: var(--text-secondary);
        line-height: 1.38;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .ais-vc-foot {
        margin-top: auto;
        padding-top: 0.35rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.64rem;
        color: var(--text-muted);
    }

    /* Skills Chips */
    .ais-box-subtle {
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 0.68rem 0.78rem;
        background: rgba(0, 0, 0, 0.18);
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .ais-skill-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.34rem;
        max-height: 135px;
        overflow-y: auto;
    }
    .ais-skill-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.25rem 0.58rem;
        border-radius: 999px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.03);
        color: var(--text-secondary);
        font-size: 0.68rem;
        font-weight: 600;
        cursor: pointer;
    }
    .ais-skill-chip.is-active {
        background: rgba(200, 121, 74, 0.22);
        border-color: rgba(200, 121, 74, 0.68);
        color: #FFF;
    }

    /* Step 4 Sub-tabs (Gerar vs Chat IA) */
    .ais-s4-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.4rem;
        padding: 3px;
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.28);
        border: 1px solid var(--border-color);
    }
    .ais-s4-tab {
        border: none;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.46rem 0.6rem;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
    }
    .ais-s4-tab.active {
        background: rgba(200, 121, 74, 0.24);
        color: #FFF;
        box-shadow: inset 0 0 0 1px rgba(200, 121, 74, 0.45);
    }
    .ais-s4-panel { display: none; flex-direction: column; gap: 0.7rem; flex: 1; min-height: 0; }
    .ais-s4-panel.active { display: flex; }

    .ais-recipe {
        border: 1px solid rgba(200, 121, 74, 0.4);
        border-radius: 12px;
        background: linear-gradient(155deg, rgba(200, 121, 74, 0.1), rgba(0, 0, 0, 0.24));
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }
    .ais-recipe-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
    }
    .ais-recipe-cell {
        padding: 0.5rem 0.65rem;
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }
    .ais-recipe-cell small {
        display: block;
        font-size: 0.6rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
    }
    .ais-recipe-cell strong {
        display: block;
        font-size: 0.78rem;
        color: #FFF;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ais-recipe-cell span {
        display: block;
        font-size: 0.64rem;
        color: var(--text-secondary);
    }

    .ais-gen-toggle {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        font-size: 0.74rem;
        color: var(--text-secondary);
        cursor: pointer;
        padding: 0.45rem 0.6rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.03);
    }
    .ais-gen-toggle input { margin-top: 2px; accent-color: #C8794A; }

    .ais-gen-progress {
        display: none;
        flex-direction: column;
        gap: 0.38rem;
        padding: 0.65rem 0.75rem;
        border-radius: 9px;
        background: rgba(0, 0, 0, 0.34);
        border: 1px solid rgba(231, 178, 106, 0.3);
        font-size: 0.73rem;
    }
    .ais-gen-progress.is-visible { display: flex; }
    .ais-gen-step-row { display: flex; align-items: center; gap: 0.45rem; color: var(--text-secondary); }
    .ais-gen-step-row.is-done { color: #9BC79E; }
    .ais-gen-step-row.is-running { color: #F2CE8E; font-weight: 700; }
    .ais-gen-step-row.is-error { color: #F0B3A8; }

    /* =====================================================================
       Right Column: Browser-Style High-Fidelity Live Stage (60% width)
       ===================================================================== */
    .ais-stage {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 180px);
    }
    .ais-browser-chrome {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        padding: 0.52rem 0.75rem;
        background: rgba(10, 9, 8, 0.92);
        border-bottom: 1px solid var(--border-color);
    }
    .ais-stage-tabs {
        display: inline-flex;
        gap: 2px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 2px;
    }
    .ais-stage-tab {
        border: none;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.28rem 0.58rem;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
    }
    .ais-stage-tab.active { background: rgba(200, 121, 74, 0.28); color: #FFF; }

    .ais-vp-group {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 2px;
    }
    .ais-vp-group button {
        border: none;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.26rem 0.52rem;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .ais-vp-group button.active { background: rgba(255, 255, 255, 0.14); color: #FFF; }

    .ais-scale-pill {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.65rem;
        font-weight: 700;
        color: #E7B26A;
        background: rgba(231, 178, 106, 0.12);
        border: 1px solid rgba(231, 178, 106, 0.3);
        border-radius: 6px;
        padding: 0.18rem 0.45rem;
    }
    .ais-stage-status {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.4rem 0.8rem;
        font-size: 0.72rem;
        color: var(--text-secondary);
        background: rgba(200, 121, 74, 0.08);
        border-bottom: 1px solid rgba(200, 121, 74, 0.2);
    }
    .ais-stage-status.is-live-saved {
        background: rgba(155, 199, 158, 0.09);
        border-bottom-color: rgba(155, 199, 158, 0.24);
    }
    .ais-stage-status strong { color: #FFF; }

    .ais-stage-viewport {
        position: relative;
        flex: 1;
        min-height: 460px;
        background: radial-gradient(circle at top, #1A1614 0%, #090807 78%);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        overflow: hidden;
        padding: 12px;
    }
    .ais-stage-frame-wrap {
        position: relative;
        background: #FFF;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 20px 52px rgba(0, 0, 0, 0.68), 0 0 0 1px rgba(255, 255, 255, 0.14);
        transition: width 0.2s ease, border-radius 0.2s ease;
    }
    .ais-stage-viewport.vp-mobile .ais-stage-frame-wrap {
        border-radius: 24px;
        box-shadow: 0 22px 54px rgba(0, 0, 0, 0.75), 0 0 0 6px #1C1917, 0 0 0 7px rgba(255, 255, 255, 0.16);
    }
    .ais-stage-viewport.vp-tablet .ais-stage-frame-wrap {
        border-radius: 16px;
        box-shadow: 0 22px 54px rgba(0, 0, 0, 0.75), 0 0 0 5px #1C1917, 0 0 0 6px rgba(255, 255, 255, 0.15);
    }
    .ais-stage-iframe {
        width: 1440px;
        height: 900px;
        border: none;
        display: block;
        background: #FFF;
        transform-origin: top left;
    }
    .ais-stage-empty {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        color: var(--text-secondary);
        gap: 0.45rem;
    }
    .ais-stage-loading {
        position: absolute;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(11, 9, 7, 0.74);
        backdrop-filter: blur(4px);
        color: #F6E9DB;
        font-size: 0.82rem;
        font-weight: 700;
        gap: 0.5rem;
        z-index: 5;
    }
    .ais-stage-loading.is-active { display: flex; }

    /* Chat, Run Panel, Proposals */
    .ai-thread {
        flex: 1;
        min-height: 180px;
        max-height: 360px;
        overflow-y: auto;
        padding: 0.8rem;
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
        background: rgba(0, 0, 0, 0.18);
        border: 1px solid var(--border-color);
        border-radius: 10px;
    }
    .ai-empty { margin: auto; text-align: center; max-width: 380px; font-size: 0.76rem; color: var(--text-secondary); }
    .ai-empty h3 { font-size: 0.88rem; color: #FFF; margin: 0.3rem 0; }
    .ai-bubble { display: flex; gap: 0.5rem; align-items: flex-start; }
    .ai-bubble.user { flex-direction: row-reverse; }
    .ai-avatar {
        width: 26px; height: 26px; border-radius: 7px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 0.66rem;
        background: rgba(198, 184, 168, 0.14); color: var(--text-secondary);
    }
    .ai-bubble.user .ai-avatar { background: rgba(200, 121, 74, 0.24); color: #F0D6BF; }
    .ai-text {
        max-width: 88%; padding: 0.58rem 0.78rem; border-radius: 10px; font-size: 0.8rem; line-height: 1.48;
        background: rgba(255, 255, 255, 0.04); border: 1px solid var(--border-color); color: var(--text-primary);
    }
    .ai-bubble.user .ai-text { background: rgba(200, 121, 74, 0.14); border-color: rgba(200, 121, 74, 0.3); }

    .ai-run-panel { border: 1px solid rgba(200, 121, 74, 0.32); border-radius: 9px; background: rgba(200, 121, 74, 0.06); padding: 0.58rem 0.72rem; }
    .ai-run-head { display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap; margin-bottom: 0.35rem; }
    .ai-run-elapsed { font-size: 0.66rem; color: var(--text-muted); margin-left: auto; }
    .ai-run-steps { display: flex; flex-direction: column; gap: 0.25rem; font-size: 0.7rem; }
    .ai-run-step { display: flex; gap: 0.4rem; color: var(--text-secondary); }

    .ai-proposals-tray { display: flex; flex-direction: column; gap: 0.55rem; }
    .ai-proposal { border: 1px solid rgba(200, 121, 74, 0.35); border-radius: 10px; overflow: hidden; background: rgba(200, 121, 74, 0.05); }
    .ai-proposal-head { display: flex; align-items: center; justify-content: space-between; padding: 0.5rem 0.7rem; background: rgba(200, 121, 74, 0.12); font-size: 0.74rem; }
    .ai-proposal-diff { max-height: 200px; overflow: auto; margin: 0; padding: 0.6rem 0.75rem; font-family: ui-monospace, monospace; font-size: 0.7rem; background: #0A0705; color: #D6C9BA; white-space: pre-wrap; }
    .ai-proposal-diff .d-add { color: #9BC79E; }
    .ai-proposal-diff .d-del { color: #E2988C; }
    .ai-proposal-diff .d-head { color: #B9D2DE; font-weight: 700; }
    .ai-proposal-actions { display: flex; gap: 0.35rem; flex-wrap: wrap; padding: 0.5rem 0.7rem; }

    .ai-composer { display: flex; flex-direction: column; gap: 0.4rem; }
    .ai-composer textarea {
        width: 100%; resize: vertical; min-height: 62px; max-height: 160px;
        background: rgba(0, 0, 0, 0.28); color: #FFF; border: 1px solid var(--border-color);
        border-radius: 9px; padding: 0.6rem 0.75rem; font-size: 0.8rem; outline: none;
    }
    .ai-composer textarea:focus { border-color: rgba(200, 121, 74, 0.6); }
    .ai-composer-bar { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap; }
    .ai-chips { display: flex; gap: 0.3rem; flex-wrap: wrap; }
    .ai-chip { border: 1px dashed var(--border-color); background: transparent; color: var(--text-secondary); border-radius: 999px; padding: 0.22rem 0.55rem; font-size: 0.67rem; cursor: pointer; }
    .ai-chip:hover { color: #FFF; border-color: rgba(200, 121, 74, 0.55); }
    .ai-busy { display: none; align-items: center; gap: 0.38rem; font-size: 0.72rem; color: #F2CE8E; font-weight: 700; }
    .ai-busy.show { display: inline-flex; }
    .ai-dot { width: 7px; height: 7px; border-radius: 999px; background: #E7B26A; animation: aisPulse 1s infinite; }
    @keyframes aisPulse { 0%, 100% { opacity: 0.35; } 50% { opacity: 1; } }

    .ai-conv-list { max-height: 170px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.28rem; }
    .ai-conv { display: flex; align-items: center; justify-content: space-between; gap: 0.4rem; padding: 0.42rem 0.55rem; border-radius: 7px; background: rgba(255, 255, 255, 0.025); cursor: pointer; font-size: 0.72rem; color: var(--text-secondary); }
    .ai-conv:hover { background: rgba(200, 121, 74, 0.12); color: #FFF; }
    .ai-conv-title { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1; }

    .ai-files { max-height: 420px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.25rem; }
    .ai-file-item { display: flex; align-items: center; gap: 0.45rem; padding: 0.34rem 0.45rem; border-radius: 6px; font-size: 0.7rem; color: var(--text-secondary); cursor: pointer; }
    .ai-file-item:hover { background: rgba(255, 255, 255, 0.04); color: #FFF; }

    /* Secondary Hub Panes (Diagnostics, Catalog, Logs) */
    .studio-view-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 0.85rem; padding: 0.9rem 1rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; }
    .studio-view-head h3 { margin: 0.15rem 0; font-size: 1rem; color: #FFF; }
    .studio-view-head p { margin: 0; font-size: 0.76rem; color: var(--text-secondary); }
    .studio-split { display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem; }
    .studio-panel { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
    .studio-panel-head { display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.9rem; border-bottom: 1px solid var(--border-color); }
    .studio-panel-head h4 { margin: 0; font-size: 0.82rem; color: #FFF; }
    .ai-health-grid, .ai-log-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 0.6rem; margin-bottom: 0.85rem; }
    .ai-stat-card { padding: 0.7rem 0.85rem; border-radius: 10px; background: var(--bg-card); border: 1px solid var(--border-color); }
    .ai-error-list, .ai-diagnostic-result, .ai-log-list { padding: 0.75rem; max-height: 440px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.5rem; }
    .ai-model-catalog { display: grid; grid-template-columns: repeat(auto-fill, minmax(275px, 1fr)); gap: 0.7rem; }
    .ai-model-hub-card { display: flex; flex-direction: column; gap: 0.5rem; padding: 0.85rem; border-radius: 11px; background: var(--bg-card); border: 1px solid var(--border-color); }
    .ai-model-hub-icon { width: 34px; height: 34px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid transparent; }
    .ai-model-hub-copy strong { display: block; font-size: 0.85rem; color: #FFF; }
    .ai-model-hub-copy span { display: block; font-size: 0.66rem; color: var(--text-muted); }
    .ai-model-hub-copy p { font-size: 0.72rem; color: var(--text-secondary); margin: 0.35rem 0; }
    .ai-model-hub-copy code { font-size: 0.64rem; color: var(--text-muted); word-break: break-all; }
    .ai-model-hub-actions { display: flex; gap: 0.35rem; flex-wrap: wrap; margin-top: auto; }

    /* Modals */
    .ai-setting-block { border: 1px solid var(--border-color); border-radius: 10px; padding: 0.8rem; margin-bottom: 0.7rem; }
    .ai-setting-title { font-size: 0.8rem; font-weight: 800; color: #FFF; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.4rem; }
    .ai-gap-form, .ai-model-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.6rem; max-height: 58vh; overflow-y: auto; }
    .ai-model-option { display: flex; align-items: flex-start; gap: 0.6rem; padding: 0.7rem; border-radius: 10px; border: 1px solid var(--border-color); background: rgba(255, 255, 255, 0.02); text-align: left; cursor: pointer; color: var(--text-primary); }
    .ai-model-option.is-selected { border-color: #D48A5A; background: rgba(200, 121, 74, 0.12); }
    .ai-model-option-icon { width: 32px; height: 32px; border-radius: 8px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; background: rgba(200, 121, 74, 0.15); color: #E7B26A; }
    .ai-model-option-body { flex: 1; min-width: 0; }
    .ai-model-option-cat { font-size: 0.66rem; color: var(--text-muted); }
    .ai-model-option-body p { font-size: 0.7rem; color: var(--text-secondary); margin: 0.25rem 0 0; }
    .ai-model-option-check { opacity: 0; color: #9BC79E; }
    .ai-model-option.is-selected .ai-model-option-check { opacity: 1; }

    .ai-preview-modal-box { max-width: 96vw !important; width: 1460px !important; height: 92vh; padding: 0 !important; display: flex; flex-direction: column; overflow: hidden; }
    .ai-pm-bar { display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; flex-wrap: wrap; padding: 0.6rem 0.9rem; border-bottom: 1px solid var(--border-color); background: #0E0C0A; }
    .ai-pm-title { display: flex; align-items: center; gap: 0.5rem; }
    .ai-pm-nav { display: inline-flex; gap: 4px; }
    .ai-pm-nav button { width: 26px; height: 26px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.16); background: rgba(255,255,255,0.05); color: #FFF; cursor: pointer; }
    .ai-pm-vp { display: inline-flex; gap: 4px; }
    .ai-pm-vp button { border: 1px solid var(--border-color); background: transparent; color: var(--text-secondary); border-radius: 7px; padding: 0.26rem 0.58rem; font-size: 0.72rem; cursor: pointer; }
    .ai-pm-vp button.active { background: rgba(200, 121, 74, 0.25); border-color: rgba(200, 121, 74, 0.55); color: #FFF; }
    .ai-pm-stage { flex: 1; background: #080706; display: flex; justify-content: center; align-items: flex-start; overflow: hidden; padding: 14px; }
    .ai-pm-frame-wrap { position: relative; background: #FFF; overflow: hidden; border-radius: 10px; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.72); }
    .ai-pm-iframe { width: 1440px; height: 900px; border: none; background: #FFF; transform-origin: top left; display: block; }

    @media (max-width: 1180px) {
        .ais-stepper-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ais-grid, .ais-grid.mode-app { grid-template-columns: 1fr; min-height: auto; }
        .ais-builder, .ais-stage { max-height: none; }
        .ais-stage-viewport { height: 540px; }
    }
    @media (max-width: 680px) {
        .ais-stepper-bar, .ais-card-grid, .ais-recipe-grid, .studio-split, .ai-gap-form, .ai-model-grid { grid-template-columns: 1fr; }
    }
</style>
