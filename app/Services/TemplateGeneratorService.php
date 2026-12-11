<?php

namespace App\Services;

use App\Models\Lead;
use App\Services\Ai\SkillLibraryService;
use App\Services\Ai\SkillModelLibraryService;
use Illuminate\Support\Str;

class TemplateGeneratorService
{
    /**
     * Registry of all available Landing Page templates.
     */
    public static function getAvailableTemplates(): array
    {
        $builtIn = self::builtInTemplates();

        try {
            $skillModels = app(SkillModelLibraryService::class)->catalog();
        } catch (\Throwable $e) {
            $skillModels = [];
        }

        try {
            $custom = app(TemplateLibraryService::class)->catalog();
        } catch (\Throwable $e) {
            $custom = [];
        }

        return array_merge($builtIn, $skillModels, $custom);
    }

    /**
     * Prateleiras oficiais do catálogo de modelos.
     */
    public static function tiers(): array
    {
        return [
            'flagship' => [
                'key' => 'flagship',
                'label' => 'Flagship R$ 5.000+',
                'short' => 'Flagship 5k+',
                'description' => 'Sites imersivos com coreografia GSAP 3 + ScrollTrigger, cenas pinadas e direção de arte Awwwards/Apple.',
            ],
            'basic' => [
                'key' => 'basic',
                'label' => 'Linha Básica · Giro de Caixa',
                'short' => 'Linha Básica',
                'description' => 'Layouts limpos, rápidos, responsivos e de alta conversão para entrega ágil e giro de caixa.',
            ],
            'custom' => [
                'key' => 'custom',
                'label' => 'Personalizados',
                'short' => 'Personalizados',
                'description' => 'Templates salvos e aprovados pelo operador.',
            ],
            'backup_v1' => [
                'key' => 'backup_v1',
                'label' => 'Backup v1 · Legado',
                'short' => 'Backup v1',
                'description' => 'Modelos e skills anteriores preservados para compatibilidade sem quebrar páginas existentes.',
            ],
        ];
    }

    /**
     * Templates nativos do sistema (arquivos em resources/views/gerador-template).
     * Prateleira: Linha Básica · Giro de Caixa.
     */
    public static function builtInTemplates(): array
    {
        $items = [
            'template-base' => [
                'slug' => 'template-base',
                'name' => 'Editorial Premium',
                'category' => 'Autoridade & Serviços',
                'badge' => 'Mais Versátil',
                'description' => 'Layout editorial claro de alto contraste, ideal para clínicas, consultórios, advocacia e negócios locais.',
                'accent' => '#0F766E',
                'surface' => '#F8FAFC',
                'icon' => 'fa-gem',
            ],
            'template-corporate' => [
                'slug' => 'template-corporate',
                'name' => 'Corporativo Executive',
                'category' => 'B2B & Tecnologia',
                'badge' => 'Dark Alto Contraste',
                'description' => 'Visual executivo escuro com grids bento, prova de autoridade e foco em credibilidade corporativa.',
                'accent' => '#C8794A',
                'surface' => '#0B0F1A',
                'icon' => 'fa-building',
            ],
            'template-conversion' => [
                'slug' => 'template-conversion',
                'name' => 'Landing Express Pro',
                'category' => 'Alta Conversão',
                'badge' => 'Foco WhatsApp',
                'description' => 'Estrutura enxuta orientada a ação imediata com hero split, oferta clara, benefícios e CTA recorrente.',
                'accent' => '#EA580C',
                'surface' => '#111827',
                'icon' => 'fa-bolt',
            ],
            'phantom-x9' => [
                'slug' => 'phantom-x9',
                'name' => 'Gamer 3D Showcase',
                'category' => 'Produto & E-commerce 3D',
                'badge' => 'Criada do 0',
                'description' => 'Landing page flagship de produto (KRONOS PHANTOM X9 PRO) com palco 3D multi-ângulo, vista explodida interativa dos drivers e paleta branco/preto/roxo.',
                'accent' => '#7C3AED',
                'surface' => '#09090E',
                'icon' => 'fa-headphones',
            ],
            'lf-resolve' => [
                'slug' => 'lf-resolve',
                'name' => 'Consultoria 3D Flagship (LF Resolve)',
                'category' => 'Consultoria Financeira & Crédito',
                'badge' => 'Base Phantom X9',
                'description' => 'Modelo Phantom X9 adaptado para Lopes Ferreira Consultoria Financeira (LF Resolve) com paleta Azul Marinho + Dourado, palco 3D, console interativo em 4 etapas e simulador de Rating.',
                'accent' => '#0B2A6B',
                'surface' => '#060B18',
                'icon' => 'fa-shield-halved',
            ],
            'template-pricing-pro' => [
                'slug' => 'template-pricing-pro',
                'name' => 'Pricing Pro Dark',
                'category' => 'Planos & Preços',
                'badge' => '3 Planos',
                'description' => 'Página de planos em fundo escuro com 3 ofertas, destaque do plano principal, comparativo de itens, garantia e FAQ. Ideal para vender pacotes e recorrência.',
                'accent' => '#E0A23E',
                'surface' => '#0B0F1A',
                'icon' => 'fa-tags',
            ],
            'template-pricing-local' => [
                'slug' => 'template-pricing-local',
                'name' => 'Pricing Local Light',
                'category' => 'Planos & Preços',
                'badge' => 'Conversão Local',
                'description' => 'Página clara de preços para serviços locais, com 3 pacotes, ancoragem de valor, garantia, depoimentos e CTA direto no WhatsApp.',
                'accent' => '#0F766E',
                'surface' => '#F8FAFC',
                'icon' => 'fa-receipt',
            ],
            'template-clinic-trust' => [
                'slug' => 'template-clinic-trust',
                'name' => 'Clínica Trust',
                'category' => 'Saúde & Clínicas',
                'badge' => 'Autoridade',
                'description' => 'Layout clean para clínicas e consultórios, com prova de autoridade, especialidades, apresentação do especialista, depoimentos e agendamento por WhatsApp.',
                'accent' => '#0D9488',
                'surface' => '#FFFFFF',
                'icon' => 'fa-stethoscope',
            ],
            'template-restaurant-menu' => [
                'slug' => 'template-restaurant-menu',
                'name' => 'Restaurante Menu',
                'category' => 'Gastronomia & Delivery',
                'badge' => 'Imersivo',
                'description' => 'Experiência gastronômica com hero imersivo, destaques do cardápio, galeria do ambiente, etapas do pedido e CTA de reserva/delivery no WhatsApp.',
                'accent' => '#B45309',
                'surface' => '#FFF7ED',
                'icon' => 'fa-utensils',
            ],
            'template-lead-express' => [
                'slug' => 'template-lead-express',
                'name' => 'Oferta Express',
                'category' => 'Alta Conversão',
                'badge' => 'WhatsApp',
                'description' => 'Landing de oferta única, com urgência, benefícios escaneáveis, prova social, formulário curto e CTA fixo de WhatsApp para maximizar contatos.',
                'accent' => '#EA580C',
                'surface' => '#0B0F1A',
                'icon' => 'fa-bolt',
            ],
            'template-cinematic' => [
                'slug' => 'template-cinematic',
                'name' => 'Premium Cinematográfico',
                'category' => 'Cinema & Premium',
                'badge' => 'Linha Básica · Frames',
                'description' => 'Layout premium com abertura em frames controlados pela rolagem, vídeo local/IA, kit de mídia por setor e identidade real do cliente preservada.',
                'accent' => '#C8A46A',
                'surface' => '#0B0A09',
                'icon' => 'fa-film',
            ],
        ];

        foreach ($items as $slug => &$meta) {
            $meta['tier'] = 'basic';
            $meta['tier_label'] = 'Linha Básica · Giro de Caixa';
        }
        unset($meta);

        return $items;
    }

