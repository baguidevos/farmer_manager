<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'id'                  => Str::uuid(),
                'code'                => 'free',
                'nom'                 => 'Gratuit',
                'prix_mensuel_eur'    => 0.00,
                'prix_annuel_eur'     => 0.00,
                'max_animaux'         => 25,
                'max_users'           => 1,
                'max_exploitations'   => 1,
                'offline_enabled'     => false,
                'api_enabled'         => false,
                'features'            => json_encode([
                    'gestion_animale'          => true,
                    'sante'                    => true,
                    'alimentation'             => false,
                    'tracabilite'              => true,
                    'rapports_excel'           => false,
                    'conformite_reglementaire' => false,
                    'multi_exploitation'       => false,
                ]),
                'actif'               => true,
                'created_at'          => now(),
            ],
            [
                'id'                  => Str::uuid(),
                'code'                => 'grower',
                'nom'                 => 'Grower',
                'prix_mensuel_eur'    => 35.00,
                'prix_annuel_eur'     => 28.00,
                'max_animaux'         => null,   // illimité
                'max_users'           => 3,
                'max_exploitations'   => 1,
                'offline_enabled'     => true,
                'api_enabled'         => false,
                'features'            => json_encode([
                    'gestion_animale'          => true,
                    'sante'                    => true,
                    'alimentation'             => true,
                    'tracabilite'              => true,
                    'rapports_excel'           => true,
                    'conformite_reglementaire' => false,
                    'multi_exploitation'       => false,
                ]),
                'actif'               => true,
                'created_at'          => now(),
            ],
            [
                'id'                  => Str::uuid(),
                'code'                => 'pro',
                'nom'                 => 'Pro',
                'prix_mensuel_eur'    => 89.00,
                'prix_annuel_eur'     => 71.00,
                'max_animaux'         => null,   // illimité
                'max_users'           => null,   // illimité
                'max_exploitations'   => 5,
                'offline_enabled'     => true,
                'api_enabled'         => true,
                'features'            => json_encode([
                    'gestion_animale'          => true,
                    'sante'                    => true,
                    'alimentation'             => true,
                    'tracabilite'              => true,
                    'rapports_excel'           => true,
                    'conformite_reglementaire' => true,
                    'multi_exploitation'       => true,
                ]),
                'actif'               => true,
                'created_at'          => now(),
            ],
        ];

        DB::table('plans')->insertOrIgnore($plans);
    }
}
