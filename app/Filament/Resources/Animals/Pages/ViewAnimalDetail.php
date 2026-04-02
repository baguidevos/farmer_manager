<?php

namespace App\Filament\Resources\AnimauxResource\Pages;

use App\Filament\Resources\Animals\AnimalResource;
use App\Filament\Resources\AnimauxResource;
use App\Filament\Resources\EvenementSantes\EvenementSanteResource;
use App\Filament\Resources\EvenementSantes\Schemas\EvenementSanteForm;
use App\Models\Animal;
use App\Models\EvenementSante;
use App\Models\Pesee;
use App\Models\Distribution;
use App\Models\Traitement;
use App\Models\Vaccination;
use App\Models\Naissance;
use App\Models\Deces;
use App\Models\TransfertLot;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use stdClass;

class ViewAnimalDetail extends ViewRecord
{
    protected static string $resource = AnimalResource::class;

    protected string $view = 'filament.resources.animals.pages.view-animal';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('print')
                ->label('Imprimer')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->action(fn() => $this->printFiche()),

            Actions\CreateAction::make('nouveau_soin')
                ->label('Nouveau Soin')
                ->icon('heroicon-o-heart')
                ->color('danger')
                ->model(EvenementSante::class)
                ->form([
                    Grid::make(2)
                    ->schema([
                        
                    Select::make('type')
                        ->label('Type de soin')
                        ->required()
                        ->options([
                            'vaccination' => 'Vaccination',
                            'vermifuge' => 'Vermifuge',
                            'soin_curatif' => 'Soin curatif',
                            'soin_preventif' => 'Soin préventif',
                            'chirurgie' => 'Chirurgie',
                        ]),
                    DateTimePicker::make('date_evenement')
                        ->label('Date et heure')
                        ->required()
                        ->default(now()),
                    TextInput::make('description')
                        ->label('Description')
                        ->maxLength(500),
                    TextInput::make('medicament')
                        ->label('Médicament')
                        ->maxLength(200),
                    TextInput::make('dosage')
                        ->label('Dosage')
                        ->maxLength(100),
                    TextInput::make('veterinaire')
                        ->label('Vétérinaire')
                        ->maxLength(200),
                    TextInput::make('cout_eur')
                        ->label('Coût (€)')
                        ->numeric()
                        ->prefix('€'),
                    ])
                ])
                ->mutateFormDataUsing(fn(array $data): array => [
                    ...$data,
                    'animal_id' => $this->record->id,
                    'exploitation_id' => $this->record->exploitation_id,
                    'statut' => 'ouvert',
                    'enregistre_par' => auth()->id(),
                ])
                ->after(function ($record) {
                    Notification::make()
                        ->title('Soin enregistré')
                        ->success()
                        ->send();
                })
                ,

            Actions\EditAction::make('modifier')
                ->label('Modifier')
                ->icon('heroicon-o-pencil'),

            Actions\Action::make('deces')
                ->label('Décès')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Enregistrer un décès')
                ->modalDescription('Cette action est irréversible. L\'animal sera archivé.')
                ->form([
                    DateTimePicker::make('date_deces')
                        ->label('Date du décès')
                        ->required()
                        ->default(now()),
                    Select::make('cause')
                        ->label('Cause du décès')
                        ->required()
                        ->options([
                            'maladie_infectieuse' => 'Maladie infectieuse',
                            'digestif' => 'Problème digestif',
                            'respiratoire' => 'Problème respiratoire',
                            'predation' => 'Prédation',
                            'accident' => 'Accident',
                            'indeterminee' => 'Indéterminée',
                            'autre' => 'Autre',
                        ]),
                    Textarea::make('synopsis')
                        ->label('Synopsis médical')
                        ->rows(3),
                ])
                ->action(fn(array $data) => $this->enregistrerDeces($data)),

