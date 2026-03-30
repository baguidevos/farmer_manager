<?php

namespace App\Filament\Resources\LotAliments\Widgets;

use App\Filament\Resources\LotAliments\LotAlimentResource;
use App\Filament\Resources\LotAliments\Pages\ListLotAliments;
use App\Models\LotAliment;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class LotAlimentStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;

    protected function getTableRecords(): int
    {
        return $this->getPageTableQuery()->count();
    }

     protected function getTablePage(): string
    {
        return ListLotAliments::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();

        $totalPrepares = $query->sum('quantite_preparee_kg');
        $totalRestants = $query->sum('quantite_restante_kg');
        $totalConsommes = $totalPrepares - $totalRestants;
        $lotsDisponibles = $query->where('quantite_restante_kg', '>', 0)->count();
        $totalDistributions = $query->with('distributions')->get()->sum(fn($lot) => $lot->distributions->count());

        $tauxConsommation = $totalPrepares > 0 ? round(($totalConsommes / $totalPrepares) * 100, 1) : 0;

        return [
            Stat::make('Lots Produits', $this->getPageTableQuery()->count())
                ->description('Total historique')
                ->color(Color::Blue)
                ->icon(Heroicon::CircleStack),

            Stat::make('Quantité Préparée', number_format($totalPrepares, 1) . ' kg')
                ->description('Production totale')
                ->color(Color::Purple)
                ->icon(Heroicon::ArrowDownTray),

            Stat::make('Quantité Restante', number_format($totalRestants, 1) . ' kg')
                ->description("{$lotsDisponibles} lots disponibles")
                ->color($lotsDisponibles > 0 ? Color::Green : Color::Gray)
                ->icon($lotsDisponibles > 0 ? Heroicon::CheckCircle : Heroicon::XCircle),

            Stat::make('Consommation', number_format($totalConsommes, 1) . ' kg')
                ->description($tauxConsommation . '% consommé')
                ->color($tauxConsommation > 0 ? Color::Orange : Color::Gray)
                ->icon(Heroicon::ArrowTrendingUp),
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
