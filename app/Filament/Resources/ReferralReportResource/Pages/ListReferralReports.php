<?php

namespace App\Filament\Resources\ReferralReportResource\Pages;

use App\Filament\Resources\ReferralReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReferralReports extends ListRecords
{
    protected static string $resource = ReferralReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
