<?php

namespace Synic\Core;

use ReflectionClass;
use ReflectionNamedType;
use Synic\Core\Contracts\Container as ContainerContract;

/** Minimal PSR-11 compatible dependency injection container. */
final class Container implements ContainerContract
{
    private array $bindings = [];
    private array $instances = [];

    public function bind(string $abstract, callable|string|null $concrete = null, bool $singleton = false): void
    {
        $this->bindings[$abstract] = ['concrete' => $concrete ?? $abstract, 'singleton' => $singleton];
    }

    public function singleton(string $abstract, callable|string|null $concrete = null): void
    {
        $this->bind($abstract, $concrete, true);
    }

    public function has(string $id): bool
    {
        return isset($this->bindings[$id], $this->instances[$id]) || class_exists($id);
    }

    public function get(string $id): mixed
    {
        return $this->make($id);
    }

    public function instance(string $abstract, mixed $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    public function make(string $abstract): mixed
    {
        if (array_key_exists($abstract, $this->instances)) return $this->instances[$abstract];
        $binding = $this->bindings[$abstract] ?? ['concrete' => $abstract, 'singleton' => false];
        $concrete = $binding['concrete'];
        if (is_callable($concrete)) {
            $object = $concrete($this);
        } else {
            if (!class_exists($concrete)) throw new \RuntimeException("Cannot resolve {$abstract}: class {$concrete} not found.");
            $reflection = new ReflectionClass($concrete);
            $ctor = $reflection->getConstructor();
            if (!$ctor) {
                $object = new $concrete();
            } else {
                $args = [];
                foreach ($ctor->getParameters() as $parameter) {
                    $type = $parameter->getType();
                    if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                        $args[] = $this->make($type->getName());
                    } elseif ($parameter->isDefaultValueAvailable()) {
                        $args[] = $parameter->getDefaultValue();
                    } else {
                        throw new \RuntimeException("Cannot resolve parameter {$parameter->getName()} for {$concrete}.");
                    }
                }
                $object = $reflection->newInstanceArgs($args);
            }
        }
        if ($binding['singleton']) $this->instances[$abstract] = $object;
        return $object;
    }
}
