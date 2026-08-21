<?php

namespace Synic\Packages\Installer;

/**
 * Zero-Composer installer support for shared hosting and local development.
 *
 * The installer deliberately does not depend on shell access. It can inspect
 * the runtime, validate database settings, and safely create a .env file.
 */
final class Installer
{
    public function __construct(private string $basePath) {}

    /** @return array<string,array{ok:bool,details:string}> */
    public function requirements(): array
    {
        $storage = $this->basePath . '/storage';
        return [
            'PHP >= 8.2' => ['ok' => version_compare(PHP_VERSION, '8.2.0', '>='), 'details' => PHP_VERSION],
            'PDO' => ['ok' => extension_loaded('pdo'), 'details' => extension_loaded('pdo') ? 'loaded' : 'missing'],
            'JSON' => ['ok' => extension_loaded('json'), 'details' => extension_loaded('json') ? 'loaded' : 'missing'],
            'OpenSSL' => ['ok' => extension_loaded('openssl'), 'details' => extension_loaded('openssl') ? 'loaded' : 'missing'],
            'storage exists' => ['ok' => is_dir($storage), 'details' => $storage],
            'storage writable' => ['ok' => is_dir($storage) && is_writable($storage), 'details' => is_writable($storage) ? 'writable' : 'not writable'],
            'public entrypoint' => ['ok' => is_file($this->basePath . '/public/index.php'), 'details' => 'public/index.php'],
        ];
    }

    public function ready(): bool
    {
        foreach ($this->requirements() as $check) if (!$check['ok']) return false;
        return true;
    }

    /**
     * Write a conventional .env file while backing up an existing one.
     * Values are quoted and escaped so spaces and # characters remain safe.
     */
    public function writeEnvironment(array $values, bool $backup = true): string
    {
        $target = $this->basePath . '/.env';
        if ($backup && is_file($target)) {
            copy($target, $target . '.bak-' . gmdate('YmdHis'));
        }
        $lines = [];
        foreach ($values as $key => $value) {
            $key = strtoupper(preg_replace('/[^A-Z0-9_]/i', '_', (string)$key));
            $text = str_replace(["\\", '"', "\r", "\n"], ["\\\\", '\\"', '', '\\n'], (string)$value);
            $lines[] = $key . '="' . $text . '"';
        }
        file_put_contents($target, implode(PHP_EOL, $lines) . PHP_EOL, LOCK_EX);
        return $target;
    }

    public function generateKey(): string
    {
        return 'base64:' . base64_encode(random_bytes(32));
    }
}
