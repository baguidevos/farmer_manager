<?php

namespace App\Filament\Resources\EvenementSantes\Schemas;

use App\Models\Animal;
use App\Models\EvenementSante;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class EvenementSanteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Événement de Santé')
                    ->columnSpanFull()
                    ->tabs([
                        // ─────────────────────────────────────
                        // Onglet : Informations
                        // ─────────────────────────────────────
                        Tabs\Tab::make('Informations')
                            ->icon('heroicon-o-clipboard-document')
                            ->schema([
                                Section::make('Identification')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('animal_id')
                                            ->label('Animal')
                                            ->relationship(
                                                'animal',
                                                'numero_identification',
                                                fn($query) =>
                                                $query->whereNull('archived_at')
                                            )
                                            ->searchable()
                                            ->preload()
                                            ->getOptionLabelFromRecordUsing(
                                                fn($record) =>
                                                "{$record->numero_identification} - {$record->nom}"
                                            )
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(
                                                fn(Set $set, ?string $state) =>
                                                self::loadAnimalInfo($set, $state)
                                            ),

                                        Select::make('type')
                                            ->label('Type d\'événement')
                                            ->required()
                                            ->options([
                                                'maladie' => '🏥 Maladie',
                                                'soin_curatif' => '💉 Soin Curatif',
                                                'soin_preventif' => '🛡️ Soin Préventif',
                                                'vaccination' => '💉 Vaccination',
                                                'vermifuge' => '🪱 Vermifuge',
                                                'chirurgie' => '🔪 Chirurgie',
                                                'controle' => '📋 Contrôle de Routine',
                                                'autre' => '📦 Autre',
                                            ])
                                            ->default('controle')
                                            ->live(),

                                        DateTimePicker::make('date_evenement')
                                            ->label('Date et heure')
                                            ->required()
                                            ->default(now())
                                            ->maxDate(now())
                                            ->native(false),

                                        Select::make('statut')
                                            ->label('Statut')
                                            ->required()
                                            ->options([
                                                'ouvert' => '🔴 Ouvert',
                                                'en_cours' => '🟡 En cours',
                                                'resolu' => '🟢 Résolu',
                                                'chronique' => '⚫ Chronique',
                                            ])
                                            ->default('ouvert')
                                            ->live(),
                                    ]),

                                Section::make('Diagnostic & Symptômes')
                                    ->columns(2)
                                    ->schema([
                                        TagsInput::make('symptomes')
                                            ->label('Symptômes')
                                            ->placeholder('Ajouter un symptôme')
                                            ->columnSpanFull()
                                            ->suggestions([
                                                'Fièvre',
                                                'Toux',
                                                'Boiterie',
                                                'Diarrhée',
                                                'Perte d\'appétit',
                                                'Abattement',
                                                'Écoulement nasal',
                                                'Lésions cutanées',
                                                'Gonflement',
                                                'Vomissements',
                                            ]),

                                        Textarea::make('diagnostic')
                                            ->label('Diagnostic')
                                            ->maxLength(2000)
                                            ->rows(3)
                                            ->columnSpanFull()
                                            ->placeholder('Diagnostic du vétérinaire...'),

                                        Textarea::make('description')
                                            ->label('Description détaillée')
                                            ->maxLength(2000)
                                            ->rows(4)
                                            ->columnSpanFull()
                                            ->placeholder('Observations, contexte, évolution...'),

                                        TextInput::make('veterinaire')
                                            ->label('Vétérinaire')
                                            ->maxLength(200)
                                            ->placeholder('Dr. Bernard'),

                                        TextInput::make('cout_eur')
                                            ->label('Coût (€)')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(99999.99)
                                            ->prefix('€')
                                            ->suffix('EUR'),

                                        FileUpload::make('document_url')
                                            ->label('Documents joints')
                                            ->directory('sante/documents')
                                            ->maxFiles(5)
                                            ->maxSize(10240)
                                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // ─────────────────────────────────────
                        // Onglet : Traitements
                        // ─────────────────────────────────────
                        Tabs\Tab::make('Traitements')
                            ->icon(Heroicon::OutlinedHeart)
                            ->schema([
                                Section::make('Médicaments prescrits')
                                    ->description('Ajoutez les traitements associés à cet événement')
                                    ->schema([
                                        Repeater::make('traitements')
                                            ->relationship('traitements')
                                            ->schema([
                                                TextInput::make('medicament')
                                                    ->label('Médicament')
                                                    ->required()
                                                    ->maxLength(200)
                                                    ->placeholder('Ex: Ivermectine, Carfax...'),

                                                TextInput::make('substance_active')
                                                    ->label('Substance active')
                                                    ->maxLength(200)
                                                    ->placeholder('Ex: Ivermectine 1%'),

                                                TextInput::make('dosage')
                                                    ->label('Dosage')
                                                    ->required()
                                                    ->maxLength(100)
                                                    ->placeholder('Ex: 1ml/10kg'),

                                                Select::make('voie_administration')
                                                    ->label('Voie d\'administration')
                                                    ->required()
                                                    ->options([
                                                        'orale' => '👄 Orale',
                                                        'injectable_sc' => '💉 Sous-cutanée',
                                                        'injectable_im' => '💉 Intramusculaire',
                                                        'injectable_iv' => '💉 Intraveineuse',
                                                        'locale' => '🧴 Locale',
                                                        'auriculaire' => '👂 Auriculaire',
                                                    ])
                                                    ->default('injectable_im'),

                                                TextInput::make('frequence')
                                                    ->label('Fréquence')
                                                    ->maxLength(100)
                                                    ->placeholder('Ex: 1 fois/jour pendant 5 jours'),

                                                TextInput::make('duree_jours')
                                                    ->label('Durée (jours)')
                                                    ->numeric()
                                                    ->minValue(1)
                                                    ->maxValue(365)
                                                    ->required(),

                                                DatePicker::make('date_debut')
                                                    ->label('Date de début')
                                                    ->required()
                                                    ->default(now()),

                                                TextInput::make('delai_attente_viande_jours')
                                                    ->label('Délai d\'attente viande')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(365)
                                                    ->suffix('jours')
                                                    ->default(0),

                                                TextInput::make('delai_attente_lait_jours')
                                                    ->label('Délai d\'attente lait')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(365)
                                                    ->suffix('jours')
                                                    ->default(0),

                                                TextInput::make('cout_eur')
                                                    ->label('Coût (€)')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(9999.99)
                                                    ->prefix('€'),
                                            ])
                                            ->columns(3)
                                            ->addActionLabel('Ajouter un traitement')
                                            ->collapsible()
                                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data, $livewire): array {
                                                // Récupérer l'animal_id depuis le formulaire parent
                                                $animalId = $livewire->data['animal_id'] ?? null;

                                                // Calculer date_fin automatiquement
                                                $dateDebut = $data['date_debut'] ?? now();
                                                $dureeJours = $data['duree_jours'] ?? 0;
                                                $delaiAttenteViande = $data['delai_attente_viande_jours'] ?? 0;
                                                $delaiAttenteLait = $data['delai_attente_lait_jours'] ?? 0;

                                                $dateFin = Carbon::parse($dateDebut)->addDays($dureeJours);
                                                $finAttenteViande = $dateFin->copy()->addDays($delaiAttenteViande);
                                                $finAttenteLait = $dateFin->copy()->addDays($delaiAttenteLait);

                                                return array_merge($data, [
                                                    'animal_id' => $animalId,
                                                    'date_fin' => $dateFin,
                                                    'fin_attente_viande' => $finAttenteViande,
                                                    'fin_attente_lait' => $finAttenteLait,
                                                ]);
                                            })
                                            ->mutateRelationshipDataBeforeSaveUsing(function (array $data, $livewire): array {
                                                // Calculer date_fin automatiquement lors de la modification
                                                $dateDebut = $data['date_debut'] ?? now();
                                                $dureeJours = $data['duree_jours'] ?? 0;
                                                $delaiAttenteViande = $data['delai_attente_viande_jours'] ?? 0;
                                                $delaiAttenteLait = $data['delai_attente_lait_jours'] ?? 0;

                                                $dateFin = Carbon::parse($dateDebut)->addDays($dureeJours);
                                                $finAttenteViande = $dateFin->copy()->addDays($delaiAttenteViande);
                                                $finAttenteLait = $dateFin->copy()->addDays($delaiAttenteLait);

                                                return array_merge($data, [
                                                    'date_fin' => $dateFin,
                                                    'fin_attente_viande' => $finAttenteViande,
                                                    'fin_attente_lait' => $finAttenteLait,
                                                ]);
                                            }),
                                    ]),
                            ]),

                        // ─────────────────────────────────────
                        // Onglet : Vaccinations
                        // ─────────────────────────────────────
                        Tabs\Tab::make('Vaccinations')
                            ->icon(Heroicon::AdjustmentsHorizontal)
                            ->schema([
                                Section::make('Vaccinations administrées')
                                    ->schema([
                                        Repeater::make('vaccinations')
                                            ->relationship('vaccinations')
                                            ->schema([
                                                TextInput::make('maladie_ciblee')
                                                    ->label('Maladie ciblée')
                                                    ->required()
                                                    ->maxLength(100)
                                                    ->placeholder('Ex: Clostridioses, Pasteurellose...'),

                                                TextInput::make('vaccin')
                                                    ->label('Nom du vaccin')
                                                    ->required()
                                                    ->maxLength(200)
                                                    ->placeholder('Ex: Carfax, Heptavalent...'),

                                                TextInput::make('lot_vaccin')
                                                    ->label('N° lot vaccin')
                                                    ->maxLength(50),

                                                DatePicker::make('date_expiration_vaccin')
                                                    ->label('Date d\'expiration'),

                                                DatePicker::make('date_vaccination')
                                                    ->label('Date de vaccination')
                                                    ->required()
                                                    ->default(now()),

                                                TextInput::make('dose_ml')
                                                    ->label('Dose (ml)')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(100)
                                                    ->step(0.1)
                                                    ->suffix('ml'),

                                                Select::make('voie')
                                                    ->label('Voie d\'administration')
                                                    ->options([
                                                        'injectable_sc' => 'Sous-cutanée',
                                                        'injectable_im' => 'Intramusculaire',
                                                        'orale' => 'Orale',
                                                        'nasale' => 'Nasale',
                                                    ]),

                                                DatePicker::make('date_rappel_prevu')
                                                    ->label('Date de rappel prévu'),

                                                Toggle::make('rappel_effectue')
                                                    ->label('Rappel effectué')
                                                    ->default(false),

                                                TextInput::make('delai_attente_jours')
                                                    ->label('Délai d\'attente')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(365)
                                                    ->suffix('jours')
                                                    ->default(0),

                                                TextInput::make('cout_eur')
                                                    ->label('Coût (€)')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(9999.99)
                                                    ->prefix('€'),
                                            ])
                                            ->columns(3)
                                            ->addActionLabel('Ajouter une vaccination')
                                            ->collapsible()
                                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data, $livewire): array {
                                                // Récupérer l'animal_id depuis le formulaire parent
                                                $animalId = $livewire->data['animal_id'] ?? null;

                                                // Calculer fin_attente automatiquement
                                                $dateVaccination = $data['date_vaccination'] ?? now();
                                                $delaiAttente = $data['delai_attente_jours'] ?? 0;
                                                $finAttente = Carbon::parse($dateVaccination)->addDays($delaiAttente);

                                                return array_merge($data, [
                                                    'animal_id' => $animalId,
                                                    'fin_attente' => $finAttente,
                                                ]);
                                            })
                                            ->mutateRelationshipDataBeforeSaveUsing(function (array $data, $livewire): array {
                                                // Calculer fin_attente automatiquement lors de la modification
                                                $dateVaccination = $data['date_vaccination'] ?? now();
                                                $delaiAttente = $data['delai_attente_jours'] ?? 0;
                                                $finAttente = Carbon::parse($dateVaccination)->addDays($delaiAttente);

                                                return array_merge($data, [
                                                    'fin_attente' => $finAttente,
                                                ]);
                                            }),
                                    ]),
                            ]),
                    ]),
            ]);
    }



    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function loadAnimalInfo(Set $set, ?string $animalId): void
    {
        if (!$animalId)
            return;

        $animal = Animal::find($animalId);
        if ($animal) {
            // Pré-remplir certaines informations si nécessaire
        }
    }
}
