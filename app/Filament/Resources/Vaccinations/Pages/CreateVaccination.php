<?php

namespace App\Filament\Resources\Vaccinations\Pages;

use App\Filament\Resources\Vaccinations\VaccinationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVaccination extends CreateRecord
{
    protected static string $resource = VaccinationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Définir l'utilisateur qui administre le vaccin
        $data['administre_par'] = auth()->id();

        // Calculer la fin du délai d'attente si delai_attente_jours est défini
        if (isset($data['date_vaccination']) && isset($data['delai_attente_jours'])) {
            $data['fin_attente'] = \Carbon\Carbon::parse($data['date_vaccination'])
                ->addDays($data['delai_attente_jours']);
        }

        return $data;
    }
}
