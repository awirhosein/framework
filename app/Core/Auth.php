<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    /**
     * Log in a user by storing their user ID in the session.
     */
    public function loginUsingId(int $id): void
    {
        session()->set('user_id', $id);
    }

    /**
     * Get the currently authenticated user, if any.
     */
    public function user(): ?User
    {
        return request()->user();
    }

    /**
     * Check if a user is currently authenticated.
     */
    public function check(): bool
    {
        return ! is_null(request()->user());
    }

    /**
     * Check if the current visitor is a guest (not authenticated).
     */
    public function guest(): bool
    {
        return is_null(request()->user());
    }

    /**
     * Log out the current user by removing their user ID from the session.
     */
    public function logout(): void
    {
        session()->remove('user_id');
    }
}