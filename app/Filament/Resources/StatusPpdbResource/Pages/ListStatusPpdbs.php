<?php

namespace App\Filament\Resources\StatusPpdbResource\Pages;

use App\Filament\Resources\StatusPpdbResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStatusPpdbs extends ListRecords
{
    protected static string $resource = StatusPpdbResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
