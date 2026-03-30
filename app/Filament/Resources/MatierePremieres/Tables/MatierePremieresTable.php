<?php

namespace App\Filament\Resources\MatierePremieres\Tables;

use App\Filament\Resources\MouvementStocks\MouvementStockResource;
use App\Models\MatierePremiere;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class MatierePremieresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')
                    ->label('Matière')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->categorie)
                    ->copyable(),

                TextColumn::make('categorie')
                    ->label('Catégorie')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'cereale' => 'warning',
                        'tourteau' => 'primary',
                        'mineral' => 'info',
                        'vitamine' => 'success',
                        'fourrage' => 'success',
                        'additif' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'cereale' => '🌾 Céréales',
                        'tourteau' => '🫘 Tourteaux',
                        'mineral' => '🧂 Minéraux',
                        'vitamine' => '💊 Vitamines',
                        'fourrage' => '🌿 Fourrages',
                        'additif' => '⚗️ Additifs',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('quantite_actuelle')
                    ->label('Stock')
                    ->numeric()
                    ->suffix(fn($record) => ' ' . ($record->unite_mesure ?? 'kg'))
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->seuil_alerte_quantite && $record->quantite_actuelle < $record->seuil_alerte_quantite
                        ? 'danger' : 'success'
                    ),

                TextColumn::make('seuil_alerte_quantite')
                    ->label('Seuil')
                    ->numeric()
                    ->suffix(fn($record) => ' ' . ($record->unite_mesure ?? 'kg'))
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('alerte_stock')
                    ->label('Alerte')
                    ->boolean()
                    ->getStateUsing(
                        fn($record) =>
                        $record->seuil_alerte_quantite && $record->quantite_actuelle < $record->seuil_alerte_quantite
                    )
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-check-circle'),

                TextColumn::make('cout_unitaire_eur')
                    ->label('Coût/kg')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('fournisseur')
                    ->label('Fournisseur')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('emplacement')
                    ->label('Emplacement')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('actif')
                    ->label('Statut')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('exploitation_id')
                    ->label('Exploitation')
                    ->relationship('exploitation', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('categorie')
                    ->label('Catégorie')
                    ->options([
                        'cereale' => 'Céréales',
                        'tourteau' => 'Tourteaux',
                        'mineral' => 'Minéraux',
                        'vitamine' => 'Vitamines',
                        'fourrage' => 'Fourrages',
                        'additif' => 'Additifs',
                    ]),

                SelectFilter::make('emplacement')
                    ->label('Emplacement')
                    ->options(fn() => MatierePremiere::query()->distinct()->pluck('emplacement')->filter()->mapWithKeys(fn($e) => [$e => $e])->toArray()),

                TernaryFilter::make('alerte_stock')
                    ->label('Alerte stock')
                    ->trueLabel('Stock bas uniquement')
                    ->falseLabel('Stock OK uniquement'),

                TernaryFilter::make('actif')
                    ->label('État')
                    ->trueLabel('Actifs')
                    ->falseLabel('Archivés'),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('nom', 'asc')
            ->actions([
                EditAction::make(),

                ViewAction::make(),

                Action::make('mouvement')
                    ->label('Mouvement')
                    ->icon('heroicon-o-arrow-trending-up')
                    ->color('primary')
                    ->url(fn($record) => MouvementStockResource::getUrl('create', ['matiere_id' => $record->id])),

                DeleteAction::make()
                    ->label('Archiver')
                    ->color('warning')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archiver la sélection')
                        ->color('warning'),
                ]),
            ])
            ->emptyStateHeading('Aucune matière première')
            ->emptyStateDescription('Ajoutez vos premières matières premières pour gérer vos stocks d\'alimentation.')
            ->emptyStateIcon('heroicon-o-circle-stack')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Ajouter une matière'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Ajouter une Matière Première')
                    ->icon('heroicon-o-plus'),
            ]);
    }
}
