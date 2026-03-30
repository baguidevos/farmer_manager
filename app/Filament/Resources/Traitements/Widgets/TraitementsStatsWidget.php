<?php

namespace App\Filament\Resources\Traitements\Widgets;

use App\Filament\Resources\Traitements\Pages\ListTraitements;
use App\Models\Traitement;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class TraitementsStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;


       protected function getTablePage(): string
    {
        return ListTraitements::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();
        
        $totalTraitements = $query->count();
        $traitementsEnCours = $query->where('date_fin', '>=', now())->count();
        $attentesActives = $query->where('fin_attente_viande', '>=', now())->count();
        $coutTotal = $query->sum('cout_eur');

        return [
            Stat::make('Total Traitements', $totalTraitements)
                ->description('Historique complet')
                ->color(Color::Blue)
                ->icon(Heroicon::Beaker),

            Stat::make('En Cours', $traitementsEnCours)
                ->description('Traitements actifs')
                ->color($traitementsEnCours > 0 ? Color::Orange : Color::Green)
                ->icon($traitementsEnCours > 0 ? Heroicon::Clock : Heroicon::CheckCircle),

            Stat::make('Attentes Actives', $attentesActives)
                ->description('Délais viande en cours')
                ->color($attentesActives > 0 ? Color::Red : Color::Green)
                ->icon($attentesActives > 0 ? Heroicon::ExclamationCircle : Heroicon::CheckBadge),

            Stat::make('Coût Total', number_format($coutTotal, 2) . ' FCFA')
                ->description('Dépenses médicaments')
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
