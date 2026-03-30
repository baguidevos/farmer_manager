<?php

namespace App\Filament\Resources\EvenementSantes\Pages;

use App\Filament\Resources\EvenementSantes\EvenementSanteResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateEvenementSante extends CreateRecord
{
    protected static string $resource = EvenementSanteResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Événement de santé enregistré')
            ->body('L\'événement de santé a été créé avec succès.');
    }
}
