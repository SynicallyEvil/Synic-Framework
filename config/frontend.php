<?php

/**
 * Frontend configuration.
 *
 * Synic never requires Node at runtime. Set driver to "static" for a classic
 * shared-hosting deployment, or "vite" when using Vite during development.
 */
return [
    'driver' => env('FRONTEND_DRIVER', 'static'),
    'dev_server' => env('VITE_DEV_SERVER', 'http://127.0.0.1:5173'),
    'manifest' => base_path('public/build/.vite/manifest.json'),
    'build_url' => '/build',
    'asset_url' => env('ASSET_URL', ''),
    'entry' => 'resources/js/app.js',
];
