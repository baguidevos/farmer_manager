<?php

namespace App\Filament\Resources\TransfertLots\Pages;

use App\Filament\Resources\TransfertLots\TransfertLotResource;
use App\Models\TransfertLot;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateTransfertLot extends CreateRecord
{
    protected static string $resource = TransfertLotResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Définir l'utilisateur qui enregistre
        $data['enregistre_par'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        // Mettre à jour le lot de l'animal
        $this->updateAnimalLot();
    }

    protected function updateAnimalLot(): void
    {
        $record = $this->record;
        $animal = $record->animal;

        if (!$animal)
            return;

        DB::transaction(function () use ($record, $animal) {
            // Changer le lot de l'animal
            $animal->lot_id = $record->lot_destination_id;
            $animal->save();
        });
    }
}
