<?php

namespace App\Filament\Resources\EspeceConfigs\Pages;

use App\Filament\Resources\EspeceConfigs\EspeceConfigResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEspeceConfig extends EditRecord
{
    protected static string $resource = EspeceConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
