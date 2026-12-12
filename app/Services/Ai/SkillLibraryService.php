<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\File;

/**
 * Catálogo de skills cinematográficas usadas pelo MaxLead AI Studio.
 *
 * As skills são instruções em Markdown (com frontmatter) versionadas em
 * resources/skills/cinematograficas. O manifest.json normaliza o catálogo
 * para que a IA consiga escolher a skill certa sem receber todos os textos
 * em cada conversa.
 */
class SkillLibraryService
{
    public const BASE = 'resources/skills/cinematograficas';

    private ?array $manifestCache = null;

    /** Cache do playbook de landing pages por setor. */
    private ?array $sectorCatalogCache = null;

    /** Cache das diretrizes globais de landing page. */
    private ?array $globalGuidelinesCache = null;

    /** Limite de caracteres enviados ao modelo por skill carregada. */
    public const MAX_SKILL_CHARS = 28000;

    public function basePath(): string
    {
        return base_path(self::BASE);
    }

    public function exists(): bool
    {
        return File::isDirectory($this->basePath());
    }

    /**
     * Manifesto normalizado (com fallback para varredura de SKILL.md).
     */
    public function manifest(): array
    {
        if ($this->manifestCache !== null) {
            return $this->manifestCache;
        }

        $file = $this->basePath().'/manifest.json';
        $manifest = [];

        if (File::exists($file)) {
            $decoded = json_decode((string) File::get($file), true);
            if (is_array($decoded)) {
                $manifest = $decoded;
            }
        }

        if (empty($manifest['skills'])) {
            $manifest = $this->scanManifest();
        }

        return $this->manifestCache = $manifest;
    }

    /**
     * Varre as pastas quando o manifest não existe (tolerância a falhas).
     */
    protected function scanManifest(): array
    {
        $skills = [];

        foreach (File::directories($this->basePath()) as $dir) {
            $entry = $dir.'/SKILL.md';
            if (! File::exists($entry)) {
                continue;
            }
            $relative = str_replace('\\', '/', substr($entry, strlen($this->basePath()) + 1));
            $front = $this->parseFrontmatter((string) File::get($entry));
            $skills[] = [
                'id' => basename($dir),
                'name' => $front['name'] ?? basename($dir),
                'category' => 'geral',
                'description' => $front['description'] ?? '',
                'capabilities' => [],
                'tags' => [],
                'when_to_use' => '',
                'entry' => $relative,
                'references' => [],
                'can_generate_media' => false,
            ];
        }

        return [
            'version' => 'auto',
            'base_path' => self::BASE,
            'defaults' => [],
            'media_targets' => [],
            'skills' => $skills,
        ];
    }

    public function defaults(): array
    {
        return $this->manifest()['defaults'] ?? [];
    }

    public function mediaTargets(): array
    {
        return $this->manifest()['media_targets'] ?? [];
    }

    /**
     * Playbook de landing page por setor (arquivo estruturado da skill).
     *
     * @return array<string, array<string, mixed>>
     */
    public function sectorCatalog(): array
    {
        if ($this->sectorCatalogCache !== null) {
            return $this->sectorCatalogCache;
        }

        $file = $this->resolvePath('lp-por-setor/references/estrutura-por-setor.json');
        $data = is_file($file) ? json_decode((string) File::get($file), true) : [];

        return $this->sectorCatalogCache = is_array($data) ? $data : [];
    }

    /**
     * Diretrizes globais de layout, tipografia, CTA, mídia e compliance.
     *
     * @return array<string, mixed>
     */
    public function globalGuidelines(): array
    {
        if ($this->globalGuidelinesCache !== null) {
            return $this->globalGuidelinesCache;
        }

        $file = $this->resolvePath('lp-por-setor/references/diretrizes-globais.json');
        $data = is_file($file) ? json_decode((string) File::get($file), true) : [];

        return $this->globalGuidelinesCache = is_array($data) ? $data : [];
    }

