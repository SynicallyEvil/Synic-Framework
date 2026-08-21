<?php

namespace Synic\Packages\Frontend\Assets;

use RuntimeException;

/**
 * Lightweight Vite bridge for PHP-rendered applications.
 *
 * Development mode emits the Vite HMR client + entry module. Production mode
 * reads Vite's manifest and emits the hashed JS/CSS files. Vite itself is only
 * needed while developing/building assets, never to serve production PHP.
 */
final class Vite
{
    public function __construct(
        private readonly string $manifest,
        private readonly string $devServer,
        private readonly string $buildUrl = '/build',
        private readonly bool $development = false,
    ) {}

    public function tags(string $entry): string
    {
        if ($this->development) {
            $server = rtrim($this->devServer, '/');
            $entry = ltrim($entry, '/');
            return sprintf(
                '<script type="module" src="%s/@vite/client"></script>' . "\n" .
                '<script type="module" src="%s/%s"></script>',
                htmlspecialchars($server, ENT_QUOTES),
                htmlspecialchars($server, ENT_QUOTES),
                htmlspecialchars($entry, ENT_QUOTES),
            );
        }

        $manifest = $this->readManifest();
        if (!isset($manifest[$entry])) {
            throw new RuntimeException("Vite entry [{$entry}] was not found in the manifest.");
        }

        $record = $manifest[$entry];
        $tags = [];
        foreach ($record['css'] ?? [] as $css) {
            $tags[] = '<link rel="stylesheet" href="' . htmlspecialchars($this->assetPath($css), ENT_QUOTES) . '">';
        }
        if (isset($record['file'])) {
            $tags[] = '<script type="module" src="' . htmlspecialchars($this->assetPath($record['file']), ENT_QUOTES) . '"></script>';
        }
        return implode("\n", $tags);
    }

    /** @return array<string,array<string,mixed>> */
    private function readManifest(): array
    {
        if (!is_file($this->manifest)) {
            throw new RuntimeException("Vite manifest not found at {$this->manifest}. Run npm run build first.");
        }
        $decoded = json_decode((string)file_get_contents($this->manifest), true);
        if (!is_array($decoded)) throw new RuntimeException('Vite manifest contains invalid JSON.');
        return $decoded;
    }

    private function assetPath(string $file): string
    {
        return rtrim($this->buildUrl, '/') . '/' . ltrim($file, '/');
    }
}
