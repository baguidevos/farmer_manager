<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class StatsDashborad extends BaseDashboard
{
    protected static \BackedEnum|string|null $navigationIcon = Heroicon::HomeModern;
    protected static ?string $title = 'Statistiques';
    protected static string $routePath = 'stats';
    protected static ?int $navigationSort = 1;
    protected static \UnitEnum|string|null $navigationGroup = 'Tableaux de bord';

    // protected string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\ActionsRapidesWidget::class,
            \App\Filament\Widgets\StatsEffectifWidget::class,
            \App\Filament\Widgets\StatsSanteWidget::class,
            \App\Filament\Widgets\StatsAlimentationWidget::class,
            \App\Filament\Widgets\RepartitionEspeceWidget::class,
            \App\Filament\Widgets\RepartitionLotWidget::class,
            // \App\Filament\Widgets\PlanningNaissancesWidget::class,
            \App\Filament\Widgets\AlertesStatsWidget::class,
            \App\Filament\Widgets\EvolutionEffectifWidget::class,
            // \App\Filament\Widgets\ActivitesRecentesWidget::class,
            \App\Filament\Widgets\AlertesRecentesWidget::class,








            // \App\Filament\Widgets\StatsEffectifWidget::class,
            // \App\Filament\Widgets\EvolutionEffectifWidget::class,
            // \App\Filament\Widgets\RepartitionEspeceWidget::class,
            // \App\Filament\Widgets\AlertesRecentesWidget::class,
            // \App\Filament\Widgets\ActionsRapidesWidget::class,
            // \App\Filament\Widgets\RepartitionLotWidget::class,
            // \App\Filament\Widgets\PlanningNaissancesWidget::class,
            // \App\Filament\Widgets\AlertesStatsWidget::class,
            // \App\Filament\Widgets\ActivitesRecentesWidget::class,
        ];
    }

    // public function getWidgetColumns(): int|array
    // {
    //     return [
    //         'md' => 2,
    //         'lg' => 4,
    //     ];
    // }
}