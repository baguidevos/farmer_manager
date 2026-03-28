<?php

namespace App\Filament\Resources\SuiviTraitements\Schemas;

use App\Models\Traitement;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SuiviTraitementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Administration du Traitement')
                    ->description('Enregistrement de l\'administration quotidienne d\'un traitement')
                    ->columns(2)
                    ->components([
                        Select::make('traitement_id')
                            ->label('Traitement')
                            ->relationship(
                                'traitement',
                                'medicament',
                                fn($query) =>
                                $query->whereHas('evenement', fn($q) => $q->where('statut', '!=', 'resolu'))
                            )
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                fn($record) =>
                                "{$record->medicament} - {$record->animal?->numero_identification}"
                            )
                            ->required()
                            ->disabledOn('edit')
                            ->live()
                            ->afterStateUpdated(
                                fn(Set $set, ?string $state) =>
                                self::loadTraitementInfo($set, $state)
                            ),

                        DatePicker::make('date_suivi')
                            ->label('Date du suivi')
                            ->required()
                            ->default(now())
                            ->maxDate(now())
                            ->native(false)
                            ->disabledOn('edit'),

                        Toggle::make('administre')
                            ->label('Traitement administré ?')
                            ->default(true)
                            ->required()
                            ->live()
                            ->columnSpanFull(),

                        Textarea::make('note')
                            ->label('Observations')
                            ->maxLength(2000)
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Réaction de l\'animal, effets secondaires, refus...'),

                        Select::make('administre_par')
                            ->label('Administré par')
                            ->options(fn() => [\App\Models\User::find(auth()->id())?->id => auth()->user()?->prenom . ' ' . auth()->user()?->nom])
                            ->default(auth()->id())
                            ->required(),
                    ]),

                Section::make('Informations du Traitement')
                    ->columns(3)
                    ->visible(fn($record) => $record !== null)
                    ->components([
                        Placeholder::make('animal_nom')
                            ->label('Animal')
                            ->content(
                                fn($record) =>
                                $record?->traitement?->animal?->numero_identification ?? '—'
                            ),

                        Placeholder::make('medicament')
                            ->label('Médicament')
                            ->content(fn($record) => $record?->traitement?->medicament ?? '—'),

                        Placeholder::make('dosage')
                            ->label('Dosage')
                            ->content(fn($record) => $record?->traitement?->dosage ?? '—'),

                        Placeholder::make('frequence')
                            ->label('Fréquence')
                            ->content(fn($record) => $record?->traitement?->frequence ?? '—'),

                        Placeholder::make('date_debut')
                            ->label('Début traitement')
                            ->content(
                                fn($record) =>
                                $record?->traitement?->date_debut?->format('d/m/Y') ?? '—'
                            ),

                        Placeholder::make('date_fin')
                            ->label('Fin traitement')
                            ->content(
                                fn($record) =>
                                $record?->traitement?->date_fin?->format('d/m/Y') ?? '—'
                            ),

                        Placeholder::make('delai_attente_viande')
                            ->label('Attente viande')
                            ->content(
                                fn($record) =>
                                $record?->traitement?->delai_attente_viande_jours . ' jours' ?? '—'
                            ),

                        Placeholder::make('delai_attente_lait')
                            ->label('Attente lait')
                            ->content(
                                fn($record) =>
                                $record?->traitement?->delai_attente_lait_jours . ' jours' ?? '—'
                            ),

                        Placeholder::make('progression')
                            ->label('Progression')
                            ->content(fn($record) => self::getProgression($record)),
                    ]),
            ]);
    }

    protected static function loadTraitementInfo(Set $set, ?string $traitementId): void
    {
        if (!$traitementId)
            return;
        // Informations chargées pour affichage
    }

    protected static function getProgression($record): ?string
    {
        if (!$record || !$record->traitement)
            return '—';

        $traitement = $record->traitement;
        $totalJours = $traitement->duree_jours;
        $joursEcoulés = max(1, now()->diffInDays($traitement->date_debut));
        $progression = min(100, round(($joursEcoulés / $totalJours) * 100));

        return "{$progression}% (J{$joursEcoulés}/{$totalJours})";
    }
}
