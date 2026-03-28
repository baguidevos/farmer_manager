<?php

namespace App\Filament\Resources\Deces\Pages;

use App\Filament\Resources\Deces\DecesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDeces extends ListRecords
{
    protected static string $resource = DecesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
