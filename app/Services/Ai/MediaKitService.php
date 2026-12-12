<?php

namespace App\Services\Ai;

use App\Models\GeneratedPage;
use App\Models\MediaKit;
use App\Services\SectorLibraryService;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Kits de mídia por setor/estilo: gerar uma vez, revisar e reutilizar em
 * todas as páginas do mesmo setor. Evita custo de API por página.
 */
class MediaKitService
{
    public const MEDIA_KEYS = [
        'HERO_IMAGE' => 'MEDIA_HERO_IMAGE',
        'ABOUT_IMAGE' => 'MEDIA_ABOUT_IMAGE',
        'SERVICES_IMAGE' => 'MEDIA_SERVICES_IMAGE',
        'CTA_IMAGE' => 'MEDIA_CTA_IMAGE',
        'GALLERY_IMAGES' => 'MEDIA_GALLERY_IMAGES',
        'VIDEO_HERO_URL' => 'MEDIA_HERO_VIDEO_URL',
        'VIDEO_HERO_POSTER' => 'MEDIA_HERO_POSTER',
    ];

    public function sectorFor(GeneratedPage $page): string
    {
        $page->loadMissing('lead');
        $copy = is_array($page->copy_data) ? $page->copy_data : [];
        $playbookSlug = Str::slug((string) ($copy['SECTOR_PLAYBOOK_SLUG'] ?? ''));
        if ($playbookSlug !== '') {
            return $playbookSlug;
        }

        return SectorLibraryService::slug($page->lead?->niche ?? 'generico');
    }

    public function styleFor(GeneratedPage $page): string
    {
        $copy = $page->copy_data ?? [];
        $style = $copy['MEDIA_STYLE'] ?? 'default';

        return Str::slug((string) $style) ?: 'default';
    }

    public function forPage(GeneratedPage $page): ?MediaKit
    {
        return $this->find($this->sectorFor($page), $this->styleFor($page));
    }

    public function find(string $sector, string $style = 'default'): ?MediaKit
    {
        return MediaKit::query()
            ->where('sector_slug', $sector)
            ->where('style_key', $style)
            ->where('status', 'approved')
            ->orderByDesc('approved_at')
            ->first();
    }

    /**
     * Aplica o kit na página e devolve as mudanças.
     *
     * @return array<int, array<string, mixed>>
     */
    public function apply(MediaKit $kit, GeneratedPage $page, bool $preserveClientImages = true): array
    {
        $copy = $page->copy_data ?? [];
        $slots = $kit->slots ?? [];
        $changes = [];
        $scraped = array_values(array_filter((array) ($copy['scraped_images'] ?? [])));
        $isClient = ($copy['IMAGE_SOURCE'] ?? '') === 'client' || ! empty($scraped);
        $preservedClientSlots = false;

        foreach (self::MEDIA_KEYS as $legacy => $canonical) {
            $value = $slots[$legacy] ?? $slots[$canonical] ?? null;
            if ($value === null || $value === '' || $value === []) {
                continue;
            }

            $current = $copy[$legacy] ?? null;

            // Logo e fotos reais do time/ambiente do cliente não são sobrescritas
            // pelo kit de setor. O hero pode ser trocado (upgrade cinematográfico).
            $protectedSlot = $preserveClientImages
                && $isClient
                && in_array($legacy, ['ABOUT_IMAGE', 'SERVICES_IMAGE', 'CTA_IMAGE'], true)
                && (empty($scraped) || (is_string($current) && in_array($current, $scraped, true)));

            if ($protectedSlot) {
                $preservedClientSlots = true;
                continue;
            }

            if ($legacy === 'GALLERY_IMAGES' && $preserveClientImages && is_array($current)) {
                $clientGallery = array_values(array_intersect($current, $scraped));
                if (! empty($clientGallery)) {
                    $gallery = array_values(array_unique(array_merge($current, (array) $value)));
                    $copy['GALLERY_IMAGES'] = $gallery;
                    $copy['MEDIA_GALLERY_IMAGES'] = $gallery;
                    continue;
                }
            }

            $before = $copy[$legacy] ?? null;
            $copy[$legacy] = $value;
            $copy[$canonical] = $value;
            if ($before !== $value) {
                $changes[] = ['key' => $legacy, 'before' => $before, 'after' => $value];
            }
        }

        $frames = $slots['MEDIA_HERO_FRAMES'] ?? $slots['HERO_FRAMES'] ?? null;
        if (is_array($frames) || is_string($frames)) {
            $copy['MEDIA_HERO_FRAMES'] = $frames;
        }

        $poster = $slots['VIDEO_HERO_POSTER'] ?? $slots['MEDIA_HERO_POSTER'] ?? null;
        if ($poster) {
            $copy['VIDEO_HERO_POSTER'] = $poster;
            $copy['MEDIA_HERO_POSTER'] = $poster;
        }

        $copy['IMAGE_SOURCE'] = $preservedClientSlots ? 'client' : 'kit';
        $copy['MEDIA_SOURCE'] = 'kit';
        $copy['MEDIA_KIT_ID'] = $kit->id;
        $copy['MEDIA_KIT_SLUG'] = $kit->slug;
        $copy['MEDIA_KIT_NAME'] = $kit->name;
        $copy['MEDIA_COST_TOTAL'] = 0;

        $page->copy_data = $copy;
        $page->save();

        return $changes;
    }

