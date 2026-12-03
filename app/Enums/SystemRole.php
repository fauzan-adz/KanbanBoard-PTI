<?php

namespace App\Enums;

enum SystemRole: string
{
    case SuperAdmin = 'superadmin';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Superadmin',
            self::User => 'User',
        };
    }
}
