<?php

namespace App\Filament\Resources\EspeceConfigs\Schemas;


use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class EspeceConfigForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(4)
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Identification de l\'espèce')
                            ->description('Paramètres d\'identification et d\'affichage')
                            ->columnSpan(3)
                            // ->columns(2)
                            ->schema([
                                Select::make('exploitation_id')
                                    ->label('Exploitation')
                                    ->relationship('exploitation', 'nom')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->disabledOn('edit')
                                    ->default(fn() => auth()->user()?->currentExploitation?->id)
                                    ->helperText('L\'exploitation à laquelle cette configuration s\'applique'),

                                Select::make('code_espece')
                                    ->label('Code espèce')
                                    ->options([
                                        'bovin' => '🐄 Bovin',
                                        'caprin' => '🐐 Caprin',
                                        'ovin' => '🐑 Ovin',
                                        'volaille' => '🐔 Volaille',
                                        'porcin' => '🐖 Porcin',
                                    ])
                                    ->required()
                                    ->disabledOn('edit')
                                    ->live()
                                    ->afterStateUpdated(
                                        fn(Set $set, ?string $state) =>
                                        self::updateDefaults($set, $state)
                                    ),

                                TextInput::make('libelle')
                                    ->label('Libellé affiché')
                                    ->required()
                                    ->maxLength(100)
                                    ->placeholder('Ex: Bovin Charolais, Chèvre Alpine...')
                                    ->helperText('Nom qui apparaîtra dans l\'interface pour cette espèce'),

                                TextInput::make('prefix_id')
                                    ->label('Préfixe d\'identification')
                                    ->required()
                                    ->maxLength(3)
                                    ->regex('/^[A-Z]{3}$/')
                                    ->placeholder('BOV')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(
                                        fn(Set $set, ?string $state) =>
                                        $set('prefix_id', strtoupper(substr($state, 0, 3)))
                                    )
                                    ->hint('Ex: BOV, CAP, OVN, VOL, POR')
                                    ->helperText('Utilisé pour générer les IDs animaux (ex: BOV-2026-0001)'),
                            ]),

                        Section::make('Paramètres physiologiques')
                            ->description('Données de référence pour le suivi zootechnique')
                            ->columnSpan(1)
                            ->schema([
                                Group::make([
                                    TextInput::make('poids_mature_min_kg')
                                        ->label('Poids mature min')
                                        ->numeric()
                                        ->minValue(0)
                                        ->maxValue(99999.99)
                                        ->suffix('kg')
                                        ->nullable(),
                                    TextInput::make('poids_mature_max_kg')
                                        ->label('Poids mature max')
                                        ->numeric()
                                        ->minValue(0)
                                        ->maxValue(99999.99)
                                        ->suffix('kg')
                                        ->nullable(),
                                ])->columns(2)->columnSpanFull(),

                                Group::make([
                                    TextInput::make('gmq_normal_min')
                                        ->label('GMQ normal min')
                                        ->numeric()
                                        ->minValue(0)
                                        ->maxValue(99.999)
                                        ->step(0.001)
                                        ->suffix('kg/j')
                                        ->nullable()
                                        ->helperText('Gain Moyen Quotidien minimum attendu'),
                                    TextInput::make('gmq_normal_max')
                                        ->label('GMQ normal max')
                                        ->numeric()
                                        ->minValue(0)
                                        ->maxValue(99.999)
                                        ->step(0.001)
                                        ->suffix('kg/j')
                                        ->nullable()
                                        ->helperText('Gain Moyen Quotidien maximum attendu'),
                                ])->columns(1)->columnSpanFull(),

                                TextInput::make('gestation_jours')
                                    ->label('Durée de gestation')
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(999)
                                    ->suffix('jours')
                                    ->nullable()
                                    ->helperText('Durée moyenne de gestation pour cette espèce'),
                            ]),
                    ]),
                Section::make('Paramètres de production')
                    ->description('Critères pour la gestion du cycle de vie')
                    ->columnSpanFull()
                    ->schema([
                        Group::make([
                            TextInput::make('age_abattage_mois_min')
                                ->label('Âge abattage min')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(240)
                                ->suffix('mois')
                                ->nullable(),
                            TextInput::make('age_abattage_mois_max')
                                ->label('Âge abattage max')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(240)
                                ->suffix('mois')
                                ->nullable(),
                        ])->columns(2),

                        Toggle::make('actif')
                            ->label('Configuration active')
                            ->default(true)
                            ->helperText('Décocher pour archiver sans supprimer'),
                    ]),
            ]);
    }





    /**
     * Met à jour les valeurs par défaut selon l'espèce sélectionnée
     */
    protected static function updateDefaults(Set $set, ?string $code): void
    {
        $defaults = [
            'bovin' => [
                'prefix_id' => 'BOV',
                'libelle' => 'Bovin',
                'poids_mature_min_kg' => 400,
                'poids_mature_max_kg' => 1200,
                'gmq_normal_min' => 0.800,
                'gmq_normal_max' => 1.800,
                'gestation_jours' => 283,
                'age_abattage_mois_min' => 18,
                'age_abattage_mois_max' => 36,
            ],
            'caprin' => [
                'prefix_id' => 'CAP',
                'libelle' => 'Caprin',
                'poids_mature_min_kg' => 40,
                'poids_mature_max_kg' => 90,
                'gmq_normal_min' => 0.150,
                'gmq_normal_max' => 0.300,
                'gestation_jours' => 150,
                'age_abattage_mois_min' => 3,
                'age_abattage_mois_max' => 12,
            ],
            'ovin' => [
                'prefix_id' => 'OVN',
                'libelle' => 'Ovin',
                'poids_mature_min_kg' => 50,
                'poids_mature_max_kg' => 120,
                'gmq_normal_min' => 0.200,
                'gmq_normal_max' => 0.400,
                'gestation_jours' => 147,
                'age_abattage_mois_min' => 4,
                'age_abattage_mois_max' => 18,
            ],
            'volaille' => [
                'prefix_id' => 'VOL',
                'libelle' => 'Volaille',
                'poids_mature_min_kg' => 1.5,
                'poids_mature_max_kg' => 4.5,
                'gmq_normal_min' => 0.030,
                'gmq_normal_max' => 0.080,
                'gestation_jours' => 21,
                'age_abattage_mois_min' => 2,
                'age_abattage_mois_max' => 8,
            ],
            'porcin' => [
                'prefix_id' => 'POR',
                'libelle' => 'Porcin',
                'poids_mature_min_kg' => 150,
                'poids_mature_max_kg' => 350,
                'gmq_normal_min' => 0.600,
                'gmq_normal_max' => 1.200,
                'gestation_jours' => 114,
                'age_abattage_mois_min' => 5,
                'age_abattage_mois_max' => 8,
            ],
        ];

        if (isset($defaults[$code])) {
            foreach ($defaults[$code] as $field => $value) {
                $set($field, $value);
            }
        }
    }
}
