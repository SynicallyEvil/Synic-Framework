<?php

/**
 * Synic zero-dependency bootstrap autoloader.
 *
 * Composer is supported and recommended for package-heavy applications, but
 * Synic can boot on basic shared hosting without Composer being installed.
 */
spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'Synic\\Core\\' => __DIR__ . '/core/',
        'App\\' => __DIR__ . '/app/',
        'Synic\\Packages\\' => __DIR__ . '/packages/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (!str_starts_with($class, $prefix)) continue;
        $relative = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) require $file;
        return;
    }
});

require_once __DIR__ . '/core/Support/helpers.php';
