<?php

namespace Synic\Packages\Frontend\Pages;

use Synic\Core\Http\Response;

/**
 * Inertia-style page envelope without tying Synic to a JavaScript framework.
 * The same payload can be consumed by React, Vue, Svelte, or a custom adapter.
 */
final class Page
{
    public static function render(string $component, array $props = []): Response
    {
        return Response::json([
            'component' => $component,
            'props' => $props,
            'url' => $_SERVER['REQUEST_URI'] ?? '/',
        ]);
    }
}
