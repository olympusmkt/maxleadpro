<?php

namespace App\Services\Ai;

use App\Models\AiMediaJob;
use App\Models\MediaAsset;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Geração de imagens e vídeos pelo OpenRouter.
 *
 * Contrato (out/2026):
 *  - POST {base}/images  { model, prompt, aspect_ratio, resolution }
 *    resposta: { data: [{ b64_json | url, media_type }], usage }
 *  - POST {base}/videos  { model, prompt, duration, resolution,
 *    aspect_ratio, generate_audio, frame_images[] }
 *    resposta: { id, status, polling_url }
 *  - GET  {polling_url}  -> { status, unsigned_urls[], usage, error }
 *
 * As chaves/modelo vêm de config('services.ai_media') e, quando ausentes,
 * reaproveitam a configuração do AI Studio (provedor OpenRouter).
 */
class MediaGenerationService
{
    public const IMAGE_MODELS = [
        'black-forest-labs/flux-3-image-klein' => 'Padrão econômico (1K/2K)',
        'google/gemini-3.1-flash-lite-image' => 'Fallback econômico (1K)',
        'google/gemini-3-pro-image' => 'Premium (caro, só opt-in)',
    ];

    public const VIDEO_MODELS = [
        'google/veo-3.1-lite' => 'Econômico — 720p, 4s, sem áudio (US$ 0,12)',
        'bytedance/seedance-2.0-mini' => 'Alternativa 480p (medido US$ 0,142)',
        'google/veo-3.1-fast' => 'Premium — 720p, 4s, sem áudio',
        'google/veo-3.1' => 'Muito caro — opt-in explícito',
    ];

    public function __construct(
        protected AiSettings $settings,
        protected SkillLibraryService $skills,
        protected MediaProfileService $profiles,
        protected FrameSequenceService $frameSequence,
        protected LocalVideoService $localVideo,
    ) {}

    public function config(): array
    {
        $stored = $this->settings->media();
        $defaults = $this->skills->defaults();

        return [
            'base_url' => rtrim((string) preg_replace('~/chat/completions$~i', '', (string) ($stored['base_url'] ?: 'https://openrouter.ai/api/v1')), '/'),
            'api_key' => (string) ($stored['api_key'] ?? ''),
            'provider' => (string) ($stored['provider'] ?? 'openrouter'),
            'image_model' => (string) ($stored['image_model'] ?: ($defaults['image_model'] ?? AiSettings::IMAGE_MODEL)),
            'video_model' => (string) ($stored['video_model'] ?: ($defaults['video_model'] ?? AiSettings::VIDEO_MODEL)),
            'aspect' => (string) ($defaults['aspect'] ?? '16:9'),
            'resolution' => (string) ($defaults['resolution'] ?? '2K'),
            'video_resolution' => (string) ($defaults['video_resolution'] ?? '480p'),
            'video_duration' => (int) ($defaults['video_duration'] ?? 4),
        ];
    }

    public function isConfigured(): bool
    {
        $config = $this->config();

        return $config['api_key'] !== ''
            && $config['base_url'] !== ''
            && $this->isOpenRouter($config['base_url']);
    }

    public function status(): array
    {
        $config = $this->config();

        return [
            'configured' => $this->isConfigured(),
            'provider' => $config['provider'],
            'base_url' => $config['base_url'],
            'has_key' => $config['api_key'] !== '',
            'is_openrouter' => $this->isOpenRouter($config['base_url']),
            'image_model' => $config['image_model'],
            'video_model' => $config['video_model'],
            'image_models' => self::IMAGE_MODELS,
            'video_models' => self::VIDEO_MODELS,
            'targets' => $this->skills->mediaTargetOptions(),
            'profiles' => MediaProfileService::PROFILES,
            'video_options' => $this->profiles->videoOptions(),
            'default_video_option' => $this->profiles->videoOption()['key'],
            'default_profile' => $this->profiles->defaultProfile(),
            'budget_brl' => $this->profiles->budgetBrl(),
            'usd_brl' => $this->profiles->usdBrl(),
            'ffmpeg' => $this->frameSequence->available(),
            'key_url' => 'https://openrouter.ai/keys',
            'docs_url' => 'https://openrouter.ai/docs',
            'env' => 'AI_MEDIA_API_KEY (chave própria do OpenRouter para mídia)',
        ];
    }

