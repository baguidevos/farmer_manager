<?php

namespace App\Filament\Resources\EvenementSantes\Widgets;

use App\Filament\Resources\EvenementSantes\Pages\ListEvenementSantes;
use App\Models\EvenementSante;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class EvenementSanteStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;


       protected function getTablePage(): string
    {
        return ListEvenementSantes::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();
        
        $totalEvenements = $query->count();
        $evenementsOuverts = $query->whereIn('statut', ['ouvert', 'en_cours'])->count();
        $evenementsResolus = $query->where('statut', 'resolu')->count();
        $evenementsChroniques = $query->where('statut', 'chronique')->count();
        $coutTotal = $query->sum('cout_eur');

        return [
            Stat::make('Total Événements', $totalEvenements)
                ->description('Historique complet')
                ->color(Color::Blue)
                ->icon(Heroicon::ClipboardDocument),

            Stat::make('En Cours', $evenementsOuverts)
                ->description('À traiter')
                ->color($evenementsOuverts > 0 ? Color::Orange : Color::Green)
                ->icon($evenementsOuverts > 0 ? Heroicon::ExclamationTriangle : Heroicon::CheckCircle),

            Stat::make('Résolus', $evenementsResolus)
                ->description('Clôturés')
                ->color(Color::Green)
                ->icon(Heroicon::CheckBadge),

            Stat::make('Coût Total', number_format($coutTotal, 2) . ' FCFA')
                ->description('Dépenses sanitaires')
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
