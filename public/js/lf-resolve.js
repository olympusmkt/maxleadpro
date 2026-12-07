// ============================================================================
// LF RESOLVE — LOPES FERREIRA CONSULTORIA FINANCEIRA
// Interactive Engine: Hero 3D Stage + 4 Bespoke Animated Consultation Scenes
// + Rating Simulator + FAQ + WhatsApp Modal
// ============================================================================

const WHATSAPP_NUMBER = '5562982037925';

// ============================================================================
// 1. HERO 3D MULTI-VIEW & MOUSE TILT STAGE
// ============================================================================
const heroViews = {
    credito: {
        src: (window.LF_RESOLVE_ASSETS && window.LF_RESOLVE_ASSETS.hero) || '/images/lf-resolve/hero-credito.png',
        label: 'RECUPERE SEU CRÉDITO',
        dark: false,
        modeClass: ''
    },
    selo: {
        src: (window.LF_RESOLVE_ASSETS && window.LF_RESOLVE_ASSETS.logo) || '/images/lf-resolve/logo-lf-resolve.png',
        label: 'LOPES FERREIRA CONSULTORIA',
        dark: false,
        modeClass: 'is-crest-view'
    },
    boavista: {
        src: (window.LF_RESOLVE_ASSETS && window.LF_RESOLVE_ASSETS.boavista) || '/images/lf-resolve/logo-boa-vista2.png',
        label: 'REGULARIZAÇÃO BOA VISTA SCPC',
        dark: false,
        modeClass: 'is-logo-view'
    },
    serasa: {
        src: (window.LF_RESOLVE_ASSETS && window.LF_RESOLVE_ASSETS.serasa) || '/images/lf-resolve/logo-serasa.png',
        label: 'REGULARIZAÇÃO SERASA',
        dark: false,
        modeClass: 'is-logo-view'
    },
    spc: {
        src: (window.LF_RESOLVE_ASSETS && window.LF_RESOLVE_ASSETS.spc) || '/images/lf-resolve/logo-spc.jpg',
        label: 'REGULARIZAÇÃO SPC BRASIL',
        dark: false,
        modeClass: 'is-logo-view'
    }
};

const viewOrder = ['credito', 'selo', 'boavista', 'serasa', 'spc'];
let currentViewIdx = 0;
let autoOrbitTimer = null;

let autoOrbitPaused = false;

function setHeroView(key, btnEl) {
    const img = document.getElementById('heroProductImg');
    const card = document.getElementById('heroStageCard');
    const label = document.getElementById('angleLabel');
    const cfg = heroViews[key];
    if (!cfg || !img || !card) return;

    currentViewIdx = viewOrder.indexOf(key);
    document.querySelectorAll('.angle-btn').forEach(b => b.classList.remove('active'));
    if (btnEl) {
        btnEl.classList.add('active');
    } else {
        const match = document.querySelector(`.angle-btn[data-angle="${key}"]`);
        if (match) match.classList.add('active');
    }

    img.classList.add('switching');
    setTimeout(() => {
        img.src = cfg.src;
        if (label) label.textContent = cfg.label;
        card.classList.toggle('dark-xray', cfg.dark);
        card.classList.remove('is-logo-view', 'is-crest-view');
        if (cfg.modeClass) card.classList.add(cfg.modeClass);
        img.classList.remove('switching');
    }, 170);
}

function startAutoOrbit() {
    if (autoOrbitTimer) return;
    const btn = document.getElementById('autoOrbitBtn');
    if (btn) btn.classList.add('active');
    autoOrbitTimer = setInterval(() => {
        if (!autoOrbitPaused) {
            currentViewIdx = (currentViewIdx + 1) % viewOrder.length;
            setHeroView(viewOrder[currentViewIdx]);
        }
    }, 3000);
}

