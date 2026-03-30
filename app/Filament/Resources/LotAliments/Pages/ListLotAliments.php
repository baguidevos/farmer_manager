<?php

namespace App\Filament\Resources\LotAliments\Pages;

use App\Filament\Resources\LotAliments\LotAlimentResource;
use App\Filament\Resources\LotAliments\Widgets\LotAlimentStatsWidget;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListLotAliments extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = LotAlimentResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            LotAlimentStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouveau Lot')
                ->icon('heroicon-o-plus'),
        ];
    }
}
