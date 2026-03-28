<?php

namespace App\Filament\Resources\LotAliments\Pages;

use App\Filament\Resources\LotAliments\LotAlimentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLotAliments extends ListRecords
{
    protected static string $resource = LotAlimentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
