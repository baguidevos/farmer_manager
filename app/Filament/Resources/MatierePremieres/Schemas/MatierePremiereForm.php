<?php

namespace App\Filament\Resources\MatierePremieres\Schemas;


use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MatierePremiereForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Section::make('Identification')
                    ->columns(2)
                    ->schema([
                        Select::make('exploitation_id')
                            ->label('Exploitation')
                            ->relationship('exploitation', 'nom')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabledOn('edit')
                            ->default(fn () => auth()->user()?->currentExploitation?->id),

                       TextInput::make('nom')
                            ->label('Nom')
                            ->required()
                            ->maxLength(200)
                            ->placeholder('Ex: Maïs, Orge, Tourteau de Soja...'),

                       Select::make('categorie')
                            ->label('Catégorie')
                            ->required()
                            ->options([
                                'cereale' => '🌾 Céréales',
                                'tourteau' => '🫘 Tourteaux',
                                'mineral' => '🧂 Minéraux',
                                'vitamine' => '💊 Vitamines',
                                'fourrage' => '🌿 Fourrages',
                                'additif' => '⚗️ Additifs',
                                'autre' => '📦 Autre',
                            ])
                            ->default('cereale'),

                       Select::make('unite_mesure')
                            ->label('Unité de mesure')
                            ->required()
                            ->default('kg')
                            ->options(['kg', 'l', 't', 'unite']),

                       TextInput::make('emplacement')
                            ->label('Emplacement / Stockage')
                            ->maxLength(100)
                            ->placeholder('Ex: Silo A, Entrepôt 1...'),
                    ]),

                Section::make('Gestion des Stocks')
                    ->columns(3)
                    ->schema([
                       TextInput::make('quantite_actuelle')
                            ->label('Quantité actuelle')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(999999.999)
                            ->suffix(fn ($record) => $record?->unite_mesure ?? 'kg')
                            ->required()
                            ->default(0)
                            ->disabled()
                            ->helperText('Mis à jour automatiquement par les mouvements'),

                       TextInput::make('seuil_alerte_quantite')
                            ->label('Seuil d\'alerte (quantité)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(999999.999)
                            ->suffix(fn ($record) => $record?->unite_mesure ?? 'kg')
                            ->helperText('Alerte quand le stock descend en dessous'),

                       TextInput::make('seuil_alerte_jours')
                            ->label('Seuil d\'alerte (jours)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(365)
                            ->suffix('jours')
                            ->helperText('Alerte si moins de X jours de stock restants'),
                    ]),

                Section::make('Informations Économiques')
                    ->columns(2)
                    ->schema([
                       TextInput::make('cout_unitaire_eur')
                            ->label('Coût unitaire')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(999999.9999)
                            ->prefix('FCFA')
                            ->suffix('/kg')
                            ->step(0.0001),

                       TextInput::make('cout_moyen_pondere')
                            ->label('Coût moyen pondéré')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(999999.9999)
                            ->prefix('FCFA')
                            ->prefixIconColor('primary')
                            ->suffix('/kg')
                            ->disabled()
                            ->helperText('Calculé automatiquement'),

                       TextInput::make('fournisseur')
                            ->label('Fournisseur principal')
                            ->maxLength(200)
                            ->placeholder('Ex: EARL du Pré, Coopérative...'),

                       TextInput::make('code_fournisseur')
                            ->label('Code fournisseur')
                            ->maxLength(50)
                            ->placeholder('Référence chez le fournisseur'),
                    ]),

                Section::make('Statut')
                    ->columns(2)
                    ->schema([
                       Toggle::make('actif')
                            ->label('Matière active')
                            ->default(true)
                            ->helperText('Décocher pour archiver sans supprimer l\'historique'),
                    ]),
            ]);
    }
}
