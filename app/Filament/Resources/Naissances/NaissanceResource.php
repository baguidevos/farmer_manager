<?php

namespace App\Filament\Resources\Naissances;

use App\Filament\Resources\Naissances\Pages\CreateNaissance;
use App\Filament\Resources\Naissances\Pages\EditNaissance;
use App\Filament\Resources\Naissances\Pages\ListNaissances;
use App\Filament\Resources\Naissances\Pages\ViewNaissance;
use App\Filament\Resources\Naissances\Schemas\NaissanceForm;
use App\Filament\Resources\Naissances\Schemas\NaissanceInfolist;
use App\Filament\Resources\Naissances\Tables\NaissancesTable;
use App\Models\Naissance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NaissanceResource extends Resource
{
    protected static ?string $model = Naissance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;
    protected static \UnitEnum|string|null $navigationGroup = 'Gestion Animale';

    protected static ?int $navigationSort = 4;
    protected static ?string $label = 'Naissance';
    protected static ?string $pluralLabel = 'Naissances';
    protected static ?string $slug = 'naissances';
    protected static ?string $navigationLabel = 'Naissances';

    public static function form(Schema $schema): Schema
    {
        return NaissanceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return NaissanceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NaissancesTable::configure($table);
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
            'index' => ListNaissances::route('/'),
            'create' => CreateNaissance::route('/create'),
            'view' => ViewNaissance::route('/{record}'),
            'edit' => EditNaissance::route('/{record}/edit'),
        ];
    }


    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereMonth('date_naissance', now()->month)
            ->whereYear('date_naissance', now()->year)
            ->count();
    }

}
