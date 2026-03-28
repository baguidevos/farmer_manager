<?php

namespace App\Filament\Pages\Auth;

// use App\Http\Responses\RegistrationResponse;
use Filament\Auth\Http\Responses\Contracts\RegistrationResponse;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Events\Registered;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class Register extends \Filament\Auth\Pages\Register
{
    protected string $view = 'filament.pages.auth.register';

    public ?array $data = [];
    public function mount(): void
    {
        $this->form->fill();
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getPrenomFormComponent(),
                    ]),
                $this->getEmailFormComponent(),
                $this->getTelephoneFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ])
            ->statePath('data');
    }

    protected function getNameFormComponent(): Component
    {
        return TextInput::make('nom')
            ->label(__('Nom de famille'))
            ->placeholder(__('Nom'))
            ->required()
            ->maxLength(100)
            ->autofocus();
    }

    protected function getPrenomFormComponent(): Component
    {
        return TextInput::make('prenom')
            ->label(__('Prénom'))
            ->placeholder(__('Prénom'))
            ->required()
            ->maxLength(100);
    }

    protected function getTelephoneFormComponent(): Component
    {
        return TextInput::make('telephone')
            ->label(__('Numéro de téléphone'))
            ->tel()
            ->placeholder(__('Ex: +225 0102030405'))
            ->required()
            ->maxLength(20);
    }

    public function getTitle(): string
    {
        return 'Créer un compte | Farm Manager';
    }

    public function getHeading(): string
    {
        return 'Bienvenue sur Farm Manager';
    }

    public function getSubheading(): string
    {
        return 'Rejoignez la plateforme et gérez vos exploitations efficacement.';
    }

    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent();
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent();
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return parent::getPasswordConfirmationFormComponent();
    }


    // public function register(): ?RegistrationResponse
    // {

    //       try {
    //         $this->rateLimit(2);
    //     } catch (TooManyRequestsException $exception) {
    //         $this->getRateLimitedNotification($exception)?->send();

    //         return null;
    //     }

    //     if ($this->isRegisterRateLimited($this->data['email'] ?? '')) {
    //         return null;
    //     }

    //     $this->data['password'] = Hash::make($this->data['password']);

    //     $user = User::create($this->data);

    //     event(new Registered($user));

    //     $this->sendEmailVerificationNotification($user);

    //     Filament::auth()->login($user);

    //     session()->regenerate();

    //     return app(RegistrationResponse::class);

    // }
}
