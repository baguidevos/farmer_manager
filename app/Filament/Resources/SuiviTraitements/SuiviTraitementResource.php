<?php

namespace App\Filament\Resources\SuiviTraitements;

use App\Filament\Resources\SuiviTraitements\Pages\CreateSuiviTraitement;
use App\Filament\Resources\SuiviTraitements\Pages\EditSuiviTraitement;
use App\Filament\Resources\SuiviTraitements\Pages\ListSuiviTraitements;
use App\Filament\Resources\SuiviTraitements\Pages\ViewSuiviTraitement;
use App\Filament\Resources\SuiviTraitements\Schemas\SuiviTraitementForm;
use App\Filament\Resources\SuiviTraitements\Schemas\SuiviTraitementInfolist;
use App\Filament\Resources\SuiviTraitements\Tables\SuiviTraitementsTable;
use App\Models\SuiviTraitement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SuiviTraitementResource extends Resource
{
    protected static ?string $model = SuiviTraitement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static UnitEnum|string|null $navigationGroup = 'Santé';

    protected static ?int $navigationSort = 2;

    protected static ?string $label = 'Suivi de Traitement';

    protected static ?string $pluralLabel = 'Suivis de Traitements';

    protected static ?string $slug = 'suivis-traitements';

    protected static ?string $navigationLabel = 'Suivis Traitements';

    // public static function canAccess(): bool
    // {
    //     return auth()->user()->can('viewAny', SuiviTraitement::class);
    // }

    public static function form(Schema $schema): Schema
    {
        return SuiviTraitementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SuiviTraitementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SuiviTraitementsTable::configure($table);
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
            'index' => ListSuiviTraitements::route('/'),
            'create' => CreateSuiviTraitement::route('/create'),
            'view' => ViewSuiviTraitement::route('/{record}'),
            'edit' => EditSuiviTraitement::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereDate('date_suivi', today())
            ->where('administre', false)
            ->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getNavigationBadge();
        return $count > 0 ? 'danger' : 'success';
    }
}
