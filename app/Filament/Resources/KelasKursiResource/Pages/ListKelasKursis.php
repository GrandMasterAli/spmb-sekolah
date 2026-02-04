<?php

namespace App\Filament\Resources\KelasKursiResource\Pages;

use App\Filament\Resources\KelasKursiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKelasKursis extends ListRecords
{
    protected static string $resource = KelasKursiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
