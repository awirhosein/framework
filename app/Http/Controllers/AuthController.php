<?php

namespace App\Http\Controllers;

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

        // redirect back
        if ($data === false) {
            return $this->render('auth/register');
        }

        $user = User::create($data);

        auth()->loginUsingId($user->id);

        response()->redirect('/', ['success' => 'User registered successfully!']);
    }

    public function login()
    {
        return $this->render('auth/login');
    }

    public function handleLogin(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', ['min', 6]],
        ]);

        // redirect back
        if ($data === false) {
            return $this->render('auth/login');
        }

        $user = User::find([
            'email' => $request->email,
        ]);

        if (!$user) {
            $request->addError('email', 'Email or Password is incorrect');
            return $this->render('auth/login');
        }

        if (!password_verify($request->password, $user->password)) {
            $request->addError('email', 'Email or Password is incorrect');
            return $this->render('auth/login');
        }

        // login
        auth()->loginUsingId($user->id);

        response()->redirect('/', ['success' => 'User logged in successfully!']);
    }

    public function logout()
    {
        auth()->logout();

        response()->redirect('/', ['success' => 'User logged out successfully!']);
    }

    public function profile()
    {
        return $this->render('auth/profile');
    }
}