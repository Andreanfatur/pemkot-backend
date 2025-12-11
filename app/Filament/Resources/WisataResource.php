<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WisataResource\Pages;
use App\Models\Wisata;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

// Import Tambahan
use Filament\Forms\Components\TextInput; 
use Filament\Forms\Components\Textarea; 
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section; // Untuk Section (tidak terpakai saat ini, tapi baik dipertahankan)
use Filament\Forms\Components\Toggle; // Untuk Toggle (tidak terpakai saat ini, tapi baik dipertahankan)
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn; // Untuk IconColumn
use Filament\Tables\Actions\Action; // Untuk Action
use Filament\Notifications\Notification; // Untuk Notifikasi

/**
 * Resource untuk mengelola model Wisata (Tempat Wisata).
 */
class WisataResource extends Resource
{
    // Mengaitkan Resource ini dengan model Eloquent Wisata
    protected static ?string $model = Wisata::class;

    // Ikon navigasi di sidebar
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Wisata';

    /**
     * Mendefinisikan struktur formulir (Create/Edit) untuk Wisata.
     */
    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            // Input Nama Wisata
            TextInput::make('nama')
                ->required()
                ->maxLength(255)
                ->label('Nama Tempat Wisata'),

            // Input Lokasi/Alamat Singkat
            TextInput::make('lokasi')
                ->required()
                ->maxLength(255)
                ->label('Lokasi/Alamat Singkat'),
                
            // Input Link Google Maps (URL)
            TextInput::make('google_maps_link')
                ->label('Tautan Google Maps (URL)')
                ->url() // Menambah validasi format URL
                ->nullable() // Boleh kosong
                ->maxLength(255)
                ->prefixIcon('heroicon-o-map-pin'),
            
            // Input Deskripsi (Textarea, mengambil lebar penuh)
            Textarea::make('deskripsi')
                ->required()
                ->label('Deskripsi Lengkap')
                ->rows(5)
                ->columnSpanFull(), 

            // Input Gambar Utama (FileUpload)
            FileUpload::make('gambar')
                ->label('Gambar Utama')
                ->image() // Hanya menerima file gambar
                ->disk('public') // Menyimpan di disk 'public'
                ->directory('wisata-images') // Menyimpan di folder 'wisata-images'
                ->nullable()
                ->columnSpanFull(),
                
