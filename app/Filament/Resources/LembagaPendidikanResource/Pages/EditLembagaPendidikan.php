<?php

namespace App\Filament\Resources\LembagaPendidikanResource\Pages;

use App\Filament\Resources\LembagaPendidikanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLembagaPendidikan extends EditRecord
{
    protected static string $resource = LembagaPendidikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        // Menggunakan getUrl('index') akan mengarahkan kembali ke halaman list (index)
        return $this->getResource()::getUrl('index');
    }
}
