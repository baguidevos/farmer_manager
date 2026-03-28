<?php

namespace App\Filament\Resources\Naissances\Pages;

use App\Filament\Resources\Naissances\NaissanceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNaissances extends ListRecords
{
    protected static string $resource = NaissanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
