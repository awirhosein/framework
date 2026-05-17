<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth/register', ['page_title' => 'Register']);
    }

    public function handleRegister(Request $request)
    {
        $data = $request->validate([
            'name'                  => ['required', ['min', 3]],
            'email'                 => ['required', 'email', ['unique', User::class, 'email']],
            'password'              => ['required', ['min', 6]],
            'password_confirmation' => [['match', 'password']],
        ]);

        // redirect back
        if ($data === false) {
            return $this->register();
        }

        $user = User::create($data);

        auth()->loginUsingId($user->id);

        response()->redirect('/', ['success' => 'User registered successfully!']);
    }

    public function login()
    {
        return view('auth/login', ['page_title' => 'Login']);
    }

    public function handleLogin(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', ['min', 6]],
        ]);

        // redirect back
        if ($data === false) {
            return $this->login();
        }

        $user = User::find(['email' => $request->email]);

        if (! $user || ! password_verify($request->password, $user->password)) {
            $request->addError('email', 'Email or Password is incorrect');
            return $this->login();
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
        return view('auth/profile', ['page_title' => 'Profile']);
    }
}