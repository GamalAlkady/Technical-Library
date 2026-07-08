<?php

namespace Library;

class View
{
    private string $basePath;
    private Session $session;

    public function __construct(?Session $session = null)
    {
        $this->basePath = dirname(__DIR__) . '/views';
        $this->session = $session ?? new Session();
    }

    public function render(string $template, array $data = [], ?string $layout = 'main'): string
    {
        $content = $this->partial($template, $data);

        if ($layout) {
            return $this->partial("layouts/{$layout}", [...$data, 'content' => $content]);
        }

        return $content;
    }

    public function partial(string $template, array $data = []): string
    {
        extract([...$data, 'session' => $this->session, 'view' => $this]);

        ob_start();
        include $this->basePath . '/' . $template . '.php';
        return ob_get_clean();
    }

    public function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTR, 'UTF-8');
    }

    public function flash(string $key): ?string
    {
        return $this->session->flash($key);
    }

    public function hasFlash(string $key): bool
    {
        return $this->session->hasFlash($key);
    }

    public function asset(string $path): string
    {
        return '/../public/' . ltrim($path, '/');
    }
}
