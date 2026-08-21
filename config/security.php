<?php

return [
    // These headers are intentionally conservative and enabled by default.
    'headers' => [
        'enabled' => true,
        // Set an application-specific CSP only after testing your frontend.
        'csp' => env('SECURITY_CSP', ''),
    ],
    'session' => [
        'httponly' => true,
        'samesite' => env('SESSION_SAMESITE', 'Lax'),
        // "auto" enables Secure when HTTPS is detected.
        'secure' => env('SESSION_SECURE', 'auto'),
    ],
];