function toggleAutoOrbit() {
    const btn = document.getElementById('autoOrbitBtn');
    if (!btn) return;
    if (autoOrbitTimer) {
        clearInterval(autoOrbitTimer);
        autoOrbitTimer = null;
        btn.classList.remove('active');
    } else {
        startAutoOrbit();
    }
}

const viewport = document.getElementById('stageViewport');
const stageObj = document.getElementById('stageObject');
const heroCard = document.getElementById('heroStageCard');
let dragStartX = null;

if (viewport && stageObj) {
    viewport.addEventListener('mousemove', (e) => {
        const rect = viewport.getBoundingClientRect();
        const nx = (e.clientX - rect.left) / rect.width - 0.5;
        const ny = (e.clientY - rect.top) / rect.height - 0.5;
        stageObj.style.transform = `rotateY(${nx * 16}deg) rotateX(${-ny * 12}deg) scale(1.02)`;
    });

    viewport.addEventListener('mouseenter', () => {
        autoOrbitPaused = true;
    });

    viewport.addEventListener('mouseleave', () => {
        stageObj.style.transform = 'rotateY(0deg) rotateX(0deg) scale(1)';
        dragStartX = null;
        autoOrbitPaused = false;
    });

    viewport.addEventListener('mousedown', (e) => {
        dragStartX = e.clientX;
        autoOrbitPaused = true;
    });
    viewport.addEventListener('mouseup', (e) => {
        if (dragStartX === null) return;
        const delta = e.clientX - dragStartX;
        if (Math.abs(delta) > 45) {
            currentViewIdx = delta > 0
                ? (currentViewIdx + 1) % viewOrder.length
                : (currentViewIdx - 1 + viewOrder.length) % viewOrder.length;
            setHeroView(viewOrder[currentViewIdx]);
        }
        dragStartX = null;
    });
}

if (heroCard) {
    heroCard.addEventListener('click', () => {
        autoOrbitPaused = true;
        // Optional: resume after some time or keep paused until mouseleave
    });
}

// ============================================================================
// 2. STEP-BY-STEP ANIMATED CONSULTATION ENGINE (4 BESPOKE SCENES)
// ============================================================================
const journeySteps = [
    {
        sceneId: 'sceneForm',
        code: 'ETAPA 01 // ENVIO PROTEGIDO LGPD',
        title: '1. Envie seus dados',
        desc: 'Com total segurança sob as normas da LGPD. Todas as informações e documentos enviados são tratados com total sigilo, segurança e confidencialidade.',
        m1Label: 'Proteção de Dados',
        m1Val: 'Normas LGPD',
        m2Label: 'Privacidade',
        m2Val: '100% Sigiloso',
        sliderVal: 25,
        status: 'ETAPA 01 // FORMULÁRIO SEGURO SOB NORMAS DA LGPD'
    },
    {
        sceneId: 'sceneLoupe',
        code: 'ETAPA 02 // VARREDURA CADASTRAL & RATING',
        title: '2. Análise Completa',
        desc: 'Realizamos uma consulta aprofundada nos órgãos Serasa, SPC, cadastros públicos e na classificação interna de Rating para identificar exatamente o que impede seu crédito.',
        m1Label: 'Órgãos Analisados',
        m1Val: 'Serasa • SPC • Cadastros',
        m2Label: 'Indicador Bancário',
        m2Val: 'Rating & Score',
        sliderVal: 50,
        status: 'ETAPA 02 // ANÁLISE COMPLETA: SERASA, CADASTROS E RATING'
    },
    {
        sceneId: 'sceneChecklist',
        code: 'ETAPA 03 // ESTRATÉGIA SOB MEDIDA',
        title: '3. Plano Personalizado',
        desc: 'Montamos um roteiro exclusivo para o seu perfil: Limpa Nome Pro 1 com blindagem jurídica, elevação do Rating comercial e soluções de crédito compatíveis.',
        m1Label: 'Estratégia',
        m1Val: 'Sob Medida',
        m2Label: 'Aplicação',
        m2Val: 'CPF • MEI • CNPJ',
        sliderVal: 75,
        status: 'ETAPA 03 // PLANO PERSONALIZADO COM CHECKLIST ESTRATÉGICO'
    },
    {
        sceneId: 'sceneWhatsApp',
        code: 'ETAPA 04 // ACOMPANHAMENTO DE 12 MESES',
        title: '4. Assessoria',
        desc: 'Acompanhamento completo por um ano diretamente com nossa equipe no WhatsApp, garantindo suporte contínuo para regularização e evolução do seu crédito.',
        m1Label: 'Acompanhamento',
        m1Val: 'Completo por 1 Ano',
        m2Label: 'Canal Direto',
        m2Val: 'WhatsApp Dedicado',
        sliderVal: 100,
        status: 'ETAPA 04 // ASSESSORIA COMPLETA POR UM ANO VIA WHATSAPP'
    }
];

