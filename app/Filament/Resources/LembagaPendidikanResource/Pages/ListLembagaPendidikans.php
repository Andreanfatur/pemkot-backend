<?php

namespace App\Filament\Resources\LembagaPendidikanResource\Pages;

use App\Filament\Resources\LembagaPendidikanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListLembagaPendidikans extends ListRecords
{
    protected static string $resource = LembagaPendidikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            
            // --- TOMBOL FILTER HEADER ---
            $this->getFilterButton('perguruan_tinggi', 'Universitas', 'primary'),
            $this->getFilterButton('sekolah', 'Sekolah', 'success'),
            $this->getFilterButton('pesantren', 'Pondok Pesantren', 'warning'),
            $this->getFilterButton(null, 'Semua Lembaga', 'secondary'), 
        ];
    }
    
    // Fungsi pembantu untuk membuat tombol filter yang memodifikasi URL
    protected function getFilterButton(?string $value, string $label, string $color): Actions\Action
    {
        // Solusi untuk RouteNotFoundException: Menggunakan getUrl('index')
        $baseUrl = LembagaPendidikanResource::getUrl('index');
        
        // Menghapus query string yang sudah ada agar tidak duplikat
        $baseUrl = strtok($baseUrl, '?'); 
        
        // Membangun URL baru dengan parameter 'jenis'
        $url = $value ? $baseUrl . '?jenis=' . $value : $baseUrl;
        
        // Menentukan apakah tombol ini harus terlihat 'aktif'
        $is_active = request()->query('jenis') === $value;

        return Actions\Action::make('filter_' . ($value ?? 'all'))
            ->label($label)
            ->color($is_active ? 'danger' : $color) 
            ->outlined(!$is_active) 
            ->url($url);
    }
    
    // Memodifikasi kueri tabel utama berdasarkan parameter 'jenis' di URL
    protected function getTableQuery(): Builder
    {
        $query = parent::getTableQuery();
        $jenisLembaga = request()->query('jenis'); 

        if ($jenisLembaga) {
            $query->where('jenis_lembaga', $jenisLembaga);
        }

        return $query;
    }
}