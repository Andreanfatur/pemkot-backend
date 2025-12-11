<?php

namespace App\Filament\Resources\SejarahResource\Pages;

use App\Filament\Resources\SejarahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSejarah extends EditRecord
{
    protected static string $resource = SejarahResource::class;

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
