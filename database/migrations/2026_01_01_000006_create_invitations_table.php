<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('email', 255);
            $table->string('token', 64)->unique();
            $table->string('role', 20)->default('member');
            $table->foreignUuid('permission_group_id')
                ->nullable()
                ->constrained('permission_groups')
                ->nullOnDelete();
            $table->foreignUuid('invite_par')->constrained('users')->restrictOnDelete();
            $table->text('message_perso')->nullable();
            $table->string('statut', 20)->default('pending')->comment('pending | accepted | expired | revoked');
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Une seule invitation pending par email+exploitation à la fois
            // MySQL ne supporte pas les partial unique indexes nativement,
            // on gère cette contrainte au niveau applicatif (voir InvitationService)
            $table->index(['exploitation_id', 'email', 'statut']);
            $table->index('token');
            $table->index('statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
