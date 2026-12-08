<?php

namespace Tests\Feature;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\MediaAsset;
use App\Models\Tenant;
use App\Models\User;
use App\Services\SectorLibraryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ImageLibraryTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        $tenant = Tenant::create(['name' => 'Agência Imagens']);
        $user = User::factory()->create(['current_tenant_id' => $tenant->id]);
        $user->tenants()->attach($tenant->id, ['role' => 'admin']);

        return $user;
    }

    public function test_image_library_page_renders_with_tabs(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $response = $this->get('/admin/images');

        $response->assertOk();
        $response->assertSee('Biblioteca de Imagens');
        $response->assertSee('Acervo por setor');
        $response->assertSee('Banco geral');
        $response->assertSee('Imagens por cliente');
    }

    public function test_sector_upload_creates_override_and_resolves_storage_url(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $sector = 'teste-upload-'.uniqid();
        $file = UploadedFile::fake()->image('hero.jpg', 1200, 1500);

        $response = $this->post('/admin/images/sector', [
            'sector' => $sector,
            'variant' => 'hero',
            'image' => $file,
            'apply' => 0,
        ], ['Accept' => 'application/json']);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');

        $path = storage_path("app/public/images/setores/{$sector}-hero.jpg");
        $this->assertFileExists($path);

        SectorLibraryService::flushAssetCache();
        $this->assertSame("/storage/images/setores/{$sector}-hero.jpg", SectorLibraryService::asset($sector, 'hero'));

        @unlink($path);
        SectorLibraryService::flushAssetCache();
    }

    public function test_bank_upload_creates_media_asset(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $file = UploadedFile::fake()->image('biblioteca.jpg', 800, 600);

        $response = $this->post('/admin/images/bank', [
            'image' => $file,
            'name' => 'Equipe teste',
            'category' => 'Escritório',
        ], ['Accept' => 'application/json']);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');

        $asset = MediaAsset::where('name', 'Equipe teste')->first();
        $this->assertNotNull($asset);
        $this->assertSame('Escritório', $asset->category);
        $this->assertFileExists(storage_path('app/public/'.$asset->path));

        @unlink(storage_path('app/public/'.$asset->path));
    }

    public function test_client_page_images_can_be_changed(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Cliente Imagem',
            'niche' => 'Odontologia',
            'search_query' => 'odontologia',
            'place_id' => 'images-1',
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => [
                'HERO_IMAGE' => '/images/setores/dentista-hero.jpg',
                'ABOUT_IMAGE' => '/images/setores/dentista-sobre.jpg',
                'SERVICES_IMAGE' => '/images/setores/dentista-servicos.jpg',
                'GALLERY_IMAGES' => [],
                'scraped_images' => ['https://client.com/hero.jpg'],
            ],
            'status' => 'published',
        ]);

        $response = $this->postJson('/admin/images/pages/'.$page->id, [
            'hero' => 'https://client.com/hero.jpg',
            'about' => '/storage/images/biblioteca/equipe.jpg',
            'services' => '/images/setores/dentista-servicos.jpg',
            'gallery' => ['https://client.com/hero.jpg', '/storage/images/biblioteca/equipe.jpg'],
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');

        $page->refresh();
        $this->assertSame('https://client.com/hero.jpg', $page->copy_data['HERO_IMAGE']);
        $this->assertSame('/storage/images/biblioteca/equipe.jpg', $page->copy_data['ABOUT_IMAGE']);
        $this->assertSame('manual', $page->copy_data['IMAGE_SOURCE']);
        $this->assertCount(2, $page->copy_data['GALLERY_IMAGES']);
    }
}
