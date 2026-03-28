<?php

namespace App\Filament\Resources\Lots\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LotInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation.id')
                    ->label('Exploitation'),
                TextEntry::make('numero_exploitation'),
                TextEntry::make('nom'),
                TextEntry::make('type'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('capacite_max')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('batiment')
                    ->placeholder('-'),
                IconEntry::make('actif')
                    ->boolean(),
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
