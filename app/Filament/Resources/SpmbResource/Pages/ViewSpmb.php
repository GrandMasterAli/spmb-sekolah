<?php

namespace App\Filament\Resources\SpmbResource\Pages;

use App\Filament\Resources\SpmbResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSpmb extends ViewRecord
{
    protected static string $resource = SpmbResource::class;

    // Tambahkan ini biar CSS nyuntik ke head
    protected function getHeaderWidgets(): array
    {
        return [];
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Kembali')
                ->color('gray')
                ->url(SpmbResource::getUrl('index'))
                ->icon('heroicon-m-arrow-left'),
                
            // Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    public function mount($record): void
    {
        parent::mount($record);

        // Langsung update record saat halaman View diakses
        $this->getRecord()->update(['is_read' => true]);
    }
}