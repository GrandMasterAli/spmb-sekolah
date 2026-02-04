<?php

namespace App\Filament\Siswa\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getColumns(): int | string | array
    {
        return 2; // Ini akan memaksa dashboard menjadi 2 kolom
    }
}