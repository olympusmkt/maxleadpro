{{-- Hover Live Preview com Auto-Scroll lento (somente PC / pointer fine) --}}
<style>
    .mlp-hover-preview {
        position: fixed;
        z-index: 9990;
        width: 440px;
        background: #0C0C0F;
        border: 1px solid rgba(244, 238, 228, 0.22);
        border-radius: 12px;
        box-shadow: 0 28px 70px rgba(0, 0, 0, 0.72), 0 0 0 1px rgba(255, 255, 255, 0.04);
        overflow: hidden;
        pointer-events: none;
        opacity: 0;
        transform: translateY(6px) scale(0.98);
        transition: opacity 0.18s ease, transform 0.18s ease;
        display: none;
    }
    .mlp-hover-preview.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .mlp-hp-head {
        height: 30px;
        padding: 0 0.7rem;
        background: rgba(255, 255, 255, 0.03);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.68rem;
        color: rgba(244, 238, 228, 0.85);
    }
    .mlp-hp-head strong {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-weight: 600;
    }
    .mlp-hp-badge {
        font-size: 0.6rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(235, 228, 218, 0.55);
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .mlp-hp-dot {
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background: #34D399;
    }
    .mlp-hp-stage {
        position: relative;
        width: 440px;
        height: 310px;
        background: #08080A;
        overflow: hidden;
    }
    .mlp-hp-loader {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        color: rgba(235, 228, 218, 0.55);
        background: #08080A;
        z-index: 2;
        transition: opacity 0.2s ease;
    }
    .mlp-hp-loader.is-hidden {
        opacity: 0;
        pointer-events: none;
    }
    .mlp-hp-iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 1280px;
        height: 902px;
        border: 0;
        background: #FFFFFF;
        transform: scale(0.34375);
        transform-origin: top left;
        pointer-events: none;
    }
</style>

<div id="mlpHoverPreview" class="mlp-hover-preview" aria-hidden="true">
    <div class="mlp-hp-head">
        <strong id="mlpHpTitle">Preview</strong>
        <span class="mlp-hp-badge"><span class="mlp-hp-dot"></span> Auto-scroll</span>
    </div>
    <div class="mlp-hp-stage">
        <div id="mlpHpLoader" class="mlp-hp-loader">Carregando preview...</div>
        <iframe id="mlpHpIframe" class="mlp-hp-iframe" title="Preview rápido" tabindex="-1"></iframe>
    </div>
</div>

