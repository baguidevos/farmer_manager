<?php

namespace App\Filament\Resources\Formules\Pages;

use App\Filament\Resources\Formules\FormuleResource;
use App\Filament\Resources\Formules\Widgets\FormuleStatsWidget;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListFormules extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = FormuleResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            FormuleStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouvelle Formule')
                ->icon('heroicon-o-plus'),
        ];
    }
}
