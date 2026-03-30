<?php

namespace App\Filament\Resources\Distributions\Pages;

use App\Filament\Resources\Distributions\DistributionResource;
use App\Filament\Resources\Distributions\Widgets\DistributionStatsWidget;
use App\Filament\Resources\LotAliments\LotAlimentResource;
use App\Filament\Resources\Animals\AnimalResource;
use App\Filament\Resources\Lots\LotResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class ViewDistribution extends ViewRecord
{
    protected static string $resource = DistributionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->icon(Heroicon::PencilSquare)
                ->visible(fn($record) => $record->created_at->diffInHours() < 24),

            Action::make('voir_lot_aliment')
                ->label('Voir lot aliment')
                ->icon(Heroicon::CircleStack)
                ->color(Color::Blue)
                ->url(fn($record) => LotAlimentResource::getUrl('view', ['record' => $record->lotAliment])),

            Action::make('voir_destinataire')
                ->label('Voir destinataire')
                ->icon(Heroicon::Eye)
                ->color(Color::Purple)
                ->url(
                    fn($record) =>
                    $record->destinataire_type === 'animal'
                    ? AnimalResource::getUrl('view', ['record' => $record->animal])
                    : LotResource::getUrl('view', ['record' => $record->lot])
                )
                ->visible(fn($record) => $record->animal_id || $record->lot_id),

            Action::make('retour')
                ->label('Retour à la liste')
                ->icon(Heroicon::ArrowLeft)
                ->color(Color::Gray)
                ->url(DistributionResource::getUrl('index')),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            DistributionStatsWidget::make(['record' => $this->record]),
        ];
    }
}
