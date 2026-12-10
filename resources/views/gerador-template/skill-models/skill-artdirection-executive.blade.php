{{-- Skill model: Direção · Executive Dark | skill: site-direcao-de-arte | base: template-corporate | style: executive --}}
@php
    $c = $copyData ?? $copy ?? [];
    $primary = $c['PRIMARY_COLOR'] ?? ($c['scraped_colors'][0] ?? '#7C5CFF');
    $secondary = $c['SECONDARY_COLOR'] ?? ($c['scraped_colors'][1] ?? '#06B6D4');
    $contrast = $c['PRIMARY_CONTRAST'] ?? '#FFFFFF';
    $brandName = $c['NOME_EMPRESA'] ?? ($lead->name ?? 'Sua Empresa');
    $niche = $c['NICHO_EMPRESA'] ?? ($lead->niche ?? 'Consultoria & Soluções');
    $logoUrl = $c['LOGO_URL'] ?? null;
    $heroImg = $c['HERO_IMAGE'] ?? ($c['scraped_images'][1] ?? ($c['scraped_images'][0] ?? '/images/setores/generico-hero.jpg'));
    $aboutImg = $c['ABOUT_IMAGE'] ?? ($c['scraped_images'][2] ?? $heroImg);
    $whatsapp = $c['WHATSAPP_LINK'] ?? '#contato';
    $headingFont = ($c['SECTOR_TYPOGRAPHY'] ?? 'sans') === 'serif'
        ? 'Fraunces, Georgia, serif'
        : 'Plus Jakarta Sans, sans-serif';
    $registro = trim((string) ($c['REGISTRO_PROFISSIONAL'] ?? ''));
    $processo = [];
    for ($i = 1; $i <= 4; $i++) {
        $titulo = trim((string) ($c["PROCESSO_PASSO_{$i}_TITULO"] ?? ''));
        $texto = trim((string) ($c["PROCESSO_PASSO_{$i}_TEXTO"] ?? ''));
        if ($titulo !== '') {
            $processo[] = ['titulo' => $titulo, 'texto' => $texto];
        }
    }
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brandName }} | {{ $niche }}</title>
    <meta name="description" content="{{ $c['META_DESCRIPTION'] ?? '' }}">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: {{ $primary }};
            --brand-2: {{ $secondary }};
            --brand-contrast: {{ $contrast }};
            --bg-0: #070A12;
            --bg-1: #0E1320;
            --bg-2: #151C2E;
            --text-1: #F8FAFC;
            --text-2: #94A3B8;
            --line: rgba(255,255,255,0.1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-0); color: var(--text-1); line-height: 1.6; }
        h1, h2, h3, h4 { font-family: {{ $headingFont }}; letter-spacing: -0.025em; }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 14px 28px; border-radius: 12px; font-weight: 700; font-size: 0.94rem;
            font-family: 'Plus Jakarta Sans', sans-serif; transition: .2s ease; cursor: pointer; white-space: nowrap;
        }
        .btn-brand { background: var(--brand); color: var(--brand-contrast); box-shadow: 0 12px 30px -10px color-mix(in srgb, var(--brand) 65%, transparent); }
        .btn-brand:hover { transform: translateY(-2px); filter: brightness(1.06); }
        .btn-ghost { background: rgba(255,255,255,0.06); color: #FFFFFF; border: 1px solid var(--line); }
        .btn-ghost:hover { background: rgba(255,255,255,0.12); }

        header { position: sticky; top: 0; z-index: 90; background: rgba(7, 10, 18, 0.86); backdrop-filter: blur(16px); border-bottom: 1px solid var(--line); }
        .nav-bar { height: 76px; display: flex; justify-content: space-between; align-items: center; gap: 20px; }
        .logo { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 1.15rem; font-family: 'Plus Jakarta Sans', sans-serif; }
        .logo img { max-height: 40px; max-width: 170px; width: auto; object-fit: contain; }
        .logo-mark { width: 38px; height: 38px; border-radius: 10px; background: var(--brand); color: var(--brand-contrast); display: inline-flex; align-items: center; justify-content: center; }
        .nav-links { display: flex; gap: 24px; font-size: 0.88rem; color: var(--text-2); font-weight: 600; }
        .nav-links a { white-space: nowrap; }
        .nav-links a:hover { color: #FFFFFF; }

        .hero {
            padding: 84px 0 96px;
            background: radial-gradient(circle at 15% 15%, color-mix(in srgb, var(--brand) 24%, transparent), transparent 45%),
                        radial-gradient(circle at 85% 80%, color-mix(in srgb, var(--brand-2) 18%, transparent), transparent 45%);
        }
        .hero-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 52px; align-items: center; }
        .tag {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px;
            background: color-mix(in srgb, var(--brand) 18%, transparent); color: #FFFFFF;
            border: 1px solid color-mix(in srgb, var(--brand) 45%, transparent); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 20px;
        }
        .hero h1 { font-size: clamp(2.2rem, 4.2vw, 3.5rem); font-weight: 800; line-height: 1.08; margin-bottom: 20px; }
        .hero p { font-size: 1.08rem; color: var(--text-2); margin-bottom: 32px; max-width: 560px; }
        .cover-card {
            width: 100%; aspect-ratio: 16 / 11; border-radius: 22px; overflow: hidden;
            border: 1px solid var(--line); background: var(--bg-2); box-shadow: 0 30px 60px -20px rgba(0,0,0,0.7);
        }
        .cover-card img { width: 100%; height: 100%; object-fit: cover; object-position: center; }

        .kpi-strip { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-top: 56px; }
        .kpi-box { background: var(--bg-1); border: 1px solid var(--line); border-radius: 16px; padding: 22px; }
        .kpi-box strong { display: block; font-size: 1.7rem; color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; }
        .kpi-box span { font-size: 0.85rem; color: var(--text-2); }

        section { padding: 84px 0; }
        .sec-alt { background: var(--bg-1); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .sec-head { max-width: 720px; margin-bottom: 48px; }
        .sec-head h2 { font-size: clamp(1.75rem, 3vw, 2.5rem); margin-bottom: 12px; }
        .sec-head p { color: var(--text-2); font-size: 1rem; }

        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 40px; align-items: center; }
        .panel {
            background: var(--bg-2); border: 1px solid var(--line); border-radius: 18px; padding: 28px;
            display: flex; flex-direction: column; gap: 12px; transition: border-color .2s, transform .2s;
        }
        .panel:hover { border-color: var(--brand); transform: translateY(-3px); }
        .panel-ico { width: 44px; height: 44px; border-radius: 10px; background: color-mix(in srgb, var(--brand) 20%, transparent); color: #FFFFFF; display: inline-flex; align-items: center; justify-content: center; }
        .panel h3 { font-size: 1.12rem; }
        .panel p { color: var(--text-2); font-size: 0.92rem; flex: 1; }

        .processo-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .passo-num {
            width: 40px; height: 40px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center;
            background: var(--brand); color: var(--brand-contrast); font-weight: 800; font-size: 0.82rem; margin-bottom: 6px;
        }

        .faq-item { background: var(--bg-2); border: 1px solid var(--line); border-radius: 14px; margin-bottom: 12px; }
        .faq-btn { width: 100%; background: none; border: none; color: #FFFFFF; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; font-weight: 700; font-size: 0.98rem; cursor: pointer; text-align: left; }
        .faq-body { display: none; padding: 0 24px 20px; color: var(--text-2); font-size: 0.94rem; }
        .faq-item.open .faq-body { display: block; }

        .cta-box {
            background: linear-gradient(135deg, color-mix(in srgb, var(--brand) 28%, #0E1320), #151C2E);
            border: 1px solid color-mix(in srgb, var(--brand) 45%, transparent);
            border-radius: 24px; padding: 60px 36px; text-align: center;
        }
        footer { padding: 56px 0 32px; border-top: 1px solid var(--line); color: var(--text-2); font-size: 0.9rem; }
        .wpp-float { position: fixed; right: 24px; bottom: 24px; width: 56px; height: 56px; border-radius: 50%; background: #25D366; color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 1.65rem; box-shadow: 0 12px 30px rgba(37, 211, 102, 0.45); z-index: 90; }

        @media (max-width: 960px) {
            .hero-grid, .grid-3, .grid-2, .processo-grid { grid-template-columns: 1fr; }
            .kpi-strip { grid-template-columns: repeat(2, 1fr); }
            .nav-links { display: none; }
        }
    </style>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
<style id="skill-model-skin">
/* ===== Skill model: Direção · Executive Dark · skill site-direcao-de-arte · base template-corporate ===== */
:root{
    --skill-accent: #C8794A;
    --skill-accent-soft: #C8794A1f;
    --skill-bg: #0A0D12;
    --skill-bg-alt: #10151D;
    --skill-ink: #F2EEE7;
    --skill-muted: #A9B0B8;
    --skill-line: rgba(255,255,255,0.10);
    --brand-primary: #C8794A !important;
    --brand-secondary: #F2EEE7 !important;
    --brand-contrast: #0A0806 !important;
    --ink-900: #F2EEE7 !important;
    --ink-700: #A9B0B8 !important;
    --ink-500: #A9B0B8 !important;
    --surface-0: #0A0D12 !important;
    --surface-50: #10151D !important;
    --surface-100: #10151D !important;
    --border: rgba(255,255,255,0.10) !important;
}
body.skill-model{background:#0A0D12 !important;color:#F2EEE7 !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .brand-wordmark{font-family:'Fraunces', 'Playfair Display', Georgia, serif !important;}
body.skill-model h1,body.skill-model h2,body.skill-model h3,body.skill-model h4,body.skill-model .logo-text,body.skill-model .brand-wordmark{color:#F2EEE7 !important;}
body.skill-model .site-header,body.skill-model .header{background:rgba(10,13,18,0.92) !important;border-color:rgba(255,255,255,0.10) !important;}
body.skill-model .site-nav a,body.skill-model .nav a{color:#A9B0B8 !important;}
body.skill-model .site-nav a:hover,body.skill-model .nav a:hover{color:#C8794A !important;}
body.skill-model .hero{background:#10151D !important;}
body.skill-model .hero-sub,body.skill-model p,body.skill-model li{color:#A9B0B8 !important;}
body.skill-model .bg-soft,body.skill-model .sec-alt,body.skill-model .section{background:#10151D !important;color:#F2EEE7 !important;}
body.skill-model .bg-dark{background:#F2EEE7 !important;color:#0A0D12 !important;}
body.skill-model .btn-primary{background:#C8794A !important;color:#0A0806 !important;border-color:#C8794A !important;}
body.skill-model .btn-outline{border-color:#F2EEE7 !important;color:#F2EEE7 !important;}
body.skill-model .eyebrow{background:#C8794A1f !important;color:#C8794A !important;border-color:#C8794A40 !important;}
body.skill-model .brand-badge{background:#C8794A !important;color:#0A0806 !important;}
body.skill-model .cover-frame{border-color:rgba(255,255,255,0.10) !important;}
body.skill-model .trust-pill i,body.skill-model .stat-value,body.skill-model .card-title{color:#C8794A !important;}body.skill-model .hero h1{font-weight:400 !important;letter-spacing:-.02em !important;}
body.skill-model .btn,body.skill-model .eyebrow,body.skill-model .cover-frame,body.skill-model .card{border-radius:4px !important;}
body.skill-model .section{padding-top:80px !important;padding-bottom:80px !important;}
</style>
</head>
<body class="skill-model skin-executive">
    <header>
        <div class="container nav-bar">
            <a href="#inicio" class="logo">
                @if(!empty($logoUrl))
                    <img src="{{ $logoUrl }}" alt="{{ $brandName }}" onerror="this.style.display='none';">
                @else
                    <span class="logo-mark">{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}</span>
                @endif
                <span>{{ $brandName }}</span>
            </a>
            <nav class="nav-links">
                <a href="#solucoes">{{ $c['MENU_1'] ?? 'Soluções' }}</a>
                <a href="#processo">{{ $c['MENU_2'] ?? 'Como funciona' }}</a>
                <a href="#sobre">{{ $c['MENU_3'] ?? 'Empresa' }}</a>
                <a href="#faq">{{ $c['MENU_4'] ?? 'FAQ' }}</a>
            </nav>
            <a href="{{ $whatsapp }}" target="_blank" class="btn btn-brand" style="padding: 10px 20px; font-size: 0.85rem;">
                <i class="fab fa-whatsapp"></i> {{ $c['SECTOR_CTA_PRIMARY'] ?? 'Contato Direto' }}
            </a>
        </div>
    </header>

    <!-- AI-SECTION:hero:start -->
    <section class="hero" id="inicio">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <span class="tag"><i class="fas fa-shield-halved"></i> {{ $c['HERO_TAG'] ?? $niche }}</span>
                    <h1>{{ $c['HERO_TITULO'] ?? $brandName }}</h1>
                    <p>{{ $c['HERO_PARAGRAFO'] ?? '' }}</p>
                    <div style="display:flex; gap:14px; flex-wrap:wrap;">
                        <a href="{{ $whatsapp }}" target="_blank" class="btn btn-brand"><i class="fab fa-whatsapp"></i> {{ $c['HERO_BTN_1'] ?? 'Agendar Reunião' }}</a>
                        <a href="#solucoes" class="btn btn-ghost">{{ $c['HERO_BTN_2'] ?? 'Explorar Soluções' }}</a>
                    </div>
                    @if($registro !== '')
                        <p style="margin-top:18px; font-size:0.82rem; color:var(--text-2);"><i class="fas fa-id-badge" style="color:var(--brand); margin-right:6px;"></i>{{ $registro }}</p>
                    @endif
                </div>
                <div class="cover-card">
                    <img src="{{ $heroImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/generico-hero.jpg';">
                </div>
            </div>

            <div class="kpi-strip">
                @for($i = 1; $i <= 4; $i++)
                    <div class="kpi-box">
                        <strong>{{ $c["METRIC_{$i}_VAL"] ?? '100%' }}</strong>
                        <span>{{ $c["METRIC_{$i}_LBL"] ?? '' }}</span>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- AI-SECTION:solucoes:start -->
    <section class="sec-alt" id="solucoes">
        <div class="container">
            <div class="sec-head">
                <span class="tag">{{ $c['SERVICOS_TAG'] ?? 'Portfólio' }}</span>
                <h2>{{ $c['SERVICOS_TITULO'] ?? "Soluções em {$niche}" }}</h2>
                <p>{{ $c['SERVICOS_SUBTITULO'] ?? '' }}</p>
            </div>
            @php $icons = ['fa-diagram-project', 'fa-rocket', 'fa-microchip', 'fa-chart-pie', 'fa-briefcase', 'fa-award']; @endphp
            <div class="grid-3">
                @for($i = 1; $i <= 6; $i++)
                    <div class="panel">
                        <div class="panel-ico"><i class="fas {{ $icons[$i - 1] }}"></i></div>
                        <h3>{{ $c["SERVICO_CARD_{$i}_TITULO"] ?? "Serviço {$i}" }}</h3>
                        <p>{{ $c["SERVICO_CARD_{$i}_TEXTO"] ?? '' }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    @if(! empty($processo))
        <!-- AI-SECTION:processo:start -->
        <section id="processo">
            <div class="container">
                <div class="sec-head">
                    <span class="tag">{{ $c['PROCESSO_TAG'] ?? 'Como Funciona' }}</span>
                    <h2>{{ $c['PROCESSO_TITULO'] ?? 'Como funciona o atendimento' }}</h2>
                    <p>{{ $c['PROCESSO_SUBTITULO'] ?? '' }}</p>
                </div>
                <div class="processo-grid" style="grid-template-columns: repeat({{ min(4, max(1, count($processo))) }}, 1fr);">
                    @foreach($processo as $index => $passo)
                        <div class="panel">
                            <span class="passo-num">0{{ $index + 1 }}</span>
                            <h3>{{ $passo['titulo'] }}</h3>
                            <p>{{ $passo['texto'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- AI-SECTION:processo:end -->
    @endif

    <!-- AI-SECTION:sobre:start -->
    <section id="sobre">
        <div class="container grid-2">
            <div>
                <span class="tag">{{ $c['SOBRE_TAG'] ?? 'Quem Somos' }}</span>
                <h2 style="font-size: clamp(1.8rem, 3vw, 2.4rem); margin-bottom: 16px;">{{ $c['SOBRE_TITULO'] ?? $brandName }}</h2>
                <p style="color: var(--text-2); margin-bottom: 14px;">{{ $c['SOBRE_PARAGRAFO'] ?? '' }}</p>
                <p style="color: var(--text-2); margin-bottom: 24px;">{{ $c['SOBRE_PARAGRAFO_2'] ?? '' }}</p>
                <div style="display:grid; gap:10px; margin-bottom:28px;">
                    @for($i = 1; $i <= 4; $i++)
                        @if(!empty($c["BENEFICIO_{$i}"]))
                            <div style="display:flex; gap:10px; align-items:center;"><i class="fas fa-check" style="color:var(--brand);"></i> <span>{{ $c["BENEFICIO_{$i}"] }}</span></div>
                        @endif
                    @endfor
                </div>
                <a href="{{ $whatsapp }}" target="_blank" class="btn btn-brand"><i class="fab fa-whatsapp"></i> {{ $c['PREMIUM_BTN_TEXTO'] ?? 'Conversar Agora' }}</a>
            </div>
            <div class="cover-card" style="aspect-ratio: 4/3;">
                <img src="{{ $aboutImg }}" alt="{{ $brandName }}" onerror="this.src='/images/setores/generico-sobre.jpg';">
            </div>
        </div>
    </section>

    <!-- AI-SECTION:diferenciais:start -->
    <section class="sec-alt" id="diferenciais">
        <div class="container">
            <div class="sec-head">
                <span class="tag">{{ $c['DIFERENCIAIS_TAG'] ?? 'Diferenciais' }}</span>
                <h2>{{ $c['DIFERENCIAIS_TITULO'] ?? 'Compromisso com performance' }}</h2>
            </div>
            <div class="grid-2" style="gap: 22px;">
                @for($i = 1; $i <= 4; $i++)
                    <div class="panel">
                        <h3>{{ $c["DIFERENCIAL_{$i}_TITULO"] ?? '' }}</h3>
                        <p>{{ $c["DIFERENCIAL_{$i}_TEXTO"] ?? '' }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- AI-SECTION:faq:start -->
    <section id="faq">
        <div class="container" style="max-width: 820px;">
            <div class="sec-head" style="text-align:center; margin: 0 auto 40px;">
                <h2>{{ $c['FAQ_TITULO'] ?? 'Dúvidas Frequentes' }}</h2>
                <p>{{ $c['FAQ_SUBTITULO'] ?? '' }}</p>
            </div>
            @for($i = 1; $i <= 4; $i++)
                <div class="faq-item {{ $i === 1 ? 'open' : '' }}">
                    <button type="button" class="faq-btn" onclick="this.parentElement.classList.toggle('open')">
                        <span>{{ $c["FAQ_{$i}_PERGUNTA"] ?? '' }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-body">{{ $c["FAQ_{$i}_RESPOSTA"] ?? '' }}</div>
                </div>
            @endfor
        </div>
    </section>

    <!-- AI-SECTION:contato:start -->
    <section id="contato" style="padding-top: 20px;">
        <div class="container">
            <div class="cta-box">
                <h2 style="font-size: clamp(1.8rem, 3.2vw, 2.5rem); margin-bottom: 14px;">{{ $c['CTA_FINAL_TITULO'] ?? $brandName }}</h2>
                <p style="color: var(--text-2); max-width: 600px; margin: 0 auto 28px;">{{ $c['CTA_FINAL_SUBTITULO'] ?? '' }}</p>
                <a href="{{ $whatsapp }}" target="_blank" class="btn btn-brand" style="padding: 16px 34px;">
                    <i class="fab fa-whatsapp"></i> {{ $c['CTA_FINAL_BTN'] ?? 'FALAR COM A EQUIPE' }}
                </a>
            </div>
        </div>
    </section>

    <!-- AI-SECTION:footer:start -->
    <footer>
        <div class="container" style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:24px;">
            <div>
                <strong style="color:#FFFFFF; font-size:1.05rem;">{{ $brandName }}</strong>
                <div style="margin-top:6px;">{{ $c['ENDERECO'] ?? '' }}</div>
                @if($registro !== '')
                    <div style="margin-top:6px; color:var(--brand);">{{ $registro }}</div>
                @endif
            </div>
            <div>
                @if(!empty($c['TELEFONE']))<div><i class="fas fa-phone" style="color:var(--brand); width:18px;"></i> {{ $c['TELEFONE'] }}</div>@endif
                @if(!empty($c['EMAIL']))<div><i class="fas fa-envelope" style="color:var(--brand); width:18px;"></i> {{ $c['EMAIL'] }}</div>@endif
            </div>
        </div>
    </footer>

    <a href="{{ $whatsapp }}" target="_blank" class="wpp-float" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
</body>
</html>
