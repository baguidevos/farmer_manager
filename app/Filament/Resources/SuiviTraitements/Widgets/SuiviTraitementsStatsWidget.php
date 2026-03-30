<?php

namespace App\Filament\Resources\SuiviTraitements\Widgets;

use App\Filament\Resources\SuiviTraitements\Pages\ListSuiviTraitements;
use App\Models\SuiviTraitement;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class SuiviTraitementsStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;

    protected function getTablePage(): string
    {
        return ListSuiviTraitements::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();
        
        $totalSuivis = $query->count();
        $suivisAdministres = $query->where('administre', true)->count();
        $suivisEnAttente = $query->where('administre', false)->count();
        $tauxAdministration = $totalSuivis > 0 ? round(($suivisAdministres / $totalSuivis) * 100, 1) : 0;

        return [
            Stat::make('Total Suivis', $totalSuivis)
                ->description('Suivis de traitements')
                ->color(Color::Blue)
                ->icon(Heroicon::ClipboardDocumentCheck),

            Stat::make('Administrés', $suivisAdministres)
                ->description('Traitements donnés')
                ->color(Color::Green)
                ->icon(Heroicon::CheckCircle),

            Stat::make('En Attente', $suivisEnAttente)
                ->description('À administrer')
                ->color($suivisEnAttente > 0 ? Color::Orange : Color::Green)
                ->icon($suivisEnAttente > 0 ? Heroicon::ExclamationTriangle : Heroicon::CheckBadge),

            Stat::make('Taux d\'Administration', $tauxAdministration . ' %')
                ->description('Suivis effectués')
                ->color($tauxAdministration >= 80 ? Color::Green : Color::Orange)
                ->icon(Heroicon::ChartPie),
        ];
    }

    protected function getColumns(): int | array
    {
        return [
            'md' => 2,
            'xl' => 4,
        ];
    }
}
