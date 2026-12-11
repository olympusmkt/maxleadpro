<?php

namespace App\Services;

use App\Models\CustomTemplate;
use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Templates salvos pelo operador a partir de páginas aprovadas.
 *
 * O Blade do template fica em storage/app/templates (volume persistente no
 * Docker) e os metadados/copy aprovada ficam no banco. Novas páginas usam o
 * layout salvo + a copy aprovada, mas com identidade, contatos, cores de
 * imagem e imagens do novo lead.
 */
class TemplateLibraryService
{
    /**
     * Chaves que NUNCA são herdadas do template: pertencem ao novo lead.
     */
    public const DYNAMIC_KEYS = [
        'TEMPLATE_NAME',
        'NOME_EMPRESA',
        'NICHO_EMPRESA',
        'URL_EMPRESA',
        'META_DESCRIPTION',
        'META_KEYWORDS',
        'TELEFONE',
        'EMAIL',
        'ENDERECO',
        'CNPJ',
        'REGISTRO_PROFISSIONAL',
        'WHATSAPP_LINK',
        'INSTAGRAM_LINK',
        'FACEBOOK_LINK',
        'LINKEDIN_LINK',
        'MAPS_LINK',
        'LOGO_URL',
        'HERO_IMAGE',
        'ABOUT_IMAGE',
        'SERVICES_IMAGE',
        'GALLERY_IMAGES',
        'VIDEO_HERO_URL',
        'VIDEO_HERO_POSTER',
        'CTA_IMAGE',
        'MEDIA_HERO_IMAGE',
        'MEDIA_ABOUT_IMAGE',
        'MEDIA_SERVICES_IMAGE',
        'MEDIA_CTA_IMAGE',
        'MEDIA_GALLERY_IMAGES',
        'MEDIA_HERO_VIDEO_URL',
        'MEDIA_HERO_POSTER',
        'MEDIA_HERO_FRAMES',
        'MEDIA_KIT_ID',
        'MEDIA_COST_TOTAL',
        'MEDIA_FRAMES_TOTAL',
        'MEDIA_SOURCE',
        'MEDIA_PROFILE',
        'MEDIA_MODEL_IMAGE',
        'MEDIA_MODEL_VIDEO',
        'scraped_images',
        'scraped_colors',
        'sector_images',
        'SECTOR_SLUG',
        'SECTOR_LABEL',
        'SECTOR_ACCENT',
        'IMAGE_SOURCE',
        'CLIENT_IMAGES_COUNT',
        'HERO_BADGE_TITULO',
        'HERO_BADGE_SUBTITULO',
        'METRIC_1_VAL',
        'METRIC_1_LBL',
        'STATIC_EXPORT_URL',
        'SOURCE_WORKSPACE',
        'SOURCE_SITE',
    ];

    public const PLACEHOLDER_BRAND = '{{NOME_EMPRESA}}';

    public const PLACEHOLDER_NICHE = '{{NICHO_EMPRESA}}';

    public const PLACEHOLDER_PHONE = '{{TELEFONE}}';

    public const PLACEHOLDER_EMAIL = '{{EMAIL}}';

    public const PLACEHOLDER_ADDRESS = '{{ENDERECO}}';

