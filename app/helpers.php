<?php

use App\Core\Application;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\Session;

if (! function_exists('app')) {
    function app(): Application
    {
        return Application::$app;
    }
}

if (! function_exists('router')) {
    function router(): Router
    {
        return app()->router;
    }
}

if (! function_exists('request')) {
    function request(): Request
    {
        return app()->request;
    }
}

if (! function_exists('response')) {
    function response(): Response
    {
        return app()->response;
    }
}

if (! function_exists('database')) {
    function database(): Database
    {
        return app()->database;
    }
}

if (! function_exists('session')) {
    function session(): Session
    {
        return app()->session;
    }
}

if (! function_exists('auth')) {
    function auth(): Auth
    {
        return app()->auth;
    }
}

if (! function_exists('view')) {
    /**
     * Render a view or return the View instance if no argument is passed.
     */
    function view(string $view = null, array $params = [])
    {
        if (is_null($view)) {
            return app()->view;
        }

        return app()->view->render($view, $params);
    }
}

if (! function_exists('base_path')) {
    function base_path(): string
    {
        return app()->basePath;
    }
}

if (! function_exists('dd')) {
    function dd(...$vars)
    {
        echo '<style>
                .dd-box {
                    background: #f0f0f0;
                    border: 1px solid #ccc;
                    border-left: 5px solid #6366f1;
                    padding: 16px;
                    margin: 20px;
                    font-family: Consolas, monospace;
                    font-size: 14px;
                    color: #111;
                    white-space: pre-wrap;
                    word-break: break-word;
                }
            </style>';

        foreach ($vars as $var) {
            echo '<div class="dd-box">';
            var_dump($var);
            echo '</div>';
        }
        die;
    }
}

if (! function_exists('dump')) {
    function dump(...$vars)
    {
        echo '<style>
                .dd-box {
                    background: #f0f0f0;
                    border: 1px solid #ccc;
                    border-left: 5px solid #6366f1;
                    padding: 16px;
                    margin: 20px;
                    font-family: Consolas, monospace;
                    font-size: 14px;
                    color: #111;
                    white-space: pre-wrap;
                    word-break: break-word;
                }
            </style>';

        foreach ($vars as $var) {
            echo '<div class="dd-box">';
            var_dump($var);
            echo '</div>';
        }
    }
}

if (! function_exists('old')) {
    /**
     * Retrieve old input value from session.
     */
    function old(string $name): string
    {
        return $_SESSION['_old'][$name] ?? '';
    }
}

if (! function_exists('error')) {
    /**
     * Get the first error message for a specific field.
     */
    function error(string $field): ?string
    {
        return $_SESSION['_errors'][$field][0] ?? null;
    }
}

if (! function_exists('env')) {
    /**
     * Get environment variable by key with optional default.
     */
    function env(string $key, string $default = null): ?string
    {
        return $_ENV[$key] ?? $default;
    }
}