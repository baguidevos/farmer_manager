<?php

namespace App\Filament\Widgets;

use App\Models\Animal;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class EvolutionEffectifWidget extends ChartWidget
{
    protected ?string $heading = 'Évolution de l\'Effectif';
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        // $tenantId = auth()->user()->currentTenantId();

        // if (!$tenantId) {
        //     return ['labels' => [], 'datasets' => []];
        // }

        // 12 derniers mois
        $labels = [];
        $dataTotal = [];
        $dataNaissances = [];
        $dataDeces = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthLabel = $date->translatedFormat('M Y');
            $labels[] = $monthLabel;

            // Effectif cumulé à la fin du mois
            $total = Animal::whereNull('archived_at')
                ->whereDate('created_at', '<=', $date->endOfMonth())
                ->count();

            // Naissances du mois
            $naissances = Animal::whereNotNull('date_naissance')
                ->whereMonth('date_naissance', $date->month)
                ->whereYear('date_naissance', $date->year)
                ->count();

            // Décès du mois
            $deces = DB::table('deces')

                ->whereMonth('date_deces', $date->month)
                ->whereYear('date_deces', $date->year)
                ->count();

            $dataTotal[] = $total;
            $dataNaissances[] = $naissances;
            $dataDeces[] = $deces;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Effectif Total',
                    'data' => $dataTotal,
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'tension' => 0.4,
                    'fill' => true,
                ],
                [
                    'label' => 'Naissances',
                    'data' => $dataNaissances,
                    'borderColor' => '#3B82F6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'tension' => 0.4,
                    'fill' => false,
                ],
                [
                    'label' => 'Décès',
                    'data' => $dataDeces,
                    'borderColor' => '#EF4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'tension' => 0.4,
                    'fill' => false,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'position' => 'top',
                ],
                'tooltip' => [
                    'mode' => 'index',
                    'intersect' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 50,
                    ],
                ],
            ],
            'interaction' => [
                'mode' => 'nearest',
                'axis' => 'x',
                'intersect' => false,
            ],
        ];
    }

    protected function getFilters(): ?array
    {
        return [
            '12_months' => '12 derniers mois',
            '6_months' => '6 derniers mois',
            '30_days' => '30 derniers jours',
        ];
    }

    protected function filterData(array $data): array
    {
        // Implémenter le filtrage selon la période sélectionnée
        return $data;
    }
}