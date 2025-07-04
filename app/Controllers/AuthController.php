<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function register()
    {
        return $this->render('auth/register');
    }

    public function handleRegister(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', ['min', 3],],
            'email' => ['required', 'email', ['unique', User::class, 'email']],
            'password' => ['required', ['min', 6]],
            'password_confirmation' => [['match', 'password']],
        ]);

        if ($data === false) {
            return $this->render('auth/register');
        }

        (new User)->create($data);

        response()->redirect('/', ['success' => 'User registered successfully!']);
    }

    public function login()
    {
        return $this->render('auth/login');
    }

    public function handleLogin()
    {
        return 'handle login';
    }
}