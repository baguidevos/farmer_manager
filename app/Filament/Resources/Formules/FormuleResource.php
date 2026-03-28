<?php

namespace App\Filament\Resources\Formules;

use App\Filament\Resources\Formules\Pages\CreateFormule;
use App\Filament\Resources\Formules\Pages\EditFormule;
use App\Filament\Resources\Formules\Pages\ListFormules;
use App\Filament\Resources\Formules\Pages\ViewFormule;
use App\Filament\Resources\Formules\Schemas\FormuleForm;
use App\Filament\Resources\Formules\Schemas\FormuleInfolist;
use App\Filament\Resources\Formules\Tables\FormulesTable;
use App\Models\Formule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FormuleResource extends Resource
{
    protected static ?string $model = Formule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Beaker;

    protected static \UnitEnum|string|null $navigationGroup = 'Alimentation';

    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Formule';
    protected static ?string $pluralLabel = 'Formules Alimentaires';
    protected static ?string $slug = 'formules-alimentaires';


    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return FormuleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FormuleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FormulesTable::configure($table);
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
            'index' => ListFormules::route('/'),
            'create' => CreateFormule::route('/create'),
            'view' => ViewFormule::route('/{record}'),
            'edit' => EditFormule::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('statut', 'active')->count();
    }

}
