<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LembagaPendidikanResource\Pages;
use App\Models\LembagaPendidikan;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use App\Enums\JenisLembaga; // Import Enum JenisLembaga
use App\Enums\AkreditasiLembaga; // Import Enum AkreditasiLembaga (meskipun tidak digunakan langsung di sini)
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn; // Tetap ada, tapi BooleanColumn lebih spesifik untuk T/F
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Filters\TernaryFilter; // Tetap ada, tapi tidak digunakan
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter; // Tetap ada, tapi tidak digunakan
use Filament\Tables\Filters\Layout\Section as FilterSection; // Tetap ada, tapi tidak digunakan
use Filament\Tables\Filters\ToggleButtonsFilter; // Tetap ada, tapi tidak digunakan

/**
 * Resource untuk mengelola model LembagaPendidikan.
 */
class LembagaPendidikanResource extends Resource
{
    // Mengaitkan Resource ini dengan model Eloquent LembagaPendidikan
    protected static ?string $model = LembagaPendidikan::class;

    // Ikon navigasi di sidebar
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    /**
     * Mendefinisikan struktur formulir (Create/Edit).
     */
    public static function form(Form $form): Form
    {
        return $form->schema([
            // Input Nama Lembaga
            TextInput::make('nama')
                ->required()
                ->label('Nama Lembaga/Sekolah'),

            // Pilih Jenis Lembaga (Menggunakan Enum)
            Select::make('jenis_lembaga')
                ->options([
                    JenisLembaga::PerguruanTinggi->value => 'Perguruan Tinggi',
                    JenisLembaga::Sekolah->value => 'Sekolah',
                    JenisLembaga::Pesantren->value => 'Pesantren',
                ])
                ->required()
                ->reactive() // Membuat form reaktif, diperlukan untuk Toggle prioritas
                ->label('Jenis Lembaga'),

            // Pilih Akreditasi
            Select::make('akreditasi')
                ->label('Akreditasi')
                ->options([
                    'A' => 'A',
                    'B' => 'B',
                    'C' => 'C',
                    'Tidak Terakreditasi' => 'Tidak Terakreditasi',
                ])
                ->required(),

            // Toggle Prioritas Universitas (Hanya terlihat jika jenis_lembaga = PerguruanTinggi)
            Toggle::make('prioritas_universitas')
                ->label('Prioritas Universitas (Tampilkan di Laman Utama)')
                ->visible(fn ($get) => $get('jenis_lembaga') === JenisLembaga::PerguruanTinggi->value)
                ->helperText('Hanya 4 Perguruan Tinggi yang bisa diprioritaskan.'),

            // Toggle Prioritas Sekolah (Hanya terlihat jika jenis_lembaga = Sekolah)
            Toggle::make('prioritas_sekolah')
                ->label('Prioritas Sekolah (Tampilkan di Laman Utama)')
                ->visible(fn ($get) => $get('jenis_lembaga') === JenisLembaga::Sekolah->value)
                ->helperText('Hanya 4 Sekolah yang bisa diprioritaskan.'),

            // Toggle Prioritas Pesantren (Hanya terlihat jika jenis_lembaga = Pesantren)
            Toggle::make('prioritas_pondok')
                ->label('Prioritas Pesantren (Tampilkan di Laman Utama)')
                ->visible(fn ($get) => $get('jenis_lembaga') === JenisLembaga::Pesantren->value)
                ->helperText('Hanya 4 Pesantren yang bisa diprioritaskan.'),

            // Textarea Deskripsi
            Textarea::make('deskripsi')
                ->nullable()
                ->label('Deskripsi Singkat'),
                
            // File Upload Gambar
            FileUpload::make('gambar')
                ->label('Logo/Gambar Utama Lembaga')
                ->disk('public')
                ->nullable(),
        ]);
    }

    /**
     * Mendefinisikan struktur tabel untuk menampilkan daftar Lembaga Pendidikan.
     */
    public static function table(Table $table): Table

