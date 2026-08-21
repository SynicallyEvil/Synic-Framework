<?php
namespace Synic\Packages\Observability;
/** Registry for application health checks. Checks return bool or a descriptive array. */
final class HealthRegistry { private array $checks=[]; public function add(string $name, callable $check): self {$this->checks[$name]=$check; return $this;} public function run(): array {$out=[]; foreach($this->checks as $name=>$check){try{$r=$check();$out[$name]=is_array($r)?$r:['ok'=>(bool)$r];}catch(\Throwable $e){$out[$name]=['ok'=>false,'error'=>$e->getMessage()];}} return $out;} public function healthy(): bool {foreach($this->run() as $r) if(!($r['ok']??false)) return false; return true;} }