    /**
     * Groups of editable variables exposed to the operator UI.
     */
    public static function getEditableSchema(): array
    {
        $schema = [
            'Identidade & Cores' => [
                'NOME_EMPRESA' => ['label' => 'Nome da Empresa', 'type' => 'text'],
                'NICHO_EMPRESA' => ['label' => 'Nicho / Segmento', 'type' => 'text'],
                'PRIMARY_COLOR' => ['label' => 'Cor Primária (Hex)', 'type' => 'color'],
                'SECONDARY_COLOR' => ['label' => 'Cor Secundária (Hex)', 'type' => 'color'],
                'LOGO_URL' => ['label' => 'URL da Logo', 'type' => 'url'],
                'HERO_IMAGE' => ['label' => 'Imagem Principal (Hero)', 'type' => 'url'],
                'ABOUT_IMAGE' => ['label' => 'Imagem Sobre Nós', 'type' => 'url'],
                'SERVICES_IMAGE' => ['label' => 'Imagem de Serviços', 'type' => 'url'],
            ],
            'Hero & Proposta de Valor' => [
                'HERO_TAG' => ['label' => 'Tag Superior', 'type' => 'text'],
                'HERO_TITULO' => ['label' => 'Título Principal (H1)', 'type' => 'text'],
                'HERO_SUBTITULO' => ['label' => 'Subtítulo de Destaque', 'type' => 'text'],
                'HERO_PARAGRAFO' => ['label' => 'Descrição do Hero', 'type' => 'textarea'],
                'HERO_BTN_1' => ['label' => 'Botão Principal', 'type' => 'text'],
                'HERO_BTN_2' => ['label' => 'Botão Secundário', 'type' => 'text'],
            ],
            'Sobre & Serviços' => [
                'SOBRE_TITULO' => ['label' => 'Título Sobre', 'type' => 'text'],
                'SOBRE_PARAGRAFO' => ['label' => 'Texto Sobre Nós', 'type' => 'textarea'],
                'SERVICO_CARD_1_TITULO' => ['label' => 'Serviço 1 · Título', 'type' => 'text'],
                'SERVICO_CARD_1_TEXTO' => ['label' => 'Serviço 1 · Descrição', 'type' => 'textarea'],
                'SERVICO_CARD_2_TITULO' => ['label' => 'Serviço 2 · Título', 'type' => 'text'],
                'SERVICO_CARD_2_TEXTO' => ['label' => 'Serviço 2 · Descrição', 'type' => 'textarea'],
                'SERVICO_CARD_3_TITULO' => ['label' => 'Serviço 3 · Título', 'type' => 'text'],
                'SERVICO_CARD_3_TEXTO' => ['label' => 'Serviço 3 · Descrição', 'type' => 'textarea'],
            ],
            'Contato & CTA Final' => [
                'TELEFONE' => ['label' => 'Telefone / WhatsApp', 'type' => 'text'],
                'EMAIL' => ['label' => 'E-mail de Contato', 'type' => 'text'],
                'ENDERECO' => ['label' => 'Endereço Completo', 'type' => 'text'],
                'REGISTRO_PROFISSIONAL' => ['label' => 'Registro profissional real (OAB/CRO/CRP/CRM-RQE/CAU/CRECI)', 'type' => 'text'],
                'CTA_FINAL_TITULO' => ['label' => 'CTA Final · Título', 'type' => 'text'],
                'CTA_FINAL_SUBTITULO' => ['label' => 'CTA Final · Subtítulo', 'type' => 'textarea'],
                'CTA_FINAL_BTN' => ['label' => 'CTA Final · Texto do Botão', 'type' => 'text'],
            ],
            'Processo & FAQ do Setor' => [
                'SECTOR_CONVERSION_GOAL' => ['label' => 'Objetivo de conversão do setor', 'type' => 'text'],
                'SECTOR_COMPLIANCE' => ['label' => 'Compliance do setor', 'type' => 'textarea'],
                'PROCESSO_TITULO' => ['label' => 'Processo · Título', 'type' => 'text'],
                'PROCESSO_PASSO_1_TITULO' => ['label' => 'Processo · Passo 1 título', 'type' => 'text'],
                'PROCESSO_PASSO_1_TEXTO' => ['label' => 'Processo · Passo 1 texto', 'type' => 'textarea'],
                'PROCESSO_PASSO_2_TITULO' => ['label' => 'Processo · Passo 2 título', 'type' => 'text'],
                'PROCESSO_PASSO_2_TEXTO' => ['label' => 'Processo · Passo 2 texto', 'type' => 'textarea'],
                'PROCESSO_PASSO_3_TITULO' => ['label' => 'Processo · Passo 3 título', 'type' => 'text'],
                'PROCESSO_PASSO_3_TEXTO' => ['label' => 'Processo · Passo 3 texto', 'type' => 'textarea'],
                'PROCESSO_PASSO_4_TITULO' => ['label' => 'Processo · Passo 4 título (opcional)', 'type' => 'text'],
                'PROCESSO_PASSO_4_TEXTO' => ['label' => 'Processo · Passo 4 texto (opcional)', 'type' => 'textarea'],
                'FAQ_TITULO' => ['label' => 'FAQ · Título', 'type' => 'text'],
                'FAQ_1_PERGUNTA' => ['label' => 'FAQ 1 · Pergunta', 'type' => 'text'],
                'FAQ_1_RESPOSTA' => ['label' => 'FAQ 1 · Resposta', 'type' => 'textarea'],
                'FAQ_2_PERGUNTA' => ['label' => 'FAQ 2 · Pergunta', 'type' => 'text'],
                'FAQ_2_RESPOSTA' => ['label' => 'FAQ 2 · Resposta', 'type' => 'textarea'],
                'FAQ_3_PERGUNTA' => ['label' => 'FAQ 3 · Pergunta', 'type' => 'text'],
                'FAQ_3_RESPOSTA' => ['label' => 'FAQ 3 · Resposta', 'type' => 'textarea'],
                'FAQ_4_PERGUNTA' => ['label' => 'FAQ 4 · Pergunta', 'type' => 'text'],
                'FAQ_4_RESPOSTA' => ['label' => 'FAQ 4 · Resposta', 'type' => 'textarea'],
            ],
        ];

        $pricing = [
            'PRICING_TAG' => ['label' => 'Preços · Tag', 'type' => 'text'],
            'PRICING_TITULO' => ['label' => 'Preços · Título', 'type' => 'text'],
            'PRICING_SUBTITULO' => ['label' => 'Preços · Subtítulo', 'type' => 'textarea'],
            'PRICING_NOTA' => ['label' => 'Preços · Observação', 'type' => 'text'],
            'PRICING_GARANTIA' => ['label' => 'Preços · Garantia', 'type' => 'text'],
        ];

        for ($plan = 1; $plan <= 3; $plan++) {
            $pricing["PLANO_{$plan}_NOME"] = ['label' => "Plano {$plan} · Nome", 'type' => 'text'];
            $pricing["PLANO_{$plan}_DESCRICAO"] = ['label' => "Plano {$plan} · Descrição", 'type' => 'text'];
            $pricing["PLANO_{$plan}_PRECO"] = ['label' => "Plano {$plan} · Preço", 'type' => 'text'];
            $pricing["PLANO_{$plan}_PERIODO"] = ['label' => "Plano {$plan} · Período", 'type' => 'text'];
            $pricing["PLANO_{$plan}_DESTAQUE"] = ['label' => "Plano {$plan} · Selo (opcional)", 'type' => 'text'];
            $pricing["PLANO_{$plan}_CTA"] = ['label' => "Plano {$plan} · Botão", 'type' => 'text'];
            for ($item = 1; $item <= 5; $item++) {
                $pricing["PLANO_{$plan}_ITEM_{$item}"] = ['label' => "Plano {$plan} · Item {$item}", 'type' => 'text'];
            }
        }

        $schema['Planos & Preços'] = $pricing;

        return $schema;
    }

