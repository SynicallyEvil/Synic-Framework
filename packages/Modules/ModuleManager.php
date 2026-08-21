<?php
namespace Synic\Packages\Modules;
final class ModuleManager {private array $modules=[]; public function add(Module $module):self{$this->modules[]=$module;return $this;} public function boot():void{foreach($this->modules as $m)$m->register();foreach($this->modules as $m)$m->boot();} public function all():array{return $this->modules;} }
