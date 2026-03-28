<?php

namespace App\Filament\Resources\LotAliments\Pages;

use App\Filament\Resources\LotAliments\LotAlimentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLotAliment extends EditRecord
{
    protected static string $resource = LotAlimentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
