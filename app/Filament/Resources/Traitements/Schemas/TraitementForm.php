<?php

namespace App\Filament\Resources\Traitements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;

class TraitementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations Générales')
                    ->schema([
                        Select::make('animal_id')
                            ->relationship('animal', 'numero_identification')
                            ->searchable()
                            ->preload()
                            ->label('Animal')
                            ->required(),

                        Select::make('evenement_id')
                            ->relationship('evenement', 'id', fn ($query) => $query->orderBy('date_evenement', 'desc'))
                            ->searchable()
                            ->preload()
                            ->label('Événement de Santé')
                            ->hint('Optionnel : Lier à un diagnostic'),

                        DatePicker::make('date_debut')
                            ->required()
                            ->default(now())
                            ->label('Date de début'),

                        TextInput::make('duree_jours')
                            ->numeric()
                            ->required()
                            ->default(5)
                            ->label('Durée (jours)'),
                    ])->columns(2),

                Section::make('Médicament')
                    ->schema([
                        TextInput::make('medicament')
                            ->required()
                            ->maxLength(200)
                            ->label('Nom Commercial'),

                        TextInput::make('substance_active')
                            ->maxLength(200)
                            ->label('Substance Active'),

                        TextInput::make('lot_medicament')
                            ->maxLength(50)
                            ->label('N° Lot'),

                        DatePicker::make('date_expiration_medicament')
                            ->label('Expiration Médicament'),
                    ])->columns(2),

                Section::make('Posologie')
                    ->schema([
                        TextInput::make('dosage')
                            ->required()
                            ->placeholder('Ex: 1ml/10kg')
                            ->label('Dosage'),

                        Select::make('voie_administration')
                            ->options([
                                'orale' => 'Orale',
                                'injectable_sc' => 'Injectable SC',
                                'injectable_im' => 'Injectable IM',
                                'injectable_iv' => 'Injectable IV',
                                'locale' => 'Locale',
                            ])
                            ->required()
                            ->label('Voie'),

                        TextInput::make('frequence')
                            ->placeholder('Ex: 1 fois/jour')
                            ->label('Fréquence'),
                    ])->columns(3),

                Section::make("Délais d'Attente (DAA/DAL)")
                    ->description("Calcul automatique des dates de fin d'attente")
                    ->schema([
                        TextInput::make('delai_attente_viande_jours')
                            ->numeric()
                            ->default(0)
                            ->label('Viande (jours)'),

                        TextInput::make('delai_attente_lait_jours')
                            ->numeric()
                            ->default(0)
                            ->label('Lait (jours)'),

                        Placeholder::make('fin_attente_viande')
                            ->label('Fin Attente Viande')
                            ->content(fn (Get $get): ?string => 
                                $get('date_debut') && $get('duree_jours') && $get('delai_attente_viande_jours') 
                                ? Carbon::parse($get('date_debut'))->addDays($get('duree_jours') + $get('delai_attente_viande_jours'))->format('d/m/Y')
                                : '-'
                            ),

                        Placeholder::make('fin_attente_lait')
                            ->label('Fin Attente Lait')
                            ->content(fn (Get $get): ?string => 
                                $get('date_debut') && $get('duree_jours') && $get('delai_attente_lait_jours') 
                                ? Carbon::parse($get('date_debut'))->addDays($get('duree_jours') + $get('delai_attente_lait_jours'))->format('d/m/Y')
                                : '-'
                            ),
                    ])->columns(2),

                Section::make('Coûts')
                    ->schema([
                        TextInput::make('cout_eur')
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Coût Total'),
                    ]),
            ]);
    }
}
