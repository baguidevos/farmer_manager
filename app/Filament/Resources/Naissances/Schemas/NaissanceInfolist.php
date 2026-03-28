<?php

namespace App\Filament\Resources\Naissances\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class NaissanceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation_id')
                    ->numeric(),
                TextEntry::make('mere.id')
                    ->label('Mere'),
                TextEntry::make('pere.id')
                    ->label('Pere')
                    ->placeholder('-'),
                TextEntry::make('petit.id')
                    ->label('Petit')
                    ->placeholder('-'),
                TextEntry::make('date_naissance')
                    ->dateTime(),
                TextEntry::make('poids_naissance_kg')
                    ->numeric(),
                TextEntry::make('sexe'),
                TextEntry::make('etat_sante_naissance')
                    ->numeric(),
                TextEntry::make('type_mise_bas'),
                IconEntry::make('assistance_requise')
                    ->boolean(),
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
