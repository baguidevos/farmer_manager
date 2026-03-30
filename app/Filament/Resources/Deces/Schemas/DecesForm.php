<?php

namespace App\Filament\Resources\Deces\Schemas;

use App\Helpers\CurrencyHelper;
use App\Models\Animal;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DecesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du Décès')
                    ->description('Enregistrement d\'un décès - Action irréversible')
                    ->columns(2)
                    ->columnSpan(3)
                    ->schema([
                        Select::make('animal_id')
                            ->label('Animal')
                            ->relationship('animal', 'numero_identification', fn ($query) => 
                                $query->whereNull('archived_at')
                            )
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn ($record) => 
                                "{$record->numero_identification} - {$record->nom}"
                            )
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set, ?string $state) => 
                                self::loadAnimalInfo($set, $state)
                            )
                            ->disabledOn('edit'),

                        DateTimePicker::make('date_deces')
                            ->label('Date et heure du décès')
                            ->required()
                            ->default(now())
                            ->maxDate(now())
                            ->native(false)
                            ->seconds(false),

                        Select::make('cause')
                            ->label('Cause du décès')
                            ->required()
                            ->options([
                                'maladie_infectieuse' => '🦠 Maladie infectieuse',
                                'digestif' => '🤢 Problème digestif',
                                'respiratoire' => '🫁 Problème respiratoire',
                                'predation' => '🐺 Prédation',
                                'accident' => '⚠️ Accident',
                                'indeterminee' => '❓ Indéterminée',
                                'autre' => '📦 Autre',
                            ])
                            ->default('indeterminee')
                            ->live(),

                        MarkdownEditor::make('cause_detail')
                            ->label('Détails de la cause')
                            ->maxLength(2000)
                            ->columnSpanFull()
                            ->placeholder('Description détaillée des circonstances...'),

                        Toggle::make('prelevement_demande')
                            ->label('Prélèvement demandé')
                            ->default(false)
                            ->helperText('Autopsie ou analyse en laboratoire'),

                        TextInput::make('numero_dossier_labo')
                            ->label('N° dossier laboratoire')
                            ->maxLength(50)
                            ->visible(fn (Get $get) => $get('prelevement_demande')),

                        TextInput::make('cout_eur')
                            ->label('Coût des frais vétérinaires')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(99999.99)
                            ->prefix('XOF')
                            ->suffix('FCFA'),

                        MarkdownEditor::make('synopsis')
                            ->label('Synopsis médical')
                            ->maxLength(2000)
                            ->columnSpanFull()
                            ->placeholder('Historique médical, traitements reçus, évolution...'),
                    ]),

                Section::make('Informations Animal')
                    ->columns(3)
                    ->visible(fn ($record) => $record !== null)
                    ->schema([
                        Placeholder::make('animal_nom')
                            ->label('Nom')
                            ->content(fn ($record) => $record?->animal?->nom ?? '—'),

                        Placeholder::make('animal_espece')
                            ->label('Espèce')
                            ->content(fn ($record) => $record?->animal?->espece ?? '—'),

                       Placeholder::make('animal_age')
                            ->label('Âge au décès')
                            ->content(fn ($record) => 
                                $record?->animal?->date_naissance 
                                    ? now()->diff($record->animal->date_naissance)->format('%y ans %m mois') 
                                    : '—'
                            ),

                       Placeholder::make('animal_lot')
                            ->label('Lot')
                            ->content(fn ($record) => $record?->animal?->lot?->nom ?? '—'),

                       Placeholder::make('animal_poids')
                            ->label('Dernier poids')
                            ->content(fn ($record) => 
                                $record?->animal?->poids_actuel_kg 
                                    ? "{$record->animal->poids_actuel_kg} kg" 
                                    : '—'
                            ),

                       Placeholder::make('animal_valeur')
                            ->label('Valeur estimée')
                            ->content(fn ($record) => 
                                $record?->animal?->valeur_estimee_eur 
                                    ? CurrencyHelper::formatFCFA($record->animal->valeur_estimee_eur) 
                                    : '—'
                            ),
                    ]),

                Section::make('Confirmation')
                    ->columns(1)
                    ->schema([
                       Checkbox::make('confirmation')
                            ->label('✅ Je confirme que cet animal est décédé. Cette action est irréversible.')
                            ->required()
                            ->accepted()
                            ->helperText('L\'animal sera archivé et ne pourra plus être modifié.'),
                    ]),
            ]);
    }


       // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function loadAnimalInfo(Set $set, ?string $animalId): void
    {
        if (!$animalId) return;
        
        $animal = Animal::find($animalId);
        if ($animal) {
            // Charger les informations pour affichage
        }
    }
}
