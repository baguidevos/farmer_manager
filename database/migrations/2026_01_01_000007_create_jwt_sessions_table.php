<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Note : cette table est distincte de la table 'sessions' de Laravel par défaut.
        // Si vous utilisez database sessions Laravel, renommez cette table en 'jwt_sessions'.
        Schema::create('jwt_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('= jti du JWT');
            $table->foreignUuid('user_id')->index()->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')->nullable()->constrained('exploitations')->nullOnDelete();
            $table->string('refresh_token_hash', 255)->nullable()->unique();
            $table->json('device_info')->nullable()->comment('user-agent, type appareil');
            $table->text('user_agent')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
            $table->timestamp('expires_at');
            $table->timestamp('revoked_at')->nullable()->comment('NULL = session active');
            $table->timestamp('created_at')->useCurrent();


            $table->index(['user_id', 'revoked_at']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jwt_sessions');
    }
};
