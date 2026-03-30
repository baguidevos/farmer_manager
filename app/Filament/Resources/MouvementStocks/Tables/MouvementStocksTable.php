<?php

namespace App\Filament\Resources\MouvementStocks\Tables;

use App\Filament\Resources\MatierePremieres\MatierePremiereResource;
use App\Models\MouvementStock;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MouvementStocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date_mouvement')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('matiere.nom')
                    ->label('Matière')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->matiere?->categorie)
                    ->url(fn($record) => MatierePremiereResource::getUrl('view', ['record' => $record->matiere])),

                TextColumn::make('type')
                    ->label('Type')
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
                    })
                    ->sortable(),

                TextColumn::make('quantite')
                    ->label('Quantité')
                    ->numeric()
                    ->suffix(fn($record) => ' ' . ($record->matiere?->unite_mesure ?? 'kg'))
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->type === 'entree' ? 'success' : 'danger'
                    ),

                TextColumn::make('cout_unitaire_eur')
                    ->label('Coût unitaire')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('cout_total_eur')
                    ->label('Coût total')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('motif')
                    ->label('Motif')
                    ->limit(50)
                    ->tooltip(fn($record) => $record->motif)
                    ->toggleable(),

                TextColumn::make('reference_externe')
                    ->label('Référence')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('enregistrePar.prenom')
                    ->label('Enregistré par')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('matiere_id')
                    ->label('Matière première')
                    ->relationship('matiere', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('type')
                    ->label('Type de mouvement')
                    ->options([
                        'entree' => 'Entrée',
                        'sortie' => 'Sortie',
                        'ajustement' => 'Ajustement',
                        'perte' => 'Perte',
                    ]),

                SelectFilter::make('lot_aliment_id')
                    ->label('Lot d\'aliment')
                    ->relationship('lotAliment', 'reference')
                    ->searchable()
                    ->preload()
                    ->visible(fn() => true),

                Filter::make('date_mouvement')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('date_mouvement', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('date_mouvement', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_mouvement', 'desc')
            ->actions([
                ViewAction::make()
                    ->tooltip('Voir les détails'),

                EditAction::make()
                    ->tooltip('Modifier')
                    ->visible(fn($record) => $record->created_at->diffInHours() < 24),

                DeleteBulkAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer ce mouvement ?')
                    ->modalDescription('Le stock de la matière première sera recalculé. Cette action ne peut pas être annulée.'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucun mouvement de stock')
            ->emptyStateDescription('Enregistrez le premier mouvement de matière première.')
            ->emptyStateIcon('heroicon-o-arrow-trending-up')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Nouveau mouvement'),
            ]);
    }
}
