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
        'scraped_images',
        'scraped_colors',
        'sector_images',
        'SECTOR_SLUG',
        'SECTOR_LABEL',
        'SECTOR_ACCENT',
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
                'description' => $template->description ?: 'Template salvo a partir de uma página aprovada.',
                'accent' => $template->accent ?: '#7C5CFF',
                'surface' => $template->surface ?: '#0B0F1A',
                'icon' => $template->icon ?: 'fa-layer-group',
                'custom' => true,
                'base_template' => $template->base_template,
                'created_by' => $template->created_by,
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
        $builtIns = TemplateGeneratorService::builtInTemplates();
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

        $blueprint = [];
        if (($data['include_copy'] ?? true)) {
            $blueprint = $this->extractBlueprint($page->copy_data ?? [], $page->lead);
        }

        $template = CustomTemplate::create([
            'slug' => $slug,
            'name' => $name,
            'category' => trim((string) ($data['category'] ?? '')) ?: ($baseMeta['category'] ?? 'Template Salvo'),
            'badge' => trim((string) ($data['badge'] ?? '')) ?: 'Aprovado',
            'description' => trim((string) ($data['description'] ?? ''))
                ?: 'Template aprovado a partir de '.($page->lead->name ?? 'uma página').'.',
            'accent' => $this->validColor($data['accent'] ?? null) ?: ($baseMeta['accent'] ?? '#7C5CFF'),
            'surface' => $this->validColor($data['surface'] ?? null) ?: ($baseMeta['surface'] ?? '#0B0F1A'),
            'icon' => trim((string) ($data['icon'] ?? '')) ?: ($baseMeta['icon'] ?? 'fa-layer-group'),
            'base_template' => $baseTemplate,
            'blade_path' => $relativeBlade,
            'default_copy' => $blueprint ?: null,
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

        $path = resource_path('views/gerador-template/'.$baseTemplate.'.blade.php');

        return is_file($path) ? $path : null;
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'template';
        $slug = $base;
        $i = 2;

        while (CustomTemplate::withoutGlobalScopes()->where('slug', $slug)->exists()) {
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
