<?php

namespace Library;

class Router
{
    private array $routes = [];
    private array $globalMiddleware = [];

    public function addMiddleware(callable $middleware): void
    {
        $this->globalMiddleware[] = $middleware;
    }

    public function get(string $path, callable $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, callable $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    private function addRoute(string $method, string $path, callable $handler, array $middleware): void
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(Request $request, Session $session): Response
    {
        $method = $request->method();
        $uri = $request->uri();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                $chain = [
                    ...$this->globalMiddleware,
                    ...$route['middleware'],
                    $route['handler'],
                ];

                return $this->runChain($chain, $request, $session, $params);
            }
        }

        return new Response('404 Not Found', 404);
    }

    private function runChain(array $chain, Request $request, Session $session, array $params): Response
    {
        $next = function (Request $request, Session $session, array $params) use (&$chain): Response {
            $handler = array_shift($chain);
            if ($handler === null) {
                return new Response('', 500);
            }
            return $handler($request, $session, $params, $next);
        };

        return $next($request, $session, $params);
    }
}
