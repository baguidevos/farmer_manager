<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animaux', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('lot_id')->nullable()->constrained('lots')->nullOnDelete();
            $table->string('numero_identification', 30)->comment('Ex: BOV-2025-0142');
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
            $table->foreignUuid('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->timestamp('archived_at')->nullable()->comment('Soft delete : décès, vente');

            // Unicité numéro d'identification par tenant (animaux actifs uniquement)
            // MySQL ne supporte pas les partial indexes → on crée un index composite
            // et on gère l'unicité applicativement pour les animaux archivés
            $table->unique(['tenant_id', 'numero_identification']);

            $table->index('tenant_id');
            $table->index(['tenant_id', 'exploitation_id']);
            $table->index(['tenant_id', 'statut']);
            $table->index(['tenant_id', 'espece']);
            $table->index(['tenant_id', 'lot_id']);
            $table->index('archived_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animaux');
    }
};
