<?php

namespace Tests\Unit;

use App\Models\Session;
use App\Models\Tenant;
use App\Models\TenantMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

describe('Session Model', function () {
    uses(RefreshDatabase::class);

    it('creates a session with auto-filled tenant_id for single tenant user', function () {
        // Arrange
        $user = User::factory()->create();
        $tenant = Tenant::factory()->create();

        TenantMember::create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => 'owner',
            'actif' => true,
            'joined_at' => now(),
        ]);

        // Act
        $session = Session::create([
            'user_id' => $user->id,
            'refresh_token_hash' => hash('sha256', 'test-token'),
            'payload' => 'test-payload',
            'expires_at' => now()->addHour(),
        ]);

        // Assert
        expect($session->tenant_id)->toBe($tenant->id);
    });

    it('creates a session with context tenant_id when provided', function () {
        // Arrange
        $user = User::factory()->create();
        $tenant1 = Tenant::factory()->create();
        $tenant2 = Tenant::factory()->create();

        TenantMember::create([
            'tenant_id' => $tenant1->id,
            'user_id' => $user->id,
            'role' => 'owner',
            'actif' => true,
            'joined_at' => now(),
        ]);

        TenantMember::create([
            'tenant_id' => $tenant2->id,
            'user_id' => $user->id,
            'role' => 'member',
            'actif' => true,
            'joined_at' => now(),
        ]);

        // Simule un tenant actif dans le contexte
        app()->instance('current_tenant_id', $tenant2->id);

        // Act
        $session = Session::create([
            'user_id' => $user->id,
            'refresh_token_hash' => hash('sha256', 'test-token'),
            'payload' => 'test-payload',
            'expires_at' => now()->addHour(),
        ]);

        // Assert
        expect($session->tenant_id)->toBe($tenant2->id);
    });

    it('returns active sessions correctly', function () {
        // Arrange
        $user = User::factory()->create();
        $tenant = Tenant::factory()->create();

        $activeSession = Session::create([
            'user_id' => $user->id,
            'tenant_id' => $tenant->id,
            'refresh_token_hash' => hash('sha256', 'active-token'),
            'payload' => 'test',
            'expires_at' => now()->addHour(),
        ]);

        $revokedSession = Session::create([
            'user_id' => $user->id,
            'tenant_id' => $tenant->id,
            'refresh_token_hash' => hash('sha256', 'revoked-token'),
            'payload' => 'test',
            'expires_at' => now()->addHour(),
            'revoked_at' => now(),
        ]);

        // Act
        $activeSessions = Session::active()->get();

        // Assert
        expect($activeSessions->count())->toBe(1);
        expect($activeSessions->first()->id)->toBe($activeSession->id);
    });

    it('can revoke other sessions', function () {
        // Arrange
        $user = User::factory()->create();
        $tenant = Tenant::factory()->create();

        $session1 = Session::create([
            'user_id' => $user->id,
            'tenant_id' => $tenant->id,
            'refresh_token_hash' => hash('sha256', 'token-1'),
            'payload' => 'test',
            'expires_at' => now()->addHour(),
        ]);

        $session2 = Session::create([
            'user_id' => $user->id,
            'tenant_id' => $tenant->id,
            'refresh_token_hash' => hash('sha256', 'token-2'),
            'payload' => 'test',
            'expires_at' => now()->addHour(),
        ]);

        // Act
        $count = Session::revokeOtherSessions($user->id, $tenant->id, $session1->id);

        // Assert
        expect($count)->toBe(1);
        expect($session1->fresh()->revoked_at)->toBeNull();
        expect($session2->fresh()->revoked_at)->not->toBeNull();
    });
});