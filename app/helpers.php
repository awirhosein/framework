<?php

use App\Core\Application;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

if (!function_exists('app')) {
    function app(): Application
    {
        return Application::$app;
    }
}

if (!function_exists('router')) {
    function router(): Router
    {
        return Application::$app->router;
    }
}

if (!function_exists('request')) {
    function request(): Request
    {
        return Application::$app->request;
    }
}

if (!function_exists('response')) {
    function response(): Response
    {
        return Application::$app->response;
    }
}

if (!function_exists('root_dir')) {
    function root_dir(): string
    {
        return Application::$ROOT_DIR;
    }
}