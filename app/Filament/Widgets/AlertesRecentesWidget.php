<?php

namespace App\Filament\Widgets;

use App\Models\Alerte;
use Filament\Actions\Action;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AlertesRecentesWidget extends BaseWidget
{
    // protected ?string $heading = 'Alertes Récentes';
    protected static ?int $sort = 12;

    protected int|string|array $columnSpan = 2;

    protected static ?string $maxHeight = '400px';

    public function table(Table $table): Table
    {
        // $tenantId = auth()->user()->currentTenantId();

        return $table
            ->query(
                Alerte::query()
                    // ->where('tenant_id', $tenantId)
                    ->where('statut', 'active')
                    ->latest('created_at')
                    ->limit(4)
            )
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'stock_bas' => 'warning',
                        'animal_malade' => 'danger',
                        'fin_attente_medicament' => 'info',
                        'rappel_vaccination' => 'primary',
                        'gestation_prolongee' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'stock_bas' => '📦 Stock bas',
                        'animal_malade' => '🏥 Animal malade',
                        'fin_attente_medicament' => '💊 Fin attente',
                        'rappel_vaccination' => '💉 Rappel',
                        'gestation_prolongee' => '🤰 Gestation',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('titre')
                    ->label('Titre')
                    ->limit(40)
                    ->tooltip(fn($record) => $record->titre),

                Tables\Columns\TextColumn::make('message')
                    ->label('Message')
                    ->limit(50)
                    ->tooltip(fn($record) => $record->message),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Depuis')
                    ->since()
                    ->tooltip(fn($record) => $record->created_at->format('d/m/Y H:i')),

                Tables\Columns\TextColumn::make('priorite')
                    ->label('Priorité')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'low' => 'gray',
                        'medium' => 'yellow',
                        'high' => 'orange',
                        'critical' => 'red',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'low' => '🟢',
                        'medium' => '🟡',
                        'high' => '🟠',
                        'critical' => '🔴',
                        default => '',
                    }),
            ])
            ->actions([
                Action::make('acknowledger')
                    ->label('')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->tooltip('Reconnaître')
                    ->action(fn($record) => self::acknowledger($record)),

                Action::make('voir')
                    ->label('')
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->tooltip('Voir les détails')
                // ->url(fn ($record) => route('filament.admin.resources.alertes.edit', ['record' => $record])),
            ])
            ->headerActions([
                Action::make('voir_toutes')
                    ->label('Voir toutes les alertes')
                    // ->url(route('filament.admin.resources.alertes.index'))
                    ->icon('heroicon-o-arrow-right'),
            ])
            ->emptyStateHeading('Aucune alerte')
            ->emptyStateDescription('Toutes les alertes ont été traitées.')
            ->emptyStateIcon('heroicon-o-bell-alert')
            ->striped()
            ->paginated(false);
    }

    protected static function acknowledger($record): void
    {
        $record->statut = 'acknowledged';
        $record->acknowledged_at = now();
        $record->acknowledged_par = auth()->id();
        $record->save();
    }

    protected function getTableHeading(): string
    {
        $count = Alerte::where('statut', 'active')
            ->count();

        return "Alertes Récentes" . ($count > 0 ? " ({$count})" : "");
    }
}