            Actions\Action::make('transfert')
                ->label('Transférer')
                ->icon('heroicon-o-arrow-right-circle')
                ->color('info')
                ->form([
                    Select::make('lot_id')
                        ->label('Lot de destination')
                        ->relationship('lot', 'nom')
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('batiment')
                        ->label('Bâtiment')
                        ->maxLength(100),
                    DatePicker::make('date_transfert')
                        ->label('Date du transfert')
                        ->required()
                        ->default(now()),
                    Textarea::make('motif')
                        ->label('Notes')
                        ->rows(2),
                ])
                ->action(fn(array $data) => $this->transfertAnimal($data)),
        ];
    }

    public function getViewData(): array
    {
        $animal = $this->record;

        // Calcul de l'âge
        $age = $animal->date_naissance
            ? now()->diff($animal->date_naissance)
            : null;

        // Dernière pesée
        $dernierePesee = Pesee::where('animal_id', $animal->id)
            ->orderBy('date_pesee', 'desc')
            ->first();

        // Poids de naissance
        $poidsNaissance = Pesee::where('animal_id', $animal->id)
            ->orderBy('date_pesee', 'asc')
            ->value('poids_kg');

        // GMQ calculé
        $gmq = $dernierePesee?->note_gmq;

        // Historique santé (4 derniers)
        $historiqueSante = EvenementSante::where('animal_id', $animal->id)
            ->orderBy('date_evenement', 'desc')
            ->limit(4)
            ->get();

        // Historique alimentaire (4 derniers)
        $historiqueAlim = Distribution::where('animal_id', $animal->id)
            ->orWhere('lot_id', $animal->lot_id)
            ->orderBy('date_distribution', 'desc')
            ->limit(4)
            ->get();

        // Moyenne quotidienne
        $moyenneQuotidienne = Distribution::where('animal_id', $animal->id)
            ->orWhere('lot_id', $animal->lot_id)
            ->where('date_distribution', '>=', now()->subDays(30))
            ->avg('quantite_kg');

        // Historique complet (10 derniers événements)
        $historiqueComplet = $this->getHistoriqueComplet($animal, 10);

        // Évolution du poids (6 derniers mois)
        $evolutionPoids = $this->getEvolutionPoids($animal);

        // Traitements en cours
        $traitementsEnCours = Traitement::where('animal_id', $animal->id)
            ->where('date_fin', '>=', now())
            ->get();

        // Vaccinations à rappeler
        $rappelsVaccins = Vaccination::where('animal_id', $animal->id)
            ->where('rappel_effectue', false)
            ->where('date_rappel_prevu', '<=', now())
            ->get();

        return [
            'age' => $age,
            'dernierePesee' => $dernierePesee,
            'poidsNaissance' => $poidsNaissance,
            'gmq' => $gmq,
            'historiqueSante' => $historiqueSante,
            'historiqueAlim' => $historiqueAlim,
            'moyenneQuotidienne' => $moyenneQuotidienne,
            'historiqueComplet' => $historiqueComplet,
            'evolutionPoids' => $evolutionPoids,
            'traitementsEnCours' => $traitementsEnCours,
            'rappelsVaccins' => $rappelsVaccins,
        ];
    }

    // ─────────────────────────────────────
    // Actions
    // ─────────────────────────────────────

    protected function enregistrerDeces(array $data): void
    {
        DB::transaction(function () use ($data) {
            // Créer l'enregistrement de décès
            Deces::create([
                'animal_id' => $this->record->id,
                'exploitation_id' => $this->record->exploitation_id,
                'date_deces' => $data['date_deces'],
                'cause' => $data['cause'],
                'cause_detail' => $data['synopsis'] ?? null,
                'enregistre_par' => auth()->id(),
            ]);

            // Archiver l'animal
            $this->record->statut = 'decede';
            $this->record->archived_at = now();
            $this->record->save();
        });

        Notification::make()
            ->title('Décès enregistré')
            ->body('L\'animal a été archivé.')
            ->danger()
            ->send();

        $this->redirect(AnimalResource::getUrl('index'));
    }

    protected function transfertAnimal(array $data): void
    {
        DB::transaction(function () use ($data) {
            // Créer l'enregistrement de transfert
            TransfertLot::create([
                'animal_id' => $this->record->id,
                'exploitation_id' => $this->record->exploitation_id,
                'lot_source_id' => $this->record->lot_id,
                'lot_destination_id' => $data['lot_id'],
                'batiment_destination' => $data['batiment'] ?? null,
                'date_transfert' => $data['date_transfert'],
                'motif' => $data['motif'] ?? null,
                'enregistre_par' => auth()->id(),
            ]);

            // Mettre à jour le lot de l'animal
            $this->record->lot_id = $data['lot_id'];
            $this->record->save();
        });

        Notification::make()
            ->title('Transfert effectué')
            ->success()
            ->send();
    }

    protected function printFiche(): void
    {
        // Générer un PDF de la fiche animale
        // À implémenter avec DomPDF ou Snappy
        Notification::make()
            ->title('Génération du PDF...')
            ->info()
            ->send();
    }

    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected function getHistoriqueComplet(Animal $animal, int $limit = 10): array
    {
        $events = [];

        // Distributions
        $distributions = Distribution::where('animal_id', $animal->id)
            ->orWhere('lot_id', $animal->lot_id)
            ->orderBy('date_distribution', 'desc')
            ->limit($limit)
            ->get()
            ->map(fn($d) => [
                'date' => $d->date_distribution,
                'type' => 'distribution',
                'label' => 'Distribution Alimentaire',
                'description' => "{$d->quantite_kg} kg - {$d->lotAliment?->formule?->nom}",
                'icon' => 'heroicon-o-circle-stack',
                'color' => 'primary',
            ])
            ->all();

        // Événements santé
        $sante = EvenementSante::where('animal_id', $animal->id)
            ->orderBy('date_evenement', 'desc')
            ->limit($limit)
            ->get()
            ->map(fn($e) => [
                'date' => $e->date_evenement,
                'type' => 'sante',
                'label' => match ($e->type) {
                    'vaccination' => 'Vaccination',
                    'vermifuge' => 'Vermifuge',
                    'maladie' => 'Maladie',
                    'soin_curatif' => 'Soin Curatif',
                    'controle' => 'Contrôle',
                    default => $e->type,
                },
                'description' => $e->description,
                'icon' => 'heroicon-o-heart',
                'color' => 'danger',
            ])
            ->all();

        // Pesées
        $pesees = Pesee::where('animal_id', $animal->id)
            ->orderBy('date_pesee', 'desc')
            ->limit($limit)
            ->get()
            ->map(fn($p) => [
                'date' => $p->date_pesee,
                'type' => 'pesee',
                'label' => 'Pesée',
                'description' => "{$p->poids_kg} kg" . ($p->note_gmq ? " (GMQ: {$p->note_gmq} kg/j)" : ""),
                'icon' => 'heroicon-o-scale',
                'color' => 'success',
            ])
            ->all();

        // Fusionner et trier par date
        $all = array_merge($distributions, $sante, $pesees);

        // Ajouter acquisition
        if ($animal->date_acquisition) {
            $all[] = [
                'date' => $animal->date_acquisition,
                'type' => 'acquisition',
                'label' => 'Acquisition',
                'description' => "Arrivé de {$animal->origine}" . ($animal->prix_acquisition_eur ? " - Prix: {$animal->prix_acquisition_eur} €" : ""),
                'icon' => 'heroicon-o-truck',
                'color' => 'info',
            ];
        }

        // Ajouter naissance
        if ($animal->date_naissance) {
            $all[] = [
                'date' => $animal->date_naissance,
                'type' => 'naissance',
                'label' => 'Naissance',
                'description' => "Né(e) dans l'exploitation",
                'icon' => 'heroicon-o-heart',
                'color' => 'pink',
            ];
        }

        // Trier par date et limiter
        usort($all, fn($a, $b) => $b['date'] <=> $a['date']);

        return array_values(array_slice($all, 0, $limit));
    }

    protected function getEvolutionPoids(Animal $animal): array
    {
        $pesees = Pesee::where('animal_id', $animal->id)
            ->orderBy('date_pesee', 'asc')
            ->get();

        $labels = [];
        $data = [];

        foreach ($pesees as $pesee) {
            $labels[] = $pesee->date_pesee->format('M');
            $data[] = $pesee->poids_kg;
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}