<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Juri = 'juri';
    case Peserta = 'peserta';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Juri => 'Juri',
            self::Peserta => 'Peserta',
        };
    }
}