let currentJourneyIdx = 0;
let sceneTimers = [];

function clearSceneTimers() {
    sceneTimers.forEach(t => clearTimeout(t));
    sceneTimers = [];
}

function scheduleScene(fn, delay) {
    const id = setTimeout(fn, delay);
    sceneTimers.push(id);
    return id;
}

// --- 3.1 ANIMATION: FORM BEING FILLED ---
function playFormAnimation() {
    clearSceneTimers();
    const fields = [
        { id: 'afName', value: 'Maria Fernanda Oliveira' },
        { id: 'afCpf', value: '***.482.910-** (LGPD)' },
        { id: 'afPhone', value: '(62) 98203-7925' },
        { id: 'afGoal', value: 'Limpa Nome Pro 1 + Rating' }
    ];
    const submitBtn = document.getElementById('afSubmitBtn');

    // Reset all fields
    fields.forEach(f => {
        const box = document.getElementById(f.id);
        if (!box) return;
        box.classList.remove('typing', 'filled');
        const txt = box.querySelector('.anim-text');
        if (txt) txt.innerHTML = '';
    });
    if (submitBtn) {
        submitBtn.classList.remove('sent');
        submitBtn.innerHTML = '<i class="fas fa-lock"></i> Enviar Dados com Sigilo LGPD';
    }

    let delay = 100;
    fields.forEach((f) => {
        scheduleScene(() => {
            const box = document.getElementById(f.id);
            if (!box) return;
            box.classList.add('typing');
            const txt = box.querySelector('.anim-text');
            let charIdx = 0;
            function typeNext() {
                if (currentJourneyIdx !== 0) return;
                charIdx++;
                if (txt) {
                    txt.innerHTML = f.value.slice(0, charIdx) + (charIdx < f.value.length ? '<span class="anim-caret"></span>' : '');
                }
                if (charIdx < f.value.length) {
                    scheduleScene(typeNext, 20);
                } else {
                    box.classList.remove('typing');
                    box.classList.add('filled');
                }
            }
            typeNext();
        }, delay);
        delay += (f.value.length * 22) + 150;
    });

    scheduleScene(() => {
        if (submitBtn) {
            submitBtn.classList.add('sent');
            submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Dados Recebidos com Sigilo LGPD!';
        }
    }, delay + 120);

    // Smooth loop while user remains on step 1
    scheduleScene(() => {
        if (currentJourneyIdx === 0) playFormAnimation();
    }, delay + 3400);
}

