<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    public function loginUsingId(int $id): void
    {
        session()->set('user_id', $id);
    }

    public function user(): ?User
    {
        return request()->user();
    }

    public function check(): bool
    {
        return !is_null(request()->user());
    }

    public function guest(): bool
    {
        return is_null(request()->user());
    }

    public function logout(): void
    {
        session()->remove('user_id');
    }
}