<?php

namespace Library;

class Response
{
    public function __construct(
        private mixed $content = '',
        private int $status = 200,
        private array $headers = []
    ) {}

    public static function redirect(string $url, int $status = 302): self
    {
        return new self('', $status, ['Location' => $url]);
    }

    public static function json(mixed $data, int $status = 200): self
    {
        return new self(json_encode($data), $status, ['Content-Type' => 'application/json']);
    }

    public function withFlash(Session $session, string $key, string $value): self
    {
        $session->flash($key, $value);
        return $this;
    }

    public function send(): void
    {
        http_response_code($this->status);

        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }

        echo $this->content;
    }
}
