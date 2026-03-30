<?php

namespace App\Filament\Resources\Vaccinations\Widgets;

use App\Filament\Resources\Vaccinations\Pages\ListVaccinations;
use App\Models\Vaccination;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class VaccinationsStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;

       protected function getTablePage(): string
    {
        return ListVaccinations::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();
        
        $totalVaccinations = $query->count();
        $rappelsEffectues = $query->where('rappel_effectue', true)->count();
        $rappelsAPrendre = $query->where('rappel_effectue', false)
            ->where('date_rappel_prevu', '<=', now()->addDays(30))
            ->count();
        $coutTotal = $query->sum('cout_eur');

        return [
            Stat::make('Total Vaccinations', $totalVaccinations)
                ->description('Historique complet')
                ->color(Color::Blue)
                ->icon(Heroicon::EyeDropper),

            Stat::make('Rappels Effectués', $rappelsEffectues)
                ->description('Rappels faits')
                ->color(Color::Green)
                ->icon(Heroicon::CheckBadge),

            Stat::make('Rappels à Faire', $rappelsAPrendre)
                ->description('Sous 30 jours')
                ->color($rappelsAPrendre > 0 ? Color::Orange : Color::Green)
                ->icon($rappelsAPrendre > 0 ? Heroicon::ExclamationTriangle : Heroicon::CheckCircle),

            Stat::make('Coût Total', number_format($coutTotal, 2) . ' FCFA')
                ->description('Dépenses vaccins')
                ->color(Color::Purple)
                ->icon(Heroicon::Banknotes),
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
