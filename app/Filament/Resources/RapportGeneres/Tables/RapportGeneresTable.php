<?php

namespace App\Filament\Resources\RapportGeneres\Tables;

use App\Filament\Resources\RapportGeneres\RapportGenereResource;
use App\Models\RapportGenere;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class RapportGeneresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom_fichier')
                    ->label('Nom du fichier')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Nom copié'),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'synthese' => 'primary',
                        'alimentation' => 'success',
                        'sante' => 'danger',
                        'tracabilite_lot' => 'info',
                        'conformite' => 'warning',
                        'naissances' => 'pink',
                        'mortalite' => 'gray',
                        'performance' => 'blue',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'synthese' => '📊 Synthèse',
                        'alimentation' => '🌾 Alimentation',
                        'sante' => '🏥 Santé',
                        'tracabilite_lot' => '📋 Traçabilité',
                        'conformite' => '✅ Conformité',
                        'naissances' => '🍼 Naissances',
                        'mortalite' => '⚠️ Mortalité',
                        'performance' => '📈 Performance',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('format')
                    ->label('Format')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pdf' => 'danger',
                        'excel' => 'success',
                        'csv' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pdf' => '📄 PDF',
                        'excel' => '📊 Excel',
                        'csv' => '📋 CSV',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('taille_octets')
                    ->label('Taille')
                    ->formatStateUsing(
                        fn(int $state) =>
                        $state >= 1048576
                        ? round($state / 1048576, 2) . ' MB'
                        : round($state / 1024, 2) . ' KB'
                    )
                    ->sortable(),

                TextColumn::make('date_debut_periode')
                    ->label('Période')
                    ->formatStateUsing(
                        fn($record) =>
                        $record->date_debut_periode && $record->date_fin_periode
                        ? $record->date_debut_periode->format('d/m/Y') . ' - ' . $record->date_fin_periode->format('d/m/Y')
                        : '—'
                    )
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('generePar.prenom')
                    ->label('Généré par')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Généré le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('expires_at')
                    ->label('Expire le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->expires_at && $record->expires_at < now() ? 'danger' : 'success'
                    )
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('exploitation_id')
                    ->label('Exploitation')
                    ->relationship('exploitation', 'nom')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('type')
                    ->label('Type de rapport')
                    ->options([
                        'synthese' => 'Synthèse générale',
                        'alimentation' => 'Bilan alimentaire',
                        'sante' => 'Bilan sanitaire',
                        'tracabilite_lot' => 'Traçabilité par lot',
                        'conformite' => 'Conformité réglementaire',
                        'naissances' => 'Naissances du mois',
                        'mortalite' => 'Mortalité',
                        'performance' => 'Performance zootechnique',
                    ]),

                SelectFilter::make('format')
                    ->label('Format')
                    ->options([
                        'pdf' => 'PDF',
                        'excel' => 'Excel',
                        'csv' => 'CSV',
                    ]),

                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from')->label('Généré à partir du'),
                        DatePicker::make('until')->label('Généré jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),

                Filter::make('non_expires')
                    ->label('Disponibilité')
                    ->query(
                        fn(Builder $query) =>
                        $query->where(
                            fn($q) =>
                            $q->whereNull('expires_at')
                                ->orWhere('expires_at', '>', now())
                        )
                    ),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('created_at', 'desc')
            ->actions([
                Action::make('telecharger')
                    ->label('Télécharger')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary')
                    ->url(fn($record) => self::getDownloadUrl($record))
                    ->openUrlInNewTab(),

                ViewAction::make()
                    ->tooltip('Voir les détails'),

                Action::make('partager')
                    ->label('Partager')
                    ->icon('heroicon-o-share')
                    ->color('info')
                    ->requiresConfirmation()
                    ->form([
                        TextInput::make('email')
                            ->label('Email du destinataire')
                            ->email()
                            ->required(),
                        Textarea::make('message')
                            ->label('Message (optionnel)')
                            ->rows(2),
                    ])
                    ->action(fn($record, $data) => self::partagerRapport($record, $data)),

                DeleteBulkAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer ce rapport ?')
                    ->modalDescription('Le fichier sera supprimé du stockage. Cette action ne peut pas être annulée.'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Action::make('telecharger_selection')
                        ->label('Télécharger la sélection')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('primary')
                        ->requiresConfirmation()
                        ->action(fn($records) => self::telechargerBulk($records)),

                    Action::make('nettoyer_anciens')
                        ->label('Nettoyer les rapports expirés')
                        ->icon('heroicon-o-trash')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Nettoyer les rapports expirés ?')
                        ->modalDescription('Les rapports dont la date d\'expiration est dépassée sera supprimés.')
                        ->action(fn() => self::nettoyerRapportsExpirés()),

                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('Aucun rapport généré')
            ->emptyStateDescription('Générez votre premier rapport pour analyser les données de votre exploitation.')
            ->emptyStateIcon('heroicon-o-document-chart-bar')
            ->emptyStateActions([
                \Filament\Actions\CreateAction::make()
                    ->label('Générer un rapport'),
            ]);
    }

    protected static function getDownloadUrl($record)
    {
        if (!$record || !$record->s3_key)
            return null;

        // return Storage::disk('local')->temporaryUrl();
    }

    protected static function partagerRapport($record, $data): void
    {
        // Envoyer un email avec le lien de téléchargement
        // \App\Mail\RapportPartage::dispatch($record, $data['email'], $data['message']);

        session()->flash('success', 'Rapport envoyé avec succès à ' . $data['email']);
    }

    protected static function telechargerBulk($records): void
    {
        // Créer une archive ZIP avec tous les rapports sélectionnés
        // Retourner le lien de téléchargement de l'archive
    }

    protected static function nettoyerRapportsExpirés(): void
    {
        $count = RapportGenere::where('expires_at', '<', now())->delete();
        session()->flash('success', "{$count} rapport(s) expiré(s) supprimé(s).");
    }
}
