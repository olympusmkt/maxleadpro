// ============================================================
// 1. HERO 3D MULTI-ANGLE & MOUSE/DRAG TILT ENGINE
// ============================================================
const angles = {
    hero: {
        src: (window.PHANTOM_X9_ASSETS && window.PHANTOM_X9_ASSETS.hero) || "/images/phantom-x9/angle-hero.jpg",
        label: "ÂNGULO 01 // VISTA 3/4 FRONTAL",
        dark: false
    },
    side: {
        src: (window.PHANTOM_X9_ASSETS && window.PHANTOM_X9_ASSETS.side) || "/images/phantom-x9/angle-side.jpg",
        label: "ÂNGULO 02 // PERFIL LATERAL 90°",
        dark: false
    },
    rear: {
        src: (window.PHANTOM_X9_ASSETS && window.PHANTOM_X9_ASSETS.rear) || "/images/phantom-x9/angle-rear.jpg",
        label: "ÂNGULO 03 // CONTROLES TRASEIROS",
        dark: false
    },
    xray: {
        src: (window.PHANTOM_X9_ASSETS && window.PHANTOM_X9_ASSETS.xray) || "/images/phantom-x9/drivers-exploded.jpg",
        label: "ÂNGULO 04 // RAIO-X DRIVERS 50MM",
        dark: true
    }
};

const angleOrder = ['hero', 'side', 'rear', 'xray'];
let currentAngleIdx = 0;
let autoOrbitTimer = null;

function setHeroAngle(key, btnEl) {
    const img = document.getElementById('heroProductImg');
    const card = document.getElementById('heroStageCard');
    const label = document.getElementById('angleLabel');
    const cfg = angles[key];
    if (!cfg) return;

    currentAngleIdx = angleOrder.indexOf(key);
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
        label.textContent = cfg.label;
        card.classList.toggle('dark-xray', cfg.dark);
        img.classList.remove('switching');
    }, 190);
}

function toggleAutoOrbit() {
    const btn = document.getElementById('autoOrbitBtn');
    if (autoOrbitTimer) {
        clearInterval(autoOrbitTimer);
        autoOrbitTimer = null;
        btn.classList.remove('active');
    } else {
        btn.classList.add('active');
        autoOrbitTimer = setInterval(() => {
            currentAngleIdx = (currentAngleIdx + 1) % angleOrder.length;
            setHeroAngle(angleOrder[currentAngleIdx]);
        }, 2600);
    }
}

// Smooth 3D Tilt + Drag to switch angles
const viewport = document.getElementById('stageViewport');
const stageObj = document.getElementById('stageObject');
let dragStartX = null;

viewport.addEventListener('mousemove', (e) => {
    const rect = viewport.getBoundingClientRect();
    const nx = (e.clientX - rect.left) / rect.width - 0.5;
    const ny = (e.clientY - rect.top) / rect.height - 0.5;
    stageObj.style.transform = `rotateY(${nx * 24}deg) rotateX(${-ny * 18}deg) scale(1.03)`;
});

viewport.addEventListener('mouseleave', () => {
    stageObj.style.transform = 'rotateY(0deg) rotateX(0deg) scale(1)';
    dragStartX = null;
});

viewport.addEventListener('mousedown', (e) => { dragStartX = e.clientX; });
viewport.addEventListener('mouseup', (e) => {
    if (dragStartX === null) return;
    const delta = e.clientX - dragStartX;
    dragStartX = null;
    if (Math.abs(delta) > 45) {
        if (delta < 0) {
            currentAngleIdx = (currentAngleIdx + 1) % angleOrder.length;
        } else {
            currentAngleIdx = (currentAngleIdx - 1 + angleOrder.length) % angleOrder.length;
        }
        setHeroAngle(angleOrder[currentAngleIdx]);
    }
});

