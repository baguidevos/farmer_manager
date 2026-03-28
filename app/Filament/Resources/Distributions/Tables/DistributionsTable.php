<?php

namespace App\Filament\Resources\Distributions\Tables;

use App\Filament\Resources\LotAliments\LotAlimentResource;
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

class DistributionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date_distribution')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('lotAliment.reference')
                    ->label('Lot Aliment')
                    ->searchable()
                    ->sortable()
                    ->url(fn ($record) => LotAlimentResource::getUrl('view', ['record' => $record->lotAliment])),

                TextColumn::make('destinataire')
                    ->label('Destinataire')
                    ->getStateUsing(fn ($record) => 
                        $record->destinataire_type === 'lot' 
                            ? "🐄 {$record->lot?->nom}" 
                            : "🐮 {$record->animal?->numero_identification}"
                    )
                    ->searchable()
                    ->sortable(query: fn ($query, string $direction) => 
                        $query->orderBy('lot_id', $direction)
                    ),

                TextColumn::make('quantite_kg')
                    ->label('Quantité')
                    ->numeric()
                    ->suffix(' kg')
                    ->sortable()
                    ->color('primary'),

                TextColumn::make('nombre_animaux')
                    ->label('Animaux')
                    ->numeric()
                    ->badge()
                    ->color('info')
                    ->toggleable(),

                TextColumn::make('quantite_par_animal_kg')
                    ->label('Par animal')
                    ->numeric()
                    ->suffix(' kg')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('observateur')
                    ->label('Observateur')
                    ->searchable()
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
                SelectFilter::make('lot_aliment_id')
                    ->label('Lot d\'aliment')
                    ->relationship('lotAliment', 'reference')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('lot_id')
                    ->label('Lot d\'animaux')
                    ->relationship('lot', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('destinataire_type')
                    ->label('Type')
                    ->options([
                        'lot' => 'Lot',
                        'animal' => 'Animal individuel',
                    ]),

                Filter::make('date_distribution')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('date_distribution', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('date_distribution', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_distribution', 'desc')
            ->actions([
                ViewAction::make()
                    ->tooltip('Voir les détails'),

                EditAction::make()
                    ->tooltip('Modifier')
                    ->visible(fn ($record) => $record->created_at->diffInHours() < 24),

                DeleteAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer cette distribution ?')
                    ->modalDescription('Le stock du lot d\'aliment sera recalculé.'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucune distribution')
            ->emptyStateDescription('Enregistrez la première distribution d\'aliment.')
            ->emptyStateIcon('heroicon-o-truck')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Nouvelle distribution'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvelle Distribution')
                    ->icon('heroicon-o-plus'),
            ]);
    }
}
