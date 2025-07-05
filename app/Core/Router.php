<?php

namespace App\Core;

use App\Core\Exceptions\NotFoundException;

class Router
{
    protected array $routes = [];
    protected array $middlewares = [];

    public function middleware(array|string $middleware)
    {
        if (is_string($middleware)) {
            $middleware = [$middleware];
        }

        $this->middlewares = $middleware;

        return $this;
    }

    public function get($path, $callback): void
    {
        $this->routes['get'][$path] = [
            'callback' => $callback,
            'middlewares' => $this->middlewares,
        ];

        $this->middlewares = [];
    }

    public function post($path, $callback): void
    {
        $this->routes['post'][$path] = [
            'callback' => $callback,
            'middlewares' => $this->middlewares,
        ];

        $this->middlewares = [];
    }

    public function resolve()
    {
        $path = request()->path();
        $method = request()->method();

        $callback = $this->routes[$method][$path]['callback'] ?? false;
        $middlewares = $this->routes[$method][$path]['middlewares'] ?? false;

        // not found
        if ($callback === false) {
            throw new NotFoundException();
        }

        // middleware
        if (!empty($middlewares)) {
            foreach ($middlewares as $middleware) {
                (new $middleware)->handle();
            }
        }

        // view
        if (is_string($callback)) {
            return view($callback);
        }

        // controller
        if (is_array($callback)) {
            $callback[0] = new $callback[0];
        }

        return call_user_func($callback, request());
    }
}