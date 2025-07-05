<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    const int STATUS_INACTIVE = 0;
    const int STATUS_ACTIVE = 1;
    const int STATUS_DELETED = 2;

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

    public static function create(array $data = [])
    {
        $data['status'] = self::STATUS_ACTIVE;
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

        return parent::create($data);
    }
}