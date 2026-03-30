<?php

namespace App\Filament\Resources\Vaccinations\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VaccinationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de la Vaccination')
                    ->columns(2)
                    ->components([
                        TextEntry::make('animal.numero_identification')
                            ->label('Animal')
                            ->formatStateUsing(fn($record) => $record->animal?->nom),

                        TextEntry::make('maladie_ciblee')
                            ->label('Maladie ciblée')
                            ->badge()
                            ->color('primary'),

                        TextEntry::make('vaccin')
                            ->label('Vaccin')
                            ->formatStateUsing(fn($record) => $record->lot_vaccin ? "Lot: {$record->lot_vaccin}" : null),

                        TextEntry::make('date_vaccination')
                            ->label('Date de vaccination')
                            ->date('d/m/Y'),

                        TextEntry::make('dose_ml')
                            ->label('Dose')
                            ->suffix('ml'),

                        TextEntry::make('voie')
                            ->label('Voie d\'administration')
                            ->badge()
                            ->color('info')
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'injectable_sc' => '💉 Sous-cutanée',
                                'injectable_im' => '💉 Intramusculaire',
                                'orale' => '👄 Orale',
                                'nasale' => '👃 Nasale',
                                'intradermique' => '🔬 Intradermique',
                                default => $state,
                            }),

                        TextEntry::make('date_expiration_vaccin')
                            ->label('Expiration vaccin')
                            ->date('d/m/Y')
                            ->placeholder('-'),

                        TextEntry::make('date_rappel_prevu')
                            ->label('Rappel prévu')
                            ->date('d/m/Y')
                            ->placeholder('-')
                            ->color(
                                fn($record) =>
                                $record->date_rappel_prevu && $record->date_rappel_prevu < now() && !$record->rappel_effectue
                                ? 'danger' : 'success'
                            ),

                        IconEntry::make('rappel_effectue')
                            ->label('Rappel effectué')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle'),

                        TextEntry::make('delai_attente_jours')
                            ->label('Délai d\'attente')
                            ->suffix(' jours'),

                        TextEntry::make('fin_attente')
                            ->label('Fin délai d\'attente')
                            ->date('d/m/Y')
                            ->placeholder('-')
                            ->color(
                                fn($record) =>
                                $record?->fin_attente && $record->fin_attente > now() ? 'warning' : 'success'
                            ),

                        TextEntry::make('cout_eur')
                            ->label('Coût')
                            ->money('XOF'),

                        TextEntry::make('administrePar.prenom')
                            ->label('Administré par')
                            ->placeholder('-')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->administrePar?->prenom . ' ' . $record->administrePar?->nom
                            ),
                    ]),

                Section::make('Informations Animal')
                    ->columns(3)
                    ->components([
                        TextEntry::make('animal.nom')
                            ->label('Nom'),

                        TextEntry::make('animal.espece')
                            ->label('Espèce'),

                        TextEntry::make('animal.lot.nom')
                            ->label('Lot')
                            ->placeholder('-'),
                    ]),

                Section::make('Détails')
                    ->columns(2)
                    ->components([
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Mis à jour le')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
