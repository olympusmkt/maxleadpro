<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;

/**
 * Configuração do MaxLead AI Studio.
 *
 * O chat usa SEMPRE a API do DeepSeek. O OpenRouter é usado internamente
 * apenas para imagens e vídeos. A interface configura somente as chaves;
 * URLs base e modelos são os padrões oficiais.
 *
 * storage/app/ai/settings.json:
 * {
 *   "api_key": "enc:...",                 // compatibilidade (DeepSeek)
 *   "keys": { "deepseek": "enc:...", "openrouter": "enc:..." },
 *   "media": { "provider": "openrouter", "api_key": "enc:..." }
 * }
 */
class AiSettings
{
    public const CHAT_PROVIDER = 'deepseek';

    public const CHAT_BASE_URL = 'https://api.deepseek.com/v1';

    public const CHAT_MODEL = 'deepseek-chat';

    public const MEDIA_PROVIDER = 'openrouter';

    public const MEDIA_BASE_URL = 'https://openrouter.ai/api/v1';

    public const IMAGE_MODEL = 'black-forest-labs/flux-3-image-klein';

    public const VIDEO_MODEL = 'google/veo-3.1-lite';

    public const IMAGE_RESOLUTION_HERO = '2K';

    public const IMAGE_RESOLUTION_SLOT = '1K';

    public const VIDEO_RESOLUTION = '480p';

    public const VIDEO_DURATION = 4;

    protected function file(): string
    {
        return storage_path('app/ai/settings.json');
    }

    protected function stored(): array
    {
        $file = $this->file();
        if (! File::exists($file)) {
            return [];
        }

        try {
            $data = json_decode(File::get($file), true);
        } catch (\Throwable $e) {
            return [];
        }

        return is_array($data) ? $data : [];
    }

