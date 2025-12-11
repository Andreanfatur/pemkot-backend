<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KulinerResource\Pages;
use App\Models\Kuliner;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea; // Tetap ada, tapi tidak digunakan
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action; 
use Filament\Notifications\Notification; 
use Filament\Forms\Components\RichEditor; // Import RichEditor


/**
 * Resource untuk mengelola model Kuliner (Restoran/Tempat Makan).
 */
class KulinerResource extends Resource
{
    // Mengaitkan Resource ini dengan model Eloquent Kuliner
    protected static ?string $model = Kuliner::class;
    // Ikon navigasi di sidebar
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Kuliner';

    /**
     * Mendefinisikan struktur formulir (Create/Edit) untuk Kuliner.
     */
    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            // Layout Utama menggunakan Grid 3 kolom (2 untuk Info Restoran, 1 untuk Foto)
            Grid::make(3)
                ->schema([
                    // Kolom Kiri (2/3 lebar): Informasi Dasar Restoran
                    Section::make('Informasi Dasar Restoran')
                        ->columnSpan(2) 
                        ->description('Masukkan judul, jam operasional, dan lokasi.')
                        ->schema([
                            // Baris 1: Nama Restoran
                            Grid::make(1) // Menggunakan Grid 1 kolom di sini
                                ->schema([
                                    TextInput::make('nama_restoran') 
                                        ->required()
                                        ->maxLength(255)
                                        ->label('Nama Restoran'),
                                    
                                ]),
                            
                            // Baris 2: Jam Operasional (2 kolom)
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('jam_buka') // Input Jam Buka
                                        ->label('Jam Buka (Contoh: 08:00)')
                                        ->maxLength(50)
                                        ->placeholder('08:00')
                                        ->nullable(),
                                    
                                    TextInput::make('jam_tutup') // Input Jam Tutup
                                        ->label('Jam Tutup (Contoh: 22:00)')
                                        ->maxLength(50)
                                        ->placeholder('22:00 atau 24 Jam')
                                        ->nullable(),
                                ]),
                                
                            // Baris 3: Alamat & Link Gmaps (1 kolom penuh)
                            TextInput::make('alamat') 
                                ->required()
                                ->maxLength(255)
                                ->label('Alamat Lengkap')
                                ->columnSpanFull(),
                            
                            TextInput::make('google_maps_link') 
                                ->label('Link Google Maps (URL)')
                                ->url() // Validasi URL
                                ->nullable()
                                ->prefixIcon('heroicon-o-map-pin')
                                ->columnSpanFull(),
                        ])
                        ->columns(1), // Meskipun dalamnya ada Grid, Section ini mengatur tata letak luarnya ke 1 kolom