// --- 3.2 ANIMATION: MAGNIFYING GLASS SCANNING & CHECKING ITEMS ---
function playLoupeAnimation() {
    clearSceneTimers();
    const stage = document.querySelector('#sceneLoupe .anim-loupe-stage');
    const items = Array.from(document.querySelectorAll('#sceneLoupe .loupe-item'));
    const loupe = document.getElementById('floatingLoupe');

    function moveLoupeToItem(item, idx) {
        if (!loupe || !stage || !item) return;
        const stageRect = stage.getBoundingClientRect();
        const itemRect = item.getBoundingClientRect();
        const loupeH = loupe.offsetHeight || 56;
        if (stageRect.height > 0 && itemRect.height > 0) {
            const topPx = Math.max(44, (itemRect.top - stageRect.top) + (itemRect.height - loupeH) / 2);
            loupe.style.top = Math.round(topPx) + 'px';
        } else {
            loupe.style.top = (56 + idx * 62) + 'px';
        }
        const isMobile = window.innerWidth <= 768;
        loupe.style.right = isMobile ? '10px' : (idx % 2 === 0 ? '26px' : '54px');
    }

    items.forEach(item => {
        item.classList.remove('scanning', 'checked');
        const badge = item.querySelector('.loupe-badge');
        if (badge) badge.innerHTML = '<i class="fas fa-clock"></i> Aguardando';
    });

    // Bring the magnifier back for a new scan pass.
    if (loupe) loupe.style.opacity = '1';

    if (items[0]) moveLoupeToItem(items[0], 0);

    items.forEach((item, idx) => {
        const startAt = 300 + idx * 1050;
        scheduleScene(() => {
            if (currentJourneyIdx !== 1) return;
            moveLoupeToItem(item, idx);
            item.classList.add('scanning');
            const badge = item.querySelector('.loupe-badge');
            if (badge) badge.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analisando';
        }, startAt);

        scheduleScene(() => {
            if (currentJourneyIdx !== 1) return;
            item.classList.remove('scanning');
            item.classList.add('checked');
            const badge = item.querySelector('.loupe-badge');
            if (badge) badge.innerHTML = '<i class="fas fa-check-circle"></i> ' + (item.dataset.ok || 'Verificado');
        }, startAt + 680);
    });

    // Park the magnifier out of the way once every row is verified, otherwise
    // it stays on top of the last status badge and hides its label.
    scheduleScene(() => {
        if (currentJourneyIdx === 1 && loupe) loupe.style.opacity = '0';
    }, 300 + items.length * 1050 + 900);

    scheduleScene(() => {
        if (currentJourneyIdx === 1) playLoupeAnimation();
    }, 300 + items.length * 1050 + 2600);
}

// --- 3.3 ANIMATION: 3D CHECKLIST WITH ANIMATED CHECKBOXES ---
function playChecklistAnimation() {
    clearSceneTimers();
    const items = Array.from(document.querySelectorAll('#sceneChecklist .cl3d-item'));
    const bar = document.getElementById('cl3dBar');
    const pct = document.getElementById('cl3dPct');

    items.forEach(i => i.classList.remove('done'));
    if (bar) bar.style.width = '0%';
    if (pct) pct.textContent = '0% Concluído';

    items.forEach((item, idx) => {
        scheduleScene(() => {
            if (currentJourneyIdx !== 2) return;
            item.classList.add('done');
            const progress = Math.round(((idx + 1) / items.length) * 100);
            if (bar) bar.style.width = progress + '%';
            if (pct) pct.textContent = `${progress}% Pronto`;
        }, 420 + idx * 920);
    });

    scheduleScene(() => {
        if (currentJourneyIdx === 2) playChecklistAnimation();
    }, 420 + items.length * 920 + 2800);
}

// --- 3.4 ANIMATION: WHATSAPP DIALOGUE & VERIFICATIONS ---
function playWhatsAppAnimation() {
    clearSceneTimers();
    const msgs = Array.from(document.querySelectorAll('#sceneWhatsApp .wa-msg'));
    const typing = document.getElementById('waTyping');
    const verify = document.getElementById('waVerifyStrip');

    msgs.forEach(m => m.classList.remove('show'));
    if (typing) typing.classList.remove('show');
    if (verify) verify.classList.remove('show');

    // Step 1: Specialist typing -> Msg 1
    scheduleScene(() => { if (typing) typing.classList.add('show'); }, 220);
    scheduleScene(() => {
        if (typing) typing.classList.remove('show');
        if (msgs[0]) msgs[0].classList.add('show');
    }, 1050);

    // Step 2: Client replies -> Msg 2
    scheduleScene(() => {
        if (msgs[1]) msgs[1].classList.add('show');
    }, 2050);

    // Step 3: Specialist typing -> Msg 3 + Verification strip
    scheduleScene(() => { if (typing) typing.classList.add('show'); }, 2750);
    scheduleScene(() => {
        if (typing) typing.classList.remove('show');
        if (msgs[2]) msgs[2].classList.add('show');
    }, 3650);

    scheduleScene(() => {
        if (verify) verify.classList.add('show');
    }, 4250);

    scheduleScene(() => {
        if (currentJourneyIdx === 3) playWhatsAppAnimation();
    }, 7600);
}

