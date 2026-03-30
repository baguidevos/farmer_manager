<?php

namespace App\Filament\Resources\MouvementStocks\Widgets;

use App\Models\MouvementStock;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MouvementStockStatsWidget extends BaseWidget
{
    public ?MouvementStock $record = null;

    protected function getStats(): array
    {
        if (!$this->record) {
            return [];
        }

        return [
            Stat::make('Type', $this->getTypeLabel())
                ->description('Type de mouvement')
                ->color($this->getTypeColor())
                ->icon($this->getTypeIcon()),

            Stat::make('Quantité', number_format($this->record->quantite, 3) . ' ' . ($this->record->matiere?->unite_mesure ?? 'kg'))
                ->description('Mouvementé')
                ->color($this->record->type === 'entree' ? Color::Green : Color::Red)
                ->icon($this->record->type === 'entree' ? Heroicon::ArrowDownTray : Heroicon::ArrowUpTray),

            Stat::make('Coût Total', $this->getCoutTotal())
                ->description($this->record->cout_unitaire_eur ? number_format($this->record->cout_unitaire_eur, 4) . ' FCFA/kg' : '')
                ->color(Color::Blue)
                ->icon(Heroicon::Banknotes),

            Stat::make('Date', $this->record->date_mouvement->format('d/m/Y'))
                ->description($this->record->date_mouvement->format('H:i'))
                ->color(Color::Gray)
                ->icon(Heroicon::Calendar),
        ];
    }

    protected function getColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 4,
        ];
    }

    private function getTypeLabel(): string
    {
        return match ($this->record->type) {
            'entree' => '📥 Entrée',
            'sortie' => '📤 Sortie',
            'ajustement' => '🔧 Ajustement',
            'perte' => '⚠️ Perte',
            default => $this->record->type,
        };
    }

    private function getTypeColor(): array
    {
        return match ($this->record->type) {
            'entree' => Color::Green,
            'sortie' => Color::Orange,
            'ajustement' => Color::Blue,
            'perte' => Color::Red,
            default => Color::Gray,
        };
    }

    private function getTypeIcon(): Heroicon
    {
        return match ($this->record->type) {
            'entree' => Heroicon::ArrowDownTray,
            'sortie' => Heroicon::ArrowUpTray,
            'ajustement' => Heroicon::AdjustmentsHorizontal,
            'perte' => Heroicon::ExclamationTriangle,
            default => Heroicon::ArrowTrendingUp,
        };
    }

    private function getCoutTotal(): string
    {
        if (!$this->record->cout_unitaire_eur) {
            return '—';
        }
        return number_format($this->record->quantite * $this->record->cout_unitaire_eur, 2) . ' FCFA';
    }
}
