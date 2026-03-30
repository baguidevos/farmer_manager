<?php

namespace App\Filament\Resources\MatierePremieres\Widgets;

use App\Models\MatierePremiere;
use App\Models\MouvementStock;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MatierePremiereStatsWidget extends BaseWidget
{
    public ?MatierePremiere $record = null;

    protected function getStats(): array
    {
        if (!$this->record) {
            return [];
        }

        return [
            Stat::make('Stock Actuel', number_format($this->record->quantite_actuelle ?? 0, 2))
                ->description($this->record->unite_mesure ?? 'kg')
                ->color($this->getStockColor())
                ->icon($this->getStockIcon()),

            Stat::make('Seuil d\'Alerte', $this->record->seuil_alerte_quantite ?? '—')
                ->description($this->record->unite_mesure ?? 'kg')
                ->color(Color::Orange)
                ->icon(Heroicon::ExclamationTriangle),

            Stat::make('Jours de Stock', $this->getJoursStock())
                ->description('Estimation')
                ->color($this->getJoursStockColor())
                ->icon(Heroicon::CalendarDays),

            Stat::make('CMP', $this->getCMP())
                ->description('Coût Moyen Pondéré')
                ->color(Color::Blue)
                ->icon(Heroicon::Banknotes),
        ];
    }

    protected function getColumns(): int | array
    {
        return [
            'md' => 2,
            'xl' => 4,
        ];
    }

    private function getStockColor(): array
    {
        if ($this->record->isCritique()) {
            return Color::Red;
        }
        if ($this->record->isEnAlerte()) {
            return Color::Orange;
        }
        return Color::Green;
    }

    private function getStockIcon(): Heroicon
    {
        if ($this->record->isCritique()) {
            return Heroicon::ExclamationCircle;
        }
        if ($this->record->isEnAlerte()) {
            return Heroicon::ExclamationTriangle;
        }
        return Heroicon::CheckCircle;
    }

    private function getJoursStock(): string
    {
        if (!$this->record->seuil_alerte_jours || $this->record->quantite_actuelle <= 0) {
            return '—';
        }

        $moyenneConso = $this->getMoyenneConsommationJournaliere();
        if ($moyenneConso <= 0) {
            return '∞';
        }

        $jours = floor($this->record->quantite_actuelle / $moyenneConso);
        return (string) $jours;
    }

    private function getJoursStockColor(): array
    {
        $jours = (int) $this->getJoursStock();
        if ($jours === 0 || $jours === PHP_INT_MAX) {
            return Color::Gray;
        }
        if ($jours <= 7) {
            return Color::Red;
        }
        if ($jours <= 15) {
            return Color::Orange;
        }
        return Color::Green;
    }

    private function getCMP(): string
    {
        if (!$this->record->cout_moyen_pondere) {
            return '—';
        }
        return number_format($this->record->cout_moyen_pondere, 2) . ' FCFA';
    }

    private function getMoyenneConsommationJournaliere(): float
    {
        $moyenne = MouvementStock::where('matiere_id', $this->record->id)
            ->where('type', 'sortie')
            ->where('date_mouvement', '>=', now()->subDays(30))
            ->sum('quantite') / 30;

        return (float) $moyenne;
    }
}
