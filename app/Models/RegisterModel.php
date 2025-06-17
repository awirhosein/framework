<?php

namespace App\Models;

use App\Core\Model;

class RegisterModel extends Model
{
    public string $name;
    public string $email;
    public string $password;
    public string $password_confirmation;

    public function rules(): array
    {
        return [
            'name' => [self::RULE_REQUIRED, [self::RULE_MIN, 3]],
            'email' => [self::RULE_REQUIRED, self::RULE_EMAIL],
            'password' => [self::RULE_REQUIRED, [self::RULE_MIN, 6]],
            'password_confirmation' => [self::RULE_REQUIRED, [self::RULE_MATCH, 'password']],
        ];
    }

    public function register()
    {
        echo 'creating new user';
    }
}