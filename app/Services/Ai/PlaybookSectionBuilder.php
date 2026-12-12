<?php

namespace App\Services\Ai;

use App\Models\Lead;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Traduz o playbook estruturado por setor (lp-por-setor/references/estrutura-por-setor.json)
 * em blocos tipados e ordenados para renderização real nos templates Blade.
 */
class PlaybookSectionBuilder
{
    public const JSON_PATH = 'resources/skills/cinematograficas/lp-por-setor/references/estrutura-por-setor.json';

    private static ?array $cache = null;

    /**
     * Carrega todo o JSON de setores (com cache em memória por processo).
     *
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $path = base_path(self::JSON_PATH);
        if (! File::isFile($path)) {
            return self::$cache = [];
        }

        $decoded = json_decode((string) File::get($path), true);

        return self::$cache = is_array($decoded) ? $decoded : [];
    }

    /**
     * Lista resumida dos 14 setores para seletores de UI (comparador, biblioteca, estúdio).
     *
     * @return array<int, array<string, mixed>>
     */
    public function sectors(): array
    {
        $list = [];

        foreach ($this->all() as $slug => $data) {
            $hex = is_array($data['paleta_hex'] ?? null) ? array_values($data['paleta_hex']) : ['#1E3A5F'];
            $sections = is_array($data['secoes_detalhadas'] ?? null) ? $data['secoes_detalhadas'] : [];

            $list[] = [
                'slug' => $slug,
                'label' => (string) ($data['label'] ?? Str::title($slug)),
                'tipografia' => (string) ($data['tipografia'] ?? 'sans'),
                'accent' => $hex[0] ?? '#1E3A5F',
                'paleta_hex' => $hex,
                'cta_principal' => (string) ($data['cta_principal'] ?? 'Falar no WhatsApp'),
                'compliance' => (string) ($data['compliance'] ?? ''),
                'cuidados' => (string) ($data['cuidados'] ?? ''),
                'council' => $this->councilMeta($slug)['sigla'] ?? '',
                'allow_testimonials' => ! in_array($slug, ['psicologia'], true),
                'sections_count' => count($sections),
                'section_titles' => array_values(array_filter(array_map(
                    fn ($s) => is_array($s) ? (string) ($s['titulo'] ?? '') : '',
                    $sections
                ))),
            ];
        }

        return $list;
    }

    /**
     * Resolve o slug do setor a partir de um setor forçado, copyData ou nicho do lead.
     */
    public function resolveSectorSlug(array $copyData = [], ?string $forcedSector = null): string
    {
        $all = $this->all();
        if (empty($all)) {
            return 'advocacia';
        }

        if ($forcedSector) {
            $candidate = Str::slug(trim($forcedSector), '_');
            if (isset($all[$candidate])) {
                return $candidate;
            }
            $dash = Str::slug(trim($forcedSector));
            if (isset($all[$dash])) {
                return $dash;
            }
        }

        $fromCopy = Str::slug((string) ($copyData['SECTOR_PLAYBOOK_SLUG'] ?? ($copyData['SECTOR_SLUG'] ?? '')));
        if ($fromCopy !== '' && isset($all[$fromCopy])) {
            return $fromCopy;
        }

        $nicheText = Str::lower(Str::ascii(trim((string) ($copyData['NICHO_EMPRESA'] ?? ''))));
        $haystack = Str::lower(Str::ascii(trim(implode(' ', array_filter([
            (string) ($copyData['NICHO_EMPRESA'] ?? ''),
            (string) ($copyData['NOME_EMPRESA'] ?? ''),
            (string) ($copyData['HERO_TITULO'] ?? ''),
            (string) ($copyData['WEBSITE'] ?? ($copyData['SITE_EMPRESA'] ?? '')),
        ])))));

        if ($haystack !== '') {
            $exclusions = [
                'estetica' => ['automotiv', 'carro', 'veicul', 'funilaria', 'martelinho'],
                'imoveis' => ['carnes', 'acougue', 'veicul', 'carro', 'automov', 'fantasia', 'festa'],
                'saude' => ['financeir', 'animal', 'pet', 'veterinar', 'agencia', 'marketing', 'software', 'vendas'],
                'psicologia' => ['fisioterap', 'capilar', 'pilates', 'massoterap', 'ozonioterap'],
            ];

            $bestSlug = null;
            $bestScore = 0;

            foreach ($all as $slug => $guide) {
                $excluded = false;
                foreach ($exclusions[$slug] ?? [] as $blocked) {
                    if (str_contains($haystack, $blocked)) {
                        $excluded = true;
                        break;
                    }
                }
                if ($excluded) {
                    continue;
                }

                $aliases = array_merge([$slug, (string) ($guide['label'] ?? '')], (array) ($guide['aliases'] ?? []));
                foreach ($aliases as $alias) {
                    $needle = Str::lower(Str::ascii(trim((string) $alias)));
                    if ($needle === '') {
                        continue;
                    }

                    // Fronteira de palavra obrigatória para todos os aliases (elimina falsos positivos).
                    $pattern = '/(?<![a-z0-9])'.preg_quote($needle, '/').'(?![a-z0-9])/u';
                    if (preg_match($pattern, $haystack) !== 1) {
                        continue;
                    }

                    $score = mb_strlen($needle) * 2;
                    if ($nicheText !== '' && preg_match($pattern, $nicheText) === 1) {
                        $score += 20;
                    }
                    if ($slug === 'arquitetura' && in_array($needle, ['obra', 'obras', 'reforma', 'reformas'], true) && ! str_contains($haystack, 'arquitet') && ! str_contains($haystack, 'interiores')) {
                        $score = max(1, (int) floor($score / 3));
                    }

                    if ($score > $bestScore) {
                        $bestScore = $score;
                        $bestSlug = $slug;
                    }
                }
            }

            if ($bestSlug !== null) {
                return $bestSlug;
            }
        }

        return array_key_exists('advocacia', $all) ? 'advocacia' : (string) array_key_first($all);
    }

    /**
     * Verifica se o setor advocacia foi realmente solicitado/detectado ou se veio apenas como fallback genérico
     * para um lead real de outro segmento (ex: finanças, tecnologia, tráfego pago, e-commerce).
     */
    protected function isNeutralSectorFallback(string $slug, array $copyData, ?string $forcedSector): bool
    {
        if ($slug !== 'advocacia' || ! empty($forcedSector)) {
            return false;
        }
        $fromCopy = Str::slug((string) ($copyData['SECTOR_PLAYBOOK_SLUG'] ?? ($copyData['SECTOR_SLUG'] ?? '')));
        if ($fromCopy === 'advocacia') {
            return false;
        }

        $niche = trim((string) ($copyData['NICHO_EMPRESA'] ?? ''));
        $brand = trim((string) ($copyData['NOME_EMPRESA'] ?? ''));
        if ($niche === '' && $brand === '') {
            return false;
        }

        $haystack = Str::lower(Str::ascii($niche.' '.$brand.' '.(string) ($copyData['HERO_TITULO'] ?? '')));
        foreach (['advocacia', 'advogado', 'advogada', 'juridic', 'direito', 'escritorio de advocacia', 'oab', 'previdenciario', 'trabalhista', 'tributario'] as $kw) {
            $matched = mb_strlen($kw) <= 4
                ? (bool) preg_match('/(?<![a-z0-9])'.preg_quote($kw, '/').'(?![a-z0-9])/u', $haystack)
                : str_contains($haystack, $kw);
            if ($matched) {
                return false;
            }
        }

        return true;
    }

