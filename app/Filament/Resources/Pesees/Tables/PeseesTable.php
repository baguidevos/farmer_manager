<?php

namespace App\Filament\Resources\Pesees\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PeseesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                  TextColumn::make('animal.numero_identification')
                    ->label('Animal')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->animal?->nom)
                    ->url(fn ($record) => AnimalResource::getUrl('view', ['record' => $record->animal])),

                TextColumn::make('poids_kg')
                    ->label('Poids')
                    ->numeric()
                    ->suffix(' kg')
                    ->sortable()
                    ->color(fn ($record) => 
                        $record->animal?->poids_actuel_kg && $record->poids_kg > $record->animal->poids_actuel_kg
                            ? 'success' : 'primary'
                    ),

                TextColumn::make('note_gmq')
                    ->label('GMQ')
                    ->numeric()
                    ->suffix(' kg/j')
                    ->sortable()
                    ->color(fn (float $state): string => 
                        $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')
                    ),

                TextColumn::make('methode')
                    ->label('Méthode')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'balance' => 'success',
                        'ruban' => 'primary',
                        'estimation' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'balance' => '⚖️ Balance',
                        'ruban' => '📏 Ruban',
                        'estimation' => '👁️ Estimation',
                        default => $state,
                    }),

                TextColumn::make('date_pesee')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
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

                SelectFilter::make('methode')
                    ->label('Méthode')
                    ->options([
                        'balance' => 'Balance',
                        'ruban' => 'Ruban',
                        'estimation' => 'Estimation',
                    ]),

                Filter::make('date_pesee')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('date_pesee', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('date_pesee', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_pesee', 'desc')
            ->actions([
                EditAction::make(),

                ViewAction::make(),

                DeleteAction::make()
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
            ->emptyStateHeading('Aucune pesée enregistrée')
            ->emptyStateDescription('Enregistrez la première pesée pour suivre la croissance des animaux.')
            ->emptyStateIcon('heroicon-o-scale')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Nouvelle pesée'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvelle Pesée')
                    ->icon('heroicon-o-plus'),
            ]);
    }
}
