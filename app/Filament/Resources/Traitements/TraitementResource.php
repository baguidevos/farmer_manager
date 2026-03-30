<?php

namespace App\Filament\Resources\Traitements;

use App\Filament\Resources\Traitements\Pages\CreateTraitement;
use App\Filament\Resources\Traitements\Pages\EditTraitement;
use App\Filament\Resources\Traitements\Pages\ListTraitements;
use App\Filament\Resources\Traitements\Pages\ViewTraitement;
use App\Filament\Resources\Traitements\Schemas\TraitementForm;
use App\Filament\Resources\Traitements\Schemas\TraitementInfolist;
use App\Filament\Resources\Traitements\Tables\TraitementsTable;
use App\Models\Traitement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TraitementResource extends Resource
{
    protected static ?string $model = Traitement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBolt;

    protected static \UnitEnum|string|null $navigationGroup = 'Santé';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'medicament';

    public static function form(Schema $schema): Schema
    {
        return TraitementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TraitementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TraitementsTable::configure($table);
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
            'index' => ListTraitements::route('/'),
            'create' => CreateTraitement::route('/create'),
            'view' => ViewTraitement::route('/{record}'),
            'edit' => EditTraitement::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('exploitation_id', auth()->user()->current_exploitation_id);
    }
}
