<?php

namespace App\Filament\Resources\Deces;

use App\Filament\Resources\Deces\Pages\CreateDeces;
use App\Filament\Resources\Deces\Pages\EditDeces;
use App\Filament\Resources\Deces\Pages\ListDeces;
use App\Filament\Resources\Deces\Pages\ViewDeces;
use App\Filament\Resources\Deces\Schemas\DecesForm;
use App\Filament\Resources\Deces\Schemas\DecesInfolist;
use App\Filament\Resources\Deces\Tables\DecesTable;
use App\Models\Deces;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DecesResource extends Resource
{
    protected static ?string $model = Deces::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::XCircle;

    protected static \UnitEnum|string|null $navigationGroup = 'Gestion Animale';


    protected static ?int $navigationSort = 5;
    protected static ?string $label = 'Décès';
    protected static ?string $pluralLabel = 'Décès';
    protected static ?string $slug = 'deces';
    protected static ?string $navigationLabel = 'Décès';

    public static function form(Schema $schema): Schema
    {
        return DecesForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DecesInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DecesTable::configure($table);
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
            'index' => ListDeces::route('/'),
            'create' => CreateDeces::route('/create'),
            'view' => ViewDeces::route('/{record}'),
            'edit' => EditDeces::route('/{record}/edit'),
        ];
    }


    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereMonth('date_deces', now()->month)
            ->whereYear('date_deces', now()->year)
            ->count() ?: null;
    }
}
