<?php

namespace App\Filament\Resources\Distributions\Widgets;

use App\Filament\Resources\Distributions\Pages\ListDistributions;
use App\Models\Distribution;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class DistributionStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;

    protected function getTablePage(): string
    {
        return ListDistributions::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();

        $totalDistributions = $query->count();
        $totalQuantite = $query->sum('quantite_kg');
        $distributionsParAnimal = $query->where('destinataire_type', 'animal')->count();
        $distributionsParLot = $query->where('destinataire_type', 'lot')->count();
        $moyenneQuantite = $totalDistributions > 0 ? $totalQuantite / $totalDistributions : 0;

        return [
            Stat::make('Total Distributions', $totalDistributions)
                ->description('Historique complet')
                ->color(Color::Blue)
                ->icon(Heroicon::Truck),

            Stat::make('Quantité Distribuée', number_format($totalQuantite, 1) . ' kg')
                ->description('Total distribué')
                ->color(Color::Orange)
                ->icon(Heroicon::ArrowTrendingUp),

            Stat::make('Par Animal', $distributionsParAnimal)
                ->description('Distributions individuelles')
                ->color(Color::Purple)
                ->icon(Heroicon::Heart),

            Stat::make('Par Lot', $distributionsParLot)
                ->description('Distributions collectives')
                ->color(Color::Green)
                ->icon(Heroicon::CircleStack),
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
