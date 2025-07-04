<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\User;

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

    public function handleRegister(Request $request)
    {
        $model = new User();
        $model->loadData($request->body());

        if (!$model->validate()) {
            return $this->render('auth/register');
        }

        $model->save();

        response()->redirect('/', ['success' => 'User registered successfully!']);
    }
}