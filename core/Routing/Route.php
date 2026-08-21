<?php

namespace Synic\Core\Routing;

/** Represents one registered route and its metadata. */
final class Route
{
    public ?string $name = null;
    public array $middleware = [];

    public function __construct(public string $method, public string $path, public mixed $handler) {}

    public function name(string $name): self { $this->name = $name; return $this; }
    public function middleware(string|array $middleware): self
    {
        $this->middleware = array_merge($this->middleware, (array)$middleware);
        return $this;
    }
}
