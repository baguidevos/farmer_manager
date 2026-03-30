<?php

namespace App\Filament\Resources\LotAliments\Pages;

use App\Filament\Resources\LotAliments\LotAlimentResource;
use App\Filament\Resources\LotAliments\Widgets\LotAlimentStatsWidget;
use App\Filament\Resources\Distributions\DistributionResource;
use App\Models\LotAliment;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class ViewLotAliment extends ViewRecord
{
    protected static string $resource = LotAlimentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('distribuer')
                ->label('Distribuer')
                ->icon(Heroicon::Truck)
                ->color(Color::Green)
                ->url(fn($record) => DistributionResource::getUrl('create', [
                    'lot_aliment_id' => $record->id,
                ]))
                ->visible(fn($record) => $record->quantite_restante_kg > 0),

            Action::make('dupliquer')
                ->label('Dupliquer')
                ->icon(Heroicon::DocumentDuplicate)
                ->color(Color::Blue)
                ->action('duplicate'),

            EditAction::make()
                ->icon(Heroicon::PencilSquare),

            Action::make('historique')
                ->label('Distributions')
                ->icon(Heroicon::Clock)
                ->color(Color::Purple)
                ->url(fn($record) => DistributionResource::getUrl('index', [
                    'filters' => [
                        'lot_aliment_id' => ['value' => $record->id],
                    ],
                ])),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            LotAlimentStatsWidget::make(['record' => $this->record]),
        ];
    }
}
