<?php

namespace App\Filament\Resources\Naissances\Schemas;

use App\Models\Animal;
use App\Models\Lot;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class NaissanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Section::make('Informations de la Mise-bas')
                    ->description('Enregistrement d\'une nouvelle naissance')
                    ->columns(2)
                    ->schema([
                        Select::make('mere_id')
                            ->label('Mère')
                            ->relationship('mere', 'numero_identification', fn ($query) => 
                                $query->where('sexe', 'F')->whereNull('archived_at')
                            )
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn ($record) => 
                                "{$record->numero_identification} - {$record->nom}"
                            )
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set, ?string $state) => 
                                self::loadMereInfo($set, $state)
                            ),

                        Select::make('pere_id')
                            ->label('Père (si connu)')
                            ->relationship('pere', 'numero_identification', fn ($query) => 
                                $query->where('sexe', 'M')->whereNull('archived_at')
                            )
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn ($record) => 
                                "{$record->numero_identification} - {$record->nom}"
                            )
                            ->nullable(),

                        DateTimePicker::make('date_naissance')
                            ->label('Date et heure de naissance')
                            ->required()
                            ->default(now())
                            ->maxDate(now())
                            ->native(false)
                            ->seconds(false),

                        Select::make('type_mise_bas')
                            ->label('Type de mise-bas')
                            ->required()
                            ->options([
                                'simple' => '🐄 Simple (1 petit)',
                                'double' => '👯 Double (2 petits)',
                                'triple' => '👶 Triple (3 petits)',
                                'multiple' => '🍼 Multiple (4+ petits)',
                            ])
                            ->default('simple')
                            ->live(),

                        Toggle::make('assistance_requise')
                            ->label('Assistance requise')
                            ->default(false)
                            ->helperText('Cochez si l\'éleveur/vétérinaire a dû intervenir'),
                    ]),

                Section::make('Informations du Nouveau-né')
                    ->description('Création automatique de la fiche animal')
                    ->columns(3)
                    ->schema([
                        Select::make('sexe')
                            ->label('Sexe')
                            ->required()
                            ->options([
                                'M' => '♂️ Mâle',
                                'F' => '♀️ Femelle',
                            ])
                            ->default('M'),

                        TextInput::make('poids_naissance_kg')
                            ->label('Poids de naissance')
                            ->numeric()
                            ->minValue(0.1)
                            ->maxValue(100)
                            ->step(0.01)
                            ->suffix('kg')
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set, ?float $state) => 
                                self::validatePoidsNaissance($set, $state)
                            ),

                        Select::make('etat_sante_naissance')
                            ->label('État de santé')
                            ->required()
                            ->options([
                                5 => '✅ Excellent',
                                4 => '👌 Bon',
                                3 => '👌 Normal',
                                2 => '⚠️ Faible',
                                1 => '🚨 Critique',
                                0 => '💀 Mort',
                            ])
                            ->default(4),
                    ]),

                Section::make('Identification & Emplacement')
                    ->columns(2)
                    ->schema([
                        TextInput::make('petit.numero_identification')
                            ->label('ID Animal (auto-généré)')
                            ->maxLength(30)
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Généré automatiquement après enregistrement'),

                        TextInput::make('petit.nom')
                            ->label('Nom usuel (optionnel)')
                            ->maxLength(100)
                            ->placeholder('Ex: Étoile, Rebelle, Béatrice...'),

                        Select::make('petit.lot_id')
                            ->label('Lot de destination')
                            // ->relationship('lot', 'nom')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->default(fn () => Lot::where('type', 'maternite')->first()?->id),

                        MarkdownEditor::make('notes')
                            ->label('Observations')
                            ->maxLength(2000)
                            ->columnSpanFull()
                            ->placeholder('Déroulement de la mise-bas, particularités...'),
                    ]),
            ]);
    }








    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function loadMereInfo(Set $set, ?string $mereId): void
    {
        if (!$mereId) return;
        
        $mere = Animal::find($mereId);
        if ($mere) {
            // Pré-remplir l'espèce du petit basé sur la mère
            // $set('petit.espece', $mere->espece);
        }
    }

    protected static function validatePoidsNaissance(Set $set, ?float $poids): void
    {
        // Validation selon l'espèce (à implémenter avec EspeceConfig)
        if ($poids && $poids < 0.5) {
            // Alerte poids très faible
        }
    }
}
