<?php

namespace App\Core;

abstract class Controller
{
    public function render(string $view, array $params = [])
    {
        return router()->renderView($view, $params);
    }
}