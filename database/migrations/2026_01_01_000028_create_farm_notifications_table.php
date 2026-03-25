<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Note : Laravel possède sa propre table 'notifications' pour les Notifications système.
        // Cette table est la nôtre, spécifique à FarmManager.
        // Si vous utilisez les Notifications Laravel natives, renommez en 'farm_notifications'.
        Schema::create('farm_notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('alerte_id')
                ->nullable()
                ->constrained('alertes')
                ->nullOnDelete()
                ->comment('Alerte source si la notification est déclenchée par une alerte métier');
            $table->string('canal', 10)->comment('inapp | email | sms');
            $table->string('titre', 200);
            $table->text('corps');
            $table->boolean('lue')->default(false);
            $table->timestamp('lue_at')->nullable();
            $table->timestamp('envoyee_at')->nullable();
            $table->string('statut_envoi', 20)->default('pending')->comment('pending | sent | failed');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'lue']);
            $table->index(['user_id', 'exploitation_id', 'created_at']);
            $table->index('statut_envoi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farm_notifications');
    }
};
