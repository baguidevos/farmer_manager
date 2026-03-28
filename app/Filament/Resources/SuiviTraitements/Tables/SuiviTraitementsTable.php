<?php

namespace App\Filament\Resources\SuiviTraitements\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use App\Filament\Resources\AnimauxResource;
use App\Filament\Resources\EvenementSantes\EvenementSanteResource;
use App\Filament\Resources\EvenementsSanteResource;
use App\Filament\Resources\SuiviTraitements\SuiviTraitementResource;
use App\Models\SuiviTraitement;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SuiviTraitementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date_suivi')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('traitement.animal.numero_identification')
                    ->label('Animal')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->traitement?->animal?->nom)
                    ->url(fn($record) => AnimalResource::getUrl('view', ['record' => $record->traitement?->animal])),

                TextColumn::make('traitement.medicament')
                    ->label('Médicament')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->traitement?->dosage),

                IconColumn::make('administre')
                    ->label('Administré')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->sortable(),

                TextColumn::make('traitement.date_debut')
                    ->label('Début')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('traitement.date_fin')
                    ->label('Fin')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('administrePar.prenom')
                    ->label('Administré par')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('note')
                    ->label('Observations')
                    ->limit(30)
                    ->tooltip(fn($record) => $record->note)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('traitement_id')
                    ->label('Traitement')
                    ->relationship('traitement', 'medicament')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('administre')
                    ->label('Statut')
                    ->options([
                        1 => 'Administré',
                        0 => 'Non administré',
                    ]),

                Filter::make('date_suivi')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('date_suivi', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('date_suivi', '<=', $date));
                    }),

                // SelectFilter::make('en_cours')
                //     ->label('Traitements')
                //     ->options([
                //         1 => 'En cours uniquement',
                //         0 => 'Terminés uniquement',
                //     ])
                //     ->query(function (Builder $query, array $data): Builder {
                //         return $query
                //             ->when(
                //                 $data['en_cours'] === '1',
                //                 fn($q) =>
                //                 $q->whereHas(
                //                     'traitement',
                //                     fn($qt) =>
                //                     $qt->whereDate('date_fin', '>=', now())
                //                 )
                //             )
                //             ->when(
                //                 $data['en_cours'] === '0',
                //                 fn($q) =>
                //                 $q->whereHas(
                //                     'traitement',
                //                     fn($qt) =>
                //                     $qt->whereDate('date_fin', '<', now())
                //                 )
                //             );
                //     }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_suivi', 'desc')
            ->actions([
                EditAction::make()
                    ->tooltip('Modifier')
                    ->visible(fn($record) => $record->date_suivi->eq(today())),

                ViewAction::make()
                    ->tooltip('Voir les détails'),

                Action::make('marquer_fait')
                    ->label('Marquer comme fait')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn($record) => !$record->administre && $record->date_suivi->eq(today()))
                    ->requiresConfirmation()
                    ->action(fn($record) => self::marquerAdministre($record)),

                Action::make('manquant')
                    ->label('Marquer comme manquant')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn($record) => $record->administre && $record->date_suivi->eq(today()))
                    ->requiresConfirmation()
                    ->action(fn($record) => self::marquerManquant($record)),

                DeleteBulkAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Action::make('marquer_administre')
                        ->label('Marquer comme administré')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn($records) => self::marquerAdministreBulk($records)),

                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucun suivi de traitement')
            ->emptyStateDescription('Les suivis sont créés automatiquement pour les traitements en cours.')
            ->emptyStateIcon('heroicon-o-clipboard-document-check')
            ->emptyStateActions([
                Action::make('voir_traitements')
                    ->label('Voir les traitements')
                    ->url(EvenementSanteResource::getUrl('index')),
            ])
            ->headerActions([
                Action::make('generer_suivis')
                    ->label('Générer les suivis du jour')
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->action(fn() => self::genererSuivisJour()),
            ])
            ->poll('60s');
    }

    protected static function marquerAdministre($record): void
    {
        $record->administre = true;
        $record->administre_par = auth()->id();
        $record->save();
    }

    protected static function marquerManquant($record): void
    {
        $record->administre = false;
        $record->note = ($record->note ?? '') . "\n[ " . now()->format('d/m/Y H:i') . " ] Dose manquée signalée.";
        $record->save();
    }

    protected static function marquerAdministreBulk($records): void
    {
        foreach ($records as $record) {
            self::marquerAdministre($record);
        }
    }

    protected static function genererSuivisJour(): void
    {
        $traitementsEnCours = \App\Models\Traitement::whereDate('date_debut', '<=', now())
            ->whereDate('date_fin', '>=', now())
            ->get();

        $count = 0;
        foreach ($traitementsEnCours as $traitement) {
            $suivi = SuiviTraitement::firstOrCreate(
                [
                    'traitement_id' => $traitement->id,
                    'date_suivi' => today(),
                ],
                [
                    'administre' => false,
                    'administre_par' => null,
                ]
            );

            if ($suivi->wasRecentlyCreated) {
                $count++;
            }
        }

        if ($count > 0) {
            session()->flash('success', "{$count} suivi(s) généré(s) pour aujourd'hui.");
        } else {
            session()->flash('info', 'Aucun nouveau suivi à générer.');
        }
    }
}
