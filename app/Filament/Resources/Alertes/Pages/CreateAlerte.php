<?php

namespace App\Filament\Resources\Alertes\Pages;

use App\Filament\Resources\Alertes\AlerteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAlerte extends CreateRecord
{
    protected static string $resource = AlerteResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Définir le statut par défaut
        $data['statut'] = 'active';

        // Définir la priorité par défaut
        if (!isset($data['priorite'])) {
            $data['priorite'] = 'medium';
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Alerte créée avec succès';
    }
}
