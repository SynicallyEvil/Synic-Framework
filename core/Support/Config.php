<?php

namespace Synic\Core\Support;

/** Loads PHP config files lazily and supports dot notation. */
final class Config
{
    /** @var array<string,array<string,mixed>> */
    private array $items = [];

    public function __construct(private string $path) {}

    public function get(string $key, mixed $default = null): mixed
    {
        [$file, $nested] = array_pad(explode('.', $key, 2), 2, null);
        if (!array_key_exists($file, $this->items)) {
            $configFile = $this->path . DIRECTORY_SEPARATOR . $file . '.php';
            $this->items[$file] = is_file($configFile) ? require $configFile : [];
        }
        $value = $this->items[$file];
        if ($nested === null) return $value;
        foreach (explode('.', $nested) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) return $default;
            $value = $value[$segment];
        }
        return $value;
    }
}
