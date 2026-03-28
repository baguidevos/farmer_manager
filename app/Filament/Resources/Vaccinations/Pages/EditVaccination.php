<?php

namespace App\Filament\Resources\Vaccinations\Pages;

use App\Filament\Resources\Vaccinations\VaccinationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVaccination extends EditRecord
{
    protected static string $resource = VaccinationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Calculer la fin du délai d'attente si delai_attente_jours est défini
        if (isset($data['date_vaccination']) && isset($data['delai_attente_jours'])) {
            $data['fin_attente'] = \Carbon\Carbon::parse($data['date_vaccination'])
                ->addDays($data['delai_attente_jours']);
        }

        return $data;
    }
}
