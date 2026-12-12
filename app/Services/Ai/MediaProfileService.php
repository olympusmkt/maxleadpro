<?php

namespace App\Services\Ai;

/**
 * Perfis de custo para mídia. O perfil define modelo, resolução e duração.
 *
 * economy   → imagens baratas + vídeo local (Ken Burns) = R$ 0 de vídeo
 * ai_economy→ imagens baratas + Seedance Mini 480p 4s (sem áudio)
 * premium   → imagens baratas + Veo 3.1 Lite 720p 4s (sem áudio)
 */
class MediaProfileService
{
    public const PROFILES = [
        'economy' => [
            'label' => 'Econômico',
            'description' => 'Imagens FLUX Klein + vídeo local (Ken Burns). Sem custo de vídeo na API.',
            'image_model' => 'black-forest-labs/flux-3-image-klein',
            'image_fallback' => 'google/gemini-3.1-flash-lite-image',
            'hero_resolution' => '2K',
            'slot_resolution' => '1K',
            'video_mode' => 'local',
            'video_model' => null,
            'video_resolution' => '1080p',
            'video_duration' => 5,
        ],
        'ai_economy' => [
            'label' => 'Vídeo IA econômico',
            'description' => 'Imagens FLUX Klein + Veo 3.1 Lite 720p, 4s, sem áudio (US$ 0,12).',
            'image_model' => 'black-forest-labs/flux-3-image-klein',
            'image_fallback' => 'google/gemini-3.1-flash-lite-image',
            'hero_resolution' => '2K',
            'slot_resolution' => '1K',
            'video_mode' => 'ai',
            'video_model' => 'google/veo-3.1-lite',
            'video_resolution' => '720p',
            'video_duration' => 4,
        ],
        'premium' => [
            'label' => 'Vídeo IA premium',
            'description' => 'Imagens FLUX Klein + Veo 3.1 Fast 720p, 4s, sem áudio.',
            'image_model' => 'black-forest-labs/flux-3-image-klein',
            'image_fallback' => 'google/gemini-3.1-flash-lite-image',
            'hero_resolution' => '2K',
            'slot_resolution' => '1K',
            'video_mode' => 'ai',
            'video_model' => 'google/veo-3.1-fast',
            'video_resolution' => '720p',
            'video_duration' => 4,
        ],
    ];

    /** Custos verificados no OpenRouter (US$). */
    public const IMAGE_COSTS = [
        'black-forest-labs/flux-3-image-klein' => [
            '768' => 0.008,
            '1K' => 0.009,
            '1.5K' => 0.011,
            '2K' => 0.014,
            '4K' => 0.036,
        ],
        'google/gemini-3.1-flash-lite-image' => [
            '1K' => 0.039,
        ],
        'google/gemini-3.1-flash-image' => [
            '1K' => 0.078,
            '2K' => 0.156,
        ],
    ];

    /** Custos medidos/estimados (US$) para 4 segundos, sem áudio. */
    public const VIDEO_COSTS = [
        'google/veo-3.1-lite' => ['720p' => 0.12, '1080p' => 0.20],
        'google/veo-3.1-fast' => ['720p' => 0.32, '1080p' => 0.40],
        'google/veo-3.1' => ['720p' => 0.80, '1080p' => 1.60],
        'bytedance/seedance-2.0-mini' => ['480p' => 0.142, '720p' => 0.25],
    ];

