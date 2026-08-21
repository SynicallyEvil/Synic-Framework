<?php
namespace Synic\Packages\Runtime;
/** Reset hooks for RoadRunner/Swoole/FrankenPHP-style persistent workers. */
final class Lifecycle { private array $resetters=[]; public function resetWith(callable $callback):self{$this->resetters[]=$callback;return $this;} public function reset():void{foreach($this->resetters as $r)$r();unset($GLOBALS['synic_request']);if(session_status()===PHP_SESSION_ACTIVE)session_write_close();} }
