<?php

namespace App\Filament\Resources\Animals;

use App\Filament\Resources\Animals\Pages\CreateAnimal;
use App\Filament\Resources\Animals\Pages\EditAnimal;
use App\Filament\Resources\Animals\Pages\ListAnimals;
use App\Filament\Resources\Animals\Pages\ViewAnimal;
use App\Filament\Resources\Animals\Schemas\AnimalForm;
use App\Filament\Resources\Animals\Schemas\AnimalInfolist;
use App\Filament\Resources\Animals\Tables\AnimalsTable;
use App\Filament\Resources\AnimauxResource\Pages\ViewAnimalDetail;
use App\Filament\Resources\AnimauxResource\RelationManagers\DistributionsRelationManager;
use App\Filament\Resources\AnimauxResource\RelationManagers\EvenementsSanteRelationManager;
use App\Filament\Resources\AnimauxResource\RelationManagers\PeseesRelationManager;
use App\Filament\Resources\AnimauxResource\RelationManagers\TraitementsRelationManager;
use App\Filament\Resources\AnimauxResource\RelationManagers\VaccinationsRelationManager;
use App\Models\Animal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AnimalResource extends Resource
{
    protected static ?string $model = Animal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PuzzlePiece;
    protected static \UnitEnum|string|null $navigationGroup = 'Gestion Animale';

    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Animal';
    protected static ?string $pluralLabel = 'Animaux';
    protected static ?string $slug = 'animaux';


    protected static ?string $recordTitleAttribute = 'numero_identification';

    public static function form(Schema $schema): Schema
    {
        return AnimalForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AnimalInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnimalsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnimals::route('/'),
            'create' => CreateAnimal::route('/create'),
            // 'view' => ViewAnimal::route('/{record}'),
            'edit' => EditAnimal::route('/{record}/edit'),
            'view' => ViewAnimalDetail::route('/{record}/view'),
        ];
    }


    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereNull('archived_at')->count();
    }

    public static function getRelations(): array
    {
        return [
            EvenementsSanteRelationManager::class,
            PeseesRelationManager::class,
            DistributionsRelationManager::class,
            TraitementsRelationManager::class,
            VaccinationsRelationManager::class,
        ];
    }
}