    /**
     * Testa a conexão de mídia listando os modelos de imagem do OpenRouter.
     */
    public function test(): array
    {
        $this->ensureConfigured();
        $config = $this->config();

        try {
            $response = $this->client($config)
                ->timeout(30)
                ->get($this->absolute('/images/models', $config['base_url']));
        } catch (ConnectionException $e) {
            throw new RuntimeException('Não foi possível conectar ao OpenRouter: '.$e->getMessage());
        }

        if ($response->failed()) {
            throw new RuntimeException($this->friendlyError($response->status(), $response->json('error.message') ?? $response->body()));
        }

        $data = $response->json('data') ?? [];
        $ids = array_values(array_filter(array_map(
            fn ($model) => is_array($model) ? ($model['id'] ?? null) : null,
            is_array($data) ? $data : []
        )));

        return [
            'ok' => true,
            'message' => count($ids).' modelo(s) de imagem disponíveis. Imagem padrão: '.$config['image_model'].'.',
            'models' => array_slice($ids, 0, 12),
        ];
    }

    public function isOpenRouter(string $baseUrl): bool
    {
        return str_contains(strtolower($baseUrl), 'openrouter.ai');
    }

    /**
     * Cria os jobs a partir do plano de mídia aprovado pelo operador.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @param  array<string, mixed>  $context
     * @return array<int, AiMediaJob>
     */
    public function queue(array $items, array $context = []): array
    {
        $jobs = [];
        $targets = $this->skills->mediaTargets();
        $profileKey = $this->profiles->profile($context['profile'] ?? null)['key'];
        $videoKey = isset($context['video_key']) ? $this->profiles->videoOption((string) $context['video_key'])['key'] : null;
        $defaults = $this->config();
        $sectorNiche = isset($context['niche']) && is_string($context['niche']) && $context['niche'] !== ''
            ? $context['niche']
            : null;

        foreach (array_slice($items, 0, 8) as $item) {
            if (! is_array($item) || empty($item['prompt'])) {
                continue;
            }

            $kind = ($item['kind'] ?? 'image') === 'video' ? 'video' : 'image';
            $sectorStyle = $this->skills->sectorImageStyle($sectorNiche, $kind === 'image');
            $targetKey = isset($item['target_key']) ? strtoupper((string) $item['target_key']) : null;
            $target = $targetKey && isset($targets[$targetKey]) ? $targets[$targetKey] : [];
            $resolved = $this->profiles->resolveItem($item, $profileKey, $videoKey);
            $aspect = (string) ($item['aspect'] ?? $target['aspect'] ?? $defaults['aspect']);
            $resolution = (string) ($item['resolution'] ?? $resolved['resolution']);

            $prompt = trim((string) $item['prompt']);
            if ($sectorStyle !== '' && ! str_contains(mb_strtolower($prompt), 'sector mood:')) {
                $prompt = rtrim($prompt, ". \t\n\r\0\x0B").'. '.$sectorStyle;
            }
            $prompt = $this->applyFlagshipMediaDirection($prompt, $kind, (string) ($context['template_name'] ?? ''));

            $jobs[] = AiMediaJob::create([
                'tenant_id' => $context['tenant_id'] ?? null,
                'conversation_id' => $context['conversation_id'] ?? null,
                'proposal_id' => $context['proposal_id'] ?? null,
                'generated_page_id' => $context['page_id'] ?? null,
                'kind' => $kind,
                'status' => 'queued',
                'provider' => 'openrouter',
                'profile' => $profileKey,
                'model' => (string) $resolved['model'],
                'prompt' => $prompt,
                'params' => [
                    'profile' => $profileKey,
                    'video_mode' => $resolved['mode'],
                    'video_option' => $kind === 'video' ? $videoKey : null,
                    'aspect' => $aspect,
                    'resolution' => $resolution,
                    'duration' => (int) ($item['duration'] ?? $resolved['duration'] ?? 1),
                    'generate_audio' => false,
                    'first_frame_url' => $item['first_frame_url'] ?? null,
                ],
                'estimated_cost' => (float) $resolved['estimated_cost_usd'],
                'budget_cap' => $this->profiles->budgetBrl(),
                'cache_key' => $this->cacheKey(array_merge($item, ['prompt' => $prompt]), $profileKey, $aspect, $resolution, $videoKey),
                'target_key' => $targetKey,
                'label' => Str::limit((string) ($item['label'] ?? $item['target_key'] ?? ($kind === 'video' ? 'Vídeo' : 'Imagem')), 120),
            ]);
        }

        return $jobs;
    }

