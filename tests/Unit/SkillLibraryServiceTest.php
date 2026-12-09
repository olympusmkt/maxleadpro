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
        $this->assertGreaterThanOrEqual(10, $catalog->count());
        $this->assertContains('site-cinematografico', $ids);
        $this->assertContains('site-imagens', $ids);
        $this->assertContains('site-videos-cinematograficos', $ids);
        $this->assertTrue($catalog->firstWhere('id', 'site-cinematografico')['can_generate_media']);
    }

    public function test_load_includes_skill_instructions_and_references(): void
    {
        $service = new SkillLibraryService;
        $content = $service->load(['site-cinematografico']);

        $this->assertStringContainsString('Cinematográfico', $content);
        $this->assertStringContainsString('REFERÊNCIA:', $content);
        $this->assertStringContainsString('dolly', mb_strtolower($content));
    }

    public function test_media_targets_and_prompt_catalog_are_normalized(): void
    {
        $service = new SkillLibraryService;

        $targets = collect($service->mediaTargetOptions())->keyBy('key');
        $this->assertTrue($targets->has('HERO_IMAGE'));
        $this->assertSame('video', $targets['VIDEO_HERO']['kind'] ?? null);
        $this->assertStringContainsString('site-copy', $service->catalogForPrompt());
    }

    public function test_resolve_accepts_paths_and_rejects_unknown_ids(): void
    {
        $service = new SkillLibraryService;

        $this->assertCount(1, $service->resolve(['site-copy/SKILL.md']));
        $this->assertCount(0, $service->resolve(['nao-existe']));
        $this->assertNull($service->readRelative('../../.env'));
    }
}
