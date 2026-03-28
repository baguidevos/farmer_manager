<?php

namespace App\Filament\Resources\Traitements\Pages;

use App\Filament\Resources\Traitements\TraitementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTraitements extends ListRecords
{
    protected static string $resource = TraitementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
