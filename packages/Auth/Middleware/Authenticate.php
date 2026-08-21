<?php

namespace Synic\Packages\Auth\Middleware;

use Synic\Core\Http\Request;
use Synic\Core\Http\Response;
use Synic\Packages\Auth\AuthManager;

/** Redirect guests away from protected browser routes. */
final class Authenticate
{
    public function __construct(private AuthManager $auth) {}
    public function handle(Request $request, callable $next): Response
    {
        if ($this->auth->guest()) return redirect('/login');
        return $next();
    }
}
