<?php
namespace Synic\Packages\Auth;
/** Creates hashed bearer tokens so only the plaintext token returned at creation time is secret. */
final class ApiToken { public static function issue(string $name='token'):array{$plain=bin2hex(random_bytes(32));return ['name'=>$name,'token'=>$plain,'hash'=>hash('sha256',$plain),'created_at'=>gmdate(DATE_ATOM)];} public static function matches(string $plain,string $storedHash):bool{return hash_equals($storedHash,hash('sha256',$plain));} }
