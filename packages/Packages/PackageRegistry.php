<?php

namespace Synic\Packages\Packages;

/** Runtime registry for first-party and third-party Synic packages. */
final class PackageRegistry
{
    private array $packages = [];

    public function register(string $name, string $version = 'dev', array $metadata = []): self
    {
        $this->packages[$name] = ['name'=>$name, 'version'=>$version, 'metadata'=>$metadata];
        return $this;
    }

    public function has(string $name): bool { return isset($this->packages[$name]); }
    public function get(string $name): ?array { return $this->packages[$name] ?? null; }
    public function all(): array { ksort($this->packages); return array_values($this->packages); }
}
