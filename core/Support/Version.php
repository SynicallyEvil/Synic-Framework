<?php

namespace Synic\Core\Support;

/**
 * Central framework version information.
 *
 * Keep public version checks in one place so CLI tools, diagnostics, packages,
 * and upgrade tooling do not need to parse composer.json at runtime.
 */
final class Version
{
    public const VERSION = '0.9.0';
    public const CHANNEL = 'stabilization';

    public static function string(): string
    {
        return self::VERSION;
    }
}
