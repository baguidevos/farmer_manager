<?php

namespace App\Filament\Resources\MatierePremieres;

use App\Filament\Resources\MatierePremieres\Pages\CreateMatierePremiere;
use App\Filament\Resources\MatierePremieres\Pages\EditMatierePremiere;
use App\Filament\Resources\MatierePremieres\Pages\ListMatierePremieres;
use App\Filament\Resources\MatierePremieres\Pages\ViewMatierePremiere;
use App\Filament\Resources\MatierePremieres\Schemas\MatierePremiereForm;
use App\Filament\Resources\MatierePremieres\Schemas\MatierePremiereInfolist;
use App\Filament\Resources\MatierePremieres\Tables\MatierePremieresTable;
use App\Models\MatierePremiere;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MatierePremiereResource extends Resource
{
    protected static ?string $model = MatierePremiere::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CircleStack;
    protected static \UnitEnum|string|null $navigationGroup = 'Alimentation';

    protected static ?int $navigationSort = 1;
    protected static ?string $label = 'Matière Première';
    protected static ?string $pluralLabel = 'Matières Premières';
    protected static ?string $slug = 'matieres-premieres';


    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return MatierePremiereForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MatierePremiereInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MatierePremieresTable::configure($table);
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
            'index' => ListMatierePremieres::route('/'),
            'create' => CreateMatierePremiere::route('/create'),
            'view' => ViewMatierePremiere::route('/{record}'),
            'edit' => EditMatierePremiere::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('actif', true)
            ->whereColumn('quantite_actuelle', '<', 'seuil_alerte_quantite')
            ->count() ?: null;
    }
}
