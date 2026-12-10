<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Cliente HTTP minimalista para os provedores de IA suportados.
 */
class AiClient
{
    protected array $lastUsage = [];

    protected array $lastRawUsage = [];

    protected ?string $lastProvider = null;

    protected ?string $lastModel = null;

    public function __construct(protected AiSettings $settings) {}

    /**
     * @param  array<int, array{role:string, content:string}>  $messages
     */
    public function complete(array $messages, bool $json = true): string
    {
        $config = $this->settings->all();

        if (empty($config['api_key'])) {
            throw new RuntimeException('Nenhuma chave de IA configurada. Abra "Configurar IA" e informe a chave da API.');
        }

        $this->lastUsage = [];
        $this->lastRawUsage = [];
        $this->lastProvider = (string) ($config['provider'] ?? 'unknown');
        $this->lastModel = (string) ($config['model'] ?? '');

        return match ($config['provider']) {
            'gemini' => $this->completeGemini($config, $messages, $json),
            'anthropic' => $this->completeAnthropic($config, $messages, $json),
            default => $this->completeOpenAiCompatible($config, $messages, $json),
        };
    }

    /**
     * Uso de tokens da última chamada (padronizado entre provedores).
     *
     * @return array{input:int,output:int,total:int,raw:array}
     */
    public function lastUsage(): array
    {
        return $this->lastUsage ?: [
            'input' => 0,
            'output' => 0,
            'total' => 0,
            'raw' => [],
        ];
    }

    public function lastProvider(): ?string
    {
        return $this->lastProvider;
    }

    public function lastModel(): ?string
    {
        return $this->lastModel;
    }

    public function test(): array
    {
        $raw = $this->complete([
            ['role' => 'system', 'content' => 'Responda apenas em JSON.'],
            ['role' => 'user', 'content' => 'Retorne {"ok": true, "message": "conexão funcionando"}.'],
        ], true);

        $data = $this->decodeJson($raw);

        return [
            'ok' => is_array($data),
            'message' => is_array($data) ? ($data['message'] ?? 'Conexão estabelecida.') : mb_substr($raw, 0, 300),
        ];
    }

    protected function completeOpenAiCompatible(array $config, array $messages, bool $json): string
    {
        $base = rtrim((string) $config['base_url'], '/');
        $url = str_ends_with($base, '/chat/completions')
            ? $base
            : (str_ends_with($base, '/v1') ? "{$base}/chat/completions" : "{$base}/v1/chat/completions");

        $payload = [
            'model' => $config['model'],
            'messages' => $messages,
            'temperature' => $config['temperature'],
            'max_tokens' => $config['max_tokens'],
        ];
        if ($json) {
            $payload['response_format'] = ['type' => 'json_object'];
        }

        $request = Http::withToken($config['api_key'])
            ->acceptJson()
            ->timeout(150)
            ->connectTimeout(20)
            ->withOptions($this->httpOptions());

        if (str_contains($url, 'openrouter.ai')) {
            $request = $request->withHeaders([
                'HTTP-Referer' => (string) config('app.url', 'http://localhost'),
                'X-Title' => 'MaxLead AI Studio',
            ]);
        }

        try {
            $response = $request->post($url, $payload);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Não foi possível conectar ao provedor de IA: '.$e->getMessage());
        }

        if ($response->failed() && $json) {
            // Alguns provedores compatíveis não aceitam response_format.
            unset($payload['response_format']);
            $response = $request->post($url, $payload);
        }

        if ($response->failed()) {
            throw new RuntimeException($this->friendlyError($response->status(), $response->json('error.message') ?? $response->body()));
        }

        $content = $response->json('choices.0.message.content');

        if (is_array($content)) {
            $content = collect($content)
                ->map(fn ($part) => is_array($part) ? (string) ($part['text'] ?? '') : (string) $part)
                ->implode('');
        }

        $this->recordUsage((array) $response->json('usage', []));

        return trim((string) $content);
    }

