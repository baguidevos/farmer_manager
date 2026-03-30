<?php

namespace App\Filament\Resources\Animals\Tables;

use App\Filament\Resources\EvenementSantes\EvenementSanteResource;
use App\Filament\Resources\Lots\LotResource;
use App\Filament\Resources\Naissances\NaissanceResource;
use App\Filament\Resources\Pesees\PeseeResource;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnimalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_identification')
                    ->label('ID')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('ID copié'),

                TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(
                        fn($record) =>
                        $record->nom ? "📛 {$record->nom}" : '—'
                    ),

                TextColumn::make('espece')
                    ->label('Espèce')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'bovin' => 'primary',
                        'caprin' => 'success',
                        'ovin' => 'warning',
                        'volaille' => 'info',
                        'porcin' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'bovin' => '🐄 Bovin',
                        'caprin' => '🐐 Caprin',
                        'ovin' => '🐑 Ovin',
                        'volaille' => '🐔 Volaille',
                        'porcin' => '🐖 Porcin',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('race')
                    ->label('Race')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sexe')
                    ->label('Sexe')
                    ->badge()
                    ->color(fn(string $state): string => $state === 'M' ? 'blue' : 'pink')
                    ->formatStateUsing(fn(string $state): string => $state === 'M' ? '♂️ M' : '♀️ F')
                    ->sortable(),

                TextColumn::make('lot.nom')
                    ->label('Lot')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->url(fn($record) => $record->lot ? LotResource::getUrl('edit', ['record' => $record->lot]) : null)
                    ->openUrlInNewTab(false),

                TextColumn::make('etat_sante')
                    ->label('Santé')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'bon' => 'success',
                        'correct' => 'primary',
                        'faible' => 'warning',
                        'malade' => 'danger',
                        'critique' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'bon' => '✅ Bon',
                        'correct' => '👌 Correct',
                        'faible' => '⚠️ Faible',
                        'malade' => '🏥 Malade',
                        'critique' => '🚨 Critique',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'actif' => 'success',
                        'vendu' => 'warning',
                        'abattu' => 'gray',
                        'decede' => 'danger',
                        'reforme' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'actif' => '✅ Actif',
                        'vendu' => '💰 Vendu',
                        'abattu' => '🔪 Abattu',
                        'decede' => '❌ Décédé',
                        'reforme' => '🔄 Réformé',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('poids_actuel_kg')
                    ->label('Poids')
                    ->numeric()
                    ->suffix(' kg')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('date_naissance')
                    ->label('Naissance')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('age')
                    ->label('Âge')
                    ->getStateUsing(
                        fn($record) =>
                        $record->date_naissance
                        ? now()->diff($record->date_naissance)->format('%y ans %m mois')
                        : '—'
                    )
                    ->sortable(
                        query: fn($query, string $direction) =>
                        $query->orderBy('date_naissance', $direction)
                    )
                    ->toggleable(),

                TextColumn::make('valeur_estimee_eur')
                    ->label('Valeur')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('exploitation_id')
                    ->label('Exploitation')
                    ->relationship('exploitation', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('espece')
                    ->label('Espèce')
                    ->options([
                        'bovin' => 'Bovins',
                        'caprin' => 'Caprins',
                        'ovin' => 'Ovins',
                        'volaille' => 'Volailles',
                        'porcin' => 'Porcins',
                    ]),

                SelectFilter::make('sexe')
                    ->label('Sexe')
                    ->options([
                        'M' => 'Mâles',
                        'F' => 'Femelles',
                    ]),

                SelectFilter::make('lot_id')
                    ->label('Lot')
                    ->relationship('lot', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('etat_sante')
                    ->label('État de santé')
                    ->options([
                        'bon' => 'Bon',
                        'correct' => 'Correct',
                        'faible' => 'Faible',
                        'malade' => 'Malade',
                        'critique' => 'Critique',
                    ]),

                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'actif' => 'Actif',
                        'vendu' => 'Vendu',
                        'abattu' => 'Abattu',
                        'decede' => 'Décédé',
                        'reforme' => 'Réformé',
                    ]),

                Filter::make('date_naissance')
                    ->form([
                        DatePicker::make('from')->label('Né à partir du'),
                        DatePicker::make('until')->label('Né jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('date_naissance', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('date_naissance', '<=', $date));
                    }),

                TernaryFilter::make('archived_at')
                    ->label('Archivés')
                    ->trueLabel('Archivés uniquement')
                    ->falseLabel('Actifs uniquement'),
            ])
            ->filtersFormColumns(3)
            ->defaultSort('numero_identification', 'asc')
            ->actions([
                ViewAction::make()
                    ->tooltip('Voir la fiche complète')
                    ->label('Fiche'),

                EditAction::make()
                    ->tooltip('Modifier'),

                Action::make('sante')
                    ->label('Soin')
                    ->icon('heroicon-o-heart')
                    ->color('danger')
                    ->url(fn($record) => EvenementSanteResource::getUrl('create', ['animal_id' => $record->id])),

                Action::make('pesee')
                    ->label('Pesée')
                    ->icon('heroicon-o-scale')
                    ->color('primary')
                    ->url(fn($record) => PeseeResource::getUrl('create', ['animal_id' => $record->id])),

                Action::make('transfert')
                    ->label('Transférer')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('info')
                    ->requiresConfirmation()
                    ->form([
                        Select::make('lot_id')
                            ->label('Lot de destination')
                            ->relationship('lot', 'nom')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Textarea::make('motif')
                            ->label('Motif du transfert')
                            ->rows(2),
                    ])
                    ->action(fn($record, $data) => self::transfertAnimal($record, $data)),

                DeleteAction::make()
                    ->tooltip('Archiver l\'animal')
                    ->label('Archiver')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Archiver cet animal ?')
                    ->modalDescription('Cette action utilise la suppression douce. L\'animal sera masqué mais pourra être restauré.'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archiver la sélection')
                        ->color('warning')
                        ->requiresConfirmation(),

                    BulkAction::make('transfert_massif')
                        ->label('Transférer la sélection')
                        ->icon('heroicon-o-arrow-right-circle')
                        ->form([
                            Select::make('lot_id')
                                ->label('Lot de destination')
                                ->relationship('lot', 'nom')
                                ->searchable()
                                ->preload()
                                ->required(),
                        ])
                        ->action(fn($records, $data) => self::transfertMassif($records, $data)),
                ]),
            ])
            ->emptyStateHeading('Aucun animal')
            ->emptyStateDescription('Commencez par ajouter votre premier animal ou enregistrer une naissance.')
            ->emptyStateIcon(Heroicon::PuzzlePiece)
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Ajouter un animal'),

                Action::make('naissance')
                    ->label('Enregistrer une naissance')
                    ->color('success')
                    ->icon('heroicon-o-heart')
                    ->url(NaissanceResource::getUrl('create')),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvel Animal')
                    ->icon('heroicon-o-plus'),

                Action::make('naissances')
                    ->label('Naissance')
                    ->icon('heroicon-o-heart')
                    ->color('success')
                    ->url(NaissanceResource::getUrl('create')),

                Action::make('lots')
                    ->label('Gérer les Lots')
                    ->icon('heroicon-o-rectangle-group')
                    ->color('gray')
                    ->url(LotResource::getUrl('index')),
            ]);
    }

    protected static function transfertAnimal($record, $data): void
    {
        $record->lot_id = $data['lot_id'];
        $record->save();

        // Créer un enregistrement de transfert
        \App\Models\TransfertLot::create([
            'animal_id' => $record->id,
            'lot_source_id' => $record->lot_id,
            'lot_destination_id' => $data['lot_id'],
            'motif' => $data['motif'] ?? null,
            'date_transfert' => now(),
            'enregistre_par' => auth()->id(),
        ]);
    }

    protected static function transfertMassif($records, $data): void
    {
        foreach ($records as $record) {
            $record->lot_id = $data['lot_id'];
            $record->save();
        }
    }
}
