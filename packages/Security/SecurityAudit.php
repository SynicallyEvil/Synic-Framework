<?php

namespace Synic\Packages\Security;

/**
 * Read-only production security audit. It intentionally reports findings rather
 * than silently mutating application or server configuration.
 */
final class SecurityAudit
{
    public function run(string $basePath): array
    {
        $debug = filter_var((string)env('APP_DEBUG', false), FILTER_VALIDATE_BOOL);
        $installer = filter_var((string)env('INSTALLER_ENABLED', false), FILTER_VALIDATE_BOOL);
        $key = (string)env('APP_KEY', '');
        $envFile = $basePath.'/.env';
        $keyStrong = $key !== '' && !in_array(strtolower($key), ['change-me','changeme','secret'], true) && strlen($key) >= 32;

        return [
            'debug_disabled' => !$debug,
            'installer_disabled' => !$installer,
            'application_key_strong' => $keyStrong,
            'env_exists' => is_file($envFile),
            'env_not_public' => !$this->looksPublic($basePath, '.env'),
            'storage_not_public' => !$this->looksPublic($basePath, 'storage'),
            'csrf_middleware_present' => is_file($basePath.'/app/Middleware/VerifyCsrf.php'),
            'public_entrypoint_present' => is_file($basePath.'/public/index.php'),
            'directory_listing_disabled' => $this->contains($basePath.'/.htaccess', 'Options -Indexes') || $this->contains($basePath.'/public/.htaccess', 'Options -Indexes'),
        ];
    }

    public function score(array $checks): array
    {
        $total = count($checks);
        $passed = count(array_filter($checks, static fn($v) => $v === true));
        return ['passed'=>$passed, 'total'=>$total, 'percent'=>$total ? (int)round(($passed/$total)*100) : 0];
    }

    private function looksPublic(string $basePath, string $name): bool
    {
        // The recommended deployment exposes only /public. A physical copy of
        // these sensitive paths inside public/ would be a clear misconfiguration.
        return file_exists($basePath.'/public/'.$name);
    }

    private function contains(string $path, string $needle): bool
    {
        return is_file($path) && str_contains((string)file_get_contents($path), $needle);
    }
}
