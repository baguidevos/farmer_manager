<?php

namespace App\Filament\Resources\MouvementStocks\Pages;

use App\Filament\Resources\MouvementStocks\MouvementStockResource;
use App\Models\MouvementStock;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditMouvementStock extends EditRecord
{
    protected static string $resource = MouvementStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Calcul du coût total si entrée
        if (isset($data['type']) && $data['type'] === 'entree') {
            if (isset($data['quantite']) && isset($data['cout_unitaire_eur'])) {
                $data['cout_total_eur'] = round($data['quantite'] * $data['cout_unitaire_eur'], 2);
            }
        }

        return $data;
    }

    protected function beforeSave(): void
    {
        // Recalculer le stock après modification
        $this->recalculateStock();
    }

    protected function recalculateStock(): void
    {
        $oldRecord = MouvementStock::find($this->record->id);
        $newData = $this->form->getState();

        if (!$oldRecord || !$oldRecord->matiere)
            return;

        DB::transaction(function () use ($oldRecord, $newData) {
            $matiere = $oldRecord->matiere;

            // Annuler l'ancien mouvement
            $oldQuantite = $oldRecord->quantite;
            $oldType = $oldRecord->type;

            $stockAfterUndo = match ($oldType) {
                'entree' => $matiere->quantite_actuelle - $oldQuantite,
                'sortie', 'perte' => $matiere->quantite_actuelle + $oldQuantite,
                'ajustement' => $matiere->quantite_actuelle - $oldQuantite + ($oldRecord->quantite_before_edit ?? $oldQuantite),
                default => $matiere->quantite_actuelle,
            };

            // Appliquer le nouveau mouvement
            $newQuantite = $newData['quantite'] ?? $oldQuantite;
            $newType = $newData['type'] ?? $oldType;

            $newStock = match ($newType) {
                'entree' => $stockAfterUndo + $newQuantite,
                'sortie', 'perte' => $stockAfterUndo - $newQuantite,
                'ajustement' => $newQuantite,
                default => $stockAfterUndo,
            };

            // Vérification stock négatif
            if ($newStock < 0) {
                throw new \Exception('Le stock ne peut pas être négatif. Stock actuel: ' . $matiere->quantite_actuelle . ' kg');
            }

            $matiere->update(['quantite_actuelle' => $newStock]);
        });
    }
}
