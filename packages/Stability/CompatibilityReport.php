<?php

namespace Synic\Packages\Stability;

use Synic\Core\Http\Request;

/**
 * Runtime compatibility matrix used by `synic compatibility` and diagnostics.
 * It avoids changing server state; every probe is read-only.
 */
final class CompatibilityReport
{
    public function run(string $basePath): array
    {
        $pdoDrivers = class_exists(\PDO::class) ? \PDO::getAvailableDrivers() : [];
        $baseCases = [
            'root' => Request::detectBasePath(['REQUEST_URI'=>'/tests','SCRIPT_NAME'=>'/index.php']) === '',
            'subdirectory' => Request::detectBasePath(['REQUEST_URI'=>'/synic/tests','SCRIPT_NAME'=>'/synic/public/index.php']) === '/synic',
            'nested' => Request::detectBasePath(['REQUEST_URI'=>'/apps/synic/tests','SCRIPT_NAME'=>'/apps/synic/public/index.php']) === '/apps/synic',
            'direct_public' => Request::detectBasePath(['REQUEST_URI'=>'/synic/public/tests','SCRIPT_NAME'=>'/synic/public/index.php']) === '/synic/public',
        ];

        return [
            'php' => ['ok'=>version_compare(PHP_VERSION, '8.2.0', '>='), 'value'=>PHP_VERSION],
            'sapi' => ['ok'=>PHP_SAPI !== '', 'value'=>PHP_SAPI],
            'required_extensions' => [
                'pdo' => extension_loaded('pdo'),
                'json' => extension_loaded('json'),
                'openssl' => extension_loaded('openssl'),
            ],
            'optional_extensions' => [
                'mbstring' => extension_loaded('mbstring'),
            ],
            'pdo_drivers' => $pdoDrivers,
            'storage' => [
                'exists' => is_dir($basePath.'/storage'),
                'writable' => is_writable($basePath.'/storage'),
            ],
            'routing_base_paths' => $baseCases,
            'apache' => [
                'root_htaccess' => is_file($basePath.'/.htaccess'),
                'public_htaccess' => is_file($basePath.'/public/.htaccess'),
            ],
        ];
    }

    public function healthy(array $report): bool
    {
        if (!($report['php']['ok'] ?? false)) return false;
        foreach (($report['required_extensions'] ?? []) as $ok) if (!$ok) return false;
        foreach (($report['routing_base_paths'] ?? []) as $ok) if (!$ok) return false;
        return (bool)($report['storage']['writable'] ?? false);
    }
}
