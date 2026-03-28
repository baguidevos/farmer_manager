<?php

namespace App\Filament\Resources\Vaccinations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class VaccinationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de la Vaccination')
                    ->description('Enregistrement d\'une vaccination administrée')
                    ->columns(2)
                    ->columnSpanFull()
                    ->components([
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
                            ->disabledOn('edit')
                            ->live(),

                        Select::make('evenement_id')
                            ->label('Événement de santé lié')
                            ->relationship(
                                'evenement',
                                'type',
                                fn($query) =>
                                $query->where('type', 'vaccination')
                            )
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->createOptionForm([
                                Select::make('type')
                                    ->default('vaccination')
                                    ->disabled(),
                                \Filament\Forms\Components\DateTimePicker::make('date_evenement')
                                    ->default(now()),
                            ]),

                        Select::make('maladie_ciblee')
                            ->label('Maladie ciblée')
                            ->required()
                            ->options([
                                'Clostridioses',
                                'Pasteurellose',
                                'Rage',
                                'Fièvre aphteuse',
                                'IBR',
                                'BVD',
                                'Paratuberculose',
                                'Leptospirose',
                                'Charbon symptomatique',
                                'Gangrène gazeuse',
                            ]),

                        TextInput::make('vaccin')
                            ->label('Nom du vaccin')
                            ->required()
                            ->maxLength(200)
                            ->placeholder('Ex: Carfax, Heptavalent, Rabisin...'),

                        TextInput::make('lot_vaccin')
                            ->label('N° lot vaccin')
                            ->maxLength(50)
                            ->placeholder('Ex: LOT123456'),

                        DatePicker::make('date_expiration_vaccin')
                            ->label('Date d\'expiration du vaccin')
                            ->native(false),

                        DatePicker::make('date_vaccination')
                            ->label('Date de vaccination')
                            ->required()
                            ->default(now())
                            ->maxDate(now())
                            ->native(false),

                        TextInput::make('dose_ml')
                            ->label('Dose administrée')
                            ->numeric()
                            ->minValue(0.1)
                            ->maxValue(100)
                            ->step(0.1)
                            ->suffix('ml'),

                        Select::make('voie')
                            ->label('Voie d\'administration')
                            ->options([
                                'injectable_sc' => '💉 Sous-cutanée',
                                'injectable_im' => '💉 Intramusculaire',
                                'orale' => '👄 Orale',
                                'nasale' => '👃 Nasale',
                                'intradermique' => '🔬 Intradermique',
                            ])
                            ->default('injectable_sc'),

                        DatePicker::make('date_rappel_prevu')
                            ->label('Date de rappel prévu')
                            ->native(false)
                            ->helperText('Laisser vide si aucun rappel nécessaire'),

                        Toggle::make('rappel_effectue')
                            ->label('Rappel effectué')
                            ->default(false)
                            ->visible(fn(Get $get) => $get('date_rappel_prevu') !== null),

                        TextInput::make('delai_attente_jours')
                            ->label('Délai d\'attente')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(365)
                            ->suffix('jours')
                            ->default(0)
                            ->helperText('Délai avant consommation viande/lait'),

                        TextInput::make('cout_eur')
                            ->label('Coût (€)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(9999.99)
                            ->prefix('€')
                            ->suffix('EUR'),

                        Select::make('administre_par')
                            ->label('Administré par')
                            ->options(fn() => [\App\Models\User::find(auth()->id())?->id => auth()->user()?->prenom . ' ' . auth()->user()?->nom])
                            ->default(auth()->id()),
                    ]),

                Section::make('Informations Animal')
                    ->columns(3)
                    ->visible(fn($record) => $record !== null)
                    ->components([
                        Placeholder::make('animal_nom')
                            ->label('Nom')
                            ->content(fn($record) => $record?->animal?->nom ?? '—'),

                        Placeholder::make('animal_espece')
                            ->label('Espèce')
                            ->content(fn($record) => $record?->animal?->espece ?? '—'),

                        Placeholder::make('animal_lot')
                            ->label('Lot')
                            ->content(fn($record) => $record?->animal?->lot?->nom ?? '—'),

                        Placeholder::make('fin_attente')
                            ->label('Fin délai d\'attente')
                            ->content(
                                fn($record) =>
                                $record?->date_vaccination && $record?->delai_attente_jours
                                ? $record->date_vaccination->addDays($record->delai_attente_jours)->format('d/m/Y')
                                : '—'
                            )
                            ->color(
                                fn($record) =>
                                $record?->fin_attente && $record->fin_attente > now() ? 'warning' : 'success'
                            ),

                        Placeholder::make('statut_rappel')
                            ->label('Statut rappel')
                            ->content(
                                fn($record) =>
                                $record?->date_rappel_prevu
                                ? ($record->rappel_effectue ? '✅ Effectué' : (
                                    $record->date_rappel_prevu < now() ? '🔴 En retard' : '🟡 À programmer'
                                ))
                                : '—'
                            ),
                    ]),
            ]);
    }
}
