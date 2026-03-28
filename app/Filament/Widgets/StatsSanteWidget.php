<?php

namespace App\Filament\Widgets;

use App\Models\EvenementSante;
use App\Models\Traitement;
use App\Models\Vaccination;
use App\Models\Animal;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsSanteWidget extends BaseWidget
{
    protected static ?int $sort = 6;

    protected int | string | array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getStats(): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Traitements en cours
        $traitementsEnCours = Traitement::whereDate('date_debut', '<=', now())
            ->whereDate('date_fin', '>=', now())
            ->count();

        $traitementsLastMonth = Traitement::whereDate('date_debut', '<=', now()->subMonth())
            ->whereDate('date_fin', '>=', now()->subMonth())
            ->count();

        // Vaccinations ce mois
        $vaccinationsMois = Vaccination::whereMonth('date_vaccination', $currentMonth)
            ->whereYear('date_vaccination', $currentYear)
            ->count();

        $vaccinationsLastMonth = Vaccination::whereMonth('date_vaccination', now()->subMonth()->month)
            ->whereYear('date_vaccination', $currentYear)
            ->count();

        // Rappels de vaccination en retard
        $rappelsEnRetard = Vaccination::whereNotNull('date_rappel_prevu')
            ->where('date_rappel_prevu', '<', now())
            ->where('rappel_effectue', false)
            ->count();

        // Événements santé ce mois
        $evenementsMois = EvenementSante::whereMonth('date_evenement', $currentMonth)
            ->whereYear('date_evenement', $currentYear)
            ->count();

        // Animaux en traitement
        $animauxEnTraitement = Animal::whereHas('traitements', function ($query) {
            $query->whereDate('date_debut', '<=', now())
                ->whereDate('date_fin', '>=', now());
        })->count();

        return [
            Stat::make('🏥 Traitements en cours', $traitementsEnCours)
                ->description($traitementsEnCours > 0 
                    ? "{$animauxEnTraitement} animaux concernés" 
                    : "Aucun traitement en cours")
                ->descriptionColor($traitementsEnCours > 3 ? 'danger' : 'success')
                ->color($traitementsEnCours > 3 ? 'danger' : 'success')
                ->icon(Heroicon::OutlinedClipboardDocumentCheck),

            Stat::make('💉 Vaccinations ce mois', $vaccinationsMois)
                ->description($vaccinationsMois >= $vaccinationsLastMonth 
                    ? "+".($vaccinationsMois - $vaccinationsLastMonth)." vs mois dernier" 
                    : ($vaccinationsMois - $vaccinationsLastMonth)." vs mois dernier")
                ->descriptionColor($vaccinationsMois >= $vaccinationsLastMonth ? 'success' : 'warning')
                ->color('primary')
                ->icon(Heroicon::Heart),

            Stat::make('🔔 Rappels en retard', $rappelsEnRetard)
                ->description($rappelsEnRetard > 0 
                    ? "Action requise !" 
                    : "Tous les rappels sont à jour")
                ->descriptionColor($rappelsEnRetard > 0 ? 'danger' : 'success')
                ->color($rappelsEnRetard > 0 ? 'danger' : 'success')
                ->icon(Heroicon::OutlinedBellAlert),

            Stat::make('📋 Événements santé', $evenementsMois)
                ->description("Ce mois-ci")
                ->descriptionColor('info')
                ->color('info')
                ->icon(Heroicon::OutlinedDocumentText),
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
