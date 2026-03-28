<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class RepartitionDashboard extends BaseDashboard
{
    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedChartPie;
    protected static ?string $title = 'Répartition';
    protected static string $routePath = 'stats-repartition';
    protected static ?int $navigationSort = 4;
    protected static \UnitEnum|string|null $navigationGroup = 'Tableaux de bord';

    // protected string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\StatsEffectifWidget::class,
            \App\Filament\Widgets\RepartitionEspeceWidget::class,
            \App\Filament\Widgets\PlanningNaissancesWidget::class,
            \App\Filament\Widgets\EvolutionEffectifWidget::class,
            \App\Filament\Widgets\RepartitionLotWidget::class,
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
