@extends('layouts.admin')

@section('title', 'Painel Geral')
@section('header_title', 'Painel Geral')

@section('content')
    <!-- Statistics Cards -->
    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); margin-bottom: 2.5rem;">
        
        <!-- Leads Total -->
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(79, 70, 229, 0.15); color: var(--primary);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0 1 10.089 20.5a11.378 11.378 0 0 1-4.94-1.27v-.22c0-1.568.893-2.93 2.2-3.534A10.07 10.07 0 0 1 10 15c1.486 0 2.89.32 4.159.896 1.307.604 2.2 1.966 2.2 3.534v.22z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['total_leads'] }}</div>
                <div class="stat-label">Leads Totais <span style="font-size: 0.75rem; color: var(--success); font-weight: 700; margin-left: 0.25rem;">+{{ $stats['leads_today'] }} hoje</span></div>
            </div>
        </div>

        <!-- Faturamento MRR -->
        <div class="stat-card" style="border-color: rgba(16, 185, 129, 0.2);">
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: var(--success);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.751-.257a6.002 6.002 0 0 0 3.39-3.39l.257-.751M18 10.5h-1.5m-3-3H12" />
                </svg>
            </div>
            <div>
                <div class="stat-value" style="color: var(--success);">R$ {{ number_format($stats['mrr'], 2, ',', '.') }}</div>
                <div class="stat-label">MRR Ativo ({{ $stats['active_contracts'] }} contratos)</div>
            </div>
        </div>

        <!-- Ticket Médio -->
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(6, 182, 212, 0.15); color: var(--accent);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h.007" />
                </svg>
            </div>
            <div>
                <div class="stat-value">R$ {{ number_format($stats['avg_ticket'], 2, ',', '.') }}</div>
                <div class="stat-label">Ticket Médio Geral</div>
            </div>
        </div>

        <!-- Buscas Realizadas -->
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #F59E0B;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['total_searches'] }}</div>
                <div class="stat-label">Termos Pesquisados</div>
            </div>
        </div>
    </div>

    <!-- Centralized Dashboard Columns -->
    <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 2rem; align-items: start; margin-bottom: 2rem;">
        
        <!-- Left: Prospecting Pipeline Chart/Status representation -->
        <div class="card glass">
            <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px; color: var(--accent);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                </svg>
                Funil de Prospecção
            </h3>
            
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="funnelChart"></canvas>
            </div>
            
            <div style="margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.5rem; justify-content: center;" id="funnelLegend">
                <!-- Legend injected via JS -->
            </div>
        </div>

        <!-- Right: Recent Leads -->
        <div class="card glass">
            <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px; color: var(--success);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Últimos Leads Captados
            </h3>

            @if($recentLeads->isEmpty())
                <p style="color: var(--text-secondary); font-size: 0.9rem;">Nenhum lead disponível.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($recentLeads as $lead)
                        <div style="padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 8px; background: rgba(255,255,255,0.01); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <span style="font-weight: 600; color: var(--text-primary); font-size: 0.9rem;">{{ $lead->name }}</span>
                                <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                    {{ $lead->niche }} | AQC {{ $lead->aqc }}%
                                </div>
                            </div>
                            <span class="badge badge-info" style="font-size: 0.75rem;">{{ $lead->ddd }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('funnelChart').getContext('2d');
        
        const labels = ['Sem Contato', 'Contato Inicial', 'Respondeu', 'Processando', 'Interesse', 'Proposta', 'Fechado'];
        const data = [
            {{ $stats['prospecting']['sem_contato'] ?? 0 }},
            {{ $stats['prospecting']['contato_inicial'] ?? 0 }},
            {{ $stats['prospecting']['respondeu'] ?? 0 }},
            {{ $stats['prospecting']['processando'] ?? 0 }},
            {{ $stats['prospecting']['interesse'] ?? 0 }},
            {{ $stats['prospecting']['proposta_enviada'] ?? 0 }},
            {{ $stats['prospecting']['fechado'] ?? 0 }}
        ];
        const bgColors = [
            'rgba(148, 163, 184, 0.8)', // Sem Contato
            'rgba(56, 189, 248, 0.8)',  // Contato Inicial
            'rgba(245, 158, 11, 0.8)',  // Respondeu
            'rgba(168, 85, 247, 0.8)',  // Processando
            'rgba(236, 72, 153, 0.8)',  // Interesse
            'rgba(6, 182, 212, 0.8)',   // Proposta Enviada
            'rgba(16, 185, 129, 0.8)'   // Fechado
        ];
        const borderColors = [
            '#94A3B8', '#38BDF8', '#F59E0B', '#A855F7', '#EC4899', '#06B6D4', '#10B981'
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Leads no Funil',
                    data: data,
                    backgroundColor: bgColors,
                    borderColor: borderColors,
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleFont: { size: 14, family: 'Outfit' },
                        bodyFont: { size: 14, family: 'Outfit' },
                        padding: 12,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.05)', drawBorder: false },
                        ticks: { color: '#A1A1AA', font: { family: 'Outfit' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#A1A1AA', font: { family: 'Outfit' } }
                    }
                }
            }
        });
        
        // Generate Legend
        const legendDiv = document.getElementById('funnelLegend');
        labels.forEach((label, index) => {
            if(data[index] > 0) {
                const item = document.createElement('div');
                item.style.display = 'flex';
                item.style.alignItems = 'center';
                item.style.gap = '5px';
                item.style.fontSize = '0.8rem';
                item.style.color = 'var(--text-secondary)';
                item.innerHTML = `<span style="display:inline-block; width:10px; height:10px; border-radius:50%; background:${borderColors[index]}"></span> ${label} (${data[index]})`;
                legendDiv.appendChild(item);
            }
        });
    });
</script>
@endsection
