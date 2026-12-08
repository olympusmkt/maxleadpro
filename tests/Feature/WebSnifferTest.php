<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Services\TemplateGeneratorService;
use App\Services\WebSnifferService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebSnifferTest extends TestCase
{
    public function test_sniffer_extracts_best_client_images_and_skips_icons(): void
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <title>Clínica Exemplo</title>
    <meta property="og:image" content="https://example.com/og-large.jpg">
</head>
<body>
    <img src="https://example.com/img/logo.png" alt="Logo da clínica">
    <img src="https://example.com/img/iconWhatsapp.png" alt="WhatsApp">
    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="https://example.com/img/team-lazy.jpg" alt="Equipe">
    <img src="https://cdn.example.com/photo-768x823.jpg" alt="Doutora">
    <img src="https://static.wixstatic.com/media/abc/v1/fill/w_96,h_56,al_c/logo.png" alt="Wix">
    <picture>
        <source srcset="https://example.com/img/hero-600.webp 600w, https://example.com/img/hero-1200.webp 1200w">
        <img src="https://example.com/img/hero-600.webp" alt="Hero da clínica">
    </picture>
    <div style="background-image: url('https://example.com/img/bg-consultorio.jpg')"></div>
    <style>
        .hero-section { background-image: url('/img/style-bg.jpg'); }
        @font-face { font-family: X; src: url('/fonts/x.woff2'); }
    </style>
</body>
</html>
HTML;

        Http::fake([
            'https://example.com*' => Http::response($html, 200),
            '*' => Http::response('', 200),
        ]);

        $data = app(WebSnifferService::class)->sniff('https://example.com');
        $images = implode(' ', $data['images']);

        $this->assertStringContainsString('og-large.jpg', $images);
        $this->assertStringContainsString('team-lazy.jpg', $images);
        $this->assertStringContainsString('photo-768x823.jpg', $images);
        $this->assertStringContainsString('hero-1200.webp', $images);
        $this->assertStringContainsString('bg-consultorio.jpg', $images);
        $this->assertStringContainsString('style-bg.jpg', $images);
        $this->assertStringNotContainsString('x.woff2', $images);

        $this->assertStringNotContainsString('logo.png', $images);
        $this->assertStringNotContainsString('iconWhatsapp', $images);
        $this->assertStringNotContainsString('w_96,h_56', $images);
        $this->assertStringNotContainsString('hero-600.webp', $images);
    }

    public function test_image_selection_prioritizes_client_images_and_marks_source(): void
    {
        $service = app(TemplateGeneratorService::class);
        $lead = new Lead(['name' => 'Clínica Exemplo', 'niche' => 'Odontologia']);

        $scraped = [
            'images' => [
                'https://client.com/logo.png',
                'https://client.com/hero-1200.jpg',
                'https://client.com/equipe-900x600.jpg',
                'https://client.com/servico-800x600.jpg',
            ],
            'hero_image' => 'https://client.com/hero-1200.jpg',
            'logo_url' => 'https://client.com/logo.png',
            'colors' => ['#0D9488'],
        ];

        $copy = $service->applyClientImagesToCopy([
            'HERO_IMAGE' => '/images/setores/medico-hero.jpg',
            'ABOUT_IMAGE' => '/images/setores/medico-sobre.jpg',
            'SERVICES_IMAGE' => '/images/setores/medico-servicos.jpg',
            'GALLERY_IMAGES' => [],
        ], $lead, $scraped);

        $this->assertSame('https://client.com/hero-1200.jpg', $copy['HERO_IMAGE']);
        $this->assertSame('https://client.com/equipe-900x600.jpg', $copy['ABOUT_IMAGE']);
        $this->assertSame('https://client.com/servico-800x600.jpg', $copy['SERVICES_IMAGE']);
        $this->assertSame('client', $copy['IMAGE_SOURCE']);
        $this->assertSame(3, $copy['CLIENT_IMAGES_COUNT']);
        $this->assertTrue($service->isUsableImage('https://client.com/hero-1200.jpg'));
        $this->assertFalse($service->isUsableImage('https://static.wixstatic.com/media/abc/v1/fill/w_96,h_56,al_c/logo.png'));
        $this->assertFalse($service->isUsableImage('https://client.com/iconWhatsapp.png'));
    }
}
