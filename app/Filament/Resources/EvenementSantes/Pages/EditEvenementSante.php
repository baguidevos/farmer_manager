<?php

namespace App\Filament\Resources\EvenementSantes\Pages;

use App\Filament\Resources\EvenementSantes\EvenementSanteResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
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
}