    /**
     * Modelos de vídeo oferecidos ao admin no AI Studio.
     *
     * `cost_usd` é o custo de uma geração curta (4s, sem áudio) medido no
     * OpenRouter. `local` usa ffmpeg (Ken Burns) e custa R$ 0.
     */
    public const VIDEO_OPTIONS = [
        'local' => [
            'label' => 'Local (Ken Burns)',
            'short' => 'Grátis',
            'description' => 'Zoom/pan suave sobre a imagem do hero, gerado no servidor. Sem API, sem custo.',
            'mode' => 'local',
            'model' => null,
            'resolution' => '1080p',
            'duration' => 5,
            'audio' => false,
            'tier' => 'free',
            'note' => 'Rápido e previsível. Movimento mais simples que um vídeo de IA.',
        ],
        'veo-3.1-lite' => [
            'label' => 'Veo 3.1 Lite',
            'short' => 'Econômico',
            'description' => 'Vídeo de IA 720p, 4s, sem áudio. Melhor custo/benefício para abertura.',
            'mode' => 'ai',
            'model' => 'google/veo-3.1-lite',
            'resolution' => '720p',
            'duration' => 4,
            'audio' => false,
            'tier' => 'economy',
            'note' => 'Câmera e luz cinematográficas. Custo medido: US$ 0,12 por vídeo.',
        ],
        'seedance-2.0-mini' => [
            'label' => 'Seedance 2.0 Mini',
            'short' => 'Alternativa',
            'description' => 'Vídeo de IA 480p, 4s, sem áudio. Alternativa econômica ao Veo.',
            'mode' => 'ai',
            'model' => 'bytedance/seedance-2.0-mini',
            'resolution' => '480p',
            'duration' => 4,
            'audio' => false,
            'tier' => 'economy',
            'note' => 'Custo medido US$ 0,142 (sai mais caro que o Veo Lite). Resolução menor.',
        ],
        'veo-3.1-fast' => [
            'label' => 'Veo 3.1 Fast',
            'short' => 'Premium',
            'description' => 'Vídeo de IA 720p, 4s, sem áudio. Mais detalhe e movimento que o Lite.',
            'mode' => 'ai',
            'model' => 'google/veo-3.1-fast',
            'resolution' => '720p',
            'duration' => 4,
            'audio' => false,
            'tier' => 'premium',
            'note' => 'Acima do teto padrão de R$ 0,30; pede confirmação antes de gerar.',
        ],
        'veo-3.1' => [
            'label' => 'Veo 3.1',
            'short' => 'Opt-in',
            'description' => 'Vídeo de IA 720p, 4s, sem áudio. Qualidade máxima, custo alto.',
            'mode' => 'ai',
            'model' => 'google/veo-3.1',
            'resolution' => '720p',
            'duration' => 4,
            'audio' => false,
            'tier' => 'optin',
            'note' => 'Custo medido US$ 0,80 por vídeo. Use só quando o cliente aprovar.',
        ],
    ];

    public function profile(?string $key = null): array
    {
        $key = $key && isset(self::PROFILES[$key]) ? $key : $this->defaultProfile();

        return ['key' => $key] + self::PROFILES[$key];
    }

    /**
     * Modelo de vídeo selecionado (ou o padrão local).
     *
     * @return array<string, mixed>
     */
    public function videoOption(?string $key = null): array
    {
        if ($key !== null && isset(self::VIDEO_OPTIONS[$key])) {
            return ['key' => $key] + self::VIDEO_OPTIONS[$key];
        }

        $default = (string) config('services.ai_media.video_option', 'local');
        if (! isset(self::VIDEO_OPTIONS[$default])) {
            $default = 'local';
        }

        return ['key' => $default] + self::VIDEO_OPTIONS[$default];
    }

    /**
     * Opções de vídeo com custo do vídeo e total do plano.
     *
     * @param  array<int, array<string, mixed>>|null  $items
     * @return array<int, array<string, mixed>>
     */
    public function videoOptions(?array $items = null, string $profileKey = 'economy'): array
    {
        $options = [];

        foreach (array_keys(self::VIDEO_OPTIONS) as $key) {
            $option = $this->videoOption($key);
            $usd = $this->videoCost($option['mode'], $option['model'], $option['resolution'], (int) $option['duration']);
            $totalBrl = null;
            $withinBudget = null;

            if ($items !== null) {
                $estimate = $this->estimate($items, $profileKey, $key);
                $totalBrl = $estimate['total_brl'];
                $withinBudget = $estimate['within_budget'];
            }

            $options[] = [
                'key' => $key,
                'label' => $option['label'],
                'short' => $option['short'],
                'description' => $option['description'],
                'mode' => $option['mode'],
                'model' => $option['model'],
                'resolution' => $option['resolution'],
                'duration' => (int) $option['duration'],
                'audio' => (bool) $option['audio'],
                'tier' => $option['tier'],
                'note' => $option['note'],
                'estimated_cost_usd' => round($usd, 4),
                'estimated_cost_brl' => $this->brl($usd),
                'total_brl' => $totalBrl,
                'within_budget' => $withinBudget,
            ];
        }

        return $options;
    }

    public function defaultProfile(): string
    {
        $key = (string) config('services.ai_media.profile', 'economy');

        return isset(self::PROFILES[$key]) ? $key : 'economy';
    }

    public function budgetBrl(): float
    {
        return max(0.0, (float) config('services.ai_media.budget_brl', 0.30));
    }

    public function usdBrl(): float
    {
        return max(0.01, (float) config('services.ai_media.usd_brl', 5.40));
    }

