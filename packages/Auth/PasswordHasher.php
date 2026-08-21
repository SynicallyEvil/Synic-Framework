<?php
namespace Synic\Packages\Auth;
/** Password helper using PHP's current recommended password algorithm. */
final class PasswordHasher { public function make(string $value): string {return password_hash($value,PASSWORD_DEFAULT);} public function check(string $value,string $hash): bool {return password_verify($value,$hash);} public function needsRehash(string $hash): bool {return password_needs_rehash($hash,PASSWORD_DEFAULT);} }
