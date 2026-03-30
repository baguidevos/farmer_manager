<?php

namespace App\Filament\Resources\Formules\Pages;

use App\Filament\Resources\Formules\FormuleResource;
use App\Filament\Resources\Formules\Widgets\FormuleStatsWidget;
use App\Filament\Resources\LotAliments\LotAlimentResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class ViewFormule extends ViewRecord
{
    protected static string $resource = FormuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('produire_lot')
                ->label('Produire un lot')
                ->icon(Heroicon::CircleStack)
                ->color(Color::Green)
                ->url(fn($record) =>LotAlimentResource::getUrl('create', [
                    'formule_id' => $record->id,
                ]))
                ->visible(fn($record) => $record->statut === 'active'),

            Action::make('dupliquer')
                ->label('Dupliquer')
                ->icon(Heroicon::DocumentDuplicate)
                ->color(Color::Blue)
                ->action('duplicate'),

                
                Action::make('historique')
                ->label('Historique des lots')
                ->icon(Heroicon::Clock)
                ->color(Color::Purple)
                ->url(fn($record) => LotAlimentResource::getUrl('index', [
                    'filters' => [
                        'formule_id' => ['value' => $record->id],
                    ],
                ])),
                EditAction::make()
                    ->icon(Heroicon::PencilSquare),
            ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            FormuleStatsWidget::make(['record' => $this->record]),
        ];
    }
}
