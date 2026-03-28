<?php

namespace App\Filament\Resources\Formules\Pages;

use App\Filament\Resources\Formules\FormuleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFormule extends ViewRecord
{
    protected static string $resource = FormuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
