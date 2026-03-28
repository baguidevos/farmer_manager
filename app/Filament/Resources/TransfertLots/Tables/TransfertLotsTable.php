<?php

namespace App\Filament\Resources\TransfertLots\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use App\Filament\Resources\AnimauxResource;
use App\Filament\Resources\Lots\LotResource;
use App\Filament\Resources\LotsResource;
use App\Filament\Resources\TransfertLots\TransfertLotResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TransfertLotsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date_transfert')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('animal.numero_identification')
                    ->label('Animal')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->animal?->nom)
                    ->url(fn($record) => AnimalResource::getUrl('view', ['record' => $record->animal])),

                TextColumn::make('lotSource.nom')
                    ->label('Lot d\'origine')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('lotDestination.nom')
                    ->label('Lot de destination')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->url(fn($record) => $record->lotDestination ? LotResource::getUrl('view', ['record' => $record->lotDestination]) : null),

                TextColumn::make('batiment_destination')
                    ->label('Bâtiment')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('motif')
                    ->label('Motif')
                    ->limit(50)
                    ->tooltip(fn($record) => $record->motif)
                    ->toggleable(),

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
                SelectFilter::make('animal_id')
                    ->label('Animal')
                    ->relationship('animal', 'numero_identification')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('lot_source_id')
                    ->label('Lot d\'origine')
                    ->relationship('lotSource', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('lot_destination_id')
                    ->label('Lot de destination')
                    ->relationship('lotDestination', 'nom')
                    ->searchable()
                    ->preload(),

                Filter::make('date_transfert')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('date_transfert', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('date_transfert', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_transfert', 'desc')
            ->actions([
                ViewAction::make()
                    ->tooltip('Voir les détails'),

                EditAction::make()
                    ->tooltip('Modifier')
                    ->visible(fn($record) => $record->created_at->diffInHours() < 24),

                Action::make('annuler')
                    ->label('Annuler transfert')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('danger')
                    ->visible(fn($record) => $record->created_at->diffInHours() < 24)
                    ->requiresConfirmation()
                    ->modalHeading('Annuler ce transfert ?')
                    ->modalDescription('L\'animal sera replacé dans son lot d\'origine.')
                    ->action(fn($record) => self::annulerTransfert($record)),

                DeleteBulkAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucun transfert enregistré')
            ->emptyStateDescription('Enregistrez le premier transfert d\'animal entre lots.')
            ->emptyStateIcon('heroicon-o-arrow-right-circle')
            ->emptyStateActions([
               CreateAction::make()
                    ->label('Nouveau transfert'),
            ]);
    }

    protected static function annulerTransfert($record): void
    {
        // Replacer l'animal dans son lot d'origine
        if ($record->animal && $record->lot_source_id) {
            $record->animal->lot_id = $record->lot_source_id;
            $record->animal->save();
        }

        $record->delete();
    }
}
