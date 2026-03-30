<?php

namespace App\Filament\Resources\Traitements\Pages;

use App\Filament\Resources\Traitements\TraitementResource;
use App\Models\Traitement;
use App\Models\Animal;
use App\Models\EvenementSante;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTraitement extends ViewRecord
{
    protected static string $resource = TraitementResource::class;

    protected string $view = 'filament.resources.traitements.pages.view-traitement';

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function getAnimalProperty(): ?Animal
    {
        return $this->record->animal;
    }

    public function getEvenementProperty(): ?EvenementSante
    {
        return $this->record->evenement;
    }

    public function getSuivisAdministresProperty()
    {
        return $this->record->suivis->where('administre', true);
    }

    public function getSuivisNonAdministresProperty()
    {
        return $this->record->suivis->where('administre', false);
    }

    public function getProgressionProperty(): int
    {
        if ($this->record->duree_jours == 0)
            return 0;
        return round(($this->suivisAdministres->count() / $this->record->duree_jours) * 100);
    }

    public function getStatutProperty(): string
    {
        if ($this->record->date_fin < now()) {
            return $this->suivisAdministres->count() >= $this->record->duree_jours ? 'termine' : 'incomplete';
        }
        return $this->record->date_fin >= now() ? 'en_cours' : 'termine';
    }

    public function getJoursRestantsProperty(): int
    {
        if ($this->record->date_fin < now())
            return 0;
        return now()->diffInDays($this->record->date_fin, false);
    }

    public function getAttenteViandeActiveProperty(): bool
    {
        return $this->record->fin_attente_viande && $this->record->fin_attente_viande >= now();
    }

    public function getAttenteLaitActiveProperty(): bool
    {
        return $this->record->fin_attente_lait && $this->record->fin_attente_lait >= now();
    }

    public function getJoursAttenteViandeRestantsProperty(): int
    {
        if (!$this->record->fin_attente_viande || $this->record->fin_attente_viande->isPast())
            return 0;
        return now()->diffInDays($this->record->fin_attente_viande);
    }

    public function getJoursAttenteLaitRestantsProperty(): int
    {
        if (!$this->record->fin_attente_lait || $this->record->fin_attente_lait->isPast())
            return 0;
        return now()->diffInDays($this->record->fin_attente_lait);
    }
}
