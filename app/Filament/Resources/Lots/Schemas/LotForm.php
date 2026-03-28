<?php

namespace App\Filament\Resources\Lots\Schemas;


use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;

class LotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Section::make('Informations du Lot')
                    ->description('Identification et configuration du lot d\'animaux')
                    ->columnSpanFull()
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
                            ->label('Nom du lot')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Ex: Lot Engraissement A, Enclos Nord...')
                            ->live(onBlur: true),

                        Select::make('type')
                            ->label('Type de lot')
                            ->required()
                            ->options([
                                'enclos' => '🏠 Enclos',
                                'engraissement' => '🐄 Engraissement',
                                'reproduction' => '🐐 Reproduction',
                                'vente' => '💰 Vente Directe',
                                'transformation' => '🔪 Transformation',
                                'quarantaine' => '⚠️ Quarantaine',
                                'maternite' => '🍼 Maternité',
                            ])
                            ->default('enclos')
                            ->live(),

                        Textarea::make('description')
                            ->label('Description')
                            ->maxLength(1000)
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Description détaillée du lot, objectifs, particularités...'),

                        TextInput::make('capacite_max')
                            ->label('Capacité maximale')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10000)
                            ->suffix('animaux')
                            ->helperText('Nombre maximum d\'animaux dans ce lot'),

                        TextInput::make('batiment')
                            ->label('Bâtiment / Enclos')
                            ->maxLength(100)
                            ->placeholder('Ex: Bâtiment B, Enclos Nord...'),

                        Toggle::make('actif')
                            ->label('Lot actif')
                            ->default(true)
                            ->helperText('Décocher pour archiver le lot sans supprimer l\'historique'),
                    ]),

                Section::make('Statistiques')
                    ->description('Informations en temps réel sur le lot')
                    ->columns(3)
                    ->visible(fn ($record) => $record !== null)
                    ->schema([
                        Text::make('Nombre d\'animaux')
                            ->content(fn ($record) => $record->animaux()->count()),

                        Text::make('Poids moyen')
                            ->content(fn ($record) => 
                                $record->animaux()->avg('poids_actuel_kg') 
                                    ? number_format($record->animaux()->avg('poids_actuel_kg'), 1) . ' kg' 
                                    : '—'
                            ),

                        Text::make('Taux de remplissage')
                            ->content(fn ($record) => 
                                $record->capacite_max 
                                    ? round(($record->animaux()->count() / $record->capacite_max) * 100, 1) . '%' 
                                    : '—'
                            ),
                    ]),
            ]);
    }
}
