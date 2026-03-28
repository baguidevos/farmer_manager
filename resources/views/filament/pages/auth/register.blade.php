<x-filament-panels::page.simple>

    <div class="">
        {{-- <div class="flex justify-center items-center gap-6 w-full py-10">
            <img class="block" src="{{asset('images/Image1.png')}}" alt="Logo" width="122" height="100">
            <span>Inscription du responsable de Sae</span>
        </div> --}}

        <div class="mt-10">
            <x-slot name="heading">
                {{ $this->getHeading() }}
            </x-slot>

            <x-slot name="subheading">
                {{ $this->getSubheading() }}

                {{ $this->loginAction->label('Connectez-vous à votre compte existant') }}
            </x-slot>
        </div>

        <form action="" wire:submit="register">
            <div class="mb-3">
                {{ $this->form }}
            </div>
            {{ $this->getRegisterFormAction->label('Créer mon compte') }}

        </form>

    </div>
</x-filament-panels::page.simple>
