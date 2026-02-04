<?php

namespace App\Filament\Siswa\Resources\BiodataSiswaResource\Pages;

use App\Filament\Siswa\Resources\BiodataSiswaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBiodataSiswas extends ListRecords
{
    protected static string $resource = BiodataSiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
