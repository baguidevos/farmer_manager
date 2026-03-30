<?php

namespace App\Filament\Resources\Formules\Widgets;

use App\Models\Formule;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FormuleStatsWidget extends BaseWidget
{
    public ?Formule $record = null;

    protected function getStats(): array
    {
        if (!$this->record) {
            return [];
        }

        $totalIngredients = $this->record->ingredients()->count();
        $totalQuantite = $this->record->ingredients()->sum('quantite_kg');
        $lotsProduits = $this->record->lotsAliment()->count();

        return [
            Stat::make('Ingrédients', $totalIngredients)
                ->description(number_format($totalQuantite, 1) . ' kg / 100 kg')
                ->color($totalQuantite == 100 ? Color::Green : Color::Orange)
                ->icon($totalQuantite == 100 ? Heroicon::CheckCircle : Heroicon::ExclamationTriangle),

            Stat::make('Coût/kg', number_format($this->record->cout_kg_calcule ?? 0, 2) . ' FCFA')
                ->description('Coût de production')
                ->color(Color::Blue)
                ->icon(Heroicon::Banknotes),

            Stat::make('Lots produits', $lotsProduits)
                ->description('Historique de production')
                ->color(Color::Purple)
                ->icon(Heroicon::CircleStack),

            Stat::make('Statut', ucfirst($this->record->statut))
                ->description($this->record->statut === 'active' ? 'Utilisable' : 'Non utilisable')
                ->color($this->record->statut === 'active' ? Color::Green : Color::Gray)
                ->icon($this->record->statut === 'active' ? Heroicon::CheckCircle : Heroicon::ArchiveBox),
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
