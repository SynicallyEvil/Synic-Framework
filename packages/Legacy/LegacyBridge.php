<?php
namespace Synic\Packages\Legacy;
/** Helpers for incrementally adopting Synic inside an existing PHP application. */
final class LegacyBridge { public static function include(string $file,array $data=[]): mixed {if(!is_file($file)) throw new \RuntimeException("Legacy file not found: {$file}"); extract($data,EXTR_SKIP); return include $file;} public static function importSession(array $legacy):void{if(session_status()!==PHP_SESSION_ACTIVE) session_start(); foreach($legacy as $k=>$v) $_SESSION[$k]=$v;} }
