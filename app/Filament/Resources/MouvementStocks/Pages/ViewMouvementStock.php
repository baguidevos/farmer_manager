<?php

namespace App\Filament\Resources\MouvementStocks\Pages;

use App\Filament\Resources\MatierePremieres\MatierePremiereResource;
use App\Filament\Resources\MouvementStocks\MouvementStockResource;
use App\Filament\Resources\MouvementStocks\Widgets\MouvementStockStatsWidget;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class ViewMouvementStock extends ViewRecord
{
    protected static string $resource = MouvementStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->icon(Heroicon::PencilSquare)
                ->visible(fn($record) => $record->created_at->diffInHours() < 24),

            Action::make('voir_matiere')
                ->label('Voir matière')
                ->icon(Heroicon::ArrowRightCircle)
                ->color(Color::Blue)
                ->url(fn($record) => MatierePremiereResource::getUrl('view', ['record' => $record->matiere])),

            Action::make('voir_lot')
                ->label('Voir lot aliment')
                ->icon(Heroicon::CircleStack)
                ->color(Color::Purple)
                ->visible(fn($record) => $record->lot_aliment_id)
                ->url(fn($record) => \App\Filament\Resources\LotAliments\LotAlimentResource::getUrl('view', ['record' => $record->lotAliment])),

            Action::make('retour')
                ->label('Retour à la liste')
                ->icon(Heroicon::ArrowLeft)
                ->color(Color::Gray)
                ->url(MouvementStockResource::getUrl('index')),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            MouvementStockStatsWidget::make(['record' => $this->record]),
        ];
    }
}
