<?php

namespace Synic\Packages\Frontend\Assets;

/**
 * Resolves static public assets and optional CDN prefixes.
 *
 * This class intentionally has no Node dependency. A traditional Synic site
 * can use it on any PHP host with: asset('assets/app.css').
 */
final class AssetManager
{
    public function __construct(private readonly string $baseUrl = '') {}

    public function url(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        return rtrim($this->baseUrl, '/') . $path;
    }
}
