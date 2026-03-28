<?php

namespace App\Filament\Resources\RapportGeneres\Pages;

use App\Filament\Resources\RapportGeneres\RapportGenereResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRapportGenere extends CreateRecord
{
    protected static string $resource = RapportGenereResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Définir l'utilisateur qui génère le rapport
        $data['genere_par'] = auth()->id();

        // Générer un nom de fichier unique
        if (!isset($data['nom_fichier'])) {
            $type = $data['type'] ?? 'rapport';
            $date = now()->format('Y-m-d_His');
            $format = $data['format'] ?? 'pdf';
            $data['nom_fichier'] = "{$type}_{$date}.{$format}";
        }

        // Définir la clé S3
        if (!isset($data['s3_key'])) {
            $data['s3_key'] = 'rapports/' . $data['nom_fichier'];
        }

        // Calculer la date d'expiration (30 jours)
        if (!isset($data['expires_at'])) {
            $data['expires_at'] = now()->addDays(30);
        }

        // Stocker les paramètres du rapport
        $data['parametres'] = json_encode([
            'espece' => $data['espece'] ?? 'toutes',
            'lot_id' => $data['lot_id'] ?? null,
            'inclure_graphiques' => $data['inclure_graphiques'] ?? true,
            'inclure_details' => $data['inclure_details'] ?? false,
        ]);

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Rapport généré avec succès';
    }

    protected function getCreatedNotificationBody(): ?string
    {
        return 'Votre rapport est en cours de génération. Vous recevrez une notification lorsqu\'il sera prêt.';
    }
}
