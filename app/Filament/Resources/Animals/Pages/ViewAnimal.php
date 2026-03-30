<?php

namespace App\Filament\Resources\Animals\Pages;

use App\Filament\Resources\Animals\AnimalResource;
use App\Models\EvenementSante;
use App\Models\Distribution;
use App\Models\Pesee;
use App\Models\Traitement;
use App\Models\Vaccination;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAnimal extends ViewRecord
{
    protected static string $resource = AnimalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function getHistoriqueSanteProperty()
    {
        return EvenementSante::where('animal_id', $this->record->id)
            ->orderBy('date_evenement', 'desc')
            ->get();
    }

    public function getTraitementsEnCoursProperty()
    {
        return Traitement::where('animal_id', $this->record->id)
            ->EnCours()
            ->get();
    }

    public function getRappelsVaccinsProperty()
    {
        return Vaccination::where('animal_id', $this->record->id)
            ->where('rappel_effectue', false)
            ->where('date_rappel_prevu', '<=', now()->addDays(30))
            ->get();
    }

    public function getHistoriqueAlimProperty()
    {
        return Distribution::where('animal_id', $this->record->id)
            ->orderBy('date_distribution', 'desc')
            ->get();
    }

    public function getMoyenneQuotidienneProperty()
    {
        $distributions = $this->historiqueAlim;
        if ($distributions->isEmpty()) {
            return null;
        }
        $total = $distributions->sum('quantite_kg');
        $days = max(1, $distributions->max('date_distribution')->diffInDays($distributions->min('date_distribution')));
        return $total / $days;
    }

    public function getDernierePeseeProperty()
    {
        return Pesee::where('animal_id', $this->record->id)
            ->orderBy('date_pesee', 'desc')
            ->first();
    }

    public function getEvolutionPoidsProperty()
    {
        $pesees = Pesee::where('animal_id', $this->record->id)
            ->orderBy('date_pesee', 'asc')
            ->get();

        return [
            'labels' => $pesees->pluck('date_pesee')->map(fn($d) => $d?->format('d/m/Y'))->toArray(),
            'data' => $pesees->pluck('poids_kg')->toArray(),
        ];
    }

    public function getPoidsNaissanceProperty()
    {
        return $this->record->metadata['poids_naissance'] ?? null;
    }

    public function getGmqProperty()
    {
        $pesees = Pesee::where('animal_id', $this->record->id)
            ->orderBy('date_pesee', 'asc')
            ->get();

        if ($pesees->count() < 2) {
            return null;
        }

        $first = $pesees->first();
        $last = $pesees->last();
        $days = max(1, $first->date_pesee->diffInDays($last->date_pesee));
        $weightDiff = $last->poids_kg - $first->poids_kg;

        return round($weightDiff / $days, 3);
    }

    public function getAgeProperty()
    {
        if (!$this->record->date_naissance) {
            return null;
        }
        return $this->record->date_naissance->diff(now());
    }

    public function getHistoriqueCompletProperty()
    {
        $events = [];

        // Naissance
        if ($this->record->date_naissance) {
            $events[] = [
                'type' => 'naissance',
                'label' => 'Naissance',
                'date' => $this->record->date_naissance,
                'description' => 'Animal né(e)' . ($this->record->origine ? ' à ' . $this->record->origine : ''),
                'icon' => 'heroicon-o-heart',
                'color' => 'success',
            ];
        }

        // Pesées
        foreach (Pesee::where('animal_id', $this->record->id)->orderBy('date_pesee')->get() as $pesee) {
            $events[] = [
                'type' => 'pesee',
                'label' => 'Pesée',
                'date' => $pesee->date_pesee,
                'description' => $pesee->poids_kg . ' kg',
                'icon' => 'heroicon-o-scale',
                'color' => 'primary',
            ];
        }

        // Traitements
        foreach (Traitement::where('animal_id', $this->record->id)->orderBy('date_debut')->get() as $traitement) {
            $events[] = [
                'type' => 'traitement',
                'label' => $traitement->nom,
                'date' => $traitement->date_debut,
                'description' => $traitement->description ?? 'Traitement administré',
                'icon' => 'heroicon-o-beaker',
                'color' => 'warning',
            ];
        }

        // Vaccinations
        foreach (Vaccination::where('animal_id', $this->record->id)->orderBy('date_vaccination')->get() as $vaccin) {
            $events[] = [
                'type' => 'vaccination',
                'label' => 'Vaccination - ' . ($vaccin->vaccin ?? 'Vaccin'),
                'date' => $vaccin->date_vaccination,
                'description' => $vaccin->notes ?? 'Vaccin administré',
                'icon' => 'heroicon-o-syringe',
                'color' => 'info',
            ];
        }

        // Transferts
        foreach ($this->record->transferts()->orderBy('date_transfert')->get() as $transfert) {
            $events[] = [
                'type' => 'transfert',
                'label' => 'Transfert de lot',
                'date' => $transfert->date_transfert,
                'description' => 'Vers: ' . ($transfert->lotDestination?->nom ?? 'Inconnu'),
                'icon' => 'heroicon-o-arrows-right-left',
                'color' => 'gray',
            ];
        }

        // Trier par date
        usort($events, fn($a, $b) => $b['date'] <=> $a['date']);

        return $events;
    }
}
