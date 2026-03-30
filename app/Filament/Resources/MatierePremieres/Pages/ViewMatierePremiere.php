<?php

namespace App\Filament\Resources\MatierePremieres\Pages;

use App\Filament\Resources\MatierePremieres\MatierePremiereResource;
use App\Filament\Resources\MatierePremieres\Widgets\MatierePremiereStatsWidget;
use App\Filament\Resources\MouvementStocks\MouvementStockResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class ViewMatierePremiere extends ViewRecord
{
    protected static string $resource = MatierePremiereResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('entree_stock')
                ->label('Entrée de stock')
                ->icon(Heroicon::ArrowDownTray)
                ->color(Color::Green)
                ->url(fn($record) => MouvementStockResource::getUrl('create', [
                    'matiere_id' => $record->id,
                    'type' => 'entree',
                ])),

            Action::make('sortie_stock')
                ->label('Sortie de stock')
                ->icon(Heroicon::ArrowUpTray)
                ->color(Color::Orange)
                ->url(fn($record) => MouvementStockResource::getUrl('create', [
                    'matiere_id' => $record->id,
                    'type' => 'sortie',
                ])),

            EditAction::make()
                ->icon(Heroicon::PencilSquare),

            Action::make('historique')
                ->label('Historique')
                ->icon(Heroicon::Clock)
                ->color(Color::Blue)
                ->url(MouvementStockResource::getUrl('index', [
                    'filters' => [
                        'matiere_id' => ['value' => $this->record->id],
                    ],
                ])),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            MatierePremiereStatsWidget::make(['record' => $this->record]),
        ];
    }
}
