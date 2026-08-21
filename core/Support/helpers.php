<?php

use Synic\Core\Application;
use Synic\Core\Database\DatabaseManager;
use Synic\Core\Http\Request;
use Synic\Core\Http\Response;
use Synic\Core\Routing\Router;
use Synic\Core\Support\Env;
use Synic\Core\Support\Validator;
use Synic\Core\View\View;

function app(?string $abstract = null): mixed
{
    $application = $GLOBALS['synic_app'] ?? null;
    if (!$application instanceof Application) throw new RuntimeException('Synic application is not bootstrapped.');
    return $abstract ? $application->container()->make($abstract) : $application;
}
function request(): Request
{
    $request = $GLOBALS['synic_request'] ?? null;
    if (!$request instanceof Request) throw new RuntimeException('No active Synic HTTP request is available.');
    return $request;
}
function base_path(string $path = ''): string
{
    $base = $GLOBALS['synic_base_path'] ?? dirname(__DIR__, 2);
    return rtrim($base, '/\\') . ($path ? '/' . ltrim(str_replace('\\', '/', $path), '/') : '');
}
function env(string $key, mixed $default = null): mixed { return Env::get($key, $default); }
function config(string $key, mixed $default = null): mixed { return app()->config()->get($key, $default); }
function db(?string $name = null): \Synic\Core\Database\DatabaseConnection { return app(DatabaseManager::class)->connection($name); }
function auth(): \Synic\Packages\Auth\AuthManager { return app(\Synic\Packages\Auth\AuthManager::class); }
function view(string $name, array $data = []): Response { return new Response(app(View::class)->render($name, $data)); }
function response(string $content = '', int $status = 200, array $headers = []): Response { return new Response($content, $status, $headers ?: ['Content-Type'=>'text/html; charset=UTF-8']); }
function json(array|object $data, int $status = 200): Response { return Response::json($data, $status); }

function app_base_path(): string
{
    $request = $GLOBALS['synic_request'] ?? null;
    if ($request instanceof Request) return $request->basePath();
    $configured = (string) config('app.base_path', '');
    if (trim($configured) !== '') {
        $configured = '/' . trim(str_replace('\\', '/', $configured), '/');
        return $configured === '/' ? '' : rtrim($configured, '/');
    }
    $urlPath = parse_url((string) config('app.url', ''), PHP_URL_PATH) ?: '';
    $urlPath = '/' . trim($urlPath, '/');
    return $urlPath === '/' ? '' : rtrim($urlPath, '/');
}

function url(string $path = '', array $query = []): string
{
    if (preg_match('#^(?:https?:)?//#i', $path) || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:') || str_starts_with($path, '#')) return $path;
    $fragment = '';
    if (($hash = strpos($path, '#')) !== false) { $fragment = substr($path, $hash); $path = substr($path, 0, $hash); }
    $existingQuery = '';
    if (($question = strpos($path, '?')) !== false) { $existingQuery = substr($path, $question + 1); $path = substr($path, 0, $question); }
    $base = app_base_path();
    $normalized = '/' . ltrim($path, '/');
    if ($base !== '' && ($normalized === $base || str_starts_with($normalized, $base . '/'))) $result = $normalized;
    elseif ($normalized === '/' && $base !== '') $result = $base . '/';
    else $result = $base . $normalized;
    $queryString = http_build_query($query);
    if ($existingQuery !== '') $queryString = $existingQuery . ($queryString !== '' ? '&' . $queryString : '');
    return $result . ($queryString !== '' ? '?' . $queryString : '') . $fragment;
}
function route(string $name, array $parameters = [], array $query = []): string { return url(app(Router::class)->pathFor($name, $parameters), $query); }
function redirect(string $path, int $status = 302): Response { return Response::redirect(url($path), $status); }
function validate(array $data, array $rules): array { return Validator::validate($data, $rules); }
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string { return '<input type="hidden" name="_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">'; }
function asset(string $path): string
{
    $assetBase = (string) config('frontend.asset_url', '');
    if ($assetBase !== '') return (new \Synic\Packages\Frontend\Assets\AssetManager($assetBase))->url($path);
    return url('/' . ltrim($path, '/'));
}
function vite(?string $entry = null): string
{
    $bridge = new \Synic\Packages\Frontend\Assets\Vite((string) config('frontend.manifest'), (string) config('frontend.dev_server', 'http://127.0.0.1:5173'), url((string) config('frontend.build_url', '/build')), config('frontend.driver', 'static') === 'vite' && config('app.env', 'production') !== 'production');
    return $bridge->tags($entry ?: (string) config('frontend.entry', 'resources/js/app.js'));
}
function fragment(string $view, array $data = [], ?string $trigger = null): Response { return \Synic\Packages\Frontend\Htmx\Htmx::fragment($view, $data, $trigger); }
