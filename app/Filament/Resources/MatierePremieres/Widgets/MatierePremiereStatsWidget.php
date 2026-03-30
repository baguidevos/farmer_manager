<?php

namespace App\Filament\Resources\MatierePremieres\Widgets;

use App\Filament\Resources\MatierePremieres\Pages\ListMatierePremieres;
use App\Models\MatierePremiere;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Illuminate\Support\Facades\DB;

class MatierePremiereStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;


     protected function getTablePage(): string
    {
        return ListMatierePremieres::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();

        $totalStock = $query->sum('quantite_actuelle');
        $matieresEnAlerte = $query->whereNotNull('seuil_alerte_quantite')
            ->whereColumn('quantite_actuelle', '<=', 'seuil_alerte_quantite')
            ->count();
        $matieresCritiques = $query->whereNotNull('seuil_alerte_quantite')
            ->whereColumn('quantite_actuelle', '<=', DB::raw('seuil_alerte_quantite * 0.5'))
            ->count();
        $valeurStock = $query->get()->sum(fn($mp) => $mp->quantite_actuelle * ($mp->cout_moyen_pondere ?? 0));

        return [
            Stat::make('Stock Total', number_format($totalStock, 1) . ' kg')
                ->description('Toutes matières confondues')
                ->color(Color::Blue)
                ->icon(Heroicon::CircleStack),

            Stat::make('En Alerte', $matieresEnAlerte)
                ->description($matieresCritiques > 0 ? "{$matieresCritiques} critiques" : "Stock suffisant")
                ->color($matieresEnAlerte > 0 ? Color::Orange : Color::Green)
                ->icon($matieresEnAlerte > 0 ? Heroicon::ExclamationTriangle : Heroicon::CheckCircle),

            Stat::make('Valeur Stock', number_format($valeurStock, 0) . ' FCFA')
                ->description('Valorisation totale')
                ->color(Color::Green)
                ->icon(Heroicon::Banknotes),

            Stat::make('Matières', $query->count())
                ->description('Référencées')
                ->color(Color::Purple)
                ->icon(Heroicon::Tag),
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
