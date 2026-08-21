<?php

namespace Synic\Packages\Installer;

/**
 * Small web-installation coordinator for hosts without SSH.
 *
 * The application must explicitly enable the installer. Once complete, a lock
 * file prevents the wizard from running again until an administrator removes
 * the lock and re-enables it.
 */
final class WebInstaller
{
    public function __construct(private Installer $installer, private string $basePath) {}

    public function locked(): bool { return is_file($this->basePath . '/storage/framework/installed.lock'); }
    public function available(): bool { return (bool) config('installer.enabled', false) && !$this->locked(); }

    public function install(array $input): array
    {
        if (!$this->available()) throw new \RuntimeException('The Synic web installer is disabled or locked.');
        if (!$this->installer->ready()) throw new \RuntimeException('Server requirements are not satisfied.');

        $driver = in_array($input['db_driver'] ?? 'sqlite', ['sqlite','mysql','pgsql','sqlsrv'], true) ? $input['db_driver'] : 'sqlite';
        $values = [
            'APP_NAME' => $input['app_name'] ?? 'Synic Application',
            'APP_ENV' => 'production',
            'APP_DEBUG' => 'false',
            'APP_URL' => $input['app_url'] ?? '',
            'APP_KEY' => $this->installer->generateKey(),
            'DB_CONNECTION' => $driver,
            'DB_HOST' => $input['db_host'] ?? '127.0.0.1',
            'DB_PORT' => $input['db_port'] ?? ($driver === 'pgsql' ? '5432' : '3306'),
            'DB_DATABASE' => $input['db_database'] ?? ($driver === 'sqlite' ? 'database/synic.sqlite' : ''),
            'DB_USERNAME' => $input['db_username'] ?? '',
            'DB_PASSWORD' => $input['db_password'] ?? '',
            'INSTALLER_ENABLED' => 'false',
        ];

        $path = $this->installer->writeEnvironment($values, true);
        $lock = $this->basePath . '/storage/framework/installed.lock';
        if (!is_dir(dirname($lock))) mkdir(dirname($lock), 0775, true);
        file_put_contents($lock, gmdate(DATE_ATOM) . PHP_EOL, LOCK_EX);
        return ['environment'=>$path, 'lock'=>$lock];
    }
}