    /**
     * Constrói o plano completo de direção visual + seções ordenadas para renderização Blade.
     *
     * @return array<string, mixed>
     */
    public function build(array $copyData, ?string $forcedSector = null): array
    {
        $all = $this->all();
        $slug = $this->resolveSectorSlug($copyData, $forcedSector);
        $guide = $all[$slug] ?? [];
        $isNeutralFallback = $this->isNeutralSectorFallback($slug, $copyData, $forcedSector);
        if ($isNeutralFallback) {
            $realNiche = trim((string) ($copyData['NICHO_EMPRESA'] ?? ''));
            $guide['label'] = $realNiche !== '' ? $realNiche : 'Serviços Especializados';
            $guide['menus'] = ['Soluções', 'Como Funciona', 'Sobre', 'Dúvidas'];
            $guide['compliance'] = '';
            $guide['cta_principal'] = 'Falar com Especialista';
            $guide['cta_secundario'] = 'Conhecer Soluções';
            $guide['processo'] = [
                ['titulo' => 'Diagnóstico inicial', 'texto' => 'Entendemos seu cenário, prioridades e metas para desenhar um plano objetivo desde o primeiro contato.'],
                ['titulo' => 'Estratégia sob medida', 'texto' => 'Estruturamos a solução ideal com clareza de escopo, prazos e entregas antes de qualquer avanço.'],
                ['titulo' => 'Execução e acompanhamento', 'texto' => 'Implementação dedicada com comunicação transparente e acompanhamento contínuo de resultados.'],
            ];
        }

        $palette = is_array($guide['paleta_hex'] ?? null) && ! empty($guide['paleta_hex'])
            ? array_values($guide['paleta_hex'])
            : ['#1E3A5F', '#374151', '#C8A46A'];

        $accent = $palette[0] ?? '#1E3A5F';
        $secondary = $palette[1] ?? '#1E293B';
        $highlight = $palette[2] ?? $accent;

        // Prioriza a cor real do lead/Sniffer (PRIMARY_COLOR) em cascata com chaves legadas antes do fallback do setor.
        $clientPrimary = trim((string) ($copyData['PRIMARY_COLOR'] ?? ''));
        $legacyPalettePrimary = trim((string) ($copyData['SECTOR_PALETTE_HEX'][0] ?? ''));
        $primaryColor = ! empty($forcedSector)
            ? $accent
            : ($clientPrimary !== '' ? $clientPrimary : ($legacyPalettePrimary !== '' ? $legacyPalettePrimary : $accent));

        $tipografia = (string) ($guide['tipografia'] ?? 'sans');
        $rotulos = is_array($guide['rotulos'] ?? null) ? $guide['rotulos'] : [];
        $menus = is_array($guide['menus'] ?? null) && ! empty($guide['menus'])
            ? array_values($guide['menus'])
            : ['Serviços', 'Como Funciona', 'Sobre', 'Dúvidas'];

        $council = $isNeutralFallback
            ? ['sigla' => 'EXPERT', 'label' => 'Atendimento Especializado']
            : $this->councilMeta($slug);
        $allowTestimonials = ! in_array($slug, ['psicologia'], true);

        $rawSections = is_array($guide['secoes_detalhadas'] ?? null) ? $guide['secoes_detalhadas'] : [];
        $builtSections = [];
        $sectionsByEtapa = [];
        $order = 0;

        foreach ($rawSections as $raw) {
            if (! is_array($raw)) {
                continue;
            }
            $title = trim((string) ($raw['titulo'] ?? ''));
            $title = trim((string) preg_replace('/^(Solu[cç][aã]o|CTA\s+Final)\s*[·•:\-]\s*/iu', '', $title));
            if ($isNeutralFallback && Str::lower(Str::ascii($title)) === 'areas de atuacao') {
                $title = 'Soluções Principais';
            }
            $text = trim((string) ($raw['texto'] ?? ''));
            if (preg_match('/\b(sniffer|playbook)\b/i', $text)) {
                $text = 'Soluções estruturadas sob medida, com clareza em cada etapa do atendimento.';
            }
            $media = $raw['midia'] ?? null;
            $etapa = trim((string) ($raw['etapa'] ?? ''));

            $type = $this->classifySectionType($title, $text, $slug, $etapa);
            if ($type === 'navbar' || $type === 'footer_only') {
                continue;
            }

            $order++;
            $anchor = $this->sectionAnchor($type, $title, $order);

            $sectionData = [
                'order' => $order,
                'id' => $anchor,
                'etapa' => $etapa ?: $type,
                'type' => $type,
                'title' => $title,
                'description' => $text,
                'has_media' => is_string($media) && trim($media) !== '',
                'media_hint' => is_string($media) ? trim($media) : null,
                'items' => $this->buildSectionItems($type, $slug, $guide, $copyData),
                'extra' => $this->buildSectionExtra($type, $slug, $guide, $copyData),
            ];

            $builtSections[] = $sectionData;
            $sectionsByEtapa[$sectionData['etapa']] = $sectionData;
        }

        // Garante que existe CTA final mesmo quando o último item do JSON é "Footer"
        $hasFinalCta = collect($builtSections)->contains(fn ($s) => in_array($s['type'], ['final_cta', 'briefing_form', 'map_location'], true));
        $customCtaTitle = trim((string) ($copyData['CTA_FINAL_TITULO'] ?? ''));
        $customCtaSub = trim((string) ($copyData['CTA_FINAL_SUBTITULO'] ?? ''));
        if ($hasFinalCta && ($customCtaTitle !== '' || $customCtaSub !== '')) {
            foreach ($builtSections as &$secRef) {
                if ($secRef['type'] === 'final_cta') {
                    if ($customCtaTitle !== '') {
                        $secRef['title'] = $customCtaTitle;
                    }
                    if ($customCtaSub !== '') {
                        $secRef['description'] = $customCtaSub;
                    }
                }
            }
            unset($secRef);
        }
        if (! $hasFinalCta) {
            $order++;
            $ctaFallback = [
                'order' => $order,
                'id' => 'contato',
                'etapa' => 'cta',
                'type' => 'final_cta',
                'title' => $customCtaTitle !== '' ? $customCtaTitle : (string) ($guide['cta_final'] ?? 'Fale com nossa equipe'),
                'description' => $customCtaSub !== '' ? $customCtaSub : (string) ($guide['objetivo_conversao'] ?? ''),
                'has_media' => false,
                'media_hint' => null,
                'items' => [],
                'extra' => [],
            ];
            $builtSections[] = $ctaFallback;
            $sectionsByEtapa['cta'] = $ctaFallback;
        }

        $navLinks = [];
        foreach ($menus as $idx => $menuLabel) {
            $targetAnchor = $this->matchMenuAnchor($menuLabel, $builtSections);
            $navLinks[] = [
                'label' => $menuLabel,
                'href' => '#'.$targetAnchor,
            ];
        }

        $context = $this->buildRenderContext($slug, $guide, $copyData, $council, $allowTestimonials);

        return [
            'sector' => [
                'slug' => $slug,
                'label' => (string) ($guide['label'] ?? Str::title($slug)),
                'objetivo' => (string) ($guide['objetivo'] ?? ''),
                'objetivo_conversao' => (string) ($guide['objetivo_conversao'] ?? ''),
                'compliance' => (string) ($guide['compliance'] ?? ''),
                'cuidados' => (string) ($guide['cuidados'] ?? ''),
                'tipografia' => $tipografia,
                'fonte_titulo' => (string) ($guide['fonte_titulo'] ?? ($tipografia === 'serif' ? 'Playfair Display' : 'Plus Jakarta Sans')),
                'fonte_corpo' => (string) ($guide['fonte_corpo'] ?? 'Inter'),
                'paleta_hex' => $palette,
                'accent' => $primaryColor,
                'secondary' => $secondary,
                'highlight' => $highlight,
                'cta_principal' => trim((string) ($copyData['HERO_BTN_1'] ?? '')) ?: (string) ($guide['cta_principal'] ?? 'Falar no WhatsApp'),
                'cta_secundario' => trim((string) ($copyData['HERO_BTN_2'] ?? '')) ?: (string) ($guide['cta_secundario'] ?? 'Ver Serviços'),
                'cta_final' => trim((string) ($copyData['CTA_FINAL_BTN'] ?? '')) ?: (string) ($guide['cta_final'] ?? 'Solicitar Atendimento'),
                'rotulos' => $rotulos,
                'council' => $council,
                'allow_testimonials' => $allowTestimonials,
                'hero_variant' => $this->heroVariantFor($slug),
            ],
            'context' => $context,
            'nav_links' => $navLinks,
            'sections' => $builtSections,
            'sections_by_etapa' => $sectionsByEtapa,
        ];
    }

    /**
     * Gera Lead + scraped realista específico para cada um dos 14 setores (para mockups e comparador).
     *
     * @return array{lead: Lead, scraped: array<string, mixed>, sector: string}
     */
    public function mockupScenario(string $sectorSlug): array
    {
        $slug = $this->resolveSectorSlug([], $sectorSlug);
        $guide = $this->all()[$slug] ?? [];
        $presets = $this->sectorMockupPresets();
        $preset = $presets[$slug] ?? $presets['advocacia'];
        $hex = is_array($guide['paleta_hex'] ?? null) ? array_values($guide['paleta_hex']) : ['#1E3A5F', '#374151'];

        $lead = new Lead([
            'name' => $preset['name'],
            'niche' => $preset['niche'],
            'phone' => $preset['phone'],
            'email' => $preset['email'],
            'address' => $preset['address'],
            'website' => $preset['website'],
            'rating' => $preset['rating'],
            'reviews_count' => $preset['reviews_count'],
        ]);

        $scraped = [
            'url' => $preset['website'],
            'title' => $preset['name'],
            'brand_name' => $preset['name'],
            'meta_description' => $preset['subheadline'],
            'h1' => [$preset['headline']],
            'h2' => array_merge([$preset['about_title']], $preset['services']),
            'paragraphs' => [
                $preset['subheadline'],
                $preset['about_text'],
                $preset['extra_text'],
            ],
            'colors' => [$hex[0] ?? '#1E3A5F', $hex[1] ?? '#1E293B'],
            'sector_override' => $slug,
            'council_number' => $preset['council_number'] ?? null,
        ];

        return [
            'lead' => $lead,
            'scraped' => $scraped,
            'sector' => $slug,
            'preset' => $preset,
        ];
    }

