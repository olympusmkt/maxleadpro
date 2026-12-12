<?php

namespace App\Http\Controllers;

use App\Models\GeneratedPage;
use App\Models\MediaAsset;
use App\Services\SectorLibraryService;
use App\Services\TemplateGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class ImageLibraryController extends Controller
{
    public function __construct(protected TemplateGeneratorService $templates) {}

    public function index(Request $request)
    {
        if (! file_exists(public_path('storage'))) {
            try {
                Artisan::call('storage:link');
            } catch (Throwable $e) {
                // keep going; uploads still work via /storage fallback
            }
        }

        $sectorCatalog = collect(SectorLibraryService::catalog());
        $tab = in_array($request->query('tab'), ['sectors', 'bank', 'pages'], true) ? $request->query('tab') : 'sectors';

        $selectedSector = (string) $request->query('sector', '');
        if ($selectedSector === '' || ! $sectorCatalog->contains(fn ($sector) => $sector['slug'] === $selectedSector)) {
            $selectedSector = (string) ($sectorCatalog->firstWhere('image_count', '>', 0)['slug'] ?? $sectorCatalog->first()['slug'] ?? 'generico');
        }

        $sectorData = $sectorCatalog->firstWhere('slug', $selectedSector) ?? [
            'slug' => $selectedSector,
            'label' => Str::headline(str_replace('-', ' ', $selectedSector)),
            'accent' => '#C8794A',
            'icon' => 'fa-image',
            'image_count' => 0,
            'uploaded_count' => 0,
            'has_uploads' => false,
        ];

        $sectorImages = SectorLibraryService::imagesFor($selectedSector);
        $sectorSources = [];
        foreach (['hero', 'sobre', 'servicos', 'cta'] as $variant) {
            $url = $sectorImages[$variant] ?? null;
            $sectorSources[$variant] = $url
                ? (str_starts_with($url, '/storage/') ? 'uploaded' : 'native')
                : 'fallback';
        }

        $mediaAssets = MediaAsset::orderByDesc('id')->get();
        $categories = $mediaAssets->pluck('category')->filter()->unique()->sort()->values();
        $pages = GeneratedPage::with('lead')->orderByDesc('updated_at')->get();

        $selectedPage = null;
        if ($request->filled('page')) {
            $selectedPage = GeneratedPage::with('lead')->find((int) $request->query('page'));
        }
        if (! $selectedPage && $pages->isNotEmpty()) {
            $selectedPage = $pages->first();
        }

        $pagePayload = $selectedPage ? $this->pagePayload($selectedPage, $mediaAssets) : null;

        $stats = [
            'sectors' => $sectorCatalog->count(),
            'sector_images' => $sectorCatalog->sum('image_count'),
            'uploaded' => $sectorCatalog->sum('uploaded_count'),
            'bank' => $mediaAssets->count(),
            'pages' => $pages->count(),
        ];

        return view('admin.image-library', compact(
            'sectorCatalog',
            'selectedSector',
            'sectorData',
            'sectorImages',
            'sectorSources',
            'mediaAssets',
            'categories',
            'pages',
            'selectedPage',
            'pagePayload',
            'stats',
            'tab'
        ));
    }

    public function uploadSector(Request $request)
    {
        abort_unless($request->user()?->isSuperAdmin(), 403, 'Somente super-administradores podem alterar o acervo global de setores.');

        $validated = $request->validate([
            'sector' => ['required', 'string', 'max:120'],
            'variant' => ['required', Rule::in(['hero', 'sobre', 'servicos', 'cta'])],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:6144'],
            'apply' => ['nullable', 'boolean'],
        ]);

        $sector = $this->sanitizeSlug($validated['sector']);
        if ($sector === '') {
            return $this->respond($request, 'error', 'Setor inválido.', 422);
        }

        try {
            $directory = storage_path('app/public/images/setores');
            File::ensureDirectoryExists($directory);

            // Remove variantes antigas para não haver duas extensões concorrendo.
            foreach (['jpg', 'jpeg', 'png', 'webp', 'avif'] as $extension) {
                $old = "{$directory}/{$sector}-{$validated['variant']}.{$extension}";
                if (is_file($old)) {
                    @unlink($old);
                }
            }

            $extension = strtolower($request->file('image')->getClientOriginalExtension() ?: 'jpg');
            $extension = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'avif'], true) ? $extension : 'jpg';
            $filename = "{$sector}-{$validated['variant']}.{$extension}";
            $request->file('image')->move($directory, $filename);

            SectorLibraryService::flushAssetCache();

            $applied = $request->boolean('apply') ? $this->applySectorToPages($sector) : 0;

            return $this->respond($request, 'success', 'Imagem enviada com sucesso.'.($applied > 0 ? " Aplicada em {$applied} página(s) do setor." : ''), 200, [
                'url' => "/storage/images/setores/{$filename}",
                'source' => 'uploaded',
                'applied' => $applied,
            ]);
        } catch (Throwable $e) {
            return $this->respond($request, 'error', 'Falha ao enviar imagem: '.$e->getMessage(), 422);
        }
    }

    public function deleteSector(Request $request)
    {
        abort_unless($request->user()?->isSuperAdmin(), 403, 'Somente super-administradores podem remover imagens do acervo global de setores.');

        $validated = $request->validate([
            'sector' => ['required', 'string', 'max:120'],
            'variant' => ['required', Rule::in(['hero', 'sobre', 'servicos', 'cta'])],
        ]);

        $sector = $this->sanitizeSlug($validated['sector']);
        foreach (['jpg', 'jpeg', 'png', 'webp', 'avif'] as $extension) {
            $file = storage_path("app/public/images/setores/{$sector}-{$validated['variant']}.{$extension}");
            if (is_file($file)) {
                @unlink($file);
            }
        }

        SectorLibraryService::flushAssetCache();

        return $this->respond($request, 'success', 'Upload removido. O setor volta a usar a imagem padrão.');
    }

    public function applySector(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'sector' => ['required', 'string', 'max:120'],
        ]);

        $sector = $this->sanitizeSlug($validated['sector']);
        $count = $this->applySectorToPages($sector);

        return $this->respond($request, 'success', "Imagens do setor aplicadas em {$count} página(s).", 200, ['applied' => $count]);
    }

    public function uploadBank(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'name' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
        ]);

        try {
            $file = $request->file('image');
            $path = $file->store('images/biblioteca', 'public');
            $absolute = storage_path('app/public/'.$path);
            $dimensions = @getimagesize($absolute) ?: [0, 0];

            $asset = MediaAsset::create([
                'name' => trim((string) ($validated['name'] ?? '')) ?: Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)),
                'category' => trim((string) ($validated['category'] ?? '')) ?: 'Geral',
                'path' => $path,
                'url' => '/storage/'.ltrim($path, '/'),
                'mime' => $file->getClientMimeType(),
                'size' => $file->getSize() ?: 0,
                'width' => $dimensions[0] ?: null,
                'height' => $dimensions[1] ?: null,
                'uploaded_by' => $request->user()?->id,
            ]);

            return $this->respond($request, 'success', 'Imagem adicionada à biblioteca geral.', 200, [
                'asset' => [
                    'id' => $asset->id,
                    'name' => $asset->name,
                    'category' => $asset->category,
                    'url' => $asset->url,
                ],
            ]);
        } catch (Throwable $e) {
            return $this->respond($request, 'error', 'Falha ao enviar imagem: '.$e->getMessage(), 422);
        }
    }

    public function deleteBank(Request $request, MediaAsset $asset)
    {
        $this->ensureAdmin($request);

        try {
            if ($asset->path && Storage::disk('public')->exists($asset->path)) {
                Storage::disk('public')->delete($asset->path);
            }
            $asset->delete();

            return $this->respond($request, 'success', 'Imagem removida da biblioteca.');
        } catch (Throwable $e) {
            return $this->respond($request, 'error', 'Falha ao remover imagem: '.$e->getMessage(), 422);
        }
    }

    public function pageImages(GeneratedPage $page)
    {
        $page->loadMissing('lead');

        return response()->json([
            'status' => 'success',
            'page' => $this->pagePayload($page),
        ]);
    }

    public function uploadClient(Request $request, GeneratedPage $page)
    {
        $this->ensureAdmin($request);

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:6144'],
        ]);

        try {
            $path = $request->file('image')->store('images/clientes/'.$page->id, 'public');

            return $this->respond($request, 'success', 'Imagem enviada para esta página.', 200, [
                'url' => '/storage/'.ltrim($path, '/'),
            ]);
        } catch (Throwable $e) {
            return $this->respond($request, 'error', 'Falha ao enviar imagem: '.$e->getMessage(), 422);
        }
    }

    public function updatePage(Request $request, GeneratedPage $page)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'hero' => ['nullable', 'string', 'max:1000'],
            'about' => ['nullable', 'string', 'max:1000'],
            'services' => ['nullable', 'string', 'max:1000'],
            'gallery' => ['nullable', 'array', 'max:12'],
            'gallery.*' => ['string', 'max:1000'],
        ]);

        try {
            $copy = $page->copy_data ?? [];
            $scraped = array_values(array_filter($copy['scraped_images'] ?? []));

            $hero = $this->safeImageUrl($validated['hero'] ?? null);
            $about = $this->safeImageUrl($validated['about'] ?? null);
            $services = $this->safeImageUrl($validated['services'] ?? null);
            $gallery = [];
            foreach (($validated['gallery'] ?? []) as $url) {
                $safe = $this->safeImageUrl($url);
                if ($safe) {
                    $gallery[] = $safe;
                }
            }

            if ($hero) {
                $copy['HERO_IMAGE'] = $hero;
            }
            if ($about) {
                $copy['ABOUT_IMAGE'] = $about;
            }
            if ($services) {
                $copy['SERVICES_IMAGE'] = $services;
            }
            $copy['GALLERY_IMAGES'] = array_values(array_unique($gallery));

            $mainImages = array_values(array_filter([$copy['HERO_IMAGE'] ?? null, $copy['ABOUT_IMAGE'] ?? null, $copy['SERVICES_IMAGE'] ?? null]));
            $sectorCount = count(array_filter($mainImages, fn ($url) => str_starts_with($url, '/images/setores/') || str_starts_with($url, '/storage/images/setores/')));
            $clientCount = count(array_filter($mainImages, fn ($url) => in_array($url, $scraped, true)));

            if ($sectorCount === count($mainImages) && $mainImages !== []) {
                $copy['IMAGE_SOURCE'] = 'sector';
                $copy['CLIENT_IMAGES_COUNT'] = 0;
            } elseif ($clientCount === count($mainImages) && $mainImages !== []) {
                $copy['IMAGE_SOURCE'] = 'client';
                $copy['CLIENT_IMAGES_COUNT'] = $clientCount;
            } else {
                $copy['IMAGE_SOURCE'] = 'manual';
                $copy['CLIENT_IMAGES_COUNT'] = count($gallery);
            }

            $page->copy_data = $copy;
            $page->save();

            return $this->respond($request, 'success', 'Imagens da página atualizadas com sucesso.', 200, [
                'preview_url' => route('admin.page-generator.preview', $page->id),
                'source' => $copy['IMAGE_SOURCE'],
            ]);
        } catch (Throwable $e) {
            return $this->respond($request, 'error', 'Falha ao salvar imagens: '.$e->getMessage(), 422);
        }
    }

    protected function pagePayload(GeneratedPage $page, $mediaAssets = null): array
    {
        $page->loadMissing('lead');
        $copy = $page->copy_data ?? [];
        $sectorSlug = SectorLibraryService::slug($page->lead?->niche);
        $sectorImages = SectorLibraryService::imagesFor($page->lead?->niche);
        $assets = $mediaAssets ?? MediaAsset::orderByDesc('id')->get();

        return [
            'id' => $page->id,
            'lead' => $page->lead?->name ?? 'Lead #'.$page->lead_id,
            'niche' => $page->lead?->niche ?? 'Geral',
            'template' => $page->template_name,
            'sector_slug' => $sectorSlug,
            'sector_label' => SectorLibraryService::resolve($page->lead?->niche)['label'],
            'hero' => $copy['HERO_IMAGE'] ?? null,
            'about' => $copy['ABOUT_IMAGE'] ?? null,
            'services' => $copy['SERVICES_IMAGE'] ?? null,
            'gallery' => array_values($copy['GALLERY_IMAGES'] ?? []),
            'image_source' => $copy['IMAGE_SOURCE'] ?? ((str_starts_with((string) ($copy['HERO_IMAGE'] ?? ''), '/images/setores/') || str_starts_with((string) ($copy['HERO_IMAGE'] ?? ''), '/storage/images/setores/')) ? 'sector' : 'client'),
            'scraped_images' => array_values(array_filter($copy['scraped_images'] ?? [])),
            'sector_images' => array_values(array_filter($sectorImages)),
            'bank_images' => $assets->map(fn ($asset) => [
                'id' => $asset->id,
                'name' => $asset->name,
                'category' => $asset->category,
                'url' => $asset->url,
            ])->values(),
            'preview_url' => route('admin.page-generator.preview', $page->id),
            'refresh_url' => route('admin.page-generator.refresh-client-images', $page->id),
            'update_url' => route('admin.images.pages.update', $page->id),
            'upload_url' => route('admin.images.pages.upload', $page->id),
        ];
    }

    protected function applySectorToPages(string $sector): int
    {
        $count = 0;

        GeneratedPage::with('lead')->orderBy('id')->chunk(50, function ($pages) use ($sector, &$count) {
            foreach ($pages as $page) {
                if (! $page->lead) {
                    continue;
                }
                if (SectorLibraryService::slug($page->lead->niche) !== $sector) {
                    continue;
                }

                $copy = $this->templates->applySectorImagesToCopy($page->copy_data ?? [], $page->lead->niche);
                $page->copy_data = $copy;
                $page->save();
                $count++;
            }
        });

        return $count;
    }

    protected function safeImageUrl(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }
        if (str_starts_with($url, '/storage/') || str_starts_with($url, '/images/')) {
            return $url;
        }
        if (preg_match('~^https?://~i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }

        return null;
    }

    protected function sanitizeSlug(string $value): string
    {
        return preg_replace('/[^a-z0-9\-]/', '', strtolower(trim($value))) ?? '';
    }

    protected function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Somente administradores podem gerenciar a biblioteca de imagens.');
    }

    protected function respond(Request $request, string $status, string $message, int $code = 200, array $extra = [])
    {
        if ($request->expectsJson()) {
            return response()->json(array_merge(['status' => $status, 'message' => $message], $extra), $code);
        }

        return redirect()->back()->with($status === 'success' ? 'success' : 'error', $message);
    }
}
