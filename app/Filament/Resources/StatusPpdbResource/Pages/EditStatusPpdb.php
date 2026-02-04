<?php

namespace App\Filament\Resources\StatusPpdbResource\Pages;

use App\Filament\Resources\StatusPpdbResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStatusPpdb extends EditRecord
{
    protected static string $resource = StatusPpdbResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
