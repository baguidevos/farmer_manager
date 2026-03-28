<?php

namespace App\Filament\Resources\Naissances\Tables;

use App\Filament\Resources\Animals\AnimalResource;
use App\Models\Animal;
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
        // Création automatique de la fiche animal
        $animal = new Animal();
        $animal->mere_id = $naissance->mere_id;
        $animal->pere_id = $naissance->pere_id;
        $animal->date_naissance = $naissance->date_naissance;
        $animal->poids_actuel_kg = $naissance->poids_naissance_kg;
        $animal->sexe = $naissance->sexe;
        $animal->espece = $naissance->mere->espece;
        $animal->etat_sante = match ($naissance->etat_sante_naissance) {
            5, 4 => 'bon',
            3 => 'correct',
            2 => 'faible',
            1 => 'malade',
            default => 'bon',
        };
        $animal->save();

        $naissance->petit_id = $animal->id;
        $naissance->save();
    }
}
