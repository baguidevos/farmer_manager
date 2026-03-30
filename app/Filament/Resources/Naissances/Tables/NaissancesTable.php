<?php

namespace App\Filament\Resources\Naissances\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use App\Models\Animal;
use App\Models\Naissance;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class NaissancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date_naissance')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('mere.numero_identification')
                    ->label('Mère')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->mere?->nom)
                    ->url(fn($record) => AnimalResource::getUrl('view', ['record' => $record->mere])),

                TextColumn::make('petit.numero_identification')
                    ->label('Petit')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->petit?->nom)
                    ->url(fn($record) => $record->petit ? AnimalResource::getUrl('view', ['record' => $record->petit]) : null)
                    ->placeholder('Non créé'),

                TextColumn::make('sexe')
                    ->label('Sexe')
                    ->badge()
                    ->color(fn(string $state): string => $state === 'M' ? 'blue' : 'pink')
                    ->formatStateUsing(fn(string $state): string => $state === 'M' ? '♂️ M' : '♀️ F')
                    ->sortable(),

                TextColumn::make('poids_naissance_kg')
                    ->label('Poids naissance')
                    ->numeric()
                    ->suffix(' kg')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('etat_sante_naissance')
                    ->label('Santé')
                    ->badge()
                    ->color(fn(int $state): string => match ($state) {
                        5 => 'success',
                        4 => 'success',
                        3 => 'primary',
                        2 => 'warning',
                        1 => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(int $state): string => match ($state) {
                        5 => '✅ Excellent',
                        4 => '👌 Bon',
                        3 => '👌 Normal',
                        2 => '⚠️ Faible',
                        1 => '🚨 Critique',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('type_mise_bas')
                    ->label('Type')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'simple' => '🐄 Simple',
                        'double' => '👯 Double',
                        'triple' => '👶 Triple',
                        'multiple' => '🍼 Multiple',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('numero_portee')
                    ->label('Portée')
                    ->badge()
                    ->color('gray')
                    ->copyable()
                    ->copyMessage('Numéro de portée copié')
                    ->tooltip('Cliquez pour copier le numéro de portée')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('autres_petits_portee')
                    ->label('Fratrie')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(
                        fn($record): string =>
                        $record->numero_portee
                        ? '+' . Naissance::where('numero_portee', $record->numero_portee)->where('id', '!=', $record->id)->count()
                        : '0'
                    )
                    ->tooltip(
                        fn($record) => $record->numero_portee
                        ? 'Nombre de petits dans la même portée (hors cet animal)'
                        : 'Pas de portée multiple'
                    )
                    ->toggleable(),

                IconColumn::make('assistance_requise')
                    ->label('Assistance')
                    ->boolean()
                    ->trueColor('warning')
                    ->falseColor('success')
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-check-circle')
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
                SelectFilter::make('mere_id')
                    ->label('Mère')
                    ->relationship('mere', 'numero_identification')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('sexe')
                    ->label('Sexe')
                    ->options([
                        'M' => 'Mâles',
                        'F' => 'Femelles',
                    ]),

                SelectFilter::make('type_mise_bas')
                    ->label('Type de mise-bas')
                    ->options([
                        'simple' => 'Simple',
                        'double' => 'Double',
                        'triple' => 'Triple',
                        'multiple' => 'Multiple',
                    ]),

                SelectFilter::make('etat_sante_naissance')
                    ->label('État de santé')
                    ->options([
                        5 => 'Excellent',
                        4 => 'Bon',
                        3 => 'Normal',
                        2 => 'Faible',
                        1 => 'Critique',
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

                Filter::make('naissances_multiples')
                    ->label('Naissances multiples')
                    ->query(
                        fn(Builder $query): Builder =>
                        $query->where('type_mise_bas', '!=', 'simple')
                    ),

                Filter::make('numero_portee')
                    ->label('Numéro de portée')
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['query'],
                            fn($q, $portee) => $q->where('numero_portee', $portee)
                        );
                    })
                    ->indicator('Numéro de portée'),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_naissance', 'desc')
            ->actions([
                EditAction::make()
                    ->tooltip('Modifier'),

                ViewAction::make()
                    ->tooltip('Voir les détails'),

                Action::make('creer_animal')
                    ->label('Créer fiche animal')
                    ->icon(Heroicon::Bolt)
                    ->color('success')
                    ->visible(fn($record) => $record->petit_id === null)
                    ->requiresConfirmation()
                    ->action(fn($record) => self::creerAnimal($record)),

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
            ->emptyStateHeading('Aucune naissance enregistrée')
            ->emptyStateDescription('Enregistrez la première naissance de votre cheptel.')
            ->emptyStateIcon('heroicon-o-heart')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Enregistrer une naissance'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvelle Naissance')
                    ->icon('heroicon-o-plus'),
            ]);
    }


    protected static function creerAnimal($naissance): void
    {
        // Récupérer tous les petits de la même portée
        $naissancesPortee = Naissance::where('numero_portee', $naissance->numero_portee)
            ->where('petit_id', null) // Seulement ceux sans fiche animal
            ->get();

        // Si aucune autre naissance sans fiche, utiliser la naissance actuelle
        if ($naissancesPortee->isEmpty()) {
            $naissancesPortee = collect([$naissance]);
        }

        foreach ($naissancesPortee as $n) {
            $animal = new Animal();
            $animal->exploitation_id = $n->exploitation_id;
            $animal->mere_id = $n->mere_id;
            $animal->pere_id = $n->pere_id;
            $animal->date_naissance = $n->date_naissance;
            $animal->poids_actuel_kg = $n->poids_naissance_kg;
            $animal->sexe = $n->sexe;
            $animal->espece = $n->mere->espece;
            $animal->etat_sante = match ($n->etat_sante_naissance) {
                5, 4 => 'bon',
                3 => 'correct',
                2 => 'faible',
                1 => 'malade',
                0 => 'decede',
                default => 'bon',
            };
            $animal->save();

            $n->petit_id = $animal->id;
            $n->save();
        }
    }
}
