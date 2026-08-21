<?php

namespace Synic\Packages\Auth;

use Synic\Core\Database\Model;

/**
 * Database-backed user provider built on a Synic model class.
 *
 * It keeps AuthManager independent from the ORM while offering a first-party
 * adapter for the common database-user case.
 */
final class DatabaseUserProvider implements UserProvider
{
    /** @param class-string<Model> $modelClass */
    public function __construct(
        private string $modelClass,
        private string $loginKey = 'email',
        private string $passwordKey = 'password'
    ) {}

    public function retrieveById(int|string $id): mixed
    {
        $class = $this->modelClass;
        return $class::find($id);
    }

    public function retrieveByCredentials(array $credentials): mixed
    {
        $value = $credentials[$this->loginKey] ?? null;
        if ($value === null) return null;
        $class = $this->modelClass;
        return $class::query()->where($this->loginKey, $value)->first();
    }

    public function validateCredentials(mixed $user, array $credentials): bool
    {
        if (!$user instanceof Model) return false;
        $plain = (string)($credentials['password'] ?? '');
        $stored = (string)$user->getAttribute($this->passwordKey, '');
        if ($plain === '' || $stored === '') return false;
        return password_verify($plain, $stored);
    }

    public function identifier(mixed $user): int|string
    {
        if (!$user instanceof Model || $user->getKey() === null) throw new \InvalidArgumentException('Authenticated user has no primary key.');
        return $user->getKey();
    }
}
