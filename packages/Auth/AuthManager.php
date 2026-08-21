<?php

namespace Synic\Packages\Auth;

/**
 * Session-backed authentication manager.
 *
 * The provider abstraction allows the same API to authenticate ORM models,
 * legacy arrays, LDAP users, remote API identities, or other custom stores.
 */
final class AuthManager
{
    private mixed $cachedUser = false;

    public function __construct(private UserProvider $provider, private string $sessionKey = '_synic_auth_user') {}

    private function start(): void { if (session_status() !== PHP_SESSION_ACTIVE) session_start(); }
    public function provider(): UserProvider { return $this->provider; }

    public function user(): mixed
    {
        $this->start();
        if ($this->cachedUser !== false) return $this->cachedUser;
        $id = $_SESSION[$this->sessionKey] ?? null;
        return $this->cachedUser = $id === null ? null : $this->provider->retrieveById($id);
    }

    public function check(): bool { return $this->user() !== null; }
    public function guest(): bool { return !$this->check(); }
    public function id(): int|string|null { $user = $this->user(); return $user === null ? null : $this->provider->identifier($user); }

    public function attempt(array $credentials, bool $regenerate = true): bool
    {
        $this->start();
        $user = $this->provider->retrieveByCredentials($credentials);
        if ($user === null || !$this->provider->validateCredentials($user, $credentials)) return false;
        $this->login($user, $regenerate);
        return true;
    }

    public function login(mixed $user, bool $regenerate = true): void
    {
        $this->start();
        if ($regenerate) session_regenerate_id(true);
        $_SESSION[$this->sessionKey] = $this->provider->identifier($user);
        $_SESSION['_synic_auth_time'] = time();
        $this->cachedUser = $user;
    }

    public function loginUsingId(int|string $id, bool $regenerate = true): bool
    {
        $user = $this->provider->retrieveById($id);
        if ($user === null) return false;
        $this->login($user, $regenerate);
        return true;
    }

    public function logout(): void
    {
        $this->start();
        unset($_SESSION[$this->sessionKey], $_SESSION['_synic_auth_time']);
        $this->cachedUser = null;
        session_regenerate_id(true);
    }

    public function invalidate(): void
    {
        $this->start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        $this->cachedUser = null;
    }
}
