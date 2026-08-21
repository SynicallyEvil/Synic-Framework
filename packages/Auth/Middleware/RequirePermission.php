<?php

namespace Synic\Packages\Auth\Middleware;

use Synic\Core\Http\Request;
use Synic\Core\Http\Response;
use Synic\Packages\Auth\AuthManager;
use Synic\Packages\Auth\PermissionManager;

/**
 * Base permission middleware. Applications normally subclass it and define
 * the permission string, keeping route declarations simple and explicit.
 */
abstract class RequirePermission
{
    protected string $permission = '';
    public function __construct(private AuthManager $auth, private PermissionManager $permissions) {}
    public function handle(Request $request, callable $next): Response
    {
        if (!$this->auth->check()) return redirect('/login');
        if ($this->permission === '' || !$this->permissions->can($this->auth->id(), $this->permission)) return response('<h1>403</h1><p>Forbidden.</p>', 403);
        return $next();
    }
}