    protected function classifySectionType(string $title, string $text, string $sectorSlug, string $etapa = ''): string
    {
        if ($etapa !== '') {
            return match ($etapa) {
                'puv_hero' => 'hero',
                'dor' => 'dor',
                'influenciar_dor' => 'influenciar_dor',
                'solucao' => 'services_grid',
                'autoridade' => 'about_credentials',
                'prova_social' => $sectorSlug === 'psicologia' ? 'ethics_trust' : 'testimonials',
                'faq' => 'faq_accordion',
                'cta' => match ($sectorSlug) {
                    'arquitetura' => 'briefing_form',
                    'odontologia', 'saude' => 'map_location',
                    default => 'final_cta',
                },
                'footer' => 'footer_only',
                'setor_extra' => match ($sectorSlug) {
                    'imoveis' => 'property_showcase',
                    'saude' => 'insurances_convenios',
                    default => 'portfolio_gallery',
                },
                default => 'services_grid',
            };
        }

        $hay = Str::lower(Str::ascii($title.' '.$text));

        if (str_contains($hay, 'navbar')) {
            return 'navbar';
        }
        if (str_contains($hay, 'hero')) {
            return 'hero';
        }
        if (str_contains($hay, 'quando buscar')) {
            return 'when_to_seek';
        }
        if (str_contains($hay, 'vitrine de imoveis')) {
            return 'property_showcase';
        }
        if (str_contains($hay, 'captacao')) {
            return 'owner_capture';
        }
        if (str_contains($hay, 'portfolio') || str_contains($hay, 'vitrine de trabalhos') || str_contains($hay, 'obras realizadas') || str_contains($hay, 'galeria de ambiente')) {
            return 'portfolio_gallery';
        }
        if (str_contains($hay, 'convenios')) {
            return 'insurances_convenios';
        }
        if (str_contains($hay, 'conteudo educativo')) {
            return 'educational_articles';
        }
        if (str_contains($hay, 'faq') || str_contains($hay, 'duvidas')) {
            return 'faq_accordion';
        }
        if (str_contains($hay, 'formulario de briefing')) {
            return 'briefing_form';
        }
        if (str_contains($hay, 'mapa') || str_contains($hay, 'localizacao')) {
            return 'map_location';
        }
        if (str_contains($hay, 'cta final') || str_contains($hay, 'rodape completo') || trim(Str::lower(Str::ascii($title))) === 'footer') {
            return 'final_cta';
        }
        if (str_contains($hay, 'prova social') || str_contains($hay, 'avaliacoes') || str_contains($hay, 'depoimentos')) {
            return 'testimonials';
        }
        if (str_contains($hay, 'como funciona') || str_contains($hay, 'metodologia') || str_contains($hay, 'etapas') || str_contains($hay, 'processo') || str_contains($hay, 'jornada')) {
            return 'process_steps';
        }
        if (str_contains($hay, 'diferenciais') || str_contains($hay, 'infraestrutura') || str_contains($hay, 'experiencia no espaco')) {
            return 'differentials';
        }
        if (str_contains($hay, 'sobre') || str_contains($hay, 'corpo clinico') || str_contains($hay, 'especialista') || str_contains($hay, 'o escritorio')) {
            return 'about_credentials';
        }
        if (str_contains($hay, 'areas de atuacao') || str_contains($hay, 'tratamentos') || str_contains($hay, 'protocolos') || str_contains($hay, 'menu de servicos') || str_contains($hay, 'tipos de projeto') || str_contains($hay, 'focos de atendimento') || str_contains($hay, 'servicos') || str_contains($hay, 'solucoes') || str_contains($hay, 'escopo') || str_contains($hay, 'cursos')) {
            return 'services_grid';
        }

        return 'services_grid';
    }

    protected function sectionAnchor(string $type, string $title, int $order): string
    {
        return match ($type) {
            'hero' => 'inicio',
            'dor' => 'dor',
            'influenciar_dor' => 'custo-inacao',
            'services_grid', 'when_to_seek' => 'servicos',
            'portfolio_gallery', 'property_showcase' => 'portfolio',
            'owner_capture' => 'captacao',
            'process_steps' => 'processo',
            'differentials', 'insurances_convenios' => 'diferenciais',
            'educational_articles' => 'conteudo',
            'about_credentials' => 'sobre',
            'testimonials', 'ethics_trust' => 'avaliacoes',
            'faq_accordion' => 'faq',
            'briefing_form', 'map_location', 'final_cta' => 'contato',
            default => Str::slug($title) ?: 'secao-'.$order,
        };
    }

    protected function matchMenuAnchor(string $menuLabel, array $sections): string
    {
        $m = Str::lower(Str::ascii($menuLabel));

        foreach ($sections as $sec) {
            $t = Str::lower(Str::ascii((string) ($sec['title'] ?? '')));
            if ($m !== '' && str_contains($t, $m)) {
                return (string) $sec['id'];
            }
        }

        if (str_contains($m, 'area') || str_contains($m, 'tratamento') || str_contains($m, 'protocolo') || str_contains($m, 'servico') || str_contains($m, 'soluc') || str_contains($m, 'curso') || str_contains($m, 'especialidade') || str_contains($m, 'foco')) {
            return 'servicos';
        }
        if (str_contains($m, 'portfolio') || str_contains($m, 'imoveis') || str_contains($m, 'obra') || str_contains($m, 'galeria') || str_contains($m, 'vitrine') || str_contains($m, 'projeto')) {
            return 'portfolio';
        }
        if (str_contains($m, 'processo') || str_contains($m, 'metodologia') || str_contains($m, 'como funciona') || str_contains($m, 'jornada') || str_contains($m, 'migracao')) {
            return 'processo';
        }
        if (str_contains($m, 'sobre') || str_contains($m, 'escritorio') || str_contains($m, 'clinica') || str_contains($m, 'corpo') || str_contains($m, 'equipe') || str_contains($m, 'espaco')) {
            return 'sobre';
        }
        if (str_contains($m, 'duvida') || str_contains($m, 'faq')) {
            return 'faq';
        }
        if (str_contains($m, 'local') || str_contains($m, 'contato') || str_contains($m, 'anunc') || str_contains($m, 'briefing')) {
            return 'contato';
        }

        return 'servicos';
    }

    protected function buildSectionItems(string $type, string $slug, array $guide, array $copyData): array
    {
        $preset = $this->sectorMockupPresets()[$slug] ?? [];

        return match ($type) {
            'dor' => is_array($guide['dores'] ?? null) ? $guide['dores'] : [],
            'influenciar_dor' => is_array($guide['influenciar_dor'] ?? null) ? $guide['influenciar_dor'] : [],
            'services_grid' => $this->extractServices($copyData, $preset),
            'ethics_trust' => [
                ['title' => 'Sigilo Profissional Absoluto', 'text' => 'Todo relato e histórico clínico protegido pelo Código de Ética Profissional do Psicólogo (CFP).'],
                ['title' => 'Escuta Ética sem Julgamentos', 'text' => 'Espaço acolhedor para elaborar emoções, limites e decisões no seu ritmo.'],
                ['title' => 'Presencial ou Online', 'text' => 'Sessões individuais de 50 minutos com a mesma privacidade e rigor técnico.'],
            ],
            'when_to_seek' => [
                ['title' => 'Ansiedade e sobrecarga constante', 'text' => 'Quando o cansaço emocional, preocupações excessivas ou insônia passam a afetar sua rotina.'],
                ['title' => 'Transições de vida e carreira', 'text' => 'Espaço seguro para organizar decisões, lutos, mudanças ou novos ciclos com clareza.'],
                ['title' => 'Conflitos nos relacionamentos', 'text' => 'Compreensão de padrões afetivos, comunicação e limites saudáveis no dia a dia.'],
                ['title' => 'Autoconhecimento e equilíbrio', 'text' => 'Acompanhamento contínuo para fortalecer autoestima, escolhas e bem-estar emocional.'],
            ],
            'process_steps' => $this->extractProcessSteps($copyData, $guide),
            'differentials' => ! empty($copyData['SECTOR_DIFFERENTIALS']) && is_array($copyData['SECTOR_DIFFERENTIALS'])
                ? $copyData['SECTOR_DIFFERENTIALS']
                : (! empty($copyData['SECTOR_DIFFERENTIATORS']) && is_array($copyData['SECTOR_DIFFERENTIATORS'])
                    ? $copyData['SECTOR_DIFFERENTIATORS']
                    : (is_array($guide['diferenciais'] ?? null) ? $guide['diferenciais'] : [])),
            'faq_accordion' => $this->extractFaqItems($copyData, $guide),
            'portfolio_gallery' => $this->extractPortfolio($slug, $copyData),
            'property_showcase' => $this->extractPropertyShowcase($slug, $copyData),
            'insurances_convenios' => [
                ['title' => 'Atendimento Particular e Reembolso', 'text' => 'Emissão completa de documentação e nota fiscal para solicitação de reembolso junto ao seu plano.'],
                ['title' => 'Exames Integrados na Consulta', 'text' => 'Agilidade no diagnóstico com estrutura moderna e resultados acompanhados pela mesma equipe.'],
                ['title' => 'Agendamento Rápido e Retorno', 'text' => 'Confirmação direta pelo WhatsApp com lembretes e orientações prévias ao atendimento.'],
            ],
            'educational_articles' => [
                ['title' => 'Quais documentos reunir antes da análise inicial?', 'text' => 'Organizar contratos, notificações e comprovantes acelera a avaliação técnica e evita perda de prazos.'],
                ['title' => 'Atendimento online tem a mesma validade e sigilo?', 'text' => 'Sim. Reuniões por vídeo seguem integralmente o sigilo profissional previsto no Estatuto da Advocacia.'],
                ['title' => 'Como funciona a consultoria preventiva?', 'text' => 'Revisar contratos e riscos antes de um conflito reduz exposição patrimonial e traz previsibilidade.'],
            ],
            'testimonials' => $this->extractTestimonials($slug, $guide, $copyData),
            default => [],
        };
    }

