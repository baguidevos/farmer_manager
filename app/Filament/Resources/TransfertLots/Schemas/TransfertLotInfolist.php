<?php

namespace App\Filament\Resources\TransfertLots\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TransfertLotInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du Transfert')
                    ->columns(2)
                    ->components([
                        TextEntry::make('animal.numero_identification')
                            ->label('Animal')
                            ->description(fn($record) => $record->animal?->nom),

                        TextEntry::make('lotSource.nom')
                            ->label('Lot d\'origine')
                            ->placeholder('—')
                            ->badge()
                            ->color('gray'),

                        TextEntry::make('lotDestination.nom')
                            ->label('Lot de destination')
                            ->badge()
                            ->color('primary'),

                        TextEntry::make('batiment_destination')
                            ->label('Bâtiment de destination')
                            ->placeholder('-'),

                        TextEntry::make('date_transfert')
                            ->label('Date et heure')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('motif')
                            ->label('Motif du transfert')
                            ->placeholder('-')
                            ->columnSpanFull(),

                        TextEntry::make('enregistrePar.prenom')
                            ->label('Enregistré par')
                            ->placeholder('-')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->enregistrePar?->prenom . ' ' . $record->enregistrePar?->nom
                            ),
                    ]),

                Section::make('Informations Animal')
                    ->columns(3)
                    ->components([
                        TextEntry::make('animal.nom')
                            ->label('Nom'),

                        TextEntry::make('animal.espece')
                            ->label('Espèce'),

                        TextEntry::make('animal.sexe')
                            ->label('Sexe')
                            ->formatStateUsing(
                                fn(string $state): string =>
                                $state === 'M' ? '♂️ Mâle' : '♀️ Femelle'
                            ),

                        TextEntry::make('animal.poids_actuel_kg')
                            ->label('Poids')
                            ->suffix('kg'),

                        TextEntry::make('animal.etat_sante')
                            ->label('État de santé'),

                        TextEntry::make('animal.statut')
                            ->label('Statut'),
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
