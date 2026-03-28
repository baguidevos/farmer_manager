<?php

namespace App\Filament\Resources\AnimauxResource\RelationManagers;

use App\Filament\Resources\LotAliments\LotAlimentResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class DistributionsRelationManager extends RelationManager
{
    protected static string $relationship = 'distributions';

      protected static ?string $title = 'Historique Alimentaire';

    protected static \BackedEnum|string|null $icon = 'heroicon-o-circle-stack';

    public function form(Schema $schema): Schema
    {
        return $schema
        ->components(
            [
                Select::make('lot_aliment_id')
                    ->label('Lot d\'aliment')
                    ->relationship('lotAliment', 'reference', fn ($query) => 
                        $query->where('quantite_restante_kg', '>', 0)
                    )
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn ($record) => 
                        "{$record->reference} - {$record->quantite_restante_kg} kg restants"
                    )
                    ->required()
                    ->live(),

                DateTimePicker::make('date_distribution')
                    ->label('Date et heure')
                    ->required()
                    ->default(now())
                    ->maxDate(now())
                    ->native(false),

                TextInput::make('quantite_kg')
                    ->label('Quantité distribuée (kg)')
                    ->numeric()
                    ->minValue(0.1)
                    ->maxValue(1000)
                    ->step(0.1)
                    ->suffix('kg')
                    ->required(),

                TextInput::make('observateur')
                    ->label('Observateur')
                    ->maxLength(200)
                    ->default(fn () => auth()->user()?->prenom . ' ' . auth()->user()?->nom),

                Textarea::make('notes')
                    ->label('Notes / Observations')
                    ->maxLength(2000)
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('Appétit, comportement, refus...'),
            ]
        );
    }

    public function table(Table $table): Table
    {
        return $table
        ->recordTitleAttribute('lotAliment.reference')
            ->columns([
                TextColumn::make('date_distribution')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('lotAliment.reference')
                    ->label('Lot Aliment')
                    ->searchable()
                    ->sortable()
                    ->fontMono()
                    ->url(fn ($record) => LotAlimentResource::getUrl('view', ['record' => $record->lotAliment])),

                TextColumn::make('lotAliment.formule.nom')
                    ->label('Formule')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('quantite_kg')
                    ->label('Quantité')
                    ->numeric()
                    ->suffix(' kg')
                    ->sortable()
                    ->color('primary'),

                TextColumn::make('observateur')
                    ->label('Observateur')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('notes')
                    ->label('Notes')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->notes)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('date_distribution')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('date_distribution', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('date_distribution', '<=', $date));
                    }),

                SelectFilter::make('lot_aliment_id')
                    ->label('Lot d\'aliment')
                    ->relationship('lotAliment', 'reference')
                    ->searchable()
                    ->preload(),
            ])
            ->filtersFormColumns(2)
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvelle Distribution')
                    ->icon('heroicon-o-plus'),
            ])
            ->actions([
                ViewAction::make(),

                EditAction::make()
                    ->visible(fn ($record) => $record->created_at->diffInHours() < 24),

                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('date_distribution', 'desc')
            ->paginated([10, 25, 50]);;
    }
}
