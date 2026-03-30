<?php

namespace App\Filament\Resources\LotAliments\Pages;

use App\Filament\Resources\LotAliments\LotAlimentResource;
use App\Models\LotAliment;
use App\Models\MatierePremiere;
use App\Models\MouvementStock;
use App\Models\Formule;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Eloquent\Model;

class CreateLotAliment extends CreateRecord
{
    protected static string $resource = LotAlimentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Générer la référence automatiquement
        if (empty($data['reference'])) {
            $data['reference'] = LotAliment::generateReference(auth()->user()->current_exploitation_id);
        }

        // Définir la date de préparation si non définie
        if (!isset($data['date_preparation'])) {
            $data['date_preparation'] = now();
        }

        // Définir l'utilisateur qui prépare
        if (!isset($data['prepare_par'])) {
            $data['prepare_par'] = auth()->id();
        }

        // Initialiser quantite_restante_kg à quantite_preparee_kg
        if (isset($data['quantite_preparee_kg'])) {
            $data['quantite_restante_kg'] = $data['quantite_preparee_kg'];
        }

        // Calculer le coût total basé sur la formule
        if (isset($data['formule_id']) && isset($data['quantite_preparee_kg'])) {
            $formule = Formule::find($data['formule_id']);
            if ($formule && $formule->cout_kg_calcule) {
                $data['cout_total_eur'] = round($data['quantite_preparee_kg'] * $formule->cout_kg_calcule, 2);
            }
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        // Rediriger vers la page de vue du lot créé
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }

    protected function handleRecordCreation(array $data): Model
    {
        return app()->call(function (DatabaseManager $db) use ($data) {
            return $db->transaction(function () use ($data) {
                // 1. Créer le lot d'aliment
                $lotAliment = LotAliment::create($data);

                // 2. Décrémenter les stocks des matières premières
                $formule = Formule::with('ingredients.matiere')->find($data['formule_id']);

                if ($formule) {
                    foreach ($formule->ingredients as $ingredient) {
                        $quantiteRequise = ($ingredient->quantite_kg * $data['quantite_preparee_kg']) / 100;

                        // Créer un mouvement de sortie
                        MouvementStock::create([
                            // 'exploitation_id' => auth()->user()->current_exploitation_id,
                            'matiere_id' => $ingredient->matiere_id,
                            'type' => 'sortie',
                            'quantite' => $quantiteRequise,
                            'cout_unitaire_eur' => $ingredient->matiere->cout_moyen_pondere,
                            'date_mouvement' => now(),
                            'motif' => 'Production lot aliment: ' . $lotAliment->reference,
                            'lot_aliment_id' => $lotAliment->id,
                            'enregistre_par' => auth()->id(),
                        ]);

                        // Mettre à jour le stock de la matière première
                        $ingredient->matiere->decrement('quantite_actuelle', $quantiteRequise);
                    }
                }

                return $lotAliment;
            });
        });
    }
}
