<?php

namespace App\Filament\Resources\LembagaPendidikanResource\Pages;

use App\Filament\Resources\LembagaPendidikanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLembagaPendidikan extends CreateRecord
{
    protected static string $resource = LembagaPendidikanResource::class;
    protected function getRedirectUrl(): string
    {
        // Menggunakan getUrl('index') akan mengarahkan kembali ke halaman list (index)
        return $this->getResource()::getUrl('index');
    }
}
