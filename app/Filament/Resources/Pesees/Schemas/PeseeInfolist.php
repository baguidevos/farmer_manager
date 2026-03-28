<?php

namespace App\Filament\Resources\Pesees\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PeseeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation_id')
                    ->numeric(),
                TextEntry::make('animal.id')
                    ->label('Animal'),
                TextEntry::make('poids_kg')
                    ->numeric(),
                TextEntry::make('date_pesee')
                    ->dateTime(),
                TextEntry::make('methode')
                    ->placeholder('-'),
                TextEntry::make('note_gmq')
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