// ============================================================
// 2. EXPLODED INTERNAL DRIVERS SIMULATOR (0% - 100%)
// ============================================================
const driverLayers = [
    {
        code: "CAMADA 01 // CONFORTO & ISOLAMENTO",
        title: "Almofadas Memory Foam Cool-Gel",
        desc: "Espuma viscoelástica de alta densidade infundida com camada de gel térmico respirável. Veda ruídos externos sem esquentar as orelhas em sessões de 8+ horas.",
        m1Label: "Isolamento Passivo",
        m1Val: "-32 dB",
        m2Label: "Redução Térmica",
        m2Val: "-4.5 °C"
    },
    {
        code: "CAMADA 02 // TRANSPARÊNCIA ACÚSTICA",
        title: "Malha Acústica Micro-Perfurada",
        desc: "Grade protetora projetada por laser com porosidade calibrada: protege o diafragma contra poeira e umidade sem atenuar os agudos cristalinos de passos e tiros.",
        m1Label: "Transparência",
        m1Val: "99.4%",
        m2Label: "Atenuação >16kHz",
        m2Val: "0.02 dB"
    },
    {
        code: "CAMADA 03 // NÚCLEO DE ÁUDIO",
        title: "Driver Planar de Grafeno 50mm",
        desc: "Diafragma composto de grafeno ultrarrígido que responde em microssegundos sem deformação. Separa com nitidez cirúrgica passos leves, recargas e elevação sonora.",
        m1Label: "Resposta Frequência",
        m1Val: "10Hz – 45kHz",
        m2Label: "Distorção Harmônica",
        m2Val: "< 0.08% THD"
    },
    {
        code: "CAMADA 04 // MOTOR MAGNÉTICO",
        title: "Anel Magnético de Neodímio N52",
        desc: "Imãs de terras raras grau N52 combinados à bobina de cobre ultraleve banhada em cobre puro, entregando ataque instantâneo em explosões e separação estéreo milimétrica.",
        m1Label: "Sensibilidade",
        m1Val: "114 dB/mW",
        m2Label: "Impedância",
        m2Val: "32 Ohms"
    },
    {
        code: "CAMADA 05 // SEPARAÇÃO DE FREQUÊNCIAS",
        title: "Câmara Acústica Dual-Chamber",
        desc: "Arquitetura de câmara dupla que isola sub-graves das frequências médias e agudas, impedindo que explosões abafem a voz do seu time ou o som de passos próximos.",
        m1Label: "Separação Estéreo",
        m1Val: "Dual-Zone",
        m2Label: "Ressonância Parasita",
        m2Val: "-18 dB"
    },
    {
        code: "CAMADA 06 // ESTRUTURA & WIRELESS",
        title: "Chassi Obsidiana + Anel LED Violet",
        desc: "Carcaça em polímero aeroespacial fosco com acabamento branco ártico, anel LED Violet sincronizável e módulo Dual-Wireless (2.4GHz 0.8ms + Bluetooth 5.4).",
        m1Label: "Latência Wireless",
        m1Val: "0.8 ms",
        m2Label: "Autonomia Bateria",
        m2Val: "90 Horas"
    }
];

function updateExplosion(val) {
    const pct = Number(val);
    const norm = pct / 100;
    const closedEl = document.getElementById('closedLayer');
    const openEl = document.getElementById('openLayer');
    const hotspots = document.getElementById('hotspotsOverlay');
    const stage = document.getElementById('explodedStage');
    const btn = document.getElementById('explodeToggleBtn');
    const status = document.getElementById('explodeStatus');
    const pctLabel = document.getElementById('explodePercent');

    // Smooth cross-morph + 3D zoom expansion
    closedEl.style.opacity = Math.max(0, 1 - norm * 1.35);
    closedEl.style.transform = `scale(${1 + norm * 0.18}) rotateY(${norm * 24}deg)`;

    openEl.style.opacity = Math.min(1, norm * 1.25);
    openEl.style.transform = `scale(${0.84 + norm * 0.16})`;

    hotspots.style.opacity = pct >= 60 ? (pct - 60) / 40 : 0;
    hotspots.style.pointerEvents = pct >= 65 ? 'auto' : 'none';

    stage.classList.toggle('scanning', pct >= 70);
    pctLabel.textContent = pct === 0 ? '0% Fechado' : (pct === 100 ? '100% Expandido' : `${pct}% Expansão`);

    if (pct >= 50) {
        status.textContent = `SISTEMA EXPANDIDO // ${pct}% RAIO-X ACÚSTICO`;
        btn.innerHTML = '<i class="fas fa-compress-arrows-alt"></i> Fechar Chassi';
    } else {
        status.textContent = `CHASSI MONTADO // ${pct}% EXPANSÃO`;
        btn.innerHTML = '<i class="fas fa-expand-arrows-alt"></i> Expandir Drivers';
    }
}

