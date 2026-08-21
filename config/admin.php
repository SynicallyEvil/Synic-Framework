<?php

return [
    // Disabled by default because Admin exposes CRUD capabilities. Enable only
    // after configuring authentication and resource authorization.
    'enabled' => filter_var(env('ADMIN_ENABLED', false), FILTER_VALIDATE_BOOL),
    'path' => '/admin',
];
