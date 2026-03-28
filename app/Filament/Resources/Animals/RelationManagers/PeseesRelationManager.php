<?php

namespace App\Filament\Resources\AnimauxResource\RelationManagers;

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
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class PeseesRelationManager extends RelationManager
{
    protected static string $relationship = 'pesees';

    protected static ?string $title = 'Historique des Pesées';

    protected static \BackedEnum|string|null $icon = 'heroicon-o-scale';

    public function form(Schema $schema): Schema
    {
        return $schema
        ->components(
            [
               TextInput::make('poids_kg')
                    ->label('Poids (kg)')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(9999.99)
                    ->step(0.01)
                    ->suffix('kg')
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set, Get $get, ?float $state) => 
                        self::calculateGMQ($set, $get, $state)
                    ),

               DateTimePicker::make('date_pesee')
                    ->label('Date et heure')
                    ->required()
                    ->default(now())
                    ->maxDate(now())
                    ->native(false),

               Select::make('methode')
                    ->label('Méthode de pesée')
                    ->options([
                        'balance' => '⚖️ Balance électronique',
                        'ruban' => '📏 Ruban barymétrique',
                        'estimation' => '👁️ Estimation visuelle',
                    ])
                    ->default('balance'),

               TextInput::make('note_gmq')
                    ->label('GMQ calculé')
                    ->numeric()
                    ->minValue(-9.999)
                    ->maxValue(9.999)
                    ->step(0.001)
                    ->suffix('kg/j')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Calculé automatiquement'),

               Textarea::make('notes')
                    ->label('Notes / Observations')
                    ->maxLength(1000)
                    ->rows(3)
                    ->columnSpanFull(),
            ]
        );
    }

    public function table(Table $table): Table
    {
        return $table
        ->recordTitleAttribute('poids_kg')
            ->columns([
                TextColumn
                ::make('date_pesee')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('poids_kg')
                    ->label('Poids')
                    ->numeric()
                    ->suffix(' kg')
                    ->sortable()
                    ->color(fn ($record) => 
                        $record->animal?->poids_actuel_kg && $record->poids_kg > $record->animal->poids_actuel_kg
                            ? 'success' : 'primary'
                    ),

                TextColumn::make('note_gmq')
                    ->label('GMQ')
                    ->numeric()
                    ->suffix(' kg/j')
                    ->sortable()
                    ->color(fn (float $state): string => 
                        $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')
                    ),

                TextColumn::make('methode')
                    ->label('Méthode')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'balance' => 'success',
                        'ruban' => 'primary',
                        'estimation' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'balance' => '⚖️ Balance',
                        'ruban' => '📏 Ruban',
                        'estimation' => '👁️ Estimation',
                        default => $state,
                    }),

                TextColumn::make('enregistrePar.prenom')
                    ->label('Enregistré par')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('date_pesee')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('date_pesee', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('date_pesee', '<=', $date));
                    }),

                SelectFilter::make('methode')
                    ->label('Méthode')
                    ->options([
                        'balance' => 'Balance',
                        'ruban' => 'Ruban',
                        'estimation' => 'Estimation',
                    ]),
            ])
            ->filtersFormColumns(2)
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvelle Pesée')
                    ->icon('heroicon-o-plus'),
            ])
            ->actions([
                EditAction::make(),

                ViewAction::make(),

                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('date_pesee', 'desc')
            ->paginated([10, 25, 50]);
    }

    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function calculateGMQ(Set $set, Get $get, ?float $poids): void
    {
        $datePesee = $get('date_pesee');
        
        if (!$datePesee || !$poids) return;

        // Récupérer la pesée précédente
        $ownerRecord = $get('ownerRecord');
        if (!$ownerRecord) return;

        $lastPesee = \App\Models\Pesee::where('animal_id', $ownerRecord->getKey())
            ->where('date_pesee', '<', $datePesee)
            ->orderBy('date_pesee', 'desc')
            ->first();

        if ($lastPesee) {
            $daysDiff = max(1, (strtotime($datePesee) - strtotime($lastPesee->date_pesee)) / 86400);
            $weightDiff = $poids - $lastPesee->poids_kg;
            $gmq = round($weightDiff / $daysDiff, 3);
            $set('note_gmq', $gmq);
        }
    ;
    }
}