let journeyAutoPlayTimer = null;
let journeyAutoPlayPaused = false;

function startJourneyAutoPlay() {
    if (journeyAutoPlayTimer) return;
    journeyAutoPlayTimer = setInterval(() => {
        if (!journeyAutoPlayPaused) {
            nextJourneyStep();
        }
    }, 12000); // 12 seconds per step

    const consoleSection = document.querySelector('.exploded-console');
    if (consoleSection) {
        consoleSection.addEventListener('mouseenter', () => { journeyAutoPlayPaused = true; });
        consoleSection.addEventListener('mouseleave', () => { journeyAutoPlayPaused = false; });
        consoleSection.addEventListener('click', () => { journeyAutoPlayPaused = true; });
    }
}

function selectJourneyStep(idx, syncSlider = true) {
    const step = journeySteps[idx];
    if (!step) return;
    currentJourneyIdx = idx;

    const codeEl = document.getElementById('readoutCode');
    const titleEl = document.getElementById('readoutTitle');
    const descEl = document.getElementById('readoutDesc');
    const m1L = document.getElementById('metric1Label');
    const m1V = document.getElementById('metric1Val');
    const m2L = document.getElementById('metric2Label');
    const m2V = document.getElementById('metric2Val');
    const statusEl = document.getElementById('explodeStatus');
    const percentEl = document.getElementById('explodePercent');
    const sliderEl = document.getElementById('explodeSlider');

    if (codeEl) codeEl.textContent = step.code;
    if (titleEl) titleEl.textContent = step.title;
    if (descEl) descEl.textContent = step.desc;
    if (m1L) m1L.textContent = step.m1Label;
    if (m1V) m1V.textContent = step.m1Val;
    if (m2L) m2L.textContent = step.m2Label;
    if (m2V) m2V.textContent = step.m2Val;
    if (statusEl) statusEl.textContent = step.status;
    if (percentEl) percentEl.textContent = `Passo ${idx + 1} de 4`;
    if (syncSlider && sliderEl) sliderEl.value = step.sliderVal;

    // Activate matching visual scene
    document.querySelectorAll('.lf-scene').forEach(s => {
        s.classList.toggle('active', s.id === step.sceneId);
    });

    document.querySelectorAll('.layer-pill, .lf-track-row').forEach(el => {
        el.classList.toggle('active', Number(el.dataset.step) === idx);
    });

    // Launch bespoke animation for the active step
    if (idx === 0) playFormAnimation();
    else if (idx === 1) playLoupeAnimation();
    else if (idx === 2) playChecklistAnimation();
    else if (idx === 3) playWhatsAppAnimation();
}

function updateJourneySlider(val) {
    const num = Number(val);
    let idx = 0;
    if (num >= 88) idx = 3;
    else if (num >= 62) idx = 2;
    else if (num >= 37) idx = 1;
    else idx = 0;
    if (idx !== currentJourneyIdx) {
        selectJourneyStep(idx, false);
    }
    const percentEl = document.getElementById('explodePercent');
    if (percentEl) percentEl.textContent = `Passo ${idx + 1} de 4`;
}

function nextJourneyStep() {
    const nextIdx = (currentJourneyIdx + 1) % journeySteps.length;
    selectJourneyStep(nextIdx, true);
}

