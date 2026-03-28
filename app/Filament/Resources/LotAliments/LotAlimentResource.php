<?php

namespace App\Filament\Resources\LotAliments;

use App\Filament\Resources\LotAliments\Pages\CreateLotAliment;
use App\Filament\Resources\LotAliments\Pages\EditLotAliment;
use App\Filament\Resources\LotAliments\Pages\ListLotAliments;
use App\Filament\Resources\LotAliments\Pages\ViewLotAliment;
use App\Filament\Resources\LotAliments\Schemas\LotAlimentForm;
use App\Filament\Resources\LotAliments\Schemas\LotAlimentInfolist;
use App\Filament\Resources\LotAliments\Tables\LotAlimentsTable;
use App\Models\LotAliment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LotAlimentResource extends Resource
{
    protected static ?string $model = LotAliment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

    protected static \UnitEnum|string|null $navigationGroup = 'Alimentation';

    protected static ?int $navigationSort = 3;
    protected static ?string $label = 'Lot d\'Aliment';
    protected static ?string $pluralLabel = 'Lots d\'Aliment';
    protected static ?string $slug = 'lots-aliment';
    protected static ?string $navigationLabel = 'Lots Aliment';


    protected static ?string $recordTitleAttribute = 'reference';

    public static function form(Schema $schema): Schema
    {
        return LotAlimentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LotAlimentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LotAlimentsTable::configure($table);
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
            'index' => ListLotAliments::route('/'),
            'create' => CreateLotAliment::route('/create'),
            'view' => ViewLotAliment::route('/{record}'),
            'edit' => EditLotAliment::route('/{record}/edit'),
        ];
    }

     public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('quantite_restante_kg', '>', 0)->count() ?: null;
    }
}
