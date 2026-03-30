<?php

namespace App\Filament\Resources\Formules\Pages;

use App\Filament\Resources\Formules\FormuleResource;
use App\Models\MatierePremiere;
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

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Calculer le coût/kg basé sur les ingrédients
        if (isset($data['ingredients']) && is_array($data['ingredients'])) {
            $coutTotal = 0;

            foreach ($data['ingredients'] as $ingredient) {
                if (isset($ingredient['matiere_id']) && isset($ingredient['quantite_kg'])) {
                    $matiere = MatierePremiere::find($ingredient['matiere_id']);
                    if ($matiere && $matiere->cout_moyen_pondere) {
                        $coutTotal += $ingredient['quantite_kg'] * $matiere->cout_moyen_pondere;
                    }
                }
            }

            // Pour 100 kg de formule
            $data['cout_kg_calcule'] = round($coutTotal / 100, 4);
        }

        return $data;
    }
}