    protected function buildSectionExtra(string $type, string $slug, array $guide, array $copyData): array
    {
        return match ($type) {
            'services_grid' => [
                'processo' => ! empty($copyData['SECTOR_PROCESS']) && is_array($copyData['SECTOR_PROCESS'])
                    ? $copyData['SECTOR_PROCESS']
                    : (is_array($guide['processo'] ?? null) ? $guide['processo'] : []),
            ],
            'about_credentials' => [
                'diferenciais' => ! empty($copyData['SECTOR_DIFFERENTIALS']) && is_array($copyData['SECTOR_DIFFERENTIALS'])
                    ? $copyData['SECTOR_DIFFERENTIALS']
                    : (! empty($copyData['SECTOR_DIFFERENTIATORS']) && is_array($copyData['SECTOR_DIFFERENTIATORS'])
                        ? $copyData['SECTOR_DIFFERENTIATORS']
                        : (is_array($guide['diferenciais'] ?? null) ? $guide['diferenciais'] : [])),
            ],
            'property_showcase' => [
                'owner_capture' => $slug === 'imoveis',
            ],
            default => [],
        };
    }

    protected function extractServices(array $copyData, array $preset): array
    {
        $items = [];
        $seen = [];

        $push = function (string $title, string $desc) use (&$items, &$seen): void {
            $title = trim($title);
            $desc = trim($desc);
            if ($title === '') {
                return;
            }
            $key = Str::lower(Str::ascii($title));
            if (isset($seen[$key])) {
                return;
            }
            $seen[$key] = true;
            $items[] = [
                'title' => $title,
                'text' => $desc !== '' ? $desc : 'Atendimento especializado com método claro, acompanhamento dedicado e foco no seu objetivo.',
            ];
        };

        // 1. Serviços explícitos (mockup ou edição direta)
        for ($i = 1; $i <= 6; $i++) {
            $push(
                (string) ($copyData['SERVICO_'.$i.'_TITULO'] ?? ''),
                (string) ($copyData['SERVICO_'.$i.'_DESC'] ?? '')
            );
        }

        // 2. Serviços reais extraídos pelo Sniffer via TemplateGeneratorService::generateCopyData
        if (count($items) < 4) {
            for ($i = 1; $i <= 6; $i++) {
                if (count($items) >= 4) {
                    break;
                }
                $push(
                    (string) ($copyData['SERVICO_CARD_'.$i.'_TITULO'] ?? ''),
                    (string) ($copyData['SERVICO_CARD_'.$i.'_TEXTO'] ?? '')
                );
            }
        }

        // 3. Fallback rico do setor (0 tokens)
        if (count($items) < 3 && ! empty($preset['services'])) {
            foreach ($preset['services'] as $idx => $sTitle) {
                if (count($items) >= 4) {
                    break;
                }
                $push(
                    (string) $sTitle,
                    (string) ($preset['service_descs'][$idx] ?? '')
                );
            }
        }

        return array_slice($items, 0, 4);
    }

    /**
     * Contexto consolidado (identidade, provas, contato, mídia e compliance) para os 6 Estilos Oficiais.
     *
     * @return array<string, mixed>
     */
    protected function buildRenderContext(
        string $slug,
        array $guide,
        array $copyData,
        array $council,
        bool $allowTestimonials
    ): array {
        $preset = $this->sectorMockupPresets()[$slug] ?? [];

        $brand = trim((string) ($copyData['NOME_EMPRESA'] ?? ($preset['name'] ?? 'Sua Marca')));
        $phone = trim((string) ($copyData['TELEFONE'] ?? ($preset['phone'] ?? '(11) 99999-0000')));
        $email = trim((string) ($copyData['EMAIL'] ?? ($preset['email'] ?? 'contato@empresa.com.br')));
        $address = trim((string) ($copyData['ENDERECO'] ?? ($preset['address'] ?? 'Atendimento presencial e online')));
        $waDigits = preg_replace('/\D+/', '', $phone);
        if (strlen($waDigits) === 10 || strlen($waDigits) === 11) {
            $waDigits = '55'.$waDigits;
        }
        $waLink = trim((string) ($copyData['WHATSAPP_LINK'] ?? ''));
        if ($waLink === '' || $waLink === '#') {
            $waLink = $waDigits !== ''
                ? 'https://wa.me/'.$waDigits.'?text='.urlencode('Olá! Vim pelo site de '.$brand.' e gostaria de solicitar atendimento.')
                : '#contato';
        }

        $isMockup = $this->isMockupCopy($slug, $copyData);

        $regProf = trim((string) ($copyData['REGISTRO_PROFISSIONAL'] ?? ''));
        $regCons = trim((string) ($copyData['REGISTRO_CONSELHO'] ?? ''));
        $councilNumber = $regProf !== ''
            ? $regProf
            : ($regCons !== '' ? $regCons : ($isMockup ? trim((string) ($preset['council_number'] ?? '')) : ''));
        $councilBadge = $councilNumber !== ''
            ? $councilNumber
            : ($council['label'] ?? '');

        $ratingValue = trim((string) ($copyData['HERO_BADGE_TITULO'] ?? ($copyData['METRIC_1_VAL'] ?? '')));
        $reviewsLabel = trim((string) ($copyData['HERO_BADGE_SUBTITULO'] ?? ($copyData['METRIC_1_LBL'] ?? '')));
        if ($isMockup) {
            if ($ratingValue === '' && ! empty($preset['rating'])) {
                $ratingValue = number_format((float) $preset['rating'], 1, ',', '').' ★';
            }
            if ($reviewsLabel === '' && ! empty($preset['reviews_count'])) {
                $reviewsLabel = $preset['reviews_count'].'+ avaliações verificadas';
            }
        }

        $heroImage = $copyData['MEDIA_HERO_IMAGE'] ?? $copyData['HERO_IMAGE'] ?? $copyData['MEDIA_HERO_POSTER'] ?? $copyData['VIDEO_HERO_POSTER'] ?? null;
        $aboutImage = $copyData['MEDIA_ABOUT_IMAGE'] ?? $copyData['ABOUT_IMAGE'] ?? $heroImage;
        $servicesImage = $copyData['MEDIA_SERVICES_IMAGE'] ?? $copyData['SERVICES_IMAGE'] ?? $heroImage;
        $ctaImage = $copyData['MEDIA_CTA_IMAGE'] ?? $copyData['CTA_IMAGE'] ?? $heroImage;
        $rawGallery = $copyData['MEDIA_GALLERY_IMAGES'] ?? $copyData['GALLERY_IMAGES'] ?? null;
        $galleryImages = is_array($rawGallery) && ! empty($rawGallery)
            ? array_values(array_filter($rawGallery))
            : array_values(array_filter([$heroImage, $aboutImage, $servicesImage, $ctaImage]));

        $heroFramesManifest = is_array($copyData['MEDIA_HERO_FRAMES'] ?? null)
            && isset($copyData['MEDIA_HERO_FRAMES']['desktop'], $copyData['MEDIA_HERO_FRAMES']['total'])
            ? $copyData['MEDIA_HERO_FRAMES']
            : null;
        $heroFrames = $this->expandHeroFrames($copyData, $heroFramesManifest);
        $heroPoster = trim((string) (
            $copyData['MEDIA_HERO_POSTER']
            ?? $copyData['VIDEO_HERO_POSTER']
            ?? ($heroFramesManifest['poster'] ?? '')
            ?? $heroImage
        ));
        $heroVideo = trim((string) (
            $copyData['MEDIA_HERO_VIDEO_URL']
            ?? $copyData['VIDEO_HERO_URL']
            ?? $copyData['CINEMATIC_VIDEO_URL']
            ?? $copyData['HERO_VIDEO_URL']
            ?? ''
        ));

        $sobreTitulo = trim((string) ($copyData['SOBRE_TITULO'] ?? ($preset['about_title'] ?? $brand)));
        $sobreTexto = trim((string) ($copyData['SOBRE_TEXTO'] ?? ($copyData['SOBRE_PARAGRAFO'] ?? ($preset['about_text'] ?? ($guide['objetivo'] ?? '')))));
        $sobreTexto2 = trim((string) ($copyData['SOBRE_PARAGRAFO_2'] ?? ($preset['extra_text'] ?? '')));

        $proofHighlights = $allowTestimonials
            ? [
                ['value' => $ratingValue !== '' ? $ratingValue : ($isMockup ? '4,9 ★' : 'Atendimento'), 'label' => $reviewsLabel !== '' ? $reviewsLabel : ($isMockup ? 'Avaliação verificada' : 'Consultivo e dedicado')],
                ['value' => $council['sigla'] ?: 'Registro', 'label' => $councilBadge ?: 'Atuação regularizada'],
                ['value' => '100%', 'label' => 'Atendimento personalizado'],
            ]
            : [
                ['value' => $council['sigla'] ?: 'CRP', 'label' => $councilBadge ?: 'Registro ativo CFP'],
                ['value' => 'Sigilo', 'label' => 'Código de Ética Profissional'],
                ['value' => '50 min', 'label' => 'Presencial ou online'],
            ];

        return [
            'brand' => $brand,
            'niche' => trim((string) ($copyData['NICHO_EMPRESA'] ?? ($guide['label'] ?? Str::title($slug)))),
            'phone' => $phone,
            'email' => $email,
            'address' => $address,
            'whatsapp_link' => $waLink,
            'maps_link' => trim((string) ($copyData['MAPS_LINK'] ?? ('https://www.google.com/maps/search/?api=1&query='.urlencode($address)))),
            'logo_url' => $copyData['LOGO_URL'] ?? null,
            'hero_tag' => trim((string) ($copyData['HERO_TAG'] ?? ($guide['label'] ?? Str::title($slug)))),
            'hero_title' => trim((string) ($copyData['HERO_TITULO'] ?? ($preset['headline'] ?? $brand))),
            'hero_subtitle' => trim((string) ($copyData['HERO_PARAGRAFO'] ?? ($copyData['HERO_SUBTITULO'] ?? ($preset['subheadline'] ?? ($guide['objetivo'] ?? ''))))),
            'hero_image' => $heroImage,
            'about_image' => $aboutImage,
            'services_image' => $servicesImage,
            'cta_image' => $ctaImage,
            'gallery_images' => $galleryImages,
            'hero_frames' => $heroFrames,
            'hero_frames_manifest' => $heroFramesManifest,
            'hero_poster_url' => $heroPoster !== '' ? $heroPoster : ($heroImage ?: null),
            'hero_video_url' => $heroVideo !== '' ? $heroVideo : null,
            'sobre_titulo' => $sobreTitulo,
            'sobre_texto' => $sobreTexto,
            'sobre_texto_2' => $sobreTexto2,
            'council_number' => $councilNumber,
            'council_badge' => $councilBadge,
            'rating_value' => $allowTestimonials ? ($ratingValue !== '' ? $ratingValue : ($isMockup ? '4,9 ★' : '')) : '',
            'reviews_label' => $allowTestimonials ? ($reviewsLabel !== '' ? $reviewsLabel : ($isMockup ? 'Avaliações verificadas' : '')) : '',
            'proof_highlights' => $proofHighlights,
        ];
    }

