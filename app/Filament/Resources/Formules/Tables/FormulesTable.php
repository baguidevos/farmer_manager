<?php

namespace App\Filament\Resources\Formules\Tables;

use App\Filament\Resources\LotAliments\LotAlimentResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class FormulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')
                    ->label('Formule')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->categorie_animaux)
                    ->copyable()
                    ->copyMessage('Nom copié'),

                TextColumn::make('espece_cible')
                    ->label('Espèce')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'bovin' => 'primary',
                        'caprin' => 'success',
                        'ovin' => 'warning',
                        'volaille' => 'info',
                        'porcin' => 'danger',
                        'mixte' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'bovin' => '🐄 Bovin',
                        'caprin' => '🐐 Caprin',
                        'ovin' => '🐑 Ovin',
                        'volaille' => '🐔 Volaille',
                        'porcin' => '🐖 Porcin',
                        'mixte' => '🔄 Mixte',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('proteines_pct')
                    ->label('Protéines')
                    ->numeric()
                    ->suffix('%')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('energie_mj')
                    ->label('Énergie')
                    ->numeric()
                    ->suffix(' MJ')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('cout_kg_calcule')
                    ->label('Coût/kg')
                    ->money('EUR')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'archivee' => 'gray',
                        'brouillon' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'active' => '✅ Active',
                        'archivee' => '📦 Archivée',
                        'brouillon' => '📝 Brouillon',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('ingredients_count')
                    ->label('Ingrédients')
                    ->counts('ingredients')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Modifiée le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('exploitation_id')
                    ->label('Exploitation')
                    ->relationship('exploitation', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('espece_cible')
                    ->label('Espèce cible')
                    ->options([
                        'bovin' => 'Bovins',
                        'caprin' => 'Caprins',
                        'ovin' => 'Ovins',
                        'volaille' => 'Volailles',
                        'porcin' => 'Porcins',
                        'mixte' => 'Mixte',
                    ]),

                SelectFilter::make('categorie_animaux')
                    ->label('Catégorie')
                    ->options([
                        'croissance' => 'Croissance',
                        'engraissement' => 'Engraissement',
                        'lactation' => 'Lactation',
                        'reproduction' => 'Reproduction',
                        'entretien' => 'Entretien',
                        'démarrage' => 'Démarrage',
                    ]),

                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actives',
                        'archivee' => 'Archivées',
                        'brouillon' => 'Brouillons',
                    ]),

                TernaryFilter::make('formule_complete')
                    ->label('Formule complète')
                    ->trueLabel('100% uniquement')
                    ->falseLabel('Incomplètes'),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('nom', 'asc')
            ->actions([
                EditAction::make()
                    ->tooltip('Modifier la formule'),

                ViewAction::make()
                    ->tooltip('Voir les détails'),

                Action::make('dupliquer')
                    ->label('Dupliquer')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->action(fn($record) => self::dupliquerFormule($record)),

                Action::make('preparer')
                    ->label('Préparer')
                    ->icon('heroicon-o-circle-stack')
                    ->color('success')
                    ->url(fn($record) => LotAlimentResource::getUrl('create', ['formule_id' => $record->id])),

                DeleteAction::make()
                    ->label('Archiver')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Archiver cette formule ?')
                    ->modalDescription('Les lots d\'aliment déjà préparés ne seront pas affectés.'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archiver la sélection')
                        ->color('warning')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucune formule alimentaire')
            ->emptyStateDescription('Créez votre première formule pour composer des aliments personnalisés.')
            ->emptyStateIcon('heroicon-o-beaker')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Créer une formule'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvelle Formule')
                    ->icon('heroicon-o-plus'),
            ]);
    }


    protected static function dupliquerFormule($record): void
    {
        $nouvelle = $record->replicate();
        $nouvelle->nom = $record->nom . ' (Copie)';
        $nouvelle->statut = 'brouillon';
        $nouvelle->version = 1;
        $nouvelle->formule_parent_id = $record->id;
        $nouvelle->save();

        // Dupliquer les ingrédients
        foreach ($record->ingredients as $ingredient) {
            $ingredient->replicate()->formule_id = $nouvelle->id;
            $ingredient->save();
        }
    }
}
