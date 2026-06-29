<?php

return [

    'nvidia' => [
        'image_api_key' => env('NVIDIA_IMAGE_API_KEY'),
        'edit_api_key' => env('NVIDIA_EDIT_API_KEY'),
        'image_model' => env('NVIDIA_IMAGE_MODEL', 'qwen/qwen-image'),
        'edit_model' => env('NVIDIA_EDIT_MODEL', 'qwen/qwen-image-edit'),
        'image_url' => env('NVIDIA_IMAGE_URL', 'https://ai.api.nvidia.com/v1/genai/qwen/qwen-image'),
        'edit_url' => env('NVIDIA_EDIT_URL', 'https://ai.api.nvidia.com/v1/genai/qwen/qwen-image-edit'),
    ],

    'nemotron' => [
        'api_key' => env('NEMOTRON_API_KEY', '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'),
        'base_url' => env('NEMOTRON_BASE_URL', 'https://integrate.api.nvidia.com/v1'),
        'default_model' => 'nvidia/nemotron-3-ultra-550b-a55b',
        'models' => [
            'nvidia/nemotron-3-ultra-550b-a55b' => [
                'label' => 'Nemotron 3 Ultra',
                'thinking_type' => 'budget',
                'temperature' => 0.7,
                'top_p' => 0.9,
                'max_tokens' => 4096,
            ],
            'minimaxai/minimax-m3' => [
                'label' => 'MiniMax M3',
                'thinking_type' => 'effort',
                'temperature' => 1.0,
                'top_p' => 0.95,
                'max_tokens' => 8192,
            ],
            'mistralai/mistral-medium-3.5-128b' => [
                'label' => 'Mistral Medium 3.5',
                'thinking_type' => 'effort',
                'temperature' => 0.7,
                'top_p' => 1.0,
                'max_tokens' => 16384,
            ],
            'deepseek-ai/deepseek-v4-pro' => [
                'label' => 'DeepSeek V4 Pro',
                'thinking_type' => 'toggle',
                'temperature' => 1.0,
                'top_p' => 0.95,
                'max_tokens' => 16384,
            ],
            'z-ai/glm-5.1' => [
                'label' => 'GLM-5.1',
                'thinking_type' => 'none',
                'temperature' => 1.0,
                'top_p' => 1.0,
                'max_tokens' => 16384,
            ],
            'google/gemma-4-31b-it' => [
                'label' => 'Gemma 4 31B',
                'thinking_type' => 'budget',
                'temperature' => 1.0,
                'top_p' => 0.95,
                'max_tokens' => 16384,
            ],
            'qwen/qwen3.5-122b-a10b' => [
                'label' => 'Qwen 3.5',
                'thinking_type' => 'none',
                'temperature' => 0.6,
                'top_p' => 0.95,
                'max_tokens' => 16384,
            ],
        ],
    ],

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

];
