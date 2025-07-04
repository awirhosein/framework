<?php

namespace App\Models;

use App\Core\DBModel;

class User extends DBModel
{
    const int STATUS_INACTIVE = 0;
    const int STATUS_ACTIVE = 1;
    const int STATUS_DELETED = 2;

    public string $name;
    public string $email;
    public string $password;
    public int $status = self::STATUS_INACTIVE;
    public string $password_confirmation;

    public function tableName(): string
    {
        return 'users';
    }

    public function attributes(): array
    {
        return [
            'name', 'email', 'password', 'status',
        ];
    }

    public function rules(): array
    {
        return [
            'name' => [
                self::RULE_REQUIRED,
                [self::RULE_MIN, 3],
            ],
            'email' => [
                self::RULE_REQUIRED,
                self::RULE_EMAIL,
                [self::RULE_UNIQUE, self::class, 'email'],
            ],
            'password' => [
                self::RULE_REQUIRED,
                [self::RULE_MIN, 6],
            ],
            'password_confirmation' => [
                [self::RULE_MATCH, 'password'],
            ],
        ];
    }

    public function save()
    {
        $this->status = self::STATUS_INACTIVE;
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);

        return parent::save();
    }
}