<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('animaux', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('lots')->nullOnDelete();
            $table->foreignId('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->string('numero_identification', 30)->comment('Ex: BOV-2025-0142');
            $table->uuid('numero_identification_uuid')->comment('Ex: 550e8400-e29b-41d4-a716-446655440000');
            $table->string('numero_officiel', 30)->nullable()->comment('RFID / boucle officielle');
            $table->string('nom', 100)->nullable();
            $table->string('espece', 20)->comment('bovin | caprin | ovin | volaille | porcin');
            $table->string('race', 100)->nullable();
            $table->char('sexe', 1)->comment('M | F');
            $table->string('robe', 50)->nullable();
            $table->date('date_naissance')->nullable();
            $table->date('date_acquisition')->nullable();
            $table->string('origine', 200)->nullable();
            $table->decimal('prix_acquisition_eur', 10, 2)->nullable();
            $table->decimal('valeur_estimee_eur', 10, 2)->nullable();
            $table->decimal('poids_actuel_kg', 8, 2)->nullable()->comment('Cache mis à jour à chaque pesée');
            $table->string('etat_sante', 20)->default('bon')->comment('bon | correct | malade | critique');
            $table->string('statut', 20)->default('actif')->comment('actif | vendu | abattu | decede | reforme');
            $table->text('photo_url')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable()->comment('Champs custom par espèce');
            $table->timestamps();
            $table->timestamp('archived_at')->nullable()->comment('Soft delete : décès, vente');

            // Unicité numéro d'identification par exploitation (animaux actifs uniquement)
            // MySQL ne supporte pas les partial indexes → on crée un index composite
            // et on gère l'unicité applicativement pour les animaux archivés
            $table->unique(['exploitation_id', 'numero_identification']);

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'statut']);
            $table->index(['exploitation_id', 'espece']);
            $table->index(['exploitation_id', 'lot_id']);
            $table->index('archived_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animaux');
    }
};
