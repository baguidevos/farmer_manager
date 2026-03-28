<?php

namespace App\Filament\Widgets;

use App\Models\Animal;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RepartitionEspeceWidget extends ChartWidget
{
    protected ?string $heading = 'Répartition par Espèce';
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 1,
    ];

    protected ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        // $tenantId = auth()->user()->currentTenantId();

        // if (!$tenantId) {
        //     return ['labels' => [], 'datasets' => []];
        // }

        $especes = Animal::whereNull('archived_at')
            ->select('espece', DB::raw('COUNT(*) as count'))
            ->groupBy('espece')
            ->pluck('count', 'espece');

        $labels = [];
        $data = [];
        $colors = [];

        $especeColors = [
            'bovin' => '#3B82F6',      // Blue
            'caprin' => '#10B981',     // Green
            'ovin' => '#F59E0B',       // Amber
            'volaille' => '#EF4444',   // Red
            'porcin' => '#EC4899',     // Pink
        ];

        $especeLabels = [
            'bovin' => '🐄 Bovins',
            'caprin' => '🐐 Caprins',
            'ovin' => '🐑 Ovins',
            'volaille' => '🐔 Volailles',
            'porcin' => '🐖 Porcins',
        ];

        $total = $especes->sum();

        foreach ($especes as $espece => $count) {
            $labels[] = $especeLabels[$espece] ?? $espece;
            $data[] = $count;
            $colors[] = $especeColors[$espece] ?? '#6B7280';
        }

        // Ajouter les pourcentages dans les labels
        $labelsWithPercent = [];
        foreach ($labels as $index => $label) {
            $percent = $total > 0 ? round(($data[$index] / $total) * 100, 1) : 0;
            $labelsWithPercent[] = "{$label} ({$percent}%)";
        }

        return [
            'labels' => $labelsWithPercent,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                    'hoverOffset' => 10,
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
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 15,
                    ],
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(context) {
                            let label = context.label || "";
                            let value = context.parsed || 0;
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return label + ": " + value + " (" + percentage + "%)";
                        }',
                    ],
                ],
            ],
            'cutout' => '60%',
        ];
    }
}