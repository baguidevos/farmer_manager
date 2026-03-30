<?php

namespace App\Filament\Resources\MatierePremieres\Schemas;

use App\Models\MatierePremiere;
use Filament\Infolists\Components\Actions;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\TextEntry\TextEntrySize;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Support\Enums\FontWeight;

class MatierePremiereInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section Informations Principales
                Section::make('Informations Générales')
                    ->description('Identification et caractéristiques de la matière première')
                    ->icon(Heroicon::InformationCircle)
                    ->columns(3)
                    ->components([
                        TextEntry::make('nom')
                            ->label('Nom')
                            ->weight(FontWeight::Bold)
                            ->size(TextSize::Large)
                            ->icon(Heroicon::Tag),

                        TextEntry::make('categorie')
                            ->label('Catégorie')
                            ->badge()
                            ->color(fn(string $state): array => match ($state) {
                                'cereale' => Color::Amber,
                                'tourteau' => Color::Blue,
                                'mineral' => Color::Sky,
                                'vitamine' => Color::Green,
                                'fourrage' => Color::Emerald,
                                'additif' => Color::Rose,
                                default => Color::Gray,
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'cereale' => '🌾 Céréales',
                                'tourteau' => '🫘 Tourteaux',
                                'mineral' => '🧂 Minéraux',
                                'vitamine' => '💊 Vitamines',
                                'fourrage' => '🌿 Fourrages',
                                'additif' => '⚗️ Additifs',
                                default => $state,
                            }),

                        TextEntry::make('unite_mesure')
                            ->label('Unité')
                            ->badge()
                            ->color(Color::Gray),

                        TextEntry::make('emplacement')
                            ->label('Emplacement')
                            ->icon(Heroicon::MapPin)
                            ->placeholder('—'),

                        IconEntry::make('actif')
                            ->label('Statut')
                            ->boolean()
                            ->trueColor(Color::Green)
                            ->falseColor(Color::Gray)
                            ->trueIcon(Heroicon::CheckCircle)
                            ->falseIcon(Heroicon::ArchiveBox),

                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::Calendar),
                    ]),

                // Section Stock et Alertes
                Section::make('📦 Stock et Alertes')
                    ->description('État actuel du stock et seuils d\'alerte')
                    ->icon(Heroicon::CircleStack)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('quantite_actuelle')
                            ->label('Stock Actuel')
                            ->formatStateUsing(
                                fn(MatierePremiere $record) =>
                                number_format($record->quantite_actuelle ?? 0, 2)
                            )
                            ->suffix(fn(MatierePremiere $record) => ' ' . ($record->unite_mesure ?? 'kg'))
                            ->color(
                                fn(MatierePremiere $record): array =>
                                $record->isCritique() ? Color::Red :
                                ($record->isEnAlerte() ? Color::Orange : Color::Green)
                            )
                            ->icon(
                                fn(MatierePremiere $record): Heroicon =>
                                $record->isCritique() ? Heroicon::ExclamationCircle :
                                ($record->isEnAlerte() ? Heroicon::ExclamationTriangle : Heroicon::CheckCircle)
                            ),

                        TextEntry::make('seuil_alerte_quantite')
                            ->label('Seuil d\'Alerte')
                            ->formatStateUsing(
                                fn(MatierePremiere $record) =>
                                $record->seuil_alerte_quantite ?? '—'
                            )
                            ->suffix(fn(MatierePremiere $record) => ' ' . ($record->unite_mesure ?? 'kg'))
                            ->color(Color::Orange)
                            ->icon(Heroicon::ExclamationTriangle),

                        TextEntry::make('seuil_alerte_jours')
                            ->label('Jours d\'Alerte')
                            ->placeholder('—')
                            ->color(Color::Blue)
                            ->icon(Heroicon::CalendarDays),

                        TextEntry::make('etat_stock')
                            ->label('État du Stock')
                            ->formatStateUsing(
                                fn(MatierePremiere $record): string =>
                                $record->isCritique() ? 'Critique' :
                                ($record->isEnAlerte() ? 'Alerte' : 'OK')
                            )
                            ->badge()
                            ->color(
                                fn(MatierePremiere $record): array =>
                                $record->isCritique() ? Color::Red :
                                ($record->isEnAlerte() ? Color::Orange : Color::Green)
                            )
                            ->icon(
                                fn(MatierePremiere $record): Heroicon =>
                                $record->isCritique() ? Heroicon::XCircle :
                                ($record->isEnAlerte() ? Heroicon::ExclamationTriangle : Heroicon::CheckCircle)
                            ),
                    ]),

                // Section Informations Économiques
                Section::make('💰 Informations Économiques')
                    ->description('Coûts et valorisation du stock')
                    ->icon(Heroicon::Banknotes)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('cout_unitaire_eur')
                            ->label('Coût Unitaire')
                            ->formatStateUsing(
                                fn(MatierePremiere $record) =>
                                $record->cout_unitaire_eur
                                ? number_format($record->cout_unitaire_eur, 2) . ' FCFA/' . ($record->unite_mesure ?? 'kg')
                                : '—'
                            )
                            ->color(Color::Blue)
                            ->icon(Heroicon::CurrencyEuro),

                        TextEntry::make('cout_moyen_pondere')
                            ->label('CMP(Coût Moyen Pondéré)')
                            ->formatStateUsing(
                                fn(MatierePremiere $record) =>
                                $record->cout_moyen_pondere
                                ? number_format($record->cout_moyen_pondere, 2) . ' FCFA/' . ($record->unite_mesure ?? 'kg')
                                : '—'
                            )
                            ->color(Color::Indigo)
                            ->icon(Heroicon::ChartBar),

                        TextEntry::make('valeur_stock')
                            ->label('Valeur Stock(Stock × CMP)')
                            ->formatStateUsing(
                                fn(MatierePremiere $record) =>
                                $record->quantite_actuelle && $record->cout_moyen_pondere
                                ? number_format($record->quantite_actuelle * $record->cout_moyen_pondere, 2) . ' FCFA'
                                : '—'
                            )
                            ->color(Color::Green)
                            ->icon(Heroicon::Banknotes),
                    ]),

                // Section Fournisseur
                Section::make('🚚 Fournisseur')
                    ->description('Informations sur le fournisseur principal')
                    ->icon(Heroicon::Truck)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('fournisseur')
                            ->label('Nom du fournisseur')
                            ->placeholder('—')
                            ->icon(Heroicon::BuildingOffice),

                        TextEntry::make('code_fournisseur')
                            ->label('Code fournisseur')
                            ->placeholder('—')
                            ->icon(Heroicon::Hashtag),
                    ]),

                // Section Créateur
                Section::make('👤 Gestion')
                    ->description('Informations de gestion')
                    ->icon(Heroicon::UserGroup)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('createur.prenom')
                            ->label('Créé par')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->createur?->prenom . ' ' . $record->createur?->nom
                            )
                            ->placeholder('—')
                            ->icon(Heroicon::User),

                        TextEntry::make('updated_at')
                            ->label('Dernière modification')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::PencilSquare),
                    ]),

                // Section Historique des Mouvements (10 derniers)
                Section::make('📋 Historique des Mouvements (10 derniers)')
                    ->description('Derniers mouvements de stock')
                    ->icon(Heroicon::Clock)
                    ->schema([
                        RepeatableEntry::make('lastMouvements')
                        ->label('Derniers mouvements')
                            ->columns(4)
                            // ->grid()
                            ->columnSpanFull()
                            ->table([
                                TableColumn::make('Date et heure du mouvement'),
                                TableColumn::make('Type'),
                                TableColumn::make('Quantité'),
                                TableColumn::make('Motif'),
                            ])
                            ->schema([
                                TextEntry::make('date_mouvement')
                                    ->label('Date')
                                    ->dateTime('d/m/Y H:i')
                                    ->icon(Heroicon::Calendar),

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
                                    ->numeric()
                                    ->suffix(' kg')
                                    ->color(
                                        fn($record): array =>
                                        $record->type === 'entree' ? Color::Green : Color::Red
                                    )
                                    ->icon(
                                        fn($record): Heroicon =>
                                        $record->type === 'entree' ? Heroicon::ArrowDownTray : Heroicon::ArrowUpTray
                                    ),

                                TextEntry::make('motif')
                                    ->label('Motif')
                                    ->limit(40)
                                    ->tooltip(fn($record) => $record->motif)
                                    ->icon(Heroicon::DocumentText),
                            ])
                            // ->actions([
                            //     Action::make('view')
                            //         ->icon(Heroicon::Eye)
                            //         ->color(Color::Blue)
                            //         ->url(fn($record) => \App\Filament\Resources\MouvementStocks\MouvementStockResource::getUrl('view', ['record' => $record])),
                            // ])
                            ->placeholder('Aucun mouvement enregistré pour cette matière première.'),
                    ]),
            ]);
    }
}
