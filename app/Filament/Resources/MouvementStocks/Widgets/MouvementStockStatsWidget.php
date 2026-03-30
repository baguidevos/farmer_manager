<?php

namespace App\Filament\Resources\MouvementStocks\Widgets;

use App\Filament\Resources\MouvementStocks\Pages\ListMouvementStocks;
use App\Models\MouvementStock;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class MouvementStockStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;
    protected function getTablePage(): string
    {
        return ListMouvementStocks::class;
    }
    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();

        $totalMouvements = $query->count();
        $totalEntrees = $query->where('type', 'entree')->sum('quantite');
        $totalSorties = $query->where('type', 'sortie')->sum('quantite');
        $totalPertes = $query->whereIn('type', ['perte', 'ajustement'])->sum('quantite');
        $balance = $totalEntrees - $totalSorties - $totalPertes;

        return [
            Stat::make('Total Mouvements', $totalMouvements)
                ->description('Historique complet')
                ->color(Color::Blue)
                ->icon(Heroicon::ArrowTrendingUp),

            Stat::make('Entrées', number_format($totalEntrees, 1) . ' kg')
                ->description('Approvisionnements')
                ->color(Color::Green)
                ->icon(Heroicon::ArrowDownTray),

            Stat::make('Sorties', number_format($totalSorties, 1) . ' kg')
                ->description('Utilisations')
                ->color(Color::Orange)
                ->icon(Heroicon::ArrowUpTray),

            Stat::make('Balance', number_format($balance, 1) . ' kg')
                ->description($balance >= 0 ? 'Stock net positif' : 'Stock net négatif')
                ->color($balance >= 0 ? Color::Green : Color::Red)
                ->icon($balance >= 0 ? Heroicon::CheckCircle : Heroicon::ExclamationTriangle),
        ];
    }

    protected function getColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 4,
        ];
    }
}
