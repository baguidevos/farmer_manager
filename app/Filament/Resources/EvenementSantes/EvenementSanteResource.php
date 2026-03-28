<?php

namespace App\Filament\Resources\EvenementSantes;

use App\Filament\Resources\EvenementSantes\Pages\CreateEvenementSante;
use App\Filament\Resources\EvenementSantes\Pages\EditEvenementSante;
use App\Filament\Resources\EvenementSantes\Pages\ListEvenementSantes;
use App\Filament\Resources\EvenementSantes\Pages\ViewEvenementSante;
use App\Filament\Resources\EvenementSantes\Schemas\EvenementSanteForm;
use App\Filament\Resources\EvenementSantes\Schemas\EvenementSanteInfolist;
use App\Filament\Resources\EvenementSantes\Tables\EvenementSantesTable;
use App\Models\EvenementSante;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EvenementSanteResource extends Resource
{
    protected static ?string $model = EvenementSante::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Heart;

    protected static \UnitEnum|string|null $navigationGroup = 'Santé';
    protected static ?int $navigationSort = 1;
    protected static ?string $label = 'Événement de Santé';
    protected static ?string $pluralLabel = 'Événements de Santé';
    protected static ?string $slug = 'evenements-sante';


    public static function form(Schema $schema): Schema
    {
        return EvenementSanteForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EvenementSanteInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EvenementSantesTable::configure($table);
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
            'index' => ListEvenementSantes::route('/'),
            'create' => CreateEvenementSante::route('/create'),
            'view' => ViewEvenementSante::route('/{record}'),
            'edit' => EditEvenementSante::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereIn('statut', ['ouvert', 'en_cours'])->count() ?: null;
    }

}
