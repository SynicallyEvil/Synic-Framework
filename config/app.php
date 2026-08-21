<?php

return [
    'name' => env('APP_NAME', 'Synic'),
    'env' => env('APP_ENV', 'production'),
    'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOL),
    'url' => env('APP_URL', 'http://localhost'),
    // Optional override. Leave blank for automatic subdirectory detection.
    'base_path' => env('APP_BASE_PATH', ''),
    'key' => env('APP_KEY', ''),
    'timezone' => 'UTC',
    'providers' => [
        // Add application or package service providers here.
    ],
];
