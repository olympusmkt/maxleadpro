<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\File;

/**
 * Catálogo de modelos Blade nativos que pertencem a uma skill.
 *
 * Cada skill cinematográfica pode ter os seus próprios modelos de página.
 * Os arquivos ficam em resources/views/gerador-template/skill-models e o
 * vínculo skill → modelos é versionado em
 * resources/skills/cinematograficas/models.json.
 */
class SkillModelLibraryService
{
    public const MANIFEST = 'resources/skills/cinematograficas/models.json';

    public const VIEW_PREFIX = 'gerador-template.skill-models.';

    private ?array $manifestCache = null;

    public function manifestPath(): string
    {
        return base_path(self::MANIFEST);
    }

    public function exists(): bool
    {
        return File::isFile($this->manifestPath());
    }

    /**
     * Manifesto bruto, tolerante a falhas.
     */
    public function manifest(): array
    {
        if ($this->manifestCache !== null) {
            return $this->manifestCache;
        }

        $data = [];
        if ($this->exists()) {
            $decoded = json_decode((string) File::get($this->manifestPath()), true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        return $this->manifestCache = $data;
    }

    /**
     * Modelos normalizados no mesmo formato do catálogo de templates.
     *
     * @return array<string, array<string, mixed>>
     */
    public function catalog(): array
    {
        $items = [];

        foreach ($this->manifest()['models'] ?? [] as $model) {
            if (! is_array($model) || empty($model['slug'])) {
                continue;
            }

            $slug = (string) $model['slug'];
            $blade = ltrim((string) ($model['blade'] ?? 'skill-models/'.$slug.'.blade.php'), '/');
            $relative = 'resources/views/gerador-template/'.$blade;

            if (! File::isFile(base_path($relative))) {
                continue;
            }

            $tags = array_values((array) ($model['tags'] ?? []));
            $isOfficial = in_array('estilo-oficial', $tags, true) || str_starts_with($slug, 'estilo-');
            $tier = (string) ($model['tier'] ?? ($isOfficial ? 'flagship' : 'backup_v1'));
            $tierLabel = $tier === 'flagship'
                ? 'Flagship R$ 5.000+'
                : ($tier === 'basic' ? 'Linha Básica · Giro de Caixa' : 'Backup v1 · Legado');

            $items[$slug] = [
                'slug' => $slug,
                'name' => (string) ($model['name'] ?? $slug),
                'category' => (string) ($model['category'] ?? 'Modelo de skill'),
                'badge' => (string) ($model['badge'] ?? 'Skill'),
                'tier' => $tier,
                'tier_label' => $tierLabel,
                'price_tier' => (string) ($model['price_tier'] ?? ($tier === 'flagship' ? 'R$ 5.000+' : '')),
                'description' => (string) ($model['description'] ?? ''),
                'accent' => (string) ($model['accent'] ?? '#C8794A'),
                'surface' => (string) ($model['surface'] ?? '#0B0907'),
                'icon' => (string) ($model['icon'] ?? 'fa-wand-sparkles'),
                'base_template' => (string) ($model['base'] ?? 'template-base'),
                'custom' => false,
                'skill' => (string) ($model['skill'] ?? ''),
                'skill_model' => true,
                'blade' => $blade,
                'view' => self::VIEW_PREFIX.str_replace(['skill-models/', '.blade.php'], ['', ''], $blade),
                'file' => $relative,
                'style' => (string) ($model['style'] ?? 'editorial'),
                'theme' => (string) ($model['theme'] ?? 'light'),
                'font' => (string) ($model['font'] ?? 'sans'),
                'best_for' => (string) ($model['best_for'] ?? ''),
                'tags' => $tags,
            ];
        }

        return $items;
    }

    public function find(?string $slug): ?array
    {
        if (! is_string($slug) || $slug === '') {
            return null;
        }

        return $this->catalog()[$slug] ?? null;
    }

    public function isSkillModel(?string $slug): bool
    {
        return $this->find($slug) !== null;
    }

    /**
     * Modelos de uma skill específica.
     *
     * @return array<int, array<string, mixed>>
     */
    public function forSkill(?string $skillId): array
    {
        if (! is_string($skillId) || $skillId === '') {
            return [];
        }

        return array_values(array_filter(
            $this->catalog(),
            fn (array $model) => ($model['skill'] ?? '') === $skillId
        ));
    }

    /**
     * Mapa skill → lista de slugs.
     *
     * @return array<string, array<int, string>>
     */
    public function allBySkill(): array
    {
        $map = [];

        foreach ($this->catalog() as $slug => $model) {
            $skill = (string) ($model['skill'] ?? '');
            if ($skill === '') {
                continue;
            }
            $map[$skill][] = $slug;
        }

        return $map;
    }

    /**
     * Modelos agrupados por skill (para a interface).
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function groupedBySkill(): array
    {
        $groups = [];

        foreach ($this->catalog() as $model) {
            $skill = (string) ($model['skill'] ?? 'sem-skill');
            $groups[$skill][] = $model;
        }

        return $groups;
    }

    public function bladeRelative(string $slug): ?string
    {
        return $this->find($slug)['file'] ?? null;
    }

    public function viewName(string $slug): ?string
    {
        return $this->find($slug)['view'] ?? null;
    }

    public function sourcePath(string $slug): ?string
    {
        $relative = $this->bladeRelative($slug);

        if (! $relative) {
            return null;
        }

        $absolute = base_path($relative);

        return File::isFile($absolute) ? $absolute : null;
    }
}
