<?php

namespace App\Services;

/** Example injectable service proving automatic dependency resolution works. */
final class Greeter
{
    public function greet(string $name): string { return "Hello, {$name}, from an injected Synic service."; }
}