    {

        return $table->columns([



            TextColumn::make('nama')->searchable(),



            ImageColumn::make('gambar')

                ->disk('public')

                ->width(50)

                ->height(50),



            BooleanColumn::make('prioritas')

                ->label('Prioritas')

                ->state(function ($record) {

                    return match ($record->jenis_lembaga) {

                        JenisLembaga::PerguruanTinggi => $record->prioritas_universitas,

                        JenisLembaga::Sekolah => $record->prioritas_sekolah,

                        JenisLembaga::Pesantren => $record->prioritas_pondok,

                    };

                })

        ])

        ->filters([

                    SelectFilter::make('jenis_lembaga')

                        ->label('Filter Jenis Lembaga')

                        ->options([

                            '' => 'Semua',

                            JenisLembaga::PerguruanTinggi->value => 'Perguruan Tinggi',

                            JenisLembaga::Sekolah->value => 'Sekolah',

                            JenisLembaga::Pesantren->value => 'Pesantren',

                        ])

                        ->default('') // default = Semua

                        ->query(function (Builder $query, array $data) {

                            if (!empty($data['value'])) {

                                $query->where('jenis_lembaga', $data['value']);

                            }

                        })

                ])

        ->actions([

            Action::make('toggle_prioritas')

                ->label(fn ($record) =>

                    // Cek status prioritas yang AKTIF

                    match ($record->jenis_lembaga) {

                        JenisLembaga::PerguruanTinggi => $record->prioritas_universitas,

                        JenisLembaga::Sekolah => $record->prioritas_sekolah,

                        JenisLembaga::Pesantren => $record->prioritas_pondok,

                        default => false,

                    }

                        ? 'Hapus Prioritas'

                        : 'Tambah Prioritas'

                )

                ->color(fn ($record) =>

                    match ($record->jenis_lembaga) {

                        JenisLembaga::PerguruanTinggi => $record->prioritas_universitas,

                        JenisLembaga::Sekolah => $record->prioritas_sekolah,

                        JenisLembaga::Pesantren => $record->prioritas_pondok,

                        default => false,

                    }

                        ? 'danger'

                        : 'success'

                )

                ->action(function (LembagaPendidikan $record) { // Tambahkan type hint

                    $limit = 4; // Batas Maksimal Prioritas per Kategori

                    // Tentukan kolom prioritas yang relevan berdasarkan jenis lembaga

                    $column = match ($record->jenis_lembaga) {

                        JenisLembaga::PerguruanTinggi => 'prioritas_universitas',

                        JenisLembaga::Sekolah => 'prioritas_sekolah',

                        JenisLembaga::Pesantren => 'prioritas_pondok',

                        default => null,

                    };



                    if (!$column) {

                        Notification::make()->title('Jenis Lembaga Tidak Valid')->warning()->send();

                        return;

                    }

                    // --- LOGIKA UTAMA ---

                    if ($record->$column) {

                        // 1. NONAKTIFKAN (Hapus Prioritas)

                        $record->$column = false;

                        $record->save();

                       

                        Notification::make()

                            ->title('Prioritas Dihapus')

                            ->success()

                            ->send();



                    } else {

                        // 2. AKTIFKAN (Tambah Prioritas)

                        // 2a. Hitung item yang sudah aktif di kategori ini

                        $prioritasCount = LembagaPendidikan::where($column, true)->count();

                        if ($prioritasCount >= $limit) {

                            // 2b. Jika batas terlampaui (>= 4), cari item terlama (berdasarkan updated_at terkecil)

                            $oldestPrioritas = LembagaPendidikan::where($column, true)

                                ->orderBy('updated_at', 'asc') // Item yang pertama kali diaktifkan akan memiliki updated_at terlama/terkecil

                                ->first();

                           

                            if ($oldestPrioritas) {

                                // 2c. Nonaktifkan item terlama

                                $oldestPrioritas->$column = false;

                                $oldestPrioritas->save();

                               

                                Notification::make()

                                    ->title('Batas Prioritas Terlampaui')

                                    ->body("Item lama ({$oldestPrioritas->nama}) telah dinonaktifkan untuk memberi tempat.")

                                    ->warning()

                                    ->send();

                            }

                        }                        

                        // 2d. Aktifkan item saat ini

                        $record->$column = true;

                        // Penting: Memanggil save() di sini akan memperbarui kolom `updated_at` ke waktu sekarang, menjadikannya item TERBARU

                        $record->save();

                        Notification::make()

                            ->title('Prioritas Diaktifkan')

                            ->success()

                            ->send();

                    }

                }),

            \Filament\Tables\Actions\EditAction::make(),

            \Filament\Tables\Actions\DeleteAction::make(),

        ]) ->bulkActions([

            \Filament\Tables\Actions\BulkActionGroup::make([

                \Filament\Tables\Actions\DeleteBulkAction::make(),

            ]),

        ]);

    }



    public static function getRelations(): array

    {

        return [];

    }



    public static function getPages(): array

    {

        return [

            'index' => Pages\ListLembagaPendidikans::route('/'),

            'create' => Pages\CreateLembagaPendidikan::route('/create'),

            'edit' => Pages\EditLembagaPendidikan::route('/{record}/edit'),

        ];

    }

}