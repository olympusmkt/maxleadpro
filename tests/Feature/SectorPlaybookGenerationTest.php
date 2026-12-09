<?php

namespace Tests\Feature;

use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Services\Ai\MediaGenerationService;
use App\Services\TemplateGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectorPlaybookGenerationTest extends TestCase
{
    use RefreshDatabase;

    protected function lead(string $niche): Lead
    {
        return Lead::create([
            'name' => 'Almeida Advocacia',
            'niche' => $niche,
            'search_query' => 'teste',
            'place_id' => 'playbook-'.uniqid(),
        ]);
    }

    public function test_native_and_cinematic_copy_follow_the_sector_playbook(): void
    {
        $lead = $this->lead('Advocacia de família');
        $service = app(TemplateGeneratorService::class);

        foreach (['template-base', 'template-corporate', 'template-cinematic'] as $template) {
            $copy = $service->generateCopyData($lead, [
                'url' => 'https://almeida.adv.br',
                'brand_name' => 'Almeida Advocacia',
                'h1' => [],
                'h2' => [],
                'h3' => [],
                'paragraphs' => [],
                'images' => [],
                'colors' => [],
            ], $template);

            $this->assertSame('advogado', $copy['SECTOR_SLUG'], $template);
            $this->assertSame('advocacia', $copy['SECTOR_PLAYBOOK_SLUG'], $template);
            $this->assertSame('Áreas de Atuação', $copy['SERVICOS_TAG'], $template);
            $this->assertSame('Áreas de Atuação', $copy['SERVICOS_TITULO'], $template);
            $this->assertSame('#1E3A5F', strtoupper((string) $copy['PRIMARY_COLOR']), $template);
            $this->assertStringContainsString('primeira consulta', $copy['FAQ_1_PERGUNTA'], $template);
            $this->assertNotEmpty($copy['SECTOR_IMAGE_STYLE'], $template);
            $this->assertContains('#1E3A5F', $copy['SECTOR_PALETTE'], $template);
            $this->assertNotEmpty($copy['SECTOR_SECTIONS'], $template);
            $this->assertSame('serif', $copy['SECTOR_TYPOGRAPHY'], $template);
            $this->assertStringContainsString('Playfair', $copy['SECTOR_FONT_HEADING'], $template);
            $this->assertSame('Áreas de Atuação', $copy['MENU_1'], $template);
            $this->assertNotEmpty($copy['PROCESSO_PASSO_1_TITULO'], $template);
            $this->assertSame('', $copy['REGISTRO_PROFISSIONAL'], $template);
            $this->assertSame('', $copy['DEPOIMENTO_1_TEXTO'], $template);
            $this->assertSame('Atendimento', $copy['HERO_BADGE_TITULO'], $template);

            if (in_array($template, ['template-base', 'template-corporate'], true)) {
                $html = view('gerador-template.'.$template, [
                    'copyData' => $copy,
                    'copy' => $copy,
                    'lead' => $lead,
                ])->render();

                $this->assertStringContainsString('Fraunces', $html, $template);
                $this->assertStringContainsString('Relato e triagem sigilosa', $html, $template);
                $this->assertStringContainsString('faq-item', $html, $template);
                $this->assertStringContainsString('Áreas de Atuação', $html, $template);
                $this->assertStringNotContainsString('Quem contrata, recomenda', $html, $template);
            }

            if ($template === 'template-cinematic') {
                $copy['REGISTRO_PROFISSIONAL'] = 'OAB/SP 123.456';
                $html = view('gerador-template.template-cinematic', [
                    'copyData' => $copy,
                    'copy' => $copy,
                    'lead' => $lead,
                ])->render();

                $this->assertStringContainsString('--acento: #1E3A5F', $html);
                $this->assertStringContainsString('Áreas de Atuação', $html);
                $this->assertStringContainsString('faq-item', $html);
                $this->assertStringContainsString('Como funciona a primeira consulta?', $html);
                $this->assertStringContainsString('OAB/SP 123.456', $html);
            }
        }
    }

    public function test_each_sector_has_the_full_blueprint_fields(): void
    {
        $sectors = [
            'Advocacia' => 'advocacia',
            'Clínica odontológica' => 'odontologia',
            'Harmonização facial' => 'estetica',
            'Psicóloga' => 'psicologia',
            'Cardiologista' => 'saude',
            'Salão de beleza' => 'beleza',
            'Arquiteta' => 'arquitetura',
            'Imobiliária' => 'imoveis',
            'Fisioterapeuta' => 'fisioterapia',
            'Nutricionista' => 'nutricao',
            'Clínica veterinária' => 'veterinaria',
            'Escritório de contabilidade' => 'contabilidade',
            'Construtora' => 'construcao',
            'Escola de idiomas' => 'educacao',
        ];

        $service = app(TemplateGeneratorService::class);

        foreach ($sectors as $niche => $slug) {
            $lead = $this->lead($niche);
            $copy = $service->generateCopyData($lead, [
                'url' => 'https://exemplo.com.br',
                'brand_name' => 'Exemplo',
                'h1' => [], 'h2' => [], 'h3' => [], 'paragraphs' => [], 'images' => [], 'colors' => [],
            ], 'template-base');

            $this->assertSame($slug, $copy['SECTOR_PLAYBOOK_SLUG'], $niche);
            $this->assertNotEmpty($copy['SECTOR_CONVERSION_GOAL'], $niche);
            $this->assertNotEmpty($copy['SECTOR_COMPLIANCE'], $niche);
            $this->assertNotEmpty($copy['SECTOR_CTA_PRIMARY'], $niche);
            $this->assertNotEmpty($copy['SECTOR_PHOTO_SLOTS'], $niche);
            $this->assertNotEmpty($copy['PROCESSO_PASSO_1_TITULO'], $niche);
            $this->assertNotEmpty($copy['FAQ_4_PERGUNTA'], $niche);
            $this->assertContains($copy['SECTOR_TYPOGRAPHY'], ['serif', 'sans'], $niche);
        }
    }

    public function test_generation_without_a_playbook_keeps_the_template_defaults(): void    {
        $lead = $this->lead('Piscinas e spas');

        $copy = app(TemplateGeneratorService::class)->generateCopyData($lead, [
            'url' => 'https://piscinas.com.br',
            'brand_name' => 'Piscinas Spa',
            'h1' => [], 'h2' => [], 'h3' => [], 'paragraphs' => [], 'images' => [], 'colors' => [],
        ], 'template-base');

        $this->assertNull($copy['SECTOR_PLAYBOOK_SLUG']);
        $this->assertSame('Nossas Soluções', $copy['SERVICOS_TAG']);
        $this->assertSame('', $copy['SECTOR_IMAGE_STYLE']);
        $this->assertSame([], $copy['SECTOR_PALETTE']);
        $this->assertSame('Perguntas Frequentes', $copy['FAQ_TITULO']);
    }

    public function test_media_queue_appends_sector_art_direction_to_prompts(): void
    {
        $lead = $this->lead('Clínica odontológica');
        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Sorriso'],
            'status' => 'published',
        ]);

        $jobs = app(MediaGenerationService::class)->queue([
            [
                'kind' => 'image',
                'target_key' => 'HERO_IMAGE',
                'prompt' => 'Bright dental clinic, no text.',
                'aspect' => '16:9',
            ],
            [
                'kind' => 'video',
                'target_key' => 'VIDEO_HERO',
                'prompt' => 'Single continuous shot of a dental clinic.',
                'aspect' => '16:9',
            ],
        ], [
            'page_id' => $page->id,
            'profile' => 'economy',
            'niche' => 'Clínica odontológica',
        ]);

        $this->assertCount(2, $jobs);
        foreach ($jobs as $job) {
            $this->assertStringContainsString('Sector mood:', $job->prompt);
            $this->assertStringContainsString('Color palette: #0EA5E9', $job->prompt);
            $this->assertStringContainsString('no text, no letters, no logo', $job->prompt);
        }
    }
}
