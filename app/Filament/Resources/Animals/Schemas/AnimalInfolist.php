<?php

namespace App\Filament\Resources\Animals\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AnimalInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation.id')
                    ->label('Exploitation'),
                TextEntry::make('lot.id')
                    ->label('Lot')
                    ->placeholder('-'),
                TextEntry::make('numero_identification'),
                TextEntry::make('numero_identification_uuid'),
                TextEntry::make('numero_officiel')
                    ->placeholder('-'),
                TextEntry::make('nom')
                    ->placeholder('-'),
                TextEntry::make('espece'),
                TextEntry::make('race')
                    ->placeholder('-'),
                TextEntry::make('sexe'),
                TextEntry::make('robe')
                    ->placeholder('-'),
                TextEntry::make('date_naissance')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('date_acquisition')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('origine')
                    ->placeholder('-'),
                TextEntry::make('prix_acquisition_eur')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('valeur_estimee_eur')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('poids_actuel_kg')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('etat_sante'),
                TextEntry::make('statut'),
                TextEntry::make('photo_url')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_par')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('archived_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
