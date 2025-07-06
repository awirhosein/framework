<?php

namespace App\Core;

class View
{
    /**
     * Render a view with optional parameters and layout.
     */
    public function render(string $view, array $params = []): string
    {
        // Render the raw view content (without layout)
        $viewContent = $this->viewContent($view, $params);

        // Extract the layout name from view if "@extends" is defined
        $layoutName = $this->layoutName($viewContent);

        // If no layout is specified, return just the view content
        if (is_null($layoutName)) {
            return $viewContent;
        }

        // Render layout content and inject view + title
        $layout = $this->layoutContent($layoutName);

        $layout = str_replace('{{ title }}', $params['page_title'] ?? '', $layout);

        return str_replace('{{ content }}', $viewContent, $layout);
    }

    /**
     * Loads and renders the raw view file with given parameters.
     */
    protected function viewContent($view, array $params = []): ?string
    {
        // Extract parameters as variables in local scope
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        ob_start();
        include_once base_path() . "/views/$view.php";
        return ob_get_clean();
    }

    /**
     * Extracts the layout name from an `@extends` directive in the view.
     * Also removes the directive from the view content.
     */
    protected function layoutName(string &$viewContent): ?string
    {
        preg_match("/@extends\(['\"](.*?)['\"]\)/", $viewContent, $matches);

        if (empty($matches[1])) {
            return null;
        }

        // Remove the @extends directive from the view
        $viewContent = str_replace($matches[0], '', $viewContent);

        return $matches[1];
    }

    /**
     * Loads the layout file by name.
     */
    protected function layoutContent(string $name): ?string
    {
        ob_start();
        include_once base_path() . "/views/layouts/$name.php";
        return ob_get_clean();
    }
}