                    // Kolom Kanan (1/3 lebar): Gambar Utama
                    Section::make('Foto Utama')
                        ->columnSpan(1)
                        ->schema([
                            FileUpload::make('gambar')
                                ->label('Gambar Utama Restoran')
                                ->image()
                                ->disk('public')
                                ->directory('kuliner-images')
                                ->imageEditor() // Memungkinkan pengeditan gambar
                                ->nullable()
                                ->columnSpanFull(),
                        ]),
                ]),

            // Deskripsi Restoran (Rich Editor)
            RichEditor::make('deskripsi') 
                ->label('Deskripsi Restoran (Rich Editor)')
                ->required()
                ->helperText('Ceritakan tentang menu unggulan, suasana, atau keunikan restoran.')
                ->columnSpanFull(),

            // Section Daftar Menu (menggunakan Repeater)
            Section::make('Daftar Menu Makanan dan Minuman')
                ->description('Tambahkan detail menu, harga, dan foto menu jika ada.')
                ->schema([
                    Repeater::make('menu') // Field JSON/Array di DB
                        ->label('Menu Makanan')
                        ->schema([
                            // Grid 4 kolom untuk detail menu
                            Grid::make(4)
                                ->schema([
                                    TextInput::make('nama')
                                        ->required()
                                        ->label('Nama Menu')
                                        ->columnSpan(2),
                                    TextInput::make('harga')
                                        ->required()
                                        ->numeric()
                                        ->label('Harga (Rp)')
                                        ->prefix('Rp')
                                        ->columnSpan(1),
                                    TextInput::make('deskripsi_menu')
                                        ->label('Deskripsi Menu Singkat')
                                        ->nullable()
                                        ->columnSpan(1),
                                ]),                            
                            // File Upload untuk Foto Menu (bisa multiple)
                            FileUpload::make('gambar') 
                                ->label('Foto Menu')
                                ->image()
                                ->multiple() // Memungkinkan upload banyak gambar
                                ->maxFiles(5)
                                ->disk('public')
                                ->directory('menu-images') 
                                ->nullable()
                                ->columnSpanFull(),
                        ])
                        ->minItems(1)
                        ->maxItems(20)
                        ->collapsible() // Dapat dilipat
                        ->defaultItems(1)
                        // Menampilkan Nama Menu sebagai label item di repeater
                        ->itemLabel(fn (array $state): ?string => $state['nama'] ?? null) 
                        ->columnSpanFull(),
                ])->columnSpanFull(),
                
        ]);
    }

    /**
     * Mendefinisikan struktur tabel untuk menampilkan daftar Kuliner.
     */
    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            // Kolom Gambar Utama
            ImageColumn::make('gambar')
                ->disk('public')
                ->width(50)
                ->height(50)
                ->label('Foto'),

            // Kolom Icon status Prioritas Landing Page
            IconColumn::make('prioritas_landing_page') 
                ->label('Prioritas (LP)')
                ->boolean()
                ->sortable(),

            // Kolom Nama Restoran (dapat diurutkan dan dicari)
            TextColumn::make('nama_restoran')
                ->sortable()
                ->searchable()
                ->label('Restoran'),
            
            // Kolom Jam Buka
            TextColumn::make('jam_buka')
                ->label('Buka')
                ->alignCenter(),
            
            // Kolom Jam Tutup
            TextColumn::make('jam_tutup')
                ->label('Tutup')
                ->alignCenter(),

            // Kolom Alamat (dibatasi)
            TextColumn::make('alamat')
                ->sortable()
                ->searchable()
                ->limit(30)
                ->label('Alamat'),

            // Kolom Jumlah Menu (menghitung item di Repeater)
            TextColumn::make('menu')
                ->label('Menu')
                ->badge() // Ditampilkan sebagai badge
                ->getStateUsing(fn ($record) => count($record->menu ?? [])) // Menghitung array 'menu'
                ->sortable()
                ->alignCenter(),
                
            // Kolom Status Link Google Maps (ikon)
            IconColumn::make('google_maps_link')
                ->label('Gmaps')
                // Menampilkan centang (sukses) jika link ada, silang (bahaya) jika tidak
                ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                ->color(fn ($state) => $state ? 'success' : 'danger'),

            // Kolom Deskripsi (disembunyikan secara default)
            TextColumn::make('deskripsi')
                ->limit(50)
                ->tooltip(fn ($state) => strip_tags($state ?? '')) // Menampilkan tooltip bersih
                ->toggleable(isToggledHiddenByDefault: true), 
        ])
        ->filters([
            // Filter Ternary untuk Prioritas Landing Page
            TernaryFilter::make('prioritas_landing_page') 
                ->label('Prioritas Landing Page')
                ->trueLabel('Hanya Prioritas')
                ->falseLabel('Non-Prioritas')
                ->indicator('Prioritas LP')
                ->placeholder('Semua Kuliner'), 
        ])
        ->actions([
            // Aksi kustom untuk toggle prioritas dengan logic limit 6
            Action::make('toggle_prioritas')
                ->label(fn (Kuliner $record): string => $record->prioritas_landing_page ? 'Hapus Prioritas' : 'Jadikan Prioritas')
                ->icon(fn (Kuliner $record): string => $record->prioritas_landing_page ? 'heroicon-s-x-circle' : 'heroicon-s-star')
                ->color(fn (Kuliner $record): string => $record->prioritas_landing_page ? 'warning' : 'success')
                ->requiresConfirmation()
                ->action(function (Kuliner $record): void {
                    $limit = 6; // Batas maksimal prioritas
                    if ($record->prioritas_landing_page) {
                        // Nonaktifkan prioritas
                        $record->prioritas_landing_page = false;
                        $record->save();
                        Notification::make()->title('Prioritas Dihapus')->success()->send();
                    } else {
                        // Logika untuk mengaktifkan prioritas dengan batas maksimal 6
                        $prioritasCount = Kuliner::where('prioritas_landing_page', true)->count();
                        if ($prioritasCount >= $limit) {
                            // Nonaktifkan item terlama jika batas tercapai
                            $oldestPrioritas = Kuliner::where('prioritas_landing_page', true)
                                ->orderBy('updated_at', 'asc')
                                ->first(); 
                            if ($oldestPrioritas) {
                                $oldestPrioritas->prioritas_landing_page = false;
                                $oldestPrioritas->save();
                                Notification::make()
                                    ->title('Batas Prioritas Terlampaui')
                                    ->body('Restoran lama ("' . $oldestPrioritas->nama_restoran . '") telah dinonaktifkan untuk memberi tempat bagi item ini.')
                                    ->warning()
                                    ->send();
                            }
                        }
                        // Aktifkan item saat ini
                        $record->prioritas_landing_page = true;
                        $record->save();
                        Notification::make()->title('Prioritas Diaktifkan')->success()->send();
                    }
                }),
            // Aksi Edit standar
            EditAction::make(),
            // Aksi Delete standar
            DeleteAction::make(),
        ])
        ->bulkActions([
            // Grup Aksi Massal
            BulkActionGroup::make([
                // Aksi Hapus Massal
                DeleteBulkAction::make(),
            ]),
        ]);
    }

    /**
     * Mendefinisikan Relasi untuk Resource ini (saat ini kosong).
     */
    public static function getRelations(): array { return []; }

    /**
     * Mendefinisikan Halaman-halaman yang terkait dengan Resource ini.
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKuliners::route('/'),
            'create' => Pages\CreateKuliner::route('/create'),
            'edit' => Pages\EditKuliner::route('/{record}/edit'),
        ];
    }
    
    /**
     * Mendefinisikan Query Eloquent dasar.
     */
    public static function getEloquentQuery(): Builder { return parent::getEloquentQuery(); }
}