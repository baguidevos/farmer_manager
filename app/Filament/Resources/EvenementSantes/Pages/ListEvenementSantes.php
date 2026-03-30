<?php

namespace App\Filament\Resources\EvenementSantes\Pages;

use App\Filament\Resources\EvenementSantes\EvenementSanteResource;
use App\Filament\Resources\EvenementSantes\Widgets\EvenementSanteStatsWidget;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListEvenementSantes extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = EvenementSanteResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            EvenementSanteStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouvel Événement')
                ->icon('heroicon-o-plus'),
        ];
    }
}
