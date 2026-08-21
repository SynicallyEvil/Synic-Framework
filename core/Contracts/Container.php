<?php

namespace Synic\Core\Contracts;

/** Synic container contract. Designed to remain compatible with PSR-11 semantics. */
interface Container
{
    public function get(string $id): mixed;
    public function has(string $id): bool;
    public function bind(string $abstract, callable|string|null $concrete = null, bool $singleton = false): void;
    public function singleton(string $abstract, callable|string|null $concrete = null): void;
    public function make(string $abstract): mixed;
}
