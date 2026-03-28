<?php

namespace App\Filament\Resources\Deces\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DecesInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation_id')
                    ->numeric(),
                TextEntry::make('animal.id')
                    ->label('Animal'),
                TextEntry::make('date_deces')
                    ->dateTime(),
                TextEntry::make('cause'),
                TextEntry::make('cause_detail')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('prelevement_demande')
                    ->boolean(),
                TextEntry::make('numero_dossier_labo')
                    ->placeholder('-'),
                TextEntry::make('cout_eur')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('enregistre_par')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
