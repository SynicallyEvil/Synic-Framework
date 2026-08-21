<?php

namespace Synic\Core\Http;

/**
 * Immutable-ish HTTP request wrapper around PHP globals.
 *
 * Synic routes are always application-relative. If the application is
 * installed at /synic, a browser request for /synic/users is exposed to the
 * router as /users while basePath() reports /synic.
 */
final class Request
{
    public function __construct(
        private string $method,
        private string $uri,
        private array $query = [],
        private array $body = [],
        private array $files = [],
        private array $server = [],
        private array $cookies = [],
        private string $basePath = '',
        private string $rawBody = ''
    ) {}

    public static function capture(?string $configuredBasePath = null): self
    {
        $server = $_SERVER;
        $rawPath = parse_url($server['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $basePath = self::detectBasePath($server, $configuredBasePath);
        $path = self::stripBasePath($rawPath, $basePath);

        $rawBody = (string) file_get_contents('php://input');
        $body = $_POST;
        $contentType = strtolower((string)($server['CONTENT_TYPE'] ?? ''));
        if (str_contains($contentType, 'application/json') && $rawBody !== '') {
            $decoded = json_decode($rawBody, true);
            if (is_array($decoded)) $body = $decoded;
        }

        $method = strtoupper($server['REQUEST_METHOD'] ?? 'GET');
        // HTML forms can opt into PUT/PATCH/DELETE via a hidden _method field.
        if ($method === 'POST' && isset($body['_method'])) {
            $override = strtoupper((string)$body['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) $method = $override;
        }

        return new self(
            $method,
            $path,
            $_GET,
            $body,
            $_FILES,
            $server,
            $_COOKIE,
            $basePath,
            $rawBody
        );
    }

    /** Detect root, subdirectory, nested-subdirectory, and direct-public installs. */
    public static function detectBasePath(array $server, ?string $configuredBasePath = null): string
    {
        if ($configuredBasePath !== null && trim($configuredBasePath) !== '') {
            return self::normalizeBasePath($configuredBasePath);
        }

        // PHP's built-in development server reports SCRIPT_NAME as the
        // requested path when a router script is used. Treat it as a root
        // deployment unless APP_BASE_PATH explicitly says otherwise.
        if (PHP_SAPI === 'cli-server') return '';

        $requestPath = parse_url($server['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $scriptName = str_replace('\\', '/', (string)($server['SCRIPT_NAME'] ?? ''));
        $scriptDir = str_replace('\\', '/', dirname($scriptName));
        if ($scriptDir === '.' || $scriptDir === '/') $scriptDir = '';
        $scriptDir = self::normalizeBasePath($scriptDir);

        // Preserve /public when the browser requested it directly.
        if ($scriptDir !== '' && self::pathHasPrefix($requestPath, $scriptDir)) {
            return $scriptDir;
        }

        // Otherwise /public is an internal detail of the fallback rewrite.
        if ($scriptDir === '/public') return '';
        if (str_ends_with($scriptDir, '/public')) return substr($scriptDir, 0, -7) ?: '';
        return $scriptDir;
    }

    private static function stripBasePath(string $path, string $basePath): string
    {
        if ($basePath !== '' && self::pathHasPrefix($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }
        if ($path === '' || $path === false) return '/';
        $path = '/' . ltrim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }

    private static function pathHasPrefix(string $path, string $prefix): bool
    {
        return $path === $prefix || str_starts_with($path, $prefix . '/');
    }

    private static function normalizeBasePath(string $path): string
    {
        $path = '/' . trim(str_replace('\\', '/', $path), '/');
        return $path === '/' ? '' : rtrim($path, '/');
    }

    public function method(): string { return $this->method; }
    public function path(): string { return '/' . ltrim($this->uri, '/'); }
    public function basePath(): string { return $this->basePath; }
    public function requestUri(): string { return (string)($this->server['REQUEST_URI'] ?? $this->uri); }
    public function server(string $key, mixed $default = null): mixed { return $this->server[$key] ?? $default; }
    public function input(?string $key = null, mixed $default = null): mixed
    {
        $data = array_replace($this->query, $this->body);
        return $key === null ? $data : ($data[$key] ?? $default);
    }
    public function all(): array { return array_replace($this->query, $this->body); }
    public function json(?string $key = null, mixed $default = null): mixed
    {
        $data = $this->body;
        if (!$data && $this->rawBody !== '') { $decoded = json_decode($this->rawBody, true); if (is_array($decoded)) $data = $decoded; }
        return $key === null ? $data : ($data[$key] ?? $default);
    }
    public function raw(): string { return $this->rawBody; }
    public function file(string $key): ?array { return $this->files[$key] ?? null; }
    public function header(string $name, mixed $default = null): mixed
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return $this->server[$key] ?? $default;
    }
}
