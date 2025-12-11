<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AkreditasiLembaga: string implements HasLabel
{
    case A = 'A';
    case B = 'B';
    case C = 'C';
    case BelumTerakreditasi = 'belum_terakreditasi';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::A => 'Akreditasi A',
            self::B => 'Akreditasi B',
            self::C => 'Akreditasi C',
            self::BelumTerakreditasi => 'Belum Terakreditasi',
        };
    }
}