<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Google Maps / Places
    |--------------------------------------------------------------------------
    | A chave fica somente no .env do servidor/local. Nunca exponha no
    | front-end: todas as chamadas ao Google Maps são feitas pelo backend.
    */
    'google' => [
        'maps_key' => env('GOOGLE_MAPS_API_KEY'),
        'places_use_new_api' => filter_var(env('GOOGLE_PLACES_USE_NEW_API', true), FILTER_VALIDATE_BOOL),
    ],

    /*
    |--------------------------------------------------------------------------
    | MaxLead AI Studio (editor integrado por prompt)
    |--------------------------------------------------------------------------
    | Suporta provedores compatíveis com OpenAI (OpenAI, DeepSeek, OpenRouter,
    | Groq, Ollama/LM Studio), Google Gemini e Anthropic. As credenciais também
    | podem ser gravadas pela interface em storage/app/ai/settings.json.
    */
    'ai' => [
        'provider' => env('AI_PROVIDER', 'deepseek'),
        'api_key' => env('AI_API_KEY'),
        'base_url' => env('AI_BASE_URL', 'https://api.deepseek.com/v1'),
        'model' => env('AI_MODEL', 'deepseek-chat'),
        'temperature' => (float) env('AI_TEMPERATURE', 0.2),
        'max_tokens' => (int) env('AI_MAX_TOKENS', 8000),
        'php_binary' => env('AI_PHP_BINARY'),
        'pricing' => [
            'input_usd_per_million' => (float) env('AI_PRICE_INPUT_USD_PER_M', 0.27),
            'output_usd_per_million' => (float) env('AI_PRICE_OUTPUT_USD_PER_M', 1.10),
            'usd_brl' => (float) env('AI_USD_BRL', 5.40),
        ],
        'keys' => [
            'deepseek' => env('AI_KEY_DEEPSEEK', env('DEEPSEEK_API_KEY')),
            'openrouter' => env('AI_KEY_OPENROUTER', env('OPENROUTER_API_KEY')),
            'openai' => env('AI_KEY_OPENAI', env('OPENAI_API_KEY')),
            'gemini' => env('AI_KEY_GEMINI', env('GEMINI_API_KEY', env('GOOGLE_API_KEY'))),
            'anthropic' => env('AI_KEY_ANTHROPIC', env('ANTHROPIC_API_KEY')),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Geração de mídia (imagens e vídeos)
    |--------------------------------------------------------------------------
    | Usa o provedor OpenRouter. Quando API/base não são informados aqui, o
    | serviço reaproveita a configuração do AI Studio (quando ela é OpenRouter).
    */
    'ai_media' => [
        'provider' => env('AI_MEDIA_PROVIDER', 'openrouter'),
        'api_key' => env('AI_MEDIA_API_KEY'),
        'base_url' => env('AI_MEDIA_BASE_URL'),
        'image_model' => env('AI_MEDIA_IMAGE_MODEL', 'black-forest-labs/flux-3-image-klein'),
        'video_model' => env('AI_MEDIA_VIDEO_MODEL', 'google/veo-3.1-lite'),
        'profile' => env('AI_MEDIA_PROFILE', 'economy'),
        'budget_brl' => (float) env('AI_MEDIA_BUDGET_BRL', 0.30),
        'usd_brl' => (float) env('AI_USD_BRL', 5.40),
        'frame_count' => (int) env('AI_MEDIA_FRAME_COUNT', 160),
        'video_mode' => env('AI_MEDIA_VIDEO_MODE', 'local'),
        'ffmpeg' => env('AI_MEDIA_FFMPEG', 'ffmpeg'),
        'ffprobe' => env('AI_MEDIA_FFPROBE', 'ffprobe'),
        'aspect' => env('AI_MEDIA_ASPECT', '16:9'),
        'resolution' => env('AI_MEDIA_RESOLUTION', '2K'),
        'video_resolution' => env('AI_MEDIA_VIDEO_RESOLUTION', '1080p'),
        'video_duration' => (int) env('AI_MEDIA_VIDEO_DURATION', 8),
    ],

    /*
    |--------------------------------------------------------------------------
    | Plataforma, Segurança e Permissões Globais
    |--------------------------------------------------------------------------
    */
    'platform' => [
        'allow_public_register' => filter_var(env('PLATFORM_ALLOW_PUBLIC_REGISTER', false), FILTER_VALIDATE_BOOL),
        'super_admin_emails' => array_values(array_filter(array_map(
            fn ($v) => strtolower(trim($v)),
            explode(',', (string) env('SUPER_ADMIN_EMAILS', ''))
        ))),
        'trusted_proxies' => env('TRUSTED_PROXIES', '127.0.0.1,10.0.0.0/8,172.16.0.0/12,192.168.0.0/16'),
    ],

    'ai_studio' => [
        'allow_code_edit' => filter_var(
            env('AI_STUDIO_ALLOW_CODE_EDIT', env('APP_ENV', 'production') !== 'production'),
            FILTER_VALIDATE_BOOL
        ),
    ],

    'webhook' => [
        'secret' => env('WEBHOOK_SECRET_TOKEN'),
        'tenant_id' => (int) env('WEBHOOK_TENANT_ID', 1),
    ],

    'insane_tracker' => [
        'url' => env('INSANE_TRACKER_URL'),
        'public_key' => env('INSANE_TRACKER_PUBLIC_KEY'),
    ],

];
