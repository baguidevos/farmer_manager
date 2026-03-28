<?php

namespace App\Filament\Resources\EspeceConfigs;

use App\Filament\Resources\EspeceConfigs\Pages\CreateEspeceConfig;
use App\Filament\Resources\EspeceConfigs\Pages\EditEspeceConfig;
use App\Filament\Resources\EspeceConfigs\Pages\ListEspeceConfigs;
use App\Filament\Resources\EspeceConfigs\Schemas\EspeceConfigForm;
use App\Filament\Resources\EspeceConfigs\Tables\EspeceConfigsTable;
use App\Models\EspeceConfig;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EspeceConfigResource extends Resource
{
    protected static ?string $model = EspeceConfig::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cog8Tooth;
    protected static string|UnitEnum|null $navigationGroup = 'Configuration';
    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Configuration Espèce';
    protected static ?string $pluralLabel = 'Configurations Espèces';
    protected static ?string $slug = 'configurations-especes';

    protected static ?string $recordTitleAttribute = 'code_espece';

    // public static function canAccess(): bool
    // {
    //     return auth()->user()->can('viewAny', EspeceConfig::class);
    // }
    public static function form(Schema $schema): Schema
    {
        return EspeceConfigForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EspeceConfigsTable::configure($table);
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
            'index' => ListEspeceConfigs::route('/'),
            'create' => CreateEspeceConfig::route('/create'),
            'edit' => EditEspeceConfig::route('/{record}/edit'),
        ];
    }

    
}
