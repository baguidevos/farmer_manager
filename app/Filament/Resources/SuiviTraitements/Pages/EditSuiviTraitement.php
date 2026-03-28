<?php

namespace App\Filament\Resources\SuiviTraitements\Pages;

use App\Filament\Resources\SuiviTraitements\SuiviTraitementResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSuiviTraitement extends EditRecord
{
    protected static string $resource = SuiviTraitementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Définir l'utilisateur qui administre lors de la modification
        if (isset($data['administre']) && $data['administre']) {
            $data['administre_par'] = auth()->id();
        }

        return $data;
    }
}
