<?php

namespace App\Filament\Resources\TransfertLots;

use App\Filament\Resources\TransfertLots\Pages\CreateTransfertLot;
use App\Filament\Resources\TransfertLots\Pages\EditTransfertLot;
use App\Filament\Resources\TransfertLots\Pages\ListTransfertLots;
use App\Filament\Resources\TransfertLots\Pages\ViewTransfertLot;
use App\Filament\Resources\TransfertLots\Schemas\TransfertLotForm;
use App\Filament\Resources\TransfertLots\Schemas\TransfertLotInfolist;
use App\Filament\Resources\TransfertLots\Tables\TransfertLotsTable;
use App\Models\TransfertLot;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TransfertLotResource extends Resource
{
    protected static ?string $model = TransfertLot::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowRightCircle;

    protected static UnitEnum|string|null $navigationGroup = 'Gestion Animale';

    protected static ?int $navigationSort = 6;

    protected static ?string $label = 'Transfert de Lot';

    protected static ?string $pluralLabel = 'Transferts de Lots';

    protected static ?string $slug = 'transferts-lots';

    protected static ?string $navigationLabel = 'Transferts';

    // public static function canAccess(): bool
    // {
    //     return auth()->user()->can('viewAny', TransfertLot::class);
    // }

    public static function form(Schema $schema): Schema
    {
        return TransfertLotForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TransfertLotInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TransfertLotsTable::configure($table);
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
            'index' => ListTransfertLots::route('/'),
            // 'create' => CreateTransfertLot::route('/create'),
            'view' => ViewTransfertLot::route('/{record}'),
            'edit' => EditTransfertLot::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereDate('date_transfert', today())->count() ?: null;
    }
}
