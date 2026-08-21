<?php

namespace App\Middleware;

use Synic\Core\Http\Request;
use Synic\Core\Http\Response;

/** Reject state-changing requests when the CSRF token is missing/invalid. */
final class VerifyCsrf
{
    public function handle(Request $request, callable $next): Response
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $token = (string)$request->input('_token', '');
            if ($token === '') $token = (string)$request->header('X-CSRF-TOKEN', '');
            if (!$token || !hash_equals((string)($_SESSION['_csrf'] ?? ''), $token)) {
                return new Response('<h1>419</h1><p>CSRF token mismatch.</p>', 419);
            }
        }
        return $next();
    }
}