    /**
     * Generate 100% dynamic, niche-agnostic copy & visual variables from Lead + Sniffed website data.
     */
    public function generateCopyData(Lead $lead, array $scrapedData, string $templateName = 'template-base'): array
    {
        $h1 = $scrapedData['h1'] ?? [];
        $h2 = $scrapedData['h2'] ?? [];
        $h3 = $scrapedData['h3'] ?? [];
        $p = $scrapedData['paragraphs'] ?? [];
        $services = $scrapedData['services'] ?? [];
        $social = $scrapedData['social_links'] ?? [];

        $brandName = trim((string) ($lead->name ?: ($scrapedData['brand_name'] ?? 'Sua Empresa')));
        $niche = trim((string) ($lead->niche ?: 'Serviços Especializados'));

        // Perfil do setor: define imagens, serviços e textos de apoio coerentes
        // com o segmento real do cliente (advocacia, odontologia, etc.).
        $sector = SectorLibraryService::resolve($niche);
        $sectorImages = SectorLibraryService::imagesFor($niche);

        // Playbook de landing page por setor: paleta, rótulos, FAQ e direção
        // de arte usados tanto nos modelos nativos quanto no cinematográfico.
        $playbook = app(SkillLibraryService::class);
        $sectorLabels = $playbook->sectorLabels($niche);
        $sectorPalette = $playbook->sectorPalette($niche);
        $sectorFaq = $playbook->sectorFaq($niche);
        $sectorGuide = $playbook->sectorGuide($niche);
        $sectorImageStyle = $playbook->sectorImageStyle($niche);
        $sectorProcess = $playbook->sectorProcess($niche);
        $sectorDifferentiators = $playbook->sectorDifferentiators($niche);
        $sectorTypography = $playbook->sectorTypography($niche);
        $sectorCta = $playbook->sectorCta($niche);
        $sectorPhotoSlots = $playbook->sectorPhotoSlots($niche);
        $sectorCompliance = $playbook->sectorCompliance($niche);
        $sectorConversionGoal = $playbook->sectorConversionGoal($niche);
        $phone = trim((string) ($lead->phone ?: ($scrapedData['phones'][0] ?? '')));
        $email = trim((string) ($lead->email ?: ($scrapedData['emails'][0] ?? '')));
        $address = trim((string) ($lead->address ?: ($scrapedData['address'] ?? 'Atendimento presencial e online')));
        $website = trim((string) ($lead->website ?: ($scrapedData['url'] ?? '#')));

        $cleanPhoneDigits = preg_replace('/\D/', '', $phone);
        if (strlen($cleanPhoneDigits) === 10 || strlen($cleanPhoneDigits) === 11) {
            $cleanPhoneDigits = '55'.$cleanPhoneDigits;
        }
        $whatsappLink = ! empty($social['whatsapp'])
            ? $social['whatsapp']
            : ($cleanPhoneDigits ? "https://wa.me/{$cleanPhoneDigits}?text=".urlencode("Olá! Vim pelo site da {$brandName} e gostaria de solicitar um atendimento.") : '#contato');

        // Colors with high-contrast defaults per template
        $templates = self::getAvailableTemplates();
        $defaultPrimary = $templates[$templateName]['accent'] ?? '#0F766E';
        $primaryColor = $scrapedData['colors'][0] ?? ($scrapedData['primary_color'] ?? ($sectorPalette[0] ?? $defaultPrimary));
        $secondaryColor = $scrapedData['colors'][1] ?? ($sectorPalette[1] ?? '#1E293B');
        $primaryContrast = app(WebSnifferService::class)->getContrastColor($primaryColor);

        // Images (smart assignment: Logo vs Hero vs About vs Services)
        // Prioriza fotos reais do site do cliente; quando não existem (ou são
        // genéricas/ícones), usa o acervo do setor em public/images/setores.
        $logoUrl = $scrapedData['logo_url'] ?? null;
        $images = $this->resolveContentImages($scrapedData, $niche, $logoUrl);
        $allImages = $images['all'];
        $heroImage = $images['hero'];
        $aboutImage = $images['about'];
        $servicesImage = $images['services'];
        $galleryImages = $images['gallery'];
        $imageSource = $images['source'];
        $clientImagesCount = $images['client_count'];

        // Quando o cliente não tem fotos próprias, prefere o acervo nomeado pelo
        // slug do playbook (ex.: fisioterapia-hero.jpg), que é mais específico
        // que o slug interno antigo do SectorLibraryService.
        $playbookImageSlug = $sectorGuide['slug'] ?? null;
        if ($imageSource !== 'client' && is_string($playbookImageSlug) && $playbookImageSlug !== '') {
            $playbookHero = SectorLibraryService::asset($playbookImageSlug, 'hero');
            if ($playbookHero) {
                $heroImage = $playbookHero;
                $aboutImage = SectorLibraryService::asset($playbookImageSlug, 'sobre') ?: $heroImage;
                $servicesImage = SectorLibraryService::asset($playbookImageSlug, 'servicos') ?: $aboutImage;
                $galleryImages = array_values(array_filter([$heroImage, $aboutImage, $servicesImage]));
                $imageSource = 'sector';
            }
        }

        // Registration & CNPJ — só usa dado real; nunca inventa registro de classe.
        $registration = ! empty($scrapedData['registrations'])
            ? (string) $scrapedData['registrations'][0]
            : (! empty($scrapedData['cnpjs']) ? 'CNPJ '.$scrapedData['cnpjs'][0] : '');
        $registrationLabel = [
            'advocacia' => 'OAB',
            'odontologia' => 'CRO',
            'estetica' => 'Registro profissional',
            'psicologia' => 'CRP',
            'saude' => 'CRM/RQE',
            'arquitetura' => 'CAU',
            'imoveis' => 'CRECI',
            'fisioterapia' => 'CREFITO',
            'nutricao' => 'CRN',
            'veterinaria' => 'CRMV',
            'contabilidade' => 'CRC',
            'construcao' => 'CREA/CAU',
            'educacao' => 'Credenciamento',
        ][$sectorGuide['slug'] ?? ''] ?? '';
        $registrationRequired = in_array($sectorGuide['slug'] ?? '', [
            'advocacia', 'odontologia', 'psicologia', 'saude', 'arquitetura', 'imoveis',
            'fisioterapia', 'nutricao', 'veterinaria', 'contabilidade', 'construcao',
        ], true);

        // Build 6 service cards cleanly from scraped services or the sector playbook
        $sourceServices = ! empty($sectorGuide['servicos'])
            ? (array) $sectorGuide['servicos']
            : (array) $sector['services'];
        $defaultServices = [];
        foreach (array_slice($sourceServices, 0, 6) as $sectorService) {
            $title = is_array($sectorService)
                ? (string) ($sectorService['title'] ?? $sectorService['titulo'] ?? $sectorService[0] ?? '')
                : (string) $sectorService;
            $description = is_array($sectorService)
                ? (string) ($sectorService['description'] ?? $sectorService['texto'] ?? $sectorService[1] ?? '')
                : '';

            $defaultServices[] = [
                'title' => $title ?: 'Atendimento Especializado',
                'description' => $description ?: "Soluções completas em {$niche} para o seu momento.",
            ];
        }
        while (count($defaultServices) < 6) {
            $defaultServices[] = ['title' => 'Atendimento Especializado', 'description' => "Soluções sob medida em {$niche}."];
        }

        $resolvedServices = [];
        for ($i = 0; $i < 6; $i++) {
            $scrapedSvc = $services[$i] ?? null;
            $fallbackTitle = $h2[$i] ?? ($h3[$i] ?? $defaultServices[$i]['title']);
            $fallbackDesc = isset($p[$i + 1]) ? Str::limit($p[$i + 1], 150) : $defaultServices[$i]['description'];

            $resolvedServices[$i] = [
                'title' => ! empty($scrapedSvc['title']) ? Str::limit($scrapedSvc['title'], 60) : Str::limit($fallbackTitle, 60),
                'description' => ! empty($scrapedSvc['description']) ? Str::limit($scrapedSvc['description'], 165) : $fallbackDesc,
            ];
        }

        // Dynamic Hero Title / Paragraph
        $heroTitle = ! empty($h1[0]) && mb_strlen($h1[0]) <= 110
            ? $h1[0]
            : ($sectorGuide['hero_titulo'] ?? $sector['headline']);

        $heroParagraph = ! empty($p[0])
            ? Str::limit($p[0], 240)
            : (! empty($scrapedData['meta_description'])
                ? Str::limit($scrapedData['meta_description'], 240)
                : ($sectorGuide['about_text'] ?? "A {$brandName} combina experiência prática, atendimento consultivo e soluções sob medida em {$niche} para entregar resultados consistentes."));

        $aboutTitle = ! empty($h2[0]) && mb_strlen($h2[0]) <= 90
            ? $h2[0]
            : ($sectorGuide['about_title'] ?? $sector['about_title']);

        $aboutParagraph = ! empty($p[1])
            ? Str::limit($p[1], 320)
            : ($sectorGuide['about_text'] ?? $sector['about_text']);

        $aboutParagraph2 = ! empty($p[2])
            ? Str::limit($p[2], 260)
            : 'Cada atendimento é planejado individualmente para garantir agilidade, segurança e o melhor custo-benefício para o seu momento.';

        $hasRating = $lead->rating > 0;
        $ratingVal = $hasRating ? number_format((float) $lead->rating, 1, ',', '').' ★' : 'Atendimento';
        $reviewsLbl = $hasRating && $lead->reviews_count > 0
            ? "{$lead->reviews_count}+ Avaliações no Google"
            : 'Humano e consultivo';
        $marqueeDifferentials = array_slice(array_map(
            fn ($item) => mb_strtoupper($item['titulo'], 'UTF-8'),
            $sectorDifferentiators
        ), 0, 4);

        $copy = [
            'TEMPLATE_NAME' => $templateName,
            'NOME_EMPRESA' => $brandName,
            'NICHO_EMPRESA' => $niche,
            'SECTOR_SLUG' => $sector['slug'],
            'SECTOR_PLAYBOOK_SLUG' => $sectorGuide['slug'] ?? null,
            'SECTOR_LABEL' => $sectorGuide['label'] ?? $sector['label'],
            'SECTOR_ACCENT' => $sectorPalette[0] ?? $sector['accent'],
            'SECTOR_OBJECTIVE' => $sectorGuide['objetivo'] ?? '',
            'SECTOR_SECTIONS' => $sectorGuide['secoes'] ?? [],
            'SECTOR_SECTIONS_DETAILED' => $sectorGuide['secoes_detalhadas'] ?? [],
            'SECTOR_PALETTE' => $sectorPalette,
            'SECTOR_IMAGE_STYLE' => $sectorImageStyle,
            'SECTOR_CONVERSION_GOAL' => $sectorConversionGoal,
            'SECTOR_COMPLIANCE' => $sectorCompliance,
            'SECTOR_TYPOGRAPHY' => $sectorTypography['style'] ?? 'sans',
            'SECTOR_FONT_HEADING' => $sectorTypography['heading'] ?? '',
            'SECTOR_FONT_BODY' => $sectorTypography['body'] ?? '',
            'SECTOR_CTA_PRIMARY' => $sectorCta['primary'] ?: 'Falar Agora',
            'SECTOR_CTA_SECONDARY' => $sectorCta['secondary'] ?: 'Conhecer Soluções',
            'SECTOR_CTA_FINAL' => $sectorCta['final'] ?: 'Falar no WhatsApp',
            'SECTOR_PHOTO_SLOTS' => $sectorPhotoSlots,
            'SECTOR_PROCESS' => $sectorProcess,
            'SECTOR_DIFFERENTIATORS' => $sectorDifferentiators,
            'URL_EMPRESA' => $website,
            'META_DESCRIPTION' => ! empty($scrapedData['meta_description']) ? $scrapedData['meta_description'] : "Conheça a {$brandName} — referência em {$niche}.",
            'META_KEYWORDS' => ! empty($scrapedData['meta_keywords']) ? $scrapedData['meta_keywords'] : "{$brandName}, {$niche}",

            // Contacts & Links
            'TELEFONE' => $phone ?: 'Solicitar via WhatsApp',
            'EMAIL' => $email ?: 'Atendimento Digital',
            'ENDERECO' => $address,
            'CNPJ' => $scrapedData['cnpjs'][0] ?? '',
            'REGISTRO_PROFISSIONAL' => $registration,
            'REGISTRO_LABEL' => $registrationLabel,
            'REGISTRO_REQUERIDO' => $registrationRequired,
            'WHATSAPP_LINK' => $whatsappLink,
            'INSTAGRAM_LINK' => $social['instagram'] ?? '#',
            'FACEBOOK_LINK' => $social['facebook'] ?? '#',
            'LINKEDIN_LINK' => $social['linkedin'] ?? '#',
            'MAPS_LINK' => $address ? 'https://www.google.com/maps/search/?api=1&query='.urlencode($address) : '#',

            // Colors & Images
            'PRIMARY_COLOR' => $primaryColor,
            'SECONDARY_COLOR' => $secondaryColor,
            'PRIMARY_CONTRAST' => $primaryContrast,
            'LOGO_URL' => $logoUrl,
            'HERO_IMAGE' => $heroImage,
            'ABOUT_IMAGE' => $aboutImage,
            'SERVICES_IMAGE' => $servicesImage,
            'GALLERY_IMAGES' => $galleryImages,
            'IMAGE_SOURCE' => $imageSource,
            'CLIENT_IMAGES_COUNT' => $clientImagesCount,
            'sector_images' => $sectorImages,
            'scraped_images' => $allImages,
            'scraped_colors' => ! empty($scrapedData['colors']) ? $scrapedData['colors'] : [$primaryColor, $secondaryColor],

            // Navigation (rótulos do playbook do setor quando existirem)
            'MENU_1' => $sectorLabels['servicos'] ?? 'Soluções',
            'MENU_2' => 'Como Funciona',
            'MENU_3' => $sectorLabels['sobre'] ?? 'Sobre',
            'MENU_4' => 'Dúvidas',

            // Hero
            'HERO_TAG' => ($sector['slug'] ?? '') === 'generico' && ! empty($sectorGuide['label'])
                ? $sectorGuide['label']
                : $sector['hero_tag'],
            'HERO_TITULO' => $heroTitle,
            'HERO_SUBTITULO' => "{$brandName} · {$niche}",
            'HERO_PARAGRAFO' => $heroParagraph,
            'HERO_BTN_1' => $sectorCta['primary'] ?: 'Solicitar Atendimento',
            'HERO_BTN_2' => $sectorCta['secondary'] ?: 'Conhecer Soluções',
            'HERO_BADGE_TITULO' => $ratingVal,
            'HERO_BADGE_SUBTITULO' => $reviewsLbl,

            // Marquee (frases do setor, sem promessa de resultado)
            'MARQUEE_1' => mb_strtoupper($niche, 'UTF-8'),
            'MARQUEE_2' => $marqueeDifferentials[0] ?? 'ATENDIMENTO CONSULTIVO',
            'MARQUEE_3' => $marqueeDifferentials[1] ?? 'COMUNICAÇÃO CLARA',
            'MARQUEE_4' => $marqueeDifferentials[2] ?? 'ATENDIMENTO HUMANIZADO',
            'MARQUEE_5' => $marqueeDifferentials[3] ?? 'AGENDAMENTO FÁCIL',
            'MARQUEE_6' => mb_strtoupper($brandName, 'UTF-8'),

            // About
            'SOBRE_TAG' => $sectorLabels['sobre'] ?? 'Sobre Nós',
            'SOBRE_TITULO' => $aboutTitle,
            'CARGO_ESPECIALIDADE' => "Referência em {$niche}",
            'SOBRE_PARAGRAFO' => $aboutParagraph,
            'SOBRE_PARAGRAFO_2' => $aboutParagraph2,

            // Key Metrics
            'METRIC_1_VAL' => $ratingVal,
            'METRIC_1_LBL' => $reviewsLbl,
            'METRIC_2_VAL' => '100%',
            'METRIC_2_LBL' => 'Atendimento Dedicado',
            'METRIC_3_VAL' => 'Ágil',
            'METRIC_3_LBL' => 'Resposta via WhatsApp',
            'METRIC_4_VAL' => 'Sob Medida',
            'METRIC_4_LBL' => "Projetos em {$niche}",

            // Benefits
            'BENEFICIO_1' => $sectorDifferentiators[0]['titulo'] ?? $sector['benefits'][0] ?? 'Diagnóstico transparente antes de qualquer contratação',
            'BENEFICIO_2' => $sectorDifferentiators[1]['titulo'] ?? $sector['benefits'][1] ?? "Equipe especializada e atualizada em {$niche}",
            'BENEFICIO_3' => $sectorDifferentiators[2]['titulo'] ?? $sector['benefits'][2] ?? 'Atendimento ágil com acompanhamento do início ao fim',
            'BENEFICIO_4' => $sectorDifferentiators[3]['titulo'] ?? $sector['benefits'][3] ?? 'Soluções pensadas para gerar resultado concreto',
            'BENEFICIO_EXTRA' => "Na {$brandName}, cada projeto é conduzido com método, transparência e foco total na sua satisfação.",

            // Pricing / Plans (baseado na tabela pública da MaxLead/Insane)
            'PRICING_TAG' => 'Landing Pages de Alta Conversão',
            'PRICING_TITULO' => 'Planos para colocar sua página no ar',
            'PRICING_SUBTITULO' => 'Escolha o nível de estrutura ideal para o seu momento. Todos os projetos incluem design responsivo e botão para WhatsApp.',
            'PRICING_NOTA' => 'Valores de referência da tabela MaxLead. Personalize os planos e preços para o seu negócio.',
            'PRICING_GARANTIA' => 'Escopo, prazo e valores definidos antes de começar.',
            'PLANO_1_NOME' => 'Starter',
            'PLANO_1_DESCRICAO' => 'Para colocar sua página no ar com o essencial bem feito.',
            'PLANO_1_PRECO' => 'R$ 497',
            'PLANO_1_PERIODO' => 'único',
            'PLANO_1_DESTAQUE' => '',
            'PLANO_1_CTA' => 'Quero essa',
            'PLANO_1_ITEM_1' => 'Layout base otimizado',
            'PLANO_1_ITEM_2' => 'Design responsivo',
            'PLANO_1_ITEM_3' => 'Botão para WhatsApp',
            'PLANO_1_ITEM_4' => 'Prazo de 7 dias',
            'PLANO_1_ITEM_5' => 'Entrega rápida e objetiva',
            'PLANO_2_NOME' => 'Conversion',
            'PLANO_2_DESCRICAO' => 'A mais vendida: estrutura exclusiva, copy estratégica e velocidade.',
            'PLANO_2_PRECO' => 'R$ 997',
            'PLANO_2_PERIODO' => 'único',
            'PLANO_2_DESTAQUE' => 'A mais vendida',
            'PLANO_2_CTA' => 'Quero essa',
            'PLANO_2_ITEM_1' => 'Layout exclusivo',
            'PLANO_2_ITEM_2' => 'Copywriting estratégico',
            'PLANO_2_ITEM_3' => 'Velocidade extrema (menos de 1s)',
            'PLANO_2_ITEM_4' => 'Integração com Pix/Checkout',
            'PLANO_2_ITEM_5' => 'Prazo de 14 dias',
            'PLANO_3_NOME' => 'Scale',
            'PLANO_3_DESCRICAO' => 'Para escalar com testes, animações premium e métricas avançadas.',
            'PLANO_3_PRECO' => 'R$ 1.997',
            'PLANO_3_PERIODO' => 'único',
            'PLANO_3_DESTAQUE' => 'Estratégico',
            'PLANO_3_CTA' => 'Quero essa',
            'PLANO_3_ITEM_1' => 'Tudo da Conversion',
            'PLANO_3_ITEM_2' => 'Teste A/B de estrutura',
            'PLANO_3_ITEM_3' => 'Animações premium',
            'PLANO_3_ITEM_4' => 'Painel de métricas avançado',
            'PLANO_3_ITEM_5' => 'Acompanhamento próximo',

            // Services (6 dynamic cards)
            'SERVICOS_TAG' => $sectorLabels['servicos'] ?? 'Nossas Soluções',
            'SERVICOS_TITULO' => $sectorLabels['servicos'] ?? "Soluções completas em {$niche}",
            'SERVICOS_SUBTITULO' => ! empty($sectorGuide['objetivo'])
                ? $sectorGuide['objetivo']
                : "Confira como a {$brandName} pode ajudar você ou sua empresa hoje mesmo.",
            'SERVICO_CARD_1_TITULO' => $resolvedServices[0]['title'],
            'SERVICO_CARD_1_TEXTO' => $resolvedServices[0]['description'],
            'SERVICO_CARD_2_TITULO' => $resolvedServices[1]['title'],
            'SERVICO_CARD_2_TEXTO' => $resolvedServices[1]['description'],
            'SERVICO_CARD_3_TITULO' => $resolvedServices[2]['title'],
            'SERVICO_CARD_3_TEXTO' => $resolvedServices[2]['description'],
            'SERVICO_CARD_4_TITULO' => $resolvedServices[3]['title'],
            'SERVICO_CARD_4_TEXTO' => $resolvedServices[3]['description'],
            'SERVICO_CARD_5_TITULO' => $resolvedServices[4]['title'],
            'SERVICO_CARD_5_TEXTO' => $resolvedServices[4]['description'],
            'SERVICO_CARD_6_TITULO' => $resolvedServices[5]['title'],
            'SERVICO_CARD_6_TEXTO' => $resolvedServices[5]['description'],

            // Differentials (Bento section) — usa os diferenciais do setor quando existirem.
            'DIFERENCIAIS_TAG' => $sectorLabels['diferenciais'] ?? 'Diferenciais',
            'DIFERENCIAIS_TITULO' => $sectorLabels['diferenciais'] ?? 'Uma abordagem orientada a resultado',
            'DIFERENCIAIS_SUBTITULO' => 'Estrutura moderna, processo organizado e transparência em cada etapa.',
            'DIFERENCIAL_1_TITULO' => $sectorDifferentiators[0]['titulo'] ?? 'Planejamento Personalizado',
            'DIFERENCIAL_1_TEXTO' => $sectorDifferentiators[0]['texto'] ?? "Entendemos sua necessidade específica em {$niche} para entregar a solução exata, sem fórmulas genéricas.",
            'DIFERENCIAL_2_TITULO' => $sectorDifferentiators[1]['titulo'] ?? 'Transparência & Confiança',
            'DIFERENCIAL_2_TEXTO' => $sectorDifferentiators[1]['texto'] ?? 'Comunicação clara sobre prazos, etapas e entregáveis desde o primeiro contato.',
            'DIFERENCIAL_3_TITULO' => $sectorDifferentiators[2]['titulo'] ?? 'Agilidade no Suporte',
            'DIFERENCIAL_3_TEXTO' => $sectorDifferentiators[2]['texto'] ?? 'Canal direto pelo WhatsApp para tirar dúvidas e agilizar agendamentos ou orçamentos.',
            'DIFERENCIAL_4_TITULO' => $sectorDifferentiators[3]['titulo'] ?? 'Qualidade Comprovada',
            'DIFERENCIAL_4_TEXTO' => $sectorDifferentiators[3]['texto'] ?? "Compromisso contínuo com excelência técnica e satisfação dos clientes da {$brandName}.",

            // Processo/metodologia do setor (3 a 4 passos)
            'PROCESSO_TAG' => $sectorLabels['processo'] ?? 'Como Funciona',
            'PROCESSO_TITULO' => $sectorLabels['processo'] ?? 'Como funciona o atendimento',
            'PROCESSO_SUBTITULO' => 'Um caminho claro, do primeiro contato ao acompanhamento.',
            'PROCESSO_PASSO_1_TITULO' => $sectorProcess[0]['titulo'] ?? 'Conversa inicial',
            'PROCESSO_PASSO_1_TEXTO' => $sectorProcess[0]['texto'] ?? 'Entendemos o seu momento e o que você precisa resolver.',
            'PROCESSO_PASSO_2_TITULO' => $sectorProcess[1]['titulo'] ?? 'Diagnóstico e proposta',
            'PROCESSO_PASSO_2_TEXTO' => $sectorProcess[1]['texto'] ?? 'Apresentamos o caminho mais adequado, com clareza e sem promessas vazias.',
            'PROCESSO_PASSO_3_TITULO' => $sectorProcess[2]['titulo'] ?? 'Execução e acompanhamento',
            'PROCESSO_PASSO_3_TEXTO' => $sectorProcess[2]['texto'] ?? 'Acompanhamos cada etapa até a entrega, com contato próximo.',
            'PROCESSO_PASSO_4_TITULO' => $sectorProcess[3]['titulo'] ?? '',
            'PROCESSO_PASSO_4_TEXTO' => $sectorProcess[3]['texto'] ?? '',

            // Mid CTA / Experience
            'CTA_INTERMEDIARIA_TITULO' => "Pronto para dar o próximo passo em {$niche}?",
            'CTA_INTERMEDIARIA_TEXTO' => "Converse diretamente com a equipe da {$brandName} e receba um direcionamento personalizado.",
            'PREMIUM_TAG' => 'Atendimento Exclusivo',
            'PREMIUM_TITULO' => "Experiência completa com a {$brandName}",
            'PREMIUM_PARAGRAFO_1' => ! empty($p[3]) ? Str::limit($p[3], 200) : "Estrutura preparada para atender você com agilidade, conforto e total profissionalismo em {$niche}.",
            'PREMIUM_PARAGRAFO_2' => ! empty($p[4]) ? Str::limit($p[4], 180) : 'Clique abaixo para iniciar seu atendimento agora pelo WhatsApp.',
            'PREMIUM_BTN_TEXTO' => 'FALAR COM ESPECIALISTA',

            // Testimonials — só com prova real fornecida; nunca inventar depoimentos.
            'DEPOIMENTOS_TAG' => 'Prova Social',
            'DEPOIMENTOS_TITULO' => 'Quem contrata, recomenda',
            'DEPOIMENTO_1_TEXTO' => '',
            'DEPOIMENTO_1_NOME' => '',
            'DEPOIMENTO_1_TIPO' => '',
            'DEPOIMENTO_2_TEXTO' => '',
            'DEPOIMENTO_2_NOME' => '',
            'DEPOIMENTO_2_TIPO' => '',
            'DEPOIMENTO_3_TEXTO' => '',
            'DEPOIMENTO_3_NOME' => '',
            'DEPOIMENTO_3_TIPO' => '',

            // FAQ (perguntas do playbook do setor quando existirem)
            'FAQ_TITULO' => $sectorLabels['faq'] ?? 'Perguntas Frequentes',
            'FAQ_SUBTITULO' => "Tire suas principais dúvidas antes de falar com a {$brandName}.",
            'FAQ_1_PERGUNTA' => $sectorFaq[0][0] ?? "Como funciona o primeiro atendimento na {$brandName}?",
            'FAQ_1_RESPOSTA' => $sectorFaq[0][1] ?? "Basta clicar no botão de WhatsApp desta página. Nossa equipe faz uma triagem rápida para entender sua necessidade em {$niche} e apresentar a melhor opção.",
            'FAQ_2_PERGUNTA' => $sectorFaq[1][0] ?? 'Os atendimentos são personalizados?',
            'FAQ_2_RESPOSTA' => $sectorFaq[1][1] ?? 'Sim! Cada cliente recebe uma proposta e condução sob medida, respeitando objetivos, prazo e orçamento.',
            'FAQ_3_PERGUNTA' => $sectorFaq[2][0] ?? 'Como solicitar um orçamento ou agendamento?',
            'FAQ_3_RESPOSTA' => $sectorFaq[2][1] ?? 'Você pode solicitar diretamente pelo botão de WhatsApp ou pelos canais de contato disponíveis no rodapé desta página.',
            'FAQ_4_PERGUNTA' => $sectorFaq[3][0] ?? 'Qual é o horário e formato de atendimento?',
            'FAQ_4_RESPOSTA' => $sectorFaq[3][1] ?? "Atendemos com agendamento flexível. Entre em contato para confirmar os horários disponíveis na {$brandName}.",

            // Final CTA & Footer
            'CTA_FINAL_TITULO' => "Fale agora com a {$brandName}",
            'CTA_FINAL_SUBTITULO' => "Solicite seu atendimento ou orçamento personalizado em {$niche} sem compromisso.",
            'CTA_FINAL_BTN' => $sectorCta['final'] ?: 'INICIAR ATENDIMENTO NO WHATSAPP',
            'FOOTER_SOBRE' => Str::limit($heroParagraph, 180),
        ];

        if ($this->isCustomTemplate($templateName)) {
            $library = app(TemplateLibraryService::class);
            $copy = $library->applyBlueprint(
                $copy,
                $library->blueprint($templateName),
                $lead,
                $templateName
            );
        }

        return $copy;
    }

