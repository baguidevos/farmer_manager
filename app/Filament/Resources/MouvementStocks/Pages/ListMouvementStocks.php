<?php

namespace App\Filament\Resources\MouvementStocks\Pages;

use App\Filament\Resources\MouvementStocks\MouvementStockResource;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListMouvementStocks extends ListRecords
{
    protected static string $resource = MouvementStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouveau Mouvement')
                ->icon('heroicon-o-plus'),

            Action::make('entree_rapide')
                ->label('Entrée Rapide')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(MouvementStockResource::getUrl('create', ['type' => 'entree'])),

            Action::make('sortie_rapide')
                ->label('Sortie Rapide')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('warning')
                ->url(MouvementStockResource::getUrl('create', ['type' => 'sortie'])),
        ];
    }
}