    /**
     * Bloco de prompt com as diretrizes globais (vazio se o arquivo sumir).
     */
    public function globalGuidelinesForPrompt(): string
    {
        $guide = $this->globalGuidelines();
        if (empty($guide)) {
            return '';
        }

        $lines = [
            'DIRETRIZES GLOBAIS DE LANDING PAGE (obrigatórias para qualquer template):',
            '- Container de '.($guide['container_max_width'] ?? '1200px a 1280px').'; espaçamento entre seções de '.($guide['section_spacing'] ?? '64px a 96px').'.',
            '- Tipografia: títulos serifados em advocacia, saúde, arquitetura e contabilidade; sans-serif em odontologia, estética, psicologia, beleza, imóveis, fisioterapia, nutrição, veterinária, construção e educação.',
            '- CTA de alto contraste, cantos consistentes, microcopy de ação e botão flutuante de WhatsApp no canto inferior direito.',
            '- Mobile-first: grids empilhados, menu colapsável e CTAs acessíveis sem zoom.',
            '- Regra de ouro de mídia: nunca forçar fotos genéricas em seções analíticas/processuais; usar fotos reais só nos slots [FOTO] do setor.',
            '- Nunca inventar provas, depoimentos, prêmios, números ou registros profissionais (OAB/CRO/CRP/CRM-RQE/CAU/CRECI/CRC/CREFITO/CRN/CRMV/CREA).',
        ];

        if (! empty($guide['ordem_recomendada']) && is_array($guide['ordem_recomendada'])) {
            $lines[] = 'Ordem recomendada das seções: '.implode(' → ', array_map('strval', $guide['ordem_recomendada'])).'.';
        }

        $lines[] = 'CONTRATO FLAGSHIP R$ 5.000+ (ANTI-2014):';
        $lines[] = '- Proibido empilhar blocos estáticos com 3 cards retangulares repetitivos e fade-in genérico; cada rolagem deve acionar coreografia real (GSAP 3 + ScrollTrigger pin/scrub, clip-path/scale de mídia, tipografia cinética, parallax multi-camada ou desenho SVG).';
        $lines[] = '- Direção de arte nível Awwwards/Apple: tipografia display expressiva com clamp(), composição assimétrica, contraste WCAG rigoroso e overflow-x: clip (nunca hidden em ancestrais de sticky/pin).';
        $lines[] = '- 60fps mobile-first (gsap.matchMedia) e respeito obrigatório a prefers-reduced-motion sem nunca deixar conteúdo preso em opacity: 0.';

        return implode("\n", $lines);
    }

    /**
     * Conteúdo do contrato visual Flagship R$ 5.000+ (CONTRATO-FLAGSHIP-5K.md).
     */
    public function flagshipContract(): string
    {
        $relative = (string) ($this->defaults()['flagship_contract'] ?? 'CONTRATO-FLAGSHIP-5K.md');
        $path = $this->resolvePath($relative);

        return is_file($path) ? (string) File::get($path) : '';
    }

    /**
     * Detecta o setor pelo nicho e devolve a estrutura recomendada.
     *
     * @return array<string, mixed>|null
     */
    public function sectorGuide(?string $niche): ?array
    {
        $needle = $this->normalizeText((string) $niche);
        if ($needle === '') {
            return null;
        }

        $exclusions = [
            'estetica' => ['automotiv', 'carro', 'veicul', 'funilaria', 'martelinho'],
            'imoveis' => ['carnes', 'acougue', 'veicul', 'carro', 'automov', 'fantasia', 'festa'],
            'saude' => ['financeir', 'animal', 'pet', 'veterinar', 'agencia', 'marketing', 'software', 'vendas'],
            'psicologia' => ['fisioterap', 'capilar', 'pilates', 'massoterap', 'ozonioterap'],
        ];

        $best = null;
        $bestScore = 0;

        foreach ($this->sectorCatalog() as $slug => $sector) {
            // Rejeita setores com termos de exclusão evidentes
            $excluded = false;
            foreach ($exclusions[$slug] ?? [] as $blocked) {
                if (str_contains($needle, $blocked)) {
                    $excluded = true;
                    break;
                }
            }
            if ($excluded) {
                continue;
            }

            $aliases = array_merge(
                [$slug, (string) ($sector['label'] ?? '')],
                array_map('strval', (array) ($sector['aliases'] ?? []))
            );

            foreach ($aliases as $alias) {
                $alias = $this->normalizeText($alias);
                if ($alias === '') {
                    continue;
                }

                // Fronteira de palavra obrigatória para evitar falsos positivos como "cao" em "recuperacao".
                $pattern = '/(?<![a-z0-9])'.preg_quote($alias, '/').'(?![a-z0-9])/u';
                $score = 0;
                if (preg_match($pattern, $needle) === 1) {
                    $score = mb_strlen($alias) * 2;
                    // "reforma"/"obra" sem menção a arquitetura deve pontuar mais em construcao do que arquitetura
                    if ($slug === 'arquitetura' && in_array($alias, ['obra', 'obras', 'reforma', 'reformas'], true) && ! str_contains($needle, 'arquitet') && ! str_contains($needle, 'interiores')) {
                        $score = max(1, (int) floor($score / 2));
                    }
                } elseif (mb_strlen($needle) >= 5 && str_contains($alias, $needle)) {
                    $score = mb_strlen($needle);
                }

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $best = ['slug' => $slug] + $sector;
                }
            }
        }

