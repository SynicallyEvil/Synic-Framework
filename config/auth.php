<?php

return [
    // First-party database provider. Replace the model or bind UserProvider
    // yourself if identities live in LDAP, a legacy table, or a remote API.
    'provider' => 'database',
    'model' => App\Models\User::class,
    'login_key' => env('AUTH_LOGIN_KEY', 'email'),
    'password_key' => env('AUTH_PASSWORD_KEY', 'password'),
    'session_key' => '_synic_auth_user',
];
