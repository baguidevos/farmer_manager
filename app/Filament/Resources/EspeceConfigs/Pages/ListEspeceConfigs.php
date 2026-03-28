<?php

namespace App\Filament\Resources\EspeceConfigs\Pages;

use App\Filament\Resources\EspeceConfigs\EspeceConfigResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEspeceConfigs extends ListRecords
{
    protected static string $resource = EspeceConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouvelle configuration')
                ->icon('heroicon-o-plus'),
        ];
    }
}