    /**
     * Expande frames cinematográficos a partir de lista direta (CINEMATIC_FRAMES) ou manifesto
     * do FrameSequenceService (MEDIA_HERO_FRAMES com padrão f_{n}.webp), mantendo limite fluido.
     *
     * @param  array<string, mixed>  $copyData
     * @param  array<string, mixed>|null  $manifest
     * @return array<int, string>
     */
    protected function expandHeroFrames(array $copyData, ?array $manifest = null): array
    {
        if (is_array($copyData['CINEMATIC_FRAMES'] ?? null) && ! empty($copyData['CINEMATIC_FRAMES'])) {
            return array_values(array_filter($copyData['CINEMATIC_FRAMES'], 'is_string'));
        }

        if (is_array($copyData['MEDIA_HERO_FRAMES'] ?? null) && array_is_list($copyData['MEDIA_HERO_FRAMES'])) {
            return array_values(array_filter($copyData['MEDIA_HERO_FRAMES'], 'is_string'));
        }

        if ($manifest && ! empty($manifest['desktop']) && (int) ($manifest['total'] ?? 0) > 0) {
            $total = (int) $manifest['total'];
            $pattern = (string) $manifest['desktop'];
            $maxSamples = 60;
            $step = $total > $maxSamples ? ($total - 1) / ($maxSamples - 1) : 1;
            $count = min($total, $maxSamples);
            $frames = [];

            for ($i = 0; $i < $count; $i++) {
                $frameNum = $total > $maxSamples ? (int) round(1 + ($i * $step)) : ($i + 1);
                $frameNum = max(1, min($total, $frameNum));
                $padded = str_pad((string) $frameNum, 4, '0', STR_PAD_LEFT);
                $frames[] = str_replace('{n}', $padded, $pattern);
            }

            return array_values(array_unique($frames));
        }

        return [];
    }

    protected function isMockupCopy(string $slug, array $copyData): bool
    {
        $preset = $this->sectorMockupPresets()[$slug] ?? [];
        $brand = trim((string) ($copyData['NOME_EMPRESA'] ?? ''));

        return $brand === '' || $brand === trim((string) ($preset['name'] ?? ''));
    }

    protected function extractProcessSteps(array $copyData, array $guide): array
    {
        $custom = [];
        for ($i = 1; $i <= 4; $i++) {
            $t = trim((string) ($copyData["PROCESSO_PASSO_{$i}_TITULO"] ?? ''));
            $d = trim((string) ($copyData["PROCESSO_PASSO_{$i}_TEXTO"] ?? ''));
            if ($t !== '' || $d !== '') {
                $custom[] = ['titulo' => $t ?: "Etapa {$i}", 'texto' => $d];
            }
        }
        if ($custom !== []) {
            return $custom;
        }

        return ! empty($copyData['SECTOR_PROCESS']) && is_array($copyData['SECTOR_PROCESS'])
            ? $copyData['SECTOR_PROCESS']
            : (is_array($guide['processo'] ?? null) ? $guide['processo'] : []);
    }

    protected function extractFaqItems(array $copyData, array $guide): array
    {
        $custom = [];
        for ($i = 1; $i <= 4; $i++) {
            $q = trim((string) ($copyData["FAQ_{$i}_PERGUNTA"] ?? ''));
            $a = trim((string) ($copyData["FAQ_{$i}_RESPOSTA"] ?? ''));
            if ($q !== '' && $a !== '') {
                $custom[] = ['pergunta' => $q, 'resposta' => $a];
            }
        }
        if ($custom !== []) {
            return $custom;
        }

        return ! empty($copyData['SECTOR_FAQ']) && is_array($copyData['SECTOR_FAQ'])
            ? $copyData['SECTOR_FAQ']
            : (is_array($guide['faq'] ?? null) ? $guide['faq'] : []);
    }

    protected function extractTestimonials(string $slug, array $guide, array $copyData): array
    {
        $real = [];
        for ($i = 1; $i <= 3; $i++) {
            $txt = trim((string) ($copyData["DEPOIMENTO_{$i}_TEXTO"] ?? ''));
            if ($txt !== '') {
                $author = trim((string) ($copyData["DEPOIMENTO_{$i}_AUTOR"] ?? '')) ?: 'Cliente atendido';
                $real[] = ['author' => $author, 'text' => $txt];
            }
        }
        if ($real !== []) {
            return $real;
        }

        if ($this->isMockupCopy($slug, $copyData)) {
            return [
                ['author' => 'Avaliação de demonstração · Google', 'text' => 'Atendimento pontual, equipe atenciosa e explicações claras em todas as etapas.'],
                ['author' => 'Avaliação de demonstração · Google', 'text' => 'Estrutura impecável e acompanhamento próximo do início ao fim.'],
                ['author' => 'Avaliação de demonstração · Google', 'text' => 'Profissionalismo e transparência desde o primeiro contato no WhatsApp.'],
            ];
        }

        // Para leads reais sem depoimentos cadastrados: nunca inventar avaliações;
        // apresenta diferenciais reais do atendimento para manter o layout íntegro.
        $diffs = is_array($guide['diferenciais'] ?? null) ? $guide['diferenciais'] : [];
        $fallback = [];
        foreach (array_slice($diffs, 0, 3) as $d) {
            if (is_array($d)) {
                $fallback[] = [
                    'author' => (string) ($d['titulo'] ?? 'Diferencial'),
                    'text' => (string) ($d['texto'] ?? ''),
                ];
            }
        }

        return $fallback !== [] ? $fallback : [
            ['author' => 'Compromisso Técnico', 'text' => 'Atendimento consultivo com transparência de escopo, prazos e orientações em cada etapa.'],
            ['author' => 'Acompanhamento Próximo', 'text' => 'Comunicação direta pelo WhatsApp com equipe dedicada do primeiro contato à entrega.'],
            ['author' => 'Foco em Resultado', 'text' => 'Soluções planejadas sob medida para a realidade e os objetivos de cada cliente.'],
        ];
    }

    protected function extractPropertyShowcase(string $slug, array $copyData): array
    {
        $imgs = array_values(array_filter([
            $copyData['MEDIA_HERO_IMAGE'] ?? $copyData['HERO_IMAGE'] ?? null,
            $copyData['MEDIA_ABOUT_IMAGE'] ?? $copyData['ABOUT_IMAGE'] ?? null,
            $copyData['MEDIA_SERVICES_IMAGE'] ?? $copyData['SERVICES_IMAGE'] ?? null,
        ]));

        if ($this->isMockupCopy($slug, $copyData)) {
            return [
                ['title' => 'Apartamento Garden · 3 Suítes', 'meta' => '142 m² · 2 vagas · Alto Padrão', 'tag' => 'Venda', 'image' => $imgs[0] ?? null],
                ['title' => 'Cobertura Duplex Vista Parque', 'meta' => '210 m² · 3 vagas · Terraço Gourmet', 'tag' => 'Exclusivo', 'image' => $imgs[1] ?? ($imgs[0] ?? null)],
                ['title' => 'Casa em Condomínio Fechado', 'meta' => '280 m² · 4 suítes · Área de Lazer', 'tag' => 'Pronto', 'image' => $imgs[2] ?? ($imgs[0] ?? null)],
            ];
        }

        $items = [];
        for ($i = 1; $i <= 3; $i++) {
            $t = trim((string) ($copyData["SERVICO_CARD_{$i}_TITULO"] ?? ''));
            $d = trim((string) ($copyData["SERVICO_CARD_{$i}_TEXTO"] ?? ''));
            if ($t !== '') {
                $items[] = [
                    'title' => $t,
                    'meta' => $d ?: 'Consulte disponibilidade e condições',
                    'tag' => 'Consultoria',
                    'image' => $imgs[($i - 1) % max(count($imgs), 1)] ?? null,
                ];
            }
        }

        return $items !== [] ? $items : [
            ['title' => 'Compra e Venda Assistida', 'meta' => 'Curadoria de imóveis selecionados conforme seu perfil', 'tag' => 'Venda', 'image' => $imgs[0] ?? null],
            ['title' => 'Locação Segura e Transparente', 'meta' => 'Análise documental e suporte em todas as etapas', 'tag' => 'Locação', 'image' => $imgs[1] ?? ($imgs[0] ?? null)],
            ['title' => 'Avaliação e Captação', 'meta' => 'Estudo de mercado atualizado para valorizar seu patrimônio', 'tag' => 'Avaliação', 'image' => $imgs[2] ?? ($imgs[0] ?? null)],
        ];
    }

