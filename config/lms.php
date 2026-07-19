<?php

return [
    'tenant' => [
        'subdomain_enabled' => env('LMS_TENANT_SUBDOMAIN_ENABLED', false),
        'default_plan' => env('LMS_DEFAULT_TENANT_PLAN', 'freemium'),
        'max_users_per_tenant' => [
            'freemium' => 50,
            'basic' => 200,
            'premium' => 1000,
            'enterprise' => -1, // Unlimited
        ],
    ],

    'security' => [
        'max_login_attempts' => 5,
        'lockout_duration' => 900, // 15 minutes
        'password_min_length' => 8,
        'session_timeout' => 7200, // 2 hours
    ],

    'storage' => [
        'default_disk' => env('LMS_STORAGE_DISK', 'public'),
        'max_upload_size' => env('LMS_MAX_FILE_UPLOAD_SIZE', 1024), // MB
    ],

    'features' => [
        'enable_certificate_qr' => true,
        'enable_whatsapp_notifications' => false,
    ],
];