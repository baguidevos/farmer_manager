<?php

namespace App\Filament\Resources\TransfertLots\Pages;

use App\Filament\Resources\TransfertLots\TransfertLotResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTransfertLot extends ViewRecord
{
    protected static string $resource = TransfertLotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn($record) => $record->created_at->diffInHours() < 24),
        ];
    }
}
