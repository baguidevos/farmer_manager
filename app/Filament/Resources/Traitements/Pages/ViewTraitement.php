<?php

namespace App\Filament\Resources\Traitements\Pages;

use App\Filament\Resources\Traitements\TraitementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTraitement extends ViewRecord
{
    protected static string $resource = TraitementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
