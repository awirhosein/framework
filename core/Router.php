<?php

namespace app\core;

class Router
{
    protected array $routes = [];

    public function get($path, $callback): void
    {
        $this->routes['get'][$path] = $callback;
    }

    public function post($path, $callback): void
    {
        $this->routes['post'][$path] = $callback;
    }

    public function resolve()
    {
        $path = request()->path();
        $method = request()->method();
        $callback = $this->routes[$method][$path] ?? false;

        if ($callback === false) {
            response()->setStatusCode(404);
            return $this->renderView('errors/404');
        }

        if (is_string($callback)) {
            return $this->renderView($callback);
        }

        if (is_array($callback)) {
            $callback[0] = new $callback[0];
        }

        return call_user_func($callback, request());
    }

    public function renderView(string $view, array $params = [])
    {
        $layoutContent = $this->layoutContent();
        $viewContent = $this->viewContent($view, $params);

        return str_replace('{{ content }}', $viewContent, $layoutContent);
    }

    protected function layoutContent()
    {
        ob_start();
        include_once root_dir() . "/views/layouts/main.php";
        return ob_get_clean();
    }

    protected function viewContent($view, array $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        ob_start();
        include_once root_dir() . "/views/$view.php";
        return ob_get_clean();
    }
}