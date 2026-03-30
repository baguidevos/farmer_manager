<?php

namespace App\Filament\Resources\MatierePremieres\Pages;

use App\Filament\Resources\MatierePremieres\MatierePremiereResource;
use App\Filament\Resources\MatierePremieres\Widgets\MatierePremiereStatsWidget;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListMatierePremieres extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = MatierePremiereResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            MatierePremiereStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouvelle Matière')
                ->icon('heroicon-o-plus'),
        ];
    }
}
