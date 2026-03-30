<?php

namespace App\Filament\Resources\MouvementStocks\Schemas;

use App\Models\MouvementStock;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Support\Enums\FontWeight;

class MouvementStockInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section Informations Principales
                Section::make('📋 Informations du Mouvement')
                    ->description('Détails du mouvement de stock')
                    ->icon(Heroicon::ClipboardDocument)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('matiere.nom')
                            ->label('Matière première')
                            ->weight(FontWeight::Bold)
                            ->size(TextSize::Large)
                            ->icon(Heroicon::CircleStack)
                            ->url(fn($record) => \App\Filament\Resources\MatierePremieres\MatierePremiereResource::getUrl('view', ['record' => $record->matiere])),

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
                                'ajustement' => '🔧 Ajustement',
                                'perte' => '⚠️ Perte',
                                default => $state,
                            })
                            ->icon(fn(string $state): Heroicon => match ($state) {
                                'entree' => Heroicon::ArrowDownTray,
                                'sortie' => Heroicon::ArrowUpTray,
                                'ajustement' => Heroicon::AdjustmentsHorizontal,
                                'perte' => Heroicon::ExclamationTriangle,
                                default => Heroicon::ArrowTrendingUp,
                            }),

                        TextEntry::make('date_mouvement')
                            ->label('Date et heure')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::Calendar),

                        TextEntry::make('quantite')
                            ->label('Quantité')
                            ->numeric()
                            ->suffix(fn($record) => ' ' . ($record->matiere?->unite_mesure ?? 'kg'))
                            ->size(TextSize::Large)
                            ->color(
                                fn($record): array =>
                                $record->type === 'entree' ? Color::Green : Color::Red
                            )
                            ->icon(
                                fn($record): Heroicon =>
                                $record->type === 'entree' ? Heroicon::ArrowDownTray : Heroicon::ArrowUpTray
                            ),

                        TextEntry::make('cout_unitaire_eur')
                            ->label('Coût unitaire')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->cout_unitaire_eur
                                ? number_format($record->cout_unitaire_eur, 4) . ' FCFA/' . ($record->matiere?->unite_mesure ?? 'kg')
                                : '—'
                            )
                            ->icon(Heroicon::CurrencyEuro),

                        TextEntry::make('cout_total')
                            ->label('Coût Total (Quantité × Coût unitaire)')
                            ->formatStateUsing(
                                fn(MouvementStock $record) =>
                                $record->cout_unitaire_eur && $record->quantite
                                ? number_format($record->quantite * $record->cout_unitaire_eur, 2) . ' FCFA'
                                : '—'
                            )
                            ->color(Color::Blue)
                            ->icon(Heroicon::Banknotes),

                        TextEntry::make('motif')
                            ->label('Motif / Description')
                            ->placeholder('—')
                            ->columnSpanFull()
                            ->icon(Heroicon::DocumentText),

                        TextEntry::make('reference_externe')
                            ->label('Référence externe')
                            ->placeholder('—')
                            ->icon(Heroicon::Hashtag),

                        TextEntry::make('lotAliment.reference')
                            ->label('Lot d\'aliment lié')
                            ->placeholder('—')
                            ->icon(Heroicon::CircleStack)
                            ->url(
                                fn($record) =>
                                $record->lotAliment
                                ? \App\Filament\Resources\LotAliments\LotAlimentResource::getUrl('view', ['record' => $record->lotAliment])
                                : null
                            ),

                        TextEntry::make('enregistrePar.prenom')
                            ->label('Enregistré par')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->enregistrePar?->prenom . ' ' . $record->enregistrePar?->nom ?? '—'
                            )
                            ->icon(Heroicon::User),
                    ]),

                // Section Contexte
                Section::make('📊 Contexte')
                    ->description('Informations contextuelles du mouvement')
                    ->icon(Heroicon::ChartBar)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('exploitation.nom')
                            ->label('Exploitation')
                            ->placeholder('—')
                            ->color(Color::Purple)
                            ->icon(Heroicon::BuildingOffice),

                        TextEntry::make('matiere.categorie')
                            ->label('Catégorie MP')
                            ->placeholder('—')
                            ->badge()
                            ->color(Color::Amber)
                            ->icon(Heroicon::Tag),

                        TextEntry::make('matiere.emplacement')
                            ->label('Emplacement')
                            ->placeholder('—')
                            ->color(Color::Gray)
                            ->icon(Heroicon::MapPin),
                    ]),

                // Section Impact Stock
                Section::make('📈 Impact sur le Stock')
                    ->description('Effet du mouvement sur le stock de la matière')
                    ->icon(Heroicon::ArrowTrendingUp)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('stock_avant')
                            ->label('Stock Avant')
                            ->formatStateUsing(
                                fn(MouvementStock $record) =>
                                self::getStockAvant($record) . ' ' . ($record->matiere?->unite_mesure ?? 'kg')
                            )
                            ->color(Color::Gray)
                            ->icon(Heroicon::CircleStack),

                        TextEntry::make('variation')
                            ->label('Variation')
                            ->formatStateUsing(
                                fn(MouvementStock $record) =>
                                ($record->type === 'entree' ? '+' : '-') . number_format($record->quantite, 3) . ' ' . ($record->matiere?->unite_mesure ?? 'kg')
                            )
                            ->color(fn(MouvementStock $record): array => $record->type === 'entree' ? Color::Green : Color::Red)
                            ->icon(fn(MouvementStock $record): Heroicon => $record->type === 'entree' ? Heroicon::Plus : Heroicon::Minus),

                        TextEntry::make('matiere.quantite_actuelle')
                            ->label('Stock Après')
                            ->formatStateUsing(
                                fn(MouvementStock $record) =>
                                number_format($record->matiere?->quantite_actuelle ?? 0, 3) . ' ' . ($record->matiere?->unite_mesure ?? 'kg')
                            )
                            ->color(fn(MouvementStock $record): array =>self::getStockApresColor($record))
                            ->icon(fn(MouvementStock $record): Heroicon =>self::getStockApresIcon($record)),

                        TextEntry::make('etat_stock')
                            ->label('État Stock')
                            ->formatStateUsing(
                                fn(MouvementStock $record) =>
                               self::getStockEtat($record)
                            )
                            ->badge()
                            ->color(fn(MouvementStock $record): array =>self::getStockEtatColor($record))
                            ->icon(fn(MouvementStock $record): Heroicon =>self::getStockEtatIcon($record)),
                    ]),

                // Section Audit
                Section::make('🔍 Audit')
                    ->description('Informations de traçabilité')
                    ->icon(Heroicon::ShieldCheck)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::Calendar),

                        TextEntry::make('updated_at')
                            ->label('Mis à jour le')
                            ->dateTime('d/m/Y à H:i')
                            ->placeholder('—')
                            ->icon(Heroicon::PencilSquare),

                        TextEntry::make('id')
                            ->label('ID Mouvement')
                            ->formatStateUsing(fn($record) => '#' . $record->id)
                            ->icon(Heroicon::Hashtag),
                    ]),
            ]);
    }

    private static function getStockAvant(MouvementStock $record): string
    {
        $stockActuel = $record->matiere?->quantite_actuelle ?? 0;

        return match ($record->type) {
            'entree' => number_format($stockActuel - $record->quantite, 3),
            'sortie', 'perte' => number_format($stockActuel + $record->quantite, 3),
            'ajustement' => '—',
            default => number_format($stockActuel, 3),
        };
    }

    private static function getStockApresColor(MouvementStock $record): array
    {
        $stock = $record->matiere?->quantite_actuelle ?? 0;
        $seuil = $record->matiere?->seuil_alerte_quantite ?? null;

        if ($seuil && $stock <= $seuil * 0.5) {
            return Color::Red;
        }
        if ($seuil && $stock <= $seuil) {
            return Color::Orange;
        }
        return Color::Green;
    }

    private static function getStockApresIcon(MouvementStock $record): Heroicon
    {
        $stock = $record->matiere?->quantite_actuelle ?? 0;
        $seuil = $record->matiere?->seuil_alerte_quantite ?? null;

        if ($seuil && $stock <= $seuil * 0.5) {
            return Heroicon::ExclamationCircle;
        }
        if ($seuil && $stock <= $seuil) {
            return Heroicon::ExclamationTriangle;
        }
        return Heroicon::CheckCircle;
    }

    private static function getStockEtat(MouvementStock $record): string
    {
        
        $stock = $record->matiere?->quantite_actuelle ?? 0;
        $seuil = $record->matiere?->seuil_alerte_quantite ?? null;

        if (!$seuil) {
            return 'Non défini';
        }
        if ($stock <= $seuil * 0.5) {
            return 'Critique';
        }
        if ($stock <= $seuil) {
            return 'Alerte';
        }
        return 'OK';
    }

    private static function getStockEtatColor(MouvementStock $record): array
    {
        return match (self::getStockEtat($record)) {
            'Critique' => Color::Red,
            'Alerte' => Color::Orange,
            'OK' => Color::Green,
            default => Color::Gray,
        };
    }

    private static function getStockEtatIcon(MouvementStock $record): Heroicon
    {
        return match (self::getStockEtat($record)) {
            'Critique' => Heroicon::XCircle,
            'Alerte' => Heroicon::ExclamationTriangle,
            'OK' => Heroicon::CheckCircle,
            default => Heroicon::QuestionMarkCircle,
        };
    }
}
