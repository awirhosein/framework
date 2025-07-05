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
            return $this->renderView($callback);
        }

        // controller
        if (is_array($callback)) {
            $callback[0] = new $callback[0];
        }

        return call_user_func($callback, request());
    }

    public function renderView(string $view, array $params = []): string
    {
        $view = $this->viewContent($view, $params);

        $layoutName = $this->layoutName($view);
        if (is_null($layoutName)) {
            return $view;
        }

        $layout = $this->layoutContent($layoutName);

        return str_replace('{{ content }}', $view, $layout);
    }

    protected function viewContent($view, array $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        ob_start();
        include_once base_path() . "/views/$view.php";
        return ob_get_clean();
    }

    protected function layoutName(string &$view): ?string
    {
        preg_match("/@extends\(['\"](.*?)['\"]\)/", $view, $matches);

        if (empty($matches[1])) {
            return null;
        }

        $view = str_replace($matches[0], '', $view);

        return $matches[1];
    }

    protected function layoutContent(string $name)
    {
        ob_start();
        include_once base_path() . "/views/layouts/$name.php";
        return ob_get_clean();
    }
}