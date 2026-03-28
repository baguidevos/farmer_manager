<?php

namespace App\Filament\Resources\Formules\Pages;

use App\Filament\Resources\Formules\FormuleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFormule extends EditRecord
{
    protected static string $resource = FormuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
