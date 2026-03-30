<?php

namespace App\Filament\Resources\AnimauxResource\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class TraitementsRelationManager extends RelationManager
{
    protected static string $relationship = 'traitements';

    protected static ?string $title = 'Traitements';

    protected static \BackedEnum|string|null $icon = Heroicon::Bold;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components(
                [
                    TextInput::make('medicament')
                        ->label('Médicament')
                        ->required()
                        ->maxLength(200)
                        ->placeholder('Ex: Ivermectine, Carfax...'),

                    TextInput::make('substance_active')
                        ->label('Substance active')
                        ->maxLength(200)
                        ->placeholder('Ex: Ivermectine 1%'),

                    TextInput::make('dosage')
                        ->label('Dosage')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Ex: 1ml/10kg'),

                    Select::make('voie_administration')
                        ->label('Voie d\'administration')
                        ->required()
                        ->options([
                            'orale' => '👄 Orale',
                            'injectable_sc' => '💉 Sous-cutanée',
                            'injectable_im' => '💉 Intramusculaire',
                            'injectable_iv' => '💉 Intraveineuse',
                            'locale' => '🧴 Locale',
                            'auriculaire' => '👂 Auriculaire',
                        ])
                        ->default('injectable_im'),

                    TextInput::make('frequence')
                        ->label('Fréquence')
                        ->maxLength(100)
                        ->placeholder('Ex: 1 fois/jour pendant 5 jours'),

                    TextInput::make('duree_jours')
                        ->label('Durée (jours)')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(365)
                        ->required(),

                    DatePicker::make('date_debut')
                        ->label('Date de début')
                        ->required()
                        ->default(now()),

                    TextInput::make('delai_attente_viande_jours')
                        ->label('Délai d\'attente viande')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(365)
                        ->suffix('jours')
                        ->default(0),

                    TextInput::make('delai_attente_lait_jours')
                        ->label('Délai d\'attente lait')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(365)
                        ->suffix('jours')
                        ->default(0),

                    TextInput::make('cout_eur')
                        ->label('Coût (€)')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(9999.99)
                        ->prefix('€'),

                ]
            );
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('medicament')
            ->columns([
                TextColumn::make('medicament')
                    ->label('Médicament')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('dosage')
                    ->label('Dosage')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('voie_administration')
                    ->label('Voie')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'orale' => '👄 Orale',
                        'injectable_sc' => '💉 SC',
                        'injectable_im' => '💉 IM',
                        'injectable_iv' => '💉 IV',
                        'locale' => '🧴 Locale',
                        default => $state,
                    }),

                TextColumn::make('date_debut')
                    ->label('Début')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('date_fin')
                    ->label('Fin')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->date_fin < now() ? 'success' : 'warning'
                    ),

                TextColumn::make('fin_attente_viande')
                    ->label('Fin attente viande')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->fin_attente_viande && $record->fin_attente_viande > now() ? 'danger' : 'success'
                    )
                    ->toggleable(),

                TextColumn::make('fin_attente_lait')
                    ->label('Fin attente lait')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->fin_attente_lait && $record->fin_attente_lait > now() ? 'danger' : 'success'
                    )
                    ->toggleable(),

                TextColumn::make('cout_eur')
                    ->label('Coût')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options([
                        'en_cours' => 'En cours',
                        'termine' => 'Terminé',
                    ])
                    ->query(
                        fn(Builder $query, string $data) =>
                        $data === 'en_cours'
                        ? $query->whereDate('date_fin', '>=', now())
                        : $query->whereDate('date_fin', '<', now())
                    ),

                Filter::make('attente_en_cours')
                    ->label('Délai d\'attente en cours')
                    ->query(
                        fn(Builder $query) =>
                        $query->where(
                            fn($q) =>
                            $q->where('fin_attente_viande', '>=', now())
                                ->orWhere('fin_attente_lait', '>=', now())
                        )
                    ),
            ])
            ->filtersFormColumns(2)
            ->headerActions([
                CreateAction::make()
                    ->label('Nouveau Traitement')
                    ->icon('heroicon-o-plus'),
            ])
            ->actions([
                ViewAction::make(),

                EditAction::make(),

                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('date_debut', 'desc')
            ->paginated([10, 25, 50]);
        ;
    }
}
