<?php

namespace App\Filament\Widgets;

use App\Models\Naissance;
use App\Models\Deces;
use App\Models\EvenementSante;
use App\Models\MouvementStock;
use App\Models\TransfertLot;
use App\Models\Vaccination;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class ActivitesRecentesWidget extends BaseWidget
{
    protected static ?int $sort = 8;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $maxHeight = '400px';

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getActivitesQuery())
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'naissance' => 'success',
                        'deces' => 'danger',
                        'sante' => 'warning',
                        'mouvement_stock' => 'info',
                        'transfert' => 'primary',
                        'vaccination' => 'accent',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'naissance' => '🍼 Naissance',
                        'deces' => '⚰️ Décès',
                        'sante' => '🏥 Santé',
                        'mouvement_stock' => '📦 Mouvement stock',
                        'transfert' => '🔄 Transfert',
                        'vaccination' => '💉 Vaccination',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->tooltip(fn($record) => $record->description),

                Tables\Columns\TextColumn::make('date_evenement')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user_name')
                    ->label('Par')
                    ->badge()
                    ->color('gray'),
            ])
            ->defaultSort('date_evenement', 'desc')
            ->paginated([5])
            ->striped();
    }

    protected function getTableHeading(): string
    {
        return '📜 Activités Récentes';
    }

    /**
     * 🔥 Query principale (UNION)
     */
    protected function getActivitesQuery()
    {
        $union = $this->baseNaissances()
            ->unionAll($this->baseDeces())
            ->unionAll($this->baseSante())
            ->unionAll($this->baseMouvements())
            ->unionAll($this->baseTransferts())
            ->unionAll($this->baseVaccinations());

        return DB::query()
            ->fromSub($union, 'activities')
            ->orderByDesc('date_evenement')
            ->limit(10);
    }

    /**
     * 🔹 Sous-requêtes (séparées = lisibilité + maintenable)
     */

    protected function baseNaissances()
    {
        return Naissance::query()
            ->selectRaw("
                id,
                created_at as date_evenement,
                'naissance' as type,
                CONCAT('Naissance: ', animal_id) as description,
                NULL as user_name
            ")
            ->limit(5);
    }

    protected function baseDeces()
    {
        return Deces::query()
            ->selectRaw("
                id,
                date_deces as date_evenement,
                'deces' as type,
                CONCAT('Décès: ', animal_id) as description,
                NULL as user_name
            ")
            ->limit(5);
    }

    protected function baseSante()
    {
        return EvenementSante::query()
            ->selectRaw("
                id,
                date_evenement,
                'sante' as type,
                CONCAT(type, ': ', animal_id) as description,
                NULL as user_name
            ")
            ->limit(5);
    }

    protected function baseMouvements()
    {
        return MouvementStock::query()
            ->join('matieres_premieres', 'mouvements_stock.matiere_id', '=', 'matieres_premieres.id')
            ->selectRaw("
                mouvements_stock.id,
                mouvements_stock.date_mouvement as date_evenement,
                'mouvement_stock' as type,
                CONCAT(mouvements_stock.type, ': ', matieres_premieres.nom, ' - ', mouvements_stock.quantite, ' kg') as description,
                NULL as user_name
            ")
            ->limit(5);
    }

    protected function baseTransferts()
    {
        return TransfertLot::query()
            ->join('animals', 'transfert_lots.animal_id', '=', 'animals.id')
            ->selectRaw("
                transfert_lots.id,
                transfert_lots.date_transfert as date_evenement,
                'transfert' as type,
                CONCAT('Transfert: ', animals.numero_identification) as description,
                NULL as user_name
            ")
            ->limit(5);
    }

    protected function baseVaccinations()
    {
        return Vaccination::query()
            ->join('animals', 'vaccinations.animal_id', '=', 'animals.id')
            ->selectRaw("
                vaccinations.id,
                vaccinations.date_vaccination as date_evenement,
                'vaccination' as type,
                CONCAT('Vaccination: ', animals.numero_identification, ' - ', vaccinations.maladie_ciblee) as description,
                NULL as user_name
            ")
            ->limit(5);
    }
}