<?php

namespace App\Filament\Resources\SuiviTraitements\Pages;

use App\Filament\Resources\SuiviTraitements\SuiviTraitementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSuiviTraitement extends ViewRecord
{
    protected static string $resource = SuiviTraitementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn($record) => $record->date_suivi->eq(today())),
        ];
    }
}
