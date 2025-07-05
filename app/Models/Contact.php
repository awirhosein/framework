<?php

namespace App\Models;

use App\Core\Model;

class Contact extends Model
{
    public function tableName(): string
    {
        return 'contacts';
    }

    public function attributes(): array
    {
        return [
            'name', 'email', 'message',
        ];
    }
}