            // Catatan: Kolom prioritas_landing_page biasanya diatur menggunakan Toggle
            // di Form, tetapi pada kode ini tidak ada. Jika diperlukan, dapat ditambahkan
            // di sini: `Toggle::make('prioritas_landing_page')->label('Prioritas LP')`
        ]);
    }

    /**
     * Mendefinisikan struktur tabel untuk menampilkan daftar Wisata.
     */
    public static function table(Table $table): Table
    {
    return $table
        ->columns([
            // Kolom Gambar
            ImageColumn::make('gambar')
                ->label('Gambar')
                ->disk('public')
                ->width(100)
                ->height(50),
            
            // Kolom Icon status Prioritas Landing Page
            IconColumn::make('prioritas_landing_page')
                ->label('Prioritas (LP)')
                ->boolean() // Menampilkan ikon centang/silang
                ->sortable(),
            
            // Kolom Nama (dapat diurutkan dan dicari)
            TextColumn::make('nama')
                ->label('Nama Wisata')
                ->sortable()
                ->searchable(),

            // Kolom Lokasi (dapat diurutkan dan dicari)
            TextColumn::make('lokasi')
                ->sortable()
                ->searchable(),
                
            // Kolom Tautan Google Maps
            TextColumn::make('google_maps_link')
                ->label('Tautan Maps')
                ->url(fn ($record) => $record->google_maps_link) // Menjadikan teks sebagai link
                ->openUrlInNewTab() // Membuka di tab baru
                ->icon('heroicon-o-map-pin') 
                ->limit(30)
                ->toggleable(isToggledHiddenByDefault: true), // Sembunyikan secara default

            // Kolom Deskripsi (Batasi panjangnya)
            TextColumn::make('deskripsi')
                ->limit(50)
                ->tooltip(fn ($state) => $state) // Menampilkan deskripsi penuh saat di-hover
                ->wrap(), // Memungkinkan teks membungkus baris

            // Kolom Waktu Dibuat (disembunyikan secara default)
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([
            // Filter Lokasi (Select filter berdasarkan nilai unik di kolom 'lokasi')
            \Filament\Tables\Filters\SelectFilter::make('lokasi')
                ->label('Filter Lokasi')
                ->options(fn () => \App\Models\Wisata::pluck('lokasi', 'lokasi')->toArray()),
                
            // Filter Ternary (Ya/Tidak/Semua) untuk status prioritas
            \Filament\Tables\Filters\TernaryFilter::make('prioritas_landing_page')
                ->label('Prioritas Landing Page')
                ->trueLabel('Hanya Prioritas')
                ->falseLabel('Non-Prioritas')
                ->indicator('Prioritas LP')
                ->placeholder('Semua Wisata'),
        ])
        ->actions([
            // Aksi Kustom: Toggle Prioritas dengan Logika Batas 10
            Action::make('toggle_prioritas')
                // Label Aksi (dinamis)
                ->label(fn (Wisata $record): string => $record->prioritas_landing_page ? 'Hapus Prioritas' : 'Jadikan Prioritas')
                // Ikon Aksi (dinamis)
                ->icon(fn (Wisata $record): string => $record->prioritas_landing_page ? 'heroicon-s-x-circle' : 'heroicon-s-star')
                // Warna Aksi (dinamis)
                ->color(fn (Wisata $record): string => $record->prioritas_landing_page ? 'warning' : 'success')
                ->requiresConfirmation()
                ->action(function (Wisata $record): void {
                    // Cek jika saat ini sudah diprioritaskan
                    if ($record->prioritas_landing_page) {
                        // Jika true, nonaktifkan saja (toggle off)
                        $record->prioritas_landing_page = false;
                        $record->save();
                        
                        Notification::make()->title('Prioritas Dihapus')->success()->send();
                    } else {
                        // Logika untuk mengaktifkan item
                        $limit = 10;
                        
                        // 1. Hitung jumlah item yang sudah diprioritaskan
                        $prioritasCount = Wisata::where('prioritas_landing_page', true)->count();
                        
                        if ($prioritasCount >= $limit) {
                            // 2. Jika batas terlampaui, cari item terlama (berdasarkan updated_at terkecil)
                            $oldestPrioritas = Wisata::where('prioritas_landing_page', true)
                                ->orderBy('updated_at', 'asc') // Item yang paling lama diaktifkan
                                ->first(); 
                            
                            if ($oldestPrioritas) {
                                // 3. Nonaktifkan item terlama tersebut
                                $oldestPrioritas->prioritas_landing_page = false;
                                $oldestPrioritas->save();
                                
                                // Kirim notifikasi tentang item yang dinonaktifkan
                                Notification::make()
                                    ->title('Batas Prioritas Terlampaui')
                                    ->body('Item lama ("' . $oldestPrioritas->nama . '") telah dinonaktifkan untuk memberi tempat bagi item ini.')
                                    ->warning()
                                    ->send();
                            }
                        }
                        
                        // 4. Aktifkan item saat ini (otomatis menjadi yang terbaru)
                        $record->prioritas_landing_page = true;
                        $record->save();
                        
                        Notification::make()->title('Prioritas Diaktifkan')->success()->send();
                    }
                }),
            // Aksi Edit standar
            \Filament\Tables\Actions\EditAction::make(),
            // Aksi Delete standar
            \Filament\Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            // Grup Aksi Massal
            \Filament\Tables\Actions\BulkActionGroup::make([
                // Aksi Hapus Massal
                \Filament\Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    /**
     * Mendefinisikan Relasi untuk Resource ini (saat ini kosong).
     */
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    /**
     * Mendefinisikan Halaman-halaman yang terkait dengan Resource ini.
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWisatas::route('/'),
            'create' => Pages\CreateWisata::route('/create'),
            'edit' => Pages\EditWisata::route('/{record}/edit'),
        ];
    }
    
    // getEloquentQuery tidak didefinisikan secara eksplisit, menggunakan default base query.
}