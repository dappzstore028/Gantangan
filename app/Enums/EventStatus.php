<?php

namespace App\Enums;

enum EventStatus: string
{
    case Open = 'open';
    case Judging = 'judging';
    case Finished = 'finished';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Pendaftaran dibuka',
            self::Judging => 'Penjurian berlangsung',
            self::Finished => 'Selesai',
        };
    }
}
