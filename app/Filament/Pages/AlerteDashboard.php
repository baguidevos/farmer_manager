<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class AlerteDashboard extends BaseDashboard
{
    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedBellAlert;
    protected static ?string $title = 'Alertes';
    protected static string $routePath = 'stats-alertes';
    protected static ?int $navigationSort = 3;
    protected static \UnitEnum|string|null $navigationGroup = 'Tableaux de bord';

    // protected string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\ActionsRapidesWidget::class,
            \App\Filament\Widgets\AlertesStatsWidget::class,
            \App\Filament\Widgets\AlertesRecentesWidget::class,
        ];
    }

    public function getWidgetColumns(): int|array
    {
        return [
            'md' => 2,
            'lg' => 4,
        ];
    }
}
