<?php

namespace App\Filament\Resources\RapportGeneres\Pages;

use App\Filament\Resources\RapportGeneres\RapportGenereResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRapportGenere extends EditRecord
{
    protected static string $resource = RapportGenereResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
