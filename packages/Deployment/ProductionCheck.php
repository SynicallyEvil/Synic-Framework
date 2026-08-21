<?php
namespace Synic\Packages\Deployment;
/** Production preflight checks. Add project-specific checks before deployment. */
final class ProductionCheck
{
    public static function run(string $basePath): array
    {
        $debug = filter_var((string)($_ENV['APP_DEBUG'] ?? getenv('APP_DEBUG') ?: 'false'), FILTER_VALIDATE_BOOL);
        $key = (string)($_ENV['APP_KEY'] ?? getenv('APP_KEY') ?: '');
        return [
            'php_supported' => version_compare(PHP_VERSION,'8.2.0','>='),
            'debug_disabled' => !$debug,
            'app_key_configured' => $key !== '' && !in_array($key,['change-me','changeme','secret'],true),
            'storage_writable' => is_writable($basePath.'/storage'),
            'public_entrypoint' => is_file($basePath.'/public/index.php'),
            'installer_locked_or_disabled' => !filter_var((string)($_ENV['INSTALLER_ENABLED'] ?? getenv('INSTALLER_ENABLED') ?: 'false'), FILTER_VALIDATE_BOOL),
        ];
    }
}
