<?php

namespace Synic\Packages\Security;

use Synic\Core\Http\Response;

/**
 * Conservative default security headers that are safe for most HTML and API
 * responses. Content-Security-Policy is intentionally opt-in because a generic
 * policy can break legitimate frontend bundles and third-party integrations.
 */
final class SecurityHeaders
{
    public static function apply(Response $response, array $config = []): Response
    {
        if (($config['enabled'] ?? true) !== true) return $response;

        $defaults = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'geolocation=(), microphone=(), camera=()',
        ];
        foreach ($defaults as $name => $value) {
            if (!isset($response->headers[$name])) $response->headers[$name] = $value;
        }
        if (!empty($config['csp']) && !isset($response->headers['Content-Security-Policy'])) {
            $response->headers['Content-Security-Policy'] = (string)$config['csp'];
        }
        return $response;
    }
}
