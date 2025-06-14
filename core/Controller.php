<?php

namespace app\core;

class Controller
{
    public function render(string $view, array $params = [])
    {
        return router()->renderView($view, $params);
    }
}