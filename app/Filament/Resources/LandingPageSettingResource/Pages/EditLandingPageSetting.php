<?php

namespace App\Filament\Resources\LandingPageSettingResource\Pages;

use App\Filament\Resources\LandingPageSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditLandingPageSetting extends EditRecord
{
    protected static string $resource = LandingPageSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
    
    /**
     * Override fungsi resolveRecord untuk selalu memastikan record ID 1 ada
     * dan mengatasi isu BindingResolutionException.
     */
    protected function resolveRecord(int|string $key): Model
    {
        // Secara eksplisit mencari atau membuat record dengan ID 1
        $record = $this->getModel()::firstOrCreate(['id' => 1]);
        $this->record = $record; // Penting: atur properti record di sini
        
        return $record;
    }
    
    /**
     * Mutate data sebelum diisi ke form.
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Tidak perlu firstOrCreate lagi di sini, cukup return data
        return $data;
    }

    /**
     * Arahkan kembali ke rute index/edit setelah penyimpanan.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
