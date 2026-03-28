<?php

namespace App\Filament\Widgets;

use App\Models\Animal;
use App\Models\Lot;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RepartitionLotWidget extends ChartWidget
{
    protected ?string $heading = 'Répartition par Lot';
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $lots = Lot::withCount('animaux')
            ->whereHas('animaux', fn ($q) => $q->whereNull('archived_at'))
            ->orderBy('animaux_count', 'desc')
            ->limit(10)
            ->get();

        $labels = $lots->pluck('nom')->toArray();
        $data = $lots->pluck('animaux_count')->toArray();

        // Couleurs dégradées
        $colors = [];
        $baseColors = [
            '#3B82F6', // Blue
            '#10B981', // Green
            '#F59E0B', // Amber
            '#EF4444', // Red
            '#8B5CF6', // Purple
            '#EC4899', // Pink
            '#14B8A6', // Teal
            '#F97316', // Orange
            '#6366F1', // Indigo
            '#84CC16', // Lime
        ];

        foreach (range(0, count($labels)) as $index) {
            $colors[] = $baseColors[$index % count($baseColors)];
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Nombre d\'animaux',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 1,
                    'borderRadius' => 4,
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
                    'display' => false,
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(context) {
                            return context.parsed.y + " animaux";
                        }',
                    ],
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                        'precision' => 0,
                    ],
                    'grid' => [
                        'display' => true,
                        'color' => 'rgba(0, 0, 0, 0.05)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }

    protected function getFilters(): ?array
    {
        return [
            'all' => 'Tous les lots',
            'top5' => 'Top 5',
            'top10' => 'Top 10',
        ];
    }
}
