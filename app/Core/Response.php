<?php

namespace App\Core;

class Response
{
    public function setStatusCode(int $code)
    {
        return http_response_code($code);
    }

    public function redirect(string $url, array $messages = [])
    {
        foreach ($messages as $key => $value) {
            session()->setFlash($key, $value);
        }

        header("Location: $url");
    }
}