    protected function extractPortfolio(string $slug, array $copyData): array
    {
        $imgs = array_values(array_filter([
            $copyData['MEDIA_HERO_IMAGE'] ?? $copyData['HERO_IMAGE'] ?? null,
            $copyData['MEDIA_ABOUT_IMAGE'] ?? $copyData['ABOUT_IMAGE'] ?? null,
            $copyData['MEDIA_SERVICES_IMAGE'] ?? $copyData['SERVICES_IMAGE'] ?? null,
        ]));

        if (! $this->isMockupCopy($slug, $copyData)) {
            $items = [];
            for ($i = 1; $i <= 3; $i++) {
                $t = trim((string) ($copyData["SERVICO_CARD_{$i}_TITULO"] ?? ''));
                $d = trim((string) ($copyData["SERVICO_CARD_{$i}_TEXTO"] ?? ''));
                if ($t !== '') {
                    $items[] = [
                        'title' => $t,
                        'meta' => Str::limit($d ?: 'Atendimento especializado', 64),
                        'image' => $imgs[($i - 1) % max(count($imgs), 1)] ?? null,
                    ];
                }
            }
            if ($items !== []) {
                return $items;
            }
        }

        $labels = match ($slug) {
            'arquitetura' => [
                ['title' => 'Projetos Residenciais', 'meta' => 'Arquitetura & Interiores'],
                ['title' => 'Reformas Planejadas', 'meta' => 'Acompanhamento Técnico'],
                ['title' => 'Ambientes Corporativos', 'meta' => 'Arquitetura Comercial'],
            ],
            'construcao' => [
                ['title' => 'Execução de Obras', 'meta' => 'Engenharia e Gestão'],
                ['title' => 'Ampliações e Reformas', 'meta' => 'Acompanhamento de Cronograma'],
                ['title' => 'Retrofit Comercial', 'meta' => 'Planejamento Turnkey'],
            ],
            'beleza' => [
                ['title' => 'Coloração & Tratamento', 'meta' => 'Cuidado Capilar'],
                ['title' => 'Corte & Visagismo', 'meta' => 'Design Personalizado'],
                ['title' => 'Produção para Eventos', 'meta' => 'Beleza Completa'],
            ],
            default => [
                ['title' => 'Ambiente Preparado & Biossegurança', 'meta' => 'Estrutura Clínica'],
                ['title' => 'Atendimento Personalizado', 'meta' => 'Protocolo Individual'],
                ['title' => 'Tecnologia e Conforto', 'meta' => 'Experiência Completa'],
            ],
        };

        foreach ($labels as $i => &$item) {
            $item['image'] = $imgs[$i % max(count($imgs), 1)] ?? null;
        }

        return $labels;
    }

    protected function heroVariantFor(string $slug): string
    {
        return match ($slug) {
            'arquitetura' => 'fullscreen_portfolio',
            'imoveis' => 'search_showcase',
            'psicologia', 'nutricao' => 'calm_welcome',
            'advocacia', 'contabilidade' => 'authority_split',
            'estetica', 'beleza' => 'editorial_beauty',
            default => 'tech_clinic',
        };
    }

