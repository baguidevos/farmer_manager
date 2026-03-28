<?php

namespace App\Filament\Resources\RapportGeneres;

use App\Filament\Resources\RapportGeneres\Pages\CreateRapportGenere;
use App\Filament\Resources\RapportGeneres\Pages\EditRapportGenere;
use App\Filament\Resources\RapportGeneres\Pages\ListRapportGeneres;
use App\Filament\Resources\RapportGeneres\Pages\ViewRapportGenere;
use App\Filament\Resources\RapportGeneres\Schemas\RapportGenereForm;
use App\Filament\Resources\RapportGeneres\Schemas\RapportGenereInfolist;
use App\Filament\Resources\RapportGeneres\Tables\RapportGeneresTable;
use App\Models\RapportGenere;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RapportGenereResource extends Resource
{
    protected static ?string $model = RapportGenere::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static UnitEnum|string|null $navigationGroup = 'Transverse';

    protected static ?int $navigationSort = 2;

    protected static ?string $label = 'Rapport';

    protected static ?string $pluralLabel = 'Rapports';

    protected static ?string $slug = 'rapports';

    protected static ?string $navigationLabel = 'Rapports';

    // public static function canAccess(): bool
    // {
    //     return auth()->user()->can('viewAny', RapportGenere::class);
    // }

    public static function form(Schema $schema): Schema
    {
        return RapportGenereForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RapportGenereInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RapportGeneresTable::configure($table);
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
            'index' => ListRapportGeneres::route('/'),
            'create' => CreateRapportGenere::route('/create'),
            'view' => ViewRapportGenere::route('/{record}'),
            'edit' => EditRapportGenere::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where(
            fn($query) =>
            $query->whereNull('expires_at')
                ->orWhere('expires_at', '>', now())
        )->count() ?: null;
    }

    public static function getWidgets(): array
    {
        return [
            // \App\Filament\Widgets\RapportsStats::class,
        ];
    }
}
