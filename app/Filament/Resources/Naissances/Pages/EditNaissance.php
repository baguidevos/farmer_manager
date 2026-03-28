<?php

namespace App\Filament\Resources\Naissances\Pages;

use App\Filament\Resources\Naissances\NaissanceResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditNaissance extends EditRecord
{
    protected static string $resource = NaissanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