function toggleExplosion() {
    const slider = document.getElementById('explodeSlider');
    const target = Number(slider.value) >= 50 ? 0 : 100;
    const start = Number(slider.value);
    const duration = 520;
    const startTime = performance.now();

    function step(now) {
        const t = Math.min(1, (now - startTime) / duration);
        const ease = t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
        const curr = Math.round(start + (target - start) * ease);
        slider.value = curr;
        updateExplosion(curr);
        if (t < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}

function selectDriverLayer(idx) {
    const slider = document.getElementById('explodeSlider');
    if (Number(slider.value) < 85) {
        slider.value = 100;
        updateExplosion(100);
    }

    const item = driverLayers[idx];
    if (!item) return;

    document.querySelectorAll('.hotspot, .layer-pill').forEach(el => {
        el.classList.toggle('active', Number(el.dataset.layer) === idx);
    });

    document.getElementById('readoutCode').textContent = item.code;
    document.getElementById('readoutTitle').textContent = item.title;
    document.getElementById('readoutDesc').textContent = item.desc;
    document.getElementById('metric1Label').textContent = item.m1Label;
    document.getElementById('metric1Val').textContent = item.m1Val;
    document.getElementById('metric2Label').textContent = item.m2Label;
    document.getElementById('metric2Val').textContent = item.m2Val;
}

// ============================================================
// 3. INTERACTIVE EQ PRESETS (BENTO GRID)
// ============================================================
const eqPresets = {
    fps: {
        desc: "Realce cirúrgico em 2kHz–8kHz para amplificar passos, pinos de granada e recargas sem estourar graves.",
        heights: [36, 44, 58, 76, 94, 88, 70]
    },
    br: {
        desc: "Equilíbrio entre direção de veículos/tiros distantes e clareza espacial em mapas abertos (Warzone, Apex, PUBG).",
        heights: [62, 68, 60, 74, 86, 82, 66]
    },
    moba: {
        desc: "Médios limpos para priorizar comunicação do Discord/TeamSpeak e alertas sonoros de habilidades e ultimates.",
        heights: [42, 48, 74, 92, 80, 62, 50]
    },
    cinema: {
        desc: "Sub-graves profundos e agudos sedosos para jogos AAA de história, filmes Dolby e playlists Hi-Res.",
        heights: [88, 82, 64, 60, 72, 84, 90]
    }
};

function setEqPreset(key, btn) {
    const p = eqPresets[key];
    if (!p) return;
    document.querySelectorAll('.eq-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('eqDesc').textContent = p.desc;
    document.querySelectorAll('#eqBars .eq-bar').forEach((bar, i) => {
        bar.style.height = p.heights[i] + '%';
    });
}

// ============================================================
// 4. MODAL, FAQ, SCROLL PROGRESS & REVEAL
// ============================================================
function openOrderModal(edition) {
    const modal = document.getElementById('orderModal');
    document.getElementById('modalEdition').value = edition;
    document.getElementById('orderForm').style.display = 'block';
    document.getElementById('orderSuccess').style.display = 'none';
    modal.classList.add('open');
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.remove('open');
}

document.getElementById('orderModal').addEventListener('click', (e) => {
    if (e.target.id === 'orderModal') closeOrderModal();
});

function submitDemoOrder(e) {
    e.preventDefault();
    document.getElementById('orderForm').style.display = 'none';
    document.getElementById('orderSuccess').style.display = 'block';
}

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
        if (el.getBoundingClientRect().top < window.innerHeight - 80) {
            el.classList.add('visible');
        }
    });
}

window.addEventListener('scroll', () => {
    const header = document.getElementById('header');
    const bar = document.getElementById('progress-bar');
    header.classList.toggle('scrolled', window.scrollY > 50);
    const total = document.documentElement.scrollHeight - window.innerHeight;
    bar.style.width = ((window.scrollY / Math.max(1, total)) * 100) + '%';
    checkReveal();
});

window.addEventListener('load', () => {
    checkReveal();
    updateExplosion(100);
});
checkReveal();