    protected function applyFlagshipMediaDirection(string $prompt, string $kind, string $templateName): string
    {
        if (! str_starts_with($templateName, 'estilo-') && $templateName !== 'template-cinematic') {
            return $prompt;
        }

        $lower = mb_strtolower($prompt);
        if (str_contains($lower, 'seamless edge') || str_contains($lower, 'single continuous shot')) {
            return $prompt;
        }

        if ($kind === 'video') {
            return rtrim($prompt, ". \t\n\r\0\x0B")
                .'. Single continuous cinematic camera glide, zero jump cuts, smooth slow dolly motion ideal for scroll-scrubbing frame extraction, natural depth of field, no text or watermarks.';
        }

        $isLightCanvas = in_array($templateName, ['estilo-editorial', 'estilo-scroll-craft'], true);
        $surfaceHint = $isLightCanvas
            ? 'soft editorial ivory/pearl ambient edges that blend organically into a light background'
            : 'deep obsidian/charcoal studio-lit edges with gentle dark perimeter falloff that dissolve seamlessly into a dark background';

        return rtrim($prompt, ". \t\n\r\0\x0B")
            .". Editorial photography with seamless edge integration ({$surfaceHint}), zero hard rectangular borders, zero white sticker frame, no embedded text, logos or watermarks.";
    }

    protected function cacheKey(array $item, string $profile, string $aspect, string $resolution, ?string $videoKey = null): string
    {
        return hash('sha256', implode('|', [
            $profile,
            (string) ($videoKey ?? ''),
            (string) ($item['kind'] ?? 'image'),
            (string) ($item['target_key'] ?? ''),
            trim((string) ($item['prompt'] ?? '')),
            $aspect,
            $resolution,
        ]));
    }

    /**
     * Executa um job: imagem é síncrona; vídeo inicia e fica em processamento.
     */
    public function run(AiMediaJob $job): AiMediaJob
    {
        if ($job->isFinished()) {
            return $job;
        }

        $params = $job->params ?? [];
        $isLocalVideo = $job->kind === 'video' && ($params['video_mode'] ?? '') === 'local';

        // Vídeo local (Ken Burns) não usa OpenRouter; só as imagens usam API.
        if (! $isLocalVideo) {
            $this->ensureConfigured();
        }

        try {
            $job->update(['status' => 'processing', 'error' => null, 'started_at' => $job->started_at ?? now()]);

            if ($isLocalVideo) {
                return $this->generateLocalVideo($job);
            }

            return $job->kind === 'video' ? $this->submitVideo($job) : $this->generateImage($job);
        } catch (Throwable $e) {
            $job->update([
                'status' => 'failed',
                'error' => $this->friendly($e->getMessage()),
                'completed_at' => now(),
            ]);

            return $job->fresh();
        }
    }

    /**
     * Consulta o status de um vídeo. Imagens já finalizadas retornam como estão.
     */
    public function refresh(AiMediaJob $job): AiMediaJob
    {
        if ($job->kind !== 'video' || ! $job->remote_id || $job->isFinished()) {
            return $job;
        }

        $this->ensureConfigured();

        try {
            $config = $this->config();
            $url = $job->polling_url ?: '/videos/'.$job->remote_id;
            $response = $this->client($config)->get($this->absolute($url, $config['base_url']));

            if ($response->failed()) {
                throw new RuntimeException($this->friendlyError($response->status(), $response->json('error.message') ?? $response->body()));
            }

            $data = $response->json() ?? [];
            $status = (string) ($data['status'] ?? $job->status);

            if ($status === 'failed') {
                $job->update([
                    'status' => 'failed',
                    'error' => $this->friendly((string) ($data['error']['message'] ?? $data['error'] ?? 'Geração falhou no provedor.')),
                    'usage' => $data['usage'] ?? null,
                    'completed_at' => now(),
                ]);

                return $job->fresh();
            }

            if ($status !== 'completed') {
                $job->update(['status' => 'processing', 'usage' => $data['usage'] ?? $job->usage]);

                return $job->fresh();
            }

            $urls = $data['unsigned_urls'] ?? [];
            $download = $urls[0] ?? '/videos/'.$job->remote_id.'/content?index=0';
            $bytes = $this->download($download, $config);

            $asset = $this->store($job, $bytes, 'video/mp4');
            $cost = $this->cost($data['usage'] ?? null);

            $params = $job->params ?? [];
            $params['video_mode'] = 'ai';

            try {
                $params['frames'] = $this->frameSequence->slice(
                    Storage::disk('public')->path($asset->path),
                    (string) ($job->label ?: 'hero'),
                    (int) config('services.ai_media.frame_count', 160)
                );
                $params['frames_error'] = null;
            } catch (Throwable $e) {
                $params['frames_error'] = $this->friendly($e->getMessage());
                \Illuminate\Support\Facades\Log::warning('Falha ao fatiar vídeo da IA: '.$e->getMessage());
            }

            $job->update([
                'status' => 'completed',
                'params' => $params,
                'result_media_id' => $asset->id,
                'url' => $asset->url,
                'usage' => $data['usage'] ?? null,
                'cost' => $cost,
                'completed_at' => now(),
                'error' => null,
            ]);

            $asset->update(['cost' => $cost]);

            return $job->fresh();
        } catch (Throwable $e) {
            $job->update([
                'status' => 'failed',
                'error' => $this->friendly($e->getMessage()),
                'completed_at' => now(),
            ]);

            return $job->fresh();
        }
    }

