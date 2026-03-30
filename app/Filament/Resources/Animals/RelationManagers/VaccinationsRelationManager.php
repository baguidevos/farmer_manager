<?php

namespace App\Filament\Resources\AnimauxResource\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class VaccinationsRelationManager extends RelationManager
{
    protected static string $relationship = 'vaccinations';

    protected static ?string $title = 'Vaccinations';

    protected static \BackedEnum|string|null $icon = Heroicon::AcademicCap;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components(
                [
                    TextInput::make('maladie_ciblee')
                        ->label('Maladie ciblée')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Ex: Clostridioses, Pasteurellose...')
                        ->suggestions([
                            'Clostridioses',
                            'Pasteurellose',
                            'Rage',
                            'Fièvre aphteuse',
                            'IBR',
                            'BVD',
                            'Paratuberculose',
                            'Leptospirose',
                        ]),

                    TextInput::make('vaccin')
                        ->label('Nom du vaccin')
                        ->required()
                        ->maxLength(200)
                        ->placeholder('Ex: Carfax, Heptavalent...'),

                    TextInput::make('lot_vaccin')
                        ->label('N° lot vaccin')
                        ->maxLength(50),

                    DatePicker::make('date_expiration_vaccin')
                        ->label('Date d\'expiration du vaccin'),

                    DatePicker::make('date_vaccination')
                        ->label('Date de vaccination')
                        ->required()
                        ->default(now())
                        ->maxDate(now())
                        ->native(false),

                    TextInput::make('dose_ml')
                        ->label('Dose (ml)')
                        ->numeric()
                        ->minValue(0.1)
                        ->maxValue(100)
                        ->step(0.1)
                        ->suffix('ml'),

                    Select::make('voie')
                        ->label('Voie d\'administration')
                        ->options([
                            'injectable_sc' => 'Sous-cutanée',
                            'injectable_im' => 'Intramusculaire',
                            'orale' => 'Orale',
                            'nasale' => 'Nasale',
                        ])
                        ->default('injectable_sc'),

                    DatePicker::make('date_rappel_prevu')
                        ->label('Date de rappel prévu')
                        ->native(false),

                    Toggle::make('rappel_effectue')
                        ->label('Rappel effectué')
                        ->default(false),

                    TextInput::make('delai_attente_jours')
                        ->label('Délai d\'attente')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(365)
                        ->suffix('jours')
                        ->default(0),

                    TextInput::make('cout_eur')
                        ->label('Coût (FCFA)')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(9999.99)
                        ->prefix('FCFA'),
                ]
            );
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('vaccin')
            ->columns([
                TextColumn::make('date_vaccination')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('maladie_ciblee')
                    ->label('Maladie')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                TextColumn::make('vaccin')
                    ->label('Vaccin')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->lot_vaccin),

                TextColumn::make('dose_ml')
                    ->label('Dose')
                    ->numeric()
                    ->suffix(' ml')
                    ->toggleable(),

                TextColumn::make('voie')
                    ->label('Voie')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'injectable_sc' => '💉 SC',
                        'injectable_im' => '💉 IM',
                        'orale' => '👄 Orale',
                        'nasale' => '👃 Nasale',
                        default => $state,
                    })
                    ->toggleable(),

                TextColumn::make('date_rappel_prevu')
                    ->label('Rappel prévu')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->date_rappel_prevu && $record->date_rappel_prevu < now() && !$record->rappel_effectue
                        ? 'danger' : 'success'
                    ),

                IconColumn::make('rappel_effectue')
                    ->label('Rappel fait')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->toggleable(),

                TextColumn::make('fin_attente')
                    ->label('Fin attente')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record?->fin_attente && $record->fin_attente > now() ? 'warning' : 'success'
                    )
                    ->toggleable(),

                TextColumn::make('cout_eur')
                    ->label('Coût')
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('rappel_a_faire')
                    ->label('Rappels à faire')
                    ->query(
                        fn(Builder $query) =>
                        $query->whereNotNull('date_rappel_prevu')
                            ->where('date_rappel_prevu', '<=', now())
                            ->where('rappel_effectue', false)
                    ),

                Filter::make('attente_en_cours')
                    ->label('Délai d\'attente en cours')
                    ->query(
                        fn(Builder $query) =>
                        $query->where('fin_attente', '>=', now())
                    ),

                Filter::make('date_vaccination')
                    ->form([
                        DatePicker::make('from')->label('À partir du'),
                        DatePicker::make('until')->label('Jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('date_vaccination', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('date_vaccination', '<=', $date));
                    }),
            ])
            ->filtersFormColumns(2)
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvelle Vaccination')
                    ->icon('heroicon-o-plus'),
            ])
            ->actions([
                Action::make('rappel')
                    ->label('Effectuer rappel')
                    ->icon('heroicon-o-syringe')
                    ->color('success')
                    ->visible(
                        fn($record) =>
                        $record->date_rappel_prevu && $record->date_rappel_prevu <= now() && !$record->rappel_effectue
                    )
                    ->action(fn($record) => self::effectuerRappel($record)),

                EditAction::make(),

                ViewAction::make(),

                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkActionGroup::make('effectuer_rappels')
                        ->label('Effectuer les rappels')
                        ->icon('heroicon-o-syringe')
                        ->color('success')
                        ->action(fn($records) => self::effectuerRappelsBulk($records)),

                    DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('date_vaccination', 'desc')
            ->paginated([10, 25, 50]);
    }

    protected static function effectuerRappel($record): void
    {
        $record->rappel_effectue = true;
        $record->save();
    }

    protected static function effectuerRappelsBulk($records): void
    {
        foreach ($records as $record) {
            self::effectuerRappel($record);
        }
    }
}
