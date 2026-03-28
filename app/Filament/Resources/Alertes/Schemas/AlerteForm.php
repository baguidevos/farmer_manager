<?php

namespace App\Filament\Resources\Alertes\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AlerteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de l\'Alerte')
                    ->description('Détails de l\'alerte système')
                    ->columns(2)
                    ->components([
                        Select::make('type')
                            ->label('Type d\'alerte')
                            ->required()
                            ->options([
                                'stock_bas' => '📦 Stock bas',
                                'animal_malade' => '🏥 Animal malade',
                                'fin_attente_medicament' => '💊 Fin d\'attente médicament',
                                'rappel_vaccination' => '💉 Rappel vaccination',
                                'gestation_prolongee' => '🤰 Gestation prolongée',
                                'maintenance' => '🔧 Maintenance équipement',
                                'autre' => '📋 Autre',
                            ])
                            ->disabledOn('edit'),

                        Select::make('priorite')
                            ->label('Priorité')
                            ->required()
                            ->options([
                                'low' => '🟢 Basse',
                                'medium' => '🟡 Moyenne',
                                'high' => '🟠 Élevée',
                                'critical' => '🔴 Critique',
                            ])
                            ->default('medium')
                            ->live(),

                        TextInput::make('titre')
                            ->label('Titre')
                            ->required()
                            ->maxLength(200)
                            ->columnSpanFull(),

                        Textarea::make('message')
                            ->label('Message')
                            ->required()
                            ->maxLength(2000)
                            ->rows(4)
                            ->columnSpanFull(),

                        Select::make('entite_type')
                            ->label('Entité concernée')
                            ->options([
                                'animal' => '🐄 Animal',
                                'matiere_premiere' => '📦 Matière première',
                                'traitement' => '💊 Traitement',
                                'lot' => '🏠 Lot',
                                'autre' => '📋 Autre',
                            ])
                            ->nullable()
                            ->live(),

                        Select::make('entite_id')
                            ->label('Entité (ID)')
                            ->nullable(),

                        Select::make('statut')
                            ->label('Statut')
                            ->required()
                            ->options([
                                'active' => '🔴 Active',
                                'acknowledged' => '🟡 Reconnue',
                                'resolved' => '🟢 Résolue',
                            ])
                            ->default('active')
                            ->live(),

                        DateTimePicker::make('acknowledged_at')
                            ->label('Reconnue le')
                            ->visible(fn(Get $get) => $get('statut') === 'acknowledged' || $get('statut') === 'resolved'),

                        DateTimePicker::make('resolved_at')
                            ->label('Résolue le')
                            ->visible(fn(Get $get) => $get('statut') === 'resolved'),
                    ]),

                Section::make('Actions')
                    ->columns(2)
                    ->components([
                        Actions::make([
                            Action::make('acknowledger')
                                ->label('Reconnaître')
                                ->icon('heroicon-o-check')
                                ->color('warning')
                                ->requiresConfirmation()
                                ->visible(fn($record) => $record?->statut === 'active')
                                ->action(fn($record) => self::acknowledger($record)),

                            Action::make('resoudre')
                                ->label('Résoudre')
                                ->icon('heroicon-o-check-circle')
                                ->color('success')
                                ->requiresConfirmation()
                                ->visible(fn($record) => $record?->statut !== 'resolved')
                                ->action(fn($record) => self::resoudre($record)),
                        ])->columnSpanFull(),
                    ]),
            ]);
    }

    protected static function acknowledger($record): void
    {
        $record->statut = 'acknowledged';
        $record->acknowledged_at = now();
        $record->acknowledged_par = auth()->id();
        $record->save();
    }

    protected static function resoudre($record): void
    {
        $record->statut = 'resolved';
        $record->resolved_at = now();
        $record->save();
    }
}
