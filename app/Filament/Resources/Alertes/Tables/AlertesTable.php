<?php

namespace App\Filament\Resources\Alertes\Tables;

use App\Filament\Resources\Alertes\AlerteResource;
use App\Models\Alerte;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AlertesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'stock_bas' => 'warning',
                        'animal_malade' => 'danger',
                        'fin_attente_medicament' => 'info',
                        'rappel_vaccination' => 'primary',
                        'gestation_prolongee' => 'warning',
                        'maintenance' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'stock_bas' => '📦 Stock bas',
                        'animal_malade' => '🏥 Animal malade',
                        'fin_attente_medicament' => '💊 Fin attente',
                        'rappel_vaccination' => '💉 Rappel',
                        'gestation_prolongee' => '🤰 Gestation',
                        'maintenance' => '🔧 Maintenance',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('titre')
                    ->label('Titre')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn($record) => $record->titre),

                TextColumn::make('priorite')
                    ->label('Priorité')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'low' => 'gray',
                        'medium' => 'yellow',
                        'high' => 'orange',
                        'critical' => 'red',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'low' => '🟢 Basse',
                        'medium' => '🟡 Moyenne',
                        'high' => '🟠 Élevée',
                        'critical' => '🔴 Critique',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'danger',
                        'acknowledged' => 'warning',
                        'resolved' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'active' => '🔴 Active',
                        'acknowledged' => '🟡 Reconnue',
                        'resolved' => '🟢 Résolue',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('entite_type')
                    ->label('Entité')
                    ->badge()
                    ->color('info')
                    ->toggleable(),

                TextColumn::make('acknowledgedPar.prenom')
                    ->label('Reconnue par')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('resolved_at')
                    ->label('Résolue le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Type d\'alerte')
                    ->options([
                        'stock_bas' => 'Stock bas',
                        'animal_malade' => 'Animal malade',
                        'fin_attente_medicament' => 'Fin d\'attente médicament',
                        'rappel_vaccination' => 'Rappel vaccination',
                        'gestation_prolongee' => 'Gestation prolongée',
                        'maintenance' => 'Maintenance',
                    ]),

                SelectFilter::make('priorite')
                    ->label('Priorité')
                    ->options([
                        'low' => 'Basse',
                        'medium' => 'Moyenne',
                        'high' => 'Élevée',
                        'critical' => 'Critique',
                    ]),

                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actives',
                        'acknowledged' => 'Reconnues',
                        'resolved' => 'Résolues',
                    ]),

                TernaryFilter::make('non_lues')
                    ->label('Non lues')
                    ->trueLabel('Non lues uniquement')
                    ->falseLabel('Lues uniquement'),

                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('created_at', 'desc')
            ->actions([
                ViewAction::make()
                    ->tooltip('Voir les détails'),

                Action::make('acknowledger')
                    ->label('Reconnaître')
                    ->icon('heroicon-o-check')
                    ->color('warning')
                    ->visible(fn($record) => $record->statut === 'active')
                    ->requiresConfirmation()
                    ->action(fn($record) => self::acknowledger($record)),

                Action::make('resoudre')
                    ->label('Résoudre')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->statut !== 'resolved')
                    ->requiresConfirmation()
                    ->action(fn($record) => self::resoudre($record)),

                DeleteBulkAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->visible(fn($record) => $record->statut === 'resolved')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Action::make('acknowledger_selection')
                        ->label('Reconnaître la sélection')
                        ->icon('heroicon-o-check')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(fn($records) => self::acknowledgerBulk($records)),

                    Action::make('resoudre_selection')
                        ->label('Résoudre la sélection')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn($records) => self::resoudreBulk($records)),

                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucune alerte')
            ->emptyStateDescription('Toutes les alertes ont été traitées.')
            ->emptyStateIcon('heroicon-o-bell-alert')
            ->emptyStateActions([
                Action::make('creer_manuelle')
                    ->label('Créer une alerte manuelle')
                    ->url(AlerteResource::getUrl('create')),
            ])
            ->headerActions([
                Action::make('rafraichir')
                    ->label('Rafraîchir')
                    ->icon('heroicon-o-arrow-path')
                    ->color('gray')
                    ->action(fn() => null),
            ])
            ->poll('30s');
    }

    protected static function acknowledger($record): void
    {
        $record->statut = 'acknowledged';
        $record->acknowledged_at = now();
        $record->acknowledged_par = auth()->id();
        $record->save();
    }

    protected static function resoudre($record): void
    {
        $record->statut = 'resolved';
        $record->resolved_at = now();
        $record->save();
    }

    protected static function acknowledgerBulk($records): void
    {
        foreach ($records as $record) {
            self::acknowledger($record);
        }
    }

    protected static function resoudreBulk($records): void
    {
        foreach ($records as $record) {
            self::resoudre($record);
        }
    }
}
