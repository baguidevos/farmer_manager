<?php

namespace App\Filament\Resources\Vaccinations\Pages;

use App\Filament\Resources\Vaccinations\VaccinationResource;
use App\Filament\Resources\Vaccinations\Widgets\VaccinationsStatsWidget;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListVaccinations extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = VaccinationResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            VaccinationsStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make()
            //     ->label('Nouvelle Vaccination')
            //     ->icon('heroicon-o-plus'),

            // Action::make('planning')
            //     ->label('Planning Rappels')
            //     ->icon('heroicon-o-calendar')
            //     ->color('warning')
            //     ->url(VaccinationResource::getUrl('index', ['tableFilters' => ['rappel_a_faire' => '1']])),
        ];
    }
}
