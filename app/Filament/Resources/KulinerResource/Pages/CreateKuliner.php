<?php

namespace App\Filament\Resources\KulinerResource\Pages;

use App\Filament\Resources\KulinerResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateKuliner extends CreateRecord
{
    protected static string $resource = KulinerResource::class;
    protected function getRedirectUrl(): string
        {
        // Mengarahkan pengguna kembali ke halaman List (index) Kuliner.
        return $this->getResource()::getUrl('index');
        }
}
