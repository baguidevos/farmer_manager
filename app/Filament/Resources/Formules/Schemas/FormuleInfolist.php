<?php

namespace App\Filament\Resources\Formules\Schemas;

use App\Filament\Resources\Formules\FormuleResource;
use App\Models\Formule;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Support\Enums\FontWeight;

class FormuleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section Informations Principales
                Section::make('Informations Générales')
                    ->description('Identification et caractéristiques de la formule')
                    ->icon(Heroicon::InformationCircle)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('nom')
                            ->label('Nom de la formule')
                            ->weight(FontWeight::Bold)
                            ->size(TextSize::Large)
                            ->icon(Heroicon::Beaker),

                        TextEntry::make('statut')
                            ->label('Statut')
                            ->badge()
                            ->color(fn(string $state): array => match ($state) {
                                'active' => Color::Green,
                                'archivee' => Color::Gray,
                                'brouillon' => Color::Orange,
                                default => Color::Gray,
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'active' => '✅ Active',
                                'archivee' => '📦 Archivée',
                                'brouillon' => '📝 Brouillon',
                                default => $state,
                            })
                            ->icon(fn(string $state): Heroicon => match ($state) {
                                'active' => Heroicon::CheckCircle,
                                'archivee' => Heroicon::ArchiveBox,
                                'brouillon' => Heroicon::PencilSquare,
                                default => Heroicon::Document,
                            }),

                        TextEntry::make('version')
                            ->label('Version')
                            ->badge()
                            ->color(Color::Blue)
                            ->icon(Heroicon::DocumentText),

                        TextEntry::make('description')
                            ->label('Description')
                            ->placeholder('—')
                            ->columnSpanFull()
                            ->icon(Heroicon::DocumentText),

                        TextEntry::make('created_at')
                            ->label('Créée le')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::Calendar),

                        TextEntry::make('updated_at')
                            ->label('Modifiée le')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::PencilSquare),
                    ]),

                // Section Espèce et Catégorie
                Section::make('🐄 Espèce & Catégorie')
                    ->description('Cible de la formule')
                    ->icon(Heroicon::Heart)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('espece_cible')
                            ->label('Espèce cible')
                            ->badge()
                            ->color(fn(string $state): array => match ($state) {
                                'bovin' => Color::Blue,
                                'caprin' => Color::Orange,
                                'ovin' => Color::Amber,
                                'volaille' => Color::Red,
                                'porcin' => Color::Pink,
                                'mixte' => Color::Purple,
                                default => Color::Gray,
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'bovin' => '🐄 Bovin',
                                'caprin' => '🐐 Caprin',
                                'ovin' => '🐑 Ovin',
                                'volaille' => '🐔 Volaille',
                                'porcin' => '🐖 Porcin',
                                'mixte' => '🔄 Mixte',
                                default => $state,
                            })
                            ->icon(fn(string $state): Heroicon => match ($state) {
                                'bovin' => Heroicon::Heart,
                                'caprin' => Heroicon::Heart,
                                'ovin' => Heroicon::Heart,
                                'volaille' => Heroicon::Heart,
                                'porcin' => Heroicon::Heart,
                                default => Heroicon::Heart,
                            }),

                        TextEntry::make('categorie_animaux')
                            ->label('Catégorie d\'animaux')
                            ->badge()
                            ->color(Color::Sky)
                            ->formatStateUsing(fn(?string $state): string => match ($state) {
                                'croissance' => '📈 Croissance',
                                'engraissement' => '🐄 Engraissement',
                                'lactation' => '🥛 Lactation',
                                'reproduction' => '🐐 Reproduction',
                                'entretien' => '🏠 Entretien',
                                'démarrage' => '🐣 Démarrage',
                                default => '—',
                            })
                            ->icon(Heroicon::Tag),

                        TextEntry::make('exploitation.nom')
                            ->label('Exploitation')
                            ->icon(Heroicon::BuildingOffice)
                            ->color(Color::Purple),
                    ]),

                // Section Valeurs Nutritionnelles
                Section::make('📊 Valeurs Nutritionnelles')
                    ->description('Composition nutritionnelle pour 1 kg de formule')
                    ->icon(Heroicon::ChartBar)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('proteines_pct')
                            ->label('Protéines')
                            ->formatStateUsing(fn(?float $state) => $state ? number_format($state, 2) . ' %' : '—')
                            ->color(Color::Blue)
                            ->icon(Heroicon::CircleStack),

                        TextEntry::make('energie_mj')
                            ->label('Énergie')
                            ->formatStateUsing(fn(?float $state) => $state ? number_format($state, 2) . ' MJ/kg' : '—')
                            ->color(Color::Orange)
                            ->icon(Heroicon::Bolt),

                        TextEntry::make('fibres_pct')
                            ->label('Fibres')
                            ->formatStateUsing(fn(?float $state) => $state ? number_format($state, 2) . ' %' : '—')
                            ->color(Color::Green)
                            ->icon(Heroicon::CircleStack),

                        TextEntry::make('matieres_grasses_pct')
                            ->label('Matières grasses')
                            ->formatStateUsing(fn(?float $state) => $state ? number_format($state, 2) . ' %' : '—')
                            ->color(Color::Yellow)
                            ->icon(Heroicon::CircleStack),
                    ]),

                // Section Minéraux
                Section::make('🧂 Minéraux')
                    ->description('Teneur en minéraux par kg de formule')
                    ->icon(Heroicon::Beaker)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('calcium_g')
                            ->label('Calcium')
                            ->formatStateUsing(fn(?float $state) => $state ? number_format($state, 2) . ' g/kg' : '—')
                            ->color(Color::Gray)
                            ->icon(Heroicon::CircleStack),

                        TextEntry::make('phosphore_g')
                            ->label('Phosphore')
                            ->formatStateUsing(fn(?float $state) => $state ? number_format($state, 2) . ' g/kg' : '—')
                            ->color(Color::Gray)
                            ->icon(Heroicon::CircleStack),

                        TextEntry::make('sel_g')
                            ->label('Sel (NaCl)')
                            ->formatStateUsing(fn(?float $state) => $state ? number_format($state, 2) . ' g/kg' : '—')
                            ->color(Color::Gray)
                            ->icon(Heroicon::CircleStack),
                    ]),

                // Section Ingrédients
                Section::make('🌾 Ingrédients')
                    ->description('Composition de la formule pour 100 kg')
                    ->icon(Heroicon::CircleStack)
                    ->schema([
                        RepeatableEntry::make('ingredients')
                            ->columns(5)
                            ->table([
                                TableColumn::make('Matière'),
                                TableColumn::make('Quantité en Kg'),
                                TableColumn::make('Pourcentage'),
                                TableColumn::make('Ordre'),
                                TableColumn::make('Catégorie'),
                            ])
                            ->schema([
                                TextEntry::make('matiere.nom')
                                    ->label('Matière')
                                    ->weight(FontWeight::Bold)
                                    ->icon(Heroicon::Tag),

                                TextEntry::make('quantite_kg')
                                    ->label('Quantité')
                                    ->formatStateUsing(fn($record) => number_format($record->quantite_kg, 2) . ' kg')
                                    ->color(Color::Blue)
                                    ->icon(Heroicon::Scale),

                                TextEntry::make('pourcentage')
                                    ->label('Pourcentage')
                                    ->formatStateUsing(fn($record) => number_format($record->pourcentage, 2) . ' %')
                                    ->color(fn($record) =>$record->pourcentage >= 20 ? Color::Orange : Color::Gray)
                                    ->icon(Heroicon::ChartPie),

                                TextEntry::make('ordre')
                                    ->label('Ordre')
                                    ->badge()
                                    ->color(Color::Gray)
                                    ->icon(Heroicon::ArrowTrendingUp),

                                TextEntry::make('matiere.categorie')
                                    ->label('Catégorie')
                                    ->badge()
                                    ->color(fn($record): array => match ($record->matiere?->categorie) {
                                        'cereale' => Color::Amber,
                                        'tourteau' => Color::Blue,
                                        'mineral' => Color::Sky,
                                        'vitamine' => Color::Green,
                                        'fourrage' => Color::Emerald,
                                        'additif' => Color::Rose,
                                        default => Color::Gray,
                                    })
                                    ->formatStateUsing(fn($record): string => match ($record->matiere?->categorie) {
                                        'cereale' => '🌾 Céréale',
                                        'tourteau' => '🫘 Tourteau',
                                        'mineral' => '🧂 Minéral',
                                        'vitamine' => '💊 Vitamine',
                                        'fourrage' => '🌿 Fourrage',
                                        'additif' => '⚗️ Additif',
                                        default => 'Autre',
                                    }),
                            ])
                            ->placeholder('Aucun ingrédient dans cette formule.'),

                        // Total section
                        Section::make('Totaux')
                            ->columns(3)
                            ->schema([
                                TextEntry::make('total_quantite')
                                    ->label('Total Quantité')
                                    ->state(
                                        fn(Formule $record) =>
                                        number_format($record->ingredients()->sum('quantite_kg'), 2) . ' kg'
                                    )
                                    ->color(
                                        fn(Formule $record): array =>
                                        $record->ingredients()->sum('quantite_kg') == 100 ? Color::Green : Color::Orange
                                    )
                                    ->icon(Heroicon::Scale),

                                TextEntry::make('total_pourcentage')
                                    ->label('Total Pourcentage')
                                    ->state(
                                        fn(Formule $record) =>
                                        number_format($record->ingredients()->sum('pourcentage'), 2) . ' %'
                                    )
                                    ->color(
                                        fn(Formule $record): array =>
                                        $record->ingredients()->sum('pourcentage') == 100 ? Color::Green : Color::Orange
                                    )
                                    ->icon(Heroicon::ChartPie),

                                TextEntry::make('ingredients_count')
                                ->counts('ingredients')
                                    ->label('Nombre d\'ingrédients')
                                    ->color(Color::Blue)
                                    ->icon(Heroicon::CircleStack),
                            ]),
                    ]),

                // Section Coûts
                Section::make('💰 Coûts')
                    ->description('Coûts de production')
                    ->icon(Heroicon::Banknotes)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('cout_kg_calcule')
                            ->label('Coût calculé au kg')
                            ->formatStateUsing(
                                fn(?float $state) =>
                                $state ? number_format($state, 2) . ' FCFA/kg' : '—'
                            )
                            ->color(Color::Green)
                            ->icon(Heroicon::Calculator),

                        TextEntry::make('cout_kg_manuel')
                            ->label('Coût manuel')
                            ->formatStateUsing(
                                fn(?float $state) =>
                                $state ? number_format($state, 2) . ' FCFA/kg' : '—'
                            )
                            ->color(Color::Blue)
                            ->icon(Heroicon::PencilSquare),

                        TextEntry::make('cout_lot_100kg')
                            ->label('Coût pour 100 kg')
                            ->formatStateUsing(
                                fn(Formule $record) =>
                                $record->cout_kg_calcule
                                ? number_format($record->cout_kg_calcule * 100, 2) . ' FCFA'
                                : '—'
                            )
                            ->color(Color::Purple)
                            ->icon(Heroicon::Banknotes),
                    ]),

                // Section Historique des Lots Produits
                Section::make('📦 Historique des Lots Produits')
                    ->description('Derniers lots d\'aliment produits avec cette formule')
                    ->icon(Heroicon::CircleStack)
                    ->schema([
                        RepeatableEntry::make('lotsAliment')
                            ->columns(4)
                            ->grid()
                            ->schema([
                                TextEntry::make('reference')
                                    ->label('Référence')
                                    ->weight(FontWeight::Bold)
                                    ->icon(Heroicon::Hashtag),

                                TextEntry::make('quantite_preparee_kg')
                                    ->label('Quantité')
                                    ->formatStateUsing(fn($record) => number_format($record->quantite_preparee_kg, 2) . ' kg')
                                    ->color(Color::Blue)
                                    ->icon(Heroicon::Scale),

                                TextEntry::make('quantite_restante_kg')
                                    ->label('Restant')
                                    ->formatStateUsing(fn($record) => number_format($record->quantite_restante_kg, 2) . ' kg')
                                    ->color(
                                        fn($record): array =>
                                        $record->quantite_restante_kg > 0 ? Color::Green : Color::Gray
                                    )
                                    ->icon(Heroicon::CircleStack),

                                TextEntry::make('date_preparation')
                                    ->label('Date')
                                    ->dateTime('d/m/Y')
                                    ->icon(Heroicon::Calendar),
                            ])
                            // ->actions([
                            //     Action::make('view_lot')
                            //         ->icon(Heroicon::Eye)
                            //         ->color(Color::Blue)
                            //         ->url(fn($record) => \App\Filament\Resources\LotAliments\LotAlimentResource::getUrl('view', ['record' => $record])),
                            // ])
                            ->placeholder('Aucun lot produit avec cette formule.'),
                    ]),

                // Section Gestion
                Section::make('👤 Gestion')
                    ->description('Informations de gestion')
                    ->icon(Heroicon::UserGroup)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('createdBy.prenom')
                            ->label('Créée par')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->createdBy?->prenom . ' ' . $record->createdBy?->nom ?? '—'
                            )
                            ->icon(Heroicon::User),

                        TextEntry::make('formuleParent.nom')
                            ->label('Formule parent')
                            ->placeholder('—')
                            ->icon(Heroicon::DocumentDuplicate)
                            ->url(
                                fn($record) =>
                                $record->formuleParent
                                ? FormuleResource::getUrl('view', ['record' => $record->formuleParent])
                                : null
                            ),

                        TextEntry::make('updated_at')
                            ->label('Dernière modification')
                            ->dateTime('d/m/Y à H:i')
                            ->icon(Heroicon::Clock),
                    ]),
            ]);
    }
}
