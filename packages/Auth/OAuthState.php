<?php
namespace Synic\Packages\Auth;
/** Session-bound OAuth state helper providing CSRF protection for authorization callbacks. */
final class OAuthState { public static function issue():string{if(session_status()!==PHP_SESSION_ACTIVE)session_start();$state=bin2hex(random_bytes(24));$_SESSION['_synic_oauth_state']=hash('sha256',$state);return $state;} public static function verify(string $state):bool{if(session_status()!==PHP_SESSION_ACTIVE)session_start();$expected=$_SESSION['_synic_oauth_state']??'';unset($_SESSION['_synic_oauth_state']);return $expected!==''&&hash_equals($expected,hash('sha256',$state));} }
