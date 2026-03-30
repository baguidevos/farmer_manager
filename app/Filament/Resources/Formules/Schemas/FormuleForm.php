<?php

namespace App\Filament\Resources\Formules\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class FormuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations Générales')
                    ->description('Définition de la formule alimentaire')
                    ->columns(2)
                    ->schema([
                        Select::make('exploitation_id')
                            ->label('Exploitation')
                            ->relationship('exploitation', 'nom')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabledOn('edit')
                            ->default(fn() => auth()->user()?->currentExploitation?->id),

                        TextInput::make('nom')
                            ->label('Nom de la formule')
                            ->required()
                            ->maxLength(200)
                            ->placeholder('Ex: Formule Engraissement, Formule Laitière...'),

                        Select::make('espece_cible')
                            ->label('Espèce cible')
                            ->required()
                            ->options([
                                'bovin' => '🐄 Bovin',
                                'caprin' => '🐐 Caprin',
                                'ovin' => '🐑 Ovin',
                                'volaille' => '🐔 Volaille',
                                'porcin' => '🐖 Porcin',
                                'mixte' => '🔄 Mixte',
                            ])
                            ->default('bovin')
                            ->live(),

                        Select::make('categorie_animaux')
                            ->label('Catégorie d\'animaux')
                            ->options([
                                'croissance' => '📈 Croissance',
                                'engraissement' => '🐄 Engraissement',
                                'lactation' => '🥛 Lactation',
                                'reproduction' => '🐐 Reproduction',
                                'entretien' => '🏠 Entretien',
                                'démarrage' => '🐣 Démarrage',
                            ])
                            ->nullable(),

                        Textarea::make('description')
                            ->label('Description')
                            ->maxLength(1000)
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Objectifs de la formule, recommandations d\'usage...'),

                        Select::make('statut')
                            ->label('Statut')
                            ->required()
                            ->options([
                                'active' => '✅ Active',
                                'archivee' => '📦 Archivée',
                                'brouillon' => '📝 Brouillon',
                            ])
                            ->default('active'),
                    ]),

                Group::make()
                    ->schema([
                        Section::make('Valeurs Nutritionnelles')
                            ->description('Composition nutritionnelle pour 1 kg de formule')
                            ->columns(4)
                            ->schema([
                                TextInput::make('proteines_pct')
                                    ->label('Protéines')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('%')
                                    ->helperText('Taux de protéines brutes'),

                                TextInput::make('energie_mj')
                                    ->label('Énergie')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(50)
                                    ->step(0.01)
                                    ->suffix('MJ/kg')
                                    ->helperText('Valeur énergétique métabolisable'),

                                TextInput::make('fibres_pct')
                                    ->label('Fibres')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('%')
                                    ->helperText('Cellulose brute'),

                                TextInput::make('matieres_grasses_pct')
                                    ->label('Matières grasses')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('%')
                                    ->helperText('Extrait éthéré'),
                            ]),
                        Section::make('Minéraux')
                            ->columns(3)
                            ->schema([
                                TextInput::make('calcium_g')
                                    ->label('Calcium')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('g/kg'),

                                TextInput::make('phosphore_g')
                                    ->label('Phosphore')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('g/kg'),

                                TextInput::make('sel_g')
                                    ->label('Sel (NaCl)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(50)
                                    ->step(0.01)
                                    ->suffix('g/kg'),
                            ]),
                    ]),
                Section::make('Ingrédients')
                    ->description('Composition de la formule (pour 100 kg)')
                    ->schema([
                        Repeater::make('ingredients')
                            ->relationship('ingredients')
                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data): array {
                                return self::calculatePourcentage($data);
                            })
                            ->mutateRelationshipDataBeforeSaveUsing(function (array $data): array {
                                return self::calculatePourcentage($data);
                            })
                            ->schema([
                                Select::make('matiere_id')
                                    ->label('Matière première')
                                    ->relationship('matiere', 'nom')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->columnSpan(2),

                                TextInput::make('quantite_kg')
                                    ->label('Quantité (kg)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(
                                        fn(Set $set, Get $get) =>
                                        self::updatePourcentage($set, $get)
                                    ),

                                TextInput::make('pourcentage')
                                    ->label('Pourcentage')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('%')
                                    ->disabled()
                                    ->dehydrated(true),

                                TextInput::make('ordre')
                                    ->label('Ordre')
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(100)
                                    ->default(1)
                                    ->hidden(),
                            ])
                            ->columns(4)
                            ->reorderable()
                            ->reorderableWithDragAndDrop()
                            ->addActionLabel('Ajouter un ingrédient')
                            ->itemLabel(
                                fn(array $state): ?string =>
                                isset($state['matiere_id'])
                                ? \App\Models\MatierePremiere::find($state['matiere_id'])?->nom
                                : null
                            )
                            ->collapsible(),

                        Placeholder::make('Total pourcentage')
                            ->content(
                                fn(Get $get) =>
                                collect($get('ingredients'))
                                    ->sum('quantite_kg')
                                . ' kg'
                            )
                            ->hint(
                                fn(Get $get) =>
                                collect($get('ingredients'))
                                    ->sum('quantite_kg') == 100
                                ? '✅ Complet'
                                : '⚠️ Doit égaler 100 kg'
                            )
                            ->color(
                                fn(Get $get) =>
                                collect($get('ingredients'))
                                    ->sum('quantite_kg') == 100
                                ? 'success' : 'warning'
                            ),
                    ]),

                Section::make('Coûts')
                    ->columns(2)
                    ->schema([
                        TextInput::make('cout_kg_calcule')
                            ->label('Coût calculé')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(99.9999)
                            ->step(0.0001)
                            ->prefix('FCFA')
                            ->suffix('/kg')
                            ->disabled()
                            ->helperText('Calculé automatiquement depuis les ingrédients'),

                        TextInput::make('cout_kg_manuel')
                            ->label('Coût manuel (optionnel)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(99.9999)
                            ->step(0.0001)
                            ->prefix('FCFA')
                            ->suffix('/kg')
                            ->helperText('Remplace le coût calculé si renseigné'),
                    ]),
            ]);
    }


    protected static function updatePourcentage(Set $set, Get $get): void
    {
        $ingredients = $get('ingredients');
        $total = collect($ingredients)->sum('quantite_kg');

        if ($total > 0) {
            foreach ($ingredients as $index => $ingredient) {
                $pourcentage = round(($ingredient['quantite_kg'] / $total) * 100, 2);
                $set("ingredients.{$index}.pourcentage", $pourcentage);
            }
        }
    }

    protected static function calculatePourcentage(array $data): array
    {
        // Le pourcentage est calculé basé sur la quantité
        // Si quantite_kg = 50, alors pourcentage = 50% (car la somme doit faire 100kg)
        if (isset($data['quantite_kg'])) {
            $data['pourcentage'] = round((float) $data['quantite_kg'], 2);
        }

        return $data;
    }
}
