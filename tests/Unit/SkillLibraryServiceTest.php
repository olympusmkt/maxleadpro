<?php

namespace Tests\Unit;

use App\Services\Ai\SkillLibraryService;
use Tests\TestCase;

class SkillLibraryServiceTest extends TestCase
{
    public function test_catalog_lists_the_cinematographic_skills(): void
    {
        $service = new SkillLibraryService;
        $catalog = collect($service->catalog());
        $ids = $catalog->pluck('id');

        $this->assertTrue($service->exists());
        $this->assertGreaterThanOrEqual(13, $catalog->count());
        $this->assertContains('site-cinematografico', $ids);
        $this->assertContains('site-imagens', $ids);
        $this->assertContains('site-videos-cinematograficos', $ids);
        $this->assertContains('scroll-craft', $ids);
        $this->assertContains('motionsites-web-builder', $ids);
        $this->assertContains('cinematic-scrub-landing', $ids);
        $this->assertSame('Skills externas', $catalog->firstWhere('id', 'scroll-craft')['group']);
        $this->assertSame('https://github.com/nateherkai/scroll-craft', $catalog->firstWhere('id', 'scroll-craft')['origin']);
        $this->assertTrue($catalog->firstWhere('id', 'site-cinematografico')['can_generate_media']);
    }

    public function test_external_skills_load_their_instructions(): void
    {
        $service = new SkillLibraryService;

        $scroll = $service->load(['scroll-craft']);
        $this->assertStringContainsString('scroll-craft', $scroll);
        $this->assertStringContainsString('REFERÊNCIA:', $scroll);

        $motion = $service->load(['motionsites-web-builder']);
        $this->assertStringContainsString('MotionSites', $motion);

        $cinematic = $service->load(['cinematic-scrub-landing']);
        $this->assertStringContainsString('Cinematic Scrub', $cinematic);
    }

    public function test_load_includes_skill_instructions_and_references(): void
    {
        $service = new SkillLibraryService;
        $content = $service->load(['site-cinematografico']);

        $this->assertStringContainsString('Cinematográfico', $content);
        $this->assertStringContainsString('REFERÊNCIA:', $content);
        $this->assertStringContainsString('dolly', mb_strtolower($content));
    }

    public function test_system_prompt_lists_external_skills_with_precedence_note(): void
    {
        $prompt = app(\App\Services\Ai\AiStudioService::class)->systemPrompt();

        $this->assertStringContainsString('scroll-craft', $prompt);
        $this->assertStringContainsString('motionsites-web-builder', $prompt);
        $this->assertStringContainsString('cinematic-scrub-landing', $prompt);
        $this->assertStringContainsString('Skills marcadas como externas', $prompt);
    }

    public function test_media_targets_and_prompt_catalog_are_normalized(): void
    {
        $service = new SkillLibraryService;

        $targets = collect($service->mediaTargetOptions())->keyBy('key');
        $this->assertTrue($targets->has('HERO_IMAGE'));
        $this->assertSame('video', $targets['VIDEO_HERO']['kind'] ?? null);
        $this->assertStringContainsString('site-copy', $service->catalogForPrompt());
        $this->assertStringContainsString('scroll-craft', $service->catalogForPrompt());
        $this->assertStringContainsString('cinematic-scrub-landing', $service->catalogForPrompt());
    }

    public function test_resolve_accepts_paths_and_rejects_unknown_ids(): void
    {
        $service = new SkillLibraryService;

        $this->assertCount(1, $service->resolve(['site-copy/SKILL.md']));
        $this->assertCount(0, $service->resolve(['nao-existe']));
        $this->assertNull($service->readRelative('../../.env'));
    }
}