<script>
    (function () {
        const isDesktopPointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!isDesktopPointer) return;

        // 1. Auto-scroll lento em iframes já embutidos (cards dos 6 Estilos Oficiais na Biblioteca)
        function bindInlineAutoScroll() {
            document.querySelectorAll('.lib-official-card').forEach((card) => {
                if (card.dataset.hpInlineBound) return;
                card.dataset.hpInlineBound = '1';
                const iframe = card.querySelector('.lib-thumb-iframe');
                if (!iframe) return;

                let rafId = null;
                let lastTs = 0;

                const stopScroll = (resetTop) => {
                    if (rafId) {
                        cancelAnimationFrame(rafId);
                        rafId = null;
                    }
                    lastTs = 0;
                    if (resetTop) {
                        try {
                            iframe.contentWindow?.scrollTo({ top: 0, behavior: 'smooth' });
                        } catch (_) {}
                    }
                };

                card.addEventListener('mouseenter', () => {
                    if (reducedMotion) return;
                    stopScroll(false);
                    const tick = (ts) => {
                        if (!lastTs) lastTs = ts;
                        const dt = Math.min(64, ts - lastTs) / 1000;
                        lastTs = ts;
                        try {
                            const win = iframe.contentWindow;
                            const doc = win?.document;
                            if (win && doc) {
                                const maxY = Math.max(0, (doc.documentElement.scrollHeight || doc.body.scrollHeight) - win.innerHeight);
                                if (maxY > 20) {
                                    const nextY = win.scrollY + (95 * dt);
                                    if (nextY >= maxY) {
                                        win.scrollTo(0, maxY);
                                        return;
                                    }
                                    win.scrollTo(0, nextY);
                                }
                            }
                        } catch (_) {
                            return;
                        }
                        rafId = requestAnimationFrame(tick);
                    };
                    rafId = requestAnimationFrame(tick);
                });

                card.addEventListener('mouseleave', () => stopScroll(true));
            });
        }

        // 2. Popover flutuante de preview ao vivo com auto-scroll para todos os demais cards (Biblioteca + Estúdio)
        const popover = document.getElementById('mlpHoverPreview');
        const hpTitle = document.getElementById('mlpHpTitle');
        const hpLoader = document.getElementById('mlpHpLoader');
        const hpIframe = document.getElementById('mlpHpIframe');
        if (!popover || !hpIframe) return;

        let intentTimer = null;
        let scrollRaf = null;
        let scrollLastTs = 0;
        let currentUrl = '';

        function stopPopoverScroll() {
            if (scrollRaf) {
                cancelAnimationFrame(scrollRaf);
                scrollRaf = null;
            }
            scrollLastTs = 0;
        }

        function startPopoverScroll() {
            if (reducedMotion) return;
            stopPopoverScroll();
            const tick = (ts) => {
                if (!scrollLastTs) scrollLastTs = ts;
                const dt = Math.min(64, ts - scrollLastTs) / 1000;
                scrollLastTs = ts;
                try {
                    const win = hpIframe.contentWindow;
                    const doc = win?.document;
                    if (win && doc) {
                        const maxY = Math.max(0, (doc.documentElement.scrollHeight || doc.body.scrollHeight) - win.innerHeight);
                        if (maxY > 20) {
                            const nextY = win.scrollY + (90 * dt);
                            if (nextY >= maxY) {
                                win.scrollTo(0, maxY);
                                return;
                            }
                            win.scrollTo(0, nextY);
                        }
                    }
                } catch (_) {
                    return;
                }
                scrollRaf = requestAnimationFrame(tick);
            };
            scrollRaf = requestAnimationFrame(tick);
        }

        function positionPopover(card) {
            const rect = card.getBoundingClientRect();
            const popW = 440;
            const popH = 342;
            const gap = 14;
            const vw = window.innerWidth;
            const vh = window.innerHeight;

            let left = rect.right + gap;
            if (left + popW > vw - 12) {
                left = rect.left - popW - gap;
            }
            if (left < 12) {
                left = Math.max(12, Math.min(vw - popW - 12, rect.left + (rect.width - popW) / 2));
            }

            let top = rect.top + (rect.height - popH) / 2;
            top = Math.max(12, Math.min(vh - popH - 12, top));

            popover.style.left = Math.round(left) + 'px';
            popover.style.top = Math.round(top) + 'px';
        }

        function showPopover(card, url, name) {
            if (!url) return;
            hpTitle.textContent = name || 'Preview';
            positionPopover(card);
            popover.style.display = 'block';
            requestAnimationFrame(() => popover.classList.add('is-visible'));

            if (currentUrl !== url) {
                currentUrl = url;
                stopPopoverScroll();
                hpLoader.classList.remove('is-hidden');
                hpIframe.onload = () => {
                    hpLoader.classList.add('is-hidden');
                    try { hpIframe.contentWindow?.scrollTo(0, 0); } catch (_) {}
                    setTimeout(startPopoverScroll, 280);
                };
                hpIframe.src = url;
            } else {
                hpLoader.classList.add('is-hidden');
                try { hpIframe.contentWindow?.scrollTo(0, 0); } catch (_) {}
                setTimeout(startPopoverScroll, 220);
            }
        }

        function hidePopover() {
            if (intentTimer) {
                clearTimeout(intentTimer);
                intentTimer = null;
            }
            stopPopoverScroll();
            popover.classList.remove('is-visible');
            setTimeout(() => {
                if (!popover.classList.contains('is-visible')) {
                    popover.style.display = 'none';
                }
            }, 190);
        }

        function resolveCardPreview(card) {
            const explicitUrl = card.dataset.hoverPreviewUrl || card.dataset.previewUrl;
            const mockupLink = card.querySelector('.lib-mockup-link, a[href*="/mockup/"]');
            const url = explicitUrl || (mockupLink ? mockupLink.href : '');
            const name = card.dataset.previewName || card.dataset.name || card.querySelector('.lib-card-name, .tpl-name, .ai-picker-name, strong')?.textContent?.trim() || 'Preview';
            return { url, name };
        }

        function bindFloatingHoverCards() {
            document.querySelectorAll('.lib-card, #templateGrid .tpl-card, .ai-picker-item, .ai-model-hub-card, [data-hover-preview-url]').forEach((card) => {
                if (card.dataset.hpFloatBound) return;
                card.dataset.hpFloatBound = '1';

                const delay = card.classList.contains('ai-picker-item') ? 130 : 210;

                card.addEventListener('mouseenter', () => {
                    if (intentTimer) clearTimeout(intentTimer);
                    intentTimer = setTimeout(() => {
                        const { url, name } = resolveCardPreview(card);
                        if (url) showPopover(card, url, name);
                    }, delay);
                });

                card.addEventListener('mouseleave', hidePopover);
                card.addEventListener('mousedown', hidePopover);
            });
        }

        window.bindMlpHoverPreviews = () => {
            bindInlineAutoScroll();
            bindFloatingHoverCards();
        };
        window.mlpHideHoverPreview = hidePopover;

        window.addEventListener('scroll', hidePopover, { passive: true });
        document.addEventListener('DOMContentLoaded', () => {
            bindInlineAutoScroll();
            bindFloatingHoverCards();
        });
    })();
</script>
