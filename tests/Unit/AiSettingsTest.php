<?php

namespace Tests\Unit;

use App\Services\Ai\AiSettings;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class AiSettingsTest extends TestCase
{
    protected ?string $backup = null;

    protected string $file;

    protected function setUp(): void
    {
        parent::setUp();
        $this->file = storage_path('app/ai/settings.json');
        @mkdir(dirname($this->file), 0777, true);
        $this->backup = is_file($this->file) ? file_get_contents($this->file) : null;
        @unlink($this->file);
    }

    protected function tearDown(): void
    {
        if ($this->backup !== null) {
            file_put_contents($this->file, $this->backup);
        } elseif (is_file($this->file)) {
            @unlink($this->file);
        }

        parent::tearDown();
    }

    public function test_only_keys_are_stored_and_chat_uses_deepseek(): void
    {
        $settings = new AiSettings;

        $settings->saveKeys([
            'deepseek_api_key' => 'sk-ds-test',
            'openrouter_api_key' => 'sk-or-test',
        ]);

        $stored = json_decode(file_get_contents($this->file), true);

        $this->assertSame('sk-ds-test', $settings->all()['api_key']);
        $this->assertSame('deepseek', $settings->all()['provider']);
        $this->assertSame('https://api.deepseek.com/v1', $settings->all()['base_url']);
        $this->assertSame('deepseek-chat', $settings->all()['model']);
        $this->assertSame('sk-or-test', $settings->media()['api_key']);

        // A interface não grava URLs/modelos.
        $this->assertArrayNotHasKey('base_url', $stored['media']);
        $this->assertArrayNotHasKey('image_model', $stored['media']);
        $this->assertArrayNotHasKey('video_model', $stored['media']);
        $this->assertArrayNotHasKey('provider', $stored);

        $masked = $settings->masked();
        $this->assertTrue($masked['keys']['deepseek']['has_key']);
        $this->assertTrue($masked['keys']['openrouter']['has_key']);
        $this->assertStringNotContainsString('sk-ds-test', json_encode($masked));
        $this->assertStringNotContainsString('sk-or-test', json_encode($masked));
    }

    public function test_media_defaults_are_fixed_and_independent_from_chat(): void
    {
        $settings = new AiSettings;

        $settings->saveKeys([
            'deepseek_api_key' => 'sk-chat',
            'openrouter_api_key' => 'sk-media',
        ]);

        $media = $settings->media();
        $this->assertSame('sk-media', $media['api_key']);
        $this->assertSame('https://openrouter.ai/api/v1', $media['base_url']);
        $this->assertSame(AiSettings::IMAGE_MODEL, $media['image_model']);
        $this->assertSame(AiSettings::VIDEO_MODEL, $media['video_model']);
        $this->assertTrue($settings->mediaConfigured());

        // Sem chave de mídia, o chat (DeepSeek) não é reaproveitado.
        @unlink($this->file);
        config(['services.ai_media.api_key' => null, 'services.ai.keys.openrouter' => null]);
        $fresh = new AiSettings;
        $this->assertSame('', $fresh->media()['api_key']);
        $this->assertFalse($fresh->mediaConfigured());
    }

    public function test_legacy_single_key_still_works(): void
    {
        $legacy = [
            'provider' => 'deepseek',
            'model' => 'deepseek-chat',
            'base_url' => 'https://api.deepseek.com/v1',
            'api_key' => 'enc:'.Crypt::encryptString('sk-legacy'),
        ];
        file_put_contents($this->file, json_encode($legacy));

        $settings = new AiSettings;
        $this->assertSame('sk-legacy', $settings->all()['api_key']);
        $this->assertSame('sk-legacy', $settings->keyFor('deepseek'));
    }
}
