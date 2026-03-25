<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Exploitation;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Pages\Tenancy\RegisterTenant as BaseRegisterTenant;

class RegisterTenant extends BaseRegisterTenant
{
    public static function getLabel(): string
    {
        return 'Enregistrer une exploitation';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(Exploitation::class, 'slug'),
                TextInput::make('email_contact')
                    ->email()
                    ->required(),
            ]);
    }

    protected function handleRegistration(array $data): Exploitation
    {
        $exploitation = Exploitation::create($data);

        $exploitation->members()->create([
            'user_id' => auth()->id(),
            'role' => 'owner',
            'actif' => true,
            'joined_at' => now(),
        ]);

        auth()->user()->update(['current_exploitation_id' => $exploitation->id]);

        return $exploitation;
    }
}
