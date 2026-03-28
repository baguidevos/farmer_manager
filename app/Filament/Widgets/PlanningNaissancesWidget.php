<?php

namespace App\Filament\Widgets;

use App\Models\Animal;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PlanningNaissancesWidget extends BaseWidget
{
    protected static ?int $sort = 9;

    protected int | string | array $columnSpan = [
        'md' => 2,
        'xl' => 1,
    ];

    protected static ?string $maxHeight = '400px';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn () => Animal::query()
                    ->whereNotNull('date_naissance')
                    ->where('date_naissance', '>=', now())
                    ->orderBy('date_naissance', 'asc')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('numero_identification')
                    ->label('Animal')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->nom),

                Tables\Columns\TextColumn::make('date_naissance')
                    ->label('Prévue le')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn ($record) => 
                        $record->date_naissance <= now()->addDays(7) ? 'danger' : 'success'
                    ),

                Tables\Columns\TextColumn::make('jours_restants')
                    ->label('Jours restants')
                    ->formatStateUsing(fn ($record) => 
                        now()->diffInDays($record->date_naissance_prevue, false)
                    )
                    ->badge()
                    ->color(fn ($record) => 
                        now()->diffInDays($record->date_naissance_prevue, false) <= 7 ? 'danger' : 'primary'
                    ),

                Tables\Columns\TextColumn::make('lot.nom')
                    ->label('Lot')
                    ->badge()
                    ->color('gray'),
            ])
            ->defaultSort('date_naissance', 'asc')
            ->paginated(false)
            ->striped()
            ->headerActions([])
            ->emptyStateHeading('Aucune naissance prévue')
            ->emptyStateDescription('Aucune gestation en cours pour le moment.')
            ->emptyStateIcon('heroicon-o-heart');
    }

    // protected function getTableHeading(): string
    // {
    //     // $count = Animal::whereNotNull('date_naissance')
    //     //     ->where('date_naissance', '>=', now())
    //     //     ->where('etat_gestation', 'gestante')
    //     //     ->count();

    //     // return "🤰 Naissances à Venir" . ($count > 0 ? " ({$count})" : "");
    // }
}
