<?php

namespace Synic\Packages\Stability;

use Synic\Core\Support\Version;

/**
 * Performs local, deterministic upgrade-readiness checks.
 * No network connection is required and no files are modified.
 */
final class UpgradeChecker
{
    public function check(string $basePath): array
    {
        $composer = [];
        $composerPath = $basePath.'/composer.json';
        if (is_file($composerPath)) {
            $composer = json_decode((string)file_get_contents($composerPath), true) ?: [];
        }

        return [
            'framework_version' => Version::VERSION,
            'php_constraint' => $composer['require']['php'] ?? 'unknown',
            'php_compatible' => version_compare(PHP_VERSION, '8.2.0', '>='),
            'env_example_present' => is_file($basePath.'/.env.example'),
            'migration_directory_present' => is_dir($basePath.'/database/migrations'),
            'storage_writable' => is_writable($basePath.'/storage'),
            'custom_core_files' => $this->countPhpFiles($basePath.'/core'),
            'custom_package_files' => $this->countPhpFiles($basePath.'/packages'),
            'recommendation' => 'Back up application code and database, run tests, compatibility, security:audit, and deploy:check before changing framework versions.',
        ];
    }

    private function countPhpFiles(string $path): int
    {
        if (!is_dir($path)) return 0;
        $count = 0;
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) if ($file->isFile() && $file->getExtension() === 'php') $count++;
        return $count;
    }
}
