<?php

namespace App\Filament\Resources\Vaccinations\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use App\Filament\Resources\AnimauxResource;
use App\Filament\Resources\Vaccinations\VaccinationResource;
use App\Models\Vaccination;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VaccinationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date_vaccination')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('animal.numero_identification')
                    ->label('Animal')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->animal?->nom)
                    ->url(fn($record) => AnimalResource::getUrl('view', ['record' => $record->animal])),

                TextColumn::make('maladie_ciblee')
                    ->label('Maladie')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                TextColumn::make('vaccin')
                    ->label('Vaccin')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->lot_vaccin),

                TextColumn::make('dose_ml')
                    ->label('Dose')
                    ->numeric()
                    ->suffix(' ml')
                    ->toggleable(),

                TextColumn::make('voie')
                    ->label('Voie')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'injectable_sc' => '💉 SC',
                        'injectable_im' => '💉 IM',
                        'orale' => '👄 Orale',
                        'nasale' => '👃 Nasale',
                        'intradermique' => '🔬 Intradermique',
                        default => $state,
                    })
                    ->toggleable(),

                TextColumn::make('date_rappel_prevu')
                    ->label('Rappel prévu')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->date_rappel_prevu && $record->date_rappel_prevu < now() && !$record->rappel_effectue
                        ? 'danger' : 'success'
                    )
                    ->toggleable(),

                IconColumn::make('rappel_effectue')
                    ->label('Rappel fait')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->toggleable(),

                TextColumn::make('fin_attente')
                    ->label('Fin attente')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record?->fin_attente && $record->fin_attente > now() ? 'warning' : 'success'
                    )
                    ->toggleable(),

                TextColumn::make('cout_eur')
                    ->label('Coût')
                    ->money('EUR')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('administrePar.prenom')
                    ->label('Administré par')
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

                SelectFilter::make('maladie_ciblee')
                    ->label('Maladie ciblée')
                    ->options([
                        'Clostridioses' => 'Clostridioses',
                        'Pasteurellose' => 'Pasteurellose',
                        'Rage' => 'Rage',
                        'Fièvre aphteuse' => 'Fièvre aphteuse',
                        'IBR' => 'IBR',
                        'BVD' => 'BVD',
                        'Paratuberculose' => 'Paratuberculose',
                        'Leptospirose' => 'Leptospirose',
                    ]),

                SelectFilter::make('vaccin')
                    ->label('Vaccin')
                    ->options(fn() => Vaccination::query()->distinct()->pluck('vaccin')->filter()->mapWithKeys(fn($v) => [$v => $v])->toArray()),

                Filter::make('rappel_a_faire')
                    ->label('Rappels')
                    ->query(
                        fn(Builder $query) =>
                        $query->whereNotNull('date_rappel_prevu')
                            ->where('date_rappel_prevu', '<=', now())
                            ->where('rappel_effectue', false)
                    ),

                Filter::make('attente_en_cours')
                    ->label('Délai d\'attente')
                    ->query(
                        fn(Builder $query) =>
                        $query->whereRaw('date_vaccination + INTERVAL "1 day" * delai_attente_jours >= CURRENT_DATE')
                    ),

                Filter::make('date_vaccination')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('date_vaccination', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('date_vaccination', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_vaccination', 'desc')
            ->actions([
                EditAction::make()
                    ->tooltip('Modifier'),

                ViewAction::make()
                    ->tooltip('Voir les détails'),

                Action::make('rappel')
                    ->label('Effectuer rappel')
                    ->icon('heroicon-o-syringe')
                    ->color('success')
                    ->visible(
                        fn($record) =>
                        $record->date_rappel_prevu && $record->date_rappel_prevu <= now() && !$record->rappel_effectue
                    )
                    ->requiresConfirmation()
                    ->action(fn($record) => self::effectuerRappel($record)),

                Action::make('certificat')
                    ->label('Certificat')
                    ->icon('heroicon-o-document-text')
                    ->color('primary')
                    ->url(fn($record) => route('vaccinations.certificate', $record))
                    ,

                DeleteBulkAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Action::make('effectuer_rappels')
                        ->label('Effectuer les rappels sélectionnés')
                        ->icon(Heroicon::Bolt)
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn($records) => self::effectuerRappelsBulk($records)),

                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucune vaccination enregistrée')
            ->emptyStateDescription('Enregistrez la première vaccination de votre cheptel.')
            ->emptyStateIcon(Heroicon::Bolt)
            ->emptyStateActions([
                \Filament\Actions\CreateAction::make()
                    ->label('Nouvelle vaccination'),
            ])
            ->headerActions([
                \Filament\Actions\CreateAction::make()
                    ->label('Nouvelle Vaccination')
                    ->icon('heroicon-o-plus'),

                Action::make('planning')
                    ->label('Planning Rappels')
                    ->icon('heroicon-o-calendar')
                    ->color('warning')
                    ->url(VaccinationResource::getUrl('index', ['tableFilters' => ['rappel_a_faire' => '1']])),
            ]);
    }

    protected static function effectuerRappel($record): void
    {
        $record->rappel_effectue = true;
        $record->save();
    }

    protected static function effectuerRappelsBulk($records): void
    {
        foreach ($records as $record) {
            self::effectuerRappel($record);
        }
    }
}