    protected function isCustomTemplate(string $templateName): bool
    {
        try {
            return app(TemplateLibraryService::class)->isCustom($templateName);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Verifica se uma URL de imagem é realmente utilizável como foto de
     * conteúdo (ignora logos, ícones, sprites, pixels de tracking etc.).
     */
    public function isUsableImage(?string $url): bool
    {
        if (! is_string($url)) {
            return false;
        }

        $url = trim($url);
        $lower = strtolower($url);
        if ($url === '' || str_starts_with($lower, 'data:') || str_starts_with($lower, 'blob:')) {
            return false;
        }

        foreach ([
            'sprite', 'favicon', 'logo', 'logotipo', 'brand', 'icon', 'pixel', 'tracking',
            'spacer', 'placeholder', 'avatar', 'whatsapp', 'whats', 'facebook', 'instagram',
            'linkedin', 'youtube', 'loading', 'loader', 'spinner', 'transparent', 'blur_',
            '.woff', '.woff2', '.ttf', '.otf', '.eot', '.css', '.js',
        ] as $needle) {
            if (str_contains($lower, $needle)) {
                return false;
            }
        }

        if (preg_match('/\.svg(\?|$)/', $lower)) {
            return false;
        }

        [$width, $height] = $this->imageDimensionsFromUrl($url);
        if ($width > 0 && $height > 0 && ($width < 300 || $height < 200)) {
            return false;
        }
        if ($width > 0 && $height === 0 && $width < 300) {
            return false;
        }
        if ($height > 0 && $width === 0 && $height < 200) {
            return false;
        }

        return true;
    }

    /**
     * Resolve as imagens de conteúdo (hero, sobre, serviços, galeria) priorizando
     * o site do cliente e caindo para o acervo do setor quando necessário.
     *
     * @return array{hero:string,about:string,services:string,gallery:array<int,string>,all:array<int,string>,source:string,client_count:int}
     */
    public function resolveContentImages(array $scrapedData, ?string $niche, ?string $logoUrl = null): array
    {
        $allImages = array_values(array_filter($scrapedData['images'] ?? []));
        $nonLogoImages = array_values(array_filter($allImages, fn ($img) => $img !== $logoUrl));
        $usableImages = array_values(array_filter($nonLogoImages, fn ($img) => $this->isUsableImage($img)));

        $heroCandidate = $this->isUsableImage($scrapedData['hero_image'] ?? null)
            ? $scrapedData['hero_image']
            : null;

        $contentImages = array_values(array_unique(array_filter(array_merge(
            [$heroCandidate],
            $usableImages
        ))));

        $sectorImages = SectorLibraryService::imagesFor($niche);

        $heroImage = $contentImages[0] ?? $sectorImages['hero'];
        $aboutImage = $contentImages[1] ?? ($sectorImages['sobre'] ?: $heroImage);
        $servicesImage = $contentImages[2] ?? ($sectorImages['servicos'] ?: $heroImage);
        $galleryImages = ! empty($contentImages)
            ? array_slice($contentImages, 0, 6)
            : array_values(array_filter([
                $sectorImages['hero'],
                $sectorImages['sobre'],
                $sectorImages['servicos'],
            ]));

        return [
            'hero' => $heroImage,
            'about' => $aboutImage,
            'services' => $servicesImage,
            'gallery' => $galleryImages,
            'all' => $allImages,
            'source' => ! empty($contentImages) ? 'client' : 'sector',
            'client_count' => count($contentImages),
        ];
    }

    /**
     * Atualiza as imagens de uma página já existente a partir do site atual
     * do cliente. Preserva o restante da copy.
     */
    public function applyClientImagesToCopy(array $copy, Lead $lead, array $scrapedData): array
    {
        $resolved = $this->resolveContentImages($scrapedData, $lead->niche, $scrapedData['logo_url'] ?? null);

        if (! empty($resolved['all'])) {
            $copy['scraped_images'] = $resolved['all'];
        }
        if (! empty($scrapedData['colors'])) {
            $copy['scraped_colors'] = array_values($scrapedData['colors']);
        }

        if ($resolved['source'] === 'client') {
            $copy['HERO_IMAGE'] = $resolved['hero'];
            $copy['ABOUT_IMAGE'] = $resolved['about'];
            $copy['SERVICES_IMAGE'] = $resolved['services'];
            $copy['GALLERY_IMAGES'] = $resolved['gallery'];
            $copy['IMAGE_SOURCE'] = 'client';
            $copy['CLIENT_IMAGES_COUNT'] = $resolved['client_count'];
        } else {
            $copy['CLIENT_IMAGES_COUNT'] = 0;
            $hero = (string) ($copy['HERO_IMAGE'] ?? '');
            if ($hero === '' || str_starts_with($hero, '/images/setores')) {
                $copy['IMAGE_SOURCE'] = 'sector';
            }
        }

        return $copy;
    }

    /**
     * Extrai largura/altura de padrões comuns de URL.
     *
     * @return array{0:int,1:int}
     */
    public function imageDimensionsFromUrl(string $url): array
    {
        $width = 0;
        $height = 0;

        if (preg_match_all('/(?:[?&](?:w|width)=|[\/_,]w_)(\d{2,5})/i', $url, $matches)) {
            $width = max(array_map('intval', $matches[1]));
        }
        if (preg_match_all('/(?:[?&](?:h|height)=|[\/_,]h_)(\d{2,5})/i', $url, $matches)) {
            $height = max(array_map('intval', $matches[1]));
        }
        if (preg_match('/(?:[-_])(\d{2,5})x(\d{2,5})(?:[.\-_]|$)/i', $url, $matches)) {
            $width = max($width, (int) $matches[1]);
            $height = max($height, (int) $matches[2]);
        }

        return [$width, $height];
    }

    /**
     * Reaplica o acervo do setor em páginas já geradas.
     * Só substitui imagens ausentes, genéricas (Unsplash/placeholder) ou
     * ícones — preservando fotos reais extraídas do site do cliente.
     */
    public function applySectorImagesToCopy(array $copy, ?string $niche, bool $force = false): array
    {
        $images = SectorLibraryService::imagesFor($niche);
        $sector = SectorLibraryService::resolve($niche);

        $isGeneric = function ($url) use ($force): bool {
            if ($force) {
                return true;
            }
            if (! is_string($url) || trim($url) === '') {
                return true;
            }
            $lower = strtolower($url);

            return str_contains($lower, 'images.unsplash.com')
                || str_contains($lower, 'placehold')
                || str_contains($lower, 'via.placeholder')
                || ! $this->isUsableImage($url);
        };

        foreach (['HERO_IMAGE' => 'hero', 'ABOUT_IMAGE' => 'sobre', 'SERVICES_IMAGE' => 'servicos'] as $key => $variant) {
            $current = (string) ($copy[$key] ?? '');
            $isSectorImage = str_starts_with($current, '/images/setores/') || str_starts_with($current, '/storage/images/setores/');

            if (! empty($images[$variant]) && ($isGeneric($current) || ($isSectorImage && $current !== $images[$variant]))) {
                $copy[$key] = $images[$variant];
            }
        }

        $gallery = $copy['GALLERY_IMAGES'] ?? [];
        $galleryIsGeneric = empty($gallery) || ! is_array($gallery);
        if (! $galleryIsGeneric && ! $force) {
            $genericCount = 0;
            foreach ($gallery as $item) {
                if ($isGeneric($item)) {
                    $genericCount++;
                }
            }
            $galleryIsGeneric = $genericCount === count($gallery);
        }

        if ($galleryIsGeneric) {
            $copy['GALLERY_IMAGES'] = array_values(array_filter([
                $images['hero'],
                $images['sobre'],
                $images['servicos'],
                $images['cta'],
            ]));
        }

        $copy['SECTOR_SLUG'] = $sector['slug'];
        $copy['SECTOR_LABEL'] = $sector['label'];
        $copy['SECTOR_ACCENT'] = $sector['accent'];
        $copy['sector_images'] = $images;

        $heroAfter = (string) ($copy['HERO_IMAGE'] ?? '');
        if ($force || str_starts_with($heroAfter, '/images/setores')) {
            $copy['IMAGE_SOURCE'] = 'sector';
            $copy['CLIENT_IMAGES_COUNT'] = 0;
        }

        return $copy;
    }

    /**
     * Rich realistic mockup data for live template previews before choosing a lead.
     */
    public function getMockupData(string $templateName = 'template-base', ?string $sector = null): array
    {
        if ($templateName === 'phantom-x9') {
            return self::getPhantomX9CopyData();
        }
        if ($templateName === 'lf-resolve') {
            return self::getLfResolveCopyData();
        }

        $effectiveSector = $sector;
        if (
            ! $effectiveSector
            && (
                str_starts_with($templateName, 'skill-playbook-')
                || str_starts_with($templateName, 'showcase-adv-')
                || str_starts_with($templateName, 'estilo-')
            )
        ) {
            $effectiveSector = 'advocacia';
        }

        if ($effectiveSector) {
            $scenario = app(\App\Services\Ai\PlaybookSectionBuilder::class)->mockupScenario($effectiveSector);
            $copy = $this->generateCopyData($scenario['lead'], $scenario['scraped'], $templateName);
            $copy['SECTOR_SLUG'] = $scenario['sector'];
            if (! empty($scenario['preset']['council_number'])) {
                $copy['REGISTRO_CONSELHO'] = $scenario['preset']['council_number'];
                if (empty($copy['REGISTRO_PROFISSIONAL'])) {
                    $copy['REGISTRO_PROFISSIONAL'] = $scenario['preset']['council_number'];
                }
            }
            if (! empty($scenario['preset']['services'])) {
                foreach (array_slice($scenario['preset']['services'], 0, 4) as $idx => $sTitle) {
                    $n = $idx + 1;
                    $copy['SERVICO_'.$n.'_TITULO'] = $sTitle;
                    $copy['SERVICO_'.$n.'_DESC'] = $scenario['preset']['service_descs'][$idx] ?? ($copy['SERVICO_'.$n.'_DESC'] ?? '');
                }
            }

            return $copy;
        }

        $mockNiche = match ($templateName) {
            'template-clinic-trust' => 'Clínica Médica',
            'template-restaurant-menu' => 'Restaurante',
            'template-lead-express' => 'Serviços Especializados',
            default => 'Consultoria Empresarial',
        };

        $fakeLead = new Lead([
            'name' => 'Vértice Soluções & Consultoria',
            'niche' => $mockNiche,
            'phone' => '(11) 99999-0000',
            'email' => 'contato@verticesolucoes.com.br',
            'address' => 'Av. Paulista, 1500 — Bela Vista, São Paulo/SP',
            'website' => 'https://verticesolucoes.com.br',
            'rating' => 4.9,
            'reviews_count' => 128,
        ]);

        $templates = self::getAvailableTemplates();
        $accent = $templates[$templateName]['accent'] ?? '#0F766E';

        if ($this->isCustomTemplate($templateName)) {
            return $this->generateCopyData($fakeLead, [
                'url' => 'https://verticesolucoes.com.br',
                'brand_name' => 'Vértice Soluções',
                'h1' => [],
                'h2' => [],
                'h3' => [],
                'paragraphs' => [],
                'images' => [],
                'colors' => [],
            ], $templateName);
        }

        $scraped = [
            'url' => 'https://verticesolucoes.com.br',
            'title' => 'Vértice Soluções & Consultoria',
            'brand_name' => 'Vértice Soluções',
            'meta_description' => 'Consultoria estratégica para empresas que buscam crescimento previsível e presença digital de alto impacto.',
            'h1' => ['Transformamos estratégia em crescimento previsível'],
            'h2' => ['Metodologia orientada a dados', 'Diagnóstico Executivo', 'Estruturação Comercial', 'Aceleração Digital'],
            'paragraphs' => [
                'Ajudamos empresas e especialistas a modernizarem sua presença digital, posicionamento e captação de clientes com processos claros e mensuráveis.',
                'Com mais de 10 anos de experiência prática, unimos design de alta conversão, tecnologia e estratégia comercial para gerar resultados consistentes.',
                'Cada projeto começa com um mapeamento profundo do seu mercado e termina com estrutura pronta para escalar.',
            ],
            'colors' => [$accent, '#0F172A'],
        ];

        return $this->generateCopyData($fakeLead, $scraped, $templateName);
    }

    /**
     * Complete copy, palette, and asset metadata for the imported KRONOS PHANTOM X9 PRO showcase page.
     */
    public static function getPhantomX9CopyData(): array
    {
        $images = [
            '/images/phantom-x9/angle-hero.jpg',
            '/images/phantom-x9/angle-side.jpg',
            '/images/phantom-x9/angle-rear.jpg',
            '/images/phantom-x9/drivers-exploded.jpg',
            '/images/phantom-x9/setup-gamer.jpg',
        ];

        return [
            'TEMPLATE_NAME' => 'phantom-x9',
            'NOME_EMPRESA' => 'KRONOS PHANTOM X9 PRO',
            'NICHO_EMPRESA' => 'Periféricos Gamer & Áudio Esports',
            'URL_EMPRESA' => '/phantom-x9',
            'META_DESCRIPTION' => 'KRONOS PHANTOM X9 PRO: Drivers planares de grafeno 50mm, latência wireless de 0.8ms, áudio espacial 360° e 90h de bateria. Ouça cada passo antes do clutch.',
            'META_KEYWORDS' => 'KRONOS PHANTOM X9 PRO, headset gamer wireless, 7.1 planar, grafeno 50mm, esports',
            'TELEFONE' => '(11) 99999-9999',
            'EMAIL' => 'contato@kronosaudio.com.br',
            'ENDERECO' => 'Lote 01 · Envio Expresso Nacional',
            'PRIMARY_COLOR' => '#7C3AED',
            'SECONDARY_COLOR' => '#09090E',
            'PRIMARY_CONTRAST' => '#FFFFFF',
            'LOGO_URL' => '/images/insane-logo/insane-logo-favicon.png',
            'HERO_IMAGE' => '/images/phantom-x9/angle-hero.jpg',
            'ABOUT_IMAGE' => '/images/phantom-x9/setup-gamer.jpg',
            'SERVICES_IMAGE' => '/images/phantom-x9/drivers-exploded.jpg',
            'GALLERY_IMAGES' => $images,
            'scraped_images' => $images,
            'scraped_colors' => ['#7C3AED', '#09090E', '#FFFFFF'],
            'HERO_TAG' => 'ESPORTS FLAGSHIP 2026 • WIRELESS 7.1 PLANAR',
            'HERO_TITULO' => 'Ouça o Inimigo Antes de Ele Aparecer na Tela',
            'HERO_SUBTITULO' => 'KRONOS PHANTOM X9 PRO · Wireless 7.1 Planar',
            'HERO_PARAGRAFO' => 'O KRONOS PHANTOM X9 PRO une drivers planares de grafeno 50mm, latência wireless de 0.8ms e áudio posicional 360° para transformar cada passo em informação letal no clutch.',
            'HERO_BTN_1' => 'Garantir Meu Phantom X9',
            'HERO_BTN_2' => 'Explorar Drivers 3D',
            'SOBRE_TITULO' => 'Engenharia Acústica de Precisão Cirúrgica',
            'SOBRE_PARAGRAFO' => 'Vista explodida interativa em 4 camadas internas: malha acústica hidrofóbica, membrana planar de grafeno 50mm, conjunto magnético de neodímio N52 e câmara ressonante dual-chamber.',
            'SERVICO_CARD_1_TITULO' => 'Phantom X9 Standard — R$ 597',
            'SERVICO_CARD_1_TEXTO' => 'Drivers planares 50mm, conexão USB-C Low Latency e almofadas Cooling Gel.',
            'SERVICO_CARD_2_TITULO' => 'Phantom X9 PRO Wireless — R$ 897',
            'SERVICO_CARD_2_TEXTO' => 'Dongle HyperLink 2.4GHz (0.8ms), Bluetooth 5.4 simultâneo, 90h de bateria e EQ Pro.',
            'SERVICO_CARD_3_TITULO' => 'X9 PRO + Kit Streamer — R$ 1.197',
            'SERVICO_CARD_3_TEXTO' => 'Edição PRO completa + base carregadora magnética RGB roxo e microfone boom broadcast.',
            'CTA_FINAL_TITULO' => 'Reserve Seu PHANTOM X9 PRO',
            'CTA_FINAL_SUBTITULO' => 'Frete expresso grátis + 5% de desconto no PIX ou 12x sem juros no cartão.',
            'CTA_FINAL_BTN' => 'GARANTIR O MEU AGORA',
            'STATIC_EXPORT_URL' => '/geradas/kronos-phantom-x9-pro/index.html',
            'SOURCE_WORKSPACE' => 'd:/Aplicacoes/insanemarketing.com.br',
        ];
    }

    /**
     * Complete copy, palette, and asset metadata for LF Resolve (Lopes Ferreira Consultoria Financeira).
     */
    public static function getLfResolveCopyData(): array
    {
        $images = [
            '/images/lf-resolve/hero-credito.png',
            '/images/lf-resolve/logo-lf-resolve.png',
            '/images/lf-resolve/logo-serasa.png',
            '/images/lf-resolve/logo-spc.jpg',
        ];

        return [
            'TEMPLATE_NAME' => 'lf-resolve',
            'NOME_EMPRESA' => 'LF Resolve — Lopes Ferreira Consultoria Financeira',
            'NICHO_EMPRESA' => 'Consultoria Financeira & Recuperação de Crédito',
            'URL_EMPRESA' => 'https://lfresolve.com.br/',
            'META_DESCRIPTION' => 'Descubra como recuperar sua vida financeira, limpar seu nome e voltar a ter acesso a financiamentos, cartões e empréstimos com a Lopes Ferreira Consultoria Financeira.',
            'META_KEYWORDS' => 'LF Resolve, Lopes Ferreira Consultoria Financeira, Limpa Nome, Serasa, SPC, Rating Comercial, Aumento de Score',
            'TELEFONE' => '(62) 98203-7925',
            'EMAIL' => 'Atendimento via WhatsApp',
            'ENDERECO' => 'Atendimento Nacional 100% Confidencial (LGPD)',
            'WHATSAPP_LINK' => 'https://wa.me/5562982037925',
            'INSTAGRAM_LINK' => 'https://www.instagram.com/lopeseferreiraconsultoria/',
            'PRIMARY_COLOR' => '#0B2A6B',
            'SECONDARY_COLOR' => '#D4AF37',
            'PRIMARY_CONTRAST' => '#FFFFFF',
            'LOGO_URL' => '/images/lf-resolve/logo-lf-resolve.png',
            'HERO_IMAGE' => '/images/lf-resolve/hero-credito.png',
            'ABOUT_IMAGE' => '/images/lf-resolve/logo-lf-resolve.png',
            'SERVICES_IMAGE' => '/images/lf-resolve/logo-serasa.png',
            'GALLERY_IMAGES' => $images,
            'scraped_images' => $images,
            'scraped_colors' => ['#0B2A6B', '#D4AF37', '#060B18'],
            'HERO_TAG' => 'Solicite seu diagnóstico financeiro • Atendimento 100% Confidencial',
            'HERO_TITULO' => 'Seu nome está negativado e você já cansou de ouvir “não” para crédito?',
            'HERO_SUBTITULO' => 'Lopes Ferreira Consultoria Financeira · Regularize seu CPF (Serasa & SPC)',
            'HERO_PARAGRAFO' => 'Descubra como recuperar sua vida financeira, limpar seu nome e voltar a ter acesso a financiamentos, cartões e empréstimos.',
            'HERO_BTN_1' => 'Quero voltar a ter Crédito!',
            'HERO_BTN_2' => 'Conheça nossos serviços',
            'SOBRE_TITULO' => 'Ter o nome negativado muda tudo…',
            'SOBRE_PARAGRAFO' => 'Impede financiamentos, cartões de crédito, empréstimos e diversas oportunidades financeiras. Muitas pessoas convivem diariamente com essa angústia sem saber que existem soluções reais para regularizar sua situação.',
            'SERVICO_CARD_1_TITULO' => 'Limpa Nome (Limpa nome Pro 1)',
            'SERVICO_CARD_1_TEXTO' => 'Blindagem jurídica para exclusão das restrições dos sistemas de consulta e retorno rápido ao mercado de crédito.',
            'SERVICO_CARD_2_TITULO' => 'Score & Rating Bancário',
            'SERVICO_CARD_2_TEXTO' => 'Estratégias para elevar seu Score e sua classificação interna de Rating junto aos bancos.',
            'SERVICO_CARD_3_TITULO' => 'Diagnóstico, MOVE & Veículos Financiados',
            'SERVICO_CARD_3_TEXTO' => 'Consulta de rating/on-line, programa MOVE, redução de juros abusivos e aquisição de veículos com dívidas.',
            'CTA_FINAL_TITULO' => 'Pronto para voltar a ter crédito?',
            'CTA_FINAL_SUBTITULO' => 'Clique no botão abaixo e solicite sua análise gratuita agora mesmo.',
            'CTA_FINAL_BTN' => 'Falar no WhatsApp · (62) 98203-7925',
            'STATIC_EXPORT_URL' => '/geradas/lfresolve.com.br/index.html',
            'SOURCE_SITE' => 'https://lfresolve.com.br/',
        ];
    }

    /**
     * Calcula a cor de texto com contraste WCAG garantido (#FFFFFF ou #0B0F1A) sobre um fundo hexadecimal.
     */
    public static function contrastColor(?string $hex, string $light = '#FFFFFF', string $dark = '#0B0F1A'): string
    {
        $clean = ltrim(trim((string) $hex), '#');
        if (strlen($clean) === 3) {
            $clean = $clean[0].$clean[0].$clean[1].$clean[1].$clean[2].$clean[2];
        }
        if (! preg_match('/^[0-9a-fA-F]{6}$/', $clean)) {
            return $light;
        }
        $r = hexdec(substr($clean, 0, 2));
        $g = hexdec(substr($clean, 2, 2));
        $b = hexdec(substr($clean, 4, 2));
        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

        return $luminance > 0.58 ? $dark : $light;
    }

    /**
     * Garante que uma cor de destaque usada como texto tenha boa legibilidade sobre fundo claro ou escuro.
     */
    public static function readableAccent(?string $hex, bool $darkBg = false): string
    {
        $clean = ltrim(trim((string) $hex), '#');
        if (strlen($clean) === 3) {
            $clean = $clean[0].$clean[0].$clean[1].$clean[1].$clean[2].$clean[2];
        }
        if (! preg_match('/^[0-9a-fA-F]{6}$/', $clean)) {
            return $darkBg ? '#E7C888' : '#0F766E';
        }
        $r = hexdec(substr($clean, 0, 2));
        $g = hexdec(substr($clean, 2, 2));
        $b = hexdec(substr($clean, 4, 2));
        $lum = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

        if ($darkBg && $lum < 0.52) {
            // Clareia a cor para ter ótimo contraste sobre fundo escuro
            $r = (int) round($r + (255 - $r) * 0.55);
            $g = (int) round($g + (255 - $g) * 0.55);
            $b = (int) round($b + (255 - $b) * 0.55);
        } elseif (! $darkBg && $lum > 0.52) {
            // Escurece a cor para ter ótimo contraste sobre fundo claro
            $r = (int) round($r * 0.58);
            $g = (int) round($g * 0.58);
            $b = (int) round($b * 0.58);
        }

        return sprintf('#%02X%02X%02X', max(0, min(255, $r)), max(0, min(255, $g)), max(0, min(255, $b)));
    }
}
