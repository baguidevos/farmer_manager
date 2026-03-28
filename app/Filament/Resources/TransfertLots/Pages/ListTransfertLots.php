<?php

namespace App\Filament\Resources\TransfertLots\Pages;

use App\Filament\Resources\TransfertLots\TransfertLotResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTransfertLots extends ListRecords
{
    protected static string $resource = TransfertLotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouveau Transfert')
                ->icon('heroicon-o-plus')
                ->slideOver(),
        ];
    }
}
