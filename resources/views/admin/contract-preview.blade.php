<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contrato — {{ $lead->name }} | {{ $agencyName }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #0F131D; color: #0F172A; padding: 32px 16px; line-height: 1.65; }
        .toolbar { max-width: 820px; margin: 0 auto 20px; display: flex; justify-content: space-between; align-items: center; color: #F8FAFC; }
        .btn { padding: 10px 20px; border-radius: 10px; border: none; font-weight: 700; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-print { background: #7C5CFF; color: #FFFFFF; }
        .sheet { max-width: 820px; margin: 0 auto; background: #FFFFFF; border-radius: 14px; padding: 56px 52px; box-shadow: 0 24px 60px rgba(0,0,0,0.45); }
        h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.6rem; text-transform: uppercase; letter-spacing: 0.02em; margin-bottom: 6px; }
        .meta { color: #475569; font-size: 0.88rem; margin-bottom: 28px; padding-bottom: 18px; border-bottom: 2px solid #0F172A; }
        h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; margin: 24px 0 8px; color: #0F172A; text-transform: uppercase; letter-spacing: 0.03em; }
        p { font-size: 0.94rem; color: #1E293B; margin-bottom: 10px; text-align: justify; }
        .summary-box { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 16px; margin: 20px 0; }
        .summary-box span { display: block; font-size: 0.74rem; color: #64748B; text-transform: uppercase; font-weight: 700; }
        .summary-box strong { font-size: 1.15rem; color: #0F172A; }
        .signatures { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 64px; }
        .sig-line { border-top: 1px solid #0F172A; padding-top: 10px; text-align: center; font-size: 0.85rem; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none; }
            .sheet { box-shadow: none; padding: 24px; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <strong>Minuta Gerada · MaxLeadPro</strong>
        <button type="button" class="btn btn-print" onclick="window.print()">Imprimir / Salvar em PDF</button>
    </div>

    <div class="sheet">
        <h1>Contrato de Prestação de Serviços Digitais</h1>
        <div class="meta">
            Referência #MLP-{{ str_pad((string) $lead->id, 5, '0', STR_PAD_LEFT) }} · Emitido em {{ now()->format('d/m/Y') }}
        </div>

        <h2>1. Identificação das Partes</h2>
        <p><strong>CONTRATADA:</strong> {{ $agencyName }}, responsável pela execução técnica, estratégica e criativa dos serviços descritos neste instrumento.</p>
        <p><strong>CONTRATANTE:</strong> {{ $lead->name }}@if($lead->address), localizada em {{ $lead->address }}@endif @if($lead->email), e-mail {{ $lead->email }}@endif @if($lead->phone), telefone {{ $lead->phone }}@endif.</p>

        <h2>2. Objeto e Escopo dos Serviços</h2>
        <p>{{ $lead->contract_notes ?: 'Desenvolvimento, personalização e otimização de presença digital, incluindo criação de Landing Page/Site responsivo de alta conversão, estruturação de canais de captação e suporte técnico contínuo voltado ao segmento de ' . ($lead->niche ?: 'atuação da CONTRATANTE') . '.' }}</p>

        <h2>3. Investimento e Vigência</h2>
        <div class="summary-box">
            <div>
                <span>Valor Mensal</span>
                <strong>R$ {{ number_format($monthlyValue, 2, ',', '.') }}</strong>
            </div>
            <div>
                <span>Prazo de Vigência</span>
                <strong>{{ $duration }} {{ $duration === 1 ? 'mês' : 'meses' }}</strong>
            </div>
            <div>
                <span>Valor Global Estimado</span>
                <strong>R$ {{ number_format($totalValue, 2, ',', '.') }}</strong>
            </div>
        </div>
        <p>O presente contrato tem início previsto em <strong>{{ $startDate }}</strong>, com renovação mediante acordo entre as partes. Os pagamentos serão realizados mensalmente conforme acordado comercialmente.</p>

        <h2>4. Obrigações e Confidencialidade</h2>
        <p>A CONTRATADA compromete-se a entregar as soluções com padrão profissional de qualidade, responsividade e sigilo sobre todas as informações comerciais fornecidas pela CONTRATANTE. A CONTRATANTE compromete-se a fornecer acessos, aprovações e materiais necessários em tempo hábil.</p>

        <h2>5. Foro e Assinaturas</h2>
        <p>E por estarem justas e contratadas, as partes assinam o presente instrumento em duas vias de igual teor e forma.</p>

        <div class="signatures">
            <div class="sig-line">
                <strong>{{ $agencyName }}</strong><br>
                CONTRATADA
            </div>
            <div class="sig-line">
                <strong>{{ $lead->name }}</strong><br>
                CONTRATANTE
            </div>
        </div>
    </div>
</body>
</html>
