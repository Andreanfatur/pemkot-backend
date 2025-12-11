<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum JenisLembaga: string implements HasLabel
{
    case PerguruanTinggi = 'perguruan_tinggi';
    case Sekolah = 'sekolah';
    case Pesantren = 'pesantren';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PerguruanTinggi => 'Perguruan Tinggi',
            self::Sekolah => 'Sekolah',
            self::Pesantren => 'Pesantren',
        };
    }
}