    protected function completeGemini(array $config, array $messages, bool $json): string
    {
        $base = rtrim((string) $config['base_url'], '/');
        $url = "{$base}/models/{$config['model']}:generateContent?key=".urlencode($config['api_key']);

        $systemParts = [];
        $contents = [];
        foreach ($messages as $message) {
            if ($message['role'] === 'system') {
                $systemParts[] = $message['content'];

                continue;
            }
            $contents[] = [
                'role' => $message['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $message['content']]],
            ];
        }

        $payload = [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => $config['temperature'],
                'maxOutputTokens' => $config['max_tokens'],
            ],
        ];
        if ($json) {
            $payload['generationConfig']['responseMimeType'] = 'application/json';
        }
        if (! empty($systemParts)) {
            $payload['systemInstruction'] = ['parts' => [['text' => implode("\n\n", $systemParts)]]];
        }

        try {
            $response = Http::acceptJson()
                ->timeout(150)
                ->connectTimeout(20)
                ->withOptions($this->httpOptions())
                ->post($url, $payload);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Não foi possível conectar ao Google Gemini: '.$e->getMessage());
        }

        if ($response->failed()) {
            throw new RuntimeException($this->friendlyError($response->status(), $response->json('error.message') ?? $response->body()));
        }

        $parts = $response->json('candidates.0.content.parts', []);
        $text = '';
        foreach ($parts as $part) {
            $text .= $part['text'] ?? '';
        }

        $this->recordUsage((array) $response->json('usageMetadata', []));

        return trim($text);
    }

    protected function completeAnthropic(array $config, array $messages, bool $json): string
    {
        $base = rtrim((string) $config['base_url'], '/');
        $url = "{$base}/messages";

        $system = [];
        $converted = [];
        foreach ($messages as $message) {
            if ($message['role'] === 'system') {
                $system[] = $message['content'];

                continue;
            }
            $converted[] = [
                'role' => $message['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => $message['content'],
            ];
        }

        $payload = [
            'model' => $config['model'],
            'max_tokens' => $config['max_tokens'],
            'temperature' => $config['temperature'],
            'messages' => $converted,
        ];
        if (! empty($system)) {
            $payload['system'] = implode("\n\n", $system);
        }
        if ($json) {
            $payload['system'] = trim(($payload['system'] ?? '')."\n\nResponda SEMPRE com um único objeto JSON válido, sem markdown.");
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => $config['api_key'],
                'anthropic-version' => '2023-06-01',
            ])->acceptJson()->timeout(150)->connectTimeout(20)->withOptions($this->httpOptions())->post($url, $payload);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Não foi possível conectar à Anthropic: '.$e->getMessage());
        }

        if ($response->failed()) {
            throw new RuntimeException($this->friendlyError($response->status(), $response->json('error.message') ?? $response->body()));
        }

        $text = '';
        foreach ($response->json('content', []) as $block) {
            if (($block['type'] ?? null) === 'text') {
                $text .= $block['text'] ?? '';
            }
        }

        $this->recordUsage((array) $response->json('usage', []));

        return trim($text);
    }

    protected function recordUsage(array $raw): void
    {
        $input = (int) ($raw['prompt_tokens'] ?? $raw['input_tokens'] ?? $raw['promptTokenCount'] ?? 0);
        $output = (int) ($raw['completion_tokens'] ?? $raw['output_tokens'] ?? $raw['candidatesTokenCount'] ?? 0);
        $total = (int) ($raw['total_tokens'] ?? $raw['totalTokenCount'] ?? ($input + $output));

        $this->lastRawUsage = $raw;
        $this->lastUsage = [
            'input' => $input,
            'output' => $output,
            'total' => $total,
            'raw' => $raw,
        ];
    }

    protected function friendlyError(int $status, string $body): string
    {
        $body = mb_substr(trim($body), 0, 600);

        return match (true) {
            $status === 401 => 'Chave de API inválida ou expirada (401). Revise a configuração.',
            $status === 403 => 'Acesso negado pelo provedor de IA (403). Verifique créditos e permissões da chave.',
            $status === 404 => 'Modelo ou endpoint não encontrado (404). Confira o nome do modelo e a URL base.',
            $status === 429 => 'Limite de requisições/créditos atingido no provedor (429). Tente novamente em instantes.',
            $status >= 500 => 'O provedor de IA retornou instabilidade ('.$status.'). Tente novamente.',
            default => "Falha na IA ({$status}): {$body}",
        };
    }

    /**
     * Extrai o primeiro objeto JSON válido de uma resposta (tolerando markdown).
     */
    public function decodeJson(string $raw): ?array
    {
        $text = trim($raw);
        if ($text === '') {
            return null;
        }

        if (preg_match('/```(?:json)?\s*(\{.*?\})\s*```/s', $text, $matches)) {
            $text = $matches[1];
        }

        $decoded = json_decode($text, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start !== false && $end !== false && $end > $start) {
            $candidate = substr($text, $start, $end - $start + 1);
            $decoded = json_decode($candidate, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    /**
     * Força IPv4 no cURL para evitar `cURL error 7` (ENETUNREACH) em containers Docker sem roteamento IPv6.
     */
    protected function httpOptions(): array
    {
        if (defined('CURLOPT_IPRESOLVE') && defined('CURL_IPRESOLVE_V4')) {
            return [
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                ],
            ];
        }

        return [];
    }
}
