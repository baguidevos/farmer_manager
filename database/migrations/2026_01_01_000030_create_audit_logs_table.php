<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->comment('NULL si action déclenchée par le système (cron, job)');
            $table->string('action', 20)->comment('CREATE | UPDATE | DELETE | ARCHIVE | LOGIN | EXPORT');
            $table->string('table_name', 60)->comment('Nom de la table modifiée');
            $table->uuid('record_id')->nullable()->comment('UUID de l\'enregistrement affecté');
            $table->json('valeurs_avant')->nullable()->comment('Snapshot JSON avant modification');
            $table->json('valeurs_apres')->nullable()->comment('Snapshot JSON après modification');
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            // Pas d'updated_at : cette table est APPEND ONLY.
            // Aucun UPDATE ni DELETE ne doit jamais être exécuté dessus.
            $table->timestamp('created_at')->useCurrent();

            $table->index(['exploitation_id', 'table_name', 'record_id']);
            $table->index(['exploitation_id', 'created_at']);
            $table->index(['exploitation_id', 'user_id']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
