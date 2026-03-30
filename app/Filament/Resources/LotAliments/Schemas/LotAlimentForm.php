<?php

namespace App\Filament\Resources\LotAliments\Schemas;

use App\Models\Formule;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Request;

class LotAlimentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Préparation du Lot')
                    ->description('Création d\'un nouveau lot d\'aliment à partir d\'une formule')
                    ->columns(2)
                    ->schema([
                        Select::make('formule_id')
                            ->label('Formule')
                            ->relationship(
                                'formule',
                                'nom',
                                fn($query) =>
                                $query->where('statut', 'active')
                            )
                            ->default(fn() => request()->input('formule_id'))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, ?string $state) =>
                                self::loadFormuleIngredients($set, $state)
                            ),

                        TextInput::make('quantite_preparee_kg')
                            ->label('Quantité à préparer (kg)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10000)
                            ->step(1)
                            ->suffix('kg')
                            ->required()
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, Get $get) =>
                                self::calculateIngredients($set, $get)
                            ),

                        TextInput::make('reference')
                            ->label('Référence (auto-généré)')
                            ->maxLength(30)
                            ->placeholder('LA-20260320-001')
                            ->disabled()
                            ->dehydrated(true)
                            ->hiddenOn('create'),

                        Select::make('emplacement')
                            ->label('Emplacement de stockage')
                            ->required()
                            ->options([
                                'Silo A' => 'Silo A',
                                'Silo B' => 'Silo B',
                                'Silo C' => 'Silo C',
                                'Entrepôt 1' => 'Entrepôt 1',
                                'Entrepôt 2' => 'Entrepôt 2',
                                'Mangeoire' => 'Mangeoire',
                            ])
                            ->default('Silo A'),

                        MarkdownEditor::make('notes')
                            ->label('Notes de préparation')
                            ->columnSpanFull()
                            ->placeholder('Observations sur la préparation...'),
                    ]),

                Group::make([
                    Section::make('Coûts')
                        ->columns(2)
                        ->schema([
                            TextInput::make('cout_total_eur')
                                ->label('Coût total estimé')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(99999.99)
                                ->prefix('XOF')
                                ->suffix('FCFA')
                                ->disabled()
                                ->dehydrated(false)
                                ->helperText('Calculé automatiquement depuis les ingrédients'),

                            TextInput::make('cout_kg')
                                ->label('Coût au kg')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(99.9999)
                                ->step(0.0001)
                                ->prefix('FCFA')
                                ->suffix('/kg')
                                ->disabled()
                                ->dehydrated(false),
                        ]),

                    Section::make('Ingrédients Requis')
                        ->description('Vérification des stocks avant préparation')
                        ->columns(4)
                        ->schema([
                            Placeholder::make('ingredient_1')
                                ->label('Maïs')
                                ->content(
                                    fn(Get $get) =>
                                    $get('quantite_preparee_kg')
                                    ? number_format($get('quantite_preparee_kg') * 0.50, 1) . ' kg requis'
                                    : '—'
                                ),

                            Placeholder::make('ingredient_2')
                                ->label('Orge')
                                ->content(
                                    fn(Get $get) =>
                                    $get('quantite_preparee_kg')
                                    ? number_format($get('quantite_preparee_kg') * 0.30, 1) . ' kg requis'
                                    : '—'
                                ),

                            Placeholder::make('ingredient_3')
                                ->label('Tourteau')
                                ->content(
                                    fn(Get $get) =>
                                    $get('quantite_preparee_kg')
                                    ? number_format($get('quantite_preparee_kg') * 0.15, 1) . ' kg requis'
                                    : '—'
                                ),

                            Placeholder::make('ingredient_4')
                                ->label('Minéraux')
                                ->content(
                                    fn(Get $get) =>
                                    $get('quantite_preparee_kg')
                                    ? number_format($get('quantite_preparee_kg') * 0.05, 1) . ' kg requis'
                                    : '—'
                                ),
                        ]),
                ]),


                // Section::make('Vérification des Stocks')
                //     ->columns(1)
                //     ->schema([
                //         Placeholder::make('stock_status')
                //             ->label('Statut des stocks')
                //             ->content('✅ Les matières premières nécessaires sont disponibles en quantité suffisante.')
                //             ->color('success')
                //             ->icon('heroicon-o-check-circle'),
                //     ]),


            ]);
    }



    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function loadFormuleIngredients(Set $set, ?string $formuleId): void
    {
        if (!$formuleId)
            return;

        $formule = Formule::with('ingredients.matiere')->find($formuleId);
        if ($formule) {
            // Charger les ingrédients pour calcul
        }
    }

    protected static function calculateIngredients(Set $set, Get $get): void
    {
        $quantite = $get('quantite_preparee_kg');
        if (!$quantite)
            return;

        // Calcul basé sur les pourcentages de la formule
        // $set('cout_total_eur', $quantite * $formule->cout_kg_calcule);
    }
}
