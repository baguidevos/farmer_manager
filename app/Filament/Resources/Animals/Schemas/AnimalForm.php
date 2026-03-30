<?php

namespace App\Filament\Resources\Animals\Schemas;

use App\Models\Animal;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Str;

class AnimalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Fiche Animal')
                    ->columnSpanFull()
                    ->tabs([
                        // ─────────────────────────────────────
                        // Onglet : Identité
                        // ─────────────────────────────────────
                        Tabs\Tab::make('Identité')
                            ->icon('heroicon-o-identification')
                            ->schema([
                                Section::make('Informations d\'identification')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('exploitation_id')
                                            ->label('Exploitation')
                                            ->relationship('exploitation', 'nom')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->disabledOn('edit')
                                            ->default(fn() => auth()->user()?->currentExploitation?->id),

                                        Select::make('espece')
                                            ->label('Espèce')
                                            ->required()
                                            ->options([
                                                'bovin' => '🐄 Bovin',
                                                'caprin' => '🐐 Caprin',
                                                'ovin' => '🐑 Ovin',
                                                'volaille' => '🐔 Volaille',
                                                'porcin' => '🐖 Porcin',
                                            ])
                                            ->default('bovin')
                                            ->live()
                                            ->afterStateUpdated(
                                                fn(Set $set, ?string $state) =>
                                                self::updatePrefix($set, $state)
                                            ),

                                        TextInput::make('numero_identification')
                                            ->label('ID Animal')
                                            ->required()
                                            ->maxLength(30)
                                            ->placeholder('BOV-2026-0001')
                                            ->unique(ignoreRecord: true)
                                            ->hint('Format: PRÉFIXE-ANNÉE-SÉQUENCE')
                                            ->columnSpanFull(),

                                        TextInput::make('numero_officiel')
                                            ->label('Numéro officiel (RFID/Boucle)')
                                            ->maxLength(30)
                                            ->placeholder('FR123456789012'),

                                        TextInput::make('nom')
                                            ->label('Nom usuel')
                                            ->maxLength(100)
                                            ->placeholder('Ex: Rebelle, Étoile, Béatrice...'),

                                        TextInput::make('race')
                                            ->label('Race')
                                            ->maxLength(100)
                                            ->placeholder('Ex: Charolais, Alpine, Saanen...'),

                                        Select::make('sexe')
                                            ->label('Sexe')
                                            ->required()
                                            ->options([
                                                'M' => 'Mâle',
                                                'F' => 'Femelle',
                                            ])
                                            ->default('M'),

                                        TextInput::make('robe')
                                            ->label('Robe / Couleur')
                                            ->maxLength(50)
                                            ->placeholder('Ex: Blanc, Noir, Tacheté...'),
                                    ]),

                                Section::make('Dates & Origine')
                                    ->columns(2)
                                    ->schema([
                                        DatePicker::make('date_naissance')
                                            ->label('Date de naissance')
                                            ->required()
                                            ->maxDate(now())
                                            ->native(false),

                                        DatePicker::make('date_acquisition')
                                            ->label('Date d\'acquisition')
                                            ->maxDate(now())
                                            ->native(false),

                                        TextInput::make('origine')
                                            ->label('Origine / Élevage source')
                                            ->maxLength(200)
                                            ->placeholder('Ex: Élevage Martinoux'),

                                        TextInput::make('prix_acquisition_eur')
                                            ->label('Prix d\'acquisition')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(999999.99)
                                            ->prefix('FCFA')
                                            ->suffix('XOF'),
                                    ]),
                            ]),

                        // ─────────────────────────────────────
                        // Onglet : Emplacement & État
                        // ─────────────────────────────────────
                        Tabs\Tab::make('Emplacement')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                Section::make('Localisation actuelle')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('lot_id')
                                            ->label('Lot actuel')
                                            ->relationship('lot', 'nom')
                                            ->searchable()
                                            ->preload()
                                            ->createOptionForm([
                                                TextInput::make('nom')->required(),
                                                Select::make('type')->options([
                                                    'enclos' => 'Enclos',
                                                    'engraissement' => 'Engraissement',
                                                    'reproduction' => 'Reproduction',
                                                    'vente' => 'Vente',
                                                ])->required(),
                                            ])
                                            ->createOptionUsing(function (array $data) {
                                                $data['exploitation_id'] = auth()->user()?->currentExploitation->id;
                                                // $data['numero_exploitation'] = (string) Str::uuid();

                                                // dd($data);
                                                return \App\Models\Lot::create($data)->id;
                                            })
                                            ->nullable(),

                                        TextInput::make('metadata->enclos')
                                            ->label('Enclos / Parc')
                                            ->maxLength(100)
                                            ->placeholder('Ex: Enclos Nord'),

                                        TextInput::make('metadata->batiment')
                                            ->label('Bâtiment')
                                            ->maxLength(100)
                                            ->placeholder('Ex: Bâtiment B'),

                                        Select::make('etat_sante')
                                            ->label('État de santé')
                                            ->required()
                                            ->options([
                                                'bon' => '✅ Bon',
                                                'correct' => '👌 Correct',
                                                'faible' => '⚠️ Faible',
                                                'malade' => '🏥 Malade',
                                                'critique' => '🚨 Critique',
                                                'mort' => '💀 Mort',
                                            ])
                                            ->default('bon')
                                            ->live(),

                                        Select::make('statut')
                                            ->label('Statut')
                                            ->required()
                                            ->options([
                                                'actif' => '✅ Actif',
                                                'vendu' => '💰 Vendu',
                                                'abattu' => '🔪 Abattu',
                                                'decede' => '❌ Décédé',
                                                'reforme' => '🔄 Réformé',
                                            ])
                                            ->default('actif')
                                            ->live(),
                                    ]),
                            ]),

                        // ─────────────────────────────────────
                        // Onglet : Poids & Valeur
                        // ─────────────────────────────────────
                        Tabs\Tab::make('Poids & Valeur')
                            ->icon('heroicon-o-scale')
                            ->schema([
                                Section::make('Données zootechniques')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('poids_actuel_kg')
                                            ->label('Poids actuel')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(9999.99)
                                            ->suffix('kg')
                                            ->required(),

                                        TextInput::make('metadata->poids_naissance')
                                            ->label('Poids de naissance')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(999.99)
                                            ->suffix('kg'),

                                        TextInput::make('valeur_estimee_eur')
                                            ->label('Valeur estimée')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(999999.99)
                                            ->prefix('XOF')
                                            ->suffix('FCFA')
                                            ->helperText('Valeur marchande actuelle'),

                                        TextInput::make('metadata->gmq')
                                            ->label('GMQ (Gain Moyen Quotidien)')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(9.999)
                                            ->step(0.001)
                                            ->suffix('kg/j')
                                            ->helperText('Calculé automatiquement lors des pesées'),
                                    ]),
                            ]),

                        // ─────────────────────────────────────
                        // Onglet : Notes & Métadonnées
                        // ─────────────────────────────────────
                        Tabs\Tab::make('Notes')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make('Observations')
                                    ->schema([
                                        MarkdownEditor::make('notes')
                                            ->label('Notes générales')
                                            ->maxLength(2000)
                                            ->placeholder('Observations, particularités, historique...'),

                                        MarkdownEditor::make('metadata->observations_sante')
                                            ->label('Observations santé')
                                            ->maxLength(2000)
                                            ->placeholder('Antécédents médicaux, allergies...'),

                                        MarkdownEditor::make('metadata->observations_reproduction')
                                            ->label('Observations reproduction')
                                            ->maxLength(2000)
                                            ->placeholder('Historique de reproduction, fertilité...'),

                                        FileUpload::make('photo_url')
                                            ->label('Photo')
                                            ->image()
                                            ->directory('animaux/photos')
                                            ->maxSize(5120)
                                            ->automaticallyResizeImagesMode('cover')
                                            ->imageAspectRatio('1:1')
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),

            ]);
    }



    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    protected static function updatePrefix(Set $set, ?string $espece): void
    {
        $prefixes = [
            'bovin' => 'BOV',
            'caprin' => 'CAP',
            'ovin' => 'OVN',
            'volaille' => 'VOL',
            'porcin' => 'POR',
        ];



        if (isset($prefixes[$espece])) {
            $year = now()->year;
            $nextSeq = Animal::where('espece', $espece)
                ->whereYear('created_at', $year)
                ->count() + 1;

            $set('numero_identification', sprintf('%s-%d-%04d', $prefixes[$espece], $year, $nextSeq));
        }
    }


}