    public function customTemplates(): Collection
    {
        try {
            return CustomTemplate::query()->orderBy('name')->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Catálogo no mesmo formato de TemplateGeneratorService::getAvailableTemplates().
     */
    public function catalog(): array
    {
        $catalog = [];

        foreach ($this->customTemplates() as $template) {
            $catalog[$template->slug] = [
                'slug' => $template->slug,
                'name' => $template->name,
                'category' => $template->category ?: 'Template Salvo',
                'badge' => $template->badge ?: 'Aprovado',
                'tier' => 'custom',
                'tier_label' => 'Personalizados',
                'description' => $template->description ?: 'Template salvo a partir de uma página aprovada.',
                'accent' => $template->accent ?: '#C8794A',
                'surface' => $template->surface ?: '#0B0F1A',
                'icon' => $template->icon ?: 'fa-layer-group',
                'custom' => true,
                'base_template' => $template->base_template,
                'skill_id' => $template->skill_id,
                'created_by' => $template->created_by,
                'custom_variables' => $template->custom_variables ?? [],
                'custom_variables_count' => count($template->custom_variables ?? []),
            ];
        }

        return $catalog;
    }

    public function find(?string $slug): ?CustomTemplate
    {
        if (! is_string($slug) || $slug === '') {
            return null;
        }

        try {
            return CustomTemplate::where('slug', $slug)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function isCustom(?string $slug): bool
    {
        return $this->find($slug) !== null;
    }

    public function bladePath(?string $slug): ?string
    {
        $template = $this->find($slug);
        if (! $template) {
            return null;
        }

        $relative = ltrim(str_replace('\\', '/', $template->blade_path), '/');
        if (str_contains($relative, '..')) {
            return null;
        }

        $absolute = storage_path('app/'.$relative);

        return is_file($absolute) ? $absolute : null;
    }

    public function blueprint(?string $slug): array
    {
        $template = $this->find($slug);
        $copy = $template?->default_copy;

        return is_array($copy) ? $copy : [];
    }

    public function inUse(string $slug): bool
    {
        return GeneratedPage::where('template_name', $slug)->exists();
    }

    /**
     * Salva a página aprovada como um novo template reutilizável.
     */
    public function saveFromPage(GeneratedPage $page, array $data, ?User $user = null): CustomTemplate
    {
        $page->loadMissing('lead');

        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            throw new RuntimeException('Informe um nome para o novo template.');
        }

        $baseTemplate = (string) ($data['base_template'] ?? $page->template_name);
        $builtIns = TemplateGeneratorService::getAvailableTemplates();
        $baseMeta = $builtIns[$baseTemplate] ?? ($this->catalog()[$baseTemplate] ?? null);

        if (! $baseMeta) {
            $baseTemplate = 'template-base';
            $baseMeta = $builtIns[$baseTemplate];
        }

        $slug = $this->uniqueSlug($name);

        $source = $this->sourceBladeFor($baseTemplate);
        if (! $source || ! is_file($source)) {
            $source = resource_path('views/gerador-template/template-base.blade.php');
        }
        if (! is_file($source)) {
            throw new RuntimeException('Não foi possível localizar o Blade do template base.');
        }

        $relativeBlade = 'templates/'.$slug.'.blade.php';
        $absoluteBlade = storage_path('app/'.$relativeBlade);
        File::ensureDirectoryExists(dirname($absoluteBlade));
        File::put($absoluteBlade, File::get($source));
        $bladeContent = File::get($absoluteBlade);

        $blueprint = [];
        if ($data['include_copy'] ?? true) {
            $blueprint = $this->extractBlueprint($page->copy_data ?? [], $page->lead);
        }

        // Mapeia variáveis novas introduzidas pelo prompt/template e garante
        // que os defaults do Blade entrem na copy aprovada.
        $customVariables = $this->extractCustomVariables($bladeContent, $blueprint);
        foreach ($customVariables as $key => $meta) {
            if (! array_key_exists($key, $blueprint) && ($meta['default'] ?? '') !== '') {
                $blueprint[$key] = $meta['default'];
            }
        }

        $template = CustomTemplate::create([
            'slug' => $slug,
            'name' => $name,
            'category' => trim((string) ($data['category'] ?? '')) ?: ($baseMeta['category'] ?? 'Template Salvo'),
            'badge' => trim((string) ($data['badge'] ?? '')) ?: 'Aprovado',
            'description' => trim((string) ($data['description'] ?? ''))
                ?: 'Template aprovado a partir de '.($page->lead->name ?? 'uma página').'.',
            'accent' => $this->validColor($data['accent'] ?? null) ?: ($baseMeta['accent'] ?? '#C8794A'),
            'surface' => $this->validColor($data['surface'] ?? null) ?: ($baseMeta['surface'] ?? '#0B0F1A'),
            'icon' => trim((string) ($data['icon'] ?? '')) ?: ($baseMeta['icon'] ?? 'fa-layer-group'),
            'base_template' => $baseTemplate,
            'skill_id' => $baseMeta['skill'] ?? $baseMeta['skill_id'] ?? null,
            'blade_path' => $relativeBlade,
            'default_copy' => $blueprint ?: null,
            'custom_variables' => $customVariables ?: null,
            'created_by' => $user?->id,
        ]);

        // Opcionalmente a própria página passa a usar o template salvo, o que
        // garante que edições de layout fiquem persistentes e isoladas.
        if (($data['use_on_page'] ?? false)) {
            $copy = $page->copy_data ?? [];
            $copy['TEMPLATE_NAME'] = $template->slug;
            $page->copy_data = $copy;
            $page->template_name = $template->slug;
            $page->save();
        }

        return $template;
    }

    public function delete(CustomTemplate $template): void
    {
        if ($this->inUse($template->slug)) {
            throw new RuntimeException('Este template está em uso por páginas geradas. Remova ou troque essas páginas antes de excluir.');
        }

        $path = $this->bladePath($template->slug);
        if ($path && is_file($path)) {
            File::delete($path);
        }

        $template->delete();
    }

    /**
     * Cria uma variação editável de um template salvo (sem gastar prompt).
     */
    public function duplicate(CustomTemplate $template, string $name, ?User $user = null): CustomTemplate
    {
        $slug = $this->uniqueSlug($name);
        $source = $this->bladePath($template->slug);

        if (! $source) {
            throw new RuntimeException('O Blade deste template não foi encontrado.');
        }

        $relativeBlade = 'templates/'.$slug.'.blade.php';
        $absoluteBlade = storage_path('app/'.$relativeBlade);
        File::ensureDirectoryExists(dirname($absoluteBlade));
        File::put($absoluteBlade, File::get($source));

        return CustomTemplate::create([
            'slug' => $slug,
            'name' => $name,
            'category' => $template->category,
            'badge' => $template->badge ?: 'Personalizado',
            'description' => $template->description,
            'accent' => $template->accent,
            'surface' => $template->surface,
            'icon' => $template->icon,
            'base_template' => $template->base_template,
            'skill_id' => $template->skill_id,
            'blade_path' => $relativeBlade,
            'default_copy' => $template->default_copy,
            'custom_variables' => $template->custom_variables,
            'created_by' => $user?->id,
        ]);
    }

    /**
     * Cria uma variação editável a partir de um template nativo ou salvo,
     * preservando o modelo original no catálogo.
     */
    public function variationFromTemplate(string $sourceSlug, string $name, ?User $user = null): CustomTemplate
    {
        $name = trim($name);
        if ($name === '') {
            throw new RuntimeException('Informe um nome para a variação.');
        }

        $catalog = TemplateGeneratorService::getAvailableTemplates();
        $meta = $catalog[$sourceSlug] ?? null;
        if (! $meta) {
            throw new RuntimeException('Modelo de origem não encontrado: '.$sourceSlug);
        }

        $source = $this->sourceBladeFor($sourceSlug);
        if (! $source || ! is_file($source)) {
            throw new RuntimeException('O Blade do modelo de origem não foi encontrado.');
        }

        $slug = $this->uniqueSlug($name);
        $relativeBlade = 'templates/'.$slug.'.blade.php';
        $absoluteBlade = storage_path('app/'.$relativeBlade);
        File::ensureDirectoryExists(dirname($absoluteBlade));
        File::put($absoluteBlade, File::get($source));

        $bladeContent = File::get($absoluteBlade);
        $customVariables = $this->extractCustomVariables($bladeContent, []);

        return CustomTemplate::create([
            'slug' => $slug,
            'name' => $name,
            'category' => $meta['category'] ?? 'Variação',
            'badge' => 'Variação IA',
            'description' => 'Variação de '.($meta['name'] ?? $sourceSlug).' criada no AI Studio.',
            'accent' => $meta['accent'] ?? '#C8794A',
            'surface' => $meta['surface'] ?? '#0B0907',
            'icon' => $meta['icon'] ?? 'fa-layer-group',
            'base_template' => $sourceSlug,
            'skill_id' => $meta['skill'] ?? $meta['skill_id'] ?? null,
            'blade_path' => $relativeBlade,
            'default_copy' => null,
            'custom_variables' => $customVariables ?: null,
            'created_by' => $user?->id,
        ]);
    }

    /**
     * Cria um novo template salvo a partir de um Blade completo (gerado pela
     * IA ou materializado de uma skill), sem tocar no modelo de origem.
     */
    public function createFromBlade(string $name, string $blade, array $meta = [], ?string $skillId = null, ?User $user = null): CustomTemplate
    {
        $name = trim($name);
        if ($name === '') {
            throw new RuntimeException('Informe um nome para o novo template.');
        }

        if (trim($blade) === '') {
            throw new RuntimeException('O Blade do novo template está vazio.');
        }

        $slug = $this->uniqueSlug($name);
        $relativeBlade = 'templates/'.$slug.'.blade.php';
        $absoluteBlade = storage_path('app/'.$relativeBlade);
        File::ensureDirectoryExists(dirname($absoluteBlade));
        File::put($absoluteBlade, $blade);

        $customVariables = $this->extractCustomVariables($blade, []);

        return CustomTemplate::create([
            'slug' => $slug,
            'name' => $name,
            'category' => trim((string) ($meta['category'] ?? '')) ?: 'Template gerado pela IA',
            'badge' => trim((string) ($meta['badge'] ?? '')) ?: 'IA',
            'description' => trim((string) ($meta['description'] ?? '')) ?: 'Template criado no AI Studio.',
            'accent' => $this->validColor($meta['accent'] ?? null) ?: '#C8794A',
            'surface' => $this->validColor($meta['surface'] ?? null) ?: '#0B0907',
            'icon' => trim((string) ($meta['icon'] ?? '')) ?: 'fa-wand-sparkles',
            'base_template' => trim((string) ($meta['base_template'] ?? '')) ?: 'template-base',
            'skill_id' => $skillId ?: ($meta['skill_id'] ?? null),
            'blade_path' => $relativeBlade,
            'default_copy' => null,
            'custom_variables' => $customVariables ?: null,
            'created_by' => $user?->id,
        ]);
    }

    /**
     * Variáveis personalizadas de um template salvo. Se ainda não foram
     * mapeadas, faz o parse do Blade e persiste o resultado.
     *
     * @return array<string, array{key:string,label:string,type:string,default:string}>
     */
    public function customVariablesFor(CustomTemplate $template): array
    {
        if (is_array($template->custom_variables) && ! empty($template->custom_variables)) {
            return $template->custom_variables;
        }

        $path = $this->bladePath($template->slug);
        if (! $path) {
            return [];
        }

        $variables = $this->extractCustomVariables(File::get($path), $template->default_copy ?? []);
        if (! empty($variables)) {
            $template->custom_variables = $variables;
            $template->saveQuietly();
        }

        return $variables;
    }

    /**
     * Encontra no Blade as variáveis que não fazem parte do schema padrão.
     * Ex.: TRACKING_TAG, EXPERIENCIA_TITULO, etc. introduzidas por prompt.
     *
     * @return array<string, array{key:string,label:string,type:string,default:string}>
     */
    public function extractCustomVariables(string $blade, array $blueprint = []): array
    {
        $known = $this->standardKeys();

        preg_match_all('/\$c\s*\[\s*[\'"]([A-Z0-9_]+)[\'"]\s*\]/u', $blade, $matches);
        $used = array_values(array_unique($matches[1] ?? []));
        $variables = [];

        foreach ($used as $key) {
            if (isset($known[$key]) || in_array($key, self::DYNAMIC_KEYS, true)) {
                continue;
            }

            $default = $blueprint[$key] ?? $this->extractBladeDefault($blade, $key);
            $variables[$key] = [
                'key' => $key,
                'label' => Str::headline(str_replace('_', ' ', mb_strtolower($key))),
                'type' => $this->guessVariableType($key),
                'default' => is_scalar($default) ? (string) $default : '',
            ];
        }

        // Também mapeia chaves novas que existem na copy aprovada mas não
        // aparecem no Blade (ex.: campos usados por JS/condicionais).
        foreach ($blueprint as $key => $value) {
            if (isset($known[$key]) || in_array($key, self::DYNAMIC_KEYS, true) || isset($variables[$key])) {
                continue;
            }
            if (! is_string($key) || ! preg_match('/^[A-Z0-9_]+$/', $key)) {
                continue;
            }
            $variables[$key] = [
                'key' => $key,
                'label' => Str::headline(str_replace('_', ' ', mb_strtolower($key))),
                'type' => $this->guessVariableType($key),
                'default' => is_scalar($value) ? (string) $value : '',
            ];
        }

        ksort($variables);

        return $variables;
    }

    /**
     * Chaves que já fazem parte do contrato padrão de copy dos templates.
     *
     * @return array<string, bool>
     */
    protected function standardKeys(): array
    {
        $keys = [];

        foreach (TemplateGeneratorService::getEditableSchema() as $group) {
            foreach (array_keys($group) as $key) {
                $keys[$key] = true;
            }
        }

        foreach (self::DYNAMIC_KEYS as $key) {
            $keys[$key] = true;
        }

        foreach ([
            'TEMPLATE_NAME', 'NOME_EMPRESA', 'NICHO_EMPRESA', 'URL_EMPRESA',
            'META_DESCRIPTION', 'META_KEYWORDS', 'TELEFONE', 'EMAIL', 'ENDERECO',
            'CNPJ', 'REGISTRO_PROFISSIONAL', 'WHATSAPP_LINK', 'INSTAGRAM_LINK',
            'FACEBOOK_LINK', 'LINKEDIN_LINK', 'MAPS_LINK', 'PRIMARY_COLOR',
            'SECONDARY_COLOR', 'PRIMARY_CONTRAST', 'HERO_TAG', 'HERO_TITULO',
            'HERO_SUBTITULO', 'HERO_PARAGRAFO', 'HERO_BTN_1', 'HERO_BTN_2',
            'HERO_BADGE_TITULO', 'HERO_BADGE_SUBTITULO', 'SOBRE_TAG', 'SOBRE_TITULO',
            'CARGO_ESPECIALIDADE', 'SOBRE_PARAGRAFO', 'SOBRE_PARAGRAFO_2',
            'BENEFICIO_EXTRA', 'SERVICOS_TAG', 'SERVICOS_TITULO', 'SERVICOS_SUBTITULO',
            'DIFERENCIAIS_TAG', 'DIFERENCIAIS_TITULO', 'DIFERENCIAIS_SUBTITULO',
            'CTA_INTERMEDIARIA_TITULO', 'CTA_INTERMEDIARIA_TEXTO', 'PREMIUM_TAG',
            'PREMIUM_TITULO', 'PREMIUM_PARAGRAFO_1', 'PREMIUM_PARAGRAFO_2',
            'PREMIUM_BTN_TEXTO', 'DEPOIMENTOS_TAG', 'DEPOIMENTOS_TITULO',
            'FAQ_TITULO', 'FAQ_SUBTITULO', 'CTA_FINAL_TITULO', 'CTA_FINAL_SUBTITULO',
            'CTA_FINAL_BTN', 'FOOTER_SOBRE', 'STATIC_EXPORT_URL', 'SOURCE_WORKSPACE',
            'SOURCE_SITE',
        ] as $key) {
            $keys[$key] = true;
        }

        foreach (['SERVICO_CARD', 'DIFERENCIAL', 'BENEFICIO', 'METRIC', 'FAQ', 'DEPOIMENTO', 'MARQUEE', 'MENU', 'PLANO'] as $prefix) {
            $max = match ($prefix) {
                'SERVICO_CARD' => 6,
                'DIFERENCIAL', 'BENEFICIO', 'METRIC', 'FAQ' => 4,
                'DEPOIMENTO' => 3,
                'MARQUEE' => 6,
                'MENU' => 4,
                'PLANO' => 3,
                default => 0,
            };

            for ($i = 1; $i <= $max; $i++) {
                $keys["{$prefix}_{$i}_TITULO"] = true;
                $keys["{$prefix}_{$i}_TEXTO"] = true;
                $keys["{$prefix}_{$i}_VAL"] = true;
                $keys["{$prefix}_{$i}_LBL"] = true;
                $keys["{$prefix}_{$i}_PERGUNTA"] = true;
                $keys["{$prefix}_{$i}_RESPOSTA"] = true;
                $keys["{$prefix}_{$i}_NOME"] = true;
                $keys["{$prefix}_{$i}_TIPO"] = true;
                $keys["{$prefix}_{$i}"] = true;
            }
        }

        return $keys;
    }

    protected function extractBladeDefault(string $blade, string $key): string
    {
        $pattern = '/\$c\s*\[\s*[\'"]'.preg_quote($key, '/').'[\'"]\s*\]\s*\?\?\s*([\'"])(.*?)\1/su';

        if (preg_match($pattern, $blade, $matches)) {
            return (string) ($matches[2] ?? '');
        }

        return '';
    }

    protected function guessVariableType(string $key): string
    {
        return match (true) {
            str_contains($key, 'COLOR') => 'color',
            str_contains($key, 'URL'), str_contains($key, 'IMAGE'), str_contains($key, 'LINK') => 'url',
            str_contains($key, 'TEXTO'), str_contains($key, 'PARAGRAFO'), str_contains($key, 'DESCRICAO'), str_contains($key, 'SUBTITULO') => 'textarea',
            default => 'text',
        };
    }

    /**
     * Aplica a copy aprovada do template sobre a copy gerada para o novo lead,
     * mantendo identidade, contatos, imagens e setor do lead atual.
     */
    public function applyBlueprint(array $generated, array $blueprint, Lead $lead, string $templateSlug): array
    {
        if (empty($blueprint)) {
            $generated['TEMPLATE_NAME'] = $templateSlug;

            return $generated;
        }

        $replacements = [
            self::PLACEHOLDER_BRAND => (string) $lead->name,
            self::PLACEHOLDER_NICHE => (string) ($lead->niche ?: 'Serviços Especializados'),
            self::PLACEHOLDER_PHONE => (string) ($lead->phone ?? ''),
            self::PLACEHOLDER_EMAIL => (string) ($lead->email ?? ''),
            self::PLACEHOLDER_ADDRESS => (string) ($lead->address ?? ''),
        ];

        $hydrated = $this->walkStrings($blueprint, function (string $value) use ($replacements): string {
            return str_replace(array_keys($replacements), array_values($replacements), $value);
        });

        $merged = array_merge($generated, $hydrated);
        $merged['TEMPLATE_NAME'] = $templateSlug;

        return $merged;
    }

    /**
     * Extrai a copy aprovada removendo dados do cliente e trocando o nome do
     * cliente/nicho por placeholders reutilizáveis.
     */
    public function extractBlueprint(array $copy, ?Lead $lead): array
    {
        $filtered = [];
        foreach ($copy as $key => $value) {
            if (in_array($key, self::DYNAMIC_KEYS, true)) {
                continue;
            }
            if (is_array($value) && in_array($key, ['scraped_images', 'scraped_colors', 'sector_images', 'GALLERY_IMAGES'], true)) {
                continue;
            }
            $filtered[$key] = $value;
        }

        if (! $lead) {
            return $filtered;
        }

        $replacements = [];
        foreach ([
            self::PLACEHOLDER_BRAND => (string) $lead->name,
            self::PLACEHOLDER_NICHE => (string) $lead->niche,
            self::PLACEHOLDER_PHONE => (string) $lead->phone,
            self::PLACEHOLDER_EMAIL => (string) $lead->email,
            self::PLACEHOLDER_ADDRESS => (string) $lead->address,
        ] as $placeholder => $search) {
            if ($search !== '') {
                $replacements[$search] = $placeholder;
            }
        }

        return $this->walkStrings($filtered, function (string $value) use ($replacements): string {
            return $replacements === []
                ? $value
                : str_replace(array_keys($replacements), array_values($replacements), $value);
        });
    }

    protected function sourceBladeFor(string $baseTemplate): ?string
    {
        if ($this->isCustom($baseTemplate)) {
            return $this->bladePath($baseTemplate);
        }

        try {
            $skillModel = app(\App\Services\Ai\SkillModelLibraryService::class)->sourcePath($baseTemplate);
            if ($skillModel) {
                return $skillModel;
            }
        } catch (\Throwable $e) {
            // segue para os templates nativos
        }

        $path = resource_path('views/gerador-template/'.$baseTemplate.'.blade.php');

        return is_file($path) ? $path : null;
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'template';
        $slug = $base;
        $i = 2;

        $reserved = [];
        try {
            $reserved = array_keys(app(\App\Services\Ai\SkillModelLibraryService::class)->catalog());
        } catch (\Throwable $e) {
            $reserved = [];
        }

        while (CustomTemplate::withoutGlobalScopes()->where('slug', $slug)->exists() || in_array($slug, $reserved, true)) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    protected function validColor(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        return preg_match('/^#[0-9A-Fa-f]{6}$/', trim($value)) ? trim($value) : null;
    }

    /**
     * Percorre arrays/strings recursivamente aplicando uma transformação.
     */
    protected function walkStrings(mixed $value, callable $callback): mixed
    {
        if (is_string($value)) {
            return $callback($value);
        }

        if (is_array($value)) {
            $out = [];
            foreach ($value as $key => $item) {
                $out[$key] = $this->walkStrings($item, $callback);
            }

            return $out;
        }

        return $value;
    }
}
