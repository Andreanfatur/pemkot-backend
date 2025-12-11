<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea; // Tetap ada, tapi tidak digunakan
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Components\RichEditor; // Import RichEditor
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;

/**
 * Resource untuk mengelola model Event (Event/Acara).
 */
class EventResource extends Resource
{
    // Mengaitkan Resource ini dengan model Eloquent Event
    protected static ?string $model = Event::class;

    // Ikon navigasi di sidebar
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    
    // Label tunggal dan jamak di UI Filament
    protected static ?string $label = 'Event & Acara';
    protected static ?string $pluralLabel = 'Event';

    /**
     * Mendefinisikan struktur formulir (Create/Edit) untuk Event.
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Bagian 1: Informasi Dasar & Prioritas (2 kolom)
                Section::make('Informasi Dasar & Prioritas')
                    ->description('Masukkan judul, tanggal, dan status prioritas event.')
                    ->schema([
                        // Input Judul Event
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->label('Judul Event'),

                        // Toggle Prioritas Landing Page
                        Toggle::make('prioritas_landing_page')
                            ->label('Jadikan Prioritas Landing Page')
                            ->helperText('Hanya 8 event yang bisa diprioritaskan.')
                            ->inline(false)
                            ->default(false),
                            
                        // Input Tanggal Event
                        DatePicker::make('tanggal')
                            ->label('Tanggal Event')
                            ->required()
                            ->native(false) // Menggunakan date picker kustom Filament
                            ->displayFormat('d/m/Y')
                            ->default(now()),

                        // Input Gambar Event
                        FileUpload::make('gambar')
                            ->label('Gambar Event')
                            ->image() // Hanya menerima file gambar
                            ->disk('public') // Menyimpan di disk 'public'
                            ->directory('event-images') // Menyimpan di folder 'event-images'
                            ->nullable(),
                    ])->columns(2), // Mengatur layout kolom dalam Section ini menjadi 2 kolom

                // Bagian 2: Detail Konten (1 kolom penuh)
                Section::make('Detail Konten')
                    ->schema([
                        // Deskripsi Singkat Event (menggunakan RichEditor)
                        RichEditor::make('deskripsi')
                            ->label('Deskripsi Singkat Event')
                            ->helperText('Deskripsi singkat ini mungkin digunakan di halaman daftar event.')
                            ->required()
                            ->toolbarButtons([ // Toolbar minimalis untuk deskripsi singkat
                                'bold', 'italic', 'link', 'bulletList', 'orderedList',
                            ])
                            ->columnSpanFull(), // Mengambil lebar penuh dari Section

                        // Detail Kegiatan Lengkap (menggunakan RichEditor)
                        RichEditor::make('kegiatan')
                            ->label('Detail Kegiatan Lengkap (Rich Editor)')
                            ->helperText('Masukkan detail program, susunan acara, atau jadwal lengkap di sini.')
                            ->required()
                            ->columnSpanFull(),
                        
                        // Detail Waktu (menggunakan RichEditor)
                        RichEditor::make('jadwal')
                            ->label('Detail Waktu (Rich Editor)')
                            ->helperText('Contoh: Jam 09:00 - Selesai | Registrasi Ulang: 08:30')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                // Bagian 3: Informasi Lokasi (1 kolom penuh)
                Section::make('Informasi Lokasi')
                    ->schema([
                        // Input Link Google Maps
                        TextInput::make('link_google_maps')
                            ->label('Link Google Maps')
                            ->url() // Validasi: harus berupa URL
                            ->prefixIcon('heroicon-o-link')
                            ->nullable()
                            ->maxLength(2048)
                            ->columnSpanFull(),

                        // Detail Lokasi / Alamat (menggunakan RichEditor)
                        RichEditor::make('detail_lokasi')
                            ->label('Detail Lokasi / Alamat (Rich Editor)')
                            ->helperText('Masukkan nama gedung, alamat lengkap, atau panduan menuju lokasi.')
                            ->required()
                            ->toolbarButtons([ // Toolbar minimalis
                                'bold', 'italic', 'link', 'bulletList', 'orderedList',
                            ])
                            ->columnSpanFull(),
                    ])
            ]);
    }

    /**
     * Mendefinisikan struktur tabel untuk menampilkan daftar Event.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Kolom Gambar Event
                ImageColumn::make('gambar')
                    ->disk('public')
                    ->width(50)
                    ->height(50),
                
                // Kolom Icon status Prioritas Landing Page
                IconColumn::make('prioritas_landing_page')
                    ->label('Prioritas (LP)')
                    ->boolean()
                    ->sortable(),

                // Kolom Judul Event (dapat diurutkan dan dicari)
                TextColumn::make('judul')
                    ->sortable()
                    ->searchable()
                    ->label('Judul'),

                // Kolom Tanggal Event (menggunakan format tanggal yang mudah dibaca)
                TextColumn::make('tanggal') // Asumsi field di DB adalah 'tanggal'
                    ->label('Tanggal')
                    ->date('d F Y')
                    ->sortable(),

                // Kolom Deskripsi (disembunyikan secara default, ditampilkan ringkas)
                TextColumn::make('deskripsi') 
                    ->limit(50)
                    ->tooltip(fn ($state) => strip_tags($state ?? '')) // Menampilkan tooltip bersih
                    ->label('Deskripsi')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Kolom Waktu Pembuatan (disembunyikan secara default)
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Filter kustom untuk event yang akan datang (upcoming)
                Filter::make('upcoming')
                    ->query(fn (Builder $query): Builder => $query->where('tanggal', '>=', now())) // Asumsi field DB adalah 'tanggal'
                    ->label('Event Mendatang'),
                
                // Filter Ternary (Ya/Tidak/Semua) untuk status prioritas
                TernaryFilter::make('prioritas_landing_page')
                    ->label('Prioritas Landing Page')
                    ->trueLabel('Hanya Prioritas')
                    ->falseLabel('Non-Prioritas')
                    ->indicator('Prioritas LP')
                    ->placeholder('Semua Event'),
            ])
            ->actions([
                // Aksi kustom untuk toggle prioritas dengan logic limit 8
                Action::make('toggle_prioritas')
                    ->label(fn (Event $record): string => $record->prioritas_landing_page ? 'Hapus Prioritas' : 'Jadikan Prioritas')
                    ->icon(fn (Event $record): string => $record->prioritas_landing_page ? 'heroicon-s-x-circle' : 'heroicon-s-star')
                    ->color(fn (Event $record): string => $record->prioritas_landing_page ? 'warning' : 'success')
                    ->requiresConfirmation()
                    ->action(function (Event $record): void {
                        $limit = 6; // Batas maksimal prioritas
                        
                        if ($record->prioritas_landing_page) {
                            // 1. Hapus Prioritas
                            $record->prioritas_landing_page = false;
                            $record->save();
                            Notification::make()->title('Prioritas Dihapus')->success()->send();
                        } else {
                            // 2. Jadikan Prioritas
                            $prioritasCount = Event::where('prioritas_landing_page', true)->count();
                            
                            if ($prioritasCount >= $limit) {
                                // Jika batas tercapai, nonaktifkan item terlama
                                $oldestPrioritas = Event::where('prioritas_landing_page', true)
                                    ->orderBy('updated_at', 'asc')
                                    ->first();
                                
                                if ($oldestPrioritas) {
                                    $oldestPrioritas->prioritas_landing_page = false;
                                    $oldestPrioritas->save();
                                    
                                    Notification::make()
                                        ->title('Batas Prioritas Terlampaui')
                                        ->body('Item lama ("' . $oldestPrioritas->judul . '") telah dinonaktifkan untuk memberi tempat bagi event ini.')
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
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}