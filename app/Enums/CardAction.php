<?php

namespace App\Enums;

enum CardAction: string
{
    case Created = 'created';
    case Requested = 'requested';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Moved = 'moved';
    case Updated = 'updated';

    public function label(): string
    {
        return match ($this) {
            self::Created => 'Dibuat',
            self::Requested => 'Diajukan',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::Moved => 'Dipindahkan',
            self::Updated => 'Diperbarui',
        };
    }
}
