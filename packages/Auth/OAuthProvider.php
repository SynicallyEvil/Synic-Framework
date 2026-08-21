<?php
namespace Synic\Packages\Auth;
/** Adapter contract for Google, GitHub, Discord, Microsoft, OIDC, etc. */
interface OAuthProvider { public function authorizationUrl(string $state,array $scopes=[]):string; public function exchange(string $code):array; public function user(array $token):array; }
