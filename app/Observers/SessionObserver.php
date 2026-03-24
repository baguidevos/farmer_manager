<?php

namespace App\Observers;

use App\Models\Session;
use App\Models\TenantMember;
use Illuminate\Support\Facades\Request;

/**
 * Observer pour le modèle Session.
 *
 * Remplit automatiquement les informations du tenant et du device
 * lors de la création d'une session.
 */
class SessionObserver
{
    /**
     * Handle the Session "creating" event.
     *
     * Remplit automatiquement :
     * - tenant_id : le tenant actif de l'utilisateur
     * - device_info : informations sur l'appareil
     * - user_agent : le user agent de la requête
     * - ip_address : l'adresse IP de la requête
     */
    public function creating(Session $session): void
    {
        // Remplit automatiquement le tenant_id si non défini
        if (empty($session->tenant_id)) {
            $session->tenant_id = $this->resolveActiveTenant($session->user_id);
        }

        // Remplit les informations de device si non définies
        if (empty($session->user_agent)) {
            $session->user_agent = Request::userAgent();
        }

        if (empty($session->ip_address)) {
            $session->ip_address = Request::ip();
        }

        // Extrait les informations de device depuis le user agent
        if (empty($session->device_info)) {
            $session->device_info = $this->extractDeviceInfo();
        }

        // Définit le timestamp de dernière activité si non défini
        if (empty($session->last_activity)) {
            $session->last_activity = time();
        }
    }

    /**
     * Handle the Session "created" event.
     *
     * Actions post-création (logging, notifications, etc.)
     */
    public function created(Session $session): void
    {
        // TODO: Optionnel - Journaliser la création de session
        // Log::info('Nouvelle session créée', [
        //     'session_id' => $session->id,
        //     'user_id' => $session->user_id,
        //     'tenant_id' => $session->tenant_id,
        //     'ip' => $session->ip_address,
        // ]);
    }

    /**
     * Résout le tenant actif pour un utilisateur.
     *
     * Règles de résolution :
     * 1. Si un tenant_id est déjà défini dans le contexte (app('current_tenant_id')), on l'utilise
     * 2. Sinon, on prend le dernier tenant actif de l'utilisateur
     * 3. Si l'utilisateur n'a qu'un seul tenant, on l'utilise
     * 4. Sinon, on retourne null (l'utilisateur devra sélectionner un tenant)
     *
     * @param string $userId L'ID de l'utilisateur
     * @return string|null L'ID du tenant ou null si non résolu
     */
    protected function resolveActiveTenant(string $userId): ?string
    {
        // 1. Vérifie si un tenant est déjà défini dans le contexte de l'application
        $currentTenantId = app('current_tenant_id');
        if ($currentTenantId) {
            return $currentTenantId;
        }

        // 2. Récupère les memberships actifs de l'utilisateur
        $memberships = TenantMember::where('user_id', $userId)
            ->where('actif', true)
            ->get();

        // 3. Si l'utilisateur n'a pas de membership actif
        if ($memberships->isEmpty()) {
            return null;
        }

        // 4. Si l'utilisateur n'a qu'un seul tenant, on l'utilise automatiquement
        if ($memberships->count() === 1) {
            return $memberships->first()->tenant_id;
        }

        // 5. Si l'utilisateur a plusieurs tenants, on essaie de trouver le dernier utilisé
        // via la dernière session active
        $lastSession = Session::where('user_id', $userId)
            ->whereNotNull('tenant_id')
            ->whereNull('revoked_at')
            ->orderByDesc('last_activity')
            ->first();

        if ($lastSession && $memberships->contains('tenant_id', $lastSession->tenant_id)) {
            return $lastSession->tenant_id;
        }

        // 6. Par défaut, on retourne le premier tenant actif (celui avec la plus ancienne date de joined_at)
        $oldestMembership = $memberships->sortBy('joined_at')->first();

        return $oldestMembership?->tenant_id;
    }

    /**
     * Extrait les informations de device depuis la requête courante.
     *
     * @return array{
     *     type: string,
     *     browser: string,
     *     browser_version: string,
     *     platform: string,
     *     platform_version: string,
     *     is_mobile: bool,
     *     is_tablet: bool,
     *     is_desktop: bool,
     * }
     */
    protected function extractDeviceInfo(): array
    {
        $userAgent = Request::userAgent() ?? '';

        // Parse basique du user agent
        // Pour un parsing plus avancé, considérer utiliser jenssegers/agent
        $isMobile = preg_match('/(android|iphone|ipod|mobile)/i', $userAgent) === 1;
        $isTablet = preg_match('/(ipad|tablet)/i', $userAgent) === 1;
        $isDesktop = ! $isMobile && ! $isTablet;

        // Détection basique du navigateur
        $browser = 'Unknown';
        $browserVersion = '';

        if (preg_match('/Firefox\/(\d+\.?\d*)/i', $userAgent, $matches)) {
            $browser = 'Firefox';
            $browserVersion = $matches[1] ?? '';
        } elseif (preg_match('/Chrome\/(\d+\.?\d*)/i', $userAgent, $matches)) {
            $browser = 'Chrome';
            $browserVersion = $matches[1] ?? '';
        } elseif (preg_match('/Safari\/(\d+\.?\d*)/i', $userAgent, $matches)) {
            $browser = 'Safari';
            $browserVersion = $matches[1] ?? '';
        } elseif (preg_match('/Edge\/(\d+\.?\d*)/i', $userAgent, $matches)) {
            $browser = 'Edge';
            $browserVersion = $matches[1] ?? '';
        }

        // Détection basique de la plateforme
        $platform = 'Unknown';
        if (preg_match('/Windows/i', $userAgent)) {
            $platform = 'Windows';
        } elseif (preg_match('/Mac/i', $userAgent)) {
            $platform = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $platform = 'Android';
        } elseif (preg_match('/(iPhone|iPad)/i', $userAgent)) {
            $platform = 'iOS';
        }

        return [
            'type' => $isTablet ? 'tablet' : ($isMobile ? 'mobile' : 'desktop'),
            'browser' => $browser,
            'browser_version' => $browserVersion,
            'platform' => $platform,
            'platform_version' => '', // Nécessite une librairie de parsing
            'is_mobile' => $isMobile,
            'is_tablet' => $isTablet,
            'is_desktop' => $isDesktop,
        ];
    }

    /**
     * Handle the Session "updating" event.
     *
     * Empêche la modification du tenant_id après création.
     */
    public function updating(Session $session): void
    {
        // Le tenant_id ne doit pas changer après création
        if ($session->isDirty('tenant_id')) {
            $session->tenant_id = $session->getOriginal('tenant_id');
        }
    }

    /**
     * Handle the Session "deleting" event.
     *
     * Optionnel : logger la suppression de session
     */
    public function deleting(Session $session): void
    {
        // TODO: Optionnel - Journaliser la suppression
        // Log::info('Session supprimée', [
        //     'session_id' => $session->id,
        //     'user_id' => $session->user_id,
        //     'tenant_id' => $session->tenant_id,
        // ]);
    }
}