<?php

namespace App\Filament\Resources\EvenementSantes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EvenementSanteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation_id')
                    ->numeric(),
                TextEntry::make('animal.id')
                    ->label('Animal'),
                TextEntry::make('type'),
                TextEntry::make('date_evenement')
                    ->dateTime(),
                TextEntry::make('statut'),
                TextEntry::make('diagnostic')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('veterinaire')
                    ->placeholder('-'),
                TextEntry::make('cout_eur')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('document_url')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('date_fin')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('enregistre_par')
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
