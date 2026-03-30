<?php

namespace App\Filament\Resources\MouvementStocks\Schemas;

use App\Models\MatierePremiere;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class MouvementStockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du Mouvement')
                    ->description('Enregistrement d\'un mouvement de matière première')
                    ->columns(2)
                    ->columnSpan(3)
                    ->components([
                        Select::make('matiere_id')
                            ->label('Matière première')
                            ->default(fn() => request()->input('matiere_id') ?? null)
                            ->relationship('matiere', 'nom')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabledOn('edit')
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, ?string $state) =>
                                self::loadStockActuel($set, $state)
                            ),

                        Select::make('type')
                            ->label('Type de mouvement')
                            ->required()
                            ->options([
                                'entree' => '📥 Entrée (achat, production)',
                                'sortie' => '📤 Sortie (utilisation, vente)',
                                'ajustement' => '🔧 Ajustement (inventaire)',
                                'perte' => '⚠️ Perte (avarie, périmé)',
                            ])
                            ->default(
                                match (request()->input('type')) {
                                    'entree' => 'entree',
                                    'sortie' => 'sortie',
                                    'ajustement' => 'ajustement',
                                    'perte' => 'perte',
                                    default => 'entree',
                                }
                            )
                            ->live(),

                        DateTimePicker::make('date_mouvement')
                            ->label('Date et heure')
                            ->required()
                            ->default(now())
                            ->maxDate(now())
                            ->native(false),

                        TextInput::make('quantite')
                            ->label('Quantité')
                            ->numeric()
                            ->minValue(0.001)
                            ->maxValue(999999.999)
                            ->step(0.001)
                            ->suffix(
                                fn($record) =>
                                $record?->matiere?->unite_mesure ?? 'kg'
                            )
                            ->required()
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, Get $get) =>
                                self::calculateNewStock($set, $get)
                            ),

                        TextInput::make('cout_unitaire_eur')
                            ->label('Coût unitaire')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(9999.9999)
                            ->step(0.0001)
                            ->prefix('XOF')
                            ->suffix('/kg')
                            ->visible(fn(Get $get) => $get('type') === 'entree')
                            ->required(fn(Get $get) => $get('type') === 'entree'),

                        TextInput::make('cout_total_eur')
                            ->label('Coût total')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(999999.99)
                            ->prefix('XOF')
                            ->suffix('FCFA')
                            ->disabled()
                            ->dehydrated(false),

                        Select::make('lot_aliment_id')
                            ->label('Lot d\'aliment (si sortie pour préparation)')
                            ->relationship('lotAliment', 'reference')
                            ->searchable()
                            ->preload()
                            ->visible(fn(Get $get) => $get('type') === 'sortie')
                            ->nullable(),

                        Textarea::make('motif')
                            ->label('Motif / Description')
                            ->required()
                            ->maxLength(2000)
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Ex: Réception commande #12345, Préparation lot LA-20260320...'),

                        TextInput::make('reference_externe')
                            ->label('Référence externe')
                            ->maxLength(100)
                            ->placeholder('N° bon de livraison, facture...'),

                        TextInput::make('enregistre_par')
                            ->label('Enregistré par')
                            ->default(fn() => auth()->user()?->prenom . ' ' . auth()->user()?->nom)
                            ->disabled(),
                    ]),

                Section::make('Impact sur le Stock')
                    ->columns(3)
                    ->components([
                        Placeholder::make('stock_actuel')
                            ->label('Stock actuel')
                            ->content(
                                fn(Get $get) =>
                                $get('matiere_id')
                                ? MatierePremiere::find($get('matiere_id'))?->quantite_actuelle . ' kg'
                                : '—'
                            ),

                        Placeholder::make('variation')
                            ->label('Variation')
                            ->content(
                                fn(Get $get) =>
                                $get('quantite')
                                ? ($get('type') === 'entree' ? '+' : '-') . $get('quantite') . ' kg'
                                : '—'
                            )
                            ->color(
                                fn(Get $get) =>
                                $get('type') === 'entree' ? 'success' : 'danger'
                            ),

                        Placeholder::make('stock_apres')
                            ->label('Stock après mouvement')
                            ->content(
                                fn(Get $get) =>
                                self::calculateStockApres($get) . ' kg'
                            )
                            ->color(
                                fn(Get $get) =>
                                self::calculateStockApres($get) < 0 ? 'danger' : 'success'
                            ),
                    ]),
            ]);
    }

    protected static function loadStockActuel(Set $set, ?string $matiereId): void
    {
        if (!$matiereId)
            return;
        // Stock actuel disponible pour calcul
    }

    protected static function calculateNewStock(Set $set, Get $get): void
    {
        $quantite = $get('quantite');
        $coutUnitaire = $get('cout_unitaire_eur');

        if ($quantite && $coutUnitaire) {
            $set('cout_total_eur', round($quantite * $coutUnitaire, 2));
        }
    }

    protected static function calculateStockApres(Get $get): float
    {
        $matiereId = $get('matiere_id');
        $quantite = $get('quantite') ?? 0;
        $type = $get('type');

        if (!$matiereId)
            return 0;

        $matiere = MatierePremiere::find($matiereId);
        if (!$matiere)
            return 0;

        $stockActuel = $matiere->quantite_actuelle ?? 0;

        return match ($type) {
            'entree' => $stockActuel + $quantite,
            'sortie', 'perte' => $stockActuel - $quantite,
            'ajustement' => $quantite,
            default => $stockActuel,
        };
    }
}
