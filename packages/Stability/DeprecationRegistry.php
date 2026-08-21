<?php

namespace Synic\Packages\Stability;

/**
 * Tracks framework deprecations without forcing warnings into production HTML.
 * Libraries can register a deprecation and diagnostics can display it later.
 */
final class DeprecationRegistry
{
    private array $items = [];

    public function add(string $feature, string $replacement, string $removeIn): void
    {
        $this->items[$feature] = compact('feature', 'replacement', 'removeIn');
    }

    public function all(): array
    {
        return array_values($this->items);
    }

    public function has(string $feature): bool
    {
        return isset($this->items[$feature]);
    }
}
