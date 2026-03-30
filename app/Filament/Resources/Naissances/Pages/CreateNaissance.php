<?php

namespace App\Filament\Resources\Naissances\Pages;

use App\Filament\Resources\Naissances\NaissanceResource;
use App\Filament\Resources\Naissances\Schemas\NaissanceForm;
use App\Models\Animal;
use App\Models\Naissance;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class CreateNaissance extends CreateRecord
{
    protected static string $resource = NaissanceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Générer un identifiant unique pour la portée
        $data['numero_portee'] = NaissanceForm::generateNumeroPortee();

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        $petits = $data['petits'] ?? [];
        $numeroPortee = $data['numero_portee'];

        // Retirer les données des petits du formulaire principal
        unset($data['petits']);
        unset($data['type_mise_bas']); // Sera recalculé

        // Recalculer le type de mise-bas
        $data['type_mise_bas'] = match (count($petits)) {
            1 => 'simple',
            2 => 'double',
            3 => 'triple',
            default => 'multiple',
        };

        $naissances = [];

        // Créer une naissance pour chaque petit
        foreach ($petits as $index => $petitData) {
            $naissanceData = array_merge($data, [
                'exploitation_id' => auth()->user()->current_exploitation_id,
                'sexe' => $petitData['sexe'],
                'poids_naissance_kg' => $petitData['poids_naissance_kg'],
                'etat_sante_naissance' => $petitData['etat_sante_naissance'],
                'numero_portee' => $numeroPortee,
                // 'lot_id' => $petitData['lot_id'],
            ]);


            // Créer la naissance
            $naissance = Naissance::create($naissanceData);

            // Créer la fiche animal pour le petit
            $animal = $this->creerAnimal($naissance, $petitData);

            // Lier le petit à la naissance
            $naissance->petit_id = $animal->id;
            $naissance->save();

            $naissances[] = $naissance;
        }

        // Retourner la première naissance (pour la redirection)
        return $naissances[0];
    }

    protected function creerAnimal(Naissance $naissance, array $petitData): Animal
    {
        $animal = new Animal();
        $animal->exploitation_id = $naissance->exploitation_id;
        // $animal->mere_id = $naissance->mere_id;
        // $animal->pere_id = $naissance->pere_id;
        $animal->date_naissance = $naissance->date_naissance;
        $animal->poids_actuel_kg = $naissance->poids_naissance_kg;
        $animal->sexe = $naissance->sexe;
        $animal->espece = $naissance->mere->espece;
        $animal->lot_id = $petitData['lot_id'] ?? null;
        $animal->nom = $petitData['nom'] ?? null;
        $animal->etat_sante = match ($naissance->etat_sante_naissance) {
            5, 4 => 'bon',
            3 => 'correct',
            2 => 'faible',
            1 => 'malade',
            0 => 'decede',
            default => 'bon',
        };

        self::updatePrefix($naissance->mere->espece, $animal);

        $animal->save();

        return $animal;
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Naissance(s) enregistrée(s)')
            ->body('La fiche animal a été créée automatiquement pour chaque petit de la portée.');
    }




    protected function updatePrefix(?string $espece, Model $model): void
    {
        $prefixes = [
            'bovin' => 'BOV',
            'caprin' => 'CAP',
            'ovin' => 'OVN',
            'volaille' => 'VOL',
            'porcin' => 'POR',
        ];



        if (isset($prefixes[$espece])) {
            $year = now()->year;
            $nextSeq = Animal::where('espece', $espece)
                ->whereYear('created_at', $year)
                ->count() + 1;

            $model->numero_identification = sprintf('%s-%d-%04d', $prefixes[$espece], $year, $nextSeq);
        }
    }
}
