<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Exploitation;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Pages\Tenancy\EditTenantProfile as BaseEditTenantProfile;

class EditTenantProfile extends BaseEditTenantProfile
{
    public static function getLabel(): string
    {
        return 'Profil de l\'exploitation';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email_contact')
                    ->email()
                    ->required(),
                TextInput::make('telephone'),
                TextInput::make('adresse_ligne1'),
                TextInput::make('ville'),
                TextInput::make('code_postal'),
            ]);
    }
}
