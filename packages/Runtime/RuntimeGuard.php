<?php
namespace Synic\Packages\Runtime;
/** Long-running runtimes must clear request-scoped state between requests. */
final class RuntimeGuard {private array $resetters=[];public function resetWith(callable $callback):self{$this->resetters[]=$callback;return $this;}public function reset():void{foreach($this->resetters as $r)$r();}}
