@php
    $pbIsDark = ($pbTheme ?? 'light') === 'dark';
    $pbAccentRaw = $pbSector['accent'] ?? '#0F766E';
    $pbAccentText = \App\Services\TemplateGeneratorService::readableAccent($pbAccentRaw, $pbIsDark);
    $pbAccentContrast = \App\Services\TemplateGeneratorService::contrastColor($pbAccentRaw);
@endphp
<style class="playbook-core-styles">
    :root {
        --pb-accent-text: {{ $pbAccentText }};
        --pb-accent-contrast: {{ $pbAccentContrast }};
    }
    .pb-wrap { max-width: 1180px; margin: 0 auto; padding: 0 1.5rem; }
    .pb-sec { padding: clamp(3.6rem, 7vw, 5.8rem) 0; border-top: 1px solid var(--pb-border, rgba(148,163,184,0.2)); position: relative; background: var(--pb-bg, #FFFFFF); color: var(--pb-ink, #0F172A); }
    .pb-sec:nth-of-type(even) { background: var(--pb-bg-alt, #F8FAFC); }
    .pb-head { max-width: 680px; margin-bottom: 2.4rem; }
    .pb-head-center { margin-inline: auto; text-align: center; }
    .pb-head-split { max-width: none; display: flex; justify-content: space-between; align-items: flex-end; gap: 1.5rem; flex-wrap: wrap; }
    .pb-head-split p { max-width: 440px; }
    .pb-kicker { display: inline-block; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase; color: var(--pb-accent-text, var(--pb-accent)); margin-bottom: 0.6rem; }
    .pb-sec h2 { font-family: var(--pb-font-head); font-size: clamp(1.75rem, 3.2vw, 2.65rem); line-height: 1.12; letter-spacing: -0.02em; margin: 0 0 0.75rem; color: var(--pb-ink); }
    .pb-sec p { color: var(--pb-muted); line-height: 1.65; margin: 0; font-size: 0.96rem; }
    .pb-grid { display: grid; gap: 1.25rem; }
    .pb-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .pb-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .pb-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .pb-card { background: var(--pb-surface); border: 1px solid var(--pb-border); border-radius: 16px; padding: 1.6rem; display: flex; flex-direction: column; gap: 0.65rem; transition: transform .22s ease, border-color .22s ease; }
    .pb-card:hover { transform: translateY(-3px); border-color: color-mix(in srgb, var(--pb-accent) 45%, var(--pb-border)); }
    .pb-card h3 { font-family: var(--pb-font-head); font-size: 1.16rem; line-height: 1.25; margin: 0; color: var(--pb-ink); }
    .pb-card p { font-size: 0.9rem; }
    .pb-num { font-size: 0.72rem; font-weight: 800; letter-spacing: 0.12em; color: var(--pb-accent-text, var(--pb-accent)); }
    .pb-link { margin-top: auto; padding-top: 0.6rem; font-size: 0.84rem; font-weight: 700; color: var(--pb-accent-text, var(--pb-accent)); text-decoration: none; }
    .pb-card-calm { flex-direction: row; align-items: flex-start; gap: 1rem; border-radius: 20px; }
    .pb-dot { width: 10px; height: 10px; border-radius: 999px; background: var(--pb-accent-text, var(--pb-accent)); margin-top: 0.45rem; flex-shrink: 0; }
    .pb-check { width: 32px; height: 32px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; background: color-mix(in srgb, var(--pb-accent) 16%, transparent); color: var(--pb-accent-text, var(--pb-accent)); }
    .pb-steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1.25rem; counter-reset: step; }
    .pb-step { background: var(--pb-surface); border: 1px solid var(--pb-border); border-radius: 16px; padding: 1.6rem; position: relative; }
    .pb-step-n { font-family: var(--pb-font-head); font-size: 2rem; font-weight: 800; color: var(--pb-accent-text, var(--pb-accent)); line-height: 1; margin-bottom: 0.75rem; opacity: 0.95; }
    .pb-step h3 { font-family: var(--pb-font-head); font-size: 1.12rem; margin: 0 0 0.5rem; color: var(--pb-ink); }
    .pb-gallery { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.2rem; }
    .pb-shot { margin: 0; border-radius: 18px; overflow: hidden; border: 1px solid var(--pb-border); background: var(--pb-surface); position: relative; aspect-ratio: 4 / 3; }
    .pb-shot-wide { grid-column: span 2; aspect-ratio: 16 / 9; }
    .pb-shot img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pb-shot-fallback { width: 100%; height: 100%; min-height: 240px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, color-mix(in srgb, var(--pb-accent) 24%, var(--pb-surface)), var(--pb-surface)); color: var(--pb-ink); font-family: var(--pb-font-head); font-size: 1.25rem; }
    .pb-shot figcaption { position: absolute; inset: auto 0 0 0; padding: 1.1rem 1.25rem; background: linear-gradient(to top, rgba(0,0,0,0.78), transparent); color: #fff; display: flex; flex-direction: column; gap: 0.15rem; }
    .pb-shot figcaption span { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; opacity: 0.85; }
    .pb-shot figcaption strong { font-size: 1rem; }
    .pb-pills { display: flex; gap: 0.45rem; flex-wrap: wrap; }
    .pb-pill { font-size: 0.75rem; font-weight: 700; padding: 0.42rem 0.9rem; border-radius: 999px; border: 1px solid var(--pb-border); color: var(--pb-muted); background: var(--pb-surface); }
    .pb-pill-on { background: var(--pb-accent); color: var(--pb-accent-contrast, #fff); border-color: var(--pb-accent); }
    .pb-prop { background: var(--pb-surface); border: 1px solid var(--pb-border); border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; }
    .pb-prop-media { position: relative; aspect-ratio: 16 / 10; background: var(--pb-bg-alt); }
    .pb-prop-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pb-prop-tag { position: absolute; top: 0.8rem; left: 0.8rem; background: var(--pb-accent); color: var(--pb-accent-contrast, #fff); font-size: 0.68rem; font-weight: 800; padding: 0.28rem 0.7rem; border-radius: 999px; text-transform: uppercase; }
    .pb-prop-body { padding: 1.25rem; display: flex; flex-direction: column; gap: 0.45rem; flex: 1; }
    .pb-prop-body h3 { margin: 0; font-size: 1.05rem; color: var(--pb-ink); }
    .pb-capture { background: linear-gradient(135deg, color-mix(in srgb, var(--pb-accent) 18%, var(--pb-surface)), var(--pb-surface)); border: 1px solid color-mix(in srgb, var(--pb-accent) 40%, var(--pb-border)); border-radius: 22px; padding: clamp(1.8rem, 4vw, 3rem); display: flex; justify-content: space-between; align-items: center; gap: 2rem; flex-wrap: wrap; }
    .pb-capture > div:first-child { max-width: 580px; }
    .pb-capture-actions { display: flex; flex-direction: column; gap: 0.55rem; align-items: flex-start; }
    .pb-capture-actions small { font-size: 0.76rem; color: var(--pb-muted); }
    .pb-about { display: grid; grid-template-columns: 0.95fr 1.05fr; gap: clamp(1.8rem, 4vw, 3.5rem); align-items: center; }
    .pb-about-media { position: relative; border-radius: 22px; overflow: hidden; border: 1px solid var(--pb-border); aspect-ratio: 4 / 4.4; background: var(--pb-surface); }
    .pb-about-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pb-council-tag { position: absolute; left: 1rem; bottom: 1rem; right: 1rem; background: rgba(10,12,18,0.84); backdrop-filter: blur(8px); color: #fff; border: 1px solid rgba(255,255,255,0.16); padding: 0.65rem 0.9rem; border-radius: 12px; font-size: 0.76rem; font-weight: 700; }
    .pb-lead { font-size: 1.1rem !important; font-weight: 600; color: var(--pb-ink) !important; margin-bottom: 0.75rem !important; }
    .pb-compliance-box { margin-top: 1.1rem; padding: 0.85rem 1rem; border-radius: 12px; border-left: 3px solid var(--pb-accent); background: color-mix(in srgb, var(--pb-accent) 8%, var(--pb-surface)); font-size: 0.8rem; color: var(--pb-muted); line-height: 1.5; }
    .pb-quote { margin: 0; background: var(--pb-surface); border: 1px solid var(--pb-border); border-radius: 16px; padding: 1.5rem; display: flex; flex-direction: column; gap: 0.85rem; }
    .pb-stars { color: #F59E0B; letter-spacing: 2px; font-size: 0.85rem; }
    .pb-quote footer { font-size: 0.78rem; font-weight: 700; color: var(--pb-ink); margin-top: auto; }
    .pb-faq-layout { display: grid; grid-template-columns: 0.85fr 1.15fr; gap: 2.5rem; align-items: start; }
    .pb-faq-list { display: flex; flex-direction: column; gap: 0.75rem; }
    .pb-faq-item { background: var(--pb-surface); border: 1px solid var(--pb-border); border-radius: 14px; padding: 1rem 1.25rem; }
    .pb-faq-item summary { font-weight: 700; cursor: pointer; color: var(--pb-ink); list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
    .pb-faq-item summary::after { content: '+'; color: var(--pb-accent-text, var(--pb-accent)); font-size: 1.2rem; font-weight: 700; }
    .pb-faq-item[open] summary::after { content: '−'; }
    .pb-faq-item p { margin-top: 0.7rem; font-size: 0.9rem; }
    .pb-briefing { display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: center; background: var(--pb-surface); border: 1px solid var(--pb-border); border-radius: 22px; padding: clamp(1.8rem, 4vw, 3rem); }
    .pb-form { display: flex; flex-direction: column; gap: 0.8rem; }
    .pb-form input { width: 100%; padding: 0.85rem 1rem; border-radius: 12px; border: 1px solid var(--pb-border); background: var(--pb-bg); color: var(--pb-ink); font: inherit; font-size: 0.92rem; }
    .pb-form input::placeholder { color: var(--pb-muted); opacity: 0.8; }
    .pb-cta-box { background: linear-gradient(135deg, color-mix(in srgb, var(--pb-accent) 16%, var(--pb-surface)), var(--pb-surface)); border: 1px solid color-mix(in srgb, var(--pb-accent) 38%, var(--pb-border)); border-radius: 22px; padding: clamp(2rem, 4.5vw, 3.2rem); display: flex; justify-content: space-between; align-items: center; gap: 2rem; flex-wrap: wrap; }
    .pb-cta-box > div:first-child { max-width: 600px; }
    .pb-cta-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
    .pb-btn { display: inline-flex; align-items: center; justify-content: center; text-align: center; gap: 0.5rem; padding: 0.88rem 1.45rem; border-radius: 999px; font-weight: 700; font-size: 0.9rem; text-decoration: none; border: 1px solid transparent; cursor: pointer; transition: transform .2s ease, opacity .2s ease; }
    .pb-btn:hover { transform: translateY(-1px); }
    .pb-btn-primary { background: var(--pb-accent); color: var(--pb-accent-contrast, #fff); }
    .pb-btn-ghost { background: transparent; color: var(--pb-ink); border-color: var(--pb-border); }
    .pb-card-pain { border-top: 3px solid #EF4444; }
    .pb-pain-badge { display: inline-block; width: fit-content; font-size: 0.68rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; color: {{ $pbIsDark ? '#FCA5A5' : '#B91C1C' }}; }
    .pb-contrast-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.4rem; }
    .pb-contrast-card { background: var(--pb-surface); border: 1px solid var(--pb-border); border-radius: 18px; padding: 1.75rem; }
    .pb-contrast-bad { border-color: rgba(239, 68, 68, 0.28); }
    .pb-contrast-good { border-color: color-mix(in srgb, var(--pb-accent) 48%, var(--pb-border)); background: linear-gradient(180deg, color-mix(in srgb, var(--pb-accent) 8%, var(--pb-surface)), var(--pb-surface)); }
    .pb-contrast-tag { display: inline-block; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 1rem; color: var(--pb-ink); }
    .pb-contrast-card ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.75rem; }
    .pb-contrast-card li { display: flex; align-items: flex-start; gap: 0.65rem; font-size: 0.92rem; line-height: 1.5; color: var(--pb-muted); }
    .pb-x { color: #EF4444; font-weight: 800; flex-shrink: 0; }
    .pb-v { color: var(--pb-accent-text, var(--pb-accent)); font-weight: 800; flex-shrink: 0; }
    .pb-bridge { margin-top: 1.5rem; padding: 1rem 1.35rem; border-radius: 14px; border: 1px solid var(--pb-border); background: var(--pb-surface); display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; font-size: 0.92rem; font-weight: 600; color: var(--pb-ink); }
    .pb-diff-mini { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-top: 1.15rem; }
    .pb-diff-chip { padding: 0.75rem 0.9rem; border-radius: 12px; border: 1px solid var(--pb-border); background: var(--pb-surface); }
    .pb-diff-chip strong { display: block; font-size: 0.8rem; color: var(--pb-ink); margin-bottom: 0.2rem; }
    .pb-diff-chip span { font-size: 0.76rem; color: var(--pb-muted); line-height: 1.45; }
    @media (max-width: 960px) {
        .pb-grid-4, .pb-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .pb-about, .pb-faq-layout, .pb-briefing, .pb-contrast-grid, .pb-diff-mini { grid-template-columns: 1fr; }
        .pb-gallery { grid-template-columns: 1fr 1fr; }
        .pb-shot-wide { grid-column: span 2; }
    }
    @media (max-width: 640px) {
        .pb-grid-4, .pb-grid-3, .pb-grid-2, .pb-gallery { grid-template-columns: 1fr; }
        .pb-shot-wide { grid-column: span 1; aspect-ratio: 4 / 3; }
        .pb-about-media { aspect-ratio: 4 / 3; }
        .pb-cta-actions, .pb-capture-actions { width: 100%; }
        .pb-cta-actions .pb-btn, .pb-capture-actions .pb-btn { width: 100%; }
    }
</style>