    public const FALLBACK_IMAGE_MODEL = 'google/gemini-3.1-flash-image';

    protected function generateLocalVideo(AiMediaJob $job): AiMediaJob
    {
        $params = $job->params ?? [];
        $page = $job->page;
        $copy = $page?->copy_data ?? [];

        $source = $params['first_frame_url'] ?? null;

        if ((! is_string($source) || $source === '') && $job->proposal_id) {
            $heroJob = AiMediaJob::query()
                ->where('proposal_id', $job->proposal_id)
                ->where('target_key', 'HERO_IMAGE')
                ->where('status', 'completed')
                ->orderByDesc('id')
                ->first();
            $source = $heroJob?->url;
        }

        if (! is_string($source) || $source === '') {
            $source = $copy['MEDIA_HERO_IMAGE'] ?? $copy['HERO_IMAGE'] ?? null;
        }

        if (! is_string($source) || $source === '') {
            throw new RuntimeException('O vídeo local precisa de uma imagem de hero. Gere/anexe a imagem primeiro.');
        }

        $local = $this->localVideo->create(
            $source,
            (string) ($job->label ?: 'hero'),
            (int) ($params['duration'] ?? 5),
            1920,
            1080
        );

        $bytes = Storage::disk('public')->get($local['path']);
        $asset = $this->storeExisting($job, $local['path'], 'video/mp4', strlen((string) $bytes));

        $manifest = $this->frameSequence->slice(
            $local['absolute'],
            (string) ($job->label ?: 'hero'),
            (int) config('services.ai_media.frame_count', 160)
        );

        $params['frames'] = $manifest;
        $params['video_mode'] = 'local';
        $params['local_video_path'] = $local['path'];

        $job->update([
            'status' => 'completed',
            'params' => $params,
            'result_media_id' => $asset->id,
            'url' => $asset->url,
            'usage' => null,
            'cost' => 0,
            'completed_at' => now(),
            'error' => null,
        ]);

        return $job->fresh();
    }

