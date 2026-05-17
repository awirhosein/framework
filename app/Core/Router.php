<?php

namespace App\Core;

use App\Core\Exceptions\NotFoundException;

class Router
{
    protected array $routes = [];
    protected array $middlewares = [];

    /**
     * Attach middleware(s) to the next registered route.
     */
    public function middleware(array|string $middleware): static
    {
        $this->middlewares = (array) $middleware;

        return $this;
    }

    /**
     * Register a GET route.
     */
    public function get(string $path, callable|string|array $callback): void
    {
        $this->addRoute('get', $path, $callback);
    }

    /**
     * Register a POST route.
     */
    public function post(string $path, callable|string|array $callback): void
    {
        $this->addRoute('post', $path, $callback);
    }

    /**
     * Internal method to register a route with its method and middleware.
     */
    protected function addRoute(string $method, string $path, callable|string|array $callback)
    {
        $this->routes[$method][$path] = [
            'callback'    => $callback,
            'middlewares' => $this->middlewares,
        ];

        // Reset middlewares after assignment
        $this->middlewares = [];
    }

    /**
     * Resolve the current request and execute its callback or throw a NotFoundException.
     */
    public function resolve()
    {
        $path = request()->path();
        $method = request()->method();

        $route = $this->routes[$method][$path] ?? null;

        if (! $route) {
            throw new NotFoundException();
        }

        // Apply middleware(s)
        foreach ($route['middlewares'] as $middleware) {
            (new $middleware)->handle();
        }

        $callback = $route['callback'];

        // If the callback is a string, treat it as a view name
        if (is_string($callback)) {
            return view($callback);
        }

        // If the callback is a controller array [ControllerClass, 'method']
        if (is_array($callback)) {
            $callback[0] = new $callback[0];
        }

        // Finally, execute the callback with the request
        return call_user_func($callback, request());
    }
}