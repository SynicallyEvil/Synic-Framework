<?php

namespace Synic\Packages\Frontend\DevTools;

/** Runs lightweight checks for frontend tooling without making Node mandatory. */
final class FrontendInspector
{
    /** @return array<string,bool> */
    public function checks(string $basePath): array
    {
        return [
            'frontend config present' => is_file($basePath . '/config/frontend.php'),
            'resources/js present' => is_dir($basePath . '/resources/js'),
            'resources/css present' => is_dir($basePath . '/resources/css'),
            'package.json present (optional)' => is_file($basePath . '/package.json'),
            'Vite config present (optional)' => is_file($basePath . '/vite.config.js'),
        ];
    }
}
