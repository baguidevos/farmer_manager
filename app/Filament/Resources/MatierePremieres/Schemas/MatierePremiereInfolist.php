<?php

namespace App\Filament\Resources\MatierePremieres\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MatierePremiereInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('exploitation.id')
                    ->label('Exploitation'),
                TextEntry::make('nom'),
                TextEntry::make('categorie'),
                TextEntry::make('unite_mesure'),
                TextEntry::make('quantite_actuelle')
                    ->numeric(),
                TextEntry::make('seuil_alerte_quantite')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('seuil_alerte_jours')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('cout_unitaire_eur')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('cout_moyen_pondere')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('fournisseur')
                    ->placeholder('-'),
                TextEntry::make('code_fournisseur')
                    ->placeholder('-'),
                TextEntry::make('emplacement')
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
