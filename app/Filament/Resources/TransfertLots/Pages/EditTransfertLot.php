<?php

namespace App\Filament\Resources\TransfertLots\Pages;

use App\Filament\Resources\TransfertLots\TransfertLotResource;
use App\Models\TransfertLot;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditTransfertLot extends EditRecord
{
    protected static string $resource = TransfertLotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        // Recalculer le lot de l'animal après modification
        $this->updateAnimalLot();
    }

    protected function updateAnimalLot(): void
    {
        $oldRecord = TransfertLot::find($this->record->id);
        $newData = $this->form->getState();

        if (!$oldRecord || !$oldRecord->animal)
            return;

        DB::transaction(function () use ($oldRecord, $newData) {
            $animal = $oldRecord->animal;

            // Annuler l'ancien transfert
            if ($oldRecord->lot_source_id) {
                $animal->lot_id = $oldRecord->lot_source_id;
                $animal->save();
            }

            // Appliquer le nouveau transfert
            $newLotDestination = $newData['lot_destination_id'] ?? $oldRecord->lot_destination_id;
            $animal->lot_id = $newLotDestination;
            $animal->save();
        });
    }
}
