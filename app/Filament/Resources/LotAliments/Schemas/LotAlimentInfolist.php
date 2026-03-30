<?php

namespace App\Filament\Resources\LotAliments\Schemas;

use App\Models\LotAliment;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Support\Enums\FontWeight;

class LotAlimentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section Informations Principales
                Section::make('Informations du Lot')
                    ->description('Références et caractéristiques du lot d\'aliment')
                    ->icon(Heroicon::InformationCircle)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('reference')
                            ->label('Référence')
                            ->weight(FontWeight::Bold)
                            ->size(TextSize::Large)
                            ->icon(Heroicon::Hashtag)
                            ->copyable(),

                        TextEntry::make('formule.nom')
                            ->label('Formule')
                            ->icon(Heroicon::Beaker)
                            ->url(fn($record) => \App\Filament\Resources\Formules\FormuleResource::getUrl('view', ['record' => $record->formule])),

                        TextEntry::make('date_preparation')
                            ->label('Date de préparation')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::Calendar),

                        TextEntry::make('emplacement')
                            ->label('Emplacement')
                            ->badge()
                            ->color(Color::Blue)
                            ->icon(Heroicon::MapPin),

                        TextEntry::make('preparePar.prenom')
                            ->label('Préparé par')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->preparePar?->prenom . ' ' . $record->preparePar?->nom ?? '—'
                            )
                            ->icon(Heroicon::User),

                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::Clock),
                    ]),

                // Section Quantités
                Section::make('📦 Quantités')
                    ->description('État des quantités du lot')
                    ->icon(Heroicon::CircleStack)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('quantite_preparee_kg')
                            ->label('Quantité Préparée')
                            ->formatStateUsing(fn($record) => number_format($record->quantite_preparee_kg, 2) . ' kg')
                            ->color(Color::Blue)
                            ->icon(Heroicon::ArrowDownTray),

                        TextEntry::make('quantite_restante_kg')
                            ->label('Quantité Restante')
                            ->formatStateUsing(fn($record) => number_format($record->quantite_restante_kg, 2) . ' kg')
                            ->color(
                                fn($record): array =>
                                $record->quantite_restante_kg > 10 ? Color::Green :
                                ($record->quantite_restante_kg > 0 ? Color::Orange : Color::Gray)
                            )
                            ->icon(
                                fn($record): Heroicon =>
                                $record->quantite_restante_kg > 10 ? Heroicon::CheckCircle :
                                ($record->quantite_restante_kg > 0 ? Heroicon::ExclamationTriangle : Heroicon::XCircle)
                            ),

                        TextEntry::make('quantite_consommee')
                            ->label('Quantité Consommée')
                            ->formatStateUsing(
                                fn(LotAliment $record) =>
                                number_format($record->quantite_preparee_kg - $record->quantite_restante_kg, 2) . ' kg'
                            )
                            ->color(Color::Orange)
                            ->icon(Heroicon::ArrowTrendingUp),

                        TextEntry::make('taux_consommation')
                            ->label('Taux de Consommation')
                            ->formatStateUsing(
                                fn(LotAliment $record) =>
                                number_format($record->tauxConsommation(), 1) . ' %'
                            )
                            ->color(
                                fn(LotAliment $record): array =>
                                $record->tauxConsommation() >= 80 ? Color::Green :
                                ($record->tauxConsommation() >= 50 ? Color::Orange : Color::Blue)
                            )
                            ->icon(Heroicon::ChartPie),
                    ]),

                // Section Formule Détails
                Section::make('🧪 Composition de la Formule')
                    ->description('Ingrédients de la formule utilisée')
                    ->icon(Heroicon::Beaker)
                    ->schema([
                        RepeatableEntry::make('formule.ingredients')
                            ->columns(4)
                            ->table([
                                TableColumn::make('Matière'),
                                TableColumn::make('Quantité'),
                                TableColumn::make('Pourcentage'),
                                TableColumn::make('Ordre'),
                            ])
                            ->schema([
                                TextEntry::make('matiere.nom')
                                    ->label('Matière')
                                    ->weight(FontWeight::Bold)
                                    ->icon(Heroicon::Tag),

                                TextEntry::make('quantite_kg')
                                    ->label('Quantité/100kg')
                                    ->formatStateUsing(fn($record) => number_format($record->quantite_kg, 2) . ' kg')
                                    ->color(Color::Blue)
                                    ->icon(Heroicon::Scale),

                                TextEntry::make('pourcentage')
                                    ->label('Pourcentage')
                                    ->formatStateUsing(fn($record) => number_format($record->pourcentage, 1) . ' %')
                                    ->color(Color::Orange)
                                    ->icon(Heroicon::ChartPie),

                                TextEntry::make('ordre')
                                    ->label('Ordre')
                                    ->badge()
                                    ->color(Color::Gray)
                                    ->icon(Heroicon::ArrowTrendingUp),
                            ])
                            // ->actions([
                            //     Action::make('view_matiere')
                            //         ->icon(Heroicon::Eye)
                            //         ->color(Color::Blue)
                            //         ->url(fn($record) => \App\Filament\Resources\MatierePremieres\MatierePremiereResource::getUrl('view', ['record' => $record->matiere])),
                            // ])
                            ->placeholder('Aucun ingrédient dans cette formule.'),
                    ]),

                // Section Coûts
                Section::make('💰 Coûts')
                    ->description('Informations économiques du lot')
                    ->icon(Heroicon::Banknotes)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('cout_total_eur')
                            ->label('Coût Total')
                            ->formatStateUsing(
                                fn(?float $state) =>
                                $state ? number_format($state, 2) . ' FCFA' : '—'
                            )
                            ->color(Color::Green)
                            ->icon(Heroicon::Banknotes),

                        TextEntry::make('cout_kg')
                            ->label('Coût au kg')
                            ->formatStateUsing(
                                fn(LotAliment $record) =>
                                $record->quantite_preparee_kg > 0 && $record->cout_total_eur
                                ? number_format($record->cout_total_eur / $record->quantite_preparee_kg, 2) . ' FCFA/kg'
                                : '—'
                            )
                            ->color(Color::Blue)
                            ->icon(Heroicon::Calculator),

                        TextEntry::make('formule.cout_kg_calcule')
                            ->label('Coût formule/kg')
                            ->formatStateUsing(
                                fn(?float $state) =>
                                $state ? number_format($state, 2) . ' FCFA/kg' : '—'
                            )
                            ->color(Color::Purple)
                            ->icon(Heroicon::Beaker),
                    ]),

                // Section Distributions
                Section::make('🚚 Distributions')
                    ->description('Historique des distributions de ce lot')
                    ->icon(Heroicon::Truck)
                    ->schema([
                        RepeatableEntry::make('distributions')
                            ->columns(5)
                            ->table([
                                TableColumn::make('Date de la distribution'),
                                TableColumn::make('Type de destinataire'),
                                TableColumn::make('Quantité'),
                                TableColumn::make('Animal'),
                                TableColumn::make('Lot'),

                            ])
                            ->schema([
                                TextEntry::make('date_distribution')
                                    ->label('Date')
                                    ->dateTime('d/m/Y')
                                    ->icon(Heroicon::Calendar),

                                TextEntry::make('destinataire_type')
                                    ->label('Type')
                                    ->badge()
                                    ->color(fn(string $state): array => match ($state) {
                                        'animal' => Color::Blue,
                                        'lot' => Color::Purple,
                                        default => Color::Gray,
                                    })
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'animal' => '🐮 Animal',
                                        'lot' => '🐄 Lot',
                                        default => $state,
                                    }),

                                TextEntry::make('quantite_kg')
                                    ->label('Quantité')
                                    ->formatStateUsing(fn($record) => number_format($record->quantite_kg, 2) . ' kg')
                                    ->color(Color::Orange)
                                    ->icon(Heroicon::Scale),

                                TextEntry::make('animal.numero_identification')
                                    ->label('Animal')
                                    ->placeholder('—')
                                    ->icon(Heroicon::Tag),

                                TextEntry::make('lot.nom')
                                    ->label('Lot')
                                    ->placeholder('—')
                                    ->icon(Heroicon::CircleStack),
                            ])
                            // ->actions([
                            //     Action::make('view_distribution')
                            //         ->icon(Heroicon::Eye)
                            //         ->color(Color::Blue)
                            //         ->url(fn($record) => \App\Filament\Resources\Distributions\DistributionResource::getUrl('view', ['record' => $record])),
                            // ])
                            ->placeholder('Aucune distribution pour ce lot.'),
                    ]),

                // Section Mouvements de Stock
                Section::make('📋 Mouvements de Stock')
                    ->description('Mouvements liés à ce lot d\'aliment')
                    ->icon(Heroicon::ArrowTrendingUp)
                    ->schema([
                        RepeatableEntry::make('mouvementsStock')
                            ->columns(4)
                            ->table([
                                TableColumn::make('Date du mouvement'),
                                TableColumn::make('Matière'),
                                TableColumn::make('Type'),
                                TableColumn::make('Quantité'),

                            ])
                            ->schema([
                                TextEntry::make('date_mouvement')
                                    ->label('Date')
                                    ->dateTime('d/m/Y H:i')
                                    ->icon(Heroicon::Calendar),

                                TextEntry::make('matiere.nom')
                                    ->label('Matière')
                                    ->icon(Heroicon::CircleStack),

                                TextEntry::make('type')
                                    ->label('Type')
                                    ->badge()
                                    ->color(fn(string $state): array => match ($state) {
                                        'entree' => Color::Green,
                                        'sortie' => Color::Orange,
                                        'ajustement' => Color::Blue,
                                        'perte' => Color::Red,
                                        default => Color::Gray,
                                    })
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'entree' => '📥 Entrée',
                                        'sortie' => '📤 Sortie',
                                        'ajustement' => '🔧 Ajust.',
                                        'perte' => '⚠️ Perte',
                                        default => $state,
                                    }),

                                TextEntry::make('quantite')
                                    ->label('Quantité')
                                    ->formatStateUsing(fn($record) => number_format($record->quantite, 2) . ' kg')
                                    ->color(
                                        fn($record): array =>
                                        $record->type === 'entree' ? Color::Green : Color::Red
                                    )
                                    ->icon(Heroicon::Scale),
                            ])
                            // ->actions([
                            //     Action::make('view_mouvement')
                            //         ->icon(Heroicon::Eye)
                            //         ->color(Color::Blue)
                            //         ->url(fn($record) => \App\Filament\Resources\MouvementStocks\MouvementStockResource::getUrl('view', ['record' => $record])),
                            // ])
                            ->placeholder('Aucun mouvement pour ce lot.'),
                    ]),

                // Section Gestion
                Section::make('👤 Gestion')
                    ->description('Informations de gestion')
                    ->icon(Heroicon::UserGroup)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('exploitation.nom')
                            ->label('Exploitation')
                            ->icon(Heroicon::BuildingOffice)
                            ->color(Color::Purple),

                        TextEntry::make('updated_at')
                            ->label('Dernière modification')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::PencilSquare),
                    ]),
            ]);
    }
}
