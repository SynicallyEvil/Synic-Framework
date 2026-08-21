<?php

namespace Synic\Packages\Auth;

/** Small provider useful for tests, prototypes, and custom adapters. */
final class ArrayUserProvider implements UserProvider
{
    public function __construct(private array $users, private string $idKey='id', private string $loginKey='email', private string $passwordKey='password') {}
    public function retrieveById(int|string $id): mixed { foreach($this->users as $u) if(($u[$this->idKey]??null)==$id) return $u; return null; }
    public function retrieveByCredentials(array $credentials): mixed { $value=$credentials[$this->loginKey]??null; foreach($this->users as $u) if(($u[$this->loginKey]??null)===$value) return $u; return null; }
    public function validateCredentials(mixed $user,array $credentials): bool { if(!is_array($user)) return false; $plain=(string)($credentials['password']??''); $stored=(string)($user[$this->passwordKey]??''); return password_get_info($stored)['algoName']!=='unknown' ? password_verify($plain,$stored) : hash_equals($stored,$plain); }
    public function identifier(mixed $user): int|string { return is_array($user) ? $user[$this->idKey] : $user->{$this->idKey}; }
}
