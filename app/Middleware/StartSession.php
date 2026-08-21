<?php

namespace App\Middleware;

use Synic\Core\Http\Request;
use Synic\Core\Http\Response;

/**
 * Starts a PHP session only for routes that opt in.
 * Cookie defaults are hardened while remaining compatible with local HTTP dev.
 */
final class StartSession
{
    public function handle(Request $request, callable $next): Response
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $secureSetting = (string)config('security.session.secure', 'auto');
            $https = strtolower((string)$request->server('HTTPS', '')) === 'on'
                || (string)$request->server('SERVER_PORT', '') === '443'
                || strtolower((string)$request->header('X-Forwarded-Proto', '')) === 'https';
            $secure = $secureSetting === 'auto' ? $https : filter_var($secureSetting, FILTER_VALIDATE_BOOL);

            session_set_cookie_params([
                'httponly' => (bool)config('security.session.httponly', true),
                'secure' => $secure,
                'samesite' => (string)config('security.session.samesite', 'Lax'),
                'path' => request()->basePath() ?: '/',
            ]);
            session_start();
        }
        return $next();
    }
}
