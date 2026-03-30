<?php

namespace App\Filament\Resources\LotAliments\Tables;

use App\Filament\Resources\Distributions\DistributionResource;
use App\Filament\Resources\Formules\FormuleResource;
use App\Models\LotAliment;
use App\Models\MouvementStock;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LotAlimentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label('Référence')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Référence copiée'),

                Tables\Columns\TextColumn::make('formule.nom')
                    ->label('Formule')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->formule?->espece_cible)
                    ->url(fn($record) => FormuleResource::getUrl('view', ['record' => $record->formule])),

                Tables\Columns\TextColumn::make('quantite_preparee_kg')
                    ->label('Préparé')
                    ->numeric()
                    ->suffix(' kg')
                    ->sortable(),

                Tables\Columns\TextColumn::make('quantite_restante_kg')
                    ->label('Restant')
                    ->numeric()
                    ->suffix(' kg')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->quantite_restante_kg < 50 ? 'danger' : 'success'
                    ),

                Tables\Columns\TextColumn::make('taux_consommation')
                    ->label('Consommation')
                    ->getStateUsing(
                        fn($record) =>
                        $record->quantite_preparee_kg > 0
                        ? round((($record->quantite_preparee_kg - $record->quantite_restante_kg) / $record->quantite_preparee_kg) * 100, 1) . '%'
                        : '0%'
                    )
                    ->toggleable(),

                Tables\Columns\TextColumn::make('date_preparation')
                    ->label('Date préparation')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('emplacement')
                    ->label('Emplacement')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('cout_total_eur')
                    ->label('Coût total')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('preparePar.prenom')
                    ->label('Préparé par')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('formule_id')
                    ->label('Formule')
                    ->relationship('formule', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('emplacement')
                    ->label('Emplacement')
                    ->options([
                        'Silo A' => 'Silo A',
                        'Silo B' => 'Silo B',
                        'Silo C' => 'Silo C',
                        'Entrepôt 1' => 'Entrepôt 1',
                        'Entrepôt 2' => 'Entrepôt 2',
                        'Mangeoire' => 'Mangeoire',
                    ]),

                TernaryFilter::make('stock_epuise')
                    ->label('Stock')
                    ->trueLabel('Épuisés uniquement')
                    ->falseLabel('Avec stock uniquement'),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('date_preparation', 'desc')
            ->actions([
                ViewAction::make()
                    ->tooltip('Voir les détails'),

                EditAction::make()
                    ->tooltip('Modifier')
                    ->visible(fn($record) => $record->quantite_restante_kg == $record->quantite_preparee_kg),

                Action::make('distribuer')
                    ->label('Distribuer')
                    ->icon('heroicon-o-truck')
                    ->color('success')
                    ->visible(fn($record) => $record->quantite_restante_kg > 0)
                    ->url(fn($record) => DistributionResource::getUrl('create', ['lot_aliment_id' => $record->id])),

                Action::make('ajuster_stock')
                    ->label('Ajuster stock')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->form([
                        Forms\Components\TextInput::make('quantite_restante_kg')
                            ->label('Nouveau stock restant (kg)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue($record?->quantite_preparee_kg ?? 0)
                            ->required(),
                        Forms\Components\Textarea::make('motif')
                            ->label('Motif de l\'ajustement')
                            ->rows(2)
                            ->required(),
                    ])
                    ->action(fn($record, $data) => self::ajusterStock($record, $data)),

                DeleteAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->visible(fn($record) => $record->quantite_restante_kg == $record->quantite_preparee_kg)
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
            ->emptyStateHeading('Aucun lot d\'aliment')
            ->emptyStateDescription('Préparez votre premier lot d\'aliment à partir d\'une formule.')
            ->emptyStateIcon('heroicon-o-circle-stack')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Préparer un lot'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Préparer Aliment')
                    ->icon('heroicon-o-plus'),
            ]);
    }

    protected static function ajusterStock($record, $data): void
    {
        $ancienStock = $record->quantite_restante_kg;
        $nouveauStock = $data['quantite_restante_kg'];
        $difference = $nouveauStock - $ancienStock;

        $record->quantite_restante_kg = $nouveauStock;
        $record->save();

        // Créer un mouvement stock pour traçabilité
        MouvementStock::create([
            'matiere_id' => null, // Lot aliment
            'type' => $difference > 0 ? 'entree' : 'sortie',
            'quantite' => abs($difference),
            'motif' => $data['motif'],
            'lot_aliment_id' => $record->id,
            'enregistre_par' => auth()->id(),
        ]);
    }

}
