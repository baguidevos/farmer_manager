<?php

namespace App\Filament\Resources\MouvementStocks\Pages;

use App\Filament\Resources\MouvementStocks\MouvementStockResource;
use App\Models\MouvementStock;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateMouvementStock extends CreateRecord
{
    protected static string $resource = MouvementStockResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Calcul du coût total si entrée
        if (isset($data['type']) && $data['type'] === 'entree') {
            if (isset($data['quantite']) && isset($data['cout_unitaire_eur'])) {
                $data['cout_total_eur'] = round($data['quantite'] * $data['cout_unitaire_eur'], 2);
            }
        }

        // Définir l'utilisateur qui enregistre
        $data['enregistre_par'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        // Mettre à jour le stock de la matière première
        $this->updateStock();
    }

    protected function updateStock(): void
    {
        $record = $this->record;
        $matiere = $record->matiere;

        if (!$matiere)
            return;

        DB::transaction(function () use ($record, $matiere) {
            $quantite = $record->quantite;

            $newStock = match ($record->type) {
                'entree' => $matiere->quantite_actuelle + $quantite,
                'sortie', 'perte' => $matiere->quantite_actuelle - $quantite,
                'ajustement' => $quantite,
                default => $matiere->quantite_actuelle,
            };

            // Vérification stock négatif
            if ($newStock < 0) {
                throw new \Exception('Le stock ne peut pas être négatif. Stock actuel: ' . $matiere->quantite_actuelle . ' kg');
            }

            $matiere->update(['quantite_actuelle' => $newStock]);
        });
    }
}
