<?php

namespace App\Filament\Resources\RapportGeneres\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class RapportGenereForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Générer un Rapport')
                    ->description('Sélectionnez le type de rapport et les paramètres')
                    ->columns(2)
                    ->components([
                        Select::make('exploitation_id')
                            ->label('Exploitation')
                            ->relationship('exploitation', 'nom')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->default(fn() => auth()->user()?->currentExploitation?->id),

                        Select::make('type')
                            ->label('Type de rapport')
                            ->required()
                            ->options([
                                'synthese' => '📊 Synthèse générale',
                                'alimentation' => '🌾 Bilan alimentaire',
                                'sante' => '🏥 Bilan sanitaire',
                                'tracabilite_lot' => '📋 Traçabilité par lot',
                                'conformite' => '✅ Conformité réglementaire',
                                'naissances' => '🍼 Naissances du mois',
                                'mortalite' => '⚠️ Mortalité',
                                'performance' => '📈 Performance zootechnique',
                            ])
                            ->default('synthese')
                            ->live(),

                        Select::make('format')
                            ->label('Format')
                            ->required()
                            ->options([
                                'pdf' => '📄 PDF',
                                'excel' => '📊 Excel',
                                'csv' => '📋 CSV',
                            ])
                            ->default('pdf'),

                        DatePicker::make('date_debut_periode')
                            ->label('Date de début')
                            ->required()
                            ->native(false)
                            ->maxDate(fn(Get $get) => $get('date_fin_periode') ?? now()),

                        DatePicker::make('date_fin_periode')
                            ->label('Date de fin')
                            ->required()
                            ->native(false)
                            ->minDate(fn(Get $get) => $get('date_debut_periode') ?? null)
                            ->maxDate(now()),

                        Select::make('espece')
                            ->label('Espèce (optionnel)')
                            ->options([
                                'bovin' => '🐄 Bovin',
                                'caprin' => '🐐 Caprin',
                                'ovin' => '🐑 Ovin',
                                'volaille' => '🐔 Volaille',
                                'porcin' => '🐖 Porcin',
                                'toutes' => '🔄 Toutes',
                            ])
                            ->default('toutes')
                            ->nullable(),

                        Select::make('lot_id')
                            ->label('Lot (optionnel)')
                            // ->relationship('lot', 'nom')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->visible(fn(Get $get) => $get('type') === 'tracabilite_lot'),

                        Toggle::make('inclure_graphiques')
                            ->label('Inclure les graphiques')
                            ->default(true)
                            ->visible(fn(Get $get) => $get('format') === 'pdf'),

                        Toggle::make('inclure_details')
                            ->label('Inclure les détails individuels')
                            ->default(false)
                            ->helperText('Augmente la taille du rapport'),
                    ]),

                Section::make('Aperçu')
                    ->columns(1)
                    ->components([
                        Placeholder::make('estimation_taille')
                            ->label('Taille estimée')
                            ->content('Environ 2-5 MB selon les données'),

                        Placeholder::make('temps_generation')
                            ->label('Temps de génération')
                            ->content('30-60 secondes'),
                    ]),
            ]);
    }
}
