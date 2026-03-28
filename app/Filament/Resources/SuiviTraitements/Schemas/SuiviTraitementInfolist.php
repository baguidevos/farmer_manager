<?php

namespace App\Filament\Resources\SuiviTraitements\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SuiviTraitementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Administration du Traitement')
                    ->columns(2)
                    ->components([
                        TextEntry::make('traitement.animal.numero_identification')
                            ->label('Animal')
                            ->description(fn($record) => $record->traitement?->animal?->nom),

                        TextEntry::make('traitement.medicament')
                            ->label('Médicament')
                            ->description(fn($record) => $record->traitement?->dosage),

                        TextEntry::make('date_suivi')
                            ->label('Date du suivi')
                            ->date('d/m/Y'),

                        IconEntry::make('administre')
                            ->label('Administré')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),

                        TextEntry::make('note')
                            ->label('Observations')
                            ->placeholder('-')
                            ->columnSpanFull(),

                        TextEntry::make('administrePar.prenom')
                            ->label('Administré par')
                            ->placeholder('-')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->administrePar?->prenom . ' ' . $record->administrePar?->nom
                            ),
                    ]),

                Section::make('Informations du Traitement')
                    ->columns(3)
                    ->components([
                        TextEntry::make('traitement.dosage')
                            ->label('Dosage'),

                        TextEntry::make('traitement.frequence')
                            ->label('Fréquence'),

                        TextEntry::make('traitement.date_debut')
                            ->label('Début')
                            ->date('d/m/Y'),

                        TextEntry::make('traitement.date_fin')
                            ->label('Fin')
                            ->date('d/m/Y'),

                        TextEntry::make('traitement.delai_attente_viande_jours')
                            ->label('Attente viande')
                            ->suffix(' jours'),

                        TextEntry::make('traitement.delai_attente_lait_jours')
                            ->label('Attente lait')
                            ->suffix(' jours'),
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
