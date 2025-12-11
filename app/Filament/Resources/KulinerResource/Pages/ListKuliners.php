<?php

namespace App\Filament\Resources\KulinerResource\Pages;

use App\Filament\Resources\KulinerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\TernaryFilter;

class ListKuliners extends ListRecords
{
    protected static string $resource = KulinerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
    
   
    // protected function getDefaultTableFilters(): array
    // {
    //     return [
    //         TernaryFilter::get('is_featured')->default(true),
    //     ];
    // }
    
  
    // protected function getTableQuery(): Builder
    // {
    //     return parent::getTableQuery()->where('is_featured', true);
    // }
    
    // CATATAN: Karena fungsi-fungsi di atas dihapus, kita kembali menggunakan
    // query default (yang menampilkan semua data) dan filter default dari KulinerResource.
}
