<?php

namespace App\Filament\Resources\RapportGeneres\Pages;

use App\Filament\Resources\RapportGeneres\RapportGenereResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRapportGenere extends ViewRecord
{
    protected static string $resource = RapportGenereResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
