<style>
    /* =====================================================================
       MaxLead AI Studio 2.0 — Fluxo Guiado em 4 Etapas + Palco ao Vivo
       ===================================================================== */
    .ais-root {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }

    /* Top Hub Bar */
    .ais-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding: 0.45rem 0.65rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
    }
    .ais-hub-tabs {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        flex-wrap: wrap;
    }
    .ais-hub-tab {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        padding: 0.45rem 0.8rem;
        border-radius: 9px;
        border: 1px solid transparent;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .ais-hub-tab:hover {
        color: #FFF;
        background: rgba(255, 255, 255, 0.04);
    }
    .ais-hub-tab.active {
        background: rgba(200, 121, 74, 0.15);
        border-color: rgba(200, 121, 74, 0.42);
        color: #FFF;
    }
    .ais-hub-tab i { font-size: 0.78rem; opacity: 0.85; }
    .ais-topbar-right {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .ais-mode-seg {
        display: inline-flex;
        background: rgba(0, 0, 0, 0.28);
        border: 1px solid var(--border-color);
        border-radius: 9px;
        padding: 2px;
        gap: 2px;
    }
    .ais-mode-btn {
        border: none;
        background: transparent;
        color: var(--text-secondary);
        border-radius: 7px;
        padding: 0.36rem 0.7rem;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.15s ease;
    }
    .ais-mode-btn.active {
        background: rgba(200, 121, 74, 0.24);
        color: #FFF;
        box-shadow: inset 0 0 0 1px rgba(200, 121, 74, 0.45);
    }
    .ais-mode-btn:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .ai-hub-pane { display: none; }
    .ai-hub-pane.active { display: block; }

    /* =====================================================================
       4-Step Interactive Pipeline Strip ("Receita Atual")
       ===================================================================== */
    .ais-pipeline {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.65rem;
        margin-bottom: 0.9rem;
    }
    .ais-step-tab {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.72rem 0.85rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        cursor: pointer;
        text-align: left;
        transition: all 0.18s ease;
        overflow: hidden;
    }
    .ais-step-tab:hover {
        border-color: rgba(200, 121, 74, 0.4);
        background: rgba(255, 255, 255, 0.03);
    }
    .ais-step-tab.is-active {
        border-color: rgba(200, 121, 74, 0.75);
        background: linear-gradient(135deg, rgba(200, 121, 74, 0.14), rgba(200, 121, 74, 0.03));
        box-shadow: 0 8px 24px -12px rgba(200, 121, 74, 0.45);
    }
    .ais-step-tab.is-done {
        border-color: rgba(155, 199, 158, 0.35);
    }
    .ais-step-tab.is-active::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 2.5px;
        background: linear-gradient(90deg, #C8794A, #E7B26A);
    }
    .ais-step-num {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 800;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        transition: all 0.18s ease;
    }
    .ais-step-tab.is-active .ais-step-num {
        background: linear-gradient(135deg, #C8794A, #E09A63);
        border-color: transparent;
        color: #140D08;
    }
    .ais-step-tab.is-done .ais-step-num {
        background: rgba(155, 199, 158, 0.18);
        border-color: rgba(155, 199, 158, 0.45);
        color: #9BC79E;
    }
    .ais-step-meta {
        min-width: 0;
        flex: 1;
    }
    .ais-step-kicker {
        display: block;
        font-size: 0.62rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
    }
    .ais-step-tab.is-active .ais-step-kicker { color: #E7B26A; }
    .ais-step-value {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 2px;
    }
    .ais-step-sub {
        display: block;
        font-size: 0.66rem;
        color: var(--text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* =====================================================================
       Main Split Workspace: Step Builder (Left) + Live Preview Stage (Right)
       ===================================================================== */
    .ais-workspace {
        display: grid;
        grid-template-columns: minmax(420px, 47%) minmax(0, 53%);
        gap: 1rem;
        align-items: start;
    }
    .ais-workspace.mode-app {
        grid-template-columns: 320px minmax(0, 1fr);
    }

    .ais-panel {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .ais-panel-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.1rem 0.85rem;
        border-bottom: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.015);
    }
    .ais-panel-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #E7B26A;
        margin-bottom: 0.25rem;
    }
    .ais-panel-title {
        font-size: 1.02rem;
        font-weight: 800;
        color: #FFF;
        margin: 0;
        line-height: 1.25;
    }
    .ais-panel-desc {
        font-size: 0.77rem;
        color: var(--text-secondary);
        margin: 0.25rem 0 0;
        line-height: 1.45;
    }
    .ais-panel-body {
        padding: 1rem 1.1rem;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .ais-panel-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.8rem 1.1rem;
        border-top: 1px solid var(--border-color);
        background: rgba(0, 0, 0, 0.16);
        flex-wrap: wrap;
    }

    .ais-step-view { display: none; }
    .ais-step-view.active { display: flex; flex-direction: column; }

    /* Search & Filter Bar */
    .ais-filter-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .ais-search-wrap {
        position: relative;
        flex: 1;
        min-width: 190px;
    }
    .ais-search-wrap i {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.75rem;
        color: var(--text-muted);
        pointer-events: none;
    }
    .ais-search-input {
        width: 100%;
        padding: 0.52rem 0.75rem 0.52rem 2.15rem;
        background: rgba(0, 0, 0, 0.25);
        border: 1px solid var(--border-color);
        border-radius: 9px;
        color: var(--text-primary);
        font-size: 0.8rem;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .ais-search-input:focus {
        border-color: rgba(200, 121, 74, 0.6);
    }
    .ais-pill-group {
        display: inline-flex;
        gap: 0.3rem;
        flex-wrap: wrap;
    }
    .ais-filter-pill {
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-secondary);
        border-radius: 999px;
        padding: 0.3rem 0.68rem;
        font-size: 0.7rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ais-filter-pill:hover { color: #FFF; border-color: rgba(200, 121, 74, 0.4); }
    .ais-filter-pill.active {
        background: rgba(200, 121, 74, 0.2);
        border-color: rgba(200, 121, 74, 0.55);
        color: #FFF;
    }

    /* Step 1: Client & Page Cards */
    .ais-client-list {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        max-height: 460px;
        overflow-y: auto;
        padding-right: 2px;
    }
    .ais-client-card {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0.85rem;
        border-radius: 11px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        cursor: pointer;
        transition: all 0.16s ease;
        text-align: left;
        width: 100%;
    }
    .ais-client-card:hover {
        border-color: rgba(200, 121, 74, 0.45);
        background: rgba(200, 121, 74, 0.05);
    }
    .ais-client-card.is-selected {
        border-color: rgba(200, 121, 74, 0.85);
        background: linear-gradient(135deg, rgba(200, 121, 74, 0.15), rgba(200, 121, 74, 0.04));
        box-shadow: 0 0 0 1px rgba(200, 121, 74, 0.3);
    }
    .ais-client-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.85rem;
        color: #FFF;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .ais-client-info {
        min-width: 0;
        flex: 1;
    }
    .ais-client-name {
        font-size: 0.85rem;
        font-weight: 700;
        color: #FFF;
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
    }
    .ais-client-sub {
        font-size: 0.71rem;
        color: var(--text-secondary);
        margin-top: 2px;
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
    }
    .ais-client-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.3rem;
        flex-shrink: 0;
    }
    .ais-completion-pill {
        font-size: 0.64rem;
        font-weight: 700;
        padding: 0.16rem 0.48rem;
        border-radius: 999px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.04);
        color: var(--text-secondary);
    }
    .ais-completion-pill.is-good { color: #9BC79E; border-color: rgba(155, 199, 158, 0.35); background: rgba(155, 199, 158, 0.1); }
    .ais-completion-pill.is-warn { color: #F2CE8E; border-color: rgba(242, 206, 142, 0.35); background: rgba(242, 206, 142, 0.1); }

    /* Step 2: Base Model Cards */
    .ais-model-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.6rem;
        max-height: 460px;
        overflow-y: auto;
        padding-right: 2px;
    }
    .ais-model-card {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        padding: 0.78rem;
        border-radius: 11px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        cursor: pointer;
        text-align: left;
        transition: all 0.16s ease;
        position: relative;
    }
    .ais-model-card:hover {
        border-color: rgba(200, 121, 74, 0.5);
        transform: translateY(-1px);
        background: rgba(255, 255, 255, 0.035);
    }
    .ais-model-card.is-selected {
        border-color: rgba(200, 121, 74, 0.9);
        background: linear-gradient(145deg, rgba(200, 121, 74, 0.16), rgba(200, 121, 74, 0.03));
        box-shadow: 0 0 0 1px rgba(200, 121, 74, 0.3);
    }
    .ais-model-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.45rem;
    }
    .ais-model-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
        flex-shrink: 0;
    }
    .ais-model-title {
        font-size: 0.82rem;
        font-weight: 800;
        color: #FFF;
        line-height: 1.25;
    }
    .ais-model-cat {
        font-size: 0.66rem;
        color: var(--text-muted);
    }
    .ais-model-desc {
        font-size: 0.71rem;
        color: var(--text-secondary);
        line-height: 1.42;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .ais-model-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
        margin-top: auto;
        padding-top: 0.35rem;
        border-top: 1px dashed rgba(255, 255, 255, 0.08);
        font-size: 0.65rem;
        color: var(--text-muted);
    }

    /* Step 3: Skill Styles Grid */
    .ais-style-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.6rem;
    }
    .ais-style-card {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        padding: 0.8rem;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        cursor: pointer;
        text-align: left;
        transition: all 0.16s ease;
    }
    .ais-style-card:hover {
        border-color: rgba(231, 178, 106, 0.55);
        background: rgba(255, 255, 255, 0.04);
    }
    .ais-style-card.is-selected {
        border-color: #E7B26A;
        background: linear-gradient(145deg, rgba(231, 178, 106, 0.16), rgba(200, 121, 74, 0.04));
        box-shadow: 0 0 0 1px rgba(231, 178, 106, 0.35);
    }
    .ais-style-swatch {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .ais-swatch-dots {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .ais-swatch-dot {
        width: 14px;
        height: 14px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }
    .ais-skill-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.62rem;
        font-weight: 700;
        padding: 0.16rem 0.5rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        color: #E7B26A;
        border: 1px solid rgba(231, 178, 106, 0.25);
    }

    /* Complementary Skills Picker */
    .ais-extra-skills-box {
        border: 1px solid var(--border-color);
        border-radius: 11px;
        padding: 0.75rem 0.85rem;
        background: rgba(0, 0, 0, 0.16);
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }
    .ais-skill-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.38rem;
        max-height: 155px;
        overflow-y: auto;
    }
    .ais-skill-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.62rem;
        border-radius: 999px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.03);
        color: var(--text-secondary);
        font-size: 0.7rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ais-skill-chip:hover { color: #FFF; border-color: rgba(200, 121, 74, 0.5); }
    .ais-skill-chip.is-active {
        background: rgba(200, 121, 74, 0.2);
        border-color: rgba(200, 121, 74, 0.65);
        color: #FFF;
    }

    /* Media & Kit Compact Row */
    .ais-media-box {
        border: 1px solid var(--border-color);
        border-radius: 11px;
        padding: 0.75rem 0.85rem;
        background: rgba(231, 178, 106, 0.035);
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    /* Step 4: Generation Plan & AI Chat */
    .ais-plan-card {
        border: 1px solid rgba(200, 121, 74, 0.38);
        border-radius: 12px;
        background: linear-gradient(160deg, rgba(200, 121, 74, 0.09), rgba(0, 0, 0, 0.22));
        padding: 0.9rem 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }
    .ais-plan-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.55rem;
    }
    .ais-plan-item {
        padding: 0.55rem 0.7rem;
        border-radius: 9px;
        background: rgba(0, 0, 0, 0.24);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }
    .ais-plan-label {
        font-size: 0.62rem;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
        font-weight: 800;
        display: block;
    }
    .ais-plan-val {
        font-size: 0.8rem;
        font-weight: 700;
        color: #FFF;
        margin-top: 2px;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ais-plan-note {
        font-size: 0.66rem;
        color: var(--text-secondary);
        display: block;
    }
    .ais-gen-toggle {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        font-size: 0.76rem;
        color: var(--text-secondary);
        cursor: pointer;
        padding: 0.45rem 0.6rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }
    .ais-gen-toggle input {
        margin-top: 2px;
        accent-color: #C8794A;
    }
    .ais-gen-progress {
        display: none;
        flex-direction: column;
        gap: 0.4rem;
        padding: 0.7rem 0.8rem;
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(231, 178, 106, 0.28);
        font-size: 0.75rem;
    }
    .ais-gen-progress.is-visible { display: flex; }
    .ais-gen-step-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-secondary);
    }
    .ais-gen-step-row.is-done { color: #9BC79E; }
    .ais-gen-step-row.is-running { color: #F2CE8E; font-weight: 700; }
    .ais-gen-step-row.is-error { color: #F0B3A8; }

    /* =====================================================================
       Right Column: Sticky Live Preview Stage
       ===================================================================== */
    .ais-stage-card {
        position: sticky;
        top: 0.85rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .ais-stage-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.55rem;
        flex-wrap: wrap;
        padding: 0.65rem 0.85rem;
        border-bottom: 1px solid var(--border-color);
        background: rgba(0, 0, 0, 0.2);
    }
    .ais-stage-tabs {
        display: inline-flex;
        gap: 0.25rem;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 2px;
    }
    .ais-stage-tab {
        border: none;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.71rem;
        font-weight: 700;
        padding: 0.3rem 0.6rem;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.14s ease;
    }
    .ais-stage-tab.active {
        background: rgba(200, 121, 74, 0.24);
        color: #FFF;
    }
    .ais-stage-vp {
        display: inline-flex;
        gap: 2px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 2px;
    }
    .ais-stage-vp button {
        border: none;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.72rem;
        padding: 0.28rem 0.5rem;
        border-radius: 6px;
        cursor: pointer;
    }
    .ais-stage-vp button.active {
        background: rgba(255, 255, 255, 0.12);
        color: #FFF;
    }
    .ais-stage-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.45rem 0.85rem;
        background: rgba(200, 121, 74, 0.07);
        border-bottom: 1px solid rgba(200, 121, 74, 0.18);
        font-size: 0.72rem;
        color: var(--text-secondary);
    }
    .ais-stage-banner strong { color: #FFF; }
    .ais-stage-viewport {
        position: relative;
        height: min(72vh, 700px);
        background: radial-gradient(circle at top, #171412 0%, #090807 75%);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        overflow: hidden;
        padding: 12px;
    }
    .ais-stage-frame-wrap {
        position: relative;
        width: 100%;
        height: 100%;
        background: #FFF;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 18px 46px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(255, 255, 255, 0.12);
        transition: width 0.2s ease, border-radius 0.2s ease;
    }
    .ais-stage-viewport.vp-mobile .ais-stage-frame-wrap {
        border-radius: 22px;
        box-shadow: 0 22px 54px rgba(0, 0, 0, 0.72), 0 0 0 6px #1C1917, 0 0 0 7px rgba(255, 255, 255, 0.15);
    }
    .ais-stage-viewport.vp-tablet .ais-stage-frame-wrap {
        border-radius: 16px;
        box-shadow: 0 22px 54px rgba(0, 0, 0, 0.72), 0 0 0 5px #1C1917, 0 0 0 6px rgba(255, 255, 255, 0.14);
    }
    .ais-stage-iframe {
        width: 1440px;
        height: 900px;
        border: none;
        display: block;
        background: #FFF;
        transform-origin: top left;
    }
    .ais-scale-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.66rem;
        font-weight: 700;
        color: #E7B26A;
        background: rgba(231, 178, 106, 0.1);
        border: 1px solid rgba(231, 178, 106, 0.28);
        border-radius: 6px;
        padding: 0.18rem 0.45rem;
        white-space: nowrap;
    }
    .ais-step-guide {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.55rem 0.75rem;
        border-radius: 9px;
        background: rgba(231, 178, 106, 0.07);
        border: 1px solid rgba(231, 178, 106, 0.22);
        font-size: 0.74rem;
        color: #F3E4CE;
        line-height: 1.4;
    }
    .ais-step-guide i { color: #E7B26A; flex-shrink: 0; }
    .ais-stage-empty {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        background: radial-gradient(circle at top, rgba(200, 121, 74, 0.12), #0D0B09 70%);
        color: var(--text-secondary);
        gap: 0.5rem;
    }
    .ais-stage-loading {
        position: absolute;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(11, 9, 7, 0.72);
        backdrop-filter: blur(4px);
        color: #F6E9DB;
        font-size: 0.82rem;
        font-weight: 700;
        gap: 0.55rem;
        z-index: 4;
    }
    .ais-stage-loading.is-active { display: flex; }
    .ais-stage-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        padding: 0.6rem 0.85rem;
        border-top: 1px solid var(--border-color);
        background: rgba(0, 0, 0, 0.16);
    }

    /* =====================================================================
       Chat Thread, Proposals, Run Panel & Composer (Step 4 & App Mode)
       ===================================================================== */
    .ai-thread {
        max-height: 330px;
        min-height: 140px;
        overflow-y: auto;
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        background: rgba(0, 0, 0, 0.16);
        border: 1px solid var(--border-color);
        border-radius: 11px;
        scroll-behavior: smooth;
    }
    .ais-workspace.mode-app .ai-thread {
        max-height: min(56vh, 540px);
        min-height: 300px;
    }
    .ai-empty {
        margin: auto;
        text-align: center;
        max-width: 440px;
        padding: 0.8rem;
        font-size: 0.78rem;
        color: var(--text-secondary);
    }
    .ai-empty h3 { font-size: 0.92rem; color: #FFF; margin: 0.35rem 0; }
    .ai-empty-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        margin: 0 auto 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        background: linear-gradient(135deg, rgba(200, 121, 74, 0.32), rgba(231, 178, 106, 0.16));
        border: 1px solid rgba(200, 121, 74, 0.35);
        color: #F6E9DB;
    }
    .ai-bubble { display: flex; gap: 0.55rem; align-items: flex-start; }
    .ai-bubble.user { flex-direction: row-reverse; }
    .ai-avatar {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        background: rgba(198, 184, 168, 0.14);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }
    .ai-bubble.user .ai-avatar {
        background: rgba(200, 121, 74, 0.22);
        color: #F0D6BF;
        border-color: rgba(200, 121, 74, 0.35);
    }
    .ai-text {
        max-width: 88%;
        padding: 0.62rem 0.82rem;
        border-radius: 11px;
        font-size: 0.82rem;
        line-height: 1.5;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        word-break: break-word;
    }
    .ai-bubble.user .ai-text {
        background: rgba(200, 121, 74, 0.14);
        border-color: rgba(200, 121, 74, 0.28);
    }
    .ai-text pre {
        background: rgba(0, 0, 0, 0.4);
        border-radius: 8px;
        padding: 0.55rem;
        overflow-x: auto;
        font-size: 0.72rem;
        margin: 0.35rem 0;
    }

    .ai-run-panel {
        border: 1px solid rgba(200, 121, 74, 0.32);
        border-radius: 10px;
        background: rgba(200, 121, 74, 0.05);
        padding: 0.65rem 0.8rem;
    }
    .ai-run-head {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.45rem;
    }
    .ai-run-elapsed { font-size: 0.68rem; color: var(--text-muted); margin-left: auto; }
    .ai-run-steps { display: flex; flex-direction: column; gap: 0.3rem; font-size: 0.72rem; }
    .ai-run-step { display: flex; align-items: flex-start; gap: 0.45rem; color: var(--text-secondary); }

    .ai-proposals-tray { display: flex; flex-direction: column; gap: 0.65rem; }
    .ai-proposal {
        border: 1px solid rgba(200, 121, 74, 0.35);
        border-radius: 11px;
        overflow: hidden;
        background: rgba(200, 121, 74, 0.05);
    }
    .ai-proposal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        padding: 0.55rem 0.75rem;
        background: rgba(200, 121, 74, 0.1);
        border-bottom: 1px solid rgba(200, 121, 74, 0.2);
        font-size: 0.76rem;
    }
    .ai-proposal-diff {
        max-height: 220px;
        overflow: auto;
        margin: 0;
        padding: 0.65rem 0.8rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.71rem;
        line-height: 1.48;
        background: #0A0705;
        color: #D6C9BA;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .ai-proposal-diff .d-add { color: #9BC79E; }
    .ai-proposal-diff .d-del { color: #E2988C; }
    .ai-proposal-diff .d-head { color: #B9D2DE; font-weight: 700; }
    .ai-proposal-actions {
        display: flex;
        gap: 0.4rem;
        flex-wrap: wrap;
        padding: 0.55rem 0.75rem;
        border-top: 1px solid rgba(200, 121, 74, 0.18);
    }

    .ai-composer {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .ai-composer textarea {
        width: 100%;
        resize: vertical;
        min-height: 68px;
        max-height: 200px;
        background: rgba(0, 0, 0, 0.25);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 0.65rem 0.8rem;
        font-size: 0.83rem;
        line-height: 1.5;
        outline: none;
    }
    .ai-composer textarea:focus {
        border-color: rgba(200, 121, 74, 0.6);
        box-shadow: 0 0 0 3px rgba(200, 121, 74, 0.12);
    }
    .ai-composer-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        flex-wrap: wrap;
    }
    .ai-chips { display: flex; gap: 0.35rem; flex-wrap: wrap; }
    .ai-chip {
        border: 1px dashed var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-secondary);
        border-radius: 999px;
        padding: 0.25rem 0.6rem;
        font-size: 0.69rem;
        cursor: pointer;
        transition: all 0.14s ease;
    }
    .ai-chip:hover { color: #FFF; border-color: rgba(200, 121, 74, 0.55); background: rgba(200, 121, 74, 0.08); }
    .ai-busy { display: none; align-items: center; gap: 0.4rem; font-size: 0.74rem; color: #F2CE8E; font-weight: 700; }
    .ai-busy.show { display: inline-flex; }
    .ai-dot { width: 7px; height: 7px; border-radius: 999px; background: #E7B26A; animation: aisPulse 1s infinite; }
    @keyframes aisPulse { 0%, 100% { opacity: 0.35; } 50% { opacity: 1; } }

    /* Drawer / History / Code Files */
    .ais-drawer {
        border: 1px solid var(--border-color);
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.16);
        overflow: hidden;
    }
    .ais-drawer > summary {
        list-style: none;
        cursor: pointer;
        padding: 0.58rem 0.8rem;
        font-size: 0.74rem;
        font-weight: 700;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .ais-drawer > summary::-webkit-details-marker { display: none; }
    .ais-drawer-body {
        padding: 0.65rem 0.8rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .ai-conv-list {
        max-height: 200px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }
    .ai-conv {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.45rem;
        padding: 0.48rem 0.6rem;
        border-radius: 8px;
        border: 1px solid transparent;
        background: rgba(255, 255, 255, 0.02);
        cursor: pointer;
        font-size: 0.74rem;
        color: var(--text-secondary);
    }
    .ai-conv:hover, .ai-conv.active {
        border-color: rgba(200, 121, 74, 0.45);
        background: rgba(200, 121, 74, 0.09);
        color: #FFF;
    }
    .ai-conv-title { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1; }
    .ai-files { max-height: 360px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.3rem; }
    .ai-file-item {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.38rem 0.5rem;
        border-radius: 7px;
        font-size: 0.72rem;
        color: var(--text-secondary);
        cursor: pointer;
    }
    .ai-file-item:hover { background: rgba(255, 255, 255, 0.04); color: #FFF; }
    .ai-file-item code { font-size: 0.68rem; }

    /* Hub Panes: Diagnostics, Models Catalog, Logs */
    .studio-view-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 0.9rem;
        padding: 0.95rem 1.1rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
    }
    .studio-view-head h3 { margin: 0.2rem 0 0.2rem; font-size: 1.05rem; color: #FFF; }
    .studio-view-head p { margin: 0; font-size: 0.78rem; color: var(--text-secondary); max-width: 680px; }
    .studio-view-actions { display: flex; gap: 0.45rem; flex-wrap: wrap; }
    .studio-split { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.9rem; }
    .studio-panel {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        overflow: hidden;
    }
    .studio-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.7rem 0.95rem;
        border-bottom: 1px solid var(--border-color);
    }
    .studio-panel-head h4 { margin: 0; font-size: 0.84rem; color: #FFF; display: flex; align-items: center; gap: 0.45rem; }
    .ai-health-grid, .ai-log-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 0.65rem;
        margin-bottom: 0.9rem;
    }
    .ai-stat-card {
        padding: 0.75rem 0.9rem;
        border-radius: 11px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
    }
    .ai-error-list, .ai-diagnostic-result, .ai-log-list {
        padding: 0.8rem 0.95rem;
        max-height: 460px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }
    .ai-model-catalog {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 0.75rem;
    }
    .ai-model-hub-card {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        padding: 0.9rem;
        border-radius: 12px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
    }
    .ai-model-hub-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
    }
    .ai-model-hub-copy strong { display: block; font-size: 0.88rem; color: #FFF; }
    .ai-model-hub-copy span { display: block; font-size: 0.68rem; color: var(--text-muted); margin-top: 2px; }
    .ai-model-hub-copy p { font-size: 0.74rem; color: var(--text-secondary); margin: 0.4rem 0; line-height: 1.45; }
    .ai-model-hub-copy code { font-size: 0.66rem; color: var(--text-muted); word-break: break-all; }
    .ai-model-hub-actions { display: flex; gap: 0.4rem; flex-wrap: wrap; margin-top: auto; }

    /* Modals */
    .ai-setting-block {
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 0.85rem;
        margin-bottom: 0.75rem;
    }
    .ai-setting-title { font-size: 0.82rem; font-weight: 800; color: #FFF; margin-bottom: 0.55rem; display: flex; align-items: center; gap: 0.45rem; }
    .ai-gap-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.65rem; max-height: 55vh; overflow-y: auto; }
    .ai-model-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.65rem; max-height: 60vh; overflow-y: auto; }
    .ai-model-option {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.75rem;
        border-radius: 11px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.02);
        text-align: left;
        cursor: pointer;
        color: var(--text-primary);
    }
    .ai-model-option:hover, .ai-model-option.is-selected {
        border-color: rgba(200, 121, 74, 0.7);
        background: rgba(200, 121, 74, 0.1);
    }
    .ai-model-option-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(200, 121, 74, 0.14);
        color: #E7B26A;
    }
    .ai-model-option-body { flex: 1; min-width: 0; }
    .ai-model-option-cat { font-size: 0.68rem; color: var(--text-muted); margin-top: 2px; }
    .ai-model-option-body p { font-size: 0.72rem; color: var(--text-secondary); margin: 0.3rem 0 0; line-height: 1.4; }
    .ai-model-option-check { opacity: 0; color: #9BC79E; }
    .ai-model-option.is-selected .ai-model-option-check { opacity: 1; }

    /* Fullscreen Preview Modal */
    .ai-preview-modal-box {
        max-width: 96vw !important;
        width: 1440px !important;
        height: 92vh;
        padding: 0 !important;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .ai-pm-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding: 0.65rem 1rem;
        border-bottom: 1px solid var(--border-color);
        background: rgba(14, 12, 10, 0.96);
    }
    .ai-pm-title { display: flex; align-items: center; gap: 0.55rem; min-width: 0; }
    .ai-pm-nav { display: inline-flex; gap: 4px; }
    .ai-pm-nav button {
        width: 26px; height: 26px; border-radius: 6px;
        border: 1px solid rgba(255, 255, 255, 0.14); background: rgba(255, 255, 255, 0.04);
        color: #FFF; cursor: pointer;
    }
    .ai-pm-vp { display: inline-flex; gap: 4px; }
    .ai-pm-vp button {
        border: 1px solid var(--border-color); background: transparent; color: var(--text-secondary);
        border-radius: 7px; padding: 0.28rem 0.6rem; font-size: 0.72rem; cursor: pointer;
    }
    .ai-pm-vp button.active { background: rgba(200, 121, 74, 0.24); border-color: rgba(200, 121, 74, 0.55); color: #FFF; }
    .ai-pm-stage {
        flex: 1;
        background: #080706;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        overflow: hidden;
        padding: 14px;
    }
    .ai-pm-frame-wrap {
        position: relative;
        width: 100%;
        height: 100%;
        background: #FFF;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7);
    }
    .ai-pm-iframe {
        width: 1440px;
        height: 900px;
        border: none;
        background: #FFF;
        transform-origin: top left;
        display: block;
    }

    /* Responsive */
    @media (max-width: 1180px) {
        .ais-pipeline { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ais-workspace, .ais-workspace.mode-app { grid-template-columns: 1fr; }
        .ais-stage-card { position: static; }
        .ais-stage-viewport { height: 520px; }
    }
    @media (max-width: 720px) {
        .ais-pipeline, .ais-model-grid, .ais-style-grid, .ais-plan-grid, .studio-split, .ai-gap-form, .ai-model-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
