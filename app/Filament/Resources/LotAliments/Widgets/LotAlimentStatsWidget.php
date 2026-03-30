<?php

namespace App\Filament\Resources\LotAliments\Widgets;

use App\Models\LotAliment;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LotAlimentStatsWidget extends BaseWidget
{
    public ?LotAliment $record = null;

    protected function getStats(): array
    {
        if (!$this->record) {
            return [];
        }

        $tauxConsommation = $this->record->tauxConsommation();
        $quantiteConsommee = $this->record->quantite_preparee_kg - $this->record->quantite_restante_kg;
        $distributionsCount = $this->record->distributions()->count();

        return [
            Stat::make('Quantité Préparée', number_format($this->record->quantite_preparee_kg, 2) . ' kg')
                ->description('Production initiale')
                ->color(Color::Blue)
                ->icon(Heroicon::CircleStack),

            Stat::make('Quantité Restante', number_format($this->record->quantite_restante_kg, 2) . ' kg')
                ->description('Stock actuel')
                ->color($this->record->quantite_restante_kg > 0 ? Color::Green : Color::Gray)
                ->icon($this->record->quantite_restante_kg > 0 ? Heroicon::CheckCircle : Heroicon::XCircle),

            Stat::make('Consommation', number_format($quantiteConsommee, 2) . ' kg')
                ->description($tauxConsommation . '% consommé')
                ->color($tauxConsommation > 0 ? Color::Orange : Color::Gray)
                ->icon(Heroicon::ArrowTrendingUp),

            Stat::make('Distributions', $distributionsCount)
                ->description('Nombre de distributions')
                ->color(Color::Purple)
                ->icon(Heroicon::Truck),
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
