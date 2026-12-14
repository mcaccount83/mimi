<?php

use App\Logging\RedactSensitiveData;

return [

    'channels' => [
        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
            'tap' => [RedactSensitiveData::class],
        ],

        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => env('LOG_DAILY_DAYS', 14),
            'replace_placeholders' => true,
            'tap' => [RedactSensitiveData::class],
        ],

        'email' => [
            'driver' => 'single',
            'path' => storage_path('logs/email.log'),
            'level' => env('EMAIL_LOG_LEVEL', 'info'),
            'tap' => [RedactSensitiveData::class],
        ],
    ],

];
