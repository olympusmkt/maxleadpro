<?php

namespace Tests\Feature;

use App\Services\Ai\SkillLibraryService;
use App\Services\SectorLibraryService;
use Tests\TestCase;

class SectorPlaybookTest extends TestCase
{
    public function test_sector_playbook_matches_real_niches(): void
    {
        $skills = app(SkillLibraryService::class);

        $advocacia = $skills->sectorGuide('Advocacia de família');
        $this->assertNotNull($advocacia);
        $this->assertSame('advocacia', $advocacia['slug']);
        $this->assertStringContainsString('Áreas de Atuação', implode(' ', $advocacia['secoes']));
        $this->assertSame('serif', $advocacia['tipografia']);
        $this->assertSame('Falar com Especialista', $advocacia['cta_principal']);
        $this->assertNotEmpty($advocacia['processo']);
        $this->assertNotEmpty($advocacia['diferenciais']);
        $this->assertStringContainsString('OAB', $advocacia['compliance']);

        $odonto = $skills->sectorGuide('Clínica odontológica');
        $this->assertNotNull($odonto);
        $this->assertSame('odontologia', $odonto['slug']);

        $estetica = $skills->sectorGuide('Harmonização facial');
        $this->assertSame('estetica', $estetica['slug']);

        $cardio = $skills->sectorGuide('Cardiologista');
        $this->assertSame('saude', $cardio['slug']);

        $this->assertSame('fisioterapia', $skills->sectorGuide('Consultório de fisioterapia')['slug']);
        $this->assertSame('nutricao', $skills->sectorGuide('Nutricionista')['slug']);
        $this->assertSame('veterinaria', $skills->sectorGuide('Clínica veterinária')['slug']);
        $this->assertSame('nutricao', $skills->sectorGuide('Consultório de nutrição')['slug']);
        $this->assertSame('veterinaria', $skills->sectorGuide('Consultório veterinário')['slug']);
        $this->assertSame('contabilidade', $skills->sectorGuide('Escritório de contabilidade')['slug']);
        $this->assertSame('construcao', $skills->sectorGuide('Reforma de apartamento')['slug']);
        $this->assertSame('educacao', $skills->sectorGuide('Escola de idiomas')['slug']);

        $this->assertNull($skills->sectorGuide('Piscinas e spas'));
    }

    public function test_sector_playbook_prompt_lists_the_required_sections(): void
    {
        $prompt = app(SkillLibraryService::class)->sectorGuideForPrompt('Odontologia');

        $this->assertStringContainsString('PLAYBOOK DO SETOR: Odontologia', $prompt);
        $this->assertStringContainsString('Hero', $prompt);
        $this->assertStringContainsString('CRO', $prompt);
        $this->assertStringContainsString('Compliance obrigatório', $prompt);
        $this->assertStringContainsString('Processo/etapas', $prompt);
        $this->assertStringContainsString('Slots de foto real', $prompt);
        $this->assertStringContainsString('nunca invente provas', $prompt);
    }

    public function test_new_sector_prompts_include_their_council_rules(): void
    {
        $skills = app(SkillLibraryService::class);

        $this->assertStringContainsString('CREFITO', $skills->sectorGuideForPrompt('Fisioterapia'));
        $this->assertStringContainsString('CRN', $skills->sectorGuideForPrompt('Nutricionista'));
        $this->assertStringContainsString('CRMV', $skills->sectorGuideForPrompt('Clínica veterinária'));
        $this->assertStringContainsString('CRC', $skills->sectorGuideForPrompt('Contabilidade'));
        $this->assertStringContainsString('CREA', $skills->sectorGuideForPrompt('Construtora'));
        $this->assertStringContainsString('MEC', $skills->sectorGuideForPrompt('Escola de idiomas'));
    }

    public function test_global_guidelines_cover_layout_typography_cta_and_media(): void
    {
        $prompt = app(SkillLibraryService::class)->globalGuidelinesForPrompt();

        $this->assertStringContainsString('DIRETRIZES GLOBAIS DE LANDING PAGE', $prompt);
        $this->assertStringContainsString('1200px a 1280px', $prompt);
        $this->assertStringContainsString('64px a 96px', $prompt);
        $this->assertStringContainsString('serifados', $prompt);
        $this->assertStringContainsString('WhatsApp', $prompt);
        $this->assertStringContainsString('Regra de ouro de mídia', $prompt);
    }

    public function test_ai_studio_system_prompt_includes_global_landing_page_rules(): void
    {
        $prompt = app(\App\Services\Ai\AiStudioService::class)->systemPrompt();

        $this->assertStringContainsString('DIRETRIZES GLOBAIS DE LANDING PAGE', $prompt);
        $this->assertStringContainsString('slots [FOTO]', $prompt);
        $this->assertStringContainsString('WhatsApp flutuante', $prompt);
        $this->assertStringContainsString('OAB/CRO/CRP/CRM-RQE/CAU/CRECI', $prompt);
    }

    public function test_new_sectors_have_default_images_for_all_slots(): void
    {
        foreach (['fisioterapia', 'nutricao', 'veterinaria', 'contabilidade', 'construcao', 'educacao'] as $slug) {
            foreach (['hero', 'sobre', 'servicos'] as $variant) {
                $url = SectorLibraryService::asset($slug, $variant);
                $this->assertNotNull($url, "{$slug}-{$variant}");
                $this->assertStringContainsString("/images/setores/{$slug}-{$variant}.jpg", (string) $url);
            }
        }

        $this->assertSame('/images/setores/fisioterapia-hero.jpg', SectorLibraryService::imagesFor('Fisioterapeuta')['hero']);
        $this->assertSame('/images/setores/nutricao-hero.jpg', SectorLibraryService::imagesFor('Nutricionista')['hero']);
        $this->assertSame('fisioterapia', SectorLibraryService::slug('Consultório de fisioterapia'));
        $this->assertSame('nutricao', SectorLibraryService::slug('Nutricionista'));
    }

    public function test_sector_playbook_provides_art_direction_for_openrouter_images(): void
    {
        $style = app(SkillLibraryService::class)->sectorImageStyle('Odontologia');

        $this->assertStringContainsString('Sector mood: trust, comfort and modern technology', $style);
        $this->assertStringContainsString('Color palette: #0EA5E9, #E0F2FE, #FFFFFF', $style);
        $this->assertStringContainsString('Avoid:', $style);
        $this->assertStringContainsString('no text, no letters, no logo', $style);

        $this->assertSame([], app(SkillLibraryService::class)->sectorPalette('Piscinas'));
        $this->assertSame('', app(SkillLibraryService::class)->sectorImageStyle('Piscinas'));
    }
}
