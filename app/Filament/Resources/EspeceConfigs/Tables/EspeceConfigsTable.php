<?php

namespace App\Filament\Resources\EspeceConfigs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class EspeceConfigsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('libelle')
                    ->label('Espèce')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->code_espece)
                    ->copyable()
                    ->copyMessage('Libellé copié'),

                TextColumn::make('prefix_id')
                    ->label('Préfixe')
                    ->badge()
                    ->color('primary')
                    ->fontFamily('mono')
                    ->sortable(),

                TextColumn::make('exploitation.nom')
                    ->label('Exploitation')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('poids_mature')
                    ->label('Poids mature')
                    ->getStateUsing(
                        fn($record) =>
                        $record->poids_mature_min_kg && $record->poids_mature_max_kg
                        ? "{$record->poids_mature_min_kg}–{$record->poids_mature_max_kg} kg"
                        : ($record->poids_mature_min_kg ? "{$record->poids_mature_min_kg}+ kg" : '—')
                    )
                    ->sortable(
                        query: fn($query, string $direction) =>
                        $query->orderBy('poids_mature_min_kg', $direction)
                    )
                    ->toggleable(),

                TextColumn::make('gmq')
                    ->label('GMQ normal')
                    ->getStateUsing(
                        fn($record) =>
                        $record->gmq_normal_min && $record->gmq_normal_max
                        ? "{$record->gmq_normal_min}–{$record->gmq_normal_max} kg/j"
                        : ($record->gmq_normal_min ? "≥ {$record->gmq_normal_min} kg/j" : '—')
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('gestation_jours')
                    ->label('Gestation')
                    ->numeric()
                    ->suffix(' j')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('age_abattage')
                    ->label('Abattage')
                    ->getStateUsing(
                        fn($record) =>
                        $record->age_abattage_mois_min && $record->age_abattage_mois_max
                        ? "{$record->age_abattage_mois_min}–{$record->age_abattage_mois_max} mois"
                        : '—'
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('actif')
                    ->label('Statut')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-pause-circle')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('exploitation_id')
                    ->label('Exploitation')
                    ->relationship('exploitation', 'nom')
                    ->searchable()
                    ->preload()
                    // ->visible(fn() => auth()->user()->canManageMultipleExploitations())
                    ,

                SelectFilter::make('code_espece')
                    ->label('Type d\'espèce')
                    ->options([
                        'bovin' => '🐄 Bovin',
                        'caprin' => '🐐 Caprin',
                        'ovin' => '🐑 Ovin',
                        'volaille' => '🐔 Volaille',
                        'porcin' => '🐖 Porcin',
                    ]),

                TernaryFilter::make('actif')
                    ->label('État')
                    ->trueLabel('Actives')
                    ->falseLabel('Archivées'),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('libelle', 'asc')
            ->actions([
                EditAction::make()
                    ->tooltip('Modifier la configuration'),

                ViewAction::make()
                    ->tooltip('Voir les détails'),

                DeleteAction::make()
                    ->tooltip('Supprimer')
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer cette configuration ?')
                    ->modalDescription('Cette action est irréversible. Les animaux existants ne seront pas affectés, mais vous ne pourrez plus utiliser cette configuration pour de nouveaux animaux.'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->requiresConfirmation()
                        ->modalHeading('Supprimer les configurations sélectionnées ?'),
                ]),
            ])
            ->emptyStateHeading('Aucune configuration d\'espèce')
            ->emptyStateDescription('Configurez les paramètres physiologiques pour chaque espèce élevée dans votre exploitation.')
            ->emptyStateIcon(Heroicon::Cog8Tooth)
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Configurer une espèce'),
            ]);
    }
}
