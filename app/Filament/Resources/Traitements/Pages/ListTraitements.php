<?php

namespace App\Filament\Resources\Traitements\Pages;

use App\Filament\Resources\Traitements\TraitementResource;
use App\Filament\Resources\Traitements\Widgets\TraitementsStatsWidget;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListTraitements extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = TraitementResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            TraitementsStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouveau Traitement')
                ->icon('heroicon-o-plus'),
        ];
    }
}
