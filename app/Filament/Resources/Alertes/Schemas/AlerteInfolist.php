<?php

namespace App\Filament\Resources\Alertes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Schema;

class AlerteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de l\'Alerte')
                    ->columns(2)
                    ->components([
                        TextEntry::make('type')
                            ->label('Type')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'stock_bas' => 'warning',
                                'animal_malade' => 'danger',
                                'fin_attente_medicament' => 'info',
                                'rappel_vaccination' => 'primary',
                                'gestation_prolongee' => 'warning',
                                'maintenance' => 'gray',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'stock_bas' => '📦 Stock bas',
                                'animal_malade' => '🏥 Animal malade',
                                'fin_attente_medicament' => '💊 Fin attente',
                                'rappel_vaccination' => '💉 Rappel',
                                'gestation_prolongee' => '🤰 Gestation',
                                'maintenance' => '🔧 Maintenance',
                                default => $state,
                            }),

                        TextEntry::make('titre')
                            ->label('Titre')
                            ->columnSpanFull(),

                        TextEntry::make('message')
                            ->label('Message')
                            ->columnSpanFull(),

                        TextEntry::make('priorite')
                            ->label('Priorité')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'low' => 'gray',
                                'medium' => 'yellow',
                                'high' => 'orange',
                                'critical' => 'red',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'low' => '🟢 Basse',
                                'medium' => '🟡 Moyenne',
                                'high' => '🟠 Élevée',
                                'critical' => '🔴 Critique',
                                default => $state,
                            }),

                        TextEntry::make('statut')
                            ->label('Statut')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'active' => 'danger',
                                'acknowledged' => 'warning',
                                'resolved' => 'success',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'active' => '🔴 Active',
                                'acknowledged' => '🟡 Reconnue',
                                'resolved' => '🟢 Résolue',
                                default => $state,
                            }),

                        TextEntry::make('entite_type')
                            ->label('Entité concernée')
                            ->badge()
                            ->color('info'),

                        TextEntry::make('entite_id')
                            ->label('Entité (ID)')
                            ->placeholder('-'),

                        TextEntry::make('acknowledgedPar.prenom')
                            ->label('Reconnue par')
                            ->placeholder('-')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->acknowledgedPar?->prenom . ' ' . $record->acknowledgedPar?->nom
                            ),

                        TextEntry::make('acknowledged_at')
                            ->label('Reconnue le')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('-'),

                        TextEntry::make('resolved_at')
                            ->label('Résolue le')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('-'),
                    ]),

                Section::make('Détails')
                    ->columns(2)
                    ->components([
                        TextEntry::make('created_at')
                            ->label('Créée le')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Mise à jour le')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
