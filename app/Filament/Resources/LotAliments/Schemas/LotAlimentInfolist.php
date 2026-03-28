<?php

namespace App\Filament\Resources\LotAliments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LotAlimentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation.id')
                    ->label('Exploitation'),
                TextEntry::make('formule.id')
                    ->label('Formule'),
                TextEntry::make('reference'),
                TextEntry::make('quantite_preparee_kg')
                    ->numeric(),
                TextEntry::make('quantite_restante_kg')
                    ->numeric(),
                TextEntry::make('date_preparation')
                    ->dateTime(),
                TextEntry::make('emplacement')
                    ->placeholder('-'),
                TextEntry::make('cout_total_eur')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('prepare_par')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