    public function brl(float $usd): float
    {
        return round($usd * $this->usdBrl(), 2);
    }

    /**
     * Resolve modelo/resolução/duração de um item do plano.
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public function resolveItem(array $item, string $profileKey, ?string $videoKey = null): array
    {
        $profile = $this->profile($profileKey);
        $kind = ($item['kind'] ?? 'image') === 'video' ? 'video' : 'image';
        $target = strtoupper((string) ($item['target_key'] ?? ''));

        if ($kind === 'video') {
            if ($videoKey !== null) {
                $option = $this->videoOption($videoKey);
                $mode = $option['mode'];
                $model = $mode === 'local' ? 'local-kenburns' : $option['model'];
                $resolution = $option['resolution'];
                $duration = (int) $option['duration'];
            } else {
                $mode = $profile['video_mode'];
                $model = $mode === 'local' ? 'local-kenburns' : $profile['video_model'];
                $resolution = $profile['video_resolution'];
                $duration = (int) $profile['video_duration'];
            }

            return [
                'kind' => 'video',
                'mode' => $mode,
                'model' => $model,
                'resolution' => $resolution,
                'duration' => $duration,
                'generate_audio' => false,
                'estimated_cost_usd' => $this->videoCost($mode, $model, $resolution, $duration),
            ];
        }

        $isHero = in_array($target, ['HERO_IMAGE', 'VIDEO_HERO', 'CTA_IMAGE'], true);
        $resolution = $isHero ? $profile['hero_resolution'] : $profile['slot_resolution'];
        $model = $profile['image_model'];

        return [
            'kind' => 'image',
            'mode' => 'ai',
            'model' => $model,
            'resolution' => $resolution,
            'duration' => null,
            'generate_audio' => false,
            'estimated_cost_usd' => $this->imageCost($model, $resolution),
        ];
    }

    /**
     * Estima o plano inteiro e informa o total em US$/R$.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, mixed>
     */
    public function estimate(array $items, string $profileKey, ?string $videoKey = null): array
    {
        $lines = [];
        $totalUsd = 0.0;
        $totalBrl = 0.0;

        foreach ($items as $item) {
            if (! is_array($item) || empty($item['prompt'])) {
                continue;
            }
            $resolved = $this->resolveItem($item, $profileKey, $videoKey);
            $usd = (float) $resolved['estimated_cost_usd'];
            $brl = $this->brl($usd);
            $totalUsd += $usd;
            $totalBrl += $brl;

            $lines[] = [
                'target_key' => strtoupper((string) ($item['target_key'] ?? '')),
                'kind' => $resolved['kind'],
                'model' => $resolved['model'],
                'resolution' => $resolved['resolution'],
                'duration' => $resolved['duration'],
                'estimated_cost_usd' => round($usd, 4),
                'estimated_cost_brl' => $brl,
            ];
        }

        $totalBrl = round($totalBrl, 2);
        $budget = $this->budgetBrl();

        return [
            'profile' => $profileKey,
            'profile_label' => $this->profile($profileKey)['label'],
            'lines' => $lines,
            'total_usd' => round($totalUsd, 4),
            'total_brl' => $totalBrl,
            'budget_brl' => $budget,
            'within_budget' => $totalBrl <= $budget,
            'usd_brl' => $this->usdBrl(),
        ];
    }

    /**
     * Opções de perfil com estimativa para a interface.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public function options(array $items): array
    {
        $options = [];
        foreach (array_keys(self::PROFILES) as $key) {
            $estimate = $this->estimate($items, $key);
            $options[] = [
                'key' => $key,
                'label' => self::PROFILES[$key]['label'],
                'description' => self::PROFILES[$key]['description'],
                'total_brl' => $estimate['total_brl'],
                'within_budget' => $estimate['within_budget'],
            ];
        }

        return $options;
    }

    public function imageCost(string $model, string $resolution): float
    {
        $costs = self::IMAGE_COSTS[$model] ?? null;
        if (! $costs) {
            return 0.05;
        }

        return (float) ($costs[$resolution] ?? $costs['1K'] ?? 0.05);
    }

    public function videoCost(string $mode, ?string $model, string $resolution, int $duration): float
    {
        if ($mode === 'local' || ! $model) {
            return 0.0;
        }

        $perFourSeconds = self::VIDEO_COSTS[$model][$resolution] ?? null;
        if ($perFourSeconds === null) {
            return 0.20;
        }

        return round($perFourSeconds * ($duration / 4), 4);
    }
}
