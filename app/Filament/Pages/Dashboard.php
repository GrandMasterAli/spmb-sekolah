<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    // Mengganti teks heading (judul besar di tengah)
    public function getHeading(): string | Htmlable
    {
        return 'Halo, Selamat Datang!';
    }

    // Opsi tambahan: Mengganti judul di tab browser
    public function getTitle(): string | Htmlable
    {
        return 'Beranda Utama';
    }
}