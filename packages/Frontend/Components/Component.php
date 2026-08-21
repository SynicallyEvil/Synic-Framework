<?php

namespace Synic\Packages\Frontend\Components;

/**
 * Base class for server-rendered UI components.
 *
 * Components stay framework-native PHP objects and render ordinary view files,
 * making them usable with zero JavaScript as well as HTMX/Live/SPA frontends.
 */
abstract class Component
{
    /** Return the dot-notation view name, e.g. components.card. */
    abstract public function view(): string;

    /** @return array<string,mixed> */
    public function data(): array { return get_object_vars($this); }

    public function render(): string
    {
        return view($this->view(), $this->data())->content;
    }

    public function __toString(): string
    {
        try { return $this->render(); } catch (\Throwable) { return ''; }
    }
}
