<?php

namespace App\Filament\Resources\SuiviTraitements\Pages;

use App\Filament\Resources\SuiviTraitements\SuiviTraitementResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSuiviTraitement extends CreateRecord
{
    protected static string $resource = SuiviTraitementResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Définir l'utilisateur qui administre
        $data['administre_par'] = auth()->id();

        return $data;
    }
}
