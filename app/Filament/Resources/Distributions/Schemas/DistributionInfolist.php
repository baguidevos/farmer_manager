<?php

namespace App\Filament\Resources\Distributions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DistributionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation_id')
                    ->numeric(),
                TextEntry::make('lotAliment.id')
                    ->label('Lot aliment'),
                TextEntry::make('destinataire_type'),
                TextEntry::make('animal.id')
                    ->label('Animal')
                    ->placeholder('-'),
                TextEntry::make('lot.id')
                    ->label('Lot')
                    ->placeholder('-'),
                TextEntry::make('quantite_kg')
                    ->numeric(),
                TextEntry::make('quantite_par_animal_kg')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('nombre_animaux')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('date_distribution')
                    ->dateTime(),
                TextEntry::make('observateur')
                    ->placeholder('-'),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('enregistre_par')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
