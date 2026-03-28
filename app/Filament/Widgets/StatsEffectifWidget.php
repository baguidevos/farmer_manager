<?php

namespace App\Filament\Widgets;

use App\Models\Animal;
use App\Models\Naissance;
use App\Models\Deces;
use App\Models\EvenementSante;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class StatsEffectifWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getStats(): array
    {
        // $tenantId = auth()->user()->currentTenantId();
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $lastMonth = now()->subMonth()->month;
        $lastYear = now()->year;

        // Effectif Total (animaux actifs)
        $effectifTotal = Animal::whereNull('archived_at')
            ->count();

        $effectifLastMonth = Animal::whereNull('archived_at')
            ->whereMonth('created_at', '<=', $lastMonth)
            ->count();

        $effectifVariation = $effectifTotal - $effectifLastMonth;
        $effectifVariationPercent = $effectifLastMonth > 0
            ? round(($effectifVariation / $effectifLastMonth) * 100, 1)
            : 0;

        // Naissances du Mois
        $naissancesMois = Naissance::whereMonth('date_naissance', $currentMonth)
            ->whereYear('date_naissance', $currentYear)
            ->count();

        $naissancesLastMonth = Naissance::whereMonth('date_naissance', $lastMonth)
            ->whereYear('date_naissance', $lastYear)
            ->count();

        $naissancesVariation = $naissancesMois - $naissancesLastMonth;

        // Décès du Mois
        $decesMois = Deces::whereMonth('date_deces', $currentMonth)
            ->whereYear('date_deces', $currentYear)
            ->count();

        $decesLastMonth = Deces::whereMonth('date_deces', $lastMonth)
            ->whereYear('date_deces', $lastYear)
            ->count();

        $decesVariation = $decesMois - $decesLastMonth;

        // Taux de Morbidité (animaux malades / effectif total)
        $animauxMalades = Animal::whereNull('archived_at')
            ->whereIn('etat_sante', ['malade', 'critique'])
            ->count();

        $tauxMorbidite = $effectifTotal > 0
            ? round(($animauxMalades / $effectifTotal) * 100, 1)
            : 0;

        $tauxMorbiditeLastMonth = DB::table('evenements_sante')
            ->whereMonth('date_evenement', $lastMonth)
            ->whereYear('date_evenement', $lastYear)
            ->whereIn('type', ['maladie', 'soin_curatif'])
            ->count();

        $morbiditeVariation = $tauxMorbidite - ($effectifLastMonth > 0
            ? round(($tauxMorbiditeLastMonth / $effectifLastMonth) * 100, 1)
            : 0);

        return [
            Stat::make('🐄 Effectif Total', number_format($effectifTotal))
                ->description($effectifVariation >= 0
                    ? "+{$effectifVariation} ce mois"
                    : "{$effectifVariation} ce mois")
                ->descriptionColor($effectifVariation >= 0 ? 'success' : 'danger')
                ->color($effectifVariation >= 0 ? 'success' : 'warning')
                ->icon(Heroicon::Bolt)
                ->chart($this->getEffectifChart()),

            Stat::make('🍼 Naissances du Mois', number_format($naissancesMois))
                ->description($naissancesVariation >= 0
                    ? "+{$naissancesVariation} vs mois dernier"
                    : "{$naissancesVariation} vs mois dernier")
                ->descriptionColor($naissancesVariation >= 0 ? 'success' : 'danger')
                ->color('primary')
                ->icon('heroicon-o-heart')
            // ->url(route('filament.admin.resources.naissances.index'))
            ,

            Stat::make('⚠️ Décès', number_format($decesMois))
                ->description($decesVariation <= 0
                    ? "{$decesVariation} vs mois dernier"
                    : "+{$decesVariation} vs mois dernier")
                ->descriptionColor($decesVariation <= 0 ? 'success' : 'danger')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
            // ->url(route('filament.admin.resources.deces.index'))
            ,

            Stat::make('🏥 Taux de Morbidité', "{$tauxMorbidite}%")
                ->description($morbiditeVariation <= 0
                    ? "-" . abs($morbiditeVariation) . "% vs mois dernier"
                    : "+{$morbiditeVariation}% vs mois dernier")
                ->descriptionColor($morbiditeVariation <= 0 ? 'success' : 'danger')
                ->color($tauxMorbidite > 5 ? 'danger' : ($tauxMorbidite > 2 ? 'warning' : 'success'))
                ->icon('heroicon-o-heart')
            // ->url(route('filament.admin.resources.animaux.index', ['tableFilters' => ['etat_sante' => 'malade']])),
        ];
    }

    /**
     * Génère un mini-chart pour l'évolution de l'effectif (6 derniers mois)
     */
    protected function getEffectifChart(): array
    {
        // if (!$tenantId) return [];

        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Animal::whereNull('archived_at')
                ->whereMonth('created_at', '<=', $date->month)
                ->whereYear('created_at', '<=', $date->year)
                ->count();
            $data[] = $count;
        }

        return $data;
    }

    protected function getColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 4,
        ];
    }
}