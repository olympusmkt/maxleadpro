<?php

namespace App\Services;

use App\Models\GeneratedPage;
use App\Services\Ai\SkillModelLibraryService;
use Illuminate\Support\Str;

/**
 * Empacotamento comercial e exportação estática diferenciando
 * "Linha Básica · Giro de Caixa" vs "Flagship R$ 5.000+".
 */
class CommercialDeliveryService
{
    /**
     * Resolve a prateleira comercial oficial do template da página.
     *
     * @return array<string, mixed>
     */
    public function resolveTier(GeneratedPage $page): array
    {
        $catalog = TemplateGeneratorService::getAvailableTemplates();
        $tpl = $catalog[$page->template_name] ?? [];
        $tiers = TemplateGeneratorService::tiers();

        $tierKey = (string) ($tpl['tier'] ?? '');
        if ($tierKey === 'custom' && str_starts_with((string) ($tpl['base_template'] ?? ''), 'estilo-')) {
            $tierKey = 'flagship';
        }
        if ($tierKey === '') {
            $tierKey = str_starts_with((string) $page->template_name, 'estilo-')
                ? 'flagship'
                : (str_starts_with((string) $page->template_name, 'skill-') || str_starts_with((string) $page->template_name, 'showcase-')
                    ? 'backup_v1'
                    : 'basic');
        }

        $tierMeta = $tiers[$tierKey] ?? $tiers['basic'];

        return [
            'key' => $tierKey,
            'label' => $tierMeta['label'] ?? 'Linha Básica · Giro de Caixa',
            'short' => $tierMeta['short'] ?? 'Linha Básica',
            'badge' => $tierMeta['badge'] ?? 'Básico · Rápido',
            'ticket' => $tierMeta['ticket'] ?? 'Ticket acessível · alta velocidade',
            'color' => $tierMeta['color'] ?? '#38BDF8',
            'description' => $tierMeta['description'] ?? '',
            'template_name' => (string) ($tpl['name'] ?? $page->template_name),
            'template_slug' => (string) $page->template_name,
        ];
    }

    /**
     * Monta o pacote comercial completo para envio ao cliente final.
     *
     * @return array<string, mixed>
     */
    public function buildPack(GeneratedPage $page, ?string $previewUrl = null, ?string $exportUrl = null): array
    {
        $page->loadMissing('lead');
        $lead = $page->lead;
        $copy = is_array($page->copy_data) ? $page->copy_data : [];
        $tier = $this->resolveTier($page);
        $isFlagship = $tier['key'] === 'flagship';

        $clientName = trim((string) ($lead?->name ?? ($copy['NOME_EMPRESA'] ?? 'Sua Empresa')));
        $niche = trim((string) ($lead?->niche ?? ($copy['NICHO_EMPRESA'] ?? 'Serviços Especializados')));
        $previewUrl = $previewUrl ?: route('admin.page-generator.preview', $page->id);
        $exportUrl = $exportUrl ?: route('admin.page-generator.export-html', $page->id);

        $suggestedRange = $isFlagship ? 'R$ 5.000 a R$ 12.000' : 'R$ 1.200 a R$ 2.500';
        $deliveryTime = $isFlagship ? '7 a 12 dias úteis' : '2 a 4 dias úteis';

        $deliverables = $isFlagship
            ? [
                'Direção de arte autoral padrão Flagship (Awwwards / Apple) calibrada para o segmento',
                'Coreografia GSAP 3 + ScrollTrigger (Desktop 1440px e Mobile 390px sem overflow)',
                'Estrutura completa de 9 blocos persuasivos com compliance profissional real',
                'Mídia integrada ao fundo (sem bordas duras) + suporte a vídeo e frames de rolagem',
                'Botão WhatsApp inteligente pós-dobra, acessibilidade (prefers-reduced-motion) e SEO técnico',
                'Entrega em código estático otimizado pronto para domínio próprio / Vercel',
            ]
            : [
                'Landing page responsiva (Desktop + Mobile) com foco em conversão imediata',
                'Estrutura limpa com copy, oferta e serviços reais da empresa',
                'Botão direto para WhatsApp e formulário de contato otimizado',
                'Publicação ágil para campanhas de Google Ads / Meta Ads e giro de caixa rápido',
            ];

        $whatsappText = $isFlagship
            ? "Olá! Tudo bem?\n\nPreparamos uma demonstração exclusiva em padrão *Flagship* para *{$clientName}* ({$niche}) — com direção de arte sob medida, animações fluidas de rolagem e estrutura completa de conversão:\n\n🔗 {$previewUrl}\n\nDiferente de sites estáticos comuns, essa experiência posiciona a marca no topo do mercado e já está calibrada para Desktop e Celular.\n\nPosso te explicar em 5 minutos como colocamos essa estrutura no ar no seu domínio?"
            : "Olá! Tudo bem?\n\nMontamos uma prévia rápida e direta de nova página de conversão para *{$clientName}* ({$niche}), pensada para entrar no ar rápido e gerar contatos no WhatsApp:\n\n🔗 {$previewUrl}\n\nSe curtir o formato, conseguimos publicar no seu domínio em poucos dias — e também temos nossa linha *Flagship Cinematográfica* caso queira um posicionamento ainda mais exclusivo.\n\nO que achou da prévia?";

        $phoneDigits = preg_replace('/\D+/', '', (string) ($lead?->phone ?? ($copy['TELEFONE'] ?? '')));
        if (strlen($phoneDigits) === 10 || strlen($phoneDigits) === 11) {
            $phoneDigits = '55'.$phoneDigits;
        }
        $whatsappUrl = $phoneDigits !== ''
            ? 'https://wa.me/'.$phoneDigits.'?text='.urlencode($whatsappText)
            : 'https://wa.me/?text='.urlencode($whatsappText);

        $comparison = [
            [
                'criterion' => 'Posicionamento & Ticket',
                'basic' => 'Giro de Caixa · R$ 1.200 – R$ 2.500',
                'flagship' => 'Flagship Autoral · R$ 5.000 – R$ 12.000',
            ],
            [
                'criterion' => 'Direção de Arte & Movimento',
                'basic' => 'Layout limpo, responsivo e direto',
                'flagship' => 'GSAP 3 + ScrollTrigger, parallax multi-camada e coreografia 60fps',
            ],
            [
                'criterion' => 'Mídia & Imersão Visual',
                'basic' => 'Fotos otimizadas da empresa/setor',
                'flagship' => 'Imagens integradas ao fundo sem bordas + vídeo/frames para scroll',
            ],
            [
                'criterion' => 'Arquitetura de Conversão',
                'basic' => 'Landing objetiva para tráfego pago',
                'flagship' => 'Playbook completo de 9 blocos + compliance profissional do setor',
            ],
            [
                'criterion' => 'Prazo Médio de Entrega',
                'basic' => '2 a 4 dias úteis',
                'flagship' => '7 a 12 dias úteis',
            ],
        ];

        $slug = Str::slug($clientName ?: ('pagina-'.$page->id)) ?: ('pagina-'.$page->id);
        $exportFilename = $slug.'-'.($isFlagship ? 'flagship' : 'basico').'.html';

        return [
            'page_id' => $page->id,
            'client_name' => $clientName,
            'niche' => $niche,
            'tier' => $tier,
            'is_flagship' => $isFlagship,
            'suggested_range' => $suggestedRange,
            'delivery_time' => $deliveryTime,
            'deliverables' => $deliverables,
            'comparison' => $comparison,
            'preview_url' => $previewUrl,
            'export_url' => $exportUrl,
            'export_filename' => $exportFilename,
            'whatsapp_text' => $whatsappText,
            'whatsapp_url' => $whatsappUrl,
        ];
    }