// ============================================================================
// 3. INTERACTIVE RATING & SCORE EVOLUTION SIMULATOR (BENTO)
// ============================================================================
const ratingPresets = {
    negativado: {
        desc: 'Cenário inicial: restrições no Serasa e SPC impedem financiamentos, cartões de crédito, empréstimos e diversas oportunidades financeiras.',
        bars: [18, 22, 20, 26, 15, 24, 28]
    },
    limpanome: {
        desc: 'Limpa Nome Pro 1: blindagem jurídica voltada à exclusão das restrições nos sistemas de consulta para recolocar seu CPF no mercado.',
        bars: [68, 74, 62, 66, 70, 72, 74]
    },
    rating: {
        desc: 'Rating Comercial & Aumento de Score: fortalecimento da classificação interna confidencial que os bancos usam para avaliar risco de crédito.',
        bars: [84, 88, 82, 90, 92, 86, 90]
    },
    credito: {
        desc: 'CPF Regularizado: maior facilidade para conseguir crédito, aprovação de cartões, melhores condições de financiamento e tranquilidade financeira.',
        bars: [95, 97, 94, 96, 98, 95, 97]
    }
};

const ratingOrder = ['negativado', 'limpanome', 'rating', 'credito'];
let currentRatingIdx = 0;
let ratingAutoPlayTimer = null;
let ratingAutoPlayPaused = false;

function setRatingPreset(key, btnEl) {
    const preset = ratingPresets[key];
    if (!preset) return;

    currentRatingIdx = ratingOrder.indexOf(key);

    document.querySelectorAll('.eq-tab').forEach(t => t.classList.remove('active'));
    if (btnEl) {
        btnEl.classList.add('active');
    } else {
        const match = document.querySelectorAll('.eq-tab')[currentRatingIdx];
        if (match) match.classList.add('active');
    }

    const desc = document.getElementById('eqDesc');
    if (desc) desc.textContent = preset.desc;
    const bars = document.querySelectorAll('#eqBars .eq-bar');
    bars.forEach((bar, i) => {
        bar.style.height = (preset.bars[i] || 50) + '%';
    });
}

function startRatingAutoPlay() {
    if (ratingAutoPlayTimer) return;

    const bentoItem = document.querySelector('.bento-1');
    if (bentoItem) {
        bentoItem.addEventListener('mouseenter', () => { ratingAutoPlayPaused = true; });
        bentoItem.addEventListener('mouseleave', () => { ratingAutoPlayPaused = false; });
        bentoItem.addEventListener('click', () => { ratingAutoPlayPaused = true; });
    }

    ratingAutoPlayTimer = setInterval(() => {
        if (!ratingAutoPlayPaused) {
            currentRatingIdx = (currentRatingIdx + 1) % ratingOrder.length;
            setRatingPreset(ratingOrder[currentRatingIdx]);
        }
    }, 4000);
}

// ============================================================================
// 4. CONSULTATION MODAL -> DIRECT WHATSAPP HANDOFF
// ============================================================================
function openOrderModal(serviceName) {
    const modal = document.getElementById('orderModal');
    const select = document.getElementById('modalEdition');
    if (select && serviceName) {
        let found = false;
        Array.from(select.options).forEach(opt => {
            if (opt.value === serviceName) found = true;
        });
        if (!found) {
            const opt = new Option(serviceName, serviceName, true, true);
            select.add(opt, 0);
        }
        select.value = serviceName;
    }
    const form = document.getElementById('orderForm');
    const success = document.getElementById('orderSuccess');
    if (form) form.style.display = 'block';
    if (success) success.style.display = 'none';
    if (modal) modal.classList.add('open');
}

function closeOrderModal() {
    const modal = document.getElementById('orderModal');
    if (modal) modal.classList.remove('open');
}

