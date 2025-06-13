<?php

namespace app\core;

class Router
{
    public function __construct(
        public Request $request
    ) {
    }

    protected array $routes = [];

    public function get($path, $callback): void
    {
        $this->routes['get'][$path] = $callback;
    }

    public function resolve()
    {
        $path = $this->request->getPath();
        $method = $this->request->getMethod();
        $callback = $this->routes[$method][$path] ?? false;

        if ($callback === false) {
            return "Not found";
        }

        if (is_string($callback)) {
            return $this->renderView($callback);
        }

        return call_user_func($callback);
    }

    public function renderView(string $view)
    {
        include_once __DIR__ . "/../views/$view.php";
    }
}