        return $best;
    }

    /**
     * Bloco de prompt com a estrutura do setor (vazio quando não identificado).
     */
    public function sectorGuideForPrompt(?string $niche): string
    {
        $guide = $this->sectorGuide($niche);
        if (! $guide) {
            return '';
        }

        $lines = [
            "PLAYBOOK DO SETOR: {$guide['label']}",
            "Objetivo da página: {$guide['objetivo']}",
        ];

        if (! empty($guide['objetivo_conversao'])) {
            $lines[] = "Objetivo de conversão: {$guide['objetivo_conversao']}";
        }

        $lines[] = "Paleta sugerida: {$guide['paleta']}";

        $typography = $this->sectorTypography($niche);
        if ($typography) {
            $lines[] = 'Tipografia: '.($typography['style'] === 'serif'
                ? 'títulos serifados ('.$typography['heading'].')'
                : 'títulos sans-serif ('.$typography['heading'].')')
                .'; corpo em '.$typography['body'].'.';
        }

        $cta = $this->sectorCta($niche);
        if (! empty($cta['primary'])) {
            $lines[] = "CTA principal: {$cta['primary']}";
        }

        $menus = $this->sectorMenus($niche);
        if ($menus) {
            $lines[] = 'Menu sugerido: '.implode(' · ', $menus);
        }

        $services = (array) ($guide['servicos'] ?? []);
        if ($services) {
            $serviceTitles = [];
            foreach ($services as $service) {
                if (is_array($service)) {
                    $serviceTitles[] = (string) ($service['titulo'] ?? $service['title'] ?? '');
                }
            }
            $serviceTitles = array_values(array_filter($serviceTitles, 'strlen'));
            if ($serviceTitles) {
                $lines[] = 'Serviços/cards sugeridos: '.implode(' · ', $serviceTitles);
            }
        }

        $lines[] = 'Estrutura recomendada (siga esta ordem, adaptando ao negócio real):';
        $sections = (array) ($guide['secoes_detalhadas'] ?? []);
        if ($sections) {
            foreach ($sections as $index => $section) {
                if (is_array($section)) {
                    $text = (string) ($section['texto'] ?? $section['titulo'] ?? '');
                    $media = ! empty($section['midia']) ? ' [FOTO: '.$section['midia'].']' : '';
                    $lines[] = ($index + 1).'. '.(string) ($section['titulo'] ?? '').': '.$text.$media;
                } else {
                    $lines[] = ($index + 1).'. '.(string) $section;
                }
            }
        } else {
            foreach ((array) ($guide['secoes'] ?? []) as $index => $section) {
                $lines[] = ($index + 1).'. '.$section;
            }
        }

        $process = $this->sectorProcess($niche);
        if ($process) {
            $lines[] = 'Processo/etapas:';
            foreach ($process as $index => $step) {
                $lines[] = '  '.($index + 1).') '.$step['titulo'].': '.$step['texto'];
            }
        }

        $slots = $this->sectorPhotoSlots($niche);
        if ($slots) {
            $lines[] = 'Slots de foto real: '.implode(' | ', $slots);
        }

        if (! empty($guide['compliance'])) {
            $lines[] = 'Compliance obrigatório: '.$guide['compliance'];
        }

        $lines[] = 'Regra de mídia: não use fotos genéricas em seções analíticas/processuais; use fotos reais apenas nos slots [FOTO].';
        $lines[] = 'Regra: use esta estrutura para copy e layout; nunca invente provas, números ou registros de classe.';

        return implode("\n", $lines);
    }

    /**
     * Tipografia recomendada pelo setor.
     *
     * @return array{style:string,heading:string,body:string}|null
     */
    public function sectorTypography(?string $niche): ?array
    {
        $guide = $this->sectorGuide($niche);
        if (! $guide) {
            return null;
        }

        $style = ($guide['tipografia'] ?? 'sans') === 'serif' ? 'serif' : 'sans';

        return [
            'style' => $style,
            'heading' => (string) ($guide['fonte_titulo'] ?? ($style === 'serif' ? 'Playfair Display' : 'Plus Jakarta Sans')),
            'body' => (string) ($guide['fonte_corpo'] ?? 'Inter'),
        ];
    }

    /**
     * Microcopy de CTA recomendada pelo setor.
     *
     * @return array{primary:string,secondary:string,final:string}
     */
    public function sectorCta(?string $niche): array
    {
        $guide = $this->sectorGuide($niche);

        return [
            'primary' => (string) ($guide['cta_principal'] ?? ''),
            'secondary' => (string) ($guide['cta_secundario'] ?? ''),
            'final' => (string) ($guide['cta_final'] ?? ''),
        ];
    }

    /**
     * Itens de menu sugeridos pelo setor.
     *
     * @return array<int, string>
     */
    public function sectorMenus(?string $niche): array
    {
        $guide = $this->sectorGuide($niche);

        return array_values(array_filter((array) ($guide['menus'] ?? []), 'is_string'));
    }

    /**
     * Processo/metodologia do setor (3 a 4 passos).
     *
     * @return array<int, array{titulo:string,texto:string}>
     */
    public function sectorProcess(?string $niche): array
    {
        $guide = $this->sectorGuide($niche);
        $steps = [];

        foreach ((array) ($guide['processo'] ?? []) as $step) {
            if (! is_array($step)) {
                continue;
            }
            $steps[] = [
                'titulo' => (string) ($step['titulo'] ?? ''),
                'texto' => (string) ($step['texto'] ?? ''),
            ];
        }

        return array_values(array_filter($steps, fn ($step) => $step['titulo'] !== ''));
    }

    /**
     * Diferenciais do setor.
     *
     * @return array<int, array{titulo:string,texto:string}>
     */
    public function sectorDifferentiators(?string $niche): array
    {
        $guide = $this->sectorGuide($niche);
        $items = [];

        foreach ((array) ($guide['diferenciais'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }
            $items[] = [
                'titulo' => (string) ($item['titulo'] ?? ''),
                'texto' => (string) ($item['texto'] ?? ''),
            ];
        }

        return array_values(array_filter($items, fn ($item) => $item['titulo'] !== ''));
    }

    /**
     * Slots de foto real indicados pelo setor.
     *
     * @return array<int, string>
     */
    public function sectorPhotoSlots(?string $niche): array
    {
        $guide = $this->sectorGuide($niche);
        $images = is_array($guide['imagens'] ?? null) ? $guide['imagens'] : [];

        return array_values(array_filter((array) ($images['slots'] ?? []), 'is_string'));
    }

    /**
     * Compliance obrigatório do setor (texto curto).
     */
    public function sectorCompliance(?string $niche): string
    {
        $guide = $this->sectorGuide($niche);

        return (string) ($guide['compliance'] ?? $guide['cuidados'] ?? '');
    }

    /**
     * Objetivo de conversão do setor.
     */
    public function sectorConversionGoal(?string $niche): string
    {
        $guide = $this->sectorGuide($niche);

        return (string) ($guide['objetivo_conversao'] ?? '');
    }

    /**
     * Cores hex sugeridas pelo playbook do setor (vazio se não houver).
     *
     * @return array<int, string>
     */
    public function sectorPalette(?string $niche): array
    {
        $guide = $this->sectorGuide($niche);

        return array_values(array_filter((array) ($guide['paleta_hex'] ?? []), 'is_string'));
    }

    /**
     * Rótulos de seção recomendados pelo setor.
     *
     * @return array<string, string>
     */
    public function sectorLabels(?string $niche): array
    {
        $guide = $this->sectorGuide($niche);
        $labels = is_array($guide['rotulos'] ?? null) ? $guide['rotulos'] : [];

        return array_filter($labels, 'is_string');
    }

    /**
     * FAQ recomendado pelo setor: lista de [pergunta, resposta].
     *
     * @return array<int, array{0:string,1:string}>
     */
    public function sectorFaq(?string $niche): array
    {
        $guide = $this->sectorGuide($niche);
        $items = [];

        foreach ((array) ($guide['faq'] ?? []) as $item) {
            if (is_array($item) && isset($item[0], $item[1])) {
                $items[] = [(string) $item[0], (string) $item[1]];
            }
        }

        return $items;
    }

    /**
     * Direção de arte do setor para prompts de imagem/vídeo (em inglês).
     */
    public function sectorImageStyle(?string $niche, bool $includeScenes = true): string
    {
        $guide = $this->sectorGuide($niche);
        if (! $guide) {
            return '';
        }

        $images = is_array($guide['imagens'] ?? null) ? $guide['imagens'] : [];
        $subjects = $includeScenes
            ? array_filter((array) ($images['sujeitos_en'] ?? $images['sujeitos'] ?? []), 'is_string')
            : [];
        $palette = $this->sectorPalette($niche);
        $mood = $images['clima_en'] ?? $images['clima'] ?? null;
        $avoid = $images['evitar_en'] ?? $images['evitar'] ?? null;

        $parts = [];
        if (! empty($mood)) {
            $parts[] = 'Sector mood: '.$mood;
        }
        if ($subjects) {
            $parts[] = 'Scene ideas: '.implode('; ', $subjects);
        }
        if ($palette) {
            $parts[] = 'Color palette: '.implode(', ', $palette);
        }
        if (! empty($avoid)) {
            $parts[] = 'Avoid: '.$avoid;
        }

        $parts[] = 'photorealistic, cinematic lighting, editorial photography, no text, no letters, no logo, no watermark, no frame, no border.';

        return implode('. ', $parts);
    }

    protected function normalizeText(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = strtr($value, [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'õ' => 'o', 'ô' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n',
        ]);

        return trim((string) preg_replace('/[^a-z0-9 ]+/', ' ', $value));
    }

    /**
     * Lista enxuta para a interface e para o prompt do sistema.
     *
     * @return array<int, array<string, mixed>>
     */
    public function catalog(): array
    {
        $items = [];

        foreach ($this->manifest()['skills'] ?? [] as $skill) {
            if (empty($skill['id'])) {
                continue;
            }

            $id = (string) $skill['id'];
            $entry = (string) ($skill['entry'] ?? $id.'/SKILL.md');
            $front = empty($skill['description']) && $this->entryExists($entry)
                ? $this->parseFrontmatter((string) File::get($this->resolvePath($entry)))
                : [];

            $items[] = [
                'id' => $id,
                'name' => $skill['name'] ?? $front['name'] ?? $id,
                'category' => $skill['category'] ?? 'geral',
                'description' => $skill['description'] ?? $front['description'] ?? '',
                'capabilities' => array_values((array) ($skill['capabilities'] ?? [])),
                'tags' => array_values((array) ($skill['tags'] ?? [])),
                'when_to_use' => (string) ($skill['when_to_use'] ?? ''),
                'entry' => $entry,
                'references' => array_values((array) ($skill['references'] ?? [])),
                'can_generate_media' => (bool) ($skill['can_generate_media'] ?? false),
                'available' => $this->entryExists($entry),
                'icon' => $this->iconFor($skill),
                'group' => (string) ($skill['group'] ?? 'Geral'),
                'origin' => (string) ($skill['origin'] ?? 'Local'),
                'notes' => (string) ($skill['notes'] ?? ''),
            ];
        }

        return $items;
    }

    /**
     * Catálogo em texto compacto para o prompt do sistema.
     */
    public function catalogForPrompt(): string
    {
        $lines = [];

        foreach ($this->catalog() as $skill) {
            if (! $skill['available']) {
                continue;
            }
            $caps = implode(', ', $skill['capabilities']) ?: 'geral';
            $lines[] = "- {$skill['id']} — {$skill['name']} ({$caps}): {$skill['description']}"
                .($skill['when_to_use'] !== '' ? ' QUANDO: '.$skill['when_to_use'] : '');        }

        return implode("\n", $lines);
    }

    /**
     * Resolve ids tolerando nomes com extensão/path.
     *
     * @param  array<int, string>  $ids
     * @return array<int, array<string, mixed>>
     */
    public function resolve(array $ids): array
    {
        $catalog = collect($this->catalog())->keyBy('id');
        $resolved = [];

        foreach (array_slice($ids, 0, 6) as $raw) {
            $id = $this->normalizeId((string) $raw);
            if ($id === '') {
                continue;
            }
            $skill = $catalog->get($id);
            if ($skill && $skill['available']) {
                $resolved[$id] = $skill;
            }
        }

        return array_values($resolved);
    }

    /**
     * Conteúdo completo das skills (SKILL.md + referências textuais).
     *
     * @param  array<int, string>  $ids
     */
    public function load(array $ids, int $maxTotalChars = 32000): string
    {
        $skills = $this->resolve($ids);
        if (empty($skills)) {
            return '';
        }

        $blocks = [];
        $used = 0;

        foreach ($skills as $skill) {
            if ($used >= $maxTotalChars) {
                break;
            }

            $header = "### SKILL: {$skill['id']} ({$skill['name']})\nQuando usar: {$skill['when_to_use']}";
            $body = $this->readRelative($skill['entry'], max(500, min(self::MAX_SKILL_CHARS, $maxTotalChars - $used)));
            if ($body === null) {
                continue;
            }

            $chunk = $header."\n\n".$this->stripFrontmatter($body);
            $used += mb_strlen($chunk);

            // Referências entram até o limite, começando pelas mais úteis.
            foreach ($skill['references'] as $reference) {
                if ($used >= $maxTotalChars) {
                    break;
                }
                $referenceContent = $this->readRelative((string) $reference, max(300, min(9000, $maxTotalChars - $used)));
                if ($referenceContent === null) {
                    continue;
                }
                $refChunk = "\n\n#### REFERÊNCIA: {$reference}\n".$referenceContent;
                $used += mb_strlen($refChunk);
                $chunk .= $refChunk;
            }

            $blocks[] = $chunk;
        }

        return implode("\n\n---\n\n", $blocks);
    }

    public function get(string $id): ?array
    {
        return $this->resolve([$id])[0] ?? null;
    }

    /**
     * Lê um arquivo arbitrário dentro da biblioteca (para consulta de template).
     */
    public function readRelative(string $relative, int $maxChars = 20000): ?string
    {
        $relative = $this->sanitizeRelative($relative);
        if ($relative === null) {
            return null;
        }

        $path = $this->resolvePath($relative);
        if (! is_file($path)) {
            return null;
        }

        $content = (string) File::get($path, false);
        if (mb_strlen($content) > $maxChars) {
            $content = mb_substr($content, 0, $maxChars)."\n\n… (conteúdo truncado)";
        }

        return $content;
    }

    /**
     * Sugestões de mídia para a interface (alvos padronizados).
     *
     * @return array<int, array<string, mixed>>
     */
    public function mediaTargetOptions(): array
    {
        $options = [];

        foreach ($this->mediaTargets() as $key => $target) {
            $options[] = array_merge([
                'key' => $key,
                'label' => $key,
                'kind' => 'image',
                'aspect' => '16:9',
                'resolution' => '2K',
            ], is_array($target) ? $target : []);
        }

        return $options;
    }

    protected function iconFor(array $skill): string
    {
        return match ($skill['category'] ?? '') {
            'midia' => 'fa-photo-film',
            'direcao' => 'fa-palette',
            'conteudo' => 'fa-pen-nib',
            'implementacao' => 'fa-code',
            'qualidade' => 'fa-shield-halved',
            'entrega' => 'fa-rocket',
            'externa' => 'fa-globe',
            default => 'fa-book-open',
        };
    }

    protected function normalizeId(string $id): string
    {
        $parts = array_values(array_filter(
            explode('/', str_replace('\\', '/', trim($id))),
            fn ($part) => trim($part) !== ''
        ));

        if (empty($parts)) {
            return '';
        }

        $candidate = $parts[0];
        if (strtoupper($candidate) === 'SKILL' && isset($parts[1])) {
            $candidate = $parts[1];
        }
        $candidate = preg_replace('/\.md$/i', '', $candidate) ?? $candidate;

        return preg_replace('/[^a-z0-9\-_]/i', '', $candidate) ?? '';
    }

    protected function sanitizeRelative(string $relative): ?string
    {
        $relative = str_replace('\\', '/', trim($relative));
        if ($relative === '' || str_contains($relative, '..') || str_starts_with($relative, '/')) {
            return null;
        }

        return ltrim($relative, '/');
    }

    protected function resolvePath(string $relative): string
    {
        return $this->basePath().'/'.ltrim(str_replace('\\', '/', $relative), '/');
    }

    protected function entryExists(string $relative): bool
    {
        return is_file($this->resolvePath($relative));
    }

    /**
     * @return array{name?:string,description?:string}
     */
    protected function parseFrontmatter(string $content): array
    {
        if (! preg_match('/^---\s*\R(.*?)\R---\s*\R/s', $content, $matches)) {
            return [];
        }

        $data = [];
        foreach (preg_split('/\R/', $matches[1]) as $line) {
            if (! str_contains($line, ':')) {
                continue;
            }
            [$key, $value] = explode(':', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\n\r\0\x0B\"");
            if ($key !== '') {
                $data[$key] = $value;
            }
        }

        return $data;
    }

    protected function stripFrontmatter(string $content): string
    {
        return trim((string) preg_replace('/^---\s*\R.*?\R---\s*\R/s', '', $content, 1));
    }
}
