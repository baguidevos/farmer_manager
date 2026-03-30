<?php

namespace App\Filament\Resources\SuiviTraitements\Pages;

use App\Filament\Resources\SuiviTraitements\SuiviTraitementResource;
use App\Filament\Resources\SuiviTraitements\Widgets\SuiviTraitementsStatsWidget;
use App\Models\SuiviTraitement;
use App\Models\Traitement;
use Filament\Actions\Action;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListSuiviTraitements extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = SuiviTraitementResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            SuiviTraitementsStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generer_suivis')
                ->label('Générer les suivis du jour')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->action(function () {
                    $traitementsEnCours = Traitement::whereDate('date_debut', '<=', now())
                        ->whereDate('date_fin', '>=', now())
                        ->get();

                    $count = 0;
                    foreach ($traitementsEnCours as $traitement) {
                        $suivi = SuiviTraitement::firstOrCreate(
                            [
                                'traitement_id' => $traitement->id,
                                'date_suivi' => today(),
                            ],
                            [
                                'administre' => false,
                                'administre_par' => null,
                            ]
                        );

                        if ($suivi->wasRecentlyCreated) {
                            $count++;
                        }
                    }

                    if ($count > 0) {
                        session()->flash('success', "{$count} suivi(s) généré(s) pour aujourd'hui.");
                    } else {
                        session()->flash('info', 'Aucun nouveau suivi à générer.');
                    }
                }),
        ];
    }
}
