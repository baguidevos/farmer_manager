<?php

namespace App\Filament\Resources\Pesees\Pages;

use App\Filament\Resources\Pesees\PeseeResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePesee extends CreateRecord
{
    protected static string $resource = PeseeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        // Vérifier si l'utilisateur appartient déjà à une exploitation
        $data['exploitation_id'] = $user->current_exploitation_id;

        return $data;
    }
}
