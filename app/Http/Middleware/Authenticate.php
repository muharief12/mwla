<?php

namespace App\Http\Middleware;

use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate as FilamentAuthenticate;

class Authenticate extends FilamentAuthenticate
{
    /**
     * Tentukan URL tempat pengguna harus diarahkan jika tidak terautentikasi.
     */
    protected function redirectTo($request): ?string
    {
        // Mendapatkan panel yang sedang diakses
        $currentPanel = Filament::getCurrentPanel();

        // Jika panel saat ini terdeteksi dan memiliki halaman login
        if ($currentPanel && $currentPanel->hasLogin()) {
            return $currentPanel->getLoginUrl();
        }

        // Fallback jika tidak ada panel aktif atau panel tidak punya login
        return Filament::getLoginUrl();
    }
}
