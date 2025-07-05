<?php

namespace App\Core;

class View
{
    public function render(string $view, array $params = []): string
    {
        $view = $this->viewContent($view, $params);

        $layoutName = $this->layoutName($view);
        if (is_null($layoutName)) {
            return $view;
        }

        $layout = $this->layoutContent($layoutName);

        // Set page title
        $layout = str_replace('{{ title }}', $params['page_title'] ?? '', $layout);

        return str_replace('{{ content }}', $view, $layout);
    }

    protected function viewContent($view, array $params = []): ?string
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

    protected function layoutContent(string $name): ?string
    {
        ob_start();
        include_once base_path() . "/views/layouts/$name.php";
        return ob_get_clean();
    }
}