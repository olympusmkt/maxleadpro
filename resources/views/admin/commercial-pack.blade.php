<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apresentação Comercial · {{ $pack['client_name'] }} ({{ $pack['tier']['short'] }})</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #07090F;
            --surface: #0F131D;
            --surface-2: #151B28;
            --ink: #F8FAFC;
            --muted: #94A3B8;
            --line: rgba(255, 255, 255, 0.1);
            --gold: #F5C36A;
            --basic: #38BDF8;
            --tier: {{ $pack['is_flagship'] ? '#F5C36A' : '#38BDF8' }};
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; background: var(--bg); color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased; line-height: 1.6;
        }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 2.5rem 1.5rem 4rem; }
        .top {
            display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;
            padding-bottom: 1.5rem; border-bottom: 1px solid var(--line); margin-bottom: 2.2rem;
        }
        .tier-pill {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.42rem 0.9rem; border-radius: 999px;
            border: 1px solid color-mix(in srgb, var(--tier) 45%, transparent);
            background: color-mix(in srgb, var(--tier) 12%, transparent);
            color: var(--tier); font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase; font-weight: 600;
        }
        .actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .btn {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.72rem 1.25rem; border-radius: 10px; font-weight: 700; font-size: 0.85rem;
            text-decoration: none; cursor: pointer; border: 1px solid var(--line);
            background: var(--surface-2); color: var(--ink); transition: transform .15s ease, border-color .15s ease;
        }
        .btn:hover { transform: translateY(-1px); border-color: var(--tier); }
        .btn-primary { background: var(--tier); color: #07090F; border-color: var(--tier); }
        .btn-wa { background: #15803D; color: #FFFFFF; border-color: #15803D; }

        .hero h1 {
            font-family: 'Instrument Serif', Georgia, serif; font-weight: 400;
            font-size: clamp(2.4rem, 5vw, 3.8rem); line-height: 1.04; margin: 0 0 0.75rem;
        }
        .hero p { color: var(--muted); max-width: 720px; margin: 0 0 2rem; font-size: 1rem; }

        .meta-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 2.2rem; }
        .meta-card {
            background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 1.2rem 1.35rem;
        }
        .meta-card small {
            display: block; font-family: 'JetBrains Mono', monospace; font-size: 0.66rem;
            letter-spacing: 0.14em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.35rem;
        }
        .meta-card strong { font-size: 1.2rem; color: var(--ink); }

        .grid-2 { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 1.5rem; margin-bottom: 2.4rem; }
        .card {
            background: var(--surface); border: 1px solid var(--line); border-radius: 16px; padding: 1.6rem;
        }
        .card h2 { font-size: 1.15rem; margin: 0 0 1rem; display: flex; align-items: center; justify-content: space-between; }
        .list { list-style: none; padding: 0; margin: 0; display: grid; gap: 0.75rem; }
        .list li { display: flex; gap: 0.65rem; font-size: 0.92rem; color: #E2E8F0; }
        .list li span.check { color: var(--tier); font-weight: 800; }

        .wa-box {
            width: 100%; min-height: 220px; resize: vertical;
            background: #080B12; color: #E2E8F0; border: 1px solid var(--line);
            border-radius: 12px; padding: 1rem; font-family: inherit; font-size: 0.88rem; line-height: 1.6;
        }
        .wa-actions { display: flex; gap: 0.7rem; margin-top: 0.9rem; flex-wrap: wrap; }

        .compare-wrap {
            background: var(--surface); border: 1px solid var(--line); border-radius: 16px; overflow: hidden;
        }
        .compare-head { padding: 1.4rem 1.6rem; border-bottom: 1px solid var(--line); }
        .compare-head h2 { margin: 0 0 0.25rem; font-size: 1.2rem; }
        .compare-head p { margin: 0; color: var(--muted); font-size: 0.88rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem 1.4rem; text-align: left; border-bottom: 1px solid var(--line); font-size: 0.9rem; }
        th { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--muted); background: rgba(255,255,255,0.02); }
        th.col-basic { color: var(--basic); }
        th.col-flagship { color: var(--gold); }
        td.is-active { background: color-mix(in srgb, var(--tier) 6%, transparent); font-weight: 600; }

        @media (max-width: 820px) {
            .meta-grid, .grid-2 { grid-template-columns: 1fr; }
            th, td { padding: 0.8rem 0.9rem; font-size: 0.82rem; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header class="top">
            <span class="tier-pill">{{ $pack['tier']['label'] }} · {{ $pack['tier']['template_name'] }}</span>
            <div class="actions">
                <a href="{{ $pack['preview_url'] }}" target="_blank" rel="noopener" class="btn btn-primary">Abrir Prévia ao Vivo ↗</a>
                <a href="{{ $pack['export_url'] }}" class="btn">Exportar HTML Estático ↓</a>
                <button type="button" class="btn" onclick="window.print()">Imprimir / PDF</button>
            </div>
        </header>

        <section class="hero">
            <h1>{{ $pack['client_name'] }}</h1>
            <p>Pacote de entrega comercial calibrado para <strong>{{ $pack['niche'] }}</strong> na prateleira <strong>{{ $pack['tier']['label'] }}</strong>.</p>
        </section>

        <section class="meta-grid">
            <div class="meta-card">
                <small>Prateleira Selecionada</small>
                <strong>{{ $pack['tier']['short'] }}</strong>
            </div>
            <div class="meta-card">
                <small>Faixa Comercial Sugerida</small>
                <strong>{{ $pack['suggested_range'] }}</strong>
            </div>
            <div class="meta-card">
                <small>Prazo Estimado de Entrega</small>
                <strong>{{ $pack['delivery_time'] }}</strong>
            </div>
        </section>

        <section class="grid-2">
            <div class="card">
                <h2>Entregáveis Inclusos</h2>
                <ul class="list">
                    @foreach($pack['deliverables'] as $item)
                        <li><span class="check">✓</span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="card">
                <h2>Mensagem Pronta · WhatsApp</h2>
                <textarea id="waMsg" class="wa-box" readonly>{{ $pack['whatsapp_text'] }}</textarea>
                <div class="wa-actions">
                    <button type="button" class="btn" id="copyWaBtn" onclick="copyWa()">Copiar Mensagem</button>
                    <a href="{{ $pack['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa">Enviar no WhatsApp ↗</a>
                </div>
            </div>
        </section>

        <section class="compare-wrap">
            <div class="compare-head">
                <h2>Comparativo Comercial · Linha Básica vs Flagship R$ 5.000+</h2>
                <p>Use este comparativo na apresentação para ancorar valor ou oferecer o upgrade para a linha Flagship.</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Critério</th>
                        <th class="col-basic">Linha Básica · Giro de Caixa</th>
                        <th class="col-flagship">Flagship R$ 5.000+</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pack['comparison'] as $row)
                        <tr>
                            <td><strong>{{ $row['criterion'] }}</strong></td>
                            <td class="{{ !$pack['is_flagship'] ? 'is-active' : '' }}">{{ $row['basic'] }}</td>
                            <td class="{{ $pack['is_flagship'] ? 'is-active' : '' }}">{{ $row['flagship'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>

    <script>
        function copyWa() {
            const el = document.getElementById('waMsg');
            const btn = document.getElementById('copyWaBtn');
            navigator.clipboard.writeText(el.value).then(() => {
                btn.textContent = 'Mensagem Copiada ✓';
                setTimeout(() => btn.textContent = 'Copiar Mensagem', 2200);
            });
        }
    </script>
</body>
</html>
