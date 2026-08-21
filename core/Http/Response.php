<?php

namespace Synic\Core\Http;

/** HTTP response object supporting text, JSON, redirects, and custom headers. */
class Response
{
    public function __construct(
        public string $content = '',
        public int $status = 200,
        public array $headers = ['Content-Type' => 'text/html; charset=UTF-8']
    ) {}

    public static function json(array|object $data, int $status = 200): self
    {
        return new self(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '{}', $status, ['Content-Type' => 'application/json; charset=UTF-8']);
    }

    public static function redirect(string $url, int $status = 302): self
    {
        return new self('', $status, ['Location' => $url]);
    }

    /** Add or replace a response header fluently. */
    public function header(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    public function send(): void
    {
        http_response_code($this->status);
        foreach ($this->headers as $name => $value) header("{$name}: {$value}");
        echo $this->content;
    }
}
