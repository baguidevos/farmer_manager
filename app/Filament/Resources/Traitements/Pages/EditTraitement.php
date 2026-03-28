<?php

namespace App\Filament\Resources\Traitements\Pages;

use App\Filament\Resources\Traitements\TraitementResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTraitement extends EditRecord
{
    protected static string $resource = TraitementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
