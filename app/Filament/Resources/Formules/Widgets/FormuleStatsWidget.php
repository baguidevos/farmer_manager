<?php

namespace App\Filament\Resources\Formules\Widgets;

use App\Filament\Resources\Formules\Pages\ListFormules;
use App\Models\Formule;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class FormuleStatsWidget extends BaseWidget
{
    use InteractsWithPageTable;

    // protected static ?string $pollingInterval = null;


      protected function getTablePage(): string
    {
        return ListFormules::class;
    }

    protected function getStats(): array
    {
        $query = $this->getPageTableQuery();

        $totalFormules = $query->count();
        $formulesActives = $query->where('statut', 'active')->count();
        $totalIngredients = $query->with('ingredients')->get()->sum(fn($f) => $f->ingredients->count());
        $coutMoyen = $query->whereNotNull('cout_kg_calcule')->avg('cout_kg_calcule') ?? 0;

        return [
            Stat::make('Total Formules', $totalFormules)
                ->description('Recettes créées')
                ->color(Color::Blue)
                ->icon(Heroicon::Beaker),

            Stat::make('Formules Actives', $formulesActives)
                ->description('Utilisables')
                ->color($formulesActives > 0 ? Color::Green : Color::Gray)
                ->icon($formulesActives > 0 ? Heroicon::CheckCircle : Heroicon::XCircle),

            Stat::make('Total Ingrédients', $totalIngredients)
                ->description('Dans toutes les formules')
                ->color(Color::Orange)
                ->icon(Heroicon::CircleStack),

            Stat::make('Coût Moyen', number_format($coutMoyen, 2) . ' FCFA/kg')
                ->description('Coût de production moyen')
                ->color(Color::Purple)
                ->icon(Heroicon::Banknotes),
        ];
    }

    protected function getColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 4,
        ];
    }
}
