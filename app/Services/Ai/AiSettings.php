<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;

/**
 * Configuração do MaxLead AI Studio.
 *
 * Precedência: arquivo salvo pela interface (storage/app/ai/settings.json)
 * sobrepõe config/services.php (que lê as variáveis de ambiente).
 */
class AiSettings
{
    public const PROVIDERS = [
        'deepseek' => [
            'label' => 'DeepSeek',
            'hint' => 'Padrão do MaxLead. URL base: https://api.deepseek.com/v1 · modelo deepseek-chat.',
            'default_base_url' => 'https://api.deepseek.com/v1',
            'default_model' => 'deepseek-chat',
        ],
        'openai' => [
            'label' => 'OpenAI / compatível',
            'hint' => 'OpenAI, OpenRouter, Groq, Mistral, Ollama, LM Studio...',
            'default_base_url' => 'https://api.openai.com/v1',
            'default_model' => 'gpt-4o-mini',
        ],
        'gemini' => [
            'label' => 'Google Gemini',
            'hint' => 'Chave do Google AI Studio (generativelanguage.googleapis.com).',
            'default_base_url' => 'https://generativelanguage.googleapis.com/v1beta',
            'default_model' => 'gemini-2.5-flash',
        ],
        'anthropic' => [
            'label' => 'Anthropic Claude',
            'hint' => 'Chave da API da Anthropic.',
            'default_base_url' => 'https://api.anthropic.com/v1',
            'default_model' => 'claude-sonnet-4-5',
        ],
    ];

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

    public function all(): array
    {
        $config = config('services.ai', []);
        $stored = $this->stored();

        $apiKey = $stored['api_key'] ?? $config['api_key'] ?? null;
        if (is_string($apiKey) && str_starts_with($apiKey, 'enc:')) {
            try {
                $apiKey = Crypt::decryptString(substr($apiKey, 4));
            } catch (\Throwable $e) {
                $apiKey = null;
            }
        }

        return [
            'provider' => $stored['provider'] ?? $config['provider'] ?? 'deepseek',
            'api_key' => $apiKey,
            'base_url' => rtrim((string) ($stored['base_url'] ?? $config['base_url'] ?? ''), '/'),
            'model' => $stored['model'] ?? $config['model'] ?? '',
            'temperature' => (float) ($stored['temperature'] ?? $config['temperature'] ?? 0.2),
            'max_tokens' => (int) ($stored['max_tokens'] ?? $config['max_tokens'] ?? 8000),
        ];
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function isConfigured(): bool
    {
        $settings = $this->all();

        return ! empty($settings['api_key']) && ! empty($settings['model']) && ! empty($settings['base_url']);
    }

    /**
     * Configuração segura para exibir na interface (chave mascarada).
     */
    public function masked(): array
    {
        $settings = $this->all();
        $key = (string) ($settings['api_key'] ?? '');

        return [
            'provider' => $settings['provider'],
            'model' => $settings['model'],
            'base_url' => $settings['base_url'],
            'temperature' => $settings['temperature'],
            'max_tokens' => $settings['max_tokens'],
            'has_key' => $key !== '',
            'key_preview' => $key !== '' ? mb_substr($key, 0, 4).'••••'.mb_substr($key, -4) : '',
            'configured' => $this->isConfigured(),
        ];
    }

    public function save(array $data, ?string $clearKey = null): void
    {
        $current = $this->all();
        $providers = self::PROVIDERS;
        $provider = array_key_exists($data['provider'] ?? '', $providers) ? $data['provider'] : 'deepseek';

        $payload = [
            'provider' => $provider,
            'model' => trim((string) ($data['model'] ?? '')) ?: $providers[$provider]['default_model'],
            'base_url' => rtrim(trim((string) ($data['base_url'] ?? '')), '/') ?: $providers[$provider]['default_base_url'],
            'temperature' => max(0, min(1.5, (float) ($data['temperature'] ?? 0.2))),
            'max_tokens' => max(512, min(32000, (int) ($data['max_tokens'] ?? 8000))),
        ];

        // A chave só é regravada quando o operador digita uma nova.
        $incomingKey = trim((string) ($data['api_key'] ?? ''));
        if ($incomingKey !== '') {
            $payload['api_key'] = 'enc:'.Crypt::encryptString($incomingKey);
        } elseif ($current['api_key'] ?? null) {
            $payload['api_key'] = 'enc:'.Crypt::encryptString($current['api_key']);
        }

        File::ensureDirectoryExists(dirname($this->file()));
        File::put($this->file(), json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
