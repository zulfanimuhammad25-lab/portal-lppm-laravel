<?php

namespace App\Enums;

enum GrantStatus: string
{
    case Draft = 'draft';
    case Upcoming = 'upcoming';
    case Open = 'open';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Upcoming => 'Segera',
            self::Open => 'Dibuka',
            self::Closed => 'Ditutup',
        };
    }
}
