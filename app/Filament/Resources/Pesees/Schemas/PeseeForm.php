<?php

namespace App\Filament\Resources\Pesees\Schemas;

use App\Models\Pesee;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PeseeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de Pesée')
                    ->columns(2)
                    ->columnSpanFull()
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
                                self::loadLastWeight($set, $state)
                            ),

                        TextInput::make('poids_kg')
                            ->label('Poids (kg)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(9999.99)
                            ->step(0.01)
                            ->suffix('kg')
                            ->required()
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, Get $get, ?float $state) =>
                                self::calculateGMQ($set, $get, $state)
                            ),

                        DateTimePicker::make('date_pesee')
                            ->label('Date et heure')
                            ->required()
                            ->default(now())
                            ->maxDate(now())
                            ->native(false),

                        Select::make('methode')
                            ->label('Méthode de pesée')
                            ->options([
                                'balance' => '⚖️ Balance électronique',
                                'ruban' => '📏 Ruban barymétrique',
                                'estimation' => '👁️ Estimation visuelle',
                            ])
                            ->default('balance'),

                        TextInput::make('note_gmq')
                            ->label('GMQ calculé')
                            ->numeric()
                            ->minValue(-9.999)
                            ->maxValue(9.999)
                            ->step(0.001)
                            ->suffix('kg/j')
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Calculé automatiquement'),

                        Textarea::make('notes')
                            ->label('Notes / Observations')
                            ->maxLength(1000)
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Conditions de pesée, observations...'),
                    ]),

                Section::make('Informations Animal')
                    ->columns(3)
                    ->visible(fn($record) => $record !== null)
                    ->schema([
                        Placeholder::make('animal_nom')
                            ->label('Nom')
                            ->content(fn($record) => $record?->animal?->nom ?? '—'),

                        Placeholder::make('animal_espece')
                            ->label('Espèce')
                            ->content(fn($record) => $record?->animal?->espece ?? '—'),

                        Placeholder::make('poids_precedent')
                            ->label('Dernier poids')
                            ->content(
                                fn($record) =>
                                $record?->animal?->pesees()
                                    ->where('id', '!=', $record->id)
                                    ->orderBy('date_pesee', 'desc')
                                    ->first()?->poids_kg ?? '—'
                            ),
                    ]),
            ]);
    }



    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function loadLastWeight(Set $set, ?string $animalId): void
    {
        if (!$animalId)
            return;

        $lastPesee = Pesee::where('animal_id', $animalId)
            ->orderBy('date_pesee', 'desc')
            ->first();

        if ($lastPesee) {
            // Optionnel : pré-remplir avec le dernier poids
        }
    }

    protected static function calculateGMQ(Set $set, Get $get, ?float $poids): void
    {
        $animalId = $get('animal_id');
        $datePesee = $get('date_pesee');

        if (!$animalId || !$poids || !$datePesee)
            return;

        $lastPesee = Pesee::where('animal_id', $animalId)
            ->where('date_pesee', '<', $datePesee)
            ->orderBy('date_pesee', 'desc')
            ->first();

        if ($lastPesee) {
            $daysDiff = max(1, (strtotime($datePesee) - strtotime($lastPesee->date_pesee)) / 86400);
            $weightDiff = $poids - $lastPesee->poids_kg;
            $gmq = round($weightDiff / $daysDiff, 3);
            $set('note_gmq', $gmq);
        }
    }
}
