<?php

namespace App\Filament\Resources\EvenementSantes\Pages;

use App\Filament\Resources\EvenementSantes\EvenementSanteResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditEvenementSante extends EditRecord
{
    protected static string $resource = EvenementSanteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Événement de santé mis à jour')
            ->body('L\'événement de santé a été modifié avec succès.');
    }
}
