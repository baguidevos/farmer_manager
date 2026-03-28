<?php

namespace App\Filament\Resources\MouvementStocks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Schema;

class MouvementStockInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du Mouvement')
                    ->columns(2)
                    ->components([
                        TextEntry::make('matiere.nom')
                            ->label('Matière première'),

                        TextEntry::make('type')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'entree' => 'success',
                                'sortie' => 'warning',
                                'ajustement' => 'info',
                                'perte' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'entree' => '📥 Entrée',
                                'sortie' => '📤 Sortie',
                                'ajustement' => '🔧 Ajustement',
                                'perte' => '⚠️ Perte',
                                default => $state,
                            }),

                        TextEntry::make('date_mouvement')
                            ->label('Date et heure')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('quantite')
                            ->numeric()
                            ->suffix(fn($record) => ' ' . ($record->matiere?->unite_mesure ?? 'kg'))
                            ->color(
                                fn($record) =>
                                $record->type === 'entree' ? 'success' : 'danger'
                            ),

                        TextEntry::make('cout_unitaire_eur')
                            ->label('Coût unitaire')
                            ->money('EUR')
                            ->placeholder('-'),

                        TextEntry::make('cout_total_eur')
                            ->label('Coût total')
                            ->money('EUR')
                            ->placeholder('-'),

                        TextEntry::make('lotAliment.reference')
                            ->label('Lot d\'aliment')
                            ->placeholder('-'),

                        TextEntry::make('motif')
                            ->label('Motif / Description')
                            ->placeholder('-')
                            ->columnSpanFull(),

                        TextEntry::make('reference_externe')
                            ->label('Référence externe')
                            ->placeholder('-'),

                        TextEntry::make('enregistrePar.prenom')
                            ->label('Enregistré par')
                            ->placeholder('-')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->enregistrePar?->prenom . ' ' . $record->enregistrePar?->nom
                            ),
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
