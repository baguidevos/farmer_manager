<?php

namespace App\Filament\Resources\Lots\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use App\Models\Lot;
use Filament\Actions\Action;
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

class LotsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
               TextColumn::make('nom')
                    ->label('Lot')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->batiment)
                    ->copyable()
                    ->copyMessage('Nom du lot copié'),

               TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'enclos' => 'gray',
                        'engraissement' => 'primary',
                        'reproduction' => 'success',
                        'vente' => 'warning',
                        'transformation' => 'danger',
                        'quarantaine' => 'danger',
                        'maternite' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'enclos' => '🏠 Enclos',
                        'engraissement' => '🐄 Engraissement',
                        'reproduction' => '🐐 Reproduction',
                        'vente' => '💰 Vente',
                        'transformation' => '🔪 Transformation',
                        'quarantaine' => '⚠️ Quarantaine',
                        'maternite' => '🍼 Maternité',
                        default => $state,
                    })
                    ->sortable(),

               TextColumn::make('animaux_count')
                    ->label('Effectif')
                    ->counts('animaux')
                    ->sortable()
                    ->badge()
                    ->color('primary'),

               TextColumn::make('capacite_max')
                    ->label('Capacité')
                    ->numeric()
                    ->suffix(' animaux')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

               TextColumn::make('taux_remplissage')
                    ->label('Remplissage')
                    ->getStateUsing(
                        fn($record) =>
                        $record->capacite_max
                        ? round(($record->animaux()->count() / $record->capacite_max) * 100, 1) . '%'
                        : '—'
                    )
                    ->toggleable(),

               TextColumn::make('batiment')
                    ->label('Bâtiment')
                    ->searchable()
                    ->sortable()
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
                    ->preload(),

                SelectFilter::make('type')
                    ->label('Type de lot')
                    ->options([
                        'enclos' => 'Enclos',
                        'engraissement' => 'Engraissement',
                        'reproduction' => 'Reproduction',
                        'vente' => 'Vente Directe',
                        'transformation' => 'Transformation',
                        'quarantaine' => 'Quarantaine',
                        'maternite' => 'Maternité',
                    ]),

                SelectFilter::make('batiment')
                    ->label('Bâtiment')
                    ->options(fn() => Lot::query()->distinct()->pluck('batiment')->filter()->mapWithKeys(fn($b) => [$b => $b])->toArray())
                    ->searchable(),

                TernaryFilter::make('actif')
                    ->label('État')
                    ->trueLabel('Actifs')
                    ->falseLabel('Archivés'),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('nom', 'asc')
            ->actions([
                EditAction::make()
                    ->tooltip('Modifier le lot'),

                ViewAction::make()
                    ->tooltip('Voir les détails')
                    ->modalContent(fn($record) => view('filament.resources.lots-resource.pages.view-lot', ['record' => $record])),

                Action::make('animaux')
                    ->label('Voir les animaux')
                    ->icon(Heroicon::HandThumbUp)
                    ->color('primary')
                    ->url(fn($record) => AnimalResource::getUrl('index', ['tableFilters' => ['lot_id' => $record->id]])),

                DeleteAction::make()
                    ->tooltip('Archiver le lot')
                    ->label('Archiver')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Archiver ce lot ?')
                    ->modalDescription('Les animaux de ce lot ne seront pas supprimés. Ils devront être transférés dans un autre lot.'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archiver la sélection')
                        ->color('warning')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucun lot')
            ->emptyStateDescription('Créez votre premier lot pour commencer à organiser vos animaux.')
            ->emptyStateIcon('heroicon-o-rectangle-group')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Créer un lot'),
            ])
            ->headerActions([
                Action::make('gérer_lots')
                    ->label('Gérer les lots')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->color('gray'),
            ]);
    }
}
