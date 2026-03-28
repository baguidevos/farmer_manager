<?php

namespace App\Filament\Resources\Deces\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DecesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 TextColumn::make('date_deces')
                    ->label('Date du décès')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('animal.numero_identification')
                    ->label('Animal')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->animal?->nom)
                    ->url(fn ($record) => AnimalResource::getUrl('view', ['record' => $record->animal])),

                TextColumn::make('cause')
                    ->label('Cause')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'maladie_infectieuse' => 'danger',
                        'digestif' => 'warning',
                        'respiratoire' => 'warning',
                        'predation' => 'danger',
                        'accident' => 'warning',
                        'indeterminee' => 'gray',
                        'autre' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'maladie_infectieuse' => '🦠 Maladie infectieuse',
                        'digestif' => '🤢 Digestif',
                        'respiratoire' => '🫁 Respiratoire',
                        'predation' => '🐺 Prédation',
                        'accident' => '⚠️ Accident',
                        'indeterminee' => '❓ Indéterminée',
                        'autre' => '📦 Autre',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('animal.espece')
                    ->label('Espèce')
                    ->badge()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('cout_eur')
                    ->label('Coût vétérinaire')
                    ->money('EUR')
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('prelevement_demande')
                    ->label('Prélèvement')
                    ->boolean()
                    ->trueColor('warning')
                    ->falseColor('success')
                    ->toggleable(),

                TextColumn::make('enregistrePar.prenom')
                    ->label('Enregistré par')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Enregistré le')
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

                SelectFilter::make('cause')
                    ->label('Cause du décès')
                    ->options([
                        'maladie_infectieuse' => 'Maladie infectieuse',
                        'digestif' => 'Problème digestif',
                        'respiratoire' => 'Problème respiratoire',
                        'predation' => 'Prédation',
                        'accident' => 'Accident',
                        'indeterminee' => 'Indéterminée',
                        'autre' => 'Autre',
                    ]),

                Filter::make('date_deces')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('date_deces', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('date_deces', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_deces', 'desc')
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
                    ->modalHeading('Supprimer cet enregistrement ?')
                    ->modalDescription('L\'animal restera archivé. Seul l\'enregistrement du décès sera supprimé.'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucun décès enregistré')
            ->emptyStateDescription('Aucun décès n\'a été enregistré dans votre exploitation.')
            ->emptyStateIcon('heroicon-o-x-circle')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Enregistrer un décès'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nouveau Décès')
                    ->icon('heroicon-o-plus'),
            ]);
    }
}
