<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('traitements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('evenement_id')->constrained('evenements_sante')->cascadeOnDelete();
            $table->foreignUuid('animal_id')->constrained('animaux')->cascadeOnDelete()
                ->comment('Dénormalisé pour éviter les jointures sur evenements_sante');
            $table->string('medicament', 200);
            $table->string('substance_active', 200)->nullable();
            $table->string('dosage', 100)->comment('Ex: "1ml/10kg"');
            $table->string('voie_administration', 30)->comment('orale | injectable_sc | injectable_im | injectable_iv | locale | auriculaire');
            $table->string('frequence', 100)->nullable()->comment('Ex: "1 fois/jour pendant 5 jours"');
            $table->unsignedSmallInteger('duree_jours');
            $table->date('date_debut');
            $table->date('date_fin')->comment('Calculé applicativement : date_debut + duree_jours');
            $table->unsignedSmallInteger('delai_attente_viande_jours')->default(0);
            $table->unsignedSmallInteger('delai_attente_lait_jours')->default(0);
            // MySQL 8 supporte GENERATED COLUMNS mais Laravel Schema Builder ne les expose pas.
            // On les calcule à l'INSERT/UPDATE dans le service applicatif (TraitementService).
            $table->date('fin_attente_viande')->nullable()->comment('Calculé : date_fin + delai_attente_viande_jours');
            $table->date('fin_attente_lait')->nullable()->comment('Calculé : date_fin + delai_attente_lait_jours');
            $table->string('lot_medicament', 50)->nullable();
            $table->date('date_expiration_medicament')->nullable();
            $table->decimal('cout_eur', 8, 2)->nullable();
            $table->foreignUuid('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['animal_id', 'date_debut']);
            $table->index('fin_attente_viande');
            $table->index('fin_attente_lait');
            $table->index('evenement_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('traitements');
    }
};
