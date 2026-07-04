<?php

namespace App\Filament\Resources\LotAliments\Schemas;

use App\Models\Formule;
use App\Models\MatierePremiere;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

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
                                ->prefix('FCFA')
                                ->suffix('')
                                ->disabled()
                                ->dehydrated(false)
                                ->helperText('Calculé automatiquement depuis les ingrédients'),

                            TextInput::make('cout_kg')
                                ->label('Coût au kg')
                                ->numeric()
                                ->minValue(0)
                                ->step(0.0001)
                                ->prefix('FCFA')
                                ->suffix('/kg')
                                ->disabled()
                                ->dehydrated(false),
                        ]),

                    Section::make('🌾 Ingrédients Requis')
                        ->description('Vérification des stocks avant préparation')
                        ->id('ingredients-requis')
                        ->columns(3)
                        ->schema([
                            TextEntry::make('ingredient_1')
                                ->label(' ')
                                ->state('—'),

                            TextEntry::make('ingredient_2')
                                ->label(' ')
                                ->state('—'),

                            TextEntry::make('ingredient_3')
                                ->label(' ')
                                ->state('—'),

                            TextEntry::make('ingredient_4')
                                ->label(' ')
                                ->state('—'),

                            TextEntry::make('ingredient_5')
                                ->label(' ')
                                ->state('—'),

                            TextEntry::make('ingredient_6')
                                ->label(' ')
                                ->state('—'),
                        ]),
                ]),

                Section::make('✅ Vérification des Stocks')
                    ->description('Disponibilité des matières premières')
                    ->id('stock-verification')
                    ->columns(1)
                    ->schema([
                        TextEntry::make('stock_status')
                        ->html()
                            ->label('Statut des stocks')
                            ->state('Sélectionnez une formule et une quantité pour vérifier les stocks.'),
                    ]),

            ]);
    }



    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function loadFormuleIngredients(Set $set, ?string $formuleId): void
    {
        if (!$formuleId) {
            // Réinitialiser les placeholders
            for ($i = 1; $i <= 6; $i++) {
                $set("ingredient_{$i}", '—');
            }
            $set('stock_status', 'Sélectionnez une formule et une quantité pour vérifier les stocks.');
            $set('cout_total_eur', null);
            $set('cout_kg', null);
            return;
        }

        $formule = Formule::with('ingredients.matiere')->find($formuleId);

        if ($formule) {
            // Mettre à jour le coût au kg
            if ($formule->cout_kg_calcule) {
                $set('cout_kg', number_format($formule->cout_kg_calcule, 2));
            }
        }
    }

    protected static function calculateIngredients(Set $set, Get $get): void
    {
        $quantite = $get('quantite_preparee_kg');
        $formuleId = $get('formule_id');

        if (!$quantite || !$formuleId) {
            return;
        }

        $formule = Formule::with('ingredients.matiere')->find($formuleId);

        if (!$formule) {
            return;
        }

        $ingredients = $formule->ingredients;
        $coutTotal = 0;
        $stockSuffisant = true;
        $verificationHTML = '<div style="display: flex; flex-direction: column; gap: 8px;">';

        // Réinitialiser tous les placeholders
        for ($i = 1; $i <= 6; $i++) {
            $set("ingredient_{$i}", '—');
        }

        // Remplir les placeholders avec les ingrédients réels
        foreach ($ingredients as $index => $ingredient) {
            if ($index >= 6)
                break; // Max 6 ingrédients affichées

            $quantiteRequise = ($ingredient->quantite_kg * $quantite) / 100;
            $stockDisponible = $ingredient->matiere->quantite_actuelle ?? 0;
            $suffisant = $stockDisponible >= $quantiteRequise;

            if (!$suffisant) {
                $stockSuffisant = false;
            }

            $coutIngredient = $quantiteRequise * ($ingredient->matiere->cout_moyen_pondere ?? 0);
            $coutTotal += $coutIngredient;

            $set(
                "ingredient_" . ($index + 1),
                "{$ingredient->matiere->nom}\n" .
                "📦 {$quantiteRequise} kg requis / {$stockDisponible} kg disponible\n\n" .
                "💰 " . number_format($coutIngredient, 2) . " FCFA\n\n" .
                ($suffisant ? '✅ Stock suffisant' : '❌ Stock insuffisant')
            );

            $verificationHTML .= '
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px; background: ' . ($suffisant ? '#dcfce7' : '#fee2e2') . '; border-radius: 6px;">
                    <div>
                        <strong>' . htmlspecialchars($ingredient->matiere->nom) . '</strong><br>
                        <span style="font-size: 0.875rem; color: #6b7280;">
                            ' . number_format($quantiteRequise, 2) . ' kg requis / ' . number_format($stockDisponible, 2) . ' kg disponible
                        </span>
                    </div>
                    <div style="font-size: 1.25rem;">
                        ' . ($suffisant ? '✅' : '❌') . '
                    </div>
                </div>
            ';
        }

        $verificationHTML .= '</div>';

        // Ajouter le coût total
        $verificationHTML .= '
            <div style="margin-top: 16px; padding: 12px; background: #f3f4f6; border-radius: 6px; font-weight: 600;">
                💰 Coût total estimé : ' . number_format($coutTotal, 2) . ' FCFA
            </div>
        ';

        // Mettre à jour le coût total
        $set('cout_total_eur', number_format($coutTotal, 2));

        // Mettre à jour la vérification des stocks
        if ($stockSuffisant) {
            $set('stock_status', $verificationHTML . '
                <div style="margin-top: 12px; padding: 12px; background: #dcfce7; border-radius: 6px; color: #166534; font-weight: 600;">
                    ✅ Toutes les matières premières sont disponibles en quantité suffisante.
                </div>
            ');
        } else {
            $set('stock_status', $verificationHTML . '
                <div style="margin-top: 12px; padding: 12px; background: #fee2e2; border-radius: 6px; color: #991b1b; font-weight: 600;">
                    ⚠️ Attention : certaines matières premières ont un stock insuffisant !
                </div>
            ');
        }
    }
}
