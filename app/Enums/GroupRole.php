<?php

namespace App\Enums;

enum GroupRole: string
{
    case Admin = 'admin';
    case Moderator = 'moderator';
    case GenericUser = 'generic_user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Moderator => 'Moderator',
            self::GenericUser => 'Anggota',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Admin => 'bg-primary',
            self::Moderator => 'bg-info text-dark',
            self::GenericUser => 'bg-secondary',
        };
    }
}
