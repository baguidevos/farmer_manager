<?php

namespace App\Filament\Widgets;

use App\Models\Alerte;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AlertesStatsWidget extends BaseWidget
{
    protected static ?int $sort = 10;

    protected int | string | array $columnSpan = [
        'md' => 2,
        'xl' => 'full',
    ];

    protected function getStats(): array
    {
        // Alertes actives
        $alertesActives = Alerte::where('statut', 'active')->count();

        // Alertes critiques actives
        $alertesCritiques = Alerte::where('statut', 'active')
            ->where('priorite', 'critical')
            ->count();

        // Alertes reconnues (en attente de résolution)
        $alertesReconnues = Alerte::where('statut', 'acknowledged')->count();

        // Alertes résolues ce mois
        $alertesResoluesMois = Alerte::where('statut', 'resolved')
            ->whereMonth('resolved_at', now()->month)
            ->whereYear('resolved_at', now()->year)
            ->count();

        // Temps moyen de résolution (en jours)
        $tempsMoyenResolution = Alerte::whereNotNull('resolved_at')
            ->whereNotNull('acknowledged_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, acknowledged_at, resolved_at)) as avg_hours')
            ->value('avg_hours');

        $tempsMoyenLabel = $tempsMoyenResolution 
            ? round($tempsMoyenResolution, 1) . 'h' 
            : 'N/A';

        return [
            Stat::make('🔴 Alertes Actives', $alertesActives)
                ->description($alertesCritiques > 0 
                    ? "⚠️ {$alertesCritiques} critiques" 
                    : "Aucune critique")
                ->descriptionColor($alertesCritiques > 0 ? 'danger' : 'success')
                ->color($alertesActives > 0 ? 'danger' : 'success')
                ->icon(Heroicon::OutlinedBellAlert),

            Stat::make('🟡 En Attente', $alertesReconnues)
                ->description("En cours de traitement")
                ->descriptionColor('warning')
                ->color('warning')
                ->icon(Heroicon::OutlinedEye),

            Stat::make('✅ Résolues ce mois', $alertesResoluesMois)
                ->description("Temps moyen: {$tempsMoyenLabel}")
                ->descriptionColor('success')
                ->color('success')
                ->icon(Heroicon::OutlinedCheckCircle),
        ];
    }

    // protected function getColumns(): int | array
    // {
    //     return [
    //         'md' => 2,
    //         'xl' => 4,
    //     ];
    // }
}
