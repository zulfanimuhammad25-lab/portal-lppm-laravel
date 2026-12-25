<?php

namespace App\Enums;

enum GrantCategory: string
{
    case Penelitian = 'penelitian';
    case Pengabdian = 'pengabdian';

    public function label(): string
    {
        return $this === self::Penelitian ? 'Penelitian' : 'Pengabdian';
    }
}
