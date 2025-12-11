<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeritaResource\Pages;
use App\Models\Berita;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor; 
use Illuminate\Support\Str; 
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction; 
use Filament\Tables\Actions\DeleteAction; 
use Filament\Tables\Actions\BulkActionGroup; 
use Filament\Tables\Actions\DeleteBulkAction; 
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification; 
use Filament\Forms\Components\Group; // Tambahkan import Group untuk layout form


/**
 * Resource untuk mengelola model Berita (Berita/Artikel).
 */
class BeritaResource extends Resource
{
    // Mengaitkan Resource ini dengan model Eloquent Berita
    protected static ?string $model = Berita::class;

    // Ikon navigasi yang ditampilkan di sidebar Filament
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Berita';

    /**
     * Mendefinisikan struktur formulir (Create/Edit) untuk Berita.
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Menggunakan Group untuk tata letak 2 kolom (Kiri: 1/3, Kanan: 2/3)
                \Filament\Forms\Components\Group::make()
                    ->schema([
                        // Input Judul
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true) // Memperbarui Slug setelah pengguna keluar dari field
                            // Mengubah Judul menjadi Slug secara otomatis (hanya saat 'create')
                            ->afterStateUpdated(fn (string $operation, $state, \Filament\Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                        // Input Slug (URL-friendly version of title)
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true) // Memastikan slug unik (kecuali saat mengedit record yang sama)
                            ->maxLength(255),

                        // Input Gambar Utama/Thumbnail
                        FileUpload::make('gambar_utama')
                            ->label('Gambar Utama/Thumbnail')
                            ->image() // Hanya menerima file gambar
                            ->disk('public') // Menyimpan di disk 'public' (biasanya storage/app/public)
                            ->directory('berita-thumbnails') // Menyimpan file di folder 'berita-thumbnails'
                            ->nullable(),
                    ])
                    ->columns(1)
                    ->columnSpan(['lg' => 1]), // Lebar 1 dari 3 kolom di layar besar (lg)

                // Kolom Kanan: Konten Berita
                \Filament\Forms\Components\Group::make()
                    ->schema([
                        // Rich Editor untuk isi konten berita
                        RichEditor::make('konten')
                            ->required()
                            ->label('Isi Berita')
                            ->toolbarButtons([ // Menyesuaikan tombol toolbar yang tersedia
                                'blockquote', 'bold', 'bulletList', 'codeBlock', 'h2', 'h3', 'italic', 
                                'link', 'orderedList', 'redo', 'strike', 'underline', 'undo', 
                            ])
                            ->columnSpanFull() // Mengambil lebar penuh (meskipun Group ini sudah 2/3)
                            ->fileAttachmentsDisk('public') // Disk untuk menyimpan gambar yang di-upload di dalam Rich Editor
                            ->fileAttachmentsDirectory('berita-content-images'), // Folder untuk gambar konten
                    ])
                    ->columnSpan(['lg' => 2]), // Lebar 2 dari 3 kolom di layar besar (lg)
            ])
            ->columns(3); // Menetapkan total 3 kolom untuk tata letak
    }


    /**
     * Mendefinisikan struktur tabel untuk menampilkan daftar Berita.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Kolom Gambar Utama
                ImageColumn::make('gambar_utama')
                    ->label('Gambar Utama')
                    ->disk('public')
                    ->width(50)
                    ->height(50),
                
                // Kolom Icon yang menunjukkan status Prioritas di Landing Page
                IconColumn::make('prioritas_landing_page')
                    ->label('Prioritas Landing')
                    ->sortable()
                    ->boolean() // Menampilkan ikon centang (true) atau silang (false)
                    ->width(50),
                
                // Kolom Judul Berita (dapat diurutkan dan dicari)
                TextColumn::make('judul')
                    ->sortable()
                    ->searchable(),
                
                // Kolom Konten Berita (ditampilkan terbatas)
                TextColumn::make('konten')
                    ->html() // Memastikan konten ditampilkan sebagai HTML jika ada formatting
                    ->limit(50) // Membatasi panjang teks yang ditampilkan
                    ->tooltip(fn ($state) => strip_tags($state)), // Menampilkan teks lengkap tanpa tag HTML saat di-hover
                
                // Kolom Tanggal Pembuatan (disembunyikan secara default)
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Filter tambahan dapat ditambahkan di sini
            ])
            ->actions([
                // Tombol Aksi untuk mengatur status Prioritas Landing Page
                \Filament\Tables\Actions\Action::make('toggle_prioritas')
                    ->label(fn (Berita $record): string => $record->prioritas_landing_page ? 'Hapus Prioritas' : 'Jadikan Prioritas')
                    ->icon(fn (Berita $record): string => $record->prioritas_landing_page ? 'heroicon-s-x-circle' : 'heroicon-s-star')
                    ->color(fn (Berita $record): string => $record->prioritas_landing_page ? 'warning' : 'success')
                    ->requiresConfirmation()
                    ->action(function (Berita $record): void {
                        
                        // Logika utama untuk mengaktifkan/menonaktifkan prioritas
                        if ($record->prioritas_landing_page) {
                            // Nonaktifkan prioritas
                            $record->prioritas_landing_page = false;
                            $record->save();
                            Notification::make()->title('Prioritas Dihapus')->success()->send();
                        } else {
                            // Logika untuk mengaktifkan prioritas dengan batas maksimal 10
                            $prioritasCount = Berita::where('prioritas_landing_page', true)->count();
                            
                            if ($prioritasCount >= 10) {
                                // Jika batas (10) tercapai, cari dan nonaktifkan item terlama (berdasarkan updated_at terkecil)
                                $oldestPrioritas = Berita::where('prioritas_landing_page', true)
                                    ->orderBy('updated_at', 'asc')
                                    ->first();
                                
                                if ($oldestPrioritas) {
                                    $oldestPrioritas->prioritas_landing_page = false;
                                    $oldestPrioritas->save();
                                    
                                    Notification::make()
                                        ->title('Batas Prioritas Terlampaui')
                                        ->body('Item lama ("' . $oldestPrioritas->nama . '") telah dinonaktifkan untuk memberi tempat.')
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

                // Aksi Edit standar dari Filament
                \Filament\Tables\Actions\EditAction::make(),
                // Aksi Delete standar dari Filament
                \Filament\Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // Grup Aksi Massal (Bulk Actions)
                BulkActionGroup::make([
                    // Aksi Hapus Massal
                    DeleteBulkAction::make(),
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
            'index' => Pages\ListBeritas::route('/'),
            'create' => Pages\CreateBerita::route('/create'),
            'edit' => Pages\EditBerita::route('/{record}/edit'),
        ];
    }
}