const modalBackdrop = document.getElementById('orderModal');
if (modalBackdrop) {
    modalBackdrop.addEventListener('click', (e) => {
        if (e.target.id === 'orderModal') closeOrderModal();
    });
}

function submitConsultation(e) {
    e.preventDefault();
    const service = document.getElementById('modalEdition')?.value || 'Diagnóstico Financeiro';
    const name = document.getElementById('modalName')?.value.trim() || '';
    const phone = document.getElementById('modalPhone')?.value.trim() || '';
    const msg = `Olá, Lopes Ferreira Consultoria Financeira! Meu nome é ${name} (${phone}). Solicito meu diagnóstico financeiro confidencial sobre: ${service}.`;
    const waUrl = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(msg)}`;

    const waBtn = document.getElementById('whatsappDirectLink');
    if (waBtn) waBtn.href = waUrl;

    document.getElementById('orderForm').style.display = 'none';
    document.getElementById('orderSuccess').style.display = 'block';
    window.open(waUrl, '_blank', 'noopener');
}

// ============================================================================
// 5. FAQ ACCORDION, SCROLL PROGRESS & REVEAL
// ============================================================================
document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', () => {
        const parent = q.parentElement;
        const isActive = parent.classList.contains('active');
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
        if (!isActive) parent.classList.add('active');
    });
});

const revealEls = document.querySelectorAll('.reveal');
function checkReveal() {
    revealEls.forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight - 60) {
            el.classList.add('visible');
        }
    });
}

function updateFloatCtaVisibility() {
    const floatBtn = document.querySelector('.float-cta');
    if (!floatBtn) return;
    const hero = document.getElementById('top');
    const passedHero = hero
        ? hero.getBoundingClientRect().bottom <= 80
        : window.scrollY > window.innerHeight * 0.85;
    floatBtn.classList.toggle('is-visible', passedHero);
}

window.addEventListener('scroll', () => {
    const header = document.getElementById('header');
    const bar = document.getElementById('progress-bar');
    if (header) header.classList.toggle('scrolled', window.scrollY > 50);
    if (bar) {
        const total = document.documentElement.scrollHeight - window.innerHeight;
        bar.style.width = ((window.scrollY / Math.max(1, total)) * 100) + '%';
    }
    updateFloatCtaVisibility();
    checkReveal();
});

// ============================================================================
// 6. LAZY LOADING ANIMATION TRIGGERS (INTERSECTION OBSERVER)
// ============================================================================
function initLazyAnimations() {
    const observerOptions = {
        threshold: 0.25
    };

    const animationObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.id;
                if (id === 'top' || id === 'heroStageCard') {
                    startAutoOrbit();
                } else if (id === 'como-funciona') {
                    selectJourneyStep(0, true);
                    startJourneyAutoPlay();
                } else if (entry.target.classList.contains('bento-1')) {
                    startRatingAutoPlay();
                }
            } else {
                const id = entry.target.id;
                if (id === 'top' || id === 'heroStageCard') {
                    if (autoOrbitTimer) { clearInterval(autoOrbitTimer); autoOrbitTimer = null; }
                } else if (id === 'como-funciona') {
                    if (journeyAutoPlayTimer) { clearInterval(journeyAutoPlayTimer); journeyAutoPlayTimer = null; }
                } else if (entry.target.classList.contains('bento-1')) {
                    if (ratingAutoPlayTimer) { clearInterval(ratingAutoPlayTimer); ratingAutoPlayTimer = null; }
                }
            }
        });
    }, observerOptions);

    const hero = document.getElementById('top');
    if (hero) animationObserver.observe(hero);

    const journey = document.getElementById('como-funciona');
    if (journey) animationObserver.observe(journey);

    const ratingSim = document.querySelector('.bento-1');
    if (ratingSim) animationObserver.observe(ratingSim);
}

window.addEventListener('load', () => {
    checkReveal();
    updateFloatCtaVisibility();
    initLazyAnimations();
});
updateFloatCtaVisibility();
checkReveal();
