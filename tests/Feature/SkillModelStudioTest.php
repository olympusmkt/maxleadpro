<?php

namespace Tests\Feature;

use App\Models\CustomTemplate;
use App\Models\GeneratedPage;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\Ai\SkillModelLibraryService;
use App\Services\TemplateGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillModelStudioTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        $tenant = Tenant::create(['name' => 'Agência Skill']);
        $user = User::factory()->create(['current_tenant_id' => $tenant->id]);
        $user->tenants()->attach($tenant->id, ['role' => 'admin']);

        return $user;
    }

    public function test_skill_models_are_registered_in_the_template_catalog(): void
    {
        $catalog = app(SkillModelLibraryService::class)->catalog();

        $this->assertArrayHasKey('skill-lp-editorial', $catalog);
        $this->assertTrue($catalog['skill-lp-editorial']['skill_model']);
        $this->assertSame('lp-por-setor', $catalog['skill-lp-editorial']['skill']);

        $templates = TemplateGeneratorService::getAvailableTemplates();
        $this->assertArrayHasKey('skill-lp-editorial', $templates);
        $this->assertSame('lp-por-setor', $templates['skill-lp-editorial']['skill']);
        $this->assertNotEmpty(app(SkillModelLibraryService::class)->allBySkill());
    }

    public function test_skill_model_mockup_renders_with_its_skin(): void
    {
        $this->actingAs($this->adminUser());

        $this->get('/admin/page-generator/mockup/skill-lp-clinic')
            ->assertOk()
            ->assertSee('skill-model')
            ->assertSee('skill-model-skin');
    }

    public function test_generated_page_renders_a_skill_model(): void
    {
        $this->actingAs($this->adminUser());

        $lead = Lead::create([
            'name' => 'Cliente Skill LP',
            'niche' => 'Odontologia',
            'search_query' => 'odontologia',
            'place_id' => 'skill-page-'.uniqid(),
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'skill-lp-clinic',
            'copy_data' => ['HERO_TITULO' => 'Sorriso saudável'],
            'status' => 'published',
        ]);

        $this->get('/admin/page-generator/preview/'.$page->id)
            ->assertOk()
            ->assertSee('skill-model')
            ->assertSee('skill-model-skin');
    }

    public function test_admin_can_generate_a_reusable_model_from_a_skill(): void
    {
        $this->actingAs($this->adminUser());

        $response = $this->postJson('/admin/ai-studio/skills/model', [
            'source' => 'skill-lp-editorial',
            'name' => 'Modelo Teste da Skill',
            'skill' => 'lp-por-setor',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');

        $slug = $response->json('template.slug');
        $this->assertNotEmpty($slug);
        $this->assertDatabaseHas('custom_templates', [
            'slug' => $slug,
            'skill_id' => 'lp-por-setor',
        ]);
        $this->assertFileExists(storage_path('app/templates/'.$slug.'.blade.php'));

        $template = CustomTemplate::where('slug', $slug)->first();
        $path = storage_path('app/templates/'.$slug.'.blade.php');
        if (is_file($path)) {
            unlink($path);
        }
        $template?->delete();
    }

    public function test_chat_can_duplicate_the_current_model_automatically(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $lead = Lead::create([
            'name' => 'Cliente Chat Modelo',
            'niche' => 'Consultoria',
            'search_query' => 'consultoria',
            'place_id' => 'chat-modelo-'.uniqid(),
        ]);

        $page = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['HERO_TITULO' => 'Teste'],
            'status' => 'published',
        ]);

        $fake = new class extends AiClient
        {
            public function __construct() {}

            public function complete(array $messages, bool $json = true): string
            {
                return json_encode([
                    'reply' => 'Dupliquei o modelo atual e criei um novo template.',
                    'template_action' => [
                        'action' => 'duplicate',
                        'name' => 'Modelo Chat Automático',
                        'skill' => 'lp-por-setor',
                        'use_on_page' => true,
                    ],
                ], JSON_UNESCAPED_UNICODE);
            }
        };

        $this->app->instance(AiClient::class, $fake);

        $response = $this->postJson('/admin/ai-studio/chat', [
            'mode' => 'page',
            'page_id' => $page->id,
            'prompt' => 'Salve isto como um novo modelo reutilizável.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('saved_template.name', 'Modelo Chat Automático');

        $slug = $response->json('saved_template.slug');
        $this->assertNotEmpty($slug);
        $this->assertDatabaseHas('custom_templates', [
            'slug' => $slug,
            'skill_id' => 'lp-por-setor',
        ]);
        $this->assertSame($slug, $page->fresh()->template_name);

        $template = CustomTemplate::where('slug', $slug)->first();
        $path = storage_path('app/templates/'.$slug.'.blade.php');
        if (is_file($path)) {
            unlink($path);
        }
        $template?->delete();
    }

    public function test_distinct_skill_model_architectures_and_comparator_render_ok(): void
    {
        $this->actingAs($this->adminUser());

        $architectures = [
            'skill-scrub-noir' => 'MOUSE-SCRUB TIMELINE',
            'skill-scroll-atelier' => 'EXPERIÊNCIA EM CAPÍTULOS',
            'skill-artdirection-executive' => 'ÍNDICE DE SOLUÇÕES',
            'skill-copy-express' => 'Abordagem genérica',
            'skill-briefing-atelier' => 'MATRIZ DE ENTREGÁVEIS',
            'skill-lp-pricing' => 'Mais escolhido',
            'skill-lp-clinic' => 'JORNADA DO PACIENTE',
            'skill-audit-clean' => 'Pular para o conteúdo',
            'skill-publish-express' => 'PRONTO PARA ATENDER',
            'skill-responsive-clinic' => 'Mobile-First',
            'skill-images-cinematic' => 'STILL 01',
            'skill-video-gold' => 'SEQUÊNCIA EM 4 CENAS',
        ];

        foreach ($architectures as $slug => $signatureText) {
            $this->get('/admin/page-generator/mockup/'.$slug)
                ->assertOk()
                ->assertSee('skill-model')
                ->assertSee('skill-model-skin')
                ->assertSee($signatureText);
        }

        $this->get('/admin/ai-studio/models-compare')
            ->assertOk()
            ->assertSee('Showcase de Skills')
            ->assertSee('showcase-adv-editorial')
            ->assertSee('showcase-adv-cinematic')
            ->assertSee('showcase-adv-scrub')
            ->assertSee('showcase-adv-scroll')
            ->assertSee('showcase-adv-motionsites')
            ->assertSee('showcase-adv-gsap');

        $this->get('/admin/templates')
            ->assertOk()
            ->assertSee('Skills Cinematográficas')
            ->assertSee('Playbook &amp; setores', false)
            ->assertSee('Sites genéricos iniciais')
            ->assertSee('Sites cinematográficos completos')
            ->assertSee('Skills externas')
            ->assertSee('cinematic-scrub-landing')
            ->assertSee('skill-playbook-setor');
    }

    public function test_new_playbook_models_render_distinct_sections_per_sector_while_keeping_originals(): void
    {
        $this->actingAs($this->adminUser());

        $catalog = app(SkillModelLibraryService::class)->catalog();
        $this->assertGreaterThanOrEqual(22, count($catalog));
        $this->assertArrayHasKey('skill-lp-editorial', $catalog);
        $this->assertArrayHasKey('skill-playbook-setor', $catalog);
        $this->assertArrayHasKey('skill-playbook-cinematic', $catalog);
        $this->assertArrayHasKey('skill-playbook-scrub', $catalog);
        $this->assertArrayHasKey('skill-playbook-scroll', $catalog);
        $this->assertArrayHasKey('skill-playbook-motion', $catalog);
        $this->assertArrayHasKey('skill-playbook-conversion', $catalog);

        // Advocacia: funil completo (PUV -> DOR -> INFLUENCIAR DOR -> SOLUÇÃO -> AUTORIDADE -> PROVA -> FAQ -> CTA) + OAB
        $this->get('/admin/page-generator/mockup/skill-playbook-setor?sector=advocacia')
            ->assertOk()
            ->assertSee('data-sector="advocacia"', false)
            ->assertSee('data-section-type="dor"', false)
            ->assertSee('data-section-type="influenciar_dor"', false)
            ->assertSee('data-section-type="services_grid"', false)
            ->assertSee('data-section-type="about_credentials"', false)
            ->assertSee('data-section-type="faq_accordion"', false)
            ->assertSee('OAB')
            ->assertSee('Áreas de Atuação');

        // Psicologia: CRP + Dor + Influenciar a Dor + SEM depoimentos (usa ethics_trust CFP)
        $this->get('/admin/page-generator/mockup/skill-playbook-setor?sector=psicologia')
            ->assertOk()
            ->assertSee('data-sector="psicologia"', false)
            ->assertSee('data-section-type="dor"', false)
            ->assertSee('data-section-type="influenciar_dor"', false)
            ->assertSee('data-section-type="ethics_trust"', false)
            ->assertSee('CRP')
            ->assertDontSee('data-section-type="testimonials"', false);

        // Imóveis: CRECI + funil completo + Vitrine de Imóveis & Captação
        $this->get('/admin/page-generator/mockup/skill-playbook-cinematic?sector=imoveis')
            ->assertOk()
            ->assertSee('data-sector="imoveis"', false)
            ->assertSee('data-section-type="dor"', false)
            ->assertSee('data-section-type="influenciar_dor"', false)
            ->assertSee('CRECI')
            ->assertSee('Vitrine de Imóveis')
            ->assertSee('Captação de Proprietários');

        // Arquitetura: CAU + Portfólio Selecionado + Formulário de Briefing
        $this->get('/admin/page-generator/mockup/skill-playbook-scroll?sector=arquitetura')
            ->assertOk()
            ->assertSee('data-sector="arquitetura"', false)
            ->assertSee('data-section-type="dor"', false)
            ->assertSee('data-section-type="influenciar_dor"', false)
            ->assertSee('CAU')
            ->assertSee('Portfólio Selecionado')
            ->assertSee('Formulário de Briefing');

        // Mouse-Scrub + Odontologia
        $this->get('/admin/page-generator/mockup/skill-playbook-scrub?sector=odontologia')
            ->assertOk()
            ->assertSee('data-sector="odontologia"', false)
            ->assertSee('data-section-type="dor"', false)
            ->assertSee('data-section-type="influenciar_dor"', false)
            ->assertSee('CRO')
            ->assertSee('Tratamentos')
            ->assertSee('MOUSE-SCRUB TIMELINE');

        // MotionSites 3D + Estética (com camada intrínseca WhatsApp pós-dobra)
        $this->get('/admin/page-generator/mockup/skill-playbook-motion?sector=estetica')
            ->assertOk()
            ->assertSee('data-sector="estetica"', false)
            ->assertSee('MOTIONSITES 3D')
            ->assertSee('pbWaFloat');

        // Alta Conversão + Contabilidade
        $this->get('/admin/page-generator/mockup/skill-playbook-conversion?sector=contabilidade')
            ->assertOk()
            ->assertSee('data-sector="contabilidade"', false)
            ->assertSee('ALTA CONVERSÃO')
            ->assertSee('CRC')
            ->assertSee('pbWaFloat');

        // 6 páginas isoladas de Advocacia (1 por skill, incluindo GSAP)
        $advShowcases = [
            'showcase-adv-editorial' => 'SKILL: EDITORIAL CLÁSSICO',
            'showcase-adv-cinematic' => 'SKILL: SITE CINEMATOGRÁFICO',
            'showcase-adv-scrub' => 'SKILL: MOUSE-SCRUB INTERATIVO',
            'showcase-adv-scroll' => 'SKILL: SCROLL CRAFT',
            'showcase-adv-motionsites' => 'SKILL: MOTIONSITES 3D BENTO',
            'showcase-adv-gsap' => 'SKILL: GSAP 3 + SCROLLTRIGGER',
        ];

        foreach ($advShowcases as $slug => $marker) {
            $this->get('/admin/page-generator/mockup/'.$slug)
                ->assertOk()
                ->assertSee($marker)
                ->assertSee('OAB');
        }
    }

    public function test_official_styles_editorial_and_cinematografico_render_9_blocks_across_key_sectors(): void
    {
        $this->actingAs($this->adminUser());

        $catalog = app(SkillModelLibraryService::class)->catalog();
        $this->assertArrayHasKey('estilo-editorial', $catalog);
        $this->assertArrayHasKey('estilo-cinematografico', $catalog);
        $this->assertArrayHasKey('estilo-scroll-craft', $catalog);
        $this->assertArrayHasKey('estilo-mouse-scrub', $catalog);
        $this->assertArrayHasKey('estilo-motionsites', $catalog);
        $this->assertArrayHasKey('estilo-gsap', $catalog);

        // Garante que PlaybookSectionBuilder lê serviços reais do Sniffer (SERVICO_CARD_*)
        $built = app(\App\Services\Ai\PlaybookSectionBuilder::class)->build([
            'NOME_EMPRESA' => 'Escritório Teste Sniffer',
            'NICHO_EMPRESA' => 'Advocacia',
            'SERVICO_CARD_1_TITULO' => 'Contratos Internacionais Sniffed',
            'SERVICO_CARD_1_TEXTO' => 'Revisão de contratos cross-border.',
            'SERVICO_CARD_2_TITULO' => 'Arbitragem Empresarial Sniffed',
            'SERVICO_CARD_2_TEXTO' => 'Resolução estratégica de conflitos.',
            'SERVICO_CARD_3_TITULO' => 'Governança Societária Sniffed',
            'SERVICO_CARD_3_TEXTO' => 'Acordos de sócios e conselho.',
        ], 'advocacia');

        $serviceTitles = array_column($built['sections_by_etapa']['solucao']['items'] ?? [], 'title');
        $this->assertContains('Contratos Internacionais Sniffed', $serviceTitles);
        $this->assertContains('Arbitragem Empresarial Sniffed', $serviceTitles);

        $styles = [
            'estilo-editorial' => 'ESTILO EDITORIAL',
            'estilo-cinematografico' => 'ESTILO CINEMATOGRÁFICO',
            'estilo-scroll-craft' => 'ESTILO SCROLL CRAFT',
            'estilo-mouse-scrub' => 'ESTILO MOUSE-SCRUB',
            'estilo-motionsites' => 'ESTILO MOTIONSITES 3D BENTO',
            'estilo-gsap' => 'ESTILO GSAP 3 + SCROLLTRIGGER',
        ];

        foreach ($styles as $slug => $marker) {
            // 1. Advocacia: 9 blocos completos + OAB
            $this->get('/admin/page-generator/mockup/'.$slug.'?sector=advocacia')
                ->assertOk()
                ->assertSee('skill-model')
                ->assertSee('skill-model-skin')
                ->assertSee($marker)
                ->assertSee('data-sector="advocacia"', false)
                ->assertSee('data-section-type="hero"', false)
                ->assertSee('data-section-type="dor"', false)
                ->assertSee('data-section-type="influenciar_dor"', false)
                ->assertSee('data-section-type="services_grid"', false)
                ->assertSee('data-section-type="about_credentials"', false)
                ->assertSee('data-section-type="testimonials"', false)
                ->assertSee('data-section-type="faq_accordion"', false)
                ->assertSee('data-section-type="final_cta"', false)
                ->assertSee('data-section-type="footer"', false)
                ->assertSee('OAB')
                ->assertSee('pbWaFloat');

            // 2. Psicologia: 9 blocos + Ética CFP (SEM depoimentos)
            $this->get('/admin/page-generator/mockup/'.$slug.'?sector=psicologia')
                ->assertOk()
                ->assertSee('data-sector="psicologia"', false)
                ->assertSee('data-section-type="dor"', false)
                ->assertSee('data-section-type="influenciar_dor"', false)
                ->assertSee('data-section-type="ethics_trust"', false)
                ->assertSee('CRP')
                ->assertDontSee('data-section-type="testimonials"', false);

            // 3. Imóveis: 9 blocos + Vitrine de Imóveis + Captação de Proprietários + CRECI
            $this->get('/admin/page-generator/mockup/'.$slug.'?sector=imoveis')
                ->assertOk()
                ->assertSee('data-sector="imoveis"', false)
                ->assertSee('data-section-type="property_showcase"', false)
                ->assertSee('Vitrine de Imóveis')
                ->assertSee('Captação de Proprietários')
                ->assertSee('CRECI');

            // 4. Arquitetura: 9 blocos + Portfólio Selecionado + Formulário de Briefing + CAU
            $this->get('/admin/page-generator/mockup/'.$slug.'?sector=arquitetura')
                ->assertOk()
                ->assertSee('data-sector="arquitetura"', false)
                ->assertSee('data-section-type="portfolio_gallery"', false)
                ->assertSee('data-section-type="briefing_form"', false)
                ->assertSee('Portfólio Selecionado')
                ->assertSee('Formulário de Briefing')
                ->assertSee('CAU');

            // 5. Saúde: 9 blocos + Convênios + Mapa e Localização + CRM/RQE
            $this->get('/admin/page-generator/mockup/'.$slug.'?sector=saude')
                ->assertOk()
                ->assertSee('data-sector="saude"', false)
                ->assertSee('data-section-type="insurances_convenios"', false)
                ->assertSee('data-section-type="map_location"', false)
                ->assertSee('CRM');
        }

        // Vitrine Unificada (/admin/ai-studio/models-compare): 6 estilos oficiais + dropdown de setores + gaveta intacta
        $this->get('/admin/ai-studio/models-compare?sector=psicologia')
            ->assertOk()
            ->assertSee('6 Estilos Oficiais')
            ->assertSee('shSectorSelect')
            ->assertSee('estilo-editorial')
            ->assertSee('estilo-cinematografico')
            ->assertSee('estilo-scroll-craft')
            ->assertSee('estilo-mouse-scrub')
            ->assertSee('estilo-motionsites')
            ->assertSee('estilo-gsap')
            ->assertSee('Modelos anteriores mantidos intactos');

        // Biblioteca (/admin/templates): destaque dos 6 Estilos Oficiais + skills intrínsecas
        $this->get('/admin/templates')
            ->assertOk()
            ->assertSee('6 Estilos Oficiais')
            ->assertSee('Playbook 14 Setores')
            ->assertSee('Funil 9 Blocos')
            ->assertSee('estilo-editorial')
            ->assertSee('estilo-gsap');
    }

    public function test_all_six_official_styles_render_cleanly_across_all_fourteen_sectors_and_side_by_side_compare(): void
    {
        $this->actingAs($this->adminUser());

        $officialStyles = [
            'estilo-editorial',
            'estilo-cinematografico',
            'estilo-scroll-craft',
            'estilo-mouse-scrub',
            'estilo-motionsites',
            'estilo-gsap',
        ];

        $sectors = app(\App\Services\Ai\PlaybookSectionBuilder::class)->sectors();
        $this->assertCount(14, $sectors);

        foreach ($officialStyles as $styleSlug) {
            foreach ($sectors as $sector) {
                $sectorSlug = $sector['slug'];
                $response = $this->get('/admin/page-generator/mockup/'.$styleSlug.'?sector='.$sectorSlug);
                $response->assertOk()
                    ->assertSee('data-sector="'.$sectorSlug.'"', false)
                    ->assertSee('data-section-type="hero"', false)
                    ->assertSee('data-section-type="dor"', false)
                    ->assertSee('data-section-type="influenciar_dor"', false)
                    ->assertSee('data-section-type="services_grid"', false)
                    ->assertSee('data-section-type="faq_accordion"', false)
                    ->assertSee('data-section-type="footer"', false)
                    ->assertSee('pbWaFloat');

                $html = (string) $response->getContent();
                $this->assertTrue(
                    str_contains($html, 'data-section-type="final_cta"')
                    || str_contains($html, 'data-section-type="map_location"')
                    || str_contains($html, 'data-section-type="briefing_form"')
                    || str_contains($html, 'data-section-type="owner_capture"'),
                    "Closing CTA section missing for {$styleSlug} x {$sectorSlug}"
                );
            }
        }

        // Vitrine lado a lado com modos 2x, 3x, Foco 1x1 e viewport sincronizado
        $this->get('/admin/ai-studio/models-compare?cols=3&vp=mobile&sector=odontologia&styles=estilo-editorial,estilo-cinematografico,estilo-gsap')
            ->assertOk()
            ->assertSee('data-cols="3"', false)
            ->assertSee('shViewportSeg')
            ->assertSee('shColsSeg')
            ->assertSee('shStyleBar');

        // Estúdio de páginas destaca os 6 Estilos Oficiais por padrão
        $this->get('/admin/page-generator')
            ->assertOk()
            ->assertSee('6 Estilos Oficiais')
            ->assertSee('Linha Básica · Giro de Caixa')
            ->assertSee('Comparar lado a lado');
    }

    public function test_catalog_separates_flagship_5k_basic_cashflow_and_backup_v1_tiers(): void
    {
        $this->actingAs($this->adminUser());

        $catalog = TemplateGeneratorService::getAvailableTemplates();
        $tiers = TemplateGeneratorService::tiers();

        $this->assertArrayHasKey('flagship', $tiers);
        $this->assertArrayHasKey('basic', $tiers);
        $this->assertArrayHasKey('backup_v1', $tiers);

        // 6 Estilos Oficiais na prateleira Flagship R$ 5.000+
        foreach ([
            'estilo-editorial',
            'estilo-cinematografico',
            'estilo-scroll-craft',
            'estilo-mouse-scrub',
            'estilo-motionsites',
            'estilo-gsap',
        ] as $flagshipSlug) {
            $this->assertSame('flagship', $catalog[$flagshipSlug]['tier'] ?? null, "Expected flagship tier for {$flagshipSlug}");
        }

        // Templates nativos na prateleira Linha Básica · Giro de Caixa
        foreach (array_keys(TemplateGeneratorService::builtInTemplates()) as $basicSlug) {
            $this->assertSame('basic', $catalog[$basicSlug]['tier'] ?? null, "Expected basic tier for {$basicSlug}");
        }

        // Modelos legados de skill preservados em Backup v1 sem quebrar
        $this->assertSame('backup_v1', $catalog['skill-lp-editorial']['tier'] ?? null);

        // Diretórios físicos de backup v1 existem
        $this->assertDirectoryExists(resource_path('views/gerador-template/backup-v1/skill-models'));
        $this->assertDirectoryExists(resource_path('skills/cinematograficas-backup-v1'));

        // Telas do catálogo exibem claramente as duas prateleiras
        $this->get('/admin/templates')
            ->assertOk()
            ->assertSee('Flagship R$ 5.000+')
            ->assertSee('Linha Básica · Giro de Caixa');

        $this->get('/admin/ai-studio')
            ->assertOk()
            ->assertSee('Flagship R$ 5.000+')
            ->assertSee('Linha Básica · Giro');
    }

    public function test_flagship_5k_anti_generic_contract_is_wired_to_skills_and_prompts(): void
    {
        $skills = app(\App\Services\Ai\SkillLibraryService::class);

        $contract = $skills->flagshipContract();
        $this->assertNotEmpty($contract);
        $this->assertStringContainsString('Anti-2014', $contract);
        $this->assertStringContainsString('GSAP 3 + ScrollTrigger', $contract);

        $guidelines = $skills->globalGuidelinesForPrompt();
        $this->assertStringContainsString('CONTRATO FLAGSHIP R$ 5.000+ (ANTI-2014)', $guidelines);
        $this->assertStringContainsString('overflow-x: clip', $guidelines);

        $manifest = $skills->manifest();
        $this->assertSame('CONTRATO-FLAGSHIP-5K.md', $manifest['defaults']['flagship_contract'] ?? null);

        $flagshipSkillIds = [
            'lp-por-setor',
            'site-cinematografico',
            'scroll-craft',
            'cinematic-scrub-landing',
            'motionsites-web-builder',
            'gsap-animacoes',
        ];

        $byId = [];
        foreach ($manifest['skills'] ?? [] as $item) {
            $byId[$item['id']] = $item;
        }

        foreach ($flagshipSkillIds as $id) {
            $this->assertArrayHasKey($id, $byId);
            $this->assertContains('CONTRATO-FLAGSHIP-5K.md', $byId[$id]['references'] ?? [], "Missing contract ref on skill {$id}");
            $entryPath = resource_path('skills/cinematograficas/'.$byId[$id]['entry']);
            $this->assertFileExists($entryPath);
            $this->assertStringContainsString('Contrato Flagship R$ 5.000+', file_get_contents($entryPath), "Missing Flagship 5k+ contract block in {$id}");
        }
    }

    public function test_flagship_real_leads_never_invent_councils_or_leak_sniffer_copy(): void
    {
        $builder = app(\App\Services\Ai\PlaybookSectionBuilder::class);

        // "Recuperação de Crédito" contém "cao" mas NUNCA pode ser classificado como veterinaria / CRMV
        $financeBuilt = $builder->build([
            'NOME_EMPRESA' => 'LF Resolve — Consultoria Financeira',
            'NICHO_EMPRESA' => 'Consultoria Financeira & Recuperação de Crédito',
            'HERO_TITULO' => 'Recupere seu crédito com segurança',
        ]);

        $this->assertNotSame('veterinaria', $financeBuilt['sector']['slug']);
        $this->assertSame('Consultoria Financeira & Recuperação de Crédito', $financeBuilt['sector']['label']);
        $this->assertSame('', $financeBuilt['context']['council_number']);
        $this->assertStringNotContainsString('CRMV', $financeBuilt['context']['council_badge']);
        $this->assertStringNotContainsString('OAB', $financeBuilt['context']['council_badge']);

        foreach ($financeBuilt['sections'] as $sec) {
            $this->assertStringNotContainsString('Sniffer', (string) ($sec['description'] ?? ''));
            $this->assertStringNotContainsString('playbook', strtolower((string) ($sec['description'] ?? '')));
            $this->assertStringNotContainsString('Solução ·', (string) ($sec['title'] ?? ''));
        }
    }

    public function test_flagship_styles_consume_ai_studio_media_slots_and_frame_manifests(): void
    {
        $builder = app(\App\Services\Ai\PlaybookSectionBuilder::class);

        $copy = [
            'NOME_EMPRESA' => 'Clínica Flagship Mídia',
            'NICHO_EMPRESA' => 'Odontologia',
            'MEDIA_HERO_IMAGE' => '/storage/images/ai/hero-flagship.webp',
            'MEDIA_ABOUT_IMAGE' => '/storage/images/ai/about-flagship.webp',
            'MEDIA_SERVICES_IMAGE' => '/storage/images/ai/services-flagship.webp',
            'MEDIA_CTA_IMAGE' => '/storage/images/ai/cta-flagship.webp',
            'MEDIA_HERO_VIDEO_URL' => '/storage/videos/ai/hero-glide.mp4',
            'MEDIA_HERO_POSTER' => '/storage/images/ai/frames/demo/desktop/poster.webp',
            'MEDIA_HERO_FRAMES' => [
                'total' => 120,
                'desktop' => '/storage/images/ai/frames/demo/desktop/f_{n}.webp',
                'mobile' => '/storage/images/ai/frames/demo/mobile/f_{n}.webp',
                'poster' => '/storage/images/ai/frames/demo/desktop/poster.webp',
                'ext' => 'webp',
            ],
        ];

        $built = $builder->build($copy, 'odontologia');
        $ctx = $built['context'];

        $this->assertSame('/storage/images/ai/hero-flagship.webp', $ctx['hero_image']);
        $this->assertSame('/storage/images/ai/about-flagship.webp', $ctx['about_image']);
        $this->assertSame('/storage/images/ai/services-flagship.webp', $ctx['services_image']);
        $this->assertSame('/storage/images/ai/cta-flagship.webp', $ctx['cta_image']);
        $this->assertSame('/storage/videos/ai/hero-glide.mp4', $ctx['hero_video_url']);
        $this->assertCount(60, $ctx['hero_frames']);
        $this->assertSame('/storage/images/ai/frames/demo/desktop/f_0001.webp', $ctx['hero_frames'][0]);
        $this->assertSame('/storage/images/ai/frames/demo/desktop/f_0120.webp', $ctx['hero_frames'][59]);

        // Renderiza estilo-cinematografico e estilo-mouse-scrub com frames fatiados prioritários
        $cineHtml = view('gerador-template.skill-models.estilo-cinematografico', ['copyData' => $copy, 'copy' => $copy, 'forcedSector' => 'odontologia'])->render();
        $this->assertStringContainsString('data-frames-count="60"', $cineHtml);
        $this->assertStringContainsString('/storage/images/ai/frames/demo/desktop/f_0001.webp', $cineHtml);

        $scrubHtml = view('gerador-template.skill-models.estilo-mouse-scrub', ['copyData' => $copy, 'copy' => $copy, 'forcedSector' => 'odontologia'])->render();
        $this->assertStringContainsString('data-frames-count="60"', $scrubHtml);

        // Renderiza estilo-gsap e estilo-scroll-craft com vídeo hero conectado
        $gsapHtml = view('gerador-template.skill-models.estilo-gsap', ['copyData' => $copy, 'copy' => $copy, 'forcedSector' => 'odontologia'])->render();
        $this->assertStringContainsString('/storage/videos/ai/hero-glide.mp4', $gsapHtml);

        $scHtml = view('gerador-template.skill-models.estilo-scroll-craft', ['copyData' => $copy, 'copy' => $copy, 'forcedSector' => 'odontologia'])->render();
        $this->assertStringContainsString('/storage/videos/ai/hero-glide.mp4', $scHtml);

        // Verifica enriquecimento anti-borda / continuous glide no MediaGenerationService
        $mediaService = app(\App\Services\Ai\MediaGenerationService::class);
        $jobs = $mediaService->queue([
            ['kind' => 'image', 'target_key' => 'HERO_IMAGE', 'prompt' => 'Luxury dental studio interior'],
            ['kind' => 'video', 'target_key' => 'VIDEO_HERO', 'prompt' => 'Slow push into dental lounge'],
        ], [
            'template_name' => 'estilo-cinematografico',
            'niche' => 'Odontologia',
        ]);

        $this->assertCount(2, $jobs);
        $this->assertStringContainsString('seamless edge integration', strtolower($jobs[0]->prompt));
        $this->assertStringContainsString('zero hard rectangular borders', strtolower($jobs[0]->prompt));
        $this->assertStringContainsString('single continuous cinematic camera glide', strtolower($jobs[1]->prompt));
    }

    public function test_commercial_pack_and_static_html_export_differentiate_basic_and_flagship(): void
    {
        $this->actingAs($this->adminUser());

        $lead = Lead::create([
            'name' => 'Clínica Solaris',
            'niche' => 'Odontologia',
            'phone' => '(11) 98888-7777',
            'search_query' => 'odontologia',
            'place_id' => 'commercial-pack-'.uniqid(),
        ]);

        $flagshipPage = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'estilo-editorial',
            'copy_data' => ['NOME_EMPRESA' => 'Clínica Solaris', 'HERO_TITULO' => 'Sorriso de alta estética'],
            'status' => 'published',
        ]);

        $basicPage = GeneratedPage::create([
            'lead_id' => $lead->id,
            'template_name' => 'template-base',
            'copy_data' => ['NOME_EMPRESA' => 'Clínica Solaris', 'HERO_TITULO' => 'Agende sua avaliação'],
            'status' => 'published',
        ]);

        // Flagship JSON & HTML presentation
        $this->getJson('/admin/page-generator/'.$flagshipPage->id.'/commercial-pack')
            ->assertOk()
            ->assertJsonPath('pack.is_flagship', true)
            ->assertJsonPath('pack.tier.key', 'flagship')
            ->assertJsonPath('pack.suggested_range', 'R$ 5.000 a R$ 12.000');

        $this->get('/admin/page-generator/'.$flagshipPage->id.'/commercial-pack')
            ->assertOk()
            ->assertSee('Flagship R$ 5.000+')
            ->assertSee('Linha Básica · Giro de Caixa')
            ->assertSee('Clínica Solaris');

        // Basic JSON presentation
        $this->getJson('/admin/page-generator/'.$basicPage->id.'/commercial-pack')
            ->assertOk()
            ->assertJsonPath('pack.is_flagship', false)
            ->assertJsonPath('pack.tier.key', 'basic')
            ->assertJsonPath('pack.suggested_range', 'R$ 1.200 a R$ 2.500');

        // Static HTML Export
        $export = $this->get('/admin/page-generator/'.$flagshipPage->id.'/export-html');
        $export->assertOk();
        $this->assertStringContainsString('attachment; filename="clinica-solaris-flagship.html"', (string) $export->headers->get('Content-Disposition'));
        $this->assertStringContainsString('Clínica Solaris', $export->getContent());
    }
}
