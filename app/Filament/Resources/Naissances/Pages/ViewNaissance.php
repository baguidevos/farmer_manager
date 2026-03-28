<?php

namespace App\Filament\Resources\Naissances\Pages;

use App\Filament\Resources\Naissances\NaissanceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNaissance extends ViewRecord
{
    protected static string $resource = NaissanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
