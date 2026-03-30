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
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class EvenementsSanteRelationManager extends RelationManager
{
    protected static string $relationship = 'evenementsSante';
    protected static ?string $title = 'Historique de Santé';

    protected static \BackedEnum|string|null $icon = 'heroicon-o-heart';

    public function form(Schema $schema): Schema
    {
        return $schema->components(
            [
                Select::make('type')
                    ->label('Type d\'événement')
                    ->required()
                    ->options([
                        'maladie' => '🏥 Maladie',
                        'soin_curatif' => '💉 Soin Curatif',
                        'soin_preventif' => '🛡️ Soin Préventif',
                        'vaccination' => '💉 Vaccination',
                        'vermifuge' => '🪱 Vermifuge',
                        'chirurgie' => '🔪 Chirurgie',
                        'controle' => '📋 Contrôle de Routine',
                        'autre' => '📦 Autre',
                    ])
                    ->default('controle'),

                DateTimePicker::make('date_evenement')
                    ->label('Date et heure')
                    ->required()
                    ->default(now())
                    ->maxDate(now())
                    ->native(false),

                Select::make('statut')
                    ->label('Statut')
                    ->required()
                    ->options([
                        'ouvert' => '🔴 Ouvert',
                        'en_cours' => '🟡 En cours',
                        'resolu' => '🟢 Résolu',
                        'chronique' => '⚫ Chronique',
                    ])
                    ->default('ouvert'),

                TagsInput::make('symptomes')
                    ->label('Symptômes')
                    ->placeholder('Ajouter un symptôme')
                    ->columnSpanFull()
                    ->suggestions([
                        'Fièvre',
                        'Toux',
                        'Boiterie',
                        'Diarrhée',
                        'Perte d\'appétit',
                        'Abattement',
                        'Écoulement nasal',
                        'Lésions cutanées',
                    ]),

                Textarea::make('description')
                    ->label('Description')
                    ->maxLength(2000)
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('veterinaire')
                    ->label('Vétérinaire')
                    ->maxLength(200)
                    ->placeholder('Dr. Bernard'),

                TextInput::make('cout_eur')
                    ->label('Coût (€)')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(99999.99)
                    ->prefix('€')
                    ->suffix('EUR'),
            ]
        );
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('type')
            ->columns([
                TextColumn::make('date_evenement')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'maladie' => 'danger',
                        'soin_curatif' => 'warning',
                        'soin_preventif' => 'primary',
                        'vaccination' => 'success',
                        'vermifuge' => 'info',
                        'chirurgie' => 'danger',
                        'controle' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'maladie' => '🏥 Maladie',
                        'soin_curatif' => '💉 Soin',
                        'soin_preventif' => '🛡️ Préventif',
                        'vaccination' => '💉 Vaccination',
                        'vermifuge' => '🪱 Vermifuge',
                        'chirurgie' => '🔪 Chirurgie',
                        'controle' => '📋 Contrôle',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'ouvert' => 'danger',
                        'en_cours' => 'warning',
                        'resolu' => 'success',
                        'chronique' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'ouvert' => '🔴 Ouvert',
                        'en_cours' => '🟡 En cours',
                        'resolu' => '🟢 Résolu',
                        'chronique' => '⚫ Chronique',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('veterinaire')
                    ->label('Vétérinaire')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('cout_eur')
                    ->label('Coût')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Type')
                    ->options([
                        'maladie' => 'Maladie',
                        'soin_curatif' => 'Soin Curatif',
                        'soin_preventif' => 'Soin Préventif',
                        'vaccination' => 'Vaccination',
                        'vermifuge' => 'Vermifuge',
                        'chirurgie' => 'Chirurgie',
                        'controle' => 'Contrôle',
                    ]),

                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'ouvert' => 'Ouvert',
                        'en_cours' => 'En cours',
                        'resolu' => 'Résolu',
                        'chronique' => 'Chronique',
                    ]),

                Filter::make('date_evenement')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('date_evenement', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('date_evenement', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->headerActions([
                CreateAction::make()
                    ->label('Nouveau Soin')
                    ->icon('heroicon-o-plus')
                    ->modalWidth('2xl'),
            ])
            ->actions([
                ViewAction::make()
                    ->modalWidth('2xl'),

                EditAction::make()
                    ->modalWidth('2xl'),

                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('date_evenement', 'desc')
            ->paginated([10, 25, 50]);
    }
}
