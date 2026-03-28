<?php

namespace App\Filament\Resources\EspeceConfigs\Pages;

use App\Filament\Resources\EspeceConfigs\EspeceConfigResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEspeceConfig extends CreateRecord
{
    protected static string $resource = EspeceConfigResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