    protected function generateImage(AiMediaJob $job): AiMediaJob
    {
        $config = $this->config();
        $params = $job->params ?? [];
        $preferredModel = $job->model ?: $config['image_model'];
        $profile = $this->profiles->profile($params['profile'] ?? null);
        $fallback = (string) ($profile['image_fallback'] ?? self::FALLBACK_IMAGE_MODEL);

        $models = [$preferredModel];
        if ($preferredModel !== $fallback) {
            $models[] = $fallback;
        }

        $response = null;
        $usedModel = $preferredModel;
        $usedResolution = (string) ($params['resolution'] ?? $config['resolution']);
        $lastError = '';

        foreach ($models as $index => $model) {
            $resolution = $index === 0 ? $usedResolution : '1K';

            $payload = [
                'model' => $model,
                'prompt' => $job->prompt,
                'aspect_ratio' => $params['aspect'] ?? $config['aspect'],
                'resolution' => $resolution,
                'n' => 1,
            ];

            $response = $this->client($config)->timeout(300)->post($this->absolute('/images', $config['base_url']), $payload);

            if ($response->successful()) {
                $usedModel = $model;
                $usedResolution = $resolution;

                break;
            }

            $lastError = (string) ($response->json('error.message') ?? $response->body());
            $reason = (string) ($response->json('error.metadata.reason') ?? '');
            $isBudgetError = $response->status() === 402
                && ($reason === 'weight_exceeds_budget'
                    || str_contains($response->body(), 'weight_exceeds_budget')
                    || str_contains($lastError, 'maximum cost exceeds'));
            $hasFallback = $index < count($models) - 1;
            $isModelError = in_array($response->status(), [404, 422], true);

            // Reserva de custo maior que o saldo ou modelo indisponível: tenta o fallback.
            if ((! $isBudgetError && ! $isModelError) || ! $hasFallback) {
                throw new RuntimeException($this->friendlyError($response->status(), $lastError));
            }
        }

        if (! $response || ! $response->successful()) {
            throw new RuntimeException('Não foi possível gerar a imagem. '.$lastError);
        }

        $data = $response->json() ?? [];
        $item = $data['data'][0] ?? null;
        if (! is_array($item)) {
            throw new RuntimeException('O provedor respondeu sem imagem. '.Str::limit(json_encode($data), 300));
        }

        $mime = (string) ($item['media_type'] ?? 'image/png');

        if (! empty($item['b64_json'])) {
            $bytes = base64_decode((string) $item['b64_json'], true);
            if ($bytes === false) {
                throw new RuntimeException('Imagem base64 inválida na resposta do provedor.');
            }
        } elseif (! empty($item['url'])) {
            $bytes = $this->download((string) $item['url'], $config);
            $mime = $this->guessMime((string) $item['url'], $mime);
        } else {
            throw new RuntimeException('Resposta sem b64_json ou url de imagem.');
        }

        $asset = $this->store($job, $bytes, $mime);

        $params['fallback_from'] = $usedModel !== $preferredModel ? $preferredModel : null;
        $params['resolution'] = $usedResolution;
        $cost = $this->cost($data['usage'] ?? null);

        $job->update([
            'status' => 'completed',
            'model' => $usedModel,
            'params' => $params,
            'result_media_id' => $asset->id,
            'url' => $asset->url,
            'usage' => $data['usage'] ?? null,
            'cost' => $cost,
            'completed_at' => now(),
            'error' => null,
        ]);

        $asset->update(['cost' => $cost, 'model' => $usedModel]);

        return $job->fresh();
    }

    protected function submitVideo(AiMediaJob $job): AiMediaJob
    {
        $config = $this->config();
        $params = $job->params ?? [];

        $payload = [
            'model' => $job->model ?: $config['video_model'],
            'prompt' => $job->prompt,
            'duration' => (int) ($params['duration'] ?? $config['video_duration']),
            'resolution' => $params['resolution'] ?? $config['video_resolution'],
            'aspect_ratio' => $params['aspect'] ?? $config['aspect'],
            'generate_audio' => false,
        ];

        $firstFrame = $params['first_frame_url'] ?? null;
        if (is_string($firstFrame) && $firstFrame !== '') {
            $payload['frame_images'] = [[
                'type' => 'image_url',
                'image_url' => ['url' => $this->toDataUrl($firstFrame, $config)],
                'frame_type' => 'first_frame',
            ]];
        }

        $response = $this->client($config)->timeout(120)->post($this->absolute('/videos', $config['base_url']), $payload);

        if ($response->failed()) {
            throw new RuntimeException($this->friendlyError($response->status(), $response->json('error.message') ?? $response->body()));
        }

        $data = $response->json() ?? [];
        $remoteId = (string) ($data['id'] ?? '');
        if ($remoteId === '') {
            throw new RuntimeException('O provedor não retornou o id do job de vídeo. '.Str::limit(json_encode($data), 300));
        }

        $job->update([
            'status' => in_array($data['status'] ?? '', ['completed', 'failed'], true) ? (string) $data['status'] : 'processing',
            'remote_id' => $remoteId,
            'polling_url' => isset($data['polling_url']) ? (string) $data['polling_url'] : '/videos/'.$remoteId,
            'usage' => $data['usage'] ?? null,
        ]);

        // Vídeos rápidos podem voltar já concluídos.
        return $job->fresh()->status === 'processing' ? $job->fresh() : $this->refresh($job->fresh());
    }

