<?php

return [
    // Explicitly opt in to the browser wizard on hosts without shell access.
    // The installer disables itself and writes a lock file after completion.
    'enabled' => filter_var(env('INSTALLER_ENABLED', false), FILTER_VALIDATE_BOOL),
];
