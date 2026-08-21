<?php

namespace Synic\Packages\Frontend\Htmx;

use Synic\Core\Http\Request;
use Synic\Core\Http\Response;

/** HTMX request detection and response helpers. */
final class Htmx
{
    public static function isRequest(Request $request): bool
    {
        return strtolower((string)$request->header('HX-Request', '')) === 'true';
    }

    /** Render an HTML fragment and optionally trigger a browser-side HTMX event. */
    public static function fragment(string $view, array $data = [], ?string $trigger = null): Response
    {
        $response = view($view, $data);
        if ($trigger !== null) $response->header('HX-Trigger', $trigger);
        return $response;
    }
}
