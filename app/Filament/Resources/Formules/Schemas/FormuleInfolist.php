<?php

namespace App\Filament\Resources\Formules\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FormuleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation.id')
                    ->label('Exploitation'),
                TextEntry::make('nom'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('espece_cible'),
                TextEntry::make('categorie_animaux')
                    ->placeholder('-'),
                TextEntry::make('proteines_pct')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('energie_mj')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('fibres_pct')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('calcium_g')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('phosphore_g')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('cout_kg_calcule')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('statut'),
                TextEntry::make('version')
                    ->numeric(),
                TextEntry::make('formuleParent.id')
                    ->label('Formule parent')
                    ->placeholder('-'),
                TextEntry::make('created_par')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
