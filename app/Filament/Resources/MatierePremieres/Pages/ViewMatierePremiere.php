<?php

namespace App\Filament\Resources\MatierePremieres\Pages;

use App\Filament\Resources\MatierePremieres\MatierePremiereResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMatierePremiere extends ViewRecord
{
    protected static string $resource = MatierePremiereResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
