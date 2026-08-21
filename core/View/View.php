<?php

namespace Synic\Core\View;

/** Plain-PHP view renderer. Other engines can implement the same public API. */
final class View
{
    public function __construct(private string $basePath) {}

    public function render(string $name, array $data = []): string
    {
        $file = $this->basePath . DIRECTORY_SEPARATOR . str_replace('.', DIRECTORY_SEPARATOR, $name) . '.php';
        if (!is_file($file)) throw new \RuntimeException("View {$name} not found at {$file}");
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string)ob_get_clean();
    }
}
