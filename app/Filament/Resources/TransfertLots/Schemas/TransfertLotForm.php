<?php

namespace App\Filament\Resources\TransfertLots\Schemas;

use App\Models\Animal;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TransfertLotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du Transfert')
                    ->description('Enregistrement d\'un transfert d\'animal entre lots')
                    ->columnSpanFull()
                    ->components([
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
                            ->disabledOn('edit')
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, ?string $state) =>
                                self::loadAnimalLot($set, $state)
                            ),

                        Select::make('lot_source_id')
                            ->label('Lot d\'origine')
                            ->relationship('lotSource', 'nom')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->disabled(),

                        Select::make('lot_destination_id')
                            ->label('Lot de destination')
                            ->relationship('lotDestination', 'nom')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live(),

                        TextInput::make('batiment_destination')
                            ->label('Bâtiment de destination')
                            ->maxLength(100)
                            ->placeholder('Ex: Bâtiment B, Enclos Nord...'),

                        DateTimePicker::make('date_transfert')
                            ->label('Date et heure')
                            ->required()
                            ->default(now())
                            ->maxDate(now())
                            ->native(false),

                        Textarea::make('motif')
                            ->label('Motif du transfert')
                            ->required()
                            ->maxLength(2000)
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Ex: Passage en engraissement, Changement de lot pour reproduction...'),

                        Select::make('enregistre_par')
                            ->label('Enregistré par')
                            ->options(fn() => [\App\Models\User::find(auth()->id())?->id => auth()->user()?->prenom . ' ' . auth()->user()?->nom])
                            ->default(auth()->id())
                            ->disabled(),
                    ]),

                Section::make('Informations Animal')
                    ->columns(3)
                    ->visible(fn($record) => $record !== null)
                    ->components([
                        Placeholder::make('animal_nom')
                            ->label('Nom')
                            ->content(fn($record) => $record?->animal?->nom ?? '—'),

                        Placeholder::make('animal_espece')
                            ->label('Espèce')
                            ->content(fn($record) => $record?->animal?->espece ?? '—'),

                        Placeholder::make('animal_sexe')
                            ->label('Sexe')
                            ->content(
                                fn($record) =>
                                $record?->animal?->sexe === 'M' ? '♂️ Mâle' : '♀️ Femelle'
                            ),

                        Placeholder::make('animal_poids')
                            ->label('Poids actuel')
                            ->content(
                                fn($record) =>
                                $record?->animal?->poids_actuel_kg
                                ? "{$record->animal->poids_actuel_kg} kg"
                                : '—'
                            ),

                        Placeholder::make('animal_etat_sante')
                            ->label('État de santé')
                            ->content(fn($record) => $record?->animal?->etat_sante ?? '—'),

                        Placeholder::make('animal_statut')
                            ->label('Statut')
                            ->content(fn($record) => $record?->animal?->statut ?? '—'),
                    ]),
            ]);
    }

    protected static function loadAnimalLot(Set $set, ?string $animalId): void
    {
        if (!$animalId)
            return;

        $animal = Animal::find($animalId);
        if ($animal) {
            $set('lot_source_id', $animal->lot_id);
        }
    }
}