    /**
     * Salva a mídia atual da página como kit reutilizável do setor.
     */
    public function saveFromPage(GeneratedPage $page, string $name, ?int $userId = null): MediaKit
    {
        $copy = $page->copy_data ?? [];
        $sector = $this->sectorFor($page);
        $style = $this->styleFor($page);

        $slots = [];
        foreach (self::MEDIA_KEYS as $legacy => $canonical) {
            $value = $copy[$canonical] ?? $copy[$legacy] ?? null;
            if ($value !== null && $value !== '' && $value !== []) {
                $slots[$legacy] = $value;
                $slots[$canonical] = $value;
            }
        }

        if (! empty($copy['MEDIA_HERO_FRAMES'])) {
            $slots['MEDIA_HERO_FRAMES'] = $copy['MEDIA_HERO_FRAMES'];
        }

        if (empty($slots['HERO_IMAGE']) && empty($slots['MEDIA_HERO_IMAGE'])) {
            throw new RuntimeException('A página não tem imagem de hero para salvar como kit.');
        }

        $slug = Str::slug($sector.'-'.$style) ?: 'kit-'.Str::random(6);

        return MediaKit::updateOrCreate(
            ['slug' => $slug],
            [
                'sector_slug' => $sector,
                'style_key' => $style,
                'name' => $name,
                'status' => 'approved',
                'slots' => $slots,
                'source' => $copy['MEDIA_SOURCE'] ?? 'ai',
                'license' => $copy['MEDIA_LICENSE'] ?? 'generated',
                'model_image' => $copy['MEDIA_MODEL_IMAGE'] ?? null,
                'model_video' => $copy['MEDIA_MODEL_VIDEO'] ?? null,
                'cost_total' => (float) ($copy['MEDIA_COST_TOTAL'] ?? 0),
                'created_by' => $userId,
                'approved_at' => now(),
            ]
        );
    }

    public function serialize(?MediaKit $kit): ?array
    {
        if (! $kit) {
            return null;
        }

        return [
            'id' => $kit->id,
            'slug' => $kit->slug,
            'name' => $kit->name,
            'sector_slug' => $kit->sector_slug,
            'style_key' => $kit->style_key,
            'status' => $kit->status,
            'slots' => $kit->slots,
            'cost_total' => $kit->cost_total,
            'approved_at' => $kit->approved_at?->toIso8601String(),
        ];
    }
}
