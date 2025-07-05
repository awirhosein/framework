<?php

namespace App\Http\Middlewares;

use App\Core\Exceptions\UnauthenticatedException;
use App\Core\Middleware;

class AuthMiddleware extends Middleware
{
    public function handle()
    {
        if (auth()->guest()) {
            throw new UnauthenticatedException();
        }
    }
}