    protected function store(AiMediaJob $job, string $bytes, string $mime): MediaAsset
    {
        $mime = strtolower(explode(';', $mime)[0]);
        $extension = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            'image/avif' => 'avif',
            'image/png' => 'png',
            'video/mp4' => 'mp4',
            'video/webm' => 'webm',
            default => $job->kind === 'video' ? 'mp4' : 'png',
        };

        $folder = $job->kind === 'video' ? 'videos' : 'imagens';
        $slug = Str::slug($job->label ?: $job->target_key ?: 'ia').'-'.Str::lower(Str::random(8));
        $path = "images/ai/{$folder}/".date('Y/m')."/{$slug}.{$extension}";

        Storage::disk('public')->put($path, $bytes);

        $absolute = Storage::disk('public')->path($path);
        $dimensions = $job->kind === 'image' ? (@getimagesize($absolute) ?: [0, 0]) : [0, 0];

        return MediaAsset::create([
            'tenant_id' => $job->tenant_id,
            'name' => Str::limit(($job->label ?: 'Mídia IA').' · '.($job->target_key ?: $job->kind), 120),
            'category' => $job->kind === 'video' ? 'IA · Vídeo' : 'IA · Imagem',
            'path' => $path,
            'url' => '/storage/'.ltrim($path, '/'),
            'mime' => $mime,
            'size' => strlen($bytes),
            'width' => $dimensions[0] ?: null,
            'height' => $dimensions[1] ?: null,
            'uploaded_by' => auth()->id(),
            'source' => $job->kind === 'video'
                ? (($job->params['video_mode'] ?? 'ai') === 'local' ? 'local-video' : 'ai-video')
                : 'ai-image',
            'ai_media_job_id' => $job->id,
            'model' => $job->model,
            'cost' => $job->cost,
            'prompt_hash' => hash('sha256', (string) $job->prompt),
            'license' => 'generated',
            'reusable' => true,
            'meta' => [
                'prompt' => $job->prompt,
                'model' => $job->model,
                'profile' => $job->profile,
                'target_key' => $job->target_key,
                'page_id' => $job->generated_page_id,
                'aspect' => $job->params['aspect'] ?? null,
                'resolution' => $job->params['resolution'] ?? null,
            ],
        ]);
    }

    protected function storeExisting(AiMediaJob $job, string $relativePath, string $mime, int $size): MediaAsset
    {
        $mime = strtolower(explode(';', $mime)[0]);

        return MediaAsset::create([
            'tenant_id' => $job->tenant_id,
            'name' => Str::limit(($job->label ?: 'Mídia IA').' · '.($job->target_key ?: $job->kind), 120),
            'category' => $job->kind === 'video' ? 'IA · Vídeo' : 'IA · Imagem',
            'path' => $relativePath,
            'url' => '/storage/'.ltrim($relativePath, '/'),
            'mime' => $mime,
            'size' => $size,
            'width' => null,
            'height' => null,
            'uploaded_by' => auth()->id(),
            'source' => $job->kind === 'video' ? 'local-video' : 'ai-image',
            'ai_media_job_id' => $job->id,
            'model' => $job->model,
            'cost' => 0,
            'prompt_hash' => hash('sha256', (string) $job->prompt),
            'license' => 'generated',
            'reusable' => true,
            'meta' => [
                'prompt' => $job->prompt,
                'model' => $job->model,
                'profile' => $job->profile,
                'target_key' => $job->target_key,
                'page_id' => $job->generated_page_id,
                'video_mode' => 'local',
            ],
        ]);
    }

    protected function download(string $url, array $config): string
    {
        $absolute = $this->absolute($url, $config['base_url']);
        $isApiHost = \App\Support\SafeUrlValidator::isSameOriginHost($absolute, (string) ($config['base_url'] ?? ''));

        if (! $isApiHost) {
            \App\Support\SafeUrlValidator::assertExternalUrl($absolute);
        }

        try {
            $http = $isApiHost
                ? $this->client($config)->timeout(600)
                : Http::connectTimeout(15)->timeout(60)->withOptions(['allow_redirects' => ['max' => 3]]);

            $response = $http->get($absolute);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Falha ao baixar a mídia gerada: '.$e->getMessage());
        }

        if ($response->failed() || $response->body() === '') {
            throw new RuntimeException($this->friendlyError($response->status(), 'Download vazio da mídia gerada.'));
        }

        return $response->body();
    }

    /**
     * Converte uma imagem local (ex.: /storage/...) em data URL para image-to-video.
     */
    protected function toDataUrl(string $url, array $config): string
    {
        if (str_starts_with($url, 'data:')) {
            return $url;
        }

        if (str_starts_with($url, '/storage/')) {
            $relative = Str::after($url, '/storage/');
            if (Storage::disk('public')->exists($relative)) {
                $bytes = Storage::disk('public')->get($relative);
                $mime = Storage::disk('public')->mimeType($relative) ?: 'image/png';

                return 'data:'.$mime.';base64,'.base64_encode($bytes);
            }
        }

        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $bytes = $this->download($url, $config);
            $mime = $this->guessMime($url, 'image/png');

            return 'data:'.$mime.';base64,'.base64_encode($bytes);
        }

        throw new RuntimeException('Primeiro quadro inválido para o vídeo: '.$url);
    }

    protected function client(array $config)
    {
        $options = [];
        if (defined('CURLOPT_IPRESOLVE') && defined('CURL_IPRESOLVE_V4')) {
            $options['curl'] = [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4];
        }

        return Http::withToken($config['api_key'])
            ->acceptJson()
            ->connectTimeout(20)
            ->withOptions($options)
            ->withHeaders([
                'HTTP-Referer' => (string) config('app.url', 'http://localhost'),
                'X-Title' => 'MaxLead AI Studio',
            ]);
    }

    protected function absolute(string $url, string $baseUrl): string
    {
        if (preg_match('~^https?://~i', $url)) {
            return $url;
        }

        // base_url já inclui /api/v1 (ex.: https://openrouter.ai/api/v1).
        return rtrim($baseUrl, '/').'/'.ltrim($url, '/');
    }

    protected function ensureConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Geração de mídia exige o provedor OpenRouter configurado em "Configurar IA" (ou AI_MEDIA_API_KEY).');
        }
    }

    protected function cost(mixed $usage): ?float
    {
        if (! is_array($usage)) {
            return null;
        }
        $cost = $usage['cost'] ?? $usage['total_cost'] ?? null;

        return is_numeric($cost) ? (float) $cost : null;
    }

    protected function guessMime(string $url, string $fallback): string
    {
        $path = strtolower((string) parse_url($url, PHP_URL_PATH));

        return match (true) {
            str_ends_with($path, '.jpg'), str_ends_with($path, '.jpeg') => 'image/jpeg',
            str_ends_with($path, '.webp') => 'image/webp',
            str_ends_with($path, '.avif') => 'image/avif',
            str_ends_with($path, '.mp4') => 'video/mp4',
            str_ends_with($path, '.webm') => 'video/webm',
            default => $fallback,
        };
    }

    /**
     * Reexecuta um job que falhou (inclusive imagens com 402 de orçamento).
     * Vídeos em processamento apenas consultam o status.
     */
    public function retry(AiMediaJob $job): AiMediaJob
    {
        if ($job->status === 'completed') {
            return $job;
        }

        if ($job->kind === 'video' && $job->status === 'processing' && $job->remote_id) {
            return $this->refresh($job);
        }

        $job->update([
            'status' => 'queued',
            'error' => null,
            'remote_id' => null,
            'polling_url' => null,
            'usage' => null,
            'cost' => null,
            'result_media_id' => null,
            'url' => null,
            'started_at' => null,
            'completed_at' => null,
        ]);

        return $this->run($job->fresh());
    }

    protected function friendlyError(int $status, string $body): string
    {
        $decoded = json_decode($body, true);
        $detail = is_array($decoded) ? ($decoded['error']['message'] ?? null) : null;
        $body = Str::limit(trim((string) ($detail ?: $body)), 500);

        return match (true) {
            $status === 401 => 'Chave do OpenRouter inválida ou expirada (401).',
            $status === 402 => 'OpenRouter 402: '.$body,
            $status === 404 => 'Modelo ou endpoint de mídia não encontrado (404). Confira o nome do modelo.',
            $status === 429 => 'Limite de requisições do OpenRouter atingido (429). Tente em instantes.',
            $status >= 500 => 'Instabilidade no provedor de mídia ('.$status.').',
            default => "Falha na geração de mídia ({$status}): {$body}",
        };
    }

    protected function friendly(string $message): string
    {
        return Str::limit(trim($message), 700);
    }
}
