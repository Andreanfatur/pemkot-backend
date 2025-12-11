<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LandingPageSettingResource\Pages;
use App\Models\LandingPageSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model; 
use Illuminate\Support\Facades\URL; 

class LandingPageSettingResource extends Resource
{
    protected static ?string $model = LandingPageSetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Pengaturan Tampilan Landing Page';
    protected static ?string $modelLabel = 'Pengaturan Landing Page';
    protected static ?string $slug = 'landing-page-settings';
    protected static ?string $navigationGroup = 'Sistem & Konfigurasi'; 
    protected static bool $shouldRegisterNavigation = true;
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('background_image_path')
                    ->label('Gambar Background Landing Page')
                    ->image() 
                    ->disk('public') 
                    ->directory('landing-backgrounds') 
                    ->acceptedFileTypes(['image/jpeg', 'image/png'])
                    ->maxSize(5000)
                    ->helperText('Unggah gambar yang akan dijadikan background utama pada landing page.')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('background_image_path')
                    ->label('Path Gambar'),
                Tables\Columns\ImageColumn::make('background_image_path')
                    ->label('Preview')
                    ->height(80)
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    // --- Solusi Singleton Tuntas: Override URL dan Pages ---

    /**
     * PERBAIKAN FATAL ERROR: Menambahkan parameter $panel dan $tenant agar kompatibel 
     * dengan signature getUrl() di kelas induk Filament yang mendukung Multi-Tenancy/Panel.
     */
    public static function getUrl(string $name = 'index', array $parameters = [], bool $isAbsolute = false, ?string $panel = null, ?Model $tenant = null): string
    {
        // Jika nama route yang diminta adalah 'index' (default saat klik menu),
        // paksa untuk mengarah ke edit record ID 1.
        if ($name === 'index') {
            // Gunakan $isAbsolute, $panel, dan $tenant di parent::getUrl
            return parent::getUrl('edit', ['record' => 1], $isAbsolute, $panel, $tenant);
        }
        return parent::getUrl($name, $parameters, $isAbsolute, $panel, $tenant);
    }

    public static function getPages(): array
    {
        // Hanya daftarkan halaman Edit yang kita butuhkan. 
        return [
            'edit' => Pages\EditLandingPageSetting::route('/{record}/edit'), 
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        // Query hanya record ID 1
        return parent::getEloquentQuery()->where('id', 1);
    }

    public static function getRecordTitle(?Model $record): string
    {
        return 'Pengaturan Tampilan Landing Page';
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
