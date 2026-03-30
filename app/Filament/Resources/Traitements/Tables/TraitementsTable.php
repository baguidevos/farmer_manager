<?php

namespace App\Filament\Resources\Traitements\Tables;

use App\Models\Traitement;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TraitementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('animal.numero_identification')
                    ->searchable()
                    ->sortable()
                    ->label('Animal'),
                TextColumn::make('animal.numero_identification_uuid')
                    ->searchable()
                    ->sortable()
                    ->label('Identification'),

                TextColumn::make('medicament')
                    ->searchable()
                    ->label('Médicament'),

                TextColumn::make('date_debut')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Début'),

                TextColumn::make('date_fin')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Fin Traitement'),

                IconColumn::make('delai_actif')
                    ->boolean()
                    ->getStateUsing(fn (Traitement $record): bool => 
                        $record->fin_attente_viande >= now() || $record->fin_attente_lait >= now()
                    )
                    ->label('Délai Actif')
                    ->tooltip('Délai d\'attente en cours'),

                TextColumn::make('cout_eur')
                    ->money('XOF')
                    ->label('Coût'),
            ])
            ->filters([
                SelectFilter::make('animal')
                    ->relationship('animal', 'numero_identification'),
                TernaryFilter::make('delai_actif')
                    ->label('Délai d\'attente actif')
                    ->queries(
                        true: fn (Builder $query) => $query->where('fin_attente_viande', '>=', now())->orWhere('fin_attente_lait', '>=', now()),
                        false: fn (Builder $query) => $query->where('fin_attente_viande', '<', now())->where('fin_attente_lait', '<', now()),
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
