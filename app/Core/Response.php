<?php

namespace App\Core;

class Response
{
    /**
     * Set the HTTP status code.
     */
    public function setStatusCode(int $code)
    {
        return http_response_code($code);
    }

    /**
     * Redirect to a different URL and optionally set flash messages.
     */
    public function redirect(string $url, array $messages = []): void
    {
        foreach ($messages as $key => $value) {
            session()->setFlash($key, $value);
        }

        header("Location: $url");
        exit;
    }
}