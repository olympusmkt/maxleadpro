<?php

namespace Tests\Unit;

use App\Services\Ai\MediaProfileService;
use Tests\TestCase;

class MediaProfileServiceTest extends TestCase
{
    public function test_economy_uses_local_video_and_cheap_images(): void
    {
        $service = new MediaProfileService;
        $profile = $service->profile('economy');

        $this->assertSame('local', $profile['video_mode']);
        $this->assertSame('black-forest-labs/flux-3-image-klein', $profile['image_model']);
        $this->assertSame(0.0, $service->videoCost('local', null, '1080p', 5));
    }

    public function test_estimate_stays_within_default_budget_for_a_kit(): void
    {
        $service = new MediaProfileService;
        $items = [
            ['kind' => 'image', 'target_key' => 'HERO_IMAGE', 'prompt' => 'hero'],
            ['kind' => 'image', 'target_key' => 'ABOUT_IMAGE', 'prompt' => 'about'],
            ['kind' => 'image', 'target_key' => 'SERVICES_IMAGE', 'prompt' => 'services'],
            ['kind' => 'image', 'target_key' => 'CTA_IMAGE', 'prompt' => 'cta'],
            ['kind' => 'video', 'target_key' => 'VIDEO_HERO', 'prompt' => 'video'],
        ];

        $economy = $service->estimate($items, 'economy');
        $this->assertTrue($economy['within_budget'], 'Total: R$ '.$economy['total_brl']);
        $this->assertSame(0.0, $economy['lines'][4]['estimated_cost_usd']);

        $ai = $service->estimate($items, 'ai_economy');
        $this->assertGreaterThan($economy['total_brl'], $ai['total_brl']);
        $this->assertFalse($ai['within_budget']);

        $premium = $service->estimate($items, 'premium');
        $this->assertGreaterThan($ai['total_brl'], $premium['total_brl']);
    }

    public function test_only_three_profiles_are_exposed(): void
    {
        $service = new MediaProfileService;
        $options = collect($service->options([]))->pluck('key');

        $this->assertEqualsCanonicalizing(['economy', 'ai_economy', 'premium'], $options->all());
    }
}
