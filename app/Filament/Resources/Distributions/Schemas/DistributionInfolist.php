<?php

namespace App\Filament\Resources\Distributions\Schemas;

use App\Models\Distribution;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\TextEntry\TextEntrySize;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Support\Enums\FontWeight;

class DistributionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section Informations Principales
                Section::make('📋 Informations de Distribution')
                    ->description('Détails de la distribution d\'aliment')
                    ->icon(Heroicon::Truck)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('id')
                            ->label('ID')
                            ->formatStateUsing(fn($record) => '#' . $record->id)
                            ->icon(Heroicon::Hashtag),

                        TextEntry::make('date_distribution')
                            ->label('Date et heure')
                            ->dateTime('d/m/Y à H:i')
                            ->size(TextSize::Large)
                            ->icon(Heroicon::Calendar),

                        TextEntry::make('destinataire_type')
                            ->label('Type de destinataire')
                            ->badge()
                            ->color(fn(string $state): array => match ($state) {
                                'animal' => Color::Blue,
                                'lot' => Color::Purple,
                                default => Color::Gray,
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'animal' => '🐮 Animal individuel',
                                'lot' => '🐄 Lot d\'animaux',
                                default => $state,
                            })
                            ->icon(fn(string $state): Heroicon => match ($state) {
                                'animal' => Heroicon::Heart,
                                'lot' => Heroicon::CircleStack,
                                default => Heroicon::User,
                            }),

                        TextEntry::make('lotAliment.reference')
                            ->label('Lot d\'aliment')
                            ->icon(Heroicon::CircleStack)
                            ->color(Color::Orange)
                            ->url(fn($record) => \App\Filament\Resources\LotAliments\LotAlimentResource::getUrl('view', ['record' => $record->lotAliment])),

                        TextEntry::make('animal.numero_identification')
                            ->label('Animal')
                            ->placeholder('—')
                            ->icon(Heroicon::Tag)
                            ->color(Color::Blue)
                            ->url(
                                fn($record) =>
                                $record->animal
                                ? \App\Filament\Resources\Animals\AnimalResource::getUrl('view', ['record' => $record->animal])
                                : null
                            ),

                        TextEntry::make('lot.nom')
                            ->label('Lot d\'animaux')
                            ->placeholder('—')
                            ->icon(Heroicon::CircleStack)
                            ->color(Color::Purple)
                            ->url(
                                fn($record) =>
                                $record->lot
                                ? \App\Filament\Resources\Lots\LotResource::getUrl('view', ['record' => $record->lot])
                                : null
                            ),

                        TextEntry::make('observateur')
                            ->label('Observateur')
                            ->placeholder('—')
                            ->icon(Heroicon::Eye),

                        TextEntry::make('enregistrePar.prenom')
                            ->label('Enregistré par')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->enregistrePar?->prenom . ' ' . $record->enregistrePar?->nom ?? '—'
                            )
                            ->icon(Heroicon::User),
                    ]),

                // Section Quantités
                Section::make('⚖️ Quantités Distribuées')
                    ->description('Détail des quantités')
                    ->icon(Heroicon::Scale)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('quantite_kg')
                            ->label('Quantité Totale')
                            ->formatStateUsing(fn($record) => number_format($record->quantite_kg, 2) . ' kg')
                            ->size(TextSize::Large)
                            ->color(Color::Orange)
                            ->icon(Heroicon::Truck),

                        TextEntry::make('nombre_animaux')
                            ->label('Nombre d\'animaux')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->nombre_animaux ?? ($record->destinataire_type === 'animal' ? '1' : '—')
                            )
                            ->color(Color::Blue)
                            ->icon(Heroicon::Heart),

                        TextEntry::make('quantite_par_animal_kg')
                            ->label('Quantité par Animal')
                            ->formatStateUsing(
                                fn($record) =>
                                number_format($record->quantite_par_animal_kg ?? $record->quantite_kg, 3) . ' kg'
                            )
                            ->color(Color::Green)
                            ->icon(Heroicon::Scale),

                        TextEntry::make('stock_apres_distribution')
                            ->label('Stock après distribution')
                            ->formatStateUsing(
                                fn(Distribution $record) =>
                                $record->lotAliment
                                ? number_format($record->lotAliment->quantite_restante_kg, 2) . ' kg'
                                : '—'
                            )
                            ->color(
                                fn(Distribution $record): array =>
                                ($record->lotAliment?->quantite_restante_kg ?? 0) > 0 ? Color::Green : Color::Gray
                            )
                            ->icon(
                                fn(Distribution $record): Heroicon =>
                                ($record->lotAliment?->quantite_restante_kg ?? 0) > 0 ? Heroicon::CheckCircle : Heroicon::XCircle
                            ),
                    ]),

                // Section Notes et Observations
                Section::make('📝 Notes et Observations')
                    ->description('Commentaires sur la distribution')
                    ->icon(Heroicon::DocumentText)
                    ->schema([
                        TextEntry::make('notes')
                            ->label('Notes')
                            ->placeholder('Aucune note')
                            ->columnSpanFull()
                            ->markdown()
                            ->icon(Heroicon::PencilSquare),

                        TextEntry::make('motif_distribution')
                            ->label('Motif')
                            ->formatStateUsing(
                                fn(Distribution $record) =>
                                $record->destinataire_type === 'animal'
                                ? 'Distribution individuelle'
                                : 'Distribution collective au lot'
                            )
                            ->color(Color::Gray)
                            ->icon(Heroicon::InformationCircle),
                    ]),

                // Section Lot d'Aliment Détails
                Section::make('🧪 Détails du Lot d\'Aliment')
                    ->description('Informations sur le lot distribué')
                    ->icon(Heroicon::Beaker)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('lotAliment.formule.nom')
                            ->label('Formule utilisée')
                            ->placeholder('—')
                            ->icon(Heroicon::Beaker)
                            ->color(Color::Blue),

                        TextEntry::make('lotAliment.emplacement')
                            ->label('Emplacement du lot')
                            ->placeholder('—')
                            ->badge()
                            ->color(Color::Purple)
                            ->icon(Heroicon::MapPin),

                        TextEntry::make('lotAliment.date_preparation')
                            ->label('Date de préparation')
                            ->placeholder('—')
                            ->dateTime('d/m/Y')
                            ->icon(Heroicon::Calendar),
                    ]),

                // Section Contexte
                Section::make('📊 Contexte')
                    ->description('Informations contextuelles')
                    ->icon(Heroicon::ChartBar)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('exploitation.nom')
                            ->label('Exploitation')
                            ->icon(Heroicon::BuildingOffice)
                            ->color(Color::Purple),

                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::Clock),

                        TextEntry::make('updated_at')
                            ->label('Mis à jour le')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::PencilSquare),
                    ]),
            ]);
    }
}
