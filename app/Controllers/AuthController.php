<?php

namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller
{
    public function login()
    {
        return $this->render('auth/login');
    }

    public function handleLogin()
    {
        return 'handle login';
    }

    public function register()
    {
        return $this->render('auth/register');
    }

    public function handleRegister()
    {
        return 'handle register';
    }
}