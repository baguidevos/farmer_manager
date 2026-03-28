<?php

namespace App\Filament\Resources\RapportGeneres\Pages;

use App\Filament\Resources\RapportGeneres\RapportGenereResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRapportGeneres extends ListRecords
{
    protected static string $resource = RapportGenereResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouveau Rapport')
                ->icon('heroicon-o-plus'),

            Action::make('rapports_predefinis')
                ->label('Rapports Prédéfinis')
                ->icon('heroicon-o-light-bulb')
                ->color('warning')
                // ->modalContent(view('filament.resources.rapports-resource.pages.predefined-reports'))
                ,
        ];
    }
}
