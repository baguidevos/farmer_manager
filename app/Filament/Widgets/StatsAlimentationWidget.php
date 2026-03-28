<?php

namespace App\Filament\Widgets;

use App\Models\MatierePremiere;
use App\Models\LotAliment;
use App\Models\MouvementStock;
use App\Models\Distribution;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class StatsAlimentationWidget extends BaseWidget
{
    protected static ?int $sort = 7;

    protected int | string | array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getStats(): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Stock total (toutes matières premières)
        $stockTotal = MatierePremiere::sum('quantite_actuelle');
        $stockTotalLastMonth = MatierePremiere::whereMonth('updated_at', now()->subMonth()->month)
            ->sum('quantite_actuelle');

        // Matières avec stock bas (seuil < 10kg)
        $stockBas = MatierePremiere::where('quantite_actuelle', '<', 10)
            ->count();

        // Lots d'aliment en cours (non consommés)
        // $lotsEnCours = LotAliment::whereNull('date_consommation')
        //     ->whereDate('date_peremption', '>=', now())
        //     ->count();

        // // Lots d'aliment expirés ou bientôt expirés (7 jours)
        // $lotsExpires = LotAliment::whereDate('date_peremption', '<', now()->addDays(7))
        //     ->whereNull('date_consommation')
        //     ->count();

        // Distributions ce mois
        $distributionsMois = Distribution::whereMonth('date_distribution', $currentMonth)
            ->whereYear('date_distribution', $currentYear)
            ->count();

        // Mouvements de stock ce mois (entrées)
        $entreesStock = MouvementStock::where('type', 'entree')
            ->whereMonth('date_mouvement', $currentMonth)
            ->whereYear('date_mouvement', $currentYear)
            ->sum('quantite');

        // Mouvements de stock ce mois (sorties)
        $sortiesStock = MouvementStock::where('type', 'sortie')
            ->whereMonth('date_mouvement', $currentMonth)
            ->whereYear('date_mouvement', $currentYear)
            ->sum('quantite');

        return [
            Stat::make('📦 Stock Total', number_format($stockTotal, 1) . ' kg')
                ->description($stockTotal > 0 
                    ? ($stockBas > 0 ? "{$stockBas} matières avec stock bas" : "Stock suffisant")
                    : "Aucun stock")
                ->descriptionColor($stockBas > 0 ? 'warning' : 'success')
                ->color($stockBas > 0 ? 'warning' : 'success')
                ->icon(Heroicon::OutlinedCircleStack),

            // Stat::make('🥣 Lots en cours', $lotsEnCours)
            //     ->description($lotsExpires > 0 
            //         ? "⚠️ {$lotsExpires} lots à consommer rapidement" 
            //         : "Tous les lots sont conformes")
            //     ->descriptionColor($lotsExpires > 0 ? 'warning' : 'success')
            //     ->color('primary')
            //     ->icon(Heroicon::OutlineBowl),

            Stat::make('📊 Distributions ce mois', $distributionsMois)
                ->description(number_format($sortiesStock, 1) . ' kg distribués')
                ->descriptionColor('info')
                ->color('info')
                ->icon(Heroicon::OutlinedArrowRightCircle),

            Stat::make('📥 Entrées stock', number_format($entreesStock, 1) . ' kg')
                ->description("Ce mois-ci")
                ->descriptionColor($entreesStock >= $sortiesStock ? 'success' : 'warning')
                ->color($entreesStock >= $sortiesStock ? 'success' : 'warning')
                ->icon(Heroicon::OutlinedArrowDownTray),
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
