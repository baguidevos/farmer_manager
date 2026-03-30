<?php

namespace App\Filament\Resources\EvenementSantes\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use App\Filament\Resources\SuiviTraitements\SuiviTraitementResource;
use Filament\Actions\Action;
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
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EvenementSantesTable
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

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'maladie' => 'danger',
                        'soin_curatif' => 'warning',
                        'soin_preventif' => 'primary',
                        'vaccination' => 'success',
                        'vermifuge' => 'info',
                        'chirurgie' => 'danger',
                        'controle' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'maladie' => '🏥 Maladie',
                        'soin_curatif' => '💉 Soin Curatif',
                        'soin_preventif' => '🛡️ Préventif',
                        'vaccination' => '💉 Vaccination',
                        'vermifuge' => '🪱 Vermifuge',
                        'chirurgie' => '🔪 Chirurgie',
                        'controle' => '📋 Contrôle',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ouvert' => 'danger',
                        'en_cours' => 'warning',
                        'resolu' => 'success',
                        'chronique' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'ouvert' => '🔴 Ouvert',
                        'en_cours' => '🟡 En cours',
                        'resolu' => '🟢 Résolu',
                        'chronique' => '⚫ Chronique',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('date_evenement')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('veterinaire')
                    ->label('Vétérinaire')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('cout_eur')
                    ->label('Coût')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('traitements_count')
                    ->label('Traitements')
                    ->counts('traitements')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('date_fin')
                    ->label('Date de fin')
                    ->dateTime('d/m/Y')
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

                SelectFilter::make('type')
                    ->label('Type d\'événement')
                    ->options([
                        'maladie' => 'Maladie',
                        'soin_curatif' => 'Soin Curatif',
                        'soin_preventif' => 'Soin Préventif',
                        'vaccination' => 'Vaccination',
                        'vermifuge' => 'Vermifuge',
                        'chirurgie' => 'Chirurgie',
                        'controle' => 'Contrôle',
                    ]),

                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'ouvert' => 'Ouvert',
                        'en_cours' => 'En cours',
                        'resolu' => 'Résolu',
                        'chronique' => 'Chronique',
                    ]),

                Filter::make('date_evenement')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('date_evenement', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('date_evenement', '<=', $date));
                    }),

                TernaryFilter::make('avec_traitements')
                    ->label('Avec traitements')
                    ->trueLabel('Avec traitements uniquement')
                    ->falseLabel('Sans traitements'),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_evenement', 'desc')
            ->actions([
                EditAction::make()
                    ->tooltip('Modifier'),

                ViewAction::make()
                    ->tooltip('Voir les détails'),

                Action::make('suivi')
                    ->label('Suivi traitement')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('primary')
                    ->visible(fn ($record) => $record->traitements()->count() > 0)
                    ->url(fn ($record) => SuiviTraitementResource::getUrl('index', ['tableFilters' => ['traitement_id' => $record->traitements()->first()?->id]])),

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
            ->emptyStateHeading('Aucun événement de santé')
            ->emptyStateDescription('Enregistrez le premier événement de santé pour un animal.')
            ->emptyStateIcon('heroicon-o-heart')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Nouvel événement'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvel événement')
                    ->icon('heroicon-o-plus'),
            ]);
    }
}
