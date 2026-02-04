<?php

namespace App\Filament\Resources\KelasKursiResource\Pages;

use App\Filament\Resources\KelasKursiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKelasKursi extends EditRecord
{
    protected static string $resource = KelasKursiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
