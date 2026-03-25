<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sync_journal', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('client_id', 64)->comment('Identifiant unique de l\'appareil (fingerprint)');
            $table->uuid('operation_id')->comment('UUID généré côté client pour dédupliquer');
            $table->string('table_name', 60)->comment('Table concernée par l\'opération');
            $table->uuid('record_id')->comment('UUID de l\'enregistrement créé/modifié/supprimé');
            $table->string('operation', 10)->comment('INSERT | UPDATE | DELETE');
            $table->json('payload')->comment('Données complètes de l\'opération à appliquer');
            $table->json('vector_clock')->comment('Lamport timestamp par client pour résoudre les conflits');
            $table->timestamp('synced_at')->nullable()->comment('NULL = opération en attente d\'application côté serveur');
            $table->boolean('conflit')->default(false)->comment('Conflit détecté lors de la synchronisation');
            $table->string('resolution', 20)->nullable()->comment('last_write_wins | manual');
            $table->timestamp('created_at')->useCurrent();

            // Déduplique les opérations : un client ne peut pas soumettre deux fois la même opération
            $table->unique(['exploitation_id', 'client_id', 'operation_id']);

            $table->index(['exploitation_id', 'client_id']);
            $table->index(['exploitation_id', 'synced_at']);
            $table->index(['exploitation_id', 'table_name', 'record_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_journal');
    }
};
