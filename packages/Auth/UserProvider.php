<?php

namespace Synic\Packages\Auth;

/** Contract allowing AuthManager to work with database, LDAP, API, or custom users. */
interface UserProvider
{
    public function retrieveById(int|string $id): mixed;
    public function retrieveByCredentials(array $credentials): mixed;
    public function validateCredentials(mixed $user, array $credentials): bool;
    public function identifier(mixed $user): int|string;
}
