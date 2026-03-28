<?php

namespace App\Filament\Resources\Traitements\Schemas;

use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TraitementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Détails du Traitement')
                    ->schema([
                        TextEntry::make('animal.numero_identification'),
                        TextEntry::make('medicament'),
                        TextEntry::make('dosage'),
                        TextEntry::make('date_debut')->date('d/m/Y'),
                        TextEntry::make('date_fin')->date('d/m/Y'),
                        TextEntry::make('fin_attente_viande')->date('d/m/Y')->label('Fin Attente Viande'),
                        TextEntry::make('fin_attente_lait')->date('d/m/Y')->label('Fin Attente Lait'),
                    ])->columns(3),
            ]);
    }
}
