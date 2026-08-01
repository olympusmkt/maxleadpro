<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TemplateGeneratorService
{
    /**
     * Generate the copy data based on the sniffed data.
     */
    public function generateCopyData(Lead $lead, array $scrapedData, string $templateName = 'template-base'): array
    {
        $h1 = $scrapedData['h1'] ?? [];
        $h2 = $scrapedData['h2'] ?? [];
        $p = $scrapedData['paragraphs'] ?? [];

        // Generate default copy based on scraped data
        $copyData = [
            'NOME_EMPRESA' => $scrapedData['title'] ?? $lead->name,
            'NICHO_EMPRESA' => $lead->niche,
            'META_DESCRIPTION' => $scrapedData['meta_description'] ?? 'Especialista em ' . $lead->niche,
            'META_KEYWORDS' => $lead->niche,
            'MENU_1' => 'Serviços',
            'MENU_2' => 'Diferenciais',
            
            // Hero Section - Usando o primeiro H1 encontrado, caso contrário default
            'HERO_TAG' => 'Especialistas em ' . $lead->niche,
            'CARGO_ESPECIALIDADE' => 'Soluções de alta qualidade',
            'HERO_TITULO' => !empty($h1) ? $h1[0] : 'Transformando sua experiência em ' . $lead->niche,
            'HERO_PARAGRAFO' => !empty($p) ? $p[0] : 'Oferecemos os melhores serviços com excelência e qualidade garantida.',
            'HERO_BTN_1' => 'NOSSOS SERVIÇOS',
            'HERO_BTN_2' => 'FALE CONOSCO',
            'HERO_BADGE_TITULO' => 'Qualidade Garantida',
            'HERO_BADGE_SUBTITULO' => 'Resultados reais',
            
            // Marquee
            'MARQUEE_1' => strtoupper($lead->niche),
            'MARQUEE_2' => 'ATENDIMENTO PREMIUM',
            'MARQUEE_3' => 'QUALIDADE',
            'MARQUEE_4' => 'EXCELÊNCIA',
            'MARQUEE_5' => 'RESULTADOS REAIS',
            'MARQUEE_6' => 'COMPROMISSO',
            'MARQUEE_7' => 'INOVAÇÃO',
            
            // Sobre Nós - Tentando usar H2 e parágrafos extras
            'SOBRE_TAG' => 'Sobre Nós',
            'SOBRE_TITULO' => count($h2) > 0 ? $h2[0] : 'Conheça a nossa empresa',
            'SOBRE_PARAGRAFO' => count($p) > 1 ? $p[1] : 'Somos especialistas no que fazemos. Nossa missão é entregar sempre o melhor resultado.',
            'REGISTRO_PROFISSIONAL' => 'Profissionais Qualificados',
            
            // Serviços
            'SERVICOS_TITULO' => 'Nossos <span>Serviços</span>',
            'SERVICOS_SUBTITULO' => count($h2) > 1 ? $h2[1] : 'Confira o que podemos fazer por você:',
            'BENEFICIO_1' => 'Atendimento personalizado',
            'BENEFICIO_2' => 'Alta performance',
            'BENEFICIO_3' => 'Execução no prazo',
            'BENEFICIO_4' => 'Garantia de qualidade',
            'BENEFICIO_5' => 'Profissionais experientes',
            
            // Serviços Cards
            'SERVICO_CARD_1_TITULO' => count($h2) > 2 ? $h2[2] : 'Consultoria',
            'SERVICO_CARD_1_TEXTO' => count($p) > 2 ? substr($p[2], 0, 100).'...' : 'Avaliamos sua necessidade e propomos a melhor solução.',
            'SERVICO_CARD_2_TITULO' => count($h2) > 3 ? $h2[3] : 'Planejamento',
            'SERVICO_CARD_2_TEXTO' => count($p) > 3 ? substr($p[3], 0, 100).'...' : 'Desenvolvemos um projeto exclusivo para você.',
            'SERVICO_CARD_3_TITULO' => count($h2) > 4 ? $h2[4] : 'Execução',
            'SERVICO_CARD_3_TEXTO' => count($p) > 4 ? substr($p[4], 0, 100).'...' : 'Realizamos o serviço com perfeição e qualidade.',
            'SERVICO_CARD_3_TEXTO_RESTO' => '',
            
            'CTA_INTERMEDIARIA_TEXTO' => 'Qualidade e compromisso em equilíbrio.',
            
            // Premium/Atendimento
            'PREMIUM_TAG' => 'Nosso Atendimento',
            'PREMIUM_TITULO' => count($h1) > 1 ? $h1[1] : 'Vivencie uma experiência de alta performance',
            'PREMIUM_PARAGRAFO_1' => count($p) > 5 ? $p[5] : 'Oferecemos um espaço acolhedor e seguro, projetado para o seu conforto.',
            'PREMIUM_PARAGRAFO_2' => count($p) > 6 ? $p[6] : 'Agende sua consulta e venha conhecer nossa estrutura.',
            'PREMIUM_BTN_TEXTO' => 'CONVERSAR COM O ESPECIALISTA',
            
            // Depoimentos
            'DEPOIMENTOS_TAG' => 'Relatos',
            'DEPOIMENTOS_TITULO' => 'O que dizem nossos clientes',
            'DEPOIMENTO_1_TEXTO' => '"Excelente profissional! O resultado superou as expectativas."',
            'DEPOIMENTO_1_NOME' => 'A. S.',
            'DEPOIMENTO_1_TIPO' => 'Cliente',
            'DEPOIMENTO_1_TEXTO_1' => '"Ótimo atendimento!"',
            
            // FAQ
            'FAQ_TITULO' => 'Dúvidas Frequentes',
            'FAQ_SUBTITULO' => 'Listamos as perguntas mais comuns para que você venha com 100% de confiança.',
            'FAQ_1_PERGUNTA' => 'Qual o prazo de entrega?',
            'FAQ_1_RESPOSTA' => 'Depende do escopo do projeto, mas sempre cumprimos os acordos.',
            
            // CTA Final
            'CTA_FINAL_TITULO' => 'Seu projeto merece uma atenção qualificada',
            'CTA_FINAL_SUBTITULO' => 'Agende sua avaliação para darmos o primeiro passo.',
            'CTA_FINAL_BTN' => 'AGENDAR AGORA',
            
            // Footer & Extras faltantes
            'FOOTER_SOBRE' => count($p) > 0 ? substr($p[0], 0, 120).'...' : 'Especialistas focados em resultados reais e satisfação contínua.',
            'BENEFICIO_EXTRA' => 'Potencializamos o resultado respeitando a sua necessidade.',
            'BENTO_TEXT_2_2' => 'Seguro e eficaz para todos os projetos.',
            'DIFERENCIAL_WIFI_TEXTO' => 'Conexão rápida e estável.',
            'SERVICO_CARD_4_TITULO' => count($h2) > 5 ? $h2[5] : 'Tratamento Especializado',
            'SERVICO_CARD_5_TITULO' => count($h2) > 6 ? $h2[6] : 'Atendimento Premium',
            'SERVICO_CARD_5_TEXTO' => count($p) > 5 ? substr($p[5], 0, 100).'...' : 'Um atendimento totalmente diferenciado.',
            'DEPOIMENTO_2_TEXTO_1' => 'Ótimo resultado na',
            'DEPOIMENTO_4_TEXTO_1' => 'cuidadoso e notei minhas',
            'WHATSAPP_LINK' => $lead->phone ? 'https://wa.me/55' . preg_replace('/\D/', '', $lead->phone) : '#'
        ];

        return $copyData;
    }

    /**
     * Adapt the template-base.html with the sniffed data.
     */
    public function generate(Lead $lead, array $scrapedData): string
    {
        // 1. Get the base template
        $templatePath = resource_path('views/gerador-template/template-base.blade.php');
        if (!File::exists($templatePath)) {
            throw new \Exception("O arquivo template-base.blade.php não foi encontrado.");
        }

        // Handle copy.json
        $folderName = Str::slug($lead->name) . '-' . $lead->id;
        $publicPath = public_path("geradas/{$folderName}");

        if (!File::isDirectory($publicPath)) {
            File::makeDirectory($publicPath, 0755, true);
        }

        $copyJsonPath = $publicPath . '/copy.json';
        if (File::exists($copyJsonPath)) {
            $copyData = json_decode(File::get($copyJsonPath), true) ?? [];
        } else {
            $copyData = $this->generateCopyData($lead, $scrapedData);
            File::put($copyJsonPath, json_encode($copyData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        // Render HTML using Blade
        $html = view('gerador-template.template-base', ['copyData' => $copyData, 'lead' => $lead, 'scrapedData' => $scrapedData])->render();

        // Replace Phone/WhatsApp links (heuristic: replace generic links)
        $cleanPhone = preg_replace('/\D/', '', $lead->phone);
        if ($cleanPhone) {
            $html = preg_replace('/https:\/\/api\.whatsapp\.com\/send\?phone=[0-9]+/i', "https://api.whatsapp.com/send?phone=55{$cleanPhone}", $html);
        }



        // Copy base CSS
        File::copy(resource_path('views/gerador-template/template-base.css'), $publicPath . '/template-base.css');

        // Create fotos directory
        $fotosPath = $publicPath . '/fotos';
        if (!File::isDirectory($fotosPath)) {
            File::makeDirectory($fotosPath, 0755, true);
        }

        // Download scraped images to fotos/
        $downloadedImages = [];
        foreach ($scrapedData['images'] ?? [] as $index => $imgUrl) {
            try {
                $imageContents = \Illuminate\Support\Facades\Http::withoutVerifying()->timeout(10)->get($imgUrl)->body();
                $ext = pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                if (!$ext || !in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp', 'svg'])) {
                    $ext = 'jpg';
                }
                $imgName = "cliente-img-{$index}.{$ext}";
                File::put($fotosPath . '/' . $imgName, $imageContents);
                $downloadedImages[] = "fotos/{$imgName}";
            } catch (\Exception $e) {
                // Ignore download errors
            }
        }

        // Replace template images with downloaded images
        if (count($downloadedImages) > 0) {
            $imgIndex = 0;
            $html = preg_replace_callback('/src="fotos\/[^"]+"/', function($matches) use ($downloadedImages, &$imgIndex) {
                $replacement = 'src="' . $downloadedImages[$imgIndex % count($downloadedImages)] . '"';
                $imgIndex++;
                return $replacement;
            }, $html);
        } else {
            // Use Placehold.co placeholders if no images were scraped
            $html = preg_replace_callback('/src="fotos\/[^"]+"/', function($matches) {
                return 'src="https://placehold.co/600x600/f3f4f6/6b7280?text=Sua+Imagem"';
            }, $html);
        }

        // Dynamic CSS Block
        if (!empty($scrapedData['colors']) && count($scrapedData['colors']) > 0) {
            $primary = $scrapedData['colors'][0];
            $secondary = $scrapedData['colors'][1] ?? $primary;
            $dynamicCss = "<style>
        :root {
            --premium-primary: {$primary} !important;
            --premium-accent: {$secondary} !important;
            --premium-gold-mid: {$secondary} !important;
        }
    </style>";
            $html = str_replace('</head>', $dynamicCss . "\n</head>", $html);
        }

        $indexPath = $publicPath . '/index.html';
        File::put($indexPath, $html);

        return "geradas/{$folderName}/index.html";
    }
}
