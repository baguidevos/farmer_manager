<?php

namespace App\Filament\Resources\Alertes;

use App\Filament\Resources\Alertes\Pages\CreateAlerte;
use App\Filament\Resources\Alertes\Pages\EditAlerte;
use App\Filament\Resources\Alertes\Pages\ListAlertes;
use App\Filament\Resources\Alertes\Pages\ViewAlerte;
use App\Filament\Resources\Alertes\Schemas\AlerteForm;
use App\Filament\Resources\Alertes\Schemas\AlerteInfolist;
use App\Filament\Resources\Alertes\Tables\AlertesTable;
use App\Models\Alerte;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AlerteResource extends Resource
{
    protected static ?string $model = Alerte::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static UnitEnum|string|null $navigationGroup = 'Transverse';

    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'Alerte';

    protected static ?string $pluralLabel = 'Alertes';

    protected static ?string $slug = 'alertes';

    protected static ?string $navigationLabel = 'Alertes';

    // public static function canAccess(): bool
    // {
    //     return auth()->user()->can('viewAny', Alerte::class);
    // }

    public static function form(Schema $schema): Schema
    {
        return AlerteForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AlerteInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AlertesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAlertes::route('/'),
            'create' => CreateAlerte::route('/create'),
            'view' => ViewAlerte::route('/{record}'),
            'edit' => EditAlerte::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('statut', 'active')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::where('statut', 'active')->count();
        return $count > 0 ? 'danger' : 'success';
    }
}
