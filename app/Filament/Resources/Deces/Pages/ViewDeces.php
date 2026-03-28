<?php

namespace App\Filament\Resources\Deces\Pages;

use App\Filament\Resources\Deces\DecesResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDeces extends ViewRecord
{
    protected static string $resource = DecesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
