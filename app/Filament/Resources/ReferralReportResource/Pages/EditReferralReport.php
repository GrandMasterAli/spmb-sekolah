<?php

namespace App\Filament\Resources\ReferralReportResource\Pages;

use App\Filament\Resources\ReferralReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReferralReport extends EditRecord
{
    protected static string $resource = ReferralReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
