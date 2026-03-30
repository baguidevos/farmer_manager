<?php

namespace App\Filament\Resources\Distributions\Pages;

use App\Filament\Resources\Distributions\DistributionResource;
use App\Filament\Resources\Distributions\Widgets\DistributionStatsWidget;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListDistributions extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = DistributionResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            DistributionStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouvelle Distribution')
                ->icon('heroicon-o-plus'),
        ];
    }
}
