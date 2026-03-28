<?php

namespace App\Filament\Resources\RapportGeneres\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Schema;

class RapportGenereInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du Rapport')
                    ->columns(2)
                    ->components([
                        TextEntry::make('exploitation.nom')
                            ->label('Exploitation'),

                        TextEntry::make('type')
                            ->label('Type')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'synthese' => 'primary',
                                'alimentation' => 'success',
                                'sante' => 'danger',
                                'tracabilite_lot' => 'info',
                                'conformite' => 'warning',
                                'naissances' => 'pink',
                                'mortalite' => 'gray',
                                'performance' => 'blue',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'synthese' => '📊 Synthèse',
                                'alimentation' => '🌾 Alimentation',
                                'sante' => '🏥 Santé',
                                'tracabilite_lot' => '📋 Traçabilité',
                                'conformite' => '✅ Conformité',
                                'naissances' => '🍼 Naissances',
                                'mortalite' => '⚠️ Mortalité',
                                'performance' => '📈 Performance',
                                default => $state,
                            }),

                        TextEntry::make('format')
                            ->label('Format')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'pdf' => 'danger',
                                'excel' => 'success',
                                'csv' => 'gray',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'pdf' => '📄 PDF',
                                'excel' => '📊 Excel',
                                'csv' => '📋 CSV',
                                default => $state,
                            }),

                        TextEntry::make('nom_fichier')
                            ->label('Nom du fichier')
                            ->fontMono()
                            ->copyable()
                            ->copyMessage('Nom copié'),

                        TextEntry::make('taille_octets')
                            ->label('Taille')
                            ->formatStateUsing(
                                fn(int $state) =>
                                $state >= 1048576
                                ? round($state / 1048576, 2) . ' MB'
                                : round($state / 1024, 2) . ' KB'
                            ),

                        TextEntry::make('date_debut_periode')
                            ->label('Période')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->date_debut_periode && $record->date_fin_periode
                                ? $record->date_debut_periode->format('d/m/Y') . ' - ' . $record->date_fin_periode->format('d/m/Y')
                                : '—'
                            ),

                        TextEntry::make('generePar.prenom')
                            ->label('Généré par')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->generePar?->prenom . ' ' . $record->generePar?->nom
                            ),

                        TextEntry::make('s3_key')
                            ->label('Clé S3')
                            ->fontMono()
                            ->copyable()
                            ->columnSpanFull(),
                    ]),

                Section::make('Validité')
                    ->columns(2)
                    ->components([
                        TextEntry::make('created_at')
                            ->label('Généré le')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('expires_at')
                            ->label('Expire le')
                            ->dateTime('d/m/Y')
                            ->color(
                                fn($record) =>
                                $record->expires_at && $record->expires_at < now() ? 'danger' : 'success'
                            ),
                    ]),
            ]);
    }
}