    /**
     * @return array{sigla: string, label: string}
     */
    protected function councilMeta(string $slug): array
    {
        return match ($slug) {
            'advocacia' => ['sigla' => 'OAB', 'label' => 'Registro OAB · Provimento 205/2021'],
            'odontologia' => ['sigla' => 'CRO', 'label' => 'Responsável Técnico · CRO Ativo'],
            'psicologia' => ['sigla' => 'CRP', 'label' => 'Psicologia Clínica · Registro CRP'],
            'saude' => ['sigla' => 'CRM/RQE', 'label' => 'Corpo Clínico · CRM / RQE'],
            'arquitetura' => ['sigla' => 'CAU', 'label' => 'Arquitetura e Urbanismo · CAU'],
            'imoveis' => ['sigla' => 'CRECI', 'label' => 'Consultoria Imobiliária · CRECI'],
            'fisioterapia' => ['sigla' => 'CREFITO', 'label' => 'Fisioterapia & Reabilitação · CREFITO'],
            'nutricao' => ['sigla' => 'CRN', 'label' => 'Nutrição Clínica · Registro CRN'],
            'veterinaria' => ['sigla' => 'CRMV', 'label' => 'Medicina Veterinária · CRMV'],
            'contabilidade' => ['sigla' => 'CRC', 'label' => 'Contabilidade Consultiva · CRC'],
            'construcao' => ['sigla' => 'CREA', 'label' => 'Engenharia e Execução · CREA/CAU'],
            default => ['sigla' => 'ATENDIMENTO', 'label' => 'Especialistas Verificados'],
        };
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    protected function sectorMockupPresets(): array
    {
        return [
            'advocacia' => [
                'name' => 'Mendes & Valente Advogados',
                'niche' => 'Advocacia',
                'phone' => '(11) 99812-4010',
                'email' => 'contato@mendesvalente.adv.br',
                'address' => 'Av. Brigadeiro Faria Lima, 2100 — São Paulo/SP',
                'website' => 'https://mendesvalente.adv.br',
                'rating' => 4.9,
                'reviews_count' => 84,
                'council_number' => 'OAB/SP 412.890',
                'headline' => 'Defesa técnica e orientação jurídica com sigilo e clareza',
                'subheadline' => 'Atuação consultiva e contenciosa para proteger seu patrimônio, sua família e sua empresa, com atendimento presencial e online.',
                'about_title' => 'Tradição técnica e atendimento direto com os sócios',
                'about_text' => 'Mais de 14 anos de atuação focada em análise documental rigorosa, comunicação acessível e estratégia jurídica individualizada.',
                'extra_text' => 'Atendimento em conformidade com o Código de Ética e Disciplina da OAB.',
                'services' => ['Direito Empresarial & Contratos', 'Planejamento Patrimonial e Sucessório', 'Direito Civil e Imobiliário', 'Consultoria Preventiva'],
                'service_descs' => [
                    'Estruturação societária, revisão contratual e mitigação de riscos para empresas.',
                    'Organização sucessória, inventários e proteção patrimonial com segurança jurídica.',
                    'Atuação em disputas contratuais, regularização imobiliária e responsabilidade civil.',
                    'Pareceres técnicos e acompanhamento contínuo antes que conflitos aconteçam.',
                ],
            ],
            'odontologia' => [
                'name' => 'Clínica Odonto Lumina',
                'niche' => 'Odontologia',
                'phone' => '(11) 99740-3200',
                'email' => 'agendamento@odontolumina.com.br',
                'address' => 'Rua Oscar Freire, 980 — Jardins, São Paulo/SP',
                'website' => 'https://odontolumina.com.br',
                'rating' => 5.0,
                'reviews_count' => 214,
                'council_number' => 'CRO-SP 118.420',
                'headline' => 'Odontologia digital com conforto, precisão e planejamento 3D',
                'subheadline' => 'Avaliação completa com escaneamento intraoral, biossegurança rigorosa e atendimento humanizado para devolver saúde ao seu sorriso.',
                'about_title' => 'Tecnologia que reduz ansiedade e aumenta a previsibilidade',
                'about_text' => 'Nossa equipe reúne especialistas em implantodontia, estética dental e ortodontia invisível em um ambiente pensado para o seu bem-estar.',
                'extra_text' => 'Atendimento com hora marcada, estacionamento no local e acompanhamento pós-procedimento.',
                'services' => ['Implantes com Planejamento 3D', 'Lentes e Estética Dental', 'Ortodontia Invisível', 'Prevenção e Clínico Geral'],
                'service_descs' => [
                    'Cirurgia guiada por computador para maior conforto e recuperação previsível.',
                    'Planejamento digital do sorriso respeitando a naturalidade do seu rosto.',
                    'Alinhadores transparentes com visualização prévia das etapas do tratamento.',
                    'Check-up preventivo com câmera intraoral e profilaxia de alta precisão.',
                ],
            ],
            'estetica' => [
                'name' => 'Atelier Lumière Estética Avançada',
                'niche' => 'Estética e Harmonização',
                'phone' => '(11) 99620-8811',
                'email' => 'contato@atelierlumiere.com.br',
                'address' => 'Alameda Lorena, 1420 — Jardins, São Paulo/SP',
                'website' => 'https://atelierlumiere.com.br',
                'rating' => 4.9,
                'reviews_count' => 162,
                'council_number' => 'CRBM 38.210',
                'headline' => 'Naturalidade, elegância e protocolos faciais sob medida',
                'subheadline' => 'Harmonização e tecnologias dermatológicas com foco em resultados sutis, biossegurança e respeito à sua identidade.',
                'about_title' => 'Beleza que preserva a sua expressão natural',
                'about_text' => 'Cada protocolo começa por um diagnóstico individualizado da pele e da anatomia facial, utilizando insumos certificados pela Anvisa.',
                'extra_text' => 'Ambiente reservado, acolhedor e acompanhamento completo após cada sessão.',
                'services' => ['Bioestimuladores de Colágeno', 'Harmonização Facial Natural', 'Tecnologias a Laser', 'Protocolos de Qualidade de Pele'],
                'service_descs' => [
                    'Estímulo progressivo de firmeza e sustentação com aparência leve e natural.',
                    'Equilíbrio de proporções faciais sem exageros e com planejamento individual.',
                    'Tratamento de textura, manchas e luminosidade com equipamentos de última geração.',
                    'Rotina clínica personalizada para hidratação profunda e viço duradouro.',
                ],
            ],
            'psicologia' => [
                'name' => 'Espaço Ser · Psicologia Clínica',
                'niche' => 'Psicologia',
                'phone' => '(11) 99511-2290',
                'email' => 'contato@espacoserpsi.com.br',
                'address' => 'Rua Mourato Coelho, 740 — Pinheiros, São Paulo/SP',
                'website' => 'https://espacoserpsi.com.br',
                'rating' => 4.9,
                'reviews_count' => 45,
                'council_number' => 'CRP 06/149.820',
                'headline' => 'Um espaço seguro, ético e acolhedor para cuidar da sua saúde emocional',
                'subheadline' => 'Psicoterapia presencial e online com escuta qualificada, sigilo profissional e respeito ao seu ritmo.',
                'about_title' => 'Escuta clínica sem julgamentos',
                'about_text' => 'Acompanhamento psicológico pautado pela ética do Conselho Federal de Psicologia, ajudando você a compreender emoções, limites e escolhas.',
                'extra_text' => 'Sessões individuais de 50 minutos com agendamento facilitado.',
                'services' => ['Psicoterapia Individual Adulto', 'Manejo de Ansiedade e Estresse', 'Atendimento Online Sigiloso', 'Acolhimento em Transições'],
                'service_descs' => [
                    'Encontros semanais para elaboração emocional, autoconhecimento e fortalecimento psíquico.',
                    'Estratégias clínicas para lidar com sobrecarga, esgotamento e rotina acelerada.',
                    'Mesma qualidade e confidencialidade do consultório no conforto da sua casa.',
                    'Suporte terapêutico em momentos de mudança pessoal, profissional ou luto.',
                ],
            ],
            'saude' => [
                'name' => 'Instituto Vida Plena Medicina',
                'niche' => 'Saúde e Medicina',
                'phone' => '(11) 99430-7700',
                'email' => 'atendimento@institutovidaplena.med.br',
                'address' => 'Av. Angélica, 1890 — Higienópolis, São Paulo/SP',
                'website' => 'https://institutovidaplena.med.br',
                'rating' => 4.9,
                'reviews_count' => 195,
                'council_number' => 'CRM-SP 164.310 · RQE 72.140',
                'headline' => 'Medicina baseada em evidências com tempo real para ouvir você',
                'subheadline' => 'Consultas detalhadas, diagnóstico preciso e acompanhamento contínuo com corpo clínico especializado.',
                'about_title' => 'Precisão científica aliada ao cuidado humano',
                'about_text' => 'Unimos protocolos atualizados, exames integrados e acompanhamento próximo para cuidar da prevenção e do tratamento completo.',
                'extra_text' => 'Emissão de documentação para reembolso e agendamento ágil pelo WhatsApp.',
                'services' => ['Check-up Preventivo Completo', 'Acompanhamento Clínico Contínuo', 'Diagnóstico por Imagem Integrado', 'Medicina do Estilo de Vida'],
                'service_descs' => [
                    'Avaliação abrangente para prevenção precoce e longevidade com qualidade.',
                    'Plano terapêutico individualizado com retorno estruturado e comunicação clara.',
                    'Exames complementares coordenados para agilizar condutas médicas.',
                    'Cuidado integrado de sono, metabolismo, energia e saúde cardiovascular.',
                ],
            ],
            'beleza' => [
                'name' => 'Maison Glow · Studio de Beleza',
                'niche' => 'Beleza e Salão',
                'phone' => '(11) 99310-6500',
                'email' => 'reservas@maisonglow.com.br',
                'address' => 'Rua Haddock Lobo, 1120 — Jardins, São Paulo/SP',
                'website' => 'https://maisonglow.com.br',
                'rating' => 4.9,
                'reviews_count' => 310,
                'council_number' => 'Studio Especializado',
                'headline' => 'Estilo autoral, cabelos saudáveis e uma experiência feita para você',
                'subheadline' => 'Especialistas em mechas iluminadas, visagismo, tratamentos capilares e produção para eventos em um espaço sofisticado.',
                'about_title' => 'Cada detalhe pensado para valorizar a sua beleza',
                'about_text' => 'Trabalhamos com diagnóstico capilar prévio, linhas profissionais importadas e horários pontuais para transformar seu momento de cuidado.',
                'extra_text' => 'Agende em um clique pelo WhatsApp e garanta o melhor horário.',
                'services' => ['Mechas & Iluminado Editorial', 'Corte Visagismo', 'Terapia & Reconstrução Capilar', 'Produção Noivas & Festas'],
                'service_descs' => [
                    'Técnicas personalizadas que respeitam a saúde dos fios e iluminam o rosto.',
                    'Design de corte sob medida para praticidade e movimento no dia a dia.',
                    'Rituais de nutrição profunda para brilho, maciez e força duradoura.',
                    'Maquiagem e penteado de longa duração com atendimento exclusivo.',
                ],
            ],
            'arquitetura' => [
                'name' => 'Vértice Arquitetura & Interiores',
                'niche' => 'Arquitetura e Interiores',
                'phone' => '(11) 99200-4410',
                'email' => 'projetos@verticearq.com.br',
                'address' => 'Rua Fradique Coutinho, 1340 — Vila Madalena, São Paulo/SP',
                'website' => 'https://verticearq.com.br',
                'rating' => 5.0,
                'reviews_count' => 68,
                'council_number' => 'CAU/BR A142890-4',
                'headline' => 'Arquitetura atemporal pensada para a forma como você vive',
                'subheadline' => 'Projetos residenciais, reformas completas e interiores autorais com acompanhamento técnico da concepção à entrega das chaves.',
                'about_title' => 'Do traço inicial à obra entregue sem improviso',
                'about_text' => 'Criamos espaços funcionais com luz natural, materiais honestos e detalhamento executivo rigoroso para garantir fidelidade na execução.',
                'extra_text' => 'Solicite uma reunião de briefing e apresente as características do seu imóvel.',
                'services' => ['Arquitetura Residencial', 'Design de Interiores Autoral', 'Reformas & Gestão de Obra', 'Projetos Comerciais'],
                'service_descs' => [
                    'Casas e apartamentos concebidos com conforto térmico, iluminação e fluidez.',
                    'Marcenaria sob medida, curadoria de mobiliário e paleta de materiais.',
                    'Compatibilização técnica e acompanhamento em obra para controle de prazo.',
                    'Espaços corporativos e clínicas que traduzem o posicionamento da marca.',
                ],
            ],
            'imoveis' => [
                'name' => 'Horizonte Imóveis & Consultoria',
                'niche' => 'Imóveis e Locação',
                'phone' => '(11) 99155-8080',
                'email' => 'atendimento@horizonteimoveis.com.br',
                'address' => 'Av. Europa, 640 — Jardim Europa, São Paulo/SP',
                'website' => 'https://horizonteimoveis.com.br',
                'rating' => 4.9,
                'reviews_count' => 142,
                'council_number' => 'CRECI-SP 39.420-J',
                'headline' => 'Curadoria imobiliária para encontrar ou vender seu imóvel com segurança',
                'subheadline' => 'Seleção de apartamentos, casas em condomínio e lançamentos com assessoria jurídica completa e atendimento consultivo.',
                'about_title' => 'Negociação transparente do primeiro contato à escritura',
                'about_text' => 'Atuamos com avaliação técnica de mercado, documentação auditada e atendimento ágil tanto para compradores quanto para proprietários.',
                'extra_text' => 'Quer vender ou alugar seu imóvel? Nossa equipe faz avaliação e fotos profissionais.',
                'services' => ['Compra & Curadoria Personalizada', 'Lançamentos e Alto Padrão', 'Locação com Gestão Completa', 'Avaliação e Captação de Imóveis'],
                'service_descs' => [
                    'Seleção assertiva de imóveis alinhados ao seu perfil, bairro e orçamento.',
                    'Acesso antecipado a oportunidades exclusivas e plantas diferenciadas.',
                    'Gestão segura de contratos, vistorias e garantias locatícias.',
                    'Divulgação qualificada e assessoria documental para vender no melhor valor.',
                ],
            ],
            'fisioterapia' => [
                'name' => 'Kinesis Fisioterapia & Pilates',
                'niche' => 'Fisioterapia e Pilates',
                'phone' => '(11) 99044-1900',
                'email' => 'contato@kinesisreab.com.br',
                'address' => 'Rua Vergueiro, 2240 — Vila Mariana, São Paulo/SP',
                'website' => 'https://kinesisreab.com.br',
                'rating' => 5.0,
                'reviews_count' => 118,
                'council_number' => 'CREFITO-3 214.890-F',
                'headline' => 'Recupere o movimento e viva sua rotina sem limitações',
                'subheadline' => 'Fisioterapia ortopédica, reabilitação esportiva e Pilates clínico individualizado com avaliação biomecânica completa.',
                'about_title' => 'Tratamento ativo com base científica',
                'about_text' => 'Cada plano terapêutico é construído a partir da causa da dor, combinando terapia manual, exercícios específicos e acompanhamento próximo.',
                'extra_text' => 'Atendimento individualizado com horários flexíveis.',
                'services' => ['Fisioterapia Ortopédica e Coluna', 'Reabilitação Esportiva', 'Pilates Clínico Individual', 'Pós-Operatório Assistido'],
                'service_descs' => [
                    'Alívio de dores lombares, cervicais e articulares com plano progressivo.',
                    'Retorno seguro ao esporte com fortalecimento e prevenção de lesões.',
                    'Aulas conduzidas por fisioterapeutas com foco em postura e mobilidade.',
                    'Protocolos estruturados para recuperação segura após cirurgias ortopédicas.',
                ],
            ],
            'nutricao' => [
                'name' => 'Equilíbrio Nutrição Clínica',
                'niche' => 'Nutrição e Emagrecimento',
                'phone' => '(11) 98920-3340',
                'email' => 'agenda@equilibrionutri.com.br',
                'address' => 'Rua Itapeva, 520 — Bela Vista, São Paulo/SP',
                'website' => 'https://equilibrionutri.com.br',
                'rating' => 4.9,
                'reviews_count' => 94,
                'council_number' => 'CRN-3 58.412',
                'headline' => 'Nutrição possível para a sua rotina, sem restrições extremas',
                'subheadline' => 'Planos alimentares individualizados para saúde metabólica, emagrecimento sustentável e performance no dia a dia.',
                'about_title' => 'Constância real vale mais do que dietas radicais',
                'about_text' => 'Construímos estratégias alimentares baseadas nos seus exames, preferências e rotina para resultados duradouros e relação leve com a comida.',
                'extra_text' => 'Consultas presenciais e online com acompanhamento contínuo.',
                'services' => ['Emagrecimento Sustentável', 'Nutrição Esportiva', 'Saúde Metabólica e Exames', 'Reeducação Alimentar'],
                'service_descs' => [
                    'Planejamento realista focado em composição corporal e manutenção de resultados.',
                    'Ajuste nutricional para energia, ganho de massa e recuperação muscular.',
                    'Cuidado nutricional para controle glicêmico, colesterol e saúde intestinal.',
                    'Autonomia alimentar com cardápios práticos para a vida corrida.',
                ],
            ],
            'veterinaria' => [
                'name' => 'PetCare Clínica Veterinária',
                'niche' => 'Veterinária e Pet',
                'phone' => '(11) 98810-9100',
                'email' => 'contato@petcarevet.com.br',
                'address' => 'Av. Pompéia, 1450 — Perdizes, São Paulo/SP',
                'website' => 'https://petcarevet.com.br',
                'rating' => 4.9,
                'reviews_count' => 260,
                'council_number' => 'CRMV-SP 41.209',
                'headline' => 'Cuidado veterinário completo com manejo gentil para cães e gatos',
                'subheadline' => 'Consultas, vacinação, exames laboratoriais e estrutura Cat Friendly para cuidar do seu pet com segurança e carinho.',
                'about_title' => 'Ambiente tranquilo para reduzir o estresse do seu pet',
                'about_text' => 'Salas separadas para cães e gatos, equipe atualizada e diagnóstico ágil para acompanhar todas as fases da vida do seu companheiro.',
                'extra_text' => 'Agende consultas e check-ups diretamente pelo WhatsApp.',
                'services' => ['Clínica Geral & Preventiva', 'Atendimento Cat Friendly', 'Vacinação & Check-up', 'Exames e Diagnóstico'],
                'service_descs' => [
                    'Avaliação detalhada com escuta atenta aos sinais e rotina do seu pet.',
                    'Consultório exclusivo para felinos com manejo livre de estresse.',
                    'Protocolo vacinal atualizado e acompanhamento geriátrico.',
                    'Exames de sangue e imagem coordenados com retorno rápido.',
                ],
            ],
            'contabilidade' => [
                'name' => 'Nexus Contabilidade Consultiva',
                'niche' => 'Contabilidade Consultiva',
                'phone' => '(11) 98700-5120',
                'email' => 'comercial@nexuscontabil.com.br',
                'address' => 'Av. Paulista, 1780 — São Paulo/SP',
                'website' => 'https://nexuscontabil.com.br',
                'rating' => 4.9,
                'reviews_count' => 112,
                'council_number' => 'CRC-SP 2SP041980',
                'headline' => 'Contabilidade consultiva para pagar o imposto justo e crescer com clareza',
                'subheadline' => 'Planejamento tributário legal, rotina 100% digital e atendimento humano próximo para prestadores de serviço e empresas.',
                'about_title' => 'Números claros para decisões mais seguras',
                'about_text' => 'Cuidamos da abertura, migração sem burocracia, folha e enquadramento tributário com relatórios mensais fáceis de entender.',
                'extra_text' => 'Solicite um diagnóstico tributário gratuito do seu CNPJ.',
                'services' => ['Planejamento Tributário Legal', 'Abertura e Migração de CNPJ', 'Gestão Fiscal e Folha', 'BPO Financeiro & Relatórios'],
                'service_descs' => [
                    'Análise de Simples Nacional, Lucro Presumido e Fator R dentro da lei.',
                    'Troca de contador organizada sem interromper a emissão de notas.',
                    'Obrigações acessórias e folha de pagamento entregues no prazo.',
                    'Indicadores mensais para acompanhar margem, caixa e lucratividade.',
                ],
            ],
            'construcao' => [
                'name' => 'ObraClara Engenharia & Reformas',
                'niche' => 'Construção e Reformas',
                'phone' => '(11) 98615-7400',
                'email' => 'orcamentos@obraclara.eng.br',
                'address' => 'Rua Guaicurus, 910 — Lapa, São Paulo/SP',
                'website' => 'https://obraclara.eng.br',
                'rating' => 4.9,
                'reviews_count' => 76,
                'council_number' => 'CREA-SP 5071248910',
                'headline' => 'Reformas e obras com cronograma fechado, orçamento claro e gestão técnica',
                'subheadline' => 'Engenharia completa para reformas residenciais e comerciais sem surpresas de custo, prazo ou acabamento.',
                'about_title' => 'Previsibilidade do orçamento à entrega final',
                'about_text' => 'Planejamento detalhado por etapas, acompanhamento semanal com fotos e execução dentro das normas técnicas da ABNT.',
                'extra_text' => 'Envie seu projeto ou solicite visita técnica para orçamento detalhado.',
                'services' => ['Reformas Residenciais Turnkey', 'Obras Comerciais e Clínicas', 'Gestão e Cronograma de Obra', 'Laudos e Projetos Técnicos'],
                'service_descs' => [
                    'Execução completa de hidráulica, elétrica, revestimentos e acabamento.',
                    'Adequação de espaços comerciais com prazo rígido para inauguração.',
                    'Relatórios semanais de avanço físico-financeiro e compras.',
                    'ART, compatibilização e segurança estrutural em todas as frentes.',
                ],
            ],
            'educacao' => [
                'name' => 'Instituto Saber Educação',
                'niche' => 'Educação e Cursos',
                'phone' => '(11) 98530-2100',
                'email' => 'matriculas@institutosaber.edu.br',
                'address' => 'Rua Domingos de Morais, 1650 — Vila Mariana, São Paulo/SP',
                'website' => 'https://institutosaber.edu.br',
                'rating' => 4.9,
                'reviews_count' => 154,
                'council_number' => 'Ensino Credenciado',
                'headline' => 'Metodologia ativa e acompanhamento próximo para construir um futuro sólido',
                'subheadline' => 'Formação estruturada com professores presentes, turmas acompanhadas e estrutura moderna pensada para o aprendizado real.',
                'about_title' => 'Acolhimento, método e evolução constante',
                'about_text' => 'Combinamos prática aplicada, feedback contínuo e comunicação transparente com alunos e famílias em cada etapa da jornada.',
                'extra_text' => 'Agende uma visita presencial ou conheça a grade completa pelo WhatsApp.',
                'services' => ['Programas de Formação Prática', 'Acompanhamento Pedagógico', 'Laboratórios e Estrutura Real', 'Trilhas de Especialização'],
                'service_descs' => [
                    'Aulas com projetos reais e aplicação direta do conteúdo aprendido.',
                    'Orientação próxima para identificar potencialidades e apoiar dificuldades.',
                    'Salas equipadas e ambiente estimulante para estudo e convivência.',
                    'Módulos atualizados às demandas contemporâneas do mercado.',
                ],
            ],
        ];
    }
}
