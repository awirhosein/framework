<?php

namespace App\Core;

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