    /**
     * Renderiza o HTML autônomo pronto para entrega/deploy estático (Vercel, Netlify, hospedagem do cliente).
     */
    public function renderStandaloneHtml(GeneratedPage $page): string
    {
        $page->loadMissing('lead');
        $copyData = is_array($page->copy_data) ? $page->copy_data : [];
        $templateName = (string) $page->template_name;

        $library = app(TemplateLibraryService::class);
        $skillModel = app(SkillModelLibraryService::class)->find($templateName);
        $customPath = $library->bladePath($templateName);

        $data = [
            'copyData' => $copyData,
            'copy' => $copyData,
            'lead' => $page->lead,
        ];

        if ($customPath) {
            $html = view()->file($customPath, $data)->render();
        } elseif ($skillModel && view()->exists($skillModel['view'])) {
            $html = view($skillModel['view'], $data)->render();
        } elseif (view()->exists('gerador-template.'.$templateName)) {
            $html = view('gerador-template.'.$templateName, $data)->render();
        } else {
            $html = view('gerador-template.template-base', $data)->render();
        }

        // Converte caminhos relativos /storage/ e /images/ em URLs absolutas (inclusive dentro de @json/@js)
        $appUrl = rtrim((string) config('app.url', ''), '/');
        if ($appUrl !== '') {
            $html = preg_replace(
                '/(src|href|poster)=(["\'])\/(storage|images)\//i',
                '$1=$2'.$appUrl.'/$3/',
                $html
            ) ?? $html;
            $html = preg_replace(
                '/url\((["\']?)\/(storage|images)\//i',
                'url($1'.$appUrl.'/$2/',
                $html
            ) ?? $html;
            $escapedBase = str_replace('/', '\\/', $appUrl);
            $html = str_replace(
                ['"\\/storage\\/', '"\\/images\\/'],
                ['"'.$escapedBase.'\\/storage\\/', '"'.$escapedBase.'\\/images\\/'],
                $html
            );
            $html = preg_replace(
                '/"\/(storage|images)\//i',
                '"'.$appUrl.'/$1/',
                $html
            ) ?? $html;
        }

        return $html;
    }
}
