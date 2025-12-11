<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SejarahResource\Pages;
use App\Models\Sejarah;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor; 
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload; // Import FileUpload
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn; // Import ImageColumn
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action; 
use Filament\Notifications\Notification; 

/**
 * Resource untuk mengelola model Sejarah.
 */
class SejarahResource extends Resource
{
    // Mengaitkan Resource ini dengan model Eloquent Sejarah
    protected static ?string $model = Sejarah::class;
    // Ikon navigasi di sidebar
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    // Label navigasi di sidebar
    protected static ?string $navigationLabel = 'Sejarah';

    /**
     * Mendefinisikan struktur formulir (Create/Edit) untuk Sejarah.
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Bagian 1: Informasi Dasar (Judul, Prioritas, Gambar)
                Section::make('Informasi Dasar')
                    ->columns(3) // Mengatur layout Section menjadi 3 kolom
                    ->schema([
                        // Input Judul Sejarah
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->label('Judul Sejarah')
                            ->columnSpan(2), // Mengambil 2 dari 3 kolom

                        // Toggle Prioritas Landing Page
                        Toggle::make('prioritas_landing_page')
                            ->label('Jadikan Prioritas Landing Page')
                            ->helperText('Maksimal 3 item dapat diprioritaskan.')
                            ->inline(false)
                            ->default(false)
                            ->columnSpan(1), // Mengambil 1 dari 3 kolom
                            
                        // Field Gambar Utama
                        FileUpload::make('gambar')
                            ->label('Gambar Utama Sejarah')
                            ->image() // Hanya menerima file gambar
                            ->disk('public')
                            ->directory('sejarah-images')
                            ->imageEditor() // Memungkinkan pengeditan gambar
                            ->nullable()
                            ->columnSpanFull(), // Mengambil lebar penuh (3 kolom)
                    ]),

                // Bagian 2: Detail Cerita (Menggunakan RichEditor)
                RichEditor::make('cerita')
                    ->label('Detail Cerita / Isi Sejarah')
                    ->required()
                    ->columnSpanFull() // Mengambil lebar penuh
                    // Pengaturan untuk lampiran file di dalam RichEditor
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('sejarah-attachments'),
            ]);
    }

    /**
     * Mendefinisikan struktur tabel untuk menampilkan daftar Sejarah.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Kolom Gambar/Logo
                ImageColumn::make('gambar')
                    ->disk('public')
                    ->width(50)
                    ->height(50)
                    ->label('Gambar'),
                    
                // Kolom Icon status Prioritas Landing Page
                IconColumn::make('prioritas_landing_page') 
                    ->label('Prioritas (LP)')
                    ->boolean()
                    ->sortable(),
                    
                // Kolom Judul (dapat diurutkan dan dicari)
                TextColumn::make('judul')
                    ->sortable()
                    ->searchable()
                    ->label('Judul'),
                
                // Kolom Cuplikan Cerita (dari RichEditor, dibatasi 50 karakter)
                TextColumn::make('cerita')
                    ->label('Cuplikan Cerita')
                    ->limit(50)
                    // Menampilkan tooltip yang berisi teks tanpa tag HTML
                    ->tooltip(fn ($state) => strip_tags($state ?? ''))
                    ->wrap(),
                    
                // Kolom Waktu Pembaruan Terakhir (disembunyikan default)
                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->since() // Menampilkan format "waktu yang lalu"
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Filter Ternary (Ya/Tidak/Semua) untuk status prioritas
                TernaryFilter::make('prioritas_landing_page') 
                    ->label('Prioritas Landing Page')
                    ->trueLabel('Hanya Prioritas')
                    ->falseLabel('Non-Prioritas')
                    ->indicator('Prioritas LP')
                    ->placeholder('Semua Sejarah'), 
            ])
            ->actions([
                // Aksi Kustom: Toggle Prioritas dengan Batasan (Limit 3)
                Action::make('toggle_prioritas')
                    ->label(fn (Sejarah $record): string => $record->prioritas_landing_page ? 'Hapus Prioritas' : 'Jadikan Prioritas')
                    ->icon(fn (Sejarah $record): string => $record->prioritas_landing_page ? 'heroicon-s-x-circle' : 'heroicon-s-star')
                    ->color(fn (Sejarah $record): string => $record->prioritas_landing_page ? 'warning' : 'success')
                    ->requiresConfirmation()
                    ->action(function (Sejarah $record): void {
                        if ($record->prioritas_landing_page) {
                            // 1. Nonaktifkan prioritas
                            $record->prioritas_landing_page = false;
                            $record->save();
                            Notification::make()->title('Prioritas Dihapus')->success()->send();
                        } else {
                            // 2. Aktifkan prioritas dengan batasan
                            $limit = 5; // Batas maksimal
                            $prioritasCount = Sejarah::where('prioritas_landing_page', true)->count();
                            
                            if ($prioritasCount >= $limit) {
                                // Cari item terlama (berdasarkan updated_at terkecil)
                                $oldestPrioritas = Sejarah::where('prioritas_landing_page', true)
                                    ->orderBy('updated_at', 'asc')
                                    ->first(); 
                                
                                if ($oldestPrioritas) {
                                    // Nonaktifkan item terlama
                                    $oldestPrioritas->prioritas_landing_page = false;
                                    $oldestPrioritas->save();
                                    
                                    Notification::make()
                                        ->title('Batas Prioritas Terlampaui')
                                        ->body('Item lama ("' . $oldestPrioritas->judul . '") telah dinonaktifkan untuk memberi tempat bagi item ini. (Maks: ' . $limit . ')')
                                        ->warning()
                                        ->send();
                                }
                            }
                            // Aktifkan item saat ini (otomatis menjadi yang terbaru)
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
     * Mendefinisikan Halaman-halaman yang terkait dengan Resource ini.
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSejarahs::route('/'),
            'create' => Pages\CreateSejarah::route('/create'),
            'edit' => Pages\EditSejarah::route('/{record}/edit'),
        ];
    }
}