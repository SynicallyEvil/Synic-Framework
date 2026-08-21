<?php

namespace Synic\Packages\Frontend\Live;

/** Maps stable component aliases to PHP classes, avoiding arbitrary class execution. */
final class LiveRegistry
{
    private array $components=[];
    public function register(string $alias,string $class):self{if(!is_subclass_of($class,LiveComponent::class))throw new \InvalidArgumentException("{$class} must extend LiveComponent");$this->components[$alias]=$class;return $this;}
    public function resolve(string $alias):LiveComponent{if(!isset($this->components[$alias]))throw new \RuntimeException('Unknown live component.');$class=$this->components[$alias];return new $class();}
    public function all():array{return $this->components;}
}
