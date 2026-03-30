<?php

namespace App\Filament\Resources\Naissances\Schemas;

use App\Models\Animal;
use App\Models\Lot;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Actions\Action;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Str;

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
                            ->relationship(
                                'mere',
                                'numero_identification',
                                fn($query) =>
                                $query->where('sexe', 'F')->whereNull('archived_at')
                            )
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                fn($record) =>
                                "{$record->numero_identification} - {$record->nom}"
                            )
                            ->required()
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, ?string $state, Get $get) =>
                                self::loadMereInfo($set, $state, $get)
                            ),

                        Placeholder::make('mere_infos')
                            ->label('Informations sur la mère')
                            ->content(fn(Get $get) => self::getMereResume($get('mere_id')))
                            ->visible(fn(Get $get) => $get('mere_id'))
                            ->columnSpanFull(),

                        Select::make('pere_id')
                            ->label('Père (si connu)')
                            ->relationship(
                                'pere',
                                'numero_identification',
                                fn($query) =>
                                $query->where('sexe', 'M')->whereNull('archived_at')
                            )
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                fn($record) =>
                                "{$record->numero_identification} - {$record->nom}"
                            )
                            ->nullable()
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, ?string $state, ?string $previous, Get $get) =>
                                self::checkConsanguinite($set, $state, $get('mere_id'))
                            ),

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
                            ->live()
                            ->disabled()
                            ->dehydrated(false),

                        Toggle::make('assistance_requise')
                            ->label('Assistance requise')
                            ->default(false)
                            ->helperText('Cochez si l\'éleveur/vétérinaire a dû intervenir'),
                    ]),

               

                Section::make('Observations')
                    ->columns(1)
                    ->schema([
                        MarkdownEditor::make('notes')
                            ->label('Notes de mise-bas')
                            ->maxLength(2000)
                            ->placeholder('Déroulement de la mise-bas, particularités, observations...'),
                    ]),

                     Section::make('Informations des Nouveaux-nés')
                    ->description('Renseignez les informations pour chaque petit de la portée')
                    ->columns(1)
                    ->schema([
                        Repeater::make('petits')
                            ->label('Nouveaux-nés')
                            ->columns(3)
                            ->schema([
                                Select::make('sexe')
                                    ->label('Sexe')
                                    ->required()
                                    ->options([
                                        'M' => '♂️ Mâle',
                                        'F' => '♀️ Femelle',
                                    ])
                                    ->default('M')
                                    ->live(),

                                TextInput::make('poids_naissance_kg')
                                    ->label('Poids naissance')
                                    ->numeric()
                                    ->minValue(0.1)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('kg')
                                    ->required()
                                    ->live()
                                    ->columnSpan(1),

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
                                    ->default(4)
                                    ->columnSpan(1),

                                TextInput::make('nom')
                                    ->label('Nom usuel')
                                    ->maxLength(100)
                                    ->placeholder(fn(Get $get) => $get('sexe') === 'F'
                                        ? 'Ex: Étoile, Belle...'
                                        : 'Ex: Titan, Rex...')
                                    ->columnSpan(1),

                                Select::make('lot_id')
                                    ->label('Lot')
                                    ->relationship(
                                        'lot',
                                        'nom',
                                        fn($query) =>
                                        $query->whereActif(true)
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->nullable()
                                    ->default(fn() => Lot::where('type', 'maternite')->first()?->id)
                                    ->columnSpan(1),
                            ])
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(10)
                            ->required()
                            ->collapsible()
                            ->addActionLabel('Ajouter un petit')
                            ->itemLabel(
                                fn(array $state): ?string =>
                                $state['sexe'] === 'M' ? '♂️ Mâle' : '♀️ Femelle'
                            )
                            ->afterStateUpdated(
                                fn(Set $set, Get $get) =>
                                self::updateTypeMiseBas($set, $get)
                            ),
                    ]),
            ]);
    }

    // ─────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────

    /**
     * Charge et affiche les informations de la mère
     */
    protected static function loadMereInfo(Set $set, ?string $mereId, Get $get): void
    {
        if (!$mereId)
            return;

        $mere = Animal::find($mereId);
        if ($mere) {
            // Pré-remplir l'espèce du petit basé sur la mère
            $set('petit.espece', $mere->espece);

            // Rafraîchir les infos de la mère
            self::getMereResume($mereId);
        }
    }

    /**
     * Résumé des informations de la mère
     */
    protected static function getMereResume(?string $mereId): ?string
    {
        if (!$mereId)
            return null;

        $mere = Animal::find($mereId);
        if (!$mere)
            return null;

        $age = $mere->date_naissance
            ? $mere->date_naissance->diffForHumans(now(), true)
            : 'Inconnu';

        $nbNaissances = $mere->naissancesCommeMere->count();
        $derniereNaissance = $mere->naissancesCommeMere
            ->sortByDesc('date_naissance')
            ->first();

        $infos = [
            "📌 {$mere->numero_identification} - {$mere->nom}",
            "🎂 Âge: {$age}",
            "🐄 Espèce: {$mere->espece}",
            "🍼 Mises-bas: {$nbNaissances}",
        ];

        if ($derniereNaissance) {
            $infos[] = "📅 Dernière: " . $derniereNaissance->date_naissance->format('d/m/Y');
        }

        return implode(" | ", $infos);
    }

    /**
     * Validation du poids selon l'espèce de la mère
     */
    protected static function validatePoidsNaissance(Set $set, ?float $poids, ?string $mereId): void
    {
        if (!$poids || !$mereId)
            return;

        $mere = Animal::find($mereId);
        if (!$mere)
            return;

        $seuils = [
            'bovin' => ['min' => 20, 'max' => 60, 'alerte' => 25],
            'caprin' => ['min' => 1.5, 'max' => 6, 'alerte' => 2],
            'ovin' => ['min' => 2, 'max' => 8, 'alerte' => 3],
            'porcin' => ['min' => 0.8, 'max' => 2.5, 'alerte' => 1],
            'volaille' => ['min' => 0.03, 'max' => 0.1, 'alerte' => 0.04],
        ];

        $espece = $mere->espece;
        if (!isset($seuils[$espece]))
            return;

        $config = $seuils[$espece];

        if ($poids < $config['min']) {
            // Poids anormalement bas - pourrait déclencher une notification
        } elseif ($poids < $config['alerte']) {
            // Poids faible mais viable
        } elseif ($poids > $config['max']) {
            // Poids anormalement haut
        }
    }

    /**
     * Vérifie la consanguinité entre père et mère
     */
    protected static function checkConsanguinite(Set $set, ?string $pereId, ?string $mereId): void
    {
        if (!$pereId || !$mereId)
            return;

        $pere = Animal::find($pereId);
        $mere = Animal::find($mereId);

        if (!$pere || !$mere)
            return;

        // Vérifier si même père (demi-frère/sœur)
        if ($pere->pere_id && $mere->pere_id && $pere->pere_id === $mere->pere_id) {
            // Alerte consanguinité - demi-siblings
        }

        // Vérifier si même mère (demi-frère/sœur)
        if ($pere->mere_id && $mere->mere_id && $pere->mere_id === $mere->mere_id) {
            // Alerte consanguinité - demi-siblings
        }
    }

    /**
     * Met à jour le type de mise-bas selon le nombre de petits
     */
    protected static function updateTypeMiseBas(Set $set, Get $get): void
    {
        $petits = $get('petits');
        if (!is_array($petits))
            return;

        $count = count($petits);

        $typeMiseBas = match ($count) {
            1 => 'simple',
            2 => 'double',
            3 => 'triple',
            default => 'multiple',
        };

        $set('type_mise_bas', $typeMiseBas);
    }

    /**
     * Génère un identifiant unique pour la portée
     */
    public static function generateNumeroPortee(): string
    {
        return 'PORTEE-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
