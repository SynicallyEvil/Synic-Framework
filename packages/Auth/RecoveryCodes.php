<?php
namespace Synic\Packages\Auth;
/** Generates one-time 2FA recovery codes. Persist only hashes in real applications. */
final class RecoveryCodes { public static function generate(int $count=8):array{$out=[];for($i=0;$i<$count;$i++)$out[]=strtoupper(substr(bin2hex(random_bytes(8)),0,4).'-'.substr(bin2hex(random_bytes(8)),0,8));return $out;} public static function hashes(array $codes):array{return array_map(fn($c)=>hash('sha256',strtoupper(trim($c))),$codes);} public static function consume(string $code,array &$hashes):bool{$hash=hash('sha256',strtoupper(trim($code)));$i=array_search($hash,$hashes,true);if($i===false)return false;unset($hashes[$i]);$hashes=array_values($hashes);return true;} }
