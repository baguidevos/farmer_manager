<?php

namespace App\Filament\Resources\Distributions\Widgets;

use App\Models\Distribution;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DistributionStatsWidget extends BaseWidget
{
    public ?Distribution $record = null;

    protected function getStats(): array
    {
        if (!$this->record) {
            return [];
        }

        $stockRestant = $this->record->lotAliment?->quantite_restante_kg ?? 0;
        $quantiteParAnimal = $this->record->quantite_par_animal_kg ?? $this->record->quantite_kg;

        return [
            Stat::make('Quantité Distribuée', number_format($this->record->quantite_kg, 2) . ' kg')
                ->description('Total distribué')
                ->color(Color::Orange)
                ->icon(Heroicon::Truck),

            Stat::make('Quantité par Animal', number_format($quantiteParAnimal, 3) . ' kg')
                ->description($this->record->destinataire_type === 'lot' ? 'Par tête' : 'Animal individuel')
                ->color(Color::Blue)
                ->icon(Heroicon::Scale),

            Stat::make('Stock Restant (Lot)', number_format($stockRestant, 2) . ' kg')
                ->description('Après distribution')
                ->color($stockRestant > 0 ? Color::Green : Color::Gray)
                ->icon($stockRestant > 0 ? Heroicon::CheckCircle : Heroicon::XCircle),

            Stat::make('Type', $this->record->destinataire_type === 'animal' ? '🐮 Animal' : '🐄 Lot')
                ->description('Destinataire')
                ->color($this->record->destinataire_type === 'animal' ? Color::Blue : Color::Purple)
                ->icon($this->record->destinataire_type === 'animal' ? Heroicon::Heart : Heroicon::CircleStack),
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
