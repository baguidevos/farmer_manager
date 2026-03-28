<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class ActivitesDashboard extends BaseDashboard
{
    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static ?string $title = 'Activités';
    protected static string $routePath = 'stats-activites';
    protected static ?int $navigationSort = 2;
    protected static \UnitEnum|string|null $navigationGroup = 'Tableaux de bord';

    // protected string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\ActionsRapidesWidget::class,
            // \App\Filament\Widgets\ActivitesRecentesWidget::class,
            \App\Filament\Widgets\PlanningNaissancesWidget::class,
            \App\Filament\Widgets\AlertesRecentesWidget::class,
        ];
    }

    public function getWidgetColumns(): int|array
    {
        return [
            'md' => 2,
            'lg' => 3,
        ];
    }
}
