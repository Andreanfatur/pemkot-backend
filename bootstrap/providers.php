<?php

// bootstrap/providers.php

return [
    App\Providers\AppServiceProvider::class,
    // Baris yang Anda tambahkan/koreksi:
    App\Providers\Filament\AdminPanelProvider::class,
    // Pastikan providers bawaan Laravel lainnya juga ada dan diakhiri koma
    Illuminate\Auth\AuthServiceProvider::class,
    // ... dst.
];
