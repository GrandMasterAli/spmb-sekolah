<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class PendaftaranWidget extends Widget
{
    protected static string $view = 'filament.widgets.copy-link-widget';

    // Berikan nilai 1 agar lebarnya sama dengan AccountWidget (berbagi baris)
    protected int | string | array $columnSpan = 1;
}