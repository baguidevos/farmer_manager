<?php

namespace App\Filament\Resources\Deces\Pages;

use App\Filament\Resources\Deces\DecesResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditDeces extends EditRecord
{
    protected static string $resource = DecesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
