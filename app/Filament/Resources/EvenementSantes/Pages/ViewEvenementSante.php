<?php

namespace App\Filament\Resources\EvenementSantes\Pages;

use App\Filament\Resources\EvenementSantes\EvenementSanteResource;
use App\Models\EvenementSante;
use App\Models\Traitement;
use App\Models\SuiviTraitement;
use App\Models\Vaccination;
use App\Models\Animal;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEvenementSante extends ViewRecord
{
    protected static string $resource = EvenementSanteResource::class;

    protected string $view = 'filament.resources.evenement-santes.pages.view-evenement-sante';

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function getTraitementsProperty()
    {
        return Traitement::where('evenement_id', $this->record->id)
            ->orderByDesc('date_debut')
            ->get();
    }

    public function getTraitementsEnCoursProperty()
    {
        return $this->traitements->filter(fn($t) => $t->date_fin >= now());
    }

    public function getVaccinationsProperty()
    {
        return Vaccination::where('evenement_id', $this->record->id)
            ->orderByDesc('date_vaccination')
            ->get();
    }

    public function getSuivisTraitementProperty()
    {
        $suivis = [];

        foreach ($this->traitements as $traitement) {
            $suivis = array_merge($suivis, $traitement->suivis->map(fn($s) => [
                'traitement' => $traitement,
                'suivi' => $s,
            ])->toArray());
        }

        return collect($suivis);
    }

    public function getStatutBadgeColorProperty(): string
    {
        return match ($this->record->statut) {
            'ouvert' => 'info',
            'en_cours' => 'warning',
            'resolu' => 'success',
            'chronique' => 'danger',
            default => 'gray',
        };
    }

    public function getTypeIconProperty(): string
    {
        return match ($this->record->type) {
            'maladie' => 'heroicon-o-bug-ant',
            'soin_curatif' => 'heroicon-o-heart',
            'soin_preventif' => 'heroicon-o-shield-check',
            'vaccination' => 'heroicon-o-beaker',
            'vermifuge' => 'heroicon-o-pill',
            'chirurgie' => 'heroicon-o-scissors',
            'controle' => 'heroicon-o-clipboard-document-check',
            default => 'heroicon-o-plus-circle',
        };
    }

    public function getDureeProperty(): ?string
    {
        if (!$this->record->date_evenement) {
            return null;
        }

        $fin = $this->record->date_fin ?? now();
        $duree = $this->record->date_evenement->diffInDays($fin);

        return $duree . ' jour' . ($duree > 1 ? 's' : '');
    }

    public function getAnimalProperty(): ?Animal
    {
        return $this->record->animal;
    }

    public function getCoutTotalProperty(): float
    {
        $coutTraitements = $this->traitements->sum('cout_eur') ?? 0;
        $coutVaccinations = $this->vaccinations->sum('cout_eur') ?? 0;
        $coutEvenement = $this->record->cout_eur ?? 0;

        return $coutEvenement + $coutTraitements + $coutVaccinations;
    }


    public function getTitle(): string
    {
        return "Fiche d'évènement ".ucfirst($this->record->type) . ' - ' . $this->record->animal->numero_identification;
    }
}
