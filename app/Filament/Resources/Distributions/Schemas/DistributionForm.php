<?php

namespace App\Filament\Resources\Distributions\Schemas;

use App\Models\Lot;
use App\Models\LotAliment;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DistributionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de Distribution')
                    ->description('Enregistrement d\'une distribution d\'aliment')
                    ->columns(2)
                    ->schema([
                        Select::make('lot_aliment_id')
                            ->label('Lot d\'aliment')
                            ->default(fn() => request()->input('lot_aliment_id') ?? null)
                            ->relationship('lotAliment', 'reference', fn ($query) => 
                                $query->where('quantite_restante_kg', '>', 0)
                            )
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn ($record) => 
                                "{$record->reference} - {$record->quantite_restante_kg} kg restants"
                            )
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set, ?string $state) => 
                                self::loadLotAlimentInfo($set, $state)
                            ),

                        Select::make('destinataire_type')
                            ->label('Type de destinataire')
                            ->required()
                            ->options([
                                'lot' => '🐄 Lot d\'animaux',
                                'animal' => '🐮 Animal individuel',
                            ])
                            ->default('lot')
                            ->live()
                            ->columnSpanFull(),

                        Select::make('lot_id')
                            ->label('Lot d\'animaux')
                            ->relationship('lot', 'nom')
                            ->searchable()
                            ->afterStateUpdated(fn (Set $set, ?string $state) => 
                                $set('nombre_animaux', Lot::find($state)?->animaux()->count())
                            )
                            ->live()
                            ->preload()
                            ->visible(fn (Get $get) => $get('destinataire_type') === 'lot')
                            ->required(fn (Get $get) => $get('destinataire_type') === 'lot'),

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
                            ->visible(fn (Get $get) => $get('destinataire_type') === 'animal')
                            ->required(fn (Get $get) => $get('destinataire_type') === 'animal'),

                        DateTimePicker::make('date_distribution')
                            ->label('Date et heure')
                            ->required()
                            ->default(now())
                            ->maxDate(now())
                            ->native(false),

                        TextInput::make('quantite_kg')
                            ->label('Quantité distribuée (kg)')
                            ->numeric()
                            ->minValue(0.1)
                            ->maxValue(10000)
                            ->step(0.1)
                            ->suffix('kg')
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set, Get $get) => 
                                self::calculateQuantiteParAnimal($set, $get)
                            ),

                        TextInput::make('nombre_animaux')
                            ->label('Nombre d\'animaux')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10000)
                            ->visible(fn (Get $get) => $get('destinataire_type') === 'lot'),

                        TextInput::make('quantite_par_animal_kg')
                            ->label('Quantité par animal')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->suffix('kg')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('observateur')
                            ->label('Observateur')
                            ->maxLength(200)
                            ->default(fn () => auth()->user()?->prenom . ' ' . auth()->user()?->nom),

                        Textarea::make('notes')
                            ->label('Notes / Observations')
                            ->maxLength(2000)
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Appétit, comportement, refus...'),
                    ]),

                Section::make('Récapitulatif')
                    ->columns(2)
                    ->schema([
                        Placeholder::make('lot_aliment_nom')
                            ->label('Lot aliment')
                            ->content(fn (Get $get) => 
                                $get('lot_aliment_id') 
                                    ? LotAliment::find($get('lot_aliment_id'))?->reference 
                                    : '—'
                            ),

                        Placeholder::make('stock_apres_distribution')
                            ->label('Stock après distribution')
                            ->content(fn (Get $get) => 
                                $get('lot_aliment_id') && $get('quantite_kg')
                                    ? (LotAliment::find($get('lot_aliment_id'))?->quantite_restante_kg - $get('quantite_kg')) . ' kg'
                                    : '—'
                            ),
                    ]),
            ]);
    }


    
    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function loadLotAlimentInfo(Set $set, ?string $lotAlimentId): void
    {
        if (!$lotAlimentId) return;
        
        $lotAliment = LotAliment::find($lotAlimentId);
        if ($lotAliment) {
            // Charger les informations du lot
        }
    }

    protected static function calculateQuantiteParAnimal(Set $set, Get $get): void
    {
        $quantite = $get('quantite_kg');
        $nombreAnimaux = $get('nombre_animaux');
        
        if ($quantite && $nombreAnimaux && $nombreAnimaux > 0) {
            $set('quantite_par_animal_kg', round($quantite / $nombreAnimaux, 3));
        }
    }
}