    /**
     * Configuração do chat (DeepSeek).
     */
    public function all(): array
    {
        $config = config('services.ai', []);
        $stored = $this->stored();
        $keys = is_array($stored['keys'] ?? null) ? $stored['keys'] : [];

        $envKey = config('services.ai.keys.deepseek')
            ?: (config('services.ai.provider') === self::CHAT_PROVIDER ? ($config['api_key'] ?? null) : null);

        $rawKey = $keys[self::CHAT_PROVIDER]
            ?? ($stored['api_key'] ?? null)
            ?? $envKey;

        return [
            'provider' => self::CHAT_PROVIDER,
            'api_key' => $this->decrypt($rawKey),
            'base_url' => rtrim((string) ($config['base_url'] ?? self::CHAT_BASE_URL), '/'),
            'model' => $config['model'] ?? self::CHAT_MODEL,
            'temperature' => (float) ($config['temperature'] ?? 0.2),
            'max_tokens' => (int) ($config['max_tokens'] ?? 8000),
        ];
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function keyFor(string $provider): ?string
    {
        $stored = $this->stored();
        $keys = is_array($stored['keys'] ?? null) ? $stored['keys'] : [];

        $rawKey = $keys[$provider]
            ?? (($provider === self::CHAT_PROVIDER) ? ($stored['api_key'] ?? null) : null)
            ?? config('services.ai.keys.'.$provider)
            ?? (($provider === config('services.ai.provider')) ? config('services.ai.api_key') : null);

        $key = $this->decrypt($rawKey);

        return $key !== '' ? $key : null;
    }

    /**
     * Configuração de mídia (OpenRouter) — independente do chat.
     */
    public function media(): array
    {
        $stored = $this->stored();
        $media = is_array($stored['media'] ?? null) ? $stored['media'] : [];
        $config = (array) config('services.ai_media', []);

        $storedKey = $this->decrypt($media['api_key'] ?? null);
        $envKey = (string) ($config['api_key'] ?? '');
        $openrouterKey = (string) config('services.ai.keys.openrouter');
        $apiKey = $storedKey !== '' ? $storedKey : ($envKey !== '' ? $envKey : $openrouterKey);

        return [
            'provider' => self::MEDIA_PROVIDER,
            'base_url' => rtrim((string) ($config['base_url'] ?: self::MEDIA_BASE_URL), '/'),
            'api_key' => $apiKey,
            'image_model' => (string) ($config['image_model'] ?: self::IMAGE_MODEL),
            'video_model' => (string) ($config['video_model'] ?: self::VIDEO_MODEL),
        ];
    }

    public function isConfigured(): bool
    {
        $settings = $this->all();

        return ! empty($settings['api_key']) && ! empty($settings['model']) && ! empty($settings['base_url']);
    }

    public function mediaConfigured(): bool
    {
        return ! empty($this->media()['api_key']);
    }

    /**
     * Dados seguros para a interface (nunca devolve a chave em claro).
     */
    public function masked(): array
    {
        $chatKey = $this->keyFor(self::CHAT_PROVIDER);
        $mediaKey = $this->media()['api_key'];
        $chat = $this->all();
        $media = $this->media();

        return [
            'has_key' => $chatKey !== null,
            'key_preview' => $this->preview($chatKey),
            'configured' => $chatKey !== null && $chat['base_url'] !== '' && $chat['model'] !== '',
            'provider' => self::CHAT_PROVIDER,
            'model' => $chat['model'],
            'base_url' => $chat['base_url'],
            'temperature' => $chat['temperature'],
            'max_tokens' => $chat['max_tokens'],
            'keys' => [
                'deepseek' => [
                    'has_key' => $chatKey !== null,
                    'preview' => $this->preview($chatKey),
                ],
                'openrouter' => [
                    'has_key' => $mediaKey !== '',
                    'preview' => $this->preview($mediaKey),
                ],
            ],
            'media' => [
                'provider' => self::MEDIA_PROVIDER,
                'base_url' => $media['base_url'],
                'image_model' => $media['image_model'],
                'video_model' => $media['video_model'],
                'has_key' => $mediaKey !== '',
                'key_preview' => $this->preview($mediaKey),
                'configured' => $mediaKey !== '',
            ],
        ];
    }

    /**
     * Salva somente as chaves. Base URLs e modelos continuam nos padrões.
     */
    public function saveKeys(array $data): void
    {
        $stored = $this->stored();
        $keys = is_array($stored['keys'] ?? null) ? $stored['keys'] : [];

        $chatKey = trim((string) ($data['deepseek_api_key'] ?? ''));
        $mediaKey = trim((string) ($data['openrouter_api_key'] ?? ''));

        if ($chatKey !== '') {
            $encrypted = 'enc:'.Crypt::encryptString($chatKey);
            $keys[self::CHAT_PROVIDER] = $encrypted;
            $stored['api_key'] = $encrypted;
        }

        if ($mediaKey !== '') {
            $keys[self::MEDIA_PROVIDER] = 'enc:'.Crypt::encryptString($mediaKey);
        }

        if (! empty($data['clear_deepseek_key'])) {
            unset($keys[self::CHAT_PROVIDER], $stored['api_key']);
        }

        if (! empty($data['clear_openrouter_key'])) {
            unset($keys[self::MEDIA_PROVIDER], $stored['media']['api_key']);
        }

        if (! empty($keys)) {
            $stored['keys'] = $keys;
        }

        // O bloco de mídia guarda apenas a chave; URLs/modelos são fixos.
        $media = is_array($stored['media'] ?? null) ? $stored['media'] : [];
        $media['provider'] = self::MEDIA_PROVIDER;
        unset($media['base_url'], $media['image_model'], $media['video_model']);

        if ($mediaKey !== '') {
            $media['api_key'] = $keys[self::MEDIA_PROVIDER];
        }
        if (! empty($data['clear_openrouter_key'])) {
            unset($media['api_key']);
        }

        $stored['media'] = $media;

        // Campos antigos de provedor/modelo não são mais usados pelo chat.
        unset($stored['provider'], $stored['model'], $stored['base_url'], $stored['temperature'], $stored['max_tokens']);

        File::ensureDirectoryExists(dirname($this->file()));
        File::put($this->file(), json_encode($stored, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    protected function decrypt(mixed $value): string
    {
        if (! is_string($value) || $value === '') {
            return '';
        }

        if (! str_starts_with($value, 'enc:')) {
            return $value;
        }

        try {
            return Crypt::decryptString(substr($value, 4));
        } catch (\Throwable $e) {
            return '';
        }
    }

    protected function preview(?string $key): string
    {
        return ($key !== null && $key !== '') ? mb_substr($key, 0, 4).'••••'.mb_substr($key, -4) : '';
    }
}
